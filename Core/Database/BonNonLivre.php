<?php

namespace Core\Database;

use Core\Model\Table;

class BonNonLivre extends Table
{
	
    protected static $table = 'Tb_BonNonLivre';

    public static function save($dateEntree,$dateEmission,$numBon,$agence,$observation,$statut,$compteur,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[dateEmission] = ?,[numeroBon] = ?,[agenceDestinatrice] = ?,[observation] = ?,[statut] = ?,[Compteur] = ?,[idUser] = ? WHERE [idBonNonLivre] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateEmission),htmlentities($numBon),htmlentities($agence),htmlentities($observation),htmlentities($statut),htmlentities($compteur),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateEmission],[numeroBon],[agenceDestinatrice],[observation],[statut],[Compteur],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($dateEmission),htmlentities($numBon),htmlentities($agence),htmlentities($observation),htmlentities($statut),htmlentities($compteur),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourCon($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationControl] = ? WHERE [idBonNonLivre] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function selectCompteur($compteur)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [Compteur] = ".$compteur." ORDER BY [idBonNonLivre] DESC";
		return self::querySelect($sql);
        
    }
	
	public static function miseJour($dateLivraison,$dateSaisie,$chaffeur,$observationLivraison,$statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateLivraison] = ?, [dateSaisie] = ?, [chaffeur] = ?, [observationLivraison] = ?, [statut] = ? WHERE [idBonNonLivre] = ?';
		$param = array(htmlentities($dateLivraison),htmlentities($dateSaisie),htmlentities($chaffeur),htmlentities($observationLivraison),htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourCompteur($compteur,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [Compteur] = ? WHERE [idBonNonLivre] = ?';
		$param = array(htmlentities($compteur),htmlentities($id));
		return self::query($sql, $param);
        
    }
    
}