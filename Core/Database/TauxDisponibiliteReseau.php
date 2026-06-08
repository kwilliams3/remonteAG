<?php

namespace Core\Database;

use Core\Model\Table;

class TauxDisponibiliteReseau extends Table
{

    protected static $table = 'Taux_disponibilite_reseau';
	
	public static function selectAll()
    {
		$sql = " SELECT [type]
				  ,[origine]
				  ,[ref]
				  ,[DESIGNATION]
				  ,[FAMILLE]
				  ,[Famille_Fiche_PDG]
				  ,[Taux disponibilite]
				  ,[STOCK_DATE]
				  ,[objectif_stock_mensuel_reseau]
				  ,[objectif_stock]
				  ,[qte_production]
				  ,[Dernier_reception_MAG_CENT]
				  ,[Date_derner_recep_MAG_C]
				  ,[QTE_a_commander]
				  ,[type_rotation]
			  FROM [basex3].[dbo].[Taux_disponibilite_reseau]";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	
	public static function selectByFamille($famille)
    {
		$sql = " SELECT [type]
				  ,[origine]
				  ,[ref]
				  ,[DESIGNATION]
				  ,[FAMILLE]
				  ,[Famille_Fiche_PDG]
				  ,[Taux disponibilite]
				  ,[STOCK_DATE]
				  ,[objectif_stock_mensuel_reseau]
				  ,[objectif_stock]
				  ,[qte_production]
				  ,[Dernier_reception_MAG_CENT]
				  ,[Date_derner_recep_MAG_C]
				  ,[QTE_a_commander]
				  ,[type_rotation]
				  
			  FROM [basex3].[dbo].[Taux_disponibilite_reseau] WHERE [FAMILLE] = '".$famille."'";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	
	public static function searchFamille(){
		
        $sql = "SELECT distinct [FAMILLE] FROM [dbo].[Taux_disponibilite_reseau]";
        return self::querySelect($sql,null,true,'ERP');
    }
	

}