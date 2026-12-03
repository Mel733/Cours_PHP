<?php
declare(strict_types=1);

class Eleve{

public function __construct(private string $nom, private float $moyenne)
{
    if($this->moyenne>20 || $this->moyenne <0){
        throw new LogicException("La moyenne doit etre entre 0 et 20");
    }
}

public function getName(){
    return $this->nom;
}

public function getMoyenne(){
    return $this->moyenne;
}

public function estAdmis():bool{
    if($this->moyenne >=10){
        return true;
    }
    return false;
}
}

$classe=[new Eleve("Mélodie", 15), new Eleve("Chloé", 8), new Eleve("Léa", 17), new Eleve("Jules", 5)]; //tableau d'objets
$sontAdmis = array_filter($classe, fn(Eleve $eleve)=>$eleve->estAdmis());
//on filtre le tableau et on passe chaque élève dans la méthode estAdmis, si c'est true on les laisse dans la variable
//fn ->fonction fléchée

$nom = array_map(fn(Eleve $eleve)=>$eleve->getName(), $sontAdmis);
//array map passe la fonction fléché qui appelle getName à chaque élève du tableau sontAdmis

echo count($sontAdmis)," admis: ",implode(', ', $nom); 
//on affiche le nombre d'éléments dans sontAdmis et on attache les noms avec des virgules