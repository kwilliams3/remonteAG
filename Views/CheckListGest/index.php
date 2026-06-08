<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalCheckLists = !empty($checkLists) ? count($checkLists) : 0;
$tachesRealisees = 0;
$tachesNonRealisees = 0;

if (!empty($checkLists)) {
    foreach ($checkLists as $check) {
        $statut = isset($check['statut']) ? trim($check['statut']) : '';
        if ($statut == 'Réalisé' || $statut == 'Realise') {
            $tachesRealisees++;
        } else {
            $tachesNonRealisees++;
        }
    }
}

// Compter par agence
$agences = array();
if (!empty($checkLists)) {
    foreach ($checkLists as $check) {
        $agence = isset($check['agence']) ? trim($check['agence']) : 'Non défini';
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

.checklist-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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

.actions-grid { display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px; align-items:center; }
.action-buttons-group { display:flex; gap:15px; flex-wrap:wrap; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:12px 20px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:5px; }
.btn-text { font-weight:600; font-size:13px; }
.add-checklist-btn { background:linear-gradient(135deg, var(--success), #27ae60); border:none; color:white; }
.add-checklist-btn:hover { color:white; }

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
.status-realise { background:var(--success-light); color:#13863c; }
.status-non-realise { background:var(--danger-light); color:#c0392b; }
.status-encours { background:var(--warning-light); color:#b36b00; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.cargo:hover { background:var(--info); border-color:var(--info); }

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

.checklist-item { margin-bottom:15px; padding:10px; background:white; border-radius:var(--radius); border:1px solid var(--gray-border); }
.checklist-label { display:flex; align-items:center; gap:10px; cursor:pointer; }
.checklist-label input { width:20px; height:20px; cursor:pointer; }
.checklist-label span { font-size:14px; color:var(--dark); }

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

/* Formulaire cargaisons */
.cargo-input-group { margin-bottom:15px; }
.cargo-input-group label { font-weight:600; font-size:13px; color:var(--dark); margin-bottom:5px; display:block; }

@media (max-width:768px) { 
    .actions-grid { flex-direction:column; align-items:stretch; }
    .action-buttons-group { flex-direction:column; }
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
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="checklist-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Checklist Gestionnaire
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-check-square-o"></i> GESTION DES CHECKLIST</h1>
        <p class="banner-subtitle">
            Suivi des tâches quotidiennes par gestionnaire
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-tasks" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalCheckLists; ?></div>
                    <div class="stat-label">Total tâches</div>
                </div>
            </div>
            <div class="stat-item stat-success">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $tachesRealisees; ?></div>
                    <div class="stat-label">Réalisées</div>
                </div>
            </div>
            <div class="stat-item stat-warning">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $tachesNonRealisees; ?></div>
                    <div class="stat-label">Non réalisées</div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($agences)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $i = 0;
            foreach ($agences as $agence => $count): 
                if ($i++ >= 4) break;
                $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12'];
                $color = $colors[($i-1) % 4];
            ?>
            <div class="stat-item">
                <i class="fa fa-building" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars(substr($agence, 0, 20)); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <div class="action-buttons-group">
                <a href="<?= App::url('CheckListGestionnaire.SuiviCargaisons') ?>" class="modern-action-btn">
                    <i class="fa fa-ship btn-icon" style="color:var(--primary);"></i>
                    <span class="btn-text">Suivi Cargaisons</span>
                </a>
                <a href="#" class="modern-action-btn add-checklist-btn AddCheckListGest">
                    <i class="fa fa-plus btn-icon"></i>
                    <span class="btn-text">Ajouter</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label" style="display:block; margin-bottom:5px;">
                    <i class="fa fa-search"></i> Rechercher une tâche
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-checklist" class="search-input" 
                               placeholder="Rechercher par tâche, agence, utilisateur..."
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

    <!-- Table des checklists -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des tâches de la journée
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
                        <th>Tâche</th>
                        <th>Agence</th>
                        <th>Statut</th>
                        <th>Utilisateur</th>
                        <th>Champ 1</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($checkLists)): ?>
                        <?php foreach ($checkLists as $check): 
                            $dateEntree = '';
                            if (!empty($check['dateEntree'])) {
                                if (is_object($check['dateEntree'])) {
                                    $dateEntree = $check['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($check['dateEntree']));
                                }
                            }
                            $statusText = isset($check['statut']) ? $check['statut'] : 'Non réalisé';
                            $statusClass = ($statusText == 'Réalisé' || $statusText == 'Realise') ? 'status-realise' : 'status-non-realise';
                            
                            $privileges = 'Administrateur,Controleur';
                            $showCargo = (in_array($user['privilege'], explode(',', $privileges)) && 
                                          isset($check['module']) && $check['module'] == 'Oui' && 
                                          trim($check['designationModule']) == 'Suivi des cargaisons');
                        ?>
                            <tr>
                                <td class="center"><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($check['tache']); ?></strong></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($check['agence']); ?></span></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($statusText); ?></span></td>
                                <td><?php echo htmlspecialchars($check['login']); ?></td>
                                <td class="center">—</td>
                                <td class="center">
                                    <?php if($showCargo): ?>
                                    <div class="action-group">
                                        <a class="action-btn cargo SuiviCargaisonTacheCheckGest" href="#" data-id="<?php echo $check['id']; ?>" data-agence="<?php echo $check['idAgence']; ?>" title="Suivi cargaisons">
                                            <i class="fa fa-ship"></i>
                                        </a>
                                    </div>
                                    <?php else: ?>
                                    —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-check-square-o"></i>
                                    <h4>Aucune tâche</h4>
                                    <p>Aucune tâche n'a été trouvée</p>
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

<!-- MODAL AJOUT CHECKLIST -->
<div id="modalAddCheckListGest" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Nouvelle checklist</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.CheckListGestionnaire.addCheckListGest') ?>" method="POST" id="form-AddCheckListGest">
                    <label class="modern-form-label"><i class="fa fa-list"></i> Liste des tâches</label>
                    <?php if (!empty($taches)): ?>
                        <?php 
                        $compteur = 0;
                        for($i = 0; $i < sizeof($taches); $i++): 
                            $compteur++;
                        ?>
                            <div class="checklist-item">
                                <label class="checklist-label">
                                    <input type="checkbox" id="tachesGest<?php echo $compteur; ?>" name="tachesGest<?php echo $compteur; ?>" value="Oui">
                                    <input type="hidden" name="valeurGest<?php echo $compteur; ?>" value="<?php echo $taches[$i]['id']; ?>">
                                    <span><?php echo htmlspecialchars($taches[$i]['designation']); ?></span>
                                </label>
                            </div>
                        <?php endfor; ?>
                        <input type="hidden" name="compteurGest" value="<?php echo $compteur + 1; ?>">
                    <?php else: ?>
                        <div class="alert alert-warning">Aucune tâche disponible</div>
                    <?php endif; ?>
                    <div class="text-right" style="margin-top:20px;">
                        <button type="submit" class="btn-modern btn-modern-success">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterTacheGest modern-loader" style="display:none;">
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

<!-- MODAL SUIVI CARGAISONS -->
<div id="modalSuiviCargaisonCheckListGest" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-ship"></i> Suivi des cargaisons</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.CheckListGestionnaire.suiviCargaisonCheckListGest') ?>" method="POST" id="form-suiviCargaisonCheckListGest">
                    <input type="hidden" name="idCheckListGest" id="idCheckListGest">
                    <input type="hidden" name="idCheckListGestAg" id="idCheckListGestAg">
                    
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-cube"></i> Cargaisons Ciment</label>
                        <input type="number" class="modern-form-control cimentTacheGest" id="cimentTacheGest" name="cimentTacheGest" placeholder="Nombre de cargaisons de ciment">
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-cube"></i> Cargaisons Fer</label>
                        <input type="number" class="modern-form-control fersTacheGest" id="fersTacheGest" name="fersTacheGest" placeholder="Nombre de cargaisons de fer">
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-cube"></i> Cargaisons Tôles</label>
                        <input type="number" class="modern-form-control tolesTacheGest" id="tolesTacheGest" name="tolesTacheGest" placeholder="Nombre de cargaisons de tôles">
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-cube"></i> Cargaisons Autres</label>
                        <input type="number" class="modern-form-control AutresTacheGest" id="AutresTacheGest" name="AutresTacheGest" placeholder="Nombre de cargaisons d'autres articles">
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-cube"></i> Cargaisons Divers</label>
                        <input type="number" class="modern-form-control DiversTacheGest" id="DiversTacheGest" name="DiversTacheGest" placeholder="Nombre de cargaisons d'articles divers">
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-calculator"></i> Total Cargaisons</label>
                        <input type="text" class="modern-form-control TotalTacheGest" id="TotalTacheGest" name="TotalTacheGest" placeholder="Total" readonly>
                    </div>
                    <div class="cargo-input-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observations</label>
                        <textarea class="modern-form-control" id="observationsCheckListGest" name="observationsCheckListGest" placeholder="Observations" rows="3"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterTacheChecklistGest modern-loader" style="display:none;">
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

<script>
$(document).ready(function() {
    var $rows = $('#table-body tr');
    var totalRows = $rows.filter(function() { return $(this).find('td').length > 1; }).length;
    var itemsPerPage = 10;
    var currentPage = 1;
    
    // Calcul automatique du total des cargaisons
    function calculateTotal() {
        var ciment = parseInt($('#cimentTacheGest').val()) || 0;
        var fers = parseInt($('#fersTacheGest').val()) || 0;
        var toles = parseInt($('#tolesTacheGest').val()) || 0;
        var autres = parseInt($('#AutresTacheGest').val()) || 0;
        var divers = parseInt($('#DiversTacheGest').val()) || 0;
        var total = ciment + fers + toles + autres + divers;
        $('#TotalTacheGest').val(total);
    }
    
    $('#cimentTacheGest, #fersTacheGest, #tolesTacheGest, #AutresTacheGest, #DiversTacheGest').on('keyup change', function() {
        calculateTotal();
    });
    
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
        
        $('#result-count').html(' (' + visibleCount + ' tâche' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-checklist').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var tache = $row.find('td:eq(1)').text().toLowerCase();
                var agence = $row.find('td:eq(2)').text().toLowerCase();
                var user = $row.find('td:eq(4)').text().toLowerCase();
                
                if (tache.indexOf(searchTerm) !== -1 || agence.indexOf(searchTerm) !== -1 || user.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune tâche ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 tâche)');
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
    
    $('#search-checklist').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Ajouter une checklist
    $('.AddCheckListGest').click(function(e) {
        e.preventDefault();
        $('#modalAddCheckListGest').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-AddCheckListGest').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterTacheGest').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterTacheGest').hide();
                $('#modalAddCheckListGest').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterTacheGest').hide();
                alert('Erreur lors de l\'enregistrement');
            }
        });
    });
    
    // Suivi cargaisons
    $('.SuiviCargaisonTacheCheckGest').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var agence = $(this).data('agence');
        
        $('#idCheckListGest').val(id);
        $('#idCheckListGestAg').val(agence);
        $('#modalSuiviCargaisonCheckListGest').modal('show');
    });
    
    // Formulaire suivi cargaisons
    $('#form-suiviCargaisonCheckListGest').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterTacheChecklistGest').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterTacheChecklistGest').hide();
                $('#modalSuiviCargaisonCheckListGest').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterTacheChecklistGest').hide();
                alert('Erreur lors de l\'enregistrement');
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