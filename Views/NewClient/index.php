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
$totalClients = !empty($newClients) ? count($newClients) : 0;
$clientsEnCours = 0;
$clientsTermine = 0;
$clientsAnnule = 0;
$observationsCommercial = 0;
$observationsCG = 0;

if (!empty($newClients)) {
    foreach ($newClients as $client) {
        $statut = isset($client['statut']) ? trim($client['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En Cours  ' || $statut == 'En Cours') {
            $clientsEnCours++;
        } elseif ($statut == 'Termine' || $statut == 'Terminé') {
            $clientsTermine++;
        } elseif ($statut == 'Annule' || $statut == 'Annulé') {
            $clientsAnnule++;
        }
        
        if (!empty($client['observationCcial'])) $observationsCommercial++;
        if (!empty($client['observationCG'])) $observationsCG++;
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

<!-- Input Mask -->
<script src="Public/js/jquery.mask.min.js"></script>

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

.newclient-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-newclient-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-newclient-btn:hover { color:white; }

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
.action-btn.purple:hover { background:var(--purple); border-color:var(--purple); }
.action-btn.upload:hover { background:var(--primary); border-color:var(--primary); }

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

<div class="newclient-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Nouveaux clients
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-users"></i> NOUVEAUX CLIENTS PROPOSÉS</h1>
        <p class="banner-subtitle">
            Gestion des propositions de nouveaux clients • Suivi des observations
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-user-plus" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalClients; ?></div>
                    <div class="stat-label">Total propositions</div>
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
                    <div class="stat-label">Terminées</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $clientsAnnule; ?></div>
                    <div class="stat-label">Annulées</div>
                </div>
            </div>
        </div>
        
        <div class="legend-grid">
            <div class="legend-item">
                <span class="legend-color rouge"></span>
                <span>ROUGE : Modifications SCE COMMERCIAL</span>
            </div>
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE CONTRÔLE DE GESTION</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('newClient.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Propositions archivées</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,Ld Alimentaire,Commerciaux,Commercial,ChefLigne';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-newclient-btn ajouterNewClient">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvelle proposition</span>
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
                        <input type="text" id="search-newclient" class="search-input" 
                               placeholder="Rechercher par nom, catégorie, agence..."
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

    <!-- Table des propositions -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des nouveaux clients proposés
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
                        <th>Nom client</th>
                        <th>Catégorie</th>
                        <th>Observation</th>
                        <th>Agence / User</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($newClients)): ?>
                        <?php foreach ($newClients as $client): 
                            $piece = "http://192.168.0.13:8088/IncidentsAG2/Photos/".$client['pieceIdentity'];
                            
                            $rowClass = '';
                            if(!empty($client['observationCcial'])){
                                $rowClass = 'row-danger';
                            }elseif(!empty($client['observationCG'])){
                                $rowClass = 'row-success';
                            }
                            
                            $statusText = isset($client['statut']) ? trim($client['statut']) : 'En cours';
                            if($statusText == 'En cours  ') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $observation = isset($client['observationCG']) ? htmlspecialchars(substr($client['observationCG'], 0, 35)) : '';
                            if(empty($observation) && !empty($client['observationCcial'])){
                                $observation = htmlspecialchars(substr($client['observationCcial'], 0, 35));
                            }
                            
                            $dateEntree = '';
                            if (!empty($client['dateEntree'])) {
                                if (is_object($client['dateEntree'])) {
                                    $dateEntree = $client['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($client['dateEntree']));
                                }
                            }
                            
                            $privilegesCommercial = 'Administrateur,ChefLigne,Commercial';
                            $privilegesCG = 'Administrateur,Controle Gestion';
                            $privilegesStatut = 'Commercial,Administrateur,ChefLigne,Controle Gestion,Superviseur';
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesStatut)) && ($statusText == 'En cours' || $statusText == 'En cours  ' || empty($statusText)));
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center"><strong><?php echo htmlspecialchars($client['nomClient']); ?></strong></td>
                                <td><?php echo htmlspecialchars($client['categorie']); ?></td>
                                <td><?php echo $observation . (strlen($observation) >= 35 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($client['agence']); ?><br><small><?php echo htmlspecialchars($client['login']); ?></small></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsNewClient" href="#" data-url="<?= App::url('ajax.newClient.detailNewClient') ?>" data-agence="<?= $client['agence']; ?>" data-client="<?= $client['nomClient']; ?>" data-id="<?= $client['idNewClient']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <a class="action-btn info detailsPhoto" href="#" data-url="<?= App::url('ajax.newClient.detailPhoto') ?>" data-agence="<?= $client['agence']; ?>" data-client="<?= $client['nomClient']; ?>" data-id="<?= $client['idNewClient']; ?>" title="Pièce d'identité">
                                            <i class="fa fa-picture-o"></i>
                                        </a>
                                        <?php if(!empty($client['pieceIdentity'])): ?>
                                        <a class="action-btn upload" href="<?= $piece; ?>" download="<?= $client['pieceIdentity']; ?>" target="_blank" title="Télécharger">
                                            <i class="fa fa-download"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesCommercial))): ?>
                                        <a class="action-btn success miseJourNewCcialClient" href="#" data-url="<?= App::url('ajax.newClient.miseJourNewCcialClient') ?>" data-agence="<?= $client['agence']; ?>" data-client="<?= $client['nomClient']; ?>" data-id="<?= $client['idNewClient']; ?>" title="Observation Commercial">
                                            <i class="fa fa-file-text"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesCG))): ?>
                                        <a class="action-btn warning miseJourNewClient" href="#" data-url="<?= App::url('ajax.newClient.miseJourNewClientCG') ?>" data-agence="<?= $client['agence']; ?>" data-client="<?= $client['nomClient']; ?>" data-id="<?= $client['idNewClient']; ?>" title="Observation Contrôle Gestion">
                                            <i class="fa fa-credit-card"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showStatut): ?>
                                        <a class="action-btn purple statutNewClient" href="#" data-id="<?= $client['idNewClient']; ?>" data-agence="<?= $client['agence']; ?>" data-client="<?= $client['nomClient']; ?>" title="Changer statut">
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
                                    <h4>Aucune proposition</h4>
                                    <p>Aucune proposition de nouveau client n'a été trouvée</p>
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
<div id="modal-DetailsNewClient" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails du nouveau client</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerClt" class="chargerDetails"></div>
                <div id="loaderClt" class="modern-loader" style="display:none;">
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
<div id="modal-miseJourNewClient" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text"></i> Ajouter une observation</h5>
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
<div id="modal-AjouterNewClient" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus"></i> Ajouter un nouveau client</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.newClient.ajouterNewClient') ?>" id="form-ajouterNewClient" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-user"></i> Nom client</label>
                        <input type="text" class="modern-form-control" id="nomClient" name="nomClient" placeholder="Entrer le nom du client" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Catégorie</label>
                        <select class="modern-form-control" id="Categorie" name="Categorie" required>
                            <option value="">Choisir la catégorie du client</option>
                            <option value="B2C">B2C</option>
                            <option value="B2R">B2R</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-phone"></i> Numéro téléphone</label>
                        <input type="text" class="modern-form-control" id="telephone" name="telephone" placeholder="Téléphone" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-envelope"></i> Email</label>
                        <input type="email" class="modern-form-control" id="email" name="email" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Motivation</label>
                        <textarea class="modern-form-control" id="motivationClient" name="motivationClient" placeholder="Description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-id-card"></i> CNI ou carte de contribuable</label>
                        <input type="file" class="modern-form-control" id="pieceIdentite" name="pieceIdentite" accept=".pdf,.jpg,.png" required>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterClt modern-loader" style="display:none;">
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
<div id="modalStatutNewClient" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.newClient.statutNewClient') ?>" id="form-statutNewClient">
                    <input type="hidden" class="idNewClient" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous vraiment changer le statut ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursClt" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineClt" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleClt" value="Annule" class="btn-modern btn-modern-danger">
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
    // Masque de téléphone
    $('#telephone').mask('0000 000 000');
    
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
        var searchTerm = $('#search-newclient').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var nom = $row.find('td:eq(1)').text().toLowerCase();
                var categorie = $row.find('td:eq(2)').text().toLowerCase();
                var agence = $row.find('td:eq(4)').text().toLowerCase();
                
                if (nom.indexOf(searchTerm) !== -1 || 
                    categorie.indexOf(searchTerm) !== -1 || 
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
        
        // Mettre à jour les stats
        var enCours = 0, termine = 0, annule = 0;
        visibleRows.forEach(function($row) {
            var statut = $row.find('td:eq(5)').text().trim().toLowerCase();
            if (statut === 'en cours') enCours++;
            else if (statut === 'termine' || statut === 'terminé') termine++;
            else if (statut === 'annule' || statut === 'annulé') annule++;
        });
        $('.stat-item:eq(1) .stat-value').text(enCours);
        $('.stat-item:eq(2) .stat-value').text(termine);
        $('.stat-item:eq(3) .stat-value').text(annule);
    });
    
    $('#btn-clear-search').click(function() {
        location.reload();
    });
    
    $('#search-newclient').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Événements pour les modales
    $('.detailsNewClient').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerClt').html('');
        $('#loaderClt').show();
        $('#modal-DetailsNewClient').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderClt').hide(); $('#chargerClt').html(data); },
            error: function() { $('#loaderClt').hide(); $('#chargerClt').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.detailsPhoto').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerClt').html('');
        $('#loaderClt').show();
        $('#modal-DetailsNewClient').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderClt').hide(); $('#chargerClt').html(data); },
            error: function() { $('#loaderClt').hide(); $('#chargerClt').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourNewCcialClient').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-miseJourNewClient').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourNewClient').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-miseJourNewClient').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.statutNewClient').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutNewClient .idNewClient').val(id);
        $('#modalStatutNewClient').modal('show');
    });
    
    $('.ajouterNewClient').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterNewClient').modal('show');
    });
    
    // Changement de statut
    $('#btnEnCoursClt, #btnTermineClt, #btnAnnuleClt').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutNewClient .idNewClient').val();
        
        $.ajax({
            url: '<?= App::url('ajax.newClient.statutNewClient') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutNewClient').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors du changement de statut');
            }
        });
    });
    
    // Formulaire d'ajout avec gestion des fichiers
    $('#form-ajouterNewClient').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterClt').show();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterClt').hide();
                $('#modal-AjouterNewClient').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterClt').hide();
                alert('Erreur lors de l\'ajout du client');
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