<?php $config = app_config(); ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($config['app_name']); ?></title>
  <link rel="stylesheet" href="<?php echo e(base_url('assets/css/style.css')); ?>">
</head>
<body class="theme-dark">
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <img class="brand-logo" src="<?php echo e(base_url('assets/img/casa_purificacion.png')); ?>" alt="Casa de Purificacion">
      </div>
      <nav class="nav">
        <a href="<?php echo e(base_url()); ?>">Inicio</a>
        <a href="<?php echo e(base_url('servicios')); ?>">Servicios</a>
      </nav>
    </div>
  </header>
  <main class="container">

