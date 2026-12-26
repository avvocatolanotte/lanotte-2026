<?php
/**
 * Template Name: Contatti
 *
 * @package lanotte-2026
 */
get_header();
while (have_posts()): the_post();

// Indirizzo per Google Maps embed (URL encoded)
$indirizzo_raw = lanotte_indirizzo();
$indirizzo_query = rawurlencode(strip_tags(str_replace(["\n", "\r"], ', ', $indirizzo_raw)));
$map_embed_acf = function_exists('get_field') ? get_field('map_embed') : '';
?>

<section class="hero-internal" style="padding:60px 0 40px">
  <div class="container">
    <?php lanotte_breadcrumbs(); ?>
    <h1 style="font-size:clamp(32px,5vw,52px);line-height:1.1;margin-bottom:14px">Parliamone.</h1>
    <p class="subtitle" style="max-width:680px">Per appuntamenti e richieste di preventivo può telefonare allo Studio, scrivere su WhatsApp o usare il modulo qui sotto. Per le urgenze penali telefoni al cellulare <?php echo esc_html(lanotte_cellulare()); ?>.</p>
  </div>
</section>

<!-- QUICK ACTIONS bar: 3 CTA giganti, mobile-first -->
<section style="background:#fff;padding:24px 0;border-bottom:1px solid #e5e7eb">
  <div class="container">
    <div class="quick-actions">
      <a href="tel:<?php echo esc_attr(lanotte_phone(true)); ?>" class="qa-btn qa-tel">
        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.515l.7 2.8a2 2 0 01-.5 1.953l-1.27 1.27a16 16 0 006.586 6.586l1.27-1.27a2 2 0 011.953-.502l2.8.7A2 2 0 0121 18.72V21a2 2 0 01-2 2C9.611 23 1 14.389 1 5z"/></svg>
        <div>
          <strong>Telefono</strong>
          <span><?php echo esc_html(lanotte_phone()); ?></span>
        </div>
      </a>
      <a href="<?php echo esc_url(lanotte_whatsapp_url()); ?>" target="_blank" rel="noopener" class="qa-btn qa-wa">
        <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        <div>
          <strong>WhatsApp</strong>
          <span>Risposta rapida</span>
        </div>
      </a>
      <a href="mailto:<?php echo esc_attr(lanotte_email()); ?>" class="qa-btn qa-mail">
        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <div>
          <strong>Email</strong>
          <span>Scriva allo Studio</span>
        </div>
      </a>
    </div>
  </div>
</section>

<section class="block contact" style="padding:60px 0">
  <div class="container contact-grid">

    <div class="contact-info">
      <div class="section-eyebrow">Studio Legale LANOTTE &amp; Partners</div>
      <h2 style="font-size:clamp(26px,3.5vw,34px);line-height:1.2;margin:8px 0 14px">Come scriverci.</h2>
      <p class="intro" style="font-size:15.5px;line-height:1.65;margin:0 0 28px">Di regola rispondiamo entro 24 ore lavorative. Per le <strong>urgenze penali</strong> è disponibile il cellulare <?php echo esc_html(lanotte_cellulare()); ?>, che risponde appena possibile, compatibilmente con udienze e impegni.</p>

      <div class="contact-row">
        <div class="contact-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a7 7 0 0114 0c0 5.5-7 10-7 10z"/><circle cx="12" cy="11" r="2.5"/></svg></div>
        <div class="contact-text">
          <strong>Sede</strong>
          <p><?php echo nl2br(esc_html($indirizzo_raw)); ?></p>
        </div>
      </div>

      <div class="contact-row">
        <div class="contact-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.515l.7 2.8a2 2 0 01-.5 1.953l-1.27 1.27a16 16 0 006.586 6.586l1.27-1.27a2 2 0 011.953-.502l2.8.7A2 2 0 0121 18.72V21a2 2 0 01-2 2C9.611 23 1 14.389 1 5z"/></svg></div>
        <div class="contact-text">
          <strong>Telefono</strong>
          <p><a href="tel:<?php echo esc_attr(lanotte_phone(true)); ?>"><?php echo esc_html(lanotte_phone()); ?></a> <span style="color:#94a3b8;font-size:13px">Studio</span></p>
          <p><a href="tel:<?php echo esc_attr(lanotte_cellulare(true)); ?>"><?php echo esc_html(lanotte_cellulare()); ?></a> <span style="color:#94a3b8;font-size:13px">cellulare Avv. LANOTTE</span></p>
          <small><?php echo esc_html(lanotte_orari()); ?></small>
        </div>
      </div>

      <div class="contact-row">
        <div class="contact-icon" style="background:#dcfce7;color:#16a34a"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg></div>
        <div class="contact-text">
          <strong>WhatsApp</strong>
          <p><a href="<?php echo esc_url(lanotte_whatsapp_url()); ?>" target="_blank" rel="noopener">Scriva subito</a></p>
          <small>Messaggi e documenti · per le urgenze, telefoni</small>
        </div>
      </div>

      <div class="contact-row">
        <div class="contact-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
        <div class="contact-text">
          <strong>Email &amp; PEC</strong>
          <p><a href="mailto:<?php echo esc_attr(lanotte_email()); ?>"><?php echo esc_html(lanotte_email()); ?></a></p>
          <small><a href="mailto:<?php echo esc_attr(lanotte_pec()); ?>" style="color:inherit"><?php echo esc_html(lanotte_pec()); ?></a> (PEC)</small>
        </div>
      </div>
    </div>

    <div class="contact-form">
      <h3 style="font-family:var(--serif);font-size:24px;color:var(--navy);margin:0 0 8px">Scriva allo Studio</h3>
      <p style="font-size:14.5px;color:#475569;margin:0 0 22px">Compili il modulo: di regola rispondiamo entro 24 ore lavorative.</p>
      <div id="contatti-argomento" class="contatti-argomento" hidden></div>
      <?php
      $cf7 = function_exists('get_field') ? get_field('cf7_shortcode') : '';
      if (!$cf7 && shortcode_exists('contact-form-7')) {
          $cf7 = '[contact-form-7 id="40f20ae" title="Contact Form (pagina contatti)"]';
      }
      if ($cf7 && shortcode_exists('contact-form-7')) {
          echo do_shortcode($cf7);
          echo '<p class="contact-privacy-note">Inviando il modulo chiede allo Studio di ricontattarLa per la Sua richiesta. I dati sono trattati secondo l\'<a href="' . esc_url(home_url('/privacy/')) . '" target="_blank" rel="noopener">informativa privacy</a> e non vengono usati per comunicazioni promozionali senza consenso. Il modulo è protetto da reCAPTCHA: si applicano le <a href="https://policies.google.com/privacy?hl=it" target="_blank" rel="noopener">Norme sulla privacy</a> e i <a href="https://policies.google.com/terms?hl=it" target="_blank" rel="noopener">Termini di servizio</a> di Google.</p>';
      } else {
          // Mostriamo SEMPRE il form HTML pulito (non the_content() che potrebbe
          // contenere blocchi duplicati ereditati dal seed/import precedente)
          ?>
              <form action="mailto:<?php echo esc_attr(lanotte_email()); ?>" method="post" enctype="text/plain" class="fallback-form">
                <label>Nome e cognome
                  <input type="text" name="nome" required>
                </label>
                <label>Email
                  <input type="email" name="email" required>
                </label>
                <label>Telefono
                  <input type="tel" name="telefono">
                </label>
                <label>Materia
                  <select name="materia">
                    <option>Civile</option>
                    <option>Penale</option>
                    <option>Lavoro</option>
                    <option>Commerciale</option>
                    <option>Famiglia</option>
                    <option>Altro</option>
                  </select>
                </label>
                <label>Messaggio
                  <textarea name="messaggio" rows="5" required></textarea>
                </label>
                <label class="check">
                  <input type="checkbox" required>
                  <span>Ho letto l'<a href="<?php echo esc_url(home_url('/privacy/')); ?>" target="_blank">informativa privacy</a> e acconsento al trattamento.</span>
                </label>
                <button type="submit" class="btn btn-primary">Invii il messaggio →</button>
              </form>
              <?php
      }
      ?>
    </div>

  </div>
</section>

<!-- La sede: foto e accesso, prima della mappa (26/12/2026) -->
<section class="foto-sede" style="background:#fff;padding:0 0 56px">
  <div class="container foto-sede-riga">
    <picture><source type="image/webp" srcset="<?php echo esc_url(LANOTTE_THEME_URI); ?>/assets/img/studio/accoglienza.webp"><img src="<?php echo esc_url(LANOTTE_THEME_URI); ?>/assets/img/studio/accoglienza.jpg" alt="L'accoglienza dello Studio a Barletta" width="900" height="600" loading="lazy" decoding="async"></picture>
    <div>
      <h2>La sede a Barletta</h2>
      <p>Viale Falcone e Borsellino, 75. Si riceve per appuntamento, in sede o in videoconsulenza.</p>
    </div>
  </div>
</section>

<!-- MAPPA in primo piano, full width banner -->
<section style="background:#fff;padding:0">
  <div class="map-wrap">
    <?php /* La mappa di Google si carica solo su richiesta (decisione dell'Avvocato, 11/10/2026): prima del clic
             nessuna richiesta a Google Maps, che riceverebbe l'indirizzo IP e potrebbe impostare propri cookie.
             Il contenuto di <template> non viene caricato dal browser finché non lo si inserisce nella pagina. */ ?>
    <div class="map-consenso" id="map-consenso">
      <p>La mappa è fornita da Google Maps: se la apre, Google riceve il Suo indirizzo IP e può impostare propri cookie.</p>
      <button type="button" class="map-consenso-btn" id="map-consenso-btn">Visualizzi la mappa</button>
    </div>
    <template id="map-sede">
    <?php if ($map_embed_acf): ?>
      <?php echo $map_embed_acf; ?>
    <?php else: ?>
      <iframe
        src="https://www.google.com/maps?q=<?php echo esc_attr($indirizzo_query); ?>&output=embed&z=15"
        width="100%"
        height="380"
        style="border:0;display:block"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Sede Studio Legale LANOTTE &amp; Partners — Barletta"
        allowfullscreen></iframe>
    <?php endif; ?>
    </template>
    <script>
    (function () {
      var b = document.getElementById('map-consenso-btn');
      if (!b) return;
      b.addEventListener('click', function () {
        var t = document.getElementById('map-sede'), c = document.getElementById('map-consenso');
        if (!t || !c || !t.content) return;
        c.parentNode.insertBefore(t.content.cloneNode(true), c);
        c.parentNode.removeChild(c);
      });
    })();
    </script>
    <a href="https://www.google.com/maps?q=<?php echo esc_attr($indirizzo_query); ?>" target="_blank" rel="noopener" class="map-cta">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a7 7 0 0114 0c0 5.5-7 10-7 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
      Apra in Google Maps →
    </a>
  </div>
</section>

<section class="block-sm" style="background:var(--cream);padding:50px 0">
  <div class="container">
    <div class="section-title" style="text-align:center;margin-bottom:30px">
      <div class="divider-dot"></div>
      <div class="section-eyebrow">Come raggiungerci</div>
      <h2 style="font-size:clamp(24px,3vw,30px);margin:8px 0 0">Indicazioni stradali</h2>
    </div>
    <div class="indicazioni-grid">
      <div class="ind-card">
        <div class="ind-icon"><svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 16H9m10 0h3v-3.15a1 1 0 00-.84-.99L16 11l-2.7-3.6a1 1 0 00-.8-.4H5.24a2 2 0 00-1.8 1.1l-.8 1.63A6 6 0 002 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg></div>
        <h4>In auto</h4>
        <p>Uscita A14 "Andria-Barletta" o "Canosa". Da entrambe, circa 15 minuti. Parcheggio sulla strada o nelle vicinanze.</p>
      </div>
      <div class="ind-card">
        <div class="ind-icon"><svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="14" rx="2"/><path d="M4 12h16M9 18l-2 3M15 18l2 3"/><circle cx="8" cy="15" r="1" fill="currentColor"/><circle cx="16" cy="15" r="1" fill="currentColor"/></svg></div>
        <h4>In treno</h4>
        <p>Stazione di Barletta sulla linea adriatica (Bari-Foggia). Da lì 8 minuti in taxi o autobus.</p>
      </div>
      <div class="ind-card">
        <div class="ind-icon"><svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z"/></svg></div>
        <h4>In aereo</h4>
        <p>Aeroporto di Bari "Karol Wojtyła" a 60 km. Collegamento treno/bus diretto verso Barletta.</p>
      </div>
    </div>
  </div>
</section>

<style>
/* ===== QUICK ACTIONS ===== */
.quick-actions{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.qa-btn{display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:8px;text-decoration:none;color:#fff;transition:transform .2s,box-shadow .2s;min-height:64px}
.qa-btn:hover{transform:translateY(-2px);box-shadow:0 12px 24px -12px rgba(15,23,42,.25)}
.qa-btn svg{flex-shrink:0}
.qa-btn div{display:flex;flex-direction:column;line-height:1.2}
.qa-btn strong{font-size:15px;font-weight:600;letter-spacing:.01em}
.qa-btn span{font-size:12.5px;opacity:.85;margin-top:2px}
.qa-wa{background:#15803d}
.qa-wa span{opacity:1}
.qa-tel{background:var(--navy,#0f172a)}
.qa-mail{background:var(--gold,#b89968);color:var(--navy,#0E1A33)}

/* ===== MAPPA ===== */
.map-wrap{position:relative;width:100%}
.map-wrap iframe{display:block;width:100%}
.map-consenso{min-height:380px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;padding:32px 16px 80px;background:#eef1f5;text-align:center}
.map-consenso p{max-width:520px;margin:0;font-size:14.5px;line-height:1.6;color:#475569}
.map-consenso-btn{background:var(--navy,#0f172a);color:#fff;border:0;border-radius:6px;padding:12px 22px;font-size:15px;font-weight:600;cursor:pointer}
.map-consenso-btn:hover,.map-consenso-btn:focus-visible{background:var(--gold,#b89968);color:var(--navy,#0E1A33)}
.map-cta{position:absolute;bottom:16px;right:16px;background:#fff;color:var(--navy,#0f172a);padding:10px 16px;border-radius:6px;font-size:13.5px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;box-shadow:0 8px 20px -8px rgba(0,0,0,.3);transition:transform .2s,background .2s,color .2s}
.map-cta:hover{transform:translateY(-2px);background:var(--gold,#b89968);color:var(--navy,#0E1A33)}

/* ===== CONTACT GRID ===== */
.contact-grid{display:grid;grid-template-columns:1fr 1.1fr;gap:48px;align-items:start}
.contact-grid > *{min-width:0} /* 25/10/2026: sul telefono il riquadro dei recapiti era largo 370 px in 342 e usciva a destra */
/* Campi del modulo elastici: ristretta la griglia, la textarea (339,5 px intrinseci) usciva dal riquadro (rilievo di Codex). */
.contact-form input:not([type=checkbox]):not([type=radio]):not([type=submit]),.contact-form select,.contact-form textarea{max-width:100%;box-sizing:border-box}
.contact-row{display:flex;gap:16px;padding:16px 0;border-bottom:1px solid #f1f5f9}
.contact-row:last-child{border-bottom:0}
.contact-icon{flex-shrink:0;width:44px;height:44px;border-radius:10px;background:rgba(184,153,104,.12);color:var(--gold,#b89968);display:flex;align-items:center;justify-content:center}
.contact-icon svg{width:22px;height:22px}
.contact-text{flex:1;min-width:0}
.contact-text strong{display:block;font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:#94a3b8;font-weight:700;margin-bottom:4px}
.contact-text p{margin:0;font-size:15px;line-height:1.5;color:var(--navy,#0f172a);word-break:break-word}
.contact-text p a{color:var(--navy,#0f172a);text-decoration:none;border-bottom:1px solid var(--gold,#b89968);transition:color .2s}
.contact-text p a:hover{color:var(--gold,#b89968)}
.contact-text small{display:block;font-size:13px;color:#64748b;margin-top:4px;line-height:1.4}
.contact-text small a{color:inherit}

.contatti-argomento{margin:0 0 20px;padding:14px 16px;border-left:4px solid var(--gold,#b89968);background:#fdfbf5;font-size:16px;line-height:1.55;color:#1f2733}
.contatti-argomento strong{display:block;color:var(--navy,#0f172a)}

/* ===== CONTACT FORM ===== */
.contact-form{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:32px;border-top:4px solid var(--gold,#b89968)}
.fallback-form{display:flex;flex-direction:column;gap:14px}
.fallback-form label{display:flex;flex-direction:column;font-size:13px;font-weight:600;color:var(--navy,#0f172a);letter-spacing:.02em}
.fallback-form input,.fallback-form select,.fallback-form textarea{margin-top:6px;padding:12px 14px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;font-family:inherit;background:#fff;color:#0f172a;transition:border-color .2s}
.fallback-form input:focus,.fallback-form select:focus,.fallback-form textarea:focus{outline:none;border-color:var(--gold,#b89968);box-shadow:0 0 0 3px rgba(184,153,104,.15)}
.fallback-form textarea{resize:vertical;min-height:120px}
.fallback-form .check{flex-direction:row;align-items:flex-start;gap:10px;font-weight:400;font-size:13px;color:#475569;line-height:1.5}
.fallback-form .check input{margin:2px 0 0;flex-shrink:0}
.fallback-form .check a{color:var(--navy,#0f172a)}
.fallback-form button{margin-top:10px;width:100%;padding:14px;font-size:15px}
.form-note{font-size:11.5px;color:#94a3b8;font-style:italic;margin:8px 0 0;text-align:center}
/* 10/11/2026: il modulo Contact Form 7 usciva con lo stile predefinito del browser (campi alti 20 px, pulsante «Invia» 32×20 px): stesso aspetto del modulo di riserva. */
.contact-form .wpcf7 form p{margin:0 0 14px}
.contact-form .wpcf7 label{display:block}
.contact-form .wpcf7 .wpcf7-form-control-wrap{display:block}
.contact-form .wpcf7 input:not([type=checkbox]):not([type=radio]):not([type=submit]):not([type=hidden]),.contact-form .wpcf7 select,.contact-form .wpcf7 textarea{display:block;width:100%;padding:12px 14px;border:1px solid #cbd5e1;border-radius:6px;font-size:16px;line-height:1.4;font-family:inherit;background:#fff;color:#0f172a;transition:border-color .2s}
.contact-form .wpcf7 input:not([type=checkbox]):not([type=radio]):not([type=submit]):not([type=hidden]):focus,.contact-form .wpcf7 select:focus,.contact-form .wpcf7 textarea:focus{outline:none;border-color:var(--gold,#b89968);box-shadow:0 0 0 3px rgba(184,153,104,.15)}
.contact-form .wpcf7 textarea{resize:vertical;min-height:140px;height:160px}
.contact-form .wpcf7 input[type=submit]{display:block;width:100%;min-height:50px;margin-top:6px;padding:14px 22px;border:1px solid transparent;border-radius:2px;background:var(--gold,#b89968);color:var(--navy,#0f172a);font-family:inherit;font-size:15px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;transition:background .2s;-webkit-appearance:none;appearance:none}
.contact-form .wpcf7 input[type=submit]:hover,.contact-form .wpcf7 input[type=submit]:focus-visible{background:#a98655}
.contact-form .wpcf7 input[type=submit]:disabled{opacity:.6;cursor:wait}
.contact-form .wpcf7 .wpcf7-not-valid-tip{display:block;margin-top:4px;font-size:13px;color:#b91c1c}
.contact-form .wpcf7 .wpcf7-response-output{margin:14px 0 0;padding:12px 14px;border:1px solid #cbd5e1;border-radius:6px;font-size:14.5px;line-height:1.5;color:#0f172a}
.contact-form .wpcf7 form.sent .wpcf7-response-output{border-color:#15803d;background:#f0fdf4}
.contact-form .wpcf7 form.invalid .wpcf7-response-output,.contact-form .wpcf7 form.failed .wpcf7-response-output,.contact-form .wpcf7 form.spam .wpcf7-response-output{border-color:#b91c1c;background:#fef2f2}
.contact-form .wpcf7 .wpcf7-spinner{display:block;margin:8px auto 0}

/* ===== INDICAZIONI ===== */
.indicazioni-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ind-card{background:#fff;padding:28px 24px;border-radius:8px;border-top:3px solid var(--gold,#b89968);text-align:center;transition:transform .2s}
.ind-card:hover{transform:translateY(-3px);box-shadow:0 16px 32px -16px rgba(15,23,42,.15)}
.ind-icon{color:var(--gold,#b89968);margin-bottom:12px;display:flex;justify-content:center}
.ind-card h4{font-family:var(--serif);font-size:18px;color:var(--navy,#0f172a);margin:0 0 10px;font-weight:600}
.ind-card p{font-size:14px;color:#475569;line-height:1.6;margin:0}

/* ===== MOBILE BREAKPOINTS ===== */
@media (max-width:900px){
  .contact-grid{grid-template-columns:1fr;gap:32px}
  .indicazioni-grid{grid-template-columns:1fr;gap:14px}
  .contact-form{padding:24px}
}

@media (max-width:680px){
  .quick-actions{grid-template-columns:1fr;gap:10px}
  .qa-btn{padding:14px 16px;min-height:auto}
  .map-wrap iframe{height:320px}
  .map-cta{bottom:12px;right:12px;font-size:12.5px;padding:8px 12px}
  .contact-row{padding:14px 0;gap:12px}
  .contact-icon{width:38px;height:38px;border-radius:8px}
  .contact-icon svg{width:18px;height:18px}
  .contact-text p{font-size:14.5px}
  .ind-card{padding:24px 18px;text-align:left}
  .ind-icon{justify-content:flex-start}
}

@media (max-width:420px){
  .map-wrap iframe{height:260px}
  .contact-form{padding:20px;border-radius:6px}
}
</style>

<?php endwhile; get_footer();
