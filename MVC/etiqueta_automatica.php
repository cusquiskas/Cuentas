<?php

class EtiquetaAutomatica {
	private $usuario;
	private $id;
	private $nombre;
	private $patron;
	private $idetiqueta;

	public function setUsuario($valor) { $this->usuario = (string)$valor; }
	public function setId($valor) { $this->id = ($valor === '' ? null : (int)$valor); }
	public function setNombre($valor) { $this->nombre = trim((string)$valor); }
	public function setPatron($valor) { $this->patron = trim((string)$valor); }
	public function setIdEtiqueta($valor) { $this->idetiqueta = (int)$valor; }

	public function lista() {
		$filtro = array(array("tipo"=>"s", "dato"=>$this->usuario));
		$query = "SELECT id AS ID, nombre AS NOMBRE, patron AS PATRON, eti_id AS IDETIQUETA
				    FROM etiqueta_automatica
				   WHERE usuario = ?
				   ORDER BY nombre";
		$link = new Conexion();
		$data = $link->consulta($query, $filtro);
		$link->close();
		return $data;
	}

	public function guardar() {
		if ($this->nombre === '' || $this->patron === '' || $this->idetiqueta <= 0) {
			new Excepcion("Nombre, patrón y etiqueta son obligatorios", 1);
			return false;
		}

		$link = new Conexion();
		if ($this->id === null) {
			$filtro = array(
				array("tipo"=>"s", "dato"=>$this->usuario),
				array("tipo"=>"s", "dato"=>$this->nombre),
				array("tipo"=>"s", "dato"=>$this->patron),
				array("tipo"=>"i", "dato"=>$this->idetiqueta)
			);
			$query = "INSERT INTO etiqueta_automatica
				(usuario, nombre, patron, eti_id)
				VALUES (?, ?, ?, ?)";
		} else {
			$filtro = array(
				array("tipo"=>"s", "dato"=>$this->nombre),
				array("tipo"=>"s", "dato"=>$this->patron),
				array("tipo"=>"i", "dato"=>$this->idetiqueta),
				array("tipo"=>"i", "dato"=>$this->id),
				array("tipo"=>"s", "dato"=>$this->usuario)
			);
			$query = "UPDATE etiqueta_automatica
				     SET nombre = ?, patron = ?, eti_id = ?
				   WHERE id = ? AND usuario = ?";
		}
		$link->ejecuta($query, $filtro);
		$sinError = !$link->hayError();
		$link->close();
		if ($sinError) new Excepcion("Se ha guardado la etiquetación automática", 0);
		return $sinError;
	}

	public function eliminar() {
		$filtro = array(
			array("tipo"=>"i", "dato"=>$this->id),
			array("tipo"=>"s", "dato"=>$this->usuario)
		);
		$link = new Conexion();
		$link->ejecuta("DELETE FROM etiqueta_automatica WHERE id = ? AND usuario = ?", $filtro);
		$sinError = !$link->hayError();
		$link->close();
		return $sinError;
	}

	public function aplicar($usuario, $movimientoId, $movimiento) {
		$anterior = $this->usuario;
		$this->usuario = (string)$usuario;
		$reglas = $this->lista();
		$this->usuario = $anterior;
		$asignaciones = $this->coincidencias($reglas, $movimientoId, $movimiento);
		$MovEti = new MovimientoEtiqueta();
		foreach ($asignaciones as $asignacion) {
			$MovEti->setUsuario($usuario);
			$MovEti->setMov($movimientoId);
			$MovEti->setEti($asignacion["eti_id"]);
			if (!$MovEti->existe()) $MovEti->guardaAsignacion();
		}
	}

	private function coincide($regla, $movimiento) {
		$campos = array(
			isset($movimiento["descripcion"]) ? $movimiento["descripcion"] : '',
			isset($movimiento["concepto1"]) ? $movimiento["concepto1"] : '',
			isset($movimiento["concepto2"]) ? $movimiento["concepto2"] : '',
			isset($movimiento["concepto3"]) ? $movimiento["concepto3"] : '',
			isset($movimiento["concepto4"]) ? $movimiento["concepto4"] : '',
			isset($movimiento["concepto5"]) ? $movimiento["concepto5"] : '',
			isset($movimiento["concepto6"]) ? $movimiento["concepto6"] : ''
		);

		$patron = (string)$regla["PATRON"];
		if ($patron === '') return false;
		foreach (preg_split('/[\r\n,;]+/', $patron) as $patronItem) {
			$patronItem = trim($patronItem);
			if ($patronItem === '') continue;
			foreach ($campos as $campo) {
				if (stripos((string)$campo, $patronItem) !== false) return true;
			}
		}
		return false;
	}

	private function coincidencias($reglas, $movimientoId, $movimiento) {
		$coincidencias = array();
		foreach ($reglas as $regla) {
			if ($this->coincide($regla, $movimiento)) {
				$etiquetaId = (int)$regla["IDETIQUETA"];
				$coincidencias[$etiquetaId] = array(
					"mov_id" => (int)$movimientoId,
					"eti_id" => $etiquetaId
				);
			}
		}
		return array_values($coincidencias);
	}

	public function aplicarLote($usuario, $despuesId = 0, $limite = 200) {
		$limite = max(1, min(500, (int)$limite));
		$despuesId = max(0, (int)$despuesId);
		$datos = array(
			array("tipo"=>"s", "dato"=>$usuario),
			array("tipo"=>"i", "dato"=>$despuesId),
			array("tipo"=>"i", "dato"=>$limite)
		);
		$query = "select id, descripcion, concepto1, concepto2, concepto3,
				         concepto4, concepto5, concepto6
				    from movimiento
				   where usuario = ?
				     and id > ?
				   order by id
				   limit ?";
		$link = new Conexion();
		$movimientos = $link->consulta($query, $datos);
		$link->close();

		$filtroTotal = array(array("tipo"=>"s", "dato"=>$usuario));
		$link = new Conexion();
		$total = $link->consulta("select count(*) as total from movimiento where usuario = ?", $filtroTotal);
		$link->close();

		$anterior = $this->usuario;
		$this->usuario = (string)$usuario;
		$reglas = $this->lista();
		$this->usuario = $anterior;

		$ids = array();
		foreach ($movimientos as $movimiento) $ids[] = (int)$movimiento["id"];
		$MovEti = new MovimientoEtiqueta();
		$existentes = array();
		foreach ($MovEti->listaPorMovimientos($usuario, $ids) as $asignacion) {
			$existentes[(int)$asignacion["mov_id"]][(int)$asignacion["eti_id"]] = true;
		}

		$asignacionesNuevas = array();
		foreach ($movimientos as $movimiento) {
			$id = (int)$movimiento["id"];
			foreach ($this->coincidencias($reglas, $id, $movimiento) as $asignacion) {
				$etiquetaId = $asignacion["eti_id"];
				if (isset($existentes[$id][$etiquetaId])) continue;
				$existentes[$id][$etiquetaId] = true;
				$asignacionesNuevas[] = $asignacion;
			}
		}

		$asignadas = 0;
		foreach (array_chunk($asignacionesNuevas, 200) as $lote) {
			if (!$MovEti->guardaAsignaciones($usuario, $lote)) {
				throw new RuntimeException("No se pudieron guardar todas las etiquetas automáticas");
			}
			$asignadas += count($lote);
		}

		$ultimo = count($movimientos) > 0
			? (int)$movimientos[count($movimientos) - 1]["id"]
			: $despuesId;
		return array(
			"procesados" => count($movimientos),
			"asignados" => $asignadas,
			"cursor" => $ultimo,
			"total" => (int)$total[0]["total"],
			"terminado" => count($movimientos) < $limite
		);
	}
}
?>
