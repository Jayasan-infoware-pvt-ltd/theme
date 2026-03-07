<?php get_header(); ?>
<main>
  <section class="posts-section">
    <div class="section-header">
      <p class="section-kicker">// Blog Feed</p>
      <h1 class="section-title">LATEST <span>ARTICLES</span></h1>
    </div>
    <div class="posts-grid three-by-three">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class('post-card'); ?>>
          <div class="post-img-wrap"><?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['class' => 'post-img']); } ?></div>
          <div class="post-body">
            <?php $cats = get_the_category(); ?>
            <p class="post-cat"><?php echo esc_html(!empty($cats) ? $cats[0]->name : 'Anime'); ?></p>
            <a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </div>
        </article>
      <?php endwhile; else : ?>
        <p>No posts available right now.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
