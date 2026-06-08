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
$totalIncidents = !empty($AutreIncidents) ? count($AutreIncidents) : 0;
$incidentsEnCours = 0;
$incidentsTermine = 0;
$incidentsAnnule = 0;
$incidentsAvecObsSCE = 0;
$incidentsAvecObsSup = 0;

if (!empty($AutreIncidents)) {
    foreach ($AutreIncidents as $incident) {
        $statut = isset($incident['statut']) ? trim($incident['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En Cours       ') $incidentsEnCours++;
        elseif ($statut == 'Termine' || $statut == 'Terminé') $incidentsTermine++;
        elseif ($statut == 'Annule' || $statut == 'Annulé') $incidentsAnnule++;
        
        if (!empty($incident['observationPlus'])) $incidentsAvecObsSCE++;
        if (!empty($incident['observationSup'])) $incidentsAvecObsSup++;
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

.incidents-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.legend-info { display:flex; flex-wrap:wrap; gap:15px; margin-top:10px; padding-top:10px; border-top:1px solid var(--gray-border); }
.legend-item { display:flex; align-items:center; gap:8px; font-size:12px; }
.legend-color { width:16px; height:16px; border-radius:4px; }
.legend-color.vert { background:var(--success-light); border-left:3px solid var(--success); }
.legend-color.bleu { background:var(--info-light); border-left:3px solid var(--info); }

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
.add-incident-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-incident-btn:hover { color:white; }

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
.action-btn.edit:hover { background:var(--orange); border-color:var(--orange); }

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
    #dynamic-table { min-width:900px; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="incidents-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Autres incidents
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-exclamation-triangle"></i> AUTRES INCIDENTS</h1>
        <p class="banner-subtitle">
            Gestion des incidents • Suivi des observations par service
        </p>
        
        <div class="legend-info">
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE CONCERNÉ</span>
            </div>
            <div class="legend-item">
                <span class="legend-color bleu"></span>
                <span>BLEU : Modifications SCE COMMERCIAL (Superviseur)</span>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-list" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalIncidents; ?></div>
                    <div class="stat-label">Total incidents</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $incidentsEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $incidentsTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $incidentsAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item">
                <i class="fa fa-file-text-o" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $incidentsAvecObsSCE; ?></div>
                    <div class="stat-label">Avec obs. SCE</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-file-text-o" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo $incidentsAvecObsSup; ?></div>
                    <div class="stat-label">Avec obs. Superviseur</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('AutresIncidents.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Incidents archivés</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,AutresSce,Ld Alimentaire,ChefLigne,Commercial';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-incident-btn ajouterAutres">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvel incident</span>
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
                        <input type="text" id="search-incident" class="search-input" 
                               placeholder="Rechercher par problème, service, agence..."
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

    <!-- Table des incidents -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des autres incidents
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
                        <th>Problème</th>
                        <th>Actions</th>
                        <th>Services</th>
                        <th>Observation</th>
                        <th>Agence / User</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($AutreIncidents)): ?>
                        <?php foreach ($AutreIncidents as $incident): 
                            $rowClass = '';
                            if(!empty($incident['observationPlus'])) $rowClass = 'row-success';
                            elseif(!empty($incident['observationSup'])) $rowClass = 'row-info';
                            
                            $statusText = isset($incident['statut']) ? trim($incident['statut']) : 'En cours';
                            if($statusText == 'En Cours       ') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $dateEntree = '';
                            if (!empty($incident['dateEntree'])) {
                                if (is_object($incident['dateEntree'])) {
                                    $dateEntree = $incident['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($incident['dateEntree']));
                                }
                            }
                            
                            $privilegesObs = 'Administrateur,AutresSce,Logistique,Achat,GestionStock,Exploitation';
                            $privilegesSup = 'Commercial,Administrateur,Superviseur';
                            $privilegesAgence = 'Administrateur,Agence,Ld Alimentaire';
                            $privilegesStatut = 'Commercial,Administrateur';
                            $canAddObs = in_array($user['privilege'], explode(',', $privilegesObs));
                            $canAddSup = in_array($user['privilege'], explode(',', $privilegesSup));
                            $canEditAgence = in_array($user['privilege'], explode(',', $privilegesAgence)) && empty($incident['observationPlus']) && empty($incident['observationSup']);
                            $canCancelAgence = in_array($user['privilege'], explode(',', $privilegesAgence)) && empty($incident['observationPlus']) && empty($incident['observationSup']);
                            $canChangeStatut = in_array($user['privilege'], explode(',', $privilegesStatut)) && (trim($incident['statut']) == 'En cours' || trim($incident['statut']) == 'En Cours       ' || empty($incident['statut']));
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center"><?php echo htmlspecialchars(substr($incident['probleme'], 0, 80)) . (strlen($incident['probleme']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($incident['actions'], 0, 80)) . (strlen($incident['actions']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($incident['service'], 0, 80)) . (strlen($incident['service']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($incident['observationPlus'], 0, 80)) . (strlen($incident['observationPlus']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($incident['agence']) . '/' . htmlspecialchars($incident['login']); ?></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsAutresIncident" href="#" data-url="<?= App::url('ajax.autresIncidents.detailAutresIncident') ?>" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <?php if($canAddObs): ?>
                                        <a class="action-btn success miseJourAutresIncident" href="#" data-url="<?= App::url('ajax.autresIncidents.miseJourAutresIncident') ?>" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Observation SCE">
                                            <i class="fa fa-file-signature"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($canAddSup): ?>
                                        <a class="action-btn info miseJourAutresIncidentSup" href="#" data-url="<?= App::url('ajax.autresIncidents.miseJourAutresIncidentSup') ?>" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Observation Superviseur">
                                            <i class="fa fa-file-text"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($canEditAgence): ?>
                                        <a class="action-btn edit miseJourIncidentsAgence" href="#" data-url="<?= App::url('ajax.autresIncidents.miseJourIncidentsAgence') ?>" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($canCancelAgence): ?>
                                        <a class="action-btn danger statutAgenceIncidents" href="#" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Annuler">
                                            <i class="fa fa-exclamation-triangle"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($canChangeStatut): ?>
                                        <a class="action-btn purple statutAutresIncident" href="#" data-url="<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>" data-id="<?php echo $incident['idAutreIncident']; ?>" title="Changer statut">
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
                                    <i class="fa fa-exclamation-triangle"></i>
                                    <h4>Aucun incident</h4>
                                    <p>Aucun autre incident n'a été trouvé</p>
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
<div id="modal-DetailsAutresIncident" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'incident</h5>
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

<!-- MODAL OBSERVATION SCE -->
<div id="modal-MiseJourAutresIncident" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-pencil"></i> Ajouter une observation (SCE)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObs" class="chargerDetailsObs"></div>
                <div id="loaderObs" class="modern-loader" style="display:none;">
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

<!-- MODAL OBSERVATION SUPERVISEUR -->
<div id="modal-MiseJourAutresIncidentSup" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text"></i> Ajouter une observation (Superviseur)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsSup" class="chargerDetailsObsSup"></div>
                <div id="loaderObsSup" class="modern-loader" style="display:none;">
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

<!-- MODAL MODIFICATION AGENCE -->
<div id="modal-MiseJourIncidentsAgence" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Modifier l'incident</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerAgence" class="chargerDetailsAgence"></div>
                <div id="loaderAgence" class="modern-loader" style="display:none;">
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

<!-- MODAL AJOUT INCIDENT -->
<div id="modal-AjouterAutres" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un incident</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.autresIncidents.ajouterAutres') ?>" id="form-ajouterAutres">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-bug"></i> Problème</label>
                        <textarea class="modern-form-control" id="pbAutreInc1" name="pbAutreInc1" placeholder="Description du problème" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tasks"></i> Actions</label>
                        <textarea class="modern-form-control" id="actionAutreInc1" name="actionsAutreInc1" placeholder="Description de l'action" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Type d'incident</label>
                        <select class="modern-form-control" id="typeIncident" name="typeIncident" required>
                            <option value="">Choisir le type d'incident</option>
                            <option value="Personnel">Personnel</option>
                            <option value="Deratisation">Dératisation</option>
                            <option value="Application Bancaire">Application Bancaire</option>
                            <option value="Carte Sorepco">Carte Sorepco</option>
                            <option value="Sanitaire">Sanitaire</option>
                            <option value="Ameublement">Ameublement</option>
                            <option value="Reclamation Client">Réclamation Client</option>
                            <option value="Consommables">Consommables</option>
                            <option value="Informatique">Informatique</option>
                            <option value="Autres">Autres</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-building"></i> Service concerné</label>
                        <select class="modern-form-control" id="serviceAutreInc1" name="serviceAutreInc1" required>
                            <option value="">Choisir le service</option>
                            <option value="MOYENS GENERAUX">MOYENS GENERAUX</option>
                            <option value="REX">REX</option>
                            <option value="SCE INFO">SCE INFO</option>
                            <option value="SCE ACHAT">SCE ACHAT</option>
                            <option value="SCE CCIAL ET MKT">SCE CCIAL ET MKT</option>
                            <option value="SCE CONTROLE DE GESTION">SCE CONTROLE DE GESTION</option>
                            <option value="SCE CONTROLE ET AUDIT">SCE CONTROLE ET AUDIT</option>
                            <option value="SCE GESTION STOCK">SCE GESTION STOCK</option>
                            <option value="SCE JURIDIQUE">SCE JURIDIQUE</option>
                            <option value="SCE LOGISTIQUE">SCE LOGISTIQUE</option>
                            <option value="SCE RH">SCE RH</option>
                            <option value="SCE TECHNIQUE">SCE TECHNIQUE</option>
                            <option value="CMIC">CMIC</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-hashtag"></i> Numéro DS</label>
                        <input type="text" class="modern-form-control" id="numDSAutreInc1" name="numDSAutreInc1" placeholder="Entrer le numéro de la DS">
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar"></i> Délai</label>
                        <input type="date" class="modern-form-control" id="delaiAutreInc1" name="delaiAutreInc1">
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control" id="observationAutreInc1" name="observationAutreInc1" placeholder="Description" rows="3"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegister modern-loader" style="display:none;">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p>Enregistrement en cours...</p>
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
<div id="modalStatutAutresInc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>" id="form-statutAutresInc">
                    <input type="hidden" class="idAutreIncident" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous changer le statut de cet incident ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursAutres" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineAutres" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleAutres" value="Annule" class="btn-modern btn-modern-danger">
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

<!-- MODAL ANNULATION AGENCE -->
<div id="modalStatutAgenceAutresInc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-ban"></i> Annulation de l'incident</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>" id="form-annulationAutresInc">
                    <input type="hidden" class="idAutreIncident" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--danger);"></i>
                        Voulez-vous vraiment annuler cet incident ?
                    </p>
                    <div class="text-center">
                        <button type="button" id="btnAnnuleAutres1" value="Annule" class="btn-modern btn-modern-danger">
                            <i class="fa fa-ban"></i> Confirmer l'annulation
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
        
        $('#result-count').html(' (' + visibleCount + ' incident' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-incident').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var probleme = $row.find('td:eq(1)').text().toLowerCase();
                var service = $row.find('td:eq(3)').text().toLowerCase();
                var agence = $row.find('td:eq(5)').text().toLowerCase();
                
                if (probleme.indexOf(searchTerm) !== -1 || 
                    service.indexOf(searchTerm) !== -1 || 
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun incident ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 incident)');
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
    
    $('#search-incident').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails
    $('.detailsAutresIncident').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#charger').html('');
        $('#loader').show();
        $('#modal-DetailsAutresIncident').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loader').hide(); $('#charger').html(data); },
            error: function() { $('#loader').hide(); $('#charger').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation SCE
    $('.miseJourAutresIncident').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourAutresIncident').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Superviseur
    $('.miseJourAutresIncidentSup').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObsSup').html('');
        $('#loaderObsSup').show();
        $('#modal-MiseJourAutresIncidentSup').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObsSup').hide(); $('#chargerObsSup').html(data); },
            error: function() { $('#loaderObsSup').hide(); $('#chargerObsSup').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Modification Agence
    $('.miseJourIncidentsAgence').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerAgence').html('');
        $('#loaderAgence').show();
        $('#modal-MiseJourIncidentsAgence').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderAgence').hide(); $('#chargerAgence').html(data); },
            error: function() { $('#loaderAgence').hide(); $('#chargerAgence').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Ajout incident
    $('.ajouterAutres').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterAutres').modal('show');
    });
    
    // Formulaire ajout
    $('#form-ajouterAutres').submit(function(e) {
        e.preventDefault();
        $('.loaderRegister').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegister').hide();
                $('#modal-AjouterAutres').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegister').hide();
                alert('Erreur lors de l\'ajout');
            }
        });
    });
    
    // Changement statut
    $('#btnEnCoursAutres, #btnTermineAutres, #btnAnnuleAutres').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutAutresInc .idAutreIncident').val();
        
        $.ajax({
            url: '<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutAutresInc').modal('hide');
                location.reload();
            },
            error: function() { alert('Erreur'); }
        });
    });
    
    $('.statutAutresIncident').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutAutresInc .idAutreIncident').val(id);
        $('#modalStatutAutresInc').modal('show');
    });
    
    // Annulation agence
    $('#btnAnnuleAutres1').click(function() {
        var id = $('#modalStatutAgenceAutresInc .idAutreIncident').val();
        
        $.ajax({
            url: '<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>',
            type: 'POST',
            data: {id: id, statut: 'Annule'},
            success: function() {
                $('#modalStatutAgenceAutresInc').modal('hide');
                location.reload();
            },
            error: function() { alert('Erreur'); }
        });
    });
    
    $('.statutAgenceIncidents').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutAgenceAutresInc .idAutreIncident').val(id);
        $('#modalStatutAgenceAutresInc').modal('show');
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>