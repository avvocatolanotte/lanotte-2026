<?php
/**
 * Template Name: Calcolatori (hub)
 * Template Post Type: page
 *
 * @package lanotte-2026
 */
get_header();

$calc_base = home_url('/calcolatori');
?>

<section style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);color:#fff;padding:clamp(36px,7vw,80px) 0 clamp(32px,6vw,70px)">
  <div class="container">
    <nav style="font-size:13px;color:#cbd5e1;margin-bottom:14px"><a href="<?php echo esc_url(home_url('/')); ?>" style="color:#cbd5e1">Home</a> <span style="opacity:.5">›</span> <span style="color:#b89968">Calcolatori</span></nav>
    <span style="display:inline-block;padding:6px 14px;background:rgba(184,153,104,.18);border:1px solid rgba(184,153,104,.4);border-radius:2px;font-size:11px;letter-spacing:.14em;color:#d4b87f;font-weight:600;text-transform:uppercase;margin-bottom:18px"><?php echo (int) count(lanotte_calcolatori_map()); ?> strumenti professionali · Tutti con anteprima e PDF</span>
    <h1 style="font-family:var(--serif);font-size:clamp(34px,8vw,54px);font-weight:600;line-height:1.05;margin:0 0 22px;color:#fff">Calcolatori<br><em style="font-style:italic;color:#d4b87f">giuridici e patrimoniali</em></h1>
    <p style="font-size:17px;line-height:1.65;color:#cbd5e1;max-width:780px;margin:0">Parcelle, scadenze, lesioni, ISTAT, interessi, prescrizione, pignoramenti e contestazioni bollette. Indici e tassi <strong style="color:#fff">aggiornati periodicamente</strong> sulle fonti ufficiali, con la data di aggiornamento indicata. Report con anteprima, stampa e PDF.</p>
  </div>
</section>

<section style="background:#fef9e7;border-bottom:1px solid #f0e9dc;padding:18px 0">
  <div class="container" style="display:flex;align-items:flex-start;gap:14px">
    <svg width="22" height="22" fill="none" stroke="#92400e" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
    <div style="font-size:13.5px;color:#78350f;line-height:1.55"><strong>Valori indicativi.</strong> I calcolatori riproducono normativa e parametri ufficiali, ma il risultato va verificato sul caso concreto e non costituisce parere legale.</div>
  </div>
</section>

<section style="background:#fafaf7;padding:34px 0 60px">
  <div class="container">

    <div class="calc-trova" role="search">
      <label for="calcCerca">Cerchi un calcolatore</label>
      <input type="search" id="calcCerca" placeholder="Per esempio: affitto, TFR, decreto ingiuntivo" autocomplete="off">
      <nav aria-label="Categorie dei calcolatori"><a href="#compensi">Compensi</a><a href="#danni">Lesioni e danni</a><a href="#interessi">ISTAT e interessi</a><a href="#termini">Termini e utilità</a></nav>
      <p id="calcEsito" role="status" aria-live="polite"></p>
    </div>

    <div id="compensi" class="cat-header">
      <div class="cat-eyebrow">Categoria 1 di 4</div>
      <h2 class="cat-title">Compensi e onorari forensi</h2>
      <p class="cat-subtitle">Parametri DM 55/2014 aggiornati al DM 147/2022. Per fasi del giudizio, materia e valore.</p>
    </div>
    <div class="calc-grid">
      <a href="<?php echo esc_url("$calc_base/parcella-civile/"); ?>" class="calc-card cat-1"><div class="calc-icon"><?php echo lanotte_icona('bilancia'); ?></div><h3>Parcella Civile</h3><p>Tribunale, Corte d'Appello, Cassazione</p><span class="calc-tag">DM 55/2014</span></a>
      <a href="<?php echo esc_url("$calc_base/parcella-penale/"); ?>" class="calc-card cat-1"><div class="calc-icon"><?php echo lanotte_icona('martello'); ?></div><h3>Parcella Penale</h3><p>Tribunale, Appello, Cassazione, Sorveglianza</p><span class="calc-tag">D.M. 55/2014, tab. 15</span></a>
      <a href="<?php echo esc_url("$calc_base/stragiudiziale/"); ?>" class="calc-card cat-1"><div class="calc-icon"><?php echo lanotte_icona('dialogo'); ?></div><h3>Stragiudiziale</h3><p>Mediazione, negoziazione assistita</p><span class="calc-tag">DM 55/2014 + D.Lgs. 28/2010</span></a>
      <a href="<?php echo esc_url("$calc_base/sfratti/"); ?>" class="calc-card cat-1"><div class="calc-icon"><?php echo lanotte_icona('casa'); ?></div><h3>Procedimento Sfratto</h3><p>Finita locazione / morosità · per scaglione di valore</p><span class="calc-tag">D.M. 55/2014, tab. 5</span></a>
    </div>

    <div id="danni" class="cat-header" style="margin-top:64px">
      <div class="cat-eyebrow">Categoria 2 di 4</div>
      <h2 class="cat-title">Lesioni e danni</h2>
      <p class="cat-subtitle">Tabelle Milano 2024 e TUN DPR 12/2025. Formula Balthazard per menomazioni preesistenti.</p>
    </div>
    <div class="calc-grid">
      <a href="<?php echo esc_url("$calc_base/micropermanenti/"); ?>" class="calc-card cat-2"><div class="calc-icon"><?php echo lanotte_icona('salute'); ?></div><h3>Micropermanenti</h3><p>1-9 punti IP · D.M. 20/7/2026</p><span class="calc-tag">Art. 139 CdA</span></a>
      <a href="<?php echo esc_url("$calc_base/inail/"); ?>" class="calc-card cat-2"><div class="calc-icon"><?php echo lanotte_icona('elmetto'); ?></div><h3>Indennizzo INAIL</h3><p>Capitale 6-15% · rendita dal 16%</p><span class="calc-tag">D.Lgs. 38/2000</span></a>
      <a href="<?php echo esc_url("$calc_base/macropermanenti/"); ?>" class="calc-card cat-2"><div class="calc-icon"><?php echo lanotte_icona('battito'); ?></div><h3>Macropermanenti</h3><p>10-100 punti IP · TUN DPR 12/2025</p><span class="calc-tag">TUN (Milano a confronto)</span></a>
      <a href="<?php echo esc_url("$calc_base/danni-preesistenti/"); ?>" class="calc-card cat-2"><div class="calc-icon"><?php echo lanotte_icona('grafico'); ?></div><h3>Coesistenti / Concorrenti</h3><p>Formula Balthazard · Differenza monetaria</p><span class="calc-tag">Cass. 28986/2019</span></a>
    </div>

    <div id="interessi" class="cat-header" style="margin-top:64px">
      <div class="cat-eyebrow">Categoria 3 di 4 · Auto-aggiornamento</div>
      <h2 class="cat-title">Aggiornamenti monetari e interessi</h2>
      <p class="cat-subtitle">Indici ISTAT FOI e tassi del Ministero dell'economia, aggiornati dalle fonti ufficiali.</p>
    </div>
    <div class="calc-grid">
      <a href="<?php echo esc_url("$calc_base/istat-locazione/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">ISTAT</span><div class="calc-icon"><?php echo lanotte_icona('condominio'); ?></div><h3>Aumento ISTAT Locazione</h3><p>Canone al 75% o 100% FOI · Bozza di richiesta</p><span class="calc-tag">Art. 32 L. 392/1978</span></a>
      <a href="<?php echo esc_url("$calc_base/mantenimento-istat/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">ISTAT</span><div class="calc-icon"><?php echo lanotte_icona('famiglia'); ?></div><h3>Adeguamento Mantenimento</h3><p>Figli e coniuge al 100% FOI · Arretrati</p><span class="calc-tag">Art. 337-ter c.c. · L. 898/1970</span></a>
      <a href="<?php echo esc_url("$calc_base/mantenimento-orientativo/"); ?>" class="calc-card cat-3"><div class="calc-icon"><?php echo lanotte_icona('famiglia'); ?></div><h3>Stima Mantenimento Figli</h3><p>Forchetta orientativa distinta dall'adeguamento ISTAT</p><span class="calc-tag">Art. 337-ter c.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/svalutazione/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">ISTAT + MEF</span><div class="calc-icon"><?php echo lanotte_icona('euro'); ?></div><h3>Svalutazione Monetaria</h3><p>FOI + interessi legali sul capitale rivalutato</p><span class="calc-tag">Cass. SU 1712/1995</span></a>
      <a href="<?php echo esc_url("$calc_base/tfr/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">ISTAT</span><div class="calc-icon"><?php echo lanotte_icona('valigetta'); ?></div><h3>TFR — Trattamento di fine rapporto</h3><p>Quote, 0,50%, rivalutazione ISTAT e imposta sostitutiva</p><span class="calc-tag">Art. 2120 c.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/interessi-legali/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">MEF</span><div class="calc-icon"><?php echo lanotte_icona('crescita'); ?></div><h3>Interessi Legali</h3><p>Tassi MEF dal 1942 ad oggi · Per scaglione</p><span class="calc-tag">Art. 1284 c.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/interessi-moratori/"); ?>" class="calc-card cat-3 highlight"><span class="calc-badge">MEF</span><div class="calc-icon"><?php echo lanotte_icona('orologio'); ?></div><h3>Interessi Moratori B2B</h3><p>BCE + 8 punti · €40 spese recupero art. 6</p><span class="calc-tag">D.Lgs. 231/2002</span></a>
    </div>

    <div id="termini" class="cat-header" style="margin-top:64px">
      <div class="cat-eyebrow">Categoria 4 di 4</div>
      <h2 class="cat-title">Strumenti procedurali e contestazioni</h2>
      <p class="cat-subtitle">Scadenze processuali e bollette utenze. Bozze di reclamo pronte da inviare.</p>
    </div>
    <div class="calc-grid">
      <a href="<?php echo esc_url("$calc_base/scadenze/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('calendario'); ?></div><h3>Termini processuali</h3><p>Scadenze civili e riesame · sospensione feriale · Google Calendar + .ics</p><span class="calc-tag">L. 742/1969 + art. 155 c.p.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/opposizione-decreto-ingiuntivo/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('clessidra'); ?></div><h3>Opposizione Decreto Ingiuntivo</h3><p>40 giorni da notifica · feriale e proroga festivi</p><span class="calc-tag">Art. 641 c.p.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/ricorso-tributario/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('ricevuta'); ?></div><h3>Termini del ricorso tributario</h3><p>Accertamenti e cartelle · 60 giorni, agosto e adesione</p><span class="calc-tag">D.Lgs. 546/1992 + D.Lgs. 175/2024</span></a>
      <a href="<?php echo esc_url("$calc_base/pignoramento-stipendio-pensione/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('euro'); ?></div><h3>Pignoramento Stipendio/Pensione</h3><p>Quinto, soglia pensione, riscossione esattoriale</p><span class="calc-tag">Art. 545 c.p.c. + DPR 602/1973</span></a>
      <a href="<?php echo esc_url("$calc_base/prescrizione-crediti/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('clessidra'); ?></div><h3>Prescrizione Crediti</h3><p>10, 5, 3 o 2 anni · atti interruttivi</p><span class="calc-tag">Artt. 2946 ss. c.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/spese-straordinarie-figli/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('famiglia'); ?></div><h3>Spese Straordinarie Figli</h3><p>Riparto percentuale e rimborso residuo</p><span class="calc-tag">Famiglia · accordi e provvedimenti</span></a>
      <a href="<?php echo esc_url("$calc_base/imposta-successione/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('documento'); ?></div><h3>Imposta di Successione completa</h3><p>Attivo, passività, quote, donazioni, franchigie e immobili</p><span class="calc-tag">D.Lgs. 346/1990 · dal 2027 D.Lgs. 123/2025</span></a>
      <a href="<?php echo esc_url("$calc_base/quote-ereditarie/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('bilancia'); ?></div><h3>Quote ereditarie e legittima</h3><p>Chi eredita senza testamento e quanto spetta ai legittimari</p><span class="calc-tag">Artt. 536-548 e 565-586 c.c.</span></a>
      <a href="<?php echo esc_url("$calc_base/usufrutto-nuda-proprieta/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('casa'); ?></div><h3>Usufrutto e nuda proprietà</h3><p>Valore fiscale per età dell'usufruttuario · coefficienti 2026</p><span class="calc-tag">Artt. 46 e 48 d.P.R. 131/1986</span></a>
      <a href="<?php echo esc_url("$calc_base/aqp/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('goccia'); ?></div><h3>Bolletta AQP — Verifica + Reclamo</h3><p>Verifica calcolo, perdite occulte, reclamo scritto</p><span class="calc-tag">TIMSII art. 19 · RQSII</span></a>
      <a href="<?php echo esc_url("$calc_base/contributo-unificato/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('tribunale'); ?></div><h3>Contributo Unificato</h3><p>Tasse giudiziarie per valore e tipo di causa</p><span class="calc-tag">DPR 115/2002 art. 13</span></a>
      <a href="<?php echo esc_url("$calc_base/costi-marchio/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('marchio'); ?></div><h3>Costi ufficiali del marchio</h3><p>Tasse UIBM, EUIPO e WIPO: deposito, rinnovo, opposizione</p><span class="calc-tag">Tariffe UIBM + EUIPO + WIPO</span></a>
      <a href="<?php echo esc_url("$calc_base/timeline-marchio/"); ?>" class="calc-card cat-4"><div class="calc-icon"><?php echo lanotte_icona('marchio'); ?></div><h3>Timeline Marchio UIBM/EUIPO</h3><p>Date stimate deposito → registrazione + opposizione</p><span class="calc-tag">Reg. UE 2017/1001 + CPI</span></a>
    </div>

    <p style="margin:56px auto 0;max-width:680px;text-align:center;font-size:14.5px;line-height:1.6;color:#475569">Gestisce un sito? I calcolatori si possono inserire nelle Sue pagine con un codice da copiare: <a href="<?php echo esc_url("$calc_base/incorpora/"); ?>">Incorpori i calcolatori nel Suo sito</a>.</p>

    <div style="margin-top:60px;padding:40px;background:linear-gradient(135deg,var(--navy) 0%,#1a2a4a 100%);border-radius:8px;color:#fff;text-align:center">
      <h3 style="font-family:var(--serif);font-size:26px;color:#fff;margin:0 0 12px">Desidera un preventivo scritto sul Suo caso?</h3>
      <p style="color:#cbd5e1;font-size:15px;max-width:580px;margin:0 auto 24px;line-height:1.6">I calcolatori forniscono valori indicativi. Per un preventivo personalizzato (art. 11 D.Lgs. 216/2026) può contattare lo Studio.</p>
      <a href="<?php echo esc_url(get_permalink(get_page_by_path('contatti'))); ?>" class="btn btn-primary">Richieda un preventivo →</a>
    </div>

  </div>
</section>

<style>
.cat-header{margin-bottom:24px;text-align:center;scroll-margin-top:130px}
.calc-trova{max-width:680px;margin:0 auto 44px}
.calc-trova label{display:block;font-weight:600;color:var(--navy);margin-bottom:8px}
.calc-trova input{width:100%;padding:14px 16px;font-size:16px;border:1px solid #cbd5e1;border-radius:6px;background:#fff}
.calc-trova nav{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
.calc-trova nav a{padding:9px 14px;border:1px solid #e5e7eb;border-radius:20px;background:#fff;font-size:13.5px;font-weight:600;color:var(--navy);text-decoration:none}
.calc-trova nav a:hover{border-color:var(--gold)}
.calc-trova p{margin:12px 0 0;font-size:14px;color:#475569}
.calc-trova p:empty{display:none}
.calc-card[hidden],.calc-grid[hidden],.cat-header[hidden]{display:none}
.cat-eyebrow{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:6px}
.cat-title{font-family:var(--serif);font-size:32px;color:var(--navy);font-weight:600;margin:0 0 10px}
.cat-subtitle{font-size:15px;color:#475569;line-height:1.6;max-width:680px;margin:0 auto}
.calc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}
.calc-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:28px 24px;text-decoration:none;color:inherit;display:flex;flex-direction:column;transition:all .25s;position:relative;border-top:4px solid var(--gold)}
.calc-card:hover{transform:translateY(-4px);box-shadow:0 16px 36px -14px rgba(15,23,42,.18);border-color:var(--gold)}
.calc-card.cat-1{border-top-color:#0f172a}
.calc-card.cat-2{border-top-color:#9d174d}
.calc-card.cat-3{border-top-color:#065f46}
.calc-card.cat-3.highlight{background:linear-gradient(180deg,#fdfbf5 0%,#fff 100%);border:1px solid #f0e9dc;border-top:4px solid #065f46}
.calc-card.cat-4{border-top-color:#1e3a8a}
.calc-icon{width:48px;height:48px;border-radius:50%;background:var(--cream);color:var(--gold);display:flex;align-items:center;justify-content:center;margin-bottom:14px}
.calc-icon .ico{width:24px;height:24px;margin:0}
.calc-card h3{font-family:var(--serif);font-size:19px;color:var(--navy);font-weight:600;margin:0 0 8px;line-height:1.25}
.calc-card p{font-size:13.5px;line-height:1.5;color:#475569;margin:0 0 14px;flex-grow:1}
.calc-tag{font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#94a3b8;font-weight:600;padding-top:12px;border-top:1px solid #f1f5f9}
.calc-badge{position:absolute;top:-10px;right:14px;background:#065f46;color:#fff;font-size:10px;letter-spacing:.06em;font-weight:700;padding:4px 9px;border-radius:2px;text-transform:uppercase}
@media (max-width:600px){.calc-grid{grid-template-columns:1fr}.cat-title{font-size:24px}}
</style>

<script>
(function(){
  var campo=document.getElementById('calcCerca'),esito=document.getElementById('calcEsito');if(!campo)return;
  var norma=function(t){return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');};
  // Parole con cui si cerca lo strumento, diverse da quelle della scheda.
  var altre={'istat-locazione':'affitto canone inquilino','mantenimento-istat':'assegno separazione divorzio','mantenimento-orientativo':'assegno separazione divorzio','tfr':'liquidazione lavoro','svalutazione':'rivalutazione','interessi-moratori':'fattura ritardo pagamento mora','pignoramento-stipendio-pensione':'debiti quinto','imposta-successione':'eredita tasse','quote-ereditarie':'eredita testamento','usufrutto-nuda-proprieta':'casa donazione','micropermanenti':'incidente danno biologico risarcimento','macropermanenti':'incidente danno biologico risarcimento','inail':'infortunio lavoro','aqp':'acqua bolletta','parcella-civile':'avvocato preventivo','parcella-penale':'avvocato preventivo','scadenze':'termini udienza ricorso','ricorso-tributario':'fisco tasse imposte cartella esattoriale agenzia entrate avviso accertamento imu tari intimazione fermo ipoteca','sfratti':'affitto inquilino'};
  var schede=[].slice.call(document.querySelectorAll('.calc-card')).map(function(c){var h=c.parentNode.previousElementSibling,cat=h&&h.classList.contains('cat-header')?h.querySelector('.cat-title').textContent:'';var s=c.getAttribute('href').replace(/\/$/,'').split('/').pop();return{c:c,t:norma(c.textContent+' '+cat+' '+s+' '+(altre[s]||''))};});
  function filtra(){
    var parole=norma(campo.value).split(/\s+/).filter(Boolean),n=0;
    schede.forEach(function(x){var si=parole.every(function(p){return x.t.indexOf(p)>-1;});x.c.hidden=!si;if(si)n++;});
    document.querySelectorAll('.calc-grid').forEach(function(g){var v=!g.querySelector('.calc-card:not([hidden])');g.hidden=v;var h=g.previousElementSibling;if(h&&h.classList.contains('cat-header'))h.hidden=v;});
    esito.textContent=!parole.length?'':n===0?'Nessun calcolatore con queste parole: provi con un termine diverso.':n===1?'1 calcolatore trovato':n+' calcolatori trovati';
  }
  campo.addEventListener('input',filtra);
  // La categoria scelta deve essere visibile: si toglie il filtro prima di andarci.
  document.querySelectorAll('.calc-trova nav a').forEach(function(a){a.addEventListener('click',function(){campo.value='';filtra();});});
})();
</script>

<?php get_footer();
