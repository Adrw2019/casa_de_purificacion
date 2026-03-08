<section class="form-wrap">
  <h2>Datos para el pago</h2>
  <p class="form-sub">Completa tu nombre y WhatsApp. El botón de pago enviará la confirmación al cliente y al profesor Richard.</p>

  <div class="form-dark">
    <div class="price-line">Servicio: <strong><?php echo e($service); ?></strong></div>
    <div class="price-line">Precio: <span id="price-value"><?php echo e($amountFormatted); ?></span></div>

    <label>Nombre
      <input type="text" id="service-name" placeholder="Tu nombre" required>
    </label>

    <label>WhatsApp
      <input type="text" id="service-phone" placeholder="Ej: 3180000000" required>
    </label>

    <div class="muted">Al pagar, recibirás el enlace por WhatsApp.</div>

    <button class="btn btn-primary full epayco-pay" type="button" data-service="<?php echo e($service); ?>" data-amount="<?php echo e($amount); ?>">Pagar ahora</button>
  </div>
</section>

<?php
  $config = app_config();
  $publicKey = $config['epayco']['public_key'] ?? '';
  $testMode = isset($config['epayco']['test_mode']) ? $config['epayco']['test_mode'] : true;
  $responseUrl = base_url('servicios');
  $confirmationUrl = base_url('webhook/epayco');
  $createUrl = base_url('api/crear-servicio');
?>
<script src="https://checkout.epayco.co/checkout.js"></script>
<script>
  window.__EPAYCO__ = {
    publicKey: "<?php echo e($publicKey); ?>",
    testMode: <?php echo $testMode ? 'true' : 'false'; ?>,
    responseUrl: "<?php echo e($responseUrl); ?>",
    confirmationUrl: "<?php echo e($confirmationUrl); ?>",
    createUrl: "<?php echo e($createUrl); ?>"
  };
</script>

