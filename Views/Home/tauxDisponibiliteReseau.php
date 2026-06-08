<?php
use Core\Model\App;
use Core\Model\Session;

// Forcer l'encodage UTF-8
header('Content-Type: text/html; charset=utf-8');

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];
$famille = '';

if(isset($_SESSION['famille'])){
    $famille = $_SESSION['famille'];
}

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Si formulaire soumis, stocker en session
if(isset($_POST['famille'])){
    $_SESSION['famille'] = $_POST['famille'];
    $famille = $_POST['famille'];
}

// Statistiques générales
$totalArticles = !empty($tauxDispoReseaux) ? count($tauxDispoReseaux) : 0;
$totalObjectifMensuel = 0;
$totalObjectifStock = 0;
$totalStockDate = 0;
$tauxMoyen = 0;
$articlesSousObjectif = 0;
$articlesOk = 0;

if (!empty($tauxDispoReseaux)) {
    foreach ($tauxDispoReseaux as $article) {
        $totalObjectifMensuel += isset($article['objectif_stock_mensuel_reseau']) ? (float)$article['objectif_stock_mensuel_reseau'] : 0;
        $totalObjectifStock += isset($article['objectif_stock']) ? (float)$article['objectif_stock'] : 0;
        $totalStockDate += isset($article['STOCK_DATE']) ? (float)$article['STOCK_DATE'] : 0;
        
        $taux = isset($article['Taux disponibilite']) ? (float)$article['Taux disponibilite'] : 0;
        $tauxMoyen += $taux;
        
        if ($taux < 100) {
            $articlesSousObjectif++;
        } else {
            $articlesOk++;
        }
    }
    if ($totalArticles > 0) {
        $tauxMoyen = round($tauxMoyen / $totalArticles, 2);
    }
}

// Compter par famille
$famillesStats = array();
if (!empty($tauxDispoReseaux)) {
    foreach ($tauxDispoReseaux as $article) {
        $familleArt = isset($article['Famille_Fiche_PDG']) ? $article['Famille_Fiche_PDG'] : 'Non défini';
        if (!mb_check_encoding($familleArt, 'UTF-8')) {
            $familleArt = utf8_encode($familleArt);
        }
        if (!isset($famillesStats[$familleArt])) {
            $famillesStats[$familleArt] = 0;
        }
        $famillesStats[$familleArt]++;
    }
}
arsort($famillesStats);
$topFamilles = array_slice($famillesStats, 0, 4, true);
?>

<!-- FONT AWESOME 4.5.0 LOCAL -->
<link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css">

<!-- JQUERY LOCAL -->
<script src="Public/js/jquery-2.1.4.min.js"></script>

<!-- BOOTSTRAP LOCAL -->
<link rel="stylesheet" href="Public/css/bootstrap/css/bootstrap.min.css">
<script src="Public/js/bootstrap.min.js"></script>

<style>
:root { 
    --primary:#4361ee; 
    --primary-light:#e8edff; 
    --primary-dark:#3a56d4; 
    --secondary:#3a0ca3; 
    --success:#2ecc71; 
    --success-light:#d5f5e3; 
    --warning:#f39c12; 
    --warning-light:#fef5e7; 
    --danger:#e74c3c; 
    --danger-light:#fdedec; 
    --info:#3498db; 
    --info-light:#e8f4fc; 
    --dark:#2c3e50; 
    --gray:#6c757d; 
    --gray-light:#f8f9fa; 
    --gray-border:#e9ecef; 
    --radius:8px; 
    --shadow:0 2px 8px rgba(0,0,0,0.06); 
    --shadow-hover:0 4px 12px rgba(0,0,0,0.1); 
    --purple: #8e44ad;
    --orange: #fd7e14;
}
.modal { z-index: 1050 !important; }
.modal-backdrop { z-index: 1040 !important; }

.dispo-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.stat-success { background:var(--success-light); border-left:4px solid var(--success); }
.stat-success .stat-value { color:var(--success); }
.stat-warning { background:var(--warning-light); border-left:4px solid var(--warning); }
.stat-warning .stat-value { color:var(--warning); }
.stat-danger { background:var(--danger-light); border-left:4px solid var(--danger); }
.stat-danger .stat-value { color:var(--danger); }

/* Formulaire de filtre */
.filter-form { display:flex; flex-wrap:wrap; align-items:flex-end; gap:15px; background:var(--gray-light); padding:15px 20px; border-radius:var(--radius); margin-bottom:20px; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:var(--dark); }
.filter-select { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; min-width:200px; }
.filter-select:focus { border-color:var(--primary); }
.filter-submit { background:linear-gradient(135deg, #4361ee, #3a56d4); color:white; border:none; padding:8px 25px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; }
.filter-submit:hover { transform:translateY(-2px); box-shadow:var(--shadow); }
.filter-reset { background:var(--gray); color:white; border:none; padding:8px 20px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:5px; }
.filter-reset:hover { background:var(--dark); color:white; text-decoration:none; }

.modern-table-container { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); margin-bottom:30px; border:1px solid var(--gray-border); }
.table-header-modern { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--gray-border); flex-wrap:wrap; gap:15px; }
.table-title { font-size:16px; font-weight:600; color:var(--dark); display:flex; align-items:center; gap:10px; }

/* Barre de recherche */
.search-wrapper { width:350px; }
.search-box { display:flex; align-items:center; background:#f8f9fa; border:1px solid #dce4ec; border-radius:25px; overflow:hidden; transition:all 0.3s ease; }
.search-box:focus-within { border-color:var(--primary); box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.search-icon { background:transparent; border:none; padding:0 15px; color:#95a5a6; }
.search-input { flex:1; border:none; background:transparent; padding:10px 0; font-size:14px; outline:none; }
.search-btn { background:linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color:white; border:none; border-radius:0 25px 25px 0; padding:10px 20px; cursor:pointer; transition:all 0.3s ease; }
.search-btn:hover { opacity:0.9; }
.clear-search { background:#f8d7da; border:none; color:#721c24; border-radius:25px; padding:8px 15px; margin-left:10px; cursor:pointer; transition:all 0.3s ease; }
.clear-search:hover { background:#f5c6cb; }

#dynamic-table { width:100% !important; font-size:13px; }
#dynamic-table thead th { background:var(--gray-light); color:var(--dark); font-weight:600; font-size:11px; padding:12px 8px; }
#dynamic-table tbody td { padding:12px 8px; border-bottom:1px solid var(--gray-border); vertical-align:middle; }
#dynamic-table tbody tr:hover { background:var(--gray-light); }

/* Lignes colorées selon taux */
.row-success { background:var(--success-light); border-left:4px solid var(--success); }
.row-warning { background:var(--warning-light); border-left:4px solid var(--warning); }
.row-danger { background:var(--danger-light); border-left:4px solid var(--danger); }

/* Badges */
.taux-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.taux-badge.success { background:var(--success-light); color:#13863c; }
.taux-badge.warning { background:var(--warning-light); color:#b36b00; }
.taux-badge.danger { background:var(--danger-light); color:#c0392b; }

.empty-state { text-align:center; padding:40px; }
.empty-state i { font-size:48px; color:var(--gray); margin-bottom:15px; }
.empty-state h4 { color:var(--dark); margin-bottom:10px; }
.empty-state p { color:var(--gray); }

/* Pagination */
.pagination-ajax { display:flex; justify-content:flex-end; align-items:center; gap:8px; margin-top:20px; padding-top:15px; border-top:1px solid var(--gray-border); }
.pagination-btn { display:inline-flex; align-items:center; justify-content:center; min-width:36px; height:36px; padding:0 8px; border-radius:8px; background:white; border:1px solid var(--gray-border); color:var(--dark); font-size:13px; font-weight:500; cursor:pointer; transition:all 0.2s ease; }
.pagination-btn:hover:not(.active):not(.disabled) { background:var(--primary-light); border-color:var(--primary); color:var(--primary); transform:translateY(-2px); }
.pagination-btn.active { background:var(--primary); border-color:var(--primary); color:white; cursor:default; }
.pagination-btn.disabled { opacity:0.4; cursor:not-allowed; }
.pagination-btn i { font-size:12px; }
.pagination-info { font-size:13px; color:var(--gray); margin-right:15px; }

@media (max-width:768px) { 
    .table-header-modern { flex-direction:column; align-items:flex-start; } 
    .search-wrapper { width:100%; }
    .stats-grid { justify-content:center; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
    .table-responsive { overflow-x:auto; }
    #dynamic-table { min-width:800px; }
    .filter-form { flex-direction:column; align-items:stretch; }
    .filter-select { width:100%; }
    .filter-submit, .filter-reset { width:100%; text-align:center; justify-content:center; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="dispo-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Disponibilité
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Taux de disponibilité réseau
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-globe"></i> TAUX DE DISPONIBILITÉ DES ARTICLES SUR LE RÉSEAU</h1>
        <p class="banner-subtitle">
            Analyse du taux de disponibilité des articles • Objectifs mensuels et stocks
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-cubes" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalArticles; ?></div>
                    <div class="stat-label">Total articles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-bullseye" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalObjectifMensuel, 0, ',', ' '); ?></div>
                    <div class="stat-label">Objectif mensuel</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-database" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalStockDate, 0, ',', ' '); ?></div>
                    <div class="stat-label">Stock total</div>
                </div>
            </div>
            <div class="stat-item <?php echo ($tauxMoyen >= 80) ? 'stat-success' : (($tauxMoyen >= 50) ? 'stat-warning' : 'stat-danger'); ?>">
                <i class="fa fa-percent" style="color:inherit;"></i>
                <div>
                    <div class="stat-value"><?php echo $tauxMoyen; ?>%</div>
                    <div class="stat-label">Taux moyen</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item stat-success">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesOk; ?></div>
                    <div class="stat-label">Articles OK (≥100%)</div>
                </div>
            </div>
            <div class="stat-item stat-danger">
                <i class="fa fa-exclamation-triangle" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesSousObjectif; ?></div>
                    <div class="stat-label">Sous objectif (&lt;100%)</div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($topFamilles)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $i = 0;
            foreach ($topFamilles as $familleNom => $count): 
                if ($i++ >= 4) break;
                $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12'];
                $color = $colors[($i-1) % 4];
                $familleClean = $familleNom;
                if (!mb_check_encoding($familleClean, 'UTF-8')) {
                    $familleClean = utf8_encode($familleClean);
                }
            ?>
            <div class="stat-item">
                <i class="fa fa-tag" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars(mb_substr($familleClean, 0, 20, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Formulaire de filtre par famille -->
    <form action="<?= App::url('home.tauxDisponibiliteReseau') ?>" method="POST" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-tags"></i> Filtrer par famille</label>
            <select name="famille" class="filter-select" id="famille">
                <option value="">Toutes les familles</option>
                <?php if (!empty($familles)): ?>
                    <?php foreach ($familles as $f): 
                        $familleClean = $f['FAMILLE'];
                        if (!mb_check_encoding($familleClean, 'UTF-8')) {
                            $familleClean = utf8_encode($familleClean);
                        }
                    ?>
                        <option value="<?php echo htmlspecialchars($f['FAMILLE'], ENT_QUOTES, 'UTF-8'); ?>" 
                            <?php echo ($famille == $f['FAMILLE']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($familleClean, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="filter-group">
            <button type="submit" class="filter-submit">
                <i class="fa fa-search"></i> Appliquer
            </button>
        </div>
        <?php if($famille != ''): ?>
        <div class="filter-group">
            <a href="<?= App::url('home.tauxDisponibiliteReseau?reset=1') ?>" class="filter-reset">
                <i class="fa fa-refresh"></i> Réinitialiser
            </a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label" style="display:block; margin-bottom:5px;">
                    <i class="fa fa-search"></i> Recherche
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-dispo" class="search-input" 
                               placeholder="Rechercher par référence, désignation, famille..."
                               value="">
                        <button class="search-btn" id="btn-search">
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>
                    <button class="clear-search" id="btn-clear-search" style="margin-top:10px; display:none;">
                        <i class="fa fa-times-circle"></i> Effacer la recherche
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table des taux de disponibilité -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Taux de disponibilité des articles
                <span id="result-count"></span>
            </div>
            <div class="table-tools">
                <span><i class="fa fa-refresh"></i> Actualisé à <?php echo date('H:i'); ?></span>
            </div>
        </div>
        <div class="table-responsive">
            <table id="dynamic-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation / Famille</th>
                        <th class="center">Objectif Mensuel</th>
                        <th class="center">Objectif Stock</th>
                        <th class="center">Stock à date</th>
                        <th class="center">Taux disponibilité</th>
                        <th>Dernière réception Mag Central</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($tauxDispoReseaux)): ?>
                        <?php foreach ($tauxDispoReseaux as $article): 
                            $taux = isset($article['Taux disponibilite']) ? (float)$article['Taux disponibilite'] : 0;
                            
                            if ($taux >= 100) {
                                $rowClass = 'row-success';
                                $tauxClass = 'success';
                            } elseif ($taux >= 50) {
                                $rowClass = 'row-warning';
                                $tauxClass = 'warning';
                            } else {
                                $rowClass = 'row-danger';
                                $tauxClass = 'danger';
                            }
                            
                            // Nettoyer les caractères
                            $designation = isset($article['DESIGNATION']) ? $article['DESIGNATION'] : '';
                            $famille = isset($article['Famille_Fiche_PDG']) ? $article['Famille_Fiche_PDG'] : '';
                            if (!mb_check_encoding($designation, 'UTF-8')) {
                                $designation = utf8_encode($designation);
                            }
                            if (!mb_check_encoding($famille, 'UTF-8')) {
                                $famille = utf8_encode($famille);
                            }
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><strong><?php echo htmlspecialchars($article['ref'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($designation, ENT_QUOTES, 'UTF-8'); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($famille, ENT_QUOTES, 'UTF-8'); ?></small>
                                </td>
                                <td class="center"><?php echo number_format($article['objectif_stock_mensuel_reseau'], 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($article['objectif_stock'], 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($article['STOCK_DATE'], 0, ',', ' '); ?></td>
                                <td class="center">
                                    <span class="taux-badge <?php echo $tauxClass; ?>">
                                        <?php echo number_format($taux, 2, ',', ' ') . '%'; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($article['Dernier_reception_MAG_CENT'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-globe"></i>
                                    <h4>Aucune donnée</h4>
                                    <p>Aucun article n'a été trouvé<?php echo ($famille != '') ? ' pour cette famille' : ''; ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-ajax" id="pagination-container"></div>
    </div>
</div>

<script>
$(document).ready(function() {
    var $rows = $('#table-body tr');
    var totalRows = $rows.filter(function() { return $(this).find('td').length > 1; }).length;
    var itemsPerPage = 10;
    var currentPage = 1;
    
    function displayPage(page) {
        var start = (page - 1) * itemsPerPage;
        var end = start + itemsPerPage;
        var visibleCount = 0;
        
        $rows.each(function(index) {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                if (index >= start && index < end) {
                    $row.show();
                    visibleCount++;
                } else {
                    $row.hide();
                }
            }
        });
        
        $('#result-count').html(' (' + visibleCount + ' article' + (visibleCount > 1 ? 's' : '') + ')');
        generatePagination(page, totalRows);
    }
    
    function generatePagination(page, total) {
        var totalPages = Math.ceil(total / itemsPerPage);
        
        if (totalPages <= 1) {
            $('#pagination-container').empty();
            return;
        }
        
        var start = (page - 1) * itemsPerPage + 1;
        var end = Math.min(page * itemsPerPage, total);
        var paginationHtml = '<div class="pagination-info">' + start + ' - ' + end + ' sur ' + total + '</div><div class="pagination-buttons">';
        
        if (page > 1) {
            paginationHtml += '<button class="pagination-btn" data-page="' + (page - 1) + '"><i class="fa fa-chevron-left"></i></button>';
        } else {
            paginationHtml += '<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-left"></i></button>';
        }
        
        var maxButtons = 5;
        var startPage = Math.max(1, page - Math.floor(maxButtons / 2));
        var endPage = Math.min(totalPages, startPage + maxButtons - 1);
        
        if (endPage - startPage + 1 < maxButtons) {
            startPage = Math.max(1, endPage - maxButtons + 1);
        }
        
        if (startPage > 1) {
            paginationHtml += '<button class="pagination-btn" data-page="1">1</button>';
            if (startPage > 2) paginationHtml += '<span class="pagination-btn disabled" style="cursor:default;">...</span>';
        }
        
        for (var i = startPage; i <= endPage; i++) {
            if (i === page) {
                paginationHtml += '<button class="pagination-btn active" disabled>' + i + '</button>';
            } else {
                paginationHtml += '<button class="pagination-btn" data-page="' + i + '">' + i + '</button>';
            }
        }
        
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) paginationHtml += '<span class="pagination-btn disabled" style="cursor:default;">...</span>';
            paginationHtml += '<button class="pagination-btn" data-page="' + totalPages + '">' + totalPages + '</button>';
        }
        
        if (page < totalPages) {
            paginationHtml += '<button class="pagination-btn" data-page="' + (page + 1) + '"><i class="fa fa-chevron-right"></i></button>';
        } else {
            paginationHtml += '<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-right"></i></button>';
        }
        
        paginationHtml += '</div>';
        $('#pagination-container').html(paginationHtml);
        
        $('.pagination-btn[data-page]').click(function() {
            var newPage = parseInt($(this).data('page'));
            if (!isNaN(newPage) && newPage !== currentPage) {
                currentPage = newPage;
                displayPage(currentPage);
                $('html, body').animate({ scrollTop: $('.modern-table-container').offset().top - 20 }, 300);
            }
        });
    }
    
    // Initialiser l'affichage
    displayPage(1);
    
    // Barre de recherche
    $('#btn-search').click(function() {
        var searchTerm = $('#search-dispo').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var reference = $row.find('td:eq(0)').text().toLowerCase();
                var designation = $row.find('td:eq(1)').text().toLowerCase();
                
                if (reference.indexOf(searchTerm) !== -1 || designation.indexOf(searchTerm) !== -1) {
                    visibleRows.push($row);
                    $row.show();
                } else {
                    $row.hide();
                }
            }
        });
        
        totalRows = visibleRows.length;
        currentPage = 1;
        
        if (totalRows === 0) {
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun article ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 article)');
        } else {
            $('#table-body').empty();
            for (var i = 0; i < visibleRows.length; i++) {
                $('#table-body').append(visibleRows[i]);
            }
            $rows = $('#table-body tr');
            displayPage(1);
        }
        
        $('#btn-clear-search').show();
    });
    
    $('#btn-clear-search').click(function() {
        location.reload();
    });
    
    $('#search-dispo').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>

<?php
// Réinitialisation du filtre si paramètre reset présent
if(isset($_GET['reset']) && $_GET['reset'] == 1){
    unset($_SESSION['famille']);
    header('Location: '.App::url('home.tauxDisponibiliteReseau'));
    exit();
}
?>