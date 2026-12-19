<?php
/**
 * Indici ISTAT FOI senza tabacchi: un solo archivio per tutto il sito (19/12/2026).
 *
 * Perché, misurato il 19/12/2026: il cron mensile chiamava un flusso ISTAT che non esiste più (registro in produzione:
 * 7 esecuzioni su 7 «HTTP 404» dal 27/05 al 23/11/2026) e nessuno riceveva avviso; anche se avesse funzionato, scriveva
 * un'opzione che i calcolatori non leggevano, perché caricano il file assets/data/istat-foi.json.
 *
 * Adesso:
 *   - base: assets/data/istat-foi.json (nel tema, verificato a mano);
 *   - aggiunte: i mesi successivi all'ultimo del file, presi dal flusso ufficiale in base 2025 e tenuti in un'opzione;
 *   - lanotte_foi_archivio() unisce i due e lo leggono tutti: calcolatori (dall'indirizzo REST), titoli, descrizioni e
 *     riquadri (inc/calcolatori-dati-vivi.php). Se il REST non risponde, i calcolatori tornano al file del tema.
 *
 * Un dato nuovo entra solo se la risposta ISTAT coincide con tutti i mesi già nel file, non ha buchi, è plausibile e non
 * riguarda mesi futuri. Altrimenti non si tocca nulla, si registra l'errore e si avvisa.
 *
 * @package lanotte-2026
 */

if (!defined('ABSPATH')) exit;

const LANOTTE_FOI_OPZIONE   = 'lanotte_foi_mesi_nuovi';
const LANOTTE_FOI_MANUALI   = 'lanotte_foi_mesi_manuali'; // scritti dal pannello: valgono finché l'ISTAT non risponde
const LANOTTE_FOI_STATO     = 'lanotte_foi_stato';
const LANOTTE_ISTAT_LOG     = 'lanotte_istat_log';
const LANOTTE_FOI_HOOK      = 'lanotte_foi_controllo';
const LANOTTE_FOI_RACCORDO  = 1.214; // base 2015 → base 2025, comunicato ISTAT
// Flusso «Foi - mensili dal 2026 (base 2025) - Ecoicop 2»; chiave: mensile, Italia, indice, 00ST = «indice generale senza
// tabacchi» (etichetta letta nella lista dei codici ISTAT il 19/12/2026).
const LANOTTE_FOI_CHIAVE    = 'M.IT.101.4.00ST';
const LANOTTE_FOI_URL       = 'https://esploradati.istat.it/SDMXWS/rest/data/IT1,169_748_DF_DCSP_FOI1B2025_1,1.0/M.IT.101.4.00ST?startPeriod=2026-01';
// L'ISTAT pubblica il dato definitivo entro la metà del mese successivo: dal 10 si cerca, dal 20 la mancanza è un guasto.
const LANOTTE_FOI_GIORNO_CERCA  = 10;
const LANOTTE_FOI_GIORNO_AVVISO = 20;

/* ============================================================
   ARCHIVIO UNICO
============================================================ */

/** File del tema, com'è; null se manca o non è leggibile. */
function lanotte_foi_file() {
    $file = LANOTTE_THEME_DIR . '/assets/data/istat-foi.json';
    if (!is_readable($file)) return null;
    $d = json_decode((string) file_get_contents($file), true);
    return is_array($d) && !empty($d['indici_pubblicati']) && !empty($d['indici']) ? $d : null;
}

/** Mese successivo: «2026-12» → «2027-01». */
function lanotte_foi_mese_dopo($mese) {
    [$a, $m] = array_map('intval', explode('-', $mese));
    return $m === 12 ? sprintf('%04d-01', $a + 1) : sprintf('%04d-%02d', $a, $m + 1);
}

/** Ultimo mese dell'elenco (chiavi «AAAA-MM»). */
function lanotte_foi_ultimo(array $mesi) {
    $k = array_keys($mesi);
    sort($k);
    return $k ? end($k) : null;
}

/** File del tema + mesi nuovi, nello stesso formato del file. I mesi del file prevalgono sempre. */
function lanotte_foi_unisci(array $file, $nuovi) {
    if (!is_array($nuovi)) return $file;
    ksort($nuovi);
    $ultimo = lanotte_foi_ultimo($file['indici_pubblicati']);
    foreach ($nuovi as $mese => $valore) {
        if ($mese <= $ultimo) continue;
        // Solo mesi contigui: un buco fermerebbe la serie in un punto sbagliato.
        if ($mese !== lanotte_foi_mese_dopo($ultimo) || !is_numeric($valore)) break;
        $valore = round((float) $valore, 1);
        $file['indici_pubblicati'][$mese] = [$valore, '2025'];
        $file['indici'][$mese] = round($valore * LANOTTE_FOI_RACCORDO, 4);
        if (isset($file['indici_base_2025'])) $file['indici_base_2025'][$mese] = $valore;
        $ultimo = $mese;
    }
    $file['meta']['ultimo_mese_disponibile'] = $ultimo;
    return $file;
}

/** Solo valori ufficiali: file del tema + mesi ricevuti dall'ISTAT. */
function lanotte_foi_ufficiale() {
    $file = lanotte_foi_file();
    return $file ? lanotte_foi_unisci($file, get_option(LANOTTE_FOI_OPZIONE)) : null;
}

/** Archivio completo letto da tutto il sito: ufficiali + mesi scritti a mano, che restano riconoscibili in meta. */
function lanotte_foi_archivio() {
    $a = lanotte_foi_ufficiale();
    if (!$a) return null;
    $fino = lanotte_foi_ultimo($a['indici_pubblicati']);
    $a = lanotte_foi_unisci($a, get_option(LANOTTE_FOI_MANUALI));
    $a['meta']['mesi_manuali'] = array_values(array_filter(array_keys($a['indici_pubblicati']), function ($m) use ($fino) { return $m > $fino; }));
    return $a;
}

/** Salva e rilegge: «salvato» vale solo se il valore riletto è quello scritto. */
function lanotte_foi_salva($opzione, array $mesi) {
    ksort($mesi);
    update_option($opzione, $mesi, false);
    $riletto = get_option($opzione);
    return is_array($riletto) && $riletto == $mesi;
}

/* ============================================================
   CONTROLLO DEI DATI RICEVUTI
============================================================ */

/** Risposta SDMX-CSV → [«2026-10» => 105.4, …]; solo la serie richiesta. Stringa = motivo del rifiuto. */
function lanotte_foi_leggi_csv($testo) {
    $righe = preg_split('~\r\n|\n|\r~', trim((string) preg_replace('~^\xEF\xBB\xBF~', '', (string) $testo)));
    $testa = str_getcsv((string) array_shift($righe), ',', '"', '');
    $col = array_flip(array_filter($testa, 'is_string'));
    foreach (['FREQ', 'REF_AREA', 'DATA_TYPE', 'MEASURE', 'ECOICOP_2', 'TIME_PERIOD', 'OBS_VALUE'] as $c) {
        if (!isset($col[$c])) return 'colonna ' . $c . ' assente nella risposta ISTAT';
    }
    $mesi = [];
    foreach ($righe as $riga) {
        if (trim($riga) === '') continue;
        $r = str_getcsv($riga, ',', '"', '');
        // Una risposta interrotta a metà («105» invece di «105.8») ha meno colonne dell'intestazione: si rifiuta tutta.
        if (count($r) !== count($testa)) return 'risposta ISTAT incompleta: ' . substr($riga, 0, 120);
        $chiave = implode('.', array_map(function ($c) use ($r, $col) { return $r[$col[$c]] ?? ''; }, ['FREQ', 'REF_AREA', 'DATA_TYPE', 'MEASURE', 'ECOICOP_2']));
        if ($chiave !== LANOTTE_FOI_CHIAVE) continue;
        $mese = $r[$col['TIME_PERIOD']] ?? '';
        $valore = $r[$col['OBS_VALUE']] ?? '';
        if (!preg_match('~^\d{4}-(0[1-9]|1[0-2])$~', $mese) || !preg_match('~^\d{2,3}(\.\d)?$~', $valore)) return 'riga non leggibile: ' . substr($riga, 0, 120);
        $base = trim((string) ($r[$col['BASE_PER'] ?? -1] ?? ''));
        if ($base !== '' && strpos($base, '2025') === false) return 'base diversa dal 2025 a ' . $mese . ': ' . substr($base, 0, 40);
        // Un valore marcato provvisorio o stimato non entra nei calcoli.
        $segno = strtolower(trim((string) ($r[$col['OBS_STATUS'] ?? -1] ?? '')));
        if ($segno === 'p' || $segno === 'e') continue;
        if (isset($mesi[$mese])) return 'mese ripetuto: ' . $mese;
        $mesi[$mese] = (float) $valore;
    }
    if (!$mesi) return 'nessun valore della serie FOI senza tabacchi';
    ksort($mesi);
    return $mesi;
}

/**
 * Mesi nuovi accettabili, o una stringa con il motivo del rifiuto. $oggi «AAAA-MM-GG».
 * Pretende almeno un mese in comune con il file: senza confronto non c'è prova che sia la serie giusta.
 */
function lanotte_foi_controlla(array $ricevuti, array $pubblicati, $oggi) {
    $comuni = 0;
    foreach ($ricevuti as $mese => $valore) {
        if (empty($pubblicati[$mese])) continue;
        [$noto, $base] = $pubblicati[$mese];
        if ((string) $base !== '2025' || abs((float) $noto - $valore) > 0.0001) {
            return 'il valore ISTAT di ' . $mese . ' (' . $valore . ') non coincide con quello del sito (' . $noto . ', base ' . $base . ')';
        }
        $comuni++;
    }
    if (!$comuni) return 'nessun mese in comune con il file: serie non confrontabile';

    $ultimo = lanotte_foi_ultimo($pubblicati);
    $precedente = (float) $pubblicati[$ultimo][0];
    $nuovi = [];
    ksort($ricevuti);
    foreach ($ricevuti as $mese => $valore) {
        if ($mese <= $ultimo) continue;
        if ($mese !== lanotte_foi_mese_dopo($ultimo)) return 'manca un mese fra ' . $ultimo . ' e ' . $mese;
        if ($mese >= substr($oggi, 0, 7)) return 'mese non ancora concluso: ' . $mese;
        if ($precedente <= 0 || abs($valore / $precedente - 1) > 0.03) return 'variazione mensile non plausibile a ' . $mese . ': da ' . $precedente . ' a ' . $valore;
        $nuovi[$mese] = $valore;
        $ultimo = $mese;
        $precedente = $valore;
    }
    return $nuovi;
}

/** Mese che a questa data dovrebbe essere già pubblicato, secondo il giorno indicato. */
function lanotte_foi_mese_atteso($oggi, $giorno) {
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $oggi);
    $indietro = (int) $d->format('j') >= $giorno ? 1 : 2;
    return $d->modify('first day of this month')->modify('-' . $indietro . ' month')->format('Y-m');
}

function lanotte_foi_oggi() {
    return (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');
}

/* ============================================================
   AGGIORNAMENTO
============================================================ */

/** Interroga l'ISTAT e salva i mesi nuovi. True anche se non c'è nulla di nuovo; false se qualcosa non va. */
function lanotte_istat_fetch_and_store($oggi = null) {
    $oggi = is_string($oggi) && $oggi !== '' ? $oggi : lanotte_foi_oggi();
    if (!lanotte_foi_file()) return lanotte_foi_errore('file degli indici del tema assente o illeggibile');

    $risposta = wp_remote_get(LANOTTE_FOI_URL, [
        'timeout' => 30,
        'headers' => ['Accept' => 'application/vnd.sdmx.data+csv;version=1.0.0'],
    ]);
    if (is_wp_error($risposta)) return lanotte_foi_errore('collegamento all\'ISTAT: ' . $risposta->get_error_message());
    $codice = (int) wp_remote_retrieve_response_code($risposta);
    if ($codice !== 200) return lanotte_foi_errore('HTTP ' . $codice . ' dall\'ISTAT');

    $ricevuti = lanotte_foi_leggi_csv(wp_remote_retrieve_body($risposta));
    if (is_string($ricevuti)) return lanotte_foi_errore($ricevuti);
    // Il confronto è con tutti i mesi ufficiali già in uso, letti adesso: i mesi si aggiungono, non si tolgono mai, anche
    // se l'ISTAT risponde con una serie più corta o se due controlli si accavallano.
    $nuovi = lanotte_foi_controlla($ricevuti, lanotte_foi_ufficiale()['indici_pubblicati'], $oggi);
    if (is_string($nuovi)) return lanotte_foi_errore($nuovi);
    if ($nuovi) {
        $prima = get_option(LANOTTE_FOI_OPZIONE);
        if (!lanotte_foi_salva(LANOTTE_FOI_OPZIONE, $nuovi + (is_array($prima) ? $prima : []))) {
            return lanotte_foi_errore('indici ricevuti dall\'ISTAT ma non salvati nel database');
        }
        lanotte_foi_svuota_cache();
    }
    $ultimo = lanotte_foi_ultimo($ricevuti);
    update_option(LANOTTE_FOI_STATO, array_merge(lanotte_foi_stato(), ['ok' => gmdate('c'), 'errore' => '', 'ultimo_istat' => $ultimo]), false);
    lanotte_istat_log('OK: ' . count($ricevuti) . ' mesi dall\'ISTAT, ultimo ' . $ultimo . ' = ' . $ricevuti[$ultimo], 'ok');
    return true;
}

function lanotte_foi_stato() {
    $s = get_option(LANOTTE_FOI_STATO);
    return is_array($s) ? $s : [];
}

function lanotte_foi_errore($motivo) {
    update_option(LANOTTE_FOI_STATO, array_merge(lanotte_foi_stato(), ['errore' => $motivo, 'errore_il' => gmdate('c')]), false);
    lanotte_istat_log('ERRORE: ' . $motivo, 'error');
    return false;
}

/** I riquadri e i titoli stanno nelle pagine in cache: la firma dei valori si ricontrolla subito, non fra un'ora. */
function lanotte_foi_svuota_cache() {
    delete_transient('lanotte_dati_vivi_controllo');
    foreach (['istat-locazione', 'mantenimento-istat', 'svalutazione', 'tfr'] as $slug) {
        $pagina = get_page_by_path('calcolatori/' . $slug, OBJECT, 'page');
        if ($pagina) do_action('litespeed_purge_post', (int) $pagina->ID);
    }
}

/**
 * Controllo quotidiano. Chiama l'ISTAT solo se manca un mese che dovrebbe esserci; dal giorno 20 la mancanza si
 * notifica, al più una volta ogni sette giorni, finché non si risolve.
 */
function lanotte_foi_controllo($oggi = null) {
    $oggi = is_string($oggi) && $oggi !== '' ? $oggi : lanotte_foi_oggi();
    // Si guarda l'ultimo mese ufficiale: un valore scritto a mano non ferma la ricerca di quello dell'ISTAT.
    $ultimo_di = function ($a) { return $a ? lanotte_foi_ultimo($a['indici_pubblicati']) : '0000-00'; };
    if ($ultimo_di(lanotte_foi_ufficiale()) < lanotte_foi_mese_atteso($oggi, LANOTTE_FOI_GIORNO_CERCA)) lanotte_istat_fetch_and_store($oggi);
    $ultimo = $ultimo_di(lanotte_foi_archivio());
    $atteso = lanotte_foi_mese_atteso($oggi, LANOTTE_FOI_GIORNO_AVVISO);
    if ($ultimo >= $atteso) return;

    $stato = lanotte_foi_stato();
    $avviso = isset($stato['avviso_il']) ? strtotime($stato['avviso_il'] . ' UTC') : 0;
    if (strtotime($oggi . ' UTC') - $avviso < 7 * DAY_IN_SECONDS) return;
    $inviata = wp_mail(
        get_option('admin_email'),
        'Sito dello Studio: indice ISTAT FOI di ' . $atteso . ' non aggiornato',
        "I calcolatori ISTAT del sito sono fermi a $ultimo; a oggi dovrebbe esserci $atteso.\n\n"
        . 'Ultimo errore: ' . (($stato['errore'] ?? '') ?: 'nessuno, l\'ISTAT non ha ancora il dato') . "\n\n"
        . "Si può riprovare o inserire il valore da Strumenti → Indici ISTAT:\n" . admin_url('tools.php?page=lanotte-istat') . "\n"
    );
    if ($inviata) update_option(LANOTTE_FOI_STATO, array_merge($stato, ['avviso_il' => $oggi]), false);
    lanotte_istat_log('Avviso «manca ' . $atteso . '»: ' . ($inviata ? 'email inviata' : 'email NON partita'), $inviata ? 'warn' : 'error');
}
add_action(LANOTTE_FOI_HOOK, 'lanotte_foi_controllo', 10, 0);

add_action('init', function () {
    // Il vecchio appuntamento mensile (flusso soppresso) si toglie una volta sola.
    if (wp_next_scheduled('lanotte_istat_update')) wp_clear_scheduled_hook('lanotte_istat_update');
    // Orario fisso: due visite contemporanee scrivono lo stesso appuntamento, non due.
    if (!wp_next_scheduled(LANOTTE_FOI_HOOK)) wp_schedule_event((int) (floor(time() / DAY_IN_SECONDS) + 1) * DAY_IN_SECONDS + 4 * HOUR_IN_SECONDS, 'daily', LANOTTE_FOI_HOOK);
});
add_action('switch_theme', function () { wp_clear_scheduled_hook(LANOTTE_FOI_HOOK); });

/* ============================================================
   INDIRIZZO PER I CALCOLATORI: /wp-json/lanotte/v1/istat-foi
============================================================ */
function lanotte_istat_get_indice($yyyymm) {
    $a = lanotte_foi_archivio();
    return $a['indici'][$yyyymm] ?? null;
}

/** La cache di LiteSpeed conserva anche il REST (misurato: «x-litespeed-cache: hit»): qui non deve. */
function lanotte_foi_rest($dati) {
    do_action('litespeed_control_set_nocache', 'indici ISTAT');
    $r = new WP_REST_Response($dati);
    $r->header('Cache-Control', 'no-cache, must-revalidate, max-age=0');
    $r->header('X-LiteSpeed-Cache-Control', 'no-cache');
    return $r;
}

add_action('rest_api_init', function () {
    register_rest_route('lanotte/v1', '/istat-foi', [
        'methods'  => 'GET',
        'callback' => function () {
            $a = lanotte_foi_archivio();
            return $a ? lanotte_foi_rest($a) : new WP_Error('not_found', 'Dati ISTAT non disponibili', ['status' => 404]);
        },
        'permission_callback' => '__return_true',
    ]);
    register_rest_route('lanotte/v1', '/istat-foi/(?P<mese>\d{4}-\d{2})', [
        'methods'  => 'GET',
        'callback' => function ($req) {
            $idx = lanotte_istat_get_indice($req['mese']);
            if ($idx === null) return new WP_Error('not_found', 'Indice non disponibile per ' . $req['mese'], ['status' => 404]);
            return lanotte_foi_rest(['mese' => $req['mese'], 'indice' => $idx]);
        },
        'permission_callback' => '__return_true',
    ]);
});

/* ============================================================
   REGISTRO (max 50 voci)
============================================================ */
function lanotte_istat_log($msg, $level = 'info') {
    $log = get_option(LANOTTE_ISTAT_LOG, []);
    if (!is_array($log)) $log = [];
    array_unshift($log, ['time' => current_time('mysql'), 'level' => $level, 'message' => $msg]);
    update_option(LANOTTE_ISTAT_LOG, array_slice($log, 0, 50), false);
}

/* ============================================================
   PANNELLO: Strumenti → Indici ISTAT
============================================================ */
add_action('admin_menu', function () {
    add_submenu_page('tools.php', 'Indici ISTAT FOI', 'Indici ISTAT', 'manage_options', 'lanotte-istat', 'lanotte_istat_admin_page');
});

/** Valore scritto a mano: passa dagli stessi controlli della risposta ISTAT. True o motivo del rifiuto. */
function lanotte_foi_manuale($mese, $valore, $oggi = null) {
    $uff = lanotte_foi_ufficiale();
    if (!$uff) return 'file degli indici assente';
    $valore = str_replace(',', '.', trim((string) $valore));
    if (!preg_match('~^\d{4}-(0[1-9]|1[0-2])$~', (string) $mese) || !is_numeric($valore)) return 'mese o valore non validi';
    $nuovi = get_option(LANOTTE_FOI_MANUALI);
    $nuovi = is_array($nuovi) ? $nuovi : [];
    $ultimo_uff = lanotte_foi_ultimo($uff['indici_pubblicati']);
    if ($mese <= $ultimo_uff) return 'per ' . $mese . ' c\'è già il valore ufficiale dell\'ISTAT';
    $nuovi = array_filter($nuovi, function ($m) use ($ultimo_uff) { return $m > $ultimo_uff; }, ARRAY_FILTER_USE_KEY);
    $nuovi[$mese] = (float) $valore;
    $prova = lanotte_foi_controlla($nuovi + [$ultimo_uff => (float) $uff['indici_pubblicati'][$ultimo_uff][0]], $uff['indici_pubblicati'], $oggi ?: lanotte_foi_oggi());
    if (is_string($prova)) return $prova;
    if (!lanotte_foi_salva(LANOTTE_FOI_MANUALI, $prova)) return 'il database non ha conservato il valore';
    lanotte_foi_svuota_cache();
    lanotte_istat_log('Valore scritto a mano: ' . $mese . ' = ' . $valore, 'info');
    return true;
}

function lanotte_istat_admin_page() {
    if (!current_user_can('manage_options')) return;
    $esito = null;
    if (isset($_POST['lanotte_force_update']) && check_admin_referer('lanotte_istat')) {
        $esito = lanotte_istat_fetch_and_store() ?: (lanotte_foi_stato()['errore'] ?? 'errore');
    } elseif (isset($_POST['lanotte_manual_value']) && check_admin_referer('lanotte_istat')) {
        $esito = lanotte_foi_manuale(sanitize_text_field(wp_unslash($_POST['lanotte_manual_mese'] ?? '')), sanitize_text_field(wp_unslash($_POST['lanotte_manual_value_val'] ?? '')));
    }
    if ($esito !== null) {
        echo $esito === true
            ? '<div class="notice notice-success"><p>Fatto: gli indici sono stati controllati e salvati.</p></div>'
            : '<div class="notice notice-error"><p>Non salvato: ' . esc_html($esito) . '.</p></div>';
    }
    $a = lanotte_foi_archivio();
    $pub = $a ? $a['indici_pubblicati'] : [];
    krsort($pub);
    $stato = lanotte_foi_stato();
    $log = get_option(LANOTTE_ISTAT_LOG, []);
    $prossimo = wp_next_scheduled(LANOTTE_FOI_HOOK);
    ?>
    <div class="wrap">
        <h1>Indici ISTAT FOI senza tabacchi</h1>
        <p>Usati da adeguamento canoni, assegno di mantenimento, rivalutazione e TFR. Il sito controlla l'ISTAT ogni giorno e, se dal 20 del mese manca l'indice del mese precedente, manda un'email a <?php echo esc_html(get_option('admin_email')); ?>.</p>
        <table class="widefat" style="max-width:720px">
            <tr><th>Ultimo mese disponibile nei calcolatori</th><td><strong><?php echo esc_html(array_key_first($pub) ?? '—'); ?></strong></td></tr>
            <tr><th>Ultima risposta valida dell'ISTAT</th><td><?php echo esc_html($stato['ok'] ?? 'nessuna'); ?></td></tr>
            <tr><th>Ultimo errore</th><td><?php echo esc_html(($stato['errore'] ?? '') ?: 'nessuno'); ?></td></tr>
            <tr><th>Prossimo controllo</th><td><?php echo $prossimo ? esc_html(wp_date('d/m/Y H:i', $prossimo, new DateTimeZone('Europe/Rome'))) : 'non programmato'; ?></td></tr>
        </table>
        <form method="post" style="margin:20px 0">
            <?php wp_nonce_field('lanotte_istat'); ?>
            <button type="submit" name="lanotte_force_update" class="button button-primary">Controlli adesso</button>
        </form>
        <h2>Inserire un valore a mano</h2>
        <p>Vale finché l'ISTAT non risponde: il sito continua a cercare il dato ufficiale, che lo sostituisce.</p>
        <form method="post">
            <?php wp_nonce_field('lanotte_istat'); ?>
            <label>Mese <input type="month" name="lanotte_manual_mese" required></label>
            <label>Valore pubblicato, base 2025=100 <input type="number" name="lanotte_manual_value_val" step="0.1" min="90" max="150" required></label>
            <button type="submit" name="lanotte_manual_value" class="button">Salvi</button>
        </form>
        <h2>Ultimi 24 mesi</h2>
        <table class="widefat striped" style="max-width:420px"><thead><tr><th>Mese</th><th>Indice</th><th>Base</th></tr></thead><tbody>
        <?php foreach (array_slice($pub, 0, 24, true) as $m => $v): ?>
            <tr><td><?php echo esc_html($m); ?></td><td><?php echo esc_html(str_replace('.', ',', (string) $v[0])); ?></td><td><?php echo esc_html($v[1]); ?>=100<?php echo in_array($m, $a['meta']['mesi_manuali'], true) ? ' · scritto a mano' : ''; ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
        <h2>Registro</h2>
        <table class="widefat striped"><tbody>
        <?php foreach (is_array($log) ? $log : [] as $r): ?>
            <tr><td><?php echo esc_html($r['time']); ?></td><td><?php echo esc_html($r['level']); ?></td><td><?php echo esc_html($r['message']); ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
    <?php
}
