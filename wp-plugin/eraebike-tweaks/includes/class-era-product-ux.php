<?php
/**
 * Era E-Bike — Product Availability UX (On-Order & Out-of-Stock) + Safe ASCII Media Filename Sanitizer.
 *
 * @package EraEbikeTweaks
 * @author  Yurii Hnatiuk <wejderd1@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Era_Ebike_Product_UX {

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		// 1. Safe ASCII filename sanitizer for all new media uploads (prevents 404s from Chinese/non-ASCII names).
		add_filter( 'sanitize_file_name', array( __CLASS__, 'sanitize_upload_filename' ), 10, 1 );

		// 2. Single product notices for "Na zamówienie" and "Brak w magazynie".
		add_action( 'woocommerce_before_add_to_cart_form', array( __CLASS__, 'render_on_order_notice' ), 10 );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_out_of_stock_box' ), 31 );

		// 3. Clean status badges on catalog cards.
		add_action( 'woocommerce_before_shop_loop_item_title', array( __CLASS__, 'render_catalog_status_badge' ), 9 );
	}

	/**
	 * Transliterate & strip non-ASCII characters (Chinese, Cyrillic, spaces, symbols) from uploaded filenames.
	 */
	public static function sanitize_upload_filename( string $filename ): string {
		$info = pathinfo( $filename );
		$ext  = isset( $info['extension'] ) && '' !== $info['extension'] ? '.' . strtolower( preg_replace( '/[^a-zA-Z0-9]/', '', $info['extension'] ) ) : '';
		$name = isset( $info['filename'] ) ? (string) $info['filename'] : '';

		// Transliterate Polish/European accents first.
		if ( function_exists( 'remove_accents' ) ) {
			$name = remove_accents( $name );
		}

		// Replace any remaining non-ASCII / unsafe characters with hyphens.
		$clean = strtolower( (string) preg_replace( '/[^a-zA-Z0-9_-]+/', '-', $name ) );
		$clean = trim( (string) preg_replace( '/-+/', '-', $clean ), '-_' );

		// If original name was purely Chinese/non-ASCII (e.g. 黑色1.jpg -> "1" or ""), generate a clean readable prefix.
		if ( '' === $clean || preg_match( '/^\d+$/', $clean ) ) {
			$hash  = substr( md5( $filename . microtime( true ) ), 0, 6 );
			$clean = 'era-media-' . ( '' !== $clean ? $clean . '-' : '' ) . $hash;
		}

		return $clean . $ext;
	}

	/**
	 * Detect whether a WooCommerce product is sold "Na zamówienie" (backorder, tag, or description keyword).
	 */
	public static function is_on_order_product( WC_Product $product ): bool {
		if ( ! $product->is_in_stock() ) {
			return false;
		}

		if ( $product->is_on_backorder( 1 ) || 'onbackorder' === $product->get_stock_status() ) {
			return true;
		}

		if ( has_term( array( 'na-zamowienie', 'na zamówienie', 'na_zamowienie' ), 'product_tag', $product->get_id() ) ) {
			return true;
		}

		$combined = $product->get_short_description() . ' ' . $product->get_description();
		if ( false !== stripos( $combined, 'na zamówienie' ) || false !== stripos( $combined, 'na zamowienie' ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Render clean "Na zamówienie" info box above Add to Cart button.
	 */
	public static function render_on_order_notice(): void {
		global $product;
		if ( ! ( $product instanceof WC_Product ) || ! self::is_on_order_product( $product ) ) {
			return;
		}
		?>
		<div class="era-order-notice" role="note" aria-label="Informacja o produkcie na zamówienie">
			<div class="era-order-notice-head">
				<span class="era-status-pill era-status-pill--order">Na zamówienie</span>
				<strong>Sprowadzany pod klienta</strong>
			</div>
			<p class="era-order-notice-text">
				Ten model realizujemy na indywidualne zamówienie. Przed zakupem zadzwoń do nas, aby potwierdzić aktualny termin dostawy i dostępny kolor.
			</p>
			<a href="tel:+48500610137" class="era-order-call-link">
				📞 Zapytaj o dostępność i kolor: 500 610 137
			</a>
		</div>
		<?php
	}

	/**
	 * Render helpful "Wyprzedany / Brak w magazynie" box with CTA to in-stock bikes (preserves SEO traffic!).
	 */
	public static function render_out_of_stock_box(): void {
		global $product;
		if ( ! ( $product instanceof WC_Product ) || $product->is_in_stock() ) {
			return;
		}

		$catalog_url = home_url( '/product-category/rowery/' );
		if ( has_term( 'rowery-uzywane', 'product_cat', $product->get_id() ) ) {
			$catalog_url = home_url( '/product-category/rowery/rowery-uzywane/' );
		} elseif ( has_term( 'rowery-nowe', 'product_cat', $product->get_id() ) ) {
			$catalog_url = home_url( '/product-category/rowery/rowery-nowe/' );
		}
		?>
		<div class="era-oos-box" role="status" aria-label="Produkt chwilowo niedostępny">
			<div class="era-oos-head">
				<span class="era-status-pill era-status-pill--oos">Brak w magazynie</span>
				<strong>Ten model został już sprzedany</strong>
			</div>
			<p class="era-oos-text">
				Ten konkretny egzemplarz nie jest aktualnie dostępny, ale mamy w salonie inne sprawdzone rowery elektryczne gotowe od ręki!
			</p>
			<div class="era-oos-actions">
				<a href="<?php echo esc_url( $catalog_url ); ?>" class="era-oos-btn-primary">
					Zobacz dostępne rowery &rarr;
				</a>
				<a href="tel:+48500610137" class="era-oos-btn-secondary">
					📞 Zapytaj o podobny: 500 610 137
				</a>
			</div>
		</div>
		<?php
	}

	/**
	 * Render compact status pill on catalog cards for "Na zamówienie" or "Wyprzedany".
	 */
	public static function render_catalog_status_badge(): void {
		global $product;
		if ( ! ( $product instanceof WC_Product ) ) {
			return;
		}

		if ( ! $product->is_in_stock() ) {
			echo '<span class="era-card-badge era-card-badge--oos">Wyprzedany</span>';
		} elseif ( self::is_on_order_product( $product ) ) {
			echo '<span class="era-card-badge era-card-badge--order">Na zamówienie</span>';
		}
	}
}
