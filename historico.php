<?php
session_start();
require 'includes/funcoes.php';

// Segurança
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Carrega o histórico geral
$historico_geral = carregar_dados(ARQUIVO_HISTORICO);

// Filtra: Apenas jogos do meu ID
$meu_historico = array_filter($historico_geral, function($jogo) use ($usuario_id) {
    return $jogo['usuario_id'] == $usuario_id;
});

// Inverte para mostrar o mais recente primeiro
$meu_historico = array_reverse($meu_historico);

// Chama o visual
include 'views/historico.php';
?>