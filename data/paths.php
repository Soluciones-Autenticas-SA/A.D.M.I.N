<?php
require_once __DIR__ . '/../business/len.php';

class PathManager
{
    public function url(string $path = ''): string
    {
        // 
        $projectRoot = realpath(dirname(__DIR__));
        $scriptFile = realpath($_SERVER['SCRIPT_FILENAME'] ?? '');

        if ($projectRoot === false || $scriptFile === false) {
            throw new RuntimeException('No se pudo determinar la ruta web del proyecto.');
        }

        $projectRoot = rtrim(str_replace('\\', '/', $projectRoot), '/');
        $scriptFile = str_replace('\\', '/', $scriptFile);
        $projectPrefix = $projectRoot . '/';

        if (strncasecmp($scriptFile, $projectPrefix, strlen($projectPrefix)) !== 0) {
            throw new RuntimeException('El script solicitado no pertenece al proyecto.');
        }

        $relativeScriptPath = substr($scriptFile, strlen($projectPrefix));
        $scriptUrl = rawurldecode(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
        $relativeUrlSuffix = '/' . $relativeScriptPath;

        if (
            strlen($scriptUrl) < strlen($relativeUrlSuffix)
            || strcasecmp(substr($scriptUrl, -strlen($relativeUrlSuffix)), $relativeUrlSuffix) !== 0
        ) {
            throw new RuntimeException('No se pudo determinar la URL base del proyecto.');
        }

        $baseUrl = substr($scriptUrl, 0, -strlen($relativeUrlSuffix));
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

$paths = new PathManager();