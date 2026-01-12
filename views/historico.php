<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Batalhas</title>
    <link rel="stylesheet" href="assets/css/components/historico.css">
</head>
<body>

    <div class="container-historico">
        <h1>Histórico de Batalhas</h1>

        <div class="table-wrapper">
            <table class="tabela-historico">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Resultado</th>
                        <th>Acertos</th>
                        <th>Erros</th>
                        <th>HP Mago</th>
                        <th>HP Dragão</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($meu_historico)): ?>
                        <tr>
                            <td colspan="6" style="padding: 20px;">Nenhuma batalha registrada ainda!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($meu_historico as $partida): 
                            $classe = ($partida["resultado"] === 'vitoria') ? 'vitoria' : 'derrota';
                            $data = date('d/m/Y H:i', strtotime($partida["data"]));
                        ?>
                            <tr>
                                <td><?= $data ?></td>
                                <td class="<?= $classe ?>"><?= strtoupper($partida["resultado"]) ?></td>
                                <td><?= $partida["acertos"] ?></td>
                                <td><?= $partida["erros"] ?></td>
                                <td><?= $partida["mago_hp"] ?></td>
                                <td><?= $partida["drag_hp"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="menu.php" class="btn_form btn-voltar">Voltar ao Menu</a>
    </div>
        <?php include 'views/audio.php'; ?>
</body>
</html>