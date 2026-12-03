<?php
declare (strict_types=1);
// $commande = ['statut' => 'payee', 'total' => 62.5];

// if ($commande['statut'] === 'payee') {
//     echo 'À expédier' . PHP_EOL;
// }
// if ($commande['total'] >= 50) {
//     echo 'Livraison offerte' . PHP_EOL;
// }

enum StatutCommande : string{
    case Payee = "payer";
    case EnAttente = "en attente";
    case Expediee = "expédier";
}

class Commande {
    public const SEUIL_LIVRAISON_OFFERTE = 50;
     public function __construct(public StatutCommande $statut, public float $total) {

    }
}

$commande = new Commande(StatutCommande::from("payer"), 56);

 if ($commande->statut == StatutCommande::from("payer")) {
     echo 'À expédier' . PHP_EOL;
 }
 if ($commande->total >= 50) {
     echo 'Livraison offerte' . PHP_EOL;
     }