<?php
/**
 * Pagina Contatti: precompila oggetto e traccia del messaggio quando si arriva
 * con ?argomento=… (calcolatori, scheda del deposito marchio, guide sui marchi).
 * Fino al 10/10/2026 il parametro arrivava ma nessuno lo leggeva.
 */

if (!defined('ABSPATH')) exit;

/** Argomenti che il sito mette davvero nell'indirizzo (?argomento=): i soli che la statistica può ricevere. */
function lanotte_argomenti_contatti() {
    $calc = function_exists('lanotte_calcolatori_map') ? array_keys(lanotte_calcolatori_map()) : [];
    return array_merge($calc, ['deposito-marchio', 'marchio-internazionale', 'marchi', 'parere-scritto', 'parere-marchi', 'locazioni', 'lavoro', 'condominio', 'infortunistica-malasanita', 'diritto-civile', 'dichiarazione-successione']);
}

add_action('wp_footer', function() {
    if (!is_page('contatti')) return;
    ?>
<script>
window.LANOTTE_CALCOLATORI_TITOLI = <?php echo wp_json_encode((object) (function_exists('lanotte_calcolatori_pages_data') ? array_map(function ($d) { return trim(preg_replace('~\s*[–(].*$~u', '', $d['title'])); }, lanotte_calcolatori_pages_data()) : [])); ?>;
window.LANOTTE_ARGOMENTI = <?php echo wp_json_encode(lanotte_argomenti_contatti()); ?>;
(function () {
  var a = (new URLSearchParams(window.location.search).get('argomento') || '').toLowerCase().replace(/[^a-z0-9-]/g, '');
  if (!a) return;
  var temi = {
    'dichiarazione-successione': {
      s: 'Preventivo per la dichiarazione di successione',
      m: 'Buongiorno, vorrei un preventivo per la dichiarazione di successione.\nMese e anno del decesso:\nNumero degli eredi:\nCi sono immobili o terreni?\nTelefono, se preferisce essere richiamato:\n',
      t: 'Preventivo per la dichiarazione di successione',
      n: 'Bastano poche indicazioni. Non scriva codici fiscali, nomi degli eredi o importi e non invii documenti: li vedremo dopo, se deciderà di affidarci la pratica.',
      wa: <?php echo wp_json_encode(lanotte_succ_link('wa')); ?>
    },
    'deposito-marchio': {
      s: 'Preventivo per il deposito di un marchio',
      m: 'Segno (nome ed eventuale logo):\nProdotti o servizi:\nTerritori (Italia, Unione europea, altri Paesi):\nIl marchio è già in uso? Da quando?\n'
    },
    'marchio-internazionale': {
      s: 'Preventivo per un marchio internazionale',
      m: 'Marchio di base (numero e ufficio: UIBM o EUIPO):\nPaesi o organizzazioni da designare:\nProdotti o servizi e classi:\n'
    },
    'parere-scritto': {
      s: 'Preventivo per un parere scritto',
      m: 'Quesito, in poche righe:\nMateria:\nNumero di documenti e di pagine da esaminare:\nScadenze note:\n'
    },
    'parere-marchi': {
      s: 'Preventivo per un parere su marchi o proprietà intellettuale',
      m: 'Quesito, in poche righe:\nMarchio, brevetto o opera interessata:\nNumero di documenti e di pagine da esaminare:\nScadenze note:\n'
    },
    'marchi': {
      s: 'Marchi: richiesta di esame del caso',
      m: 'Marchio interessato:\nChe cosa è successo (opposizione, diffida, imitazione, altro):\nDate o scadenze note:\n'
    }
  };
  var titoli = window.LANOTTE_CALCOLATORI_TITOLI || {};
  var t = Object.prototype.hasOwnProperty.call(temi, a) ? temi[a]
    : { s: Object.prototype.hasOwnProperty.call(titoli, a) ? 'Verifica del calcolo: ' + titoli[a] : 'Richiesta dalla pagina: ' + a.replace(/-/g, ' '), m: '' };
  // Contesto visibile: chi arriva dal servizio ritrova la richiesta sopra il modulo e nel messaggio WhatsApp.
  var nota = document.getElementById('contatti-argomento');
  if (nota && t.n) {
    var titolo = document.createElement('strong');
    titolo.textContent = t.t;
    nota.appendChild(titolo);
    nota.appendChild(document.createTextNode(t.n));
    nota.hidden = false;
  }
  if (t.wa) document.querySelectorAll('main a[href*="wa.me/"], .conversion-dock-wa').forEach(function (l) { l.href = t.wa; });
  // Contact Form 7 svuota i campi durante la propria inizializzazione, che parte dopo
  // questo script (provato il 10/10/2026 su una copia della pagina): si compila subito
  // e di nuovo a pagina caricata, sempre e solo sui campi vuoti.
  function compila() {
    var oggetto = document.querySelector('input[name="your-subject"], input[name="oggetto"]');
    var messaggio = document.querySelector('textarea[name="your-message"]');
    if (oggetto && !oggetto.value) oggetto.value = t.s;
    if (messaggio && !messaggio.value && t.m) messaggio.value = t.m;
  }
  compila();
  document.addEventListener('DOMContentLoaded', compila);
  window.addEventListener('load', function () { setTimeout(compila, 0); });
  window.addEventListener('pageshow', compila);
})();
</script>
    <?php
}, 50);
