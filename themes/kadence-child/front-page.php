<?php
/**
 * Front page template for the Legaliatech home page.
 *
 * @package legaliatech
 */

namespace Kadence;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

kadence()->print_styles( 'kadence-content' );

/**
 * Keep Kadence hero hook available for compatibility with the parent theme.
 */
do_action( 'kadence_hero_header' );

$current_year = wp_date( 'Y' );
$blog_page_id = (int) get_option( 'page_for_posts' );
$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/blog/' );

$software_categories = array(
	array(
		'label'       => 'Firma Electrónica',
		'slug'        => 'firma-electronica',
		'description' => 'Certificar acuerdos, enviar presupuestos y cerrar ventas a distancia con validez legal.',
	),
	array(
		'label'       => 'Gestión de Contratos (CLM)',
		'slug'        => 'gestion-de-contratos',
		'description' => 'Centralizar la redacción, negociación y archivo de todos los documentos legales de la empresa.',
	),
	array(
		'label'       => 'Compliance y Riesgo',
		'slug'        => 'compliance-y-riesgo',
		'description' => 'Cumplir con normativas obligatorias como el Canal de Denuncias, adaptación RGPD o prevención de blanqueo.',
	),
	array(
		'label'       => 'RRHH y Control Laboral',
		'slug'        => 'rrhh-y-control-laboral',
		'description' => 'Gestionar el registro horario obligatorio, control de ausencias y firma de nóminas.',
	),
);

$trust_items = array(
	array(
		'icon_url' => '/wp-content/uploads/2026/05/logo-check.webp',
		'title'    => 'Análisis 100% Independientes',
	),
	array(
		'icon_url' => '/wp-content/uploads/2026/05/logo-check.webp',
		'title'    => sprintf( 'Actualizado en %s', $current_year ),
	),
	array(
		'icon_url' => '/wp-content/uploads/2026/05/logo-check.webp',
		'title'    => 'Metodología de Prueba Real',
	),
);

$featured_query = new \WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'category_name'       => 'top',
	)
);
?>
<div id="primary" class="content-area">
	<div class="content-container site-container">
		<main id="main" class="site-main legaliatech-front-page">
			<?php
			/**
			 * Hook for content placed before the main content area.
			 */
			do_action( 'kadence_before_main_content' );
			?>

			<section class="hero-search">
				<div class="hero-search__container legaliatech-shell">
					<div class="hero-search__content">
						<h1 class="hero-search__title">Comparador de Firma Electrónica para Pymes</h1>
						<p class="hero-search__subtitle">Encuentra el software de firma digital y gestión documental perfecto. Compara precios, funciones y protege los acuerdos de tu empresa.</p>
						<div class="hero-search__form">
							<?php get_search_form(); ?>
						</div>
					</div>
					<div class="hero-search__circles" aria-hidden="true">
						<span class="hero-search__circle hero-search__circle--primary"></span>
						<span class="hero-search__circle hero-search__circle--secondary"></span>
						<img class="hero-search__logo-mark" src="/wp-content/uploads/2026/05/legaliatech-logox800.webp" alt="" width="512" height="512" decoding="async" fetchpriority="high">
					</div>
					<div class="trust-band" aria-label="<?php echo esc_attr__( 'Trust signals', 'legaliatech' ); ?>">
						<div class="trust-band__container">
							<?php foreach ( $trust_items as $trust_item ) : ?>
								<div class="trust-band__item">
									<img class="trust-band__icon" src="<?php echo esc_url( $trust_item['icon_url'] ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
									<h3 class="trust-band__title"><?php echo esc_html( $trust_item['title'] ); ?></h3>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
				<div class="lt-row-layout-bottom-sep lt-row-sep-type-crvli" aria-hidden="true">
					<svg viewBox="0 0 1000 100" preserveAspectRatio="none">
						<path d="M1000,0c0,0 -420.987,98 -650,98c-229.013,0 -350,-98 -350,-98l0,100l1000,0l0,-100Z"></path>
					</svg>
				</div>
			</section>

			<section class="top-reviews">
				<div class="top-reviews__container legaliatech-shell">
					<div class="top-reviews__heading">
						<h2 class="top-reviews__title">Comparativas Destacadas</h2>
					</div>
					<div class="top-reviews__grid">
						<?php if ( $featured_query->have_posts() ) : ?>
							<?php
							while ( $featured_query->have_posts() ) :
								$featured_query->the_post();
								?>
								<article <?php post_class( 'top-reviews__card entry content-bg loop-entry' ); ?>>
									<?php if ( has_post_thumbnail() ) : ?>
										<a aria-hidden="true" tabindex="-1" role="presentation" class="post-thumbnail kadence-thumbnail-ratio-2-3" href="<?php the_permalink(); ?>">
											<div class="post-thumbnail-inner">
												<?php the_post_thumbnail( 'medium_large' ); ?>
											</div>
										</a>
									<?php endif; ?>
									<div class="entry-content-wrap">
										<header class="entry-header">
											<div class="entry-taxonomies">
												<span class="category-links term-links category-style-normal">
													<?php echo wp_kses_post( get_the_category_list( ' | ' ) ); ?>
												</span>
											</div>
											<h2 class="entry-title">
												<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
											</h2>
											<div class="entry-meta entry-meta-divider-dot">
												<span class="posted-by">
													<span class="meta-label">Por</span>
													<span class="author vcard"><?php the_author_posts_link(); ?></span>
												</span>
												<span class="posted-on">
													<time class="entry-date published" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
												</span>
											</div>
										</header>
										<div class="entry-summary">
											<p><?php echo esc_html( get_the_excerpt() ); ?></p>
										</div>
										<footer class="entry-footer">
											<div class="entry-actions">
												<p class="more-link-wrap">
													<a href="<?php the_permalink(); ?>" class="post-more-link">
														Leer más<span class="screen-reader-text"> <?php the_title(); ?></span>
													</a>
												</p>
											</div>
										</footer>
									</div>
								</article>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php else : ?>
							<p class="top-reviews__empty">No hay comparativas disponibles.</p>
						<?php endif; ?>
					</div>
					<div class="top-reviews__blog-link-wrap">
						<h3 class="top-reviews__blog-link-title">
							<a class="top-reviews__blog-link" href="<?php echo esc_url( $blog_url ); ?>">Ir al Blog -&gt;</a>
						</h3>
					</div>
				</div>
			</section>

			<section class="software-categories">
				<div class="lt-row-layout-top-sep lt-row-sep-type-crvri" aria-hidden="true">
					<svg viewBox="0 0 1000 100" preserveAspectRatio="none">
						<path d="M1000,0c0,0 -120.987,98 -350,98c-229.013,0 -650,-98 -650,-98l0,100l1000,0l0,-100Z"></path>
					</svg>
				</div>
				<div class="software-categories__container legaliatech-shell">
					<h2 class="software-categories__title">Explora por Solución</h2>
					<p class="software-categories__summary">Selecciona el área legal o administrativa que necesitas digitalizar en tu negocio y compara las mejores herramientas del mercado.</p>
					<div class="software-categories__links">
						<?php foreach ( $software_categories as $software_category ) : ?>
							<?php
							$category_term = get_category_by_slug( $software_category['slug'] );
							$category_url  = $category_term instanceof \WP_Term
								? get_category_link( $category_term->term_id )
								: add_query_arg( 'category_name', $software_category['slug'], home_url( '/' ) );
							?>
							<a class="software-categories__link" href="<?php echo esc_url( $category_url ); ?>">
								<span class="software-categories__link-title"><?php echo esc_html( $software_category['label'] ); ?></span>
								<span class="software-categories__link-text"><?php echo esc_html( $software_category['description'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="lt-row-layout-bottom-sep lt-row-sep-type-crvli" aria-hidden="true">
					<svg viewBox="0 0 1000 100" preserveAspectRatio="none">
						<path d="M1000,0c0,0 -420.987,98 -650,98c-229.013,0 -350,-98 -350,-98l0,100l1000,0l0,-100Z"></path>
					</svg>
				</div>
			</section>

			<section class="home-seo-block legaliatech-shell">
				<div class="home-seo-block__content">
					<h2>¿Por qué confiar en las comparativas de Legaliatech?</h2>
					<p>En Legaliatech analizamos software legal y administrativo con un enfoque práctico para pymes, despachos y equipos que necesitan tomar decisiones de compra con información clara. Nuestra metodología parte de una <strong>revisión independiente de cada herramienta</strong>, valorando aspectos como facilidad de uso, cobertura funcional, condiciones comerciales, soporte, seguridad, documentación disponible y adecuación a necesidades reales de negocio.</p>
					<p>Siempre que es posible, realizamos pruebas directas de usabilidad para entender cómo se comporta cada solución en tareas habituales: configuración inicial, envío de documentos, gestión de usuarios, control de permisos, trazabilidad, generación de evidencias y acceso a reportes. No nos limitamos a reproducir mensajes comerciales de los proveedores; <strong>contrastamos funcionalidades, límites de los planes y fricciones</strong> que pueden aparecer durante el uso diario.</p>
					<p>Nuestro criterio editorial es independiente. Podemos utilizar enlaces de afiliado en algunos análisis, pero <strong>no aceptamos pagos para alterar rankings</strong>, modificar valoraciones o recomendar una herramienta por encima de otra sin justificación técnica. Las posiciones y conclusiones se basan en criterios editoriales propios y en la utilidad real que cada producto puede aportar a una empresa. El objetivo es que el lector pueda comparar opciones con contexto, identificar riesgos antes de contratar y elegir la solución más adecuada para su tamaño, sector y nivel de madurez digital.</p>
				</div>
				<div class="home-seo-block__media" aria-hidden="true">
					<img src="/wp-content/uploads/2026/05/LegaliaTech.png" alt="" loading="lazy" decoding="async">
				</div>
			</section>

			<?php
			/**
			 * Hook for content placed after the main content area.
			 */
			do_action( 'kadence_after_main_content' );
			?>
		</main><!-- #main -->
	</div>
</div><!-- #primary -->
<?php
get_footer();
