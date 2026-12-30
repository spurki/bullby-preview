<?php
/**
 * BullBy Editorial — Theme Functions & Setup
 *
 * @package BullBy_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BULLBY_THEME_VERSION', '1.0.0' );

/**
 * Core theme supports, navigation menus, and HTML5 markup.
 */
function bullby_editorial_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Use 'primary' so BullBy's existing Hemingway menu transfers automatically!
	register_nav_menus(
		array(
			'primary' => __( 'Hovedmeny (BullBy)', 'bullby-editorial' ),
		)
	);
}
add_action( 'after_setup_theme', 'bullby_editorial_setup' );

/**
 * Register widget areas (keep ID 'sidebar' so existing MailPoet & Aktuelt widgets transfer automatically!).
 */
function bullby_editorial_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidekolonne (Nyhetsbrev & Widgets)', 'bullby-editorial' ),
			'id'            => 'sidebar',
			'description'   => __( 'Vises i høyre kolonne på forsiden og arkivsider (f.eks. MailPoet-nyhetsbrev).', 'bullby-editorial' ),
			'before_widget' => '<div id="%1$s" class="widget sbox %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'bullby_editorial_widgets_init' );

/**
 * Enqueue Google Fonts, design system CSS, and progressive JS.
 */
function bullby_editorial_assets() {
	wp_enqueue_style(
		'bullby-fonts',
		'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'bullby-main',
		get_template_directory_uri() . '/assets/css/bullby.css',
		array( 'bullby-fonts' ),
		BULLBY_THEME_VERSION
	);

	wp_enqueue_script(
		'bullby-js',
		get_template_directory_uri() . '/assets/js/bullby.js',
		array(),
		BULLBY_THEME_VERSION,
		true
	);

	wp_localize_script(
		'bullby-js',
		'BULLBY_CFG',
		array(
			'restUrl' => esc_url_raw( rest_url( 'wp/v2/' ) ),
			'homeUrl' => esc_url_raw( home_url( '/' ) ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bullby_editorial_assets' );

/**
 * WordPress Customizer Settings (Utseende -> Tilpass -> BullBy-innstillinger).
 * Lets Lars Krogh / Einar Spurkeland update meeting notice, photos, and footer details with zero code.
 */
function bullby_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bullby_editorial_section',
		array(
			'title'    => __( 'BullBy-innstillinger', 'bullby-editorial' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'bullby_meeting_title' => array(
			'label'   => __( 'Kommende møte — Overskrift', 'bullby-editorial' ),
			'default' => 'Årsmøte blir den 17. mars',
			'type'    => 'text',
		),
		'bullby_meeting_text'  => array(
			'label'   => __( 'Kommende møte — Beskrivelse', 'bullby-editorial' ),
			'default' => 'Faglig program blir annonsert seinere. Les referater, presentasjoner og notater fra tidligere medlemsmøter og seminarer.',
			'type'    => 'textarea',
		),
		'bullby_org_nr'        => array(
			'label'   => __( 'Organisasjonsnummer', 'bullby-editorial' ),
			'default' => '914 425 301',
			'type'    => 'text',
		),
		'bullby_bank_account'  => array(
			'label'   => __( 'Kontonummer', 'bullby-editorial' ),
			'default' => '6017 05 10383',
			'type'    => 'text',
		),
		'bullby_editors'       => array(
			'label'   => __( 'Redaksjon (bunntekst)', 'bullby-editorial' ),
			'default' => 'Lars Krogh, Gustav Nielsen & Einar Spurkeland',
			'type'    => 'text',
		),
		'bullby_contact_email' => array(
			'label'   => __( 'Kontakt e-post', 'bullby-editorial' ),
			'default' => 'larskrogh46@gmail.com',
			'type'    => 'email',
		),
		'bullby_hero_caption'  => array(
			'label'   => __( 'Forsidebilde — arkivtekst', 'bullby-editorial' ),
			'default' => 'FIG. 01 — OSLO • FJORDBYEN & MURBYEN',
			'type'    => 'text',
		),
	);

	foreach ( $fields as $key => $meta ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $meta['default'],
				'sanitize_callback' => 'textarea' === $meta['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $meta['label'],
				'section' => 'bullby_editorial_section',
				'type'    => $meta['type'],
			)
		);
	}

	// Optional Customizer image overrides (defaults to bundled Oslo architectural editorial photos)
	$image_fields = array(
		'bullby_hero_image'        => __( 'Forsidebilde (erstatter standard Oslo-fjordbilde)', 'bullby-editorial' ),
		'bullby_archival_image'    => __( 'Byhistorie/arkiv-bilde (mørk seksjon)', 'bullby-editorial' ),
		'bullby_streetscape_image' => __( 'Støtt BullBy-bilde (sidekolonne)', 'bullby-editorial' ),
	);
	foreach ( $image_fields as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				$key,
				array(
					'label'   => $label,
					'section' => 'bullby_editorial_section',
				)
			)
		);
	}
}
add_action( 'customize_register', 'bullby_customize_register' );

/**
 * Helper to fetch bundled or Customizer-overridden editorial images.
 */
function bullby_get_theme_image( $mod_key, $fallback_filename ) {
	$custom = get_theme_mod( $mod_key, '' );
	if ( ! empty( $custom ) ) {
		return esc_url( $custom );
	}
	return esc_url( get_template_directory_uri() . '/assets/img/' . $fallback_filename );
}

/**
 * Get lead image URL for a post or page: uses Featured Image first, then falls back cleanly to first inline <img>.
 * Essential because most existing BullBy posts embed images inside post_content rather than setting a WP featured image.
 */
function bullby_get_lead_image( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( has_post_thumbnail( $post_id ) ) {
		$src = get_the_post_thumbnail_url( $post_id, 'medium_large' );
		if ( $src ) {
			return $src;
		}
	}
	$content = get_post_field( 'post_content', $post_id );
	if ( $content && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m ) ) {
		return html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
	}
	return '';
}

/**
 * Estimate reading time in minutes for a post.
 */
function bullby_estimate_read_mins( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
	$words   = str_word_count( $content );
	return max( 1, (int) round( $words / 210 ) );
}

/**
 * Two-letter monogram initials for comments and portrait fallbacks.
 */
function bullby_get_initials( $name ) {
	$clean = trim( preg_replace( '/\([^)]*\)/', '', (string) $name ) );
	$parts = preg_split( '/\s+/', $clean );
	if ( count( $parts ) >= 2 ) {
		return mb_strtoupper( mb_substr( $parts[0], 0, 1 ) . mb_substr( end( $parts ), 0, 1 ) );
	}
	return mb_strtoupper( mb_substr( $clean ? $clean : 'BB', 0, 2 ) );
}

/**
 * Clean 1-line excerpt capped cleanly at sentence/word boundary.
 */
function bullby_get_clean_excerpt( $post_id = 0, $max_chars = 220 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$raw     = get_post_field( 'post_excerpt', $post_id );
	if ( empty( $raw ) ) {
		$raw = get_post_field( 'post_content', $post_id );
	}
	$txt = wp_strip_all_tags( strip_shortcodes( $raw ) );
	$txt = html_entity_decode( $txt, ENT_QUOTES, 'UTF-8' );
	$txt = trim( preg_replace( '/\s+/', ' ', $txt ) );
	if ( mb_strlen( $txt ) > $max_chars ) {
		$cut = mb_substr( $txt, 0, $max_chars );
		$sp  = mb_strrpos( $cut, ' ' );
		if ( $sp ) {
			$cut = mb_substr( $cut, 0, $sp );
		}
		$txt = rtrim( $cut, '.,;:' ) . '…';
	}
	return $txt;
}

/**
 * Define BullBy's 6 core thematic pillars mapped to real WordPress category slugs/names.
 */
function bullby_get_pillar_definitions() {
	return array(
		array(
			'num'   => '01',
			'slug'  => 'bymiljo',
			'title' => 'Bymiljø og sentrum',
			'cats'  => array( 'Arkitektur', 'Kulturminner og byforming', 'Sentrums- og næringsutvikling' ),
		),
		array(
			'num'   => '02',
			'slug'  => 'boligpolitikk',
			'title' => 'Boliger og lokalsamfunn',
			'cats'  => array( 'Boligpolitikk', 'Boligkvalitet og nærmiljø', 'Boligpriser' ),
		),
		array(
			'num'   => '03',
			'slug'  => 'natur-og-klima',
			'title' => 'Natur og klima',
			'cats'  => array( 'Natur, klima og miljø', 'Bærekraft', 'Bærekraft og miljø' ),
		),
		array(
			'num'   => '04',
			'slug'  => 'areal-og-transport',
			'title' => 'Areal og transport',
			'cats'  => array( 'Samordnet areal- og transportpolitikk', 'Kollektivtransport', 'Samferdsels- og veipolitikk' ),
		),
		array(
			'num'   => '05',
			'slug'  => 'omradeutvikling',
			'title' => 'Områdeutvikling',
			'cats'  => array( 'Områdeutvikling og medvirkning', 'Oslo', 'Groruddalen', 'Drammen', 'Stavanger-Sandnes', 'Bergen', 'Trondheim', 'Kristiansand' ),
		),
		array(
			'num'   => '06',
			'slug'  => 'byhistorie',
			'title' => 'Byhistorie & Bymiljøarkivet',
			'cats'  => array( 'Byutviklingshistorie', 'Kulturminner og byforming' ),
		),
	);
}

/**
 * Resolve category IDs from an array of Norwegian category names.
 */
function bullby_get_cat_ids_by_names( $names ) {
	$ids = array();
	foreach ( $names as $name ) {
		$term = get_term_by( 'name', $name, 'category' );
		if ( $term && ! is_wp_error( $term ) ) {
			$ids[] = (int) $term->term_id;
		}
	}
	return array_values( array_unique( $ids ) );
}

/**
 * Count distinct published posts across a set of category names (cached via transient for speed).
 */
function bullby_count_posts_in_categories( $names ) {
	$ids = bullby_get_cat_ids_by_names( $names );
	if ( empty( $ids ) ) {
		return 0;
	}
	$cache_key = 'bullby_catcnt_' . md5( implode( ',', $ids ) );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return (int) $cached;
	}
	$q = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'category__in'   => $ids,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$count = (int) $q->found_posts;
	set_transient( $cache_key, $count, HOUR_IN_SECONDS );
	return $count;
}

/**
 * Fetch archive years with published post counts (e.g. 2026 => 18, 2025 => 22 ...).
 */
function bullby_get_years_index() {
	global $wpdb;
	$cached = get_transient( 'bullby_years_idx' );
	if ( false !== $cached ) {
		return $cached;
	}
	$rows = $wpdb->get_results(
		"SELECT YEAR(post_date) AS yr, COUNT(ID) AS cnt
		 FROM {$wpdb->posts}
		 WHERE post_type = 'post' AND post_status = 'publish'
		 GROUP BY YEAR(post_date)
		 ORDER BY yr DESC"
	);
	set_transient( 'bullby_years_idx', $rows ? $rows : array(), HOUR_IN_SECONDS );
	return $rows ? $rows : array();
}

/**
 * Fetch top active authors across published posts.
 */
function bullby_get_top_authors( $limit = 8 ) {
	global $wpdb;
	$cache_key = 'bullby_top_authors_' . (int) $limit;
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return $cached;
	}
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_author, COUNT(ID) AS cnt
			 FROM {$wpdb->posts}
			 WHERE post_type = 'post' AND post_status = 'publish'
			 GROUP BY post_author
			 ORDER BY cnt DESC
			 LIMIT %d",
			(int) $limit
		)
	);
	$out = array();
	if ( $rows ) {
		foreach ( $rows as $r ) {
			$user = get_userdata( (int) $r->post_author );
			if ( $user ) {
				$out[] = array(
					'id'    => (int) $r->post_author,
					'name'  => $user->display_name,
					'count' => (int) $r->cnt,
					'url'   => get_author_posts_url( (int) $r->post_author ),
				);
			}
		}
	}
	set_transient( $cache_key, $out, HOUR_IN_SECONDS );
	return $out;
}

/**
 * Flush cached archive counts whenever a post is saved or deleted.
 */
function bullby_flush_caches() {
	delete_transient( 'bullby_years_idx' );
	delete_transient( 'bullby_top_authors_8' );
	delete_transient( 'bullby_top_authors_12' );
	foreach ( bullby_get_pillar_definitions() as $p ) {
		$ids = bullby_get_cat_ids_by_names( $p['cats'] );
		if ( ! empty( $ids ) ) {
			delete_transient( 'bullby_catcnt_' . md5( implode( ',', $ids ) ) );
		}
	}
}
add_action( 'save_post', 'bullby_flush_caches' );
add_action( 'deleted_post', 'bullby_flush_caches' );

/**
 * Find matching 'Hvem er vi?' child member profile page by author display name.
 */
function bullby_find_member_page_for_author( $display_name ) {
	$hvem = get_page_by_path( 'hvem-er-vi' );
	if ( ! $hvem ) {
		return null;
	}
	$norm  = mb_strtolower( trim( preg_replace( '/[.\s]+/', ' ', (string) $display_name ) ) );
	$pages = get_pages(
		array(
			'child_of'    => $hvem->ID,
			'post_status' => 'publish',
		)
	);
	foreach ( $pages as $pg ) {
		$clean_title = trim( preg_replace( '/\s*\(\d{4}\s*[–-]\s*\d{4}\)\s*/', '', $pg->post_title ) );
		$pg_norm     = mb_strtolower( trim( preg_replace( '/[.\s]+/', ' ', $clean_title ) ) );
		if ( $pg_norm === $norm ) {
			return $pg;
		}
	}
	return null;
}

/**
 * On 'Hvem er vi?', strip the legacy WP <li class="page_item"> list so we don't duplicate
 * the 55-member Portrait Grid right underneath.
 */
function bullby_strip_redundant_member_list( $html ) {
	$cut = preg_split( '/<h[34][^>]*>\s*(?:<strong>)?\s*Bullbys medlemmer/i', $html, 2 );
	if ( count( $cut ) === 2 ) {
		return $cut[0];
	}
	return $html;
}

/**
 * Inject Schema.org Organization JSON-LD in <head> for search engines & AI agents.
 */
function bullby_output_schema_jsonld() {
	if ( ! is_front_page() && ! is_home() ) {
		return;
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => get_bloginfo( 'name' ),
		'alternateName' => 'BullBy',
		'url'         => home_url( '/' ),
		'slogan'      => get_bloginfo( 'description' ),
		'foundingDate' => '2011-12-05',
		'taxID'       => 'NO' . preg_replace( '/\D+/', '', get_theme_mod( 'bullby_org_nr', '914 425 301' ) ),
		'email'       => get_theme_mod( 'bullby_contact_email', 'larskrogh46@gmail.com' ),
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'Norway',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}
add_action( 'wp_head', 'bullby_output_schema_jsonld' );

/**
 * Fallback Primary Navigation Menu (used if no menu is assigned under Utseende -> Menyer).
 */
function bullby_fallback_menu() {
	$home = esc_url( home_url( '/' ) );
	?>
	<ul class="nav-list">
		<li class="<?php echo ( is_front_page() || is_home() ) ? 'current-menu-item' : ''; ?>"><a href="<?php echo $home; ?>">Forside</a></li>
		<li class="menu-item-has-children">
			<a href="<?php echo esc_url( home_url( '/bymiljo/' ) ); ?>">Temaer</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( home_url( '/bymiljo/' ) ); ?>">Bymiljø og sentrum</a></li>
				<li><a href="<?php echo esc_url( home_url( '/boligpolitikk/' ) ); ?>">Boliger og lokalsamfunn</a></li>
				<li><a href="<?php echo esc_url( home_url( '/natur-og-klima/' ) ); ?>">Natur og klima</a></li>
				<li><a href="<?php echo esc_url( home_url( '/areal-og-transport/' ) ); ?>">Areal og transport</a></li>
				<li><a href="<?php echo esc_url( home_url( '/areal-og-transport/samarbeid-for-groruddalen/' ) ); ?>">↳ Groruddalen Miljøforum</a></li>
				<li><a href="<?php echo esc_url( home_url( '/omradeutvikling/' ) ); ?>">Områdeutvikling</a></li>
				<li><a href="<?php echo esc_url( home_url( '/byhistorie/' ) ); ?>">Byhistorie</a></li>
				<li><a href="<?php echo esc_url( home_url( '/byhistorie/bymiljoarkivet/' ) ); ?>">↳ BYMILJØARKIVET</a></li>
			</ul>
		</li>
		<li><a href="<?php echo esc_url( home_url( '/vi-mener/' ) ); ?>">Vi mener</a></li>
		<li class="menu-item-has-children">
			<a href="<?php echo esc_url( home_url( '/fagstoff/' ) ); ?>">Fag &amp; Arkiv</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/' ) ); ?>">FAG — Oversikt</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/artikler/' ) ); ?>">Artikler</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/rapporter/' ) ); ?>">Rapporter</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/presentasjoner/' ) ); ?>">Presentasjoner</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/konferanser/' ) ); ?>">Konferanser</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/ekskursjoner/' ) ); ?>">Ekskursjoner</a></li>
				<li><a href="<?php echo esc_url( home_url( '/fagstoff/lenker/' ) ); ?>">Lenker</a></li>
				<li><a href="<?php echo esc_url( home_url( '/levende-fagstoff-pa-nettet/' ) ); ?>">Fagstoff på nettet</a></li>
				<li><a href="<?php echo esc_url( home_url( '/aktuelt-fra-andre/' ) ); ?>">Aktuelt fra andre</a></li>
			</ul>
		</li>
		<li><a href="<?php echo esc_url( home_url( '/hvem-er-vi/' ) ); ?>">Hvem er vi?</a></li>
		<li class="menu-item-has-children">
			<a href="<?php echo esc_url( home_url( '/om-bull/' ) ); ?>">Om BullBy</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( home_url( '/om-bull/' ) ); ?>">Om BullBy</a></li>
				<li><a href="<?php echo esc_url( home_url( '/om-bull/aktuelt/' ) ); ?>">Aktuelt om BULLBYs aktiviteter</a></li>
				<li><a href="<?php echo esc_url( home_url( '/informasjonsider/' ) ); ?>">BullBy informasjon &amp; møter</a></li>
				<li><a href="<?php echo esc_url( home_url( '/referater-fra-tidligere-bullby-moter/' ) ); ?>">Møtereferater</a></li>
				<li><a href="<?php echo esc_url( home_url( '/nettsiden/redaksjon/' ) ); ?>">Redaksjon &amp; kontakt</a></li>
				<li><a href="<?php echo esc_url( home_url( '/om-bull/vedtekter-og-felles-retningslinjer-for-bull/' ) ); ?>">Vedtekter &amp; retningslinjer</a></li>
				<li><a href="<?php echo esc_url( home_url( '/om-bull/arsrapporter/' ) ); ?>">Årsrapporter</a></li>
				<li><a href="<?php echo esc_url( home_url( '/stott-bullby-okonomisk/' ) ); ?>">Støtt BullBy økonomisk</a></li>
				<li><a href="<?php echo esc_url( home_url( '/personvernerklaering/' ) ); ?>">Personvernerklæring</a></li>
			</ul>
		</li>
	</ul>
	<?php
}

/**
 * Custom comment callback rendering BullBy's clean editorial comment cards.
 */
function bullby_render_comment( $comment, $args, $depth ) {
	$author = get_comment_author( $comment );
	?>
	<li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
		<div class="comment-card">
			<div class="comment-head">
				<div class="avatar-chip" aria-hidden="true"><?php echo esc_html( bullby_get_initials( $author ) ); ?></div>
				<div>
					<div class="comment-author"><?php echo esc_html( $author ); ?></div>
				</div>
				<span class="comment-date"><?php echo esc_html( get_comment_date( 'j. F Y', $comment ) ); ?></span>
			</div>
			<?php if ( '0' === (string) $comment->comment_approved ) : ?>
				<p style="font-size:13px;color:var(--brick);margin-bottom:10px;"><em>Kommentaren din venter på godkjenning av redaksjonen etter Redaktørplakaten.</em></p>
			<?php endif; ?>
			<div class="comment-body">
				<?php comment_text(); ?>
			</div>
			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'depth'      => $depth,
						'max_depth'  => $args['max_depth'],
						'reply_text' => 'Svar på kommentar →',
					)
				)
			);
			?>
		</div>
	<?php
}
