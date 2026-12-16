<?php
error_reporting(E_ALL ^ E_NOTICE);
require_once('MVC/sesion.php');
iniciaSesionAplicacion();

function respuestaAjax($mensaje, $estado) {
	header('Content-Type: application/json; charset=utf-8');
	http_response_code($estado);
	echo json_encode($mensaje);
	exit;
}

if (empty($_SESSION['data']['user']['id'])) {
	respuestaAjax(array('ok'=>false, 'messages'=>array('La sesión ha caducado.')), 401);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$accionesPermitidas = array(
		'GuardarEtiquetado',
		'GuardarEtiquetadoSplit',
		'GuardarRecordatorio',
		'BorrarRecordatorio',
		'GuardarSplit',
		'BorrarSplit',
		'GuardarDescripcion',
		'EjecutarEtiquetadoAutomatico'
	);
	if (!in_array($_POST['accion'] ?? '', $accionesPermitidas, true)) {
		respuestaAjax(array('ok'=>false, 'messages'=>array('Acción no permitida.')), 400);
	}
	$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
	if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
		respuestaAjax(array('ok'=>false, 'messages'=>array('La sesión del formulario ha caducado. Recarga la página.')), 403);
	}
}

require_once('MVC/home.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'EjecutarEtiquetadoAutomatico') {
	$cursorEntrada = $_POST['cursor'] ?? '0';
	$cursor = (is_string($cursorEntrada) || is_int($cursorEntrada))
		? filter_var($cursorEntrada, FILTER_VALIDATE_INT, array('options'=>array('min_range'=>0)))
		: false;
	if ($cursor === false) {
		respuestaAjax(array('ok'=>false, 'messages'=>array('Cursor de proceso no válido.')), 400);
	}

	try {
		$EtiquetaAutomatica = new EtiquetaAutomatica();
		$resultado = $EtiquetaAutomatica->aplicarLote($Usuario->getId(), $cursor);
		$errores = array();
		foreach ($GLOBALS['__listaExcepciones'] as $excepcion) {
			if ($excepcion->getCode() !== 0) $errores[] = $excepcion->getMessage();
		}
		if (count($errores) > 0) {
			respuestaAjax(array('ok'=>false, 'messages'=>$errores), 500);
		}
		respuestaAjax(array_merge(array('ok'=>true, 'messages'=>array()), $resultado), 200);
	} catch (RuntimeException $error) {
		error_log("Error al aplicar las etiquetas automáticas: ".$error->getMessage());
		respuestaAjax(array('ok'=>false, 'messages'=>array('No se pudo completar el lote de etiquetado automático.')), 500);
	}
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['listado'])) {
	$Enlace->setEnlace('ListadoMovimiento');
	ob_start();
	require('data/pantallas/listado.php');
	echo ob_get_clean();
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['modal'])) {
	$modales = array(
		'AsignaEtiqueta' => 'etiquetado.php',
		'AsignaEtiquetaSplit' => 'etiquetado.php',
		'CreaRecordatorio' => 'recordatorio.php',
		'Split' => 'split.php',
		'CambiaNombre' => 'renombra.php'
	);
	$nombreModal = is_string($_GET['modal']) ? $_GET['modal'] : '';
	$idSolicitado = $_GET['id'] ?? null;
	if (!is_string($idSolicitado) && !is_int($idSolicitado)) {
		http_response_code(400);
		echo 'Solicitud de modal no válida.';
		exit;
	}
	$id = filter_var($idSolicitado, FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1)));
	if (!isset($modales[$nombreModal]) || $id === false) {
		http_response_code(400);
		echo 'Solicitud de modal no válida.';
		exit;
	}
	$Enlace->setEnlace($nombreModal, 0, $id);
	$ajaxModal = true;
	ob_start();
	require('data/pantallas/'.$modales[$nombreModal]);
	$html = ob_get_clean();
	$ajaxModal = false;
	$Enlace->setEnlace('ListadoMovimiento');
	header('Content-Type: text/html; charset=utf-8');
	echo $html;
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$mensajes = array();
	$correcto = true;
	foreach ($GLOBALS['__listaExcepciones'] as $excepcion) {
		$mensajes[] = $excepcion->getMessage();
		if ($excepcion->getCode() !== 0) $correcto = false;
	}
	$Enlace->setEnlace('ListadoMovimiento');
	respuestaAjax(array(
		'ok' => $correcto,
		'messages' => $mensajes
	), $correcto ? 200 : 400);
}

http_response_code(400);
echo 'Solicitud no válida. ';
?>
