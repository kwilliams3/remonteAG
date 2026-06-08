<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Récupération des paramètres pour recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filtrer les ruptures par recherche si nécessaire
$rupturesFiltrees = array();
if (!empty($ruptures) && is_array($ruptures)) {
    if (!empty($search)) {
        foreach ($ruptures as $rupture) {
            $found = false;
            $searchFields = array('codeArticle', 'designation', 'famille', 'statut', 'login', 'observation', 'observationChef', 'observationGesnat');
            
            foreach ($searchFields as $field) {
                if (isset($rupture[$field]) && stripos($rupture[$field], $search) !== false) {
                    $found = true;
                    break;
                }
            }
            
            if ($found) {
                $rupturesFiltrees[] = $rupture;
            }
        }
    } else {
        $rupturesFiltrees = $ruptures;
    }
}

$totalRuptures = count($rupturesFiltrees);
$rupturesEnCours = 0;
$rupturesTermine = 0;
$rupturesAnnule = 0;

foreach ($rupturesFiltrees as $r) {
    $statut = isset($r['statut1']) ? trim($r['statut1']) : 'En cours';
    if ($statut == 'En cours' || $statut == 'En Cours') $rupturesEnCours++;
    elseif ($statut == 'Termine' || $statut == 'Terminé') $rupturesTermine++;
    elseif ($statut == 'Annule' || $statut == 'Annulé') $rupturesAnnule++;
}

// Rôles autorisés
$allowedToAdd = in_array($user['privilege'], array('Magasin', 'Administrateur'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des ruptures - Magasins Centraux</title>
    
    <!-- FONT AWESOME 4.5.0 -->
    <link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css">
    
    <!-- JQUERY -->
    <script src="Public/js/jquery-2.1.4.min.js"></script>
    
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="Public/css/bootstrap/css/bootstrap.min.css">
    <script src="Public/js/bootstrap.min.js"></script>
    
    <style>
        :root { 
            --primary: #4361ee; 
            --primary-light: #e8edff; 
            --primary-dark: #3a56d4; 
            --success: #2ecc71; 
            --success-light: #d5f5e3; 
            --warning: #f39c12; 
            --warning-light: #fef5e7; 
            --danger: #e74c3c; 
            --danger-light: #fdedec; 
            --info: #3498db; 
            --info-light: #e8f4fc; 
            --dark: #2c3e50; 
            --gray: #6c757d; 
            --gray-light: #f8f9fa; 
            --gray-border: #e9ecef; 
            --radius: 8px; 
            --shadow: 0 2px 8px rgba(0,0,0,0.06); 
            --shadow-hover: 0 4px 12px rgba(0,0,0,0.1);
            --purple: #8e44ad;
        }
        
        body {
            background: #f0f2f5;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .ruptures-container {
            max-width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        
        .modern-header-banner {
            background: white;
            border-radius: var(--radius);
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-border);
        }
        
        .banner-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--primary);
        }
        
        .banner-title i {
            font-size: 28px;
        }
        
        .banner-subtitle {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-border);
        }
        
        .stat-item {
            background: var(--gray-light);
            padding: 12px 20px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .stat-label {
            font-size: 12px;
            color: var(--gray);
        }
        
        .legend-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-border);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            background: var(--gray-light);
            padding: 6px 10px;
            border-radius: 6px;
            color: var(--dark);
        }
        
        .legend-color {
            width: 14px;
            height: 14px;
            border-radius: 3px;
        }
        
        .legend-color.rouge { background: var(--danger); }
        .legend-color.vert { background: var(--success); }
        .legend-color.bleu { background: var(--info); }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .modern-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px 10px;
            background: white;
            border: 1px solid var(--gray-border);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--dark);
            transition: all 0.2s ease;
            box-shadow: var(--shadow);
        }
        
        .modern-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
            text-decoration: none;
            color: var(--dark);
        }
        
        .btn-icon { font-size: 18px; margin-bottom: 8px; }
        .btn-text { font-weight: 600; font-size: 13px; }
        .btn-subtext { font-size: 10px; color: var(--gray); margin-top: 3px; }
        
        .add-rupture-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
        }
        
        .add-rupture-btn:hover { color: white; }
        
        .search-section {
            margin-bottom: 20px;
        }
        
        .search-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--dark);
            margin-bottom: 5px;
            display: block;
        }
        
        .search-label i { margin-right: 5px; color: var(--primary); }
        
        .search-wrapper {
            max-width: 400px;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            border: 1px solid #dce4ec;
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .search-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67,97,238,0.1);
        }
        
        .search-icon {
            background: transparent;
            border: none;
            padding: 0 15px;
            color: #95a5a6;
        }
        
        .search-input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px 0;
            font-size: 14px;
            outline: none;
        }
        
        .search-btn {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border: none;
            border-radius: 0 25px 25px 0;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover { opacity: 0.9; }
        
        .clear-search {
            background: #f8d7da;
            border: none;
            color: #721c24;
            border-radius: 25px;
            padding: 8px 15px;
            margin-top: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .clear-search:hover { background: #f5c6cb; }
        
        .modern-table-container {
            background: white;
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-border);
        }
        
        .table-header-modern {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-border);
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .table-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-retour {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--gray-light);
            color: var(--dark);
            border: 1px solid var(--gray-border);
            border-radius: var(--radius);
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            margin-bottom: 20px;
        }
        
        .btn-retour:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        #dynamic-table {
            width: 100% !important;
            font-size: 13px;
        }
        
        #dynamic-table thead th {
            background: var(--gray-light);
            color: var(--dark);
            font-weight: 600;
            font-size: 12px;
            padding: 12px 10px;
            border-bottom: 2px solid var(--gray-border);
        }
        
        #dynamic-table tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--gray-border);
            vertical-align: middle;
        }
        
        #dynamic-table tbody tr:hover {
            background: var(--gray-light);
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        /* Lignes colorées */
        .row-danger { background: var(--danger-light) !important; border-left: 4px solid var(--danger); }
        .row-success { background: var(--success-light) !important; border-left: 4px solid var(--success); }
        .row-info { background: var(--info-light) !important; border-left: 4px solid var(--info); }
        
        /* Badges de statut */
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-encours { background: var(--warning-light); color: #b36b00; }
        .status-termine { background: var(--success-light); color: #13863c; }
        .status-annule { background: var(--danger-light); color: #c0392b; }
        
        /* Actions */
        .action-group { display: flex; gap: 5px; flex-wrap: wrap; }
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            background: white;
            border: 1px solid var(--gray-border);
            color: var(--dark);
            transition: all 0.2s ease;
            text-decoration: none;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            text-decoration: none;
            color: white;
        }
        
        .action-btn.info:hover { background: var(--info); border-color: var(--info); }
        .action-btn.success:hover { background: var(--success); border-color: var(--success); }
        .action-btn.warning:hover { background: var(--warning); border-color: var(--warning); }
        .action-btn.danger:hover { background: var(--danger); border-color: var(--danger); }
        .action-btn.purple:hover { background: var(--purple); border-color: var(--purple); }
        
        /* Modales */
        .modal { z-index: 1050 !important; }
        .modal-backdrop { z-index: 1040 !important; }
        .modal-dialog:not(.modal-dialog-centered) { margin-top: 80px !important; }
        .modal-content { border-radius: 12px; box-shadow: 0 10px 50px rgba(0,0,0,0.3); }
        
        .modal-header.modern-modal-header {
            background: linear-gradient(135deg, #0d1b3e, #1a2b5c);
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
        }
        
        .modern-modal-header .modal-title {
            color: white;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .modern-modal-header .close {
            color: white;
            opacity: 0.8;
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
        }
        
        .modal-body.modern-modal-body {
            padding: 25px;
            background: #f8fafc;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        .modal-footer.modern-modal-footer {
            padding: 20px 25px;
            background: white;
            border-top: 1px solid #e9ecef;
            border-radius: 0 0 12px 12px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .modern-form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            background: white;
        }
        
        .modern-form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67,97,238,0.1);
            outline: none;
        }
        
        .modern-form-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--dark);
            margin-bottom: 5px;
            display: block;
        }
        
        .btn-modern {
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-modern-primary {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            color: white;
        }
        
        .btn-modern-primary:hover {
            background: linear-gradient(135deg, #3a56d4, #2c3e50);
            color: white;
        }
        
        .btn-modern-secondary {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        .btn-modern-secondary:hover { background: #e9ecef; }
        
        .btn-modern-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 48px;
            color: var(--gray);
            margin-bottom: 15px;
        }
        
        .empty-state h4 {
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: var(--gray);
        }
        
        /* Pagination AJAX */
        .pagination-ajax {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-border);
        }
        
        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 8px;
            border-radius: 8px;
            background: white;
            border: 1px solid var(--gray-border);
            color: var(--dark);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .pagination-btn:hover:not(.active):not(.disabled) {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        .pagination-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            cursor: default;
        }
        
        .pagination-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        .pagination-info {
            font-size: 13px;
            color: var(--gray);
            margin-right: 15px;
        }
        
        .modern-loader {
            text-align: center;
            padding: 40px 20px;
        }
        
        .modern-loader i {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 15px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
        
        .modern-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: var(--radius);
            z-index: 10001;
            font-size: 14px;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-hover);
            cursor: pointer;
        }
        
        .modern-notification.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .modern-notification.success {
            background: var(--success-light);
            color: #13863c;
            border-left: 4px solid var(--success);
        }
        
        .modern-notification.error {
            background: var(--danger-light);
            color: #c0392b;
            border-left: 4px solid var(--danger);
        }
        
        @media (max-width: 768px) {
            .ruptures-container { padding: 10px; }
            .modern-header-banner { padding: 15px; }
            .modern-table-container { padding: 15px; }
            .table-header-modern { flex-direction: column; align-items: flex-start; }
            .actions-grid { grid-template-columns: repeat(2, 1fr); }
            .search-wrapper { max-width: 100%; }
            .stats-grid { flex-wrap: wrap; }
            .stat-item { flex: 1; min-width: 120px; }
            #dynamic-table thead th, #dynamic-table tbody td { font-size: 11px; padding: 8px 5px; }
            .action-group { justify-content: center; }
            .pagination-ajax { justify-content: center; flex-wrap: wrap; }
            .pagination-info { width: 100%; text-align: center; margin-right: 0; margin-bottom: 10px; }
        }
        
        @media (max-width: 576px) {
            .actions-grid { grid-template-columns: 1fr; }
            .modal-footer.modern-modal-footer { flex-direction: column; }
            .btn-modern { width: 100%; justify-content: center; }
            .stats-grid { flex-direction: column; }
            .stat-item { width: 100%; }
        }
    </style>
</head>
<body>

<div class="ruptures-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom: 15px;">
        <ul class="breadcrumb" style="background: none; padding: 0; margin: 0;">
            <li style="display: inline-block;">
                <i class="fa fa-home" style="color: var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color: var(--dark);">Accueil</a>
            </li>
            <li style="display: inline-block; margin-left: 8px;">
                <i class="fa fa-angle-right" style="color: var(--gray);"></i>
                Ruptures
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title">
            <i class="fa fa-bolt"></i> 
            ARTICLES EN RUPTURE - MAGASINS CENTRAUX
        </h1>
        <p class="banner-subtitle">
            Gestion des ruptures • Suivi des observations par service
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-line-chart" style="color: var(--primary); font-size: 20px;"></i>
                <div>
                    <div class="stat-value" id="total-ruptures"><?php echo $totalRuptures; ?></div>
                    <div class="stat-label">Total ruptures</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color: var(--warning); font-size: 20px;"></i>
                <div>
                    <div class="stat-value"><?php echo $rupturesEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color: var(--success); font-size: 20px;"></i>
                <div>
                    <div class="stat-value"><?php echo $rupturesTermine; ?></div>
                    <div class="stat-label">Terminées</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color: var(--danger); font-size: 20px;"></i>
                <div>
                    <div class="stat-value"><?php echo $rupturesAnnule; ?></div>
                    <div class="stat-label">Annulées</div>
                </div>
            </div>
        </div>
        
        <div class="legend-grid">
            <div class="legend-item">
                <span class="legend-color rouge"></span>
                <span>ROUGE : Modifications SCE ACHAT</span>
            </div>
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE COMMERCIAL (Chef de ligne)</span>
            </div>
            <div class="legend-item">
                <span class="legend-color bleu"></span>
                <span>BLEU : Modifications SCE GESTION STOCK</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-grid">
        <a href="<?= App::url('ruptures.RupturesM100') ?>" class="modern-action-btn">
            <i class="fa fa-archive btn-icon"></i>
            <span class="btn-text">Ruptures M100</span>
        </a>
        <a href="<?= App::url('ruptures.RupturesM120') ?>" class="modern-action-btn">
            <i class="fa fa-archive btn-icon"></i>
            <span class="btn-text">Ruptures M120</span>
        </a>
        <a href="<?= App::url('ruptures.RupturesM20') ?>" class="modern-action-btn">
            <i class="fa fa-archive btn-icon"></i>
            <span class="btn-text">Ruptures M20</span>
        </a>
        <a href="<?= App::url('ruptures.RupturesPK5') ?>" class="modern-action-btn">
            <i class="fa fa-archive btn-icon"></i>
            <span class="btn-text">Ruptures PK5</span>
        </a>
        <a href="<?= App::url('ruptures.tops100Ventes') ?>" class="modern-action-btn">
            <i class="fa fa-line-chart btn-icon"></i>
            <span class="btn-text">Top 100 Ventes</span>
        </a>
        <a href="<?= App::url('ruptures.ArticlesDispoReseau') ?>" class="modern-action-btn">
            <i class="fa fa-globe btn-icon"></i>
            <span class="btn-text">Articles Dispo Réseau</span>
        </a>
        <a href="<?= App::url('ruptures.ArticlesDispoAgence') ?>" class="modern-action-btn">
            <i class="fa fa-building btn-icon"></i>
            <span class="btn-text">Articles Dispo Agence</span>
        </a>
        <a href="<?= App::url('ruptures.archives') ?>" class="modern-action-btn" style="background: var(--danger-light); border-color: var(--danger);">
            <i class="fa fa-archive btn-icon" style="color: var(--danger);"></i>
            <span class="btn-text">Archives</span>
        </a>
        <?php if($allowedToAdd) : ?>
        <a href="#" class="modern-action-btn add-rupture-btn ajouterRupture">
            <i class="fa fa-plus btn-icon"></i>
            <span class="btn-text">Ajouter</span>
            <span class="btn-subtext">Nouvelle rupture</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- Barre de recherche -->
    <div class="search-section">
        <div style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
            <div style="flex: 1; min-width: 300px;">
                <label class="search-label"><i class="fa fa-search"></i> Recherche</label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-ruptures" class="search-input" 
                               placeholder="Rechercher par code article, famille, statut..."
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button class="search-btn" id="btn-search">
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>
                    <?php if (!empty($search)): ?>
                    <button class="clear-search" id="btn-clear-search">
                        <i class="fa fa-times-circle"></i> Effacer la recherche
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des ruptures -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des articles en rupture
                <span id="result-count" style="font-size: 12px; color: var(--gray); font-weight: normal;"></span>
            </div>
            <div class="table-tools">
                <span><i class="fa fa-refresh"></i> Actualisé à <?php echo date('H:i'); ?></span>
            </div>
        </div>
        
        <div class="table-responsive" id="table-container">
            <div id="table-loader" style="display:none; text-align:center; padding:40px;">
                <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--primary);"></i>
                <p style="margin-top:10px;">Chargement...</p>
            </div>
            <table id="dynamic-table" class="table">
                <thead>
                    <tr>
                        <th style="width: 10%;">Date</th>
                        <th style="width: 18%;">Code article / Désignation</th>
                        <th style="width: 12%;">Famille</th>
                        <th style="width: 12%;">Agence / User</th>
                        <th style="width: 25%;">Observation</th>
                        <th style="width: 10%;">Statut</th>
                        <th style="width: 13%;">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <!-- Le contenu sera chargé via JavaScript -->
                </tbody>
             </table>
        </div>
        
        <!-- Pagination AJAX -->
        <div class="pagination-ajax" id="pagination-container"></div>
    </div>
</div>

<!-- MODAL DÉTAILS -->
<div id="modal-DetailsRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de la rupture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="charger" class="row chargerDetails"></div>
                <div id="loader" class="modern-loader" style="display:none;">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p>Chargement en cours...</p>
                </div>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL OBSERVATION ACHAT -->
<div id="modal-MiseJourRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-pencil-square-o"></i> Ajouter des observations</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObs" class="row chargerDetailsObs"></div>
                <div id="loaderObs" class="modern-loader" style="display:none;">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p>Chargement en cours...</p>
                </div>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RECHERCHE ARTICLE -->
<div id="modal-SearchArticle" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-search"></i> Ajouter un article en rupture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ruptures.searchArticle') ?>" id="form-searchArticle">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-barcode"></i> Code Article</label>
                        <input type="text" class="modern-form-control" id="articleRup" name="articleRup" placeholder="Entrer le code de l'article" />
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegister modern-loader">
                        <i class="fa fa-spinner fa-spin"></i>
                    </div>
                </form>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CHANGEMENT STATUT -->
<div id="modalStatutRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ruptures.statutRupture') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idRupture" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous changer le statut ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursRup" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineRup" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleRup" value="Annule" class="btn-modern btn-modern-danger">
                            <i class="fa fa-ban"></i> Annulé
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ANNULATION -->
<div id="modalStatutAnnuleRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-ban"></i> Annulation de la rupture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ruptures.statutRupture') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idRupture" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--danger);"></i>
                        Confirmer l'annulation ?
                    </p>
                    <div class="text-center">
                        <button type="button" id="btnAnnuleRupConfirm" value="Annule" class="btn-modern btn-modern-danger">
                            <i class="fa fa-ban"></i> Confirmer l'annulation
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL OBSERVATION STOCK -->
<div id="modal-MiseJourRuptureStock" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-pencil"></i> Observation (Service Stock)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ruptures.miseJourRuptureStock') ?>" id="form-miseJourRuptureStock">
                    <input type="hidden" class="idRupture" />
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control obsRuptureStock" id="obsRuptureStock" name="obsRuptureStock" placeholder="Saisir votre observation..." rows="4"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL OBSERVATION CHEF LIGNE -->
<div id="modal-MiseJourRuptureChefLigne" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text"></i> Observation (Chef de Ligne)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ruptures.miseJourRuptureChefLigne') ?>" id="form-miseJourRuptureChefLigne">
                    <input type="hidden" class="idRupture" />
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control obsRuptureChefLigne" id="obsRuptureChefLigne" name="obsRuptureChefLigne" placeholder="Saisir votre observation..." rows="4"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL AJOUT RUPTURE -->
<div id="modal-AjouterRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un article en rupture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerRupture" class="row chargerDetailsRupture"></div>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// DONNÉES ET VARIABLES
// ============================================
var allRuptures = <?php echo json_encode($rupturesFiltrees); ?>;
var currentPage = 1;
var itemsPerPage = 10;
var totalPages = Math.ceil(allRuptures.length / itemsPerPage);
var currentSearch = <?php echo json_encode($search); ?>;

// ============================================
// FONCTIONS UTILITAIRES
// ============================================
function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function notif(msg, type) {
    $('.modern-notification').remove();
    var notification = $('<div class="modern-notification"></div>');
    var icon = '';
    switch(type) {
        case 'success': icon = 'fa fa-check-circle'; notification.addClass('success'); break;
        case 'error': icon = 'fa fa-exclamation-circle'; notification.addClass('error'); break;
        default: icon = 'fa fa-info-circle'; notification.addClass('info');
    }
    notification.html('<i class="' + icon + '" style="margin-right:8px;"></i> ' + msg);
    $('body').append(notification);
    setTimeout(function(){ notification.addClass('show'); }, 10);
    setTimeout(function(){ notification.removeClass('show'); setTimeout(function(){ notification.remove(); }, 300); }, 4000);
    notification.click(function(){ notification.removeClass('show'); setTimeout(function(){ notification.remove(); }, 300); });
}

// ============================================
// AFFICHAGE DES DONNÉES
// ============================================
function displayRuptures() {
    var start = (currentPage - 1) * itemsPerPage;
    var end = start + itemsPerPage;
    var pageRuptures = allRuptures.slice(start, end);
    var total = allRuptures.length;
    
    $('#result-count').html(' (' + total + ' r\xe9sultat' + (total > 1 ? 's' : '') + ')');
    $('#total-ruptures').text(total);
    
    if (pageRuptures.length === 0) {
        $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-bolt"></i><h4>Aucune rupture trouvée</h4><p>' + (currentSearch ? 'Aucun r\xe9sultat pour "' + escapeHtml(currentSearch) + '"' : 'Commencez par ajouter une nouvelle rupture') + '</p></div></td></tr>');
        $('#pagination-container').empty();
        return;
    }
    
    var html = '';
    for (var i = 0; i < pageRuptures.length; i++) {
        var r = pageRuptures[i];
        
        var rowClass = '';
        if(r.observation && r.observation !== '') rowClass = 'row-danger';
        else if(r.observationChef && r.observationChef !== '') rowClass = 'row-success';
        else if(r.observationGesnat && r.observationGesnat !== '') rowClass = 'row-info';
        
        var statusText = (r.statut1 || r.statut || 'En cours');
        if(typeof statusText === 'string') statusText = statusText.trim();
        var statusClass = 'status-encours';
        if(statusText === 'Termine' || statusText === 'Termin\xe9') statusClass = 'status-termine';
        else if(statusText === 'Annule' || statusText === 'Annul\xe9') statusClass = 'status-annule';
        
        var dateTimestamp = r.dateEntree ? new Date(r.dateEntree).getTime() / 1000 : Date.now() / 1000;
        if (isNaN(dateTimestamp)) dateTimestamp = Date.now() / 1000;
        var dateFormatted = new Date(dateTimestamp * 1000);
        
        var obs = '';
        if(r.observationChef && r.observationChef !== '') obs = r.observationChef;
        else if(r.observation && r.observation !== '') obs = r.observation;
        else if(r.observationGesnat && r.observationGesnat !== '') obs = r.observationGesnat;
        var obsShort = obs.length > 40 ? obs.substring(0, 40) + '...' : obs;
        
        var userPrivilege = '<?php echo $user['privilege']; ?>';
        var isAdmin = userPrivilege === 'Administrateur';
        var isAchat = userPrivilege === 'Achat';
        var isGestionStock = userPrivilege === 'GestionStock';
        var isChefLigne = userPrivilege === 'ChefLigne';
        var isCommercial = userPrivilege === 'Commercial';
        
        html += '<tr class="' + rowClass + '">' +
            '<td><div style="font-weight:600;">' + dateFormatted.toLocaleDateString('fr-FR') + '</div><small style="color:var(--gray);">' + dateFormatted.toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'}) + '</small></td>' +
            '<td><strong>' + escapeHtml(r.designation || '') + '</strong><div><small style="color:var(--gray);">' + escapeHtml(r.codeArticle || '') + '</small></div></td>' +
            '<td>' + escapeHtml(r.famille || '') + '</td>' +
            '<td><span class="badge" style="background:var(--info); color:white;">' + escapeHtml(r.statut || '') + '</span><div><small style="color:var(--gray);">' + escapeHtml(r.login || '') + '</small></div></td>' +
            '<td>' + escapeHtml(obsShort) + '</td>' +
            '<td><span class="status-badge ' + statusClass + '">' + statusText + '</span></td>' +
            '<td><div class="action-group">' +
            '<a href="#" class="action-btn info detailsRupture" data-url="<?= App::url('ajax.ruptures.detailRupture') ?>" data-id="' + (r.idRupture || '') + '" title="Détails"><i class="fa fa-info-circle"></i></a>';
        
        if(isAdmin || isAchat) {
            html += '<a href="#" class="action-btn success miseJourRupture" data-url="<?= App::url('ajax.ruptures.miseJourRupture') ?>" data-id="' + (r.idRupture || '') + '" title="Observation Achat"><i class="fa fa-pencil-square-o"></i></a>';
        }
        if(isAdmin || isGestionStock) {
            html += '<a href="#" class="action-btn info miseJourRuptureStock" data-id="' + (r.idRupture || '') + '" title="Observation Stock"><i class="fa fa-pencil"></i></a>';
        }
        if(isAdmin || isChefLigne) {
            html += '<a href="#" class="action-btn warning miseJourRuptureChefLigne" data-id="' + (r.idRupture || '') + '" title="Observation Chef Ligne"><i class="fa fa-file-text"></i></a>';
        }
        if(isAdmin && (!r.observationChef || r.observationChef === '')) {
            html += '<a href="#" class="action-btn danger statutAgenceRupture" data-id="' + (r.idRupture || '') + '" title="Annuler"><i class="fa fa-ban"></i></a>';
        }
        if((isAdmin || isCommercial || isChefLigne) && (r.statut1 === 'En Cours       ' || !r.statut1 || r.statut1 === 'En cours')) {
            html += '<a href="#" class="action-btn purple statutRupture" data-id="' + (r.idRupture || '') + '" title="Changer statut"><i class="fa fa-exchange"></i></a>';
        }
        
        html += '</div></td></tr>';
    }
    
    $('#table-body').html(html);
    generatePagination();
    attachEvents();
}

function generatePagination() {
    var total = allRuptures.length;
    totalPages = Math.ceil(total / itemsPerPage);
    
    if (totalPages <= 1) {
        $('#pagination-container').empty();
        return;
    }
    
    var start = (currentPage - 1) * itemsPerPage + 1;
    var end = Math.min(currentPage * itemsPerPage, total);
    var paginationHtml = '<div class="pagination-info">' + start + ' - ' + end + ' sur ' + total + '</div><div class="pagination-buttons">';
    
    if (currentPage > 1) paginationHtml += '<button class="pagination-btn" data-page="' + (currentPage - 1) + '"><i class="fa fa-chevron-left"></i></button>';
    else paginationHtml += '<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-left"></i></button>';
    
    var maxButtons = 5;
    var startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
    var endPage = Math.min(totalPages, startPage + maxButtons - 1);
    
    if (endPage - startPage + 1 < maxButtons) startPage = Math.max(1, endPage - maxButtons + 1);
    
    if (startPage > 1) {
        paginationHtml += '<button class="pagination-btn" data-page="1">1</button>';
        if (startPage > 2) paginationHtml += '<span class="pagination-btn disabled" style="cursor:default;">...</span>';
    }
    
    for (var i = startPage; i <= endPage; i++) {
        if (i === currentPage) paginationHtml += '<button class="pagination-btn active" disabled>' + i + '</button>';
        else paginationHtml += '<button class="pagination-btn" data-page="' + i + '">' + i + '</button>';
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) paginationHtml += '<span class="pagination-btn disabled" style="cursor:default;">...</span>';
        paginationHtml += '<button class="pagination-btn" data-page="' + totalPages + '">' + totalPages + '</button>';
    }
    
    if (currentPage < totalPages) paginationHtml += '<button class="pagination-btn" data-page="' + (currentPage + 1) + '"><i class="fa fa-chevron-right"></i></button>';
    else paginationHtml += '<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-right"></i></button>';
    
    paginationHtml += '</div>';
    $('#pagination-container').html(paginationHtml);
    
    $('.pagination-btn[data-page]').click(function() {
        var page = parseInt($(this).data('page'));
        if (!isNaN(page) && page !== currentPage && page >= 1 && page <= totalPages) {
            currentPage = page;
            displayRuptures();
            $('html, body').animate({ scrollTop: $('.modern-table-container').offset().top - 20 }, 300);
        }
    });
}

function attachEvents() {
    $('.detailsRupture').off('click').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#modal-DetailsRupture .chargerDetails').html('');
        $('#loader').show();
        $('#modal-DetailsRupture').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loader').hide(); $('#modal-DetailsRupture .chargerDetails').html(data); },
            error: function() { $('#loader').hide(); $('#modal-DetailsRupture .chargerDetails').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourRupture').off('click').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#modal-MiseJourRupture .chargerDetailsObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourRupture').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#modal-MiseJourRupture .chargerDetailsObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#modal-MiseJourRupture .chargerDetailsObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourRuptureStock').off('click').on('click', function(e) {
        e.preventDefault();
        $('#modal-MiseJourRuptureStock .idRupture').val($(this).data('id'));
        $('#obsRuptureStock').val('');
        $('#modal-MiseJourRuptureStock').modal('show');
    });
    
    $('.miseJourRuptureChefLigne').off('click').on('click', function(e) {
        e.preventDefault();
        $('#modal-MiseJourRuptureChefLigne .idRupture').val($(this).data('id'));
        $('#obsRuptureChefLigne').val('');
        $('#modal-MiseJourRuptureChefLigne').modal('show');
    });
    
    $('.statutRupture').off('click').on('click', function(e) {
        e.preventDefault();
        $('#modalStatutRupture .idRupture').val($(this).data('id'));
        $('#modalStatutRupture').modal('show');
    });
    
    $('.statutAgenceRupture').off('click').on('click', function(e) {
        e.preventDefault();
        $('#modalStatutAnnuleRupture .idRupture').val($(this).data('id'));
        $('#modalStatutAnnuleRupture').modal('show');
    });
}

function effectuerRecherche() {
    var searchTerm = $('#search-ruptures').val().trim();
    var rupturesData = <?php echo json_encode($ruptures); ?>;
    
    if (searchTerm === '') {
        allRuptures = <?php echo json_encode($rupturesFiltrees); ?>;
    } else {
        var searchFields = ['codeArticle', 'designation', 'famille', 'statut', 'login', 'observation', 'observationChef', 'observationGesnat'];
        allRuptures = rupturesData.filter(function(rupture) {
            for(var f = 0; f < searchFields.length; f++) {
                var field = searchFields[f];
                if(rupture[field] && rupture[field].toString().toLowerCase().indexOf(searchTerm.toLowerCase()) !== -1) {
                    return true;
                }
            }
            return false;
        });
    }
    
    currentSearch = searchTerm;
    currentPage = 1;
    displayRuptures();
    window.history.pushState({search: searchTerm, page: 1}, '', '?p=ruptures.index' + (searchTerm ? '&search=' + encodeURIComponent(searchTerm) : ''));
}

function effacerRecherche() {
    $('#search-ruptures').val('');
    allRuptures = <?php echo json_encode($rupturesFiltrees); ?>;
    currentSearch = '';
    currentPage = 1;
    displayRuptures();
    window.history.pushState({search: '', page: 1}, '', '?p=ruptures.index');
}

function initForms() {
    $('#form-miseJourRuptureStock').off('submit').on('submit', function(e) {
        e.preventDefault();
        var $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Envoi...');
        $.ajax({
            url: $(this).attr('action'), type: 'POST',
            data: {id: $(this).find('.idRupture').val(), observation: $(this).find('#obsRuptureStock').val()},
            success: function() { notif('Observation enregistr\xe9e', 'success'); $('#modal-MiseJourRuptureStock').modal('hide'); setTimeout(function(){ location.reload(); }, 500); },
            error: function() { notif('Erreur', 'error'); $btn.prop('disabled', false).html('<i class="fa fa-check"></i> Valider'); }
        });
    });
    
    $('#form-miseJourRuptureChefLigne').off('submit').on('submit', function(e) {
        e.preventDefault();
        var $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Envoi...');
        $.ajax({
            url: $(this).attr('action'), type: 'POST',
            data: {id: $(this).find('.idRupture').val(), observation: $(this).find('#obsRuptureChefLigne').val()},
            success: function() { notif('Observation enregistr\xe9e', 'success'); $('#modal-MiseJourRuptureChefLigne').modal('hide'); setTimeout(function(){ location.reload(); }, 500); },
            error: function() { notif('Erreur', 'error'); $btn.prop('disabled', false).html('<i class="fa fa-check"></i> Valider'); }
        });
    });
    
    $('#btnEnCoursRup, #btnTermineRup').off('click').on('click', function() {
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
        $.ajax({
            url: '<?= App::url('ajax.ruptures.statutRupture') ?>', type: 'POST',
            data: {id: $('#modalStatutRupture .idRupture').val(), statut: $(this).val()},
            success: function() { notif('Statut modifi\xe9', 'success'); $('#modalStatutRupture').modal('hide'); setTimeout(function(){ location.reload(); }, 500); },
            error: function() { notif('Erreur', 'error'); $btn.prop('disabled', false).html($btn.val() === 'En cours' ? '<i class="fa fa-clock-o"></i> En cours' : '<i class="fa fa-check"></i> Terminé'); }
        });
    });
    
    $('#btnAnnuleRupConfirm').off('click').on('click', function() {
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Annulation...');
        $.ajax({
            url: '<?= App::url('ajax.ruptures.statutRupture') ?>', type: 'POST',
            data: {id: $('#modalStatutAnnuleRupture .idRupture').val(), statut: 'Annule'},
            success: function() { notif('Rupture annul\xe9e', 'success'); $('#modalStatutAnnuleRupture').modal('hide'); setTimeout(function(){ location.reload(); }, 500); },
            error: function() { notif('Erreur', 'error'); $btn.prop('disabled', false).html('<i class="fa fa-ban"></i> Confirmer l\'annulation'); }
        });
    });
}

$(document).ready(function() {
    displayRuptures();
    initForms();
    
    $('.modal').on('show.bs.modal', function() { 
        $(this).css('z-index','1050');
        if(!$(this).find('.modal-dialog').hasClass('modal-dialog-centered')) {
            $(this).find('.modal-dialog').css('margin-top','80px');
        }
    });
    
    $('.ajouterRupture').click(function(e) { e.preventDefault(); $('#modal-AjouterRupture').modal('show'); });
    $('#btn-search').click(effectuerRecherche);
    $('#search-ruptures').keypress(function(e) { if (e.which === 13) effectuerRecherche(); });
    $('#btn-clear-search').click(effacerRecherche);
    
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.search !== undefined) {
            $('#search-ruptures').val(event.state.search);
            var rupturesData = <?php echo json_encode($ruptures); ?>;
            var searchFields = ['codeArticle', 'designation', 'famille', 'statut', 'login', 'observation', 'observationChef', 'observationGesnat'];
            if (event.state.search === '') {
                allRuptures = <?php echo json_encode($rupturesFiltrees); ?>;
            } else {
                allRuptures = rupturesData.filter(function(rupture) {
                    for(var f = 0; f < searchFields.length; f++) {
                        var field = searchFields[f];
                        if(rupture[field] && rupture[field].toString().toLowerCase().indexOf(event.state.search.toLowerCase()) !== -1) {
                            return true;
                        }
                    }
                    return false;
                });
            }
            currentSearch = event.state.search;
            currentPage = event.state.page || 1;
            displayRuptures();
        }
    });
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>

</body>
</html>