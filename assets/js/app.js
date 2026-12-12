document.addEventListener('DOMContentLoaded', () => {
    // Menú móvil
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.getElementById('nav-enlaces');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const abierto = menu.classList.toggle('abierto');
            toggle.setAttribute('aria-expanded', abierto);
        });
    }

    // Filtros de la lista (tipo, calificación mínima, género y texto)
    const grilla = document.getElementById('grilla-lista');
    if (grilla) {
        const tiles = [...grilla.querySelectorAll('.tile')];
        const buscar = document.getElementById('f-texto');
        const nota = document.getElementById('f-nota');
        const genero = document.getElementById('f-genero');
        const chips = [...document.querySelectorAll('.chip[data-tipo]')];
        const vacio = document.getElementById('sin-resultados');
        let tipo = 'todos';

        // data-generos y el valor del <select> ya vienen normalizados desde el servidor (clave_genero),
        // así que aquí solo se comparan cadenas exactas.
        const tieneGenero = (t, g) => {
            try { const l = JSON.parse(t.dataset.generos || '[]'); return Array.isArray(l) && l.includes(g); }
            catch { return false; }
        };

        const aplicar = () => {
            const q = (buscar.value || '').trim().toLowerCase();
            const g = genero ? genero.value : '';
            let visibles = 0;
            tiles.forEach(t => {
                const ok = (tipo === 'todos' || t.dataset.tipo === tipo)
                    && (+t.dataset.nota >= +nota.value)
                    && (!g || tieneGenero(t, g))
                    && (!q || t.dataset.titulo.includes(q));
                t.hidden = !ok;
                if (ok) visibles++;
            });
            if (vacio) vacio.hidden = visibles > 0;
        };
        chips.forEach(c => c.addEventListener('click', () => {
            tipo = c.dataset.tipo;
            chips.forEach(x => x.setAttribute('aria-pressed', x === c));
            aplicar();
        }));
        [buscar, nota, genero].forEach(el => {
            if (!el) return;
            el.addEventListener('input', aplicar);
            el.addEventListener('change', aplicar);
        });
        // El navegador puede restaurar los filtros al recargar o volver atrás: se aplican al cargar.
        aplicar();
        window.addEventListener('pageshow', aplicar);
    }

    // Copiar enlace
    document.querySelectorAll('[data-copiar]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const campo = document.getElementById(btn.dataset.copiar);
            try { await navigator.clipboard.writeText(campo.value); } catch { campo.select(); document.execCommand('copy'); }
            const original = btn.textContent;
            btn.textContent = 'Enlace copiado';
            setTimeout(() => btn.textContent = original, 1800);
        });
    });

    // Diálogos de confirmación
    document.querySelectorAll('[data-abrir-dialogo]').forEach(btn => {
        btn.addEventListener('click', () => {
            const dlg = document.getElementById(btn.dataset.abrirDialogo);
            const destino = dlg.querySelector('[data-titulo-destino]');
            if (destino && btn.dataset.titulo) destino.textContent = btn.dataset.titulo;
            const idIn = dlg.querySelector('[data-id-destino]');
            if (idIn && btn.dataset.id) idIn.value = btn.dataset.id;
            dlg.showModal();
        });
    });
    document.querySelectorAll('dialog [data-cerrar]').forEach(b =>
        b.addEventListener('click', () => b.closest('dialog').close()));
});

// Portadas: si una imagen no carga, se quita y queda la inicial del título.
(function () {
    const quitar = img => img.remove();
    document.addEventListener('error', e => {
        if (e.target.matches && e.target.matches('img.portada-img')) quitar(e.target);
    }, true);
    document.addEventListener('DOMContentLoaded', () => {
        // Las que fallaron antes de que este script se ejecutara
        document.querySelectorAll('img.portada-img').forEach(img => {
            if (img.complete && img.naturalWidth === 0) quitar(img);
        });
    });
})();
