<?php
/**
 * Comments Template — Threaded Editorial Debate + Redaktørplakaten Moderation Notice
 *
 * @package BullBy_Editorial
 */

if ( post_password_required() ) {
	return;
}

$comm_count = (int) get_comments_number();
?>

<section id="comments" class="debate-section">
  <span class="kicker">Offentlig debatt</span>
  <h2>Kommentarer (<?php echo esc_html( $comm_count ); ?>)</h2>
  <p class="debate-sub">Kommentarer på BullBy modereres av redaksjonen etter Redaktørplakaten før publisering.</p>

  <?php if ( have_comments() ) : ?>
    <ol class="comment-list">
      <?php
      wp_list_comments(
        array(
          'style'      => 'ol',
          'short_ping' => true,
          'callback'   => 'bullby_render_comment',
        )
      );
      ?>
    </ol>

    <?php the_comments_navigation(); ?>
  <?php else : ?>
    <p style="color:var(--ink-2);font-size:14.5px;margin-bottom:18px;">Ingen publiserte kommentarer ennå. Vær den første til å bidra i debatten.</p>
  <?php endif; ?>

  <?php
  if ( comments_open() ) {
    comment_form(
      array(
        'title_reply'          => 'Delta i diskusjonen',
        'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h3>',
        'comment_notes_before' => '<p class="comment-notes">Oppgi fullt navn og e-postadresse (e-post publiseres ikke).</p>',
        'label_submit'         => 'Send kommentar til moderering',
      )
    );
  }
  ?>
</section>
