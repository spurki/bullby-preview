<?php
/**
 * Template Part — Reusable Editorial Article Row
 *
 * @package BullBy_Editorial
 */

$post_id    = get_the_ID();
$lead_img   = bullby_get_lead_image( $post_id );
$cats       = get_the_category( $post_id );
$cats       = array_values(
	array_filter(
		$cats,
		function ( $c ) {
			return 'Ukategorisert' !== $c->name && 'uncategorized' !== $c->slug;
		}
	)
);
$read_mins  = bullby_estimate_read_mins( $post_id );
$comm_count = (int) get_comments_number( $post_id );
?>
<article <?php post_class( 'article-row ' . ( $lead_img ? '' : 'no-thumb' ) ); ?>>
  <div>
    <?php if ( ! empty( $cats ) ) : ?>
      <div class="art-tags">
        <?php foreach ( array_slice( $cats, 0, 3 ) as $c ) : ?>
          <a class="art-tag" href="<?php echo esc_url( get_category_link( $c->term_id ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="art-excerpt"><?php echo esc_html( bullby_get_clean_excerpt( $post_id, 225 ) ); ?></p>

    <div class="meta-row">
      <span><?php echo esc_html( get_the_date( 'j. F Y', $post_id ) ); ?></span>
      <span>Av <a class="author-link" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a></span>
      <span><?php echo esc_html( $read_mins ); ?> min</span>
      <?php if ( $comm_count > 0 ) : ?>
        <a class="comment-jump" href="<?php echo esc_url( get_comments_link( $post_id ) ); ?>">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <?php echo esc_html( $comm_count ); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ( $lead_img ) : ?>
    <a class="art-thumb-wrap" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <img class="art-thumb" src="<?php echo esc_url( $lead_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" onerror="this.parentElement.style.display='none';this.parentElement.parentElement.classList.add('no-thumb')" />
    </a>
  <?php endif; ?>
</article>
