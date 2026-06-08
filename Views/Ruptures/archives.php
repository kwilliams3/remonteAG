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
if (!empty($rupturesArchives) && is_array($rupturesArchives)) {
    if (!empty($search)) {
        foreach ($rupturesArchives as $rupture) {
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
        $rupturesFiltrees = $rupturesArchives;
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

.legend-grid { display:flex; flex-wrap:wrap; gap:12px; margin-top:15px; }
.legend-item { display:flex; align-items:center; gap:8px; font-size:12px; background:var(--gray-light); padding:6px 10px; border-radius:6px; color:var(--dark); }
.legend-color { width:14px; height:14px; border-radius:3px; }
.legend-color.rouge { background:var(--danger); }
.legend-color.vert { background:var(--success); }
.legend-color.bleu { background:var(--info); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-rupture-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-rupture-btn:hover { color:white; }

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

/* Lignes colorées */
.row-danger { background:var(--danger-light); border-left:4px solid var(--danger); }
.row-success { background:var(--success-light); border-left:4px solid var(--success); }
.row-info { background:var(--info-light); border-left:4px solid var(--info); }

/* Badges de statut */
.status-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.status-encours { background:var(--warning-light); color:#b36b00; }
.status-termine { background:var(--success-light); color:#13863c; }
.status-annule { background:var(--danger-light); color:#c0392b; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }
.action-btn.success:hover { background:var(--success); border-color:var(--success); }
.action-btn.warning:hover { background:var(--warning); border-color:var(--warning); }
.action-btn.danger:hover { background:var(--danger); border-color:var(--danger); }
.action-btn.purple:hover { background:var(--purple); border-color:var(--purple); }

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
.btn-modern-danger { background:linear-gradient(135deg,#e74c3c,#c0392b); color:white; }

.modern-loader { text-align:center; padding:40px 20px; }
.modern-loader i { font-size:32px; color:var(--primary); margin-bottom:15px; animation:spin 1s linear infinite; }
@keyframes spin { 100% { transform:rotate(360deg); } }

.modern-notification { position:fixed; top:20px; right:20px; padding:15px 20px; border-radius:var(--radius); z-index:10001; font-size:14px; transform:translateX(100%); opacity:0; transition:all 0.3s ease; box-shadow:var(--shadow-hover); cursor:pointer; }
.modern-notification.show { transform:translateX(0); opacity:1; }
.modern-notification.success { background:var(--success-light); color:#13863c; border-left:4px solid var(--success); }
.modern-notification.error { background:var(--danger-light); color:#c0392b; border-left:4px solid var(--danger); }

.empty-state { text-align:center; padding:40px; }
.empty-state i { font-size:48px; color:var(--gray); margin-bottom:15px; }
.empty-state h4 { color:var(--dark); margin-bottom:10px; }
.empty-state p { color:var(--gray); }

/* Pagination AJAX */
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
    .modal-dialog { margin:10px !important; max-width:calc(100% - 20px) !important; } 
    .stats-grid { justify-content:center; }
    .action-group { justify-content:center; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .modal-footer.modern-modal-footer { flex-direction:column; } 
    .btn-modern { width:100%; justify-content:center; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="ruptures-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0;">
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
                Archives
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-archive"></i> ARCHIVES DES ARTICLES EN RUPTURE</h1>
        <p class="banner-subtitle">
            Historique des ruptures • Articles traités et archivés
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-line-chart" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-ruptures"><?php echo $totalRuptures; ?></div>
                    <div class="stat-label">Total archives</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $rupturesEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $rupturesTermine; ?></div>
                    <div class="stat-label">Terminées</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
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
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('ruptures.index') ?>" class="modern-action-btn">
                <i class="fa fa-bolt btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Ruptures en cours</span>
                <span class="btn-subtext">Retour à la liste active</span>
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
            <a href="<?= App::url('ruptures.ArticlesDispoAgence') ?>" class="modern-action-btn">
                <i class="fa fa-building btn-icon"></i>
                <span class="btn-text">Articles Dispo Agence</span>
            </a>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label"><i class="fa fa-search"></i> Recherche dans les archives</label>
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
                    <button class="clear-search" id="btn-clear-search" style="margin-top:10px;">
                        <i class="fa fa-times-circle"></i> Effacer la recherche
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Table des archives -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-archive"></i> 
                Historique des articles en rupture
                <span id="result-count"></span>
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
            <table id="dynamic-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Code article / Désignation</th>
                        <th>Famille</th>
                        <th>Agence / Statut</th>
                        <th>Observation</th>
                        <th>Statut final</th>
                        <th>Actions</th>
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
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de la rupture (Archive)</h5>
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
    var div = document.createElement('div');
    div.textContent = text || '';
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
    notification.html('<i class="' + icon + ' mr-2"></i> ' + msg);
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
    
    // Mettre à jour les stats en fonction du filtre
    var enCours = 0, termine = 0, annule = 0;
    for (var i = 0; i < allRuptures.length; i++) {
        var statut = allRuptures[i].statut1 || allRuptures[i].statut || 'En cours';
        statut = statut.trim();
        if (statut === 'En cours' || statut === 'En Cours') enCours++;
        else if (statut === 'Termine' || statut === 'Terminé') termine++;
        else if (statut === 'Annule' || statut === 'Annulé') annule++;
    }
    $('.stat-item:eq(1) .stat-value').text(enCours);
    $('.stat-item:eq(2) .stat-value').text(termine);
    $('.stat-item:eq(3) .stat-value').text(annule);
    
    if (pageRuptures.length === 0) {
        $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-archive"></i><h4>Aucune archive trouvée</h4><p>' + (currentSearch ? 'Aucun r\xe9sultat pour "' + currentSearch + '"' : 'Aucune rupture archivée pour le moment') + '</p></div></td></tr>');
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
        obs = obs.length > 35 ? obs.substring(0, 35) + '...' : obs;
        
        html += '<tr class="' + rowClass + '">' +
            '<td><div style="font-size:12px; font-weight:600;">' + dateFormatted.toLocaleDateString('fr-FR') + '</div><div style="font-size:11px; color:var(--gray);">' + dateFormatted.toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'}) + '</div></td>' +
            '<td><strong>' + escapeHtml(r.designation || '') + '</strong><div style="font-size:11px; color:var(--gray);">' + escapeHtml(r.codeArticle || '') + '</div></td>' +
            '<td>' + escapeHtml(r.famille || '') + '</td>' +
            '<td><span class="badge" style="background:var(--info); color:white;">' + escapeHtml(r.statut || '') + '</span><div style="font-size:11px; color:var(--gray); margin-top:3px;">' + escapeHtml(r.login || '') + '</div></td>' +
            '<td>' + escapeHtml(obs) + '</td>' +
            '<td><span class="status-badge ' + statusClass + '">' + statusText + '</span></td>' +
            '<td><div class="action-group">' +
            '<a href="#" class="action-btn info detailsRupture" data-url="<?= App::url('ajax.ruptures.detailRupture') ?>" data-id="' + (r.idRupture || '') + '" title="Détails"><i class="fa fa-info-circle"></i></a>' +
            '</div></td>' +
            '</tr>';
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
}

function effectuerRecherche() {
    var searchTerm = $('#search-ruptures').val().trim();
    var rupturesData = <?php echo json_encode($rupturesArchives); ?>;
    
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
    
    currentPage = 1;
    displayRuptures();
    window.history.pushState({search: searchTerm, page: 1}, '', '?p=ruptures.archives' + (searchTerm ? '&search=' + encodeURIComponent(searchTerm) : ''));
}

function effacerRecherche() {
    $('#search-ruptures').val('');
    allRuptures = <?php echo json_encode($rupturesFiltrees); ?>;
    currentPage = 1;
    displayRuptures();
    window.history.pushState({search: '', page: 1}, '', '?p=ruptures.archives');
}

$(document).ready(function() {
    displayRuptures();
    $('[title]').tooltip({placement:'top', trigger:'hover'});
    
    $('.modal').on('show.bs.modal', function() { 
        $(this).css('z-index','1050');
        if(!$(this).find('.modal-dialog').hasClass('modal-dialog-centered')) {
            $(this).find('.modal-dialog').css('margin-top','80px');
        }
    });
    
    $('#btn-search').click(effectuerRecherche);
    $('#search-ruptures').keypress(function(e) { if (e.which === 13) effectuerRecherche(); });
    $('#btn-clear-search').click(effacerRecherche);
    
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.search !== undefined) {
            $('#search-ruptures').val(event.state.search);
            var rupturesData = <?php echo json_encode($rupturesArchives); ?>;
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