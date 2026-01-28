<?php
namespace Safari\Animaux;
class lion extends Animal{
    private  $niveauAgressivite;

    public function setNiveauAgressivite( $Na){
        if( $Na>=1 && $Na <=10 ){
            $this->niveauAgressivite = $Na;
        }
        else
            return "Entrer la bonne valeur";

    }

    public function chasse(){

        return "Le lion part en chasse"."<br>";

    }
    public function crier()
    {
        return "ROAAAAR ! ".$this->nom()." rugit férocement "."<br>";

    }


}
