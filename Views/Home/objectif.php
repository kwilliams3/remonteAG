<?php
/**
 * Created by PhpStorm.
 * User: Administrateur
 * Date: 22/06/2018
 * Time: 13:01
 */

use Core\Model\App;

//var_dump(date("d"));
//var_dump ($articles);

// Statistiques générales
$totalAgences = !empty($agences) ? count($agences) : 0;
$totalObjectif = 0;
$totalVentes = 0;
$agencesDepasse = 0;
$agencesNonDepasse = 0;

if (!empty($agences)) {
    foreach ($agences as $agence) {
        $totalObjectif += isset($agence['objectif']) ? (float)$agence['objectif'] : 0;
        $totalVentes += isset($agence['ventes']) ? (float)$agence['ventes'] : 0;
        
        $nbreJrs = (int)date("d");
        $avance = ($agence['objectif'] * $nbreJrs) / 30;
        
        if ($agence['ventes'] < $avance) {
            $agencesNonDepasse++;
        } else {
            $agencesDepasse++;
        }
    }
}

$tauxGlobal = ($totalObjectif > 0) ? round(($totalVentes / $totalObjectif) * 100, 2) : 0;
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

.objectifs-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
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

/* Cards grid */
.cards-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px; margin-top:20px; }
.objectif-card { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); transition:all 0.3s ease; border-left:4px solid var(--primary); cursor:pointer; }
.objectif-card:hover { transform:translateY(-5px); box-shadow:var(--shadow-hover); }
.objectif-card.success { border-left-color:var(--success); background:linear-gradient(135deg, white, var(--success-light)); }
.objectif-card.danger { border-left-color:var(--danger); background:linear-gradient(135deg, white, var(--danger-light)); }
.card-percent { font-size:32px; font-weight:700; margin-bottom:5px; }
.card-percent.success { color:var(--success); }
.card-percent.danger { color:var(--danger); }
.card-title { font-size:14px; font-weight:600; color:var(--dark); margin-bottom:5px; }
.card-subtitle { font-size:11px; color:var(--gray); }
.card-progress { margin-top:15px; }
.progress-bar-custom { height:8px; background:var(--gray-light); border-radius:10px; overflow:hidden; }
.progress-fill { height:100%; border-radius:10px; transition:width 0.3s ease; }
.progress-fill.success { background:var(--success); }
.progress-fill.danger { background:var(--danger); }
.card-footer-stats { display:flex; justify-content:space-between; margin-top:12px; padding-top:10px; border-top:1px solid var(--gray-border); font-size:11px; }
.card-footer-stats span { color:var(--gray); }
.card-footer-stats strong { color:var(--dark); }

.empty-state { text-align:center; padding:60px; background:white; border-radius:var(--radius); box-shadow:var(--shadow); }
.empty-state i { font-size:64px; color:var(--gray); margin-bottom:20px; }
.empty-state h4 { color:var(--dark); margin-bottom:10px; }
.empty-state p { color:var(--gray); }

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

<div class="objectifs-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Objectifs Ventes
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-bullseye"></i> OBJECTIFS DE VENTES</h1>
        <p class="banner-subtitle">
            Suivi des performances commerciales par agence • Objectifs mensuels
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
                <i class="fa fa-flag-checkered" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalObjectif, 0, ',', ' '); ?></div>
                    <div class="stat-label">Objectif total</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-shopping-cart" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo number_format($totalVentes, 0, ',', ' '); ?></div>
                    <div class="stat-label">Ventes totales</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-chart-line" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $tauxGlobal; ?>%</div>
                    <div class="stat-label">Taux global</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top:10px;">
            <div class="stat-item stat-success">
                <i class="fa fa-thumbs-up" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $agencesDepasse; ?></div>
                    <div class="stat-label">Agences en avance</div>
                </div>
            </div>
            <div class="stat-item stat-danger">
                <i class="fa fa-thumbs-down" style="color:var(--danger);"></i>
                <div>
                    <div class="stat-value"><?php echo $agencesNonDepasse; ?></div>
                    <div class="stat-label">Agences en retard</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards des agences -->
    <div class="cards-grid">
        <?php if (!empty($agences)): ?>
            <?php 
            $nbreJrs = (int)date("d");
            foreach ($agences as $agence):
                $objectif = isset($agence['objectif']) ? (float)$agence['objectif'] : 0;
                $ventes = isset($agence['ventes']) ? (float)$agence['ventes'] : 0;
                $taux = ($objectif > 0) ? round(($ventes / $objectif) * 100, 2) : 0;
                $avance = ($objectif * $nbreJrs) / 30;
                $estDepasse = ($ventes >= $avance);
                $cardClass = $estDepasse ? 'success' : 'danger';
                $pourcentageJour = ($avance > 0) ? round(($ventes / $avance) * 100, 2) : 0;
            ?>
                <div class="objectif-card <?php echo $cardClass; ?>" onclick="naviguerVers('<?php echo App::url("objectifs.detail&id=" . $agence['id']); ?>')">
                    <div class="card-percent <?php echo $cardClass; ?>">
                        <?php echo $taux; ?>%
                    </div>
                    <div class="card-title">
                        <?php echo htmlspecialchars($agence['designation']); ?>
                    </div>
                    <div class="card-subtitle">
                        Objectif mensuel: <?php echo number_format($objectif, 0, ',', ' '); ?>
                    </div>
                    <div class="card-progress">
                        <div class="progress-bar-custom">
                            <div class="progress-fill <?php echo $cardClass; ?>" style="width: <?php echo min(100, $taux); ?>%"></div>
                        </div>
                    </div>
                    <div class="card-footer-stats">
                        <span>Ventes: <strong><?php echo number_format($ventes, 0, ',', ' '); ?></strong></span>
                        <span>Objectif: <strong><?php echo number_format($objectif, 0, ',', ' '); ?></strong></span>
                        <span>Taux: <strong><?php echo $taux; ?>%</strong></span>
                    </div>
                    <div class="card-footer-stats" style="margin-top:5px; padding-top:5px;">
                        <span>Progression jour: <strong><?php echo $pourcentageJour; ?>%</strong></span>
                        <span>Objectif jour: <strong><?php echo number_format($avance, 0, ',', ' '); ?></strong></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-bullseye"></i>
                <h4>Aucune agence</h4>
                <p>Aucune donnée d'objectif n'a été trouvée</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function naviguerVers(url) {
    if (url && url !== '#') {
        window.location.href = url;
    }
    return false;
}

$(document).ready(function() {
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});
</script>