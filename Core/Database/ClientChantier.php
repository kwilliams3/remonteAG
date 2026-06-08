<?php

namespace Core\Database;

use Core\Model\Table;

class ClientChantier extends Table
{
	
    protected static $table = 'Tb_ClientChantier';

    public static function save($nomClient,$numeroClient,$ville,$quatier,$indications,$longitude,$latitude,$niveauChantier,$potentiel,$realisation,$representants,$numeroRep,$observations,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [nomClient] = ?,[numeroClient] = ?,[ville] = ?,[quatier] = ?,[indications] = ?,[longitude] = ?,[latitude] = ?,[niveauChantier] = ?,[potentiel] = ?,[realisation] = ?,[representants] = ?,[numeroRep] = ?,[observations] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idClientChantier] = ?';
            $param = array(htmlentities($nomClient),htmlentities($numeroClient),htmlentities($ville),htmlentities($quatier),htmlentities($indications),htmlentities($longitude),htmlentities($latitude),htmlentities($niveauChantier),htmlentities($potentiel),htmlentities($realisation),htmlentities($representants),htmlentities($numeroRep),htmlentities($observations),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([nomClient],[numeroClient],[ville],[quatier],[indications],[longitude],[latitude],[niveauChantier],[potentiel],[realisation],[representants],[numeroRep],[observations],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($nomClient),htmlentities($numeroClient),htmlentities($ville),htmlentities($quatier),htmlentities($indications),htmlentities($longitude),htmlentities($latitude),htmlentities($niveauChantier),htmlentities($potentiel),htmlentities($realisation),htmlentities($representants),htmlentities($numeroRep),htmlentities($observations),htmlentities($dateEntree),htmlentities($idUser));
			
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourAgence($realisations,$niveauChantier,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [realisation] = ?, [niveauChantier] = ? WHERE [idClientChantier] = ?';
		$param = array(htmlentities($realisations),htmlentities($niveauChantier),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourCcial($observations,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationsCcial] = ? WHERE [idClientChantier] = ?';
		$param = array(htmlentities($observations),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idClientChantier] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberClientChantier()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	// pour le dashboard 
	
    public static function numberClientChantierByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	 
	 // Sur une periode 
	 
	public static function numberClientChantierAgence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_ClientChantier],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_ClientChantier].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_ClientChantier],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_ClientChantier].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					    AND [statut] = 'En Cours  '";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_ClientChantier],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_ClientChantier].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_ClientChantier],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_ClientChantier].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine   '"; 
		return self::querySelect($sql);
        
    }
	
	public static function numberClientChantierAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_ClientChantier],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_ClientChantier].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
				        AND [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }

}