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
$totalPlaques = !empty($plaques) ? count($plaques) : 0;

// Compter par famille
$familles = array();
if (!empty($plaques)) {
    foreach ($plaques as $plaque) {
        $famille = isset($plaque['FAMILLE']) ? trim($plaque['FAMILLE']) : 'Non classé';
        if (!isset($familles[$famille])) {
            $familles[$famille] = 0;
        }
        $familles[$famille]++;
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

<!-- CHOSEN SELECT -->
<link rel="stylesheet" href="Public/css/chosen.css">
<script src="Public/js/chosen.jquery.min.js"></script>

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

.plaques-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }

.filter-form { display:flex; flex-wrap:wrap; align-items:flex-end; gap:15px; background:var(--gray-light); padding:15px 20px; border-radius:var(--radius); margin-bottom:20px; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:var(--dark); }
.filter-select { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; min-width:200px; }
.filter-select:focus { border-color:var(--primary); }
.filter-submit { background:linear-gradient(135deg, #4361ee, #3a56d4); color:white; border:none; padding:8px 25px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; }
.filter-submit:hover { transform:translateY(-2px); box-shadow:var(--shadow); }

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

/* Family badge */
.family-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; background:var(--info-light); color:var(--info); }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.success:hover { background:var(--success); border-color:var(--success); }

.modal-header.modern-modal-header { background:linear-gradient(135deg,#0d1b3e,#1a2b5c); padding:20px 25px; border-radius:12px 12px 0 0; }
.modern-modal-header .modal-title { color:white; font-weight:600; font-size:16px; display:flex; align-items:center; gap:12px; }
.modern-modal-header .close { color:white; opacity:0.8; width:32px; height:32px; background:rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; border:none; }
.modern-modal-header .close:hover { opacity:1; background:rgba(255,255,255,0.2); }
.modal-body.modern-modal-body { padding:25px; background:#f8fafc; max-height:70vh; overflow-y:auto; }
.modal-footer.modern-modal-footer { padding:20px 25px; background:white; border-top:1px solid #e9ecef; border-radius:0 0 12px 12px; display:flex; gap:10px; justify-content:flex-end; }

.modern-form-control { width:100%; padding:12px 15px; border:1px solid #dee2e6; border-radius:8px; font-size:14px; transition:all 0.3s ease; margin-bottom:15px; background:white; }
.modern-form-control:focus { border-color:#4361ee; box-shadow:0 0 0 3px rgba(67,97,238,0.1); outline:none; }
.modern-form-label { font-weight:600; font-size:13px; color:var(--dark); margin-bottom:5px; display:block; }
.modern-form-label i { margin-right:5px; color:var(--primary); }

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

/* Chosen select customization */
.chosen-select { width:100% !important; }
.chosen-container { width:100% !important; }
.chosen-container-single .chosen-single { height:45px; line-height:45px; border-radius:8px; border:1px solid var(--gray-border); background:white; box-shadow:none; }

@media (max-width:768px) { 
    .actions-grid { grid-template-columns:repeat(2,1fr); } 
    .table-header-modern { flex-direction:column; align-items:flex-start; } 
    .search-wrapper { width:100%; }
    .stats-grid { justify-content:center; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
    .table-responsive { overflow-x:auto; }
    #dynamic-table { min-width:700px; }
    .filter-form { flex-direction:column; align-items:stretch; }
    .filter-select { width:100%; }
    .filter-submit { width:100%; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="plaques-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Carreaux
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Archives
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-archive"></i> CARREAUX TRAITÉS (ARCHIVES)</h1>
        <p class="banner-subtitle">
            Historique des carreaux et plaques traités
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-cubes" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalPlaques; ?></div>
                    <div class="stat-label">Total carreaux archivés</div>
                </div>
            </div>
            <?php if (!empty($familles)): ?>
                <?php 
                $i = 0;
                foreach ($familles as $famille => $count): 
                    if ($i++ >= 3) break;
                    $colors = ['#3498db', '#2ecc71', '#e74c3c'];
                    $color = $colors[($i-1) % 3];
                ?>
                <div class="stat-item">
                    <i class="fa fa-tag" style="color:<?php echo $color; ?>;"></i>
                    <div>
                        <div class="stat-value"><?php echo $count; ?></div>
                        <div class="stat-label"><?php echo htmlspecialchars(substr($famille, 0, 20)); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('home.archivesPlaques') ?>" class="modern-action-btn" style="background:var(--primary-light); border-color:var(--primary);">
                <i class="fa fa-arrow-left btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Retour</span>
                <span class="btn-subtext">Liste des carreaux</span>
            </a>
        </div>
    </div>

    <!-- Formulaire de filtre par agence -->
    <form action="<?= App::url('ajax.home.searchAgenceArchives') ?>" id="form-searchAgenceArchives" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-building"></i> Sélection de l'agence</label>
            <select class="filter-select selectAg" id="form-field-select-1" name="agence_id">
                <?php if (!empty($agences)): ?>
                    <?php foreach ($agences as $agence): ?>
                        <option value="<?= $agence['id']; ?>"><?= htmlspecialchars($agence['designation']); ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="filter-group">
            <button type="submit" class="filter-submit">
                <i class="fa fa-search"></i> Rechercher
            </button>
        </div>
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
                        <input type="text" id="search-plaque" class="search-input" 
                               placeholder="Rechercher par code, désignation, famille..."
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

    <!-- Table des carreaux archivés -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des carreaux archivés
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
                        <th>Code SAGE X3</th>
                        <th>Désignation</th>
                        <th>Famille</th>
                        <th>Champ 1</th>
                        <th>Champ 2</th>
                        <th>Champ 3</th>
                        <th class="center">Action</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($plaques)): ?>
                        <?php foreach ($plaques as $plaque): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($plaque['CODE_X3']); ?></strong></td>
                                <td class="center"><?php echo htmlspecialchars($plaque['DESIGNATION']); ?></td>
                                <td><span class="family-badge"><?php echo htmlspecialchars($plaque['FAMILLE']); ?></span></td>
                                <td>—</td>
                                <td>—</td>
                                <td>—</td>
                                <td>
                                    <div class="action-group">
                                        <?php
                                        $privileges = 'Administrateur';
                                        if(in_array($user['privilege'] ,explode(',',$privileges))) {
                                        ?>
                                        <a class="action-btn success miseJourPlaques" href="#" data-url="<?= App::url('ajax.home.miseJourPlaquesArchives') ?>" data-article="<?php echo $plaque['CODE_X3']; ?>" title="Ajouter une observation">
                                            <i class="fa fa-file-signature"></i>
                                        </a>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-archive"></i>
                                    <h4>Aucun carreau archivé</h4>
                                    <p>Aucun carreau n'a été trouvé dans les archives</p>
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

<!-- MODAL MISE À JOUR PLAQUES ARCHIVES -->
<div id="modal-UpdatePlagues" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajout information carreaux (Archives)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerAgPl" class="chargerDetailsAgPl">
                    <label class="modern-form-label"><i class="fa fa-building"></i> Sélection de l'agence</label>
                    <select multiple class="modern-form-control chosen-select selectAgence" id="form-field-select-4" data-placeholder="Sélectionner l'agence...">
                        <?php if (!empty($agences)): ?>
                            <?php foreach ($agences as $agence): ?>
                                <option value="<?= $agence['id']; ?>"><?= htmlspecialchars($agence['designation']); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div id="loaderAgPl" class="modern-loader" style="display:none;">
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
    // Initialisation Chosen
    $(".chosen-select").chosen({width: "100%", allow_single_deselect: true});
    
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
        
        $('#result-count').html(' (' + visibleCount + ' carreau' + (visibleCount > 1 ? 'x' : '') + ')');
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
        var searchTerm = $('#search-plaque').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var code = $row.find('td:eq(0)').text().toLowerCase();
                var designation = $row.find('td:eq(1)').text().toLowerCase();
                var famille = $row.find('td:eq(2)').text().toLowerCase();
                
                if (code.indexOf(searchTerm) !== -1 || 
                    designation.indexOf(searchTerm) !== -1 || 
                    famille.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun carreau ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 carreau)');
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
    
    $('#search-plaque').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Mise à jour des plaques (archives)
    $('.miseJourPlaques').click(function(e) {
        e.preventDefault();
        var article = $(this).data('article');
        var url = $(this).data('url');
        
        $('#chargerAgPl').show();
        $('#loaderAgPl').show();
        $('#modal-UpdatePlagues').modal('show');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: {article: article},
            success: function(data) {
                $('#loaderAgPl').hide();
                $('#chargerAgPl').html(data);
                // Réinitialiser Chosen après ajout du contenu
                $(".chosen-select").chosen({width: "100%", allow_single_deselect: true});
            },
            error: function() {
                $('#loaderAgPl').hide();
                $('#chargerAgPl').html('<div class="alert alert-danger">Erreur de chargement</div>');
            }
        });
    });
    
    // Formulaire de recherche par agence (archives)
    $('#form-searchAgenceArchives').submit(function(e) {
        e.preventDefault();
        var agenceId = $('#form-field-select-1').val();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: {agence_id: agenceId},
            success: function(response) {
                if (response && response.plaques) {
                    var tbody = $('#table-body');
                    tbody.empty();
                    
                    if (response.plaques.length > 0) {
                        for (var i = 0; i < response.plaques.length; i++) {
                            var p = response.plaques[i];
                            var row = '<tr>' +
                                '<td><strong>' + escapeHtml(p.CODE_X3) + '</strong></td>' +
                                '<td class="center">' + escapeHtml(p.DESIGNATION) + '</td>' +
                                '<td><span class="family-badge">' + escapeHtml(p.FAMILLE) + '</span></td>' +
                                '<td>—</td><td>—</td><td>—</td>' +
                                '<td><div class="action-group">' +
                                '<?php if(in_array($user['privilege'], explode(',', 'Administrateur'))): ?>' +
                                '<a class="action-btn success miseJourPlaques" href="#" data-url="<?= App::url('ajax.home.miseJourPlaquesArchives') ?>" data-article="' + escapeHtml(p.CODE_X3) + '" title="Ajouter une observation">' +
                                '<i class="fa fa-file-signature"></i></a>' +
                                '<?php endif; ?>' +
                                '</div></td>' +
                                '</tr>';
                            tbody.append(row);
                        }
                    } else {
                        tbody.html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-archive"></i><h4>Aucun carreau</h4><p>Aucun carreau trouvé dans les archives pour cette agence</p></div></td></tr>');
                    }
                    
                    // Recréer les événements
                    $('.miseJourPlaques').click(function(e) {
                        e.preventDefault();
                        var article = $(this).data('article');
                        var url = $(this).data('url');
                        $('#chargerAgPl').show();
                        $('#loaderAgPl').show();
                        $('#modal-UpdatePlagues').modal('show');
                        $.ajax({
                            url: url, type: 'POST', data: {article: article},
                            success: function(data) { $('#loaderAgPl').hide(); $('#chargerAgPl').html(data); $(".chosen-select").chosen({width: "100%", allow_single_deselect: true}); },
                            error: function() { $('#loaderAgPl').hide(); $('#chargerAgPl').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
                        });
                    });
                    
                    totalRows = response.plaques.length;
                    currentPage = 1;
                    displayPage(1);
                }
            },
            error: function() {
                alert('Erreur lors de la recherche');
            }
        });
    });
    
    // Helper function
    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>