<?php
/**
 * Era E-Bike — Modern Diagnostic Systems Slider for Homepage (.uagb-block-2c62fc60).
 *
 * Shortcode: [era_systems_slider]
 *
 * @package EraEbikeTweaks
 * @author  Yurii Hnatiuk <wejderd1@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Era_Ebike_Systems_Slider {

	/**
	 * Register shortcode.
	 */
	public static function init(): void {
		add_shortcode( 'era_systems_slider', array( __CLASS__, 'render_shortcode' ) );
	}

	/**
	 * Render modern 3-card autoplay + interactive diagnostic systems slider.
	 */
	public static function render_shortcode(): string {
		$js_path = plugin_dir_path( dirname( __FILE__ ) ) . 'assets/js/eraebike-systems-slider.js';
		$js_url  = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/eraebike-systems-slider.js';
		$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '2.3.0';
		wp_enqueue_script( 'eraebike-systems-slider-js', $js_url, array(), $js_ver, true );

		$uploads     = content_url( '/uploads/' );
		$service_url = home_url( '/serwis-rowerow-i-naprawa/' );

		$systems = array(
			array(
				'badge' => 'Interfejs oryginalny',
				'name'  => 'BOSCH',
				'logo'  => $uploads . '2026/01/bosh-service-150x113.png',
				'title' => 'Diagnostyka systemów Bosch',
				'desc'  => 'Szybkie wykrywanie błędów, aktualizacja oprogramowania i precyzyjna analiza silnika oraz baterii. Obsługujemy najnowsze i starsze generacje napędów BOSCH.',
			),
			array(
				'badge' => 'Konfiguracja & update',
				'name'  => 'MAHLE X35',
				'logo'  => $uploads . '2026/01/mahle-gmbh-vector-logo-1-300x167.png',
				'title' => 'Diagnostyka systemów Mahle X35',
				'desc'  => 'Kontrola silnika, baterii i elektroniki w lekkich napędach miejskich i szosowych. Zapewniamy dokładną analizę, konfigurację i aktualizację systemu.',
			),
			array(
				'badge' => 'Parowanie & BMS',
				'name'  => 'ION Technology',
				'logo'  => $uploads . '2026/01/ion-150x113.png',
				'title' => 'Kompleksowa diagnostyka systemów ION',
				'desc'  => 'Sprawdzamy stan baterii, sterowników i komunikację systemową. Pomagamy w parowaniu podzespołów i przywróceniu pełnej sprawności e-roweru.',
			),
			array(
				'badge' => 'Diagnostyka & baterie',
				'name'  => 'PANASONIC',
				'logo'  => $uploads . '2026/01/about-panasonic-logo-blue-150x120.avif',
				'title' => 'Profesjonalna diagnostyka Panasonic',
				'desc'  => 'Kontrola silnika, baterii oraz komunikacji systemowej w napędach 26V, 36V i GX Ultimate. Skuteczna identyfikacja usterek i bezpieczna obsługa.',
			),
			array(
				'badge' => 'Gazelle Innergy',
				'name'  => 'GAZELLE',
				'logo'  => $uploads . '2026/01/pngfind.com-gazelle-png-5319326-300x60.png',
				'title' => 'Diagnostyka rowerów Gazelle',
				'desc'  => 'Precyzyjna kontrola elektroniki, napędu i baterii. Diagnostyka przy użyciu specjalistycznego interfejsu, wykrywanie usterek oraz regeneracja baterii.',
			),
			array(
				'badge' => 'Czujniki Halla & serwis',
				'name'  => 'BAFANG',
				'logo'  => '',
				'title' => 'Diagnostyka i naprawa Bafang',
				'desc'  => 'Naprawa silników centralnych i w piaście, wymiana czujników Halla, przekładni i łożysk oraz konfiguracja sterowników i wyświetlaczy.',
			),
			array(
				'badge' => 'PWseries & SyncDrive',
				'name'  => 'YAMAHA',
				'logo'  => '',
				'title' => 'Serwis i diagnostyka Yamaha',
				'desc'  => 'Kontrola czujników Zero Cadence, łożysk, gniazd ładowania, wiązek oraz kondycji akumulatorów w napędach Yamaha i Giant SyncDrive.',
			),
		);

		ob_start();
		?>
		<div class="era-sys-slider-wrap" data-era-sys-slider>
			<div class="era-sys-head">
				<div>
					<span class="era-sys-eyebrow">Specjalistyczny serwis · Era E-Bike</span>
					<h2 class="era-sys-title">Diagnostyka komputerowa systemów e-bike</h2>
				</div>
				<div class="era-sys-actions">
					<a href="<?php echo esc_url( $service_url ); ?>" class="era-sys-service-link">Zobacz serwis &rarr;</a>
					<div class="era-sys-nav">
						<button type="button" class="era-sys-btn" data-sys-prev aria-label="Poprzedni system">&#8592;</button>
						<button type="button" class="era-sys-btn" data-sys-next aria-label="Następny system">&#8594;</button>
					</div>
				</div>
			</div>

			<div class="era-sys-viewport">
				<div class="era-sys-track" data-sys-track>
					<?php foreach ( $systems as $sys ) : ?>
						<article class="era-sys-card" data-sys-slide>
							<div class="era-sys-card-top">
								<span class="era-sys-badge"><?php echo esc_html( $sys['badge'] ); ?></span>
							</div>

							<div class="era-sys-logo-box">
								<?php if ( '' !== $sys['logo'] ) : ?>
									<img src="<?php echo esc_url( $sys['logo'] ); ?>" alt="<?php echo esc_attr( $sys['title'] ); ?>" loading="lazy" />
								<?php else : ?>
									<div class="era-sys-text-logo">
										<span class="era-sys-bolt" aria-hidden="true">&#9889;</span>
										<span><?php echo esc_html( $sys['name'] ); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<h3 class="era-sys-card-title"><?php echo esc_html( $sys['title'] ); ?></h3>
							<p class="era-sys-card-desc"><?php echo esc_html( $sys['desc'] ); ?></p>

							<a href="<?php echo esc_url( $service_url ); ?>" class="era-sys-card-link">
								Szczegóły diagnostyki <span aria-hidden="true">&rarr;</span>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="era-sys-dots" data-sys-dots aria-label="Nawigacja slajdera systemów"></div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
