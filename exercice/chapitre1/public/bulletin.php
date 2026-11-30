<?php
$eleves = [
    ['nom' => 'Alice', 'notes' => [12, 15, 9]],
    ['nom' => 'Bilal', 'notes' => [17, 14, 18]],
    ['nom' => 'Chloé', 'notes' => [8, 11, 10]],
    ['nom' => 'David', 'notes' => [6, 9, 7]],
];


function moyenne(array $notes){
    $moyenne=array_sum($notes)/count($notes);
    return $moyenne;
}


function mention(float $moyenne):string{
    if($moyenne >=16){
       return "Trés bien";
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

function ligneBulletin(array $eleve): string{
    $moyenneEleve = moyenne($eleve['notes']);
    $mentionEleve = mention($moyenneEleve);
    return "Prénom: " .$eleve['nom']. "| Moyenne: " . round($moyenneEleve, 2)." Mention : $mentionEleve";
}

function compterAdmis(array $eleves): int{
   
    $admis = 0;
    foreach($eleves as $eleve){
       $moy = moyenne($eleve['notes']);
        if($moy>=10){
            $admis +=1;
        }
    } return $admis;

}

function moyenneClasse(array $eleves): float{
    $totalMoyenne = 0;
    foreach($eleves as $eleve){
        $totalMoyenne += array_sum($eleve['notes'])/count($eleve['notes']);
    }
    $moyenneClasse = $totalMoyenne/count($eleves);
    return $moyenneClasse;
    
}

function meilleurEleve(array $eleves): array{
    $meilleur = $eleves[0];
    $meilleurMoyenne = moyenne($eleves[0]['notes']);
    foreach($eleves as $eleve){
        $moyenneIndividuelle = moyenne($eleve['notes']);
        if($moyenneIndividuelle>$meilleurMoyenne){
            $meilleur = $eleve;
            $meilleurMoyenne = $moyenneIndividuelle;
        }

    } return $meilleur;
}

echo "=====BULLETIN DE NOTES=====". PHP_EOL;
foreach($eleves as $eleve){
    echo ligneBulletin($eleve). PHP_EOL;
}


echo"----". PHP_EOL;
$numberadmis = compterAdmis($eleves);
echo "Admis :".$numberadmis."/".count($eleves). PHP_EOL;

$moyenneclasse = moyenneClasse($eleves);
echo "Moyenne de la classe : ".round($moyenneclasse,2). PHP_EOL;

$meilleurEleve = meilleurEleve($eleves);
$meilleurMoyenne = moyenne($meilleurEleve['notes']);
echo "Meilleur élève :". $meilleurEleve['nom']."(".round($meilleurMoyenne,2).")". PHP_EOL;

