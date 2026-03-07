<?php get_header(); ?>

<section class="hero-slider" aria-label="Featured anime slider">
  <div class="slides" data-slider>
    <article class="slide active" style="background-image:url('https://images.unsplash.com/photo-1519669556878-63bdad8a1a49?auto=format&fit=crop&w=1600&q=80');">
      <h1 class="glitch" data-text="Neon Sakura Broadcast">Neon Sakura Broadcast</h1>
      <p class="hero-meta">A brighter cyberpunk-inspired anime blog with modern editorial rhythm and animated storytelling highlights.</p>
      <a class="hero-cta" href="#latest-posts">Explore Posts</a>
    </article>
    <article class="slide" style="background-image:url('https://images.unsplash.com/photo-1579546929518-9e396f3cc809?auto=format&fit=crop&w=1600&q=80');">
      <h2 class="glitch" data-text="Season Spotlight">Season Spotlight</h2>
      <p class="hero-meta">Weekly recaps, studio craft notes, and polished reviews designed for anime readers and creators.</p>
      <a class="hero-cta" href="<?php echo esc_url(home_url('/category/reviews')); ?>">Read Reviews</a>
    </article>
    <article class="slide" style="background-image:url('https://images.unsplash.com/photo-1520512202623-24e5df2f7114?auto=format&fit=crop&w=1600&q=80');">
      <h2 class="glitch" data-text="Manga to Motion">Manga to Motion</h2>
      <p class="hero-meta">Track adaptation trends, visual direction, and soundtrack moments in one clean magazine-like feed.</p>
      <a class="hero-cta" href="<?php echo esc_url(home_url('/blog')); ?>">Visit Blog</a>
    </article>
    <div class="slider-controls" aria-label="Slider controls">
      <button class="slider-btn" type="button" data-prev aria-label="Previous slide">‹</button>
      <button class="slider-btn" type="button" data-next aria-label="Next slide">›</button>
    </div>
  </div>
</section>

<section class="section" id="latest-posts">
  <h2>Latest Posts</h2>
  <div class="post-grid">
    <?php
    $latest_query = new WP_Query(['posts_per_page' => 6]);
    if ($latest_query->have_posts()) :
      while ($latest_query->have_posts()) : $latest_query->the_post();
    ?>
      <article <?php post_class('post-card'); ?>>
        <a class="thumb" href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large'); } ?>
        </a>
        <div class="body">
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>
          <a class="view-more" href="<?php the_permalink(); ?>">View More →</a>
        </div>
      </article>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
      echo '<p>No posts found. Start publishing your anime stories!</p>';
    endif;
    ?>
  </div>
</section>

<?php get_footer(); ?>
