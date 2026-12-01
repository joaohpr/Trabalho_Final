
$(document).ready(function () {

    // ==================================================
    // ELEMENTOS
    // ==================================================

    const feedback = $("#profile-feedback");


    // ==================================================
    // MENSAGENS
    // ==================================================

    function mostrarMensagem(mensagem, sucesso) {

        feedback
            .removeClass("text-success text-danger")
            .addClass(sucesso ? "text-success" : "text-danger")
            .text(mensagem);

    }


    // ==================================================
    // ENVIO AJAX
    // ==================================================

    function enviarFormulario(formulario, botao, url, callback) {

        const dados = formulario.serialize();

        botao.prop("disabled", true);

        $.ajax({

            url: url,
            method: "POST",
            data: dados,
            dataType: "json",

            success: function (resposta) {

                mostrarMensagem(
                    resposta.mensagem,
                    resposta.sucesso
                );

                if (!resposta.sucesso) {
                    return;
                }

                if (callback) {
                    callback(resposta);
                }

            },

            error: function (xhr) {

                const mensagem =
                    xhr.responseJSON?.mensagem ||
                    "Não foi possível processar a solicitação.";

                mostrarMensagem(mensagem, false);

            },

            complete: function () {

                botao.prop("disabled", false);

            }

        });

    }


    // ==================================================
    // ALTERAR NOME
    // ==================================================

    $(document).on("submit", "#profile-name-form", function (event) {

        event.preventDefault();

        const formulario = $(this);

        if (!formulario[0].checkValidity()) {
            formulario[0].reportValidity();
            return;
        }

        enviarFormulario(
            formulario,
            formulario.find("button[type='submit']"),
            "../../backend/controller/usuario/atualizarUsuario.php",

            function (resposta) {

                $("#profile-name").val(resposta.nome);

            }
        );

    });


    // ==================================================
    // ALTERAR SENHA
    // ==================================================

    $(document).on("submit", "#profile-password-form", function (event) {

        event.preventDefault();

        const formulario = $(this);

        const novaSenha = $("#profile-new-password").val();
        const confirmarSenha = $("#profile-confirm-password").val();

        if (!formulario[0].checkValidity()) {
            formulario[0].reportValidity();
            return;
        }

        if (novaSenha !== confirmarSenha) {

            mostrarMensagem("As senhas não coincidem.", false);

            return;

        }

        enviarFormulario(
            formulario,
            formulario.find("button[type='submit']"),
            "../../backend/controller/usuario/atualizarUsuario.php",

            function () {

                formulario[0].reset();

            }
        );

    });


    // ==================================================
    // EXCLUIR CONTA
    // ==================================================

    $(document).on("submit", "#profile-delete-form", function (event) {

        event.preventDefault();

        const formulario = $(this);

        if (!confirm("Deseja realmente excluir sua conta? Essa ação não pode ser desfeita.")) {
            return;
        }

        enviarFormulario(
            formulario,
            formulario.find("button[type='submit']"),
            "../../backend/controller/usuario/deletarUsuario.php",

            function () {

                window.location.href = "login.php";

            }
        );

    });

});
