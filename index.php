<?php
 ob_start();
 error_reporting(E_ALL ^ E_NOTICE);
 require_once('MVC/sesion.php');
 iniciaSesionAplicacion();
 $esPantallaRecuperacion = isset($_GET['restablecer']) || isset($_GET['recuperar']) ||
  in_array($_POST['accion'] ?? '', array('SolicitarRecuperacionClave', 'RestablecerClave'), true);
 if (isset($_GET['restablecer']) || (($_POST['accion'] ?? '') === 'RestablecerClave')) {
  header('Referrer-Policy: no-referrer');
  header('Cache-Control: no-store, private');
 }
 if (!isset($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
 require_once('MVC/home.php');
?>
<!DOCTYPE HTML>
<html lang="es">
 <head>
  <!--<link href="img/fijas/logo.png" rel="shortcut icon" type="image/png">-->
  <link href='img/fijas/Thrawn.ico' rel='shortcut icon' type='image/x-icon'>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
  <!-- BOOTSTROP 3 -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.11/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.11/js/dataTables.bootstrap.min.js"></script>
  <link href="css/datetimepicker.css" rel="stylesheet" type="text/css">
  <link href="css/style.css" rel="stylesheet" type="text/css">

  <script src="js/datetimepicker.js" type="text/javascript"></script>
  <script src="js/bootbox.min.js" type="text/javascript"></script>
  <!-- http://bootboxjs.com/examples.html -->
  <script src="js/funciones.js" type="text/javascript"></script>
  <?php if ($Usuario->getId() == "") echo "<script>var PHPSESSION='".session_id()."';</script>"; ?>
  <?php 
   if ($Enlace->getEnlace()=='NuevoRegistro')       echo '<script src="js/registro.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='EliminaMovimiento')   echo '<script src="js/registro.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='GestionaEtiqueta')    echo '<script src="js/etiquetas.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='GestionaEtiquetasAutomaticas') echo '<script src="js/etiquetas.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='GestionaTarjetas')    echo '<script src="js/tarjeta.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='GestionaPropietario') echo '<script src="js/propietario.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='GestionaPiso')        echo '<script src="js/piso.js" type="text/javascript"></script>';
   if ($Enlace->getEnlace()=='VerEstadistica')      echo '<script src="js/estadistica.js" type="text/javascript"></script>';
   echo '<script src="js/etiquetado.js" type="text/javascript"></script>';
   echo '<script src="js/split.js" type="text/javascript"></script>';
   echo '<script src="js/renombra.js" type="text/javascript"></script>';
   if ($Usuario->getId() == "" || $esPantallaRecuperacion) echo '<script src="js/login.js" type="text/javascript"></script>';
  ?>
 </head>
 <body onLoad='<?php if ($controlError->hayError() > 0) echo '$("#modalMuestraErrores").modal();'; ?>'>
 <?php if ($Usuario->getId() == "" || $esPantallaRecuperacion) require ('login.php'); else require ('home.php'); ?>
 <script>
  <?php if ($Enlace->getScroll() > 0) { ?> if (typeof (document.body.scrollTop) == 'undefined') document.documentElement.scrollTop = <?php echo $Enlace->getScroll(); ?>; else document.body.scrollTop = <?php echo $Enlace->getScroll(); } ?>;
 </script>
 </body>
</html>
