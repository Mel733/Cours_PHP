<?php
declare(strict_types=1);
class Emprunteur { 
     

    public function __construct(
        private readonly string $nom,
       private readonly string $email,) {
             
        $email = $this->email;
        if (filter_var(strtolower($email), FILTER_VALIDATE_EMAIL)){
            return $this->email;
        } else{
            throw new LogicException("L'adress mail {$email} ,n'est pas valide");
        }
        } 


        
  
        }
