
<?php

require_once __DIR__ . "/Usuario.php";
require_once __DIR__ . "/Filme.php";

class Historico_Pesquisa
{
    private $idHistoricoPesquisa;
    private string $termo;
    private string $dataPesquisa;
    private Filme $filme;
    private Usuario $usuario;

    public function __construct(
        $idHistoricoPesquisa,
        string $termo,
        string $dataPesquisa,
        Filme $filme,
        Usuario $usuario
    ) {
        $this->idHistoricoPesquisa = $idHistoricoPesquisa;
        $this->termo = $termo;
        $this->dataPesquisa = $dataPesquisa;
        $this->filme = $filme;
        $this->usuario = $usuario;
    }

    // Getter e Setter idHistoricoPesquisa
    public function getIdHistoricoPesquisa()
    {
        return $this->idHistoricoPesquisa;
    }

    public function setIdHistoricoPesquisa($idHistoricoPesquisa)
    {
        $this->idHistoricoPesquisa = $idHistoricoPesquisa;
    }

    // Getter e Setter termo
    public function getTermo(): string
    {
        return $this->termo;
    }

    public function setTermo(string $termo): void
    {
        $this->termo = $termo;
    }

    // Getter e Setter dataPesquisa
    public function getDataPesquisa(): string
    {
        return $this->dataPesquisa;
    }

    public function setDataPesquisa(string $dataPesquisa): void
    {
        $this->dataPesquisa = $dataPesquisa;
    }

    // Getter e Setter Filme
    public function getFilme(): Filme
    {
        return $this->filme;
    }

    public function setFilme(Filme $filme): void
    {
        $this->filme = $filme;
    }

    // Getter e Setter Usuario
    public function getUsuario(): Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(Usuario $usuario): void
    {
        $this->usuario = $usuario;
    }
}
