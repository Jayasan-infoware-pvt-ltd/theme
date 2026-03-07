<?php get_header(); ?>

<section class="hero">
  <div class="slides-track" id="slides">
    <article class="slide active">
      <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1578632767115-351597cf2477?w=1600&q=85')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-badge">★ Top Rated 2026</span>
        <h1 class="slide-title">DEMON<br><em>ASCENSION</em></h1>
        <div class="slide-meta"><span>Action</span><span class="slide-meta-dot"></span><span>Dark Fantasy</span><span class="slide-meta-dot"></span><span>24 Episodes</span></div>
        <a href="<?php echo esc_url(home_url('/category/reviews')); ?>" class="slide-btn">Read Review →</a>
      </div>
    </article>

    <article class="slide">
      <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1600&q=85')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-badge">🔥 Trending Now</span>
        <h2 class="slide-title">CYBER<br><em>RONIN</em></h2>
        <div class="slide-meta"><span>Cyberpunk</span><span class="slide-meta-dot"></span><span>Thriller</span><span class="slide-meta-dot"></span><span>12 Episodes</span></div>
        <a href="<?php echo esc_url(home_url('/category/series')); ?>" class="slide-btn">Explore Series →</a>
      </div>
    </article>

    <article class="slide">
      <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1534447677768-be436bb09401?w=1600&q=85')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-badge">✦ Staff Pick</span>
        <h2 class="slide-title">VOID<br><em>CHRONICLES</em></h2>
        <div class="slide-meta"><span>Sci-Fi</span><span class="slide-meta-dot"></span><span>Mecha</span><span class="slide-meta-dot"></span><span>Season 2</span></div>
        <a href="<?php echo esc_url(home_url('/blog')); ?>" class="slide-btn">View Gallery →</a>
      </div>
    </article>
  </div>

  <div class="slide-counter"><span class="counter-num" id="counterNum">01 / 03</span><div class="counter-line"></div></div>
  <div class="slider-controls" id="dots"></div>
  <div class="slider-arrows"><button class="arrow-btn" id="prev" aria-label="Previous">←</button><button class="arrow-btn" id="next" aria-label="Next">→</button></div>
  <div class="slider-progress" id="progress"></div>
</section>

<main>
  <section class="posts-section">
    <div class="section-header">
      <p class="section-kicker">// Latest Coverage</p>
      <h2 class="section-title">HOT <span>RELEASES</span></h2>
    </div>

    <div class="posts-grid three-by-three" data-load-grid>
      <?php
      $initial_visible = 9;
      $latest_query = new WP_Query(['posts_per_page' => 24]);
      $post_index = 0;
      if ($latest_query->have_posts()) :
          while ($latest_query->have_posts()) :
              $latest_query->the_post();
              $post_index++;
              $hidden_class = $post_index > $initial_visible ? 'is-hidden-post' : '';
              ?>
              <article <?php post_class('post-card ' . $hidden_class); ?>>
                <div class="post-img-wrap">
                  <?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['class' => 'post-img']); } ?>
                </div>
                <div class="post-body">
                  <?php $cats = get_the_category(); ?>
                  <p class="post-cat"><?php echo esc_html(!empty($cats) ? $cats[0]->name : 'Anime'); ?></p>
                  <a href="<?php the_permalink(); ?>" class="post-title"><?php the_title(); ?></a>
                </div>
              </article>
              <?php
          endwhile;
          wp_reset_postdata();
      else :
          echo '<p>No posts available right now.</p>';
      endif;
      ?>
    </div>

    <?php if ($post_index > $initial_visible) : ?>
      <div class="view-more-wrap">
        <button type="button" class="view-more-btn" data-load-more data-batch="3"><span>Load More Articles</span><span class="vmb-arrow">→</span></button>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php get_footer(); ?>
