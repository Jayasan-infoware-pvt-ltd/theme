<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
  <input type="search" id="searchInput" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search anime…" aria-label="Search">
</form>
