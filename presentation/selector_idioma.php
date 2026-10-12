<?php
require_once __DIR__ . '/../data/paths.php';

$rutaActual = $_SERVER['REQUEST_URI'] ?? $paths->url('/presentation/login/index.php');
$urlCambiarIdioma = $paths->url('/business/cambia_idioma.php');
$idiomaActual = $_SESSION['lang'] ?? 'es';
?>
<nav class="selector-idioma position-fixed top-0 start-0 m-3 d-inline-flex align-items-center" aria-label="<?= htmlspecialchars(__t('selector_idioma'), ENT_QUOTES, 'UTF-8') ?>">
  <div class="d-inline-flex gap-2" role="group" aria-label="<?= htmlspecialchars(__t('selector_idioma'), ENT_QUOTES, 'UTF-8') ?>">
    <?php foreach (['es' => 'lang_es', 'en' => 'lang_en'] as $codigoIdioma => $claveIdioma): ?>
      <?php $idiomaActivo = $idiomaActual === $codigoIdioma; ?>
      <a
        href="<?= htmlspecialchars($urlCambiarIdioma . '?' . http_build_query(['lang' => $codigoIdioma, 'return' => $rutaActual]), ENT_QUOTES, 'UTF-8') ?>"
        class="btn btn-sm <?= $idiomaActivo ? 'btn-primary active' : 'btn-outline-dark' ?>"
        lang="<?= htmlspecialchars($codigoIdioma, ENT_QUOTES, 'UTF-8') ?>"
        hreflang="<?= htmlspecialchars($codigoIdioma, ENT_QUOTES, 'UTF-8') ?>"
        aria-pressed="<?= $idiomaActivo ? 'true' : 'false' ?>"
      ><?= htmlspecialchars(__t($claveIdioma), ENT_QUOTES, 'UTF-8') ?></a>
    <?php endforeach; ?>
  </div>
</nav>
