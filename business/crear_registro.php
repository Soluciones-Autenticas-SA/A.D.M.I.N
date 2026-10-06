<?php
require_once __DIR__ . '/Api/api.php';
require_once __DIR__ . '/../data/registro.php';

requireRole(['docente']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: ' . $paths->url('/presentation/docente/RegistrarSalon/index.php'));
	exit;
}

$aula = trim($_POST['SalonEspecifico'] ?? '');
$horaEntrada = trim($_POST['horaEntrada'] ?? '');
$horaSalida = trim($_POST['horaSalida'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$grupo = trim($_POST['GrupoEspecifico'] ?? '');
$turno = trim($_POST['turno'] ?? '');
$asignatura = trim($_POST['Asignatura'] ?? '');

if ($aula === '' || $horaEntrada === '' || $horaSalida === '' || $fecha === '' || $grupo === '' || $turno === '' || $asignatura === '') {
	header('Location: ' . $paths->url('/presentation/docente/RegistrarSalon/index.php?error=empty'));
	exit;
}

try {
	$registroId = $registroService->create($aula, $horaEntrada, $horaSalida, $fecha, $grupo, $turno, $_SESSION['cedula'], $asignatura);
	$destination = isset($_POST['Incidencia'])
		? '/presentation/docente/RegistrarIncidencia/index.php?registro_id=' . $registroId
		: '/presentation/docente/index.php';
	header('Location: ' . $paths->url($destination . '?success=created'));
} catch (mysqli_sql_exception $exception) {
	error_log($exception->getMessage());
	header('Location: ' . $paths->url('/presentation/docente/RegistrarSalon/index.php?error=database'));
}
exit;