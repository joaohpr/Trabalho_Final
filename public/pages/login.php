
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/login.css">

    <title>Login - CineSearch</title>
</head>

<body>

    <div id="continerGlobal">

        <header id="barraVertical">

            <div id="CineSearch">
                CineSearch
            </div>

        </header>

        <main id="containerConteudo">

            <section id="Login">

                <form id="formLogin" method="POST">

                    <h1 id="textLogin">
                        Login
                    </h1>

                    <div id="login-feedback"></div>

                    <div class="divInput">

                        <label for="inputEmail" class="labelInput">
                            Username
                        </label>

                        <input
                            type="email"
                            id="inputEmail"
                            class="inputs"
                            placeholder="Your email"
                            autocomplete="email"
                            name="emailUser"
                            required>

                    </div>

                    <div class="divInput">

                        <label for="inputPassword" class="labelInput">
                            Password
                        </label>

                        <input
                            type="password"
                            id="inputPassword"
                            class="inputs"
                            placeholder="Password"
                            autocomplete="current-password"
                            name="password"
                            required>

                    </div>

                    <button type="submit" id="buttonLogin">
                        Entrar
                    </button>

                    <p id="createAccount">

                        Don't have an account?

                        <a href="createAccount.php" id="ancoraCreateAccount">
                            Create your Account
                        </a>

                    </p>

                </form>

            </section>

        </main>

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
    <script src="../js/login.js"></script>

</body>

</html>
