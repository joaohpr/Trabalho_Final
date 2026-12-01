
$(document).ready(function () {

    const containerMain = $("#Container-main");

    let filmeSelecionado = null;

    // ==================================================
    // PÁGINAS
    // ==================================================

    const paginas = {

        home: {
            url: "home.php",
            seletor: "#Container-main"
        },

        perfil: {
            url: "windowProfile.php",
            seletor: "#profile-window"
        },

        detalhes: {
            url: "windowCards.php",
            seletor: "#container-global"
        },

        avaliacoes: {
            url: "avaliacoes.php",
            seletor: "#GlobalContainer"
        }

    };


    // ==================================================
    // CSS
    // ==================================================

    function carregarCSS(nome) {

        $("#css-pagina-cinesearch").remove();

        const arquivosCSS = {

            perfil: "../css/windowProfile.css",
            detalhes: "../css/windowCards.css",
            avaliacoes: "../css/avaliacoes.css",
            home: null

        };

        if (arquivosCSS[nome]) {

            $("<link>", {
                id: "css-pagina-cinesearch",
                rel: "stylesheet",
                href: arquivosCSS[nome]
            }).appendTo("head");

        }

    }


    // ==================================================
    // NAVEGAÇÃO
    // ==================================================

    function carregarPagina(nome, callback = null) {

        const pagina = paginas[nome];

        if (!pagina) {
            console.error("Página não encontrada:", nome);
            return;
        }

        carregarCSS(nome);

        containerMain.addClass("loading");

        containerMain.load(
            pagina.url + " " + pagina.seletor,
            function (response, status, xhr) {

                containerMain.removeClass("loading");

                if (status === "error") {

                    console.error("Erro ao carregar página:", xhr.status);
                    return;

                }

                if (typeof callback === "function") {
                    callback();
                }

            }
        );

    }


    $(document).on("click", "[data-pagina]", function (event) {

        event.preventDefault();

        carregarPagina($(this).data("pagina"));

    });


    $(document).on("click", "#openProfile", function (event) {

        event.preventDefault();

        carregarPagina("perfil");

    });


    $(document).on(
        "click",
        "#btn-close, #backButton, #close, #btn-voltar-home",
        function (event) {

            event.preventDefault();

            carregarPagina("home");

        }
    );


    // ==================================================
    // PESQUISA DE FILMES
    // ==================================================

    $(document).on("submit", "#Container-main form", function (event) {

        event.preventDefault();

        const termo = $(this).find("[name='termo']").val().trim();

        if (termo === "") {
            alert("Informe o nome de um filme.");
            return;
        }

        const areaCards = $("#CardsZone");

        areaCards.html("<p>Pesquisando filmes...</p>");

        $.ajax({

            url: "../../backend/controller/filme/pesquisarFilme.php",
            method: "POST",
            dataType: "json",

            data: {
                termo: termo,
                generos: [],
                dataInicial: "",
                dataFinal: ""
            },

            success: function (resposta) {

                areaCards.empty();

                if (!resposta.sucesso) {

                    areaCards.html(
                        `<p>${resposta.mensagem}</p>`
                    );

                    return;

                }

                if (!resposta.filmes || resposta.filmes.length === 0) {

                    areaCards.html(
                        "<p>Nenhum filme encontrado.</p>"
                    );

                    return;

                }

                resposta.filmes.forEach(function (filme) {

                    const imagem = filme.imagem
                        ? `https://image.tmdb.org/t/p/w500${filme.imagem}`
                        : "../img/CineSearch.png";

                    const card = $(`
                        <div class="cards" role="button" tabindex="0">

                            <img
                                src="${imagem}"
                                alt="Pôster de ${filme.nome}">

                            <h3 class="title-cards">
                                ${filme.nome}
                            </h3>

                            <p class="description-cards">
                                Nota TMDb: ${filme.notaTmdb ?? "Não disponível"}
                            </p>

                        </div>
                    `);

                    card.data("filme", filme);

                    areaCards.append(card);

                });

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                areaCards.html(
                    "<p>Não foi possível realizar a pesquisa.</p>"
                );

            }

        });

    });


    // ==================================================
    // ABRIR DETALHES DO FILME
    // ==================================================

    $(document).on("dblclick", ".cards", function () {

        abrirCard(this);

    });


    let ultimoCard = null;
    let tempoToque = 0;

    $(document).on("touchend", ".cards", function (event) {

        const agora = Date.now();

        if (
            ultimoCard === this &&
            agora - tempoToque < 350
        ) {

            event.preventDefault();

            abrirCard(this);

            ultimoCard = null;
            tempoToque = 0;

        } else {

            ultimoCard = this;
            tempoToque = agora;

        }

    });


    function abrirCard(card) {

        filmeSelecionado = $(card).data("filme");

        if (!filmeSelecionado) {
            return;
        }

        carregarPagina("detalhes", function () {

            const filme = filmeSelecionado;

            const imagem = filme.imagem
                ? `https://image.tmdb.org/t/p/w500${filme.imagem}`
                : "../img/CineSearch.png";

            $("#titulo").text(filme.nome);

            $("#poster").attr("src", imagem);

            $("#nota").text(
                "★ " + (filme.notaTmdb ?? "Não disponível") + " / 10"
            );

            $("#descricao").text(
                filme.description || "Descrição não disponível."
            );

            $("#data-lancamento").text(
                filme.dataLancamento || "Data não disponível."
            );

            $("#meta").text(
                filme.dataLancamento || ""
            );

        });

    }


    // ==================================================
    // ABRIR POPUP DE AVALIAÇÃO
    // ==================================================

    $(document).on("click", "#bntAvaliar", function (event) {

        event.stopPropagation();

        if (!filmeSelecionado || !filmeSelecionado.idFilme) {

            alert("Não foi possível identificar o filme.");
            return;

        }

        const modal = $("#modal");

        modal.load(
            "popupCards.php #popup-avaliacao",
            function (response, status, xhr) {

                if (status === "error") {

                    console.error(
                        "Erro ao carregar popup:",
                        xhr.status,
                        xhr.statusText
                    );

                    return;

                }

                modal.css("display", "flex");

            }
        );

    });


    // ==================================================
    // FECHAR POPUP
    // ==================================================

    $(document).on(
        "click",
        "#close-avaliacao, #cancelar",
        function (event) {

            event.stopPropagation();

            fecharAvaliacao();

        }
    );


    function fecharAvaliacao() {

        $("#modal")
            .css("display", "none")
            .empty();

    }


    // ==================================================
    // SELECIONAR NOTA
    // ==================================================

    $(document).on("click", "#modal .btn-avaliar", function (event) {

        event.stopPropagation();

        const notaSelecionada = Number($(this).val());

        $("#modal .btn-avaliar").each(function () {

            const valor = Number($(this).val());

            $(this).toggleClass(
                "selecionada",
                valor <= notaSelecionada
            );

        });

    });


    // ==================================================
    // CRIAR AVALIAÇÃO
    // ==================================================

    $(document).on("click", "#modal #enviar", function (event) {

        event.stopPropagation();

        let estrelas = 0;

        $("#modal .btn-avaliar.selecionada").each(function () {

            estrelas = Math.max(
                estrelas,
                Number($(this).val())
            );

        });

        if (estrelas === 0) {

            alert("Selecione uma nota para avaliar o filme.");
            return;

        }

        // Cada estrela equivale a 2 pontos.
        const nota = estrelas * 2;

        const comentario = $("#modal .input-comentario").val().trim();

        $.ajax({

            url: "../../backend/controller/avaliacao/criarAvaliacao.php",
            method: "POST",
            dataType: "json",

            data: {
                idFilme: filmeSelecionado.idFilme,
                nota: nota,
                comentario: comentario
            },

            success: function (resposta) {

                if (!resposta.sucesso) {

                    alert(resposta.mensagem);
                    return;

                }

                alert("Avaliação cadastrada com sucesso.");

                fecharAvaliacao();

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                alert("Não foi possível cadastrar a avaliação.");

            }

        });

    });


    // ==================================================
    // LISTAR AVALIAÇÕES DO USUÁRIO
    // ==================================================

    function carregarAvaliacoes() {

        const lista = $("#lista-avaliacoes");

        $("#avaliacoes-mensagem").text("Carregando avaliações...");

        lista.empty();

        $.ajax({

            url: "../../backend/controller/avaliacao/listarAvaliacoesPorUsuario.php",
            method: "GET",
            dataType: "json",

            success: function (resposta) {

                if (!resposta.sucesso) {

                    $("#avaliacoes-mensagem").text(
                        resposta.mensagem || "Não foi possível carregar as avaliações."
                    );

                    return;

                }

                const avaliacoes = resposta.avaliacoes || [];

                if (avaliacoes.length === 0) {

                    $("#avaliacoes-mensagem").text(
                        "Você ainda não realizou avaliações."
                    );

                    return;

                }

                $("#avaliacoes-mensagem").empty();

                avaliacoes.forEach(function (avaliacao) {

                    const id = avaliacao.id;
                    const idFilme = avaliacao.Filme_id;
                    const nota = avaliacao.nota;
                    const comentario = avaliacao.comentario || "";
                    const data = avaliacao.data_criacao || "";

                    const card = $(`
                        <article class="card-avaliacao"
                            data-id-avaliacao="${id}">

                            <h2 class="titulo-filme">
                                Filme #${idFilme}
                            </h2>

                            <span class="nota-avaliacao">
                                Nota: ${nota}/10
                            </span>

                            <p class="texto-avaliacao"></p>

                            <p class="data-avaliacao">
                                Avaliado em: ${data}
                            </p>

                            <div class="avaliacao-acoes">

                                <button
                                    type="button"
                                    class="btn-editar-avaliacao">
                                    Editar
                                </button>

                                <button
                                    type="button"
                                    class="btn-excluir-avaliacao">
                                    Excluir
                                </button>

                            </div>

                            <form class="form-editar-avaliacao" hidden>

                                <label>Nova nota</label>

                                <input
                                    type="number"
                                    name="nota"
                                    min="0"
                                    max="10"
                                    step="0.1"
                                    value="${nota}"
                                    required>

                                <label>Novo comentário</label>

                                <textarea
                                    name="comentario"
                                    maxlength="1000"></textarea>

                                <div class="avaliacao-acoes">

                                    <button type="submit">
                                        Salvar alterações
                                    </button>

                                    <button
                                        type="button"
                                        class="btn-cancelar-edicao">
                                        Cancelar
                                    </button>

                                </div>

                            </form>

                        </article>
                    `);

                    card.find(".texto-avaliacao").text(
                        comentario || "Nenhum comentário."
                    );

                    card.find("[name='comentario']").val(comentario);

                    lista.append(card);

                });

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                $("#avaliacoes-mensagem").text(
                    "Erro ao consultar suas avaliações."
                );

            }

        });

    }


    // Carrega as avaliações ao abrir a página.

    $(document).on("click", "#openComments", function () {

        carregarPagina("avaliacoes", function () {

            carregarAvaliacoes();

        });

    });


    // Também carrega quando a navegação usa data-pagina.

    $(document).on("click", "[data-pagina='avaliacoes']", function () {

        setTimeout(function () {

            carregarAvaliacoes();

        }, 300);

    });


    // ==================================================
    // ABRIR EDIÇÃO DE AVALIAÇÃO
    // ==================================================

    $(document).on("click", ".btn-editar-avaliacao", function () {

        const card = $(this).closest(".card-avaliacao");

        card.find(".form-editar-avaliacao").prop("hidden", false);

    });


    // ==================================================
    // CANCELAR EDIÇÃO
    // ==================================================

    $(document).on("click", ".btn-cancelar-edicao", function () {

        const card = $(this).closest(".card-avaliacao");

        card.find(".form-editar-avaliacao").prop("hidden", true);

    });


    // ==================================================
    // ATUALIZAR AVALIAÇÃO
    // ==================================================

    $(document).on("submit", ".form-editar-avaliacao", function (event) {

        event.preventDefault();

        const form = $(this);
        const card = form.closest(".card-avaliacao");

        const idAvaliacao = card.data("id-avaliacao");

        const nota = form.find("[name='nota']").val();

        const comentario = form.find("[name='comentario']").val().trim();

        if (
            nota === "" ||
            Number(nota) < 0 ||
            Number(nota) > 10
        ) {

            alert("Informe uma nota entre 0 e 10.");
            return;

        }

        $.ajax({

            url: "../../backend/controller/avaliacao/atualizarAvaliacao.php",
            method: "POST",
            dataType: "json",

            data: {
                idAvaliacao: idAvaliacao,
                nota: nota,
                comentario: comentario
            },

            success: function (resposta) {

                if (!resposta.sucesso) {

                    alert(resposta.mensagem);
                    return;

                }

                alert("Avaliação atualizada com sucesso.");

                carregarAvaliacoes();

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                alert("Não foi possível atualizar a avaliação.");

            }

        });

    });


    // ==================================================
    // EXCLUIR AVALIAÇÃO
    // ==================================================

    $(document).on("click", ".btn-excluir-avaliacao", function () {

        const card = $(this).closest(".card-avaliacao");

        const idAvaliacao = card.data("id-avaliacao");

        if (!confirm("Deseja realmente excluir esta avaliação?")) {
            return;
        }

        $.ajax({

            url: "../../backend/controller/avaliacao/deletarAvaliacao.php",
            method: "POST",
            dataType: "json",

            data: {
                idAvaliacao: idAvaliacao
            },

            success: function (resposta) {

                if (!resposta.sucesso) {

                    alert(resposta.mensagem);
                    return;

                }

                card.remove();

                if ($("#lista-avaliacoes .card-avaliacao").length === 0) {

                    $("#avaliacoes-mensagem").text(
                        "Você ainda não realizou avaliações."
                    );

                }

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                alert("Não foi possível excluir a avaliação.");

            }

        });

    });


    // ==================================================
    // VALIDAÇÃO DO PERFIL
    // ==================================================

    function validarCampoPerfil(field) {

        const input = $(field);

        const valor = input.val().trim();

        const valido = field.checkValidity() && valor !== "";

        input
            .toggleClass("is-valid", valido)
            .toggleClass("is-invalid", !valido);

        return valido;

    }


    $(document).on(
        "input blur",
        "#profile-name",
        function () {

            validarCampoPerfil(this);

        }
    );


    function validarSenhas() {

        const atual = $("#profile-current-password");
        const nova = $("#profile-new-password");
        const confirmar = $("#profile-confirm-password");

        const valorAtual = atual.val();
        const valorNova = nova.val();
        const valorConfirmar = confirmar.val();

        const desejaAlterarSenha =
            valorAtual !== "" ||
            valorNova !== "" ||
            valorConfirmar !== "";

        if (!desejaAlterarSenha) {

            [atual, nova, confirmar].forEach(function (input) {

                input.removeClass("is-valid is-invalid");

            });

            return true;

        }

        const atualValida = valorAtual.trim() !== "";

        const novaValida =
            valorNova.length >= 8 &&
            valorNova !== valorAtual;

        const confirmacaoValida =
            valorConfirmar !== "" &&
            valorConfirmar === valorNova;

        atual
            .toggleClass("is-valid", atualValida)
            .toggleClass("is-invalid", !atualValida);

        nova
            .toggleClass("is-valid", novaValida)
            .toggleClass("is-invalid", !novaValida);

        confirmar
            .toggleClass("is-valid", confirmacaoValida)
            .toggleClass("is-invalid", !confirmacaoValida);

        return atualValida && novaValida && confirmacaoValida;

    }


    $(document).on(
        "input blur",
        "#profile-current-password, #profile-new-password, #profile-confirm-password",
        function () {

            validarSenhas();

        }
    );


    $(document).on("submit", "#profile-update-form", function (event) {

        const nome = $("#profile-name");

        const nomeValido = validarCampoPerfil(nome[0]);

        const senhasValidas = validarSenhas();

        if (!nomeValido || !senhasValidas) {

            event.preventDefault();

            $(this)
                .find(".is-invalid")
                .first()
                .trigger("focus");

        }

    });


    $(document).on("submit", "#profile-delete-form", function (event) {

        const senha = $("#profile-delete-password");

        if (senha.val().trim() === "") {

            event.preventDefault();

            senha
                .addClass("is-invalid")
                .trigger("focus");

        }

    });


    // ==================================================
    // LOGIN E CADASTRO
    // ==================================================

    $(document).on("click", "#Login-button", function (event) {

        event.preventDefault();

        window.location.href = "login.php";

    });


    $(document).on("click", "#createAccount-button", function (event) {

        event.preventDefault();

        window.location.href = "createAccount.php";

    });

});
