<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo"><span class="l1">AKIRA</span><span class="l2">PULSE</span></a>
      <p>Your ultimate source for anime reviews, manga rankings, and otaku culture — updated daily by fans, for fans.</p>
      <div class="footer-social">
        <a href="https://x.com" class="social-icon" target="_blank" rel="noopener noreferrer">tw</a>
        <a href="https://discord.com" class="social-icon" target="_blank" rel="noopener noreferrer">dc</a>
        <a href="https://youtube.com" class="social-icon" target="_blank" rel="noopener noreferrer">yt</a>
        <a href="https://instagram.com" class="social-icon" target="_blank" rel="noopener noreferrer">ig</a>
        <a href="https://t.me/yourchannel" class="social-icon" target="_blank" rel="noopener noreferrer">tg</a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Explore</h4>
      <?php
      wp_nav_menu([
          'theme_location' => 'footer_explore',
          'container' => false,
          'fallback_cb' => function () {
              echo '<ul><li><a href="#">Seasonal Anime</a></li><li><a href="#">Top Manga</a></li><li><a href="#">Studio Profiles</a></li><li><a href="#">Character Polls</a></li><li><a href="#">OST Reviews</a></li></ul>';
          },
      ]);
      ?>
    </div>

    <div class="footer-col">
      <h4>Community</h4>
      <?php
      wp_nav_menu([
          'theme_location' => 'footer_community',
          'container' => false,
          'fallback_cb' => function () {
              echo '<ul><li><a href="#">Forums</a></li><li><a href="#">Discord Server</a></li><li><a href="#">Fan Art Gallery</a></li><li><a href="#">Cosplay Hub</a></li><li><a href="#">Events</a></li></ul>';
          },
      ]);
      ?>
    </div>

    <div class="footer-col">
      <h4>About</h4>
      <?php
      wp_nav_menu([
          'theme_location' => 'footer_about',
          'container' => false,
          'fallback_cb' => function () {
              echo '<ul><li><a href="#">Our Story</a></li><li><a href="#">Write for Us</a></li><li><a href="#">Advertise</a></li><li><a href="#">Newsletter</a></li><li><a href="#">Contact</a></li></ul>';
          },
      ]);
      ?>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
    <p><a href="#">Privacy</a> &nbsp;·&nbsp; <a href="#">Terms</a> &nbsp;·&nbsp; <a href="#">Cookies</a></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
