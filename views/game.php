<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Duelo - Memória</title>
    <link rel="stylesheet" href="assets/css/components/gameplay.css">
</head>
<body>

    <aside class="aside-right <?= $jogo['aguardando'] ? 'tremendo dano-visual' : '' ?>">
        <img src="assets/img/bg/mago_aside.webp" alt="Mago">
    </aside>

    <div class="area">
        <h1>Memória do Mago vs Dragão</h1>

        <div class="descricao-vida">
            <article>
                <span>Mago HP:</span>
                <div class="vida_mago">
                    <div class="vida_interna" style="width: <?= $jogo['mago_hp'] ?>0%;">
                        <?= $jogo['mago_hp'] ?>
                    </div>
                </div>
            </article>
            <article>
                <span>Dragão HP:</span>
                <div class="vida_dragao">
                    <div class="vida_internaD" style="width: <?= $jogo['drag_hp'] ?>0%;">
                        <?= $jogo['drag_hp'] ?>
                    </div>
                </div>
            </article>
        </div>

        <article class="resultado-game">
            <span> ⚔️Acertos: <?= $jogo['acertos'] ?></span>
            <span>💥Erros: <?= $jogo['erros'] ?></span>
        </article>

        <?php if ($jogo['status'] !== 'jogando'): ?>
            <div class="resul-game" style="color: <?= $jogo['status']=='vitoria'?'green':'red' ?>">
                JOGO FINALIZADO!<br>
                <?= strtoupper($jogo['status']) ?>!
                <br><br>
                <a class="novo-jogo" href="gameplay.php?novo_jogo=true">Jogar Novamente</a>
                <a class="novo-jogo" href="menu.php" style="margin-top:10px; background:#ccc; border-color:#999;">Voltar ao Menu</a>
            </div>
        
        <?php else: ?>
            
            <?php if ($jogo['aguardando']): ?>
                <div class="aviso"><p>PAR ERRADO!</p></div>
            <?php endif; ?>

            <div class="tabuleiro">
                <?php foreach ($jogo['tabuleiro'] as $c): 
                    // Lógica visual: Carta vira se foi clicada AGORA ou se já foi ACERTADA antes
                    $virada = in_array($c['posicao'], $jogo['cliques']);
                    $revelada = in_array($c['id_carta'], $jogo['reveladas']);
                    
                    $classe = $revelada ? 'acertada' : '';
                    $mostrar = ($virada || $revelada) ? 'virada' : '';
                    
                    // Se estiver aguardando erro, desativa o link (#)
                    $link = $jogo['aguardando'] ? '#' : '?pos='.$c['posicao'];
                ?>
                    <a href="<?= $link ?>" class="carta <?= $classe ?>">
                        <div class="carta-inner <?= $mostrar ?>">
                            <div class="carta-frente">
                                <img src="assets/img/cartas_mago/<?= $c['nome'] ?>.png">
                            </div>
                            <div class="carta-verso">
                                <img src="assets/img/cartas_mago/carta_verso.webp">
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="area-sair">
                <a href="menu.php" class="btn_form btn-sair">
                        🏃 Sair da Batalha
                </a>
            </div>
        <?php endif; ?>
    </div>

    <aside class="aside-left <?= isset($acertou_agora) && $acertou_agora ? 'tremendo dano-visual' : '' ?>">
        <img src="assets/img/bg/dragao_aside.webp" alt="Dragão">
    </aside>
    <audio id="som-hit" src="assets/audio/hit.mp3"></audio>
    <audio id="som-damage" src="assets/audio/damage.mp3"></audio>

    <script>
        const PREVIEW_INICIAL = <?= $mostrar_preview ? 'true' : 'false' ?>;
        const AGUARDANDO_LIMPEZA = <?= $jogo['aguardando'] ? 'true' : 'false' ?>;
        const ACERTOU_AGORA = <?= (isset($acertou_agora) && $acertou_agora) ? 'true' : 'false' ?>;
    </script>
    <script src="assets/js/game.js"></script>
</body>
</html>