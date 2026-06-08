<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class RequeteVentes extends Table
{

    protected static $table = 'VENTE_AGENCE';

    public static function SelectAll()
    {
        $user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
        
        $today = date("Y-m-d");
        $todayBegin = date("Y-m-01");
        
        if(isset($user['site']) && !empty($user['site'])){
            $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [SITE] = '".$user['site']."' AND [DATE_FACTURE] >= '".$todayBegin."' AND [DATE_FACTURE] <= '".$today."'";
        } else {
            $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$todayBegin."' AND [DATE_FACTURE] <= '".$today."'";
        }
        return self::querySelect($sql, null, true, 'ERP');
    }
    
    public static function SelectAllAgence()
    {
        $today = date("Y-m-d");
        $todayBegin = date("Y-m-01");
        
        $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$todayBegin."' AND [DATE_FACTURE] <= '".$today."'";
        return self::querySelect($sql, null, true, 'ERP');
    }
    
    public static function SelectAgence($site)
    {
        $today = date("Y-m-d");
        $todayBegin = date("Y-m-01");
        
        $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [SITE] = '".$site."' AND [DATE_FACTURE] >= '".$todayBegin."' AND [DATE_FACTURE] <= '".$today."'";
        return self::querySelect($sql, null, true, 'ERP');
    }
    
    // METHODES POUR LE DASHBOARD PDF
    
    public static function SelectAllMoisPrecedent(){
        $user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
        
        $dateDebut = date('Y-m-01', strtotime('first day of last month'));
        $dateFin = date('Y-m-t', strtotime('last day of last month'));
        
        if(isset($user['site']) && !empty($user['site'])){
            $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [SITE] = '".$user['site']."' AND [DATE_FACTURE] >= '".$dateDebut."' AND [DATE_FACTURE] <= '".$dateFin."'";
        } else {
            $sql = "SELECT SUM(MONTANT_TTC) as total_ventes FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$dateDebut."' AND [DATE_FACTURE] <= '".$dateFin."'";
        }
        return self::querySelect($sql, null, true, 'ERP');
    }
    
    public static function selectByMois($mois, $annee){
        $dateDebut = $annee . "-" . $mois . "-01";
        $dateFin = date('Y-m-t', strtotime($dateDebut));
        $sql = "SELECT SUM(MONTANT_TTC) as total FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$dateDebut."' AND [DATE_FACTURE] <= '".$dateFin."'";
        return self::querySelect($sql, null, true, 'ERP');
    }
    
    public static function getTotalVentesByPeriod($dateDebut, $dateFin){
        $sql = "SELECT SUM(MONTANT_TTC) as total FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$dateDebut."' AND [DATE_FACTURE] <= '".$dateFin."'";
        $result = self::querySelect($sql, null, true, 'ERP');
        $total = 0;
        if (is_resource($result)) {
            while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)) {
                $total = isset($row[0]) ? (float)$row[0] : 0;
                break;
            }
        }
        return $total;
    }
    
    public static function getTotalVentesMoisActuel(){
        $today = date("Y-m-d");
        $todayBegin = date("Y-m-01");
        $sql = "SELECT SUM(MONTANT_TTC) as total FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] >= '".$todayBegin."' AND [DATE_FACTURE] <= '".$today."'";
        $result = self::querySelect($sql, null, true, 'ERP');
        $total = 0;
        if (is_resource($result)) {
            while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)) {
                $total = isset($row[0]) ? (float)$row[0] : 0;
                break;
            }
        }
        return $total;
    }
    
}