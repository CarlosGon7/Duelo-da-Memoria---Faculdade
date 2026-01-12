<?php
session_start();
// Importa as nossas funções
require 'includes/funcoes.php';

$erro = ''; // Começa vazio. Se der erro, preenchemos aqui.

// Verifica se o usuário enviou o formulário (Método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarios = carregar_dados(ARQUIVO_USUARIOS);
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $acao = $_POST['action'] ?? '';

    // --- LOGICA DE ENTRAR ---
    if ($acao === 'entrar') {
        foreach ($usuarios as $u) {
            // Verifica se login bate e a senha (em md5) bate
            if ($u['login'] === $login && $u['senha'] === md5($senha)) {
                $_SESSION['usuario_id'] = $u['id'];
                header('Location: menu.php'); // Sucesso! Vai pro menu
                exit;
            }
        }
        $erro = "Login ou senha incorretos!";
    } 
    // --- LOGICA DE CADASTRAR ---
    elseif ($acao === 'cadastrar') {
        // Verifica se já existe esse login
        $existe = false;
        foreach ($usuarios as $u) {
            if ($u['login'] === $login) $existe = true;
        }

        if ($existe) {
            $erro = "Usuário já existe!";
        } else {
            // Cria ID novo (pega o ultimo + 1 ou começa do 1)
            $novo_id = empty($usuarios) ? 1 : end($usuarios)['id'] + 1;
            
            $usuarios[] = [
                'id' => $novo_id,
                'login' => $login,
                'senha' => md5($senha)
            ];
            
            salvar_dados(ARQUIVO_USUARIOS, $usuarios);
            
            // Loga direto e manda pro menu
            $_SESSION['usuario_id'] = $novo_id;
            header('Location: menu.php');
            exit;
        }
    }
}

// Depois de processar tudo (ou se for o primeiro acesso), carrega o visual
include 'views/login.php';
?>