<?php

namespace Core\Database;

use Core\Model\Table;

class ProposVeilles extends Table
{
	
    protected static $table = 'Tb_ProposVeilles';

    public static function save($dateEntree,$codeArticle,$designation,$famille,$statut,$action,$dateDebut,$dateFin,$idPrdtRotationLent,$observation,$idUser)
    {	
		$sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[statut],[actions],[dateDebut],[dateFin],[idPrdtRotationLent],[observation],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
		$param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($statut),htmlentities($action),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($idPrdtRotationLent),htmlentities($observation),htmlentities($idUser));
		return self::query($sql, $param);
        
    }
	
	public static function SearchPrdtLent($id){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idPrdtRotationLent] = ".$id;
        $param = array();
        return self::querySelect($sql,$param);
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idProposVeilles] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticle($code){
		
        $sql = "SELECT * FROM [dbo].[Tb_ProposVeilles] WHERE [codeArticle] = '".$code."'";
        return self::querySelect($sql,null);
    }
	
	
	// pour le dashboard 
	
    public static function numberProposVeillesByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberProposVeillesEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberProposVeillesNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberProposVeillesTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberProposVeillesAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }   
	
	

}