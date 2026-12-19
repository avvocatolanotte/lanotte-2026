<?php
/**
 * Aree di competenza più richieste: termini da non lasciar passare, documenti per il primo
 * colloquio, articoli collegati. Il testo dell'area (nel database) non viene toccato.
 *
 * Norme rilette il 19/12/2026: art. 6 L. 604/1966 (con C. cost. 111/2025), art. 7 L. 300/1970,
 * artt. 1137, 2947 e 2948 c.c., art. 5 D.Lgs. 28/2010, art. 8 L. 24/2017, art. 145 D.Lgs. 209/2005;
 * Cass. civ., sez. lav., ord. 13/3/2024 n. 6773.
 */

if (!defined('ABSPATH')) exit;

function lanotte_area_primo_colloquio($slug) {
    $aree = [
        'lavoro' => [
            'termini' => [
                'Licenziamento' => 'va impugnato per iscritto entro 60 giorni da quando si riceve la comunicazione; entro 180 giorni dall’invio dell’impugnazione scritta (non dalla scadenza dei 60) occorre depositare il ricorso o comunicare al datore la richiesta di conciliazione o arbitrato (art. 6 L. 604/1966).',
                'Contestazione disciplinare' => 'le sanzioni più gravi del rimprovero verbale non possono essere applicate prima di 5 giorni dalla contestazione scritta: è il tempo per preparare le difese (art. 7 L. 300/1970). I contratti collettivi possono prevedere termini diversi.',
                'Differenze retributive e TFR' => 'si prescrivono in 5 anni (art. 2948 c.c.); nel lavoro privato, per i crediti non ancora prescritti al 18 luglio 2012, il termine decorre dalla fine del rapporto (Cass. civ., sez. lav., ord. 13 marzo 2024, n. 6773).',
            ],
            'documenti' => ['lettera di assunzione, contratto e successive modifiche', 'buste paga e certificazioni uniche', 'lettera di licenziamento o contestazione, con la prova della data di ricezione', 'orari, turni, messaggi ed email utili a ricostruire le mansioni svolte'],
            'articoli' => ['false-partite-iva-presunzione-lavoro-subordinato' => 'False partite IVA e lavoro subordinato'],
        ],
        'condominio' => [
            'termini' => [
                'Delibera da contestare' => 'se è annullabile, 30 giorni: dalla deliberazione per chi era presente ed è dissenziente o astenuto, dalla comunicazione del verbale per chi era assente (art. 1137 c.c.). Per le delibere nulle questo termine non vale; la distinzione va verificata sul verbale.',
                'Mediazione' => 'nelle liti condominiali il tentativo va di regola esperito prima della causa (art. 5 D.Lgs. 28/2010): conviene muoversi nei primi giorni, non alla scadenza.',
                'Pagamenti' => 'l’impugnazione non sospende da sola la delibera: serve un provvedimento del giudice (art. 1137 c.c.).',
            ],
            'documenti' => ['convocazione e verbale dell’assemblea, con la prova della data di ricezione', 'regolamento di condominio e tabelle millesimali', 'rendiconto, riparto delle spese e solleciti ricevuti', 'preventivi e contratti, se si tratta di lavori'],
            'articoli' => ['impugnare-delibera-condominiale-termini-mediazione-nullita' => 'Come si impugna una delibera condominiale', 'lavori-straordinari-in-condominio-obbligatorio-costituire-il-fondo-speciale' => 'Lavori straordinari e fondo speciale', 'bolletta-elettrica-condominiale-ripartizione-spese' => 'Bolletta elettrica condominiale e riparto'],
        ],
        'infortunistica-malasanita' => [
            'termini' => [
                'Incidente stradale' => 'il diritto si prescrive in 2 anni, salvo il termine più lungo del reato (art. 2947 c.c.). La causa si può iniziare solo dopo 60 giorni dalla richiesta di risarcimento all’assicurazione, 90 se vi sono lesioni; la richiesta deve avere i contenuti previsti dalla legge, la sola denuncia del sinistro può non bastare (artt. 145 e 148 D.Lgs. 209/2005).',
                'Responsabilità sanitaria' => 'prima della causa occorre una consulenza tecnica preventiva davanti al giudice oppure la mediazione (art. 8 L. 24/2017).',
            ],
            'documenti' => ['constatazione amichevole o verbale delle autorità intervenute', 'referti del pronto soccorso, cartella clinica, certificati ed esami', 'fotografie, nomi e recapiti dei testimoni', 'ricevute delle spese e corrispondenza con l’assicurazione, comprese le offerte'],
            'articoli' => ['responsabilita-medica-onere-probatorio-struttura-sanitaria' => 'Responsabilità medica: chi deve provare che cosa', 'risarcimento-del-danno-parentale-dei-prossimi-congiunti-nozione-e-onere-della-prova' => 'Il danno per la perdita di un familiare'],
        ],
        'diritto-civile' => [
            'titolo' => 'Recupero dei crediti: termini da non lasciar passare',
            'termini' => [
                'Crediti' => 'la prescrizione ordinaria è di 10 anni, ma per canoni, interessi e somme dovute ogni anno o a scadenze più brevi è di 5 (artt. 2946 e 2948 c.c.); alcuni crediti hanno termini ancora più brevi.',
                'Decreto ingiuntivo ricevuto' => 'l’opposizione si propone di regola entro 40 giorni dalla notificazione, salvo il diverso termine indicato nel decreto (art. 641 c.p.c.).',
            ],
            'documenti' => ['contratto, ordini e conferme', 'fatture, documenti di trasporto ed estratti conto', 'solleciti e risposte del debitore, con le prove di invio', 'atti ricevuti, con la busta o la ricevuta che ne mostra la data'],
            'articoli' => ['opposizione-decreto-ingiuntivo-40-giorni-cosa-fare' => 'Decreto ingiuntivo: che cosa fare nei 40 giorni'],
        ],
    ];
    return $aree[$slug] ?? null;
}

add_filter('the_content', function ($content) {
    if (!is_singular('area') || !in_the_loop() || !is_main_query()) return $content;
    $post = get_post();
    $d = $post instanceof WP_Post ? lanotte_area_primo_colloquio($post->post_name) : null;
    if (!$d) return $content;

    $h = '<h2>' . esc_html($d['titolo'] ?? 'Termini da non lasciar passare') . '</h2><ul>';
    foreach ($d['termini'] as $voce => $testo) $h .= '<li><strong>' . esc_html($voce) . ':</strong> ' . esc_html($testo) . '</li>';
    $h .= '</ul><p>Sono indicazioni generali: il termine del Suo caso va verificato sui documenti.</p>';

    $h .= '<h2>Che cosa portare al primo colloquio</h2><ul>';
    foreach ($d['documenti'] as $doc) $h .= '<li>' . esc_html($doc) . '</li>';
    $h .= '</ul><p>Si riceve per appuntamento, in Studio a Barletta o a distanza. '
        . '<a href="' . esc_url(add_query_arg('argomento', $post->post_name, home_url('/contatti/'))) . '" data-lanotte-cta="contatti" data-lanotte-cta-location="area-colloquio">Chieda un appuntamento</a>.</p>';

    $link = '';
    foreach ($d['articoli'] as $slug => $titolo) {
        $articolo = get_page_by_path($slug, OBJECT, 'post');
        if ($articolo instanceof WP_Post && $articolo->post_status === 'publish') $link .= '<li><a href="' . esc_url(get_permalink($articolo)) . '">' . esc_html($titolo) . '</a></li>';
    }
    if ($link) $h .= '<h2>Per approfondire</h2><ul>' . $link . '</ul>';

    return $content . $h;
}, 17);
