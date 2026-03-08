<h2>Panel profesional</h2>
<div class="card">
  <p>Estos son los pacientes en espera. Cuando estés listo, presiona "Admitir".</p>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Paciente</th>
      <th>WhatsApp</th>
      <th>Creado</th>
      <th>Estado</th>
      <th>Acción</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($appointments)): ?>
      <tr><td colspan="5">No hay pacientes en espera.</td></tr>
    <?php else: ?>
      <?php foreach ($appointments as $row): ?>
        <tr>
          <td><?php echo e($row['patient_name']); ?></td>
          <td><?php echo e($row['patient_phone']); ?></td>
          <td><?php echo e($row['created_at']); ?></td>
          <td><?php echo e($row['status']); ?></td>
          <td>
            <?php if ($row['status'] === 'waiting'): ?>
              <a class="btn small" href="<?php echo e(base_url('admitir?id=' . $row['id'])); ?>">Admitir</a>
            <?php else: ?>
              <span class="muted">-</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

