<?php
/**
 * Template Name: Richiesta preventivo
 * Template Post Type: page
 *
 * @package lanotte-2026
 */
$negozio = lanotte_richiesta_servizi_negozio();
$stato   = lanotte_richiesta_stato();
$errori  = $stato['errori'];
$inviata = lanotte_richiesta_inviata();
$scelte  = lanotte_richiesta_scelte();
$val = function($campo) use ($stato) { return esc_attr($stato['valori'][$campo] ?? ''); };
$err = function($campo) use ($errori) {
    if (isset($errori[$campo])) echo '<span class="quote-err" id="err-' . esc_attr($campo) . '">' . esc_html($errori[$campo]) . '</span>';
};
$att = function($campo) use ($errori) { if (isset($errori[$campo])) echo ' aria-invalid="true" aria-describedby="err-' . esc_attr($campo) . '"'; };
$opzioni = function($campo) use ($scelte, $stato) {
    foreach ($scelte[$campo] as $o) echo '<option' . selected($stato['valori'][$campo] ?? '', $o, false) . '>' . esc_html($o) . '</option>';
};
$servizi_url = home_url('/servizi-online/');
get_header();
?>

<section style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);color:#fff;padding:60px 0 50px">
  <div class="container">
    <nav style="font-size:13px;color:#cbd5e1;margin-bottom:14px">
      <a href="<?php echo esc_url(home_url('/')); ?>" style="color:#cbd5e1">Home</a>
      <span style="opacity:.5;margin:0 8px">&gt;</span>
      <a href="<?php echo esc_url(get_permalink(get_page_by_path('onorari')) ?: home_url('/onorari/')); ?>" style="color:#cbd5e1">Onorari e servizi</a>
      <span style="opacity:.5;margin:0 8px">&gt;</span>
      <span style="color:#b89968">Richiesta preventivo</span>
    </nav>
    <h1 style="font-family:var(--serif);font-size:44px;font-weight:600;line-height:1.1;margin:0 0 14px;color:#fff">Richiesta di preventivo scritto</h1>
    <p style="font-size:17px;color:#cbd5e1;max-width:720px;margin:0;line-height:1.6">Prima di ogni incarico lo Studio invia un preventivo scritto (art. 11 D.Lgs. 216/2026). Compili la richiesta indicando i servizi di interesse: di regola rispondiamo entro 24 ore lavorative.</p>
  </div>
</section>

<section style="background:#fafaf7;padding:60px 0">
  <div class="container">
<?php if ($inviata): ?>
    <div class="quote-block quote-fatto" role="status" id="richiestaInviata" data-apertura="<?php echo esc_attr($inviata); ?>">
      <h2>Richiesta inviata</h2>
      <p>La richiesta è partita verso lo Studio, con i Suoi dati e i servizi scelti. Riceverà un preventivo scritto. Non è stato eseguito alcun pagamento.</p>
      <p>Se c’è un termine che scade a breve, telefoni al <a href="tel:<?php echo esc_attr(lanotte_phone(true)); ?>"><?php echo esc_html(lanotte_phone()); ?></a>.</p>
    </div>
<?php else: ?>
    <div id="cartLayout" class="quote-layout">
      <div>
        <?php if (function_exists('wc_print_notices')) wc_print_notices(); ?>
        <?php if ($errori): ?>
        <div class="quote-avviso" role="alert" tabindex="-1" id="avvisoErrori"><?php echo esc_html($errori['invio'] ?? 'La richiesta non è partita: controlli i campi segnalati.'); ?></div>
        <?php endif; ?>
        <div class="quote-block">
          <div class="quote-block-head">
            <h2>Servizi scelti <span id="cartCountLabel">(<?php echo count($negozio); ?>)</span></h2>
            <a href="<?php echo esc_url($servizi_url); ?>" class="quote-link-back">Aggiunga altri servizi</a>
          </div>
          <?php $err('servizi'); ?>
          <ul class="quote-items" id="cartNegozio" data-numero="<?php echo count($negozio); ?>"<?php if (!$negozio) echo ' hidden'; ?>>
            <?php foreach ($negozio as $s): ?>
            <li>
              <div class="ci-info"><p class="ci-title"><?php echo esc_html($s['nome'] . ($s['quantita'] > 1 ? ' × ' . $s['quantita'] : '')); ?></p><span class="ci-prezzo">Compenso base: <?php echo esc_html($s['prezzo']); ?></span></div>
              <a class="ci-rm" href="<?php echo esc_url($s['rimuovi']); ?>" aria-label="<?php echo esc_attr('Rimuovi ' . $s['nome']); ?>">Rimuovi</a>
            </li>
            <?php endforeach; ?>
          </ul>
          <ul id="cartItems" class="quote-items" hidden></ul>
          <div id="cartEmpty" class="quote-empty"<?php if ($negozio) echo ' hidden'; ?>>
            <h3>Nessun servizio scelto</h3>
            <p>Aggiunga i servizi che Le interessano: potrà chiedere un unico preventivo.</p>
            <a href="<?php echo esc_url($servizi_url); ?>" class="btn btn-primary">I servizi online</a>
          </div>
          <?php if ($negozio): ?><p class="quote-nota-prezzo">Il compenso base è quello pubblicato sul sito. Il compenso dell’incarico è quello del preventivo scritto. Si paga solo dopo averlo accettato.</p><?php endif; ?>
        </div>

        <div class="quote-block" id="formBlock"<?php if (!$negozio) echo ' hidden'; ?>>
          <div class="quote-block-head"><h2>I Suoi dati</h2></div>
          <form id="quoteForm" class="quote-form" method="post" action="<?php echo esc_url(home_url('/carrello/')); ?>">
            <input type="hidden" name="lanotte_richiesta" value="1">
            <?php wp_nonce_field('lanotte_richiesta', '_richiesta', false); ?>
            <input type="hidden" name="servizi_scelti" id="serviziScelti" value="">
            <div class="quote-trappola" aria-hidden="true"><label>Non compilare<input type="text" name="sito_web" tabindex="-1" autocomplete="off"></label></div>
            <div class="form-row">
              <label>Nome e cognome *<input type="text" name="nome" maxlength="120" autocomplete="name" required value="<?php echo $val('nome'); ?>"<?php $att('nome'); ?>><?php $err('nome'); ?></label>
              <label>Email *<input type="email" name="email" maxlength="190" autocomplete="email" required value="<?php echo $val('email'); ?>"<?php $att('email'); ?>><?php $err('email'); ?></label>
            </div>
            <div class="form-row">
              <label>Telefono *<input type="tel" name="telefono" maxlength="40" autocomplete="tel" required value="<?php echo $val('telefono'); ?>"<?php $att('telefono'); ?>><?php $err('telefono'); ?></label>
              <label>Città<input type="text" name="citta" maxlength="80" autocomplete="address-level2" value="<?php echo $val('citta'); ?>"></label>
            </div>
            <label>Sono *
              <select name="qualifica" required<?php $att('qualifica'); ?>><option value="">Scelga un’opzione</option><?php $opzioni('qualifica'); ?></select><?php $err('qualifica'); ?>
            </label>
            <label>Descrizione della questione *
              <textarea name="descrizione" rows="5" maxlength="5000" required<?php if (!isset($errori['descrizione'])) echo ' aria-describedby="notaDati"'; ?> placeholder="Descriva brevemente la situazione, le scadenze e che cosa Le serve."<?php $att('descrizione'); ?>><?php echo esc_textarea($stato['valori']['descrizione'] ?? ''); ?></textarea><?php $err('descrizione'); ?>
            </label>
            <p class="quote-note" id="notaDati" style="text-align:left;margin:0"><strong>Bastano poche righe.</strong> Non scriva dati sulla salute, notizie su reati o procedimenti penali, né nomi di altre persone. I documenti si inviano solo dopo la nostra risposta.</p>
            <label>C’è una scadenza?
              <select name="urgenza"><?php $opzioni('urgenza'); ?></select>
            </label>
            <p class="quote-note" style="text-align:left;margin:0"><strong>Attenzione ai termini.</strong> L’invio della richiesta non sospende le scadenze e non incarica lo Studio di rispettarle. Se il termine è vicino, telefoni.</p>

            <fieldset class="quote-consent">
              <label class="checkbox-line">
                <input type="checkbox" name="privacy" value="1" required<?php $att('privacy'); ?>>
                <span>Ho letto l’<a href="<?php echo esc_url(home_url('/privacy/')); ?>" target="_blank" rel="noopener">informativa privacy</a>. * <?php $err('privacy'); ?></span>
              </label>
              <label class="checkbox-line">
                <input type="checkbox" name="preventivo" value="1" required<?php $att('preventivo'); ?>>
                <span>Ho preso atto che la richiesta non costituisce conferimento d’incarico e che riceverò un preventivo scritto (art. 11 D.Lgs. 216/2026). * <?php $err('preventivo'); ?></span>
              </label>
            </fieldset>

            <button type="submit" class="btn btn-primary" id="submitBtn">Invii la richiesta di preventivo</button>
            <p class="quote-note">Ora non si paga nulla. La richiesta arriva direttamente allo Studio.</p>
          </form>
        </div>
      </div>

      <aside class="quote-sidebar">
        <div class="quote-side-card quote-summary">
          <h4>Riepilogo richiesta</h4>
          <div class="quote-row"><span>Servizi selezionati</span><strong id="sumCount"><?php echo count($negozio); ?></strong></div>
          <div class="quote-row"><span>Tipo preventivo</span><strong>Personalizzato</strong></div>
          <div class="quote-row"><span>Prima risposta</span><strong>di regola entro 24 ore lavorative</strong></div>
          <p>Il preventivo scritto indicherà compenso, modalità di pagamento, tempi e oneri accessori.</p>
        </div>

        <div class="quote-side-card">
          <h4>Cosa succede dopo</h4>
          <ol class="quote-steps">
            <li><strong>Ricezione richiesta</strong><span>Lo Studio prende in carico il messaggio.</span></li>
            <li><strong>Analisi preliminare</strong><span>Valutazione di competenza e urgenza.</span></li>
            <li><strong>Contatto diretto</strong><span>Di regola entro 24 ore lavorative, per telefono o email.</span></li>
            <li><strong>Preventivo scritto</strong><span>Con compenso, spese e oneri, prima di ogni incarico.</span></li>
            <li><strong>Pagamento</strong><span>Solo dopo che Lei ha accettato il preventivo.</span></li>
          </ol>
        </div>

        <div class="quote-side-card quote-urgent">
          <h4>Urgenza penale?</h4>
          <p>Per arresti, fermi, perquisizioni o scadenze immediate.</p>
          <a href="tel:<?php echo esc_attr(lanotte_cellulare(true)); ?>"><?php echo esc_html(lanotte_cellulare()); ?></a>
        </div>
      </aside>
    </div>
<?php endif; ?>
  </div>
</section>

<style>
.quote-layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(280px,1fr);gap:40px;align-items:start}
.quote-block{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:28px;margin-bottom:24px}
.quote-block-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #f1f5f9;flex-wrap:wrap;gap:10px}
.quote-block-head h2{font-family:var(--serif);font-size:24px;color:var(--navy);margin:0;font-weight:600}
.quote-block-head h2 span{color:var(--gold);font-size:18px;font-weight:500}
.quote-link-back{font-size:13.5px;color:var(--gold);font-weight:600}
.quote-items{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px}
.quote-items li{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;padding:18px;background:#fafaf7;border:1px solid #f0e9dc;border-radius:6px}
.quote-items .ci-title{font-weight:600;color:var(--navy);font-size:15.5px;margin:0 0 4px;font-family:var(--serif)}
.quote-items .ci-sku{font-size:11.5px;color:#94a3b8;letter-spacing:.06em;text-transform:uppercase;font-weight:600}
.quote-items .ci-rm{background:none;border:1px solid #fecaca;color:#dc2626;font-size:13px;padding:6px 12px;border-radius:3px;cursor:pointer;font-weight:600;font-family:inherit;flex-shrink:0}
.quote-items .ci-rm:hover{background:#dc2626;color:#fff;border-color:#dc2626}
.quote-empty{text-align:center;padding:50px 20px;background:#fff;border:2px dashed #e5e7eb;border-radius:6px}
.quote-empty h3{font-family:var(--serif);color:var(--navy);font-size:22px;margin:0 0 8px}
.quote-empty p{color:#64748b;margin:0 0 22px}
.quote-form{display:flex;flex-direction:column;gap:16px}
.quote-form label{display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:var(--navy);letter-spacing:.02em}
.quote-form input,.quote-form select,.quote-form textarea{padding:11px 14px;border:1px solid #cbd5e1;border-radius:4px;font-size:14.5px;font-family:inherit;color:var(--text);background:#fff;width:100%;font-weight:400}
.quote-form input:focus,.quote-form select:focus,.quote-form textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,153,104,.15)}
.quote-form .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.quote-form textarea{resize:vertical;min-height:110px}
.quote-consent{border:1px solid #f0e9dc;border-radius:6px;padding:14px 16px;background:#fdfbf5;display:flex;flex-direction:column;gap:10px;margin:0}
.checkbox-line{display:flex;align-items:flex-start;gap:10px;font-weight:400;font-size:13px;line-height:1.5;color:#475569}
.checkbox-line input{width:18px;height:18px;margin:2px 0 0;flex-shrink:0;cursor:pointer;accent-color:var(--gold)}
.checkbox-line a{color:var(--gold);font-weight:600}
.quote-note{font-size:12px;color:#64748b;margin:0;text-align:center}
.quote-sidebar{display:flex;flex-direction:column;gap:18px;position:sticky;top:90px}
.quote-side-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:24px}
.quote-side-card h4{font-family:var(--serif);font-size:18px;color:var(--navy);margin:0 0 16px;font-weight:600}
.quote-summary{background:linear-gradient(180deg,#fdfbf5 0%,#fff 100%);border-color:#f0e9dc}
.quote-summary p{font-size:12.5px;color:#64748b;margin:14px 0 0;line-height:1.55;border-top:1px solid #e5e7eb;padding-top:14px}
.quote-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;font-size:13.5px;color:#475569}
.quote-row strong{color:var(--navy);font-size:14px}
.quote-steps{padding:0;margin:0;list-style:none;counter-reset:step;display:flex;flex-direction:column;gap:12px}
.quote-steps li{counter-increment:step;position:relative;padding-left:34px;font-size:13.5px;line-height:1.4}
.quote-steps li::before{content:counter(step);position:absolute;left:0;top:0;width:24px;height:24px;background:var(--gold);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700}
.quote-steps strong{color:var(--navy);display:block;font-size:14px;font-weight:600}
.quote-steps span{color:#64748b;font-size:12.5px}
.quote-urgent{background:linear-gradient(135deg,#7f1d1d,#991b1b);border:0;color:#fff}
.quote-urgent h4{color:#fff}
.quote-urgent p{font-size:13px;color:#fecaca;margin:0 0 12px;line-height:1.5}
.quote-urgent a{display:inline-block;background:#fff;color:#7f1d1d;padding:10px 16px;border-radius:4px;font-size:16px;font-weight:700;font-family:var(--serif)}
@media (max-width:900px){.quote-layout{grid-template-columns:1fr}.quote-sidebar{position:static}.quote-form .form-row{grid-template-columns:1fr}}
/* 26/12/2026: servizi del negozio, errori e conferma */
.quote-layout [hidden],.quote-items[hidden]{display:none}
.quote-items+.quote-items{margin-top:12px}
.quote-items .ci-title{font-size:18px}
.quote-items .ci-prezzo{font-size:15px;color:#475569}
.quote-items .ci-rm{display:inline-flex;align-items:center;min-height:44px;font-size:14.5px;background:#fff;text-decoration:none}
.quote-nota-prezzo{margin:16px 0 0;font-size:15px;line-height:1.55;color:#475569}
.quote-link-back,.checkbox-line a{color:#7a5c28}
.quote-link-back{font-size:15px;padding:10px 0}
.quote-form label{font-size:15px}.quote-form input,.quote-form select,.quote-form textarea{font-size:16px;min-height:46px}
.quote-form input:focus-visible,.quote-form select:focus-visible,.quote-form textarea:focus-visible{outline:2px solid #7a5c28;outline-offset:1px}
.checkbox-line{font-size:15px}.quote-form label.checkbox-line{flex-direction:row;font-weight:400}.quote-form .checkbox-line input{width:22px;height:22px;min-height:0}
.quote-note{font-size:15px;color:#475569}.quote-form [aria-invalid=true]{border-color:#b91c1c}
.quote-err{color:#b91c1c;font-size:14.5px;font-weight:600}
.quote-avviso{background:#fef2f2;border:1px solid #b91c1c;color:#7f1d1d;border-radius:6px;padding:14px 18px;margin-bottom:20px;font-size:16px}
.quote-fatto{max-width:760px;margin:0 auto;border-top:3px solid #15803d}.quote-fatto h2{font-family:var(--serif);color:var(--navy);font-size:30px;margin:0 0 12px}.quote-fatto p{font-size:17px;line-height:1.6;margin:0 0 10px}
.quote-form .btn{min-height:50px;font-size:16px}
/* WooCommerce usa la stessa classe form-row per i suoi moduli */
#quoteForm .form-row::before,#quoteForm .form-row::after{content:none;display:none}
#quoteForm .form-row{padding:0;margin:0}#quoteForm .form-row label{line-height:1.4}
.quote-layout .woocommerce-message .button{display:none}
.quote-trappola{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.quote-side-card,.quote-row,.quote-steps li,.quote-steps span,.quote-summary p,.quote-urgent p{font-size:15px}.quote-row strong,.quote-steps strong{font-size:15.5px}
@media (max-width:560px){.quote-block{padding:20px}.quote-items li{padding:14px;flex-direction:column}}
</style>

<script>
(function(){
  const CHIAVE='lanotte_cart_v1', COMPENSI=<?php echo wp_json_encode(lanotte_compensi_pubblicati(), JSON_UNESCAPED_UNICODE); ?>;
  const byId=function(id){return document.getElementById(id);};
  function leggi(){try{const a=JSON.parse(localStorage.getItem(CHIAVE));return Array.isArray(a)?a:[];}catch(e){return[];}}
  function scrivi(a){try{localStorage.setItem(CHIAVE,JSON.stringify(a));}catch(e){}}
  if(byId('richiestaInviata')){
    // Solo alla prima apertura, detta dal server: riaprire la conferma non toglie i servizi scelti dopo.
    if(byId('richiestaInviata').dataset.apertura==='prima')scrivi([]);
    if(window.lanotteConta)window.lanotteConta();return;}
  const negozio=Number(byId('cartNegozio').dataset.numero)||0;
  function mostra(){
    const scelti=leggi(), lista=byId('cartItems'), totale=negozio+scelti.length;
    lista.replaceChildren(...scelti.map(function(s){
      const li=document.createElement('li'), info=document.createElement('div'), t=document.createElement('p'), p=document.createElement('span'), b=document.createElement('button');
      info.className='ci-info';t.className='ci-title';t.textContent=s.name;p.className='ci-prezzo';p.textContent=Object.prototype.hasOwnProperty.call(COMPENSI,s.name)?'Compenso: '+COMPENSI[s.name]:'Compenso da definire nel preventivo';
      b.type='button';b.className='ci-rm';b.textContent='Rimuovi';b.setAttribute('aria-label','Rimuovi '+s.name);
      b.onclick=function(){scrivi(leggi().filter(function(x){return x.sku!==s.sku;}));mostra();};
      info.append(t,p);li.append(info,b);return li;
    }));
    lista.hidden=!scelti.length;byId('cartEmpty').hidden=totale>0;byId('formBlock').hidden=totale===0;
    byId('cartCountLabel').textContent='('+totale+')';byId('sumCount').textContent=totale;
    byId('serviziScelti').value=JSON.stringify(scelti.map(function(s){return{name:s.name};}));
    if(window.lanotteConta)window.lanotteConta();
  }
  mostra();
  byId('quoteForm').addEventListener('submit',function(){const b=byId('submitBtn');b.disabled=true;b.textContent='Invio in corso…';});
  window.addEventListener('pageshow',function(e){if(e.persisted)location.reload();});
  if(byId('avvisoErrori'))byId('avvisoErrori').focus();
})();
</script>

<?php get_footer();
