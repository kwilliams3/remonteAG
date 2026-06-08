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
$totalAgences = !empty($users) ? count($users) : 0;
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

.stats-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

/* Cards grid */
.cards-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px; margin-top:20px; }
.agence-card { 
    background:white; 
    border-radius:var(--radius); 
    padding:25px 20px; 
    box-shadow:var(--shadow); 
    transition:all 0.3s ease; 
    border-left:4px solid var(--primary);
    cursor:pointer;
    text-decoration:none;
    display:block;
}
.agence-card:hover { 
    transform:translateY(-5px); 
    box-shadow:var(--shadow-hover); 
    text-decoration:none;
}
.agence-card .card-icon { 
    font-size:32px; 
    color:var(--primary); 
    margin-bottom:15px; 
}
.agence-card .card-title { 
    font-size:16px; 
    font-weight:600; 
    color:var(--dark); 
    margin-bottom:5px; 
}
.agence-card .card-subtitle { 
    font-size:12px; 
    color:var(--gray); 
}
.agence-card .card-stats { 
    margin-top:15px; 
    padding-top:12px; 
    border-top:1px solid var(--gray-border); 
    font-size:12px; 
    color:var(--gray);
    display:flex;
    justify-content:space-between;
}
.agence-card .card-stats span { 
    color:var(--dark); 
    font-weight:600; 
}

.empty-state { text-align:center; padding:60px; background:white; border-radius:var(--radius); box-shadow:var(--shadow); }
.empty-state i { font-size:64px; color:var(--gray); margin-bottom:20px; }
.empty-state h4 { color:var(--dark); margin-bottom:10px; }
.empty-state p { color:var(--gray); }

.modal-header.modern-modal-header { background:linear-gradient(135deg,#0d1b3e,#1a2b5c); padding:20px 25px; border-radius:12px 12px 0 0; }
.modern-modal-header .modal-title { color:white; font-weight:600; font-size:16px; display:flex; align-items:center; gap:12px; }
.modern-modal-header .close { color:white; opacity:0.8; width:32px; height:32px; background:rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; border:none; }
.modern-modal-header .close:hover { opacity:1; background:rgba(255,255,255,0.2); }
.modal-body.modern-modal-body { padding:25px; background:#f8fafc; max-height:70vh; overflow-y:auto; }
.modal-footer.modern-modal-footer { padding:20px 25px; background:white; border-top:1px solid #e9ecef; border-radius:0 0 12px 12px; display:flex; gap:10px; justify-content:flex-end; }

.btn-modern { padding:10px 24px; border-radius:8px; font-weight:600; font-size:14px; border:none; cursor:pointer; transition:all 0.3s ease; display:inline-flex; align-items:center; gap:8px; }
.btn-modern-secondary { background:#f8f9fa; color:#6c757d; border:1px solid #dee2e6; }
.btn-modern-secondary:hover { background:#e9ecef; }

@media (max-width:768px) { 
    .cards-grid { grid-template-columns:1fr; }
    .stats-grid { justify-content:center; }
}
@media (max-width:576px) { 
    .modern-header-banner { padding:15px; }
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="stats-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Statistiques ventes
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-line-chart"></i> VENTES SUR LES 3 DERNIERS MOIS</h1>
        <p class="banner-subtitle">
            Analyse des ventes par agence • Période glissante
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-building" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalAgences; ?></div>
                    <div class="stat-label">Agences</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-calendar" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value">3</div>
                    <div class="stat-label">Mois d'analyse</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-shopping-cart" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value">Dernier mois</div>
                    <div class="stat-label">Période</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards des agences -->
    <div class="cards-grid">
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
                <a href="<?= App::url("home.DetailVentesAgence&id=" . $user['idUser'] . "") ?>" class="agence-card detailsVentes">
                    <div class="card-icon">
                        <i class="fa fa-building"></i>
                    </div>
                    <div class="card-title">
                        <?php echo htmlspecialchars($user['agence']); ?>
                    </div>
                    <div class="card-subtitle">
                        Cliquez pour voir les détails des ventes
                    </div>
                    <div class="card-stats">
                        <span><i class="fa fa-chart-line"></i> Voir statistiques</span>
                        <span><i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-building"></i>
                <h4>Aucune agence</h4>
                <p>Aucune donnée de vente n'a été trouvée</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL DÉTAILS STATISTIQUES AGENCE -->
<div id="modal-detailStatsAgence" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-chart-line"></i> <span class="titleModalDetails"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerObsAgence" class="chargerDetailsAgence"></div>
                <div id="loaderObsAgence" class="modern-loader" style="display:none;">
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
    // Gestion des clics sur les cartes pour détails
    $('.detailsVentes').click(function(e) {
        // La redirection est déjà gérée par le lien href
        // Ceci est pour les éventuels traitements supplémentaires
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>