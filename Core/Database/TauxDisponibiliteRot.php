<?php

namespace Core\Database;

use Core\Model\Table;

class TauxDisponibiliteRot extends Table
{

    protected static $table = 'Taux_disponibilite_reseau_Lente';
	
	public static function selectAll()
    {
		$sql = " SELECT [type]
				  ,[origine]
				  ,[ref]
				  ,[DESIGNATION]
				  ,[FAMILLE]
				  ,[Famille_Fiche_PDG]
				  ,[STOCK_DATE]
				  ,[objectif_stock_mensuel_reseau]
				  ,[objectif_stock]
				  ,[Taux disponibilite]
				  ,[qte_production]
				  ,[CA_90J]
			  FROM [basex3].[dbo].[Taux_disponibilite_reseau_Lente]";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}