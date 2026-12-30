<?php
/**
 * Page Template — Supports all BullBy pages, member-protected pages, Hvem er vi? Portrait Directory,
 * Member Profile Bibliographies, and Thematic Dossier Listings.
 *
 * @package BullBy_Editorial
 */

get_header();

while ( have_posts() ) :
	the_post();
	$page_id   = get_the_ID();
	$slug      = get_post_field( 'post_name', $page_id );
	$parent_id = (int) wp_get_post_parent_id( $page_id );
	$hvem_page = get_page_by_path( 'hvem-er-vi' );
	$is_hvem   = ( 'hvem-er-vi' === $slug );
	$is_member = ( $hvem_page && $parent_id === (int) $hvem_page->ID );

	// Check if this page is one of the 6 core Theme Pillars
	$matched_pillar = null;
	foreach ( bullby_get_pillar_definitions() as $pl ) {
		if ( $pl['slug'] === $slug ) {
			$matched_pillar = $pl;
			break;
		}
	}
	?>

<main id="main-content" class="reader-view">
  <div class="wrap">
    <div class="reader-topbar">
      <div class="crumb-group">
        <?php if ( $is_member && $hvem_page ) : ?>
          <a class="back-btn" href="<?php echo esc_url( get_permalink( $hvem_page->ID ) ); ?>">
            <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Alle medlemmer
          </a>
          <span class="crumb-path">Forside / Hvem er vi? / <?php the_title(); ?></span>
        <?php else : ?>
          <a class="back-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Tilbake til forsiden
          </a>
          <span class="crumb-path">Forside / <?php the_title(); ?></span>
        <?php endif; ?>
      </div>

      <div class="reader-tools">
        <button type="button" class="tool-btn" onclick="bullbyAdjustFont(-1)" aria-label="Mindre skrift">A−</button>
        <button type="button" class="tool-btn" onclick="bullbyAdjustFont(1)" aria-label="Større skrift">A+</button>
        <button type="button" class="tool-btn" onclick="bullbyCopyLink()">Lenke</button>
        <button type="button" class="tool-btn" onclick="window.print()">Skriv ut</button>
      </div>
    </div>

    <div class="reader-layout">
      <article <?php post_class( 'reader-article' ); ?>>
        <span class="kicker"><?php echo $is_member ? 'Hvem er vi? • Medlemsprofil' : 'BullBy • Fagside'; ?></span>
        <h1><?php the_title(); ?></h1>

        <div class="reader-meta">
          <span><?php bloginfo( 'name' ); ?></span>
          <?php if ( get_edit_post_link() ) : ?>
            <a class="author-link" style="margin-left:auto;" href="<?php echo esc_url( get_edit_post_link() ); ?>">Rediger side →</a>
          <?php endif; ?>
        </div>

        <div class="prose">
          <?php
          if ( $is_hvem ) {
            // Apply all standard WordPress content filters (preserving member-restriction plugins & shortcodes)
            // then cleanly remove only the legacy duplicate <li class="page_item"> list before our Portrait Grid.
            $rendered = apply_filters( 'the_content', get_the_content() );
            echo bullby_strip_redundant_member_list( $rendered ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
          } else {
            the_content();
          }
          ?>
        </div>

        <?php
        // SPECIAL 1: On 'Hvem er vi?', automatically render live-filterable Portrait Directory of all child member pages!
        if ( $is_hvem ) :
          $child_members = get_pages(
            array(
              'parent'      => $page_id,
              'sort_column' => 'post_title',
              'sort_order'  => 'ASC',
              'post_status' => 'publish',
            )
          );
          if ( ! empty( $child_members ) ) : ?>
            <div style="margin-top:36px;padding-top:28px;border-top:2px solid var(--ink);">
              <span class="kicker">Medlemsoversikt • <?php echo esc_html( count( $child_members ) ); ?> profiler</span>
              <h2 style="font-size:32px;margin:6px 0 8px;">Menneskene i BullBy</h2>
              <p style="color:var(--ink-2);font-size:14.5px;">Klikk på en profil for å lese full fagbakgrunn og se publiserte innlegg i BullBy.</p>
              <div class="member-toolbar">
                <input class="member-search" id="bullby-member-search" type="search" placeholder="Filtrer medlemmer etter navn, by eller fagfelt…" />
                <span class="feed-count" id="bullby-member-count">Viser <?php echo esc_html( count( $child_members ) ); ?> av <?php echo esc_html( count( $child_members ) ); ?></span>
              </div>
              <div class="member-grid" id="bullby-member-grid">
                <?php foreach ( $child_members as $mp ) :
                  $m_photo   = bullby_get_lead_image( $mp->ID );
                  $m_excerpt = bullby_get_clean_excerpt( $mp->ID, 155 );
                  $m_search  = $mp->post_title . ' ' . $m_excerpt;
                  ?>
                  <a class="member-card" href="<?php echo esc_url( get_permalink( $mp->ID ) ); ?>" data-search="<?php echo esc_attr( $m_search ); ?>">
                    <?php if ( $m_photo ) : ?>
                      <img class="member-avatar" src="<?php echo esc_url( $m_photo ); ?>" alt="<?php echo esc_attr( $mp->post_title ); ?>" loading="lazy" />
                    <?php else : ?>
                      <div class="member-initials" aria-hidden="true"><?php echo esc_html( bullby_get_initials( $mp->post_title ) ); ?></div>
                    <?php endif; ?>
                    <div>
                      <h3><?php echo esc_html( $mp->post_title ); ?></h3>
                      <p><?php echo esc_html( $m_excerpt ); ?></p>
                    </div>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif;
        endif;

        // SPECIAL 2: On Member Profile child pages, automatically display all BullBy posts authored by that member!
        if ( $is_member ) :
          $clean_name = trim( preg_replace( '/\s*\(\d{4}\s*[–-]\s*\d{4}\)\s*/', '', get_the_title() ) );
          $users      = get_users( array( 'search' => $clean_name, 'search_columns' => array( 'display_name' ) ) );
          if ( ! empty( $users ) ) :
            $author_q = new WP_Query(
              array(
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'author'         => (int) $users[0]->ID,
                'posts_per_page' => 25,
              )
            );
            if ( $author_q->have_posts() ) : ?>
              <div style="margin-top:42px;padding-top:26px;border-top:2px solid var(--ink);">
                <span class="kicker">Bibliografi i BullBy (<?php echo esc_html( $author_q->found_posts ); ?>)</span>
                <h2 style="font-size:28px;margin:6px 0 16px;">Innlegg av <?php echo esc_html( $clean_name ); ?></h2>
                <?php
                while ( $author_q->have_posts() ) :
                  $author_q->the_post();
                  get_template_part( 'template-parts/article-row' );
                endwhile;
                wp_reset_postdata();
                ?>
              </div>
            <?php endif;
          endif;
        endif;

        // SPECIAL 3: On the 6 Theme Pillar pages, append recent BullBy articles in that theme!
        if ( $matched_pillar ) :
          $cat_ids = bullby_get_cat_ids_by_names( $matched_pillar['cats'] );
          if ( ! empty( $cat_ids ) ) :
            $theme_q = new WP_Query(
              array(
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'category__in'   => $cat_ids,
                'posts_per_page' => 12,
              )
            );
            if ( $theme_q->have_posts() ) : ?>
              <div style="margin-top:42px;padding-top:28px;border-top:2px solid var(--ink);">
                <span class="kicker">Artikler i arkivet (<?php echo esc_html( $theme_q->found_posts ); ?>)</span>
                <h2 style="font-size:30px;margin:6px 0 18px;">Innlegg innen <?php the_title(); ?></h2>
                <?php
                while ( $theme_q->have_posts() ) :
                  $theme_q->the_post();
                  get_template_part( 'template-parts/article-row' );
                endwhile;
                wp_reset_postdata();
                ?>
              </div>
            <?php endif;
          endif;
        endif;
        ?>

        <?php
        if ( comments_open() || get_comments_number() ) {
          comments_template();
        }
        ?>
      </article>

      <aside class="sidebar">
        <div id="bullby-toc-slot"></div>

        <div class="sbox">
          <span class="kicker">Hovedområder</span>
          <h4>Utforsk BullBy</h4>
          <ul class="s-links">
            <li><a href="<?php echo esc_url( home_url( '/bymiljo/' ) ); ?>"><span>Bymiljø og sentrum</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/boligpolitikk/' ) ); ?>"><span>Boliger og lokalsamfunn</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/natur-og-klima/' ) ); ?>"><span>Natur og klima</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/areal-og-transport/' ) ); ?>"><span>Areal og transport</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/omradeutvikling/' ) ); ?>"><span>Områdeutvikling</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/byhistorie/' ) ); ?>"><span>Byhistorie</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/byhistorie/bymiljoarkivet/' ) ); ?>"><span>Bymiljøarkivet</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/vi-mener/' ) ); ?>"><span>Vi mener</span><span>→</span></a></li>
            <li><a href="<?php echo esc_url( home_url( '/referater-fra-tidligere-bullby-moter/' ) ); ?>"><span>Møtereferater</span><span>→</span></a></li>
          </ul>
        </div>

        <div class="sbox">
          <span class="kicker">Redaksjon &amp; kontakt</span>
          <h4>BullBy-redaksjonen</h4>
          <p>Redigeres av <?php echo esc_html( get_theme_mod( 'bullby_editors', 'Lars Krogh, Gustav Nielsen & Einar Spurkeland' ) ); ?> etter Redaktørplakaten.</p>
          <a class="sbox-btn" href="<?php echo esc_url( home_url( '/nettsiden/redaksjon/' ) ); ?>">Kontakt redaksjonen →</a>
        </div>
      </aside>
    </div>
  </div>
</main>

<?php
endwhile;
get_footer();
