<?php
/**
 * Template Name: Newsletter
 *
 * @package lanotte-2026
 */
get_header();
while (have_posts()): the_post();

$privacy_url = get_permalink(get_page_by_path('privacy'));
$privacy_url = $privacy_url ?: home_url('/privacy/');
?>

<section class="hero-internal" style="padding:80px 0 60px;color:#fff;background:linear-gradient(135deg,var(--navy),#1a2a4a)">
  <div class="container" style="position:relative;z-index:2">
    <?php lanotte_breadcrumbs(); ?>
    <h1 style="color:#fff;font-size:clamp(28px,5vw,48px);line-height:1.15;margin:8px 0 14px">Newsletter dello Studio.<br>Solo cose che servono.</h1>
    <p class="subtitle" style="color:#d4d8e0;max-width:760px">Un'email al mese con le novità giuridiche più rilevanti per imprese, professionisti e privati. Nessuna pubblicità; cancellazione con un clic.</p>
  </div>
</section>

<!-- FORM ISCRIZIONE PROMINENTE -->
<?php /*
  Form collegato al plugin Newsletter (TNP): invia in POST a <home>/?na=s con i nomi
  di campo attesi dal plugin (ne = email, nn = nome, ns = cognome, ny = consenso privacy,
  nl[] = liste di interesse).

  PER RENDERLO PIENAMENTE OPERATIVO servono quattro impostazioni nel pannello del plugin
  (Newsletter -> Iscrizione / Moduli), che NON si possono dare per fatte:
   1. attivare i campi Nome e Cognome (oggi disattivati: il plugin scarterebbe nn e ns);
   2. attivare il DOPPIO OPT-IN (oggi e' su conferma singola, mentre questa pagina promette
      l'email di conferma: finche' non lo si attiva, la promessa non e' vera);
   3. creare le 8 liste nell'ordine delle caselle qui sotto, cosi' che gli id 1..8 combacino;
   4. impostare il testo dell'email di conferma e di benvenuto.
*/ ?>
<section class="block" style="background:var(--cream)">
  <div class="container" style="max-width:720px">
    <div class="nl-form-card">
      <h2>Iscrizione gratuita</h2>
      <p class="nl-form-intro">Riceva la newsletter mensile dello Studio: novità normative, commenti a sentenze, scadenze fiscali, casi pratici.</p>

      <form id="nl-subscribe-form" action="<?php echo esc_url( home_url( '/' ) ); ?>?na=s" method="post" class="nl-form">
        <div class="form-row nl-form-row">
          <div class="form-field"><label>Nome <span>(facoltativo)</span></label><input type="text" name="nn" placeholder="Es. Mario"></div>
          <div class="form-field"><label>Cognome <span>(facoltativo)</span></label><input type="text" name="ns" placeholder="Es. ROSSI"></div>
        </div>
        <div class="form-field"><label>Email*</label><input type="email" name="ne" placeholder="nome@esempio.it" required></div>

        <div class="form-field nl-form-aree">
          <label class="nl-aree-label">Aree di interesse <span>(facoltative: riceverà contenuti pertinenti)</span></label>
          <div class="nl-aree-grid">
            <label><input type="checkbox" name="nl[]" value="1"> Diritto Penale</label>
            <label><input type="checkbox" name="nl[]" value="2"> Diritto Civile</label>
            <label><input type="checkbox" name="nl[]" value="3"> Famiglia e Successioni</label>
            <label><input type="checkbox" name="nl[]" value="4"> Lavoro</label>
            <label><input type="checkbox" name="nl[]" value="5"> Impresa</label>
            <label><input type="checkbox" name="nl[]" value="6"> Tributario</label>
            <label><input type="checkbox" name="nl[]" value="7"> Condominio</label>
            <label><input type="checkbox" name="nl[]" value="8"> Proprietà Intellettuale</label>
          </div>
        </div>

        <label class="checkbox-row nl-privacy">
          <input type="checkbox" name="ny" value="1" required>
          <span>Acconsento al trattamento dei dati per l'invio della newsletter (art. 6, par. 1, lett. a, GDPR). Ho letto l'<a href="<?php echo esc_url($privacy_url); ?>" style="color:var(--gold)">informativa privacy</a>. Posso revocare il consenso e cancellarmi in qualunque momento.</span>
        </label>

        <button type="submit" class="btn btn-primary nl-submit">Iscrivimi alla Newsletter</button>
        <p class="nl-foot">Può cancellare l'iscrizione in qualunque momento con un clic, dal collegamento presente in ogni invio.<?php /* Quando il doppio opt-in sarà attivo nel plugin, si potrà tornare a promettere l'email di conferma. */ ?></p>
      </form>
    </div>
  </div>
</section>

<!-- COSA TROVI -->
<section class="block">
  <div class="container">
    <div class="section-title">
      <div class="divider-dot"></div>
      <div class="section-eyebrow">Che cosa troverà</div>
      <h2>Contenuti curati dai professionisti dello Studio</h2>
    </div>
    <div class="nl-feat-grid">
      <div class="nl-feat">
        <div class="nl-feat-emoji"><?php echo lanotte_icona('bilancia'); ?></div>
        <h4>Sentenze chiave</h4>
        <p>Commento alle pronunce della Cassazione e dei Tribunali con impatto pratico.</p>
      </div>
      <div class="nl-feat">
        <div class="nl-feat-emoji"><?php echo lanotte_icona('documento'); ?></div>
        <h4>Novità normative</h4>
        <p>Decreti, leggi e regolamenti spiegati con linguaggio chiaro e indicazioni operative.</p>
      </div>
      <div class="nl-feat">
        <div class="nl-feat-emoji"><?php echo lanotte_icona('calendario'); ?></div>
        <h4>Scadenze fiscali</h4>
        <p>Promemoria mensile delle principali scadenze tributarie e adempimenti aziendali.</p>
      </div>
      <div class="nl-feat">
        <div class="nl-feat-emoji"><?php echo lanotte_icona('cartella'); ?></div>
        <h4>Casi pratici</h4>
        <p>Esempi reali (anonimizzati) tratti dall'attività dello Studio: cosa è successo, come si risolve.</p>
      </div>
    </div>
  </div>
</section>

<?php /* 11/10/2026 — Archivio nascosto: i numeri elencati non risultano pubblicati (collegamenti vuoti "#").
   Si ripristina solo con numeri realmente pubblicati e collegamenti funzionanti. */ if (false): ?>
<!-- ARCHIVIO -->
<section class="block" style="background:var(--cream)">
  <div class="container">
    <div class="section-title">
      <div class="divider-dot"></div>
      <div class="section-eyebrow">Archivio numeri</div>
      <h2>Le edizioni precedenti</h2>
      <p>Anche senza iscrizione può leggere i numeri pubblicati nei mesi scorsi.</p>
    </div>
    <div class="nl-arch-grid">
      <a href="#" class="nl-arch-card">
        <div class="nl-arch-meta">N° 5 · Maggio 2026</div>
        <h4>Riforma del processo penale: cosa cambia con la nuova "Cartabia bis"</h4>
        <p>Le modifiche introdotte dal DL marzo 2026 sui riti speciali e sull'improcedibilità in appello.</p>
        <span class="nl-arch-link">Il numero completo →</span>
      </a>
      <a href="#" class="nl-arch-card">
        <div class="nl-arch-meta">N° 4 · Aprile 2026</div>
        <h4>Affidamento condiviso: 3 sentenze della Cassazione da conoscere</h4>
        <p>Quando il giudice deroga al principio di bigenitorialità e perché il conflitto da solo non basta.</p>
        <span class="nl-arch-link">Il numero completo →</span>
      </a>
      <a href="#" class="nl-arch-card">
        <div class="nl-arch-meta">N° 3 · Marzo 2026</div>
        <h4>Definizione agevolata 2026: chi può aderire e con quale risparmio</h4>
        <p>Tabelle comparative e simulazione di risparmio per importi tipici.</p>
        <span class="nl-arch-link">Il numero completo →</span>
      </a>
    </div>
  </div>
</section>

<?php endif; ?>

<!-- TRUST -->
<section class="block">
  <div class="container" style="max-width:780px;text-align:center">
    <div class="section-title">
      <div class="divider-dot"></div>
      <div class="section-eyebrow">Impegni dello Studio</div>
      <h2>Il Suo indirizzo email</h2>
    </div>
    <div class="nl-trust-grid">
      <div class="nl-trust">
        <h4><?php echo lanotte_icona('busta'); ?>Una sola email al mese</h4>
        <p>Mai più di 12 invii all'anno. Mai promozioni, mai vendite di dati.</p>
      </div>
      <div class="nl-trust">
        <h4><?php echo lanotte_icona('documento'); ?>Disiscrizione 1 click</h4>
        <p>Collegamento di cancellazione in fondo a ogni email: con un clic l'iscrizione è cancellata.</p>
      </div>
      <div class="nl-trust">
        <h4><?php echo lanotte_icona('cartella'); ?>Protezione dei dati</h4>
        <p>I dati sono trattati come indicato nell'informativa privacy e non sono ceduti a terzi per finalità commerciali. Restano garantiti i diritti di accesso, rettifica e cancellazione (artt. 15-17 GDPR).</p>
      </div>
    </div>
  </div>
</section>

<style>
/* === FORM CARD === */
.nl-form-card{background:#fff;padding:48px 40px;border-top:4px solid var(--gold);text-align:center}
.nl-form-card h2{font-family:var(--serif);font-size:30px;color:var(--navy);font-weight:600;margin-bottom:12px}
.nl-form-intro{color:var(--text-muted);margin-bottom:28px}
.nl-form{max-width:520px;margin:0 auto}
.nl-form-aree{text-align:left;margin-top:20px}
.nl-aree-label{margin-bottom:10px;display:block}
.nl-aree-label span{color:var(--text-muted);font-weight:400;font-size:11px}
.nl-aree-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;font-size:14px}
.nl-aree-grid label{display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:400}
.nl-privacy{margin-top:18px}
.nl-submit{width:100%;margin-top:10px;padding:16px}
.nl-foot{font-size:11px;color:var(--text-muted);margin-top:12px}

/* === COSA TROVERAI === */
.nl-feat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;max-width:1100px;margin:32px auto 0}
.nl-feat{background:#fff;border:1px solid var(--border);padding:28px;text-align:center}
.nl-feat-emoji{font-size:36px;margin-bottom:12px}
.nl-feat h4{font-family:var(--serif);font-size:18px;color:var(--navy);margin-bottom:8px}
.nl-feat p{font-size:13.5px;color:var(--text-muted);line-height:1.55}

/* === ARCHIVIO === */
.nl-arch-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:1100px;margin:32px auto 0}
.nl-arch-card{background:#fff;border:1px solid var(--border);padding:28px;text-decoration:none;color:inherit;transition:all .3s;display:block}
.nl-arch-card:hover{box-shadow:0 20px 40px -16px rgba(14,26,51,.18);transform:translateY(-3px)}
.nl-arch-meta{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:8px}
.nl-arch-card h4{font-family:var(--serif);font-size:20px;color:var(--navy);margin-bottom:10px;line-height:1.3}
.nl-arch-card p{font-size:13.5px;color:var(--text-muted);line-height:1.55;margin-bottom:14px}
.nl-arch-link{font-size:12px;color:var(--gold);font-weight:600;letter-spacing:.06em;text-transform:uppercase}

/* === TRUST === */
.nl-trust-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:32px;text-align:left}
.nl-trust{padding:24px;background:var(--cream);border-top:3px solid var(--gold)}
.nl-trust h4{font-family:var(--serif);font-size:18px;color:var(--navy);margin-bottom:8px}
.nl-trust p{font-size:13.5px;color:var(--text-muted);line-height:1.55}

/* === MOBILE === */
@media (max-width:980px){
  .nl-feat-grid{grid-template-columns:repeat(2,1fr)}
  .nl-arch-grid{grid-template-columns:1fr;max-width:560px}
  .nl-trust-grid{grid-template-columns:1fr;max-width:520px;margin-left:auto;margin-right:auto}
}
@media (max-width:680px){
  .nl-form-card{padding:32px 22px}
  .nl-form-card h2{font-size:24px}
  .nl-feat-grid{grid-template-columns:1fr;gap:14px}
  .nl-aree-grid{grid-template-columns:1fr}
  .nl-form-row{grid-template-columns:1fr}
}
</style>

<?php endwhile; get_footer();
