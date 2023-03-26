<div class="search-box-dialog">
  <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="search-box-content">
      <div class="search-box-header">
        <h5 class="search-box-title">خانة البحت</h5>
        <button type="button" class="close" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="search-box-body">
        <input type="text" placeholder="ما الدي تبحت عنه" value="<?php echo get_search_query(); ?>" name="s">
      </div>
      <div class="search-box-footer">
        <button type="submit" class="btn btn-primary">بحت</button>
      </div>
    </div>
  </form>
</div>