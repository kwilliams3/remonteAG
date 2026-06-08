<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalArticles = !empty($veilles2080) ? count($veilles2080) : 0;
$prioriteHaute = 0;
$prioriteMoyenne = 0;
$prioriteBasse = 0;

if (!empty($veilles2080)) {
    foreach ($veilles2080 as $article) {
        $priorite = isset($article['priorite']) ? strtolower(trim($article['priorite'])) : '';
        if ($priorite == 'haute' || $priorite == 'high' || $priorite == 'élevée') {
            $prioriteHaute++;
        } elseif ($priorite == 'moyenne' || $priorite == 'medium') {
            $prioriteMoyenne++;
        } else {
            $prioriteBasse++;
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
    --orange: #fd7e14;
}
.modal { z-index: 1050 !important; }
.modal-backdrop { z-index: 1040 !important; }
.modal-dialog:not(.modal-dialog-centered) { margin-top: 80px !important; }
.modal-content { border-radius:12px; box-shadow:0 10px 50px rgba(0,0,0,0.3); }

.veilles-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.priorite-haute { background:var(--danger-light); border-left:4px solid var(--danger); }
.priorite-haute .stat-value { color:var(--danger); }
.priorite-moyenne { background:var(--warning-light); border-left:4px solid var(--warning); }
.priorite-moyenne .stat-value { color:var(--warning); }
.priorite-basse { background:var(--success-light); border-left:4px solid var(--success); }
.priorite-basse .stat-value { color:var(--success); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }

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

/* Badges de priorité */
.priorite-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.priorite-haute-badge { background:var(--danger-light); color:#c0392b; }
.priorite-moyenne-badge { background:var(--warning-light); color:#b36b00; }
.priorite-basse-badge { background:var(--success-light); color:#13863c; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; }
.action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; background:white; border:1px solid var(--gray-border); color:var(--dark); transition:all 0.2s ease; text-decoration:none; }
.action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); text-decoration:none; color:white; }
.action-btn.info:hover { background:var(--info); border-color:var(--info); }
.action-btn.primary:hover { background:var(--primary); border-color:var(--primary); }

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

<div class="veilles-container">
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
                Articles 20/80
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-chart-line"></i> ARTICLES VEILLES 20/80</h1>
        <p class="banner-subtitle">
            Suivi des articles stratégiques • Analyse des prix concurrents et actions commerciales
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-cubes" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-articles"><?php echo $totalArticles; ?></div>
                    <div class="stat-label">Total articles</div>
                </div>
            </div>
            <div class="stat-item priorite-haute">
                <i class="fa fa-arrow-up" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $prioriteHaute; ?></div>
                    <div class="stat-label">Priorité haute</div>
                </div>
            </div>
            <div class="stat-item priorite-moyenne">
                <i class="fa fa-arrow-right" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $prioriteMoyenne; ?></div>
                    <div class="stat-label">Priorité moyenne</div>
                </div>
            </div>
            <div class="stat-item priorite-basse">
                <i class="fa fa-arrow-down" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $prioriteBasse; ?></div>
                    <div class="stat-label">Priorité basse</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('veille.index') ?>" class="modern-action-btn">
                <i class="fa fa-arrow-left btn-icon" style="color:var(--primary);"></i>
                <span class="btn-text">Retour</span>
                <span class="btn-subtext">Accueil veille</span>
            </a>
            <?php
            $privileges = 'Administrateur,Commercial,ChefLigne,Commerciaux,Agence';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn MiseJourArticles" style="background:linear-gradient(135deg, var(--primary), var(--primary-dark)); color:white;">
                <i class="fa fa-upload btn-icon"></i>
                <span class="btn-text">Mise à jour</span>
                <span class="btn-subtext">Importer articles</span>
            </a>
            <?php } ?>
            <a href="<?= App::url('reponsesVeilles2080.index') ?>" class="modern-action-btn">
                <i class="fa fa-reply-all btn-icon" style="color:var(--success);"></i>
                <span class="btn-text">Réponses veilles</span>
                <span class="btn-subtext">Voir les réponses</span>
            </a>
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
                               placeholder="Rechercher par code article, désignation, famille..."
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

    <!-- Table des articles veilles 20/80 -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des articles veilles 20/80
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
                        <th>Code article</th>
                        <th>Désignation</th>
                        <th>Famille</th>
                        <th>Famille détail</th>
                        <th>Priorité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($veilles2080)): ?>
                        <?php foreach ($veilles2080 as $article): ?>
                            <?php 
                                $priorite = isset($article['priorite']) ? trim($article['priorite']) : 'Basse';
                                $prioriteClass = 'priorite-basse-badge';
                                if (strtolower($priorite) == 'haute' || strtolower($priorite) == 'high' || strtolower($priorite) == 'élevée') {
                                    $prioriteClass = 'priorite-haute-badge';
                                } elseif (strtolower($priorite) == 'moyenne' || strtolower($priorite) == 'medium') {
                                    $prioriteClass = 'priorite-moyenne-badge';
                                }
                                
                                $dateEntree = '';
                                if (!empty($article['dateEntree'])) {
                                    if (is_object($article['dateEntree'])) {
                                        $dateEntree = $article['dateEntree']->format('d-m-Y');
                                    } else {
                                        $dateEntree = date('d-m-Y', strtotime($article['dateEntree']));
                                    }
                                }
                            ?>
                            <tr>
                                <td><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($article['codex3']); ?></strong></td>
                                <td class="center"><?php echo htmlspecialchars($article['designation']); ?></td>
                                <td><?php echo htmlspecialchars($article['famille']); ?></td>
                                <td><?php echo htmlspecialchars($article['familleDetail']); ?></td>
                                <td><span class="priorite-badge <?php echo $prioriteClass; ?>"><?php echo htmlspecialchars($priorite); ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info reponsesVeille2080" href="#" 
                                           data-code="<?php echo htmlspecialchars($article['codex3']); ?>" 
                                           data-famille="<?php echo htmlspecialchars($article['famille']); ?>" 
                                           data-designation="<?php echo htmlspecialchars($article['designation']); ?>" 
                                           title="Ajouter une réponse sur cet article">
                                            <i class="fa fa-reply"></i>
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
                                    <h4>Aucun article trouvé</h4>
                                    <p>Aucun article veille 20/80 n'a été trouvé</p>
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

<!-- MODAL MISE À JOUR ARTICLES -->
<div id="modal-MiseJourArticles" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-upload"></i> Mise à jour des articles 20/80</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.veilles2080.MiseJourArticles') ?>" id="form-MiseJourArticles" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-excel-o"></i> Fichier Excel</label>
                        <input class="modern-form-control" id="fichierArt" name="fichierArt" type="file" accept=".xlsx,.xls" required>
                        <small class="text-muted">Format accepté : .xlsx, .xls</small>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Importer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterM modern-loader" style="display:none; text-align:center; margin-top:15px;">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p>Import en cours...</p>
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

<!-- MODAL AJOUT RÉPONSE VEILLE -->
<div id="modal-addReponsesVeilles2080" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-reply"></i> Ajouter une réponse veille</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.reponsesVeilles2080.ajouterVeille2080') ?>" id="form-ajouterVeille2080">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-barcode"></i> Code Article</label>
                                <input type="text" class="modern-form-control codeArtVeil2080" id="codeArtVeil2080" name="codeArtVeil2080" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-tags"></i> Famille</label>
                                <input type="text" class="modern-form-control familleArtVeil2080" id="familleArtVeil2080" name="familleArtVeil2080" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-align-left"></i> Désignation</label>
                        <input type="text" class="modern-form-control designationArtVeil2080" id="designationArtVeil2080" name="designationArtVeil2080" readonly>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-users"></i> Catégorie Client</label>
                                <select class="modern-form-control" id="CategorieVeil2080" name="CategorieVeil2080" required>
                                    <option value="">Choisir la catégorie</option>
                                    <option value="B2C">B2C</option>
                                    <option value="B2R">B2R</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-money"></i> Prix SOREPCO</label>
                                <input type="number" step="0.01" class="modern-form-control" id="prixVeil2080" name="prixVeil2080" placeholder="Entrer le prix">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-building"></i> Nom Concurrent</label>
                                <select class="modern-form-control" id="nomConcurrent2080" name="nomConcurrent2080" required>
                                    <option value="">Choisir le concurrent</option>
                                    <?php if (!empty($concurrents)): ?>
                                        <?php foreach ($concurrents as $concurrent): ?>
                                            <option value="<?= $concurrent['id']; ?>"><?= htmlspecialchars($concurrent['designation']); ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">La liste est vide...</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="modern-form-label"><i class="fa fa-money"></i> Prix Concurrent</label>
                                <input type="number" step="0.01" class="modern-form-control" id="prixConCurrentVeil2080" name="prixConCurrentVeil2080" placeholder="Entrer le prix">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control" id="observationAg2080" name="observationAg2080" placeholder="Description" rows="4"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegister2080 modern-loader" style="display:none; text-align:center; margin-top:15px;">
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
        
        $('#result-count').html(' (' + visibleCount + ' article' + (visibleCount > 1 ? 's' : '') + ')');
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
                var code = $row.find('td:eq(1)').text().toLowerCase();
                var designation = $row.find('td:eq(2)').text().toLowerCase();
                var famille = $row.find('td:eq(3)').text().toLowerCase();
                
                if (code.indexOf(searchTerm) !== -1 || 
                    designation.indexOf(searchTerm) !== -1 || 
                    famille.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun article ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 article)');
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
    
    // Modal Mise à jour articles
    $('.MiseJourArticles').click(function(e) {
        e.preventDefault();
        $('#modal-MiseJourArticles').modal('show');
    });
    
    // Formulaire d'import
    $('#form-MiseJourArticles').submit(function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        $('.loaderRegisterM').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.loaderRegisterM').hide();
                $('#modal-MiseJourArticles').modal('hide');
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message || 'Erreur lors de l\'import');
                }
            },
            error: function() {
                $('.loaderRegisterM').hide();
                alert('Erreur lors de l\'import');
            }
        });
    });
    
    // Modal réponse veille
    $('.reponsesVeille2080').click(function(e) {
        e.preventDefault();
        var code = $(this).data('code');
        var famille = $(this).data('famille');
        var designation = $(this).data('designation');
        
        $('.codeArtVeil2080').val(code);
        $('.familleArtVeil2080').val(famille);
        $('.designationArtVeil2080').val(designation);
        
        $('#modal-addReponsesVeilles2080').modal('show');
    });
    
    // Formulaire d'ajout réponse
    $('#form-ajouterVeille2080').submit(function(e) {
        e.preventDefault();
        $('.loaderRegister2080').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegister2080').hide();
                $('#modal-addReponsesVeilles2080').modal('hide');
                alert('Réponse enregistrée avec succès');
                // Optionnel: recharger la page ou la liste des réponses
            },
            error: function() {
                $('.loaderRegister2080').hide();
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