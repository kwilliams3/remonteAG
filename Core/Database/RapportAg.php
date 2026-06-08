<?php

namespace Core\Database;

use Core\Model\Table;

class RapportAg extends Table
{

    protected static $table = 'Tb_RapportAG';
    

    public static function save($dateEntree,$objectifsVeilles,$realisationsVeilles,$observationsVeilles,$propositionsVeilles,$objectifsNewClient
            ,$realisationsNewClient,$observationsNewClient,$propositionsNewClient,$outilsTravail,$tempsLivraisonClient,$idUser,$agence,$id = null)
    {
        if (isset($id)) {
            
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[objectifsVeilles] = ?,[realisationsVeilles] = ?,
            [observationsVeilles] = ?,[propositionsVeilles] = ?,[objectifsNewClient] = ?,[realisationsNewClient] = ?,[observationsNewClient] = ?,
            [propositionsNewClient] = ?,[outilsTravail] = ?,[tempsLivraisonClient] = ?,[idUser] = ?,[agence] = ? WHERE [idRapportAG] = ?';
            
            $param = array(htmlentities($dateEntree),htmlentities($objectifsVeilles),htmlentities($realisationsVeilles),htmlentities($observationsVeilles),
            htmlentities($propositionsVeilles),htmlentities($objectifsNewClient),htmlentities($realisationsNewClient),htmlentities($observationsNewClient),htmlentities($propositionsNewClient),
            htmlentities($outilsTravail),htmlentities($tempsLivraisonClient),htmlentities($idUser),htmlentities($agence),htmlentities($id));
            return self::query($sql, $param);
            
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[objectifsVeilles],[realisationsVeilles],[observationsVeilles],[propositionsVeilles],
            [objectifsNewClient],[realisationsNewClient],[observationsNewClient],[propositionsNewClient],[outilsTravail],[tempsLivraisonClient],[idUser],[agence]) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ';
            
            $param = array(htmlentities($dateEntree),htmlentities($objectifsVeilles),htmlentities($realisationsVeilles),
            htmlentities($observationsVeilles),htmlentities($propositionsVeilles),htmlentities($objectifsNewClient),
            htmlentities($realisationsNewClient),htmlentities($observationsNewClient),htmlentities($propositionsNewClient),
            htmlentities($outilsTravail),htmlentities($tempsLivraisonClient),htmlentities($idUser),htmlentities($agence));
            
            return self::query($sql, $param);
        }
    }
    
    // cette requete recupere le rapport du mot deja saisi
	
    public static function rapportActuel($agence)
    {
		$sql = "SELECT * FROM [". self::getTable() ."] WHERE MONTH(dateEntree) = MONTH(GETDATE()) AND agence =".$agence;
        
		return self::querySelect($sql);
        
    }

}