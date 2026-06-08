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
$totalReponses = !empty($resultReponses) ? count($resultReponses) : 0;
$totalQtiteDepart = 0;
$totalQtiteArrive = 0;
$totalEcarts = 0;

if (!empty($resultReponses)) {
    foreach ($resultReponses as $reponse) {
        $qtiteDepart = isset($reponse['qtiteDepart']) ? (int)$reponse['qtiteDepart'] : 0;
        $qtiteArrive = isset($reponse['qtiteArrive']) ? (int)$reponse['qtiteArrive'] : 0;
        $totalQtiteDepart += $qtiteDepart;
        $totalQtiteArrive += $qtiteArrive;
        $totalEcarts += ($qtiteDepart - $qtiteArrive);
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

.ot-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.stat-ecart { background:var(--warning-light); border-left:4px solid var(--warning); }
.stat-ecart .stat-value { color:var(--warning); }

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

/* Lignes colorées selon l'écart */
.row-ecart-positive { background:var(--danger-light); border-left:4px solid var(--danger); }
.row-ecart-negative { background:var(--success-light); border-left:4px solid var(--success); }

/* Badges */
.ecart-badge { display:inline-block; padding:4px 8px; border-radius:20px; font-size:11px; font-weight:600; }
.ecart-badge.positive { background:var(--danger-light); color:#c0392b; }
.ecart-badge.negative { background:var(--success-light); color:#13863c; }
.ecart-badge.zero { background:var(--gray-light); color:var(--gray); }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.download:hover { background:var(--primary); border-color:var(--primary); }

.modal-header.modern-modal-header { background:linear-gradient(135deg,#0d1b3e,#1a2b5c); padding:20px 25px; border-radius:12px 12px 0 0; }
.modern-modal-header .modal-title { color:white; font-weight:600; font-size:16px; display:flex; align-items:center; gap:12px; }
.modern-modal-header .close { color:white; opacity:0.8; width:32px; height:32px; background:rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; border:none; }
.modern-modal-header .close:hover { opacity:1; background:rgba(255,255,255,0.2); }
.modal-body.modern-modal-body { padding:25px; background:#f8fafc; max-height:70vh; overflow-y:auto; }
.modal-footer.modern-modal-footer { padding:20px 25px; background:white; border-top:1px solid #e9ecef; border-radius:0 0 12px 12px; display:flex; gap:10px; justify-content:flex-end; }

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
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Réalisations
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-check-circle"></i> RÉALISATIONS DES ORDRES DE TRAVAIL</h1>
        <p class="banner-subtitle">
            Suivi des réalisations par agence • Analyse des écarts
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-tasks" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-reponses"><?php echo $totalReponses; ?></div>
                    <div class="stat-label">Total réalisations</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-truck" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalQtiteDepart, 0, ',', ' '); ?></div>
                    <div class="stat-label">Qté départ totale</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalQtiteArrive, 0, ',', ' '); ?></div>
                    <div class="stat-label">Qté réalisée totale</div>
                </div>
            </div>
            <div class="stat-item stat-ecart">
                <i class="fa fa-chart-line" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalEcarts, 0, ',', ' '); ?></div>
                    <div class="stat-label">Écart total</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('OT.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives OT</span>
                <span class="btn-subtext">OT archivés</span>
            </a>
            <?php
            $privileges = 'Commercial,Administrateur';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-ot-btn ajouterSuiviOT">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter OT</span>
                <span class="btn-subtext">Nouvel ordre de travail</span>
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
                        <input type="text" id="search-reponse" class="search-input" 
                               placeholder="Rechercher par numéro OT, description, agence..."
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

    <!-- Table des réalisations -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des réalisations par OT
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
                        <th>Numéro OT</th>
                        <th>Description</th>
                        <th>Agence</th>
                        <th class="center">Qté départ</th>
                        <th class="center">Qté réalisée</th>
                        <th class="center">Écart</th>
                        <th>Pièces jointes</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($resultReponses)): ?>
                        <?php foreach ($resultReponses as $reponse): 
                            $piece = "http://192.168.0.13:8088/IncidentsAG2/DocOTReponses/".$reponse['piecesJointes'];
                            $qtiteDepart = isset($reponse['qtiteDepart']) ? (int)$reponse['qtiteDepart'] : 0;
                            $qtiteArrive = isset($reponse['qtiteArrive']) ? (int)$reponse['qtiteArrive'] : 0;
                            $ecart = $qtiteDepart - $qtiteArrive;
                            
                            $rowClass = '';
                            $ecartClass = 'zero';
                            if ($ecart > 0) {
                                $rowClass = 'row-ecart-positive';
                                $ecartClass = 'positive';
                            } elseif ($ecart < 0) {
                                $rowClass = 'row-ecart-negative';
                                $ecartClass = 'negative';
                            }
                            
                            $description = isset($reponse['description']) ? htmlspecialchars(substr($reponse['description'], 0, 35)) : '';
                            $pieceName = isset($reponse['piecesJointes']) ? htmlspecialchars($reponse['piecesJointes']) : '';
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><strong><?php echo htmlspecialchars($reponse['numOT']); ?></strong></td>
                                <td><?php echo $description . (strlen($description) >= 35 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($reponse['Agence']); ?></td>
                                <td class="center"><?php echo number_format($qtiteDepart, 0, ',', ' '); ?></td>
                                <td class="center"><?php echo number_format($qtiteArrive, 0, ',', ' '); ?></td>
                                <td class="center">
                                    <span class="ecart-badge <?php echo $ecartClass; ?>">
                                        <?php echo ($ecart > 0 ? '+' : '') . number_format($ecart, 0, ',', ' '); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($reponse['piecesJointes'])): ?>
                                    <a class="action-btn download" href="<?php echo $piece; ?>" download="<?php echo $pieceName; ?>" target="_blank" title="Télécharger">
                                        <i class="fa fa-download"></i>
                                        <?php echo substr($pieceName, 0, 20); ?>
                                    </a>
                                    <?php else: ?>
                                        <span class="text-muted">Aucun fichier</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-tasks"></i>
                                    <h4>Aucune réalisation</h4>
                                    <p>Aucune réalisation d'OT n'a été trouvée</p>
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

<!-- MODAL AJOUT OT -->
<div id="modal-AjouterSuiviOT" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un ordre de travail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.OT.ajouterSuiviOT') ?>" id="form-ajouterSuiviOT" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-calendar"></i> Date de début</label>
                                <input type="date" class="modern-form-control" id="dateDebutOT" name="dateDebutOT" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-calendar"></i> Date de fin</label>
                                <input type="date" class="modern-form-control" id="dateFinOT" name="dateFinOT" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-hashtag"></i> Numéro OT</label>
                                <input type="text" class="modern-form-control" id="numOT" name="numOT" placeholder="Entrer le numéro de l'OT" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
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
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Pilotes</label>
                                <select class="modern-form-control" id="piloteOT" name="piloteOT" required>
                                    <option value="">Choisir le pilote</option>
                                    <option value="Chef Ligne">Chef Ligne</option>
                                    <option value="Chef Agence">Chef Agence</option>
                                    <option value="Vendeur">Vendeur</option>
                                    <option value="Hotesse">Hotesse</option>
                                    <option value="Team B2R Agence">Team B2R Agence</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-supervisor"></i> Superviseur</label>
                                <select class="modern-form-control" id="superviseurOT" name="superviseurOT" required>
                                    <option value="">Choisir le superviseur</option>
                                    <option value="Superviseur Vente">Superviseur Vente</option>
                                    <option value="Direction Generale">Direction Générale</option>
                                    <option value="Chef Ligne">Chef Ligne</option>
                                    <option value="REX">REX</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-user"></i> Nom du superviseur</label>
                                <input type="text" class="modern-form-control" id="nomSuperviseur" name="nomSuperviseur" placeholder="Nom du superviseur" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-file-text-o"></i> Numéro DS</label>
                                <input type="text" class="modern-form-control" id="numDSOT" name="numDSOT" placeholder="Numéro DS" required>
                            </div>
                        </div>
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
        
        $('#result-count').html(' (' + visibleCount + ' réalisation' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-reponse').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var numOT = $row.find('td:eq(0)').text().toLowerCase();
                var description = $row.find('td:eq(1)').text().toLowerCase();
                var agence = $row.find('td:eq(2)').text().toLowerCase();
                
                if (numOT.indexOf(searchTerm) !== -1 || 
                    description.indexOf(searchTerm) !== -1 || 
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune réalisation ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 réalisation)');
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
        var totalDepart = 0, totalArrive = 0, totalEcart = 0;
        visibleRows.forEach(function($row) {
            var depart = parseInt($row.find('td:eq(3)').text().replace(/\s/g, '')) || 0;
            var arrive = parseInt($row.find('td:eq(4)').text().replace(/\s/g, '')) || 0;
            totalDepart += depart;
            totalArrive += arrive;
            totalEcart += (depart - arrive);
        });
        $('.stat-item:eq(1) .stat-value').text(totalDepart.toLocaleString('fr-FR'));
        $('.stat-item:eq(2) .stat-value').text(totalArrive.toLocaleString('fr-FR'));
        $('.stat-item:eq(3) .stat-value').text(totalEcart.toLocaleString('fr-FR'));
    });
    
    $('#btn-clear-search').click(function() {
        location.reload();
    });
    
    $('#search-reponse').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Ajouter un OT
    $('.ajouterSuiviOT').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterSuiviOT').modal('show');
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
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>