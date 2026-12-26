/**
 * Eventi di conversione per GA4/Google Ads: un clic, un evento, con il nome del canale (17/10/2026).
 * Funziona anche quando gtag viene inizializzato dopo il caricamento del tema.
 *
 *   contatto_whatsapp  collegamento WhatsApp con un destinatario (wa.me/<numero>, api.whatsapp.com/send?phone=…)
 *   contatto_telefono  collegamento tel:
 *   contatto_email     collegamento mailto: con un indirizzo (anche quello offuscato da Cloudflare)
 *   contatto_modulo    invio riuscito di Contact Form 7 (wpcf7mailsent)
 *   share              «Condividi» degli articoli (wa.me/?text=, mailto:?subject=, Facebook, LinkedIn): non è un contatto
 *
 * Il nome lo decide il canale, non il pulsante: data-lanotte-event e data-lanotte-cta-location diventano il parametro
 * «pulsante» (calc_whatsapp → contatto_whatsapp con pulsante=calc_whatsapp; barra in basso → pulsante=sticky-dock).
 * I collegamenti espliciti che non sono un canale (calc_contact e preventivo_marchio verso /contatti/, calc_service)
 * tengono il loro nome: portano alla pagina del modulo, il contatto si conta quando il modulo parte.
 *
 *   preventivo_successione  clic su «preventivo» verso il modulo per la dichiarazione di successione (intenzione)
 *   checklist_successione   apertura dell'elenco dei documenti in PDF
 *   calc_service            passaggio da un calcolatore alla pagina del servizio
 *   modulo_aperto           primo campo del modulo toccato (iniziato, non inviato)
 *   contatto_modulo e modulo_aperto portano «argomento» e «pagina_origine»: quale pagina genera le richieste
 *
 *   richiesta_consulenza  clic su un pulsante del sito verso /contatti/ (intenzione, non contatto)
 *
 * Calcolatori (evento «lanotte:calculation», dal 19/12/2026 ognuno distinto):
 *   calculation_complete  calcolo riuscito, una volta per pagina (lanotte-calcolo.js); prima partiva all'apertura dell'anteprima
 *   preview_open          apertura dell'anteprima
 *   pdf_download          PDF generato e salvato, non il solo clic
 *   report_print          stampa dall'anteprima
 *
 * Perché, misurato il 17/10/2026: lo stesso clic su WhatsApp usciva fino a quattro volte — contatto_whatsapp (snippet 10
 * di Code Snippets), contact_whatsapp o calc_whatsapp (qui), contact_click (footer.php), contact_link_click (Site Kit
 * dalla 1.186) — e due erano eventi chiave. Le condivisioni degli articoli contavano come contatti.
 */
(function () {
  'use strict';

  // Site Kit manda contact_link_click per ogni tel:, mailto: e WhatsApp e «contact» per ogni invio di Contact Form 7:
  // sono gli stessi clic e invii contati qui. Gli altri suoi eventi (read_article, outbound_link_click…) passano.
  var DOPPIONI_SITE_KIT = {contact_link_click: true, contact: true};

  function calculatorSlug() {
    var embed = document.querySelector('.lanotte-calcolatore-embed[data-calcolatore]');
    return embed ? embed.getAttribute('data-calcolatore') : '';
  }

  function track(name, params) {
    var p = Object.assign({transport_type: 'beacon'}, params || {});
    window.dataLayer = window.dataLayer || [];
    if (typeof window.gtag === 'function') {
      window.gtag('event', name, p);
    } else {
      window.dataLayer.push(Object.assign({event: name}, p));
    }
  }

  function parametri(link) {
    var p = {page_path: percorso(window.location.pathname)};
    var calc = calculatorSlug();
    var pulsante = (link && (link.getAttribute('data-lanotte-event') || link.getAttribute('data-lanotte-cta-location'))) || '';
    if (calc) p.calculator = calc;
    if (pulsante) p.pulsante = pulsante;
    return p;
  }

  /**
   * Da dove arriva chi usa il modulo: l'argomento, se è nell'elenco chiuso scritto dalla pagina Contatti (un indirizzo con
   * altro testo, per esempio un nome, non si trasmette), e il percorso della pagina del sito che ha portato qui. Mai i dati del modulo.
   */
  /** Solo indirizzi con la forma delle pagine del sito: una ricerca o un indirizzo con altro dentro (un nome, un'email) non si trasmette. */
  function percorso(p) {
    return /^\/$|^\/([a-z][a-z0-9-]*\/)?$/.test(p) || /^\/(calcolatori|aree|servizi-online|category|en)\/[a-z0-9-]+\/$/.test(p) ? p : '/altro/';
  }

  function provenienza(params) {
    var argomento = new URLSearchParams(window.location.search).get('argomento') || '';
    if ((window.LANOTTE_ARGOMENTI || []).indexOf(argomento) !== -1) params.argomento = argomento;
    try {
      var da = new URL(document.referrer);
      if (da.hostname === window.location.hostname && da.pathname !== window.location.pathname) params.pagina_origine = percorso(da.pathname);
    } catch (e) { /* arrivo diretto o da un altro sito */ }
    return params;
  }

  /** Canale del collegamento: {nome} per un contatto, {nome: 'share', metodo} per una condivisione, null altrimenti. */
  function canale(link) {
    var href = (link.getAttribute('href') || '').trim();
    var basso = href.toLowerCase();
    if (basso.indexOf('tel:') === 0) return {nome: 'contatto_telefono'};
    if (basso.indexOf('mailto:') === 0) {
      return /^mailto:[^?]*@/.test(basso) ? {nome: 'contatto_email'} : {nome: 'share', metodo: 'email'};
    }
    if (basso.indexOf('/cdn-cgi/l/email-protection') !== -1) return {nome: 'contatto_email'};

    var u;
    try { u = new URL(href, window.location.href); } catch (e) { return null; }
    var host = u.hostname.replace(/^www\./, '').toLowerCase();
    var whatsapp = u.protocol === 'whatsapp:' || host === 'wa.me' || host === 'api.whatsapp.com' || host === 'web.whatsapp.com';
    if (whatsapp) {
      var destinatario = host === 'wa.me'
        ? /^\/(\+?\d{6,}|(message|qr)\/[^/]+)/i.test(u.pathname)
        : /\d{6,}/.test(u.searchParams.get('phone') || '');
      return destinatario ? {nome: 'contatto_whatsapp'} : {nome: 'share', metodo: 'whatsapp'};
    }
    if (link.closest('.post-share')) return {nome: 'share', metodo: host.split('.')[0]};
    return null;
  }

  /** Pulsante (non voce di menu) che porta alla pagina Contatti dello stesso sito, da un'altra pagina. */
  function versoContatti(link) {
    if (!/(^|\s)(btn|md-cta)(\s|$)/.test(link.className || '')) return false;
    if (link.hostname !== window.location.hostname || window.location.pathname.indexOf('/contatti') === 0) return false;
    return /^\/contatti\/?$/.test(link.pathname);
  }

  document.addEventListener('click', function (event) {
    filtraSiteKit();
    var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
    if (!link) return;

    var c = canale(link);
    var params = parametri(link);
    if (c && c.nome === 'share') {
      params.method = c.metodo;
      track('share', params);
    } else if (c) {
      track(c.nome, params);
    } else if (link.getAttribute('data-lanotte-event')) {
      delete params.pulsante;
      track(link.getAttribute('data-lanotte-event'), params);
    } else if (versoContatti(link)) {
      track('richiesta_consulenza', params);
    }
  });

  document.addEventListener('wpcf7mailsent', function (event) {
    filtraSiteKit();
    var params = {page_path: percorso(window.location.pathname)};
    var id = event && event.detail && event.detail.contactFormId;
    if (id) params.form_id = String(id);
    track('contatto_modulo', provenienza(params));
  });

  // Site Kit passa da _googlesitekit.gtagEvent e lo rilegge a ogni clic: lo si avvolge una volta sola, appena lo script
  // gira, a DOMContentLoaded e all'inizio di ogni clic e invio del modulo. Questi gestori sono registrati prima di quelli
  // di Site Kit (script nel footer, i suoi sono differiti), quindi il filtro c'è anche se gtagEvent arrivasse tardi
  // (rilievo di Codex sulla 1.0.152).
  function filtraSiteKit() {
    var sk = window._googlesitekit;
    if (!sk || typeof sk.gtagEvent !== 'function' || sk.gtagEvent.lanotteFiltro) return;
    var originale = sk.gtagEvent;
    var filtrato = function (name) {
      if (Object.prototype.hasOwnProperty.call(DOPPIONI_SITE_KIT, name)) return;
      return originale.apply(this, arguments);
    };
    filtrato.lanotteFiltro = true;
    sk.gtagEvent = filtrato;
  }
  filtraSiteKit();

  document.addEventListener('lanotte:calculation', function (event) {
    var action = event.detail && event.detail.action;
    if (!action) return;
    var params = parametri(null);
    track(action, params);
  });

  // L'oggetto del modulo lo compila solo inc/contatti-prefill.php (fino alla 1.0.185 lo scrivevano in due, con testi diversi).
  document.addEventListener('DOMContentLoaded', filtraSiteKit);

  // Apertura del modulo: primo campo toccato, una volta per pagina. Dice che il modulo è stato iniziato, non inviato.
  var aperto = false;
  document.addEventListener('focusin', function (event) {
    if (aperto || !event.target.closest || !event.target.closest('.wpcf7 form')) return;
    aperto = true;
    track('modulo_aperto', provenienza({page_path: percorso(window.location.pathname)}));
  });
})();
