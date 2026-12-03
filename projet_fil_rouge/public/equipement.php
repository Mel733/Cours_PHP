<?php
declare(strict_types=1); //type strict

interface Empruntable{
    public function estDisponible():bool;
    public function dureeMaxJours():int;
    public function decrire():string;
}
abstract class Equipement implements Empruntable
{
   protected string $reference; //les propriétés de équipement
   protected string $libelle;
    protected bool $disponible = true; //équipement libre
   protected int $nbEmprunt= 0;
   
    public function __construct(string $reference, string $libelle) //son constructeur qui demandera la ref et le libellé
{
    $this->reference = $reference;
    $this->libelle = $libelle;
}

   

      public function sortir(): bool{ //méthode pour sortir l'équipement
          if (!$this->disponible) { //s'il est déjà en false(indisponible)
        throw new LogicException(
            "{$this->reference} est déjà sorti" //message d'erreur
        );
    }
            $this->nbEmprunt += 1; //sinon on augmente de 1 le nombre d'emprunts
            $this->disponible = false; // on le passe à false(prêté)
            return true ;     //on return true et on arrête la méthode  
       
    }

     abstract public function dureeMaxJours(): int;


    public function rentrer():bool{ //méthode pour rentrer
        if($this->disponible == true){ //s'il est déjà libre(true)
           return false; // on return false
        } else{
            $this->disponible = true; //sinon si l'équipement est false, on le passe à true et il est libre
            return true; // on return true
        }

    }

     public function decrire():string{ //méthode pour le décrire
        $etat = $this->disponible ? 'libre' : 'prêté'; //on crée une variable etat qui sera une chaîne de caractères selon l'état de disponible
        if($this->disponible == false){
            return "{$this->reference} || {$this->libelle} ||{$etat} || {$this->nbEmprunt} emprunts"; //false = prêté
        } else{
            return "{$this->reference} || {$this->libelle} || {$etat} || {$this->nbEmprunt} emprunt"; //true = libre
        }
        
    }
   
}

class Micro extends Equipement{
    
    public function __construct( string $reference, string $libelle,
    private bool $sansFil){
      parent::__construct($reference,$libelle,);
    }
    

 
   public function estDisponible(): bool
   {
    return $this->disponible;     
   }

    public function getSansFil(){
        return $this->sansFil;
    }
	public function dureeMaxJours(): int
    {
        return 3;
    }

    
    public function decrire(): string
    {  $filaire = $this->sansFil ? 'bluetooth' : 'filiare';
        return parent::decrire(). "|| micro {$filaire}";
    }

}
class Ordinateur extends Equipement{
    
    public function __construct( string $reference, string $libelle,
    private string $os){
      parent::__construct($reference,$libelle);
    }
    

 
   public function estDisponible(): bool
   {
    return $this->disponible;     
   }

   
	public function dureeMaxJours(): int
    {
        return 14;
    }

    
    public function decrire(): string
    {  
        return parent::decrire(). "|| OS {$this->os}";
    }

}
class VideoProjecteur extends Equipement{
    
    public function __construct( string $reference, string $libelle,
    private string $typeLuminosite){
      parent::__construct($reference,$libelle);
    }
    

 
   public function estDisponible(): bool
   {
    return $this->disponible;     
   }

   
	public function dureeMaxJours(): int
    {
        return 2;
    }

    
    public function decrire(): string
    {  
        return parent::decrire(). "|| {$this->typeLuminosite}";
    }

}



