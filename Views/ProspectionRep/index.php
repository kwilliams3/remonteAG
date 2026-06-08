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
$totalProspections = !empty($prospectionReps) ? count($prospectionReps) : 0;
$totalProspectionVisite = 0;
$totalProspectionTel = 0;
$totalB2C = 0;
$totalB2R = 0;
$totalB2T = 0;
$totalB2B = 0;
$totalCmd = 0;

if (!empty($prospectionReps)) {
    foreach ($prospectionReps as $prospection) {
        $totalProspectionVisite += isset($prospection['nbreProspectionVisite']) ? (int)$prospection['nbreProspectionVisite'] : 0;
        $totalProspectionTel += isset($prospection['nbreProspectionTel']) ? (int)$prospection['nbreProspectionTel'] : 0;
        $totalB2C += isset($prospection['nbreB2C']) ? (int)$prospection['nbreB2C'] : 0;
        $totalB2R += isset($prospection['nbreB2R']) ? (int)$prospection['nbreB2R'] : 0;
        $totalB2T += isset($prospection['nbreB2T']) ? (int)$prospection['nbreB2T'] : 0;
        $totalB2B += isset($prospection['nbreB2B']) ? (int)$prospection['nbreB2B'] : 0;
        $totalCmd += isset($prospection['nbreCmd']) ? (int)$prospection['nbreCmd'] : 0;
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

.prospection-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.add-prospection-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-prospection-btn:hover { color:white; }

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

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }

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

<div class="prospection-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Prospections
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-chart-line"></i> PROSPECTIONS AG</h1>
        <p class="banner-subtitle">
            Suivi des activités de prospection • Analyse des performances commerciales
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-calendar" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalProspections; ?></div>
                    <div class="stat-label">Total prospections</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-phone" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalProspectionTel, 0, ',', ' '); ?></div>
                    <div class="stat-label">Appels (téléphone)</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-users" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalProspectionVisite, 0, ',', ' '); ?></div>
                    <div class="stat-label">Visites</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-shopping-cart" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalCmd, 0, ',', ' '); ?></div>
                    <div class="stat-label">Commandes générées</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item">
                <i class="fa fa-chart-pie" style="color:var(--purple);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalB2C, 0, ',', ' '); ?> / <?php echo number_format($totalB2R, 0, ',', ' '); ?></div>
                    <div class="stat-label">B2C / B2R</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-chart-bar" style="color:var(--orange);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalB2T, 0, ',', ' '); ?> / <?php echo number_format($totalB2B, 0, ',', ' '); ?></div>
                    <div class="stat-label">B2T / B2B</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('prospectionRep.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Prospections archivées</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,Presentation,Commerciaux';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-prospection-btn ajouterProspectionRep">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvelle prospection</span>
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
                        <input type="text" id="search-prospection" class="search-input" 
                               placeholder="Rechercher par user, représentant, agence..."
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

    <!-- Table des prospections -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des prospections clients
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
                        <th class="center">Visite / Téléphone</th>
                        <th class="center">B2C / B2R</th>
                        <th class="center">B2T / B2B</th>
                        <th class="center">Cmd / Représentant</th>
                        <th>User / Agence</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($prospectionReps)): ?>
                        <?php foreach ($prospectionReps as $prospection): 
                            $dateEntree = '';
                            if (!empty($prospection['dateEntree'])) {
                                if (is_object($prospection['dateEntree'])) {
                                    $dateEntree = $prospection['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($prospection['dateEntree']));
                                }
                            }
                        ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center">
                                    <span class="badge" style="background:var(--info); color:white;"><?php echo (int)$prospection['nbreProspectionVisite']; ?></span>
                                    <span class="badge" style="background:var(--primary); color:white;"><?php echo (int)$prospection['nbreProspectionTel']; ?></span>
                                </td>
                                <td class="center">
                                    <span class="badge" style="background:var(--success); color:white;"><?php echo (int)$prospection['nbreB2C']; ?></span>
                                    <span class="badge" style="background:var(--warning); color:white;"><?php echo (int)$prospection['nbreB2R']; ?></span>
                                </td>
                                <td class="center">
                                    <span class="badge" style="background:var(--purple); color:white;"><?php echo (int)$prospection['nbreB2T']; ?></span>
                                    <span class="badge" style="background:var(--danger); color:white;"><?php echo (int)$prospection['nbreB2B']; ?></span>
                                </td>
                                <td class="center">
                                    <span class="badge" style="background:var(--success); color:white;"><?php echo (int)$prospection['nbreCmd']; ?></span>
                                    <span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($prospection['representant']); ?></span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($prospection['user']); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($prospection['agence']); ?></small>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsProspectionRep" href="#" data-url="<?= App::url('ajax.ProspectionRep.detailProspectionRep') ?>" data-id="<?php echo $prospection['idProspectionRep']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-chart-line"></i>
                                    <h4>Aucune prospection</h4>
                                    <p>Aucune prospection n'a été trouvée</p>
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

<!-- MODAL DÉTAILS PROSPECTION -->
<div id="modal-DetailsProspectionRep" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de la prospection</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerProspectionRep" class="chargerDetailsProspectionRep"></div>
                <div id="loaderProspectionRep" class="modern-loader" style="display:none;">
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

<!-- MODAL AJOUT PROSPECTION -->
<div id="modal-addProspectionRep" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter une prospection</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.ProspectionRep.addProspectionRep') ?>" id="form-addProspectionRep">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-calendar"></i> Date d'entrée</label>
                                <input type="date" class="modern-form-control dateEntree" id="dateEntree" value="<?php echo date('Y-m-d'); ?>" name="dateEntree" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Représentant</label>
                                <select class="modern-form-control represent" id="represent" name="represent" required>
                                    <option value="">Choisir le représentant</option>
                                    <?php if (!empty($representants)): ?>
                                        <?php foreach ($representants as $representant): ?>
                                            <option value="<?php echo htmlspecialchars($representant['VENDEUR']); ?>"><?php echo htmlspecialchars($representant['VENDEUR']); ?></option>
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
                                <label class="modern-form-label"><i class="fa fa-users"></i> Nbre prospection (Visite)</label>
                                <input type="number" class="modern-form-control nbreProspectionV" id="nbreProspectionV" name="nbreProspectionV" placeholder="Nombre de visites" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-phone"></i> Nbre prospection (Téléphone)</label>
                                <input type="number" class="modern-form-control nbreProspectionT" id="nbreProspectionT" name="nbreProspectionT" placeholder="Nombre d'appels" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Nbre B2C</label>
                                <input type="number" class="modern-form-control nbreB2C" id="nbreB2C" name="nbreB2C" placeholder="B2C" value="0">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-building"></i> Nbre B2R</label>
                                <input type="number" class="modern-form-control nbreB2R" id="nbreB2R" name="nbreB2R" placeholder="B2R" value="0">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-truck"></i> Nbre B2T</label>
                                <input type="number" class="modern-form-control nbreB2T" id="nbreB2T" name="nbreB2T" placeholder="B2T" value="0">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-briefcase"></i> Nbre B2B</label>
                                <input type="number" class="modern-form-control nbreB2B" id="nbreB2B" name="nbreB2B" placeholder="B2B" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-shopping-cart"></i> Nbre Commandes générées</label>
                                <input type="number" class="modern-form-control nbreCmd" id="nbreCmd" name="nbreCmd" placeholder="Nombre de commandes" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterPros modern-loader" style="display:none;">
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
        
        $('#result-count').html(' (' + visibleCount + ' prospection' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-prospection').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var user = $row.find('td:eq(5)').text().toLowerCase();
                var representant = $row.find('td:eq(4)').text().toLowerCase();
                
                if (user.indexOf(searchTerm) !== -1 || representant.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune prospection ne correspond à "' + searchTerm + '"</p></div></td></td>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 prospection)');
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
    
    $('#search-prospection').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails prospection
    $('.detailsProspectionRep').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerProspectionRep').html('');
        $('#loaderProspectionRep').show();
        $('#modal-DetailsProspectionRep').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { 
                $('#loaderProspectionRep').hide(); 
                $('#chargerProspectionRep').html(data); 
            },
            error: function() { 
                $('#loaderProspectionRep').hide(); 
                $('#chargerProspectionRep').html('<div class="alert alert-danger">Erreur de chargement</div>'); 
            }
        });
    });
    
    // Ajouter prospection
    $('.ajouterProspectionRep').click(function(e) {
        e.preventDefault();
        $('#modal-addProspectionRep').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-addProspectionRep').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterPros').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterPros').hide();
                $('#modal-addProspectionRep').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterPros').hide();
                alert('Erreur lors de l\'ajout de la prospection');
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