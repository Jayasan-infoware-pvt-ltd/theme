<?php get_header(); ?>

<section class="hero-slider" aria-label="Featured anime slider">
  <div class="slides" data-slider>
    <article class="slide active" style="background-image:url('https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=1600&q=80');">
      <h1 class="glitch" data-text="Neo Anime Wave">Neo Anime Wave</h1>
      <p class="hero-meta">A modern anime blog with cyberpunk tone, pro editorial layout, and a unique luminous palette built for WordPress publishing.</p>
      <a class="hero-cta" href="#latest-posts">Explore Posts</a>
    </article>
    <article class="slide" style="background-image:url('https://images.unsplash.com/photo-1601823984263-b87b59798b70?auto=format&fit=crop&w=1600&q=80');">
      <h2 class="glitch" data-text="Season Spotlight">Season Spotlight</h2>
      <p class="hero-meta">Weekly episode recaps, studio insights, and clean long-form reviews designed for readers and search.</p>
      <a class="hero-cta" href="<?php echo esc_url(home_url('/category/reviews')); ?>">Read Reviews</a>
    </article>
    <article class="slide" style="background-image:url('https://images.unsplash.com/photo-1541562232579-512a21360020?auto=format&fit=crop&w=1600&q=80');">
      <h2 class="glitch" data-text="Manga & Motion">Manga & Motion</h2>
      <p class="hero-meta">From manga breakdowns to adaptation trends, stay informed with concise and professional coverage.</p>
      <a class="hero-cta" href="<?php echo esc_url(home_url('/blog')); ?>">Visit Blog</a>
    </article>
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
