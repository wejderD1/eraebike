<?php
/**
 * Plugin Name: Era E-Bike — Store & UX Tweaks
 * Plugin URI:  https://eraebike.com.pl
 * Description: Spójny wygląd Jasny Nordic + zieleń marki Era E-Bike (#8CC63F) dla Astry i WooCommerce: pasek sortowania i filtr marek, szerszy katalog, slajder nowości, Trust Badges, czysta stopka i mobilny pasek kontaktu.
 * Version:     2.5.0
 * Author:      Yurii Hnatiuk
 * Author URI:  https://github.com/wejderD1
 * Text Domain: eraebike-tweaks
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load E-Bike News CPT, Meta Tags Box, 10 default articles & 3-card slider ([era_news_slider]).
require_once plugin_dir_path( __FILE__ ) . 'includes/class-era-news.php';
Era_Ebike_News::init();

// Load Service Page Ending (Hero + myStromer + Services + Multi-Photo Gallery [era_service_ending]).
require_once plugin_dir_path( __FILE__ ) . 'includes/class-era-service.php';
Era_Ebike_Service::init();

// Load Homepage Diagnostic Systems Slider ([era_systems_slider] for .uagb-block-2c62fc60).
require_once plugin_dir_path( __FILE__ ) . 'includes/class-era-systems-slider.php';
Era_Ebike_Systems_Slider::init();

// Load Technical & Local SEO Module (Rank Math filters, category H1, canonical/noindex, alt fallback, Service JSON-LD).
require_once plugin_dir_path( __FILE__ ) . 'includes/class-era-seo.php';
Era_Ebike_SEO::init();

// Load Product Availability UX ("Na zamówienie", "Brak w magazynie") & Safe ASCII Upload Filename Sanitizer.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-era-product-ux.php';
Era_Ebike_Product_UX::init();

/**
 * 1. Load scoped CSS fixes (no global font/color overrides).
 */
add_action( 'wp_enqueue_scripts', 'eraebike_tweaks_enqueue_styles', 99 );
function eraebike_tweaks_enqueue_styles(): void {
	$css_path = plugin_dir_path( __FILE__ ) . 'assets/css/eraebike-tweaks.css';
	$css_url  = plugin_dir_url( __FILE__ ) . 'assets/css/eraebike-tweaks.css';
	$version  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '2.5.0';

	wp_enqueue_style( 'eraebike-tweaks', $css_url, array(), $version );
}

/**
 * 2. Basic security hardening: remove WordPress version meta tag from <head>.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * 3. Known e-bike brands dictionary (slug => Display Name).
 *    Automatically matched against product titles (and product_brand / pa_marka if present).
 *
 * @return array<string, string>
 */
function eraebike_get_known_bike_brands(): array {
	return array(
		'batavus'      => 'Batavus',
		'gazelle'      => 'Gazelle',
		'koga'         => 'Koga',
		'sparta'       => 'Sparta',
		'stromer'      => 'Stromer',
		'flyer'        => 'Flyer',
		'ktm'          => 'KTM',
		'cannondale'   => 'Cannondale',
		'giant'        => 'Giant',
		'cube'         => 'Cube',
		'kalkhoff'     => 'Kalkhoff',
		'stella'       => 'Stella',
		'cortina'      => 'Cortina',
		'trek'         => 'Trek',
		'haibike'      => 'Haibike',
		'riese-muller' => 'Riese & Müller',
		'scott'        => 'Scott',
		'pegasus'      => 'Pegasus',
		'victoria'     => 'Victoria',
		'winora'       => 'Winora',
		'kettler'      => 'Kettler',
		'bulls'        => 'Bulls',
		'specialized'  => 'Specialized',
		'merida'       => 'Merida',
		'romet'        => 'Romet',
		'kross'        => 'Kross',
		'ecobike'      => 'Ecobike',
		'qwic'         => 'QWIC',
		'union'        => 'Union',
		'bianchi'      => 'Bianchi',
		'focus'        => 'Focus',
		'ghost'        => 'Ghost',
		'lapierre'     => 'Lapierre',
		'orbea'        => 'Orbea',
		'stevens'      => 'Stevens',
		'bergamont'    => 'Bergamont',
		'diamant'      => 'Diamant',
		'hercules'     => 'Hercules',
		'raleigh'      => 'Raleigh',
		'moustache'    => 'Moustache',
		'conway'       => 'Conway',
		'fischer'      => 'Fischer',
		'prophete'     => 'Prophete',
		'vanmoof'      => 'VanMoof',
		'veloretti'    => 'Veloretti',
		'engwe'        => 'ENGWE',
		'fiido'        => 'Fiido',
		'eleglide'     => 'Eleglide',
		'samebike'     => 'Samebike',
		'duotts'       => 'Duotts',
		'ridstar'      => 'Ridstar',
		'lankeleisi'   => 'Lankeleisi',
		'jobobike'     => 'Jobobike',
		'lovelec'      => 'Lovelec',
		'overfly'      => 'Overfly',
		'geobike'      => 'Geobike',
		'crussis'      => 'Crussis',
		'himo'         => 'HIMO',
		'ado'          => 'ADO',
	);
}

/**
 * Get validated active brand slug from query string (?era_brand=...).
 */
function eraebike_get_active_brand(): string {
	if ( empty( $_GET['era_brand'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '';
	}

	$slug   = sanitize_title( wp_unslash( $_GET['era_brand'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$brands = eraebike_get_known_bike_brands();

	return isset( $brands[ $slug ] ) ? $slug : '';
}

/**
 * Build SQL pattern match terms for a brand slug.
 *
 * @param string $slug Brand slug.
 * @return string[]
 */
function eraebike_get_brand_match_terms( string $slug ): array {
	if ( 'riese-muller' === $slug ) {
		return array( 'riese', 'müller', 'muller' );
	}
	$brands = eraebike_get_known_bike_brands();
	return isset( $brands[ $slug ] ) ? array( $brands[ $slug ] ) : array();
}

/**
 * Filter WooCommerce main product query when ?era_brand= is active.
 */
add_action( 'pre_get_posts', 'eraebike_apply_brand_query_flag', 20 );
function eraebike_apply_brand_query_flag( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! ( $query->is_post_type_archive( 'product' ) || $query->is_tax( get_object_taxonomies( 'product' ) ) ) ) {
		return;
	}

	$brand = eraebike_get_active_brand();
	if ( '' !== $brand ) {
		$query->set( 'era_active_brand', $brand );
	}
}

add_filter( 'posts_where', 'eraebike_filter_posts_where_by_brand', 20, 2 );
function eraebike_filter_posts_where_by_brand( string $where, WP_Query $query ): string {
	$brand = (string) $query->get( 'era_active_brand' );
	if ( '' === $brand ) {
		return $where;
	}

	global $wpdb;
	$terms = eraebike_get_brand_match_terms( $brand );
	if ( empty( $terms ) ) {
		return $where;
	}

	$clauses = array();
	foreach ( $terms as $term ) {
		$like      = '%' . $wpdb->esc_like( $term ) . '%';
		$clauses[] = $wpdb->prepare( "{$wpdb->posts}.post_title LIKE %s", $like );
	}

	if ( ! empty( $clauses ) ) {
		$where .= ' AND (' . implode( ' OR ', $clauses ) . ')';
	}

	return $where;
}

/**
 * Detect available bike brands & counts in the current WooCommerce archive (ignoring active brand filter).
 *
 * @return array<string, array{name: string, count: int}>
 */
function eraebike_get_archive_brand_counts(): array {
	$args = array(
		'post_type'              => 'product',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	);

	$queried = get_queried_object();
	if ( $queried instanceof WP_Term && ! empty( $queried->taxonomy ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => $queried->taxonomy,
				'field'    => 'term_id',
				'terms'    => array( (int) $queried->term_id ),
			),
		);
	}

	$query = new WP_Query( $args );
	if ( empty( $query->posts ) ) {
		return array();
	}

	$known  = eraebike_get_known_bike_brands();
	$counts = array();

	foreach ( $query->posts as $post_obj ) {
		$title = (string) $post_obj->post_title;
		foreach ( $known as $slug => $label ) {
			$terms = eraebike_get_brand_match_terms( $slug );
			foreach ( $terms as $term ) {
				$pattern = '/(?<![\p{L}\p{N}])' . preg_quote( $term, '/' ) . '(?![\p{L}\p{N}])/iu';
				if ( preg_match( $pattern, $title ) ) {
					if ( ! isset( $counts[ $slug ] ) ) {
						$counts[ $slug ] = array(
							'name'  => $label,
							'count' => 0,
						);
					}
					$counts[ $slug ]['count']++;
					break;
				}
			}
		}
	}

	// Sort by count descending, then alphabetically.
	uasort(
		$counts,
		static function ( array $a, array $b ): int {
			if ( $a['count'] === $b['count'] ) {
				return strcasecmp( $a['name'], $b['name'] );
			}
			return $b['count'] <=> $a['count'];
		}
	);

	return $counts;
}

/**
 * Build current archive base URL without pagination (/page/N/).
 */
function eraebike_get_current_archive_base_url(): string {
	$queried = get_queried_object();
	if ( $queried instanceof WP_Term ) {
		$link = get_term_link( $queried );
		if ( ! is_wp_error( $link ) ) {
			return (string) $link;
		}
	}

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return (string) wc_get_page_permalink( 'shop' );
	}

	return home_url( '/' );
}

/**
 * 4. Replace default WooCommerce result count & ordering bar with unified Top Toolbar
 *    (Brand Filter + Sorting right above the product grid).
 */
add_action( 'wp', 'eraebike_setup_shop_toolbar' );
function eraebike_setup_shop_toolbar(): void {
	if ( ! function_exists( 'is_woocommerce' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
		return;
	}

	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	add_action( 'woocommerce_before_shop_loop', 'eraebike_render_shop_toolbar', 20 );
}

function eraebike_render_shop_toolbar(): void {
	global $wp_query;

	$total        = (int) $wp_query->found_posts;
	$per_page     = (int) $wp_query->get( 'posts_per_page' );
	$current_page = max( 1, (int) get_query_var( 'paged' ) );
	$first        = ( $per_page * $current_page ) - $per_page + 1;
	$last         = min( $total, $per_page * $current_page );

	$brands       = eraebike_get_archive_brand_counts();
	$active_brand = eraebike_get_active_brand();
	$base_url     = eraebike_get_current_archive_base_url();

	// Preserve current query params (e.g. orderby, min_price, max_price) except paged.
	$preserved_params = array();
	foreach ( array( 'orderby', 'min_price', 'max_price', 's' ) as $param ) {
		if ( isset( $_GET[ $param ] ) && '' !== $_GET[ $param ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$preserved_params[ $param ] = sanitize_text_field( wp_unslash( $_GET[ $param ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}

	$current_orderby = $preserved_params['orderby'] ?? (string) get_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
	$orderby_options = array(
		'date'       => 'Sortuj: najnowsze',
		'price'      => 'Cena: od najniższej',
		'price-desc' => 'Cena: od najwyższej',
		'popularity' => 'Popularność',
		'menu_order' => 'Domyślne sortowanie',
	);

	$show_brands = count( $brands ) >= 2 || '' !== $active_brand;
	?>
	<div class="era-shop-toolbar" role="region" aria-label="Filtrowanie i sortowanie produktów">
		<div class="era-toolbar-top">
			<div class="era-toolbar-summary">
				<?php if ( 0 === $total ) : ?>
					<span>Brak produktów spełniających kryteria</span>
				<?php elseif ( $total <= $per_page || -1 === $per_page ) : ?>
					<span>Pokazano wszystkie <strong><?php echo esc_html( (string) $total ); ?></strong> produktów</span>
				<?php else : ?>
					<span>Wyświetlanie <strong><?php echo esc_html( $first . '–' . $last ); ?></strong> z <strong><?php echo esc_html( (string) $total ); ?></strong> wyników</span>
				<?php endif; ?>

				<?php if ( '' !== $active_brand && isset( $brands[ $active_brand ] ) ) : ?>
					<?php $reset_url = add_query_arg( $preserved_params, $base_url ); ?>
					<a class="era-active-filter-chip" href="<?php echo esc_url( $reset_url ); ?>">
						Marka: <?php echo esc_html( $brands[ $active_brand ]['name'] ); ?> &times;
					</a>
				<?php endif; ?>
			</div>

			<form class="era-toolbar-controls" method="get" action="<?php echo esc_url( $base_url ); ?>">
				<?php if ( $show_brands ) : ?>
					<label class="era-control-group">
						<span class="era-control-label">Marka</span>
						<select name="era_brand" class="era-select" onchange="this.form.submit()">
							<option value="">Wszystkie marki</option>
							<?php foreach ( $brands as $slug => $data ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $active_brand, $slug ); ?>>
									<?php echo esc_html( $data['name'] . ' (' . $data['count'] . ')' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</label>
				<?php endif; ?>

				<label class="era-control-group">
					<span class="era-control-label">Sortowanie</span>
					<select name="orderby" class="era-select" onchange="this.form.submit()">
						<?php foreach ( $orderby_options as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current_orderby, $key ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>

				<?php
				foreach ( array( 'min_price', 'max_price', 's' ) as $hidden_key ) {
					if ( isset( $preserved_params[ $hidden_key ] ) ) {
						printf(
							'<input type="hidden" name="%s" value="%s" />',
							esc_attr( $hidden_key ),
							esc_attr( $preserved_params[ $hidden_key ] )
						);
					}
				}
				?>
				<noscript><button type="submit" class="button">Zastosuj</button></noscript>
			</form>
		</div>

		<?php if ( $show_brands ) : ?>
			<div class="era-brand-pills" role="navigation" aria-label="Filtruj według marki roweru">
				<?php $all_url = add_query_arg( $preserved_params, $base_url ); ?>
				<a class="era-brand-pill <?php echo '' === $active_brand ? 'is-active' : ''; ?>" href="<?php echo esc_url( $all_url ); ?>">
					Wszystkie
				</a>
				<?php foreach ( $brands as $slug => $data ) : ?>
					<?php
					$pill_params              = $preserved_params;
					$pill_params['era_brand'] = $slug;
					$pill_url                 = add_query_arg( $pill_params, $base_url );
					?>
					<a class="era-brand-pill <?php echo $active_brand === $slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( $pill_url ); ?>">
						<?php echo esc_html( $data['name'] ); ?>
						<span class="era-brand-count"><?php echo esc_html( (string) $data['count'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * 5. Trust Badges under "Add to Cart" on single WooCommerce product pages.
 */
add_action( 'woocommerce_after_add_to_cart_form', 'eraebike_tweaks_product_trust_badges', 15 );
function eraebike_tweaks_product_trust_badges(): void {
	?>
	<div class="era-trust-badges" aria-label="Gwarancje i korzyści sklepu Era E-Bike">
		<div class="era-trust-item">
			<span class="era-trust-icon" aria-hidden="true">&#10003;</span>
			<div>
				<strong>Przegląd przed wysyłką</strong>
				<span>Sprawdzony sprzęt i wsparcie po zakupie</span>
			</div>
		</div>
		<div class="era-trust-item">
			<span class="era-trust-icon" aria-hidden="true">&#9881;</span>
			<div>
				<strong>Własny serwis e-bike</strong>
				<span>Diagnostyka Bosch, Shimano, ION, Mahle</span>
			</div>
		</div>
		<div class="era-trust-item">
			<span class="era-trust-icon" aria-hidden="true">%</span>
			<div>
				<strong>10 rat 0% BNP Paribas</strong>
				<span>Wygodne finansowanie zakupu roweru</span>
			</div>
		</div>
		<div class="era-trust-item">
			<span class="era-trust-icon" aria-hidden="true">&#128274;</span>
			<div>
				<strong>Bezpieczne płatności i dostawa</strong>
				<span>BLIK, Przelewy24, InPost · 14 dni na zwrot</span>
			</div>
		</div>
	</div>
	<?php
}

/**
 * 6. Standalone shortcode [era_payment_badges] for Astra Footer HTML/Widget block.
 */
add_shortcode( 'era_payment_badges', 'eraebike_tweaks_payment_badges_shortcode' );
function eraebike_tweaks_payment_badges_shortcode(): string {
	$badges = array(
		'BLIK',
		'Przelewy24',
		'BNP Paribas 10×0%',
		'InPost Paczkomaty',
		'Kurier',
	);

	ob_start();
	?>
	<div class="era-payment-badges" aria-label="Obsługiwane metody płatności i dostawy">
		<?php foreach ( $badges as $label ) : ?>
			<span class="era-badge-pill"><?php echo esc_html( $label ); ?></span>
		<?php endforeach; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * 7. Replace broken Astra footer widgets with a clean, balanced 3-column Era E-Bike footer.
 */
add_action( 'wp', 'eraebike_replace_astra_footer', 20 );
function eraebike_replace_astra_footer(): void {
	if ( is_admin() ) {
		return;
	}
	remove_all_actions( 'astra_footer' );
	add_action( 'astra_footer', 'eraebike_render_clean_footer' );
}

function eraebike_render_clean_footer(): void {
	$year = (string) wp_date( 'Y' );
	?>
	<footer id="colophon" class="site-footer era-footer" role="contentinfo">
		<div class="era-footer-inner">
			<div class="era-footer-grid">
				<!-- Kolumna 1: Marka + Płatności -->
				<div class="era-footer-col">
					<div class="era-footer-brand">ERA <span>E-BIKE</span></div>
					<p class="era-footer-desc">
						Markowe rowery elektryczne z Holandii, Niemiec, Szwajcarii i Anglii.
						Sprzedaż, części zamienne, diagnostyka komputerowa oraz profesjonalny serwis i regeneracja baterii.
					</p>
					<?php echo eraebike_tweaks_payment_badges_shortcode(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<!-- Kolumna 2: Kontakt i godziny -->
				<div class="era-footer-col">
					<h3 class="era-footer-col-title">Kontakt i serwis</h3>
					<ul class="era-footer-contact-list">
						<li>
							<span class="era-fc-label">Adres:</span>
							<a href="https://maps.google.com/?q=Brze%C5%BAnicka+454%2F458,+97-500+Radomsko" target="_blank" rel="noopener noreferrer">
								97-500 Radomsko, ul. Brzeźnicka 454/458
							</a>
						</li>
						<li>
							<span class="era-fc-label">Sklep:</span>
							<a href="tel:+48500610137">500 610 137</a>
						</li>
						<li>
							<span class="era-fc-label">Serwis:</span>
							<a href="tel:+48509372212">509 372 212</a>
						</li>
						<li>
							<span class="era-fc-label">E-mail:</span>
							<a href="mailto:sukiennik900@gmail.com">sukiennik900@gmail.com</a>
						</li>
					</ul>
					<div class="era-footer-hours">
						<strong>Godziny otwarcia:</strong>
						<span>Poniedziałek – Piątek: 9:00 – 17:00</span>
						<span>Sobota: 9:00 – 13:00</span>
					</div>
				</div>

				<!-- Kolumna 3: Pomoc i informacje prawne -->
				<div class="era-footer-col">
					<h3 class="era-footer-col-title">Pomoc i informacje prawne</h3>
					<ul class="era-footer-links-list">
						<li><a href="<?php echo esc_url( home_url( '/regulamin-sklepu/' ) ); ?>">Regulamin sklepu</a></li>
						<li><a href="<?php echo esc_url( home_url( '/polityka-prywatnosci/' ) ); ?>">Polityka prywatności</a></li>
						<li><a href="<?php echo esc_url( home_url( '/polityka-cookies/' ) ); ?>">Polityka cookies</a></li>
						<li><a href="<?php echo esc_url( home_url( '/zgloszenie-reklamacyjne/' ) ); ?>">Zgłoszenie reklamacyjne</a></li>
						<li><a href="<?php echo esc_url( home_url( '/formularz-odstapienia-od-zawartej-umowy/' ) ); ?>">Formularz odstąpienia od umowy</a></li>
					</ul>
				</div>
			</div>

			<div class="era-footer-bottom">
				<span>Copyright &copy; <?php echo esc_html( $year ); ?> Era E-Bike · Wszystkie prawa zastrzeżone</span>
				<span class="era-footer-systems">Serwis: Bosch · Shimano · ION · Gazelle · Bafang · Mahle · Panasonic · Stromer</span>
			</div>
		</div>
	</footer>
	<?php
}

/**
 * 8. Replace WooCommerce sidebar "Przydatne linki" widget (nav_menu-7) with Sezonowy Ogród Radomsko partner card.
 */
add_filter( 'widget_display_callback', 'eraebike_replace_useful_links_widget', 10, 3 );
function eraebike_replace_useful_links_widget( $instance, WP_Widget $widget, array $args ) {
	if ( ! is_array( $instance ) ) {
		return $instance;
	}

	$title     = isset( $instance['title'] ) ? trim( (string) $instance['title'] ) : '';
	$is_target = ( 'nav_menu-7' === $widget->id ) || ( 'nav_menu' === $widget->id_base && 0 === strcasecmp( $title, 'Przydatne linki' ) );

	if ( $is_target && function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		echo eraebike_get_sezonowy_ogrod_banner_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return false;
	}

	return $instance;
}

add_shortcode( 'era_partner_sezonowy_ogrod', 'eraebike_get_sezonowy_ogrod_banner_html' );
function eraebike_get_sezonowy_ogrod_banner_html(): string {
	ob_start();
	?>
	<aside class="widget era-partner-ad" aria-label="Polecany partner: Sezonowy Ogród Radomsko">
		<div class="era-partner-ad-top">
			<span class="era-partner-ad-pill">Polecamy · Radomsko</span>
			<span class="era-partner-ad-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
			</span>
		</div>
		<h3 class="era-partner-ad-title">Sezonowy Ogród</h3>
		<p class="era-partner-ad-tagline">Sklep ogrodniczy · Radomsko</p>
		<p class="era-partner-ad-desc">
			Żyjemy w zgodzie z naturą — rośliny, nasiona, nawozy oraz sprawdzone akcesoria do Twojego ogrodu.
		</p>
		<ul class="era-partner-ad-list">
			<li>Rośliny, nasiona i nawozy</li>
			<li>Narzędzia i wyposażenie ogrodu</li>
			<li>Wygodne zakupy online</li>
		</ul>
		<a class="era-partner-ad-btn" href="https://sezonowy-ogrod.pl/" target="_blank" rel="noopener noreferrer">
			Odwiedź sezonowy-ogrod.pl &rarr;
		</a>
	</aside>
	<?php
	return (string) ob_get_clean();
}

/**
 * 9. Sticky mobile quick-call bar (< 768px), automatically hidden on Cart & Checkout.
 */
add_action( 'wp_footer', 'eraebike_tweaks_mobile_call_bar' );
function eraebike_tweaks_mobile_call_bar(): void {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
		return;
	}
	?>
	<div class="era-mobile-call-bar" role="navigation" aria-label="Szybki kontakt telefoniczny">
		<a class="era-call-btn era-call-btn--primary" href="tel:+48500610137">
			Sklep · 500 610 137
		</a>
		<a class="era-call-btn era-call-btn--secondary" href="tel:+48509372212">
			Serwis · 509 372 212
		</a>
	</div>
	<?php
}
