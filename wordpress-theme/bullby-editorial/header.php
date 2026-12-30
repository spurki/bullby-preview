<?php
/**
 * Header template — Compact Architectural Masthead, Sticky Nav & Mobile Drawer
 *
 * @package BullBy_Editorial
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content">Hopp til hovedinnhold</a>

<?php if ( is_singular() ) : ?>
  <div class="read-progress" id="bullby-read-progress" aria-hidden="true"></div>
<?php endif; ?>

<header class="site-header">
  <div class="wrap mast-bar">
    <a class="brand-lockup" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="BullBy forside">
      <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span><span></span></span>
      <span class="brand-title-wrap">
        <span class="brand-wordmark">BULLBY</span>
        <span class="brand-sep" aria-hidden="true"></span>
        <span class="brand-sub">Byutviklingens lange linjer</span>
      </span>
    </a>

    <div class="mast-actions">
      <button type="button" class="cmd-search-btn" onclick="bullbyOpenSearch()" aria-label="Søk i hele arkivet">
        <svg class="ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
        <span class="search-label">Søk i arkivet…</span>
        <span class="cmd-kbd">⌘K</span>
      </button>

      <?php if ( is_user_logged_in() ) : ?>
        <a class="btn-ghost btn-ghost-hide-sm" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
          Nytt innlegg
        </a>
      <?php else : ?>
        <a class="btn-ghost btn-ghost-hide-sm" href="<?php echo esc_url( home_url( '/login/' ) ); ?>">
          <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Logg inn
        </a>
      <?php endif; ?>

      <a class="btn-primary btn-primary-hide-sm" href="<?php echo esc_url( home_url( '/send-inn-innlegg/' ) ); ?>">
        <svg class="ico ico-sm" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z"/></svg>
        Send innlegg
      </a>

      <button type="button" class="mob-menu-btn" id="bullby-mob-menu-btn" onclick="bullbyToggleMobMenu()" aria-expanded="false" aria-controls="bullby-mob-drawer" aria-label="Åpne meny">
        <svg class="ico" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        Meny
      </button>
    </div>
  </div>
</header>

<nav class="nav-bar" aria-label="Hovedmeny">
  <div class="wrap nav-inner">
    <?php
    if ( has_nav_menu( 'primary' ) ) {
      wp_nav_menu(
        array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'nav-list',
          'depth'          => 3,
        )
      );
    } else {
      bullby_fallback_menu();
    }
    ?>
    <div class="nav-meta-right">ORG.NR <?php echo esc_html( get_theme_mod( 'bullby_org_nr', '914 425 301' ) ); ?></div>
  </div>
</nav>

<div class="mob-drawer" id="bullby-mob-drawer">
  <?php
  if ( has_nav_menu( 'primary' ) ) {
    wp_nav_menu(
      array(
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'mob-menu-list',
        'depth'          => 2,
      )
    );
  } else {
    ?>
    <ul class="mob-menu-list">
      <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Forside</a></li>
      <li><a href="<?php echo esc_url( home_url( '/bymiljo/' ) ); ?>">Bymiljø og sentrum</a></li>
      <li><a href="<?php echo esc_url( home_url( '/boligpolitikk/' ) ); ?>">Boliger og lokalsamfunn</a></li>
      <li><a href="<?php echo esc_url( home_url( '/natur-og-klima/' ) ); ?>">Natur og klima</a></li>
      <li><a href="<?php echo esc_url( home_url( '/areal-og-transport/' ) ); ?>">Areal og transport</a></li>
      <li><a href="<?php echo esc_url( home_url( '/omradeutvikling/' ) ); ?>">Områdeutvikling</a></li>
      <li><a href="<?php echo esc_url( home_url( '/byhistorie/' ) ); ?>">Byhistorie &amp; Bymiljøarkivet</a></li>
      <li><a href="<?php echo esc_url( home_url( '/vi-mener/' ) ); ?>">Vi mener</a></li>
      <li><a href="<?php echo esc_url( home_url( '/hvem-er-vi/' ) ); ?>">Hvem er vi?</a></li>
      <li><a href="<?php echo esc_url( home_url( '/om-bull/' ) ); ?>">Om BullBy</a></li>
    </ul>
    <?php
  }
  ?>
  <div class="mob-drawer-actions">
    <a class="btn-primary" href="<?php echo esc_url( home_url( '/send-inn-innlegg/' ) ); ?>">Send inn innlegg</a>
    <?php if ( is_user_logged_in() ) : ?>
      <a class="btn-ghost" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">Skriv innlegg (Admin)</a>
    <?php else : ?>
      <a class="btn-ghost" href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Logg inn</a>
    <?php endif; ?>
  </div>
</div>
