<?php
/**
 * Single Post Reader Template — Long-form Editorial Essay, Reading Controls, Threaded Comments & Auto-TOC
 *
 * @package BullBy_Editorial
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id        = get_the_ID();
	$author_id      = (int) get_the_author_meta( 'ID' );
	$author_name    = get_the_author();
	$member_page    = bullby_find_member_page_for_author( $author_name );
	$cats           = array_values(
		array_filter(
			get_the_category( $post_id ),
			function ( $c ) { return 'Ukategorisert' !== $c->name && 'uncategorized' !== $c->slug; }
		)
	);
	$comm_count     = (int) get_comments_number( $post_id );
	$prev_post      = get_previous_post();
	$next_post      = get_next_post();
	?>

<main id="main-content" class="reader-view">
  <div class="wrap">
    <div class="reader-topbar">
      <div class="crumb-group">
        <a class="back-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
          Tilbake til forsiden
        </a>
        <span class="crumb-path">Forside / Innlegg (<?php echo esc_html( get_the_date( 'Y' ) ); ?>)</span>
      </div>

      <div class="reader-tools">
        <button type="button" class="tool-btn" onclick="bullbyAdjustFont(-1)" aria-label="Mindre skrift">A−</button>
        <button type="button" class="tool-btn" onclick="bullbyAdjustFont(1)" aria-label="Større skrift">A+</button>
        <button type="button" class="tool-btn" onclick="bullbyCopyLink()">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
          Lenke
        </button>
        <button type="button" class="tool-btn" onclick="window.print()">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          Skriv ut
        </button>
      </div>
    </div>

    <div class="reader-layout">
      <article <?php post_class( 'reader-article' ); ?>>
        <?php if ( ! empty( $cats ) ) : ?>
          <div class="art-tags" style="margin-bottom:10px;">
            <?php foreach ( $cats as $c ) : ?>
              <a class="art-tag" href="<?php echo esc_url( get_category_link( $c->term_id ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <h1><?php the_title(); ?></h1>

        <div class="reader-meta">
          <span>Av <a class="author-link" href="<?php echo esc_url( $member_page ? get_permalink( $member_page->ID ) : get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a></span>
          <span><?php echo esc_html( get_the_date( 'j. F Y' ) ); ?></span>
          <span><?php echo esc_html( bullby_estimate_read_mins( $post_id ) ); ?> min lesetid</span>
          <a class="comment-jump" href="#comments">
            <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <?php echo esc_html( $comm_count . ' kommentar' . ( 1 === $comm_count ? '' : 'er' ) ); ?>
          </a>
        </div>

        <div class="prose">
          <?php the_content(); ?>
        </div>

        <?php
        if ( comments_open() || get_comments_number() ) {
          comments_template();
        }
        ?>

        <nav class="essay-nav" aria-label="Forrige og neste innlegg">
          <?php if ( $prev_post ) : ?>
            <a class="essay-nav-btn" href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>">
              <span class="essay-nav-label">← Eldre innlegg (<?php echo esc_html( get_the_date( 'Y', $prev_post->ID ) ); ?>)</span>
              <span class="essay-nav-title"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
            </a>
          <?php else : ?>
            <div></div>
          <?php endif; ?>

          <?php if ( $next_post ) : ?>
            <a class="essay-nav-btn next" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>">
              <span class="essay-nav-label">Nyere innlegg (<?php echo esc_html( get_the_date( 'Y', $next_post->ID ) ); ?>) →</span>
              <span class="essay-nav-title"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
            </a>
          <?php else : ?>
            <div></div>
          <?php endif; ?>
        </nav>
      </article>

      <aside class="sidebar">
        <div id="bullby-toc-slot"></div>

        <div class="sbox">
          <span class="kicker">Forfatter</span>
          <h4><?php echo esc_html( $author_name ); ?></h4>
          <p>Se alle publiserte innlegg fra <?php echo esc_html( $author_name ); ?> i BullBy-arkivet.</p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a class="sbox-btn" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">Alle innlegg →</a>
            <?php if ( $member_page ) : ?>
              <a class="btn-ghost" href="<?php echo esc_url( get_permalink( $member_page->ID ) ); ?>">Biografi</a>
            <?php endif; ?>
          </div>
        </div>

        <?php
        $rel_args = array(
          'post_type'           => 'post',
          'post_status'         => 'publish',
          'posts_per_page'      => 6,
          'post__not_in'        => array( $post_id ),
          'ignore_sticky_posts' => true,
        );
        if ( ! empty( $cats ) ) {
          $rel_args['category__in'] = wp_list_pluck( $cats, 'term_id' );
        }
        $rel_q = new WP_Query( $rel_args );
        if ( $rel_q->have_posts() ) : ?>
          <div class="sbox">
            <span class="kicker">Relatert lesning</span>
            <h4>Flere innlegg om temaet</h4>
            <ul class="s-links">
              <?php while ( $rel_q->have_posts() ) : $rel_q->the_post(); ?>
                <li>
                  <a href="<?php the_permalink(); ?>">
                    <span><?php the_title(); ?></span>
                    <span class="s-badge"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
                  </a>
                </li>
              <?php endwhile; wp_reset_postdata(); ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="sbox sbox-dark">
          <span class="kicker" style="color:rgba(255,255,255,0.68);">Bidra til debatten</span>
          <h4>Skriv for BullBy</h4>
          <p>Nettstedet er åpent for faglige innlegg om norsk byutvikling, boligpolitikk, samferdsel og byhistorie.</p>
          <a class="sbox-btn" style="background:#FFFFFF;color:var(--fjord-deep);" href="<?php echo esc_url( home_url( '/send-inn-innlegg/' ) ); ?>">Send inn innlegg →</a>
        </div>
      </aside>
    </div>
  </div>
</main>

<?php
endwhile;
get_footer();
