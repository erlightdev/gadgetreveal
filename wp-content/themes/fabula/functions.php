<?php
defined('ABSPATH') || exit('You do not have access to this page!');

/**
 * Theme initialization.
 *
 * @package Fabula
 * @since   1.3
 */

// Include necessary files
require_once __DIR__ . '/class-tgm-plugin-activation.php';
require_once get_template_directory() . '/class-jkd-theme.php';

// Initialize the theme
new jkdtheme([
	'author' => 'KnightleyStudio',
	'id' => '55647898',
]);