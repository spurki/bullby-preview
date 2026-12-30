<?php
/**
 * Search Results Template
 *
 * @package BullBy_Editorial
 */

get_header();
$q = get_search_query();
?>

<main id="main-content" class="archive-section">
  <div class="wrap archive-grid">
    <div>
      <div class="feed-header">
        <div>
          <span class="kicker">Søk i arkivet</span>
          <h1><?php echo $q ? sprintf( 'Søkeresultater for «%s»', esc_html( $q ) ) : 'Søk i BullBy'; ?></h1>
        </div>
        <span class="feed-count"><?php echo esc_html( (int) $GLOBALS['wp_query']->found_posts ); ?> treff</span>
      </div>

      <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:10px;margin-bottom:24px;">
        <input type="search" name="s" value="<?php echo esc_attr( $q ); ?>" placeholder="Skriv inn søkeord…" style="flex:1;background:var(--surface);border:1px solid var(--rule-strong);border-radius:var(--radius);padding:10px 14px;font-size:14px;" />
        <button type="submit" class="btn-primary">Søk</button>
      </form>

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
        <p style="padding:28px 0;color:var(--ink-2);">Ingen innlegg eller sider matchet «<?php echo esc_html( $q ); ?>». Prøv et kortere søkeord eller utforsk hovedtemaene.</p>
      <?php endif; ?>
    </div>

    <?php get_sidebar(); ?>
  </div>
</main>

<?php get_footer(); ?>
