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
$totalPacks = !empty($packs) ? count($packs) : 0;
$packsValides = 0;
$packsNonValides = 0;
$packsEnAttente = 0;
$packsEnCours = 0;
$packsTermine = 0;
$packsAnnule = 0;

if (!empty($packs)) {
    foreach ($packs as $pack) {
        // Validation achat
        $detailVal = explode(" ", $pack['validationAchat']);
        if (isset($detailVal[0])) {
            if ($detailVal[0] == 'Oui') $packsValides++;
            elseif ($detailVal[0] == 'Non') $packsNonValides++;
            else $packsEnAttente++;
        } else {
            $packsEnAttente++;
        }
        
        // Statut
        $statut = isset($pack['statut']) ? trim($pack['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En cours  ') $packsEnCours++;
        elseif ($statut == 'Termine' || $statut == 'Terminé') $packsTermine++;
        elseif ($statut == 'Annule' || $statut == 'Annulé') $packsAnnule++;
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

.packs-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.stat-success { background:var(--success-light); border-left:4px solid var(--success); }
.stat-success .stat-value { color:var(--success); }
.stat-danger { background:var(--danger-light); border-left:4px solid var(--danger); }
.stat-danger .stat-value { color:var(--danger); }
.stat-warning { background:var(--warning-light); border-left:4px solid var(--warning); }
.stat-warning .stat-value { color:var(--warning); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-pack-btn { background:linear-gradient(135deg, var(--success), #27ae60); border:none; color:white; }
.add-pack-btn:hover { color:white; }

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
.row-danger { background:var(--danger-light); border-left:4px solid var(--danger); }

/* Badges */
.status-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.status-encours { background:var(--warning-light); color:#b36b00; }
.status-termine { background:var(--success-light); color:#13863c; }
.status-annule { background:var(--danger-light); color:#c0392b; }
.validation-badge { display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; }
.validation-badge.oui { background:var(--success-light); color:#13863c; }
.validation-badge.non { background:var(--danger-light); color:#c0392b; }
.validation-badge.attente { background:var(--warning-light); color:#b36b00; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }
.action-btn.success:hover { background:var(--success); border-color:var(--success); }
.action-btn.warning:hover { background:var(--warning); border-color:var(--warning); }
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
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="packs-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Packs
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-cubes"></i> PROPOSITIONS DE PACKS</h1>
        <p class="banner-subtitle">
            Gestion des packs promotionnels • Suivi des validations et statuts
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-cube" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalPacks; ?></div>
                    <div class="stat-label">Total packs</div>
                </div>
            </div>
            <div class="stat-item stat-success">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsValides; ?></div>
                    <div class="stat-label">Validés (Achat)</div>
                </div>
            </div>
            <div class="stat-item stat-danger">
                <i class="fa fa-times-circle" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsNonValides; ?></div>
                    <div class="stat-label">Non validés</div>
                </div>
            </div>
            <div class="stat-item stat-warning">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsEnAttente; ?></div>
                    <div class="stat-label">En attente</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item">
                <i class="fa fa-hourglass-half" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-square" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $packsAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('packs.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Packs archivés</span>
            </a>
            <?php
            $privileges = 'Administrateur,Commercial,ChefLigne';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-pack-btn AddPacks">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouveau pack</span>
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
                        <input type="text" id="search-pack" class="search-input" 
                               placeholder="Rechercher par désignation, user..."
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

    <!-- Table des packs -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des propositions de packs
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
                        <th>Désignation</th>
                        <th>Articles</th>
                        <th>Statut</th>
                        <th>User</th>
                        <th>Validation Achat</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($packs)): ?>
                        <?php foreach ($packs as $pack): 
                            $detailVal = explode(" ", $pack['validationAchat']);
                            $validationText = isset($detailVal[0]) ? $detailVal[0] : 'En attente';
                            $validationClass = 'attente';
                            if ($validationText == 'Oui') $validationClass = 'oui';
                            elseif ($validationText == 'Non') $validationClass = 'non';
                            
                            $rowClass = '';
                            if ($validationText == 'Oui') $rowClass = 'row-success';
                            elseif ($validationText == 'Non') $rowClass = 'row-danger';
                            
                            $statut = isset($pack['statut']) ? trim($pack['statut']) : 'En cours';
                            if ($statut == 'En cours  ') $statut = 'En cours';
                            $statusClass = 'status-encours';
                            if ($statut == 'Termine' || $statut == 'Terminé') $statusClass = 'status-termine';
                            elseif ($statut == 'Annule' || $statut == 'Annulé') $statusClass = 'status-annule';
                            
                            $dateEntree = '';
                            if (!empty($pack['dateEntree'])) {
                                if (is_object($pack['dateEntree'])) {
                                    $dateEntree = $pack['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($pack['dateEntree']));
                                }
                            }
                            
                            $privilegesAchat = 'Administrateur,Achat';
                            $showMiseJour = (in_array($user['privilege'], explode(',', $privilegesAchat)) && $validationText == 'Oui');
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesAchat)) && ($statut == 'En cours' || $statut == 'En cours  '));
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($pack['designation']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($pack['listeArticles'], 0, 50)) . (strlen($pack['listeArticles']) > 50 ? '...' : ''); ?></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statut; ?></span></td>
                                <td><?php echo htmlspecialchars($pack['user']); ?></td>
                                <td><span class="validation-badge <?php echo $validationClass; ?>"><?php echo $validationText; ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsPacks" href="#" data-url="<?= App::url('ajax.packs.detailPacks') ?>" data-id="<?php echo $pack['id']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <a class="action-btn success miseJourValidationAchat" href="#" data-url="<?= App::url('ajax.packs.validationAchat') ?>" data-id="<?php echo $pack['id']; ?>" title="Validation achat">
                                            <i class="fa fa-check-circle"></i>
                                        </a>
                                        <?php if ($showMiseJour): ?>
                                        <a class="action-btn warning miseJourPackAchat" href="#" data-url="<?= App::url('ajax.packs.miseJourPackAchat') ?>" data-id="<?php echo $pack['id']; ?>" title="Mise à jour pack">
                                            <i class="fa fa-file-signature"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if ($showStatut): ?>
                                        <a class="action-btn purple statutPacks" href="#" data-url="<?= App::url('ajax.packs.statutPacks') ?>" data-id="<?php echo $pack['id']; ?>" title="Changer statut">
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
                                    <i class="fa fa-cubes"></i>
                                    <h4>Aucun pack</h4>
                                    <p>Aucune proposition de pack n'a été trouvée</p>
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

<!-- MODAL AJOUT PACK -->
<div id="modalAddPacks" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Nouvelle proposition de pack</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.packs.addPacks') ?>" method="POST" id="form-AddPacks">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Désignation</label>
                        <input type="text" class="modern-form-control designationPacks" id="designationPacks" name="titre" placeholder="Nom du pack" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observations</label>
                        <textarea class="modern-form-control" id="observationsCcial" name="observationsCcial" placeholder="Observations sur la proposition" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-plus-circle"></i> Ajouter des articles</label>
                        <div class="text-right">
                            <button type="button" class="btn-modern btn-modern-success ajouterArticle" style="padding:5px 15px;">
                                <i class="fa fa-plus"></i> Ajouter un article
                            </button>
                        </div>
                        <input type="hidden" class="listeArticlesPacks" id="listeArticlesPacks" name="listeArticles">
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-list"></i> Liste des articles</label>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" style="font-size:12px;">
                                <thead class="thin-border-bottom">
                                    <tr style="background:var(--gray-light);">
                                        <th>Code X3</th>
                                        <th>Code SAGE100</th>
                                        <th>Famille</th>
                                        <th>Désignation</th>
                                        <th>Qté</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="tabArticlesPacks">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Aucun article ajouté</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-success">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterAgPacks modern-loader" style="display:none;">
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

<!-- MODAL RECHERCHE ARTICLE -->
<div id="modal-SearchArticlePacks" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-search"></i> Ajouter un article</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.packs.searchArticle') ?>" id="form-searchArticlePacks">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-barcode"></i> Code article</label>
                        <input type="text" class="modern-form-control" id="articlePacks" name="articlePacks" placeholder="Entrer le code de l'article" required>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-search"></i> Rechercher
                        </button>
                    </div>
                    <div class="hidden loaderRegisterArticlePacks modern-loader" style="display:none;">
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

<!-- MODAL AJOUT PRODUIT PACK -->
<div id="modal-AjouterPrdtPacks" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un article</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerPrdtPacks" class="chargerDetailsPrdtPacks"></div>
            </div>
            <div class="modal-footer modern-modal-footer">
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DÉTAILS PACK -->
<div id="modal-DetailsPacks" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails du pack</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerPacks" class="chargerDetailsPacks"></div>
                <div id="loaderPacks" class="modern-loader" style="display:none;">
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

<!-- MODAL VALIDATION PACK -->
<div id="modalValidationPack" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-check-circle"></i> Validation du pack</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.packs.validationPack') ?>" id="form-ValidationPacks">
                    <input type="hidden" class="idPack" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Valider ce pack ?
                    </p>
                    <div class="text-center" style="display:flex; gap:10px; justify-content:center;">
                        <button type="button" id="btnOuiPacks" value="Oui" class="btn-modern btn-modern-success">
                            <i class="fa fa-check"></i> Oui
                        </button>
                        <button type="button" id="btnNonPacks" value="Non" class="btn-modern btn-modern-danger">
                            <i class="fa fa-times"></i> Non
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

<!-- MODAL MISE À JOUR PACK ACHAT -->
<div id="modal-MiseJourPackAchat" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Mise à jour du pack (SCE ACHAT)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerMiseJourPackAchat" class="chargerDetailsMiseJourPackAchat"></div>
                <div id="loaderMiseJourPackAchat" class="modern-loader" style="display:none;">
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

<!-- MODAL CHANGEMENT STATUT -->
<div id="modalStatutPacks" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.packs.statutPacks') ?>" id="form-StatutPacks">
                    <input type="hidden" class="idStatutPacks" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous changer le statut de ce pack ?
                    </p>
                    <div class="text-center" style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursPacks" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTerminePacks" value="Termine" class="btn-modern btn-modern-success">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnulePacks" value="Annule" class="btn-modern btn-modern-danger">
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
        
        $('#result-count').html(' (' + visibleCount + ' pack' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-pack').val().trim().toLowerCase();
        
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
                var user = $row.find('td:eq(4)').text().toLowerCase();
                
                if (designation.indexOf(searchTerm) !== -1 || user.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun pack ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 pack)');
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
    
    $('#search-pack').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails pack
    $('.detailsPacks').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerPacks').html('');
        $('#loaderPacks').show();
        $('#modal-DetailsPacks').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderPacks').hide(); $('#chargerPacks').html(data); },
            error: function() { $('#loaderPacks').hide(); $('#chargerPacks').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Validation achat
    $('.miseJourValidationAchat').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalValidationPack .idPack').val(id);
        $('#modalValidationPack').modal('show');
    });
    
    // Mise à jour pack achat
    $('.miseJourPackAchat').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerMiseJourPackAchat').html('');
        $('#loaderMiseJourPackAchat').show();
        $('#modal-MiseJourPackAchat').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderMiseJourPackAchat').hide(); $('#chargerMiseJourPackAchat').html(data); },
            error: function() { $('#loaderMiseJourPackAchat').hide(); $('#chargerMiseJourPackAchat').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Changement statut
    $('.statutPacks').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutPacks .idStatutPacks').val(id);
        $('#modalStatutPacks').modal('show');
    });
    
    // Boutons validation
    $('#btnOuiPacks, #btnNonPacks').click(function() {
        var valeur = $(this).val();
        var id = $('#modalValidationPack .idPack').val();
        
        $.ajax({
            url: '<?= App::url('ajax.packs.validationPack') ?>',
            type: 'POST',
            data: {id: id, validation: valeur},
            success: function() {
                $('#modalValidationPack').modal('hide');
                location.reload();
            },
            error: function() { alert('Erreur lors de la validation'); }
        });
    });
    
    // Boutons statut
    $('#btnEnCoursPacks, #btnTerminePacks, #btnAnnulePacks').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutPacks .idStatutPacks').val();
        
        $.ajax({
            url: '<?= App::url('ajax.packs.statutPacks') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutPacks').modal('hide');
                location.reload();
            },
            error: function() { alert('Erreur lors du changement de statut'); }
        });
    });
    
    // Ajouter pack
    $('.AddPacks').click(function(e) {
        e.preventDefault();
        $('#modalAddPacks').modal('show');
    });
    
    // Ajouter article
    $('.ajouterArticle').click(function(e) {
        e.preventDefault();
        $('#modal-SearchArticlePacks').modal('show');
    });
    
    // Formulaire d'ajout pack
    $('#form-AddPacks').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterAgPacks').show();
        
        var listeArticles = [];
        $('#tabArticlesPacks tr').each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1 && $row.find('td:first').text() != 'Aucun article ajouté') {
                listeArticles.push({
                    codeX3: $row.find('td:eq(0)').text(),
                    codeSage: $row.find('td:eq(1)').text(),
                    famille: $row.find('td:eq(2)').text(),
                    designation: $row.find('td:eq(3)').text(),
                    qte: $row.find('td:eq(4)').text()
                });
            }
        });
        
        $('#listeArticlesPacks').val(JSON.stringify(listeArticles));
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterAgPacks').hide();
                $('#modalAddPacks').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterAgPacks').hide();
                alert('Erreur lors de l\'ajout du pack');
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