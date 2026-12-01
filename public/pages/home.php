
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home | CineSearch</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/avaliacoes.css">
    <link rel="stylesheet" href="../css/popupCards.css">
    <link rel="stylesheet" href="../css/windowCards.css">
    <link rel="stylesheet" href="../css/windowProfile.css">
    <link rel="stylesheet" href="../css/windowMenu.css">
</head>

<body>

    <div id="Global" class="container-fluid">

        <div id="side-Bar" class="container-fluid">

            <div id="options-sidebar">

                <button
                    class="button-sideBar"
                    id="openProfile"
                    type="button"
                    title="Perfil">

                    <i class="fa-solid fa-user-tie"></i>

                </button>

                <button
                    class="button-sideBar"
                    id="openComments"
                    type="button"
                    title="Minhas avaliações"
                    data-pagina="avaliacoes">

                    <i class="fa-solid fa-comments"></i>

                </button>

            </div>

        </div>

        <div id="Container-main" class="container-fluid">

            <div id="header">

                <header id="TextHeader" class="headers">
                    Welcome to the Home Page
                </header>

            </div>

            <div id="header-options">

                <form
                    id="form-pesquisa-filme"
                    action=""
                    method="POST">

                    <div id="Search-bar">

                        <input
                            type="search"
                            name="termo"
                            class="inputs"
                            placeholder="Search..."
                            required>

                        <button
                            type="submit"
                            class="search-button">

                            <i class="fa-solid fa-magnifying-glass"></i>

                        </button>

                    </div>

                </form>

                <div id="header-buttons">

                    <button
                        id="Login-button"
                        class="button-header"
                        type="button">

                        Log in

                    </button>

                    <button
                        id="createAccount-button"
                        class="button-header"
                        type="button">

                        Create your account

                    </button>

                </div>

            </div>

            <div id="CardsZone"></div>

            <div id="recommendation-bar">

                <div id="header-recommendation">

                    <header class="headers" id="header-recommended">
                        Recommended for You
                    </header>

                </div>

                <div id="cards-row"></div>

            </div>

            <footer id="footer">

                <p>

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

    </div>

    <script src="../js/lib/jquery-4.0.0.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../js/home.js"></script>

</body>

</html>
