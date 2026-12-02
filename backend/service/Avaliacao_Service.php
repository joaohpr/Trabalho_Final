
<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repository/Avaliacao_Repository.php";
require_once __DIR__ . "/../model/Avaliacao.php";
require_once __DIR__ . "/../model/Usuario.php";
require_once __DIR__ . "/../model/Filme.php";

class Avaliacao_Service
{
    private Avaliacao_Repository $avaliacao_repository;

    public function __construct()
    {
        global $conexao;

        $this->avaliacao_repository = new Avaliacao_Repository($conexao);
    }


    // Cadastrar avaliação
    public function cadastrarAvaliacao(Avaliacao $avaliacao)
    {
        if (!$this->validarAvaliacao($avaliacao)) {
            return false;
        }

        return $this->avaliacao_repository->insertAvaliacao($avaliacao);
    }


    // Buscar avaliação por ID
    public function findAvaliacaoById(Avaliacao $avaliacao)
    {
        $idAvaliacao = $avaliacao->getId();

        if ($idAvaliacao === null || $idAvaliacao <= 0) {
            return false;
        }

        return $this->avaliacao_repository->findAvaliacaoById($idAvaliacao);
    }


    // Buscar avaliações de um usuário
    public function findAvaliacaoByUsuario(Usuario $usuario)
    {
        $idUsuario = $usuario->getIdUsuario();

        if ($idUsuario === null || $idUsuario <= 0) {
            return false;
        }

        return $this->avaliacao_repository->findAvaliacaoByUsuario($idUsuario);
    }


    // Buscar avaliações de um usuário com paginação
    public function findAvaliacaoByUsuarioPaginada(
        Usuario $usuario,
        $pagina,
        $limite = 5
    ) {
        $idUsuario = $usuario->getIdUsuario();

        if ($idUsuario === null || $idUsuario <= 0) {
            return false;
        }

        if (
            !is_numeric($pagina) ||
            !is_numeric($limite) ||
            (int) $pagina < 1 ||
            (int) $limite < 1
        ) {
            return false;
        }

        $pagina = (int) $pagina;
        $limite = (int) $limite;

        // Conta o total de avaliações do usuário
        $totalAvaliacoes = $this->avaliacao_repository
            ->countAvaliacaoByUsuario($idUsuario);

        // Calcula a quantidade real de páginas
        $totalPaginas = (int) ceil($totalAvaliacoes / $limite);

        // Ajusta a página caso ela deixe de existir
        if ($totalPaginas > 0 && $pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }

        // Quando não existem avaliações, utiliza a página 1
        if ($totalPaginas === 0) {
            $pagina = 1;
        }

        // Calcula quantos registros devem ser ignorados
        $offset = ($pagina - 1) * $limite;

        // Busca as avaliações da página solicitada
        $avaliacoes = $this->avaliacao_repository
            ->findAvaliacaoByUsuarioPaginada(
                $idUsuario,
                $limite,
                $offset
            );

        return [
            "avaliacoes" => $avaliacoes,
            "paginaAtual" => $pagina,
            "totalPaginas" => $totalPaginas,
            "totalAvaliacoes" => $totalAvaliacoes
        ];
    }


    // Buscar avaliações de um filme
    public function findAvaliacaoByFilme(Filme $filme)
    {
        $idFilme = $filme->getIdFilme();

        if ($idFilme === null || $idFilme <= 0) {
            return false;
        }

        return $this->avaliacao_repository->findAvaliacaoByFilme($idFilme);
    }


    // Buscar avaliação de um usuário em um filme
    public function findAvaliacaoByUsuarioFilme(
        Usuario $usuario,
        Filme $filme
    ) {
        if (!$usuario instanceof Usuario || !$filme instanceof Filme) {
            return false;
        }

        $idUsuario = $usuario->getIdUsuario();
        $idFilme = $filme->getIdFilme();

        if (
            $idUsuario === null || $idUsuario <= 0 ||
            $idFilme === null || $idFilme <= 0
        ) {
            return false;
        }

        return $this->avaliacao_repository
            ->findAvaliacaoByUsuarioFilme($idUsuario, $idFilme);
    }


    // Atualizar avaliação
    public function updateAvaliacao(Avaliacao $avaliacao)
    {
        if (!$this->validarAvaliacao($avaliacao)) {
            return false;
        }

        return $this->avaliacao_repository->updateAvaliacao($avaliacao);
    }


    // Excluir avaliação
    public function deleteAvaliacao(Avaliacao $avaliacao)
    {
        $idAvaliacao = $avaliacao->getId();

        if ($idAvaliacao === null || $idAvaliacao <= 0) {
            return false;
        }

        return $this->avaliacao_repository->deleteAvaliacao($idAvaliacao);
    }


    // Validar avaliação
    public function validarAvaliacao(Avaliacao $avaliacao)
    {
        if (
            !$avaliacao->getUsuario() instanceof Usuario ||
            !$avaliacao->getFilme() instanceof Filme
        ) {
            return false;
        }

        if (
            $avaliacao->getNota() === null ||
            $avaliacao->getNota() < 0 ||
            $avaliacao->getNota() > 10
        ) {
            return false;
        }

        return true;
    }
}

?>
