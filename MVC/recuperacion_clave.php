<?php
require_once('MVC/modelo/correo.php');

class servicioRecuperacionClave {
	private function urlBase() {
		$url = getenv('SS_BASE_URL');
		if (!is_string($url) || $url === '' || trim($url) !== $url || preg_match('/[\r\n]/', $url)) {
			return null;
		}
		$partes = parse_url($url);
		if ($partes === false ||
			!isset($partes['scheme'], $partes['host']) ||
			!in_array(strtolower($partes['scheme']), array('http', 'https'), true) ||
			isset($partes['user']) || isset($partes['pass']) ||
			isset($partes['query']) || isset($partes['fragment']) ||
			filter_var($url, FILTER_VALIDATE_URL) === false) {
			return null;
		}
		if (getenv('SS_ENTORNO') === 'pro' && strtolower($partes['scheme']) !== 'https') {
			return null;
		}
		return rtrim($url, '/');
	}

	private function informaError($operacion, $link) {
		if (!$link->hayError()) return false;
		error_log($operacion.': '.json_encode($link->getListaErrores()));
		return true;
	}

	public function solicitar($correo) {
		$filtro = array(array('tipo'=>'s', 'dato'=>$correo));
		$link = new Conexion();
		$usuarios = $link->consulta('select id from usuario where id = ?', $filtro);
		$error = $this->informaError('Error al buscar usuario para recuperar clave', $link);
		$link->close();
		if ($error) return false;
		if (count($usuarios) !== 1) return true;

		$urlBase = $this->urlBase();
		if ($urlBase === null) {
			error_log('No se pudo construir el enlace de recuperación: SS_BASE_URL no es válido o no usa HTTPS en producción.');
			return false;
		}

		$usuario = $usuarios[0]['id'];
		$hashUsuario = hash('sha256', strtolower(trim($usuario)));
		$filtro = array(array('tipo'=>'s', 'dato'=>$hashUsuario));
		$link = new Conexion();
		$recientes = $link->consulta(
			'select user_hash from recuperacion_clave where user_hash = ? and creado > DATE_SUB(NOW(), INTERVAL 1 MINUTE)',
			$filtro
		);
		$error = $this->informaError('Error al comprobar solicitudes recientes de recuperación', $link);
		$link->close();
		if ($error) return false;
		if (count($recientes) > 0) return true;

		$token = bin2hex(random_bytes(32));
		$hashToken = hash('sha256', $token);
		$filtro = array(
			array('tipo'=>'s', 'dato'=>$hashUsuario),
			array('tipo'=>'s', 'dato'=>$usuario),
			array('tipo'=>'s', 'dato'=>$hashToken)
		);
		$link = new Conexion();
		$link->ejecuta(
			'insert into recuperacion_clave (user_hash, usuario, token_hash, creado, expira)
			 values (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 HOUR))
			 on duplicate key update usuario = VALUES(usuario), token_hash = VALUES(token_hash),
			 creado = NOW(), expira = DATE_ADD(NOW(), INTERVAL 1 HOUR)',
			$filtro
		);
		$error = $this->informaError('Error al guardar solicitud de recuperación', $link);
		$link->close();
		if ($error) return false;

		$url = $urlBase.'/index.php?restablecer='.rawurlencode($token);
		$correoEnvio = new Correo();
		$correoEnvio->destinatario($usuario);
		$correoEnvio->esHTML(true);
		$cuerpo = '<p>Se ha solicitado cambiar la contraseña de tu cuenta.</p>'
			.'<p><a href="'.htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'">Cambiar contraseña</a></p>'
			.'<p>El enlace caduca en una hora. Si no solicitaste este cambio, puedes ignorar este mensaje.</p>';
		if (!$correoEnvio->mandaMail('Recuperación de contraseña', $cuerpo)) {
			$detalle = ($correoEnvio->error instanceof Throwable)
				? $correoEnvio->error->getMessage()
				: 'error de envío no especificado';
			error_log('No se pudo enviar el correo de recuperación: '.$detalle);
			$filtro = array(
				array('tipo'=>'s', 'dato'=>$hashUsuario),
				array('tipo'=>'s', 'dato'=>$hashToken)
			);
			$link = new Conexion();
			$link->ejecuta(
				'update recuperacion_clave set token_hash = NULL, expira = NOW()
				  where user_hash = ? and token_hash = ?',
				$filtro
			);
			$this->informaError('Error al invalidar token tras fallo de correo', $link);
			$link->close();
			return false;
		}
		return true;
	}

	public function tokenValido($token) {
		if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) return false;
		$filtro = array(array('tipo'=>'s', 'dato'=>hash('sha256', $token)));
		$link = new Conexion();
		$datos = $link->consulta(
			'select user_hash from recuperacion_clave where token_hash = ? and expira > NOW()',
			$filtro
		);
		$error = $this->informaError('Error al validar token de recuperación', $link);
		$link->close();
		return !$error && count($datos) === 1;
	}

	public function cambiarClave($token, $claveHash) {
		if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token) ||
			!is_string($claveHash) || !preg_match('/\A[a-f0-9]{32}\z/', $claveHash)) return false;
		$hashToken = hash('sha256', $token);
		$link = new Conexion();
		$conexion = $link->get();
		$transaccionActiva = false;
		try {
			if (!$conexion->begin_transaction()) {
				error_log('No se pudo iniciar la transacción para cambiar la contraseña.');
				$link->close();
				return false;
			}
			$transaccionActiva = true;
			$filtro = array(array('tipo'=>'s', 'dato'=>$hashToken));
			$datos = $link->consulta(
				'select usuario from recuperacion_clave
				  where token_hash = ? and expira > NOW() for update',
				$filtro
			);
			$error = $this->informaError('Error al recuperar cuenta con token', $link);
			if ($error || count($datos) !== 1) {
				$conexion->rollback();
				$transaccionActiva = false;
				$link->close();
				return false;
			}

			$usuario = $datos[0]['usuario'];
			$filtro = array(array('tipo'=>'s', 'dato'=>$usuario));
			$cuentas = $link->consulta('select id from usuario where id = ? for update', $filtro);
			$error = $this->informaError('Error al comprobar usuario para recuperar clave', $link);
			if ($error || count($cuentas) !== 1) {
				$conexion->rollback();
				$transaccionActiva = false;
				$link->close();
				return false;
			}

			$filtro = array(
				array('tipo'=>'s', 'dato'=>$claveHash),
				array('tipo'=>'s', 'dato'=>$usuario)
			);
			$link->ejecuta('update usuario set clave = ? where id = ?', $filtro);
			$error = $this->informaError('Error al actualizar contraseña recuperada', $link);
			if ($error) {
				$conexion->rollback();
				$transaccionActiva = false;
				$link->close();
				return false;
			}

			$filtro = array(array('tipo'=>'s', 'dato'=>$hashToken));
			$link->ejecuta(
				'update recuperacion_clave set token_hash = NULL, expira = NOW()
				  where token_hash = ? and expira > NOW()',
				$filtro
			);
			$error = $this->informaError('Error al consumir token de recuperación', $link);
			if ($error || $link->filasAfectadas() !== 1) {
				$conexion->rollback();
				$transaccionActiva = false;
				$link->close();
				return false;
			}

			if (!$conexion->commit()) {
				$conexion->rollback();
				$transaccionActiva = false;
				error_log('No se pudo confirmar la transacción para cambiar la contraseña.');
				$link->close();
				return false;
			}
			$transaccionActiva = false;
			$link->close();
			return true;
		} catch (mysqli_sql_exception $e) {
			if ($transaccionActiva) {
				try {
					$conexion->rollback();
				} catch (mysqli_sql_exception $rollbackError) {
					error_log('No se pudo revertir el cambio de contraseña: '.$rollbackError->getMessage());
				}
			}
			error_log('Error durante el cambio de contraseña: '.$e->getMessage());
			$link->close();
			return false;
		}
	}
}

$RecuperacionClave = new servicioRecuperacionClave();
?>
