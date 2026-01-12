<?php
session_start();
require 'includes/funcoes.php';

// 1. SEGURANÇA
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// 2. INICIALIZAÇÃO (Novo Jogo)
// Se não existe jogo ou se o usuário pediu ? faz novo jogo
if (!isset($_SESSION['jogo']) || isset($_GET['novo_jogo'])) {
    $cartas = carregar_cartas();
    $_SESSION['jogo'] = [
        'mago_hp' => 10,
        'drag_hp' => 10,
        'acertos' => 0,
        'erros' => 0,
        'reveladas' => [],      // Cartas que já foram acertadas (ficam viradas para sempre)
        'cliques' => [],        // Cartas que viraram agora (temporárias)
        'aguardando' => false,  // Se true, o jogador errou e precisa esperar limpar
        'status' => 'jogando',  // Estados: jogando, vitoria, derrota
        'tabuleiro' => gerar_tabuleiro($cartas)
    ];
    $mostrar_preview = true; // Avisa o JS para mostrar as cartas no início
} else {
    $mostrar_preview = false;
}

// Atalho para facilitar a escrita
$jogo = &$_SESSION['jogo'];

// 3. LIMPEZA AUTOMÁTICA
// Se estava aguardando (erro) e a página recarregou, limpa a tentativa anterior
if ($jogo['aguardando'] && count($jogo['cliques']) == 2) {
    $jogo['cliques'] = [];
    $jogo['aguardando'] = false;
}

$acertou_agora = false; // Controle para a animação do Dragão

// 4. PROCESSAR O CLIQUE
// Só entra aqui se clicou em algo (?pos=X), se o jogo não acabou e se não está travado (aguardando)
if (isset($_GET['pos']) && $jogo['status'] == 'jogando' && !$jogo['aguardando']) {
    $pos = (int)$_GET['pos'];
    
    // Verifica se a carta é válida (não foi clicada antes e não está revelada)
    if (!in_array($pos, $jogo['cliques']) && !in_array($jogo['tabuleiro'][$pos]['id_carta'], $jogo['reveladas'])) {
        $jogo['cliques'][] = $pos;

        // Se clicou na segunda carta, hora da verdade!
        if (count($jogo['cliques']) == 2) {
            $c1 = $jogo['tabuleiro'][$jogo['cliques'][0]];
            $c2 = $jogo['tabuleiro'][$jogo['cliques'][1]];

            if ($c1['id_carta'] === $c2['id_carta']) {
                // --- ACERTOU ---
                $jogo['acertos']++;
                $jogo['drag_hp']--;
                $jogo['reveladas'][] = $c1['id_carta']; // Salva como acertada
                $jogo['cliques'] = []; // Limpa os cliques imediatamente
                $acertou_agora = true;
            } else {
                // --- ERROU ---
                $jogo['erros']++;
                $jogo['mago_hp']--;
                $jogo['aguardando'] = true; // Trava o jogo até recarregar
            }
        }
    }
    
    // 5. VERIFICAR FIM DE JOGO
    if ($jogo['mago_hp'] <= 0) $jogo['status'] = 'derrota';
    if ($jogo['drag_hp'] <= 0 || $jogo['acertos'] >= 8) $jogo['status'] = 'vitoria';
    
    // 6. SALVAR HISTÓRICO (Se acabou agora)
    if ($jogo['status'] !== 'jogando') {
        $hist = carregar_dados(ARQUIVO_HISTORICO);
        $hist[] = [
            'usuario_id' => $_SESSION['usuario_id'],
            'data' => date('Y-m-d H:i:s'),
            'resultado' => $jogo['status'],
            'acertos' => $jogo['acertos'],
            'erros' => $jogo['erros'],
            'mago_hp' => $jogo['mago_hp'],
            'drag_hp' => $jogo['drag_hp']
        ];
        salvar_dados(ARQUIVO_HISTORICO, $hist);
    }
}

// Carrega o Visual
include 'views/game.php';
?>