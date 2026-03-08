<h2>Sala de espera</h2>
<div class="card">
  <p>Pago confirmado. Espera a que el profesor richard te habilite el acceso.</p>
  <p><strong>Estado:</strong> <span id="status-label"><?php echo e($status_label); ?></span></p>
  <div id="access-area" class="hidden">
    <p>Ya puedes ingresar a la consulta por WhatsApp:</p>
    <a class="btn" id="whatsapp-link" href="#" target="_blank" rel="noopener">Abrir WhatsApp</a>
  </div>
</div>
<script>
  window.__APPOINTMENT__ = {
    id: <?php echo (int)$appointment_id; ?>,
    token: "<?php echo e($token); ?>"
  };
</script>

