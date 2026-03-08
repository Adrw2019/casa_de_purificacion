<section class="form-wrap">
  <h2>Agendar consulta</h2>
  <p class="form-sub">Selecciona la opción de consulta que deseas agendar. El precio se actualizará automáticamente.</p>

  <form class="form-dark" method="post" action="<?php echo e(base_url('crear')); ?>">
    <label>Servicio
      <select name="service" id="service-select" required>
        <option value="lectura" data-price="10000" selected>Lectura de energía y orientación (20 min) – $10.000</option>
        <option value="armonizacion" data-price="12000">Armonización y limpieza sutil (20 min) – $12.000</option>
        <option value="proposito" data-price="10000">Acompañamiento de propósito (20 min) – $10.000</option>
        <option value="breve" data-price="15000">Consulta breve inmediata (10 min) – $15.000</option>
      </select>
    </label>

    <label>Nombre
      <input type="text" name="patient_name" placeholder="Tu nombre" required>
    </label>

    <label>WhatsApp
      <input type="text" name="patient_phone" placeholder="Ej: 3180000000" required>
    </label>

    <label>Profesor Richard
      <select name="professional_id" required>
        <?php foreach ($professionals as $pro): ?>
          <option value="<?php echo e($pro['id']); ?>">Profesor Richard (<?php echo e($pro['phone']); ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>

    <div class="price-line">Precio: <span id="price-value">$10.000</span></div>
    <input type="hidden" name="amount" id="amount-input" value="10000">

    <button class="btn btn-primary full" type="submit">Continuar al pago</button>
  </form>
</section>




