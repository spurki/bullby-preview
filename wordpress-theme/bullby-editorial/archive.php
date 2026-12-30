<?php
/**
 * Archive Template — Category, Year/Date, Tag & Author Archives
 *
 * @package BullBy_Editorial
 */

get_header();

$kicker = 'Arkiv';
$title  = get_the_archive_title();
$member = null;

if ( is_category() ) {
	$kicker = 'Tema';
	$title  = single_cat_title( '', false );
} elseif ( is_year() ) {
	$kicker = 'Årgang';
	$title  = 'Innlegg fra ' . get_the_date( 'Y' );
} elseif ( is_month() ) {
	$kicker = 'Arkiv';
	$title  = get_the_date( 'F Y' );
} elseif ( is_author() ) {
	$kicker = 'Forfatterarkiv';
	$author = get_queried_object();
	$title  = $author ? $author->display_name : get_the_author();
	$member = bullby_find_member_page_for_author( $title );
}
?>

<main id="main-content" class="archive-section">
  <div class="wrap archive-grid">
    <div>
      <div class="feed-header">
        <div>
          <span class="kicker"><?php echo esc_html( $kicker ); ?></span>
          <h1><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
        </div>
        <span class="feed-count"><?php echo esc_html( (int) $GLOBALS['wp_query']->found_posts ); ?> innlegg</span>
      </div>

      <?php if ( $member ) :
        $m_photo = bullby_get_lead_image( $member->ID );
        ?>
        <div class="member-hero">
          <?php if ( $m_photo ) : ?>
            <img src="<?php echo esc_url( $m_photo ); ?>" alt="<?php echo esc_attr( $member->post_title ); ?>" />
          <?php else : ?>
            <div class="member-initials" aria-hidden="true"><?php echo esc_html( bullby_get_initials( $member->post_title ) ); ?></div>
          <?php endif; ?>
          <div>
            <span class="kicker">Medlem av BullBy</span>
            <p style="margin-top:6px;font-size:14.5px;color:var(--ink-2);"><?php echo esc_html( bullby_get_clean_excerpt( $member->ID, 220 ) ); ?></p>
            <a class="text-cta" style="margin-left:0;margin-top:10px;" href="<?php echo esc_url( get_permalink( $member->ID ) ); ?>">Åpne full medlemsprofil →</a>
          </div>
        </div>
      <?php endif; ?>

      <?php if ( is_year() || is_category() ) :
        $years = bullby_get_years_index();
        $cur_y = is_year() ? (int) get_the_date( 'Y' ) : 0;
        ?>
        <div class="year-bar" style="margin-bottom:22px;">
          <a class="year-btn" href="<?php echo esc_url( home_url( '/#arkiv' ) ); ?>">Alle år</a>
          <?php foreach ( $years as $y ) : ?>
            <a class="year-btn <?php echo ( (int) $y->yr === $cur_y ) ? 'active' : ''; ?>" href="<?php echo esc_url( get_year_link( (int) $y->yr ) ); ?>">
              <?php echo esc_html( $y->yr ); ?><span><?php echo esc_html( $y->cnt ); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ( have_posts() ) :
        while ( have_posts() ) :
          the_post();
          get_template_part( 'template-parts/article-row' );
        endwhile;

        the_posts_pagination(
          array(
            'prev_text' => '← Forrige',
            'next_text' => 'Neste →',
          )
        );
      else : ?>
        <p style="padding:32px 0;color:var(--ink-2);">Fant ingen innlegg i dette arkivet.</p>
      <?php endif; ?>
    </div>

    <?php get_sidebar(); ?>
  </div>
</main>

<?php get_footer(); ?>
