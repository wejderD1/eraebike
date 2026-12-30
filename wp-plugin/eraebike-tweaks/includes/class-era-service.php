<?php
/**
 * Era E-Bike — Service Page Ending (Variant C: Services + Repair Form + Photo Gallery with Lightbox).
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

	const RECIPIENT_EMAIL = 'wsukiennik89@gmail.com';

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'handle_form_submission' ) );
		add_shortcode( 'era_service_ending', array( __CLASS__, 'render_service_ending' ) );
	}

	/**
	 * Handle repair inquiry form submission safely (nonce + honeypot + wp_mail + PRG redirect).
	 */
	public static function handle_form_submission(): void {
		if ( ! isset( $_POST['era_service_form_submit'] ) ) {
			return;
		}

		if ( ! isset( $_POST['era_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['era_service_nonce'] ) ), 'era_service_inquiry' ) ) {
			return;
		}

		// Anti-spam honeypot field (must stay empty).
		if ( ! empty( $_POST['era_website_hp'] ) ) {
			return;
		}

		$name    = isset( $_POST['era_name'] ) ? sanitize_text_field( wp_unslash( $_POST['era_name'] ) ) : '';
		$phone   = isset( $_POST['era_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['era_phone'] ) ) : '';
		$brand   = isset( $_POST['era_brand'] ) ? sanitize_text_field( wp_unslash( $_POST['era_brand'] ) ) : '';
		$system  = isset( $_POST['era_system'] ) ? sanitize_text_field( wp_unslash( $_POST['era_system'] ) ) : '';
		$message = isset( $_POST['era_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['era_message'] ) ) : '';

		$redirect_base = wp_get_referer() ? remove_query_arg( 'era_sent', wp_get_referer() ) : home_url( '/serwis-rowerow-i-naprawa/' );

		if ( '' === $phone || '' === $message ) {
			wp_safe_redirect( add_query_arg( 'era_sent', 'error', $redirect_base ) . '#era-service-form' );
			exit;
		}

		$subject = sprintf( '[Era E-Bike Serwis] Zgłoszenie: %s (%s)', $brand ?: 'Rower e-bike', $system ?: 'system nieznany' );
		$body    = "Nowe zgłoszenie ze strony Serwis Rowerów (eraebike.com.pl):\n\n";
		$body   .= "Imię: " . ( $name ?: 'Nie podano' ) . "\n";
		$body   .= "Telefon: " . $phone . "\n";
		$body   .= "Marka roweru: " . ( $brand ?: 'Nie podano' ) . "\n";
		$body   .= "System napędu: " . ( $system ?: 'Nie podano' ) . "\n\n";
		$body   .= "Opis usterki:\n" . $message . "\n";

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		$sent    = wp_mail( self::RECIPIENT_EMAIL, $subject, $body, $headers );

		wp_safe_redirect( add_query_arg( 'era_sent', $sent ? 'ok' : 'mail_fail', $redirect_base ) . '#era-service-form' );
		exit;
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
	 * Shortcode [era_service_ending] — Variant C (Services + Repair Form + Multi-Photo Gallery + Brand Logos + Parts CTA).
	 */
	public static function render_service_ending( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'extra_photos' => '',
			),
			(array) $atts,
			'era_service_ending'
		);

		$js_path = plugin_dir_path( dirname( __FILE__ ) ) . 'assets/js/eraebike-service.js';
		$js_url  = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/eraebike-service.js';
		$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '2.2.0';
		wp_enqueue_script( 'eraebike-service-js', $js_url, array(), $js_ver, true );

		$photos       = self::get_gallery_photos( (string) $atts['extra_photos'] );
		$uploads_base = content_url( '/uploads/' );
		$sent_status  = isset( $_GET['era_sent'] ) ? sanitize_key( wp_unslash( $_GET['era_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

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
		<div class="era-srv-wrap">
			<!-- 1. GŁÓWNY BLOK WARIANT C: Usługi (lewa) + Formularz zgłoszenia (prawa) -->
			<section class="era-srv-main-grid" aria-label="Zakres napraw i formularz zgłoszenia">
				<div class="era-srv-col-left">
					<div class="era-srv-card">
						<span class="era-srv-eyebrow">Zakres prac warsztatowych</span>
						<h2 class="era-srv-title">Kompleksowy serwis elektroniki, silników i mechaniki e-bike</h2>
						<p class="era-srv-lead">
							Diagnozujemy i naprawiamy konkretne podzespoły zamiast od razu wymieniać cały napęd.
							Posiadamy oryginalne interfejsy diagnostyczne oraz wieloletnie doświadczenie z rowerami z Holandii, Niemiec i Szwajcarii.
						</p>

						<ul class="era-srv-feature-list">
							<li>
								<span class="era-srv-dot" aria-hidden="true"></span>
								<div>
									<strong>Diagnostyka i konfiguracja systemów e-bike:</strong>
									<span>ION, Gazelle Innergy, Bosch, Bafang, Panasonic, Yamaha, Shimano, Mahle, Stromer, Flyer (odczyt błędów, aktualizacje, parowanie baterii i sterowników).</span>
								</div>
							</li>
							<li class="is-highlight">
								<span class="era-srv-dot" aria-hidden="true"></span>
								<div>
									<strong>Naprawa silników elektrycznych i wymiana czujników Halla:</strong>
									<span>Silnik szarpie, przerywa lub przestał wspomagać? Otwieramy silniki, wymieniamy <strong>czujniki Halla</strong>, łożyska, przekładnie i uszczelnienia — płacisz ułamek ceny nowego silnika!</span>
								</div>
							</li>
							<li>
								<span class="era-srv-dot" aria-hidden="true"></span>
								<div>
									<strong>Kalibracja i konfiguracja przekładni Enviolo / NuVinci:</strong>
									<span>Kalibracja interfejsem serwisowym (także AUTOMATiQ), kontrola manetki i przewodów, konfiguracja po wymianie sterownika, silnika lub baterii.</span>
								</div>
							</li>
							<li>
								<span class="era-srv-dot" aria-hidden="true"></span>
								<div>
									<strong>Diagnostyka, naprawa i regeneracja baterii:</strong>
									<span>Test pojemności pod obciążeniem, serwis elektroniki BMS, regeneracja na markowych ogniwach oraz sprawdzenie ładowarek.</span>
								</div>
							</li>
							<li>
								<span class="era-srv-dot" aria-hidden="true"></span>
								<div>
									<strong>Naprawa rowerów wszystkich popularnych marek + mechanika:</strong>
									<span>Batavus, Sparta, Gazelle, Koga, Giant, Stromer, Riese &amp; Müller, Flyer, KTM, Cube, Victoria, Kettler i inne · hamulce hydrauliczne, paski karbonowe, koła, przeglądy sezonowe oraz wypożyczalnia.</span>
								</div>
							</li>
						</ul>
					</div>

					<div class="era-srv-contact-strip">
						<div>
							<div class="era-srv-strip-label">Stacjonarnie w Radomsku · lub wysyłkowo (silniki i baterie)</div>
							<div class="era-srv-strip-addr">97-500 Radomsko, ul. Brzeźnicka 454/458 · NIP: 7722286423</div>
							<div class="era-srv-strip-mail">E-mail: <a href="mailto:wsukiennik89@gmail.com">wsukiennik89@gmail.com</a> · Pon–Pt 9:00–17:00, Sob 9:00–13:00</div>
						</div>
						<a href="tel:+48509372212" class="era-srv-call-cta">📞 509 372 212</a>
					</div>
				</div>

				<!-- Prawa kolumna: Działający formularz zgłoszenia -->
				<div class="era-srv-col-right" id="era-service-form">
					<div class="era-srv-form-card">
						<span class="era-srv-form-pill">Bezpłatna wstępna konsultacja</span>
						<h3 class="era-srv-form-title">Zgłoś rower do serwisu</h3>
						<p class="era-srv-form-sub">
							Opisz krótko objawy — oddzwonimy i podpowiemy, jak najlepiej to naprawić oraz podamy orientacyjny termin.
						</p>

						<?php if ( 'ok' === $sent_status ) : ?>
							<div class="era-srv-alert era-srv-alert--ok">
								<strong>Dziękujemy!</strong> Twoje zgłoszenie zostało wysłane do serwisu. Oddzwonimy najszybciej jak to możliwe.
							</div>
						<?php elseif ( 'error' === $sent_status ) : ?>
							<div class="era-srv-alert era-srv-alert--err">
								Uzupełnij proszę <strong>numer telefonu</strong> oraz <strong>opis usterki</strong>.
							</div>
						<?php elseif ( 'mail_fail' === $sent_status ) : ?>
							<div class="era-srv-alert era-srv-alert--err">
								Nie udało się wysłać wiadomości przez serwer pocztowy — zadzwoń proszę bezpośrednio: <a href="tel:+48509372212"><strong>509 372 212</strong></a>.
							</div>
						<?php endif; ?>

						<form method="post" action="#era-service-form" class="era-srv-form">
							<?php wp_nonce_field( 'era_service_inquiry', 'era_service_nonce' ); ?>
							<input type="text" name="era_website_hp" value="" tabindex="-1" autocomplete="off" class="era-hp-field" aria-hidden="true" />

							<div class="era-form-field">
								<label for="era_name">Twoje imię</label>
								<input type="text" id="era_name" name="era_name" placeholder="np. Marek" />
							</div>

							<div class="era-form-field">
								<label for="era_phone">Numer telefonu *</label>
								<input type="tel" id="era_phone" name="era_phone" required placeholder="np. 600 123 456" />
							</div>

							<div class="era-form-row-2">
								<div class="era-form-field">
									<label for="era_brand">Marka roweru</label>
									<input type="text" id="era_brand" name="era_brand" placeholder="np. Gazelle, Batavus..." />
								</div>

								<div class="era-form-field">
									<label for="era_system">System napędu</label>
									<select id="era_system" name="era_system">
										<option value="">Wybierz system…</option>
										<option value="ION">ION (Batavus / Sparta / Koga)</option>
										<option value="Gazelle Innergy">Gazelle Innergy</option>
										<option value="Bosch">Bosch eBike</option>
										<option value="Bafang">Bafang</option>
										<option value="Panasonic">Panasonic</option>
										<option value="Yamaha">Yamaha / Giant SyncDrive</option>
										<option value="Shimano">Shimano Steps</option>
										<option value="Enviolo / NuVinci">Przekładnia Enviolo / NuVinci</option>
										<option value="Stromer / Mahle / Inny">Stromer / Mahle / Inny</option>
									</select>
								</div>
							</div>

							<div class="era-form-field">
								<label for="era_message">Opis usterki / objawów *</label>
								<textarea id="era_message" name="era_message" rows="4" required placeholder="Np. silnik przerywa przy ruszaniu, błąd czujnika Halla, słaby zasięg baterii, kalibracja Enviolo..."></textarea>
							</div>

							<button type="submit" name="era_service_form_submit" value="1" class="era-srv-submit-btn">
								Wyślij zgłoszenie do serwisu &rarr;
							</button>
							<p class="era-srv-form-note">Wycena naprawy zawsze przed rozpoczęciem prac — zero ukrytych kosztów.</p>
						</form>
					</div>
				</div>
			</section>

			<!-- 2. GALERIA WIELU ZDJĘĆ Z SERWISU I SALONU (z powiększaniem Lightbox!) -->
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

			<!-- 3. OBSŁUGIWANE MARKI (prawdziwe logotypy + nazwy) -->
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

			<!-- 4. CZYSTY PASEK CZĘŚCI DO E-BIKE (zamiast starych zduplikowanych kafelków 1 PRODUKT) -->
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
