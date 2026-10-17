<?php
require_once __DIR__ . '/../../data/database.php';

$notificacionesServicio = [];
$notificacionesNoLeidas = 0;
$database = new DatabaseConnection();
$cedulaDocente = (string) ($_SESSION['cedula'] ?? '');
if ($cedulaDocente !== '') {
    $statement = $database->connection->prepare(
    "SELECT aula, descripcion, fecha_pedido, notificacion_leida FROM CONFIGURACION WHERE cedula = ? AND estado = 'aceptada' ORDER BY ID_Pedido DESC"
    );
    $statement->bind_param('s', $cedulaDocente);
    $statement->execute();
    $notificacionesServicio = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    $statement->close();
  foreach ($notificacionesServicio as $notificacion) {
    if (!(int) $notificacion['notificacion_leida']) {
      $notificacionesNoLeidas++;
    }
  }
}
$_SESSION['notification_csrf_token'] ??= bin2hex(random_bytes(32));
?>
<?php require __DIR__ . '/../selector_idioma.php'; ?>
<style>
  .docente-actions summary { list-style: none; cursor: pointer; }
  .docente-actions summary::-webkit-details-marker { display: none; }
  .docente-notifications { width: min(22rem, calc(100vw - 2rem)); max-height: 70vh; overflow-y: auto; }
  .docente-notifications p { overflow-wrap: anywhere; word-break: break-all; }
</style>
<div class="docente-actions position-fixed top-0 end-0 m-3 d-flex align-items-start gap-2" style="z-index: 1030">
  <details class="position-relative" data-notification-menu data-unread-count="<?= $notificacionesNoLeidas ?>" data-read-url="<?= htmlspecialchars($paths->url('/business/marcar_notificaciones_leidas.php'), ENT_QUOTES, 'UTF-8') ?>" data-csrf-token="<?= htmlspecialchars($_SESSION['notification_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <summary class="btn btn-outline-secondary" aria-label="<?= htmlspecialchars(__t('service_notifications'), ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars(__t('service_notifications'), ENT_QUOTES, 'UTF-8') ?>">
      <span aria-hidden="true">&#128276;</span>
      <?php if ($notificacionesNoLeidas > 0): ?><span class="badge rounded-pill text-bg-danger" data-notification-badge><?= $notificacionesNoLeidas ?></span><?php endif; ?>
    </summary>
    <div class="docente-notifications position-absolute end-0 mt-2 p-3 bg-white border rounded shadow">
      <h2 class="h6 mb-3"><?= htmlspecialchars(__t('accepted_services'), ENT_QUOTES, 'UTF-8') ?></h2>
      <?php if (!$notificacionesServicio): ?>
        <p class="text-muted small mb-0"><?= htmlspecialchars(__t('no_accepted_requests'), ENT_QUOTES, 'UTF-8') ?></p>
      <?php else: ?>
        <?php foreach ($notificacionesServicio as $notificacion): ?>
          <article class="border-top py-2">
            <p class="fw-semibold mb-1"><?= htmlspecialchars($notificacion['aula'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars(date('d/m/Y', strtotime($notificacion['fecha_pedido'])), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="small mb-0"><?= htmlspecialchars($notificacion['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </details>
  <a class="btn btn-outline-danger" href="<?= htmlspecialchars($paths->url('/business/logout.php'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(__t('logout'), ENT_QUOTES, 'UTF-8') ?></a>
</div>
<script>
  const notificationMenu = document.querySelector("[data-notification-menu]");
  notificationMenu?.addEventListener("toggle", async () => {
    if (!notificationMenu.open || notificationMenu.dataset.unreadCount === "0" || notificationMenu.dataset.reading === "true") return;

    notificationMenu.dataset.reading = "true";
    const formData = new FormData();
    formData.append("csrf_token", notificationMenu.dataset.csrfToken);

    try {
      const response = await fetch(notificationMenu.dataset.readUrl, {
        method: "POST",
        body: formData,
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error("No se pudieron marcar las notificaciones como leídas.");

      notificationMenu.querySelector("[data-notification-badge]")?.remove();
      notificationMenu.dataset.unreadCount = "0";
    } catch (error) {
      delete notificationMenu.dataset.reading;
      console.error(error);
    }
  });
</script>