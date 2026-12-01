
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalhes | CineSearch</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/windowCards.css">
</head>

<body>

    <div id="container-global">

        <div id="caixa">

            <div id="cabecalho">

                <h1 class="h-text">Detalhes</h1>

                <button
                    id="close"
                    class="btn-close-custom"
                    type="button"
                    aria-label="Fechar">
                    &times;
                </button>

            </div>

            <div id="conteudo">

                <!-- INFORMAÇÕES DO FILME -->

                <div class="filme">

                    <img
                        src="../img/CineSearch.png"
                        id="poster"
                        class="img-fluid"
                        alt="Poster do filme">

                    <div id="info">

                        <h1 id="titulo">Nome do Filme</h1>

                        <p id="meta">Data de lançamento</p>

                        <p id="nota">Nota indisponível</p>

                        <div class="acoes">

                            <button
                                type="button"
                                class="btn-avaliar"
                                id="bntAvaliar"
                                aria-label="Avaliar filme">

                                <i class="bi bi-star-fill"></i>

                            </button>

                        </div>

                        <p id="descricao">
                            Sinopse não disponível.
                        </p>

                    </div>

                </div>

                <!-- INFORMAÇÕES ADICIONAIS -->

                <div class="secao">

                    <h2>Informações</h2>

                    <div class="informacoes">

                        <div>
                            <small>Lançamento</small>
                            <p id="data-lancamento">Não disponível</p>
                        </div>

                    </div>

                </div>

                <!-- GÊNEROS -->

                <div class="secao">

                    <h2>Gêneros</h2>

                    <div
                        id="generos"
                        class="d-flex flex-wrap gap-2">
                    </div>

                </div>

                <!-- AVALIAÇÕES -->

                <div class="secao secao-avaliacoes">

                    <div class="avaliacoes-cabecalho">

                        <h2>Avaliações</h2>

                        <span class="total-avaliacoes">
                            <?= count($avaliacoes ?? []) ?> avaliações
                        </span>

                    </div>

                    <div class="container-fluid container-avaliacoes">

                        <div class="grid-avaliacoes">

                            <?php if (!empty($avaliacoes)): ?>

                                <?php foreach ($avaliacoes as $avaliacao): ?>

                                    <div
                                        class="card-avaliacao"
                                        data-id-avaliacao="<?= (int) ($avaliacao['id'] ?? 0) ?>">

                                        <div class="avaliacao-usuario">

                                            <div class="avatar-usuario">
                                                <i class="bi bi-person-fill"></i>
                                            </div>

                                            <div class="usuario-info">

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $avaliacao['nomeUsuario'] ?? 'Usuário',
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </strong>

                                                <small>
                                                    <?= htmlspecialchars(
                                                        $avaliacao['dataCriacao'] ?? '',
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </small>

                                            </div>

                                        </div>

                                        <div class="avaliacao-conteudo">

                                            <div class="avaliacao-nota">

                                                <span>Nota:</span>

                                                <div class="estrelas">

                                                    <?php
                                                        $nota = (int) ($avaliacao['nota'] ?? 0);

                                                        for ($i = 1; $i <= 5; $i++):
                                                    ?>

                                                        <span>
                                                            <?= $i <= $nota ? '★' : '☆' ?>
                                                        </span>

                                                    <?php endfor; ?>

                                                </div>

                                                <span class="nota-valor">
                                                    <?= $nota ?>/5
                                                </span>

                                            </div>

                                            <?php if (!empty($avaliacao['comentario'])): ?>

                                                <p class="avaliacao-comentario">
                                                    <?= nl2br(
                                                        htmlspecialchars(
                                                            $avaliacao['comentario'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        )
                                                    ) ?>
                                                </p>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="sem-avaliacoes">

                                    <i class="bi bi-chat-square-text"></i>

                                    <p>
                                        Ainda não existem avaliações para este filme.
                                    </p>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- MODAL DE AVALIAÇÃO -->

        <div id="modal"></div>

    </div>

</body>
</html>
