<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalArticles = !empty($presentations) ? count($presentations) : 0;
$articlesEnCours = 0;
$articlesTermine = 0;
$articlesAnnule = 0;

if (!empty($presentations)) {
    foreach ($presentations as $article) {
        $statut = isset($article['statut1']) ? trim($article['statut1']) : 'En cours';
        if ($statut == 'En cours' || $statut == 'En Cours') $articlesEnCours++;
        elseif ($statut == 'Termine' || $statut == 'Terminé') $articlesTermine++;
        elseif ($statut == 'Annule' || $statut == 'Annulé') $articlesAnnule++;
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

<!-- TYPEAHEAD -->
<script src="Public/js/typeahead.js"></script>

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

.presentation-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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
.legend-color.vert { background:var(--success); }
.legend-color.bleu { background:var(--info); }

.actions-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px; margin-bottom:20px; }
.modern-action-btn { display:flex; flex-direction:column; align-items:center; padding:15px 10px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; box-shadow:var(--shadow); }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.btn-icon { font-size:18px; margin-bottom:8px; }
.btn-text { font-weight:600; font-size:13px; }
.btn-subtext { font-size:10px; color:var(--gray); margin-top:3px; }
.add-presentation-btn { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color:white; }
.add-presentation-btn:hover { color:white; }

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
.row-danger { background:var(--success-light); border-left:4px solid var(--success); }
.row-info { background:var(--info-light); border-left:4px solid var(--info); }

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
.action-btn.danger:hover { background:var(--danger); border-color:var(--danger); }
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

.typeahead, .tt-query, .tt-hint { width: 100%; height: 38px; padding: 8px 12px; font-size: 14px; line-height: 1.428571429; border: 1px solid #ccc; border-radius: 4px; }
.tt-menu { width: 100%; background-color: #fff; border: 1px solid #ccc; border-radius: 4px; box-shadow: 0 5px 10px rgba(0,0,0,.2); }
.tt-suggestion { padding: 8px 12px; font-size: 14px; cursor: pointer; }
.tt-suggestion:hover { background-color: #f5f5f5; }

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

<div class="presentation-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Présentation
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Articles non présents
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-eye-slash"></i> ARTICLES NON PRÉSENTS</h1>
        <p class="banner-subtitle">
            Gestion des articles manquants • Suivi des observations par service
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-list" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value" id="total-articles"><?php echo $totalArticles; ?></div>
                    <div class="stat-label">Total articles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-clock-o" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesEnCours; ?></div>
                    <div class="stat-label">En cours</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-check-circle" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesTermine; ?></div>
                    <div class="stat-label">Terminés</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-ban" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $articlesAnnule; ?></div>
                    <div class="stat-label">Annulés</div>
                </div>
            </div>
        </div>
        
        <div class="legend-grid">
            <div class="legend-item">
                <span class="legend-color vert"></span>
                <span>VERT : Modifications SCE COMMERCIAL (Chef de ligne)</span>
            </div>
            <div class="legend-item">
                <span class="legend-color bleu"></span>
                <span>BLEU : Modifications SCE GESTION STOCK</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('presentation.archives') ?>" class="modern-action-btn" style="background:var(--danger-light); border-color:var(--danger);">
                <i class="fa fa-archive btn-icon" style="color:var(--danger);"></i>
                <span class="btn-text">Archives</span>
                <span class="btn-subtext">Articles archivés</span>
            </a>
            <?php
            $privileges = 'Agence,Administrateur';
            if(in_array($user['privilege'] ,explode(',',$privileges))) {
            ?>
            <a href="#" class="modern-action-btn add-presentation-btn ajouterPresentation">
                <i class="fa fa-plus btn-icon"></i>
                <span class="btn-text">Ajouter</span>
                <span class="btn-subtext">Nouvel article</span>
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
                        <input type="text" id="search-presentation" class="search-input" 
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

    <!-- Table des articles non présents -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des articles non présents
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
                        <th>Code article / Désignation</th>
                        <th>Famille</th>
                        <th>Agence / Statut</th>
                        <th>Observation</th>
                        <th>Statut final</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($presentations)): ?>
                        <?php foreach ($presentations as $article): 
                            $rowClass = '';
                            if(!empty($article['observationCcial'])){
                                $rowClass = 'row-danger';
                            }elseif(!empty($article['observationGesnat'])){
                                $rowClass = 'row-info';
                            }
                            
                            $statusText = isset($article['statut1']) ? trim($article['statut1']) : 'En cours';
                            $statusClass = 'status-encours';
                            if($statusText == 'Termine' || $statusText == 'Terminé') $statusClass = 'status-termine';
                            elseif($statusText == 'Annule' || $statusText == 'Annulé') $statusClass = 'status-annule';
                            
                            $dateEntree = '';
                            if (!empty($article['dateEntree'])) {
                                if (is_object($article['dateEntree'])) {
                                    $dateEntree = $article['dateEntree']->format('d-m-Y');
                                } else {
                                    $dateEntree = date('d-m-Y', strtotime($article['dateEntree']));
                                }
                            }
                            
                            $observation = !empty($article['observationCcial']) ? $article['observationCcial'] : (!empty($article['observationGesnat']) ? $article['observationGesnat'] : $article['observation']);
                            $observation = htmlspecialchars(substr($observation, 0, 35));
                            
                            $privilegesStock = 'Administrateur,GestionStock';
                            $privilegesCcial = 'Administrateur,ChefLigne';
                            $privilegesAchat = 'Administrateur,Achat';
                            $privilegesAgence = 'Administrateur,Agence';
                        ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td><?php echo $dateEntree; ?></td>
                                <td><strong><?php echo htmlspecialchars($article['designation']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($article['codeArticle']); ?></small></td>
                                <td><?php echo htmlspecialchars($article['famille']); ?></td>
                                <td><span class="badge" style="background:var(--info); color:white;"><?php echo htmlspecialchars($article['statut']); ?></span><br><small><?php echo htmlspecialchars($article['login']); ?></small></td>
                                <td><?php echo $observation . (strlen($observation) >= 35 ? '...' : ''); ?></td>
                                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a class="action-btn info detailsPresentation" href="#" data-url="<?= App::url('ajax.presentation.detailPresentation') ?>" data-id="<?php echo $article['idPresentation']; ?>" title="Détails">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesStock))): ?>
                                        <a class="action-btn success miseJourPresentationStock" href="#" data-url="<?= App::url('ajax.presentation.miseJourStock') ?>" data-id="<?php echo $article['idPresentation']; ?>" data-agence="<?php echo $article['statut']; ?>" data-article="<?php echo $article['codeArticle']; ?>" title="Observation stock">
                                            <i class="fa fa-database"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesCcial))): ?>
                                        <a class="action-btn warning miseJourPresentationCcial" href="#" data-url="<?= App::url('ajax.presentation.miseJourCcial') ?>" data-id="<?php echo $article['idPresentation']; ?>" data-agence="<?php echo $article['statut']; ?>" data-article="<?php echo $article['codeArticle']; ?>" title="Observation chef ligne">
                                            <i class="fa fa-users"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesAchat))): ?>
                                        <a class="action-btn purple miseJourPresentationAchat" href="#" data-url="<?= App::url('ajax.presentation.miseJourAchat') ?>" data-id="<?php echo $article['idPresentation']; ?>" data-agence="<?php echo $article['statut']; ?>" data-article="<?php echo $article['codeArticle']; ?>" title="Observation achat">
                                            <i class="fa fa-shopping-cart"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if(in_array($user['privilege'], explode(',', $privilegesAgence)) && empty($article['observationCcial'])): ?>
                                        <a class="action-btn danger statutAgence" href="#" data-id="<?php echo $article['idPresentation']; ?>" data-agence="<?php echo $article['statut']; ?>" data-article="<?php echo $article['codeArticle']; ?>" title="Annuler">
                                            <i class="fa fa-ban"></i>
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
                                    <i class="fa fa-eye-slash"></i>
                                    <h4>Aucun article</h4>
                                    <p>Aucun article non présent n'a été trouvé</p>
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
<div id="modal-DetailsPresentation" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'article non présent</h5>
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

<!-- MODAL OBSERVATION STOCK -->
<div id="modal-MiseJourPresentationStock" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-database"></i> Observation (Service Stock)</h5>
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

<!-- MODAL OBSERVATION COMMERCIAL -->
<div id="modal-MiseJourPresentationCcial" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-users"></i> Observation (Chef de ligne)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsCcial" class="chargerDetailsObs"></div>
                <div id="loaderObsCcial" class="modern-loader" style="display:none;">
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
<div id="modal-MiseJourPresentationAchat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-shopping-cart"></i> Observation (Achat)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsAchat" class="chargerDetailsObs1"></div>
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

<!-- MODAL AJOUT ARTICLE -->
<div id="modal-AjouterPresentation" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Ajouter un article non présent</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.presentation.ajouterPresentation') ?>" id="form-ajouterPresentation">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-barcode"></i> Code Article</label>
                        <input class="modern-form-control typeahead5 scrollable" id="codeArtPres" type="text" placeholder="Entrez le code de l'article" required>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tag"></i> Famille</label>
                        <input type="text" class="modern-form-control" id="familleArtPres" name="familleArtPres" placeholder="Famille de l'article" readonly>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-file-text-o"></i> Désignation</label>
                        <input type="text" class="modern-form-control" id="designationArtPres" name="designationArtPres" placeholder="Désignation de l'article" readonly>
                    </div>
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-comment"></i> Observation</label>
                        <textarea class="modern-form-control" id="observationPres" name="observationPres" placeholder="Faire des observations" rows="4" required></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-primary">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                    <div class="hidden loaderRegister modern-loader" style="display:none;">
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

<!-- MODAL ANNULATION -->
<div id="modalStatutAnnuleRupture" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-ban"></i> Annulation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.presentation.annulerPresentation') ?>" id="form-AnnulerPresentation">
                    <input type="hidden" class="idPresentation" />
                    <p class="text-center" style="font-size:16px; margin-bottom:20px;">
                        <i class="fa fa-question-circle" style="color:var(--danger);"></i>
                        Voulez-vous vraiment annuler cet article ?
                    </p>
                    <div class="text-center">
                        <button type="submit" class="btn-modern btn-modern-danger">
                            <i class="fa fa-ban"></i> Confirmer l'annulation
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
        var searchTerm = $('#search-presentation').val().trim().toLowerCase();
        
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
                var designation = $row.find('td:eq(1)').text().toLowerCase();
                var famille = $row.find('td:eq(2)').text().toLowerCase();
                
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
    
    $('#search-presentation').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Détails
    $('.detailsPresentation').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#charger').html('');
        $('#loader').show();
        $('#modal-DetailsPresentation').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { $('#loader').hide(); $('#charger').html(data); },
            error: function() { $('#loader').hide(); $('#charger').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Stock
    $('.miseJourPresentationStock').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        var agence = $(this).data('agence');
        var article = $(this).data('article');
        
        $('#chargerObs').html('');
        $('#loaderObs').show();
        $('#modal-MiseJourPresentationStock').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id, agence: agence, article: article},
            success: function(data) { $('#loaderObs').hide(); $('#chargerObs').html(data); },
            error: function() { $('#loaderObs').hide(); $('#chargerObs').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Commercial
    $('.miseJourPresentationCcial').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        var agence = $(this).data('agence');
        var article = $(this).data('article');
        
        $('#chargerObsCcial').html('');
        $('#loaderObsCcial').show();
        $('#modal-MiseJourPresentationCcial').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id, agence: agence, article: article},
            success: function(data) { $('#loaderObsCcial').hide(); $('#chargerObsCcial').html(data); },
            error: function() { $('#loaderObsCcial').hide(); $('#chargerObsCcial').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Observation Achat
    $('.miseJourPresentationAchat').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        var agence = $(this).data('agence');
        var article = $(this).data('article');
        
        $('#chargerObsAchat').html('');
        $('#loaderObsAchat').show();
        $('#modal-MiseJourPresentationAchat').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id, agence: agence, article: article},
            success: function(data) { $('#loaderObsAchat').hide(); $('#chargerObsAchat').html(data); },
            error: function() { $('#loaderObsAchat').hide(); $('#chargerObsAchat').html('<div class="alert alert-danger">Erreur de chargement</div>'); }
        });
    });
    
    // Annulation
    $('.statutAgence').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#modalStatutAnnuleRupture .idPresentation').val(id);
        $('#modalStatutAnnuleRupture').modal('show');
    });
    
    $('#form-AnnulerPresentation').submit(function(e) {
        e.preventDefault();
        var id = $('.idPresentation').val();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: {id: id},
            success: function(response) {
                $('#modalStatutAnnuleRupture').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Erreur lors de l\'annulation');
            }
        });
    });
    
    // Ajout
    $('.ajouterPresentation').click(function(e) {
        e.preventDefault();
        $('#modal-AjouterPresentation').modal('show');
    });
    
    // Typeahead
    var articles = <?php echo json_encode($articles1); ?>;
    var substringMatcher = function(strs) {
        return function findMatches(q, cb) {
            var matches, substringRegex;
            matches = [];
            substrRegex = new RegExp(q, 'i');
            $.each(strs, function(i, str) {
                if (substrRegex.test(str.CODE_SAGE)) {
                    matches.push(str);
                }
            });
            cb(matches);
        };
    };
    
    $('#codeArtPres').typeahead({
        hint: true,
        highlight: true,
        minLength: 1
    }, {
        name: 'articles',
        display: function(item) { return item.CODE_SAGE + ' - ' + item.DESIGNATION; },
        source: substringMatcher(articles)
    }).on('typeahead:selected', function(event, item) {
        $('#familleArtPres').val(item.FAMILLE);
        $('#designationArtPres').val(item.DESIGNATION);
    });
    
    // Formulaire d'ajout
    $('#form-ajouterPresentation').submit(function(e) {
        e.preventDefault();
        $('.loaderRegister').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: {
                codeArticle: $('#codeArtPres').val().split(' - ')[0],
                famille: $('#familleArtPres').val(),
                designation: $('#designationArtPres').val(),
                observation: $('#observationPres').val()
            },
            success: function(response) {
                $('.loaderRegister').hide();
                $('#modal-AjouterPresentation').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegister').hide();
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