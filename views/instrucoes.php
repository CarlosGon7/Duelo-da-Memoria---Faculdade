<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Instruções - Duelo da Memória</title>
    <link rel="stylesheet" href="assets/css/components/historico.css">
</head>
<body>

    <div class="container-historico" style="max-width: 700px;">
        <h1>Como Jogar</h1>

        <div class="table-wrapper">
            <div class="texto-instrucoes">
                
                <p style="margin-bottom: 20px; text-align: center;">
                    Bem-vindo, guerreiro! Sua missão é derrotar o Dragão usando o poder da sua <strong>memória</strong>.
                </p>

                <div class="regra-box">
                    <p><span class="icone-texto">🃏</span> <strong>Objetivo:</strong><br>
                    Encontre todos os pares de cartas no tabuleiro para vencer a batalha.</p>
                </div>

                <div class="regra-box" style="border-color: #40B549;">
                    <p><span class="icone-texto">⚔️</span> <strong>Ataque (Acerto):</strong><br>
                    Quando você encontra um par igual, você lança um feitiço!<br>
                    <span style="color: #40B549;">O Dragão perde 1 ponto de vida.</span></p>
                </div>

                <div class="regra-box" style="border-color: #DB1F26;">
                    <p><span class="icone-texto">🛡️</span> <strong>Defesa (Erro):</strong><br>
                    Se você virar cartas diferentes, o Dragão contra-ataca!<br>
                    <span style="color: #DB1F26;">Seu Mago perde 1 ponto de vida.</span></p>
                </div>

                <div class="regra-box" style="border-color: #FFA214;">
                    <p><span class="icone-texto">🏆</span> <strong>Fim de Jogo:</strong><br>
                    • <strong>Vitória:</strong> A vida do Dragão chega a zero.<br>
                    • <strong>Derrota:</strong> A vida do Mago chega a zero.</p>
                </div>

            </div>
        </div>

        <a href="menu.php" class="btn_form btn-voltar">Voltar ao Menu</a>
        <?php include 'views/audio.php'; ?>
    </div>

</body>
</html>