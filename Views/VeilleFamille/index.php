<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$dateDebut = '';
$dateFin = '';
$agenceFamille = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin']) && isset($_SESSION['agenceFamille'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
    $agenceFamille = $_SESSION['agenceFamille'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalVeilles = !empty($VeillesFamilles) ? count($VeillesFamilles) : 0;
$veillesParAgence = array();

if (!empty($VeillesFamilles)) {
    foreach ($VeillesFamilles as $veille) {
        $agence = isset($veille['agence']) ? $veille['agence'] : 'N/A';
        if (!isset($veillesParAgence[$agence])) {
            $veillesParAgence[$agence] = 0;
        }
        $veillesParAgence[$agence]++;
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

.veille-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

/* Formulaire de filtre */
.filter-form { display:flex; flex-wrap:wrap; align-items:flex-end; gap:15px; background:var(--gray-light); padding:15px 20px; border-radius:var(--radius); margin-bottom:20px; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:var(--dark); }
.filter-input { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; min-width:150px; }
.filter-input:focus { border-color:var(--primary); }
.filter-select { padding:8px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:13px; background:white; outline:none; min-width:180px; }
.filter-select:focus { border-color:var(--primary); }
.filter-submit { background:linear-gradient(135deg, #4361ee, #3a56d4); color:white; border:none; padding:8px 20px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; }
.filter-submit:hover { transform:translateY(-2px); box-shadow:var(--shadow); }
.filter-reset { background:var(--gray); color:white; border:none; padding:8px 20px; border-radius:25px; cursor:pointer; font-size:13px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:5px; }
.filter-reset:hover { background:var(--dark); color:white; text-decoration:none; }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-veille-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-veille-btn:hover { color:white; }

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

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }
.action-btn.success:hover { background:var(--success); border-color:var(--success); }
.action-btn.warning:hover { background:var(--warning); border-color:var(--warning); }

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
    #dynamic-table { min-width:700px; }
    .filter-form { flex-direction:column; align-items:stretch; }
    .filter-input, .filter-select, .filter-submit, .filter-reset { width:100%; }
}
@media (max-width:576px) { 
    .modern-header-banner,.modern-table-container { padding:15px; } 
    .actions-grid { grid-template-columns:1fr; } 
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="veille-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Veille
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Par famille
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-chart-pie"></i> VEILLE PAR FAMILLE DE PRODUITS</h1>
        <p class="banner-subtitle">
            Suivi des veilles effectuées par famille de produits • Analyse des observations
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-list" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-veilles"><?php echo $totalVeilles; ?></div>
                    <div class="stat-label">Total veilles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-building" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo count($veillesParAgence); ?></div>
                    <div class="stat-label">Agences impliquées</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de filtre -->
    <form action="<?= App::url('veilleFamille.index') ?>" method="POST" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date début</label>
            <input type="date" class="filter-input" id="dateDebutStat" name="dateDebutStat" value="<?php echo htmlspecialchars($dateDebut); ?>">
        </div>
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date fin</label>
            <input type="date" class="filter-input" id="dateFinStat" name="dateFinStat" value="<?php echo htmlspecialchars($dateFin); ?>">
        </div>
        <div class="filter-group">
            <label><i class="fa fa-building"></i> Agence</label>
            <select class="filter-select" id="agenceFamille" name="agenceFamille">
                <option value="">Toutes les agences</option>
                <?php if (!empty($agences)): ?>
                    <?php foreach ($agences as $agence): ?>
                        <option value="<?php echo $agence['id']; ?>" <?php echo ($agenceFamille == $agence['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($agence['designation']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="filter-group">
            <button type="submit" class="filter-submit">
                <i class="fa fa-search"></i> Appliquer
            </button>
        </div>
        <?php if($dateDebut || $dateFin || $agenceFamille): ?>
        <div class="filter-group">
            <a href="<?= App::url('veilleFamille.reset') ?>" class="filter-reset">
                <i class="fa fa-refresh"></i> Réinitialiser
            </a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('veille.index') ?>" class="modern-action-btn">
                <i class="fa fa-eye btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Veille générale</span>
                <span class="btn-subtext">Retour à la veille</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,Commercial,ChefLigne,Ld Alimentaire,Commerciaux';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-veille-btn ajouterVeilleFamille">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvelle veille famille</span>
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
                        <input type="text" id="search-veille" class="search-input" 
                               placeholder="Rechercher par famille, agence, observations..."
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

    <!-- Table des veilles par famille -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des veilles par famille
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
                        <th>Famille</th>
                        <th>Observations</th>
                        <th>Agence / User</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($VeillesFamilles)): ?>
                        <?php foreach ($VeillesFamilles as $veille): ?>
                            <?php 
                                $observation = isset($veille['observations']) ? htmlspecialchars(substr($veille['observations'], 0, 80)) : '';
                                
                                $dateEntree = '';
                                if (!empty($veille['dateEntree'])) {
                                    if (is_object($veille['dateEntree'])) {
                                        $dateEntree = $veille['dateEntree']->format('d-m-Y');
                                    } else {
                                        $dateEntree = date('d-m-Y', strtotime($veille['dateEntree']));
                                    }
                                }
                                
                                $privilegesEdit = 'Administrateur,Agence,Ld Alimentaire,Commercial';
                                $canEdit = in_array($user['privilege'], explode(',', $privilegesEdit));
                            ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center"><strong><?php echo htmlspecialchars($veille['famille']); ?></strong></td>
                                <td><?php echo $observation . (strlen($observation) >= 80 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($veille['agence']); ?><br><small><?php echo htmlspecialchars($veille['user']); ?></small></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsVeilleFamille" href="#" data-url="<?= App::url('ajax.veilleFamille.detailVeilleFamille') ?>" data-id="<?php echo $veille['idVeilleFamille']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <?php if($canEdit): ?>
                                        <a class="action-btn success miseJourVeilleFamilleAgence" href="#" data-url="<?= App::url('ajax.veilleFamille.miseJourVeilleFamilleAG') ?>" data-id="<?php echo $veille['idVeilleFamille']; ?>" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-chart-pie"></i>
                                    <h4>Aucune veille trouvée</h4>
                                    <p>Aucune veille par famille n'a été enregistrée pour cette période</p>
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

<!-- MODAL AJOUT VEILLE FAMILLE -->
<div id="modal-AjouterVeilleFamille" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus"></i> Ajouter une veille pour une famille</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.veilleFamille.ajouterVeilleFamille') ?>" id="form-ajouterVeilleFamille">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tags"></i> Famille d'article</label>
                        <select class="modern-form-control" id="viellefamillePrdt" name="viellefamillePrdt" required>
                            <option value="">Choisir la famille d'article</option>
                            <?php if (!empty($familles)): ?>
                                <?php foreach ($familles as $famille): ?>
                                    <option value="<?php echo htmlspecialchars($famille['FAMILLE']); ?>">
                                        <?php echo htmlspecialchars($famille['FAMILLE']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">La liste est vide...</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observations</label>
                        <textarea class="modern-form-control" id="observationsVeilleFamille" name="observationsVeilleFamille" placeholder="Entrer les descriptions sur la veille effectuée" rows="5" required></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterVeilleFamille modern-loader" style="display:none;">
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

<!-- MODAL DÉTAILS -->
<div id="modal-DetailsVeilleFamille" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de la veille famille</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerVeilleFamille" class="chargerDetailsVeilleFamille"></div>
                <div id="loaderVeilleFamille" class="modern-loader" style="display:none;">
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
<div id="modal-MiseJourVeilleFamilleAG" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Modifier la veille</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerModifVeilleFamille" class="chargerDetailsModifVeilleFamille"></div>
                <div id="loaderModifVeilleFamille" class="modern-loader" style="display:none;">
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
        
        $('#result-count').html(' (' + visibleCount + ' veille' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-veille').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var famille = $row.find('td:eq(1)').text().toLowerCase();
                var observation = $row.find('td:eq(2)').text().toLowerCase();
                var agence = $row.find('td:eq(3)').text().toLowerCase();
                
                if (famille.indexOf(searchTerm) !== -1 || 
                    observation.indexOf(searchTerm) !== -1 || 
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
            $('#table-body').html('<tr><td colspan="5" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune veille ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 veille)');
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
    
    $('#search-veille').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Événements pour les modales
    $('.detailsVeilleFamille').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerVeilleFamille').html('');
        $('#loaderVeilleFamille').show();
        $('#modal-DetailsVeilleFamille').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderVeilleFamille').hide(); $('#chargerVeilleFamille').html(data); },
            error: function() { $('#loaderVeilleFamille').hide(); $('#chargerVeilleFamille').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourVeilleFamilleAgence').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerModifVeilleFamille').html('');
        $('#loaderModifVeilleFamille').show();
        $('#modal-MiseJourVeilleFamilleAG').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderModifVeilleFamille').hide(); $('#chargerModifVeilleFamille').html(data); },
            error: function() { $('#loaderModifVeilleFamille').hide(); $('#chargerModifVeilleFamille').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.ajouterVeilleFamille').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterVeilleFamille').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-ajouterVeilleFamille').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterVeilleFamille').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterVeilleFamille').hide();
                $('#modal-AjouterVeilleFamille').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                $('.loaderRegisterVeilleFamille').hide();
                var errorMsg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Erreur lors de l\'ajout';
                alert(errorMsg);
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