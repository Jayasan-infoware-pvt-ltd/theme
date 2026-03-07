<?php get_header(); ?>
<section class="section">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <p style="color:var(--muted)"><?php echo esc_html(get_the_date()); ?> · <?php the_author(); ?></p>
      <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
      <?php the_content(); ?>
    </article>
  <?php endwhile; endif; ?>
</section>
<?php get_footer(); ?>
