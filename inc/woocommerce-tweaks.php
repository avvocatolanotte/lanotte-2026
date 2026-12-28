<?php
/**
 * Servizi online (WooCommerce): ritocchi di presentazione.
 */

if (!defined('ABSPATH')) exit;

// Servizi di marchi e proprietà intellettuale: deposito nazionale UIBM,
// marchio internazionale (Madrid), parere in materia di PI.
function lanotte_servizi_pi_ids() {
    return [8488, 7647, 409];
}

// Sulle loro schede i «prodotti correlati» erano presi dalla categoria comune
// «Consulenze e pratiche» (costituzione ASD, prospetto ISTAT…): lì si mostrano
// soltanto gli altri servizi dello stesso ambito. WooCommerce applica il filtro
// anche ai risultati che tiene in cache.
add_filter('woocommerce_related_products', function($related, $product_id) {
    $pi = lanotte_servizi_pi_ids();
    if (!in_array((int) $product_id, $pi, true)) return $related;
    return array_values(array_diff($pi, [(int) $product_id]));
}, 10, 2);

// Servizi sui marchi senza acquisto online (decisioni dell'Avvocato del 10/10/2026):
// ogni marchio ha la sua storia, lo Studio studia il caso e manda un preventivo
// personalizzato.
// - 8488 deposito nazionale: il deposito si paga solo se la ricerca di anteriorità
//   è favorevole; resta visibile il compenso base del caso semplice (507,52 €, CPA e
//   IVA incluse, coerente con il prezzo del negozio, che è IVA inclusa).
// - 7647 marchio internazionale: compenso a partire da 1.800 € oltre IVA e CPA. Il
//   negozio intende i prezzi IVA inclusa: il prezzo del prodotto non si mostra e non
//   va nei dati strutturati, altrimenti direbbe 1.800 € IVA compresa.
function lanotte_servizi_su_preventivo() {
    return [
        8488 => [
            'etichetta' => null, // usa il prezzo del negozio
            'argomento' => 'deposito-marchio',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per il deposito di un marchio.',
            'nota'      => 'Ogni marchio ha la sua storia: il compenso si definisce dopo un primo esame del segno. Il deposito si paga solo se la ricerca di anteriorità è favorevole.',
        ],
        7647 => [
            'etichetta' => 'Compenso a partire da 1.800 € oltre IVA e CPA <small>(tasse ufficiali a parte; preventivo personalizzato)</small>',
            'argomento' => 'marchio-internazionale',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per un marchio internazionale.',
            'nota'      => 'Ogni marchio ha la sua storia: il compenso si definisce dopo l\'esame del marchio di base, dei Paesi da designare e delle classi.',
        ],
        // Pareri: il compenso fisso contraddiceva «Onorari» (decisione dell'Avvocato del 26/12/2026: pareri su preventivo).
        392 => [
            'etichetta' => 'Su preventivo',
            'argomento' => 'parere-scritto',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per un parere scritto.',
            'nota'      => 'Ogni parere richiede un lavoro diverso: il compenso si concorda per iscritto prima di iniziare.',
        ],
        401 => [
            'etichetta' => 'Su preventivo',
            'argomento' => 'parere-scritto',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per un parere scritto.',
            'nota'      => 'Ogni parere richiede un lavoro diverso: il compenso si concorda per iscritto prima di iniziare.',
        ],
        402 => [
            'etichetta' => 'Su preventivo',
            'argomento' => 'parere-scritto',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per un parere scritto.',
            'nota'      => 'Ogni parere richiede un lavoro diverso: il compenso si concorda per iscritto prima di iniziare.',
        ],
        409 => [
            'etichetta' => 'Su preventivo',
            'argomento' => 'parere-marchi',
            'whatsapp'  => 'Buongiorno, vorrei un preventivo per un parere su marchi o proprietà intellettuale.',
            'nota'      => 'Ogni parere richiede un lavoro diverso: il compenso si concorda per iscritto prima di iniziare.',
        ],
    ];
}

function lanotte_servizi_su_preventivo_ids() {
    return array_keys(lanotte_servizi_su_preventivo());
}

function lanotte_is_servizio_su_preventivo($product) {
    return $product && in_array((int) $product->get_id(), lanotte_servizi_su_preventivo_ids(), true);
}

add_filter('woocommerce_is_purchasable', function($purchasable, $product) {
    return lanotte_is_servizio_su_preventivo($product) ? false : $purchasable;
}, 10, 2);

// I tre pareri distinti per numero di pagine diventano uno: nell'elenco resta il 392. Le altre due schede non sono
// cancellate e si aprono ancora dal loro indirizzo.
add_filter('woocommerce_product_is_visible', function($visibile, $id) {
    return in_array((int) $id, [401, 402], true) ? false : $visibile;
}, 10, 2);

add_filter('woocommerce_get_price_html', function($price_html, $product) {
    if (!lanotte_is_servizio_su_preventivo($product)) return $price_html;
    $dati = lanotte_servizi_su_preventivo()[(int) $product->get_id()];
    if ($dati['etichetta']) return '<span class="lanotte-prezzo-base">' . $dati['etichetta'] . '</span>';
    if (!is_product()) return $price_html;
    return '<span class="lanotte-prezzo-base">Compenso base per il caso semplice: ' . $price_html
        . ' <small>(CPA e IVA incluse; tasse ufficiali a parte; per gli altri casi preventivo personalizzato)</small></span>';
}, 10, 2);

// Dati strutturati: niente offerta con prezzo per i servizi il cui prezzo del negozio
// non coincide con quello scritto (7647). Per 8488 l'offerta resta: 507,52 € IVA inclusa.
add_filter('woocommerce_structured_data_product', function($markup, $product) {
    if (!lanotte_is_servizio_su_preventivo($product)) return $markup;
    if (lanotte_servizi_su_preventivo()[(int) $product->get_id()]['etichetta']) unset($markup['offers']);
    return $markup;
}, 10, 2);

add_action('woocommerce_single_product_summary', function() {
    global $product;
    if (!lanotte_is_servizio_su_preventivo($product)) return;

    $dati = lanotte_servizi_su_preventivo()[(int) $product->get_id()];
    $contatti = add_query_arg(['argomento' => $dati['argomento']], home_url('/contatti/'));
    $whatsapp = lanotte_whatsapp_url();
    $whatsapp .= (strpos($whatsapp, '?') === false ? '?' : '&')
        . 'text=' . rawurlencode($dati['whatsapp']);

    $evento = strpos($dati['argomento'], 'parere') === 0 ? 'preventivo_parere' : 'preventivo_marchio'; // nome per le statistiche
    echo '<div class="lanotte-preventivo-cta">'
        . '<p>' . esc_html($dati['nota']) . '</p>'
        . '<p><a class="btn btn-primary" data-lanotte-event="' . $evento . '" href="' . esc_url($contatti) . '">Richieda un preventivo personalizzato</a> '
        . '<a class="btn btn-ghost" data-lanotte-event="' . $evento . '_whatsapp" href="' . esc_url($whatsapp) . '" target="_blank" rel="noopener">Scriva su WhatsApp</a></p>'
        . '</div>';
}, 31);

// Avvertenza sui compensi in cima all'elenco dei servizi (25/12/2026): la stampa lo snippet WPCode 8181, che cita ancora
// l'art. 13 L. 247/2012. Dal D.Lgs. 216/2026 la norma è l'art. 11. Si corregge la sola citazione, qui, dove
// lo snippet la stampa (priorità 5 e the_content); quando lo snippet sarà aggiornato questa funzione non trova nulla e non cambia nulla.
function lanotte_avvertenza_compensi($html) {
    return str_replace(
        ['art. 13 della Legge professionale n. 247/2012', 'versato in sede di prenotazione on-line si imputa'],
        ['art. 11 del D.Lgs. 216/2026', 'versato dopo l’accettazione del preventivo si imputa'],
        (string) $html
    );
}
foreach (['woocommerce_archive_description', 'woocommerce_before_shop_loop'] as $lanotte_gancio) {
    add_action($lanotte_gancio, function() { ob_start('lanotte_avvertenza_compensi'); }, 4);
    add_action($lanotte_gancio, function() { if (ob_get_level()) ob_end_flush(); }, 6);
}
unset($lanotte_gancio);
// Terzo punto: lo snippet la mette anche nel testo della pagina quando il negozio passa da the_content (rilievo di Codex).
add_filter('the_content', function($html) {
    return function_exists('is_shop') && is_shop() ? lanotte_avvertenza_compensi($html) : $html;
}, 99);

// 26/12/2026: il tema non ha una barra laterale e WooCommerce stampava quella di riserva di WordPress, cioè l'elenco di
// tutte le pagine del sito in fondo ai servizi.
add_action('init', function() {
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
});

// 26/12/2026: i servizi senza immagine mostravano il file segnaposto, che sul sito non esiste (404). Al suo posto un'icona del tema.
add_filter('woocommerce_placeholder_img', function() {
    return '<span class="servizio-senza-foto">' . lanotte_icona('documento') . '</span>';
});
// La scheda del singolo servizio chiede solo l'indirizzo dell'immagine (rilievo di Codex, 26/12/2026).
add_filter('woocommerce_placeholder_img_src', function() {
    return LANOTTE_THEME_URI . '/assets/img/servizio-senza-foto.svg';
});
