<?php
declare(strict_types=1);


class RegistrePrets{
   private array $prets = [];   // tous les prêts

public function nbEnCours(Emprunteur $emp): int{
    $enCours = 0;
    foreach ($this->prets as $p) {
        if ($p->getEmprunteur() === $emp) {
            $enCours++;
        }
      
    }
      return $enCours;

   
}

  public function preter(Equipement $equi, Emprunteur $emp, DateTimeImmutable $retour): Pret{
    
     if ($this->nbEnCours($emp) < 3) {
        $pret = new Pret( $equi, $emp, $retour, new DateTimeImmutable());
        $this->prets[]=$pret;
    } else{
        throw new LogicException("Le nombre de pret de doit pas depasse 3 par personne");
    }
    
    return $pret;
  }

}
class Equipement { 
    public function __construct(
        public readonly string $reference) {} 


           public function dureeMaxJours(): int{
        return 14;
    }
        }
class Emprunteur { 
    public function __construct(
        public readonly string $nom) {} 


        
  
        }




class Pret
{ 
      public function __construct(
    public Equipement $equipement,
   private Emprunteur $emprunteur,
    public DateTimeImmutable $retourPrevu,
    public DateTimeImmutable $dateDebut
      ){
        if ($retourPrevu <=  $dateDebut) { //vérifie l'ordre et si les dates sonts cohérentes
    throw new InvalidArgumentException("La date est incohérente");
}
      }
    public function joursRestants(DateTimeImmutable $aujourdhui): int
    {
       return (int) $aujourdhui->diff($this->retourPrevu)->format('%r%a'); //prend en compte les jours
    }

    
  public function getEmprunteur():Emprunteur{
      return $this->emprunteur;
  }


  
}
$equipement = new Equipement('PC-01');
$emprunteur = new Emprunteur("Mélodie");
$dateDebut= new DateTimeImmutable("2026-12-01");
$retourPrevu = $dateDebut->modify("+".$equipement->dureeMaxJours()."days");
$pret = new Pret($equipement, $emprunteur, $retourPrevu, $dateDebut);




echo "Début : {$dateDebut->format("d/m/Y")}".PHP_EOL;
echo "Fin : {$retourPrevu->format("d/m/Y")}".PHP_EOL;


$registre = new RegistrePrets();
$retour = new DateTimeImmutable("+14 days");

try {
    $registre->preter($equipement, $emprunteur, $retour);
    $registre->preter($equipement, $emprunteur, $retour);
    $registre->preter($equipement, $emprunteur, $retour);
    $registre->preter($equipement, $emprunteur, $retour);
} catch (LogicException $ex) {
   echo "Un meme emprunteur ne peux pas emprunter plus de 3 fois";
}