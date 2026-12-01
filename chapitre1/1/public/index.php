<?php
$fruits = ['pomme', 'banane', 'cerise', 'orange', 'mangue', 'ananas'];
$q = trim($_GET['q'] ?? '');

$resultats = [];
foreach ($fruits as $fruit) {
    if ($q === '' || str_contains($fruit, mb_strtolower($q))) {
        $resultats[] = $fruit;
    }
}
?>
<form method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Rechercher un fruit">
    <button>Chercher</button>
</form>
<p><?= count($resultats) ?> résultat(s)</p>
<ul>
<?php foreach ($resultats as $fruit): ?>
    <li><?= htmlspecialchars($fruit) ?></li>
<?php endforeach; ?>
</ul>




// $fruits = ["pomme", "banane", "cerise","orange", "mangue", "ananas"]; //tableau fruits
// $resultat = []; //résultat est un tableau vide
<!-- // echo '<form method="GET"><input name="q"></form>'; //on affiche en html un formulaire avec une méthode GET pour obtenir et dedans un input avec le nom q -->

// $q = $_GET['q'] ?? ""; // la variable q est affectée du résultat q de get, sinon si la variable existe pas on lui affecte une chaîne de caractères vide

// $q = trim(mb_strtolower($q)); // on enlève les espaces autour et on met tout en minuscule

// foreach($fruits as $f){ //pour chaque fruit
//    if(str_contains($f, $q)){ //si le fruit contient $q (un mot ou des lettres)(renvoie true)
//     $resultat[] = $f;// on ajoute ce fruit dans le tableau des résultats
//    }
// }

// echo count($resultat); // on affiche combien de résultats
// echo "<ul>"; //on affiche un ul sur le html
// foreach($resultat as $r){ //pour chaque résultat
//     echo "<li>$r</li>"; //on affiche un li sur le html avec le résultat
// }

// echo "</ul>"; //ferme la balise ul