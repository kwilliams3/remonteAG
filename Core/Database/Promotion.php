<?php

namespace Core\Database;

use Core\Model\Table;

class Promotion extends Table
{

    protected static $table = 'Tb_Promotion';

    public static function save($codeArticle,$designation,$famille,$dateEntree,$description,$numeroPromo,$dateDebut,$dateFin,$TarifActuel,$TarifPromo,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?, [designation] = ?, [famille] = ?, [dateEntree] = ?, [description] = ?, [numeroPromo] = ? , [dateDebut] = ? , [dateFin] = ? , [TarifActuel] = ? , [TarifPromo] = ?, [idUser] = ? WHERE [idPromotion] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($dateEntree),htmlentities($description),htmlentities($numeroPromo),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($TarifActuel),htmlentities($TarifPromo),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle], [designation], [famille], [dateEntree], [description], [numeroPromo] , [dateDebut] , [dateFin] , [TarifActuel] , [TarifPromo], [idUser] ) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($dateEntree),htmlentities($description),htmlentities($numeroPromo),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($TarifActuel),htmlentities($TarifPromo),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }


	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idPromotionChantier] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberPromotions()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionsEnCours()
    {
		$date = date('d-m-Y');
		$today = date("Y-m-d h:m:s");
		
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateFin] >= '".$today."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionsTermine()
    {
		$date = date('d-m-Y');
		$today = date("Y-m-d h:m:s");
		
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateFin] <= '".$today."'";
		return self::querySelect($sql);
        
    }

}



