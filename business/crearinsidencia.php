<?php
require_once __DIR__ . '/Api/api.php';
require_once __DIR__ . '/../data/incidencias.php';

requireRole(['docente']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: ' . $paths->url('/presentation/docente/RegistrarIncidencia/index.php'));
	exit;
}

$pc = trim($_POST['pc'] ?? '');
$tipo = trim($_POST['Incidencia'] ?? '');
$responsable = trim($_POST['alumno'] ?? '');
$descripcion = $tipo === 'Otro' ? trim($_POST['otraDescripcion'] ?? '') : $tipo;
$registroId = filter_input(INPUT_POST, 'registro_id', FILTER_VALIDATE_INT) ?: null;

if ($pc === '' || $tipo === '' || $responsable === '' || $descripcion === '' || empty($_SESSION['cedula'])) {
	header('Location: ' . $paths->url('/presentation/docente/RegistrarIncidencia/index.php?error=empty'));
	exit;
}

try {
	$incidenciaService->create($pc, $responsable, $tipo, $descripcion, $_SESSION['cedula'], $registroId);
	header('Location: ' . $paths->url('/presentation/docente/RegistrarIncidencia/index.php?success=created'));
} catch (mysqli_sql_exception $exception) {
	error_log($exception->getMessage());
	header('Location: ' . $paths->url('/presentation/docente/RegistrarIncidencia/index.php?error=database'));
}
exit;
