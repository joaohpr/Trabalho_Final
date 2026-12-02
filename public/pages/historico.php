
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Histórico | CineSearch</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../css/historico.css">
</head>

<body>

    <main id="GlobalContainer" class="container-fluid">

        <section id="historico-container">

            <header id="historico-header">

                <div>
                    <h1>Histórico de pesquisas</h1>

                    <p>
                        Consulte os filmes que você pesquisou anteriormente.
                    </p>
                </div>

                <div class="historico-acoes">

                    <button
                        type="button"
                        id="btn-excluir-historico"
                        class="btn-excluir-historico">

                        <i class="bi bi-trash"></i>
                        Limpar histórico

                    </button>

                    <button
                        type="button"
                        id="btn-voltar-home"
                        class="btn-voltar-home">

                        <i class="bi bi-arrow-left"></i>
                        Voltar

                    </button>

                </div>

            </header>

            <div
                id="historico-mensagem"
                role="status"
                aria-live="polite">
            </div>

            <section id="lista-historico">

                <p class="historico-carregando">
                    Carregando histórico...
                </p>

            </section>

            <div
                id="paginacao-historico"
                class="d-flex justify-content-center flex-wrap gap-2 mt-4">
            </div>

        </section>

    </main>

</body>

</html>
