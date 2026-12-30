<?php
/**
 * Era E-Bike — Custom Post Type "Nowości E-Bike", Meta Tags Box, 10 Seed Articles
 * & Modern 3-Card Interactive Slider with 3 Color Variants (dark | light | brand).
 *
 * @package EraEbikeTweaks
 * @author  Yurii Hnatiuk <wejderd1@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Era_Ebike_News {

	const POST_TYPE   = 'era_news';
	const SEED_OPTION = 'eraebike_news_seeded_v1';

	/**
	 * Register all hooks.
	 */
	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_post_type' ) );
		add_action( 'init', array( __CLASS__, 'maybe_seed_default_articles' ), 20 );
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_meta_box' ), 10, 2 );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'render_admin_column' ), 10, 2 );
		add_action( 'admin_notices', array( __CLASS__, 'render_admin_shortcode_notice' ) );
		add_action( 'admin_post_era_reseed_news', array( __CLASS__, 'handle_manual_reseed' ) );
		add_action( 'wp_head', array( __CLASS__, 'output_single_meta_tags' ), 5 );
		add_shortcode( 'era_news_slider', array( __CLASS__, 'render_slider_shortcode' ) );
	}

	/**
	 * Register Custom Post Type with dedicated WP Admin menu item.
	 */
	public static function register_post_type(): void {
		$labels = array(
			'name'               => 'Nowości E-Bike',
			'singular_name'      => 'Nowość E-Bike',
			'menu_name'          => 'Nowości E-Bike',
			'name_admin_bar'     => 'Nowość E-Bike',
			'add_new'            => 'Dodaj nowość',
			'add_new_item'       => 'Dodaj nową wiadomość E-Bike',
			'edit_item'          => 'Edytuj nowość E-Bike',
			'new_item'           => 'Nowa wiadomość E-Bike',
			'view_item'          => 'Zobacz nowość',
			'all_items'          => 'Wszystkie nowości',
			'search_items'       => 'Szukaj nowości',
			'not_found'          => 'Nie znaleziono nowości E-Bike.',
			'not_found_in_trash' => 'Brak nowości w koszu.',
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'             => $labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'menu_position'      => 26,
				'menu_icon'          => 'dashicons-megaphone',
				'has_archive'        => false,
				'rewrite'            => array( 'slug' => 'nowosci-ebike' ),
				'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			)
		);
	}

	/**
	 * Register Meta Box (Tag, Excerpt, Read Time, SEO Meta Title & Meta Description).
	 */
	public static function register_meta_boxes(): void {
		add_meta_box(
			'era_news_meta_box',
			'Ustawienia karty slajdera i Meta Tagi (SEO)',
			array( __CLASS__, 'render_meta_box' ),
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render Meta Box fields.
	 */
	public static function render_meta_box( WP_Post $post ): void {
		wp_nonce_field( 'era_news_meta_save', 'era_news_meta_nonce' );

		$tag          = (string) get_post_meta( $post->ID, '_era_news_tag', true );
		$read_time    = (string) get_post_meta( $post->ID, '_era_news_read_time', true );
		$card_excerpt = (string) get_post_meta( $post->ID, '_era_news_card_excerpt', true );
		$meta_title   = (string) get_post_meta( $post->ID, '_era_news_meta_title', true );
		$meta_desc    = (string) get_post_meta( $post->ID, '_era_news_meta_desc', true );
		?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="era_news_tag">Etykieta / Tag na karcie</label></th>
				<td>
					<input type="text" id="era_news_tag" name="era_news_tag" value="<?php echo esc_attr( $tag ); ?>" class="regular-text" placeholder="np. BOSCH, BAFANG, PANASONIC, ION, YAMAHA, ZIMA, BATERIA, SEZON, SERWIS" />
					<p class="description">Na podstawie tagu automatycznie dobierana jest ikona SVG i zakładka tematyczna w slajderze.</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="era_news_read_time">Czas czytania</label></th>
				<td>
					<input type="text" id="era_news_read_time" name="era_news_read_time" value="<?php echo esc_attr( $read_time ); ?>" class="small-text" placeholder="3 min" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="era_news_card_excerpt">Krótki opis na kartę slajdera</label></th>
				<td>
					<textarea id="era_news_card_excerpt" name="era_news_card_excerpt" rows="3" class="large-text" placeholder="2–3 zdania wyświetlane bezpośrednio na kafelku..."><?php echo esc_textarea( $card_excerpt ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="era_news_meta_title">Meta Title (SEO)</label></th>
				<td>
					<input type="text" id="era_news_meta_title" name="era_news_meta_title" value="<?php echo esc_attr( $meta_title ); ?>" class="large-text" placeholder="Opcjonalny tytuł SEO dla wyszukiwarek" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="era_news_meta_desc">Meta Description (SEO)</label></th>
				<td>
					<textarea id="era_news_meta_desc" name="era_news_meta_desc" rows="2" class="large-text" placeholder="Opcjonalny opis meta (ok. 150 znaków) dla Google"><?php echo esc_textarea( $meta_desc ); ?></textarea>
				</td>
			</tr>
		</table>
		<p class="description">
			<strong>Wskazówka:</strong> Kolejność w slajderze ustawisz w polu <em>Atrybuty strony → Kolejność</em> (mniejsza liczba = wcześniej). Możesz też dodać <em>Obrazek wyróżniający</em>.
		</p>
		<?php
	}

	/**
	 * Save Meta Box values safely.
	 */
	public static function save_meta_box( int $post_id, WP_Post $post ): void {
		if ( ! isset( $_POST['era_news_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['era_news_meta_nonce'] ) ), 'era_news_meta_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'era_news_tag'          => '_era_news_tag',
			'era_news_read_time'    => '_era_news_read_time',
			'era_news_card_excerpt' => '_era_news_card_excerpt',
			'era_news_meta_title'   => '_era_news_meta_title',
			'era_news_meta_desc'    => '_era_news_meta_desc',
		);

		foreach ( $fields as $input_key => $meta_key ) {
			if ( isset( $_POST[ $input_key ] ) ) {
				$raw   = wp_unslash( $_POST[ $input_key ] );
				$clean = ( 'era_news_card_excerpt' === $input_key || 'era_news_meta_desc' === $input_key )
					? sanitize_textarea_field( $raw )
					: sanitize_text_field( $raw );
				update_post_meta( $post_id, $meta_key, $clean );
			}
		}
	}

	/**
	 * Custom columns in WP Admin list.
	 *
	 * @param array<string, string> $columns Existing columns.
	 * @return array<string, string>
	 */
	public static function admin_columns( array $columns ): array {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['era_tag']       = 'Tag';
				$new['era_read_time'] = 'Czas';
				$new['era_order']     = 'Kolejność';
			}
		}
		return $new;
	}

	/**
	 * Render custom column values in WP Admin.
	 */
	public static function render_admin_column( string $column, int $post_id ): void {
		if ( 'era_tag' === $column ) {
			$tag = (string) get_post_meta( $post_id, '_era_news_tag', true );
			echo $tag ? '<span style="display:inline-block;padding:2px 8px;border-radius:999px;background:#0c1406;color:#8cc63f;font-weight:700;font-size:11px;">' . esc_html( $tag ) . '</span>' : '—';
		} elseif ( 'era_read_time' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, '_era_news_read_time', true ) ?: '—' );
		} elseif ( 'era_order' === $column ) {
			echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
		}
	}

	/**
	 * Helpful shortcode reminder + manual re-seed button on the CPT admin screen.
	 */
	public static function render_admin_shortcode_notice(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || self::POST_TYPE !== $screen->post_type ) {
			return;
		}

		$reseed_url = wp_nonce_url( admin_url( 'admin-post.php?action=era_reseed_news' ), 'era_reseed_news_action' );
		?>
		<div class="notice notice-info" style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 16px;">
			<div>
				<strong>Warianty kolorystyczne slajdera:</strong>
				<code>[era_news_slider theme="dark"]</code> (ciemny),
				<code>[era_news_slider theme="light"]</code> (jasny),
				<code>[era_news_slider theme="brand"]</code> (morsko-zielony gradient).
			</div>
			<a href="<?php echo esc_url( $reseed_url ); ?>" class="button button-secondary">
				Załaduj brakujące 10 przykładowych nowości
			</a>
		</div>
		<?php
	}

	/**
	 * Handle manual re-seed button click in WP Admin.
	 */
	public static function handle_manual_reseed(): void {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( 'Brak uprawnień.' );
		}
		check_admin_referer( 'era_reseed_news_action' );
		self::seed_default_articles( true );
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . self::POST_TYPE ) );
		exit;
	}

	/**
	 * Output SEO meta description on single era_news pages if set.
	 */
	public static function output_single_meta_tags(): void {
		if ( ! is_singular( self::POST_TYPE ) ) {
			return;
		}
		$desc = (string) get_post_meta( get_the_ID(), '_era_news_meta_desc', true );
		if ( '' !== $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
	}

	/**
	 * Seed 10 initial e-bike news/guide posts once.
	 */
	public static function maybe_seed_default_articles(): void {
		if ( get_option( self::SEED_OPTION ) ) {
			return;
		}
		$existing = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( empty( $existing ) ) {
			self::seed_default_articles( false );
		}
		update_option( self::SEED_OPTION, '1', false );
	}

	/**
	 * Insert 10 curated Polish e-bike articles.
	 */
	public static function seed_default_articles( bool $check_duplicates = true ): void {
		$articles = self::get_default_articles();
		$order    = 1;

		foreach ( $articles as $item ) {
			if ( $check_duplicates ) {
				$found = get_page_by_path( $item['slug'], OBJECT, self::POST_TYPE );
				if ( $found ) {
					$order++;
					continue;
				}
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_name'    => $item['slug'],
					'post_title'   => $item['title'],
					'post_excerpt' => $item['excerpt'],
					'post_content' => $item['content'],
					'menu_order'   => $order,
				)
			);

			if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
				update_post_meta( $post_id, '_era_news_tag', $item['tag'] );
				update_post_meta( $post_id, '_era_news_read_time', $item['read_time'] );
				update_post_meta( $post_id, '_era_news_card_excerpt', $item['excerpt'] );
				update_post_meta( $post_id, '_era_news_meta_title', $item['title'] . ' — Era E-Bike' );
				update_post_meta( $post_id, '_era_news_meta_desc', $item['excerpt'] );
			}
			$order++;
		}
	}

	/**
	 * 10 curated Polish articles.
	 *
	 * @return array<int, array<string, string>>
	 */
	private static function get_default_articles(): array {
		return array(
			array(
				'slug'      => 'system-bosch-ebike-diagnostyka-i-tryby',
				'tag'       => 'BOSCH',
				'read_time' => '3 min',
				'title'     => 'System Bosch eBike — jak działa, tryby jazdy i diagnostyka',
				'excerpt'   => 'Poznaj silniki Bosch Active Line, Performance Line i CX. Dowiedz się, jak działa Smart System i kiedy warto zrobić komputerową diagnostykę napędu.',
				'content'   => '<p><strong>Bosch eBike Systems</strong> to najpopularniejszy system napędowy w europejskich rowerach elektrycznych (Gazelle, Batavus, Koga, Cube, KTM). Słynie z płynnego, naturalnego wspomagania i wysokiej trwałości.</p><h4>Najpopularniejsze serie silników Bosch:</h4><ul><li><strong>Active Line / Active Line Plus</strong> — ciche i bardzo płynne napędy idealne do miasta i turystyki.</li><li><strong>Performance Line / CX</strong> — wyższy moment obrotowy (do 85 Nm) do jazdy w górach i na stromych podjazdach.</li></ul><h4>Dlaczego warto robić diagnostykę Bosch?</h4><p>W naszym serwisie Era E-Bike w Radomsku podłączamy rower do oryginalnego oprogramowania diagnostycznego Bosch — sprawdzamy realną pojemność baterii, liczbę cykli ładowania, błędy czujników oraz wgrywamy aktualne oprogramowanie.</p>',
			),
			array(
				'slug'      => 'system-bafang-silniki-centralne-i-w-piascie',
				'tag'       => 'BAFANG',
				'read_time' => '3 min',
				'title'     => 'Napęd Bafang — silniki centralne i w piaście, zalety i serwis',
				'excerpt'   => 'Bafang oferuje świetny stosunek mocy do ceny i otwarty ekosystem części zamiennych. Sprawdź, na co zwrócić uwagę przy eksploatacji silników serii M i BBS.',
				'content'   => '<p><strong>Bafang</strong> to jeden z największych producentów napędów e-bike na świecie. Wyróżnia się dużą mocą, szeroką dostępnością części zamiennych i brakiem restrykcyjnych blokad baterii w wielu konfiguracjach.</p><h4>Co warto wiedzieć o Bafang?</h4><ul><li><strong>Silniki centralne (M200, M400, M420, M500)</strong> zapewniają bardzo dobre wyważenie roweru i wysoką sprawność na podjazdach.</li><li><strong>Silniki w piaście</strong> to proste i ekonomiczne rozwiązanie do codziennych dojazdów po płaskim terenie.</li></ul><p>Regularne czyszczenie styków, kontrola luzu na osi korby i smarowanie przekładni pozwalają przejechać na napędzie Bafang dziesiątki tysięcy kilometrów bez awarii.</p>',
			),
			array(
				'slug'      => 'system-panasonic-ebike-niezawodnosc-i-serwis',
				'tag'       => 'PANASONIC',
				'read_time' => '3 min',
				'title'     => 'System Panasonic e-bike — japońska trwałość i serwis napędów',
				'excerpt'   => 'Napędy Panasonic GX Ultimate i starsze jednostki 26V/36V spotkasz m.in. w szwajcarskich rowerach Flyer i KTM. Sprawdź, jak o nie dbać i regenerować baterie.',
				'content'   => '<p><strong>Panasonic</strong> to synonim bezawaryjności, szczególnie ceniony w szwajcarskich rowerach <strong>Flyer</strong> oraz niemieckich modelach klasy premium. Nowoczesny <strong>Panasonic GX Ultimate</strong> oferuje aż 95 Nm momentu obrotowego przy niskiej masie.</p><h4>Eksploatacja i regeneracja:</h4><ul><li>W starszych modelach 26V i 36V kluczowy jest stan ogniw baterii — zamiast szukać drogiego zamiennika, często opłaca się <strong>profesjonalna regeneracja baterii</strong> na markowych ogniwach.</li><li>Warto co sezon sprawdzać stan zębatki zdawczej i łańcucha, bo wysoki moment obrotowy szybciej zużywa napęd.</li></ul>',
			),
			array(
				'slug'      => 'system-ion-batavus-sparta-koga-serwis',
				'tag'       => 'ION',
				'read_time' => '3 min',
				'title'     => 'System ION (Batavus, Sparta, Koga) — kultura jazdy i obsługa',
				'excerpt'   => 'Holenderskie rowery z technologią ION słyną z bezgłośnej pracy i komfortu. Dowiedz się, jak dbać o baterię zintegrowaną i kiedy potrzebne jest parowanie podzespołów.',
				'content'   => '<p>Technologia <strong>ION (Accell Group)</strong> montowana w holenderskich rowerach <strong>Batavus, Sparta i Koga</strong> to absolutny klasyk miejskiej mobilności. Napęd pracuje niemal bezszelestnie, a bateria jest często elegancko ukryta w ramie lub bagażniku.</p><h4>Ważne zasady dla użytkowników ION:</h4><ul><li>Nigdy nie zostawiaj baterii ION rozładowanej do zera przez wiele miesięcy — układ BMS może przejść w stan głębokiego uśpienia.</li><li>Wymiana wyświetlacza, sterownika lub baterii w systemie ION wymaga często <strong>komputerowego parowania</strong> w serwisie — wykonujemy to na miejscu w Era E-Bike.</li></ul>',
			),
			array(
				'slug'      => 'system-yamaha-pwseries-charakterystyka',
				'tag'       => 'YAMAHA',
				'read_time' => '3 min',
				'title'     => 'Napęd Yamaha PWseries — natychmiastowa reakcja i trwałość',
				'excerpt'   => 'Silniki Yamaha PW-ST, PW-X3 i SyncDrive (Giant) słyną z techniki Zero Cadence — wspomagają od pierwszego naciśnięcia na pedał. Poznaj zasady konserwacji.',
				'content'   => '<p><strong>Yamaha</strong> była pionierem rowerów elektrycznych na świecie. Ich silniki (montowane m.in. w <strong>Haibike, Giant SyncDrive, Lapierre, Winora</strong>) wyróżniają się funkcją <strong>Zero Cadence</strong> — wspomaganie włącza się natychmiast przy ruszeniu pod górkę.</p><h4>Na co uważać w Yamaha?</h4><ul><li>Unikaj mycia myjką ciśnieniową w okolicach uszczelek osi suportu i gniazda ładowania.</li><li>Po jeździe w deszczu osusz styki baterii i utrzymuj czysty napęd — to gwarantuje wieloletnią, bezproblemową pracę.</li></ul>',
			),
			array(
				'slug'      => 'jak-zabezpieczyc-rower-elektryczny-na-zime',
				'tag'       => 'ZIMA',
				'read_time' => '4 min',
				'title'     => 'Jak zabezpieczyć rower elektryczny na zimę? 6 kluczowych kroków',
				'excerpt'   => 'Mróz, wilgoć i sól drogowa to najwięksi wrogowie elektroniki i napędu. Zobacz sprawdzoną instrukcję zimowania e-bike’a w garażu lub mieszkaniu.',
				'content'   => '<p>Prawidłowe przygotowanie roweru elektrycznego do zimy oszczędza kosztownych napraw na wiosnę. Wystarczy 20 minut przed odstawieniem roweru:</p><ol><li><strong>Umyj i dokładnie osusz rower</strong> (nigdy nie używaj myjki ciśnieniowej na silnik, łożyska i wyświetlacz).</li><li><strong>Wyczyść i nasmaruj łańcuch</strong>, aby zabezpieczyć go przed korozją.</li><li><strong>Wyjmij baterię i wyświetlacz</strong> — przenieś je do suchego pomieszczenia o temperaturze pokojowej.</li><li><strong>Zabezpiecz styki</strong> w ramie specjalną zaślepką lub czystą, suchą szmatką.</li><li><strong>Dopompuj opony</strong> do zalecanego ciśnienia, by uniknąć odkształceń podczas długiego postoju.</li><li><strong>Ustaw przerzutki</strong> na najmniejsze zębatki, aby odciążyć sprężyny i linki.</li></ol>',
			),
			array(
				'slug'      => 'jak-dbac-o-baterie-ebike-zima',
				'tag'       => 'BATERIA',
				'read_time' => '3 min',
				'title'     => 'Bateria w rowerze elektrycznym zimą — jak przechowywać i ładować?',
				'excerpt'   => 'Nie ładuj baterii na mrozie i nie trzymaj jej rozładowanej do 0%! Poznaj złotą zasadę 40–60% naładowania, która wydłuża żywotność ogniw o lata.',
				'content'   => '<p>Bateria to najdroższy element roweru elektrycznego, ale właściwa pielęgnacja zimą potrafi wydłużyć jej żywotność nawet o <strong>3–5 sezonów</strong>.</p><h4>Złote zasady przechowywania baterii litowo-jonowej:</h4><ul><li><strong>Idealny poziom naładowania na zimę: 40%–60%</strong> (zwykle 2–3 diody na wskaźniku). Nie zostawiaj jej ani pustej (0%), ani ciągle podpiętej pod 100%.</li><li><strong>Temperatura przechowywania: 10°C – 20°C</strong> (suche miejsce w domu, z dala od grzejnika i mrozu).</li><li><strong>Kontrola co 6–8 tygodni:</strong> sprawdź diody i w razie spadku poniżej 30% doładuj krótko do ok. 50%.</li><li><strong>Po jeździe na zimnie:</strong> przed podłączeniem ładowarki odczekaj, aż bateria osiągnie temperaturę pokojową!</li></ul>',
			),
			array(
				'slug'      => 'jak-zaczac-sezon-rowerowy-na-ebike',
				'tag'       => 'SEZON',
				'read_time' => '3 min',
				'title'     => 'Jak zacząć sezon na rowerze elektrycznym po zimie?',
				'excerpt'   => 'Pierwsza wiosenna jazda na e-bike’u wymaga krótkiego rozruchu baterii, kontroli hamulców i ciśnienia w oponach. Zobacz, jak zrobić to bezpiecznie.',
				'content'   => '<p>Zanim ruszysz w pierwszą wiosenną trasę, poświęć chwilę na przygotowanie e-bike’a:</p><ol><li><strong>Pełne ładowanie baterii:</strong> przed pierwszym wyjazdem naładuj akumulator do 100%, aby system BMS wyrównał napięcie na ogniwach (balansowanie).</li><li><strong>Sprawdź ciśnienie w oponach</strong> — zbyt niskie ciśnienie zmniejsza zasięg baterii nawet o 20–25%!</li><li><strong>Przetestuj hamulce</strong> przed wyjazdem na ruchliwą ulicę (klocki, tarcze, klamki hydrauliczne).</li><li><strong>Sprawdź wszystkie tryby wspomagania</strong> na krótkiej jeździe próbnej i posłuchaj, czy napęd pracuje płynnie i cicho.</li></ol><p>Jeśli rower długo stał lub ma duży przebieg, zapraszamy na <strong>wiosenny przegląd w serwisie Era E-Bike</strong>.</p>',
			),
			array(
				'slug'      => 'co-sprawdzic-w-rowerze-elektrycznym-checklista',
				'tag'       => 'PRZEGLĄD',
				'read_time' => '4 min',
				'title'     => 'Co sprawdzić w rowerze elektrycznym przed trasą? [Checklista]',
				'excerpt'   => 'Rower elektryczny jest cięższy i szybszy od zwykłego, dlatego hamulce, opony, łańcuch i śruby wymagają regularnej kontroli. Sprawdź 7 punktów kontrolnych.',
				'content'   => '<p>E-bike waży zazwyczaj 22–28 kg i rozwija wyższe średnie prędkości, dlatego regularna kontrola to podstawa bezpieczeństwa:</p><ul><li><strong>Hamulce i klocki:</strong> sprawdź grubość okładzin i twardość klamki (brak zapowietrzenia).</li><li><strong>Opony i dętki:</strong> brak pęknięć bocznych, odpowiedni bieżnik i prawidłowe ciśnienie.</li><li><strong>Łańcuch i kaseta (lub pasek karbonowy):</strong> czysty, nasmarowany łańcuch nie zużywa przedwcześnie zębatek.</li><li><strong>Koła i szprychy:</strong> brak luzów na piastach i bicia obręczy.</li><li><strong>Śruby kierownicy, mostka i bagażnika:</strong> sprawdź, czy wszystko jest stabilnie dokręcone.</li><li><strong>Oświetlenie i dzwonek:</strong> czy lampki zasilane z baterii e-bike świecą prawidłowo.</li><li><strong>Mocowanie baterii i styków:</strong> bateria powinna pewnie zatrzaskiwać się w zamku bez luzu.</li></ul>',
			),
			array(
				'slug'      => 'regeneracja-baterii-czy-nowa-kiedy-sie-oplaca',
				'tag'       => 'SERWIS',
				'read_time' => '3 min',
				'title'     => 'Regeneracja baterii e-bike czy nowa? Kiedy regeneracja się opłaca',
				'excerpt'   => 'Zasięg Twojego roweru spadł o połowę? Sprawdź, na czym polega profesjonalna regeneracja baterii na markowych ogniwach i kiedy pozwala zaoszczędzić nawet 40–50%.',
				'content'   => '<p>Gdy bateria w rowerze elektrycznym traci pojemność po kilku latach użytkowania, masz dwie opcje: zakup fabrycznie nowego akumulatora lub <strong>regenerację</strong> (wymianę zużytych ogniw wewnątrz Twojej oryginalnej obudowy z zachowaniem sprawnego BMS).</p><h4>Kiedy regeneracja to najlepszy wybór?</h4><ul><li>Gdy nowa oryginalna bateria jest bardzo droga lub niedostępna na rynku (np. starsze modele Panasonic, ION, Flyer, Batavus).</li><li>Gdy chcesz <strong>zwiększyć zasięg</strong> względem fabrycznej pojemności dzięki nowoczesnym ogniwom o wyższej gęstości energii.</li></ul><p>W serwisie <strong>Era E-Bike (Radomsko)</strong> najpierw diagnozujemy baterię i wyceniamy opłacalność naprawy — zadzwoń do naszego serwisu: <strong>509 372 212</strong>.</p>',
			),
		);
	}

	/**
	 * Map tag to category group (drives | winter | service) and visual SVG icon.
	 *
	 * @return array{group: string, accent: string, svg: string}
	 */
	private static function get_tag_visual( string $tag ): array {
		$upper = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( trim( $tag ), 'UTF-8' ) : strtoupper( trim( $tag ) );

		$bolt_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
		$snow_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/><line x1="19.07" y1="4.93" x2="4.93" y2="19.07"/></svg>';
		$batt_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="18" height="10" rx="2"/><line x1="22" y1="11" x2="22" y2="13"/><line x1="6" y1="10" x2="6" y2="14"/><line x1="10" y1="10" x2="10" y2="14"/><line x1="14" y1="10" x2="14" y2="14"/></svg>';
		$sun_svg  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>';
		$chk_svg  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>';
		$tool_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';

		if ( in_array( $upper, array( 'BOSCH', 'BAFANG', 'PANASONIC', 'ION', 'YAMAHA', 'SHIMANO', 'MAHLE' ), true ) ) {
			return array(
				'group'  => 'drives',
				'accent' => 'drive',
				'svg'    => $bolt_svg,
			);
		}
		if ( false !== strpos( $upper, 'ZIM' ) ) {
			return array(
				'group'  => 'winter',
				'accent' => 'winter',
				'svg'    => $snow_svg,
			);
		}
		if ( false !== strpos( $upper, 'BATER' ) ) {
			return array(
				'group'  => 'winter',
				'accent' => 'battery',
				'svg'    => $batt_svg,
			);
		}
		if ( false !== strpos( $upper, 'SEZON' ) ) {
			return array(
				'group'  => 'service',
				'accent' => 'season',
				'svg'    => $sun_svg,
			);
		}
		if ( false !== strpos( $upper, 'PRZEGL' ) ) {
			return array(
				'group'  => 'service',
				'accent' => 'check',
				'svg'    => $chk_svg,
			);
		}

		return array(
			'group'  => 'service',
			'accent' => 'service',
			'svg'    => $tool_svg,
		);
	}

	/**
	 * Shortcode [era_news_slider theme="dark|light|brand" limit="12"]
	 */
	public static function render_slider_shortcode( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'limit'         => 12,
				'theme'         => 'light',
				'show_switcher' => '0',
			),
			(array) $atts,
			'era_news_slider'
		);

		$theme         = in_array( $atts['theme'], array( 'dark', 'light', 'brand' ), true ) ? $atts['theme'] : 'light';
		$show_switcher = '1' === (string) $atts['show_switcher'] && current_user_can( 'manage_options' );

		$posts = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => (int) $atts['limit'],
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		);

		if ( empty( $posts ) ) {
			return '';
		}

		$js_path = plugin_dir_path( dirname( __FILE__ ) ) . 'assets/js/eraebike-slider.js';
		$js_url  = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/eraebike-slider.js';
		$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.5.0';
		wp_enqueue_script( 'eraebike-news-slider', $js_url, array(), $js_ver, true );

		$slider_id = 'era-news-slider-' . wp_rand( 100, 999 );

		ob_start();
		?>
		<section class="era-news-section era-theme-<?php echo esc_attr( $theme ); ?>" id="<?php echo esc_attr( $slider_id ); ?>" data-era-slider data-era-theme="<?php echo esc_attr( $theme ); ?>">
			<?php if ( $show_switcher ) : ?>
				<div class="era-admin-theme-bar" data-era-theme-switcher>
					<span class="era-admin-theme-label">Podgląd wariantu (widzi tylko admin):</span>
					<button type="button" class="era-theme-btn <?php echo 'dark' === $theme ? 'is-active' : ''; ?>" data-set-theme="dark">1. Dark Tech</button>
					<button type="button" class="era-theme-btn <?php echo 'light' === $theme ? 'is-active' : ''; ?>" data-set-theme="light">2. Jasny Nordic</button>
					<button type="button" class="era-theme-btn <?php echo 'brand' === $theme ? 'is-active' : ''; ?>" data-set-theme="brand">3. Brand Gradient</button>
				</div>
			<?php endif; ?>

			<div class="era-news-header">
				<div class="era-news-header-left">
					<span class="era-news-eyebrow">Baza wiedzy &amp; aktualności · Era E-Bike</span>
					<h2 class="era-news-main-title">Świat Nowoczesnej Mobilności</h2>
				</div>

				<div class="era-news-controls">
					<span class="era-news-counter" data-era-counter>01 / 04</span>
					<div class="era-news-slider-nav">
						<button type="button" class="era-slider-btn" data-era-prev aria-label="Poprzednie nowości">&#8592;</button>
						<button type="button" class="era-slider-btn" data-era-next aria-label="Następne nowości">&#8594;</button>
					</div>
				</div>
			</div>

			<div class="era-news-tabs" role="tablist" aria-label="Kategorie poradników">
				<button type="button" class="era-news-tab is-active" data-era-tab="all" role="tab" aria-selected="true">Wszystkie (<?php echo esc_html( (string) count( $posts ) ); ?>)</button>
				<button type="button" class="era-news-tab" data-era-tab="drives" role="tab" aria-selected="false">Systemy napędowe</button>
				<button type="button" class="era-news-tab" data-era-tab="winter" role="tab" aria-selected="false">Zima i bateria</button>
				<button type="button" class="era-news-tab" data-era-tab="service" role="tab" aria-selected="false">Sezon i serwis</button>
			</div>

			<div class="era-news-viewport">
				<div class="era-news-track" data-era-track>
					<?php foreach ( $posts as $idx => $post_obj ) : ?>
						<?php
						$tag          = (string) get_post_meta( $post_obj->ID, '_era_news_tag', true );
						$read_time    = (string) get_post_meta( $post_obj->ID, '_era_news_read_time', true );
						$card_excerpt = (string) get_post_meta( $post_obj->ID, '_era_news_card_excerpt', true );
						if ( '' === $card_excerpt ) {
							$card_excerpt = $post_obj->post_excerpt
								? (string) $post_obj->post_excerpt
								: wp_trim_words( wp_strip_all_tags( (string) $post_obj->post_content ), 22 );
						}
						$thumb_url = get_the_post_thumbnail_url( $post_obj->ID, 'medium_large' );
						$full_html = apply_filters( 'the_content', (string) $post_obj->post_content );
						$num_label = str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT );
						$visual    = self::get_tag_visual( $tag );
						?>
						<article class="era-news-card era-accent-<?php echo esc_attr( $visual['accent'] ); ?>" data-era-slide data-era-group="<?php echo esc_attr( $visual['group'] ); ?>">
							<div class="era-news-card-media <?php echo $thumb_url ? 'has-thumb' : ''; ?>" <?php echo $thumb_url ? 'style="background-image:url(' . esc_url( $thumb_url ) . ');"' : ''; ?>>
								<div class="era-news-card-top">
									<?php if ( '' !== $tag ) : ?>
										<span class="era-news-badge"><?php echo esc_html( $tag ); ?></span>
									<?php endif; ?>
									<span class="era-news-num"><?php echo esc_html( $num_label ); ?></span>
								</div>
								<?php if ( ! $thumb_url ) : ?>
									<div class="era-news-card-icon-row">
										<div class="era-news-svg-box" aria-hidden="true"><?php echo $visual['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
										<?php if ( '' !== $read_time ) : ?>
											<span class="era-news-time"><?php echo esc_html( $read_time ); ?> czytania</span>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="era-news-card-body">
								<h3 class="era-news-card-title"><?php echo esc_html( $post_obj->post_title ); ?></h3>
								<p class="era-news-card-excerpt"><?php echo esc_html( $card_excerpt ); ?></p>
								<button
									type="button"
									class="era-news-read-btn"
									data-era-open-modal
									data-title="<?php echo esc_attr( $post_obj->post_title ); ?>"
									data-tag="<?php echo esc_attr( $tag ); ?>"
									data-time="<?php echo esc_attr( $read_time ); ?>"
								>
									Czytaj poradnik <span aria-hidden="true">&rarr;</span>
								</button>
								<template data-era-article-body><?php echo wp_kses_post( $full_html ); ?></template>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="era-news-progress-row">
				<div class="era-news-progress-track">
					<div class="era-news-progress-fill" data-era-progress></div>
				</div>
				<div class="era-news-dots" data-era-dots aria-label="Nawigacja slajdera"></div>
			</div>

			<div class="era-news-highlights">
				<div class="era-highlight-item">
					<strong>10+ systemów napędowych</strong>
					<span>Bosch · Shimano · ION · Bafang · Yamaha · Panasonic</span>
				</div>
				<div class="era-highlight-item">
					<strong>Regeneracja i diagnostyka baterii</strong>
					<span>Test pojemności, wymiana ogniw i komputerowe parowanie</span>
				</div>
				<div class="era-highlight-cta">
					<a href="<?php echo esc_url( home_url( '/serwis-rowerow-i-naprawa/' ) ); ?>" class="era-service-cta-btn">
						Poznaj nasz serwis &rarr;
					</a>
				</div>
			</div>
		</section>

		<div class="era-news-modal" data-era-modal hidden role="dialog" aria-modal="true" aria-labelledby="era-modal-title">
			<div class="era-news-modal-backdrop" data-era-close-modal></div>
			<div class="era-news-modal-dialog">
				<button type="button" class="era-news-modal-close" data-era-close-modal aria-label="Zamknij">&times;</button>
				<div class="era-news-modal-meta">
					<span class="era-news-badge" data-era-modal-tag></span>
					<span class="era-news-modal-time" data-era-modal-time></span>
				</div>
				<h3 id="era-modal-title" class="era-news-modal-title" data-era-modal-title></h3>
				<div class="era-news-modal-content" data-era-modal-content></div>
				<div class="era-news-modal-cta">
					<span>Masz pytanie o swój rower lub baterię?</span>
					<a href="tel:+48509372212" class="era-modal-phone-btn">Zadzwoń do serwisu: 509 372 212</a>
				</div>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
