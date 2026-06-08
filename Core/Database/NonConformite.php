<?php

namespace Core\Database;

use Core\Model\Table;

class NonConformite extends Table
{

    protected static $table = 'Tb_NonConformite';

    public static function save($dateEntree,$code,$designation,$famille,$declarant,$origine,$constateur,$description,$actionMener,$suggestion,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[codeArticle] = ?,[designation] = ?,[famille] = ?,[declarant] = ?,[origine] = ?,[constateur] = ?,[description] = ?,[actionMener] = ?,[suggestion] = ?,[idUser] = ? WHERE [idNonConformite] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($code),htmlentities($designation),htmlentities($famille),htmlentities($declarant),htmlentities($origine),htmlentities($constateur),htmlentities($description),htmlentities($actionMener),htmlentities($suggestion),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[declarant],[origine],[constateur],[description],[actionMener],[suggestion],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($code),htmlentities($designation),htmlentities($famille),htmlentities($declarant),htmlentities($origine),htmlentities($constateur),htmlentities($description),htmlentities($actionMener),htmlentities($suggestion),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourAchat($observation,$id)
		{
			$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [commentaireAchat] = ? WHERE [idNonConformite] = ?';
			$param = array(htmlentities($observation),htmlentities($id));
			return self::query($sql, $param);
			
		}
		
		public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idNonConformite] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function SelectAll($dateDebut,$dateFin)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [dateEntree] BETWEEN CONVERT(datetime, '".$dateDebut."', 103) AND CONVERT(datetime, '".$dateFin."', 103)";
		$param = array();
        return self::querySelect($sql,$param);
    }
	
	// POUR LE DASHBORD
	
	
	public static function numberNonConformiteByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNonConformiteEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNonConformiteNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNonConformiteTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND  [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNonConformiteAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }


}