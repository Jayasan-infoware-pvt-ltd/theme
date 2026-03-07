<?php get_header(); ?>
<main>
  <section class="posts-section">
    <div class="section-header">
      <p class="section-kicker">// Archive</p>
      <h1 class="section-title"><?php echo wp_kses_post(get_the_archive_title()); ?></h1>
      <p><?php echo esc_html(wp_strip_all_tags(get_the_archive_description())); ?></p>
    </div>
    <div class="posts-grid">
      <?php if (have_posts()) : $i = 0; while (have_posts()) : the_post(); $i++; ?>
        <article <?php post_class('post-card ' . ($i === 1 ? 'featured' : '')); ?>>
          <div class="post-img-wrap">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('large', ['class' => 'post-img']); ?>
            <?php endif; ?>
          </div>
          <div class="post-body">
            <?php $cats = get_the_category(); ?>
            <p class="post-cat"><?php echo esc_html(!empty($cats) ? $cats[0]->name : 'Anime'); ?></p>
            <a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </div>
        </article>
      <?php endwhile; else : ?>
        <p>No posts found in this archive.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
