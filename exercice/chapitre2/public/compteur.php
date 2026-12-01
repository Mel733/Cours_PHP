<?php
class Compteur{
    public int $valeur;


    public function incrementer(int $incremtation) : int {
        $this->valeur += $incremtation;
        return $this->valeur;
        
    }

    public function reinitialiser() : int{
        $this->valeur = 0;
        return $this->valeur;
    }
}

$visites = new Compteur();
$visites -> valeur = 0;
echo $visites -> incrementer(3). PHP_EOL;
$visites -> reinitialiser();
echo $visites -> incrementer(1). PHP_EOL;
echo PHP_EOL;

$clique = new Compteur();
$clique-> valeur = 0;
echo $clique ->incrementer(2). PHP_EOL;


