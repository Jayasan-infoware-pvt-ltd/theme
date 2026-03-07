<?php get_header(); ?>
<main class="single-wrap">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <p class="section-kicker">// <?php echo esc_html(get_the_date()); ?></p>
      <h1><?php the_title(); ?></h1>
      <?php if (has_post_thumbnail()) : ?>
        <div class="post-img-wrap" style="margin-bottom:1rem"><?php the_post_thumbnail('large', ['class' => 'post-img']); ?></div>
      <?php endif; ?>
      <?php the_content(); ?>
    </article>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
