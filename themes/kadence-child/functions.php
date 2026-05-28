<?php
/**
 * Legaliatech Theme functions and definitions
 */

// Encolar los estilos del tema padre (Kadence) y del tema hijo
add_action( 'wp_enqueue_scripts', 'legaliatech_enqueue_styles' );
function legaliatech_enqueue_styles() {
    wp_enqueue_style( 'kadence-parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style(
        'legaliatech-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'kadence-parent-style' ),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );
}

add_action( 'wp_footer', 'legaliatech_header_scroll_state', 20 );
function legaliatech_header_scroll_state() {
    ?>
	<script>
		(function () {
			var header = document.getElementById('masthead') || document.querySelector('.site-header');

			if (!header) {
				return;
			}

			var headerLayers = header.querySelectorAll(
				'.site-header-row-container, .site-header-row-container-inner, .site-main-header-wrap, .site-main-header-inner-wrap'
			);

			function setHeaderBackground(isScrolled) {
				var background = isScrolled ? 'rgba(255, 255, 255, 0.96)' : 'transparent';
				var shadow = isScrolled ? '0 12px 34px rgba(28, 21, 88, 0.08)' : 'none';

				header.style.setProperty('background', background, 'important');
				header.style.setProperty('background-color', background, 'important');
				header.style.setProperty('box-shadow', shadow, 'important');
				header.style.setProperty('backdrop-filter', isScrolled ? 'blur(12px)' : 'none');

				headerLayers.forEach(function (layer) {
					layer.style.setProperty('background', background, 'important');
					layer.style.setProperty('background-color', background, 'important');
				});
			}

			function updateHeader() {
				var isScrolled = window.scrollY > 12;

				document.body.classList.toggle('legaliatech-header-scrolled', isScrolled);
				header.classList.toggle('legaliatech-header-is-scrolled', isScrolled);
				setHeaderBackground(isScrolled);
			}

			updateHeader();
			window.addEventListener('scroll', updateHeader, { passive: true });
			window.addEventListener('resize', updateHeader);
		}());
	</script>
    <?php
}
