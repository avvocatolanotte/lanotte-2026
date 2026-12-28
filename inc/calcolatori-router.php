<?php
/**
 * Pagine WordPress e shortcode per i calcolatori.
 *
 * Ogni strumento resta nel tema come motore HTML/JS, ma viene pubblicato
 * dentro una vera pagina WordPress tramite shortcode.
 */

if (!defined('ABSPATH')) exit;

function lanotte_calcolatori_map() {
    return [
        'aqp'                  => 'aqp.html',
        'contributo-unificato' => 'contributo-unificato.html',
        'danni-preesistenti'   => 'danni-preesistenti.html',
        'imposta-successione'  => 'imposta-successione.html',
        'quote-ereditarie'     => 'quote-ereditarie.html',
        'usufrutto-nuda-proprieta' => 'usufrutto-nuda-proprieta.html',
        'interessi-legali'     => 'interessi-legali.html',
        'interessi-moratori'   => 'interessi-moratori.html',
        'istat-locazione'      => 'istat-locazione.html',
        'macropermanenti'      => 'macropermanenti.html',
        'mantenimento-orientativo' => 'mantenimento-orientativo.html',
        'mantenimento-istat'   => 'mantenimento-istat.html',
        'micropermanenti'      => 'micropermanenti.html',
        'inail'                => 'inail.html',
        'opposizione-decreto-ingiuntivo' => 'opposizione-decreto-ingiuntivo.html',
        'parcella-civile'      => 'parcella-civile.html',
        'parcella-penale'      => 'parcella-penale.html',
        'pignoramento-stipendio-pensione' => 'pignoramento-stipendio-pensione.html',
        'prescrizione-crediti' => 'prescrizione-crediti.html',
        'ricorso-tributario'   => 'ricorso-tributario.html',
        'scadenze'             => 'scadenze.html',
        'spese-straordinarie-figli' => 'spese-straordinarie-figli.html',
        'sfratti'              => 'sfratti.html',
        'stragiudiziale'       => 'stragiudiziale.html',
        'svalutazione'         => 'svalutazione.html',
        'tfr'                  => 'tfr.html',
        'timeline-marchio'     => 'timeline-marchio.html',
        'costi-marchio'        => 'costi-marchio.html',
    ];
}

function lanotte_calcolatore_url($slug) {
    return home_url('/calcolatori/' . sanitize_title($slug) . '/');
}

function lanotte_inline_calcolatore_theme_scripts($html) {
    $theme_uri = preg_quote(LANOTTE_THEME_URI, '~');

    return preg_replace_callback(
        '~<script\s+src=["\']' . $theme_uri . '/assets/js/([^"\']+\.js)["\']\s*></script>~i',
        function($match) {
            $relative = ltrim($match[1], '/');
            if (strpos($relative, '..') !== false) {
                return $match[0];
            }

            $base = realpath(LANOTTE_THEME_DIR . '/assets/js');
            $path = realpath(LANOTTE_THEME_DIR . '/assets/js/' . $relative);
            if (!$base || !$path || strpos($path, $base) !== 0 || !is_readable($path)) {
                return $match[0];
            }

            $code = file_get_contents($path);
            if ($code === false) {
                return $match[0];
            }

            $code = str_replace('</script>', '<\/script>', $code);
            return '<script data-lanotte-inline-asset="' . esc_attr($relative) . '">' . "\n" . $code . "\n" . '</script>';
        },
        $html
    );
}

add_action('init', function() {
    add_rewrite_tag('%lanotte_calcolatori_sitemap%', '1');
    add_rewrite_rule('^lanotte-calcolatori\.xml$', 'index.php?lanotte_calcolatori_sitemap=1', 'top');
}, 9);

add_filter('query_vars', function($vars) {
    $vars[] = 'lanotte_calcolatori_sitemap';
    return $vars;
});

add_action('template_redirect', function() {
    if (!get_query_var('lanotte_calcolatori_sitemap')) return;

    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');
    nocache_headers();

    $urls = [
        [
            'loc' => home_url('/calcolatori/'),
            'lastmod' => gmdate(DATE_W3C),
        ],
    ];

    foreach (lanotte_calcolatori_map() as $slug => $filename) {
        $file = LANOTTE_THEME_DIR . '/calcolatori/' . $filename;
        $urls[] = [
            'loc' => lanotte_calcolatore_url($slug),
            'lastmod' => is_readable($file) ? gmdate(DATE_W3C, filemtime($file)) : gmdate(DATE_W3C),
        ];
    }

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $url) {
        echo "\t<url>\n";
        echo "\t\t<loc>" . esc_url($url['loc']) . "</loc>\n";
        echo "\t\t<lastmod>" . esc_html($url['lastmod']) . "</lastmod>\n";
        echo "\t</url>\n";
    }
    echo "</urlset>\n";
    exit;
}, 0);

function lanotte_render_calcolatore($slug) {
    $slug = sanitize_title($slug);
    $map = lanotte_calcolatori_map();
    if (!isset($map[$slug])) {
        return '';
    }

    $file = LANOTTE_THEME_DIR . '/calcolatori/' . $map[$slug];
    if (!is_readable($file)) {
        return '';
    }

    $html = file_get_contents($file);
    $html = str_replace(
        ['../assets/', './assets/'],
        LANOTTE_THEME_URI . '/assets/',
        $html
    );

    if (preg_match('~</header>\s*(.*?)\s*<!-- FOOTER -->~is', $html, $match)) {
        $html = $match[1];
    } elseif (preg_match('~<body[^>]*>(.*?)</body>~is', $html, $match)) {
        $html = $match[1];
    }

    // I div di stato (dataStatus/istatStatus) vivono nelle prime <section> del
    // file, che sotto vengono rimosse: vanno estratti prima e re-iniettati poi,
    // altrimenti lo startup JS crasha su null e il calcolatore resta muto.
    $status_divs = [];
    foreach (['dataStatus', 'istatStatus'] as $status_id) {
        if (preg_match('~<div\s+id=["\']' . $status_id . '["\'][^>]*>.*?</div>~is', $html, $status_match)) {
            $status_divs[$status_id] = $status_match[0];
        }
    }

    // La pagina WordPress fornisce gia titolo e introduzione SEO.
    // Alcuni calcolatori includono stili prima del hero: rimuoviamo quindi
    // hero e disclaimer per marcatori, evitando H1 e testi duplicati.
    $hero_removed = 0;
    $html = preg_replace(
        '~<section\b[^>]*class=["\'][^"\']*\bhero-internal\b[^"\']*["\'][^>]*>.*?</section>\s*~is',
        '',
        $html,
        1,
        $hero_removed
    );
    if ($hero_removed) {
        $html = preg_replace(
            '~\s*<!--\s*DISCLAIMER ESTESO\s*-->\s*<section\b[^>]*>.*?</section>\s*~is',
            '',
            $html,
            1
        );
    } else {
        $html = preg_replace('~^\s*<section\b[^>]*>.*?</section>\s*~is', '', $html, 2);
    }
    foreach ($status_divs as $status_id => $status_div) {
        if (strpos($html, 'id="' . $status_id . '"') !== false || strpos($html, "id='" . $status_id . "'") !== false) continue;
        $count = 0;
        $html = preg_replace('~(<div\s+class=["\']calc-block["\'])~i', $status_div . "\n\n" . '$1', $html, 1, $count);
        if (!$count) $html = $status_div . "\n\n" . $html;
    }
    $html = lanotte_calcolatore_contatti_misurati($html, $slug);
    // Controllo dei campi, misura del calcolo riuscito e invito al contatto: un solo file per tutti, incorporato come gli altri.
    $html .= "\n" . '<script src="' . LANOTTE_THEME_URI . '/assets/js/lanotte-calcolo.js"></script>';
    // Calcolatori della successione: accanto al risultato, invito e pulsanti del servizio.
    if (in_array($slug, LANOTTE_SUCC_CALCOLATORI, true)) {
        $html = '<script>window.LANOTTE_SUCCESSIONE = ' . wp_json_encode([
            'tel' => lanotte_succ_link('tel'), 'wa' => lanotte_succ_link('wa'), 'modulo' => lanotte_succ_link('modulo'),
            'servizio' => lanotte_succ_pagina_attiva() ? lanotte_succ_link('pagina') : '',
        ]) . ';</script>' . "\n" . $html;
    }
    $html = lanotte_inline_calcolatore_theme_scripts($html);
    // Archivio ISTAT unico (inc/istat-cron.php): file del tema più i mesi presi dall'ISTAT. Il file resta la riserva.
    if (strpos($html, 'istat-foi.json') !== false) {
        $html = '<script>window.LANOTTE_FOI_URL=' . wp_json_encode(rest_url('lanotte/v1/istat-foi')) . ';</script>' . $html;
    }

    return '<div class="lanotte-calcolatore-embed" data-calcolatore="' . esc_attr($slug) . '">' . $html . '</div>';
}

/** Collegamento WhatsApp dello Studio con il messaggio che nomina il calcolatore (numero da lanotte_whatsapp_url()). */
function lanotte_calcolatore_whatsapp_url($titolo) {
    $messaggio = rawurlencode('Buongiorno, ho utilizzato il calcolatore "' . $titolo . '" e vorrei far verificare il risultato allo Studio.');
    $base = lanotte_whatsapp_url();
    return $base . (strpos($base, '?') === false ? '?' : '&') . 'text=' . $messaggio;
}

/**
 * Pulsanti di contatto dentro i calcolatori. Misura del 17/10/2026: 19 collegamenti a /contatti/ nei file dei calcolatori non
 * avevano data-lanotte-event, quindi il clic non arrivava in GA4 (lanotte-conversions.js traccia solo gli eventi espliciti,
 * tel:, WhatsApp e mailto:). Qui ciascuno riceve data-lanotte-event="calc_contact" e, se non ne ha, l'argomento che precompila
 * l'oggetto del modulo. Dove il pulsante è a tutta larghezza (style con width:100%) gli si affianca un pulsante WhatsApp con lo
 * stesso stile, e accanto al collegamento testuale del servizio del mantenimento un collegamento WhatsApp: a settembre i contatti
 * sono arrivati da WhatsApp (31) e quasi mai dal modulo (1 invio).
 */
function lanotte_calcolatore_contatti_misurati($html, $slug) {
    if (!class_exists('WP_HTML_Tag_Processor')) return $html;
    $casa = wp_parse_url(home_url('/'), PHP_URL_HOST);
    $p = new WP_HTML_Tag_Processor($html);
    while ($p->next_tag('a')) {
        $href = (string) $p->get_attribute('href');
        if (wp_parse_url($href, PHP_URL_HOST) !== $casa || untrailingslashit((string) wp_parse_url($href, PHP_URL_PATH)) !== '/contatti') continue;
        // L'argomento va aggiunto anche a chi ha già il nome dell'evento: in macropermanenti si perdeva (26/12/2026).
        if (wp_parse_url($href, PHP_URL_QUERY) === null) $p->set_attribute('href', add_query_arg('argomento', $slug, $href));
        if ($p->get_attribute('data-lanotte-event') !== null) continue;
        $p->set_attribute('data-lanotte-event', 'calc_contact');
        if (strpos((string) $p->get_attribute('style'), 'width:100%') !== false) {
            $p->set_attribute('data-lanotte-wa', 'pieno');
        } elseif (strpos(' ' . (string) $p->get_attribute('class') . ' ', ' cta-servizio-link ') !== false) {
            $p->set_attribute('data-lanotte-wa', 'testo');
        }
    }
    $html = $p->get_updated_html();

    $pagine = lanotte_calcolatori_pages_data();
    $wa = lanotte_calcolatore_whatsapp_url($pagine[$slug]['title'] ?? $slug);
    $esito = preg_replace_callback('~<a\b[^>]*\sdata-lanotte-wa="(pieno|testo)"[^>]*>.*?</a>~s', function ($m) use ($wa) {
        $a = new WP_HTML_Tag_Processor($m[0]);
        if (!$a->next_tag('a')) return $m[0];
        $stile = (string) $a->get_attribute('style');
        $classe = (string) $a->get_attribute('class');
        $a->remove_attribute('data-lanotte-wa');
        $originale = $a->get_updated_html();
        if ($m[1] === 'testo') {
            return $originale . '<a class="' . esc_attr($classe) . '" data-lanotte-event="calc_whatsapp" href="' . esc_url($wa) . '" target="_blank" rel="noopener">oppure su WhatsApp</a>';
        }
        if (!preg_match('~(^|;)\s*margin-top\s*:~', $stile)) $stile = rtrim($stile, '; ') . ';margin-top:10px';
        return $originale . '<a class="' . esc_attr($classe) . '" style="' . esc_attr($stile) . '" data-lanotte-event="calc_whatsapp" href="' . esc_url($wa) . '" target="_blank" rel="noopener">Chieda una verifica su WhatsApp</a>';
    }, $html);
    // Errore di PCRE (null): si torna all'HTML con i soli eventi, togliendo i marcatori, mai a una pagina senza calcolatore.
    return is_string($esito) ? $esito : preg_replace('~\sdata-lanotte-wa="(?:pieno|testo)"~', '', $html);
}

add_shortcode('lanotte_calcolatore', function($atts) {
    $atts = shortcode_atts(['slug' => ''], $atts, 'lanotte_calcolatore');
    return lanotte_render_calcolatore($atts['slug']);
});

function lanotte_calcolatori_pages_data() {
    return [
        'interessi-legali' => [
            'title' => 'Calcolo interessi legali 2026 e 2027 – art. 1284 c.c. (gratuito)',
            'keyword' => 'calcolo interessi legali',
            'service' => 'Recupero crediti',
            'intro' => 'Il calcolatore degli interessi legali consente di stimare gli interessi maturati su un credito secondo il saggio legale previsto dall\'art. 1284 c.c., con suddivisione automatica per periodi e tassi annuali. È utile per recupero crediti, diffide, conteggi su somme dovute e verifiche preliminari prima di un atto giudiziale.',
            'faq' => [
                ['Quando si applicano gli interessi legali?', 'Di regola quando una somma di denaro è dovuta e non è previsto un diverso tasso convenzionale o speciale.'],
                ['Il calcolo prevede anatocismo?', 'No. Il calcolo è a capitalizzazione semplice, salvo diverse verifiche sul caso concreto.'],
                ['Serve un avvocato?', 'Per importi contestati, prescrizione, decorrenza della mora o atti giudiziali è opportuno far verificare il conteggio.'],
            ],
        ],
        'imposta-successione' => [
            'title' => 'Calcolo imposta di successione 2026 (gratuito)',
            'keyword' => 'calcolo imposta di successione',
            'service' => 'Successioni ed eredità in tutta Italia',
            'intro' => 'Il calcolatore completo stima l\'imposta di successione per singolo beneficiario partendo da attivo, passività, quota, rapporto di parentela, immobili, donazioni pregresse e agevolazione prima casa. Applica in via informativa aliquote e franchigie vigenti e segnala i casi particolari che richiedono verifica professionale secondo il D.Lgs. 346/1990 e il D.Lgs. 139/2024 (dal 1° gennaio 2027 D.Lgs. 123/2025).',
            'faq' => [
                ['La franchigia vale per ogni erede?', 'Sì. La franchigia si applica alla quota di ciascun beneficiario: 1.000.000 di euro per coniuge e linea retta, 100.000 per fratelli e sorelle, 1.500.000 per beneficiari con disabilità grave (L. 104/1992).'],
                ['Con i benefici prima casa cosa cambia?', 'Le imposte ipotecaria e catastale si pagano in misura fissa di 200 euro ciascuna, invece del 2% e dell\'1% sul valore catastale degli immobili.'],
                ['Chi calcola e versa l\'imposta?', 'Dal 2025 l\'imposta è in autoliquidazione: si versa sulla base della dichiarazione, da presentare entro dodici mesi, salvo controlli dell\'Agenzia delle Entrate.'],
            ],
        ],
        'quote-ereditarie' => [
            'title' => 'Calcolo quote ereditarie e quota di legittima 2026 (gratuito)',
            'keyword' => 'calcolo quote ereditarie',
            'service' => 'Successioni ed eredità in tutta Italia',
            'intro' => 'Il calcolatore indica chi eredita e in quale quota quando non c\'è testamento (successione legittima, artt. 565-586 c.c.) e quanto spetta comunque a coniuge, figli e ascendenti se c\'è un testamento (quota di legittima, artt. 536-548 c.c.). Considera la parte dell\'unione civile, la rappresentazione dei discendenti, i fratelli unilaterali e, se indicati, beni, debiti e donazioni.',
            'faq' => [
                ['Chi eredita se non c\'è testamento?', 'Il coniuge o la parte dell\'unione civile, i figli e i loro discendenti; in mancanza di figli, genitori e altri ascendenti, fratelli e sorelle; poi gli altri parenti fino al sesto grado e infine lo Stato (artt. 565-586 c.c.).'],
                ['Quanto spetta di legittima ai figli?', 'Un figlio solo ha diritto alla metà del patrimonio, più figli insieme ai due terzi (art. 537 c.c.). Con il coniuge: un figlio e il coniuge un terzo ciascuno; con più figli, ai figli la metà e al coniuge un quarto (art. 542 c.c.).'],
                ['I fratelli hanno diritto alla legittima?', 'No. Fratelli e sorelle non sono legittimari: ereditano per legge in mancanza di figli e loro discendenti e possono ricevere per testamento nel rispetto delle quote riservate. I legittimari sono il coniuge, i figli e, in mancanza di figli, gli ascendenti (artt. 536 e 538 c.c.).'],
            ],
        ],
        'usufrutto-nuda-proprieta' => [
            'title' => 'Calcolo usufrutto e nuda proprietà – coefficienti 2026 (gratuito)',
            'keyword' => 'calcolo usufrutto',
            'service' => 'Successioni ed eredità in tutta Italia',
            'intro' => 'Il calcolatore determina il valore fiscale dell\'usufrutto vitalizio, dell\'uso o dell\'abitazione e della nuda proprietà in base all\'età del titolare, con il prospetto dei coefficienti previsto per l\'imposta di registro e per l\'imposta di successione e donazione. Considera anche il diritto intestato a due persone, con o senza accrescimento.',
            'faq' => [
                ['Dal 2027 cambia il valore dell\'usufrutto?', 'Sì. Fino al 31 dicembre 2026 si usano i coefficienti calcolati al saggio minimo del 2,5% (art. 46, comma 5-ter, d.P.R. 131/1986; art. 17, comma 1-ter, d.lgs. 346/1990), perché il saggio legale 2026 è dell\'1,6%. Dal 1° gennaio 2027 il saggio legale è del 3,40% (D.M. 14 dicembre 2026, in Gazzetta Ufficiale n. 291 del 15 dicembre 2026), sopra quel minimo: i coefficienti si aggiornano con un altro decreto. Il calcolatore indica il periodo a cui si riferiscono i valori.'],
                ['Come si calcola la nuda proprietà?', 'È la differenza tra il valore della piena proprietà e quello dell\'usufrutto, che si ottiene moltiplicando il valore della piena proprietà per il 2,5% e per il coefficiente della fascia di età dell\'usufruttuario (art. 48 d.P.R. 131/1986).'],
                ['E se gli usufruttuari sono due?', 'Si considera l\'età del più giovane se l\'usufrutto passa al superstite (accrescimento), quella del meno giovane se cessa alla morte di uno qualsiasi dei due (art. 46, terzo comma, d.P.R. 131/1986).'],
            ],
        ],
        'mantenimento-istat' => [
            'title' => 'Calcolo rivalutazione ISTAT assegno di mantenimento 2026 (gratuito)',
            'keyword' => 'calcolo rivalutazione ISTAT assegno mantenimento',
            'service' => 'Famiglia e separazioni',
            'intro' => 'Rivalutazione, adeguamento e aggiornamento ISTAT dell\'assegno di mantenimento per coniuge e figli: il calcolatore gratuito applica gli indici FOI ufficiali e quantifica differenze mensili e arretrati maturati. Il calcolatore aggiorna l\'assegno di mantenimento secondo l\'indice ISTAT FOI, normalmente al 100% salvo diversa previsione nel provvedimento o nell\'accordo. Serve per verificare adeguamenti annuali, arretrati e differenze mensili dovute per coniuge o figli.',
            'faq' => [
                ['L\'adeguamento ISTAT è automatico?', 'Per i figli sì: l\'assegno è adeguato automaticamente agli indici ISTAT, salvo un diverso parametro indicato dalle parti o dal giudice (art. 337-ter c.c.). Per il coniuge divorziato la sentenza deve fissare un criterio di adeguamento (art. 5, comma 7, L. 898/1970); per il coniuge separato conta quanto previsto dal provvedimento o dall\'accordo.'],
                ['Si usa il 100% o il 75%?', 'Per il mantenimento si usa di regola il 100%, salvo clausola diversa.'],
                ['Posso chiedere arretrati?', 'Dipende dal titolo, dalla decorrenza e dalla prescrizione: il conteggio va verificato prima della richiesta.'],
            ],
        ],
        'mantenimento-orientativo' => [
            'title' => 'Calcolo orientativo assegno di mantenimento figli 2026 (gratuito)',
            'keyword' => 'calcolo assegno di mantenimento figli',
            'service' => 'Famiglia e separazioni',
            'intro' => 'Lo strumento elabora una forchetta puramente orientativa considerando redditi, fabbisogno indicato, tempi di permanenza e spese dirette. Non esiste una formula vincolante: l\'assegno e determinato dal giudice o concordato dalle parti secondo i criteri dell\'art. 337-ter c.c.',
            'faq' => [
                ['Il risultato determina l\'assegno dovuto?', 'No. È una simulazione matematica informativa e non anticipa la decisione del giudice.'],
                ['Comprende le spese straordinarie?', 'No. Le spese straordinarie devono essere disciplinate e ripartite separatamente.'],
                ['Quali elementi vanno verificati?', 'Redditi effettivi, patrimonio, esigenze dei figli, casa familiare, tempi di cura e circostanze concrete.'],
            ],
        ],
        'svalutazione' => [
            'title' => 'Calcolo rivalutazione monetaria ISTAT e interessi 2026 (gratuito)',
            'keyword' => 'calcolo rivalutazione monetaria ISTAT',
            'service' => 'Recupero crediti e risarcimenti',
            'intro' => 'Lo strumento calcola la rivalutazione monetaria secondo indice ISTAT FOI e, se richiesto, gli interessi legali sul capitale via via rivalutato. È utile per crediti di valore, risarcimenti, conguagli e conteggi preliminari in sede stragiudiziale o giudiziale.',
            'faq' => [
                ['Che differenza c\'e tra interessi e rivalutazione?', 'Gli interessi remunerano il ritardo; la rivalutazione aggiorna il valore reale della somma nel tempo.'],
                ['Quando si sommano interessi e rivalutazione?', 'Nei crediti di valore, con interessi sul capitale via via rivalutato (Cass. SU 1712/1995); nei crediti di lavoro l\'art. 429, comma 3, c.p.c. prevede interessi legali e rivalutazione dalla maturazione del diritto.'],
                ['Il risultato è definitivo?', 'No, è un conteggio orientativo che va controllato con documenti, decorrenze e titolo del credito.'],
            ],
        ],
        'macropermanenti' => [
            'title' => 'Calcolo danno biologico macropermanenti 2026 – Tabelle Milano e TUN (gratuito)',
            'keyword' => 'calcolo danno biologico tabelle Milano',
            'service' => 'Infortunistica e risarcimento danni',
            'intro' => 'Calcolatore gratuito del danno biologico per lesioni macropermanenti, da 10 a 100 punti, secondo la Tabella Unica Nazionale, con le Tabelle di Milano 2024 a confronto: inserendo età, punti di invalidità e giorni di inabilità si ottiene subito la stima. Il calcolatore fornisce una stima online del risarcimento del danno biologico per lesioni macropermanenti da 10 a 100 punti. Lo strumento usa la Tabella Unica Nazionale prevista dal D.P.R. 12/2025, direttamente per i sinistri stradali e la responsabilità sanitaria successivi al 5 marzo 2025 e come parametro equitativo negli altri casi (Cass. civ., sez. III, 7 aprile 2026, n. 8630). Inserendo punti di invalidità permanente, età e giorni di inabilità temporanea si ottiene subito il dettaglio del danno permanente, temporaneo e della sofferenza soggettiva media. Le opzioni avanzate permettono inoltre di simulare personalizzazione, spese documentate e perdita di reddito. Il calcolo è gratuito, resta sul dispositivo e può essere controllato in anteprima prima di stampare o salvare il report. La quantificazione definitiva richiede sempre una perizia medico-legale e la verifica giuridica del caso concreto.',
            'faq' => [
                ['Quando si usa la Tabella Unica Nazionale?', 'Si applica direttamente alle lesioni da 10 a 100 punti derivanti da circolazione di veicoli o responsabilità sanitaria, per i sinistri successivi al 5 marzo 2025 (D.P.R. 12/2025). Negli altri casi, compresi i sinistri anteriori e gli altri illeciti, la Cassazione la indica come parametro della liquidazione equitativa, da cui il giudice può discostarsi solo motivando su circostanze peculiari (Cass. civ., sez. III, 7 aprile 2026, n. 8630).'],
                ['A che cosa servono le Tabelle di Milano?', 'Nel calcolatore sono un termine di confronto. Dopo la sentenza n. 8630/2026 il riferimento per le macropermanenti è la TUN anche fuori dal suo ambito diretto; le Tabelle di Milano possono restare utili per voci che la TUN non disciplina.'],
                ['Dove trovo i punti di invalidità e i giorni di inabilità?', 'Sono normalmente indicati nella relazione medico-legale. Se non sono ancora stati valutati, il calcolo può essere soltanto una simulazione.'],
                ['La personalizzazione aumenta sempre il risarcimento?', 'No. Deve dipendere da conseguenze specifiche del caso, essere allegata e provata; non è una maggiorazione automatica.'],
                ['Serve una perizia medico-legale?', 'Sì. I punti di invalidità, i giorni di inabilità e le ricadute concrete devono essere valutati da un medico-legale.'],
            ],
        ],
        'micropermanenti' => [
            'title' => 'Calcolo danno biologico micropermanenti 2026 – lesioni da 1 a 9 punti (gratuito)',
            'keyword' => 'calcolo micropermanenti',
            'service' => 'Infortunistica stradale',
            'intro' => 'Calcolatore gratuito del danno biologico per lesioni micropermanenti, da 1 a 9 punti di invalidità permanente, secondo l\'art. 139 del Codice delle Assicurazioni e i valori aggiornati: inserendo età e punti si ottiene la stima del danno permanente, del danno temporaneo e delle voci patrimoniali indicate.',
            'faq' => [
                ['Cosa sono le micropermanenti?', 'Sono lesioni con invalidità permanente fino a 9 punti.'],
                ['Il danno morale è incluso?', 'L\'art. 139 del Codice delle assicurazioni non prevede una voce separata per il danno morale: l\'importo è esaustivo del danno non patrimoniale conseguente alle lesioni (art. 139, comma 3). Se la menomazione incide in modo rilevante su specifici aspetti dinamico-relazionali documentati, o causa una sofferenza psico-fisica di particolare intensità, il giudice può aumentarlo fino al 20%, con motivazione; l\'aumento va allegato e provato.'],
                ['Il calcolo vale per ogni sinistro?', 'È pensato per i sinistri da circolazione di veicoli e natanti (art. 139 CdA) e per la responsabilità sanitaria, che rinvia agli stessi valori (art. 7, comma 4, L. 24/2017).'],
            ],
        ],
        'inail' => [
            'title' => 'Calcolo indennizzo INAIL 2026: verifica orientativa (gratuito)',
            'keyword' => 'calcolo indennizzo INAIL',
            'service' => 'Infortuni sul lavoro e malattie professionali',
            'intro' => 'Lo strumento identifica la prestazione INAIL potenzialmente applicabile: nessun indennizzo permanente sotto il 6%, capitale dal 6% al 15% e rendita dal 16%. Il regime INAIL è distinto dal risarcimento civilistico e la quantificazione definitiva compete all\'Istituto.',
            'faq' => [
                ['Quando spetta il capitale?', 'Per menomazioni riconosciute da INAIL comprese tra il 6% e il 15%.'],
                ['Quando spetta la rendita?', 'Dal 16% al 100%, con quota biologica ed eventuale quota patrimoniale.'],
                ['E uguale al risarcimento civile?', 'No. Sono sistemi diversi e il danno differenziale richiede una valutazione separata.'],
            ],
        ],
        'danni-preesistenti' => [
            'title' => 'Calcolo danni preesistenti e menomazioni concorrenti 2026 (gratuito)',
            'keyword' => 'calcolo danno biologico preesistenze',
            'service' => 'Risarcimento danni',
            'intro' => 'Lo strumento aiuta a distinguere menomazioni coesistenti e concorrenti, applicando criteri di calcolo medico-legale e la sottrazione monetaria quando la preesistenza incide sul danno attuale. È utile nei casi di invalidità già presente prima del sinistro.',
            'faq' => [
                ['Che cosa sono le menomazioni concorrenti?', 'Sono menomazioni i cui effetti invalidanti risultano più gravi se associate ad altre, anche se riguardano organi diversi (Cass. civ., sez. III, 11 novembre 2019, n. 28986).'],
                ['Basta sottrarre le percentuali?', 'No, spesso occorre sottrarre valori monetari e non semplici punti percentuali.'],
                ['Serve consulenza tecnica?', 'Sì, per classificare correttamente la preesistenza e quantificare il danno risarcibile.'],
            ],
        ],
        'interessi-moratori' => [
            'title' => 'Calcolo interessi moratori 2026 – D.Lgs. 231/2002 (gratuito)',
            'keyword' => 'calcolo interessi di mora',
            'service' => 'Recupero crediti commerciali',
            'intro' => 'Calcolatore gratuito degli interessi moratori (interessi di mora) sulle fatture pagate in ritardo, ai sensi del D.Lgs. 231/2002: tasso BCE maggiorato di otto punti, aggiornato semestralmente dal MEF e applicato periodo per periodo dal giorno successivo alla scadenza. Vale per le transazioni commerciali tra imprese e verso la Pubblica Amministrazione; per le cessioni di prodotti agricoli e alimentari soggette al d.lgs. 198/2021 il saggio è maggiorato di ulteriori quattro punti.',
            'faq' => [
                ['Vale per debiti tra privati?', 'No, per rapporti civili ordinari si usano di regola gli interessi legali.'],
                ['Da quando decorrono gli interessi moratori?', 'Di regola dal giorno successivo alla scadenza del pagamento, salvo casi particolari.'],
                ['Sono previste spese di recupero?', 'Il D.Lgs. 231/2002 prevede anche una somma forfettaria minima per costi di recupero.'],
            ],
        ],
        'istat-locazione' => [
            'title' => 'Calcolo aumento ISTAT canone di locazione 2026 (gratuito)',
            'keyword' => 'calcolo aumento ISTAT affitto',
            'service' => 'Locazioni',
            'intro' => 'Lo strumento calcola l\'aggiornamento ISTAT del canone di locazione secondo indice FOI e percentuale prevista dal contratto. Aiuta locatore e conduttore a verificare aumenti, decorrenze e importi mensili aggiornati.',
            'faq' => [
                ['L\'aumento ISTAT è sempre dovuto?', 'Serve una clausola contrattuale che lo preveda.'],
                ['Si applica il 75% o il 100%?', 'Dipende dal tipo di contratto e dalla clausola pattuita.'],
                ['Si possono chiedere arretrati?', 'Dipende da contratto, richiesta, decorrenza e prescrizione.'],
            ],
        ],
        'parcella-civile' => [
            'title' => 'Calcolo onorari e parcella avvocato civile 2026 (gratuito)',
            'keyword' => 'calcolo parcella avvocato civile',
            'service' => 'Onorari e preventivi',
            'intro' => 'Calcolatore gratuito di onorari, compenso e parcella dell\'avvocato nelle cause civili secondo i parametri forensi (D.M. 55/2014, aggiornato dal D.M. 147/2022): scaglione di valore, ufficio giudiziario e fasi, con spese generali 15%, CPA 4% e IVA 22%. Il risultato è orientativo e va formalizzato in un preventivo scritto, come previsto dall\'art. 11 del D.Lgs. 216/2026.',
            'faq' => [
                ['Il calcolo coincide con il preventivo?', 'No, è una base orientativa da adattare a complessità, urgenza e attività effettiva.'],
                ['Posso selezionare solo alcune fasi?', 'Sì, lo strumento consente di includere o escludere le fasi svolte.'],
                ['IVA e CPA sono incluse?', 'Sono opzioni selezionabili nel calcolatore.'],
            ],
        ],
        'parcella-penale' => [
            'title' => 'Calcolo parcella avvocato penale 2026 (gratuito)',
            'keyword' => 'calcolo parcella avvocato penale',
            'service' => 'Difesa penale',
            'intro' => 'Il calcolatore stima i compensi del difensore penale secondo i parametri forensi, distinguendo ufficio, fase e tipologia di procedimento. Il valore finale richiede sempre valutazione professionale e preventivo.',
            'faq' => [
                ['Le fasi sono sempre tutte dovute?', 'No, dipende dall\'attività effettivamente svolta nel procedimento.'],
                ['Il rito speciale cambia il compenso?', 'Può incidere e va valutato nel caso concreto.'],
                ['Il calcolo include urgenze o trasferte?', 'No, eventuali voci ulteriori vanno inserite nel preventivo professionale.'],
            ],
        ],
        'stragiudiziale' => [
            'title' => 'Calcolo compenso avvocato stragiudiziale 2026 (gratuito)',
            'keyword' => 'calcolo compenso mediazione negoziazione assistita',
            'service' => 'Mediazione e trattative',
            'intro' => 'Calcolatore del compenso dell\'avvocato per l\'attività stragiudiziale (pareri, trattative, transazioni), la mediazione e la negoziazione assistita, secondo i parametri forensi. Per le procedure ADR considera fasi e maggiorazioni previste in caso di accordo.',
            'faq' => [
                ['Mediazione e negoziazione hanno parametri separati?', 'Sì, le procedure ADR hanno una tabella specifica con fasi proprie.'],
                ['Cosa succede se si raggiunge un accordo?', 'Si considera la fase di conciliazione e la maggiorazione prevista sui compensi rilevanti.'],
                ['Il valore è vincolante?', 'No, è una stima da formalizzare in preventivo scritto.'],
            ],
        ],
        'sfratti' => [
            'title' => 'Calcolo compenso procedimento di sfratto 2026 (gratuito)',
            'keyword' => 'calcolo parcella sfratto',
            'service' => 'Locazioni e sfratti',
            'intro' => 'Il calcolatore stima il compenso per procedimenti di sfratto per morosità o finita locazione, distinguendo convalida, sanatoria, termine di grazia e opposizione. Serve per una prima valutazione dei costi professionali.',
            'faq' => [
                ['Lo sfratto ha parametri propri?', 'Sì, i procedimenti speciali hanno criteri specifici nei parametri forensi.'],
                ['Cosa cambia se c\'e opposizione?', 'Il giudizio può proseguire con attività ulteriore e compensi diversi.'],
                ['Sono incluse tasse e contributo unificato?', 'No, il calcolo riguarda il compenso professionale salvo opzioni accessorie.'],
            ],
        ],
        'contributo-unificato' => [
            'title' => 'Calcolo contributo unificato 2026 (gratuito)',
            'keyword' => 'calcolo contributo unificato',
            'service' => 'Costi giudiziari',
            'intro' => 'Lo strumento calcola il contributo unificato civile in base a valore, tipo di procedimento e competenza. È utile per stimare le spese vive iniziali di una causa, un decreto ingiuntivo, un appello o un\'esecuzione.',
            'faq' => [
                ['Il contributo varia per valore?', 'Sì, nel processo civile ordinario dipende dallo scaglione di valore della causa.'],
                ['Appello e Cassazione costano di più?', 'Di regola sono previste maggiorazioni rispetto al primo grado.'],
                ['Sono previste esenzioni?', 'Sì, alcune materie o condizioni possono comportare esenzione o riduzione.'],
            ],
        ],
        'scadenze' => [
            'title' => 'Calcolo termini processuali 2026 – scadenze e sospensione feriale (gratuito)',
            'keyword' => 'calcolo termini processuali',
            'service' => 'Processo civile',
            'intro' => 'Il calcolatore dei termini processuali stima le scadenze del processo civile (costituzione del convenuto, memorie dell\'art. 171-ter, conclusionali e repliche, appello, ricorso per cassazione, opposizione a decreto ingiuntivo) e del riesame penale, con sospensione feriale e proroga dei festivi. È uno strumento operativo utile, ma ogni termine va verificato sugli atti e sulla normativa applicabile.',
            'faq' => [
                ['La sospensione feriale si applica sempre?', 'No, alcune materie e procedimenti sono esclusi.'],
                ['Cosa sono i giorni liberi?', 'Sono termini in cui non si computano né il giorno iniziale né quello finale.'],
                ['Posso usare il risultato in giudizio?', 'Va sempre verificato dal difensore prima di depositi o notifiche.'],
            ],
        ],
        'opposizione-decreto-ingiuntivo' => [
            'title' => 'Calcolo termini opposizione decreto ingiuntivo: 40 giorni dalla notifica (gratuito)',
            'keyword' => 'calcolo opposizione decreto ingiuntivo 40 giorni',
            'service' => 'Recupero crediti e opposizioni',
            'intro' => 'Ha ricevuto un decreto ingiuntivo? Il calcolatore gratuito individua la scadenza per l\'opposizione (art. 641 c.p.c.): 40 giorni dalla notifica, termini ridotti o aumentati, sospensione feriale. Il calcolatore stima la scadenza per proporre opposizione a decreto ingiuntivo partendo dalla data di notifica, con termine ordinario di quaranta giorni e opzioni per termini ridotti, aumentati o notifiche all\'estero. Include sospensione feriale e proroga al primo giorno non festivo quando applicabili.',
            'faq' => [
                ['Qual è il termine ordinario per opporsi?', 'Di regola il decreto ingiuntivo assegna quaranta giorni dalla notifica, salvo diversa indicazione del giudice.'],
                ['Il termine può essere diverso?', 'Sì, l\'art. 641 c.p.c. consente termini ridotti o aumentati e prevede regole specifiche per intimati residenti all\'estero.'],
                ['La sospensione feriale si applica sempre?', 'Va verificata in base alla materia e al rito: lo strumento consente di attivarla o disattivarla.'],
            ],
        ],
        'ricorso-tributario' => [
            'title' => 'Calcolo termini ricorso tributario: 60 giorni, adesione e agosto (gratuito)',
            'keyword' => 'calcolo termini ricorso tributario',
            'service' => 'Diritto tributario',
            'intro' => 'Ha ricevuto un avviso di accertamento o una cartella? Il calcolatore indica entro quando notificare il ricorso all\'ente che ha emesso l\'atto, da depositare poi alla Corte di Giustizia Tributaria: 60 giorni dalla notifica, con la sospensione di agosto, la proroga per sabati e festivi e la sospensione di 90 o 30 giorni se è stata presentata una domanda di accertamento con adesione ammissibile. Quando i dati non bastano per una data affidabile, lo dice.',
            'faq' => [
                ['Quanto tempo c\'è per contestare un avviso di accertamento o una cartella?', 'Di regola 60 giorni dalla notifica (art. 21 D.Lgs. 546/1992; dal 1° gennaio 2027 art. 67 D.Lgs. 175/2024). Per multe, contributi e altre somme che non sono imposte i termini sono diversi.'],
                ['La domanda di adesione allunga sempre il termine di 90 giorni?', 'No. Se l\'avviso è stato preceduto dallo schema di atto, la domanda va presentata entro 15 giorni dalla notifica e la sospensione è di 30 giorni. Chi ha già chiesto l\'adesione prima dell\'avviso non può chiederla di nuovo.'],
                ['Il ricorso blocca il pagamento?', 'No, non da solo. La sospensione dell\'atto va chiesta al giudice, che la concede se ne ricorrono le condizioni, oppure all\'ente.'],
            ],
        ],
        'tfr' => [
            'title' => 'Calcolo TFR 2026 – trattamento di fine rapporto con rivalutazione ISTAT (gratuito)',
            'keyword' => 'calcolo tfr',
            'service' => 'Diritto del lavoro',
            'intro' => 'Il calcolatore stima il trattamento di fine rapporto maturato anno per anno secondo l\'art. 2120 c.c.: quota annua pari alla retribuzione divisa per 13,5, detrazione del contributo dello 0,50%, rivalutazione al 31 dicembre con l\'1,5% più il 75% dell\'aumento dell\'indice ISTAT e imposta sostitutiva sulle rivalutazioni. Si può partire dalla data di assunzione o dal TFR accantonato indicato in busta paga.',
            'faq' => [
                ['TFR: come si calcola?', 'Per ogni anno si accantona una quota pari alla retribuzione annua divisa per 13,5, ridotta per le frazioni d\'anno: le frazioni di mese di almeno 15 giorni contano come mese intero. Al 31 dicembre il TFR accumulato fino all\'anno precedente si rivaluta con l\'1,5% fisso più il 75% dell\'aumento dell\'indice ISTAT dei prezzi (art. 2120 c.c.).'],
                ['Perché il TFR in busta paga è più basso della retribuzione divisa per 13,5?', 'Dalla quota annua il datore detrae il contributo dello 0,50% della retribuzione (art. 3 L. 297/1982); sulle rivalutazioni si paga un\'imposta sostitutiva del 17% (11% fino al 2014). Il contratto collettivo può inoltre escludere alcune voci dalla base di calcolo.'],
                ['Il TFR è tassato quando viene pagato?', 'Sì. Al pagamento il TFR, al netto delle rivalutazioni già tassate, è soggetto a tassazione separata; l\'amministrazione finanziaria riliquida poi l\'imposta in base all\'aliquota media dei cinque anni precedenti (artt. 17 e 19 TUIR).'],
            ],
        ],
        'pignoramento-stipendio-pensione' => [
            'title' => 'Calcolo pignoramento stipendio e pensione 2026 (gratuito)',
            'keyword' => 'calcolo pignoramento stipendio pensione quinto pignorabile',
            'service' => 'Esecuzioni e recupero crediti',
            'intro' => 'Lo strumento stima la quota mensile pignorabile su stipendio o pensione distinguendo crediti ordinari, riscossione esattoriale e crediti alimentari. Per le pensioni considera la soglia impignorabile prevista dall\'art. 545 c.p.c., pari al doppio dell\'assegno sociale con minimo di mille euro.',
            'faq' => [
                ['Quanto si può pignorare sullo stipendio?', 'Per crediti ordinari la quota tipica è un quinto del netto, salvi concorsi, alimenti e discipline speciali.'],
                ['La pensione ha una soglia protetta?', 'Sì, resta impignorabile l\'importo pari al doppio dell\'assegno sociale, con minimo di 1.000 euro mensili.'],
                ['I debiti fiscali seguono gli stessi limiti?', 'Per la riscossione esattoriale si applicano soglie speciali: un decimo, un settimo o un quinto in base all\'importo.'],
            ],
        ],
        'prescrizione-crediti' => [
            'title' => 'Calcolo prescrizione crediti 2026 (gratuito)',
            'keyword' => 'calcolo prescrizione crediti',
            'service' => 'Recupero crediti e contestazioni',
            'intro' => 'Il calcolatore stima la data di prescrizione di alcune categorie ricorrenti di credito, distinguendo termine ordinario decennale, prescrizioni quinquennali, triennali e biennali. Consente di indicare fino a tre atti interruttivi, esaminati in ordine di data, e di verificare se il termine risulta ancora pendente o già decorso: un atto compiuto dopo la scadenza non riapre il termine.',
            'faq' => [
                ['La prescrizione è sempre di dieci anni?', 'No, il termine ordinario decennale vale salvo prescrizioni brevi previste dalla legge.'],
                ['Una diffida interrompe la prescrizione?', 'Può interromperla se contiene una richiesta idonea e se ne provano ricezione e contenuto, purché arrivi prima che la prescrizione sia compiuta.'],
                ['Se il termine scade di sabato, si proroga?', 'No: per la prescrizione si proroga solo il termine che scade in giorno festivo (art. 2963 c.c.); il sabato non lo è. La proroga del sabato riguarda gli atti del processo civile.'],
                ['Il calcolatore decide se il credito è prescritto?', 'No, serve una verifica su titolo, decorrenza, atti interruttivi, riconoscimenti di debito e giudizi pendenti.'],
            ],
        ],
        'spese-straordinarie-figli' => [
            'title' => 'Calcolo riparto spese straordinarie figli 2026 (gratuito)',
            'keyword' => 'calcolo spese straordinarie figli separazione',
            'service' => 'Famiglia e separazioni',
            'intro' => 'Lo strumento ripartisce le spese straordinarie per i figli secondo la percentuale prevista da accordo, sentenza o decreto, calcolando quota di ciascun genitore, rimborso dovuto e promemoria documentale. È utile per spese mediche, scolastiche, sportive e altre voci non ordinarie.',
            'faq' => [
                ['La percentuale è sempre 50 e 50?', 'No, conta il provvedimento o l\'accordo: il calcolatore consente anche riparti 70/30, 100/0 o personalizzati.'],
                ['Serve autorizzazione preventiva?', 'Dipende dalla voce di spesa e dal provvedimento; molte spese non urgenti richiedono confronto preventivo.'],
                ['Posso chiedere il rimborso senza documenti?', 'Di regola occorrono ricevute, fatture, prova del pagamento e comunicazione all\'altro genitore.'],
            ],
        ],
        'aqp' => [
            'title' => 'Calcolo e verifica bolletta AQP 2026 (gratuito)',
            'keyword' => 'contestazione bolletta AQP',
            'service' => 'Utenze e consumatori',
            'intro' => 'Lo strumento aiuta a verificare importi anomali in bolletta AQP, consumi, perdite occulte e possibili profili di reclamo. Serve per preparare una prima contestazione documentata prima dell\'eventuale assistenza legale.',
            'faq' => [
                ['Quando conviene contestare la bolletta?', 'Quando vi sono consumi anomali, errori di lettura, conguagli non chiari o perdite occulte.'],
                ['Serve prima un reclamo?', 'Di regola è opportuno inviare un reclamo scritto al gestore.'],
                ['Il calcolatore decide la controversia?', 'No, aiuta a ordinare i dati e stimare le contestazioni.'],
            ],
        ],
        'timeline-marchio' => [
            'title' => 'Calcolo tempi deposito marchio UIBM ed EUIPO 2026 (gratuito)',
            'keyword' => 'tempi registrazione marchio',
            'service' => 'Marchi e proprietà intellettuale',
            'intro' => 'Il calcolatore ricostruisce una timeline indicativa per deposito, pubblicazione, opposizione e registrazione di un marchio UIBM o EUIPO. Aiuta imprese e professionisti a programmare il lancio del segno distintivo.',
            'faq' => [
                ['Il marchio è protetto subito?', 'La tutela piena dipende dalla procedura e dall\'esito della domanda, ferma la data di deposito.'],
                ['Quanto dura il periodo di opposizione?', 'Dipende dalla procedura nazionale o europea applicabile.'],
                ['Serve una ricerca di anteriorità?', 'Sì, è consigliabile prima del deposito per ridurre rischi di opposizione.'],
            ],
        ],
        'costi-marchio' => [
            'title' => 'Costi del marchio 2026: tasse UIBM, EUIPO e WIPO (gratuito)',
            'keyword' => 'costo registrazione marchio',
            'service' => 'Marchi e proprietà intellettuale',
            'intro' => 'Il calcolatore somma le tasse e i diritti degli uffici per deposito, rinnovo, opposizione, nullità e decadenza di un marchio italiano (UIBM), dell\'Unione europea (EUIPO) o internazionale (WIPO). Gli importi ufficiali sono stati verificati il 10 ottobre 2026; il compenso professionale si definisce con un preventivo personalizzato.',
            'faq' => [
                ['Quanto costano le tasse per un marchio italiano in una classe?', 'Per il deposito telematico: 101 euro di tassa e 48 euro di imposta di bollo, più 34 euro se l\'operazione è affidata a un professionista con lettera d\'incarico.'],
                ['Il calcolatore comprende il compenso dello Studio?', 'No: calcola le sole tasse degli uffici. Il compenso si definisce dopo l\'esame del segno, con un preventivo personalizzato.'],
                ['Perché per il marchio internazionale il totale è una simulazione?', 'Il calcolatore applica il regime standard; molti Paesi prevedono tasse individuali che lo sostituiscono e possono dare importi più alti o più bassi. L\'importo esatto si ottiene con il calcolatore ufficiale WIPO.'],
            ],
        ],
    ];
}

function lanotte_current_calcolatore_data() {
    if (!is_page()) return null;
    $post = get_post();
    if (!$post instanceof WP_Post) return null;

    $parent = $post->post_parent ? get_post($post->post_parent) : null;
    if (!$parent instanceof WP_Post || $parent->post_name !== 'calcolatori') return null;

    $data = lanotte_calcolatori_pages_data();
    return $data[$post->post_name] ?? null;
}

/**
 * Invito in fondo a ciascun calcolatore: domanda legata al problema e collegamento alla pagina della materia.
 * Prima (misura del 25/12/2026) 24 calcolatori su 28 non portavano a nessuna area e l'invito era uguale per tutti.
 * Voci: titolo, testo, percorso della pagina, testo del collegamento.
 */
function lanotte_calcolatore_invito($slug) {
    $fam  = ['/avvocato-separazione-divorzio/', 'Separazione, divorzio e mantenimento'];
    $succ = ['/avvocato-successioni-eredita/', 'Eredità e successioni'];
    $dan  = ['/aree/infortunistica-malasanita/', 'Infortunistica e responsabilità sanitaria'];
    $civ  = ['/aree/diritto-civile/', 'Diritto civile e recupero dei crediti'];
    $lav  = ['/aree/lavoro/', 'Diritto del lavoro'];
    $mar  = ['/aree/proprieta-intellettuale/', 'Marchi e proprietà intellettuale'];
    $ono  = ['/onorari/', 'Come si determinano gli onorari'];
    $voci = [
        'mantenimento-istat'       => ['L\'assegno non è stato aggiornato?', 'Controlliamo il provvedimento, la decorrenza della rivalutazione e gli arretrati ancora esigibili.', $fam],
        'mantenimento-orientativo' => ['Deve chiedere o modificare l\'assegno?', 'La stima non sostituisce la valutazione del giudice: esaminiamo redditi, tempi di permanenza ed esigenze dei figli.', $fam],
        'spese-straordinarie-figli'=> ['L\'altro genitore non rimborsa le spese?', 'Verifichiamo che cosa prevede il provvedimento, quali spese andavano concordate e con quali documenti chiederle.', $fam],
        'imposta-successione'      => ['Deve presentare una successione?', 'Controlliamo eredi, immobili, franchigie e termini prima della dichiarazione.', $succ],
        'quote-ereditarie'         => ['La quota ricevuta non corrisponde?', 'Esaminiamo testamento, donazioni e composizione dell\'eredità per capire se la legittima è stata rispettata.', $succ],
        'usufrutto-nuda-proprieta' => ['Sta per dividere o donare un immobile?', 'Verifichiamo gli effetti dell\'usufrutto sulla futura successione e sui diritti degli altri familiari.', $succ],
        'macropermanenti'          => ['Ha ricevuto un\'offerta di risarcimento?', 'La confrontiamo con la relazione medico-legale, le tabelle applicabili e le voci di danno documentate.', $dan],
        'micropermanenti'          => ['Ha ricevuto un\'offerta dall\'assicurazione?', 'La confrontiamo con i postumi accertati, i giorni di inabilità e le spese documentate.', $dan],
        'danni-preesistenti'       => ['C\'era già una menomazione?', 'Il calcolo del danno differenziale va fatto sulla relazione medico-legale: possiamo esaminarla con Lei.', $dan],
        'inail'                    => ['Ha avuto un infortunio sul lavoro?', 'Verifichiamo l\'indennizzo riconosciuto e se resta un danno da chiedere al datore di lavoro.', $dan],
        'istat-locazione'          => ['Il canone o l\'aumento sono contestati?', 'Controlliamo la clausola del contratto, la richiesta di aggiornamento e gli importi già versati.', $civ],
        'sfratti'                  => ['Deve avviare o affrontare uno sfratto?', 'Esaminiamo contratto, canoni non pagati e termini prima dell\'udienza.', $civ],
        'opposizione-decreto-ingiuntivo' => ['Ha ricevuto un decreto ingiuntivo?', 'Il termine decorre dalla notificazione: ci mandi il decreto con la prova della data di ricezione, così lo verifichiamo.', $civ],
        'prescrizione-crediti'     => ['Il credito potrebbe essere prescritto?', 'Controlliamo la decorrenza e gli atti che possono avere interrotto il termine.', $civ],
        'interessi-legali'         => ['Deve recuperare una somma?', 'Verifichiamo decorrenza, tasso applicabile e documenti prima della diffida o del ricorso.', $civ],
        'interessi-moratori'       => ['Un cliente non paga le fatture?', 'Verifichiamo se si applica il D.Lgs. 231/2002, da quando decorrono gli interessi e come agire per il recupero.', $civ],
        'svalutazione'             => ['Deve rivalutare un credito o un risarcimento?', 'Verifichiamo se la rivalutazione spetta, da quale data e con quali interessi.', $civ],
        'contributo-unificato'     => ['Sta valutando una causa?', 'Esaminiamo valore, rito e costi complessivi prima di iniziare.', $civ],
        'scadenze'                 => ['Ha un termine che sta per scadere?', 'Ci mandi l\'atto e la prova della data: il termine va controllato sul rito e sul singolo caso.', $civ],
        'stragiudiziale'           => ['Vuole evitare la causa?', 'Valutiamo se conviene una trattativa, la mediazione o la negoziazione assistita.', $civ],
        'aqp'                      => ['La bolletta non torna?', 'Controlliamo letture, periodi fatturati e, in condominio, il riparto tra le unità.', ['/aree/condominio/', 'Condominio']],
        'pignoramento-stipendio-pensione' => ['Ha subito un pignoramento?', 'Verifichiamo i limiti applicati, le altre trattenute e i termini per opporsi.', ['/aree/bancario/', 'Diritto bancario']],
        'tfr'                      => ['Il TFR non è stato pagato o non corrisponde?', 'Lo confrontiamo con buste paga, anticipazioni e quote versate alla previdenza complementare.', $lav],
        'ricorso-tributario'       => ['Ha ricevuto un atto del Fisco?', 'Il termine per il ricorso decorre dalla notificazione: esaminiamo l\'atto e la prova della data.', ['/aree/tributario/', 'Diritto tributario']],
        'timeline-marchio'         => ['Vuole depositare un marchio?', 'Prima del deposito esaminiamo il segno, le classi e i marchi anteriori.', $mar],
        'costi-marchio'            => ['Vuole un preventivo per il deposito?', 'Alle tasse ufficiali si aggiunge il compenso, indicato per iscritto dopo l\'esame del segno e delle classi.', $mar],
        'parcella-civile'          => ['Vuole conoscere il costo di una causa?', 'Il compenso si definisce sul caso concreto, con un preventivo scritto.', $ono],
        'parcella-penale'          => ['Vuole conoscere il costo della difesa?', 'Il compenso si definisce sul caso concreto, con un preventivo scritto.', $ono],
    ];
    return $voci[$slug] ?? ['Desidera verificare il risultato?', 'Può chiedere allo Studio di verificarlo: controlliamo documenti, decorrenze e regole applicabili prima che il risultato venga utilizzato.', null];
}

function lanotte_calcolatore_page_content($slug, array $data) {
    [$invito_titolo, $invito_testo, $materia] = lanotte_calcolatore_invito($slug);
    $successione = in_array($slug, LANOTTE_SUCC_CALCOLATORI, true);
    $contatti = $successione ? lanotte_succ_link('modulo') : add_query_arg(['argomento' => $slug], home_url('/contatti/'));
    $faq = '';
    foreach ($data['faq'] as $item) {
        $faq .= '<details><summary>' . esc_html($item[0]) . '</summary><p>' . esc_html($item[1]) . '</p></details>';
    }

    $whatsapp_url = $successione ? lanotte_succ_link('wa') : lanotte_calcolatore_whatsapp_url($data['title']);
    $modulo_testo = $successione ? 'Richieda un preventivo' : 'Richieda una verifica';

    // Prima del calcolatore solo ciò che serve per compilarlo; le avvertenze generali stanno subito dopo, così il primo campo è più in alto.
    $guidance = $slug === 'macropermanenti'
        ? '<p><strong>Che cosa serve:</strong> tipo e data dell\'evento, punti riconosciuti, età alla data del fatto e giorni di inabilità indicati nella relazione medico-legale. Le spese e la perdita di reddito sono facoltative.</p>'
        : '';
    $avvertenze = $slug === 'macropermanenti' ? ''
        : '<section class="lanotte-calc-avvertenze"><p>Controlli il risultato nell\'anteprima prima di scaricare o stampare il report: il calcolo è pensato per una prima valutazione. Quando incide su diritti, prescrizioni, termini processuali, risarcimenti o somme contestate, è opportuno farlo verificare da un avvocato.</p></section>';

    // Riquadro con il dato in vigore (ultimo indice FOI, tasso del semestre): lo shortcode si calcola a ogni richiesta,
    // quindi resta aggiornato anche se la pagina viene rigenerata solo al cambio di versione (inc/calcolatori-dati-vivi.php).
    $dato_vivo = (function_exists('lanotte_calcolatori_seo_vivo') && !empty(lanotte_calcolatori_seo_vivo()[$slug]['riquadro']))
        ? '[lanotte_dato_vivo slug="' . esc_attr($slug) . '"]' : '';

    return '<section class="lanotte-calc-seo-intro"><p>' . esc_html($data['intro']) . '</p>' . $dato_vivo . $guidance . '</section>'
        . '[lanotte_calcolatore slug="' . esc_attr($slug) . '"]'
        . $avvertenze
        . '<section class="lanotte-calc-conversion" data-calc-slug="' . esc_attr($slug) . '">'
        . '<div><p class="lanotte-calc-conversion-kicker">Verifica professionale</p><h2>' . esc_html($invito_titolo) . '</h2>'
        . '<p>' . esc_html($invito_testo) . '</p>'
        . ($successione ? '<p>Deve ancora presentare la dichiarazione di successione? Lo Studio può assisterLa nella preparazione e nell’invio della pratica.</p>'
            . (lanotte_succ_pagina_attiva() ? '<p class="lanotte-calc-materia"><a data-lanotte-event="calc_service" href="' . esc_url(lanotte_succ_link('pagina')) . '">Dichiarazione di successione: documenti e preventivo</a></p>' : '') : '')
        . ($materia ? '<p class="lanotte-calc-materia"><a href="' . esc_url(home_url($materia[0])) . '">' . esc_html($materia[1]) . '</a></p>' : '') . '</div>'
        . '<div class="lanotte-calc-conversion-actions">'
        . '<a class="btn btn-primary" data-lanotte-event="calc_phone" href="' . esc_url('tel:' . lanotte_phone(true)) . '">Chiami lo Studio</a>'
        . '<a class="btn btn-ghost" data-lanotte-event="calc_whatsapp" href="' . esc_url($whatsapp_url) . '" target="_blank" rel="noopener">Scriva su WhatsApp</a>'
        . '<a class="btn btn-ghost" data-lanotte-event="' . ($successione ? 'preventivo_successione' : 'calc_contact') . '" href="' . esc_url($contatti) . '">' . esc_html($modulo_testo) . '</a>'
        . '</div></section>'
        // Guida del calcolatore (content/guide-calcolatori/<slug>.html): senza file lo shortcode non stampa nulla.
        . '[lanotte_guida_calcolatore slug="' . esc_attr($slug) . '"]'
        . '<section class="lanotte-calc-seo-faq"><h2>Domande frequenti</h2>' . $faq . '<p><em>Strumento indicativo: non sostituisce la consulenza legale e va verificato sul caso concreto.</em></p><p><a class="btn btn-primary" data-lanotte-event="' . ($successione ? 'preventivo_successione' : 'calc_contact') . '" href="' . esc_url($contatti) . '">' . esc_html($successione ? 'Richieda un preventivo per la successione' : 'Richieda una verifica dello Studio') . '</a></p></section>';
}

add_action('template_redirect', function() {
    $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    $legacy_paths = [
        '/calcolatori/rivalutazione-istat-assegno-mantenimento',
        '/calcolatori/adeguamento-istat-mantenimento',
    ];

    if (!in_array(untrailingslashit((string) $path), $legacy_paths, true)) return;

    wp_safe_redirect(lanotte_calcolatore_url('mantenimento-istat'), 301);
    exit;
}, 1);

add_action('init', function() {
    if (get_option('lanotte_calcolatori_pages_version') === LANOTTE_THEME_VERSION) return;
    if (!function_exists('wp_insert_post')) return;

    $parent = get_page_by_path('calcolatori');
    if (!$parent) return;

    // La versione si registra solo se ogni pagina risulta creata o aggiornata: un errore transitorio non deve lasciare
    // collegamenti a una pagina inesistente senza nuovi tentativi (rilievi Codex 13/10). Dopo 3 tentativi falliti si
    // aspettano 6 ore e poi si riprova; finché il problema resta, gli amministratori vedono un avviso nel pannello.
    $stato = get_option('lanotte_calcolatori_pages_tentativi', []);
    if (!is_array($stato)) $stato = [];
    $mio = isset($stato[LANOTTE_THEME_VERSION]) && is_array($stato[LANOTTE_THEME_VERSION]) ? $stato[LANOTTE_THEME_VERSION] : ['n' => 0, 'ultimo' => 0, 'falliti' => []];
    $adesso = (int) current_time('timestamp', true);
    if ($mio['n'] >= 3 && $adesso - (int) $mio['ultimo'] < 6 * HOUR_IN_SECONDS) return;
    $falliti = [];

    foreach (lanotte_calcolatori_pages_data() as $slug => $data) {
        if (!isset(lanotte_calcolatori_map()[$slug])) continue;

        $page = get_page_by_path('calcolatori/' . $slug, OBJECT, 'page');
        $postarr = [
            'post_title'   => $data['title'],
            'post_name'    => $slug,
            'post_parent'  => (int) $parent->ID,
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_content' => lanotte_calcolatore_page_content($slug, $data),
        ];

        if ($page) {
            $postarr['ID'] = (int) $page->ID;
            $post_id = wp_update_post($postarr, true);
        } else {
            $post_id = wp_insert_post($postarr, true);
        }

        $salvata = $post_id && !is_wp_error($post_id) ? get_post((int) $post_id) : null;
        if (!$salvata || $salvata->post_status !== 'publish' || $salvata->post_name !== $slug || $salvata->post_title !== $data['title']) {
            $falliti[] = $slug;
            continue;
        }
        update_post_meta($post_id, '_aioseo_title', $data['title'] . ' | Studio Legale LANOTTE');
        update_post_meta($post_id, '_aioseo_description', wp_trim_words($data['intro'], 28, '...'));
    }

    if ($falliti) {
        $mio = ['n' => $mio['n'] + 1, 'ultimo' => $adesso, 'falliti' => $falliti];
        $stato[LANOTTE_THEME_VERSION] = $mio;
        update_option('lanotte_calcolatori_pages_tentativi', $stato, false);
        error_log('lanotte_calcolatori: pagine non create o non aggiornate (' . implode(', ', $falliti) . '), tentativo '
            . $mio['n'] . ' per la versione ' . LANOTTE_THEME_VERSION . ($mio['n'] >= 3 ? ': nuovo tentativo fra 6 ore' : ''));
        return;
    }
    unset($stato[LANOTTE_THEME_VERSION]);
    update_option('lanotte_calcolatori_pages_tentativi', $stato, false);
    update_option('lanotte_calcolatori_pages_version', LANOTTE_THEME_VERSION, false);
}, 30);

add_action('admin_notices', function() {
    if (!current_user_can('manage_options')) return;
    $stato = get_option('lanotte_calcolatori_pages_tentativi', []);
    $mio = is_array($stato) && isset($stato[LANOTTE_THEME_VERSION]) && is_array($stato[LANOTTE_THEME_VERSION]) ? $stato[LANOTTE_THEME_VERSION] : null;
    if (!$mio || empty($mio['falliti'])) return;
    echo '<div class="notice notice-error"><p><strong>Calcolatori:</strong> pagine non create o non aggiornate per la versione '
        . esc_html(LANOTTE_THEME_VERSION) . ': ' . esc_html(implode(', ', $mio['falliti'])) . '. Tentativi: ' . (int) $mio['n']
        . ($mio['n'] >= 3 ? ' (nuovo tentativo automatico ogni 6 ore)' : '') . '.</p></div>';
});

function lanotte_area_calcolatori_links($slug) {
    $groups = [
        'diritto-civile' => [
            'interessi-legali' => 'Calcolo interessi legali',
            'interessi-moratori' => 'Calcolo interessi di mora',
            'svalutazione' => 'Rivalutazione monetaria ISTAT',
            'contributo-unificato' => 'Contributo unificato',
            'prescrizione-crediti' => 'Prescrizione crediti',
            'opposizione-decreto-ingiuntivo' => 'Opposizione decreto ingiuntivo',
        ],
        'impresa' => [
            'interessi-moratori' => 'Interessi moratori B2B',
            'interessi-legali' => 'Interessi legali',
            'svalutazione' => 'Rivalutazione monetaria',
            'prescrizione-crediti' => 'Prescrizione crediti',
            'opposizione-decreto-ingiuntivo' => 'Opposizione decreto ingiuntivo',
        ],
        'famiglia-successioni' => [
            'imposta-successione' => 'Imposta di successione',
            'quote-ereditarie' => 'Quote ereditarie e legittima',
            'usufrutto-nuda-proprieta' => 'Usufrutto e nuda proprietà',
            'mantenimento-orientativo' => 'Stima orientativa mantenimento figli',
            'mantenimento-istat' => 'Rivalutazione ISTAT mantenimento',
            'spese-straordinarie-figli' => 'Spese straordinarie figli',
            'stragiudiziale' => 'Mediazione e negoziazione assistita',
            'scadenze' => 'Termini processuali',
        ],
        'infortunistica-malasanita' => [
            'inail' => 'Indennizzo INAIL',
            'micropermanenti' => 'Lesioni micropermanenti',
            'macropermanenti' => 'Danno biologico Tabelle Milano e TUN',
            'danni-preesistenti' => 'Danni preesistenti e concorrenti',
        ],
        'condominio' => [
            'stragiudiziale' => 'Mediazione civile',
            'interessi-legali' => 'Interessi legali',
            'contributo-unificato' => 'Contributo unificato',
        ],
        'bancario' => [
            'interessi-legali' => 'Interessi legali',
            'interessi-moratori' => 'Interessi di mora',
            'svalutazione' => 'Rivalutazione monetaria',
            'pignoramento-stipendio-pensione' => 'Pignoramento stipendio e pensione',
            'prescrizione-crediti' => 'Prescrizione crediti',
        ],
        'lavoro' => [
            'tfr' => 'Calcolo del TFR',
            'pignoramento-stipendio-pensione' => 'Pignoramento stipendio',
            'prescrizione-crediti' => 'Prescrizione crediti',
        ],
        'previdenza' => [
            'pignoramento-stipendio-pensione' => 'Pignoramento pensione',
        ],
        'tributario' => [
            'ricorso-tributario' => 'Termini del ricorso tributario',
            'pignoramento-stipendio-pensione' => 'Pignoramento stipendio e pensione',
            'imposta-successione' => 'Imposta di successione',
        ],
        'proprieta-intellettuale' => [
            'costi-marchio' => 'Costi ufficiali del marchio',
            'timeline-marchio' => 'Timeline deposito marchio',
            'scadenze' => 'Scadenze processuali',
        ],
    ];

    return $groups[$slug] ?? [];
}

add_filter('the_content', function($content) {
    if (!is_singular('area') || !in_the_loop() || !is_main_query()) return $content;

    $post = get_post();
    if (!$post instanceof WP_Post) return $content;

    $links = lanotte_area_calcolatori_links($post->post_name);
    if (!$links) return $content;

    $html = '<section class="lanotte-area-tools"><h2>Strumenti utili collegati</h2><p>Calcolatori gratuiti per una prima verifica orientativa del caso.</p><div class="lanotte-area-tools-grid">';
    foreach ($links as $slug => $label) {
        $html .= '<a href="' . esc_url(lanotte_calcolatore_url($slug)) . '">' . esc_html($label) . '</a>';
    }
    $html .= '</div></section>';

    return $content . $html;
}, 18);

function lanotte_successione_calcolatore_cta() {
    return '<aside class="lanotte-successione-calc-cta" aria-label="Calcolatore imposta di successione">'
        . '<div><p class="lanotte-successione-calc-kicker">Strumento gratuito</p>'
        . '<h2>Calcolo delle imposte di successione</h2>'
        . '<p>Simulazione con attivo, passività, quota, parentela, franchigie, immobili e agevolazione prima casa. Il risultato è esclusivamente informativo e richiede una verifica professionale.</p></div>'
        . '<div class="lanotte-successione-calc-actions"><a class="btn btn-primary" href="' . esc_url(lanotte_calcolatore_url('imposta-successione')) . '">Calcoli l’imposta</a>'
        . '<a class="btn btn-ghost" href="' . esc_url(lanotte_calcolatore_url('quote-ereditarie')) . '">Calcoli le quote ereditarie</a></div>'
        . '</aside>';
}

function lanotte_post_is_about_succession() {
    if (!is_singular('post')) return false;

    $post = get_post();
    if (!$post instanceof WP_Post) return false;
    $terms = wp_get_post_categories($post->ID, ['fields' => 'all']);
    $category_text = implode(' ', array_map(function($term) {
        return $term->name . ' ' . $term->slug;
    }, $terms));
    $haystack = remove_accents($post->post_title . ' ' . $post->post_name . ' ' . $category_text);

    // «legittima difesa» non riguarda le successioni (il caso ROGGERO mostrava il riquadro per errore).
    return (bool) preg_match('/succession|eredita|ereditari|testament|legittimari|legittima(?![\s-]+difesa)|donazion|coerede/i', $haystack);
}

add_filter('the_content', function($content) {
    if (!in_the_loop() || !is_main_query()) return $content;
    if (is_page('avvocato-successioni-eredita') || lanotte_post_is_about_succession()) {
        return $content . (is_singular('post') ? lanotte_succ_invito_articoli() : '') . lanotte_successione_calcolatore_cta();
    }
    return $content;
}, 19);

add_action('template_redirect', function() {
    $request = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '';
    $path = $request ? wp_parse_url($request, PHP_URL_PATH) : '';
    if (!$path || strpos($path, '/calcolatori/') === false || substr($path, -5) !== '.html') return;

    $slug = sanitize_title(basename($path, '.html'));
    if (isset(lanotte_calcolatori_map()[$slug])) {
        wp_safe_redirect(lanotte_calcolatore_url($slug), 301);
        exit;
    }
}, 1);

add_action('init', function() {
    $key = 'lanotte_calcolatori_rewrite_version';
    if (get_option($key) === LANOTTE_THEME_VERSION) return;
    flush_rewrite_rules(false);
    update_option($key, LANOTTE_THEME_VERSION, false);
}, 20);

add_filter('robots_txt', function($output, $public) {
    $sitemap = 'Sitemap: ' . home_url('/lanotte-calcolatori.xml');
    if (strpos($output, $sitemap) === false) {
        $output = rtrim($output) . "\n" . $sitemap . "\n";
    }
    return $output;
}, 10, 2);
