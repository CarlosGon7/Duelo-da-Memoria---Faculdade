<?php
session_start();
// Apenas verifica se está logado para proteger a página
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

include 'views/instrucoes.php';
?>