<?php
/**
 * Era E-Bike — Complete Service Page (Preserved Hero + myStromer + Services + 6-Photo Gallery with Lightbox + Brands + Parts).
 *
 * Shortcode: [era_service_ending] or [era_service_ending extra_photos="123,124"]
 *
 * @package EraEbikeTweaks
 * @author  Yurii Hnatiuk <wejderd1@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Era_Ebike_Service {

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_shortcode( 'era_service_ending', array( __CLASS__, 'render_service_page' ) );
	}

	/**
	 * Build gallery items using verified real photos already on eraebike.com.pl + optional WP media IDs.
	 *
	 * @param string $extra_ids Comma-separated WordPress attachment IDs.
	 * @return array<int, array{url: string, caption: string, tag: string}>
	 */
	private static function get_gallery_photos( string $extra_ids = '' ): array {
		$uploads_base = content_url( '/uploads/' );

		$photos = array(
			array(
				'url'     => $uploads_base . '2025/02/IMG_4509-780x500-1.webp',
				'tag'     => 'DIAGNOSTYKA',
				'caption' => 'Komputerowa diagnostyka e-bike (DCU 220 / Accell Entry) na żywo w naszym warsztacie',
			),
			array(
				'url'     => $uploads_base . '2025/02/IMG_4506-scaled-1.webp',
				'tag'     => 'SYSTEM ION',
				'caption' => 'Oryginalny interfejs diagnostyczny ION Technology — parowanie i konfiguracja baterii',
			),
			array(
				'url'     => $uploads_base . '2025/04/IMG_20250407_155258-1024x766.jpg',
				'tag'     => 'ENVIOLO / NUVINCI',
				'caption' => 'Kalibracja i konfiguracja przekładni bezstopniowych Enviolo AUTOMATiQ / NuVinci',
			),
			array(
				'url'     => $uploads_base . '2025/02/IMG_4478-scaled-1.webp',
				'tag'     => 'SALON I SERWIS',
				'caption' => 'Nasz stacjonarny salon i serwis rowerów elektrycznych w Radomsku (ul. Brzeźnicka 454/458)',
			),
			array(
				'url'     => $uploads_base . '2025/02/IMG_4491-1152x1536-1.webp',
				'tag'     => 'MARKOWE E-BIKE',
				'caption' => 'Serwis rowerów z Holandii i Niemiec — Gazelle, Batavus, Sparta, Koga, Victoria, Kalkhoff',
			),
			array(
				'url'     => $uploads_base . '2025/02/IMG_4502-1152x1536-1.webp',
				'tag'     => 'KOMPLEKSOWA OBSŁUGA',
				'caption' => 'Przeglądy sezonowe, hamulce, koła i elektronika — także rowery kompaktowe i składane',
			),
		);

		if ( '' !== trim( $extra_ids ) ) {
			$ids = array_filter( array_map( 'absint', explode( ',', $extra_ids ) ) );
			foreach ( $ids as $att_id ) {
				$url = wp_get_attachment_image_url( $att_id, 'large' );
				if ( $url ) {
					$caption  = wp_get_attachment_caption( $att_id ) ?: get_the_title( $att_id );
					$photos[] = array(
						'url'     => (string) $url,
						'tag'     => 'REALIZACJA',
						'caption' => (string) $caption,
					);
				}
			}
		}

		return $photos;
	}

	/**
	 * Shortcode [era_service_ending] — Complete Service Page (Hero + myStromer + Services + Multi-Photo Gallery + Brands + Parts).
	 */
	public static function render_service_page( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'extra_photos' => '',
			),
			(array) $atts,
			'era_service_ending'
		);

		$js_path = plugin_dir_path( dirname( __FILE__ ) ) . 'assets/js/eraebike-service.js';
		$js_url  = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/eraebike-service.js';
		$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '2.2.1';
		wp_enqueue_script( 'eraebike-service-js', $js_url, array(), $js_ver, true );

		$photos       = self::get_gallery_photos( (string) $atts['extra_photos'] );
		$uploads_base = content_url( '/uploads/' );
		$hero_bg      = $uploads_base . '2025/02/IMG_4478-scaled-1.webp';
		$stromer_logo = $uploads_base . '2025/01/mystromer_logo_sw_pos_rgb.webp';

		$brand_logos = array(
			array( 'name' => 'Batavus',  'url' => $uploads_base . '2025/02/Batavus-logo-16FB79C08D-seeklogo.com_.webp' ),
			array( 'name' => 'Koga',     'url' => $uploads_base . '2025/02/koga-logo.webp' ),
			array( 'name' => 'Stromer',  'url' => $uploads_base . '2025/02/mystromer_logo_sw.webp' ),
			array( 'name' => 'KTM',      'url' => $uploads_base . '2025/02/ktm-bike-industries-logo-41D074BEA8-seeklogo.com_.webp' ),
			array( 'name' => 'Kettler',  'url' => $uploads_base . '2025/02/logo_kettler.webp' ),
			array( 'name' => 'Hercules', 'url' => $uploads_base . '2025/02/hercules-logo-desktop.webp' ),
			array( 'name' => 'Victoria', 'url' => $uploads_base . '2025/02/logo-victoria.png.webp' ),
			array( 'name' => 'Prophete', 'url' => $uploads_base . '2025/02/logo-by-prophete.webp' ),
		);

		ob_start();
		?>
		<div class="era-srv-page">
			<!-- 1. GÓRNY HERO (z miejscem na przezroczyste menu Astry — nic nie nachodzi!) -->
			<section class="era-srv-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');" aria-label="Serwis rowerów elektrycznych Era E-Bike">
				<div class="era-srv-hero-overlay"></div>
				<div class="era-srv-hero-inner">
					<span class="era-srv-hero-pill">Serwis i diagnostyka e-bike · Radomsko</span>
					<h1 class="era-srv-hero-title">SERWIS ROWERÓW</h1>
					<p class="era-srv-hero-systems">
						BOSCH · ION · GAZELLE INNERGY · BAFANG · PANASONIC · YAMAHA · MAHLE · ANANDA · FLYER · STROMER · SHIMANO
					</p>
					<p class="era-srv-hero-addr">
						97-500 Radomsko, ul. Brzeźnicka 454/458 · Tel. serwis: <a href="tel:+48509372212">509 372 212</a>
					</p>
				</div>
			</section>

			<!-- 2. AUTORYZOWANY SERWIS I SPRZEDAWCA ROWERÓW (myStromer — dopasowany do Jasnego Nordiku) -->
			<section class="era-srv-stromer-band" aria-label="Autoryzowany serwis i sprzedawca rowerów Stromer">
				<div class="era-srv-stromer-inner">
					<div class="era-srv-stromer-left">
						<span class="era-srv-eyebrow">Autoryzowany partner</span>
						<h2 class="era-srv-stromer-title">Autoryzowany serwis i sprzedawca rowerów</h2>
						<div class="era-srv-stromer-tags">
							<span>✓ Serwis</span>
							<span>✓ Sprzedaż</span>
							<span>✓ Diagnostyka</span>
							<span>✓ Konsultacja</span>
						</div>
					</div>
					<div class="era-srv-stromer-right">
						<img src="<?php echo esc_url( $stromer_logo ); ?>" alt="myStromer — autoryzowany serwis rowerów" class="era-srv-stromer-logo" />
						<a href="https://www.stromerbike.com/" target="_blank" rel="noopener noreferrer" class="era-srv-stromer-btn">
							Strona Stromera &rarr;
						</a>
					</div>
				</div>
			</section>

			<!-- 3. GŁÓWNA ZAWARTOŚĆ (JASNY NORDIC + #8CC63F, BEZ FORMULARZA) -->
			<div class="era-srv-wrap">
				<!-- Pasek szybkiego kontaktu -->
				<div class="era-srv-contact-strip">
					<div>
						<div class="era-srv-strip-label">Stacjonarnie w Radomsku · lub wysyłkowo (silniki i baterie)</div>
						<div class="era-srv-strip-addr">97-500 Radomsko, ul. Brzeźnicka 454/458 · NIP: 7722286423</div>
						<div class="era-srv-strip-mail">
							E-mail: <a href="mailto:wsukiennik89@gmail.com">wsukiennik89@gmail.com</a> · Pon–Pt 9:00–17:00, Sob 9:00–13:00
						</div>
					</div>
					<a href="tel:+48509372212" class="era-srv-call-cta">📞 Serwis: 509 372 212</a>
				</div>

				<!-- Zakres prac warsztatowych (pełna szerokość — 2 kolumny kart) -->
				<section class="era-srv-card" aria-label="Zakres prac warsztatowych">
					<span class="era-srv-eyebrow">Zakres prac warsztatowych</span>
					<h2 class="era-srv-title">Kompleksowy serwis elektroniki, silników i mechaniki e-bike</h2>
					<p class="era-srv-lead">
						Diagnozujemy i naprawiamy konkretne podzespoły zamiast od razu wymieniać cały napęd.
						Posiadamy oryginalne interfejsy diagnostyczne oraz wieloletnie doświadczenie z rowerami z Holandii, Niemiec i Szwajcarii.
					</p>

					<ul class="era-srv-feature-grid">
						<li>
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Diagnostyka i konfiguracja systemów e-bike</strong>
								<span>ION, Gazelle Innergy, Bosch, Bafang, Panasonic, Yamaha, Shimano, Mahle, Stromer, Flyer (odczyt błędów, aktualizacje, parowanie baterii i sterowników).</span>
							</div>
						</li>
						<li class="is-highlight">
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Wymiana czujników Halla i naprawa silników</strong>
								<span>Silnik szarpie, przerywa lub nie wspomaga? Otwieramy silniki, wymieniamy <strong>czujniki Halla</strong>, łożyska, przekładnie i uszczelnienia — płacisz ułamek ceny nowego silnika!</span>
							</div>
						</li>
						<li>
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Kalibracja i konfiguracja przekładni Enviolo / NuVinci</strong>
								<span>Kalibracja interfejsem serwisowym (także AUTOMATiQ), kontrola manetki i przewodów, konfiguracja po wymianie sterownika, silnika lub baterii.</span>
							</div>
						</li>
						<li>
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Diagnostyka, naprawa i regeneracja baterii</strong>
								<span>Test pojemności pod obciążeniem, serwis elektroniki BMS, regeneracja na markowych ogniwach oraz sprawdzenie ładowarek.</span>
							</div>
						</li>
						<li>
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Naprawa rowerów różnych marek</strong>
								<span>Batavus, Sparta, Gazelle, Koga, Giant, Stromer, Riese &amp; Müller, Flyer, KTM, Cube, Victoria, Kettler, Hercules i inne.</span>
							</div>
						</li>
						<li>
							<span class="era-srv-dot" aria-hidden="true"></span>
							<div>
								<strong>Pełny serwis mechaniczny + wypożyczalnia</strong>
								<span>Przeglądy sezonowe, hamulce hydrauliczne, paski karbonowe Gates, wymiana napędu, centrowanie kół, ogumienie e-bike oraz wypożyczalnia.</span>
							</div>
						</li>
					</ul>
				</section>

				<!-- GALERIA WIELU ZDJĘĆ Z SERWISU I SALONU (z Lightboxem!) -->
				<section class="era-srv-gallery-section" aria-label="Galeria zdjęć z serwisu Era E-Bike">
					<div class="era-srv-section-head">
						<div>
							<span class="era-srv-eyebrow">Zobacz nasz warsztat i sprzęt diagnostyczny</span>
							<h2 class="era-srv-title">Galeria z serwisu Era E-Bike</h2>
						</div>
						<span class="era-srv-gallery-hint">Kliknij zdjęcie, aby powiększyć</span>
					</div>

					<div class="era-srv-gallery-grid" data-era-gallery>
						<?php foreach ( $photos as $i => $photo ) : ?>
							<figure class="era-srv-photo-card">
								<button
									type="button"
									class="era-srv-photo-btn"
									data-era-lightbox-open
									data-index="<?php echo esc_attr( (string) $i ); ?>"
									data-src="<?php echo esc_url( $photo['url'] ); ?>"
									data-caption="<?php echo esc_attr( $photo['caption'] ); ?>"
									aria-label="<?php echo esc_attr( 'Powiększ zdjęcie: ' . $photo['caption'] ); ?>"
								>
									<img src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['caption'] ); ?>" loading="lazy" />
									<span class="era-srv-photo-tag"><?php echo esc_html( $photo['tag'] ); ?></span>
								</button>
								<figcaption class="era-srv-photo-caption"><?php echo esc_html( $photo['caption'] ); ?></figcaption>
							</figure>
						<?php endforeach; ?>
					</div>
				</section>

				<!-- OBSŁUGIWANE MARKI -->
				<section class="era-srv-brands-section" aria-label="Serwisowane marki rowerów elektrycznych">
					<div class="era-srv-brands-head">
						<span class="era-srv-eyebrow">Sprawdzone doświadczenie</span>
						<h3 class="era-srv-brands-title">Naprawiamy rowery elektryczne wiodących europejskich marek</h3>
					</div>
					<div class="era-srv-logos-grid">
						<?php foreach ( $brand_logos as $logo ) : ?>
							<div class="era-srv-logo-tile" title="<?php echo esc_attr( $logo['name'] ); ?>">
								<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( 'Serwis rowerów ' . $logo['name'] ); ?>" loading="lazy" />
							</div>
						<?php endforeach; ?>
					</div>
					<div class="era-srv-more-brands">
						Oraz wiele innych marek: <strong>Gazelle · Sparta · Giant · Riese &amp; Müller · Flyer · Cube · Kalkhoff · Stella · Cortina · Haibike</strong>
					</div>
				</section>

				<!-- CZYSTY PASEK CZĘŚCI DO E-BIKE -->
				<section class="era-srv-parts-strip" aria-label="Części zamienne do rowerów elektrycznych">
					<div>
						<span class="era-srv-eyebrow">Sklep z częściami na miejscu i online</span>
						<h3 class="era-srv-parts-title">Szukasz części zamiennych do swojego e-bike’a?</h3>
						<div class="era-srv-parts-links">
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/czesci-do-rowerow-elektrycznych-czesci/baterie/' ) ); ?>">Baterie</a>
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/czesci-do-rowerow-elektrycznych-czesci/ladowarki/' ) ); ?>">Ładowarki</a>
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/czesci-do-rowerow-elektrycznych-czesci/silniki/' ) ); ?>">Silniki</a>
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/czesci-do-rowerow-elektrycznych-czesci/wyswietlacze/' ) ); ?>">Wyświetlacze</a>
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/elementy-napedu/' ) ); ?>">Elementy napędu</a>
							<a href="<?php echo esc_url( home_url( '/product-category/czesci/opony-detki/' ) ); ?>">Opony i dętki</a>
						</div>
					</div>
					<a href="<?php echo esc_url( home_url( '/product-category/czesci/' ) ); ?>" class="era-srv-parts-cta">
						Wszystkie części &rarr;
					</a>
				</section>
			</div>
		</div>

		<!-- Lightbox do powiększania zdjęć z galerii -->
		<div class="era-lightbox" data-era-lightbox hidden role="dialog" aria-modal="true" aria-label="Podgląd zdjęcia z serwisu">
			<div class="era-lightbox-backdrop" data-era-lb-close></div>
			<div class="era-lightbox-inner">
				<button type="button" class="era-lightbox-close" data-era-lb-close aria-label="Zamknij">&times;</button>
				<button type="button" class="era-lightbox-nav era-lightbox-prev" data-era-lb-prev aria-label="Poprzednie zdjęcie">&#8592;</button>
				<figure class="era-lightbox-figure">
					<img src="" alt="" data-era-lb-img />
					<figcaption data-era-lb-caption></figcaption>
				</figure>
				<button type="button" class="era-lightbox-nav era-lightbox-next" data-era-lb-next aria-label="Następne zdjęcie">&#8594;</button>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
