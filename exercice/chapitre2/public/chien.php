<?php
class Chien{
    public string $nom;
    public string $race;


    public function presentation() :string{
        return "Je suis {$this->nom}, je suis un {$this->race}: Wouf ! ";
    }
}


$chien = new Chien();
$chien -> nom = "Rex";
$chien -> race = "Berger Allemand";
echo $chien -> presentation();