<?php defined('ABSPATH') || die('You do not have access to this page!'); ?>

<header class="not-found-header" role="region" aria-labelledby="search-term-title">
	
	<div class="in-wrp jkd-c">
		
		<h1 id="search-term-title" class="search-term ta-c" role="heading" aria-level="1">
			<?php echo esc_html(get_search_query()); ?>
		</h1>
		
		<p class="subtitle mt-txt ta-c">
			<?php echo esc_html__('Nothing Found', 'fabula'); ?>
		</p>
		
		<a href="<?php echo esc_url(home_url('/')); ?>"
		   class="jkd-btn"
		   role="button">
			<?php echo esc_html__('Back to Home', 'fabula'); ?>
		</a>
	
	</div>

</header>