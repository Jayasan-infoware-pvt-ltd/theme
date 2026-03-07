<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
    <em><?php bloginfo('name'); ?></em> Anime Blog
  </a>
  <nav class="main-nav" aria-label="Main menu">
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'fallback_cb' => function() {
            echo '<ul>';
            echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
            echo '<li><a href="' . esc_url(home_url('/category/reviews')) . '">Reviews</a></li>';
            echo '<li><a href="' . esc_url(home_url('/category/news')) . '">News</a></li>';
            echo '<li><a href="' . esc_url(home_url('/contact')) . '">Contact</a></li>';
            echo '</ul>';
        }
    ]);
    ?>
  </nav>
</header>
<main class="site-wrap">
