<?php
// Detecta sola la ruta del proyecto:
//  - Laragon (http://localhost/bookmanager)  -> BASE_URL = "/bookmanager"
//  - Laragon (http://bookmanager.test) o InfinityFree (htdocs) -> BASE_URL = ""
$docRoot  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$proyecto = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
$base = ($docRoot !== '' && strpos($proyecto, $docRoot) === 0) ? substr($proyecto, strlen($docRoot)) : '';
define('BASE_URL', rtrim($base, '/'));

// Escapa texto antes de mostrarlo en HTML (evita XSS)
function h($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
