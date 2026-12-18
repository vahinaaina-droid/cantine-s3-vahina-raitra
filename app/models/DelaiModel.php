<?php

namespace app\models;

use PDO;

class DelaiModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function verifierDelai($dateJour, $dateDebut){

        $jour = new \DateTime($dateJour);
        $debut = new \DateTime($dateDebut);

        $delai = $jour->diff($debut)->days;
        //days maka isan'andro
        if($debut < $jour){
            return false;
        }

        if($delai >= 2){
            return true;
        }
        else{
            return false;
        }
    }
}