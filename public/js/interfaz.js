(() => {
    'use strict';
    const raiz = document.documentElement;
    const clave = 'defensoria-tema';
    let tema = 'light';
    try { if (localStorage.getItem(clave) === 'dark') tema = 'dark'; } catch (_) {}
    raiz.dataset.bsTheme = tema;
    document.addEventListener('DOMContentLoaded', () => {
        const botones = document.querySelectorAll('[data-tema]');
        function aplicar(valor) {
            raiz.dataset.bsTheme = valor;
            botones.forEach(b => {
                b.setAttribute('aria-pressed', String(valor === 'dark'));
                b.setAttribute('aria-label', valor === 'dark' ? 'Activar modo claro' : 'Activar modo oscuro');
                b.title = b.getAttribute('aria-label');
            });
        }
        aplicar(tema);
        botones.forEach(b => b.addEventListener('click', () => {
            tema = raiz.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            aplicar(tema);
            try { localStorage.setItem(clave, tema); } catch (_) {}
        }));
        // Vincular etiquetas contiguas existentes sin alterar los campos ni su envío.
        document.querySelectorAll('label:not([for])').forEach((label, i) => {
            const campo = label.nextElementSibling;
            if (!campo || !campo.matches('input,select,textarea')) return;
            if (!campo.id) {
                let id = `campo-ui-${i}`;
                while (document.getElementById(id)) id += 'x';
                campo.id = id;
            }
            label.htmlFor = campo.id;
        });
    });
})();
