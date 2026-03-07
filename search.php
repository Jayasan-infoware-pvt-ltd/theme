<?php get_header(); ?>
<main class="search-wrap">
  <div class="section-header search-header">
    <p class="section-kicker">// Search Results</p>
    <h1 class="section-title">RESULTS FOR <span class="search-query">"<?php echo esc_html(get_search_query()); ?>"</span></h1>
  </div>

  <section class="posts-section search-posts">
    <div class="posts-grid three-by-three">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class('post-card'); ?>>
          <div class="post-img-wrap"><?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['class' => 'post-img']); } ?></div>
          <div class="post-body">
            <p class="post-cat"><?php echo esc_html(get_post_type()); ?></p>
            <a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </div>
        </article>
      <?php endwhile; else : ?>
        <p>No matching content found. Try another keyword.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
