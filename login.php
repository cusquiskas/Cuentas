<?php
$accionLogin = $_POST['accion'] ?? '';
$tokenRecuperacion = null;
if (isset($_GET['restablecer'])) {
	$tokenRecuperacion = $_GET['restablecer'];
} elseif ($accionLogin === 'RestablecerClave') {
	$tokenRecuperacion = $_POST['token'] ?? null;
}
$modoCambioClave = isset($_GET['restablecer']) || $accionLogin === 'RestablecerClave';
$tokenValido = $modoCambioClave && $RecuperacionClave->tokenValido($tokenRecuperacion);
$mensajeRecuperacion = $_SESSION['recuperacion_clave_mensaje'] ?? '';
unset($_SESSION['recuperacion_clave_mensaje']);
$claveActualizada = !empty($_SESSION['clave_actualizada']);
unset($_SESSION['clave_actualizada']);
?>
<div class="container" style="width:300px">
    <?php if ($controlError->hayError() > 0) {
        while ($controlError->hayError() > 0) {
            $error = $controlError->getError();
            echo '<div class="alert alert-'.$error->getTipo().'"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> '.$error->getMessage().'.</div>';
        }
        echo '<br>';
    } ?>

    <?php if ($claveActualizada) { ?>
        <div class="alert alert-success">La contraseña se ha cambiado. Ya puedes iniciar sesión.</div>
    <?php } ?>

    <?php if ($mensajeRecuperacion !== '') { ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($mensajeRecuperacion, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php } ?>

    <?php if ($modoCambioClave) { ?>
        <?php if ($tokenValido) { ?>
            <form method="post" class="form-signin" onsubmit="return preparaCambioClave(this)">
                <h2 class="form-signin-heading">Cambiar contraseña</h2>
                <input type="hidden" name="accion" value="RestablecerClave">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars((string)$tokenRecuperacion, ENT_QUOTES, 'UTF-8'); ?>">
                <label for="nuevaClave" class="sr-only">Nueva contraseña</label>
                <input type="password" id="nuevaClave" class="form-control" placeholder="Nueva contraseña" minlength="8" maxlength="1024" autocomplete="new-password" required autofocus>
                <label for="confirmacionClave" class="sr-only">Repite la contraseña</label>
                <input type="password" id="confirmacionClave" class="form-control" placeholder="Repite la contraseña" minlength="8" maxlength="1024" autocomplete="new-password" required>
                <input type="hidden" name="clave" value="">
                <br>
                <button class="btn btn-lg btn-primary btn-block" type="submit">Guardar contraseña</button>
            </form>
        <?php } else { ?>
            <h2>Enlace no válido</h2>
            <p>El enlace no es válido o ha caducado. Solicita uno nuevo.</p>
            <a href="index.php?recuperar=1">Recuperar contraseña</a>
        <?php } ?>
    <?php } elseif (isset($_GET['recuperar']) || $accionLogin === 'SolicitarRecuperacionClave') { ?>
        <form method="post" class="form-signin">
            <h2 class="form-signin-heading">Recuperar contraseña</h2>
            <p>Introduce el correo electrónico de tu cuenta.</p>
            <input type="hidden" name="accion" value="SolicitarRecuperacionClave">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <label for="correoRecuperacion" class="sr-only">Correo electrónico</label>
            <input type="email" name="email" id="correoRecuperacion" class="form-control" placeholder="Correo electrónico" maxlength="254" required autofocus>
            <br>
            <button class="btn btn-lg btn-primary btn-block" type="submit">Enviar enlace</button>
            <p><a href="index.php">Volver a iniciar sesión</a></p>
        </form>
    <?php } else { ?>
        <form name="fake" method="post" class="form-signin">
            <h2 class="form-signin-heading">Identifícate</h2>
            <label for="inputEmail" class="sr-only">Correo Electrónico</label>
            <input type="email" name="email" id="inputEmail" class="form-control" placeholder="Correo Electrónico" required autofocus>
            <label for="inputPassword" class="sr-only">Contraseña</label>
            <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Contraseña" onkeypress="if (event.keyCode==13) submita();" required>
            <br>
            <button class="btn btn-lg btn-primary btn-block" type="button" onClick="submita();">Entrar</button>
            <p><a href="index.php?recuperar=1">No recuerdo mi contraseña</a></p>
        </form>

        <form name="valida" method="post" style="display:none">
            <input type="password" name="password" required>
            <input type="hidden" name="accion" value="identificacion">
        </form>
    <?php } ?>
</div>
