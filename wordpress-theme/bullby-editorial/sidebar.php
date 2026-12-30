<?php
/**
 * Reusable Civic Sidebar — Recent Comments, Native WP Widget Area (MailPoet), Top Contributors & Support Card
 *
 * @package BullBy_Editorial
 */

$recent_comments = get_comments(
	array(
		'number'      => 6,
		'status'      => 'approve',
		'post_status' => 'publish',
	)
);
$top_authors    = bullby_get_top_authors( 8 );
$street_img     = bullby_get_theme_image( 'bullby_streetscape_image', 'streetscape.jpg' );
$org_nr         = get_theme_mod( 'bullby_org_nr', '914 425 301' );
$bank_acc       = get_theme_mod( 'bullby_bank_account', '6017 05 10383' );
?>
<aside class="sidebar" role="complementary">

  <?php if ( ! empty( $recent_comments ) ) : ?>
    <div class="sbox">
      <span class="kicker">Fra debatten</span>
      <h4>Siste kommentarer</h4>
      <ul class="recent-comment-list">
        <?php foreach ( $recent_comments as $cm ) :
          $excerpt = wp_trim_words( wp_strip_all_tags( $cm->comment_content ), 18, '…' );
          ?>
          <li class="recent-comment-item">
            <a class="recent-comment-btn" href="<?php echo esc_url( get_comment_link( $cm ) ); ?>">
              <div class="rc-top">
                <span class="rc-author"><?php echo esc_html( $cm->comment_author ); ?></span>
                <span><?php echo esc_html( get_comment_date( 'j. M Y', $cm ) ); ?></span>
              </div>
              <span class="rc-post"><?php echo esc_html( get_the_title( $cm->comment_post_ID ) ); ?></span>
              <span class="rc-snippet">«<?php echo esc_html( $excerpt ); ?>»</span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ( is_active_sidebar( 'sidebar' ) ) : ?>
    <?php dynamic_sidebar( 'sidebar' ); ?>
  <?php endif; ?>

  <?php if ( ! empty( $top_authors ) ) : ?>
    <div class="sbox">
      <span class="kicker">Bidragsytere</span>
      <h4>Mest aktive skribenter</h4>
      <ul class="s-links">
        <?php foreach ( $top_authors as $au ) : ?>
          <li>
            <a href="<?php echo esc_url( $au['url'] ); ?>">
              <span><?php echo esc_html( $au['name'] ); ?></span>
              <span class="s-badge"><?php echo esc_html( $au['count'] ); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="sbox">
    <img src="<?php echo esc_url( $street_img ); ?>" alt="Klassisk nordisk murby og grønn bygate" loading="lazy" style="margin-bottom:16px;border:1px solid var(--rule);aspect-ratio:16/10;object-fit:cover;" />
    <span class="kicker">Uavhengig &amp; ikke-kommersielt</span>
    <h4>Støtt BullBy</h4>
    <p>Alt redaksjonelt og faglig arbeid i BullBy gjøres frivillig. Bidrag går direkte til drift av nettstedet, Bymiljøarkivet og bokutgivelser.</p>
    <p style="font-family:var(--mono);font-size:11.5px;color:var(--ink);">Kontonr: <?php echo esc_html( $bank_acc ); ?> • Org.nr: <?php echo esc_html( $org_nr ); ?></p>
    <a class="sbox-btn" href="<?php echo esc_url( home_url( '/stott-bullby-okonomisk/' ) ); ?>">
      Støtt BullBy økonomisk
      <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
    </a>
  </div>

</aside>
