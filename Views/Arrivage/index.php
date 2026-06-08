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
$totalArrivages = !empty($arrivages) ? count($arrivages) : 0;
$arrivagesEnCours = 0;
$arrivagesTermine = 0;
$arrivagesAnnule = 0;

if (!empty($arrivages)) {
    foreach ($arrivages as $arrivage) {
        $statut = isset($arrivage['statut']) ? trim($arrivage['statut']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En cours  ' || $statut == 'En Cours') {
            $arrivagesEnCours++;
        } elseif ($statut == 'Termine' || $statut == 'Terminé') {
            $arrivagesTermine++;
        } elseif ($statut == 'Annule' || $statut == 'Annulé') {
            $arrivagesAnnule++;
        }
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
}
.modal { z-index: 1050 !important; }
.modal-backdrop { z-index: 1040 !important; }
.modal-dialog:not(.modal-dialog-centered) { margin-top: 80px !important; }
.modal-content { border-radius:12px; box-shadow:0 10px 50px rgba(0,0,0,0.3); }

.arrivages-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.add-arrivage-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-arrivage-btn:hover { color:white; }
.update-arrivage-btn { background:linear-gradient(135deg, var(--purple), #6c3483); border:none; color:white; }
.update-arrivage-btn:hover { color:white; }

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
.btn-modern-danger { background:linear-gradient(135deg,#e74c3c,#c0392b); color:white; }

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

<div class="arrivages-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Arrivages
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-truck"></i> PRODUITS EN ARRIVAGE</h1>
        <p class="banner-subtitle">
            Suivi des arrivages de produits • Gestion des stocks et réapprovisionnement
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-list" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-arrivages"><?php echo $totalArrivages; ?></div>
                    <div class="stat-label">Total arrivages</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $arrivagesEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $arrivagesTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $arrivagesAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('arrivage.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Arrivages terminés</span>
            </a>
            <?php
            $privileges = 'Achat,Administrateur';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-arrivage-btn ajouterArrivage">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvel arrivage</span>
            </a>
            <a href="#" class="modern-action-btn update-arrivage-btn miseJourArrivage">
                <i class="fa fa-upload btn-icon"></i>
                <span class="btn-text">Mise à jour</span>
                <span class="btn-subtext">Mise à jour arrivage</span>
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
                        <input type="text" id="search-arrivage" class="search-input" 
                               placeholder="Rechercher par code, désignation..."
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

    <!-- Table des arrivages -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des produits en arrivage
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
                        <th>Code X3 / Code Sage</th>
                        <th>Désignation</th>
                        <th class="center">Qté</th>
                        <th>Date probable</th>
                        <th>Observations</th>
                        <th class="center">Statut</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($arrivages)): ?>
                        <?php foreach ($arrivages as $arrivage): ?>
                            <?php 
                                $statusText = isset($arrivage['statut']) ? trim($arrivage['statut']) : 'En cours';
                                if($statusText == 'En cours  ') $statusText = 'En cours';
                                $statusClass = 'status-encours';
                                if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                                elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                                
                                $dateEntree = '';
                                if (!empty($arrivage['dateEntree'])) {
                                    if (is_object($arrivage['dateEntree'])) {
                                        $dateEntree = $arrivage['dateEntree']->format('d-m-Y');
                                    } else {
                                        $dateEntree = date('d-m-Y', strtotime($arrivage['dateEntree']));
                                    }
                                }
                                
                                $dateProbable = '';
                                if (!empty($arrivage['dateProbaleArrivee'])) {
                                    if (is_object($arrivage['dateProbaleArrivee'])) {
                                        $dateProbable = $arrivage['dateProbaleArrivee']->format('d-m-Y');
                                    } else {
                                        $dateProbable = date('d-m-Y', strtotime($arrivage['dateProbaleArrivee']));
                                    }
                                }
                                
                                $showStatut = (in_array($user['privilege'], explode(',', $privileges)) && ($statusText == 'En cours' || $statusText == 'En cours  ' || empty($statusText)));
                            ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td><?php echo htmlspecialchars($arrivage['codeX3']); ?><br><small class="text-muted"><?php echo htmlspecialchars($arrivage['codeArticle']); ?></small></td>
                                <td><?php echo htmlspecialchars($arrivage['designation']); ?></td>
                                <td class="center"><strong><?php echo (int)$arrivage['qtite']; ?></strong></td>
                                <td><?php echo $dateProbable; ?></td>
                                <td><?php echo htmlspecialchars(substr($arrivage['observationsAchat'], 0, 40)); ?></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsArrivage" href="#" data-url="<?= App::url('ajax.arrivage.detailsArrivage') ?>" data-id="<?php echo $arrivage['idArrivage']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-truck"></i>
                                    <h4>Aucun arrivage</h4>
                                    <p>Aucun produit en arrivage n'a été trouvé</p>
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

<!-- MODAL AJOUT ARRIVAGE (RECHERCHE ARTICLE) -->
<div id="modal-AjouterArrivage" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un produit en arrivage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.arrivage.searchArticle') ?>" id="form-searchArticleArrivage">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-barcode"></i> Code Article</label>
                        <input type="text" class="modern-form-control" id="codeArtArrivage" name="codeArtArrivage" placeholder="Entrer le code de l'article" required>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterArrivage modern-loader" style="display:none;">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p>Recherche en cours...</p>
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

<!-- MODAL MISE À JOUR ARRIVAGE -->
<div id="modal-MiseJourArrivage" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-upload"></i> Mise à jour des articles en arrivage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.arrivage.miseJourArticleArrivages') ?>" id="form-miseJourArticleArrivage" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-excel-o"></i> Fichier Excel</label>
                        <input class="modern-form-control" id="fichierMiseJourArrivage" name="fichierMiseJourArrivage" type="file" accept=".xlsx,.xls">
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar"></i> Date d'arrivée effective</label>
                        <input type="date" class="modern-form-control" id="dateEffectiveArrivage" name="dateEffectiveArrivage" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Commentaires</label>
                        <textarea class="modern-form-control" id="CommentaireMiseJourArrivage" name="CommentaireMiseJourArrivage" placeholder="Entrer les commentaires" rows="4"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterMiseJourArrivageArt modern-loader" style="display:none;">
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

<!-- MODAL DÉTAILS ARRIVAGE -->
<div id="modal-DetailsArrivage" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'arrivage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerArrivage" class="chargerDetailsArrivage"></div>
                <div id="loaderArrivage" class="modern-loader" style="display:none;">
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

<!-- MODAL AJOUTER ARTICLE ARRIVAGE (FICHIER EXCEL) -->
<div id="modal-AjouterArrivageArticle" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter des articles en arrivage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.arrivage.ajouterArticleArrivages') ?>" id="form-AjouterArticleArrivage" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-excel-o"></i> Fichier Excel</label>
                        <input class="modern-form-control" id="fichierArrivage" name="fichierArrivage" type="file" accept=".xlsx,.xls" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar"></i> Date probable d'arrivée</label>
                        <input type="date" class="modern-form-control" id="dateProArrivageArt" name="dateProArrivageArt" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Commentaires</label>
                        <textarea class="modern-form-control" id="CommentaireArrivageArt" name="CommentaireArrivageArt" placeholder="Entrer les commentaires" rows="4"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegisterArrivageArt modern-loader" style="display:none;">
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
        
        $('#result-count').html(' (' + visibleCount + ' produit' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-arrivage').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var code = $row.find('td:eq(1)').text().toLowerCase();
                var designation = $row.find('td:eq(2)').text().toLowerCase();
                
                if (code.indexOf(searchTerm) !== -1 || designation.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="8" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun produit ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 produit)');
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
            var statut = $row.find('td:eq(6)').text().trim().toLowerCase();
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
    
    $('#search-arrivage').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails arrivage
    $('.detailsArrivage').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerArrivage').html('');
        $('#loaderArrivage').show();
        $('#modal-DetailsArrivage').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loaderArrivage').hide(); $('#chargerArrivage').html(data); },
            error: function() { $('#loaderArrivage').hide(); $('#chargerArrivage').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Ajouter arrivage
    $('.ajouterArrivage').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterArrivage').modal('show');
    });
    
    // Mise à jour arrivage
    $('.miseJourArrivage').click(function(e) {
        e.preventDefault();
        $('#modal-MiseJourArrivage').modal('show');
    });
    
    // Formulaire recherche article
    $('#form-searchArticleArrivage').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterArrivage').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterArrivage').hide();
                $('#modal-AjouterArrivage').modal('hide');
                if (response.success || response.indexOf('success') !== -1) {
                    location.reload();
                } else {
                    alert('Erreur: ' + response);
                }
            },
            error: function() {
                $('.loaderRegisterArrivage').hide();
                alert('Erreur lors de la recherche');
            }
        });
    });
    
    // Formulaire mise à jour arrivage
    $('#form-miseJourArticleArrivage').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterMiseJourArrivageArt').show();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterMiseJourArrivageArt').hide();
                $('#modal-MiseJourArrivage').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterMiseJourArrivageArt').hide();
                alert('Erreur lors de la mise à jour');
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