<?php

class PathManager
{
    public function url(string $path = ''): string
    {
        $baseUrl = str_replace($_SERVER['DOCUMENT_ROOT'], '', dirname(__DIR__));
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

$paths = new PathManager();