/**
 * Controllo comune dei calcolatori (19/12/2026). Lo aggiunge lanotte_render_calcolatore() a ogni calcolatore; non tocca
 * le formule. Fa tre cose:
 *
 * 1. Campi: un numero fuori dai limiti del campo (min, max), un importo fuori scala, una data impossibile o un campo
 *    obbligatorio lasciato vuoto sono segnalati sotto il campo; finché restano, il risultato è attenuato e i pulsanti di
 *    calcolo, anteprima e stampa non partono. Prima un canone negativo dava un aumento negativo e una data cancellata
 *    lasciava a video la scadenza di prima.
 * 2. Misura: l'evento «lanotte:calculation» con azione calculation_complete parte una volta sola per pagina, solo dopo
 *    un'azione della persona (non per il calcolo d'esempio all'apertura) e solo con un risultato visibile e valido.
 *    Nessun dato inserito lascia la pagina.
 * 3. Contatto: dove accanto al risultato non c'è già un collegamento allo Studio, ne mostra uno discreto a calcolo fatto.
 */
(function () {
  'use strict';

  // Elemento con il risultato principale. Le prove controllano che ogni calcolatore del router sia in elenco e lo contenga.
  var RISULTATO = {
    'aqp': '#risultati', 'contributo-unificato': '#cu-totale', 'costi-marchio': '#cmTotale',
    'danni-preesistenti': '#coesist-totale, #conc-differenza', 'imposta-successione': '#imps-totale',
    'inail': '#in-esito', 'interessi-legali': '#risultati', 'interessi-moratori': '#risultati',
    'istat-locazione': '#risultati', 'macropermanenti': '#calc-totale', 'mantenimento-istat': '#risultati',
    'mantenimento-orientativo': '#mo-range', 'micropermanenti': '#calc-totale',
    'opposizione-decreto-ingiuntivo': '#od-scadenza', 'parcella-civile': '#calc-totale', 'parcella-penale': '#calc-totale',
    'pignoramento-stipendio-pensione': '#pig-quota', 'prescrizione-crediti': '#pc-scadenza',
    'quote-ereditarie': '#qe-legittima-righe', 'ricorso-tributario': '#rt-scadenza', 'scadenze': '#calc-data-finale', 'sfratti': '#calc-totale',
    'spese-straordinarie-figli': '#sf-rimborso', 'stragiudiziale': '#calc-totale', 'svalutazione': '#risultati',
    'tfr': '#tfr-totale', 'timeline-marchio': '#risultati', 'usufrutto-nuda-proprieta': '#uf-val-diritto'
  };
  // Campi senza i quali il risultato non ha senso: vuoti, fermano il calcolo (i campi facoltativi restano facoltativi).
  var OBBLIGATORI = ('cu-valore calc-ip calc-eta conc-eta imps-attivo imps-percentuale imps-quota in-grado in-eta od-data od-custom ' +
    'pc-decorrenza pc-custom calc-data custom-giorni calc-valore mor-canone mor-mesi mo-a mo-b mo-figli pig-netto pig-assegno sf-importo ' +
    'sf-custom-a rt-data rt-istanza uf-valore cmClassi cmPaesi dataDeposito').split(' ');
  // Inviti per i calcolatori che accanto al risultato non hanno un collegamento allo Studio.
  var INVITO = {
    'tfr': 'Se la somma ricevuta è diversa, o il TFR non è stato pagato, può chiedere allo Studio di esaminare le buste paga.',
    'interessi-legali': 'Se il credito è contestato o non viene pagato, può chiedere allo Studio di verificare decorrenza e documenti.',
    'interessi-moratori': 'Se la fattura non viene pagata, può chiedere allo Studio di verificare documenti e strumenti di recupero.',
    'istat-locazione': 'La richiesta dipende dal contratto e dal regime fiscale scelto. Può chiedere allo Studio di verificarli.',
    'svalutazione': 'Decorrenza e cumulo degli interessi dipendono dal tipo di credito. Può chiedere allo Studio di verificarli.',
    'danni-preesistenti': 'La valutazione dipende dalla relazione medico-legale. Può chiedere allo Studio di esaminare la documentazione.',
    'aqp': 'Se la bolletta non corrisponde, può chiedere allo Studio di esaminare fatture, letture e reclami.'
  };
  // Calcolatori della successione: invito al servizio, con i collegamenti scritti dalla pagina (LANOTTE_SUCCESSIONE).
  var SUCCESSIONE = ['imposta-successione', 'quote-ereditarie', 'usufrutto-nuda-proprieta'];
  // Calcolatori con il pulsante «Calcola»: il risultato resta nascosto finché un calcolo non riesce.
  var DA_CALCOLARE = ['interessi-legali', 'interessi-moratori', 'istat-locazione', 'mantenimento-istat', 'svalutazione'];
  // Campi che le formule leggono come numeri interi: un «20,5» veniva stampato così e calcolato come 20.
  var INTERI = /(^|-)eta\d?$|^calc-(ip|itt|itp\d+|personalizz)$|^coesist-i\d$|^conc-(pre|post)$|^(od|pc)-custom$|^custom-giorni$|^sf-giorni$|^qe-n|^cm(Classi|Paesi)$/;
  var MASSIMO = 1e10;   // importi e quantità oltre i 10 miliardi: errore di battitura

  // Lo script arriva una volta per ogni calcolatore della pagina: ognuno prende il primo non ancora seguito.
  var radice = document.querySelector('.lanotte-calcolatore-embed[data-calcolatore]:not([data-seguito])');
  if (!radice) return;
  radice.setAttribute('data-seguito', '1');
  var slug = radice.getAttribute('data-calcolatore');
  var selettore = RISULTATO[slug];
  if (!selettore) return;
  var agito = false, completato = false, attesa = null, toccati = [], cambiato = false;

  // Una sezione <details> chiusa ha ancora le misure dei suoi campi: va guardata a parte.
  function visibile(e) { return !!(e && e.getClientRects().length && getComputedStyle(e).visibility !== 'hidden' && !e.closest('details:not([open])')); }
  function ritira() { risultati().forEach(function (r) { r.style.display = 'none'; }); }
  function numero(x) { return Number(x).toLocaleString('it-IT', {useGrouping: 'always', maximumFractionDigits: 2}); }
  function risultati() { return Array.prototype.slice.call(radice.querySelectorAll(selettore)); }

  /** Perché il campo non va bene; stringa vuota se va bene. */
  function difetto(c) { return visibile(c) ? difettoValore(c) : ''; }
  function difettoValore(c) {
    if (c.disabled || c.readOnly || c.matches('[id^="manu"], .lp-mese, .lp-valore')) return '';   // pannello ISTAT del browser: non entra nel calcolo
    if (c.type !== 'number' && c.type !== 'date' && c.type !== 'month') return '';
    var v = c.validity;
    if (v && v.badInput) return c.type === 'number' ? 'Inserisca un numero.' : 'Inserisca una data valida.';
    if (c.value === '') return OBBLIGATORI.indexOf(c.id) !== -1 && c.dataset.facoltativo !== '1' ? 'Questo dato è necessario per il calcolo.' : '';
    if (c.type === 'number') {
      var n = Number(c.value), min = c.min === '' ? null : Number(c.min), max = c.max === '' ? null : Number(c.max);
      if (!isFinite(n)) return 'Inserisca un numero.';
      if (min !== null && max !== null && (n < min || n > max)) return 'Inserisca un valore da ' + numero(min) + ' a ' + numero(max) + '.';
      if (min !== null && n < min) return min === 0 ? 'Il valore non può essere negativo.' : 'Il valore minimo è ' + numero(min) + '.';
      if (max !== null && n > max) return 'Il valore massimo è ' + numero(max) + '.';
      if (Math.abs(n) > MASSIMO) return 'Valore fuori scala: controlli le cifre inserite.';
      if ((INTERI.test(c.id) || c.closest('.qe-riga')) && (n % 1 !== 0 || /e/i.test(c.value))) return 'Inserisca un numero intero.';
      var decimali = Math.max(2, (String(c.step).split('.')[1] || '').length);
      if (Number(n.toFixed(decimali)) !== n) return 'Al massimo ' + decimali + ' cifre decimali.';
      return '';
    }
    var anno = parseInt(c.value, 10);
    return anno < 1900 || anno > 2200 ? 'Controlli l\'anno della data.' : '';
  }

  function campi() { return Array.prototype.slice.call(radice.querySelectorAll('input')); }

  /**
   * Un valore non valido in un campo che la persona ha poi nascosto (sezione chiusa, altra modalità) torna a quello
   * iniziale: alcune formule leggono anche i campi nascosti, e un campo che non si vede non si può correggere.
   */
  function ripulisciNascosti() {
    var tolti = false;
    campi().forEach(function (c) {
      if (visibile(c) || c.value === c.defaultValue || !difettoValore(c)) return;
      c.value = c.defaultValue;
      c.dispatchEvent(new Event('input', {bubbles: true}));
      c.dispatchEvent(new Event('change', {bubbles: true}));
      tolti = true;
    });
    return tolti;
  }

  /** Segna i campi non validi. tutti = anche quelli non ancora toccati (alla pressione di un pulsante). */
  function controlla(tutti) {
    var primo = null;
    campi().forEach(function (c) {
      var perche = difetto(c);
      if (perche && !primo) primo = c;
      var mostra = perche && (tutti || toccati.indexOf(c) !== -1);
      var nota = c.lanotteNota;
      if (mostra) {
        if (!nota) {
          nota = c.lanotteNota = document.createElement('span');
          nota.className = 'lanotte-campo-errore';
          nota.id = 'lanotte-errore-' + (c.id || campi().indexOf(c));
          nota.setAttribute('role', 'alert');
          c.insertAdjacentElement('afterend', nota);
        }
        if (nota.textContent !== perche) nota.textContent = perche;
        c.setAttribute('aria-invalid', 'true');
        c.setAttribute('aria-describedby', nota.id);
      } else if (nota) {
        nota.remove(); c.lanotteNota = null;
        c.removeAttribute('aria-invalid'); c.removeAttribute('aria-describedby');
      }
    });
    var sporco = !!radice.querySelector('.lanotte-campo-errore');
    risultati().forEach(function (r) { r.classList.toggle('lanotte-risultato-sospeso', sporco); });
    // La scadenza non più valida non resta nei collegamenti al calendario; il calcolo successivo li riscrive.
    if (primo && slug === 'scadenze') ['link-gcal', 'link-ics'].forEach(function (id) { var l = document.getElementById(id); if (l) l.setAttribute('href', '#'); });
    return primo;
  }

  /** Un risultato c'è: visibile, con almeno una cifra (o una fascia, per l'INAIL), senza trattini o valori impossibili. */
  function riuscito() {
    return risultati().some(function (r) {
      if (!visibile(r)) return false;
      var t = (r.textContent || '').replace(/\s+/g, ' ').trim();
      if (!/\d/.test(t) || /NaN|Infinity|undefined|∞/.test(t)) return false;
      return true;
    });
  }

  var prove = 0;
  function invito() {
    var succ = SUCCESSIONE.indexOf(slug) !== -1 ? window.LANOTTE_SUCCESSIONE : null;
    // Con gli script differiti dalla cache i collegamenti possono arrivare dopo il primo calcolo: si riprova.
    if (!succ && SUCCESSIONE.indexOf(slug) !== -1 && prove++ < 10) { setTimeout(invito, 500); return; }
    var testo = succ ? 'Deve ancora presentare la dichiarazione di successione? Lo Studio può assisterLa nella preparazione e nell\'invio della pratica.' : INVITO[slug];
    var sezione = document.querySelector('.lanotte-calc-conversion');
    if (!testo || !sezione || radice.querySelector('.lanotte-calc-invito')) return;
    var anteprima = Array.prototype.filter.call(radice.querySelectorAll('button'), function (b) {
      return visibile(b) && /^\s*(anteprima|preview)/i.test(b.textContent);
    })[0];
    var dove = anteprima || risultati().filter(visibile)[0];
    if (!dove) return;
    var box = document.createElement('div');
    box.className = 'lanotte-calc-invito';
    var p = document.createElement('p');
    p.textContent = succ ? testo : testo + ' Si riceve su appuntamento.';
    box.appendChild(p);
    if (succ) {
      box.className += ' lanotte-calc-invito-succ';
      [['Richieda un preventivo', succ.modulo, 'preventivo_successione'], ['Chiami lo Studio', succ.tel, 'calc_phone'],
        ['Scriva su WhatsApp', succ.wa, 'calc_whatsapp'], ['Come funziona il servizio', succ.servizio, 'calc_service']].forEach(function (v) {
        if (!v[1]) return;
        var l = document.createElement('a');
        l.href = v[1]; l.textContent = v[0]; l.setAttribute('data-lanotte-event', v[2]);
        if (v[2] === 'calc_whatsapp') { l.target = '_blank'; l.rel = 'noopener'; }
        box.appendChild(l);
      });
      dove.insertAdjacentElement('afterend', box);
      return;
    }
    // Gli stessi collegamenti della sezione in fondo (numero e argomento già giusti), con il loro nome nelle statistiche.
    Array.prototype.forEach.call(sezione.querySelectorAll('a[data-lanotte-event]'), function (a) {
      var b = a.cloneNode(true);
      b.className = '';
      b.textContent = {calc_phone: 'Chiami lo Studio', calc_whatsapp: 'Scriva su WhatsApp'}[a.getAttribute('data-lanotte-event')] || 'Chieda un appuntamento';
      box.appendChild(b);
    });
    dove.insertAdjacentElement('afterend', box);
  }

  function verifica() {
    attesa = null;
    ripulisciNascosti();
    if (!agito || completato || campi().some(difetto) || !riuscito()) return;
    completato = true;
    document.dispatchEvent(new CustomEvent('lanotte:calculation', {detail: {action: 'calculation_complete'}}));
    invito();
  }
  function programma(ms) { if (attesa) clearTimeout(attesa); attesa = setTimeout(verifica, ms); }

  function suModifica(e) {
    var c = e.target;
    if (!c.matches || !c.matches('input, select, textarea')) return;
    cambiato = true;
    if (!e.isTrusted || c.matches('textarea')) return;
    if (c.type === 'text' || c.type === 'month' && c.closest('[id*="manu"]')) return;   // nomi e riferimenti non sono un calcolo
    if (toccati.indexOf(c) === -1) toccati.push(c);
    // Durante la digitazione non si rimprovera un numero a metà: l'errore compare all'uscita dal campo, e sparisce subito.
    if (e.type === 'change' || c.lanotteNota) { if (c.matches('select, [type=radio], [type=checkbox]')) ripulisciNascosti(); controlla(false); }
    agito = true;
    programma(1500);
  }
  radice.addEventListener('input', suModifica);
  radice.addEventListener('change', suModifica);
  radice.addEventListener('toggle', function () { if (ripulisciNascosti()) agito = false; controlla(false); }, true);   // sezione aperta o chiusa

  // In cattura: prima dei gestori dei singoli calcolatori.
  radice.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('button, #link-gcal, #link-ics');
    if (!b || !radice.contains(b)) return;
    if (b.matches('#manuSave, .lp-save, .lp-rm') && DA_CALCOLARE.indexOf(slug) !== -1) { ritira(); return; }   // indice del browser cambiato: il calcolo va rifatto
    if (b.id === 'resetBtn' || /azzera|nuovo calcolo/i.test(b.textContent)) {
      if (attesa) clearTimeout(attesa);
      attesa = null; agito = false;
      setTimeout(function () { toccati = []; controlla(false); }, 0);
      return;
    }
    var calcolo = b.id === 'calcBtn' || /^\s*calcola/.test(b.getAttribute('onclick') || '');
    var uscita = b.tagName === 'A' || b.id === 'copyBtn' || /anteprima|stampa|pdf/i.test(b.textContent) && !b.closest('.lph-modal, .lpv-modal');
    if (!calcolo && !uscita) return;
    ripulisciNascosti();
    // Un calcolo fermato, qui o dalla formula stessa, non lascia quello di prima: se riesce, il calcolatore lo rimostra.
    if (calcolo && DA_CALCOLARE.indexOf(slug) !== -1) ritira();
    var primo = controlla(true);
    // Dati cambiati dopo il calcolo: l'anteprima non deve uscire con quelli di prima, quindi si ricalcola.
    var rifai = radice.querySelector('#calcBtn');
    if (!primo && uscita && cambiato && rifai && DA_CALCOLARE.indexOf(slug) !== -1) {
      rifai.click();
      if (!risultati().some(visibile)) { e.preventDefault(); e.stopImmediatePropagation(); return; }
    }
    if (calcolo && !primo) cambiato = false;
    if (primo && slug !== 'aqp') {   // la verifica delle bollette ha già i suoi avvisi, campo per campo
      e.preventDefault(); e.stopImmediatePropagation();
      primo.focus();
      return;
    }
    if (calcolo && e.isTrusted) { agito = true; programma(400); }
  }, true);
})();
