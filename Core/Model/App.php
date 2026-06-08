<?php

namespace Core\Model;

use Core\Auth\DBAuth;

class App{

    private static $auth;
    private static $scripts = [];
    private static $styles = [];
    const DB_SERVERNAME = 'PC\SQLEXPRESS1';
    const DB_USER = '';
    const DB_NAME = 'GMAO';
    const DB_PASS = '';

    private static $database;

    public static function getDB (){
        if( self::$database === null){
            self::$database = new Database(self::DB_SERVERNAME,self::DB_USER,self::DB_NAME,self::DB_PASS);
        }
        return self::$database;
    }

    public static function getDBAuth(){
        if(self::$auth === null){
            self::$auth = new DBAuth(Session::getInstance());
        }
        return self::$auth;
    }

    public static function deleteSession(){
        unset($_SESSION);
    }

    public static function url($url){
        return 'index.php?p='.$url;
    }

    public static function interdit(){
        header('Location:interdit.php');
    }

    public static function redirect($page){
        header("location: $page");
        exit();
    }

    public static function error(){
        header('HTTP/1.0 403 FORBIDDEN');
        die('Acces interdit');
    }

    public static function getRoute(){
        if(isset($_GET['p'])){
            $p = $_GET['p'];
        }else{
            $p = 'Home.index';
        }

        $page = explode('.', $p);
        if ($page[0] == 'ajax'){
            $controller = 'Core\Controller\\'.ucfirst($page[1]).'Controller';
            $action = $page[2];
            $controller = new $controller();
            $controller->$action();
        }else {
            $path = 'Views/'.ucfirst($page[0]).'/'.($page[1]).'.php';
            $test = file_exists($path);

            $controller = 'Core\Controller\\'.ucfirst($page[0]).'Controller';
            $action = $page[1];

            $controller = new $controller();
            $controller->$action();
        }
    }

    public static function addScript($script, $isSource = false, $isDefault = false){
        if ($isSource){
            if($isDefault){
                self::$scripts['default'][] = '<script src="'.$script.'?token='.date('YmdH').'" type="text/javascript"></script>'."\r\n";
            }else{
                self::$scripts['source'][] = '<script src="'.$script.'?token='.date('YmdH').'" type="text/javascript"></script>'."\r\n";
            }
        }else{
            self::$scripts['script'][] = '<script type="text/javascript">$(document).ready(function(){'.$script.'});</script>'."\r\n";
        }
    }

    public static function addStyle($style, $isSource = false, $isDefault = false){
        if($isSource){
            if($isDefault){
                self::$styles['default'][] = '<link href="'.$style.'?token='.date('YmdH').'" rel="stylesheet" type="text/css" media="all">'."\r\n";
            }else{
                self::$styles['source'][] = '<link href="'.$style.'?token='.date('YmdH').'" rel="stylesheet" type="text/css" media="all">'."\r\n";
            }
        }else{
            self::$styles['script'][] = '<style type="text/css">'.$style.'</style>'."\r\n";
        }
    }
}

?>