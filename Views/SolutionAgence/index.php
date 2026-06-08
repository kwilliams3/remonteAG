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
$totalSolutions = !empty($solutionsAg) ? count($solutionsAg) : 0;
$totalParType = array();
$totalParService = array();

if (!empty($solutionsAg)) {
    foreach ($solutionsAg as $solution) {
        $type = isset($solution['typedifficulte']) ? trim($solution['typedifficulte']) : 'Non défini';
        if (!isset($totalParType[$type])) $totalParType[$type] = 0;
        $totalParType[$type]++;
        
        $service = isset($solution['service']) ? trim($solution['service']) : 'Non défini';
        if (!isset($totalParService[$service])) $totalParService[$service] = 0;
        $totalParService[$service]++;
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

.solutions-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.add-solution-btn { background:linear-gradient(135deg, var(--success), #27ae60); border:none; color:white; }
.add-solution-btn:hover { color:white; }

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

/* Badges */
.type-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.type-badge.prix { background:var(--info-light); color:var(--info); }
.type-badge.achalandage { background:var(--success-light); color:var(--success); }
.type-badge.stock { background:var(--warning-light); color:var(--warning); }
.type-badge.default { background:var(--gray-light); color:var(--gray); }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.edit:hover { background:var(--warning); border-color:var(--warning); }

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

/* Modales FAQ et Charte */
.faq-table th, .faq-table td { padding:15px; vertical-align:top; }
.faq-question { font-size:16px; color:var(--danger); font-weight:600; }
.faq-answer { font-size:14px; color:var(--dark); }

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

<div class="solutions-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Solutions Agences
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-lightbulb-o"></i> SOLUTIONS AGENCES</h1>
        <p class="banner-subtitle">
            Gestion des solutions pour les difficultés rencontrées en agence
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-list" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalSolutions; ?></div>
                    <div class="stat-label">Total solutions</div>
                </div>
            </div>
            <?php 
            $i = 0;
            foreach ($totalParType as $type => $count): 
                if ($i++ >= 3) break;
            ?>
            <div class="stat-item">
                <i class="fa fa-tag" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars(substr($type, 0, 15)); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="#" class="modern-action-btn btnFAQ">
                <i class="fa fa-question-circle btn-icon" style="color:var(--info);"></i>
                <span class="btn-text">FAQ</span>
                <span class="btn-subtext">Procédures de ventes</span>
            </a>
            <a href="#" class="modern-action-btn btnCharteResp">
                <i class="fa fa-file-text-o btn-icon" style="color:var(--success);"></i>
                <span class="btn-text">Charte Resp</span>
                <span class="btn-subtext">Responsabilités</span>
            </a>
            <?php
            $privileges = 'Administrateur,Commercial';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-solution-btn AddSolutionAg">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvelle solution</span>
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
                        <input type="text" id="search-solution" class="search-input" 
                               placeholder="Rechercher par type, pilote, service..."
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

    <!-- Table des solutions -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des solutions agences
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
                        <th class="center">N°</th>
                        <th>Type difficulté</th>
                        <th>Pilote</th>
                        <th>Service</th>
                        <th>Description</th>
                        <th>Contact</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($solutionsAg)): ?>
                        <?php foreach ($solutionsAg as $solution): 
                            $typeClass = 'default';
                            $typeLower = strtolower($solution['typedifficulte']);
                            if(strpos($typeLower, 'prix') !== false) $typeClass = 'prix';
                            elseif(strpos($typeLower, 'achal') !== false) $typeClass = 'achalandage';
                            elseif(strpos($typeLower, 'stock') !== false || strpos($typeLower, 'faiblesse') !== false) $typeClass = 'stock';
                        ?>
                            <tr>
                                <td class="center"><strong><?php echo $solution['id']; ?></strong></td>
                                <td><span class="type-badge <?php echo $typeClass; ?>"><?php echo htmlspecialchars($solution['typedifficulte']); ?></span></td>
                                <td><?php echo htmlspecialchars($solution['pilote']); ?></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($solution['service']); ?></span></td>
                                <td><?php echo htmlspecialchars(substr($solution['description'], 0, 60)) . (strlen($solution['description']) > 60 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($solution['contact']); ?></td>
                                <td>
                                    <div class="action-group">
                                        <?php
                                        $privileges = 'Administrateur,Commercial';
                                        if(in_array($user['privilege'] ,explode(',',$privileges))) {
                                        ?>
                                        <a class="action-btn edit miseJourSolutionAg" href="#" data-url="<?= App::url('ajax.solutionAgence.updateSolutionAgence') ?>" data-id="<?php echo $solution['id']; ?>" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-lightbulb-o"></i>
                                    <h4>Aucune solution</h4>
                                    <p>Aucune solution n'a été trouvée</p>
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

<!-- MODAL AJOUT SOLUTION -->
<div id="modalAddSolutionAg" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Nouvelle solution</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.solutionAgence.addSolutionAgence') ?>" method="POST" id="form-AddSolutionAg1">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Type difficulté</label>
                        <select class="modern-form-control" id="typedifficulte" name="typedifficulte" required>
                            <option value="">Choisir le type de difficulté</option>
                            <option value="PRIX">PRIX</option>
                            <option value="ACHALANDAGE">ACHALANDAGE</option>
                            <option value="NON CONFORMITE">NON CONFORMITE</option>
                            <option value="CONTROLE EXTERNE">CONTROLE EXTERNE</option>
                            <option value="FAIBLESSE STOCK">FAIBLESSE STOCK</option>
                            <option value="Difficlutes des travaux en agences">Difficultés des travaux en agences</option>
                            <option value="LOGISTIQUE">LOGISTIQUE</option>
                            <option value="INFORMATIQUE">INFORMATIQUE</option>
                            <option value="DIFFICULTES CLIENTS">DIFFICULTES CLIENTS</option>
                            <option value="RESSOURCES">RESSOURCES</option>
                            <option value="RAPPORT">RAPPORT</option>
                            <option value="SURSTOCKAGE">SURSTOCKAGE</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-user"></i> Pilote</label>
                        <select class="modern-form-control" id="pilote" name="pilote" required>
                            <option value="">Choisir le pilote</option>
                            <option value="FABIEN TAMTO">FABIEN TAMTO</option>
                            <option value="PAUL DJEMBISSI">PAUL DJEMBISSI</option>
                            <option value="KEMOE SERGE">KEMOE SERGE</option>
                            <option value="SECRETAIRE CHEFS DE LIGNE">SECRETAIRE CHEFS DE LIGNE</option>
                            <option value="WOUABE JEAN BERTRAND">WOUABE JEAN BERTRAND</option>
                            <option value="DEFFEU BERTRAND JOEL">DEFFEU BERTRAND JOEL</option>
                            <option value="PATRICK NDEFFO">PATRICK NDEFFO</option>
                            <option value="ALAIN SIMO">ALAIN SIMO</option>
                            <option value="SUPERVISEUR/REGIONAL/RC">SUPERVISEUR/REGIONAL/RC</option>
                            <option value="SIGNIE FELIX">SIGNIE FELIX</option>
                            <option value="DEFFO JEAN PIERRE">DEFFO JEAN PIERRE</option>
                            <option value="ARMAND WOUCHE">ARMAND WOUCHE</option>
                            <option value="JOSEPH TENTCHOU">JOSEPH TENTCHOU</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-building"></i> Service</label>
                        <select class="modern-form-control" id="service" name="service" required>
                            <option value="">Choisir le service</option>
                            <option value="ACHAT">ACHAT</option>
                            <option value="MOYENS GENERAUX">MOYENS GENERAUX</option>
                            <option value="COMMERCIAL">COMMERCIAL</option>
                            <option value="LOGISTIQUE">LOGISTIQUE</option>
                            <option value="INFORMATIQUE">INFORMATIQUE</option>
                            <option value="GESTION STOCK">GESTION STOCK</option>
                            <option value="RH">RH</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-phone"></i> Contact</label>
                        <input type="text" class="modern-form-control" id="contact" name="contact" placeholder="Contact" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-text-o"></i> Description</label>
                        <textarea class="modern-form-control" id="description" name="description" placeholder="Description de la solution" rows="4" required></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-success">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterAg modern-loader" style="display:none;">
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

<!-- MODAL MODIFICATION SOLUTION -->
<div id="modal-UpdateSolutionAg" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Modifier la solution</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerAg" class="chargerDetailsAg"></div>
                <div id="loaderAg" class="modern-loader" style="display:none;">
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

<!-- MODAL FAQ -->
<div id="modal-proceduresVentesFAQ" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-question-circle"></i> FAQ - Procédures de ventes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="thin-border-bottom">
                            <tr>
                                <th><i class="fa fa-question-circle"></i> Questions</th>
                                <th><i class="fa fa-check-circle"></i> Réponses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="faq-question">1. Comment passer une commande ?</td><td class="faq-answer">Rien de plus simple ! Choisissez vos produits, ajoutez-les au panier, puis laissez-vous guider étape par étape : connexion ou création de compte, choix de livraison et paiement sécurisé.</td></tr>
                            <tr><td class="faq-question">2. Ai-je besoin d'un compte pour acheter ?</td><td class="faq-answer">Pas forcément ! Vous pouvez commander en tant qu'invité. Mais en créant un compte, vous gagnez du temps pour vos prochains achats et profitez d'avantages exclusifs.</td></tr>
                            <tr><td class="faq-question">3. Quels sont les moyens de paiement acceptés ?</td><td class="faq-answer">Nous acceptons les cartes bancaires (Visa, Mastercard), PayPal, Orange Money, Mtn Mobile Money et virement bancaire. Tout est sécurisé.</td></tr>
                            <tr><td class="faq-question">4. Comment savoir si ma commande est confirmée ?</td><td class="faq-answer">Après votre paiement, vous recevez immédiatement un e-mail (ou SMS) de confirmation avec le récapitulatif de votre commande et son numéro de suivi.</td></tr>
                            <tr><td class="faq-question">5. Et si je change d'avis après avoir commandé ?</td><td class="faq-answer">Pas de souci, tant que votre commande n'a pas été payée ou expédiée, vous pouvez l'annuler ou la modifier en contactant notre service client.</td></tr>
                            <tr><td class="faq-question">6. Quels sont les frais de livraison ?</td><td class="faq-answer">Ils dépendent du poids, du volume et de la destination. Le montant exact s'affiche avant la validation finale de votre achat.</td></tr>
                            <tr><td class="faq-question">7. Puis-je retourner un produit ?</td><td class="faq-answer">Bien sûr ! Vous avez entre 7 et 14 jours après réception pour retourner vos articles, à condition qu'ils soient intacts et dans leur emballage d'origine.</td></tr>
                            <tr><td class="faq-question">8. Et si mon produit est abîmé ou non conforme ?</td><td class="faq-answer">Contactez-nous rapidement, un agent se rendra sur place pour définir la cause. Nous vous proposerons un échange ou un remboursement.</td></tr>
                            <tr><td class="faq-question">9. Comment se passe le remboursement ?</td><td class="faq-answer">Dès que nous recevons et validons votre retour, nous vous remboursons sous 7 à 14 jours ouvrés via le même moyen de paiement.</td></tr>
                            <tr><td class="faq-question">10. Comment vous contacter ?</td><td class="faq-answer">Par e-mail, par téléphone, via le chat en ligne ou le formulaire de contact. Notre équipe se fera un plaisir de vous répondre.</td></tr>
                        </tbody>
                    </table>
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

<!-- MODAL CHARTE RESPONSABILITE -->
<div id="modal-charteResponsabilite" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text-o"></i> Charte de responsabilité</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="thin-border-bottom">
                            <tr>
                                <th><i class="fa fa-folder-o"></i> Onglet</th>
                                <th><i class="fa fa-users"></i> Service responsable</th>
                                <th><i class="fa fa-user"></i> Pilote</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>NBRES ARTICLES</td><td>Service facturation</td><td>M DEFO JEAN PIERRE</td></tr>
                            <tr><td>ACCORD FACTURATION</td><td>Service Tarification</td><td>M TAMTO FABIEN</td></tr>
                            <tr><td>PROSPECTION AG</td><td>COMMERCIAL</td><td>LES COMMERCIAUX</td></tr>
                            <tr><td>Prdts Rotation Lente</td><td>COMMERCIAL / MARKETING</td><td>COMMERCIAUX</td></tr>
                            <tr><td>GESTIONS DES PACKS</td><td>COMMERCIAL / MARKETING</td><td>M TAMTO / Mme NDJABET JASSIANE</td></tr>
                            <tr>。<td>PRDTS ACCORD FACT</td><td>TARIFICATION</td><td>M TAMTO</td></tr>
                            <tr>。<td>PRDTS STOCK ZERO</td><td>TARIFICATION</td><td>M TAMTO</td></tr>
                            <tr>。<td>RAPPORT AG</td><td>RESPONSABLE D'EXPLOITATION</td><td>M WOUABE JEAN</td></tr>
                            <tr>。<td>RAPPORT ACTIVITE AG</td><td>COMMERCIAL / MARKETING</td><td>SECRETAIRE</td></tr>
                            <tr>。<td>BON NON TRAITE</td><td>FACTURATION</td><td>M DEFFO JEAN</td></tr>
                            <tr>。<td>GESTIONS INCIDENTS</td><td>AUDIT ET CONTROLE INTERNE</td><td>M FONKOU JEAN-JACQUES</td></tr>
                            <tr>。<td>AUTRES INCIDENTS</td><td>RESPONSABLE D'EXPLOITATION</td><td>M WOUABE JEAN</td></tr>
                            <tr>。<td>PB LOGISTIQUE</td><td>LOGISTIQUE</td><td>M DEFFEU BERTRAND</td></tr>
                            <tr>。<td>ARTICLES NON PRESENTS</td><td>FACTURATION</td><td>M DEFFO JEAN PIERRE</td></tr>
                            <tr>。<td>PRDTS OBSELETES</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>PRDTS AVARIES</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>SOLUTIONS AG</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND / Mme MOKO KEVINE</td></tr>
                            <tr>。<td>GAP</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>OBJECTIFS VENTES</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>CLIENTS NEW 20/80</td><td>COMMERCIAUX</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>NON PRESENTS</td><td>FACTURATION</td><td>M DEFFO JEAN PIERRE</td></tr>
                            <tr>。<td>REAJUSTEMENT CDE</td><td>ACHAT IMPORT</td><td>M DJEMBISSI PAUL</td></tr>
                            <tr>。<td>NON CONFORMITE</td><td>ACHAT IMPORT</td><td>M DJEMBISSI PAUL</td></tr>
                            <tr>。<td>FORTS STOCK</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>PRDTS PEREMPTION</td><td>COMMERCIAL</td><td>M WOUCHE ARMAND</td></tr>
                            <tr>。<td>ETAT KPI</td><td>RESPONSABLE D'EXPLOITATION</td><td>M WOUABE JEAN</td></tr>
                            <tr>。<td>CHECKLIST SERVICE</td><td>RESPONSABLE D'EXPLOITATION</td><td>M WOUABE JEAN</td></tr>
                            <tr>。<td>ETATS STATS AGENCES</td><td>RESPONSABLE D'EXPLOITATION</td><td>M WOUABE JEAN</td></tr>
                        </tbody>
                    </table>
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
        
        $('#result-count').html(' (' + visibleCount + ' solution' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-solution').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var type = $row.find('td:eq(1)').text().toLowerCase();
                var pilote = $row.find('td:eq(2)').text().toLowerCase();
                var service = $row.find('td:eq(3)').text().toLowerCase();
                
                if (type.indexOf(searchTerm) !== -1 || 
                    pilote.indexOf(searchTerm) !== -1 || 
                    service.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune solution ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 solution)');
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
    
    $('#search-solution').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Ajout
    $('.AddSolutionAg').click(function(e) {
        e.preventDefault();
        $('#modalAddSolutionAg').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-AddSolutionAg1').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterAg').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterAg').hide();
                $('#modalAddSolutionAg').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterAg').hide();
                alert('Erreur lors de l\'ajout');
            }
        });
    });
    
    // Modification
    $('.miseJourSolutionAg').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerAg').html('');
        $('#loaderAg').show();
        $('#modal-UpdateSolutionAg').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderAg').hide(); $('#chargerAg').html(data); },
            error: function() { $('#loaderAg').hide(); $('#chargerAg').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // FAQ
    $('.btnFAQ').click(function(e) {
        e.preventDefault();
        $('#modal-proceduresVentesFAQ').modal('show');
    });
    
    // Charte Responsabilité
    $('.btnCharteResp').click(function(e) {
        e.preventDefault();
        $('#modal-charteResponsabilite').modal('show');
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>