<?php
/**
 * Archive: tutte le aree di competenza
 *
 * @package lanotte-2026
 */
get_header();
?>

<section class="hero-internal">
  <div class="container">
    <?php lanotte_breadcrumbs(); ?>
    <h1>Tredici aree di competenza,<br>un solo interlocutore.</h1>
    <p class="subtitle">Materia civile, penale, commerciale, tributaria e del lavoro, integrate dalla collaborazione di colleghi abilitati al patrocinio davanti alle giurisdizioni superiori e di corrispondenti per il diritto internazionale.</p>
  </div>
</section>

<section class="block">
  <div class="container">
    <?php
    // Stesse tre famiglie del menu «Aree» (26/12/2026). Un'area nuova, non elencata, finisce nell'ultima: non sparisce.
    $gruppi = lanotte_gruppi_aree();
    $per_gruppo = array_fill_keys(array_keys($gruppi), []);
    while (have_posts()) {
        the_post();
        $slug = get_post_field('post_name', get_the_ID());
        $dove = array_key_last($gruppi);
        foreach ($gruppi as $id => $g) if (in_array($slug, $g['aree'], true)) { $dove = $id; break; }
        ob_start();
        get_template_part('template-parts/area-card');
        $per_gruppo[$dove][$slug] = ob_get_clean();
    }
    foreach ($gruppi as $id => $g):
        if (!$per_gruppo[$id]) continue;
        $ordine = array_intersect_key(array_flip($g['aree']), $per_gruppo[$id]);
        $schede = array_replace($ordine, $per_gruppo[$id]);
    ?>
    <div class="aree-gruppo" id="<?php echo esc_attr($id); ?>">
      <h2><?php echo esc_html($g['titolo']); ?></h2>
      <div class="areas-grid<?php echo count($schede) === 4 ? ' areas-grid-4' : ''; ?>"><?php echo implode('', $schede); ?></div>
    </div>
    <?php endforeach; ?>

    <?php if (function_exists('paginate_links')): ?>
    <div class="pagination" style="text-align:center;margin-top:48px">
      <?php echo paginate_links(['prev_text' => '←', 'next_text' => '→']); ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php get_template_part('template-parts/section-ctastrip'); ?>

<?php get_footer();
