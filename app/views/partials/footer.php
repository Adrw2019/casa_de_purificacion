  </main>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-social">
        <a class="social-link" href="https://www.facebook.com/profile.php?id=61585429664838" target="_blank" rel="noopener">
          <img src="<?php echo e(base_url('assets/img/facebook.png')); ?>" alt="Facebook" style="width:22px;height:22px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        </a>
        <a class="social-link" href="https://www.instagram.com/casadepurificacion/" target="_blank" rel="noopener">
          <img src="<?php echo e(base_url('assets/img/instagram.png')); ?>" alt="Instagram" style="width:22px;height:22px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        </a>
        <a class="social-link" href="https://wa.me/573180088508" target="_blank" rel="noopener">
          <img src="<?php echo e(base_url('assets/img/whastapp.png')); ?>" alt="WhatsApp" style="width:22px;height:22px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        </a>
      </div>
      <div class="footer-payments">
        <img class="pay-logo" src="<?php echo e(base_url('assets/img/epayco.png')); ?>" alt="ePayco" style="height:20px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        <img class="pay-logo" src="<?php echo e(base_url('assets/img/pse.png')); ?>" alt="PSE" style="height:20px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        <img class="pay-logo" src="<?php echo e(base_url('assets/img/nequi.png')); ?>" alt="Nequi" style="height:20px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
        <img class="pay-logo" src="<?php echo e(base_url('assets/img/bancolombia.png')); ?>" alt="Bancolombia" style="height:20px;filter:invert(55%) sepia(35%) saturate(700%) hue-rotate(85deg) brightness(95%) contrast(95%);">
      </div>
      <div class="footer-copy">
        <div>(c) 2026 casa de purificacion - Todos los derechos reservados</div>
        <div>
          Contacto:
          <a class="footer-link" href="mailto:casadepurificacion@gmail.com">casadepurificacion@gmail.com</a>
          -
          WhatsApp:
          <span class="footer-link">+57 318 008 8508</span>
        </div>
      </div>
    </div>
  </footer>
  <?php
    $appJsPath = dirname(__DIR__, 3) . '/assets/js/app.js';
    $appJsVersion = file_exists($appJsPath) ? filemtime($appJsPath) : time();
  ?>
  <script src="<?php echo e(base_url('assets/js/app.js?v=' . $appJsVersion)); ?>"></script>
</body>
</html>

