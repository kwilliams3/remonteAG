<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];
$dateDebut = '';
$dateFin = '';
$represent = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin']) && isset($_SESSION['represent'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
    $represent = $_SESSION['represent'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalVentes = !empty($resultEtats) ? count($resultEtats) : 0;
$totalQuantite = 0;
$totalMontant = 0;
$totalGeneral = 0;

if (!empty($resultEtats)) {
    foreach ($resultEtats as $vente) {
        $totalQuantite += isset($vente['QUANTITE']) ? (int)$vente['QUANTITE'] : 0;
        $montant = isset($vente['MONTANT']) ? (float)$vente['MONTANT'] : 0;
        $quantite = isset($vente['QUANTITE']) ? (int)$vente['QUANTITE'] : 0;
        $totalMontant += $montant;
        $totalGeneral += $montant * $quantite;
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

.stats-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

/* Formulaire de filtre */
.filter-form { display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end; background:var(--gray-light); padding:15px 20px; border-radius:var(--radius); margin-bottom:20px; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:var(--dark); }
.filter-input { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; }
.filter-input:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.filter-select { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; min-width:180px; }
.filter-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.filter-submit { background:linear-gradient(135deg, #4361ee, #3a56d4); color:white; border:none; padding:8px 25px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; }
.filter-submit:hover { transform:translateY(-2px); box-shadow:var(--shadow); }
.filter-reset { background:var(--gray); color:white; border:none; padding:8px 25px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:5px; }
.filter-reset:hover { transform:translateY(-2px); box-shadow:var(--shadow); color:white; text-decoration:none; background:var(--gray); }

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

/* Badges */
.vendeur-badge { display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; background:var(--info-light); color:var(--info); }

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
    .filter-form { flex-direction:column; align-items:stretch; }
    .filter-input, .filter-select, .filter-submit, .filter-reset { width:100%; }
    .table-header-modern { flex-direction:column; align-items:flex-start; } 
    .search-wrapper { width:100%; }
    .stats-grid { justify-content:center; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
    .table-responsive { overflow-x:auto; }
    #dynamic-table { min-width:900px; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="stats-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                État des statistiques
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-bar-chart"></i> ÉTAT DES STATISTIQUES</h1>
        <p class="banner-subtitle">
            Statistiques des ventes par représentant • Analyse des performances
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-shopping-cart" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalVentes, 0, ',', ' '); ?></div>
                    <div class="stat-label">Transactions</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-cubes" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalQuantite, 0, ',', ' '); ?></div>
                    <div class="stat-label">Quantité totale</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-money" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalMontant, 0, ',', ' '); ?> F</div>
                    <div class="stat-label">Montant HT</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-line-chart" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalGeneral, 0, ',', ' '); ?> F</div>
                    <div class="stat-label">Montant total TTC</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de filtre -->
    <form action="<?= App::url('home.etatsStats') ?>" method="POST" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date début</label>
            <input type="date" class="filter-input" id="dateDebutStat" name="dateDebutStat" value="<?php echo htmlspecialchars($dateDebut); ?>" required>
        </div>
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date fin</label>
            <input type="date" class="filter-input" id="dateFinStat" name="dateFinStat" value="<?php echo htmlspecialchars($dateFin); ?>" required>
        </div>
        <div class="filter-group">
            <label><i class="fa fa-user"></i> Représentant</label>
            <select class="filter-select" id="represent" name="represent" required>
                <?php if (!empty($representants)): ?>
                    <?php foreach ($representants as $rep): ?>
                        <option value="<?php echo htmlspecialchars($rep['VENDEUR']); ?>" <?php echo ($represent == $rep['VENDEUR']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($rep['VENDEUR']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="filter-group">
            <button type="submit" class="filter-submit">
                <i class="fa fa-search"></i> Rechercher
            </button>
        </div>
        <?php if(!empty($dateDebut) && !empty($dateFin) && !empty($represent)): ?>
        <div class="filter-group">
            <a href="<?= App::url('home.etatsStats') ?>" class="filter-reset">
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
                    <i class="fa fa-search"></i> Rechercher une vente
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-stats" class="search-input" 
                               placeholder="Rechercher par code, désignation, client..."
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

    <!-- Table des statistiques -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Détail des ventes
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
                        <th>Date facture</th>
                        <th>Code / Réf / Désignation</th>
                        <th>Vendeur / Site</th>
                        <th class="center">Quantité</th>
                        <th class="center">Montant HT</th>
                        <th class="center">Montant total</th>
                        <th>Client</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($resultEtats)): ?>
                        <?php foreach ($resultEtats as $vente): 
                            $dateFacture = '';
                            if (!empty($vente['DATE_FACTURE'])) {
                                if (is_object($vente['DATE_FACTURE'])) {
                                    $dateFacture = $vente['DATE_FACTURE']->format('d-m-Y');
                                } else {
                                    $dateFacture = date('d-m-Y', strtotime($vente['DATE_FACTURE']));
                                }
                            }
                            $montantTotal = (isset($vente['MONTANT']) ? (float)$vente['MONTANT'] : 0) * (isset($vente['QUANTITE']) ? (int)$vente['QUANTITE'] : 0);
                        ?>
                            <tr>
                                <td class="center"><?php echo $dateFacture; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($vente['CODE SAGE_100']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($vente['REFERENCE']); ?></small><br>
                                    <small><?php echo htmlspecialchars(substr($vente['DESIGNATION'], 0, 40)) . (strlen($vente['DESIGNATION']) > 40 ? '...' : ''); ?></small>
                                </td>
                                <td>
                                    <span class="vendeur-badge"><?php echo htmlspecialchars($vente['VENDEUR']); ?></span>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($vente['SITE_CDE']); ?></small>
                                </td>
                                <td class="center"><?php echo number_format($vente['QUANTITE'], 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($vente['MONTANT'], 0, ',', ' '); ?> F</td>
                                <td class="center"><strong><?php echo number_format($montantTotal, 0, ',', ' '); ?> F</strong></td>
                                <td class="center"><?php echo htmlspecialchars($vente['CLIENT']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-bar-chart"></i>
                                    <h4>Aucune donnée</h4>
                                    <p>Aucune vente trouvée pour la période sélectionnée</p>
                                    <p class="text-muted">Veuillez sélectionner une période et un représentant</p>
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
    var $rows = $('#table-body tr:not(.empty-row)');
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
        
        $('#result-count').html(' (' + visibleCount + ' vente' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-stats').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var code = $row.find('td:eq(1)').text().toLowerCase();
                var client = $row.find('td:eq(6)').text().toLowerCase();
                var vendeur = $row.find('td:eq(2)').text().toLowerCase();
                
                if (code.indexOf(searchTerm) !== -1 || 
                    client.indexOf(searchTerm) !== -1 || 
                    vendeur.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune vente ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 vente)');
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
    
    $('#search-stats').keypress(function(e) {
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