<?php get_header(); ?>
<main class="single-wrap">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('single-article'); ?>>
      <p class="section-kicker">// <?php echo esc_html(get_the_date()); ?></p>
      <h1 class="section-title"><?php the_title(); ?></h1>

      <?php
      $post_tags = get_the_tags();
      if (!empty($post_tags)) :
      ?>
        <div class="single-tags" aria-label="Post tags">
          <?php foreach ($post_tags as $tag) : ?>
            <a class="tag-chip" href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html($tag->name); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (has_post_thumbnail()) : ?>
        <div class="post-img-wrap single-thumb"><?php the_post_thumbnail('large', ['class' => 'post-img']); ?></div>
      <?php endif; ?>

      <div class="single-content"><?php the_content(); ?></div>
    </article>

    <?php
    $recommend_args = [
        'posts_per_page' => 3,
        'post__not_in' => [get_the_ID()],
        'ignore_sticky_posts' => true,
    ];
    $cat_ids = wp_get_post_categories(get_the_ID());
    if (!empty($cat_ids)) {
        $recommend_args['category__in'] = $cat_ids;
    }

    $recommend_query = new WP_Query($recommend_args);
    if ($recommend_query->have_posts()) :
    ?>
      <section class="posts-section recommend-section">
        <div class="section-header">
          <p class="section-kicker">// Recommended</p>
          <h2 class="section-title">YOU MAY <span>ALSO LIKE</span></h2>
        </div>
        <div class="posts-grid three-by-three">
          <?php while ($recommend_query->have_posts()) : $recommend_query->the_post(); ?>
            <article <?php post_class('post-card'); ?>>
              <div class="post-img-wrap"><?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['class' => 'post-img']); } ?></div>
              <div class="post-body">
                <?php $cats = get_the_category(); ?>
                <p class="post-cat"><?php echo esc_html(!empty($cats) ? $cats[0]->name : 'Anime'); ?></p>
                <a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </section>
    <?php endif; ?>

    <section class="single-comments">
      <div class="section-header">
        <p class="section-kicker">// Community</p>
        <h2 class="section-title">COMMENTS <span>& DISCUSSION</span></h2>
      </div>
      <?php
      if (comments_open() || get_comments_number()) {
          comments_template();
      } else {
          echo '<p>Comments are closed for this post.</p>';
      }
      ?>
    </section>

  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
