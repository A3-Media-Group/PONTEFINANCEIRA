<?php
/**
 * Cadastro de newsletter desativado: apenas volta para a página de origem.
 */
require_once __DIR__ . '/includes/config.php';

$redirect = $_POST['redirect'] ?? '/';
// Só permite redirecionar para caminhos internos (evita open redirect).
if (!is_string($redirect) || $redirect === '' || $redirect[0] !== '/' || strpos($redirect, '//') === 0) {
    $redirect = '/';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirect);
    exit;
}

// Honeypot anti-spam
if (!empty($_POST['website'])) {
    header('Location: ' . $redirect . (strpos($redirect, '?') === false ? '?' : '&') . 'inscrito=1');
    exit;
}

// Cadastro desativado em 28/12/2026: nenhum dado é gravado.
header('Location: ' . $redirect);
exit;
