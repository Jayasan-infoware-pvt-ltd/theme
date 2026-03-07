<?php get_header(); ?>
<main class="search-wrap">
  <p class="section-kicker">// Search Results</p>
  <h1>Results for <span class="search-query">"<?php echo esc_html(get_search_query()); ?>"</span></h1>

  <section class="posts-section" style="padding:1rem 0 0;max-width:100%">
    <div class="posts-grid">
      <?php if (have_posts()) : $i = 0; while (have_posts()) : the_post(); $i++; ?>
        <article <?php post_class('post-card ' . ($i === 1 ? 'featured' : '')); ?>>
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
