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
$totalPropositions = !empty($newPrdts) ? count($newPrdts) : 0;
$propositionsEnCours = 0;
$propositionsTermine = 0;
$propositionsAnnule = 0;
$observationsChefLigne = 0;
$observationsAchat = 0;

if (!empty($newPrdts)) {
    foreach ($newPrdts as $proposition) {
        $statut = isset($proposition['statut']) ? trim($proposition['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En Cours  ' || $statut == 'En Cours') {
            $propositionsEnCours++;
        } elseif ($statut == 'Termine' || $statut == 'Terminé') {
            $propositionsTermine++;
        } elseif ($statut == 'Annule' || $statut == 'Annulé') {
            $propositionsAnnule++;
        }
        
        if (!empty($proposition['observationChefLigne'])) $observationsChefLigne++;
        if (!empty($proposition['observationAchat'])) $observationsAchat++;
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

.newprdt-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.add-newprdt-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-newprdt-btn:hover { color:white; }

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

<div class="newprdt-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Nouveaux produits
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-plus-circle"></i> NOUVEAUX PRODUITS PROPOSÉS</h1>
        <p class="banner-subtitle">
            Gestion des propositions de nouveaux produits • Suivi des observations
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-shopping-bag" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalPropositions; ?></div>
                    <div class="stat-label">Total propositions</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $propositionsEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $propositionsTermine; ?></div>
                    <div class="stat-label">Terminées</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $propositionsAnnule; ?></div>
                    <div class="stat-label">Annulées</div>
                </div>
            </div>
        </div>
        
        <div class="legend-grid">
            <div class="legend-item">
                <span class="legend-color rouge"></span>
                <span>ROUGE : Modifications SCE COMMERCIAL (Chef de ligne)</span>
            </div>
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE ACHAT</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('newPrdt.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Propositions archivées</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur,ChefLigne,Ld Alimentaire,Commerciaux,Commercial';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-newprdt-btn ajouterNewPrdt">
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
                        <input type="text" id="search-newprdt" class="search-input" 
                               placeholder="Rechercher par désignation, famille, agence..."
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
                Liste des nouveaux produits proposés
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
                        <th>Désignation</th>
                        <th>Famille</th>
                        <th>Agence / User</th>
                        <th>Observation</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($newPrdts)): ?>
                        <?php foreach ($newPrdts as $proposition): 
                            $piece = "http://192.168.0.13:8088/IncidentsAG2/PhotosNewPrdts/".$proposition['imagePrdt'];
                            $piece01 = "http://192.168.0.13:8088/IncidentsAG2/BonsNewPrdts/".$proposition['bonCde'];
                            
                            $rowClass = '';
                            if(!empty($proposition['observationChefLigne'])){
                                $rowClass = 'row-danger';
                            }elseif(!empty($proposition['observationAchat'])){
                                $rowClass = 'row-success';
                            }
                            
                            $statusText = isset($proposition['statut']) ? trim($proposition['statut']) : 'En cours';
                            if($statusText == 'En cours  ') $statusText = 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $observation = isset($proposition['observationChefLigne']) ? htmlspecialchars(substr($proposition['observationChefLigne'], 0, 35)) : '';
                            if(empty($observation) && !empty($proposition['observationAchat'])){
                                $observation = htmlspecialchars(substr($proposition['observationAchat'], 0, 35));
                            }
                            
                            $dateEntree = '';
                            if (!empty($proposition['dateEntree'])) {
                                if (is_object($proposition['dateEntree'])) {
                                    $dateEntree = $proposition['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($proposition['dateEntree']));
                                }
                            }
                            
                            $privilegesChef = 'Administrateur,ChefLigne';
                            $privilegesAchat = 'Administrateur,Achat';
                            $privilegesCommercial = 'Commercial,Administrateur,ChefLigne';
                            $showStatut = (in_array($user['privilege'], explode(',', $privilegesCommercial)) && ($statusText == 'En cours' || $statusText == 'En cours  ' || empty($statusText)));
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td class="center"><strong><?php echo htmlspecialchars($proposition['designation']); ?></strong></td>
                                <td><?php echo htmlspecialchars($proposition['famille']); ?></td>
                                <td><?php echo htmlspecialchars($proposition['agence']); ?><br><small><?php echo htmlspecialchars($proposition['login']); ?></small></td>
                                <td><?php echo $observation . (strlen($observation) >= 35 ? '...' : ''); ?></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsNewPrdt" href="#" data-url="<?= App::url('ajax.newPrdt.detailNewPrdt') ?>" data-agence="<?= $proposition['agence']; ?>" data-article="<?= $proposition['designation']; ?>" data-id="<?= $proposition['idNewPrdt']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <a class="action-btn info detailsPhotoNewPrdt" href="#" data-url="<?= App::url('ajax.newPrdt.detailPhoto') ?>" data-id="<?= $proposition['idNewPrdt']; ?>" title="Photo">
                                            <i class="fa fa-picture-o"></i>
                                        </a>
                                        <?php if(!empty($proposition['imagePrdt'])): ?>
                                        <a class="action-btn upload" href="<?= $piece; ?>" download="<?= $proposition['imagePrdt']; ?>" target="_blank" title="Télécharger image">
                                            <i class="fa fa-download"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(!empty($proposition['bonCde'])): ?>
                                        <a class="action-btn upload" href="<?= $piece01; ?>" download="<?= $proposition['bonCde']; ?>" target="_blank" title="Télécharger bon">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesChef))): ?>
                                        <a class="action-btn success miseJourNewPrdt" href="#" data-url="<?= App::url('ajax.newPrdt.miseJourNewPrdtChefLigne') ?>" data-agence="<?= $proposition['agence']; ?>" data-article="<?= $proposition['designation']; ?>" data-id="<?= $proposition['idNewPrdt']; ?>" title="Observation Chef de ligne">
                                            <i class="fa fa-file-text"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesAchat))): ?>
                                        <a class="action-btn warning miseJourNewPrdtAchat" href="#" data-url="<?= App::url('ajax.newPrdt.miseJourNewPrdtAchat') ?>" data-agence="<?= $proposition['agence']; ?>" data-article="<?= $proposition['designation']; ?>" data-id="<?= $proposition['idNewPrdt']; ?>" title="Observation Service Achat">
                                            <i class="fa fa-credit-card"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if($showStatut): ?>
                                        <a class="action-btn purple statutNewPrdt" href="#" data-id="<?= $proposition['idNewPrdt']; ?>" data-agence="<?= $proposition['agence']; ?>" data-article="<?= $proposition['designation']; ?>" title="Changer statut">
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
                                    <i class="fa fa-plus-circle"></i>
                                    <h4>Aucune proposition</h4>
                                    <p>Aucune proposition de nouveau produit n'a été trouvée</p>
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
<div id="modal-DetailsNewPrdt" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de la proposition</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerPrdt" class="chargerDetails"></div>
                <div id="loaderPrdt" class="modern-loader" style="display:none;">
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

<!-- MODAL OBSERVATION CHEF LIGNE -->
<div id="modal-MiseJourNewPrdt" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-file-text"></i> Observation - Chef de ligne</h5>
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

<!-- MODAL OBSERVATION ACHAT -->
<div id="modal-MiseJourNewPrdtAchat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-credit-card"></i> Observation - Service Achat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsAchat" class="chargerDetailsObsAchat"></div>
                <div id="loaderObsAchat" class="modern-loader" style="display:none;">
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

<!-- MODAL AJOUT -->
<div id="modal-AjouterNewPrdt" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus"></i> Ajouter un produit à proposer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.newPrdt.ajouterNewPrdt') ?>" id="form-ajouterNewPrdt" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Famille article</label>
                        <select class="modern-form-control" id="famillePrdt" name="famillePrdt" required>
                            <option value="">Choisir la famille d'article</option>
                            <?php if (!empty($familles)): ?>
                                <?php foreach ($familles as $famille): ?>
                                    <option value="<?= htmlspecialchars($famille['FAMILLE']); ?>"><?= htmlspecialchars($famille['FAMILLE']); ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">La liste est vide....</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-text-o"></i> Désignation article</label>
                        <input type="text" class="modern-form-control" id="designationPrdt" name="designationPrdt" placeholder="Entrer la désignation de l'article" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-user"></i> Nom émetteur</label>
                        <input type="text" class="modern-form-control" id="emetteurPrdt" name="emetteurPrdt" placeholder="Entrer le nom de l'émetteur" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Motivation</label>
                        <textarea class="modern-form-control" id="motivationPrdt" name="motivationPrdt" placeholder="Description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-list"></i> Caractéristiques du produit</label>
                        <textarea class="modern-form-control" id="caracteristiquesPrdt" name="caracteristiquesPrdt" placeholder="Entrer les caractéristiques du produit" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-cubes"></i> Quantité à commander</label>
                        <input type="text" class="modern-form-control" id="qtiteCmdPrdt" name="qtiteCmdPrdt" placeholder="Entrer la quantité à commander" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-money"></i> Prix vente compétitif</label>
                        <input type="number" class="modern-form-control" id="prixVenteNewPrdt" name="prixVenteNewPrdt" placeholder="Entrer le prix de vente compétitif" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-users"></i> Liste des potentiels clients</label>
                        <textarea class="modern-form-control" id="clientsPrdt" name="clientsPrdt" placeholder="Lister les potentiels clients de ce produit" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-eye"></i> Liste des veilles effectuées sur le produit</label>
                        <textarea class="modern-form-control" id="veilleNewPrdt" name="veilleNewPrdt" placeholder="Lister les veilles effectuées sur ce produit" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-pdf-o"></i> Bon de commande</label>
                        <input type="file" class="modern-form-control" id="bonCdeNewPrdt" name="bonCdeNewPrdt" accept=".pdf,.jpg,.png" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-image"></i> Image produit</label>
                        <input type="file" class="modern-form-control" id="imagePrdt" name="imagePrdt" accept=".jpg,.png,.jpeg" required>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterPrdt modern-loader" style="display:none;">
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
<div id="modalStatutstatutNewPrdt" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-exchange-alt"></i> Changer le statut</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.newPrdt.statutNewPrdt') ?>" id="form-statutNewPrdt">
                    <input type="hidden" class="idNewPrdt" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--warning);"></i>
                        Voulez-vous vraiment changer le statut ?
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" id="btnEnCoursNewPrdt" value="En cours" class="btn-modern" style="background:var(--warning); color:white;">
                            <i class="fa fa-clock-o"></i> En cours
                        </button>
                        <button type="button" id="btnTermineNewPrdt" value="Termine" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Terminé
                        </button>
                        <button type="button" id="btnAnnuleNewPrdt" value="Annule" class="btn-modern btn-modern-danger">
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
        
        $('#result-count').html(' (' + visibleCount + ' proposition' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-newprdt').val().trim().toLowerCase();
        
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
                var famille = $row.find('td:eq(2)').text().toLowerCase();
                var agence = $row.find('td:eq(3)').text().toLowerCase();
                
                if (designation.indexOf(searchTerm) !== -1 || 
                    famille.indexOf(searchTerm) !== -1 || 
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucune proposition ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 proposition)');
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
    
    $('#search-newprdt').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Événements pour les modales
    $('.detailsNewPrdt').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerPrdt').html('');
        $('#loaderPrdt').show();
        $('#modal-DetailsNewPrdt').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderPrdt').hide(); $('#chargerPrdt').html(data); },
            error: function() { $('#loaderPrdt').hide(); $('#chargerPrdt').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.detailsPhotoNewPrdt').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerPrdt').html('');
        $('#loaderPrdt').show();
        $('#modal-DetailsNewPrdt').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderPrdt').hide(); $('#chargerPrdt').html(data); },
            error: function() { $('#loaderPrdt').hide(); $('#chargerPrdt').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourNewPrdt').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourNewPrdt').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.miseJourNewPrdtAchat').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerObsAchat').html('');
        $('#loaderObsAchat').show();
        $('#modal-MiseJourNewPrdtAchat').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderObsAchat').hide(); $('#chargerObsAchat').html(data); },
            error: function() { $('#loaderObsAchat').hide(); $('#chargerObsAchat').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    $('.statutNewPrdt').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutstatutNewPrdt .idNewPrdt').val(id);
        $('#modalStatutstatutNewPrdt').modal('show');
    });
    
    $('.ajouterNewPrdt').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterNewPrdt').modal('show');
    });
    
    // Changement de statut
    $('#btnEnCoursNewPrdt, #btnTermineNewPrdt, #btnAnnuleNewPrdt').click(function() {
        var statut = $(this).val();
        var id = $('#modalStatutstatutNewPrdt .idNewPrdt').val();
        
        $.ajax({
            url: '<?= App::url('ajax.newPrdt.statutNewPrdt') ?>',
            type: 'POST',
            data: {id: id, statut: statut},
            success: function() {
                $('#modalStatutstatutNewPrdt').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors du changement de statut');
            }
        });
    });
    
    // Formulaire d'ajout avec gestion des fichiers
    $('#form-ajouterNewPrdt').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterPrdt').show();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterPrdt').hide();
                $('#modal-AjouterNewPrdt').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterPrdt').hide();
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