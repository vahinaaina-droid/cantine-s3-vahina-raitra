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

    public function menuExiste($menu){
        $sql = "SELECT * FROM menus WHERE libelle = ?";
        $menuRecu = $stmt->execute($menu);
        if($menuRecu){
            return true;
        }
        else{
            return false;
        }
    }
    
    public function validationR1($client, $couvert, $menu){
        $validation = false;
        
        $client = trim($client);
        if(strlen($client) > 0 && strlen($client) < 51){
            if($couvert > 0 && $couvert < 51){
                if(menuExiste($menu)){
                    $validation = true;
                }
            }
        }
        return $validation;
    }
    
    public function verifierDates($dateDebut, $dateFin) {
    
        $verification = false;
    
        // Vérifier que les dates existent vraiment
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);
    
        $valideDebut = $debut !== false && $debut->format('Y-m-d') === $dateDebut;
        $valideFin = $fin !== false && $fin->format('Y-m-d') === $dateFin;
    
        if (!$valideDebut || !$valideFin) {
            $verification = true;
        }
    
        if($verification){
            $verifEcart = false;
            // Vérifier que la date de fin n'est pas avant la date de début
            $ecart = (int) $debut->diff($fin)->format('%r%a');
            
            if ($ecart < 0) {
                $verifEcart = true;
            }
            
            if($verifEcart){
                // Vérifier que la durée ne dépasse pas 5 jours
                if ($ecart + 1 > 5) {
                    return true;
                }
            }
        }
    
        return true;
    }
    
    public function controllerVerification() {
        
    }
}