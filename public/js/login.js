
$(document).ready(function () {

    $("#formLogin").submit(function (evento) {

        evento.preventDefault();

        const formulario = $(this);

        const email = $("#inputEmail").val().trim();
        const senha = $("#inputPassword").val();

        const feedback = $("#login-feedback");
        const botao = $("#buttonLogin");

        $("#inputEmail").removeClass("is-valid is-invalid");
        $("#inputPassword").removeClass("is-valid is-invalid");

        feedback.text("");

        if (email === "" || senha === "") {

            if (email === "") {
                $("#inputEmail").addClass("is-invalid");
            }

            if (senha === "") {
                $("#inputPassword").addClass("is-invalid");
            }

            feedback.text("Preencha todos os campos.");
            return;
        }

        botao.prop("disabled", true);

        $.ajax({

            url: "../../backend/controller/usuario/loginUsuario.php",
            method: "POST",

            data: {
                emailUser: email,
                password: senha
            },

            dataType: "json",

            success: function (resposta) {

                feedback.text(resposta.mensagem);

                if (resposta.sucesso) {
                    window.location.href = "home.php";
                } else {
                    $("#inputEmail").addClass("is-invalid");
                    $("#inputPassword").addClass("is-invalid");
                }

            },

            error: function (xhr) {

                const resposta = xhr.responseJSON;

                feedback.text(
                    resposta?.mensagem || "Não foi possível realizar o login."
                );

            },

            complete: function () {
                botao.prop("disabled", false);
            }

        });

    });

});
