<?php
$prenom = 'Tom';
$age = 17;
$age = $age + 1;

echo "Bonjour $prenom" . PHP_EOL;
echo 'Âge : ' . $age . PHP_EOL;

if ($age >= 18) {
    echo 'Majeur' . PHP_EOL;
} else {
    echo 'Mineur' . PHP_EOL;
}
echo "$prenom a $age ans" . PHP_EOL;