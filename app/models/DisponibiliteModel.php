<?php

namespace app\models;

use PDO;

class DisponibiliteModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function recupererReservation($jour){

        $sql1 = "SELECT COALESCE(SUM(couverts), 0)
                FROM reservations
                WHERE statut = 'confirmee'
                AND date_debut <= ?
                AND date_fin >= ?";

        $res = $this->db->prepare($sql1);
        $res->execute([$jour, $jour]);

        return $res->fetchColumn();
    }

    public function verifierDisponibilite($couvertsDemandes, $dateDebut, $dateFin){

        $debut = new \DateTime($dateDebut);
        $fin = new \DateTime($dateFin);

        while($debut <= $fin){

            $jour = $debut->format('Y-m-d');

            $couvertsReserves = $this->recupererReservation($jour);

            $total = $couvertsReserves + $couvertsDemandes;

            if($total > 120){
                return false;
            }

            $debut->modify('+1 day'); //equivalent de ++
        }

        return true;
    }
}