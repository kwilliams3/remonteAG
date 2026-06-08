<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$dateDebut = '';
$dateFin = '';
$regionFiltre = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
}

if(isset($_SESSION['regionFiltre'])){
    $regionFiltre = $_SESSION['regionFiltre'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Définition des régions et agences
$regions = [
    'Littoral' => ['PK11', 'YASSA', 'SHOW ROOM', 'SOCOPRODE', 'LDI NKOMONDO', 'LDI BESSENGUE', 'LDI MBOPPI', 'NDOGPASSI', 'GRAND HANGAR', 'EMERAUDE', 'SODIKO', 'DOUCHE', 'MBOPPI', 'AKWA', 'BEACH'],
    'Centre' => ['Nkoabang', 'MESSASSI', 'NLONGAK', 'PDV MOKOLO', 'HM MOKOLO', 'CORON'],
    'Ouest' => ['DJELENG', 'TAMDJA'],
    'Sud' => ['KRIBI'],
    'Adamaoua' => ['NGAOUNDERE'],
    'Est' => ['BERTOUA'],
    'Nord-Ouest' => ['BAMENDA']
];

// Filtrer les utilisateurs par région si sélectionnée
$usersFiltres = [];
if (!empty($users)) {
    foreach ($users as $utilisateur) {
        $agenceNom = $utilisateur['agence'];
        $regionTrouvee = '';
        foreach ($regions as $region => $agences) {
            if (in_array($agenceNom, $agences)) {
                $regionTrouvee = $region;
                break;
            }
        }
        $utilisateur['region'] = $regionTrouvee;
        
        if (empty($regionFiltre) || $regionFiltre == $regionTrouvee) {
            $usersFiltres[] = $utilisateur;
        }
    }
}

$totalAgences = count($usersFiltres);
?>

<!-- FONT AWESOME 4.5.0 LOCAL -->
<link rel="stylesheet" href="Public/font-awesome/4.5.0/css/font-awesome.min.css">

<!-- JQUERY LOCAL -->
<script src="Public/js/jquery-2.1.4.min.js"></script>

<!-- BOOTSTRAP LOCAL -->
<link rel="stylesheet" href="Public/css/bootstrap/css/bootstrap.min.css">
<script src="Public/js/bootstrap.min.js"></script>

<!-- SheetJS pour l'export Excel -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>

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

/* Formulaire de filtre */
.filter-form { display:flex; flex-wrap:wrap; justify-content:center; gap:15px; margin-bottom:30px; padding:20px; background:var(--gray-light); border-radius:var(--radius); }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:var(--dark); }
.filter-input { padding:10px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:14px; background:white; outline:none; min-width:180px; }
.filter-input:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.filter-select { padding:10px 15px; border:1px solid var(--gray-border); border-radius:25px; font-size:14px; background:white; outline:none; min-width:180px; cursor:pointer; }
.filter-select:focus { border-color:var(--primary); }
.filter-submit { background:linear-gradient(135deg, #4361ee, #3a56d4); color:white; border:none; padding:10px 25px; border-radius:25px; cursor:pointer; font-size:14px; font-weight:600; transition:all 0.2s ease; }
.filter-submit:hover { transform:translateY(-2px); box-shadow:var(--shadow); }
.filter-reset { background:var(--gray); color:white; border:none; padding:10px 25px; border-radius:25px; cursor:pointer; font-size:14px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
.filter-reset:hover { transform:translateY(-2px); box-shadow:var(--shadow); background:var(--dark); color:white; text-decoration:none; }
.btn-excel { background:linear-gradient(135deg, #1e8449, #27ae60); color:white; border:none; padding:10px 25px; border-radius:25px; cursor:pointer; font-size:14px; font-weight:600; transition:all 0.2s ease; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
.btn-excel:hover { transform:translateY(-2px); box-shadow:var(--shadow); color:white; text-decoration:none; }

/* Cards grid */
.cards-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px; margin-top:20px; }
.stat-card { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); transition:all 0.3s ease; border-left:4px solid var(--primary); cursor:pointer; text-decoration:none; display:block; }
.stat-card:hover { transform:translateY(-5px); box-shadow:var(--shadow-hover); text-decoration:none; }
.stat-card .card-icon { font-size:32px; color:var(--primary); margin-bottom:15px; }
.stat-card .card-name { font-size:16px; font-weight:600; color:var(--dark); margin-bottom:5px; }
.stat-card .card-region { font-size:11px; color:var(--gray); margin-bottom:10px; }
.stat-card .card-count { font-size:28px; font-weight:700; color:var(--primary); margin-top:10px; }
.stat-card .card-label { font-size:11px; color:var(--gray); margin-top:5px; }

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

/* Loading spinner */
.modern-loader { text-align:center; padding:40px; }
.modern-loader i { font-size:32px; color:var(--primary); margin-bottom:15px; animation:spin 1s linear infinite; }
@keyframes spin { 100% { transform:rotate(360deg); } }

/* Loading overlay pour export */
.export-loading { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:10000; display:flex; align-items:center; justify-content:center; flex-direction:column; color:white; }
.export-loading i { font-size:48px; margin-bottom:20px; animation:spin 1s linear infinite; }
.export-loading p { font-size:16px; margin-top:10px; }
.export-loading .progress-text { font-size:12px; margin-top:5px; opacity:0.8; }

@media (max-width:768px) { 
    .filter-form { flex-direction:column; align-items:stretch; }
    .filter-input, .filter-select { width:100%; }
    .filter-submit, .filter-reset, .btn-excel { width:100%; justify-content:center; }
    .cards-grid { grid-template-columns:1fr; }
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
                Statistiques par agence
            </li>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title"><i class="fa fa-bar-chart"></i> STATISTIQUES PAR AGENCE</h1>
        <p class="banner-subtitle">
            Analyse des performances et indicateurs par agence et par région
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-building" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalAgences; ?></div>
                    <div class="stat-label">Total agences</div>
                </div>
            </div>
            <?php if(!empty($regionFiltre)): ?>
            <div class="stat-item">
                <i class="fa fa-map-marker" style="color:var(--info);"></i>
                <div>
                    <div class="stat-value"><?php echo htmlspecialchars($regionFiltre); ?></div>
                    <div class="stat-label">Région filtrée</div>
                </div>
            </div>
            <?php endif; ?>
            <?php if(!empty($dateDebut) && !empty($dateFin)): ?>
            <div class="stat-item">
                <i class="fa fa-calendar" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo date('d/m/Y', strtotime($dateDebut)); ?></div>
                    <div class="stat-label">au <?php echo date('d/m/Y', strtotime($dateFin)); ?></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formulaire de filtre -->
    <form action="<?= App::url('StatsAgences.index') ?>" method="POST" class="filter-form">
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date début</label>
            <input type="date" class="filter-input" id="dateDebutStat" name="dateDebutStat" value="<?php echo htmlspecialchars($dateDebut); ?>" required>
        </div>
        <div class="filter-group">
            <label><i class="fa fa-calendar"></i> Date fin</label>
            <input type="date" class="filter-input" id="dateFinStat" name="dateFinStat" value="<?php echo htmlspecialchars($dateFin); ?>" required>
        </div>
        <div class="filter-group">
            <label><i class="fa fa-map-marker"></i> Région</label>
            <select class="filter-select" id="regionFiltre" name="regionFiltre">
                <option value="">Toutes les régions</option>
                <?php foreach($regions as $region => $agencesListe): ?>
                    <option value="<?php echo htmlspecialchars($region); ?>" <?php echo ($regionFiltre == $region) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($region); ?> (<?php echo count($agencesListe); ?> agences)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <button type="submit" class="filter-submit">
                <i class="fa fa-search"></i> Appliquer
            </button>
        </div>
        <div class="filter-group">
            <button type="button" class="btn-excel" id="btnExportExcel">
                <i class="fa fa-file-excel-o"></i> Exporter Excel
            </button>
        </div>
        <?php if(!empty($dateDebut) && !empty($dateFin) || !empty($regionFiltre)): ?>
        <div class="filter-group">
            <a href="<?= App::url('StatsAgences.reset') ?>" class="filter-reset">
                <i class="fa fa-refresh"></i> Réinitialiser
            </a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Cards des agences -->
    <div class="cards-grid" id="cards-grid">
        <?php if (!empty($usersFiltres)): ?>
            <?php 
            $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#e67e22', '#34495e'];
            $i = 0;
            foreach ($usersFiltres as $userData): 
                $color = $colors[$i % count($colors)];
                $region = isset($userData['region']) ? $userData['region'] : 'Non définie';
            ?>
                <div class="stat-card" 
                   data-id="<?php echo $userData['idUser']; ?>" 
                   data-agence="<?php echo htmlspecialchars($userData['agence']); ?>"
                   data-region="<?php echo htmlspecialchars($region); ?>"
                   style="border-left-color: <?php echo $color; ?>;">
                    <div class="card-icon">
                        <i class="fa fa-building" style="color: <?php echo $color; ?>;"></i>
                    </div>
                    <div class="card-name">
                        <?php echo htmlspecialchars($userData['agence']); ?>
                    </div>
                    <div class="card-region">
                        <i class="fa fa-map-marker"></i> <?php echo htmlspecialchars($region); ?>
                    </div>
                    <div class="card-count">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="card-label">
                        Cliquez pour voir les détails
                    </div>
                </div>
            <?php 
            $i++;
            endforeach; 
            ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-bar-chart"></i>
                <h4>Aucune agence</h4>
                <p>Aucune agence n'a été trouvée pour cette région et cette période</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL DÉTAILS STATISTIQUES -->
<div id="modal-detailStatsAgence" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header modern-modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> <span class="titleModalDetails">Détails des statistiques</span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modern-modal-body" id="modalStatsBody">
                <div id="chargerObsAgence" class="chargerDetailsAgence"></div>
                <div id="loaderObsAgence" class="modern-loader" style="display:none;">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p>Chargement en cours...</p>
                </div>
            </div>
            <div class="modal-footer modern-modal-footer">
                <div style="flex:1"></div>
                <button type="button" class="btn-modern btn-excel" id="btnExportSingleAgence" style="background:linear-gradient(135deg, #1e8449, #27ae60);">
                    <i class="fa fa-file-excel-o"></i> Exporter cette agence
                </button>
                <button class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Stocker le contenu HTML du modal pour l'export
var currentModalHtml = '';
var currentAgenceName = '';

// Fonction pour parser le HTML des infobox et extraire les données pour Excel
function parseStatsToExcelData(html, agenceName, region, dateDebut, dateFin) {
    var excelData = [];
    var tempDiv = $('<div>').html(html);
    
    // En-têtes
    excelData.push(['STATISTIQUES DE L\'AGENCE']);
    excelData.push(['Agence:', agenceName]);
    excelData.push(['Région:', region]);
    excelData.push(['Période:', dateDebut + ' au ' + dateFin]);
    excelData.push(['Date d\'export:', new Date().toLocaleString('fr-FR')]);
    excelData.push([]);
    
    // Parcourir chaque catégorie
    tempDiv.find('.infobox-container').each(function() {
        var title = $(this).find('h4').text().trim();
        if (title) {
            excelData.push([title]);
            excelData.push(['Indicateur', 'Valeur']);
            
            $(this).find('.infobox').each(function() {
                var value = $(this).find('.infobox-data-number').text().trim();
                var label = $(this).find('.infobox-content').text().trim();
                excelData.push([label, value]);
            });
            excelData.push([]);
        }
    });
    
    if (excelData.length <= 6) {
        excelData.push(['Aucune donnée disponible pour la période sélectionnée']);
    }
    
    return excelData;
}

// Exporter une seule agence (celle du modal)
function exportSingleAgence() {
    if (!currentModalHtml) {
        alert('Aucune donnée à exporter');
        return;
    }
    
    var dateDebut = $('#dateDebutStat').val();
    var dateFin = $('#dateFinStat').val();
    var region = '';
    
    // Trouver la région de l'agence
    $('.stat-card').each(function() {
        if ($(this).data('agence') === currentAgenceName) {
            region = $(this).data('region');
        }
    });
    
    var excelData = parseStatsToExcelData(currentModalHtml, currentAgenceName, region, dateDebut, dateFin);
    
    // Créer la feuille Excel
    var ws = XLSX.utils.aoa_to_sheet(excelData);
    
    // Définir la largeur des colonnes
    ws['!cols'] = [{wch: 35}, {wch: 20}];
    
    var wb = XLSX.utils.book_new();
    var fileName = 'statistiques_' + currentAgenceName + '_' + dateDebut + '_' + dateFin + '.xlsx';
    XLSX.utils.book_append_sheet(wb, ws, 'Statistiques ' + currentAgenceName);
    XLSX.writeFile(wb, fileName);
}

// Exporter TOUTES les agences
function exportAllAgences() {
    var dateDebut = $('#dateDebutStat').val();
    var dateFin = $('#dateFinStat').val();
    
    if (!dateDebut || !dateFin) {
        alert('Veuillez sélectionner une date de début et une date de fin avant d\'exporter');
        return;
    }
    
    var agences = [];
    $('.stat-card').each(function() {
        agences.push({
            nom: $(this).data('agence'),
            region: $(this).data('region'),
            id: $(this).data('id')
        });
    });
    
    if (agences.length === 0) {
        alert('Aucune agence à exporter');
        return;
    }
    
    // Afficher l'overlay de chargement
    $('body').append('<div class="export-loading"><i class="fa fa-spinner fa-spin"></i><p>Export en cours...</p><p class="progress-text">0/' + agences.length + ' agences</p></div>');
    
    var allExcelData = [];
    var completed = 0;
    
    // En-tête principal
    allExcelData.push(['RAPPORT GLOBAL DES STATISTIQUES PAR AGENCE']);
    allExcelData.push(['Période du', dateDebut, 'au', dateFin]);
    allExcelData.push(['Date d\'export:', new Date().toLocaleString('fr-FR')]);
    allExcelData.push([]);
    
    agences.forEach(function(agence, index) {
        $.ajax({
            url: '<?= App::url("ajax.StatsAgences.DetailStats") ?>',
            type: 'POST',
            data: {
                id: agence.id,
                agence: agence.nom,
                dateDebut: dateDebut,
                dateFin: dateFin
            },
            success: function(response) {
                if (response.statuts === 0 && response.content) {
                    var agenceData = parseStatsToExcelData(response.content, agence.nom, agence.region, dateDebut, dateFin);
                    allExcelData.push.apply(allExcelData, agenceData);
                    allExcelData.push([]);
                    allExcelData.push(['---------------------------------------------------------------------------------------------------']);
                    allExcelData.push([]);
                } else {
                    allExcelData.push(['Agence:', agence.nom]);
                    allExcelData.push(['Région:', agence.region]);
                    allExcelData.push(['Erreur:', 'Aucune donnée disponible pour cette période']);
                    allExcelData.push([]);
                    allExcelData.push(['---------------------------------------------------------------------------------------------------']);
                    allExcelData.push([]);
                }
                
                completed++;
                $('.export-loading .progress-text').text(completed + '/' + agences.length + ' agences');
                
                if (completed === agences.length) {
                    // Générer le fichier Excel
                    var ws = XLSX.utils.aoa_to_sheet(allExcelData);
                    ws['!cols'] = [{wch: 35}, {wch: 25}, {wch: 15}, {wch: 15}];
                    
                    var wb = XLSX.utils.book_new();
                    var fileName = 'statistiques_toutes_agences_' + dateDebut + '_' + dateFin + '.xlsx';
                    XLSX.utils.book_append_sheet(wb, ws, 'Toutes les agences');
                    XLSX.writeFile(wb, fileName);
                    
                    $('.export-loading').remove();
                }
            },
            error: function() {
                allExcelData.push(['Agence:', agence.nom]);
                allExcelData.push(['Erreur:', 'Impossible de récupérer les données']);
                allExcelData.push([]);
                allExcelData.push(['---------------------------------------------------------------------------------------------------']);
                allExcelData.push([]);
                
                completed++;
                $('.export-loading .progress-text').text(completed + '/' + agences.length + ' agences');
                
                if (completed === agences.length) {
                    var ws = XLSX.utils.aoa_to_sheet(allExcelData);
                    ws['!cols'] = [{wch: 35}, {wch: 25}];
                    
                    var wb = XLSX.utils.book_new();
                    var fileName = 'statistiques_toutes_agences_' + dateDebut + '_' + dateFin + '.xlsx';
                    XLSX.utils.book_append_sheet(wb, ws, 'Toutes les agences');
                    XLSX.writeFile(wb, fileName);
                    
                    $('.export-loading').remove();
                }
            }
        });
    });
}

$(document).ready(function() {
    // Clic sur une carte pour afficher les détails
    $('.stat-card').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var agence = $(this).data('agence');
        var region = $(this).data('region');
        
        var dateDebut = $('#dateDebutStat').val();
        var dateFin = $('#dateFinStat').val();
        
        currentAgenceName = agence;
        $('.titleModalDetails').text('Statistiques - ' + agence);
        
        $('#chargerObsAgence').html('');
        $('#loaderObsAgence').show();
        $('#modal-detailStatsAgence').modal('show');
        
        $.ajax({
            url: '<?= App::url("ajax.StatsAgences.DetailStats") ?>',
            type: 'POST',
            data: {
                id: id,
                agence: agence,
                dateDebut: dateDebut,
                dateFin: dateFin
            },
            success: function(data) {
                $('#loaderObsAgence').hide();
                $('#chargerObsAgence').html(data);
                currentModalHtml = data;
                $('.infobox').css('border-radius', '8px');
            },
            error: function() {
                $('#loaderObsAgence').hide();
                $('#chargerObsAgence').html('<div class="alert alert-danger">Erreur de chargement des données</div>');
                currentModalHtml = '';
            }
        });
    });
    
    // Export de l'agence actuelle (bouton dans le modal)
    $('#btnExportSingleAgence').click(function() {
        exportSingleAgence();
    });
    
    // Export de toutes les agences
    $('#btnExportExcel').click(function() {
        exportAllAgences();
    });
    
    // Soumission du formulaire
    $('.filter-form').on('submit', function(e) {
        var dateDebut = $('#dateDebutStat').val();
        var dateFin = $('#dateFinStat').val();
        
        if (!dateDebut || !dateFin) {
            e.preventDefault();
            alert('Veuillez sélectionner une date de début et une date de fin');
            return false;
        }
        
        if (new Date(dateDebut) > new Date(dateFin)) {
            e.preventDefault();
            alert('La date de début doit être antérieure à la date de fin');
            return false;
        }
    });
    
    // Tooltips
    $('[title]').tooltip({placement:'top', trigger:'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') window.location.href = url;
    return false;
}
</script>

<style>
/* Styles pour le contenu du modal */
.infobox-container { display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px; padding:10px; background:white; border-radius:12px; }
.infobox { background:white; border-radius:12px; padding:15px 20px; box-shadow:0 2px 4px rgba(0,0,0,0.05); border-left:3px solid #e83e8c; flex:1; min-width:120px; text-align:center; transition:all 0.2s ease; }
.infobox:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,0.1); }
.infobox-icon { font-size:28px; color:#e83e8c; margin-bottom:10px; }
.infobox-data-number { font-size:24px; font-weight:700; color:#2c3e50; }
.infobox-content { font-size:11px; color:#6c757d; margin-top:5px; }
.smaller { font-size:14px; }
.lighter { font-weight:600; }
.green { color:#2ecc71; }
.space-12 { margin-bottom:12px; }
.space-6 { margin-bottom:6px; }
.modal-xl { max-width:90%; width:90%; }
.stat-card { cursor:pointer; }
@media (max-width:768px) { 
    .infobox-container { flex-direction:column; }
    .infobox { min-width:auto; }
    .modal-xl { max-width:95%; width:95%; }
}
</style>

<?php
// Traitement des sessions après soumission du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['dateDebutStat']) && !empty($_POST['dateDebutStat'])){
        $_SESSION['dateDebut'] = $_POST['dateDebutStat'];
    }
    if(isset($_POST['dateFinStat']) && !empty($_POST['dateFinStat'])){
        $_SESSION['dateFin'] = $_POST['dateFinStat'];
    }
    if(isset($_POST['regionFiltre'])){
        $_SESSION['regionFiltre'] = $_POST['regionFiltre'];
    }
    header('Location: '.App::url('StatsAgences.index'));
    exit();
}

// Réinitialisation
if(isset($_GET['reset'])){
    unset($_SESSION['dateDebut']);
    unset($_SESSION['dateFin']);
    unset($_SESSION['regionFiltre']);
    header('Location: '.App::url('StatsAgences.index'));
    exit();
}
?>