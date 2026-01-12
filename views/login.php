<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Duelo da Memória</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <div id="capa_game" class="bg_game capa_game"></div>
    
    <div id="popup" class="aside">
        <form action="index.php" method="POST" class="formulario">
            <img class="logo_pixel pixel" src="assets/img/Pixelart/VectorBlue.png" alt="logo">
            
            <p class="title_form">Bem Vindo a <span>Duelo da Memória</span></p>
            <span class="info_form">Entre ou cadastre uma conta</span>

            <?php if(!empty($erro)): ?>
                <div style="color: #ff5555; background: rgba(0,0,0,0.5); padding: 5px; border-radius: 5px; margin-bottom: 10px; text-align: center; width: 100%;">
                    <?= $erro ?>
                </div>
            <?php endif; ?>

            <label for="login">Login:</label>
            <input type="text" id="login" name="login" required>
            
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
            
            <span class="info_termo">Ao continuar você aceita os Termos.</span>
            
            <article class="buttons_rows">
                <button class="btn entrar btn_form" name="action" value="entrar">Entrar</button>
                <button class="btn cadastrar btn_form" name="action" value="cadastrar">Cadastrar</button>
            </article>
        </form>
    </div>
</body>
</html>