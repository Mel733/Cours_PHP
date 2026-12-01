<?php
$eleves = [
    ['nom' => 'Alice', 'notes' => [12, 15, 9]],
    ['nom' => 'Bilal', 'notes' => [17, 14, 18]],
    ['nom' => 'Chloé', 'notes' => [8, 11, 10]],
    ['nom' => 'David', 'notes' => [6, 9, 7]],
];


function moyenne(array $notes){ //fonction pour calculer moyenne avec comme paramètre le tableau de notes
    $moyenne=array_sum($notes)/count($notes); // la variable moyenne sera affectée du résultat de la somme des notes de l'élève divisé par le nombre de notes
    return $moyenne; //on retourne la moyenne
}


function mention(float $moyenne):string{ //fonction mention avec la moyenne comme paramètre
    if($moyenne >=16){
       return "Très bien";
    } elseif ($moyenne >=14){
        return "Bien";
    }elseif ($moyenne >=12){
        return   "Assez bien";
    } elseif($moyenne >=10){
      return  "Passable";
    } else {
        return "Ajourné";
    }
} 

function ligneBulletin(array $eleve): string{ //fonction pour afficher une ligne de bulletin
    $moyenneEleve = moyenne($eleve['notes']); //la moyenne est affectée avec le résultat de la fonction moyenne qui calcule les notes d'un élève
    $mentionEleve = mention($moyenneEleve); //ensuite variable mention est affectée avec le résultat de la fonction avec la moyenne comme paramètre
    return "Prénom: " .$eleve['nom']. "| Moyenne: " . round($moyenneEleve, 2)." Mention : $mentionEleve"; //on return une chaine de caractère avec les variables
}

function compterAdmis(array $eleves): int{ //fonction pour admission
   
    $admis = 0; //initialiser à 0
    foreach($eleves as $eleve){ //pour chaque élève du tableau
       $moy = moyenne($eleve['notes']); // on calcule sa moyenne et on l'affecte dans une variable
        if($moy>=10){ 
            $admis +=1; //si au-dessus ou égale à 10, +1 aux admis
        }
    } return $admis; //on return la variable

}

function moyenneClasse(array $eleves): float{ //fonction moyenne classe
    $totalMoyenne = 0; //total de 0
    foreach($eleves as $eleve){ //pour chaque élève
        $totalMoyenne += array_sum($eleve['notes'])/count($eleve['notes']); //on ajoute la moyenne d'un élève dans le total
    }
    $moyenneClasse = $totalMoyenne/count($eleves); // la moyenne de la classe c'est le total / le nombre d'élèves
    return $moyenneClasse; //on return la moyenne
    
}

function meilleurEleve(array $eleves): array{ //fonction du meilleur élève
    $meilleur = $eleves[0]; // le meilleur élève est le premier élève par défaut
    $meilleurMoyenne = moyenne($eleves[0]['notes']); // la meilleure moyenne est sa moyenne
    foreach($eleves as $eleve){ //pour chaque élève du tableau
        $moyenneIndividuelle = moyenne($eleve['notes']); //on calcule la moyenne de l'élève
        if($moyenneIndividuelle>$meilleurMoyenne){ // si elle supérieure de la meilleure moyenne
            $meilleur = $eleve; //on change le meilleur élève
            $meilleurMoyenne = $moyenneIndividuelle; //et la meilleure moyenne
        }

    } return $meilleur; // on retourne le meilleur élève
}

echo "=====BULLETIN DE NOTES=====". PHP_EOL;
foreach($eleves as $eleve){
    echo ligneBulletin($eleve). PHP_EOL;
}


echo"----". PHP_EOL;
$numberadmis = compterAdmis($eleves); //la avriable sera affecté avec le return de la fonction
echo "Admis :".$numberadmis."/".count($eleves). PHP_EOL; //affiche le nombre de personne admise sur le nombre total d'élèves

$moyenneclasse = moyenneClasse($eleves); // pareil mais appel la fonction de la moyenne de la classe et affecte le résultat dans la variable
echo "Moyenne de la classe : ".round($moyenneclasse,2). PHP_EOL; //arrondi le résultat

$meilleurEleve = meilleurEleve($eleves); //pareil mais meilleur élève
$meilleurMoyenne = moyenne($meilleurEleve['notes']); //meilleur moyenne
echo "Meilleur élève :". $meilleurEleve['nom']."(".round($meilleurMoyenne,2).")". PHP_EOL; //la moyenne est arrondi avec 2 chiffres après la virgule