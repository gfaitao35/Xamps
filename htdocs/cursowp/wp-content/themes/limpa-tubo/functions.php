<?php

function limpa_tubo_assets() {

	// CSS
	wp_enqueue_style(
		'limpa-tubo-style',
		get_stylesheet_uri()
	);

	wp_enqueue_style(
		'popup-css',
		get_template_directory_uri() . '/css/magnific-popup.css'
	);

	// JS
	wp_enqueue_script('jquery');

	wp_enqueue_script(
		'popup-js',
		get_template_directory_uri() . '/js/magnific-popup.js',
		array('jquery'),
		null,
		true
	);

	wp_enqueue_script(
		'main-js',
		get_template_directory_uri() . '/js/main.js',
		array('jquery'),
		null,
		true
	);
}

add_action('wp_enqueue_scripts', 'limpa_tubo_assets');