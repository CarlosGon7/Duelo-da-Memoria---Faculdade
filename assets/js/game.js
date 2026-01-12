document.addEventListener("DOMContentLoaded", () => {
    
    // 1. ANIMAÇÃO INICIAL (Mostrar cartas ao começar)
    // Verifica se o PHP mandou mostrar o preview
    if (typeof PREVIEW_INICIAL !== 'undefined' && PREVIEW_INICIAL === true) {
        const cartas = document.querySelectorAll('.carta-inner');
        
        
        // Espera meio segundo e vira todas as cartas
        setTimeout(() => {
            cartas.forEach(c => c.classList.add('virada'));
        }, 500);

        // Espera 3.5 segundos e desvira (esconde)
        setTimeout(() => {
            cartas.forEach(c => c.classList.remove('virada'));
        }, 3500);
    }

    // 2. LÓGICA DE ERRO (Trava e recarrega)
    // Verifica se o PHP avisou que o jogador errou o par
    if (typeof AGUARDANDO_LIMPEZA !== 'undefined' && AGUARDANDO_LIMPEZA === true) {
        // TOCA O SOM DE DANO NO MAGO
        const audioDamage = document.getElementById('som-damage');
        if(audioDamage) audioDamage.play().catch(e => console.log("Erro som:", e));
        // Bloqueia qualquer clique nas cartas para não bugar o jogo
        document.querySelectorAll('.carta').forEach(c => c.style.pointerEvents = 'none');
        
        console.log("Errou! Recarregando em 2 segundos...");
        
        // Espera 2 segundos mostrando o erro e recarrega a página limpa
        setTimeout(() => {
            window.location.href = 'gameplay.php';
        }, 2000);
    }
    if (typeof ACERTOU_AGORA !== 'undefined' && ACERTOU_AGORA === true) {
        
        // TOCA O SOM DE ACERTO NO DRAGÃO
        const audioHit = document.getElementById('som-hit');
        if(audioHit) audioHit.play().catch(e => console.log("Erro som:", e));
    }
});