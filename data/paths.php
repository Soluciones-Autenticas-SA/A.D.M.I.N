<?php

function appUrl($path = '')
{
    $baseUrl = str_replace($_SERVER['DOCUMENT_ROOT'], '', dirname(__DIR__));
    return $baseUrl . '/' . ltrim($path, '/');
}