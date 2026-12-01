<?php
class Equipement
{
    public string $libelle;
    public bool $disponible = true;

    public function sortir(): void
    {
       $this->disponible = false;
    }

    public function dupliquer (Equipement $e): Equipement{ // va renvoyer un équipement
          $copie = clone $e; //elle sera indépendante de l'originale
          return $copie;
    }
}

//c'est une mauvaise idée pour éviter les confusions lors de prêt, si deux objet identique partagent les mêmes attributs. 
//Si on clone on a deux objet pour le meme PC et la copie est indépendante. Si je sors l'originale, la copieest toujours dispo. 



// function preterTableau(array $e): void
// {
//     $e['disponible']= false;
// }


// $pc = ['libelle' => 'Portable Dell', 'disponible' => true];
// preterTableau($pc);
// var_dump($pc['disponible']); //pc ne change pas car la fonction a créer une copie du tableau dans la fonction