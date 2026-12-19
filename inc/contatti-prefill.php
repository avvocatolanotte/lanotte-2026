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
    return array_merge($calc, ['deposito-marchio', 'marchio-internazionale', 'marchi', 'locazioni', 'lavoro', 'condominio', 'infortunistica-malasanita', 'diritto-civile']);
}

add_action('wp_footer', function() {
    if (!is_page('contatti')) return;
    ?>
<script>
window.LANOTTE_ARGOMENTI = <?php echo wp_json_encode(lanotte_argomenti_contatti()); ?>;
(function () {
  var a = (new URLSearchParams(window.location.search).get('argomento') || '').toLowerCase().replace(/[^a-z0-9-]/g, '');
  if (!a) return;
  var temi = {
    'deposito-marchio': {
      s: 'Preventivo per il deposito di un marchio',
      m: 'Segno (nome ed eventuale logo):\nProdotti o servizi:\nTerritori (Italia, Unione europea, altri Paesi):\nIl marchio è già in uso? Da quando?\n'
    },
    'marchio-internazionale': {
      s: 'Preventivo per un marchio internazionale',
      m: 'Marchio di base (numero e ufficio: UIBM o EUIPO):\nPaesi o organizzazioni da designare:\nProdotti o servizi e classi:\n'
    },
    'marchi': {
      s: 'Marchi: richiesta di esame del caso',
      m: 'Marchio interessato:\nChe cosa è successo (opposizione, diffida, imitazione, altro):\nDate o scadenze note:\n'
    }
  };
  var t = temi[a] || { s: 'Richiesta dalla pagina: ' + a.replace(/-/g, ' '), m: '' };
  // Contact Form 7 svuota i campi durante la propria inizializzazione, che parte dopo
  // questo script (provato il 10/10/2026 su una copia della pagina): si compila subito
  // e di nuovo a pagina caricata, sempre e solo sui campi vuoti.
  function compila() {
    var oggetto = document.querySelector('input[name="your-subject"]');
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
