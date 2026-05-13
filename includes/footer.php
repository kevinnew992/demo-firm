  </main>

  <footer class="site-footer">
    <div class="container footer__grid">
      <div>
        <a class="logo logo--footer" href="<?= e(asset('index.html')) ?>">
          <span class="logo__mark">◆</span>
          <span class="logo__text">NovaWeb <em>Studios</em></span>
        </a>
        <p class="footer__tag">We craft luminous digital experiences for ambitious brands.</p>
      </div>
      <div>
        <h4 class="footer__title">Explore</h4>
        <ul class="footer__links">
          <li><a href="<?= e(asset('about.html')) ?>">About</a></li>
          <li><a href="<?= e(asset('contact.html')) ?>">Contact</a></li>
          <li><a href="<?= e(asset('join.html')) ?>">Careers</a></li>
          <li><a href="<?= e(asset('login.php')) ?>">Client Login</a></li>
        </ul>
      </div>
      <div>
        <h4 class="footer__title">Services</h4>
        <ul class="footer__links">
          <li><a href="<?= e(asset('index.html')) ?>#services">Web Development</a></li>
          <li><a href="<?= e(asset('index.html')) ?>#services">UI/UX</a></li>
          <li><a href="<?= e(asset('index.html')) ?>#services">E‑Commerce</a></li>
        </ul>
      </div>
      <div>
        <h4 class="footer__title">Studio</h4>
        <p class="footer__meta">hello@novawebstudios.com</p>
        <p class="footer__meta">+1 (555) 014‑Nova</p>
        <div class="social-row">
          <a href="#" class="social" aria-label="LinkedIn">in</a>
          <a href="#" class="social" aria-label="X">𝕏</a>
          <a href="#" class="social" aria-label="Dribbble">Db</a>
        </div>
      </div>
    </div>
    <div class="container footer__bottom">
      <p>© <?= date('Y') ?> NovaWeb Studios. All rights reserved.</p>
      <a class="footer__admin" href="<?= e(asset('admin/login.php')) ?>">Admin</a>
    </div>
  </footer>

  <div class="toast-host" id="toastHost" aria-live="polite"></div>
  <button type="button" class="back-top" id="backTop" aria-label="Back to top">↑</button>

  <?php
  if (function_exists('get_flash')) {
      $___f = get_flash();
      if ($___f && !empty($___f['message'])) {
          echo '<script>window.__INITIAL_FLASH=' . json_encode($___f, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>';
      }
  }
  ?>

  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
