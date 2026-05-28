<?php defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {

	wp_enqueue_style('jkd-parent-style', get_template_directory_uri() . '/style.css');
});

add_filter('pre_get_avatar_data', function ($args) {
	$avatar_url = get_stylesheet_directory_uri() . '/assets/image/favicon.webp';

	if (empty($avatar_url)) {
		return $args;
	}

	$args['url'] = $avatar_url;
	$args['found_avatar'] = true;

	return $args;
});
