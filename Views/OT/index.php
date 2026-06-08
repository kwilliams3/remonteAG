<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

// Statistiques générales
$totalOTs = !empty($Ots) ? count($Ots) : 0;
$otsEnCours = 0;
$otsTermine = 0;
$otsAnnule = 0;

if (!empty($Ots)) {
    foreach ($Ots as $ot) {
        $statut = isset($ot['statut']) ? trim($ot['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En Cours       ' || $statut == 'En Cours') {
            $otsEnCours++;
        } elseif ($statut == 'Termine' || $statut == 'Terminé') {
            $otsTermine++;
        } elseif ($statut == 'Annule' || $statut == 'Annulé') {
            $otsAnnule++;
        }
    }
}
?>

<!-- FONT AWESOME 4.5.0 LOCAL -->
<link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css">

<!-- FONT AWESOME 6 (pour fa-reply-all) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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

.ot-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.add-ot-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-ot-btn:hover { color:white; }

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
.action-btn.primary:hover { background:var(--primary); border-color:var(--primary); }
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
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="ot-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Ordres de Travail
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-tasks"></i> ORDRES DE TRAVAIL (OT)</h1>
        <p class="banner-subtitle">
            Gestion et suivi des ordres de travail • Pilotage des actions
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-tasks" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-ots"><?php echo $totalOTs; ?></div>
                    <div class="stat-label">Total OT</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $otsEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $otsTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $otsAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('OT.allReponses') ?>" class="modern-action-btn">
                <i class="fa fa-reply-all btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Toutes les réponses</span>
                <span class="btn-subtext">Voir toutes les réponses</span>
            </a>
            <a href="<?= App::url('OT.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">OT archivés</span>
            </a>
            <?php
            $privileges = 'Commercial,Administrateur,ChefLigne';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-ot-btn ajouterSuiviOT">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvel OT</span>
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
                        <input type="text" id="search-ot" class="search-input" 
                               placeholder="Rechercher par rubrique, numDS, pilotes..."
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

    <!-- Table des OT -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des ordres de travail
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
                        <th>Date création</th>
                        <th>Période<br><small>Début / Fin</small></th>
                        <th>Rubrique</th>
                        <th>NumDS</th>
                        <th>Pilotes</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($Ots)): ?>
                        <?php foreach ($Ots as $ot): 
                            $piece = "http://192.168.0.13:8088/IncidentsAG2/DocOT/".$ot['pieceJointes'];
                            
                            $statusText = isset($ot['statut']) ? trim($ot['statut']) : 'En cours';
                            if($statusText == 'En Cours       ' || $statusText == 'En Cours') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $dateEntree = '';
                            if (!empty($ot['dateEntree'])) {
                                if (is_object($ot['dateEntree'])) {
                                    $dateEntree = $ot['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($ot['dateEntree']));
                                }
                            }
                            
                            $dateDebut = '';
                            $dateFin = '';
                            if (!empty($ot['dateDebut'])) {
                                if (is_object($ot['dateDebut'])) {
                                    $dateDebut = $ot['dateDebut']->format('d-m-Y');
                                } else {
                                    $dateDebut = date('d-m-Y', strtotime($ot['dateDebut']));
                                }
                            }
                            if (!empty($ot['dateFin'])) {
                                if (is_object($ot['dateFin'])) {
                                    $dateFin = $ot['dateFin']->format('d-m-Y');
                                } else {
                                    $dateFin = date('d-m-Y', strtotime($ot['dateFin']));
                                }
                            }
                            
                            $description = isset($ot['description']) ? htmlspecialchars(substr($ot['description'], 0, 35)) : '';
                            
                            $privilegesAgenceTest = 'Administrateur,Agence';
                            $privilegesAgence = 'Administrateur,Agence,Commerciaux';
                            $privilegesCommercial = 'Administrateur,Commercial';
                            $privilegesChefLigne = 'Administrateur,ChefLigne';
                            $privilegesProspecteur = 'Administrateur,Prospecteur';
                            $privilegesStatut = 'Commercial,Administrateur,ChefLigne';
                            
                            $showObsAgenceTest = (in_array($user['privilege'], explode(',', $privilegesAgenceTest)) && ($statusText == 'En cours' || empty($statusText)));
                            $showObsAgence = (in_array($user['privilege'], explode(',', $privilegesAgence)) && ($statusText == 'En cours' || empty($statusText)));
                            $showMiseJourCcial = (in_array($user['privilege'], explode(',', $privilegesCommercial)) && (empty($ot['observation']) || empty($ot['commentaires'])));
                            $showMiseJourChefLigne = (in_array($user['privilege'], explode(',', $privilegesChefLigne)) && ($statusText == 'En cours' || empty($statusText)));
                            $showReponsesOT = (in_array($user['privilege'], explode(',', $privilegesProspecteur)) && ($statusText == 'En cours' || empty($statusText)));
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesStatut)) && ($statusText == 'En cours' || empty($statusText)));
                        ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center">
                                    <strong><?php echo $dateDebut; ?></strong><br>
                                    <small class="text-muted"><?php echo $dateFin; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($ot['rubrique']); ?></td>
                                <td><?php echo htmlspecialchars($ot['numDS']); ?></td>
                                <td><?php echo htmlspecialchars($ot['pilotes']); ?></td>
                                <td><?php echo $description . (strlen($description) >= 35 ? '...' : ''); ?></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsSuiviOT" href="#" data-url="<?= App::url('ajax.OT.detailsSuiviOT') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <?php if(!empty($ot['pieceJointes'])): ?>
                                        <a class="action-btn upload" href="<?= $piece; ?>" download="<?= $ot['pieceJointes']; ?>" target="_blank" title="Télécharger pièce jointe">
                                            <i class="fa fa-paperclip"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showObsAgenceTest): ?>
                                        <a class="action-btn success obsOTAgenceTest" href="#" data-url="<?= App::url('ajax.OT.obsOTAgenceTest') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Faire les tests">
                                            <i class="fa fa-flask"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showObsAgence): ?>
                                        <a class="action-btn success obsOTAgence" href="#" data-url="<?= App::url('ajax.OT.obsOTAgence') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Observation agence">
                                            <i class="fa fa-file-text"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showMiseJourCcial): ?>
                                        <a class="action-btn warning miseJourOtCcial2" href="#" data-url="<?= App::url('ajax.OT.miseJourOtCcial2') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Mise à jour commercial">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showMiseJourChefLigne): ?>
                                        <a class="action-btn warning miseJourOTChefLigne" href="#" data-url="<?= App::url('ajax.OT.miseJourOTChefLigne') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Observation chef de ligne">
                                            <i class="fa fa-user-tie"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showReponsesOT): ?>
                                        <a class="action-btn primary reponsesOT" href="#" data-url="<?= App::url('ajax.OT.reponsesOTCcial') ?>" data-id="<?php echo $ot['idOT']; ?>" title="Réponses des agences">
                                            <i class="fas fa-reply-all"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showStatut): ?>
                                        <a class="action-btn purple statutOT" href="#" data-id="<?php echo $ot['idOT']; ?>" title="Changer le statut">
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
                                    <i class="fa fa-tasks"></i>
                                    <h4>Aucun ordre de travail</h4>
                                    <p>Aucun ordre de travail n'a été trouvé</p>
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
<div id="modal-DetailsSuiviOT" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'ordre de travail</h5>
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

<!-- MODAL RÉPONSES OT COMMERCIAL -->
<div id="modal-ReponsesOTCcial" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fas fa-reply-all"></i> Réponses OT Commercial</h5>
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

<!-- MODAL MISE À JOUR OT -->
<div id="modal-MiseJourOT" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Mise à jour de l'OT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsMise" class="chargerDetailsObs"></div>
                <div id="loaderObsMise" class="modern-loader" style="display:none;">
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

<!-- MODAL RÉPONSE OT -->
<div id="modal-MiseJourReponseOT" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-reply"></i> Réponse à l'OT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsRepOT" class="chargerDetailsObsRepOT"></div>
                <div id="loaderObsRepOT" class="modern-loader" style="display:none;">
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

<!-- MODAL AJOUT OBSERVATION AGENCE -->
<div id="modal-AjouterObsAgenceOT" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-building"></i> Réponse agence</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.OT.obsOTAgence') ?>" id="form-obsOTAgence">
                    <input type="hidden" class="idOT" name="idOT" id="idOT" />
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-shipping-fast"></i> Quantité départ</label>
                        <input type="text" class="modern-form-control" id="qtiteDepart" name="qtiteDepart" placeholder="Quantité départ" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-check-circle"></i> Quantité arrivée</label>
                        <input type="text" class="modern-form-control" id="qtiteArrivee" name="qtiteArrivee" placeholder="Quantité arrivée" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-paperclip"></i> Pièce jointe</label>
                        <input type="file" class="modern-form-control" id="pieceJointeOTAg" name="pieceJointeOTAg">
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterOT modern-loader" style="display:none;">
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

<!-- MODAL AJOUT OT -->
<div id="modal-AjouterSuiviOT" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Nouvel ordre de travail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.OT.ajouterSuiviOT') ?>" id="form-ajouterSuiviOT" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar"></i> Date de début</label>
                        <input type="date" class="modern-form-control" id="dateDebutOT" name="dateDebutOT" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar-check"></i> Date de fin</label>
                        <input type="date" class="modern-form-control" id="dateFinOT" name="dateFinOT" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-hashtag"></i> Numéro OT</label>
                        <input type="text" class="modern-form-control" id="numOT" name="numOT" placeholder="Numéro de l'OT" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Rubrique</label>
                        <select class="modern-form-control" id="rubriqueOT" name="rubriqueOT" required>
                            <option value="">Choisir la rubrique</option>
                            <option value="Relance client">Relance client</option>
                            <option value="Commercialisation">Commercialisation</option>
                            <option value="Prospection">Prospection</option>
                            <option value="Exposition">Exposition</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-users"></i> Pilotes</label>
                        <select class="modern-form-control" id="piloteOT" name="piloteOT" required>
                            <option value="">Choisir le pilote</option>
                            <option value="Chef Ligne">Chef Ligne</option>
                            <option value="Chef Agence">Chef Agence</option>
                            <option value="Vendeur">Vendeur</option>
                            <option value="Hotesse">Hotesse</option>
                            <option value="Team B2R Agence">Team B2R Agence</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-eye"></i> Superviseur</label>
                        <select class="modern-form-control" id="superviseurOT" name="superviseurOT" required>
                            <option value="">Choisir le Superviseur</option>
                            <option value="Superviseur Vente">Superviseur Vente</option>
                            <option value="Direction Generale">Direction Générale</option>
                            <option value="Chef Ligne">Chef Ligne</option>
                            <option value="REX">REX</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-user"></i> Nom du superviseur</label>
                        <input type="text" class="modern-form-control" id="nomSuperviseur" name="nomSuperviseur" placeholder="Nom du superviseur" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-text"></i> Numéro DS</label>
                        <input type="text" class="modern-form-control" id="numDSOT" name="numDSOT" placeholder="Numéro DS" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-barcode"></i> Numéro lot</label>
                        <select class="modern-form-control" id="numeroLot" name="numeroLot">
                            <option value="">Sélectionner le numéro du lot</option>
                            <?php if (!empty($lotArts)): ?>
                                <?php foreach ($lotArts as $lot): ?>
                                    <option value="<?= htmlspecialchars($lot['lotArt']); ?>"><?= htmlspecialchars($lot['lotArt']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-align-left"></i> Description</label>
                        <textarea class="modern-form-control" id="descriptionOT" name="descriptionOT" placeholder="Description de l'OT" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-bullseye"></i> But de l'OT</label>
                        <textarea class="modern-form-control" id="butOT" name="butOT" placeholder="But de l'ordre de travail" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-paperclip"></i> Pièces jointes</label>
                        <input type="file" class="modern-form-control" id="pieceJointeOT" name="pieceJointeOT">
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterOT modern-loader" style="display:none;">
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
<div id="modalStatutOT" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.OT.statutOT') ?>" id="form-statutOT">
                    <input type="hidden" class="idOT" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous vraiment changer le statut de cet ordre de travail ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursOT" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineOT" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleOT" value="Annule" class="btn-modern btn-modern-danger">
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
        
        $('#result-count').html(' (' + visibleCount + ' OT' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-ot').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var rubrique = $row.find('td:eq(2)').text().toLowerCase();
                var numDS = $row.find('td:eq(3)').text().toLowerCase();
                var pilotes = $row.find('td:eq(4)').text().toLowerCase();
                
                if (rubrique.indexOf(searchTerm) !== -1 || 
                    numDS.indexOf(searchTerm) !== -1 || 
                    pilotes.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun OT ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 OT)');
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
            var statutText = $row.find('td:eq(5)').text().trim().toLowerCase();
            if (statutText === 'en cours') enCours++;
            else if (statutText === 'termine' || statutText === 'terminé') termine++;
            else if (statutText === 'annule' || statutText === 'annulé') annule++;
        });
        $('.stat-item:eq(1) .stat-value').text(enCours);
        $('.stat-item:eq(2) .stat-value').text(termine);
        $('.stat-item:eq(3) .stat-value').text(annule);
    });
    
    $('#btn-clear-search').click(function() {
        location.reload();
    });
    
    $('#search-ot').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Événements pour les modales
    $('.detailsSuiviOT').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#charger').html('');
        $('#loader').show();
        $('#modal-DetailsSuiviOT').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loader').hide(); $('#charger').html(data); },
            error: function() { $('#loader').hide(); $('#charger').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.obsOTAgenceTest, .miseJourOtCcial2, .miseJourOTChefLigne').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourOT').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.obsOTAgence').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObsRepOT').html('');
        $('#loaderObsRepOT').show();
        $('#modal-MiseJourReponseOT').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObsRepOT').hide(); $('#chargerObsRepOT').html(data); },
            error: function() { $('#loaderObsRepOT').hide(); $('#chargerObsRepOT').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.reponsesOT').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-ReponsesOTCcial').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.statutOT').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutOT .idOT').val(id);
        $('#modalStatutOT').modal('show');
    });
    
    $('.ajouterSuiviOT').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterSuiviOT').modal('show');
    });
    
    // Changement de statut
    $('#btnEnCoursOT, #btnTermineOT, #btnAnnuleOT').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutOT .idOT').val();
        
        $.ajax({
            url: '<?= App::url('ajax.OT.statutOT') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutOT').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors du changement de statut');
            }
        });
    });
    
    // Formulaire d'ajout avec gestion des fichiers
    $('#form-ajouterSuiviOT').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterOT').show();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterOT').hide();
                $('#modal-AjouterSuiviOT').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterOT').hide();
                alert('Erreur lors de l\'ajout');
            }
        });
    });
    
    // Formulaire observation agence
    $('#form-obsOTAgence').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterOT').show();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterOT').hide();
                $('#modal-AjouterObsAgenceOT').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterOT').hide();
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