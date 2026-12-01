<?php
class Livre{

    public function __construct(
        public string $auteur,
        public string $nom,
        public int $nbPage

    ){}

    public function resume() : string{
        return "Auteur : {$this->auteur} , Nom : {$this->nom}, Nombre de pages : {$this->nbPage}";
    }
}

$livre = new Livre("Saint-Exupery", "Petit-Prince", 96);
echo $livre->resume();