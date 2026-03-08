<h2>Pago pendiente</h2>
<div class="card">
  <p>Tu solicitud fue creada. Completa el pago para activar la consulta.</p>
  <p><strong>Referencia:</strong> <?php echo e($payment_ref); ?></p>
  <p><strong>Valor:</strong> <?php echo e($amount); ?> COP</p>
  <p>Cuando ePayco confirme el pago, te enviaremos un WhatsApp con el acceso.</p>
  <div class="callout">
    <p>Si estás en pruebas locales, puedes simular el pago:</p>
    <a class="btn secondary" href="<?php echo e(base_url('simular-pago?id=' . $appointment_id)); ?>">Simular pago</a>
  </div>
</div>

