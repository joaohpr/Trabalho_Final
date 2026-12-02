
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minhas avaliações | CineSearch</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="../css/avaliacoes.css">
</head>

<body>

    <div id="GlobalContainer" class="container-fluid">

        <div id="avaliacoes-container" class="container">

            <header id="avaliacoes-header">

                <h1>Minhas avaliações</h1>

                <button
                    type="button"
                    id="btn-voltar-home"
                    class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left"></i>
                    Voltar

                </button>

            </header>

            <div id="avaliacoes-mensagem" class="my-3">
                Carregando avaliações...
            </div>

            <div id="lista-avaliacoes">
                <!-- As avaliações serão inseridas pelo JavaScript. -->
            </div>

            <div
                id="paginacao-avaliacoes"
                class="d-flex justify-content-center align-items-center flex-wrap gap-2 my-4">
            </div>

        </div>

    </div>

</body>
</html>
