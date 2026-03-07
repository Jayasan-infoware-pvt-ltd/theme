<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" id="header">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
    <span class="l1"><?php echo esc_html(strtoupper(wp_trim_words(get_bloginfo('name'), 1, ''))); ?></span><span class="l2">PULSE</span>
    <small class="logo-tag">Anime &amp; Manga Universe</small>
  </a>

  <nav id="nav" class="main-nav" aria-label="Main Navigation">
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'items_wrap' => '%3$s',
        'fallback_cb' => function () {
            echo '<a href="' . esc_url(home_url('/')) . '" data-text="Series">Series</a>';
            echo '<a href="' . esc_url(home_url('/category/reviews')) . '" data-text="Reviews">Reviews</a>';
            echo '<a href="' . esc_url(home_url('/category/manga')) . '" data-text="Manga">Manga</a>';
            echo '<a href="' . esc_url(home_url('/category/rankings')) . '" data-text="Rankings">Rankings</a>';
            echo '<a href="' . esc_url(home_url('/join')) . '" data-text="Join Free">Join Free</a>';
        },
    ]);
    ?>
  </nav>

  <div class="header-right">
    <div class="search-bar" id="searchBar">
      <?php get_search_form(); ?>
      <button class="search-close" id="searchClose" aria-label="Close">✕</button>
    </div>
    <button class="search-toggle" id="searchToggle" aria-label="Search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><line x1="16.5" y1="16.5" x2="22" y2="22"></line></svg>
    </button>
    <button class="burger" id="burger" aria-label="Toggle menu"><span></span><span></span><span></span></button>
  </div>
</header>

<div class="search-overlay" id="searchOverlay">
  <button class="search-overlay-close" id="overlayClose">ESC / CLOSE</button>
  <div class="search-overlay-inner">
    <svg style="width:22px;height:22px;stroke:var(--muted);fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><line x1="16.5" y1="16.5" x2="22" y2="22"></line></svg>
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="width:100%">
      <input type="search" name="s" placeholder="Search anime, manga…" aria-label="Search" required>
    </form>
  </div>
  <p class="search-hint">Hit Enter to Search · Esc to Close</p>
</div>
