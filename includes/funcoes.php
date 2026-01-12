<?php
// 1. Definições de onde estão os arquivos de dados
// Agora o PHP sabe que eles estão na pasta 'data/'
define('ARQUIVO_USUARIOS', 'data/usuarios.json');
define('ARQUIVO_CARTAS', 'data/cartas.json');
define('ARQUIVO_HISTORICO', 'data/historico.json');

// 2. Função para carregar dados de qualquer JSON
function carregar_dados($caminho) {
    if (!file_exists($caminho)) {
        return []; // Se não achar o arquivo, retorna lista vazia para não dar erro
    }
    $conteudo = file_get_contents($caminho);
    return json_decode($conteudo, true) ?? []; // Retorna array ou vazio se falhar
}

// 3. Função para salvar dados em qualquer JSON
function salvar_dados($caminho, $dados) {
    // JSON_PRETTY_PRINT deixa o arquivo bonitinho para ler se abrir no bloco de notas
    file_put_contents($caminho, json_encode($dados, JSON_PRETTY_PRINT));
}

// 4. Função de Segurança (limpa textos para HTML)
function e($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// 5. Lógica de embaralhar cartas (usada no jogo)
function carregar_cartas() {
    return carregar_dados(ARQUIVO_CARTAS);
}

function gerar_tabuleiro($todas_cartas) {
    // Escolhe 8 cartas aleatórias
    $indices = array_rand($todas_cartas, 16);
    $cartas_jogo = [];
    
    foreach ($indices as $i) {
        $cartas_jogo[] = $todas_cartas[$i];
    }
    
    // Duplica e embaralha
    $tabuleiro = array_merge($cartas_jogo, $cartas_jogo);
    shuffle($tabuleiro);
    
    // Cria o array final com posições
    $final = [];
    foreach ($tabuleiro as $posicao => $carta) {
        $final[] = [
            'posicao' => $posicao,
            'id_carta' => $carta['id'],
            'nome' => $carta['nome']
        ];
    }
    return $final;
}
?>