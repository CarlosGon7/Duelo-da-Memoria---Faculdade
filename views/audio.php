<audio id="bg-music" loop>
    <source src="assets/audio/Blockbuster.mp3" type="audio/mpeg">
</audio>

<button id="btn-som-fixo" class="btn-som-fixo">
    🔇 Som: OFF
</button>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const audio = document.getElementById("bg-music");
        const btn = document.getElementById("btn-som-fixo");
        
        // 1. Verifica na memória do navegador se o som estava ligado
        const somEstaLigado = localStorage.getItem("som_jogo") === "true";
        const tempoAtual = parseFloat(localStorage.getItem("som_tempo") || 0);

        audio.currentTime = tempoAtual;

        // Função para atualizar o botão e tocar/pausar
        function atualizarEstadoSom(ligar) {
            if (ligar) {
                audio.play().catch(erro => console.log("Autoplay bloqueado pelo navegador:", erro));
                audio.muted = false;
                btn.innerHTML = "🎵 Som: ON";
                btn.classList.add("som-ligado");
            } else {
                audio.pause();
                audio.muted = true;
                btn.innerHTML = "🔇 Som: OFF";
                btn.classList.remove("som-ligado");
            }
        }

        // 2. Aplica o estado inicial (se estava ligado antes, liga agora)
        if (somEstaLigado) {
            atualizarEstadoSom(true);
        }

        setInterval(() => {
            if (!audio.paused) {
                localStorage.setItem("som_tempo", audio.currentTime);
            }
        }, 1000);

        // 3. Clique no botão
        btn.addEventListener("click", () => {
            if (audio.paused || audio.muted) {
                // Ligar
                atualizarEstadoSom(true);
                localStorage.setItem("som_jogo", "true"); // Salva na memória
            } else {
                // Desligar
                atualizarEstadoSom(false);
                localStorage.setItem("som_jogo", "false"); // Salva na memória
            }
        });
        window.addEventListener("beforeunload", () => {
             if (!audio.paused) {
                localStorage.setItem("som_tempo", audio.currentTime);
            }
        });
    });
</script>