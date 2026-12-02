
$(document).ready(function () {

    const containerMain = $("#Container-main");

    let filmeSelecionado = null;
    let paginaAvaliacoesAtual = 1;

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
        },

        historico: {
            url: "historico.php",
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
            historico: "../css/historico.css",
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

                    console.error(
                        "Erro ao carregar página:",
                        xhr.status,
                        xhr.statusText
                    );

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

        const pagina = $(this).data("pagina");

        carregarPagina(pagina, function () {

            if (pagina === "avaliacoes") {
                carregarAvaliacoes();
            }

            if (pagina === "historico") {
                carregarHistorico(1);
            }

        });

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

    $(document).on(
        "submit",
        "#form-pesquisa-filme",
        function (event) {

            event.preventDefault();

            const termo = (
                $(this).find("input[name='termo']").val() || ""
            ).trim();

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

                    if (!resposta || !resposta.sucesso) {

                        areaCards.text(
                            resposta?.mensagem || "Não foi possível pesquisar filmes."
                        );

                        return;

                    }

                    if (
                        !Array.isArray(resposta.filmes) ||
                        resposta.filmes.length === 0
                    ) {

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
                                    alt="Pôster de filme">

                                <h3 class="title-cards"></h3>

                                <p class="description-cards"></p>

                            </div>
                        `);

                        card.find(".title-cards").text(
                            filme.nome || "Título indisponível"
                        );

                        card.find(".description-cards").text(
                            "Nota TMDb: " +
                            (filme.notaTmdb ?? "Não disponível")
                        );

                        card.data("filme", filme);

                        areaCards.append(card);

                    });

                },

                error: function (xhr) {

                    console.error(
                        "Erro na pesquisa:",
                        xhr.status,
                        xhr.responseText
                    );

                    areaCards.html(
                        "<p>Não foi possível realizar a pesquisa.</p>"
                    );

                }

            });

        }
    );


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

        if (!filmeSelecionado) return;

        carregarPagina("detalhes", function () {

            const filme = filmeSelecionado;

            const imagem = filme.imagem
                ? `https://image.tmdb.org/t/p/w500${filme.imagem}`
                : "../img/CineSearch.png";

            $("#titulo").text(filme.nome);
            $("#poster").attr("src", imagem);
            $("#nota").text("★ " + (filme.notaTmdb ?? "Não disponível") + " / 10");
            $("#descricao").text(filme.description || "Descrição não disponível.");
            $("#data-lancamento").text(filme.dataLancamento || "Data não disponível.");
            $("#meta").text(filme.dataLancamento || "");

            $("#generos").text("Carregando gêneros...");

            $.ajax({

                url: "../../backend/controller/filme/buscarFilmePorId.php",
                method: "POST",
                dataType: "json",

                data: {
                    idTmdb: filme.idTmdb
                },

                success: function (resposta) {

                    if (!resposta.sucesso || !resposta.filme) {
                        $("#generos").text("Gêneros não disponíveis.");
                        return;
                    }

                    const generos = resposta.filme.genres;

                    $("#generos").empty();

                    if (!Array.isArray(generos) || generos.length === 0) {
                        $("#generos").text("Gêneros não disponíveis.");
                        return;
                    }

                    generos.forEach(function (genero) {

                        $("<span>")
                            .addClass("badge bg-secondary")
                            .text(genero.name)
                            .appendTo("#generos");

                    });

                },

                error: function (xhr, status, erro) {

                    console.error("Erro ao buscar detalhes do filme:", erro);
                    console.error(xhr.responseText);

                    $("#generos").text("Não foi possível carregar os gêneros.");

                }

            });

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

        const nota = estrelas * 2;

        const comentario = (
            $("#modal .input-comentario").val() || ""
        ).trim();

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
    // LISTAR AVALIAÇÕES DO USUÁRIO COM PAGINAÇÃO
    // ==================================================

    function carregarAvaliacoes(pagina = 1) {

        const lista = $("#lista-avaliacoes");
        const paginacao = $("#paginacao-avaliacoes");

        paginaAvaliacoesAtual = pagina;

        $("#avaliacoes-mensagem").text("Carregando avaliações...");

        lista.empty();
        paginacao.empty();

        $.ajax({

            url: "../../backend/controller/avaliacao/listarAvaliacaoPorUsuario.php",
            method: "GET",
            dataType: "json",

            data: {
                pagina: pagina
            },

            success: function (resposta) {

                if (!resposta.sucesso) {

                    $("#avaliacoes-mensagem").text(
                        resposta.mensagem || "Não foi possível carregar as avaliações."
                    );

                    return;

                }

                const avaliacoes = resposta.avaliacoes || [];

                paginaAvaliacoesAtual = resposta.paginaAtual;

                if (avaliacoes.length === 0) {

                    $("#avaliacoes-mensagem").text(
                        "Você ainda não realizou avaliações."
                    );

                    return;

                }

                $("#avaliacoes-mensagem").text(
                    "Você possui " + resposta.totalAvaliacoes + " avaliações."
                );

                avaliacoes.forEach(function (avaliacao) {

                    const id = avaliacao.id;
                    const idFilme = avaliacao.Filme_id;
                    const nota = avaliacao.nota;
                    const comentario = avaliacao.comentario || "";
                    const data = avaliacao.data_criacao || "";

                    const card = $(`
                        <article class="card-avaliacao"
                            data-id-avaliacao="${id}">

                            <h2 class="titulo-filme"></h2>

                            <span class="nota-avaliacao"></span>

                            <p class="texto-avaliacao"></p>

                            <p class="data-avaliacao"></p>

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

                    card.find(".titulo-filme").text(
                        "Filme #" + idFilme
                    );

                    card.find(".nota-avaliacao").text(
                        "Nota: " + nota + "/10"
                    );

                    card.find(".texto-avaliacao").text(
                        comentario || "Nenhum comentário."
                    );

                    card.find(".data-avaliacao").text(
                        "Avaliado em: " + data
                    );

                    card.find("[name='nota']").val(nota);

                    card.find("[name='comentario']").val(comentario);

                    lista.append(card);

                });

                if (resposta.totalPaginas > 1) {

                    const anterior = $("<button>")
                        .attr("type", "button")
                        .addClass("btn btn-secondary btn-pagina-avaliacoes")
                        .text("Anterior")
                        .prop("disabled", resposta.paginaAtual === 1)
                        .attr("data-pagina", resposta.paginaAtual - 1);

                    paginacao.append(anterior);

                    for (let i = 1; i <= resposta.totalPaginas; i++) {

                        const botao = $("<button>")
                            .attr("type", "button")
                            .addClass("btn btn-pagina-avaliacoes")
                            .toggleClass(
                                "btn-primary",
                                i === resposta.paginaAtual
                            )
                            .toggleClass(
                                "btn-outline-primary",
                                i !== resposta.paginaAtual
                            )
                            .text(i)
                            .attr("data-pagina", i);

                        paginacao.append(botao);

                    }

                    const proxima = $("<button>")
                        .attr("type", "button")
                        .addClass("btn btn-secondary btn-pagina-avaliacoes")
                        .text("Próxima")
                        .prop(
                            "disabled",
                            resposta.paginaAtual === resposta.totalPaginas
                        )
                        .attr("data-pagina", resposta.paginaAtual + 1);

                    paginacao.append(proxima);

                }

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                $("#avaliacoes-mensagem").text(
                    "Erro ao consultar suas avaliações."
                );

            }

        });

    }


    // ==================================================
    // NAVEGAR ENTRE PÁGINAS DE AVALIAÇÕES
    // ==================================================

    $(document).on("click", ".btn-pagina-avaliacoes", function () {

        const pagina = Number($(this).attr("data-pagina"));

        if (pagina > 0) {
            carregarAvaliacoes(pagina);
        }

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

        const comentario = (
            form.find("[name='comentario']").val() || ""
        ).trim();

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

                carregarAvaliacoes(paginaAvaliacoesAtual);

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

                carregarAvaliacoes(paginaAvaliacoesAtual);

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                alert("Não foi possível excluir a avaliação.");

            }

        });

    });


    // ==================================================
    // HISTÓRICO DE PESQUISAS
    // ==================================================

    function carregarHistorico(pagina = 1) {

        const lista = $("#lista-historico");
        const paginacao = $("#paginacao-historico");
        const mensagem = $("#historico-mensagem");

        lista.empty();
        paginacao.empty();

        mensagem.text("Carregando histórico...");

        $.ajax({

            url: "../../backend/controller/historico/readHistoricoPorUsuario.php",
            method: "GET",
            dataType: "json",

            data: {
                pagina: pagina
            },

            success: function (resposta) {

                if (!resposta.sucesso) {

                    mensagem.text(
                        resposta.mensagem || "Não foi possível carregar o histórico."
                    );

                    return;

                }

                const historicos = resposta.historicos || [];

                if (historicos.length === 0) {

                    mensagem.text("Você ainda não realizou pesquisas.");
                    return;

                }

                mensagem.text(
                    "Você possui " + resposta.totalHistoricos + " pesquisas."
                );

                historicos.forEach(function (historico) {

                    const item = $("<article>")
                        .addClass("item-historico");

                    const termo = $("<h3>")
                        .text(historico.termo);

                    const data = $("<p>")
                        .text(
                            "Pesquisado em: " +
                            historico.data_pesquisa
                        );

                    item.append(termo, data);

                    lista.append(item);

                });

                if (resposta.totalPaginas > 1) {

                    const anterior = $("<button>")
                        .attr("type", "button")
                        .addClass("btn btn-secondary")
                        .text("Anterior")
                        .prop("disabled", resposta.paginaAtual === 1)
                        .on("click", function () {

                            carregarHistorico(resposta.paginaAtual - 1);

                        });

                    paginacao.append(anterior);

                    for (
                        let i = 1;
                        i <= resposta.totalPaginas;
                        i++
                    ) {

                        const botao = $("<button>")
                            .attr("type", "button")
                            .addClass("btn")
                            .toggleClass(
                                "btn-primary",
                                i === resposta.paginaAtual
                            )
                            .toggleClass(
                                "btn-outline-primary",
                                i !== resposta.paginaAtual
                            )
                            .text(i)
                            .on("click", function () {

                                carregarHistorico(i);

                            });

                        paginacao.append(botao);

                    }

                    const proxima = $("<button>")
                        .attr("type", "button")
                        .addClass("btn btn-secondary")
                        .text("Próxima")
                        .prop(
                            "disabled",
                            resposta.paginaAtual === resposta.totalPaginas
                        )
                        .on("click", function () {

                            carregarHistorico(resposta.paginaAtual + 1);

                        });

                    paginacao.append(proxima);

                }

            },

            error: function (xhr) {

                console.error(
                    "Erro ao consultar histórico:",
                    xhr.status,
                    xhr.responseText
                );

                mensagem.text("Erro ao consultar o histórico.");

            }

        });

    }


    // ==================================================
    // LIMPAR HISTÓRICO
    // ==================================================

    $(document).on("click", "#btn-excluir-historico", function () {

        if (!confirm("Deseja realmente excluir todo o seu histórico?")) {
            return;
        }

        const botao = $(this);

        botao.prop("disabled", true);

        $.ajax({

            url: "../../backend/controller/historico/excluirHistoricoPorUsuario.php",
            method: "POST",
            dataType: "json",

            success: function (resposta) {

                $("#historico-mensagem").text(
                    resposta.mensagem || "Operação concluída."
                );

                if (resposta.sucesso) {
                    carregarHistorico(1);
                }

            },

            error: function (xhr) {

                console.error(
                    "Erro ao limpar histórico:",
                    xhr.status,
                    xhr.responseText
                );

                $("#historico-mensagem").text(
                    xhr.responseJSON?.mensagem ||
                    "Não foi possível limpar o histórico."
                );

            },

            complete: function () {

                botao.prop("disabled", false);

            }

        });

    });


    // ==================================================
    // VALIDAÇÃO DO PERFIL
    // ==================================================

    function validarCampoPerfil(field) {

        if (!field) {
            return false;
        }

        const input = $(field);

        const valor = (input.val() || "").trim();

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

        const valorAtual = atual.val() || "";
        const valorNova = nova.val() || "";
        const valorConfirmar = confirmar.val() || "";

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

        if ((senha.val() || "").trim() === "") {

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


    // ==================================================
    // LOGOUT
    // ==================================================

    document.addEventListener("click", async function (event) {

        const botao = event.target.closest("#logout-button");

        if (!botao) {
            return;
        }

        botao.disabled = true;

        try {

            const resposta = await fetch(
                "/backend/controller/usuario/logoutUsuario.php",
                {
                    method: "POST",
                    credentials: "same-origin"
                }
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(resultado.mensagem);
            }

            window.location.href = "login.php";

        } catch (erro) {

            console.error("Erro ao realizar logout:", erro);

            alert("Não foi possível sair da conta.");

            botao.disabled = false;
        }

    });

});
