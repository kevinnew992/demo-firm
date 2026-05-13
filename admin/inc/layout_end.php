    </div>
  </div>
  <?php
  if (function_exists('get_flash')) {
      $___af = get_flash();
      if ($___af && !empty($___af['message'])) {
          echo '<script>window.__INITIAL_FLASH=' . json_encode($___af, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>';
      }
  }
  ?>
  <script src="<?= htmlspecialchars(asset('js/main.js'), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" defer></script>
</body>
</html>
