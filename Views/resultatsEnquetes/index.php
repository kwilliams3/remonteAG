<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalResultats = !empty($resultatsEnquetes) ? count($resultatsEnquetes) : 0;
$moyenneInterroges = 0;
$moyenneSatisfaction = 0;

if (!empty($resultatsEnquetes)) {
    $totalInterroges = 0;
    $totalSatisfaction = 0;
    foreach ($resultatsEnquetes as $resultat) {
        $totalInterroges += isset($resultat['pourcentageInterroges']) ? (float)$resultat['pourcentageInterroges'] : 0;
        $totalSatisfaction += isset($resultat['pourcentageSatisfaction']) ? (float)$resultat['pourcentageSatisfaction'] : 0;
    }
    $moyenneInterroges = round($totalInterroges / $totalResultats, 2);
    $moyenneSatisfaction = round($totalSatisfaction / $totalResultats, 2);
}

// Niveaux de satisfaction
$satisfactionHaute = 0;
$satisfactionMoyenne = 0;
$satisfactionBasse = 0;

if (!empty($resultatsEnquetes)) {
    foreach ($resultatsEnquetes as $resultat) {
        $sat = isset($resultat['pourcentageSatisfaction']) ? (float)$resultat['pourcentageSatisfaction'] : 0;
        if ($sat >= 75) $satisfactionHaute++;
        elseif ($sat >= 50) $satisfactionMoyenne++;
        else $satisfactionBasse++;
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

.resultats-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }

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

/* Badges de pourcentage */
.percent-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.percent-high { background:var(--success-light); color:#13863c; }
.percent-medium { background:var(--warning-light); color:#b36b00; }
.percent-low { background:var(--danger-light); color:#c0392b; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.download:hover { background:var(--info); border-color:var(--info); }
.action-btn.view:hover { background:var(--success); border-color:var(--success); }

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
    #dynamic-table { min-width:700px; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="resultats-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Enquêtes Clients
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Résultats
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-pie-chart"></i> RÉSULTATS DES ENQUÊTES</h1>
        <p class="banner-subtitle">
            Analyse des résultats d'enquêtes • Taux de satisfaction et participation
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-file-text-o" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalResultats; ?></div>
                    <div class="stat-label">Total résultats</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-users" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo $moyenneInterroges; ?>%</div>
                    <div class="stat-label">Moyenne interrogés</div>
                </div>
            </div>
            <div class="stat-item stat-success">
                <i class="fa fa-smile-o" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $moyenneSatisfaction; ?>%</div>
                    <div class="stat-label">Moyenne satisfaction</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item stat-success">
                <i class="fa fa-thumbs-up" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $satisfactionHaute; ?></div>
                    <div class="stat-label">Satisfaction ≥75%</div>
                </div>
            </div>
            <div class="stat-item stat-warning">
                <i class="fa fa-meh-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $satisfactionMoyenne; ?></div>
                    <div class="stat-label">Satisfaction 50-74%</div>
                </div>
            </div>
            <div class="stat-item stat-danger">
                <i class="fa fa-frown-o" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $satisfactionBasse; ?></div>
                    <div class="stat-label">Satisfaction &lt;50%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('enquetesClients.index') ?>" class="modern-action-btn">
                <i class="fa fa-arrow-left btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Retour</span>
                <span class="btn-subtext">Enquêtes clients</span>
            </a>
        </div>
    </div>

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
                        <input type="text" id="search-resultat" class="search-input" 
                               placeholder="Rechercher par enquête..."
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

    <!-- Table des résultats -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des résultats d'enquêtes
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
                        <th>Date entrée</th>
                        <th>Enquête</th>
                        <th class="center">% Interrogés</th>
                        <th class="center">% Satisfaction</th>
                        <th>Observations</th>
                        <th>Document</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($resultatsEnquetes)): ?>
                        <?php foreach ($resultatsEnquetes as $resultat): 
                            $pourcentageInterroges = isset($resultat['pourcentageInterroges']) ? (float)$resultat['pourcentageInterroges'] : 0;
                            $pourcentageSatisfaction = isset($resultat['pourcentageSatisfaction']) ? (float)$resultat['pourcentageSatisfaction'] : 0;
                            
                            $interrogesClass = 'percent-medium';
                            if ($pourcentageInterroges >= 75) $interrogesClass = 'percent-high';
                            elseif ($pourcentageInterroges < 50) $interrogesClass = 'percent-low';
                            
                            $satisfactionClass = 'percent-medium';
                            if ($pourcentageSatisfaction >= 75) $satisfactionClass = 'percent-high';
                            elseif ($pourcentageSatisfaction < 50) $satisfactionClass = 'percent-low';
                            
                            $dateEntree = '';
                            if (!empty($resultat['dateEntree'])) {
                                if (is_object($resultat['dateEntree'])) {
                                    $dateEntree = $resultat['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($resultat['dateEntree']));
                                }
                            }
                            
                            $pieceUrl = "http://192.168.0.13:8088/IncidentsAG2 - Test/ResultatsEnq/".$resultat['documents'];
                            $nomDocument = !empty($resultat['documents']) ? $resultat['documents'] : 'Aucun document';
                        ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($resultat['designation']); ?></strong></td>
                                <td class="center">
                                    <span class="percent-badge <?php echo $interrogesClass; ?>">
                                        <?php echo number_format($pourcentageInterroges, 2, ',', ' '); ?>%
                                    </span>
                                </td>
                                <td class="center">
                                    <span class="percent-badge <?php echo $satisfactionClass; ?>">
                                        <?php echo number_format($pourcentageSatisfaction, 2, ',', ' '); ?>%
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($resultat['observations'], 0, 60)) . (strlen($resultat['observations']) > 60 ? '...' : ''); ?></td>
                                <td class="center">
                                    <?php if (!empty($resultat['documents'])): ?>
                                        <a href="<?php echo $pieceUrl; ?>" download="<?php echo htmlspecialchars($resultat['documents']); ?>" target="_blank" class="btn-link" title="Télécharger">
                                            <i class="fa fa-file-pdf-o"></i> <?php echo htmlspecialchars(substr($resultat['documents'], 0, 20)); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Aucun document</span>
                                    <?php endif; ?>
                                </td>
                                <td class="center">
                                    <div class="action-group">
                                        <?php if (!empty($resultat['documents'])): ?>
                                            <a href="<?php echo $pieceUrl; ?>" download="<?php echo htmlspecialchars($resultat['documents']); ?>" target="_blank" class="action-btn download" title="Télécharger le document">
                                                <i class="fa fa-download"></i>
                                            </a>
                                            <a href="<?php echo $pieceUrl; ?>" target="_blank" class="action-btn view" title="Voir le document">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-pie-chart"></i>
                                    <h4>Aucun résultat</h4>
                                    <p>Aucun résultat d'enquête n'a été trouvé</p>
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
        
        $('#result-count').html(' (' + visibleCount + ' résultat' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-resultat').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var designation = $row.find('td:eq(1)').text().toLowerCase();
                var observations = $row.find('td:eq(4)').text().toLowerCase();
                
                if (designation.indexOf(searchTerm) !== -1 || observations.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun résultat ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 résultat)');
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
    
    $('#search-resultat').keypress(function(e) {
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