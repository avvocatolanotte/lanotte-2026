<?php
/**
 * Icone a tratto del tema: una sola serie, stesso spessore e stesso colore del testo che le contiene.
 * Sostituiscono le emoji (che cambiano aspetto da un telefono all'altro) e l'icona unica delle aree di competenza.
 *
 * @package lanotte-2026
 */
if (!defined('ABSPATH')) exit;

function lanotte_icone_tracciati() {
    static $t = null;
    if ($t !== null) return $t;
    $cerchio = '<circle cx="12" cy="12" r="9"/>';
    return $t = [
        'bilancia'   => '<path d="M12 3v18M8 21h8M5 7h14M5 7l-3 7a3.5 3.5 0 0 0 6 0zM19 7l-3 7a3.5 3.5 0 0 0 6 0z"/>',
        'martello'   => '<path d="M14 13l-8.4 8.4a2.1 2.1 0 0 1-3-3L11 10M16 16l6-6M21.5 10.5l-8-8M8 8l6-6M8.5 7.5l8 8"/>',
        'dialogo'    => '<path d="M21 11.5a8.4 8.4 0 0 1-12 7.6L3 21l1.9-6A8.5 8.5 0 1 1 21 11.5z"/>',
        'casa'       => '<path d="M3 11l9-8 9 8M5 9.5V21h14V9.5M10 21v-6h4v6"/>',
        'condominio' => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M10 21v-5h4v5"/>',
        'salute'     => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 8v8M8 12h8"/>',
        'elmetto'    => '<path d="M3 17h18v3H3zM5 17v-3a7 7 0 0 1 14 0v3M10 11V5h4v6"/>',
        'battito'    => '<path d="M3 12h4l3 8 4-16 3 8h4"/>',
        'grafico'    => '<path d="M3 21h18M6 21V11M12 21V4M18 21v-7"/>',
        'crescita'   => '<path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>',
        'famiglia'   => '<circle cx="8" cy="7" r="3.5"/><circle cx="17.5" cy="10" r="2.5"/><path d="M2 21v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2M17 15.5h1a4 4 0 0 1 4 4V21"/>',
        'euro'       => $cerchio . '<path d="M15.5 8.5a4.5 4.5 0 1 0 0 7M7 11h6M7 13.5h5"/>',
        'valigetta'  => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>',
        'orologio'   => $cerchio . '<path d="M12 7v5l3 2"/>',
        'calendario' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'clessidra'  => '<path d="M6 3h12M6 21h12M7 3v4l5 5 5-5V3M7 21v-4l5-5 5 5v4"/>',
        'documento'  => '<path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h5"/>',
        'goccia'     => '<path d="M12 3s7 7.5 7 12a7 7 0 0 1-14 0c0-4.5 7-12 7-12z"/>',
        'tribunale'  => '<path d="M3 21h18M4 18h16M4 10h16l-8-6zM6 10v8M10 10v8M14 10v8M18 10v8"/>',
        'marchio'    => $cerchio . '<path d="M9.5 16V8h3a2.3 2.3 0 0 1 0 4.6h-3M12.5 12.6L15 16"/>',
        'ricevuta'   => '<path d="M5 3h14v18l-2.3-1.6-2.4 1.6-2.3-1.6L9.7 21l-2.4-1.6L5 21zM9 8h6M9 12h6"/>',
        'globo'      => $cerchio . '<path d="M3 12h18M12 3c3.5 3.5 3.5 14.5 0 18M12 3c-3.5 3.5-3.5 14.5 0 18"/>',
        'ombrello'   => '<path d="M3 12a9 9 0 0 1 18 0zM12 12v6.5a2 2 0 0 0 4 0"/>',
        'cuore'      => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
        'cartella'   => '<path d="M3 6h6l2 3h10v11H3z"/>',
        'libro'      => '<path d="M12 6c-2.5-1.5-5.5-2-9-2v15c3.5 0 6.5.5 9 2 2.5-1.5 5.5-2 9-2V4c-3.5 0-6.5.5-9 2zM12 6v15"/>',
        'giornale'   => '<path d="M4 4h13v16H6a2 2 0 0 1-2-2zM17 9h3v9a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/>',
        'persone'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2 21v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2M16 4.7a3.5 3.5 0 0 1 0 6.6M22 21v-2a5 5 0 0 0-3.5-4.8"/>',
        'carrello'   => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/>',
        'telefono'   => '<path d="M3 5a2 2 0 0 1 2-2h2.3a2 2 0 0 1 1.9 1.5l.7 2.8a2 2 0 0 1-.5 2L8.1 10.5a16 16 0 0 0 5.4 5.4l1.2-1.3a2 2 0 0 1 2-.5l2.8.7a2 2 0 0 1 1.5 1.9V19a2 2 0 0 1-2 2A16 16 0 0 1 3 5z"/>',
        'busta'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'etichetta'  => '<path d="M3 3h9l9 9-9 9-9-9zM8 8h.01"/>',
    ];
}

/** SVG dell'icona; nome sconosciuto = stringa vuota. Decorativa: il testo accanto dice già tutto. */
function lanotte_icona($nome, $classe = 'ico') {
    $t = lanotte_icone_tracciati();
    if (!isset($t[$nome])) return '';
    return '<svg class="' . esc_attr($classe) . '" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">' . $t[$nome] . '</svg>';
}

/** Icona di ciascuna area di competenza, per slug. */
function lanotte_icona_area($slug) {
    $aree = [
        'diritto-penale' => 'martello', 'diritto-civile' => 'bilancia', 'famiglia-successioni' => 'famiglia', 'condominio' => 'condominio',
        'impresa' => 'valigetta', 'infortunistica-malasanita' => 'salute', 'lavoro' => 'elmetto', 'tributario' => 'ricevuta',
        'proprieta-intellettuale' => 'marchio', 'bancario' => 'euro', 'internazionale-privato' => 'globo', 'previdenza' => 'ombrello', 'no-profit' => 'cuore',
    ];
    return lanotte_icona($aree[$slug] ?? 'tribunale', '');
}
