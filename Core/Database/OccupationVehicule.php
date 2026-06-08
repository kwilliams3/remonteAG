<?php

namespace Core\Database;

use Core\Model\Table;

class OccupationVehicule extends Table
{

    protected static $table = 'Tb_OccupationVehicule';

    public static function save($palettiser, $immatriculation, $nom, $telephone, $categorie, $planDu, $produit, $siteChargement, $agence, $picking, $dateCreation, $statut, $id = null)
    {
        // Créer des variables pour les références
        $palettiser_ref = (int)$palettiser;
        $immatriculation_ref = $immatriculation;
        $nom_ref = $nom;
        $telephone_ref = $telephone;
        $categorie_ref = $categorie;
        $planDu_ref = $planDu; // Garder comme chaîne, sans conversion
        $produit_ref = $produit;
        $siteChargement_ref = $siteChargement;
        $agence_ref = (int)$agence;
        $picking_ref = $picking;
        $dateCreation_ref = $dateCreation;
        $statut_ref = $statut;
        
        if (isset($id)) {
            $id_ref = (int)$id;
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET 
                    [palettiser] = ?, 
                    [immatriculation] = ?, 
                    [nom] = ?, 
                    [telephone] = ?, 
                    [categorie] = ?, 
                    [planDu] = ?,  -- PAS DE TRY_CONVERT
                    [produit] = ?, 
                    [siteChargement] = ?, 
                    [agence] = ?, 
                    [picking] = ?, 
                    [dateCreation] = TRY_CONVERT(datetime, ?),
                    [statut] = ? 
                    WHERE [idOccupation] = ?';
            $param = array(
                &$palettiser_ref,
                &$immatriculation_ref,
                &$nom_ref,
                &$telephone_ref,
                &$categorie_ref,
                &$planDu_ref,
                &$produit_ref,
                &$siteChargement_ref,
                &$agence_ref,
                &$picking_ref,
                &$dateCreation_ref,
                &$statut_ref,
                &$id_ref
            );
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] 
                    ([palettiser], [immatriculation], [nom], [telephone], [categorie], [planDu], [produit], [siteChargement], [agence], [picking], [dateCreation], [statut]) 
                    VALUES (?,?,?,?,?,?,?,?,?,?,TRY_CONVERT(datetime, ?),?)';
            // planDu n'a PAS de TRY_CONVERT
            $param = array(
                &$palettiser_ref,
                &$immatriculation_ref,
                &$nom_ref,
                &$telephone_ref,
                &$categorie_ref,
                &$planDu_ref,
                &$produit_ref,
                &$siteChargement_ref,
                &$agence_ref,
                &$picking_ref,
                &$dateCreation_ref,
                &$statut_ref
            );
        }
        
        $result = self::query($sql, $param);
        
        // Vérifier si le résultat est un tableau d'erreur
        if (is_array($result) && isset($result[0]['SQLSTATE'])) {
            return false;
        }
        
        return $result;
    }

    public static function update($id, $palettiser, $immatriculation, $nom, $telephone, $categorie, $planDu, $produit, $siteChargement, $agence, $picking, $statut)
    {
        // Créer des variables pour les références
        $id_ref = (int)$id;
        $palettiser_ref = (int)$palettiser;
        $immatriculation_ref = $immatriculation;
        $nom_ref = $nom;
        $telephone_ref = $telephone;
        $categorie_ref = $categorie;
        $planDu_ref = $planDu; // Garder comme chaîne, sans conversion
        $produit_ref = $produit;
        $siteChargement_ref = $siteChargement;
        $agence_ref = (int)$agence;
        $picking_ref = $picking;
        $statut_ref = $statut;
        
        $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET 
                [palettiser] = ?, 
                [immatriculation] = ?, 
                [nom] = ?, 
                [telephone] = ?, 
                [categorie] = ?, 
                [planDu] = ?,  -- PAS DE TRY_CONVERT
                [produit] = ?, 
                [siteChargement] = ?, 
                [agence] = ?, 
                [picking] = ?,
                [statut] = ? 
                WHERE [idOccupation] = ?';
        $param = array(
            &$palettiser_ref,
            &$immatriculation_ref,
            &$nom_ref,
            &$telephone_ref,
            &$categorie_ref,
            &$planDu_ref,
            &$produit_ref,
            &$siteChargement_ref,
            &$agence_ref,
            &$picking_ref,
            &$statut_ref,
            &$id_ref
        );
        
        $result = self::query($sql, $param);
        
        if (is_array($result) && isset($result[0]['SQLSTATE'])) {
            return false;
        }
        
        return $result;
    }

    public static function updateStatut($id, $statut)
    {
        $id_ref = (int)$id;
        $statut_ref = $statut;
        
        $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idOccupation] = ?';
        $param = array(
            &$statut_ref,
            &$id_ref
        );
        
        $result = self::query($sql, $param);
        
        if (is_array($result) && isset($result[0]['SQLSTATE'])) {
            return false;
        }
        
        return $result;
    }

    public static function searchById($id)
    {
        $id_ref = (int)$id;
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idOccupation] = ?";
        $param = array(&$id_ref);
        return self::querySelect($sql, $param);
    }

    public static function delete($id)
    {
        $id_ref = (int)$id;
        $sql = 'DELETE FROM [dbo].[' . self::getTable() . '] WHERE [idOccupation] = ?';
        $param = array(&$id_ref);
        
        $result = self::query($sql, $param);
        
        if (is_array($result) && isset($result[0]['SQLSTATE'])) {
            return false;
        }
        
        return $result;
    }

    public static function getAllWithAgence()
    {
        $sql = "SELECT o.*, a.designation as nomAgence 
                FROM [dbo].[". self::getTable() ."] o
                LEFT JOIN [dbo].[Tb_Agence] a ON o.agence = a.idAgence
                ORDER BY o.dateCreation DESC";
        $param = array();
        return self::querySelect($sql, $param);
    }

    public static function searchByAgence($idAgence)
    {
        $idAgence_ref = (int)$idAgence;
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [agence] = ? ORDER BY [dateCreation] DESC";
        $param = array(&$idAgence_ref);
        return self::querySelect($sql, $param);
    }

    public static function searchByStatut($statut)
    {
        $statut_ref = $statut;
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [statut] = ? ORDER BY [dateCreation] DESC";
        $param = array(&$statut_ref);
        return self::querySelect($sql, $param);
    }

    public static function getEnCours()
    {
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] 
                WHERE [statut] IN ('EN ATTENTE', 'EN COURS') 
                ORDER BY [planDu] ASC";
        $param = array();
        return self::querySelect($sql, $param);
    }
}