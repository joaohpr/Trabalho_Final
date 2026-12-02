<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;

if (!$usuario) {
    header("Location: login.php");
    exit;
}

$nome = htmlspecialchars($usuario['nome'] ?? '', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($usuario['email'] ?? '', ENT_QUOTES, 'UTF-8');

?>

<div id="profile-window">

    <div class="profile-header">

        <h2>Meu perfil</h2>

        <div class="d-flex gap-2">

            <button
                type="button"
                id="btn-voltar-home"
                class="btn btn-outline-primary">
                <i class="bi bi-house"></i>
                Home
            </button>

            <button
                type="button"
                id="logout-button"
                class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i>
                Sair da conta
            </button>

        </div>

    </div>

    <div class="profile-content">

        <div id="profile-feedback" class="mb-3" role="alert"></div>

        <!-- INFORMAÇÕES DO USUÁRIO -->

        <section class="profile-section">

            <h3>Informações pessoais</h3>

            <div class="mb-3">

                <label for="profile-email" class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    id="profile-email"
                    class="form-control"
                    value="<?= $email ?>"
                    readonly>

            </div>

            <!-- ALTERAR NOME -->

            <form
                id="profile-name-form"
                action="../../backend/controller/usuario/atualizarUsuario.php"
                method="POST">

                <input
                    type="hidden"
                    name="acao"
                    value="atualizarNome">

                <div class="mb-3">

                    <label for="profile-name" class="form-label">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="profile-name"
                        name="nome"
                        class="form-control"
                        value="<?= $nome ?>"
                        maxlength="100"
                        required>

                </div>

                <button
                    type="submit"
                    id="profile-name-button"
                    class="btn btn-primary">
                    Salvar nome
                </button>

            </form>

        </section>

        <hr>

        <!-- ALTERAR SENHA -->

        <section class="profile-section">

            <h3>Alterar senha</h3>

            <form
                id="profile-password-form"
                action="../../backend/controller/usuario/atualizarUsuario.php"
                method="POST">

                <input
                    type="hidden"
                    name="acao"
                    value="atualizarSenha">

                <div class="mb-3">

                    <label for="profile-current-password" class="form-label">
                        Senha atual
                    </label>

                    <input
                        type="password"
                        id="profile-current-password"
                        name="senhaAtual"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label for="profile-new-password" class="form-label">
                        Nova senha
                    </label>

                    <input
                        type="password"
                        id="profile-new-password"
                        name="novaSenha"
                        class="form-control"
                        minlength="8"
                        required>

                </div>

                <div class="mb-3">

                    <label for="profile-confirm-password" class="form-label">
                        Confirmar nova senha
                    </label>

                    <input
                        type="password"
                        id="profile-confirm-password"
                        name="confirmarSenha"
                        class="form-control"
                        minlength="8"
                        required>

                </div>

                <button
                    type="submit"
                    id="profile-password-button"
                    class="btn btn-primary">
                    Alterar senha
                </button>

            </form>

        </section>

        <hr>

        <!-- EXCLUIR CONTA -->

        <section class="profile-section">

            <h3>Excluir conta</h3>

            <form
                id="profile-delete-form"
                action="../../backend/controller/usuario/deletarUsuario.php"
                method="POST">

                <input
                    type="hidden"
                    name="acao"
                    value="excluirUsuario">

                <div class="mb-3">

                    <label for="profile-delete-password" class="form-label">
                        Confirme sua senha
                    </label>

                    <input
                        type="password"
                        id="profile-delete-password"
                        name="senha"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    class="btn btn-danger">
                    Excluir conta
                </button>

            </form>

        </section>

    </div>

</div>