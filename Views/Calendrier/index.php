<?php
use Core\Model\App;
use Core\Model\Session;

// Forcer l'encodage UTF-8
header('Content-Type: text/html; charset=utf-8');

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques générales
$totalEvenements = !empty($calendriers) ? count($calendriers) : 0;
$recurrenceAnnuel = 0;
$recurrenceBiAnnuel = 0;
$recurrenceTriAnnuel = 0;
$recurrenceMensuel = 0;
$pilotes = array();

if (!empty($calendriers)) {
    foreach ($calendriers as $event) {
        $recurrence = isset($event['recurence']) ? trim($event['recurence']) : '';
        switch ($recurrence) {
            case '1': case 'Annuel': $recurrenceAnnuel++; break;
            case '2': case 'Bi-Annuel': $recurrenceBiAnnuel++; break;
            case '3': case 'Tri-Annuel': $recurrenceTriAnnuel++; break;
            case 'Mensuel': $recurrenceMensuel++; break;
        }
        
        $pilote = isset($event['pilotes']) ? trim($event['pilotes']) : 'Non défini';
        if (!isset($pilotes[$pilote])) {
            $pilotes[$pilote] = 0;
        }
        $pilotes[$pilote]++;
    }
}
arsort($pilotes);
$topPilotes = array_slice($pilotes, 0, 4, true);
?>

<!-- FONT AWESOME 4.5.0 LOCAL -->
<link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css">

<!-- JQUERY LOCAL -->
<script src="Public/js/jquery-2.1.4.min.js"></script>

<!-- BOOTSTRAP LOCAL -->
<link rel="stylesheet" href="Public/css/bootstrap/css/bootstrap.min.css">
<script src="Public/js/bootstrap.min.js"></script>

<!-- CHOSEN SELECT -->
<link rel="stylesheet" href="Public/css/chosen.css">
<script src="Public/js/chosen.jquery.min.js"></script>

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
    --teal: #20c997;
}
.modal { z-index: 1050 !important; }
.modal-backdrop { z-index: 1040 !important; }
.modal-dialog:not(.modal-dialog-centered) { margin-top: 80px !important; }
.modal-content { border-radius:12px; box-shadow:0 10px 50px rgba(0,0,0,0.3); }

.calendrier-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.actions-grid { display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px; justify-content:flex-end; }
.add-calendrier-btn { background:linear-gradient(135deg, var(--success), #27ae60); border:none; color:white; padding:12px 25px; border-radius:25px; cursor:pointer; font-size:14px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
.add-calendrier-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow); color:white; text-decoration:none; }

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
.recurrence-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.recurrence-annuel { background:var(--primary-light); color:var(--primary); }
.recurrence-bi-annuel { background:var(--success-light); color:var(--success); }
.recurrence-tri-annuel { background:var(--warning-light); color:#b36b00; }
.recurrence-mensuel { background:var(--info-light); color:var(--info); }
.pilote-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; background:var(--purple); color:white; }
.outil-badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; background:var(--teal); color:white; }

/* Actions */
.action-group { display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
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

.chosen-container { width:100% !important; }
.chosen-choices { border-radius:8px !important; border-color:#dee2e6 !important; }

@media (max-width:768px) { 
    .actions-grid { justify-content:flex-start; }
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
    .stats-grid { flex-direction:column; }
    .stat-item { width:100%; }
}
</style>

<div class="calendrier-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0; margin:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                Calendrier
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-calendar"></i> GESTION DES ÉVÉNEMENTS</h1>
        <p class="banner-subtitle">
            Planning stratégique et suivi des tâches
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-calendar-check-o" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalEvenements; ?></div>
                    <div class="stat-label">Total événements</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-repeat" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $recurrenceAnnuel; ?></div>
                    <div class="stat-label">Annuel</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-repeat" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $recurrenceBiAnnuel; ?></div>
                    <div class="stat-label">Bi-Annuel</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-repeat" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $recurrenceTriAnnuel; ?></div>
                    <div class="stat-label">Tri-Annuel</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-calendar" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo $recurrenceMensuel; ?></div>
                    <div class="stat-label">Mensuel</div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($topPilotes)): ?>
        <div class="stats-grid" style="margin-top:10px;">
            <?php 
            $i = 0;
            foreach ($topPilotes as $pilote => $count): 
                if ($i++ >= 4) break;
                $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12'];
                $color = $colors[($i-1) % 4];
                $piloteClean = $pilote;
                if (!mb_check_encoding($piloteClean, 'UTF-8')) {
                    $piloteClean = utf8_encode($piloteClean);
                }
                $piloteClean = html_entity_decode($piloteClean, ENT_QUOTES, 'UTF-8');
            ?>
            <div class="stat-item">
                <i class="fa fa-user" style="color:<?php echo $color; ?>;"></i>
                <div>
                    <div class="stat-value"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo htmlspecialchars(mb_substr($piloteClean, 0, 20, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="#" class="add-calendrier-btn AddCalendrier">
                <i class="fa fa-plus"></i> Ajouter un événement
            </a>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div style="margin-bottom:20px;">
        <div style="display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end;">
            <div style="flex:1; min-width:300px;">
                <label class="modern-form-label" style="display:block; margin-bottom:5px;">
                    <i class="fa fa-search"></i> Rechercher un événement
                </label>
                <div class="search-wrapper">
                    <div class="search-box">
                        <span class="search-icon"><i class="fa fa-search" style="color:#95a5a6;"></i></span>
                        <input type="text" id="search-calendrier" class="search-input" 
                               placeholder="Rechercher par tâche, pilote, outil..."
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

    <!-- Table des événements -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Liste des événements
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
                        <th>Tâches stratégiques</th>
                        <th>Période</th>
                        <th>Outils</th>
                        <th>Pilotes</th>
                        <th>Récurrence</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (!empty($calendriers)): ?>
                        <?php foreach ($calendriers as $event): 
                            $recurrenceClass = '';
                            $recurrenceValue = isset($event['recurence']) ? trim($event['recurence']) : '';
                            if ($recurrenceValue == '1' || $recurrenceValue == 'Annuel') {
                                $recurrenceClass = 'recurrence-annuel';
                                $recurrenceDisplay = 'Annuel';
                            } elseif ($recurrenceValue == '2' || $recurrenceValue == 'Bi-Annuel') {
                                $recurrenceClass = 'recurrence-bi-annuel';
                                $recurrenceDisplay = 'Bi-Annuel';
                            } elseif ($recurrenceValue == '3' || $recurrenceValue == 'Tri-Annuel') {
                                $recurrenceClass = 'recurrence-tri-annuel';
                                $recurrenceDisplay = 'Tri-Annuel';
                            } elseif ($recurrenceValue == 'Mensuel') {
                                $recurrenceClass = 'recurrence-mensuel';
                                $recurrenceDisplay = 'Mensuel';
                            } else {
                                $recurrenceClass = 'recurrence-annuel';
                                $recurrenceDisplay = $recurrenceValue;
                            }
                            
                            // Nettoyer les chaînes UTF-8 et décoder les entités HTML
                            $tachesClean = isset($event['tachesStrategiques']) ? $event['tachesStrategiques'] : '';
                            $periodiciteClean = isset($event['periodicite']) ? $event['periodicite'] : '';
                            $outilsClean = isset($event['outils']) ? $event['outils'] : '';
                            $pilotesClean = isset($event['pilotes']) ? $event['pilotes'] : '';
                            
                            if (!mb_check_encoding($tachesClean, 'UTF-8')) $tachesClean = utf8_encode($tachesClean);
                            if (!mb_check_encoding($periodiciteClean, 'UTF-8')) $periodiciteClean = utf8_encode($periodiciteClean);
                            if (!mb_check_encoding($outilsClean, 'UTF-8')) $outilsClean = utf8_encode($outilsClean);
                            if (!mb_check_encoding($pilotesClean, 'UTF-8')) $pilotesClean = utf8_encode($pilotesClean);
                            
                            // Décoder les entités HTML (convertir &eacute; en é, etc.)
                            $tachesClean = html_entity_decode($tachesClean, ENT_QUOTES, 'UTF-8');
                            $periodiciteClean = html_entity_decode($periodiciteClean, ENT_QUOTES, 'UTF-8');
                            $outilsClean = html_entity_decode($outilsClean, ENT_QUOTES, 'UTF-8');
                            $pilotesClean = html_entity_decode($pilotesClean, ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($tachesClean, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars(mb_substr($periodiciteClean, 0, 85, 'UTF-8'), ENT_QUOTES, 'UTF-8') . (mb_strlen($periodiciteClean, 'UTF-8') > 85 ? '...' : ''); ?></td>
                                <td><span class="outil-badge"><?php echo htmlspecialchars($outilsClean, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><span class="pilote-badge"><?php echo htmlspecialchars($pilotesClean, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><span class="recurrence-badge <?php echo $recurrenceClass; ?>"><?php echo $recurrenceDisplay; ?></span></td>
                                <td class="center">
                                    <div class="action-group">
                                        <a class="action-btn edit modifierCalendrier" href="#" data-url="<?= App::url('ajax.calendrier.updateCalendrier') ?>" data-id="<?php echo $event['id']; ?>" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                    </div>
                                </span>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="empty-state">
                                    <i class="fa fa-calendar"></i>
                                    <h4>Aucun événement</h4>
                                    <p>Aucun événement n'a été trouvé</p>
                                </div>
                            </span>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-ajax" id="pagination-container"></div>
    </div>
</div>

<!-- MODAL AJOUT ÉVÉNEMENT -->
<div id="modal-AddCalendrier" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Nouvel événement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <form action="<?= App::url('ajax.calendrier.AddCalendrier') ?>" method="POST" id="form-AddCalendrier" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-tasks"></i> Tâches stratégiques</label>
                        <input type="text" class="modern-form-control" id="tachesStrat" name="tachesStrat" placeholder="Nom de la tâche stratégique" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-repeat"></i> Récurrence</label>
                        <select class="modern-form-control" id="recurrence" name="recurrence">
                            <option value="">Choisir la récurrence</option>
                            <option value="1">Annuel</option>
                            <option value="2">Bi-Annuel</option>
                            <option value="3">Tri-Annuel</option>
                            <option value="Mensuel">Mensuel</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-calendar"></i> Période</label>
                        <select multiple class="modern-form-control chosen-select periodicite" id="periodicite" name="periodicite" data-placeholder="Sélectionner la période">
                            <?php
                            $mois = array(
                                1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                                5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                                9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
                            );
                            $trisMois = array(10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre');
                            $annee = date("Y");
                            
                            for ($i = 10; $i <= 12; $i++) {
                                $mois_label = $trisMois[$i];
                                echo '<option value="' . $mois_label . '-' . $annee . '">' . $mois_label . '-' . $annee . '</option>';
                            }
                            for ($i = 1; $i <= 12; $i++) {
                                $mois_label = $mois[$i];
                                echo '<option value="' . $mois_label . '-2026">' . $mois_label . '-2026</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-wrench"></i> Outils</label>
                        <select class="modern-form-control" id="outils" name="outils">
                            <option value="">Choisir l'outil</option>
                            <option value="Note">Note</option>
                            <option value="Teams (Equipe Générale)">Teams (Equipe Générale)</option>
                            <option value="Outlook et dossier Physique">Outlook et dossier Physique</option>
                            <option value="GLPI en respectant les priorités">GLPI en respectant les priorités</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="modern-form-label"><i class="fa fa-user"></i> Pilotes</label>
                        <select class="modern-form-control" id="pilotes" name="pilotes">
                            <option value="">Choisir le pilote</option>
                            <option value="Responsable financier">Responsable financier</option>
                            <option value="RACI">RACI</option>
                            <option value="Chefs service">Chefs service</option>
                            <option value="SG/DG">SG/DG</option>
                            <option value="Responsable Commercial">Responsable Commercial</option>
                            <option value="Responsable Marketing">Responsable Marketing</option>
                        </select>
                    </div>
                    
                    <div class="text-right">
                        <button type="submit" class="btn-modern btn-modern-success">
                            <i class="fa fa-save"></i> Enregistrer
                        </button>
                    </div>
                    <div class="hidden loaderRegisterAgCalendrier modern-loader" style="display:none;">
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

<!-- MODAL MODIFICATION ÉVÉNEMENT -->
<div id="modal-updateCalendrier" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Modifier l'événement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body">
                <div id="chargerEvenement" class="chargerDetailsEvenement"></div>
                <div id="loaderEvenement" class="modern-loader" style="display:none;">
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
    // Initialisation Chosen
    $(".chosen-select").chosen({width: "100%"});
    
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
        
        $('#result-count').html(' (' + visibleCount + ' événement' + (visibleCount > 1 ? 's' : '') + ')');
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
        var searchTerm = $('#search-calendrier').val().trim().toLowerCase();
        
        if (searchTerm === '') {
            $('#btn-clear-search').hide();
            location.reload();
            return;
        }
        
        var visibleRows = [];
        $rows.each(function() {
            var $row = $(this);
            if ($row.find('td').length > 1) {
                var tache = $row.find('td:eq(0)').text().toLowerCase();
                var pilote = $row.find('td:eq(3)').text().toLowerCase();
                var outil = $row.find('td:eq(2)').text().toLowerCase();
                
                if (tache.indexOf(searchTerm) !== -1 || 
                    pilote.indexOf(searchTerm) !== -1 || 
                    outil.indexOf(searchTerm) !== -1) {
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
            $('#table-body').html('<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fa fa-search"></i><h4>Aucun résultat</h4><p>Aucun événement ne correspond à "' + searchTerm + '"</p></div></td></tr>');
            $('#pagination-container').empty();
            $('#result-count').html(' (0 événement)');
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
    
    $('#search-calendrier').keypress(function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Ajouter un événement
    $('.AddCalendrier').click(function(e) {
        e.preventDefault();
        $('#modal-AddCalendrier').modal('show');
    });
    
    // Formulaire d'ajout
    $('#form-AddCalendrier').submit(function(e) {
        e.preventDefault();
        $('.loaderRegisterAgCalendrier').show();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('.loaderRegisterAgCalendrier').hide();
                $('#modal-AddCalendrier').modal('hide');
                location.reload();
            },
            error: function() {
                $('.loaderRegisterAgCalendrier').hide();
                alert('Erreur lors de l\'ajout de l\'événement');
            }
        });
    });
    
    // Modifier un événement
    $('.modifierCalendrier').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');
        
        $('#chargerEvenement').html('');
        $('#loaderEvenement').show();
        $('#modal-updateCalendrier').modal('show');
        
        $.ajax({
            url: url, type: 'POST', data: {id: id},
            success: function(data) { 
                $('#loaderEvenement').hide(); 
                $('#chargerEvenement').html(data); 
            },
            error: function() { 
                $('#loaderEvenement').hide(); 
                $('#chargerEvenement').html('<div class="alert alert-danger">Erreur de chargement</div>'); 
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