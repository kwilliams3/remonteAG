<?php

namespace Core\Database;

use Core\Model\Table;

class ClientsNew2080 extends Table {
	
	
    protected static $table = 'Tb_ClientsNew2080';
	
    public static function save($dateEntree,$codeClient,$nomClient,$nomVendeur,$telephoneClient,$localisation,$type,$familleProduits,$potentielMensuel,$statut,$ristourne,$contrat,$observationAg,$idUser,$idAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[codeClientX3] = ?,[nomClient] = ?,[nomVendeur] = ?,[telephoneClient] = ?,[localisation] = ?,[type] = ?,[familleProduits] = ?,[potentielMensuel] = ? ,[statut] = ? ,[ristourne] = ? ,[contrat] = ? ,[observationAg] = ? ,[idUser] = ? ,[idAgence] = ? WHERE [idClientsNew2080] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codeClient),htmlentities($nomClient),htmlentities($nomVendeur),htmlentities($telephoneClient),htmlentities($localisation),htmlentities($type),htmlentities($familleProduits),htmlentities($potentielMensuel),htmlentities($statut),htmlentities($ristourne),htmlentities($contrat),htmlentities($observationAg),htmlentities($idUser),htmlentities($idAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeClientX3],[nomClient],[nomVendeur],[telephoneClient],[localisation],[type],[familleProduits],[potentielMensuel],[statut],[ristourne],[contrat],[observationAg],[idUser],[idAgence]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($codeClient),htmlentities($nomClient),htmlentities($nomVendeur),htmlentities($telephoneClient),htmlentities($localisation),htmlentities($type),htmlentities($familleProduits),htmlentities($potentielMensuel),htmlentities($statut),htmlentities($ristourne),htmlentities($contrat),htmlentities($observationAg),htmlentities($idUser),htmlentities($idAgence));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCcial] = ? WHERE [idClientsNew2080] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourFamille($famille,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [familleProduits] = ? WHERE [idClientsNew2080] = ?';
		$param = array(htmlentities($famille),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idClientsNew2080] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	// POUR LE DASHBORD
	
	
	public static function numberClient2080ByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	// pour les kpi agences
	
	public static function numberClientNew2080Agence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*)
			  FROM [dbo].[Tb_ClientsNew2080]
			  INNER JOIN [dbo].[Tb_User] u 
				ON [dbo].[Tb_ClientsNew2080].[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
				ON a.[idAgence] = u.[agence]
				
				WHERE 
				[Tb_ClientsNew2080].[dateEntree] BETWEEN '".$begin."' AND '".$end."'
				AND a.[idAgence] = ".$idAgence;
				
		return self::querySelect($sql);
        
    }
	
	public static function numberClientNew2080AgenceEncours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*)
			  FROM [dbo].[Tb_ClientsNew2080] 
			  INNER JOIN [dbo].[Tb_User] u 
				ON [dbo].[Tb_ClientsNew2080].[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
				ON a.[idAgence] = u.[agence]
				
				WHERE 
				[Tb_ClientsNew2080].[dateEntree] BETWEEN '".$begin."' AND '".$end."'
				AND [Tb_ClientsNew2080].[statut] = 'En cours  '
				AND a.[idAgence] = ".$idAgence;
				
		return self::querySelect($sql);
        
    }
	
	public static function numberClientNew2080AgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*)
			  FROM [dbo].[Tb_ClientsNew2080] 
			  INNER JOIN [dbo].[Tb_User] u 
				ON [dbo].[Tb_ClientsNew2080].[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
				ON a.[idAgence] = u.[agence]
				
				WHERE 
				[Tb_ClientsNew2080].[dateEntree] BETWEEN '".$begin."' AND '".$end."'
				AND [Tb_ClientsNew2080].[statut] IS NULL
				AND a.[idAgence] = ".$idAgence;
				
		return self::querySelect($sql);
        
    }
	
	public static function numberClientNew2080AgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*)
			  FROM [dbo].[Tb_ClientsNew2080] 
			  INNER JOIN [dbo].[Tb_User] u 
				ON [dbo].[Tb_ClientsNew2080].[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
				ON a.[idAgence] = u.[agence]
				
				WHERE 
				[Tb_ClientsNew2080].[dateEntree] BETWEEN '".$begin."' AND '".$end."'
				AND [Tb_ClientsNew2080].[statut] = 'Termine   '
				AND a.[idAgence] = ".$idAgence;
				
		return self::querySelect($sql);
        
    }
	
	public static function numberClientNew2080AgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*)
			  FROM [dbo].[Tb_ClientsNew2080] 
			  INNER JOIN [dbo].[Tb_User] u 
				ON [Tb_ClientsNew2080].[idUser] = u.[idUser]
				INNER JOIN [dbo].[Tb_Agence] a 
				ON a.[idAgence] = u.[agence]
				
				WHERE 
				[Tb_ClientsNew2080].[dateEntree] BETWEEN '".$begin."' AND '".$end."'
				AND [Tb_ClientsNew2080].[statut] = 'Annule    '
				AND a.[idAgence] = ".$idAgence;
				
		return self::querySelect($sql);
        
    }
	
	

}