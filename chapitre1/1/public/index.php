<?php
// echo '<h1 style="color : red">Bonjour le monde</h1>';
// echo '<p>PHP ' . PHP_VERSION . '</p>';
$fruits = ["pomme", "banane", "cerise","orange", "mangue", "ananas"];
$resultat = [];
echo '<form method="GET"><input name="q"></form>';

$q = $_GET['q'] ?? "";

$q = trim(mb_strtolower($q));

foreach($fruits as $f){
   if(str_contains($f, $q)){
    $resultat[] = $f;
   }
}

echo count($resultat);
echo "<ul></ul>";
foreach($resultat as $r){
    echo "<li>$r</li>";
}