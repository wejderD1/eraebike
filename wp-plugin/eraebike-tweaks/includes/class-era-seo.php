<?php
/**
 * Era E-Bike — Technical & Local SEO Module (compatible with Rank Math SEO & WooCommerce).
 *
 * Fixes:
 * 1. Removes "Archiwa " prefix from WooCommerce category titles and enriches titles.
 * 2. Fixes typo ("baterij" -> "baterii") & optimizes Title/Meta Description on Service page.
 * 3. Auto-generates rich Meta Descriptions for WooCommerce categories missing one.
 * 4. Outputs clean semantic <h1> on WooCommerce category/shop pages (which Astra banner CSS hid).
 * 5. Prevents duplicate content indexing on filtered/sorted archive URLs (?era_brand, ?orderby, ?min_price).
 * 6. Auto-fills missing image alt attributes from product/post title.
 * 7. Adds LocalBusiness + Service JSON-LD structured data on the Service page.
 *
 * @package EraEbikeTweaks
 * @author  Yurii Hnatiuk <wejderd1@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Era_Ebike_SEO {

	const SERVICE_PAGE_ID = 2279;

	/**
	 * Register SEO hooks (Rank Math + WordPress core + WooCommerce).
	 */
	public static function init(): void {
		// Titles & Descriptions (Rank Math + WP fallback).
		add_filter( 'rank_math/frontend/title', array( __CLASS__, 'filter_title' ), 20 );
		add_filter( 'rank_math/opengraph/facebook/og_title', array( __CLASS__, 'filter_title' ), 20 );
		add_filter( 'rank_math/opengraph/twitter/title', array( __CLASS__, 'filter_title' ), 20 );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'filter_title' ), 20 );

		add_filter( 'rank_math/frontend/description', array( __CLASS__, 'filter_description' ), 20 );
		add_filter( 'rank_math/opengraph/facebook/og_description', array( __CLASS__, 'filter_description' ), 20 );
		add_filter( 'rank_math/opengraph/twitter/description', array( __CLASS__, 'filter_description' ), 20 );

		// Prevent duplicate indexing on filtered/sorted catalog URLs.
		add_filter( 'rank_math/frontend/robots', array( __CLASS__, 'filter_robots' ), 20 );
		add_filter( 'rank_math/frontend/canonical', array( __CLASS__, 'filter_canonical' ), 20 );

		// Output clean semantic <h1> on WooCommerce shop & category archives.
		add_action( 'woocommerce_before_shop_loop', array( __CLASS__, 'render_archive_h1' ), 10 );

		// Auto-fill missing image alt attributes.
		add_filter( 'wp_get_attachment_image_attributes', array( __CLASS__, 'ensure_image_alt' ), 20, 3 );

		// Output Local Service JSON-LD structured data on Service page.
		add_action( 'wp_head', array( __CLASS__, 'output_service_json_ld' ), 30 );
	}

	/**
	 * Detect whether current request has filter/sort query params that shouldn't be indexed as separate URLs.
	 */
	private static function is_filtered_archive_request(): bool {
		if ( ! function_exists( 'is_woocommerce' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
			return false;
		}
		foreach ( array( 'era_brand', 'orderby', 'min_price', 'max_price', 'filter_cat', 'yith_wcan', 'add-to-cart' ) as $param ) {
			if ( isset( $_GET[ $param ] ) && '' !== $_GET[ $param ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return true;
			}
		}
		return false;
	}

	/**
	 * Optimize SEO titles across Service page and WooCommerce categories.
	 */
	public static function filter_title( string $title ): string {
		if ( is_admin() ) {
			return $title;
		}

		// Fix typo "baterij" everywhere if present.
		$title = str_ireplace( 'baterij', 'baterii', $title );

		// Dedicated SEO title for Service page (ID 2279).
		if ( is_page( self::SERVICE_PAGE_ID ) || is_page( 'serwis-rowerow-i-naprawa' ) ) {
			return 'Serwis rowerów elektrycznych Radomsko — naprawa silników, czujniki Halla, Bosch, ION | Era E-Bike';
		}

		// Remove ugly "Archiwa " prefix on WooCommerce product categories & tags.
		if ( function_exists( 'is_product_category' ) && ( is_product_category() || is_product_tag() ) ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				return sprintf( '%s — sklep Era E-Bike | Rowery elektryczne i części', $term->name );
			}
			$title = preg_replace( '/^Archiwa\s+/iu', '', $title );
		}

		return $title;
	}

	/**
	 * Optimize Meta Descriptions on Service page and auto-generate for WooCommerce categories without description.
	 */
	public static function filter_description( string $desc ): string {
		if ( is_admin() ) {
			return $desc;
		}

		// Fix typo "baterij" everywhere if present.
		$desc = str_ireplace( 'baterij', 'baterii', $desc );

		// Dedicated high-converting Meta Description for Service page.
		if ( is_page( self::SERVICE_PAGE_ID ) || is_page( 'serwis-rowerow-i-naprawa' ) ) {
			return 'Profesjonalny serwis e-bike w Radomsku: diagnostyka ION, Gazelle Innergy, Bosch, Bafang, Panasonic, Yamaha, naprawa silników, wymiana czujników Halla, kalibracja Enviolo i regeneracja baterii.';
		}

		// Auto-generate rich Meta Description for product categories that currently have empty description.
		if ( '' === trim( $desc ) && function_exists( 'is_product_category' ) && is_product_category() ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				if ( '' !== trim( $term->description ) ) {
					return wp_trim_words( wp_strip_all_tags( $term->description ), 24 );
				}
				return sprintf(
					'%s w sklepie Era E-Bike (Radomsko). Sprawdzone rowery elektryczne i części zamienne, płatności BLIK/Przelewy24, 10 rat 0%% BNP Paribas oraz własny serwis e-bike.',
					$term->name
				);
			}
		}

		return $desc;
	}

	/**
	 * Set noindex,follow on filtered/sorted WooCommerce URLs to prevent duplicate content issues.
	 *
	 * @param array<string, string> $robots Rank Math robots array.
	 * @return array<string, string>
	 */
	public static function filter_robots( array $robots ): array {
		if ( self::is_filtered_archive_request() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}

	/**
	 * Strip filter/sort query strings from canonical URL on WooCommerce archives.
	 */
	public static function filter_canonical( string $canonical ): string {
		if ( self::is_filtered_archive_request() && '' !== $canonical ) {
			return (string) remove_query_arg(
				array( 'era_brand', 'orderby', 'min_price', 'max_price', 'filter_cat', 'yith_wcan', 'add-to-cart' ),
				$canonical
			);
		}
		return $canonical;
	}

	/**
	 * Render clean semantic <h1> on WooCommerce shop & category pages (restores missing H1 for Google).
	 */
	public static function render_archive_h1(): void {
		if ( ! function_exists( 'is_woocommerce' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
			return;
		}

		$title = woocommerce_page_title( false );
		if ( '' === trim( (string) $title ) ) {
			return;
		}

		$term        = get_queried_object();
		$description = ( $term instanceof WP_Term && '' !== trim( $term->description ) )
			? wp_strip_all_tags( $term->description )
			: '';
		?>
		<header class="era-archive-header">
			<h1 class="era-archive-h1"><?php echo esc_html( (string) $title ); ?></h1>
			<?php if ( '' !== $description ) : ?>
				<p class="era-archive-desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</header>
		<?php
	}

	/**
	 * Ensure images never ship with empty alt="" (improves SEO & accessibility).
	 *
	 * @param array<string, string> $attr       Image attributes.
	 * @param WP_Post               $attachment Attachment post object.
	 * @param string|int[]          $size       Requested image size.
	 * @return array<string, string>
	 */
	public static function ensure_image_alt( array $attr, WP_Post $attachment, $size ): array {
		if ( isset( $attr['alt'] ) && '' !== trim( (string) $attr['alt'] ) ) {
			return $attr;
		}

		$fallback = '';
		if ( is_singular( 'product' ) || ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) {
			$fallback = get_the_title();
		}
		if ( '' === $fallback && ! empty( $attachment->post_title ) ) {
			$fallback = $attachment->post_title;
		}
		if ( '' === $fallback ) {
			$fallback = 'Era E-Bike — rowery elektryczne i serwis Radomsko';
		}

		$attr['alt'] = wp_strip_all_tags( (string) $fallback );
		return $attr;
	}

	/**
	 * Output rich Local Service JSON-LD structured data on the Service page for Google Local SEO.
	 */
	public static function output_service_json_ld(): void {
		if ( ! ( is_page( self::SERVICE_PAGE_ID ) || is_page( 'serwis-rowerow-i-naprawa' ) ) ) {
			return;
		}

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Serwis i naprawa rowerów elektrycznych Era E-Bike Radomsko',
			'serviceType' => 'Naprawa rowerów elektrycznych, diagnostyka e-bike, wymiana czujników Halla, regeneracja baterii',
			'url'         => home_url( '/serwis-rowerow-i-naprawa/' ),
			'areaServed'  => array(
				array(
					'@type' => 'City',
					'name'  => 'Radomsko',
				),
				array(
					'@type' => 'Country',
					'name'  => 'Polska',
				),
			),
			'provider'    => array(
				'@type'         => 'BikeStore',
				'name'          => 'Era E-Bike',
				'url'           => home_url( '/' ),
				'telephone'     => '+48509372212',
				'email'         => 'wsukiennik89@gmail.com',
				'taxID'         => '7722286423',
				'address'       => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => 'ul. Brzeźnicka 454/458',
					'addressLocality' => 'Radomsko',
					'postalCode'      => '97-500',
					'addressCountry'  => 'PL',
				),
				'openingHoursSpecification' => array(
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
						'opens'     => '09:00',
						'closes'    => '17:00',
					),
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Saturday' ),
						'opens'     => '09:00',
						'closes'    => '13:00',
					),
				),
			),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Usługi serwisowe e-bike',
				'itemListElement' => array(
					array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Diagnostyka i konfiguracja systemów ION, Gazelle Innergy, Bosch, Bafang, Panasonic, Yamaha, Shimano, Mahle' ) ),
					array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Naprawa silników elektrycznych e-bike i wymiana czujników Halla' ) ),
					array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Kalibracja i konfiguracja przekładni Enviolo / NuVinci' ) ),
					array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Diagnostyka, naprawa i regeneracja baterii e-bike' ) ),
					array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'Autoryzowany serwis rowerów Stromer oraz marek Batavus, Sparta, Gazelle, Koga, Giant, Riese & Müller' ) ),
				),
			),
		);

		echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
