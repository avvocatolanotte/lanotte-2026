<?php
/**
 * Servizio «Dichiarazione di successione» (incarico dell'Avvocato, 26/12/2026).
 *
 *  - crea una sola volta la pagina /dichiarazione-di-successione/ da content/pagine/; poi il testo si modifica dal pannello;
 *  - prima schermata e due percorsi nella pagina /avvocato-successioni-eredita/, composti in uscita: il contenuto salvato
 *    non cambia e, se l'Avvocato ne riscrive l'intestazione dal pannello, vale la sua;
 *  - collegamenti comuni (telefono, WhatsApp con messaggio, modulo con argomento) e dati strutturati.
 */

if (!defined('ABSPATH')) exit;

const LANOTTE_SUCC_SLUG = 'dichiarazione-di-successione';
const LANOTTE_SUCC_ARGOMENTO = 'dichiarazione-successione';
const LANOTTE_SUCC_CALCOLATORI = ['imposta-successione', 'quote-ereditarie', 'usufrutto-nuda-proprieta'];

function lanotte_succ_link($quale) {
    switch ($quale) {
        case 'tel':
            return 'tel:' . lanotte_phone(true);
        case 'wa':
            $base = lanotte_whatsapp_url();
            return $base . (strpos($base, '?') === false ? '?' : '&') . 'text='
                . rawurlencode('Buongiorno, vorrei un preventivo per la dichiarazione di successione. Quali documenti devo preparare?');
        case 'modulo':
            return add_query_arg('argomento', LANOTTE_SUCC_ARGOMENTO, home_url('/contatti/'));
    }
    return home_url('/' . LANOTTE_SUCC_SLUG . '/');
}

/** La pagina del servizio, quella creata dal tema, è pubblicata? Nessun collegamento verso una pagina che non c'è. */
function lanotte_succ_pagina_attiva() {
    static $si = null;
    if ($si === null) {
        $p = get_page_by_path(LANOTTE_SUCC_SLUG);
        $si = $p instanceof WP_Post && $p->post_status === 'publish'
            && get_post_meta($p->ID, '_lanotte_editoriale', true) === 'lanotte_pagina_dich_succ_v1';
    }
    return $si;
}

function lanotte_succ_contenuto_pagina($nome = LANOTTE_SUCC_SLUG) {
    $file = LANOTTE_THEME_DIR . '/content/pagine/' . $nome . '.html';
    $testo = is_readable($file) ? (string) file_get_contents($file) : '';
    if (trim($testo) === '') return '';
    $foto = @getimagesize(LANOTTE_THEME_DIR . '/assets/img/studio/sala-riunioni.jpg') ?: [900, 600];
    return strtr($testo, [
        '{{TEL}}'    => esc_url(lanotte_succ_link('tel')),
        '{{WA}}'     => esc_url(lanotte_succ_link('wa')),
        '{{MODULO}}' => esc_url(lanotte_succ_link('modulo')),
        '{{NUMERO}}' => esc_html(trim(str_replace('+39', '', lanotte_phone()))),
        '{{PDF}}'    => esc_url(LANOTTE_THEME_URI . '/assets/pdf/checklist-dichiarazione-successione.pdf'),
        '{{TEMA}}'   => esc_url(LANOTTE_THEME_URI),
        '{{PAGINA}}' => esc_url(lanotte_succ_link('pagina')),
        '{{CASA}}'   => esc_url(untrailingslashit(home_url('/'))),
        '{{FOTO_L}}' => (string) (int) $foto[0],
        '{{FOTO_A}}' => (string) (int) $foto[1],
    ]);
}

add_action('init', function() {
    if (get_option('lanotte_pagina_dich_succ_v1') === 'done') return;
    if (!function_exists('lanotte_editorial_once') || !function_exists('wp_insert_post')) return;

    lanotte_editorial_once('lanotte_pagina_dich_succ_v1', function() {
        // Una pagina, un articolo o un allegato con questo indirizzo, in qualunque stato (anche nel cestino), non si tocca.
        global $wpdb;
        $gia = $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_name IN (%s, %s)
             AND (post_type IN ('attachment', 'post') OR (post_type = 'page' AND post_parent = 0)) LIMIT 1",
            LANOTTE_SUCC_SLUG, LANOTTE_SUCC_SLUG . '__trashed'
        ));
        if ($wpdb->last_error !== '') return;
        if ($gia) {
            error_log('lanotte_dichiarazione_successione: indirizzo già usato dal contenuto ' . (int) $gia . ', pagina non creata.');
            update_option('lanotte_pagina_dich_succ_v1', 'done', false);
            return;
        }
        $testo = lanotte_succ_contenuto_pagina();
        if ($testo === '') {
            error_log('lanotte_dichiarazione_successione: contenuto della pagina assente, non la creo.');
            return;
        }
        // Testo del tema, non di un visitatore: senza filtri kses, che toglierebbero <picture> e <source>.
        $kses = has_filter('content_save_pre', 'wp_filter_post_kses') !== false;
        if ($kses) kses_remove_filters();
        $id = wp_insert_post(wp_slash([
            'post_title'     => 'Dichiarazione di successione a Barletta e in tutta Italia',
            'post_name'      => LANOTTE_SUCC_SLUG,
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_author'    => 1,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'post_content'   => $testo,
            'post_excerpt'   => 'In tutta Italia e per successioni internazionali: preparazione, invio telematico, volture, documenti, imposte e preventivo scritto.',
            'meta_input'     => ['_lanotte_editoriale' => 'lanotte_pagina_dich_succ_v1'],
        ]), true);
        if ($kses) kses_init_filters();
        if (is_wp_error($id) || !$id) {
            error_log('lanotte_dichiarazione_successione: pagina non creata' . (is_wp_error($id) ? ' (' . $id->get_error_message() . ')' : ''));
            return;
        }
        $salvata = get_post($id);
        if (!$salvata || $salvata->post_status !== 'publish' || $salvata->post_name !== LANOTTE_SUCC_SLUG || trim($salvata->post_content) !== trim($testo)) {
            error_log('lanotte_dichiarazione_successione: pagina ' . (int) $id . ' salvata in modo diverso dall’atteso, da controllare.');
        }
        update_option('lanotte_pagina_dich_succ_v1', 'done', false);
    });
}, 25); // prima delle pagine dei calcolatori (30), che la collegano

/** Prima schermata della pagina Successioni e due percorsi: sostituiscono l'intestazione salvata solo se è quella nota. */
function lanotte_succ_intestazione() {
    $servizio = lanotte_succ_pagina_attiva();
    $dove = $servizio ? '#dichiarazione' : lanotte_succ_link('modulo');
    return '<section class="succ-hero succ-hero-serv"><div class="succ-wrap succ-hero-in">'
        . '<h1>Successioni ed eredità: assistenza legale a Barletta, Andria, Trani e in tutta Italia</h1>'
        . '<h2 class="succ-domanda">Deve presentare la dichiarazione di successione?</h2>'
        . '<p>Lo Studio Legale LANOTTE &amp; Partners la prepara, la invia all’Agenzia delle Entrate e segue le volture catastali quando ci sono immobili. Assiste gli eredi di Barletta, Andria e Trani, in tutta Italia e nelle successioni internazionali.</p>'
        . '<div class="succ-cta"><a class="succ-btn succ-btn-gold" href="' . esc_url(lanotte_succ_link('tel')) . '" data-lanotte-event="successione_telefono">Chiami lo Studio</a>'
        . '<a class="succ-btn succ-btn-ghost" href="' . esc_url(lanotte_succ_link('wa')) . '" target="_blank" rel="noopener" data-lanotte-event="successione_whatsapp">Chieda un preventivo su WhatsApp</a>'
        . '<a class="succ-btn succ-btn-ghost" href="' . esc_url(lanotte_succ_link('modulo')) . '" data-lanotte-event="preventivo_successione">Preventivo dal modulo</a></div>'
        . '<p class="dsu-mini">Riceviamo su appuntamento a Barletta e in videochiamata.</p>'
        . '</div></section>'
        . '<section class="succ-percorsi" aria-label="Di che cosa ha bisogno?"><div class="succ-wrap">'
        . '<div class="succ-percorso"><h2>Devo presentare una dichiarazione di successione</h2>'
        . '<p>Documenti, procedura, imposte e volture catastali.</p>'
        . '<a href="' . esc_url($dove) . '">Documenti e procedura</a></div>'
        . '<div class="succ-percorso"><h2>Ho un problema con gli altri eredi</h2>'
        . '<p>Testamento contestato, quota di legittima, divisione dei beni, debiti, conti svuotati.</p>'
        . '<a href="#tutela-eredi">Come tuteliamo i Suoi diritti</a></div>'
        . '</div></section>';
}

/** Sezione sulla dichiarazione nella pagina Successioni: solo se la guida completa, a cui rimanda, è pubblicata. */
function lanotte_succ_sezione() {
    // Su una riga sola: wpautop trasformerebbe gli a capo in <br> e paragrafi vuoti.
    return lanotte_succ_pagina_attiva() ? preg_replace('~>\s*\n\s*<~', '><', trim(lanotte_succ_contenuto_pagina('successioni-dichiarazione'))) : '';
}

/** In .succ-cta il telefono viene prima di WhatsApp ed è il pulsante pieno (regola del sito: telefono, WhatsApp, modulo). */
function lanotte_succ_telefono_primo($html) {
    $esito = preg_replace_callback(
        '~(<div class="succ-cta"[^>]*>)\s*<a\b[^>]*href="([^"]*wa\.me[^"]*)"[^>]*>([^<]*)</a>\s*<a\b[^>]*href="(tel:[^"]*)"[^>]*>([^<]*)</a>\s*(</div>)~u',
        function ($m) {
            return $m[1] . '<a class="succ-btn succ-btn-gold" href="' . $m[4] . '">' . $m[5] . '</a>'
                . '<a class="succ-btn succ-btn-ghost" href="' . $m[2] . '" target="_blank" rel="noopener">' . $m[3] . '</a>' . $m[6];
        },
        $html
    );
    return is_string($esito) ? $esito : $html;
}

/** L'intestazione salvata è quella nota? Se titolo o paragrafi sono stati riscritti dal pannello, vale il testo dell'Avvocato. */
function lanotte_succ_intestazione_nota($html) {
    $t = preg_replace('~\s+~u', ' ', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8'));
    foreach (['Successioni ed eredità: assistenza legale in tutta Italia',
        'Una successione non è solo un adempimento burocratico: è il momento in cui si decide il futuro di un patrimonio',
        'dalla dichiarazione e le volture fino alla divisione dei beni e alla risoluzione delle controversie tra eredi.',
        'divisioni, quote lese, liti tra eredi.'] as $frase) {
        if (strpos($t, $frase) === false) return false;
    }
    return true;
}

add_filter('the_content', function($content) {
    $post = get_post();
    if (!$post || $post->post_type !== 'page') return $content;
    if (!in_array($post->post_name, ['avvocato-successioni-eredita', 'avvocato-separazione-divorzio'], true)) return $content;

    $content = lanotte_succ_telefono_primo($content);
    if ($post->post_name !== 'avvocato-successioni-eredita') return $content;

    if (preg_match('~^\s*<section[^>]*\bsucc-hero\b.*?</section>~s', $content, $m)
        && lanotte_succ_intestazione_nota($m[0])) {
        $content = lanotte_succ_intestazione() . substr($content, strlen($m[0]));
        // Il secondo percorso porta alla prima sezione del testo, che elenca divisione, legittima e contenzioso.
        $content = preg_replace('~<h2>(\s*Di cosa ci occupiamo)~', '<h2 id="tutela-eredi">$1', $content, 1) ?? $content;
        $content = strtr($content, [
            '<span class="succ-tag">Competenza distintiva</span>' => '<span class="succ-tag">Italia ed estero</span>',
            'in autoliquidazione (D.Lgs. 139/2024).' => 'in autoliquidazione (D.Lgs. 139/2024). Dal 1° gennaio 2027 le regole sono raccolte nel testo unico approvato con il D.Lgs. 123/2025: aliquote e franchigie restano quelle della tabella.',
        ]);
        // La sezione sulla dichiarazione (28/12/2026) sta subito dopo i due percorsi e prende il posto del vecchio paragrafo,
        // che dava la voltura per sempre automatica.
        $sezione = lanotte_succ_sezione();
        if ($sezione !== '') {
            $content = preg_replace('~<section>\s*<h2>\s*La dichiarazione di successione e le volture\s*</h2>.*?</section>~s', '', $content, 1) ?? $content;
            $content = lanotte_succ_intestazione() . $sezione . substr($content, strlen(lanotte_succ_intestazione()));
        }
    }
    return $content;
}, 4);

/** Dati strutturati della pagina del servizio e della pagina Successioni: Service e FAQPage dalle domande visibili. */
add_action('wp_head', function() {
    $principale = is_page('avvocato-successioni-eredita');
    if (!($principale || is_page(LANOTTE_SUCC_SLUG)) || !lanotte_succ_pagina_attiva()) return;
    $testo = (string) get_post_field('post_content', get_queried_object_id());
    if ($principale) {
        // Le domande sono in pagina solo se l'intestazione salvata è quella nota (vedi il filtro qui sopra).
        if (!preg_match('~^\s*<section[^>]*\bsucc-hero\b.*?</section>~s', $testo, $m) || !lanotte_succ_intestazione_nota($m[0])) return;
        $testo = lanotte_succ_sezione();
    }
    $dati = [[
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        '@id'         => lanotte_succ_link('pagina') . '#servizio',
        'name'        => 'Dichiarazione di successione e volture catastali',
        'serviceType' => 'Assistenza per la dichiarazione di successione',
        'description' => 'Preparazione e invio telematico della dichiarazione di successione all’Agenzia delle Entrate e relative volture catastali, in tutta Italia e per successioni internazionali.',
        'url'         => lanotte_succ_link('pagina'),
        'provider'    => ['@id' => home_url('/') . '#legalservice'],
        'areaServed'  => array_merge(
            array_map(function ($c) { return ['@type' => 'City', 'name' => $c]; }, ['Barletta', 'Andria', 'Trani']),
            [['@type' => 'AdministrativeArea', 'name' => 'Provincia di Barletta-Andria-Trani'], ['@type' => 'Country', 'name' => 'Italia']]
        ),
    ]];
    $faq = [];
    foreach (lanotte_faq_dal_contenuto($testo) as $f) {
        $faq[] = ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
    }
    if ($faq) $dati[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq];
    foreach ($dati as $d) {
        echo '<script type="application/ld+json">' . wp_json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 6);

/** Testo del WhatsApp della barra in basso: sulle pagine di successione nomina già la richiesta. */
function lanotte_succ_contesto() {
    if (is_page([LANOTTE_SUCC_SLUG, 'avvocato-successioni-eredita'])) return true;
    $p = get_post();
    if (is_page() && $p instanceof WP_Post && in_array($p->post_name, LANOTTE_SUCC_CALCOLATORI, true)) return true;
    return function_exists('lanotte_post_is_about_succession') && lanotte_post_is_about_succession();
}

/** Invito al servizio in fondo agli articoli su successioni ed eredità (stessi articoli del riquadro dei calcolatori). */
function lanotte_succ_invito_articoli() {
    if (!lanotte_succ_pagina_attiva()) return '';
    return '<aside class="lanotte-successione-calc-cta" aria-label="Dichiarazione di successione">'
        . '<div><h2>Deve presentare la dichiarazione di successione?</h2>'
        . '<p>Lo Studio può assisterLa in tutta Italia, anche per successioni internazionali: preparazione, invio telematico e volture catastali.</p></div>'
        . '<div class="lanotte-successione-calc-actions"><a class="btn btn-primary" href="' . esc_url(lanotte_succ_link('pagina')) . '">Documenti e preventivo</a></div></aside>';
}
