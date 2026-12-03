<?php
declare(strict_types=1);

interface Descriptible{
    public function decrire():string;
}


class Livre implements Descriptible{
    public function __construct(
         private string $nom,
        private string $auteur,
       
    )
    {}
 
    public function decrire(): string
    {
       return "Livre = {$this->nom}, {$this->auteur}";
    }
}




class Film implements Descriptible{
    public function __construct(
        private string $nom,
         private int $duree,
    )
    {}
 
    public function decrire(): string
    {
       return "Film = {$this->nom}, {$this->duree} min";
    }
}

$livre= new Livre("Petit Prince", "Saint-Exupery");
$film = new Film("Beetlejuice", 168);

echo $livre->decrire().PHP_EOL;
echo $film->decrire();
