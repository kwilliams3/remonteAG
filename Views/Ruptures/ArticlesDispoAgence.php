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
$totalArticles = !empty($ArticlesDispoAgence) ? count($ArticlesDispoAgence) : 0;
$totalObjectifMensuel = 0;
$totalObjectifStock = 0;
$totalStock = 0;
$articlesStockFaible = 0;

if (!empty($ArticlesDispoAgence)) {
    foreach ($ArticlesDispoAgence as $article) {
        $objMensuel = isset($article['Objectif_Mensuel']) ? (int)$article['Objectif_Mensuel'] : 0;
        $objStock = isset($article['objectif_stock']) ? (int)$article['objectif_stock'] : 0;
        $stock = isset($article['STOCK_date']) ? (int)$article['STOCK_date'] : 0;
        
        $totalObjectifMensuel += $objMensuel;
        $totalObjectifStock += $objStock;
        $totalStock += $stock;
        
        if ($stock < $objStock * 0.3) $articlesStockFaible++;
    }
}

$selectedAgence = isset($varAgence) ? $varAgence : '';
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

.stock-alert { background:var(--warning-light); border-left:4px solid var(--warning); }
.stock-alert .stat-value { color:var(--warning); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }

.modern-table-container { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); margin-bottom:30px; border:1px solid var(--gray-border); }
.table-header-modern { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--gray-border); flex-wrap:wrap; gap:15px; }
.table-title { font-size:16px; font-weight:600; color:var(--dark); display:flex; align-items:center; gap:10px; }

/* Filtre agence moderne */
.filter-card { background:var(--gray-light); border-radius:var(--radius); padding:20px; margin-bottom:25px; border:1px solid var(--gray-border); }
.filter-title { font-size:14px; font-weight:600; color:var(--dark); margin-bottom:15px; display:flex; align-items:center; gap:8px; }
.filter-form { display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end; }
.filter-group { flex:2; min-width:250px; }
.filter-group label { display:block; font-size:12px; font-weight:600; color:var(--gray); margin-bottom:5px; }
.modern-select { width:100%; padding:12px 15px; border:1px solid var(--gray-border); border-radius:var(--radius); font-size:14px; background:white; transition:all 0.3s ease; }
.modern-select:focus { border-color:var(--primary); outline:none; box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.btn-filter { background:linear-gradient(135deg, var(--success), #27ae60); color:white; border:none; padding:12px 30px; border-radius:var(--radius); font-weight:600; cursor:pointer; transition:all 0.3s ease; display:flex; align-items:center; gap:8px; }
.btn-filter:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); }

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

/* Lignes colorées selon taux disponibilité */
.row-critical { background:var(--danger-light); border-left:4px solid var(--danger); }
.row-warning { background:var(--warning-light); border-left:4px solid var(--warning); }
.row-success { background:var(--success-light); border-left:4px solid var(--success); }

/* Badges */
.taux-badge { display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; }
.taux-badge.critical { background:var(--danger-light); color:#c0392b; }
.taux-badge.warning { background:var(--warning-light); color:#b36b00; }
.taux-badge.success { background:var(--success-light); color:#13863c; }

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
    .filter-form { flex-direction:column; }
    .btn-filter { width:100%; justify-content:center; }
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
                Articles disponibles en agences
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-building"></i> ARTICLES DISPONIBLES EN AGENCES</h1>
        <p class="banner-subtitle">
            Suivi des stocks par agence • Objectifs et taux de disponibilité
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
                <i class="fa fa-bullseye" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalObjectifMensuel, 0, ',', ' '); ?></div>
                    <div class="stat-label">Objectif mensuel</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-flag-checkered" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalObjectifStock, 0, ',', ' '); ?></div>
                    <div class="stat-label">Objectif stock</div>
                </div>
            </div>
            <div class="stat-item stock-alert">
                <i class="fa fa-database" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalStock, 0, ',', ' '); ?></div>
                    <div class="stat-label">Stock total</div>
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
            <a href="<?= App::url('ruptures.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
            </a>
        </div>
    </div>

    <!-- Filtre par agence -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fa fa-filter" style="color:var(--primary);"></i>
            Filtrer par agence
        </div>
        <form action="<?= App::url('ruptures.ArticlesDispoAgence') ?>" method="POST" class="filter-form">
            <div class="filter-group">
                <label><i class="fa fa-building"></i> Sélectionner une agence</label>
                <select class="modern-select" id="varAgence" name="varAgence" required>
                    <option value="">-- Toutes les agences --</option>
                    <?php if (!empty($agences)): ?>
                        <?php foreach ($agences as $agence): ?>
                            <option value="<?= htmlspecialchars($agence['INTITULE']); ?>" <?= ($selectedAgence == $agence['INTITULE']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($agence['INTITULE']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn-filter">
                    <i class="fa fa-search"></i> Rechercher
                </button>
            </div>
        </form>
    </div>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label" style="display:block; margin-bottom:5px; font-weight:600; font-size:13px;">
                    <i class="fa fa-search"></i> Recherche dans les résultats
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-dispo" class="search-input" 
                               placeholder="Rechercher par code article, désignation..."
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

    <!-- Table des articles disponibles -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des articles disponibles en agence
                <?php if ($selectedAgence): ?>
                    <span class="badge" style="background:var(--primary); color:white; font-size:12px;"><?= htmlspecialchars($selectedAgence); ?></span>
                <?php endif; ?>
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
                        <th>Agence</th>
                        <th class="center">Objectif mensuel</th>
                        <th class="center">Objectif stock</th>
                        <th class="center">Taux disponibilité</th>
                        <th class="center">Stock à date</th>
                        <th class="center">Statut</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($ArticlesDispoAgence)): ?>
                        <?php foreach ($ArticlesDispoAgence as $article): ?>
                            <?php 
                                $taux = isset($article['Taux disponibilite']) ? floatval($article['Taux disponibilite']) : 0;
                                $stock = isset($article['STOCK_date']) ? (int)$article['STOCK_date'] : 0;
                                $objectifStock = isset($article['objectif_stock']) ? (int)$article['objectif_stock'] : 1;
                                
                                $rowClass = '';
                                $tauxClass = '';
                                $statut = '';
                                
                                if ($taux <= 30) {
                                    $rowClass = 'row-critical';
                                    $tauxClass = 'critical';
                                    $statut = 'Stock critique';
                                } elseif ($taux <= 70) {
                                    $rowClass = 'row-warning';
                                    $tauxClass = 'warning';
                                    $statut = 'Stock moyen';
                                } else {
                                    $rowClass = 'row-success';
                                    $tauxClass = 'success';
                                    $statut = 'Stock OK';
                                }
                            ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><strong><?php echo htmlspecialchars($article['REFERENCE']); ?></strong></td>
                                <td><?php echo htmlspecialchars($article['DESIGNATION']); ?><br><small class="text-muted"><?php echo htmlspecialchars($article['Famille_Fiche_PDG']); ?></small></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($article['INTITULE']); ?></span></td>
                                <td class="center"><?php echo number_format($article['Objectif_Mensuel'], 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($article['objectif_stock'], 0, ',', ' '); ?></td>
                                <td class="center"><span class="taux-badge <?php echo $tauxClass; ?>"><?php echo $taux; ?>%</span></td>
                                <td class="center"><strong><?php echo number_format($stock, 0, ',', ' '); ?></strong></td>
                                <td class="center"><span class="stock-badge <?php echo $tauxClass; ?>"><?php echo $statut; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-building"></i>
                                    <h4>Aucun article trouvé</h4>
                                    <p><?= $selectedAgence ? 'Aucun article disponible pour l\'agence "' . htmlspecialchars($selectedAgence) . '"' : 'Sélectionnez une agence pour afficher les résultats'; ?></p>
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

<!-- MODAL DÉTAILS -->
<div id="modal-DetailsRupture" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'article</h5>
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
    if (totalRows > 0) {
        displayPage(1);
    }
    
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
        
        var newTotal = visibleRows.length;
        currentPage = 1;
        
        if (newTotal === 0) {
            $('#table-body').html('<tr><td colspan="8" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun article ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 article)');
        } else {
            $('#table-body').empty();
            for (var i = 0; i < visibleRows.length; i++) {
                $('#table-body').append(visibleRows[i]);
            }
            $rows = $('#table-body tr');
            totalRows = newTotal;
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