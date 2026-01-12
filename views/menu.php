<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>
    <link rel="stylesheet" href="assets/css/components/menu.css">
</head>
<body>
    <div class="menu-navegacao">
        <div class="box-perfil">
            <div class="foto-perfil pixel"></div>
            
            <p class="nome"><?= e($usuario_atual['login']) ?></p>
            
            <div class="vida"></div>
            <div class="energia"></div>
            <div class="utensilios">
                <img src="assets/img/Pixelart/utensilios.png" alt="utensilios">
            </div>
        </div>
        
        <div class="nav-links">
            <ul>
                <li><a class="btn btn-menu" href="gameplay.php?novo_jogo=true">Iniciar Batalha</a></li>
                <li><a class="btn btn-menu" href="instrucoes.php">Instruções</a></li>
                <li><a class="btn btn-menu" href="historico.php">Histórico</a></li>
                <li><a class="btn btn-menu" href="logout.php">Sair</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content"></div>
    
    <?php include 'views/audio.php'; ?>

</body>
</html>