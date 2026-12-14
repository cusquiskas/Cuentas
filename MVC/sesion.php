<?php
function iniciaSesionAplicacion() {
	if (session_status() === PHP_SESSION_ACTIVE) return;

	$esProduccion = getenv('SS_ENTORNO') === 'pro';
	if (ini_set('session.use_strict_mode', '1') === false ||
		ini_set('session.use_only_cookies', '1') === false) {
		throw new RuntimeException('No se pudo activar la configuración segura de sesiones.');
	}

	session_set_cookie_params(array(
		'lifetime' => 0,
		'path' => '/',
		'secure' => $esProduccion,
		'httponly' => true,
		'samesite' => 'Lax'
	));
	session_start();
	if (!isset($_SESSION['__session_hardened'])) {
		if (!empty($_SESSION['data']['user']['id']) && !session_regenerate_id(true)) {
			throw new RuntimeException('No se pudo renovar el ID de la sesión.');
		}
		$_SESSION['__session_hardened'] = true;
	}
}

function rotaSesionAplicacion() {
	if (!session_regenerate_id(true)) return false;
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	$_SESSION['__session_hardened'] = true;
	return true;
}

function validaCsrfAplicacion($token) {
	return is_string($token) &&
		isset($_SESSION['csrf_token']) &&
		hash_equals($_SESSION['csrf_token'], $token);
}
?>
