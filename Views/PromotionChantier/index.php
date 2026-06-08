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
$totalClients = !empty($promotionChantiers) ? count($promotionChantiers) : 0;
$totalPotentiel = 0;
$totalRealisation = 0;
$clientsAvecObs = 0;

if (!empty($promotionChantiers)) {
    foreach ($promotionChantiers as $client) {
        $totalPotentiel += isset($client['potentiel']) ? (float)$client['potentiel'] : 0;
        $totalRealisation += isset($client['realisation']) ? (float)$client['realisation'] : 0;
        if (!empty($client['observation'])) {
            $clientsAvecObs++;
        }
    }
}

$tauxGlobalRealisation = ($totalPotentiel > 0) ? round(($totalRealisation / $totalPotentiel) * 100, 2) : 0;

// Compter par agence
$agences = array();
if (!empty($promotionChantiers)) {
    foreach ($promotionChantiers as $client) {
        $agence = isset($client['agence']) ? trim($client['agence']) : 'Non défini';
        if (!isset($agences[$agence])) {
            $agences[$agence] = 0;
        }
        $agences[$agence]++;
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

.promo-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.stat-success { background:var(--success-light); border-left:4px solid var(--success); }
.stat-success .stat-value { color:var(--success); }

.legend-grid { display:flex; flex-wrap:wrap; gap:12px; margin-top:15px; }
.legend-item { display:flex; align-items:center; gap:8px; font-size:12px; background:var(--gray-light); padding:6px 10px; border-radius:6px; color:var(--dark); }
.legend-color { width:14px; height:14px; border-radius:3px; }
.legend-color.vert { background:var(--success); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-promo-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-promo-btn:hover { color:white; }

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

/* Lignes colorées */
.row-success { background:var(--success-light); border-left:4px solid var(--success); }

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
.btn-modern-success { background:linear-gradient(135deg,#2ecc71,#27ae60); color:white; }
.btn-modern-success:hover { background:linear-gradient(135deg,#27ae60,#1e8449); color:white; }
.btn-modern-danger { background:linear-gradient(135deg,#e74c3c,#c0392b); color:white; }
.btn-modern-danger:hover { background:linear-gradient(135deg,#c0392b,#a93226); color:white; }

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
    .modal-dialog { margin:10px !important; max-width:calc(100% - 20px) !important; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="promo-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Promotion Chantiers
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-building"></i> CLIENTS CHANTIERS</h1>
        <p class="banner-subtitle">
            Suivi des clients chantiers • Gestion des potentiels et réalisations
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-users" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalClients; ?></div>
                    <div class="stat-label">Total clients</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-line-chart" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalPotentiel, 0, ',', ' '); ?></div>
                    <div class="stat-label">Potentiel total</div>
                </div>
            </div>
            <div class="stat-item stat-success">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalRealisation, 0, ',', ' '); ?></div>
                    <div class="stat-label">Réalisations</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-percent" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $tauxGlobalRealisation; ?>%</div>
                    <div class="stat-label">Taux réalisation</div>
                </div>
            </div>
        </div>
        
        <div class="legend-grid">
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE COMMERCIAL</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('promotionChantier.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Clients archivés</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,Commercial,Commerciaux,ChefLigne';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-promo-btn ajouterPromo">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouveau client chantier</span>
            </a>
            <?php } ?>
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
                        <input type="text" id="search-promo" class="search-input" 
                               placeholder="Rechercher par nom client, ville, agence..."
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

    <!-- Table des clients chantiers -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des clients chantiers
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
                        <th>Date</th>
                        <th>Nom Client / Tél</th>
                        <th>Ville / Quartier</th>
                        <th class="center">Potentiel</th>
                        <th class="center">Réalisation</th>
                        <th>Agence / User</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($promotionChantiers)): ?>
                        <?php foreach ($promotionChantiers as $client): 
                            $rowClass = (!empty($client['observation'])) ? 'row-success' : '';
                            
                            $dateEntree = '';
                            if (!empty($client['dateEntree'])) {
                                if (is_object($client['dateEntree'])) {
                                    $dateEntree = $client['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($client['dateEntree']));
                                }
                            }
                            
                            $statusText = isset($client['statut']) ? trim($client['statut']) : 'En cours';
                            if($statusText == 'En Cours  ') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $privilegesAgence = 'Agence,Administrateur';
                            $privilegesCommercial = 'Commercial,Administrateur,ChefLigne';
                            $privilegesStatut = 'Commercial,Administrateur';
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesStatut)) && ($statusText == 'En cours' || $statusText == 'En Cours  ' || empty($statusText)));
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($client['nomClient']); ?></strong>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($client['numeroClient']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($client['ville']) . ' / ' . htmlspecialchars($client['quatier']); ?></td>
                                <td class="center"><?php echo number_format($client['potentiel'], 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($client['realisation'], 0, ',', ' '); ?></td>
                                <td><?php echo htmlspecialchars($client['agence']) . '/' . htmlspecialchars($client['login']); ?></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsPromotionChantier" href="#" data-url="<?= App::url('ajax.promotionChantier.detailsPromotionChantier') ?>" data-id="<?php echo $client['idClientChantier']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesAgence))): ?>
                                        <a class="action-btn success miseJourPromotionChantier" href="#" data-url="<?= App::url('ajax.promotionChantier.miseJourClientChantierAgence') ?>" data-id="<?php echo $client['idClientChantier']; ?>" title="Observation agence">
                                            <i class="fa fa-file-signature"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesCommercial))): ?>
                                        <a class="action-btn warning miseJourCcialChantier" href="#" data-url="<?= App::url('ajax.promotionChantier.miseJourClientChantierCcial') ?>" data-id="<?php echo $client['idClientChantier']; ?>" title="Observation commercial">
                                            <i class="fa fa-users"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showStatut): ?>
                                        <a class="action-btn purple statutPromotionChantier" href="#" data-url="<?= App::url('ajax.promotionChantier.statutClientsChantiers') ?>" data-id="<?php echo $client['idClientChantier']; ?>" data-agence="<?php echo $client['login']; ?>" data-article="<?php echo $client['codeArticle']; ?>" title="Changer le statut">
                                            <i class="fa fa-exchange-alt"></i>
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
                                    <i class="fa fa-building"></i>
                                    <h4>Aucun client chantier</h4>
                                    <p>Aucun client chantier n'a été trouvé</p>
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
<div id="modal-DetailsPromotionChantier" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails du client chantier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="charger" class="chargerDetails"></div>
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

<!-- MODAL OBSERVATION -->
<div id="modal-MiseJourPromotionChantier" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-pencil"></i> Ajouter une observation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObs" class="chargerDetailsObs"></div>
                <div id="loaderObs" class="modern-loader" style="display:none;">
                    <i class="fa fa-spinner fa-spin"></i>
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

<!-- MODAL AJOUT CLIENT -->
<div id="modal-AjouterPromo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un client chantier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.promotionChantier.ajouterPromo') ?>" id="form-ajouterPromo">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Nom Client</label>
                                <input type="text" class="modern-form-control" id="nomClient" name="nomClient" placeholder="Nom du client" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-phone"></i> Téléphone</label>
                                <input type="text" class="modern-form-control" id="telClient" name="telClient" placeholder="Numéro de téléphone">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-map-marker"></i> Ville</label>
                                <input type="text" class="modern-form-control" id="villeClient" name="villeClient" placeholder="Ville">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-location-arrow"></i> Quartier</label>
                                <input type="text" class="modern-form-control" id="quatierClient" name="quatierClient" placeholder="Quartier">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-info-circle"></i> Indications</label>
                        <textarea class="modern-form-control" id="indClient" name="indClient" placeholder="Description de l'emplacement" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-arrow-right"></i> Longitude</label>
                                <input type="text" class="modern-form-control" id="lonClient" name="lonClient" placeholder="Longitude">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-arrow-up"></i> Latitude</label>
                                <input type="text" class="modern-form-control" id="latClient" name="latClient" placeholder="Latitude">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-chart-line"></i> Niveau chantier</label>
                                <select class="modern-form-control" id="nivChantier" name="nivChantier">
                                    <option value="">Choisir le niveau</option>
                                    <option value="Fouille">Fouille</option>
                                    <option value="Fondation">Fondation</option>
                                    <option value="Gros oeuvres">Gros oeuvres</option>
                                    <option value="Finition">Finition</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-trophy"></i> Représentant</label>
                                <select class="modern-form-control" id="repChantier" name="repChantier">
                                    <option value="">Choisir le représentant</option>
                                    <?php if (!empty($representants)): ?>
                                        <?php foreach ($representants as $representant): ?>
                                            <option value="<?= htmlspecialchars($representant['VENDEUR']); ?>"><?= htmlspecialchars($representant['VENDEUR']); ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">La liste est vide...</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-phone"></i> Tél représentant</label>
                                <input type="text" class="modern-form-control" id="telRep" name="telRep" placeholder="Téléphone représentant">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-line-chart"></i> Potentiel</label>
                                <input type="number" class="modern-form-control" id="potentielClient" name="potentielClient" placeholder="Potentiel">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-check-circle"></i> Réalisation</label>
                                <input type="number" class="modern-form-control" id="realisationClient" name="realisationClient" placeholder="Réalisation">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observations</label>
                        <textarea class="modern-form-control" id="ObsClient" name="ObsClient" placeholder="Observations sur le client chantier" rows="3" required></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegister modern-loader" style="display:none;">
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
<div id="modalStatutPromo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.promotionChantier.statutPromotionChantier') ?>" id="form-statutPromotionChantier">
                    <input type="hidden" class="idPromotionChantier" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous changer le statut de ce client ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursPromo" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTerminePromo" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnulePromo" value="Annule" class="btn-modern btn-modern-danger">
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
        
        $('#result-count').html(' (' + visibleCount + ' client' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-promo').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var nomClient = $row.find('td:eq(1)').text().toLowerCase();
                var ville = $row.find('td:eq(2)').text().toLowerCase();
                var agence = $row.find('td:eq(5)').text().toLowerCase();
                
                if (nomClient.indexOf(searchTerm) !== -1 || 
                    ville.indexOf(searchTerm) !== -1 || 
                    agence.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun client ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 client)');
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
    
    $('#search-promo').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails
    $('.detailsPromotionChantier').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#charger').html('');
        $('#loader').show();
        $('#modal-DetailsPromotionChantier').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loader').hide(); $('#charger').html(data); },
            error: function() { $('#loader').hide(); $('#charger').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Agence
    $('.miseJourPromotionChantier').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourPromotionChantier').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Commercial
    $('.miseJourCcialChantier').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourPromotionChantier').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Changement statut
    $('.statutPromotionChantier').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutPromo .idPromotionChantier').val(id);
        $('#modalStatutPromo').modal('show');
    });
    
    $('#btnEnCoursPromo, #btnTerminePromo, #btnAnnulePromo').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutPromo .idPromotionChantier').val();
        
        $.ajax({
            url: '<?= App::url('ajax.promotionChantier.statutPromotionChantier') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutPromo').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors du changement de statut');
            }
        });
    });
    
    // Ajout
    $('.ajouterPromo').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterPromo').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-ajouterPromo').submit(function(e) {
        e.preventDefault();
        $('.loaderRegister').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegister').hide();
                $('#modal-AjouterPromo').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegister').hide();
                alert('Erreur lors de l\'ajout');
            }
        });
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>