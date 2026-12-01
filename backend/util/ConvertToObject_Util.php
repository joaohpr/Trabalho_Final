
<?php

require_once __DIR__ . "/../model/Avaliacao.php";
require_once __DIR__ . "/../model/Filme.php";
require_once __DIR__ . "/../model/Genero.php";
require_once __DIR__ . "/../model/Genero_Filme.php";
require_once __DIR__ . "/../model/Historico_Pesquisa.php";
require_once __DIR__ . "/../model/Usuario.php";


class ConvertToObject_Util
{

    public function convertToAvaliacao(
        $comentario,
        $data_criacao,
        $nota,
        Usuario $usuario_id,
        Filme $filme_id
    ) {

        return new Avaliacao(
            $usuario_id,
            $filme_id,
            $nota,
            $comentario,
            $data_criacao,
            null
        );

    }


    public function convertToFilme(
        $nome,
        $idTmdb,
        $notaTmdb,
        $description,
        $dataLancamento,
        $imagem
    ) {

        return new Filme(
            $nome,
            $idTmdb,
            $notaTmdb,
            $description,
            $dataLancamento,
            $imagem
        );

    }


    public function convertToGenero_Filme($idGenero, $idFilme)
    {

        return new Genero_Filme(
            $idGenero,
            $idFilme
        );

    }


    public function convertToGenero($idGenero, $nome, $descricao)
    {

        return new Genero(
            $idGenero,
            $nome,
            $descricao
        );

    }


    public function convertToHistorico_Pesquisa(
        $idHistoricoPesquisa,
        $termo,
        $dataPesquisa,
        Filme $filme,
        Usuario $usuario
    ) {

        return new Historico_Pesquisa(
            $idHistoricoPesquisa,
            $termo,
            $dataPesquisa,
            $filme,
            $usuario
        );

    }


    public function convertToUsuario($idUsuario, $nome, $email, $senha)
    {

        return new Usuario(
            $idUsuario,
            $nome,
            $email,
            $senha
        );

    }

}

?>
