<?php
/**
 * Front Page Template — Architectural Broadsheet, Dossier Band & Full Archive Feed
 *
 * @package BullBy_Editorial
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$hero_img      = bullby_get_theme_image( 'bullby_hero_image', 'hero-oslo-fjord.jpg' );
$plans_img     = bullby_get_theme_image( 'bullby_archival_image', 'archival-plans.jpg' );
$hero_caption  = get_theme_mod( 'bullby_hero_caption', 'FIG. 01 — OSLO • FJORDBYEN & MURBYEN' );
$meeting_title = get_theme_mod( 'bullby_meeting_title', 'Årsmøte blir den 17. mars' );
$meeting_text  = get_theme_mod( 'bullby_meeting_text', 'Faglig program blir annonsert seinere. Les referater, presentasjoner og notater fra tidligere medlemsmøter og seminarer.' );
$total_posts   = (int) wp_count_posts( 'post' )->publish;

// Fetch top 5 latest posts for Hero Lead + 4 Dispatches (shown on page 1)
$hero_ids = array();
if ( 1 === $paged ) {
	$top_q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
		)
	);
	$top_posts = $top_q->posts;
	$hero_ids  = wp_list_pluck( $top_posts, 'ID' );
}
?>

<main id="main-content">

<?php if ( 1 === $paged && ! empty( $top_posts ) ) : ?>
  <?php
  $lead       = $top_posts[0];
  $lead_id    = $lead->ID;
  $lead_cats  = array_values(
    array_filter(
      get_the_category( $lead_id ),
      function ( $c ) { return 'Ukategorisert' !== $c->name && 'uncategorized' !== $c->slug; }
    )
  );
  $lead_kicker = ! empty( $lead_cats )
    ? implode( ' • ', array_map( function ( $c ) { return $c->name; }, array_slice( $lead_cats, 0, 2 ) ) )
    : 'Byutvikling';
  $lead_author_id   = (int) $lead->post_author;
  $lead_author_name = get_the_author_meta( 'display_name', $lead_author_id );
  $lead_comm_count  = (int) get_comments_number( $lead_id );
  $lead_photo       = has_post_thumbnail( $lead_id ) ? get_the_post_thumbnail_url( $lead_id, 'large' ) : $hero_img;
  $dispatches       = array_slice( $top_posts, 1, 4 );
  ?>
  <section class="hero-section">
    <div class="wrap hero-grid">
      <article class="lead-article">
        <a class="lead-plate" href="<?php echo esc_url( get_permalink( $lead_id ) ); ?>">
          <div class="lead-img-box">
            <img src="<?php echo esc_url( $lead_photo ); ?>" alt="<?php echo esc_attr( get_the_title( $lead_id ) ); ?>" />
          </div>
          <div class="plate-caption">
            <span><?php echo esc_html( $hero_caption ); ?></span>
            <span><?php echo esc_html( get_the_date( 'j. F Y', $lead_id ) ); ?></span>
          </div>
        </a>

        <span class="kicker"><?php echo esc_html( $lead_kicker ); ?></span>
        <h1 class="lead-headline"><a href="<?php echo esc_url( get_permalink( $lead_id ) ); ?>"><?php echo esc_html( get_the_title( $lead_id ) ); ?></a></h1>
        <p class="lead-ingress"><?php echo esc_html( bullby_get_clean_excerpt( $lead_id, 250 ) ); ?></p>

        <div class="meta-row">
          <span>Av <a class="author-link" href="<?php echo esc_url( get_author_posts_url( $lead_author_id ) ); ?>"><?php echo esc_html( $lead_author_name ); ?></a></span>
          <span><?php echo esc_html( bullby_estimate_read_mins( $lead_id ) ); ?> min lesetid</span>
          <a class="comment-jump" href="<?php echo esc_url( get_comments_link( $lead_id ) ); ?>">
            <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <?php echo esc_html( $lead_comm_count . ' kommentar' . ( 1 === $lead_comm_count ? '' : 'er' ) ); ?>
          </a>
          <a class="text-cta" href="<?php echo esc_url( get_permalink( $lead_id ) ); ?>">
            Les hele innlegget
            <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
        </div>
      </article>

      <div class="hero-side">
        <div class="civic-bulletin">
          <div class="civic-bulletin-top">
            <span class="kicker">
              <svg class="ico ico-sm" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              Aktuelt • BullBy-møter
            </span>
            <span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3);">NESTE MØTE</span>
          </div>
          <h3><?php echo esc_html( $meeting_title ); ?></h3>
          <p><?php echo esc_html( $meeting_text ); ?></p>
          <div class="bulletin-links">
            <a href="<?php echo esc_url( home_url( '/informasjonsider/' ) ); ?>">BullBy-møter <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <a href="<?php echo esc_url( home_url( '/referater-fra-tidligere-bullby-moter/' ) ); ?>">Tidligere referater <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
          </div>
        </div>

        <div>
          <div class="side-section-head">
            <span>Siste innlegg</span>
            <span style="color:var(--ink-3);"><?php echo esc_html( gmdate( 'Y' ) ); ?></span>
          </div>
          <?php foreach ( $dispatches as $dp ) :
            $did    = $dp->ID;
            $dimg   = bullby_get_lead_image( $did );
            $dcats  = array_values( array_filter( get_the_category( $did ), function ( $c ) { return 'Ukategorisert' !== $c->name; } ) );
            $dcat   = ! empty( $dcats ) ? $dcats[0]->name : 'Debatt';
            $dauth  = get_the_author_meta( 'display_name', (int) $dp->post_author );
            ?>
            <article class="dispatch-item <?php echo $dimg ? '' : 'no-img'; ?>">
              <div>
                <div class="dispatch-meta">
                  <span class="dispatch-cat"><?php echo esc_html( $dcat ); ?></span>
                  <span><?php echo esc_html( get_the_date( 'j. F Y', $did ) ); ?></span>
                </div>
                <h3><a href="<?php echo esc_url( get_permalink( $did ) ); ?>"><?php echo esc_html( get_the_title( $did ) ); ?></a></h3>
                <p><?php echo esc_html( bullby_get_clean_excerpt( $did, 155 ) ); ?></p>
                <span class="dispatch-author">Av <?php echo esc_html( $dauth ); ?></span>
              </div>
              <?php if ( $dimg ) : ?>
                <a href="<?php echo esc_url( get_permalink( $did ) ); ?>" tabindex="-1" aria-hidden="true">
                  <img class="dispatch-thumb" src="<?php echo esc_url( $dimg ); ?>" alt="<?php echo esc_attr( get_the_title( $did ) ); ?>" loading="lazy" onerror="this.parentElement.style.display='none';this.parentElement.parentElement.classList.add('no-img')" />
                </a>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Dark Architectural Dossier Band -->
  <section class="dossier-band">
    <div class="wrap dossier-grid">
      <div class="dossier-visual">
        <img src="<?php echo esc_url( $plans_img ); ?>" alt="Historiske byplaner og arkitekttegninger over Oslo" loading="lazy" />
        <div class="dossier-quote">
          «For å forberede framtiden må vi forstå fortiden»
          <span>Bymiljøarkivet &amp; Byhistorie</span>
        </div>
      </div>

      <div class="dossier-head">
        <span class="kicker" style="color:#E28B70;">Seks hovedområder • <?php echo esc_html( $total_posts ); ?> publiserte innlegg</span>
        <h2>Byutviklingens lange linjer</h2>
        <p>Uavhengig fagnettverk etablert i 2011 av planleggere, arkitekter og forskere. Utforsk faggruppene, høringsuttalelsene, bokprosjektene og arkivet.</p>
        <ul class="pillar-list">
          <?php foreach ( bullby_get_pillar_definitions() as $pl ) :
            $cnt = bullby_count_posts_in_categories( $pl['cats'] );
            ?>
            <li class="pillar-row">
              <a class="pillar-btn" href="<?php echo esc_url( home_url( '/' . $pl['slug'] . '/' ) ); ?>">
                <span class="pillar-num"><?php echo esc_html( $pl['num'] ); ?></span>
                <span class="pillar-name"><?php echo esc_html( $pl['title'] ); ?></span>
                <span class="pillar-count"><?php echo esc_html( $cnt ); ?> innlegg</span>
                <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="dossier-quick">
          <a class="dossier-chip" href="<?php echo esc_url( home_url( '/byhistorie/bymiljoarkivet/' ) ); ?>">Bymiljøarkivet <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
          <a class="dossier-chip" href="<?php echo esc_url( home_url( '/oslo-delt-by/' ) ); ?>">«Oslo – delt by»</a>
          <a class="dossier-chip" href="<?php echo esc_url( home_url( '/transformasjoner-i-oslo-1880-2024/' ) ); ?>">Transformasjoner 1880–2024</a>
          <a class="dossier-chip" href="<?php echo esc_url( home_url( '/vi-mener/' ) ); ?>">Vi mener</a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- Complete Paginated Archive Feed + Living Civic Sidebar -->
  <section class="archive-section" id="arkiv">
    <div class="wrap archive-grid">
      <div>
        <div class="feed-header">
          <div>
            <span class="kicker">Arkiv • Alle innlegg</span>
            <h2><?php echo 1 === $paged ? 'Innlegg og analyser' : sprintf( 'Arkiv — Side %d', $paged ); ?></h2>
          </div>
          <span class="feed-count"><?php echo esc_html( $total_posts ); ?> publiserte innlegg</span>
        </div>

        <?php
        $years = bullby_get_years_index();
        if ( ! empty( $years ) ) : ?>
          <div class="filter-strip">
            <span class="filter-strip-label">Årgang</span>
            <div class="year-bar">
              <a class="year-btn active" href="<?php echo esc_url( home_url( '/#arkiv' ) ); ?>">Alle<span><?php echo esc_html( $total_posts ); ?></span></a>
              <?php foreach ( $years as $y ) : ?>
                <a class="year-btn" href="<?php echo esc_url( get_year_link( (int) $y->yr ) ); ?>"><?php echo esc_html( $y->yr ); ?><span><?php echo esc_html( $y->cnt ); ?></span></a>
              <?php endforeach; ?>
            </div>

            <span class="filter-strip-label">Tema og region</span>
            <div class="cat-bar">
              <?php
              $top_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 15, 'hide_empty' => true ) );
              foreach ( $top_cats as $cat ) :
                if ( 'Ukategorisert' === $cat->name || 'uncategorized' === $cat->slug ) continue;
                ?>
                <a class="cat-pill" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                  <?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->count ); ?>)
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php
        $feed_args = array(
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => 14,
          'paged'          => $paged,
        );
        if ( 1 === $paged && ! empty( $hero_ids ) ) {
          $feed_args['post__not_in'] = $hero_ids;
        }
        $feed_q = new WP_Query( $feed_args );
        if ( $feed_q->have_posts() ) :
          while ( $feed_q->have_posts() ) :
            $feed_q->the_post();
            get_template_part( 'template-parts/article-row' );
          endwhile;

          $big = 999999999;
          $links = paginate_links(
            array(
              'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
              'format'    => '?paged=%#%',
              'current'   => $paged,
              'total'     => $feed_q->max_num_pages,
              'prev_text' => '← Forrige',
              'next_text' => 'Neste →',
              'type'      => 'plain',
            )
          );
          if ( $links ) : ?>
            <nav class="pagination" aria-label="Sideinndeling">
              <div class="nav-links"><?php echo wp_kses_post( $links ); ?></div>
            </nav>
          <?php endif;
          wp_reset_postdata();
        else : ?>
          <p style="padding:28px 0;color:var(--ink-2);">Ingen innlegg funnet.</p>
        <?php endif; ?>
      </div>

      <?php get_sidebar(); ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
