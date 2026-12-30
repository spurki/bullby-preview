<?php
/**
 * Footer template — 4-Column Architectural Footer, ⌘K Live Search Modal & Image Lightbox
 *
 * @package BullBy_Editorial
 */

$org_nr   = get_theme_mod( 'bullby_org_nr', '914 425 301' );
$bank_acc = get_theme_mod( 'bullby_bank_account', '6017 05 10383' );
$editors  = get_theme_mod( 'bullby_editors', 'Lars Krogh, Gustav Nielsen & Einar Spurkeland' );
$email    = get_theme_mod( 'bullby_contact_email', 'larskrogh46@gmail.com' );
?>

<footer class="site-footer">
  <div class="wrap">
    <div class="fgrid">
      <div>
        <h4>BULLBY</h4>
        <p><strong>Nettverk for byutviklingens lange linjer.</strong> Stiftet 5. desember 2011 som et uavhengig, ikke-kommersielt nettverk av planleggere, arkitekter og forskere i Norge.</p>
        <p style="font-family:var(--mono);font-size:11px;color:rgba(255,255,255,0.62);">
          Org.nr: <?php echo esc_html( $org_nr ); ?> • Bank: <?php echo esc_html( $bank_acc ); ?><br/>
          Redaksjon: <?php echo esc_html( $editors ); ?><br/>
          Kontakt: <a href="mailto:<?php echo esc_attr( $email ); ?>" style="text-decoration:underline;"><?php echo esc_html( $email ); ?></a>
        </p>
      </div>
      <div>
        <h4>Temaer</h4>
        <ul class="flist">
          <li><a href="<?php echo esc_url( home_url( '/bymiljo/' ) ); ?>">Bymiljø og sentrum</a></li>
          <li><a href="<?php echo esc_url( home_url( '/boligpolitikk/' ) ); ?>">Boliger og lokalsamfunn</a></li>
          <li><a href="<?php echo esc_url( home_url( '/natur-og-klima/' ) ); ?>">Natur og klima</a></li>
          <li><a href="<?php echo esc_url( home_url( '/areal-og-transport/' ) ); ?>">Areal og transport</a></li>
          <li><a href="<?php echo esc_url( home_url( '/areal-og-transport/samarbeid-for-groruddalen/' ) ); ?>">Groruddalen Miljøforum</a></li>
          <li><a href="<?php echo esc_url( home_url( '/omradeutvikling/' ) ); ?>">Områdeutvikling</a></li>
          <li><a href="<?php echo esc_url( home_url( '/byhistorie/' ) ); ?>">Byhistorie &amp; Bymiljøarkivet</a></li>
        </ul>
      </div>
      <div>
        <h4>Fag &amp; Ressurser</h4>
        <ul class="flist">
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/artikler/' ) ); ?>">Artikler</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/rapporter/' ) ); ?>">Rapporter</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/presentasjoner/' ) ); ?>">Presentasjoner</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/konferanser/' ) ); ?>">Konferanser</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/ekskursjoner/' ) ); ?>">Ekskursjoner</a></li>
          <li><a href="<?php echo esc_url( home_url( '/fagstoff/lenker/' ) ); ?>">Lenker &amp; planmyndigheter</a></li>
          <li><a href="<?php echo esc_url( home_url( '/levende-fagstoff-pa-nettet/' ) ); ?>">Fagstoff på nettet</a></li>
        </ul>
      </div>
      <div>
        <h4>Om nettverket</h4>
        <ul class="flist">
          <li><a href="<?php echo esc_url( home_url( '/om-bull/' ) ); ?>">Om BullBy</a></li>
          <li><a href="<?php echo esc_url( home_url( '/hvem-er-vi/' ) ); ?>">Hvem er vi?</a></li>
          <li><a href="<?php echo esc_url( home_url( '/informasjonsider/' ) ); ?>">BullBy-møter &amp; informasjon</a></li>
          <li><a href="<?php echo esc_url( home_url( '/referater-fra-tidligere-bullby-moter/' ) ); ?>">Møtereferater</a></li>
          <li><a href="<?php echo esc_url( home_url( '/vi-mener/' ) ); ?>">Vi mener</a></li>
          <li><a href="<?php echo esc_url( home_url( '/om-bull/vedtekter-og-felles-retningslinjer-for-bull/' ) ); ?>">Vedtekter &amp; retningslinjer</a></li>
          <li><a href="<?php echo esc_url( home_url( '/stott-bullby-okonomisk/' ) ); ?>">Støtt BullBy økonomisk</a></li>
          <li><a href="<?php echo esc_url( home_url( '/personvernerklaering/' ) ); ?>">Personvernerklæring</a></li>
        </ul>
      </div>
    </div>
    <div class="fbottom">
      <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> • Redigeres etter Redaktørplakaten</span>
      <span><a href="#top" style="color:inherit;">Til toppen ↑</a></span>
    </div>
  </div>
</footer>

<!-- ⌘K Live Command Search Modal (falls back cleanly to native WP search on Enter) -->
<div class="modal-backdrop" id="bullby-search-modal" onclick="if(event.target===this)bullbyCloseSearch()">
  <div class="search-modal" role="dialog" aria-modal="true" aria-label="Søk i hele BullBy">
    <form class="search-modal-head" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <svg class="ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
      <input id="bullby-modal-search-input" name="s" type="search" autocomplete="off" placeholder="Søk i innlegg, fagsider og medlemmer… (Enter for alle treff)" />
      <button type="button" class="tool-btn" onclick="bullbyCloseSearch()">Esc</button>
    </form>
    <div class="search-modal-body" id="bullby-modal-search-results"></div>
  </div>
</div>

<!-- Click-to-zoom Architectural Image Lightbox -->
<div class="lightbox-backdrop" id="bullby-lightbox" onclick="if(event.target===this)bullbyCloseLightbox()" role="dialog" aria-modal="true" aria-label="Bildeforstørrelse">
  <button type="button" class="lightbox-close" onclick="bullbyCloseLightbox()" aria-label="Lukk bilde">
    <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
    Lukk
  </button>
  <img id="bullby-lightbox-img" src="" alt="" />
  <div class="lightbox-cap" id="bullby-lightbox-cap"></div>
</div>

<div class="toast" id="bullby-toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
