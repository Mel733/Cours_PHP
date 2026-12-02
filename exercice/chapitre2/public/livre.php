<?php
class Livre{

    public function __construct(
        public readonly string $auteur,
        public readonly string $nom,
        public readonly int $nbPage

    ){}

    public function resume() : string{
        return "Auteur : {$this->auteur} , Nom : {$this->nom}, Nombre de pages : {$this->nbPage}";
    }
}

$livre = new Livre("Saint-Exupery", "Petit-Prince", 96);
echo $livre->resume();