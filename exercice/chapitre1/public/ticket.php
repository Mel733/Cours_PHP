<?php
$prixUnitaire = 2.5;
$quantite = 3;
$total = ($quantite*$prixUnitaire);
$rest = (20- $total);
$taux_remise= 10;

echo "Avec $quantite café". PHP_EOL;
echo 'total :' . number_format($total, 2, ',', ' '). '€'. PHP_EOL;
echo 'Encore'. number_format($rest, 2, ',', ' ')."€ avant la réduction de $taux_remise %". PHP_EOL;
echo PHP_EOL;

$quantite = 10;
$total = ($quantite*$prixUnitaire);
$montantRemise = ($total*($taux_remise/100));
$totalRemise = ($total-$montantRemise);
echo "Avec $quantite cafés:". PHP_EOL;
echo 'Total :' . number_format($total, 2, ',', ' '). '€'. PHP_EOL;
echo "remise de $taux_remise %, votre nouveau prix :" . number_format($totalRemise, 2, ',', ' ').'€';