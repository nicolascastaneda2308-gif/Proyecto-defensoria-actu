(() => {
    'use strict';

    function prepararContrasenas() {
        let secuencia = 0;
        document.querySelectorAll('input[type="password"]').forEach((campo) => {
            if (campo.closest('.campo-contrasena')) return;

            if (!campo.id) {
                let id;
                do { id = `campo-contrasena-${++secuencia}`; }
                while (document.getElementById(id));
                campo.id = id;
                const etiqueta = campo.previousElementSibling;
                if (etiqueta && etiqueta.tagName === 'LABEL' && !etiqueta.htmlFor) {
                    etiqueta.htmlFor = id;
                }
            }

            const grupo = document.createElement('div');
            grupo.className = 'input-group campo-contrasena';
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'btn btn-outline-secondary alternar-contrasena';
            boton.setAttribute('aria-controls', campo.id);
            boton.setAttribute('aria-pressed', 'false');
            boton.setAttribute('aria-label', `Mostrar ${campo.name === 'password_confirmation' ? 'confirmación de contraseña' : 'contraseña'}`);
            boton.title = 'Mostrar contraseña';
            boton.innerHTML = '<svg class="ojo-visible" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="ojo-oculto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9 5.4a10 10 0 0 1 3-.4c6.4 0 10 7 10 7a17 17 0 0 1-3 3.8M6.2 6.2C3.5 8.3 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4.1-.8"/></svg>';
            campo.before(grupo);
            grupo.append(campo, boton);

            function mostrar(visible) {
                campo.type = visible ? 'text' : 'password';
                boton.setAttribute('aria-pressed', String(visible));
                boton.title = visible ? 'Ocultar contraseña' : 'Mostrar contraseña';
            }

            boton.addEventListener('click', () => mostrar(campo.type === 'password'));
            campo.form?.addEventListener('reset', () => mostrar(false));
            window.addEventListener('pageshow', () => mostrar(false));
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', prepararContrasenas, { once: true });
    } else {
        prepararContrasenas();
    }
})();
