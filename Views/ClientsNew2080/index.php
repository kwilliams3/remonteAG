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
$totalClients = !empty($clientsNew2080) ? count($clientsNew2080) : 0;
$clientsEnCours = 0;
$clientsTermine = 0;
$clientsAnnule = 0;

if (!empty($clientsNew2080)) {
    foreach ($clientsNew2080 as $client) {
        $statut = isset($client['statut']) ? trim($client['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En cours  ') {
            $clientsEnCours++;
        } elseif ($statut == 'Termine' || $statut == 'Terminé') {
            $clientsTermine++;
        } elseif ($statut == 'Annule' || $statut == 'Annulé') {
            $clientsAnnule++;
        }
    }
}

// Compter par type de client
$types = array();
if (!empty($clientsNew2080)) {
    foreach ($clientsNew2080 as $client) {
        $type = isset($client['type']) ? trim($client['type']) : 'Non défini';
        if (!isset($types[$type])) {
            $types[$type] = 0;
        }
        $types[$type]++;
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

<!-- Chosen Select -->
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

.clients-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:12px 8px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:16px; margin-bottom:6px; }
.btn-text { font-weight:600; font-size:12px; }
.btn-subtext { font-size:9px; color:var(--gray); margin-top:2px; }
.add-client-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-client-btn:hover { color:white; }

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

/* Badges de statut */
.status-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.status-encours { background:var(--warning-light); color:#b36b00; }
.status-termine { background:var(--success-light); color:#13863c; }
.status-annule { background:var(--danger-light); color:#c0392b; }

/* Actions */
.action-group { display:flex; gap:6px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:30px; height:30px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }
.action-btn.edit:hover { background:var(--warning); border-color:var(--warning); }
.action-btn.file:hover { background:var(--success); border-color:var(--success); }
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

<div class="clients-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Clients 20/80
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Nouveaux clients
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-users"></i> NOUVEAUX CLIENTS 20/80</h1>
        <p class="banner-subtitle">
            Gestion des nouveaux clients • Suivi des potentiels et réalisations
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-user-plus" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalClients; ?></div>
                    <div class="stat-label">Total clients</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $clientsEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $clientsTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $clientsAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($types)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $i = 0;
            foreach ($types as $type => $count): 
                if ($i++ >= 4) break;
                $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12'];
                $color = $colors[($i-1) % 4];
            ?>
            <div class="stat-item">
                <i class="fa fa-tag" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars($type); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('prdtsFocus.index') ?>" class="modern-action-btn">
                <i class="fa fa-cube btn-icon"></i>
                <span class="btn-text">PRDTS FOCUS</span>
                <span class="btn-subtext">Produits focus</span>
            </a>
            <a href="<?= App::url('home.cltsObjectif') ?>" class="modern-action-btn">
                <i class="fa fa-exclamation-triangle btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">CLTS AU ROUGES</span>
                <span class="btn-subtext">Clients objectif</span>
            </a>
            <a href="<?= App::url('home.ClientRougesLast') ?>" class="modern-action-btn">
                <i class="fa fa-clock-o btn-icon" style="color:var(--warning);"></i>
                <span class="btn-text">CLTS INACTIF 15 JRS</span>
                <span class="btn-subtext">Clients inactifs</span>
            </a>
            <a href="<?= App::url('home.clients2080Articles') ?>" class="modern-action-btn">
                <i class="fa fa-shopping-cart btn-icon"></i>
                <span class="btn-text">Article Clients2080</span>
                <span class="btn-subtext">Invendus</span>
            </a>
            <a href="<?= App::url('clientsNew2080.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Clients archivés</span>
            </a>
            <?php
            $privileges = 'Administrateur,Commercial,Agence,ChefLigne,Commerciaux';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-client-btn ajouterClientsNew2080">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouveau client</span>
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
                        <input type="text" id="search-client" class="search-input" 
                               placeholder="Rechercher par nom client, type, vendeur..."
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

    <!-- Table des clients -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des nouveaux clients 20/80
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
                        <th>Nom Client</th>
                        <th>Catégorie</th>
                        <th>Vendeur</th>
                        <th>Agence / User</th>
                        <th>Observation AG</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($clientsNew2080)): ?>
                        <?php foreach ($clientsNew2080 as $client): 
                            $statusText = isset($client['statut']) ? trim($client['statut']) : 'En cours';
                            if($statusText == 'En cours  ') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $dateEntree = '';
                            if (!empty($client['dateEntree'])) {
                                if (is_object($client['dateEntree'])) {
                                    $dateEntree = $client['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($client['dateEntree']));
                                }
                            }
                            
                            $observation = isset($client['observationAg']) ? htmlspecialchars(substr($client['observationAg'], 0, 50)) : '';
                            
                            $privilegesObs = 'Administrateur,ChefLigne,Commercial';
                            $privilegesStatut = 'Administrateur';
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesStatut)) && ($statusText == 'En cours' || $statusText == 'En cours  ' || empty($statusText)));
                        ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($client['nomClient']); ?></strong></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($client['type']); ?></span></td>
                                <td><?php echo htmlspecialchars($client['nomVendeur']); ?></td>
                                <td><?php echo htmlspecialchars($client['agence']) . '/' . htmlspecialchars($client['login']); ?></td>
                                <td><?php echo $observation . (strlen($observation) >= 50 ? '...' : ''); ?></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsCltNew2080" href="#" data-url="<?= App::url('ajax.clientsNew2080.detailsCltNew2080') ?>" data-id="<?php echo $client['idClientsNew2080']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <a class="action-btn edit modifierCltNew2080" href="#" data-url="<?= App::url('ajax.clientsNew2080.updateCltNew2080') ?>" data-id="<?php echo $client['idClientsNew2080']; ?>" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <a class="action-btn file modifierFamilleCltNew2080" href="#" data-url="<?= App::url('ajax.clientsNew2080.updateFamilleCltNew2080') ?>" data-id="<?php echo $client['idClientsNew2080']; ?>" data-famille="<?php echo htmlspecialchars($client['familleProduits']); ?>" title="Modifier familles">
                                            <i class="fa fa-folder-open"></i>
                                        </a>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesObs))): ?>
                                        <a class="action-btn success miseJourNewCcialClient2080" href="#" data-url="<?= App::url('ajax.clientsNew2080.miseJourNewCcialClient2080') ?>" data-id="<?php echo $client['idClientsNew2080']; ?>" title="Observation commercial">
                                            <i class="fa fa-file-text"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showStatut): ?>
                                        <a class="action-btn purple statutNewClient2080" href="#" data-id="<?php echo $client['idClientsNew2080']; ?>" title="Changer statut">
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
                                    <i class="fa fa-users"></i>
                                    <h4>Aucun client</h4>
                                    <p>Aucun nouveau client 20/80 n'a été trouvé</p>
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
<div id="modal-detailsCltNew2080" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails du client 20/80</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerCltNew2080" class="chargerDtlsCltNew2080"></div>
                <div id="loaderCltNew2080" class="modern-loader" style="display:none;">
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

<!-- MODAL MODIFICATION -->
<div id="modal-updateCltNew2080" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Modifier le client 20/80</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerUpdateCltNew2080" class="chargerDetailsUpdateCltNew2080"></div>
                <div id="loaderUpdateCltNew2080" class="modern-loader" style="display:none;">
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
<div id="modal-AjouterCltNew2080" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un client 20/80</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ClientsNew2080.ajouterCltNew2080') ?>" id="form-ajouterCltNew2080">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Nom Client</label>
                                <input type="text" class="modern-form-control" id="nomClientCltNew2080" name="nomClientCltNew2080" placeholder="Nom du client" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-barcode"></i> Code X3 Client</label>
                                <input type="text" class="modern-form-control" id="codeX3CltNew2080" name="codeX3CltNew2080" placeholder="Code X3 si existant">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-tag"></i> Type Client</label>
                                <select class="modern-form-control" id="typeCltNew2080" name="typeCltNew2080" required>
                                    <option value="">Choisir la catégorie</option>
                                    <option value="B2C">B2C</option>
                                    <option value="B2R">B2R</option>
                                    <option value="B2T">B2T</option>
                                    <option value="B2B">B2B</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-phone"></i> Téléphone</label>
                                <input type="text" class="modern-form-control input-mask-phone" id="telephoneCltNew2080" name="telephoneCltNew2080" placeholder="Téléphone du client" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-line-chart"></i> Potentiel Mensuel</label>
                                <input type="number" class="modern-form-control" id="potentielMensuelCltNew2080" name="potentielMensuelCltNew2080" placeholder="Potentiel mensuel">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-map-marker"></i> Localisation</label>
                                <input type="text" class="modern-form-control" id="localisationCltNew2080" name="localisationCltNew2080" placeholder="Localisation du client">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-folder"></i> Familles d'articles</label>
                        <select multiple class="modern-form-control familleArtCltsNew2080 chosen-select" data-placeholder="Sélectionner les familles..." required>
                            <?php if (!empty($familles)): ?>
                                <?php foreach ($familles as $famille): ?>
                                    <option value="<?= htmlspecialchars($famille['FAMILLE']); ?>"><?= htmlspecialchars($famille['FAMILLE']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-percent"></i> Client Ristourne</label>
                                <select class="modern-form-control" id="ristourneCltNew2080" name="ristourneCltNew2080">
                                    <option value="">Choisir une option</option>
                                    <option value="Oui">Oui</option>
                                    <option value="Non">Non</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-file-contract"></i> Client Contrat</label>
                                <select class="modern-form-control" id="contratCltNew2080" name="contratCltNew2080">
                                    <option value="">Choisir une option</option>
                                    <option value="Oui">Oui</option>
                                    <option value="Non">Non</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user-circle"></i> Vendeur</label>
                                <select class="modern-form-control" id="vendeurCltNew2080" name="vendeurCltNew2080" required>
                                    <?php if (!empty($representants)): ?>
                                        <?php foreach ($representants as $representant): ?>
                                            <option value="<?= htmlspecialchars($representant['VENDEUR']); ?>"><?= htmlspecialchars($representant['VENDEUR']); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-building"></i> Agence</label>
                                <select class="modern-form-control" id="agenceCltNew2080" name="agenceCltNew2080" required>
                                    <?php if (!empty($agences)): ?>
                                        <?php foreach ($agences as $agence): ?>
                                            <option value="<?= $agence['id']; ?>"><?= htmlspecialchars($agence['designation']); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control" id="observationCltNew2080" name="observationCltNew2080" placeholder="Plus d'explications" rows="3"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterCltNew2080 modern-loader" style="display:none;">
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

<!-- MODAL OBSERVATION COMMERCIAL -->
<div id="modal-MiseJourCltsNew2080Ccial" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text"></i> Observation Commercial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerCltNew2080Ccial" class="chargerDetailsCltNew2080Ccial"></div>
                <div id="loaderCltNew2080Ccial" class="modern-loader" style="display:none;">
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

<!-- MODAL CHANGEMENT STATUT -->
<div id="modalStatutClientNew2080" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.newClient.StatutClientNew2080') ?>" id="form-statutClientNew2080">
                    <input type="hidden" class="idClientNew2080" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous changer le statut de ce client ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursCltNew2080" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineCltNew2080" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleCltNew2080" value="Annule" class="btn-modern btn-modern-danger">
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

<!-- MODAL MODIFICATION FAMILLES -->
<div id="modal-MiseJourArticlesClients" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-folder-open"></i> Modifier les familles d'articles</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ClientsNew2080.updateFamilleCltNew2080') ?>" id="form-updateFamilleCltNew2080">
                    <input type="hidden" class="id_ClientNew2080" />
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-folder"></i> Familles actuelles</label>
                        <div id="familleArticleClts" class="well well-sm" style="background:var(--gray-light);"></div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-folder-open"></i> Nouvelles familles</label>
                        <select multiple class="modern-form-control familleArtCltsNew2080Edit chosen-select" data-placeholder="Sélectionner les familles..." required>
                            <?php if (!empty($familles)): ?>
                                <?php foreach ($familles as $famille): ?>
                                    <option value="<?= htmlspecialchars($famille['FAMILLE']); ?>"><?= htmlspecialchars($famille['FAMILLE']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterFamilleCltNew2080 modern-loader" style="display:none;">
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

<script>
$(document).ready(function() {
    // Initialisation Chosen
    $(".chosen-select").chosen({width: "100%"});
    $(".familleArtCltsNew2080Edit").chosen({width: "100%"});
    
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
        var searchTerm = $('#search-client').val().trim().toLowerCase();
        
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
                var type = $row.find('td:eq(2)').text().toLowerCase();
                var vendeur = $row.find('td:eq(3)').text().toLowerCase();
                
                if (nomClient.indexOf(searchTerm) !== -1 || 
                    type.indexOf(searchTerm) !== -1 || 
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
    
    $('#search-client').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails
    $('.detailsCltNew2080').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerCltNew2080').html('');
        $('#loaderCltNew2080').show();
        $('#modal-detailsCltNew2080').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderCltNew2080').hide(); $('#chargerCltNew2080').html(data); },
            error: function() { $('#loaderCltNew2080').hide(); $('#chargerCltNew2080').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Modification
    $('.modifierCltNew2080').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerUpdateCltNew2080').html('');
        $('#loaderUpdateCltNew2080').show();
        $('#modal-updateCltNew2080').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderUpdateCltNew2080').hide(); $('#chargerUpdateCltNew2080').html(data); },
            error: function() { $('#loaderUpdateCltNew2080').hide(); $('#chargerUpdateCltNew2080').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Modification familles
    $('.modifierFamilleCltNew2080').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        var familles = $(this).data('famille');
        
        $('#form-updateFamilleCltNew2080 .id_ClientNew2080').val(id);
        $('#familleArticleClts').html(familles ? familles.replace(/,/g, ', ') : 'Aucune famille');
        $('#modal-MiseJourArticlesClients').modal('show');
    });
    
    // Formulaire modification familles
    $('#form-updateFamilleCltNew2080').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterFamilleCltNew2080').show();
        
        var id = $('.id_ClientNew2080').val();
        var familles = $('.familleArtCltsNew2080Edit').val();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: {id: id, familles: JSON.stringify(familles)},
            success: function(response) {
                $('.loaderRegisterFamilleCltNew2080').hide();
                $('#modal-MiseJourArticlesClients').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterFamilleCltNew2080').hide();
                alert('Erreur lors de la modification');
            }
        });
    });
    
    // Observation commercial
    $('.miseJourNewCcialClient2080').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerCltNew2080Ccial').html('');
        $('#loaderCltNew2080Ccial').show();
        $('#modal-MiseJourCltsNew2080Ccial').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderCltNew2080Ccial').hide(); $('#chargerCltNew2080Ccial').html(data); },
            error: function() { $('#loaderCltNew2080Ccial').hide(); $('#chargerCltNew2080Ccial').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Changement statut
    $('.statutNewClient2080').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutClientNew2080 .idClientNew2080').val(id);
        $('#modalStatutClientNew2080').modal('show');
    });
    
    $('#btnEnCoursCltNew2080, #btnTermineCltNew2080, #btnAnnuleCltNew2080').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutClientNew2080 .idClientNew2080').val();
        
        $.ajax({
            url: '<?= App::url('ajax.newClient.StatutClientNew2080') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutClientNew2080').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors du changement de statut');
            }
        });
    });
    
    // Ajout client
    $('.ajouterClientsNew2080').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterCltNew2080').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-ajouterCltNew2080').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterCltNew2080').show();
        
        var familles = $('.familleArtCltsNew2080').val();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize() + '&familles=' + JSON.stringify(familles),
            success: function(response) {
                $('.loaderRegisterCltNew2080').hide();
                $('#modal-AjouterCltNew2080').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterCltNew2080').hide();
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