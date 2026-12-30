<?php
/**
 * 404 Template — Clean Nordic Not Found Page
 *
 * @package BullBy_Editorial
 */

get_header();
?>
<main id="main-content" class="reader-view">
  <div class="wrap" style="max-width:720px;padding-top:32px;padding-bottom:64px;">
    <span class="kicker">Feil 404</span>
    <h1 style="font-size:42px;margin:12px 0 16px;">Fant ikke siden du lette etter</h1>
    <p style="font-size:17px;color:var(--ink-2);margin-bottom:26px;">
      Lenken kan være flyttet eller fjernet. Bruk søket under eller gå tilbake til forsiden og arkivet.
    </p>
    <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:10px;margin-bottom:24px;">
      <input type="search" name="s" placeholder="Søk i alle innlegg og fagsider…" style="flex:1;background:var(--surface);border:1px solid var(--rule-strong);border-radius:var(--radius);padding:11px 14px;font-size:14px;" />
      <button type="submit" class="btn-primary">Søk</button>
    </form>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a class="btn-ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Tilbake til forsiden</a>
      <a class="btn-ghost" href="<?php echo esc_url( home_url( '/hvem-er-vi/' ) ); ?>">Hvem er vi?</a>
      <a class="btn-ghost" href="<?php echo esc_url( home_url( '/byhistorie/bymiljoarkivet/' ) ); ?>">Bymiljøarkivet</a>
    </div>
  </div>
</main>
<?php get_footer(); ?>
