document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab';
    const currentParams = new URLSearchParams(window.location.search);

    // CTAs de inscricao de cursos sao resolvidos no PHP/ACF e nunca devem
    // ser sobrescritos por este script. Mantemos esta protecao mesmo que
    // algum ID seja reintroduzido acidentalmente no linkMap no futuro.
    const phpManagedEnrollmentIds = new Set([
        'btn_inscreva-se_sobre-o-curso',
        'btn_inscreva-se_registro-de-curso_ead',
        'btn_inscreva-se_registro-de-curso_semi',
        'btn_inscreva-se_registro-de-curso_semipresencial',
        'btn_inscreva-se_registro-de-curso_presencial',
        'btn_inscreva-se_lista-de-cursos'
    ]);

    // Os CTAs das paginas de curso nao sao mais tratados aqui.
    // O destino agora e resolvido no PHP a partir do ACF do Tipo de Curso,
    // com possibilidade de override no proprio cadastro do curso.
    const linkMap = [
        { id: 'btn-inscreva-se_header', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Header' },
        { id: 'btn-inscreva-se_header_cursos', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Cursos | Header' },
        { id: 'btn-inscreva-se_header_fdi', decodedOrigem: 'UJ | Site | Botao Inscreva-se | FDI | Header' },
        { id: 'btn-inscreva-se_header_financiamento', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Financiamento | Header' },
        { id: 'btn-inscreva-se_header_conclua-sua-matricula', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Conclua | Header' },
        { id: 'btn-inscreva-se_curso_conclua-sua-matricula', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Conclua | Curso' },
        { id: 'btn-inscreva-se_curso_investimento', decodedOrigem: 'UJ | Site | Botao Inscreva-se | Aba Investimento | Curso' },
        { id: 'btn-inscreva-se_home_registration', decodedOrigem: 'UJ | Site | Inscreva-se | Home' },
        { id: 'btn_inscreva-se_formas-de-ingresso_enem', decodedOrigem: 'UJ | Site | Formas de Ingresso | Enem' },
        { id: 'btn_inscreva-se_formas-de-ingresso_vestibular_online', decodedOrigem: 'UJ | Site | Formas de Ingresso | Vest Online' },
        { id: 'btn_inscreva-se_formas-de-ingresso_te', decodedOrigem: 'UJ | Site | Formas de Ingresso | TE' },
        { id: 'btn_inscreva-se_formas-de-ingresso_pd', decodedOrigem: 'UJ | Site | Formas de Ingresso | PD' }
    ];

    linkMap.forEach(function (link) {
        const el = document.getElementById(link.id);
        if (!el) return;

        if (
            phpManagedEnrollmentIds.has(link.id) ||
            el.dataset.enrollmentManaged === 'php'
        ) {
            return;
        }

        const params = new URLSearchParams(currentParams.toString());
        params.set('origem', link.decodedOrigem);

        if (
            link.id === 'btn-inscreva-se_header_conclua-sua-matricula' ||
            link.id === 'btn-inscreva-se_curso_conclua-sua-matricula'
        ) {
            el.setAttribute(
                'href',
                `https://app.unijorge.edu.br/inscricao/MinhasInscricoes/buscar?${params.toString()}`
            );
            return;
        }

        el.setAttribute('href', `${baseUrl}?${params.toString()}`);
    });
});
