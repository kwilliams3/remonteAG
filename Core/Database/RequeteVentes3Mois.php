<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class RequeteVentes3Mois extends Table
{

    protected static $table = 'VENTE_3MOIS_TT';

	public static function SelectAll()
    {
		$user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
		
		$today = date("d-m-Y");
		$todayBegin = date("1-m-Y");
		
		$sql = "SELECT * FROM [dbo].[VENTE_3MOIS_TT]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAllByAgence()
    {
		$user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
		
		$today = date("d-m-Y");
		$todayBegin = date("1-m-Y");
		
		$sql = "SELECT * FROM [dbo].[VENTE_3MOIS_TT] WHERE [SITE] = '".$user['site']."'";
		$param = array();
		
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectByAgence($site)
    {
		$user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
		
		$today = date("d-m-Y");
		$todayBegin = date("1-m-Y");
		
		$sql = "SELECT * FROM [dbo].[VENTE_3MOIS_TT] WHERE [SITE] = '".$site."'";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectByAgenceCde($codeArt,$site)
    {
		
		$today = date("d-m-Y");
		$todayBegin = date("1-m-Y");
		
		$sql = "SELECT * FROM [dbo].[VENTE_3_MOIS] WHERE [SITE] = '".$site."' AND [CODEX3] = '".$codeArt."'";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAgence($site)
    {
		
		$today = date("d-m-Y");
		$todayBegin = date("1-m-Y");
		
		$sql = "SELECT * FROM [dbo].[VENTE_3_MOIS] WHERE [SITE] = '".$site."' AND [DATE_FACTURE] BETWEEN CONVERT(datetime, '".$todayBegin."', 103) AND CONVERT(datetime, '".$today."', 103)";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }

	
}
