<?php

namespace Core\Database;

use Core\Model\Table;

class ProspectionRep extends Table
{
	
    protected static $table = 'Tb_ProspectionRep';
	
	// [idProspectionRep]
      // ,[dateEntree],[nbreProspectionVisite],[nbreProspectionTel],[nbreB2C],[nbreB2R] ,[nbreB2T],[nbreB2B],[nbreCmd],[representant] ,[idUser],[nbreTotal]

    public static function save($dateEntree,$nbreProspectionVisite,$nbreProspectionTel,$nbreB2C,$nbreB2R,$nbreB2T,$nbreB2B,$nbreCmd,$representant,$nbreTotal,$statut,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[nbreProspectionVisite] = ?,[nbreProspectionTel] = ?,[nbreB2C] = ?,[nbreB2R] = ?,[nbreB2T] = ?,[nbreB2B] = ?,[nbreCmd] = ?,[representant] = ?,[idUser] = ?,[nbreTotal]= ?,[statut]= ? WHERE [idProspectionRep] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($nbreProspectionVisite),htmlentities($nbreProspectionTel),htmlentities($nbreB2C),htmlentities($nbreB2R),htmlentities($nbreB2T),htmlentities($nbreB2B),htmlentities($nbreCmd),htmlentities($representant),htmlentities($idUser),htmlentities($nbreTotal),htmlentities($statut),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[nbreProspectionVisite],[nbreProspectionTel],[nbreB2C],[nbreB2R] ,[nbreB2T],[nbreB2B],[nbreCmd],[representant],[idUser],[nbreTotal],[statut]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($nbreProspectionVisite),htmlentities($nbreProspectionTel),htmlentities($nbreB2C),htmlentities($nbreB2R),htmlentities($nbreB2T),htmlentities($nbreB2B),htmlentities($nbreCmd),htmlentities($representant),htmlentities($idUser),htmlentities($nbreTotal),htmlentities($statut));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCaisseDayId($today,$representant)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [representant] = '".$representant."'";
		return self::querySelect($sql);
        
    }
	
	 // Sur une periode 
	 
	public static function numberProspectionRepAgence($idAgence,$begin,$end)
	{
		$sql = "SELECT SUM(pr.[nbreTotal])
				FROM [dbo].[Tb_ProspectionRep] pr
				INNER JOIN [dbo].[Tb_User] u 
					ON pr.[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
					ON a.[idAgence] = u.[agence]
					WHERE pr.[dateEntree] BETWEEN '".$begin."' AND '".$end."'
			AND a.[idAgence] = ".$idAgence;
			
		return self::querySelect($sql);
    }
	
	public static function numberProspectionRepAgenceCours($idAgence,$begin,$end)
	{
		$sql = "SELECT SUM(pr.[nbreTotal])
				FROM [dbo].[Tb_ProspectionRep] pr
				INNER JOIN [dbo].[Tb_User] u 
					ON pr.[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
					ON a.[idAgence] = u.[agence]
					WHERE pr.[dateEntree] BETWEEN '".$begin."' AND '".$end."'
					AND pr.[statut] = 'En Cours  ' 
					AND a.[idAgence] = ".$idAgence;
			
		return self::querySelect($sql);
    }
	
	public static function numberProspectionRepAgenceNull($idAgence,$begin,$end)
	{
		$sql = "SELECT SUM(pr.[nbreTotal])
				FROM [dbo].[Tb_ProspectionRep] pr
				INNER JOIN [dbo].[Tb_User] u 
					ON pr.[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
					ON a.[idAgence] = u.[agence]
					WHERE pr.[dateEntree] BETWEEN '".$begin."' AND '".$end."'
					AND pr.[statut] IS NULL 
					AND a.[idAgence] = ".$idAgence;
			
		return self::querySelect($sql);
    }
	
	public static function numberProspectionRepAgenceTermine($idAgence,$begin,$end)
	{
		$sql = "SELECT SUM(pr.[nbreTotal])
				FROM [dbo].[Tb_ProspectionRep] pr
				INNER JOIN [dbo].[Tb_User] u 
					ON pr.[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
					ON a.[idAgence] = u.[agence]
					WHERE pr.[dateEntree] BETWEEN '".$begin."' AND '".$end."'
					AND pr.[statut] = 'Termine   ' 
					AND a.[idAgence] = ".$idAgence;
			
		return self::querySelect($sql);
    }
	
	public static function numberProspectionRepAgenceAnnule($idAgence,$begin,$end)
	{
		$sql = "SELECT SUM(pr.[nbreTotal])
				FROM [dbo].[Tb_ProspectionRep] pr
				INNER JOIN [dbo].[Tb_User] u 
					ON pr.[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
					ON a.[idAgence] = u.[agence]
					WHERE pr.[dateEntree] BETWEEN '".$begin."' AND '".$end."'
					AND pr.[statut] = 'Annule    ' 
					AND a.[idAgence] = ".$idAgence;
			
		return self::querySelect($sql);
    }
    
}