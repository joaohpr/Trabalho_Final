
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/createAccount.css">

    <title>Create Account</title>
</head>

<body>

    <div id="global-container">

        <div id="container">

            <header id="textHeader">
                Create Account
            </header>

            <!-- MENSAGENS -->
            <div id="create-account-feedback"></div>

            <form
                id="formCreateAccount"
                method="POST"
                name="cadastro">

                <div id="input-container">

                    <div class="row-input">

                        <div class="box-input">

                            <label for="username" class="label-input">
                                Username
                            </label>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="inputs"
                                placeholder="Username"
                                maxlength="100"
                                required>

                        </div>

                        <div class="box-input">

                            <label for="email" class="label-input">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="inputs"
                                placeholder="Email"
                                required>

                        </div>

                    </div>

                    <div class="row-input">

                        <div class="box-input">

                            <label for="password" class="label-input">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="inputs"
                                placeholder="Password"
                                minlength="8"
                                required>

                        </div>

                        <div class="box-input">

                            <label for="confirm-password" class="label-input">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                id="confirm-password"
                                name="confirm-password"
                                class="inputs"
                                placeholder="Confirm Password"
                                minlength="8"
                                required>

                        </div>

                    </div>

                    <div class="row-btn">

                        <button
                            type="submit"
                            id="buttonCreateAccount"
                            class="buttons">
                            Create Account
                        </button>

                    </div>

                </div>

            </form>

        </div>

        <footer id="rodape">

            <p id="textRodape">

                &copy; 2026 Your Company. All rights reserved.

                <a
                    class="knowMore-ancora"
                    href="https://github.com/joaohpr/Trabalho_Final"
                    target="_blank"
                    rel="noopener noreferrer">
                    Know More
                </a>

            </p>

        </footer>

    </div>

    <script src="../js/lib/jquery-4.0.0.js"></script>
    <script src="../js/createaccountToHome.js"></script>

</body>

</html>
