<?php
declare(strict_types=1);

class compte_bancaire{
    private float $solde;
     public array $historique=[];
     public function __construct(
       public readonly int $numeroClient,
       public readonly string $titulaire,
      
       float $solde = 0,
     ){
         if($solde <0){
        throw new LogicException("Le compte ne peut pas etre négatif, minimum 0");
         }
        $this->solde = $solde;
        }

    public function getSolde(): float{
         return$this->solde;
    }

    public function retirer(float $montant):float{
        if($montant > $this->solde || $montant<0){
            throw new LogicException("Pas assez de solde sur le compte ou montant négatif");
        }
        $this->historique[] = "-".$montant;
        $this->solde = $this->solde - $montant;
        return $this->solde;
    }
    

     public function ajouter(float $montant):float{
        $this->solde += $montant;
        $this->historique[]= "+".$montant;
        return $this->solde;
     }
     


     public function presentation():string{
        return "Moi c'est {$this->titulaire}, j'ai le numero client : {$this->numeroClient} et j'ai dans mon compte : {$this->solde} euro ";
     }

    public function getHistorique(): array{
       return $this->historique;
    }
}

$compte1 = new compte_bancaire(12, "Mélodie");
echo $compte1 ->ajouter(50).PHP_EOL;
echo $compte1 -> retirer(34).PHP_EOL;

$historique= $compte1->getHistorique();
foreach($historique as $h){
  echo $h.PHP_EOL;
}

