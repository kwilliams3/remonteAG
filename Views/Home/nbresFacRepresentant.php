<?php
use Core\Model\App;
use Core\Model\Session;

// Forcer l'encodage UTF-8
header('Content-Type: text/html; charset=utf-8');

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];
$representant = '';

if(isset($_SESSION['representant'])){
    $representant = $_SESSION['representant'];
}

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Si formulaire soumis, stocker en session
if(isset($_POST['representant'])){
    $_SESSION['representant'] = $_POST['representant'];
    $representant = $_POST['representant'];
}

// Statistiques générales
$totalLignes = !empty($nbresFacAg) ? count($nbresFacAg) : 0;
$totalFactures = 0;
$facturesParMois = array();
$facturesParAnnee = array();
$facturesParVendeur = array();

if (!empty($nbresFacAg)) {
    foreach ($nbresFacAg as $facture) {
        $totalFactures += isset($facture['NBRFAC']) ? (int)$facture['NBRFAC'] : 0;
        
        $mois = isset($facture['MOIS']) ? $facture['MOIS'] : 'Non défini';
        if (!isset($facturesParMois[$mois])) {
            $facturesParMois[$mois] = 0;
        }
        $facturesParMois[$mois] += isset($facture['NBRFAC']) ? (int)$facture['NBRFAC'] : 0;
        
        $annee = isset($facture['ANNEE']) ? $facture['ANNEE'] : 'Non défini';
        if (!isset($facturesParAnnee[$annee])) {
            $facturesParAnnee[$annee] = 0;
        }
        $facturesParAnnee[$annee] += isset($facture['NBRFAC']) ? (int)$facture['NBRFAC'] : 0;
        
        $vendeur = isset($facture['VENDEUR']) ? $facture['VENDEUR'] : 'Non défini';
        // Nettoyer les caractères
        if (!mb_check_encoding($vendeur, 'UTF-8')) {
            $vendeur = utf8_encode($vendeur);
        }
        if (!isset($facturesParVendeur[$vendeur])) {
            $facturesParVendeur[$vendeur] = 0;
        }
        $facturesParVendeur[$vendeur] += isset($facture['NBRFAC']) ? (int)$facture['NBRFAC'] : 0;
    }
}

// Trier les vendeurs par nombre de factures
arsort($facturesParVendeur);
$topVendeurs = array_slice($facturesParVendeur, 0, 4, true);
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

.factures-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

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

/* Badges */
.facture-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600; background:var(--info-light); color:var(--info); }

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
    #dynamic-table { min-width:600px; }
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

<div class="factures-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Factures
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Nombre de factures par représentant
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-users"></i> NOMBRE DE FACTURES PAR REPRÉSENTANT</h1>
        <p class="banner-subtitle">
            Analyse du nombre de factures émises par représentant, mois et année
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-user" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalLignes; ?></div>
                    <div class="stat-label">Total lignes</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-file-text-o" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalFactures, 0, ',', ' '); ?></div>
                    <div class="stat-label">Total factures</div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($facturesParMois)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $moisNames = [
                1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
            ];
            $i = 0;
            foreach ($facturesParMois as $mois => $count): 
                if ($i++ >= 4) break;
                $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12'];
                $color = $colors[($i-1) % 4];
                $moisNom = isset($moisNames[(int)$mois]) ? $moisNames[(int)$mois] : $mois;
            ?>
            <div class="stat-item">
                <i class="fa fa-calendar" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($count, 0, ',', ' '); ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars($moisNom, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($topVendeurs)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $i = 0;
            foreach ($topVendeurs as $vendeur => $count): 
                if ($i++ >= 4) break;
                $colors = ['#9b59b6', '#1abc9c', '#e67e22', '#2c3e50'];
                $color = $colors[($i-1) % 4];
                // Nettoyer le nom du vendeur
                $vendeurClean = $vendeur;
                if (!mb_check_encoding($vendeurClean, 'UTF-8')) {
                    $vendeurClean = utf8_encode($vendeurClean);
                }
            ?>
            <div class="stat-item">
                <i class="fa fa-trophy" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($count, 0, ',', ' '); ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars(mb_substr($vendeurClean, 0, 20, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Formulaire de filtre par représentant -->
    <form action="<?= App::url('home.nbresFacRepresentant') ?>" method="POST" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-user"></i> Filtrer par représentant</label>
            <select name="representant" class="filter-select" id="representant">
                <option value="">Tous les représentants</option>
                <?php if (!empty($representants)): ?>
                    <?php foreach ($representants as $rep): 
                        $vendeurClean = $rep['VENDEUR'];
                        if (!mb_check_encoding($vendeurClean, 'UTF-8')) {
                            $vendeurClean = utf8_encode($vendeurClean);
                        }
                    ?>
                        <option value="<?php echo htmlspecialchars($rep['VENDEUR'], ENT_QUOTES, 'UTF-8'); ?>" 
                            <?php echo ($representant == $rep['VENDEUR']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($vendeurClean, ENT_QUOTES, 'UTF-8'); ?>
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
        <?php if($representant != ''): ?>
        <div class="filter-group">
            <a href="<?= App::url('home.nbresFacRepresentant?reset=1') ?>" class="filter-reset">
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
                        <input type="text" id="search-factures" class="search-input" 
                               placeholder="Rechercher par représentant, mois, année..."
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

    <!-- Table des factures -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Détail des factures par représentant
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
                        <th>Représentant</th>
                        <th class="center">Nombre de factures</th>
                        <th class="center">Mois</th>
                        <th class="center">Année</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($nbresFacAg)): ?>
                        <?php foreach ($nbresFacAg as $facture): 
                            $moisNames = [
                                1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                                5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                                9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
                            ];
                            $moisNom = isset($moisNames[(int)$facture['MOIS']]) ? $moisNames[(int)$facture['MOIS']] : $facture['MOIS'];
                            
                            // Nettoyer le nom du vendeur
                            $vendeurClean = isset($facture['VENDEUR']) ? $facture['VENDEUR'] : '';
                            if (!mb_check_encoding($vendeurClean, 'UTF-8')) {
                                $vendeurClean = utf8_encode($vendeurClean);
                            }
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($vendeurClean, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td class="center">
                                    <span class="facture-badge">
                                        <?php echo number_format($facture['NBRFAC'], 0, ',', ' '); ?>
                                    </span>
                                </td>
                                <td class="center"><?php echo htmlspecialchars($moisNom, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="center"><?php echo htmlspecialchars($facture['ANNEE'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-file-text-o"></i>
                                    <h4>Aucune donnée</h4>
                                    <p>Aucune facture n'a été trouvée pour ce représentant</p>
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
        
        $('#result-count').html(' (' + visibleCount + ' ligne' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-factures').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var vendeur = $row.find('td:eq(0)').text().toLowerCase();
                var mois = $row.find('td:eq(2)').text().toLowerCase();
                var annee = $row.find('td:eq(3)').text().toLowerCase();
                
                if (vendeur.indexOf(searchTerm) !== -1 || 
                    mois.indexOf(searchTerm) !== -1 || 
                    annee.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('</td><td colspan="4" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune donnée ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 ligne)');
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
    
    $('#search-factures').keypress(function(e) {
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
    unset($_SESSION['representant']);
    header('Location: '.App::url('home.nbresFacRepresentant'));
    exit();
}
?>