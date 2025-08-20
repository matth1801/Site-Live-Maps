document.addEventListener("DOMContentLoaded", () => {
    const hamburgerMenu = document.querySelector(".hamburger-menu");
    const mobileNav = document.querySelector(".mobile-nav");

    if (hamburgerMenu && mobileNav) {
        hamburgerMenu.addEventListener("click", () => {
            mobileNav.classList.toggle("active");
        });

        mobileNav.querySelectorAll("a").forEach(link => {
            link.addEventListener("click", () => {
                mobileNav.classList.remove("active");
            });
        });
    }

    const imagens = [
        'imagens/foto1.jpg',
        'imagens/foto2.jpg',
        'imagens/foto3.jpg'
    ];
    let indexAtual = 0;
    const imagemCarrossel = document.getElementById('imagemCarrossel');

    function mudarImagem(direcao) {
        indexAtual += direcao;
        if (indexAtual >= imagens.length) {
            indexAtual = 0;
        }
        if (indexAtual < 0) {
            indexAtual = imagens.length - 1;
        }
        if (imagemCarrossel) {
            imagemCarrossel.src = imagens[indexAtual];
        }
    }

    setInterval(() => {
        mudarImagem(1);
    }, 2000); 

    window.mudarImagem = mudarImagem;
});
