<?php
/**
 * Single area di competenza
 *
 * Rendering basato su post_content (HTML strutturato dal seed: lead + sezioni + FAQ).
 * Compatibile con ACF Free + Pro (non dipende da repeater fields).
 *
 * @package lanotte-2026
 */
get_header();
while (have_posts()): the_post();

$tagline      = function_exists('get_field') ? get_field('tagline') : '';
$show_urgency = function_exists('get_field') ? (bool) get_field('show_urgency') : false;
if (!$tagline) $tagline = get_the_excerpt();
?>

<section class="hero-internal">
  <div class="container">
    <?php lanotte_breadcrumbs(); ?>
    <h1><?php the_title(); ?></h1>
    <?php if ($tagline): ?>
      <p class="subtitle"><?php echo esc_html($tagline); ?></p>
    <?php endif; ?>

    <?php $area_wa_text = rawurlencode('Buongiorno, vorrei un parere su ' . get_the_title() . '.'); ?>
    <div class="hero-cta">
      <a href="tel:<?php echo esc_attr(lanotte_phone(true)); ?>" class="btn btn-gold" data-lanotte-cta="call" data-lanotte-cta-location="area-hero" aria-label="Chiami lo Studio Legale LANOTTE">
        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 11.19 19a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.32 1.77.58 2.61a2 2 0 0 1-.45 2.11L7.9 9.73a16 16 0 0 0 6.37 6.37l1.29-1.29a2 2 0 0 1 2.11-.45c.84.26 1.71.46 2.61.58A2 2 0 0 1 22 16.92z"/></svg>
        Telefoni ora
      </a>
      <a href="<?php echo esc_url(lanotte_whatsapp_url() . '?text=' . $area_wa_text); ?>" class="btn btn-ghost" target="_blank" rel="noopener" data-lanotte-cta="whatsapp" data-lanotte-cta-location="area-hero" aria-label="Scriva allo Studio su WhatsApp">WhatsApp</a>
    </div>
  </div>
</section>

<section class="area-detail">
  <div class="container">
    <div class="area-detail-grid">
      <article class="area-article">
        <?php
        // Rendering principale: il post_content contiene già lead-p + h2 + body + FAQ
        // strutturati dal seed. È la fonte di verità unica.
        if (get_the_content()) {
            the_content();
        } else {
            // Fallback solo se il post è stato svuotato manualmente
            $lead = function_exists('get_field') ? get_field('lead') : '';
            if ($lead) echo '<p class="lead-p">' . nl2br(esc_html($lead)) . '</p>';
        }
        ?>
      </article>

      <aside class="area-sidebar">
        <div class="sidebar-card">
          <h4>Ha un caso urgente?</h4>
          <p>Contatti lo Studio: di regola rispondiamo entro 24 ore lavorative. Per le urgenze penali è disponibile il cellulare <?php echo esc_html(lanotte_cellulare()); ?>.</p>
          <a href="<?php echo esc_url(get_permalink(get_page_by_path('contatti'))); ?>" class="btn btn-primary">Richieda una consulenza</a>
        </div>

        <?php
        // 23/10/2026: l'area Famiglia e Successioni rimanda alle due pagine dedicate (solo se pubblicate).
        $dedicate = get_post_field('post_name', get_the_ID()) === 'famiglia-successioni'
            ? ['dichiarazione-di-successione' => 'Dichiarazione di successione e volture', 'avvocato-separazione-divorzio' => 'Separazione e divorzio a Barletta', 'avvocato-successioni-eredita' => 'Successioni ed eredità']
            : [];
        $dedicate_pubblicate = [];
        foreach ($dedicate as $slug_dedicata => $etichetta) {
            $pagina = get_page_by_path($slug_dedicata);
            if ($pagina instanceof WP_Post && $pagina->post_status === 'publish') $dedicate_pubblicate[] = [get_permalink($pagina), $etichetta];
        }
        if ($dedicate_pubblicate): ?>
        <div class="sidebar-card" style="background:#fff;border:1px solid var(--border);padding:24px">
          <h4>Approfondimenti</h4>
          <ul class="sidebar-list">
            <?php foreach ($dedicate_pubblicate as [$url_dedicata, $etichetta]): ?>
            <li><a href="<?php echo esc_url($url_dedicata); ?>"><?php echo esc_html($etichetta); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <div class="sidebar-card" style="background:#fff;border:1px solid var(--border);padding:24px">
          <h4>Altre aree</h4>
          <ul class="sidebar-list">
            <?php
            $others = get_posts([
                'post_type'      => 'area',
                'numberposts'    => 12,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'post__not_in'   => [get_the_ID()],
            ]);
            foreach ($others as $o):
            ?>
            <li><a href="<?php echo esc_url(get_permalink($o)); ?>"><?php echo esc_html(get_the_title($o)); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <?php if ($show_urgency): ?>
        <div class="sidebar-card" style="background:var(--navy);color:#fff;border-top-color:var(--gold);padding:24px">
          <h4 style="color:#fff">Penale d'urgenza</h4>
          <p style="color:#cbd5e1">Arresti, fermi, convalide: cellulare per le urgenze penali, con risposta appena possibile, compatibilmente con udienze e impegni.</p>
          <a href="tel:<?php echo esc_attr(lanotte_cellulare(true)); ?>" class="btn btn-gold" style="background:var(--gold)"><?php echo lanotte_icona('telefono'); ?><?php echo esc_html(lanotte_cellulare()); ?></a>
        </div>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<section class="ctastrip">
  <div class="container ctastrip-inner">
    <div>
      <h3>Desidera un parere su <?php echo esc_html(strtolower(get_the_title())); ?>?</h3>
      <p>Prima valutazione o consulenza con preventivo scritto: scelga Lei.</p>
    </div>
    <div class="ctastrip-actions">
      <a href="<?php echo esc_url(get_permalink(get_page_by_path('contatti'))); ?>" class="btn btn-gold">Scriva allo Studio</a>
      <a href="<?php echo esc_url(lanotte_whatsapp_url()); ?>" class="btn btn-ghost" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>
</section>

<style>
.hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.hero-cta .btn{text-transform:uppercase}
@media (max-width:600px){.hero-cta{flex-direction:column}.hero-cta .btn{width:100%}}
.area-article{font-size:16px;line-height:1.7;color:#334155}
.area-article > .lead-p,
.area-article > p:first-child{font-size:18px;line-height:1.7;color:#1d2c4a;margin:0 0 26px;padding-left:14px;border-left:3px solid var(--gold);font-weight:500}
.area-article h2{font-family:var(--serif);font-size:clamp(22px,3vw,28px);color:var(--navy);font-weight:600;margin:38px 0 16px;line-height:1.25}
.area-article h2:first-of-type{margin-top:26px}
.area-article h3{font-family:var(--serif);font-size:20px;color:var(--navy);font-weight:600;margin:28px 0 12px}
.area-article p{margin:0 0 16px}
.area-article ul,.area-article ol{padding-left:22px;margin:0 0 18px}
.area-article li{margin-bottom:8px;line-height:1.65}
.area-article strong{color:#1d2c4a;font-weight:600}
.area-article .faq{margin-top:18px;display:flex;flex-direction:column;gap:14px}
.area-article .faq-item{background:#fafaf7;border-left:3px solid var(--gold);padding:18px 22px;border-radius:0 6px 6px 0}
.area-article .faq-q{font-weight:600;color:var(--navy);font-size:16px;margin-bottom:8px;line-height:1.45}
.area-article .faq-a{font-size:14.5px;line-height:1.6;color:#475569}
.area-article .faq-a p:last-child{margin-bottom:0}

@media (max-width:900px){
  .area-detail-grid{grid-template-columns:1fr !important}
  .area-sidebar{margin-top:32px}
}
@media (max-width:600px){
  .area-article{font-size:15.5px}
  .area-article > .lead-p,
  .area-article > p:first-child{font-size:16.5px;padding-left:12px}
  .area-article .faq-item{padding:14px 16px}
}
</style>

<?php endwhile; get_footer();
