<?php
$verifs = [
    'PHP 8.2 ou plus'       => version_compare(PHP_VERSION, '8.2.0', '>='),
    'Extension pdo_mysql'   => extension_loaded('pdo_mysql'),
    'Extension mbstring'    => extension_loaded('mbstring'),
    'Affichage des erreurs' => (bool) ini_get('display_errors'),
];
$tousOk = !in_array(false, $verifs, true);
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Mon poste est prêt ?</title></head>
<body>
<h1><?= $tousOk ? 'Poste prêt' : 'Poste à corriger' ?></h1>
<p>PHP <?= PHP_VERSION ?> · php.ini : <?= htmlspecialchars((string) php_ini_loaded_file()) ?></p>
<ul>
<?php foreach ($verifs as $libelle => $reussi): ?>
    <li><?= $reussi ? 'OK' : 'À CORRIGER' ?> · <?= $libelle ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>