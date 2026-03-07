<?php get_header(); ?>
<section class="section">
  <h1><?php the_archive_title(); ?></h1>
  <p style="color:var(--muted)"><?php the_archive_description(); ?></p>
  <div class="post-grid">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class('post-card'); ?>>
        <a class="thumb" href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large'); } ?>
        </a>
        <div class="body">
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 16)); ?></p>
          <a class="view-more" href="<?php the_permalink(); ?>">View More →</a>
        </div>
      </article>
    <?php endwhile; else : ?>
      <p>No posts in this section yet.</p>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
