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

// Statistiques générales
$totalArticles = !empty($rupturesMags) ? count($rupturesMags) : 0;
$totalStock = 0;
$totalProduction = 0;
$articlesRupture = 0;
$derniereReceptionTotal = 0;

if (!empty($rupturesMags)) {
    foreach ($rupturesMags as $article) {
        $stock = isset($article['STOCK_Total_DATE']) ? (int)$article['STOCK_Total_DATE'] : 0;
        $totalStock += $stock;
        if ($stock == 0) $articlesRupture++;
        
        $production = isset($article['QTE EN PRODUCTION']) ? (int)$article['QTE EN PRODUCTION'] : 0;
        $totalProduction += $production;
        
        $derniereReception = isset($article['DERNIERE RECEPTION']) ? (int)$article['DERNIERE RECEPTION'] : 0;
        $derniereReceptionTotal += $derniereReception;
    }
}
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
.modal-dialog:not(.modal-dialog-centered) { margin-top: 80px !important; }
.modal-content { border-radius:12px; box-shadow:0 10px 50px rgba(0,0,0,0.3); }

.ruptures-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.stock-alert { background:var(--danger-light); border-left:4px solid var(--danger); }
.stock-alert .stat-value { color:var(--danger); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }

.modern-table-container { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); margin-bottom:30px; border:1px solid var(--gray-border); }
.table-header-modern { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--gray-border); flex-wrap:wrap; gap:15px; }
.table-title { font-size:16px; font-weight:600; color:var(--dark); display:flex; align-items:center; gap:10px; }

/* Barre de recherche moderne */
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

/* Lignes de stock critique */
.row-stock-critical { background:var(--danger-light); border-left:4px solid var(--danger); }
.row-stock-warning { background:var(--warning-light); border-left:4px solid var(--warning); }

/* Badges */
.stock-badge { display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; }
.stock-badge.critical { background:var(--danger-light); color:#c0392b; }
.stock-badge.warning { background:var(--warning-light); color:#b36b00; }
.stock-badge.normal { background:var(--success-light); color:#13863c; }

.btn-modern { padding:10px 24px; border-radius:8px; font-weight:600; font-size:14px; border:none; cursor:pointer; transition:all 0.3s ease; display:inline-flex; align-items:center; gap:8px; }
.btn-modern-primary { background:linear-gradient(135deg,#4361ee,#3a56d4); color:white; }
.btn-modern-primary:hover { background:linear-gradient(135deg,#3a56d4,#2c3e50); color:white; }
.btn-modern-secondary { background:#f8f9fa; color:#6c757d; border:1px solid #dee2e6; }
.btn-modern-secondary:hover { background:#e9ecef; }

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
    .actions-grid { grid-template-columns:repeat(2,1fr); } 
    .table-header-modern { flex-direction:column; align-items:flex-start; } 
    .search-wrapper { width:100%; }
    .stats-grid { justify-content:center; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
    .table-responsive { overflow-x:auto; }
    #dynamic-table { min-width:800px; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="ruptures-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Ruptures
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Ruptures M120
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-building"></i> ARTICLES EN RUPTURE - MAGASINS CENTRAUX (M120)</h1>
        <p class="banner-subtitle">
            Suivi des stocks au magasin central M120 • Analyse des ruptures et réapprovisionnement
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-cubes" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-articles"><?php echo $totalArticles; ?></div>
                    <div class="stat-label">Total articles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-database" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalStock, 0, ',', ' '); ?></div>
                    <div class="stat-label">Stock total</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-gears" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalProduction, 0, ',', ' '); ?></div>
                    <div class="stat-label">En production</div>
                </div>
            </div>
            <div class="stat-item stock-alert">
                <i class="fa fa-exclamation-triangle" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesRupture; ?></div>
                    <div class="stat-label">En rupture (stock=0)</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('ruptures.index') ?>" class="modern-action-btn">
                <i class="fa fa-bolt btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Ruptures en cours</span>
                <span class="btn-subtext">Retour à la liste principale</span>
            </a>
            <a href="<?= App::url('ruptures.RupturesM100') ?>" class="modern-action-btn">
                <i class="fa fa-archive btn-icon"></i>
                <span class="btn-text">Ruptures M100</span>
            </a>
            <a href="<?= App::url('ruptures.RupturesPK5') ?>" class="modern-action-btn">
                <i class="fa fa-archive btn-icon"></i>
                <span class="btn-text">Ruptures PK5</span>
            </a>
            <a href="<?= App::url('ruptures.RupturesM20') ?>" class="modern-action-btn">
                <i class="fa fa-archive btn-icon"></i>
                <span class="btn-text">Ruptures M20</span>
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
            <a href="<?= App::url('ruptures.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
            </a>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label" style="display:block; margin-bottom:5px; font-weight:600; font-size:13px;">
                    <i class="fa fa-search"></i> Recherche
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-m120" class="search-input" 
                               placeholder="Rechercher par code article, désignation, magasin..."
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

    <!-- Table des ruptures M120 -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des articles en rupture au magasin M120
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
                        <th>Code article</th>
                        <th>Désignation / Famille</th>
                        <th>Magasin</th>
                        <th class="center">Stock à date</th>
                        <th class="center">Qté en production</th>
                        <th class="center">Dernière réception</th>
                        <th>Date dernière réception</th>
                        <th class="center">Statut</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($rupturesMags)): ?>
                        <?php foreach ($rupturesMags as $article): ?>
                            <?php 
                                $stock = isset($article['STOCK_Total_DATE']) ? (int)$article['STOCK_Total_DATE'] : 0;
                                $production = isset($article['QTE EN PRODUCTION']) ? (int)$article['QTE EN PRODUCTION'] : 0;
                                $derniereReception = isset($article['DERNIERE RECEPTION']) ? (int)$article['DERNIERE RECEPTION'] : 0;
                                
                                $stockClass = '';
                                $rowClass = '';
                                $stockStatus = '';
                                
                                if ($stock == 0) {
                                    $stockClass = 'critical';
                                    $rowClass = 'row-stock-critical';
                                    $stockStatus = 'RUPTURE';
                                } elseif ($stock < 10) {
                                    $stockClass = 'warning';
                                    $rowClass = 'row-stock-warning';
                                    $stockStatus = 'Stock faible';
                                } else {
                                    $stockClass = 'normal';
                                    $stockStatus = 'Stock OK';
                                }
                                
                                // Gestion de la date - corrigée pour éviter l'erreur strtotime
                                $dateReception = 'Aucune date';
                                if (!empty($article['dateDernierRecept'])) {
                                    if (is_object($article['dateDernierRecept'])) {
                                        $dateReception = $article['dateDernierRecept']->format('d-m-Y');
                                    } elseif (is_string($article['dateDernierRecept'])) {
                                        $dateStr = trim($article['dateDernierRecept']);
                                        if ($dateStr != '' && $dateStr != '0000-00-00') {
                                            $timestamp = strtotime($dateStr);
                                            if ($timestamp !== false && $timestamp > 0) {
                                                $dateReception = date('d-m-Y', $timestamp);
                                            }
                                        }
                                    }
                                }
                            ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><strong><?php echo htmlspecialchars($article['REFERENCE']); ?></strong></td>
                                <td><?php echo htmlspecialchars($article['DESIGNATION']); ?><br><small class="text-muted"><?php echo htmlspecialchars($article['FAMILLE']); ?></small></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($article['Magasin']); ?></span></td>
                                <td class="center"><strong><?php echo $stock; ?></strong></td>
                                <td class="center"><?php echo $production; ?></td>
                                <td class="center"><?php echo $derniereReception; ?></td>
                                <td><?php echo $dateReception; ?></td>
                                <td class="center"><span class="stock-badge <?php echo $stockClass; ?>"><?php echo $stockStatus; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-building"></i>
                                    <h4>Aucun article trouvé</h4>
                                    <p>Aucun article enregistré pour le magasin M120</p>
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
    var totalPages = Math.ceil(totalRows / itemsPerPage);
    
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
        totalPages = Math.ceil(total / itemsPerPage);
        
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
        var searchTerm = $('#search-m120').val().trim().toLowerCase();
        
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
                var magasin = $row.find('td:eq(2)').text().toLowerCase();
                
                if (reference.indexOf(searchTerm) !== -1 || 
                    designation.indexOf(searchTerm) !== -1 || 
                    magasin.indexOf(searchTerm) !== -1) {
                    visibleRows.push($row);
                    $row.show();
                } else {
                    $row.hide();
                }
            }
        });
        
        var newTotal = visibleRows.length;
        currentPage = 1;
        
        if (newTotal === 0) {
            $('#table-body').html('<tr><td colspan="8" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun article ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 article)');
        } else {
            // Réorganiser les lignes
            $('#table-body').empty();
            for (var i = 0; i < visibleRows.length; i++) {
                $('#table-body').append(visibleRows[i]);
            }
            $rows = $('#table-body tr');
            displayPage(1);
        }
        
        $('#btn-clear-search').show();
        
        // Mettre à jour les stats
        var totalStockFiltered = 0;
        var ruptureCountFiltered = 0;
        visibleRows.forEach(function($row) {
            var stockText = $row.find('td:eq(3)').text();
            var stock = parseInt(stockText) || 0;
            totalStockFiltered += stock;
            if (stock == 0) ruptureCountFiltered++;
        });
        $('.stat-item:eq(1) .stat-value').text(totalStockFiltered.toLocaleString('fr-FR'));
        $('.stat-item:eq(3) .stat-value').text(ruptureCountFiltered);
    });
    
    $('#btn-clear-search').click(function() {
        location.reload();
    });
    
    $('#search-m120').keypress(function(e) {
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