<?php
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($scriptPath)), '/');
$isPublicPage = preg_match('~(^|/)public$~i', $scriptDirectory) === 1;

$appDirectory = str_replace('\\', '/', $isPublicPage ? dirname($scriptDirectory) : $scriptDirectory);
$appDirectory = rtrim($appDirectory, '/');
$appBase = $appDirectory === '' || $appDirectory === '.'
    ? '/'
    : $appDirectory . '/';

return [
    'base' => $appBase,
    'css' => $appBase . 'css/style.css',
    'js' => $appBase . 'JS/',
    'pages' => $appBase . 'public/',
];
