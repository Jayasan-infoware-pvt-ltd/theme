<?php get_header(); ?>
<main class="single-wrap">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('single-article'); ?>>
      <p class="section-kicker">// <?php echo esc_html(get_the_date()); ?></p>
      <h1 class="section-title"><?php the_title(); ?></h1>
      <?php if (has_post_thumbnail()) : ?>
        <div class="post-img-wrap single-thumb"><?php the_post_thumbnail('large', ['class' => 'post-img']); ?></div>
      <?php endif; ?>
      <div class="single-content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
