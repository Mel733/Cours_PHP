<?php
declare (strict_types=1);

enum Jour : string{
    case Lundi = "lundi";
    case Mardi = "mardi";
    case Mercredi = "mercredi";
    case Jeudi = "jeudi";
    case Vendredi = "vendredi";
    case Samedi = "samedi";
    case Dimanche = "dimanche";

public function estWeekend():bool{
    return match($this){
        default=>false,
        self::Samedi=>true,
        self ::Dimanche => true,
    };
}
}

$semaine = Jour::cases();
foreach($semaine as $jour){
    if($jour->estWeekend()){
        echo "{$jour->value} -> weekend".PHP_EOL;
    }else{
     echo "{$jour->value}".PHP_EOL;
    }
    
}