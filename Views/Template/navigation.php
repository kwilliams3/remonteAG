<?php

use Core\Model\App;
use Core\Model\Session;
use Core\Database\Client;

$params = $_GET;
$param = $_GET;

$auth = App::getDBAuth();
$session = Session::getInstance();

if(isset($_SESSION['user'])){

    $user = $_SESSION['user'];
    $montantVentes = $_SESSION['montantVentes'];
    $montantVentesAll = $_SESSION['montantVentesAll'];
    $objectifAgences = $_SESSION['objectifAgences'];
    
    // Récupérer le login pour le message de déconnexion
    $userLogin = $user['login'];
    
}else{
    App::redirect(App::url('home.index'));
}
  
$CAP = round((100*$montantVentes)/$user['objectif'], 2); 
$CAPGlobal = round((100*$montantVentesAll)/$objectifAgences, 2); 
$nbreJrs = (int)date("d");
$avance = ($user['objectif']*$nbreJrs)/30;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="utf-8" />
    <title>Incidents Agence</title>
    <meta name="description" content="Static &amp; Dynamic Tables" />
    <meta name="description" content="top menu &amp; navigation" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

    <!-- bootstrap & fontawesome -->
    <link href="Public/css/bootstrap/css/bootstrap.min.css" rel="stylesheet" /> 
    <link rel="stylesheet" href="Public/css/bootstrap.min.css" />
    <link rel="stylesheet" href="Public/css/css/fontawesome.css" />
    <link rel="stylesheet" href="Public/css/css/fontawesome.min.css" />
    <link rel="stylesheet" href="Public/css/css/all.css" />
    <link rel="stylesheet" href="Public/css/css/all.min.css" />
    <link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="Public/css/jquery-ui.min.css" />
    <link rel="stylesheet" href="Public/css/ui.jqgrid.min.css" />
    <link rel="stylesheet" href="Public/css/chosen.min.css" />
    <link rel="stylesheet" href="Public/css/fonts.googleapis.com.css" /> 
    <link rel="stylesheet" href="Public/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />
    <link rel="stylesheet" href="Public/css/ace-skins.min.css" />
    <link rel="stylesheet" href="Public/css/ace-rtl.min.css" />

    <!--[if lte IE 9]>
    <link rel="stylesheet" href="Public/css/ace-part2.min.css" class="ace-main-stylesheet" />
    <![endif]-->

    <!--[if lte IE 9]>
    <link rel="stylesheet" href="Public/css/ace-ie.min.css" />
    <![endif]-->

    <!-- ace settings handler -->
    <script src="Public/js/ace-extra.min.js"></script>

    <!--[if lte IE 8]>
    <script src="Public/js/html5shiv.min.js"></script>
    <script src="Public/js/respond.min.js"></script>
    <![endif]-->

    <!-- ===== STYLES MODERNES ===== -->
    <style>
        /* 1. Cacher les éléments de l'ancienne interface */
        #navbar, 
        .main-container > .sidebar,
        .footer,
        .navbar,
        .sidebar,
        .main-container .ace-save-state,
        .page-content > *:not(#modern-interface) {
            display: none !important;
        }

        /* 2. Reset complet */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #f1f5f9 !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            min-height: 100vh !important;
        }

        /* 3. Interface moderne */
        #modern-interface {
            display: block !important;
            position: relative !important;
            z-index: 999999 !important;
            width: 100% !important;
        }

        /* HEADER */
        .mi-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 16px 32px;
            color: white;
            width: 100%;
            box-sizing: border-box;
            border-bottom: 3px solid #3b82f6;
        }

        .mi-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .mi-logo h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: white;
        }

        .mi-logo p {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 13px;
        }

        /* KPI Badges */
        .mi-kpi-badges {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .mi-kpi-badge {
            background: rgba(255,255,255,0.1);
            padding: 10px 18px;
            min-width: 130px;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            flex-direction: column;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .mi-kpi-badge:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }

        .mi-kpi-badge .mi-label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .mi-kpi-badge .mi-value {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
        }

        .mi-kpi-badge .mi-value i {
            font-size: 16px;
            color: #3b82f6;
        }

        .mi-text-success { color: #4ade80; }
        .mi-text-warning { color: #fbbf24; }
        .mi-text-danger { color: #f87171; }

        /* User Menu */
        .mi-user-menu {
            position: relative;
        }

        .mi-user-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            padding: 6px 16px 6px 10px;
            cursor: pointer;
            font-size: 14px;
            border-radius: 30px;
            transition: all 0.2s ease;
        }

        .mi-user-btn:hover {
            background: rgba(255,255,255,0.15);
            border-color: #3b82f6;
        }

        .mi-avatar {
            width: 32px;
            height: 32px;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            border-radius: 50%;
        }

        .mi-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 8px;
            background: white;
            width: 260px;
            display: none;
            z-index: 1000;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .mi-dropdown.mi-show {
            display: block;
        }

        .mi-dropdown a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #1e293b;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s ease;
        }

        .mi-dropdown a:last-child {
            border-bottom: none;
        }

        .mi-dropdown a i {
            width: 20px;
            color: #3b82f6;
        }

        .mi-dropdown a:hover {
            background: #f8fafc;
            padding-left: 28px;
        }

        .mi-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 4px 0;
        }

        /* ===== NAVIGATION PRINCIPALE - 10 MODULES PAR LIGNE ===== */
        .mi-nav {
            background: white;
            padding: 24px 32px;
            border-bottom: 1px solid #e2e8f0;
            max-height: none;
            overflow-y: visible;
        }

        .mi-nav-list {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 10px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        /* Ajustement pour les grands écrans */
        @media (min-width: 1600px) {
            .mi-nav-list {
                grid-template-columns: repeat(10, 1fr);
            }
        }

        /* Pour les écrans moyens */
        @media (max-width: 1400px) and (min-width: 1200px) {
            .mi-nav-list {
                grid-template-columns: repeat(8, 1fr);
            }
        }

        @media (max-width: 1200px) and (min-width: 992px) {
            .mi-nav-list {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        @media (max-width: 992px) and (min-width: 768px) {
            .mi-nav-list {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 768px) {
            .mi-nav-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .mi-nav-list {
                grid-template-columns: 1fr;
            }
        }

        .mi-nav-item {
            position: relative;
            min-width: 0;
        }

        .mi-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 12px 8px;
            color: #1e293b;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            width: 100%;
            height: 100%;
            text-align: center;
            word-break: break-word;
        }

        .mi-nav-link:hover {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .mi-nav-link i {
            font-size: 22px !important;
            margin-bottom: 4px;
            color: #3b82f6;
            transition: all 0.2s ease;
        }

        .mi-nav-link:hover i {
            color: white;
            transform: scale(1.1);
        }

        .mi-nav-link span {
            display: block;
            line-height: 1.2;
        }

        /* ===== SOUS-MENU AMÉLIORÉ - RESTE OUVERT QUAND ON DESCEND ===== */
        .mi-nav-item {
            position: relative;
        }

        /* Zone de transition invisible entre le bouton et le sous-menu */
        .mi-nav-item::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 15px;
            background: transparent;
            pointer-events: auto;
            z-index: 9999;
        }

        .mi-submenu {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            right: 0;
            background: white;
            min-width: 280px;
            max-width: 100%;
            max-height: 400px;
            overflow-y: auto;
            overflow-x: hidden;
            opacity: 0;
            visibility: hidden;
            z-index: 10000;
            border-radius: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            margin-top: 0;
            padding: 8px 0;
            border: 1px solid #3b82f6;
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 #e2e8f0;
            transition: opacity 0.2s ease, visibility 0.2s ease, transform 0.2s ease;
            transform: translateY(-10px);
        }

        /* Affichage au survol du bouton OU du sous-menu OU de la zone de transition */
        .mi-nav-item:hover .mi-submenu,
        .mi-submenu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Style de la flèche */
        .mi-submenu::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #3b82f6;
        }

        .mi-submenu::after {
            content: '';
            position: absolute;
            top: -6px;
            left: 21px;
            width: 0;
            height: 0;
            border-left: 7px solid transparent;
            border-right: 7px solid transparent;
            border-bottom: 7px solid white;
        }

        .mi-submenu::-webkit-scrollbar {
            width: 6px;
        }

        .mi-submenu::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 8px;
        }

        .mi-submenu::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 8px;
        }

        .mi-submenu::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }

        .mi-submenu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #1e293b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s ease;
            white-space: normal;
            word-break: break-word;
        }

        .mi-submenu a:last-child {
            border-bottom: none;
        }

        .mi-submenu a i {
            width: 20px;
            font-size: 16px !important;
            color: #3b82f6;
            flex-shrink: 0;
        }

        .mi-submenu a:hover {
            background: #eff6ff;
            color: #3b82f6;
            padding-left: 28px;
        }

        .mi-submenu a:hover i {
            color: #3b82f6;
        }

        /* Contenu */
        .mi-content {
            padding: 32px;
            min-height: 500px;
            background: white;
            transition: opacity 0.2s ease-in-out;
        }

        /* Footer */
        .mi-footer {
            background: #f8fafc;
            padding: 16px 32px;
            text-align: center;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
        }

        /* Style pour les modals Bootstrap dans l'interface moderne */
        .modal {
            z-index: 1000000 !important;
        }

        .modal-backdrop {
            z-index: 999999 !important;
        }

        .modal.fade .modal-dialog {
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .modal.in .modal-dialog {
            transform: scale(1);
        }

        /* ===== MODERNISATION DES MODALS EXISTANTS ===== */
        .modal-content {
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
            overflow: hidden !important;
        }

        .modal-header {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 20px 24px !important;
        }

        .modal-header .table-header {
            font-size: 16px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            background: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            text-shadow: none !important;
            line-height: 1.5 !important;
        }

        .modal-header .close {
            background: none !important;
            border: none !important;
            font-size: 24px !important;
            color: #64748b !important;
            opacity: 0.7 !important;
            transition: all 0.2s ease !important;
            text-shadow: none !important;
            margin-top: -2px !important;
        }

        .modal-header .close:hover {
            opacity: 1 !important;
            transform: rotate(90deg) scale(1.1) !important;
            color: #ef4444 !important;
        }

        .modal-body {
            padding: 24px !important;
            background: white !important;
        }

        .modal-footer {
            background: #f8fafc !important;
            border-top: 1px solid #e2e8f0 !important;
            padding: 16px 24px !important;
        }

        /* Style des inputs */
        .modal-body .form-control {
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            font-size: 14px !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
            height: auto !important;
            background: white !important;
            color: #1e293b !important;
            width: 100% !important;
        }

        .modal-body .form-control:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
            outline: none !important;
        }

        .modal-body label {
            display: block !important;
            margin-bottom: 6px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            font-size: 13px !important;
        }

        .modal-body .block.clearfix {
            margin-bottom: 20px !important;
        }

        /* Style des icônes dans les inputs */
        .modal-body .input-icon {
            position: relative;
        }

        .modal-body .input-icon .fa {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 3;
            pointer-events: none;
        }

        .modal-body .input-icon input {
            padding-right: 35px !important;
        }

        /* Style des boutons */
        .modal-footer .btn {
            border: none !important;
            border-radius: 30px !important;
            padding: 8px 16px !important;
            font-weight: 500 !important;
            font-size: 13px !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
        }

        .modal-footer .btn-success {
            background: #3b82f6 !important;
            color: white !important;
        }

        .modal-footer .btn-success:hover {
            background: #2563eb !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3) !important;
        }

        .modal-footer .btn-danger {
            background: white !important;
            color: #475569 !important;
            border: 1px solid #e2e8f0 !important;
        }

        .modal-footer .btn-danger:hover {
            background: #fee2e2 !important;
            border-color: #ef4444 !important;
            color: #ef4444 !important;
            transform: translateY(-2px) !important;
        }

        /* Supprimer les styles Ace indésirables */
        .modal-body .input-icon-right {
            display: block !important;
        }

        .modal-body .ace-icon {
            font-size: 14px !important;
        }

        /* Espacement */
        .modal-body .space-24 {
            height: 24px !important;
        }

        /* Content Wrapper */
        .mi-content-wrapper {
            max-width: 1400px;
            margin: 0 auto 24px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* ===== STYLES POUR LE MESSAGE DE DÉCONNEXION ===== */
        .mi-logout-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mi-logout-overlay.mi-show {
            opacity: 1;
        }

        .mi-logout-modal {
            background: white;
            width: 90%;
            max-width: 400px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            padding: 32px;
            text-align: center;
            transform: scale(0.9) translateY(20px);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .mi-logout-overlay.mi-show .mi-logout-modal {
            transform: scale(1) translateY(0);
        }

        .mi-logout-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
            animation: pulse 2s infinite;
        }

        .mi-logout-icon i {
            font-size: 36px;
            color: white;
            animation: slideOut 1s ease infinite;
        }

        .mi-logout-modal h3 {
            margin: 0 0 12px;
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .mi-logout-modal p {
            margin: 8px 0;
            color: #475569;
            font-size: 16px;
            line-height: 1.5;
        }

        .mi-logout-modal strong {
            color: #3b82f6;
            font-weight: 600;
        }

        .mi-logout-message {
            font-size: 14px !important;
            color: #64748b !important;
            margin: 16px 0 24px !important;
            padding: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border-left: 3px solid #3b82f6;
        }

        .mi-logout-spinner {
            width: 48px;
            height: 48px;
            margin: 16px auto;
            border: 3px solid #e2e8f0;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .mi-logout-cancel {
            margin-top: 20px;
            width: 100%;
            justify-content: center;
            padding: 12px !important;
            font-size: 14px !important;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .mi-logout-cancel:hover {
            background: #fee2e2 !important;
            border-color: #ef4444 !important;
            color: #ef4444 !important;
        }

        /* ===== STYLES POUR LA PAGINATION AJAX ===== */
        .mi-loading {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(10px);
            z-index: 1000000;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .mi-loading i {
            margin-right: 10px;
            font-size: 20px;
        }

        .ajax-pagination {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .ajax-pagination:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .pagination a.loading {
            opacity: 0.5;
            pointer-events: none;
            position: relative;
        }

        .pagination a.loading:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            margin: -8px 0 0 -8px;
            border: 2px solid #fff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(59, 130, 246, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            }
        }

        @keyframes slideOut {
            0% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(5px);
            }
            100% {
                transform: translateX(0);
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ============================================================ */
        /* ===== CORRECTION POUR LES MODALS DES PAGES RUPTURES ===== */
        /* ============================================================ */
        .modal-header.modern-modal-header {
            background: linear-gradient(135deg, #0d1b3e, #1a2b5c) !important;
            border-bottom: none !important;
            padding: 20px 25px !important;
            border-radius: 12px 12px 0 0 !important;
        }

        .modal-header.modern-modal-header .modal-title,
        .modal-header.modern-modal-header h5,
        .modal-header.modern-modal-header h5.modal-title {
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 16px !important;
        }

        .modal-header.modern-modal-header .modal-title i,
        .modal-header.modern-modal-header h5 i {
            color: #ffffff !important;
        }

        .modal-header.modern-modal-header .close {
            color: #ffffff !important;
            opacity: 0.8 !important;
            background: rgba(255,255,255,0.1) !important;
            border-radius: 50% !important;
            width: 32px !important;
            height: 32px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .modal-header.modern-modal-header .close:hover {
            opacity: 1 !important;
            background: rgba(255,255,255,0.2) !important;
            transform: rotate(90deg) scale(1.1) !important;
            color: #ffffff !important;
        }

        .modal-header.modern-modal-header .close span {
            color: #ffffff !important;
        }

        .modal-header:not(.modern-modal-header) {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important;
        }

        .modal-header:not(.modern-modal-header) .table-header {
            color: #1e293b !important;
        }

        /* Responsive pour les sous-menus */
        @media (max-width: 768px) {
            .mi-header {
                padding: 16px;
            }
            
            .mi-header-content {
                flex-direction: column;
                align-items: stretch;
            }
            
            .mi-kpi-badges {
                justify-content: space-between;
            }
            
            .mi-kpi-badge {
                flex: 1;
                min-width: auto;
            }
            
            .mi-nav {
                padding: 16px;
                max-height: 400px;
                overflow-y: auto;
            }
            
            .mi-nav-link {
                flex-direction: row;
                justify-content: flex-start;
                gap: 12px;
                padding: 10px 16px;
            }
            
            .mi-nav-link i {
                font-size: 20px !important;
                margin-bottom: 0;
            }
            
            .mi-submenu {
                position: static;
                top: auto;
                left: auto;
                right: auto;
                width: 100%;
                max-height: 300px;
                margin-top: 4px;
                margin-left: 0;
                box-shadow: none;
                border: 1px solid #e2e8f0;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
            }
            
            .mi-submenu::before,
            .mi-submenu::after {
                display: none;
            }
            
            .mi-nav-item.active .mi-submenu {
                display: block;
            }
            
            .mi-nav-item::after {
                display: none;
            }
            
            .mi-submenu a {
                white-space: normal;
            }
            
            .mi-content {
                padding: 20px;
            }

            .mi-logout-modal {
                width: 95%;
                padding: 24px;
            }
            
            .mi-logout-icon {
                width: 60px;
                height: 60px;
            }
            
            .mi-logout-icon i {
                font-size: 28px;
            }
            
            .mi-logout-modal h3 {
                font-size: 20px;
            }

            .modal-dialog {
                margin: 10px !important;
                width: auto !important;
            }
            
            .modal-body {
                padding: 16px !important;
            }
            
            .modal-footer {
                padding: 12px 16px !important;
            }
        }
    </style>
</head>
<body>

<!-- Interface moderne -->
<div id="modern-interface">
    <!-- Header -->
    <div class="mi-header">
        <div class="mi-header-content">
            <div class="mi-logo">
                <h1>📈 REMONTÉE AGENCES</h1>
                <p>Gestion des incidents & performances</p>
            </div>

            <div class="mi-kpi-badges">
                <?php
                    $privileges = 'Commercial,Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <div class="mi-kpi-badge" title="Progression Globale">
                    <span class="mi-label">Global</span>
                    <div class="mi-value">
                        <i class="fa fa-globe"></i>
                        <span class="<?php echo $CAPGlobal >= 70 ? 'mi-text-success' : ($CAPGlobal >= 40 ? 'mi-text-warning' : 'mi-text-danger'); ?>"><?php echo $CAPGlobal; ?>%</span>
                    </div>
                </div>
                <?php
                    }
                ?>

                <?php
                    $privileges = 'Agence,Administrateur,Commercial,Ld Alimentaire';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <div class="mi-kpi-badge" title="Progression Agence">
                    <span class="mi-label">Agence</span>
                    <div class="mi-value">
                        <i class="fa fa-building"></i>
                        <span class="<?php echo $montantVentes < $avance ? 'mi-text-danger' : 'mi-text-success'; ?>"><?php echo $CAP; ?>%</span>
                    </div>
                </div>
                <?php
                    }
                ?>
            </div>

            <!-- User Menu -->
            <div class="mi-user-menu">
                <button class="mi-user-btn" onclick="toggleMiDropdown()">
                    <div class="mi-avatar">
                        <?php echo strtoupper(substr($user['login'], 0, 1)); ?>
                    </div>
                    <span><?php echo $user['login']; ?></span>
                    <i class="fa fa-chevron-down"></i>
                </button>

                <div class="mi-dropdown" id="miUserDropdown">
                    <a href="#" data-toggle="modal" data-target="#modalResetPassUser">
                        <i class="fa fa-key"></i>
                        Changer Mot de passe
                    </a>
                    <a href="#" data-toggle="modal" data-target="#modalmodifierCap">
                        <i class="fa fa-money"></i>
                        Ajuster le GAB
                    </a>
                    <a href="#" data-toggle="modal" data-target="#modalmodifierVisiteClt">
                        <i class="fa fa-users"></i>
                        Visite Client
                    </a>
                    <div class="mi-divider"></div>
                    <a href="#" onclick="miLogout()">
                        <i class="fa fa-sign-out"></i>
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu -->
    <div class="mi-content-wrapper">
        <!-- Navigation -->
        <div class="mi-nav">
            <ul class="mi-nav-list">
                
                <!-- RUPTURES MAG -->
                <?php
                    $privileges = 'AutresSce,Magasin,Exploitation,Commercial,Achat,GestionStock,Administrateur,Superviseur,ChefLigne,Controleur2,Controleur,Agence,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('ruptures.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-bolt"></i>
                        <span>RUPTURES MAG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- BON NON LIVRE MAG -->
                <?php
                    $privileges = 'Administrateur,Agence,Magasin,Controleur,GestionStock,Commercial,Logistique,Controleur2,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('bonNonLivre.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-times-circle"></i>
                        <span>BON NON LIVRE MAG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- DENONCIATIONS -->
                <?php
                    $privileges = 'Administrateur,Presentation,Controleur,Controleur2,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('denonciations.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-ban"></i>
                        <span>DENONCIATIONS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- VEILLE TT ARTICLES -->
                <?php
                    $privileges = 'Agence,Achat,Commercial,Administrateur,Superviseur,ChefLigne,Controleur,Controleur2,Ld Alimentaire,Commerciaux,Presentation,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('veille.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-bar-chart"></i>
                        <span>VEILLE TT ARTICLES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- ARRIVAGE -->
                <?php
                    $privileges = 'Achat,Commercial,Administrateur,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('arrivage.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-truck"></i>
                        <span>ARRIVAGE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- VEILLES 20/80 -->
                <?php
                    $privileges = 'Administrateur,Exploitation,Agence,Commercial,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('veilles2080.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-pie-chart"></i>
                        <span>VEILLES 20/80</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- DEMANDES VEILLES -->
                <?php
                    $privileges = 'Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('proposVeilles.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-file-text-o"></i>
                        <span>DEMANDES VEILLES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- MERCHANDISING -->
                <?php
                    $privileges = 'Administrateur,Agence,Commercial,ChefLigne,Exploitation,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('Merchandising.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-folder-open"></i>
                        <span>MERCHANDISING</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- NEW PRDTS -->
                <?php
                    $privileges = 'Exploitation,Agence,Commercial,Administrateur,ChefLigne,Superviseur,Achat,Controleur2,Controleur,Ld Alimentaire,Commerciaux,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('NewPrdt.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-medkit"></i>
                        <span>NEW PRDTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- PRDTS CONDITIONNES -->
                <?php
                    $privileges = 'Administrateur,Agence,Ld Alimentaire,Commerciaux,Commercial,Magasin,Presentation,ChefLigne,Exploitation,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('RarePrdt.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-cube"></i>
                        <span>PRDTS CONDITIONNES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- NEW CLIENTS -->
                <?php
                    $privileges = 'Exploitation,Agence,Commercial,Administrateur,ChefLigne,Superviseur,Controle Gestion,Controleur2,Controleur,Ld Alimentaire,Commerciaux,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('NewClient.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-user-plus"></i>
                        <span>NEW CLIENTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- SUIVI OT -->
                <?php
                    $privileges = 'Agence,Commercial,Administrateur,ChefLigne,Superviseur,Ld Alimentaire,Prospecteur,Commerciaux,Presentation,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('OT.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-circle-o"></i>
                        <span>SUIVI OT</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Prdts Rotation Lente Sage X3 -->
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.prdtsRotationLenteX3'); ?>" class="mi-nav-link">
                        <i class="fa fa-hourglass-half"></i>
                        <span>PRDTS ROTATION LENTE SAGE X3</span>
                    </a>
                </li>
                
                <!-- 90JRS AG/MAG -->
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.invendu90Jrs'); ?>" class="mi-nav-link">
                        <i class="fa fa-clock-o"></i>
                        <span>90JRS AG/MAG</span>
                    </a>
                </li>
                
                <!-- Nbres Articles -->
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.NbreArticles'); ?>" class="mi-nav-link">
                        <i class="fa fa-calculator"></i>
                        <span>NBRES ARTICLES</span>
                    </a>
                </li>
                
                <!-- Gestion Accord Facturation (sous-menu) -->
                <?php
                    $privileges = 'Administrateur,Superviseur,Controleur2,Controleur,Agence,Exploitation,ChefLigne,Commercial,Commerciaux,GestionStock';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="#" class="mi-nav-link">
                        <i class="fa fa-cogs"></i>
                        <span>GESTION ACCORD FACTURATION</span>
                    </a>
                    <div class="mi-submenu">
                        <?php
                            $privileges = 'Exploitation,Agence,Commercial,Administrateur,Superviseur,ChefLigne,Controleur2,Controleur,Ld Alimentaire,Commerciaux,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('accord.index'); ?>">
                            <i class="fa fa-check-circle-o"></i>
                            ACCORD FACTURATION
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Commercial,Exploitation,Commerciaux,ChefLigne,Agence,Controleur2,Controleur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('prdtsAccordFact.index'); ?>">
                            <i class="fa fa-file-text"></i>
                            PRDTS EN DEMANDE D'ACCORD FACT
                        </a>
                        <?php
                            }
                        ?>
                    </div>
                </li>
                <?php
                    }
                ?>
                
                <!-- Prospection AG -->
                <?php
                    $privileges = 'Administrateur,Commercial,Agence,Commerciaux,Exploitation,Controleur,Controleur2,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('prospectionRep.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-search"></i>
                        <span>PROSPECTION AG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Prdts Rotation Lente -->
                <?php
                    $privileges = 'Exploitation,Administrateur,Commercial,Controleur2,Controleur,Agence,Commerciaux,Achat,ChefLigne,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('prdtsRotationLente.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-hourglass-half"></i>
                        <span>PRDTS ROTATION LENTE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Gestion Packs -->
                <?php
                    $privileges = 'Administrateur,Commercial,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('packs.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-cubes"></i>
                        <span>GESTION PACKS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Prdts stock zero -->
                <?php
                    $privileges = 'Administrateur,Achat,Agence,Controleur2,Controleur,Commercial,GestionStock,ChefLigne,Exploitation,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('stockZero.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-archive"></i>
                        <span>PRDTS STOCK ZERO</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Rapport AG -->
                <?php
                    $privileges = 'Administrateur,Agence,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('rapportAg.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-file"></i>
                        <span>RAPPORT AG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Rapport Activites AG -->
                <?php
                    $privileges = 'Administrateur,Agence,Commerciaux,Commercial,Exploitation,Logistique,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('rapportActivite.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-file-text"></i>
                        <span>RAPPORT ACTIVITES AG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Strategie et Notes -->
                <?php
                    $privileges = 'Administrateur,Agence,Controleur2,Controleur,AutresSce,Exploitation,Controle Gestion,ChefLigne,Commercial,Superviseur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('notes.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-sticky-note-o"></i>
                        <span>STRATEGIE ET NOTES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- BON NON TRAITE -->
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('bonNonTraite.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-times-circle-o"></i>
                        <span>BON NON TRAITE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- BON DE COMMANDE NON RECEPTIONNER -->
                <?php
                    $privileges = 'Magasin,Exploitation,Agence,Commerciaux,Commercial,Administrateur,GestionStock,Superviseur,ChefLigne,Controleur2,Controleur,Logistique,ChefLigne,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.BTNonTransformes'); ?>" class="mi-nav-link">
                        <i class="fa fa-times-circle"></i>
                        <span>BON DE COMMANDE NON RECEPTIONNE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- GESTION DES INCIDENTS -->
                <?php
                    $privileges = 'Administrateur,Agence,Controleur2,Controleur,AutresSce,Ld Alimentaire,GestionStock,Achat,Logistique,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="http://192.168.0.131:88/gestionincidents" target="_blank" class="mi-nav-link">
                        <i class="fa fa-exclamation-triangle"></i>
                        <span>GESTION INCIDENTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- AUTRES INCIDENTS -->
                <?php
                    $privileges = 'Administrateur,AutresSce,Agence,Controleur2,Controleur,ChefLigne,Commercial,Exploitation,Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('AutresIncidents.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-exclamation-circle"></i>
                        <span>AUTRES INCIDENTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- INCIDENTS CONSOMMABLES -->
                <?php
                    $privileges = 'Administrateur,AutresSce,Agence,Controleur2,Controleur,ChefLigne,Commercial,Exploitation,Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('IncidentMoyens.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-wrench"></i>
                        <span>INCIDENTS CONSOMMABLES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Incidents Cartes -->
                <?php
                    $privileges = 'Administrateur,Commercial,Controleur,Controleur2,Exploitation,Agence';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('incidentsCartes.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-credit-card"></i>
                        <span>INCIDENTS CARTES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- PB LOGISTIQUE -->
                <?php
                    $privileges = 'Exploitation,Administrateur,Agence,Controleur2,Controleur,Ld Alimentaire,Logistique,Commercial,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('IncidentLogistique.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-truck"></i>
                        <span>PB LOGISTIQUE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- ARTICLES NON PRESENT -->
                <!-- <?php
                    $privileges = 'Exploitation,Administrateur,Agence,GestionStock,Controleur2,Controleur,Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('presentation.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-eye-slash"></i>
                        <span>ARTICLES NON PRESENT</span>
                    </a>
                </li>
                <?php
                    }
                ?> -->
                
                <!-- PRDTS OBSELETES -->
                <!-- <?php
                    $privileges = 'Exploitation,Administrateur,GestionStock,Commercial,Agence,Controleur2,Controleur,Ld Alimentaire,Achat,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('obseletes.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-trash"></i>
                        <span>PRDTS OBSELETES</span>
                    </a>
                </li>
                <?php
                    }
                ?> -->
                
                <!-- PRDTS AVARIES -->
                <!-- <?php
                    $privileges = 'Exploitation,Administrateur,Agence,Controleur2,Controleur,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('avariesRequetes.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-chain-broken"></i>
                        <span>PRDTS AVARIES</span>
                    </a>
                </li>
                <?php
                    }
                ?> -->
                
                <!-- SOLUTIONS AGENCE -->
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('SolutionAgence.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-check-circle-o"></i>
                        <span>SOLUTIONS AGENCE</span>
                    </a>
                </li>
                
                <!-- GAP -->
                <?php
                    $privileges = 'Agence,Commercial,Administrateur,ChefLigne,Controleur2,Controleur,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.cap'); ?>" class="mi-nav-link">
                        <i class="fa fa-line-chart"></i>
                        <span>GAP</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- OBJECTIFS VENTES -->
                <?php
                    $privileges = 'Commercial,Administrateur,ChefLigne,Agence,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.Objectifs'); ?>" class="mi-nav-link">
                        <i class="fa fa-bullseye"></i>
                        <span>OBJECTIFS VENTES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- CLIENTS CHANTIERS -->
                <?php
                    $privileges = 'Administrateur,Agence,Commercial,ChefLigne,Commerciaux,Presentation,Exploitation,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('PromotionChantier.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-user-plus"></i>
                        <span>CLIENTS CHANTIERS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Clients New 20/80 -->
                <?php
                    $privileges = 'Administrateur,Agence,Commercial,ChefLigne,Commerciaux,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('clientsNew2080.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-pie-chart"></i>
                        <span>CLIENTS NEW 20/80</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Non Presents -->
                <?php
                    $privileges = 'Administrateur,Agence,ChefLigne,Exploitation,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('nonPresents.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-user-times"></i>
                        <span>NON PRESENTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Plaques -->
                <?php
                    $privileges = 'Administrateur,Exploitation,Agence,Commercial,ChefLigne,Commerciaux,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.plaques'); ?>" class="mi-nav-link">
                        <i class="fa fa-tag"></i> 
                        <span>PLAQUES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Reajustement Cde -->
                <?php
                    $privileges = 'Administrateur,Exploitation,Agence,Achat,Commerciaux,Ld Alimentaire,Controleur2,Controleur,ChefLigne,Commercial,Superviseur,Presentation,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('AjustCde.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-sliders"></i>
                        <span>REAJUSTEMENT CDE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Non Conformite -->
                <?php
                    $privileges = 'Administrateur,Agence,Achat,ChefLigne,Commercial,Presentation,Exploitation,Controleur,Controleur2,Assistant Achat';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('NonConformite.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-exclamation"></i>
                        <span>NON CONFORMITE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- FORTS STOCK -->
                <?php
                    $privileges = 'Administrateur,Commercial,ChefLigne,Exploitation,Agence,Commerciaux,Controleur,Controleur2,Assistant Achat+';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('rotation.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-database"></i>
                        <span>FORTS STOCK</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Suggestions -->
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('suggestions.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-lightbulb-o"></i>
                        <span>SUGGESTIONS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Annuaires -->
                <?php
                    $privileges = 'Administrateur,Superviseur,Controleur2,Controleur,Presentation,Exploitation,Agence,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('annuaire.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-phone-square"></i>
                        <span>ANNUAIRES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- Prdts Peremption -->
                <!-- <?php
                    $privileges = 'Administrateur,Superviseur,Controleur2,Controleur,Agence,Exploitation,ChefLigne,Commercial,Commerciaux,GestionStock';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.PrdtsPeremption'); ?>" class="mi-nav-link">
                        <i class="fa fa-calendar-times-o"></i>
                        <span>PRDTS PEREMPTION</span>
                    </a>
                </li>
                <?php
                    }
                ?> -->
                
                <!-- Enquetes Clients -->
                <?php
                    $privileges = 'Administrateur,Commercial';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('enquetesClients.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-pie-chart"></i>
                        <span>ENQUETES CLIENTS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- ===== ADMINISTRATION ===== -->
                <?php
                    $privileges = 'Administrateur,Commercial,Presentation,Controleur2,Controleur,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="#" class="mi-nav-link">
                        <i class="fa fa-cogs"></i>
                        <span>ADMINISTRATION</span>
                    </a>
                    <div class="mi-submenu">
                        <?php
                            $privileges = 'Administrateur,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('User.index'); ?>">
                            <i class="fa fa-users"></i>
                            Gestion Utilisateurs
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('typeRotation.index'); ?>">
                            <i class="fa fa-repeat"></i>
                            Gestion des types rotation
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Commercial,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('agence.index'); ?>">
                            <i class="fa fa-building"></i>
                            Gestion des agences
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('pilotes.index'); ?>">
                            <i class="fa fa-user"></i>
                            Gestion des pilotes
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('chauffeurs.index'); ?>">
                            <i class="fa fa-truck"></i>
                            Gestion chauffeurs
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Commercial,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('concurrent.index'); ?>">
                            <i class="fa fa-handshake-o"></i>
                            Gestion de concurrents
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('presentoire.index'); ?>">
                            <i class="fa fa-store"></i>
                            Gestion des presentoires
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('SolutionAgence.index'); ?>">
                            <i class="fa fa-check"></i>
                            Solutions Agence
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Controleur2,Controleur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TacheCheck.index'); ?>">
                            <i class="fa fa-check-square-o"></i>
                            Gestion taches check list
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Exploitation,Controleur2,Controleur';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TacheCheckServ.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Gestion taches check list Service
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TacheCheckGest.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Gestion taches check list Gestionnaire
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TacheCheckControleur.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Gestion taches check list Controleur
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TacheChefLigne.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Gestion taches check list Chef Ligne
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('TachesActivites.index'); ?>">
                            <i class="fa fa-tasks"></i>
                            Gestion taches Activites Ag
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('NvoTachesActivites.index'); ?>">
                            <i class="fa fa-tasks"></i>
                            Gestion NVO taches Activites Ag
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('kpi.index'); ?>">
                            <i class="fa fa-line-chart"></i>
                            Gestion Kpi
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('typeArticle.index'); ?>">
                            <i class="fa fa-tags"></i>
                            Types d'articles
                        </a>
                        <?php
                            }
                        ?>
                    </div>
                </li>
                <?php
                    }
                ?>
                
                <!-- ===== ETATS KPI ===== -->
                <?php
                    $privileges = 'Administrateur,Commercial,Agence,Controleur2,Controleur,Exploitation,Presentation,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="#" class="mi-nav-link">
                        <i class="fa fa-bar-chart"></i>
                        <span>ETATS KPI</span>
                    </a>
                    <div class="mi-submenu">
                        <?php
                            $privileges = 'Administrateur,Agence,Controleur2,Controleur,Commercial,Exploitation,Presentation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('CheckList.index'); ?>">
                            <i class="fa fa-check-square-o"></i>
                            Check list CA
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('CheckListControleur.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Check list Controleur
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('CheckListGestionnaire.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Check list Gestionnaire
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Exploitation';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('CheckListChefLigne.index'); ?>">
                            <i class="fa fa-check-square"></i>
                            Check list Chef Ligne
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Agence,Controleur,Controleur2,Commercial,Exploitation,Presentation,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('statsAgences.index'); ?>">
                            <i class="fa fa-line-chart"></i>
                            Stats par Agence
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Agence,Controleur,Controleur2,Exploitation,Commercial,Presentation,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('kpiAgence.etats'); ?>">
                            <i class="fa fa-pie-chart"></i>
                            Etats KPI
                        </a>
                        <?php
                            }
                        ?>
                    </div>
                </li>
                <?php
                    }
                ?>
                
                <!-- ===== AUTRES MODULES ===== -->
                <?php
                    $privileges = 'Administrateur,Exploitation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('User.affichage'); ?>" class="mi-nav-link">
                        <i class="fa fa-users"></i>
                        <span>USERS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur,AutresSce,Controleur,Controleur2,Logistique,Achat,Commercial,Exploitation,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('CheckListServ.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-clipboard"></i>
                        <span>CHECKLIST SERVICE</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('prdtsFocus.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-star"></i>
                        <span>PRODUITS FOCUS</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur,Agence,Controleur,Controleur2,Exploitation,Commercial,Presentation';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.Ventes6Mois'); ?>" class="mi-nav-link">
                        <i class="fa fa-bar-chart"></i>
                        <span>VENTES ARTICLES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur,Agence,Controleur,Controleur2,Exploitation,Commercial,Presentation,GestionStock,ChefLigne,Commerciaux';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('home.RetourArticles'); ?>" class="mi-nav-link">
                        <i class="fa fa-arrow-left"></i>
                        <span>OPPORTUNITES VENTES</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur,ChefLigne';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('compteRendu.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-file-text"></i>
                        <span>COMPTE RENDU</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('calendrier.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-calendar"></i>
                        <span>CALENDRIER</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- ===== ETATS STATS AGENCES ===== -->
                <?php
                    $privileges = 'Administrateur,Agence,Presentation,Exploitation,ChefLigne,Commercial,Commerciaux,Controleur,Controleur2';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="#" class="mi-nav-link">
                        <i class="fa fa-pie-chart"></i>
                        <span>ETATS STATS AGENCES</span>
                    </a>
                    <div class="mi-submenu">
                        <?php
                            $privileges = 'Administrateur,Agence,Presentation,Exploitation,ChefLigne,Commercial,Commerciaux,Controleur,Controleur2';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.etatsStats'); ?>">
                            <i class="fa fa-users"></i>
                            Etats Stats Representants
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Presentation,Exploitation,Agence,Commerciaux,ChefLigne,Commercial,Controleur,Controleur2';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.Ventes3MoisAgence'); ?>">
                            <i class="fa fa-bar-chart"></i>
                            Ventes 3 Mois / Agence
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Agence,Commercial,Presentation,Exploitation,Controleur,Controleur2,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.Ventes3Mois'); ?>">
                            <i class="fa fa-bar-chart"></i>
                            Ventes 3 Mois
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence,Commercial,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.NbreFactureAG'); ?>">
                            <i class="fa fa-calculator"></i>
                            NBRE FACTURE AG
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Agence,Commercial,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.nbresFacRepresentant'); ?>">
                            <i class="fa fa-calculator"></i>
                            NBRE FACTURE REPRESENTANT
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence,Achat,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.tauxDisponibilite'); ?>">
                            <i class="fa fa-percent"></i>
                            TAUX DISPONIBILITE ARTICLES
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence,Achat,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.tauxDisponibiliteReseau'); ?>">
                            <i class="fa fa-percent"></i>
                            TAUX DISPONIBILITE ARTICLES RESEAU
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence,Achat,Commerciaux,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.VentesAmeublement'); ?>">
                            <i class="fa fa-chair"></i>
                            Ventes Ameublement
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence,Achat,Commerciaux,ChefLigne';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.tauxDisponibiliteRot'); ?>">
                            <i class="fa fa-percent"></i>
                            TAUX DISPONIBILITE PRDTS ROT
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.clients2080Articles'); ?>">
                            <i class="fa fa-pie-chart"></i>
                            Article Clients2080 non vendu
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur,Controleur,Controleur2,Commercial,Agence';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.StockVendu'); ?>">
                            <i class="fa fa-bar-chart"></i>
                            Stocks Vendus
                        </a>
                        <?php
                            }
                        ?>
                        <?php
                            $privileges = 'Administrateur';
                            if(in_array($user['privilege'] ,explode(',',$privileges))) {
                        ?>
                        <a href="<?php echo App::url('home.BTNonTransformes'); ?>">
                            <i class="fa fa-file-text-o"></i>
                            BC non TRANSFORME
                        </a>
                        <?php
                            }
                        ?>
                    </div>
                </li>
                <?php
                    }
                ?>
                
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="<?php echo App::url('nvoRapportActivite.index'); ?>" class="mi-nav-link">
                        <i class="fa fa-file"></i>
                        <span>NVO RAPPORT AG</span>
                    </a>
                </li>
                <?php
                    }
                ?>
                
                <!-- ===== ETATS DG ===== -->
                <?php
                    $privileges = 'Administrateur';
                    if(in_array($user['privilege'] ,explode(',',$privileges))) {
                ?>
                <li class="mi-nav-item">
                    <a href="#" class="mi-nav-link">
                        <i class="fa fa-database"></i>
                        <span>ETATS DG</span>
                    </a>
                    <div class="mi-submenu">
                        <a href="<?php echo App::url('home.etatsVentesPick'); ?>">
                            <i class="fa fa-bar-chart"></i>
                            Etats Ventes PICK
                        </a>
                        <a href="<?php echo App::url('home.etatsTop100Ventes2025'); ?>">
                            <i class="fa fa-trophy"></i>
                            Etats Ventes top 100 2025
                        </a>
                        <a href="<?php echo App::url('home.RetourArticlesAgR'); ?>">
                            <i class="fa fa-exchange"></i>
                            Ventes / Retours Agences R
                        </a>
                    </div>
                </li>
                <?php
                    }
                ?>
                
            </ul>
        </div>

        <!-- Contenu principal -->
        <div class="mi-content">
            <?php echo $content; ?>
        </div>

        <!-- Footer -->
        <div class="mi-footer">
            <span>REMONTÉE AGENCES</span> © <?php echo date('Y'); ?>
        </div>
    </div>
</div>

<!-- LES MODALS EXISTANTS -->
<div id="modalResetPassUser" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Réinitialiser le mot de passe
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.home.resetPass') ?>" method="POST" id="form-ResetPassUser">
                
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="password" class="form-control" id="oldPasswordUser" name="oldPasswordUser1" placeholder="Ancien Mot de Passe" />
                            <i class="ace-icon fa fa-lock"></i>
                        </span>
                    </label>
                    
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="password" class="form-control" id="newPasswordUser" name="newPassword1" placeholder="Nouveau Mot de passe" />
                            <i class="ace-icon fa fa-lock"></i>
                        </span>
                    </label>

                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword1" placeholder="Confirmer le mot de passe" />
                            <i class="ace-icon fa fa-retweet"></i>
                        </span>
                    </label>
                    
                    <div class="space-24"></div>

                    <div class="clearfix resetPassUser">
                        <button type="submit" class="width-50 pull-right btn btn-sm btn-success">
                            <i class="ace-icon fa fa-arrow-right icon-on-right"></i>
                            Réinitialiser
                        </button>
                    </div>
                    
                    <div class="clearfix hidden loaderPassReset">
                        <center>
                            <h2 class="header smaller lighter grey">
                                <i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
                            </h2>
                        </center>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modalmodifierCap" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Modifier le GAB
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.home.modifierCap') ?>" method="POST" id="form-modifierCap">
                
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="number" step=".01" class="form-control" id="capJour" name="capJour1" placeholder="Taux journalier du GAB" />
                            <i class="ace-icon fa fa-retweet"></i>
                        </span>
                    </label>
                    
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="number" step="00" class="form-control" id="Realisations90" name="Realisations90" placeholder="Taux réalisation 90 jours" />
                            <i class="ace-icon fa fa-retweet"></i>
                        </span>
                    </label>
                    
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="number" step="00" class="form-control" id="RealisationsAV" name="RealisationsAV" placeholder="Taux réalisation avaries" />
                            <i class="ace-icon fa fa-retweet"></i>
                        </span>
                    </label>
                    
                    <?php
                        $privileges = 'Administrateur';
                        if(in_array($user['privilege'] ,explode(',',$privileges))) {
                    ?>
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="number" step="00" class="form-control" id="nbreLiraisons" name="nbreLiraisons" placeholder="Nombre de livraisons" />
                            <i class="ace-icon fa fa-retweet"></i>
                        </span>
                    </label>
                    <?php
                        }
                    ?>
                    
                    <div class="space-24"></div>

                    <div class="clearfix resetmodifierCap">
                        <button type="submit" class="width-50 pull-right btn btn-sm btn-success">
                            <i class="ace-icon fa fa-arrow-right icon-on-right"></i>
                            Valider
                        </button>
                    </div>
                    
                    <div class="clearfix hidden loaderPassReset">
                        <center>
                            <h2 class="header smaller lighter grey">
                                <i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
                            </h2>
                        </center>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modalmodifierVisiteClt" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Visite Client
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.home.visiteClt') ?>" method="POST" id="form-visiteClt">
                
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="number" class="form-control" id="visiteClt" name="visiteClt" placeholder="Nombre de clients dans l'agence" />
                        </span>
                    </label>
                    
                    <div class="space-24"></div>

                    <div class="clearfix resetmodifierCap">
                        <button type="submit" class="width-50 pull-right btn btn-sm btn-success">
                            <i class="ace-icon fa fa-arrow-right icon-on-right"></i>
                            Valider
                        </button>
                    </div>
                    
                    <div class="clearfix hidden loaderPassReset">
                        <center>
                            <h2 class="header smaller lighter grey">
                                <i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
                            </h2>
                        </center>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="Public/js/jquery-2.1.4.min.js"></script>
<!--[if IE]>
<script src="Public/js/jquery-1.11.3.min.js"></script>
<![endif]-->
<script src="Public/js/bootstrap.min.js"></script>
<script src="Public/js/ace-elements.min.js"></script>
<script src="Public/js/ace.min.js"></script>

<!-- ===== SCRIPT DE PAGINATION AJAX ===== -->
<script>
$(document).ready(function() {
    // Indicateur de chargement
    var $loadingIndicator = $('<div class="mi-loading" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:rgba(0,0,0,0.85); color:white; padding:20px 30px; border-radius:12px; z-index:1000000; font-size:16px; backdrop-filter:blur(10px); box-shadow:0 10px 40px rgba(0,0,0,0.3);"><i class="fa fa-spinner fa-spin"></i> Chargement...</div>');
    $('body').append($loadingIndicator);
    
    function loadPageViaAjax(url, pushState = true) {
        if (!url || url === '#') return;
        
        if (url.indexOf('http') === 0 && url.indexOf(window.location.hostname) === -1) {
            window.open(url, '_blank');
            return;
        }
        
        $loadingIndicator.fadeIn(200);
        var scrollPosition = $(window).scrollTop();
        
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            timeout: 30000,
            success: function(response) {
                try {
                    var $response = $(response);
                    var $newContent = $response.find('.mi-content');
                    
                    if (!$newContent.length) {
                        $newContent = $response.find('.page-content, #content, main, .content');
                    }
                    
                    if ($newContent.length) {
                        $('.mi-content').fadeOut(200, function() {
                            $('.mi-content').html($newContent.html()).fadeIn(200);
                            $(window).scrollTop(scrollPosition);
                            if (pushState) {
                                window.history.pushState({url: url, scrollPosition: scrollPosition}, '', url);
                            }
                            reinitializeAfterAjax();
                        });
                    } else {
                        window.location.href = url;
                    }
                } catch(e) {
                    console.error('Erreur:', e);
                    window.location.href = url;
                }
                $loadingIndicator.fadeOut(200);
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', status, error);
                $loadingIndicator.fadeOut(200);
                if (status !== 'abort') {
                    window.location.href = url;
                }
            }
        });
    }
    
    function reinitializeAfterAjax() {
        initPaginationLinks();
        initNavigationLinks();
        
        if (typeof $.fn.chosen === 'function') {
            $('.chosen-select').each(function() {
                if ($(this).data('chosen')) {
                    $(this).chosen('destroy');
                }
                $(this).chosen({allow_single_deselect: true});
            });
            $(window).trigger('resize.chosen');
        }
        
        $('.modal').removeClass('in').css('display', 'none');
        $('.modal-backdrop').remove();
        attachArticleEvents();
    }
    
    function attachArticleEvents() {
        $(document).off('change', '#codeArtVeil90').on('change', '#codeArtVeil90', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtVeil90').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleArtVeil90").value = codeArticle1[1];
                    document.getElementById("designationArtVeil90").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtSolution90').on('change', '#codeArtSolution90', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtSolution90').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleArtSolution90").value = codeArticle1[1];
                    document.getElementById("designationArtSolution90").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtPres').on('change', '#codeArtPres', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtPres').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleArtPres").value = codeArticle1[1];
                    document.getElementById("designationArtPres").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtRup1').on('change', '#codeArtRup1', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtRup1').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleArtRup1").value = codeArticle1[1];
                    document.getElementById("designationArtRup1").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtVeil1').on('change', '#codeArtVeil1', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtVeil1').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleArtVeil1").value = codeArticle1[1];
                    document.getElementById("designationArtVeil1").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtAccord').on('change', '#codeArtAccord', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtAccord').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_');
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("designationAccord").value = codeArticle1[2];
                    document.getElementById("prixGrosActuel").value = codeArticle1[4];
                    document.getElementById("prixDemiGrosActuel").value = codeArticle1[5];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeObselete').on('change', '#codeObselete', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeObselete').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("familleObselete").value = codeArticle1[1];
                    document.getElementById("designationObselete").value = codeArticle1[2];
                }
            }
            <?php endif; ?>
        });
        
        $(document).off('change', '#codeArtCamp').on('change', '#codeArtCamp', function(e) {
            e.preventDefault();
            <?php if(isset($arts) && !empty($arts)): ?>
            var articles1 = <?= json_encode($arts) ?>; 
            var codeArticle = $('#codeArtCamp').val();
            for (var i = 0; i < articles1.length; i++) {
                var codeArticle1 = articles1[i].split('_'); 
                if(codeArticle1[0] == codeArticle || codeArticle1[3] == codeArticle){
                    document.getElementById("designationCamp").value = codeArticle1[2];
                    document.getElementById("familleCamp").value = codeArticle1[1];
                }
            }
            <?php endif; ?>
        });
    }
    
    function initPaginationLinks() {
        $('.pagination a, .paging a, .page-link, [data-page]').each(function() {
            var $link = $(this);
            var href = $link.attr('href');
            $link.off('click.pagination');
            if (href && (href.includes('page=') || href.includes('p=') || href.includes('offset='))) {
                $link.on('click.pagination', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    loadPageViaAjax(href);
                });
            }
        });
        
        $('[data-ajax-page]').off('click.pagination').on('click.pagination', function(e) {
            e.preventDefault();
            var url = $(this).data('ajax-page');
            if (url) {
                loadPageViaAjax(url);
            }
        });
    }
    
    function initNavigationLinks() {
        $('.mi-nav-link, .mi-submenu a, .mi-kpi-badge').each(function() {
            var $link = $(this);
            var href = $link.attr('href');
            var target = $link.attr('target');
            
            if (href && href !== '#' && href !== '' && (!target || target !== '_blank')) {
                if (href.indexOf('http') === -1 || href.indexOf(window.location.hostname) !== -1) {
                    $link.off('click.navigation');
                    $link.on('click.navigation', function(e) {
                        if ($link.attr('data-toggle') === 'modal') {
                            return;
                        }
                        e.preventDefault();
                        loadPageViaAjax(href);
                    });
                }
            }
        });
    }
    
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.url) {
            loadPageViaAjax(event.state.url, false);
            if (event.state.scrollPosition) {
                setTimeout(function() {
                    $(window).scrollTop(event.state.scrollPosition);
                }, 100);
            }
        } else if (window.location.href !== event.target.location.href) {
            window.location.reload();
        }
    });
    
    initPaginationLinks();
    initNavigationLinks();
    attachArticleEvents();
    
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                var hasNewPagination = $(mutation.addedNodes).find('.pagination, .paging, .page-link').length > 0;
                if (hasNewPagination || $(mutation.target).hasClass('pagination') || $(mutation.target).hasClass('paging')) {
                    initPaginationLinks();
                }
                
                var hasNewNavLinks = $(mutation.addedNodes).find('.mi-nav-link, .mi-submenu a').length > 0;
                if (hasNewNavLinks) {
                    initNavigationLinks();
                }
                
                var hasNewArticleFields = $(mutation.addedNodes).find('#codeArtVeil90, #codeArtSolution90, #codeArtPres, #codeArtRup1, #codeArtVeil1, #codeArtAccord, #codeObselete, #codeArtCamp').length > 0;
                if (hasNewArticleFields) {
                    attachArticleEvents();
                }
            }
        });
    });
    
    var contentContainer = document.querySelector('.mi-content') || document.body;
    if (contentContainer) {
        observer.observe(contentContainer, {
            childList: true,
            subtree: true
        });
    }
});
</script>

<!-- Scripts modernes -->
<script>
let logoutTimer = null;

function toggleMiDropdown() {
    document.getElementById('miUserDropdown').classList.toggle('mi-show');
}

document.addEventListener('click', function(e) {
    var dropdown = document.getElementById('miUserDropdown');
    var btn = document.querySelector('.mi-user-btn');
    
    if (btn && !btn.contains(e.target) && dropdown && dropdown.classList.contains('mi-show')) {
        dropdown.classList.remove('mi-show');
    }
});

function miLogout() {
    const userLogin = <?php echo json_encode($userLogin); ?>;
    
    const overlay = document.createElement('div');
    overlay.className = 'mi-logout-overlay';
    overlay.innerHTML = `
        <div class="mi-logout-modal">
            <div class="mi-logout-icon">
                <i class="fa fa-sign-out"></i>
            </div>
            <h3>Déconnexion</h3>
            <p>👋 Au revoir <strong>${userLogin}</strong> !</p>
            <p class="mi-logout-message">
                <i class="fa fa-clock-o"></i> 
                Vous allez être redirigé dans <span id="logoutCountdown">2</span> seconde<span id="logoutPlural">s</span>
            </p>
            <div class="mi-logout-spinner"></div>
            <button class="mi-btn mi-btn-secondary mi-logout-cancel" onclick="cancelLogout()">
                <i class="fa fa-times"></i> Annuler la déconnexion
            </button>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    setTimeout(() => {
        overlay.classList.add('mi-show');
    }, 10);
    
    let countdown = 2;
    const countdownElement = document.getElementById('logoutCountdown');
    const pluralElement = document.getElementById('logoutPlural');
    
    logoutTimer = setTimeout(() => {
        window.location.href = "<?php echo App::url('home.index'); ?>";
    }, 2000);
    
    const countdownInterval = setInterval(() => {
        countdown--;
        if (countdownElement) {
            countdownElement.textContent = countdown;
        }
        if (pluralElement) {
            pluralElement.textContent = countdown > 1 ? 's' : '';
        }
        if (countdown <= 0) {
            clearInterval(countdownInterval);
        }
    }, 1000);
}

function cancelLogout() {
    if (logoutTimer) {
        clearTimeout(logoutTimer);
        logoutTimer = null;
    }
    
    const overlay = document.querySelector('.mi-logout-overlay');
    if (overlay) {
        overlay.classList.remove('mi-show');
        setTimeout(() => {
            if (overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
        }, 300);
    }
}

// Gestion des sous-menus sur mobile
document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 768) {
        const navItems = document.querySelectorAll('.mi-nav-item');
        navItems.forEach(item => {
            const link = item.querySelector('.mi-nav-link');
            const submenu = item.querySelector('.mi-submenu');
            
            if (submenu) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    navItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    item.classList.toggle('active');
                });
            }
        });
    }
});
</script>

<!-- Vos scripts existants -->
<script src="Public/js/Programme.js"></script>
<script src="Public/js/Charges.js"></script>
<script src="Public/js/Programme1.js"></script>
<script src="Public/js/jquery.maskedinput.min.js"></script>
<script src="Public/js/icheck.min.js"></script>
<script src="Public/js/jquery-typeahead.js"></script>
<script src="Public/js/jquery.easyWizard.js"></script>
<script src="Public/js/form-wizard.js"></script>

<!-- Scripts d'autocomplétion -->
<script type="text/javascript">
jQuery(function($) {
    var substringMatcher = function(strs) {
        return function findMatches(q, cb) {
            var matches = [];
            var substrRegex = new RegExp(q, 'i');
            for(var i = 0; i < strs.length; i++) {
                if (substrRegex.test(strs[i])) {
                    matches.push({ value: strs[i] });
                }
            }
            cb(matches);
        }
    }

    <?php if(isset($articles) && !empty($articles)): ?>
    if(typeof $('input.typeahead').typeahead === 'function') {
        $('input.typeahead').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'states',
            displayKey: 'value',
            source: substringMatcher(<?php echo json_encode($articles); ?>),
            limit: 10
        });
    }
    <?php endif; ?>
    
    <?php if(isset($arts) && !empty($arts)): ?>
    if(typeof $('input.typeahead1').typeahead === 'function') {
        $('input.typeahead1').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'states',
            displayKey: 'value',
            source: substringMatcher(<?php echo json_encode($arts); ?>),
            limit: 10
        });
    }
    <?php endif; ?>
    
    <?php if(isset($articles) && !empty($articles)): ?>
    if(typeof $('input.typeahead4').typeahead === 'function') {
        $('input.typeahead4').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'states',
            displayKey: 'value',
            source: substringMatcher(<?php echo json_encode($articles); ?>),
            limit: 10
        });
    }
    
    if(typeof $('input.typeahead5').typeahead === 'function') {
        $('input.typeahead5').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'states',
            displayKey: 'value',
            source: substringMatcher(<?php echo json_encode($articles); ?>),
            limit: 10
        });
    }
    <?php endif; ?>
});
</script>

<!-- Script Chosen -->
<script type="text/javascript">
jQuery(function($) {
    if(!ace.vars['touch']) {
        if(typeof $('.chosen-select').chosen === 'function') {
            $('.chosen-select').chosen({allow_single_deselect:true});
            $(window)
            .off('resize.chosen')
            .on('resize.chosen', function() {
                $('.chosen-select').each(function() {
                     var $this = $(this);
                     $this.next().css({'width': $this.width()});
                });
            }).trigger('resize.chosen');
            $(document).on('settings.ace.chosen', function(e, event_name, event_val) {
                if(event_name != 'sidebar_collapsed') return;
                $('.chosen-select').each(function() {
                     var $this = $(this);
                     $this.next().css({'width': $this.width()});
                });
            });
        }
    }
});
</script>

</body>
</html>