<?php

namespace Core\Database;

use Core\Model\Table;

class PrdtsRotationLente extends Table
{

    protected static $table = 'Tb_PrdtsRotationLente';

    public static function save($dateEntree,$codex3,$designation,$famille,$qtiteStock,$prixGros,$montantTotal,$observations,$idAgence,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[codeArticle] = ? ,[designation] = ?,[famille] = ?,[qtiteStock] = ?,[prixGros] = ?,[montantTotal] = ?,[observations] = ? ,[idAgence] = ? ,[idUser] = ? WHERE [idPrdtsRotationLente] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codex3),htmlentities($designation),htmlentities($famille),htmlentities($qtiteStock),htmlentities($prixGros),htmlentities($montantTotal),htmlentities($observations),htmlentities($idAgence),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[qtiteStock],[prixGros],[montantTotal],[observations],[idAgence],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($codex3),htmlentities($designation),htmlentities($famille),htmlentities($qtiteStock),htmlentities($prixGros),htmlentities($montantTotal),htmlentities($observations),htmlentities($idAgence),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function oldArticle($codex3,$end,$agence){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codex3."' AND [dateEntree] = '".$end."' AND [idAgence] = ".$agence;
        $param = array();
        return self::querySelect($sql,$param);
    }
    
	public static function miseJourActions($actionsMenes,$statut,$dateAction,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [actionsMenes] = ?, [statut] = ?, [dateAction] = ? WHERE [idPrdtsRotationLente] = ?';
		$param = array(htmlentities($actionsMenes),htmlentities($statut),htmlentities($dateAction),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function lastInsert(){
        $sql = 'SELECT MAX([idPrdtsRotationLente]) AS last FROM [dbo].['.self::getTable().']';
        return self::querySelect($sql);
    }
	
	public static function NbrePrdtRotationLent(){
        $sql = 'SELECT        AG.nomMag AS agence, COUNT(AC.idUser) AS NBRPRDTROT, MONTH(AC.dateEntree) AS MOIS, YEAR(AC.dateEntree) AS ANNEE
				FROM            dbo.Tb_PrdtsRotationLente AS AC INNER JOIN
										 dbo.Tb_User AS US ON US.idUser = AC.idUser INNER JOIN
										 dbo.Tb_Agence AS AG ON AG.idAgence = US.agence
				GROUP BY AG.nomMag, AC.idUser, MONTH(AC.dateEntree), YEAR(AC.dateEntree)';
        return self::querySelect($sql);
    }
	
	// POUR LE DASHBORD
	
	public static function numberPrdtRotLenteByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtRotLenteByPeriodEncours($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [actionsMenes] IS NULL AND [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtRotLenteByPeriodTermine($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [actionsMenes] IS NOT NULL AND [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }

	
	

}