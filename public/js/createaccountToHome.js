
$(document).ready(function () {

    $("#formCreateAccount").submit(function (evento) {

        evento.preventDefault();

        const formulario = $(this);

        const username = $("#username").val().trim();
        const email = $("#email").val().trim();
        const password = $("#password").val();
        const confirmPassword = $("#confirm-password").val();

        const feedback = $("#create-account-feedback");
        const botao = $("#buttonCreateAccount");

        feedback.text("");

        if (username === "" || email === "" || password === "" || confirmPassword === "") {
            feedback.text("Preencha todos os campos.");
            return;
        }

        if (password.length < 8) {
            feedback.text("A senha deve possuir pelo menos 8 caracteres.");
            return;
        }

        if (password !== confirmPassword) {
            feedback.text("As senhas não são iguais.");
            return;
        }

        botao.prop("disabled", true);

        $.ajax({
            url: "../../backend/controller/usuario/cadastrarUsuario.php",
            method: "POST",
            data: formulario.serialize(),
            dataType: "json",

            success: function (resposta) {

                feedback.text(resposta.mensagem);

                if (resposta.sucesso) {
                    window.location.href = "home.php";
                }

            },

            error: function (xhr) {

                const resposta = xhr.responseJSON;

                feedback.text(
                    resposta?.mensagem || "Não foi possível realizar o cadastro."
                );

            },

            complete: function () {
                botao.prop("disabled", false);
            }

        });

    });

});
