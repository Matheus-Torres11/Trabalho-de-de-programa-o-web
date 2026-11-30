'use strict';

const busca = document.querySelector('#busca');
if (busca && window.fetch && window.AbortController) {
    const termo = document.querySelector('#termo');
    const resultados = document.querySelector('#resultados');
    const estado = document.querySelector('#estado-busca');
    let espera;
    let pedido;
    let geracao = 0;

    function cancelar() {
        clearTimeout(espera);
        if (pedido) pedido.abort();
        return ++geracao;
    }

    async function pesquisar(destino, atual, navegacao) {
        pedido = new AbortController();
        const consulta = new URL('consulta.php', location.href);
        consulta.search = destino.search;
        resultados.setAttribute('aria-busy', 'true');
        try {
            const resposta = await fetch(consulta, {signal: pedido.signal});
            if (resposta.status === 401) {
                location.assign('entrar.php');
                return;
            }
            if (!resposta.ok) throw new Error('Consulta indisponível');
            const html = await resposta.text();
            if (atual !== geracao) return;
            // A mesma vista PHP escapa os campos tanto no HTML inicial quanto neste fragmento.
            resultados.innerHTML = html;
            history.replaceState(null, '', destino);
            estado.className = 'sr';
            estado.textContent = resultados.querySelector('[data-contagem]').textContent;
        } catch (erro) {
            if (erro.name === 'AbortError' || atual !== geracao) return;
            if (navegacao) {
                location.assign(destino);
            } else {
                estado.className = 'alerta erro';
                estado.textContent = 'Falha na busca. Pressione Enter para tentar novamente.';
            }
        } finally {
            if (atual === geracao) resultados.removeAttribute('aria-busy');
        }
    }
    function destinoDoTermo() {
        const url = new URL('index.php', location.href);
        if (termo.value.trim()) url.searchParams.set('q', termo.value.trim());
        return url;
    }
    termo.addEventListener('input', () => {
        const atual = cancelar();
        espera = setTimeout(() => pesquisar(destinoDoTermo(), atual, false), 220);
    });
    busca.addEventListener('submit', evento => {
        evento.preventDefault();
        pesquisar(destinoDoTermo(), cancelar(), true);
    });
    resultados.addEventListener('click', evento => {
        const link = evento.target.closest('a[data-pagina]');
        if (!link || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) return;
        evento.preventDefault();
        pesquisar(new URL(link.href), cancelar(), true);
    });
}

const ficha = document.querySelector('#form-livro');
if (ficha) {
    const codigo = ficha.elements.codigo;
    const preco = ficha.elements.preco;
    const estado = document.querySelector('#estado-codigo');
    let revisao = 0;
    let espera;

    function mostrarCodigo(mensagem, invalido) {
        estado.textContent = mensagem;
        estado.classList.toggle('disponivel', Boolean(mensagem) && !invalido);
        codigo.setCustomValidity(invalido ? mensagem : '');
        codigo.setAttribute('aria-invalid', String(invalido));
    }
    codigo.addEventListener('input', () => {
        const atual = ++revisao;
        clearTimeout(espera);
        const valor = codigo.value.trim().toUpperCase();
        const valido = /^[A-Z0-9][A-Z0-9-]{2,19}$/.test(valor);
        mostrarCodigo(valor && !valido ? 'Use de 3 a 20 letras, números ou hífens.' : '', Boolean(valor) && !valido);
        if (!valido || !window.fetch) return;
        espera = setTimeout(async () => {
            const url = new URL('consulta.php', location.href);
            url.search = new URLSearchParams({tipo: 'codigo', codigo: valor, id: ficha.dataset.id});
            try {
                const resposta = await fetch(url);
                if (!resposta.ok) return;
                const {disponivel} = await resposta.json();
                if (atual === revisao) mostrarCodigo(disponivel ? 'Código disponível.' : 'Este código já identifica outro livro.', !disponivel);
            } catch {
                // A restrição UNIQUE e a validação do servidor permanecem ativas.
            }
        }, 230);
    });
    preco.addEventListener('input', () => {
        const valido = /^[0-9]{1,7}([.,][0-9]{1,2})?$/.test(preco.value.trim());
        const mensagem = preco.value && !valido ? 'Use até sete dígitos e duas casas decimais.' : '';
        preco.setCustomValidity(mensagem);
        preco.setAttribute('aria-invalid', String(Boolean(mensagem)));
        document.querySelector('#erro-preco').textContent = mensagem;
    });
}
