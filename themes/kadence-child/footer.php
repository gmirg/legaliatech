<?php
/**
 * Footer template for the Legaliatech child theme.
 *
 * @package legaliatech
 */

namespace Kadence;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hook for bottom of inner wrap.
 */
do_action( 'kadence_after_content' );
?>
	</main><!-- #inner-wrap -->
	<?php do_action( 'kadence_before_footer' ); ?>
	<footer id="colophon" class="site-footer legaliatech-footer bg-dark" role="contentinfo">
		<div class="site-footer-wrap">
			<div class="site-middle-footer-wrap site-footer-row-container site-footer-focus-item site-footer-row-layout-standard site-footer-row-tablet-layout-default site-footer-row-mobile-layout-default">
				<div class="site-footer-row-container-inner">
					<div class="site-container">
						<div class="site-middle-footer-inner-wrap site-footer-row site-footer-row-columns-3 site-footer-row-column-layout-equal site-footer-row-tablet-column-layout-default site-footer-row-mobile-column-layout-row ft-ro-dir-row ft-ro-collapse-normal">
							<div class="site-footer-middle-section-1 site-footer-section footer-section-inner-items-1">
								<div class="footer-widget-area legaliatech-footer__column">
									<div class="footer-widget-area-inner">
										<h2 class="legaliatech-footer__title">Legal</h2>
										<nav class="legaliatech-footer__nav" aria-label="<?php echo esc_attr__( 'Legal', 'legaliatech' ); ?>">
											<a href="#">Aviso Legal</a>
											<a href="#">Política de Privacidad</a>
											<a href="#">Política de Cookies</a>
										</nav>
									</div>
								</div>
							</div>
							<div class="site-footer-middle-section-2 site-footer-section footer-section-inner-items-1">
								<div class="footer-widget-area legaliatech-footer__column">
									<div class="footer-widget-area-inner">
										<h2 class="legaliatech-footer__title">Mapa del Sitio</h2>
										<nav class="legaliatech-footer__nav" aria-label="<?php echo esc_attr__( 'Mapa del sitio', 'legaliatech' ); ?>">
											<a href="<?php echo esc_url( home_url( '/?category_name=firma-electronica' ) ); ?>">Firma Electrónica</a>
											<a href="<?php echo esc_url( home_url( '/?category_name=gestion-de-contratos' ) ); ?>">Gestión de Contratos (CLM)</a>
											<a href="<?php echo esc_url( home_url( '/?category_name=compliance-y-riesgo' ) ); ?>">Compliance y Riesgo</a>
											<a href="<?php echo esc_url( home_url( '/?category_name=rrhh-y-control-laboral' ) ); ?>">RRHH y Control Laboral</a>
										</nav>
									</div>
								</div>
							</div>
							<div class="site-footer-middle-section-3 site-footer-section footer-section-inner-items-1">
								<div class="footer-widget-area legaliatech-footer__column">
									<div class="footer-widget-area-inner">
										<h2 class="legaliatech-footer__title">Transparencia</h2>
										<p>Legaliatech ofrece análisis independientes. Algunos enlaces de esta web son de afiliado, lo que nos permite recibir una comisión si adquieres un software a través de ellos, sin ningún coste adicional para ti.</p>
										<h2 class="legaliatech-footer__title legaliatech-footer__contact-title">Contacta con nosotros</h2>
										<a href="mailto:contacto@legaliatech.com">contacto@legaliatech.com</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="site-bottom-footer-wrap site-footer-row-container site-footer-focus-item site-footer-row-layout-standard site-footer-row-tablet-layout-default site-footer-row-mobile-layout-default">
				<div class="site-footer-row-container-inner">
					<div class="site-container">
						<div class="site-bottom-footer-inner-wrap site-footer-row site-footer-row-columns-1 site-footer-row-column-layout-row site-footer-row-tablet-column-layout-default site-footer-row-mobile-column-layout-row">
							<div class="site-footer-bottom-section-1 site-footer-section footer-section-inner-items-1">
								<div class="footer-widget-area site-info legaliatech-footer__bottom">
									<div class="footer-widget-area-inner site-info-inner">
										<p>© 2026 Legaliatech. Todos los derechos reservados.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<?php do_action( 'kadence_after_footer' ); ?>
</div><!-- #wrapper -->
<?php do_action( 'kadence_after_wrapper' ); ?>

<?php wp_footer(); ?>
</body>
</html>
