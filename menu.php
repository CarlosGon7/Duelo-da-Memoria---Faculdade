<?php
session_start();
require 'includes/funcoes.php';

// 1. SEGURANÇA: Se não tem ID na sessão, chuta pro login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// 2. DADOS: Carrega a lista de usuários para achar o nome do atual
$usuarios = carregar_dados(ARQUIVO_USUARIOS);
$usuario_atual = null;

foreach ($usuarios as $u) {
    if ($u['id'] == $_SESSION['usuario_id']) {
        $usuario_atual = $u;
        break;
    }
}

// Se por algum milagre o usuário não existir no JSON, desloga ele
if (!$usuario_atual) {
    header('Location: logout.php');
    exit;
}

// 3. VISUAL: Carrega o HTML
include 'views/menu.php';
?>