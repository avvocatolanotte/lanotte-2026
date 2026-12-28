<?php
/**
 * Servizi online: prima il preventivo, poi il pagamento (decisione dell'Avvocato del 26/12/2026, «strada A»).
 *
 * La pagina Carrello mostra i servizi scelti nel negozio e quelli scelti in «Onorari e servizi» e manda allo Studio
 * una richiesta di preventivo. Si paga solo dal collegamento di un ordine preparato dallo Studio (order-pay), dopo
 * il preventivo scritto: la cassa libera, i pulsanti di pagamento rapido e i codici sconto sono chiusi.
 */
if (!defined('ABSPATH')) exit;

/* ---------- 1. Servizi scelti nel negozio ---------- */
function lanotte_richiesta_servizi_negozio() {
    if (!function_exists('WC') || !WC()->cart) return [];
    $servizi = [];
    foreach (WC()->cart->get_cart() as $chiave => $riga) {
        $prodotto = $riga['data'] ?? null;
        if (!$prodotto) continue;
        $servizi[] = [
            'nome'     => wp_strip_all_tags($prodotto->get_name()),
            'quantita' => (int) $riga['quantity'],
            'prezzo'   => html_entity_decode(wp_strip_all_tags(WC()->cart->get_product_subtotal($prodotto, $riga['quantity'])), ENT_QUOTES, 'UTF-8'),
            'rimuovi'  => wc_get_cart_remove_url($chiave),
        ];
    }
    return $servizi;
}

/* ---------- 2. Invio della richiesta ---------- */
function lanotte_richiesta_scelte() {
    return [
        'qualifica' => ['Privato cittadino', 'Impresa / Professionista', 'Associazione / ETS / No Profit', 'Pubblica Amministrazione', 'Avvocato corrispondente'],
        'urgenza'   => ['Nessuna scadenza ravvicinata', 'Scadenza nei prossimi giorni', 'Scadenza oggi o domani'],
    ];
}

/** Servizi di «Onorari e servizi» con un compenso già pubblicato: stesso importo in pagina e nell'email, mai preso dal browser. */
function lanotte_compensi_pubblicati() {
    $consulenza = "€\u{00A0}150 oltre CPA e IVA (€\u{00A0}190,32 in totale)"; // spazi fissi: l'importo non va a capo
    return ['Consulenza in videocall' => $consulenza, 'Consulenza in studio' => $consulenza];
}

/** Stato della richiesta in corso: valori scritti ed errori, da mostrare di nuovo nella pagina. */
function lanotte_richiesta_stato($nuovo = null) {
    static $stato = ['valori' => [], 'errori' => []];
    if ($nuovo !== null) $stato = $nuovo;
    return $stato;
}

/** Servizi scelti in «Onorari e servizi»: arrivano dal browser, quindi si ripuliscono e si limitano. */
function lanotte_richiesta_servizi_scelti($json) {
    $elenco = json_decode((string) $json, true);
    $servizi = [];
    foreach (array_slice(is_array($elenco) ? $elenco : [], 0, 60) as $voce) {
        $nome = is_array($voce) && is_string($voce['name'] ?? null) ? mb_substr(sanitize_text_field($voce['name']), 0, 120) : '';
        if ($nome !== '') $servizi[] = $nome;
    }
    return array_values(array_unique($servizi));
}

add_action('template_redirect', function() {
    if (!is_page('carrello')) return;
    nocache_headers();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['lanotte_richiesta'])) return;

    $post = wp_unslash($_POST);
    $testo = function($campo, $max) use ($post) {
        return mb_substr(sanitize_text_field(is_string($post[$campo] ?? null) ? $post[$campo] : ''), 0, $max);
    };
    $v = [
        'nome'        => $testo('nome', 120),
        'email'       => sanitize_email(is_string($post['email'] ?? null) ? $post['email'] : ''),
        'telefono'    => $testo('telefono', 40),
        'citta'       => $testo('citta', 80),
        'qualifica'   => $testo('qualifica', 60),
        'urgenza'     => $testo('urgenza', 60),
        'descrizione' => mb_substr(sanitize_textarea_field(is_string($post['descrizione'] ?? null) ? $post['descrizione'] : ''), 0, 5000),
    ];
    $negozio = lanotte_richiesta_servizi_negozio();
    $scelti  = lanotte_richiesta_servizi_scelti($post['servizi_scelti'] ?? '');
    $scelte  = lanotte_richiesta_scelte();
    $errori  = [];

    if (!wp_verify_nonce(is_string($post['_richiesta'] ?? null) ? $post['_richiesta'] : '', 'lanotte_richiesta')) $errori['invio'] = 'La pagina è rimasta aperta troppo a lungo. Controlli i dati e invii di nuovo.';
    $ricevuti = json_decode(is_string($post['servizi_scelti'] ?? null) ? $post['servizi_scelti'] : '', true);
    if (is_array($ricevuti) && count($ricevuti) > 60)             $errori['servizi'] = 'I servizi scelti sono troppi per una sola richiesta: ne lasci al massimo 60.';
    if (!$negozio && !$scelti)                                    $errori['servizi'] = 'Scelga almeno un servizio.';
    if ($v['nome'] === '')                                        $errori['nome'] = 'Scriva nome e cognome.';
    if (!is_email($v['email']))                                   $errori['email'] = 'Controlli l’indirizzo email.';
    if (strlen(preg_replace('/\D/', '', $v['telefono'])) < 6)     $errori['telefono'] = 'Controlli il numero di telefono.';
    if (!in_array($v['qualifica'], $scelte['qualifica'], true))   $errori['qualifica'] = 'Scelga un’opzione.';
    if (!in_array($v['urgenza'], $scelte['urgenza'], true))       $v['urgenza'] = $scelte['urgenza'][0];
    if ($v['descrizione'] === '')                                 $errori['descrizione'] = 'Descriva brevemente la questione.';
    if (empty($post['privacy']))                                  $errori['privacy'] = 'Serve la conferma dell’informativa.';
    if (empty($post['preventivo']))                               $errori['preventivo'] = 'Serve la presa d’atto.';

    // Campo nascosto alle persone: chi lo compila è un programma.
    $programma = ($post['sito_web'] ?? '') !== '';
    // Limite per indirizzo: si conserva solo un'impronta, per un'ora.
    $chiave = 'lanotte_rp_' . substr(wp_hash($_SERVER['REMOTE_ADDR'] ?? ''), 0, 20);
    $invii  = (int) get_transient($chiave);
    $prove  = (int) get_transient($chiave . '_p'); // tentativi, anche quelli non riusciti
    if ($invii >= 6 || $prove >= 12) $errori['invio'] = 'Sono arrivate troppe richieste in poco tempo. Riprovi fra un’ora o telefoni allo Studio.';

    $non_inviata = 'La richiesta non è partita. Riprovi oppure telefoni al ' . lanotte_phone() . '.';
    if ($programma && !$errori) $errori['invio'] = $non_inviata;

    if (!$errori) {
        $righe = ['RICHIESTA DI PREVENTIVO DAL SITO', '',
            'Nome e cognome: ' . $v['nome'], 'Email: ' . $v['email'], 'Telefono: ' . $v['telefono'],
            'Città: ' . ($v['citta'] ?: '-'), 'Qualifica: ' . $v['qualifica'], 'Urgenza: ' . $v['urgenza'], '',
            'SERVIZI RICHIESTI'];
        foreach ($negozio as $s) $righe[] = '- ' . $s['nome'] . ($s['quantita'] > 1 ? ' × ' . $s['quantita'] : '') . ' (compenso base sul sito: ' . $s['prezzo'] . ')';
        $compensi = lanotte_compensi_pubblicati();
        foreach ($scelti as $s)  $righe[] = '- ' . $s . (isset($compensi[$s]) ? ' (compenso pubblicato: ' . $compensi[$s] . ')' : ' (compenso da definire)');
        array_push($righe, '', 'DESCRIZIONE', $v['descrizione'], '',
            'Il richiedente ha confermato di aver letto l’informativa privacy e ha preso atto che la richiesta non è conferimento d’incarico.',
            'Nessun pagamento è stato eseguito.');
        $oggetto = 'Richiesta di preventivo dal sito: ' . $v['nome'];
        set_transient($chiave . '_p', $prove + 1, HOUR_IN_SECONDS); // prima dell'invio, così due richieste insieme si contano
        // Anche direttamente al Gmail dello Studio, come il modulo Contatti: la posta di info@ vi arriva in ritardo.
        $inviata = wp_mail(array_unique([lanotte_email(), 'studiolegalelanotte@gmail.com']), $oggetto, implode("\n", $righe), [
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $v['email'],
        ]);
        // Copia nel pannello (Flamingo, dove il sito tiene già i messaggi del modulo contatti): resta anche se l'email si perde.
        // Se la posta è guasta e il cliente riprova con gli stessi dati, la copia resta una sola.
        $impronta = 'lanotte_rpc_' . substr(wp_hash(implode("\n", $righe)), 0, 20);
        if (!class_exists('Flamingo_Inbound_Message')) {
            error_log('Richiesta di preventivo: copia nel pannello non salvata, Flamingo non attivo.');
        } elseif ($inviata || !get_transient($impronta)) {
            $copia = Flamingo_Inbound_Message::add([
                'channel' => 'richiesta-preventivo', 'subject' => $oggetto . ($inviata ? '' : ' (EMAIL NON PARTITA)'),
                'from' => $v['nome'] . ' <' . $v['email'] . '>', 'from_name' => $v['nome'], 'from_email' => $v['email'],
                'fields' => ['richiesta' => implode("\n", $righe)],
            ]);
            if (!$copia->id()) error_log('Richiesta di preventivo: copia nel pannello non salvata.');
            elseif (!$inviata) set_transient($impronta, 1, HOUR_IN_SECONDS);
        }
        if ($inviata) {
            set_transient($chiave, $invii + 1, HOUR_IN_SECONDS);
            if ($negozio) WC()->cart->empty_cart();
            $gettone = wp_generate_password(20, false);
            set_transient('lanotte_rpok_' . $gettone, 1, 10 * MINUTE_IN_SECONDS);
            wp_safe_redirect(add_query_arg('inviata', $gettone, home_url('/carrello/')));
            exit;
        }
        $errori['invio'] = $non_inviata;
    }
    lanotte_richiesta_stato(['valori' => $v, 'errori' => $errori]);
}, 5);

/** '' se non c'è una conferma valida; 'prima' alla prima apertura (si svuota la scelta), 'riaperta' dopo. */
function lanotte_richiesta_inviata() {
    $gettone = isset($_GET['inviata']) && is_string($_GET['inviata']) ? preg_replace('/[^A-Za-z0-9]/', '', $_GET['inviata']) : '';
    $stato = $gettone !== '' ? (int) get_transient('lanotte_rpok_' . $gettone) : 0;
    if (!$stato) return '';
    if ($stato === 1) set_transient('lanotte_rpok_' . $gettone, 2, 10 * MINUTE_IN_SECONDS);
    return $stato === 1 ? 'prima' : 'riaperta';
}

/* ---------- 3. Il pagamento segue il preventivo ---------- */
/** Un ordine si paga solo se lo ha preparato lo Studio: dal pannello ('admin') o dall'app con le credenziali del negozio ('rest-api'). */
function lanotte_ordine_dello_studio($id) {
    $ordine = function_exists('wc_get_order') ? wc_get_order((int) $id) : false;
    return $ordine && in_array($ordine->get_created_via(), ['admin', 'rest-api'], true);
}

/** Vero dove si paga un ordine preparato dallo Studio, nel pannello e nei lavori del server; falso nel percorso libero. */
function lanotte_pagamento_ammesso() {
    if ((is_admin() && !wp_doing_ajax()) || wp_doing_cron() || (defined('WP_CLI') && WP_CLI)) return true;
    $uri = rawurldecode((string) ($_SERVER['REQUEST_URI'] ?? ''));
    if (preg_match('#wc/store(?:/v\d+)?/checkout/(\d+)#', $uri, $m)) return lanotte_ordine_dello_studio($m[1]);
    if (strpos($uri, 'wc/store') !== false) return false;
    if (defined('REST_REQUEST') && REST_REQUEST) return true;
    $wc_ajax = isset($_GET['wc-ajax']) ? (string) $_GET['wc-ajax'] : '';
    if ($wc_ajax !== '') return !in_array($wc_ajax, ['checkout', 'update_order_review'], true);
    if (!function_exists('is_wc_endpoint_url')) return false;
    return is_wc_endpoint_url('order-received') || (is_wc_endpoint_url('order-pay') && lanotte_ordine_dello_studio(get_query_var('order-pay')));
}

const LANOTTE_PRIMA_PREVENTIVO = 'Il pagamento si esegue dopo il preventivo scritto. Invii la richiesta dalla pagina «Richiesta di preventivo».';

add_filter('woocommerce_available_payment_gateways', function($metodi) {
    return lanotte_pagamento_ammesso() ? $metodi : [];
}, 999);

// La cassa aperta senza un ordine dello Studio riporta alla richiesta; così la vecchia pagina /checkout/, vuota.
add_action('template_redirect', function() {
    if (!function_exists('is_checkout')) return;
    if ((is_checkout() || is_page('checkout')) && !is_wc_endpoint_url()) {
        wp_safe_redirect(home_url('/carrello/'));
        exit;
    }
}, 4);

// Invii diretti alla cassa, senza passare dalla pagina.
add_action('woocommerce_checkout_process', function() {
    throw new Exception(LANOTTE_PRIMA_PREVENTIVO);
}, 1);
add_filter('rest_pre_dispatch', function($esito, $server, $richiesta) {
    if (!preg_match('#^/wc/store(?:/v\d+)?/checkout(?:/(\d+))?/?$#', $richiesta->get_route(), $m) || $richiesta->get_method() === 'GET') return $esito;
    return empty($m[1]) || !lanotte_ordine_dello_studio($m[1]) ? new WP_Error('lanotte_prima_preventivo', LANOTTE_PRIMA_PREVENTIVO, ['status' => 403]) : $esito;
}, 10, 3);
// PayPal ha strade proprie: può creare e incassare un ordine dal carrello senza passare dalla cassa di WooCommerce.
function lanotte_paypal_solo_ordini_studio() {
    $dati = json_decode((string) file_get_contents('php://input'), true);
    $dati = is_array($dati) ? $dati : [];
    $gancio = current_action();
    if ($gancio === 'wc_ajax_ppc-create-order') {
        $chiuso = ($dati['context'] ?? '') !== 'pay-now' || !lanotte_ordine_dello_studio($dati['order_id'] ?? 0);
    } elseif ($gancio === 'wc_ajax_ppc-approve-order') {
        $chiuso = !empty($dati['should_create_wc_order']); // qui l'ordine nascerebbe dal carrello
    } else {
        $chiuso = true;
    }
    if ($chiuso) wp_send_json_error(['message' => LANOTTE_PRIMA_PREVENTIVO], 403);
}
foreach (['ppc-create-order', 'ppc-approve-order', 'ppc-vault-create-order', 'ppc-approve-subscription'] as $lanotte_via) {
    add_action('wc_ajax_' . $lanotte_via, 'lanotte_paypal_solo_ordini_studio', 0);
}
unset($lanotte_via);
// I suoi pulsanti in scheda, carrello e carrello piccolo si agganciano a un gancio che nessuna pagina chiama.
foreach (['single_product_renderer_hook', 'proceed_to_checkout_button_renderer_hook', 'mini_cart_button_renderer_hook'] as $lanotte_gancio) {
    add_filter('woocommerce_paypal_payments_' . $lanotte_gancio, function() { return 'lanotte_pulsante_spento'; }, 999);
}
unset($lanotte_gancio);

// Pulsanti di pagamento rapido (carta, PayPal, Klarna) nella scheda del servizio.
add_action('wp', function() {
    if (lanotte_pagamento_ammesso()) return;
    global $wp_filter;
    foreach (['woocommerce_after_add_to_cart_form', 'woocommerce_proceed_to_checkout'] as $gancio) {
        foreach ($wp_filter[$gancio]->callbacks ?? [] as $priorita => $voci) {
            foreach ($voci as $voce) {
                $f = $voce['function'];
                if (is_array($f) && $f[1] === 'display_express_checkout_buttons') remove_action($gancio, $f, $priorita);
            }
        }
    }
    // Avviso di Klarna sulle rate: prima del preventivo non c'è nulla da pagare.
    remove_action('woocommerce_single_product_summary', ['WC_Payments', 'load_stripe_bnpl_site_messaging'], 10);
    add_action('wp_enqueue_scripts', function() {
        foreach (['wc-ppcp-sdk-v6-boot', 'ppcp-smart-button', 'WCPAY_EXPRESS_CHECKOUT_ECE'] as $script) wp_dequeue_script($script);
    }, 999);
    add_action('wp_head', function() {
        echo '<style>.wcpay-express-checkout-wrapper,.ppc-button-wrapper,.ppcp-messages{display:none!important}</style>';
    });
}, 99);

// Lo Studio non riconosce sconti o promozioni sui compensi pubblicati: il campo del codice non compare.
add_filter('woocommerce_coupons_enabled', function($attivi) {
    return is_admin() && !wp_doing_ajax() ? $attivi : false;
});

/* ---------- 4. Parole coerenti con la richiesta ---------- */
foreach (['woocommerce_product_single_add_to_cart_text', 'woocommerce_product_add_to_cart_text'] as $lanotte_gancio) {
    add_filter($lanotte_gancio, function($testo, $prodotto = null) {
        return $prodotto && $prodotto->is_purchasable() && $prodotto->is_in_stock() && $prodotto->is_type('simple') ? 'Aggiunga alla richiesta' : $testo;
    }, 20, 2);
}
unset($lanotte_gancio);
add_filter('wc_add_to_cart_message_html', function($html, $prodotti) {
    $nomi = array_map(function($id) { return '«' . get_the_title($id) . '»'; }, array_keys((array) $prodotti));
    return esc_html(implode(', ', $nomi)) . ' fa parte della Sua richiesta di preventivo. '
        . '<a href="' . esc_url(home_url('/carrello/')) . '" class="button wc-forward">Prosegua con la richiesta</a>';
}, 20, 2);
add_filter('woocommerce_get_script_data', function($dati, $script) {
    if ($script === 'wc-add-to-cart' && is_array($dati)) $dati['i18n_view_cart'] = 'Prosegua con la richiesta';
    return $dati;
}, 20, 2);
