<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$dateDebut = '';
$dateFin = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    App::redirect(App::url('home.index'));
}

// Statistiques
$totalVeilles = 0;
$nbFamilles = 0;
$nbAgences = 0;

if (!empty($veillesFamilles)) {
    $totalVeilles = count($veillesFamilles);
    $famillesUniques = array_unique(array_column($veillesFamilles, 'famille'));
    $agencesUniques = array_unique(array_column($veillesFamilles, 'agence'));
    $nbFamilles = count($famillesUniques);
    $nbAgences = count($agencesUniques);
}

$dateDebutFormatee = is_object($dateDebut) ? date('d/m/Y', $dateDebut->getTimestamp()) : date('d/m/Y', strtotime($dateDebut));
$dateFinFormatee = is_object($dateFin) ? date('d/m/Y', $dateFin->getTimestamp()) : date('d/m/Y', strtotime($dateFin));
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
}
.modal { z-index: 1050 !important; }
.modal-backdrop { z-index: 1040 !important; }

.ruptures-container { max-width:100%; margin:0 auto; font-family:'Inter',sans-serif; }
.modern-header-banner { background:white; border-radius:var(--radius); padding:20px 25px; margin-bottom:25px; color:var(--dark); box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.banner-title { font-size:18px; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:10px; color:var(--primary); }
.banner-subtitle { font-size:13px; color:var(--gray); margin-bottom:15px; }

.stats-grid { display:flex; flex-wrap:wrap; gap:15px; margin-top:15px; }
.stat-item { background:var(--gray-light); padding:10px 15px; border-radius:var(--radius); display:flex; align-items:center; gap:10px; }
.stat-value { font-size:20px; font-weight:700; color:var(--primary); }
.stat-label { font-size:12px; color:var(--gray); }

.actions-grid { display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px; align-items:center; }
.modern-action-btn { display:inline-flex; align-items:center; gap:8px; padding:10px 20px; background:white; border:1px solid var(--gray-border); border-radius:var(--radius); text-decoration:none; color:var(--dark); transition:all 0.2s ease; }
.modern-action-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); border-color:var(--primary); text-decoration:none; color:var(--dark); }
.modern-action-btn i { font-size:14px; }

.search-filters { background:white; border-radius:var(--radius); padding:20px; margin-bottom:25px; box-shadow:var(--shadow); border:1px solid var(--gray-border); }
.filter-group { display:flex; flex-wrap:wrap; gap:15px; align-items:flex-end; }
.filter-item { flex:1; min-width:200px; }
.filter-label { font-weight:600; font-size:13px; color:var(--dark); margin-bottom:5px; display:block; }
.filter-label i { margin-right:5px; color:var(--primary); }
.modern-input { width:100%; padding:10px 12px; border:1px solid var(--gray-border); border-radius:8px; font-size:14px; background:white; }
.modern-input:focus { border-color:var(--primary); outline:none; box-shadow:0 0 0 3px rgba(67,97,238,0.1); }
.btn-search { background:linear-gradient(135deg, var(--primary), var(--primary-dark)); color:white; border:none; padding:10px 25px; border-radius:8px; cursor:pointer; transition:all 0.2s ease; display:inline-flex; align-items:center; gap:8px; font-weight:600; }
.btn-search:hover { transform:translateY(-2px); box-shadow:var(--shadow-hover); color:white; }

.modern-table-container { background:white; border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); margin-bottom:30px; border:1px solid var(--gray-border); }
.table-header-modern { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--gray-border); flex-wrap:wrap; gap:15px; }
.table-title { font-size:16px; font-weight:600; color:var(--dark); display:flex; align-items:center; gap:10px; }

#dynamic-table { width:100% !important; font-size:13px; }
#dynamic-table thead th { background:var(--gray-light); color:var(--dark); font-weight:600; font-size:12px; padding:12px 8px; }
#dynamic-table tbody td { padding:12px 8px; border-bottom:1px solid var(--gray-border); vertical-align:middle; }
#dynamic-table tbody tr:hover { background:var(--gray-light); }

/* Badge nombre */
.nbre-badge { display:inline-block; padding:5px 12px; border-radius:20px; font-size:13px; font-weight:700; background:var(--primary-light); color:var(--primary); }

.modern-loader { text-align:center; padding:40px 20px; }
.modern-loader i { font-size:32px; color:var(--primary); margin-bottom:15px; animation:spin 1s linear infinite; }
@keyframes spin { 100% { transform:rotate(360deg); } }

.empty-state { text-align:center; padding:60px 20px; }
.empty-state i { font-size:64px; color:var(--gray); margin-bottom:20px; opacity:0.5; }
.empty-state h4 { color:var(--dark); margin-bottom:10px; }
.empty-state p { color:var(--gray); }

/* Pagination */
.pagination-ajax {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid var(--gray-border);
}
.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 8px;
    border-radius: 8px;
    background: white;
    border: 1px solid var(--gray-border);
    color: var(--dark);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}
.pagination-btn:hover:not(.active):not(.disabled) {
    background: var(--primary-light);
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
}
.pagination-btn.active {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
    cursor: default;
}
.pagination-btn.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
.pagination-btn i { font-size: 12px; }
.pagination-info {
    font-size: 13px;
    color: var(--gray);
    margin-right: 15px;
}

/* Barre de recherche dans tableau */
.search-table {
    margin-bottom: 15px;
    display: flex;
    justify-content: flex-end;
}
.search-table-input {
    width: 250px;
    padding: 8px 12px;
    border: 1px solid var(--gray-border);
    border-radius: 20px;
    font-size: 13px;
}

@media (max-width:768px) { 
    .filter-group { flex-direction:column; }
    .filter-item { width:100%; }
    .table-header-modern { flex-direction:column; align-items:flex-start; }
    .pagination-ajax { justify-content:center; flex-wrap:wrap; }
    .pagination-info { width:100%; text-align:center; margin-right:0; margin-bottom:10px; }
    .actions-grid { flex-direction:column; }
    .modern-action-btn { width:100%; justify-content:center; }
    .search-table { justify-content:center; }
    .search-table-input { width:100%; }
}
</style>

<div class="ruptures-container">
    <!-- Fil d'Ariane -->
    <div class="modern-breadcrumbs" style="margin-bottom:15px;">
        <ul class="breadcrumb" style="background:none; padding:0;">
            <li style="display:inline-block;">
                <i class="fa fa-home" style="color:var(--primary);"></i>
                <a href="#" onclick="return naviguerVers('<?php echo App::url("dashboard"); ?>')" style="color:var(--dark);">Accueil</a>
            </li>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                <i class="fa fa-bar-chart" style="color:var(--info);"></i>
                Veilles par famille
            </li>
            <?php if (!empty($dateDebut) && !empty($dateFin)): ?>
            <li style="display:inline-block; margin-left:8px;">
                <i class="fa fa-angle-right" style="color:var(--gray);"></i>
                <?php echo $dateDebutFormatee; ?> - <?php echo $dateFinFormatee; ?>
            </li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Header avec statistiques -->
    <div class="modern-header-banner">
        <h1 class="banner-title">
            <i class="fa fa-refresh"></i> 
            TABLEAU DE VEILLES PAR FAMILLE DE PRODUITS ET AGENCES
        </h1>
        <p class="banner-subtitle">
            Suivi des veilles par famille et par agence sur la période sélectionnée
        </p>
        
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa fa-tags" style="color:var(--primary);"></i>
                <div>
                    <div class="stat-value"><?php echo $totalVeilles; ?></div>
                    <div class="stat-label">Total veilles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-folder-open" style="color:var(--success);"></i>
                <div>
                    <div class="stat-value"><?php echo $nbFamilles; ?></div>
                    <div class="stat-label">Familles</div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fa fa-building" style="color:var(--warning);"></i>
                <div>
                    <div class="stat-value"><?php echo $nbAgences; ?></div>
                    <div class="stat-label">Agences</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions-section">
        <div class="actions-grid">
            <a href="<?= App::url('veille.index') ?>" class="modern-action-btn">
                <i class="fa fa-arrow-left"></i> Retour aux veilles
            </a>
        </div>
    </div>

    <!-- Filtres de recherche -->
    <div class="search-filters">
        <form action="<?= App::url('veille.VeillesFamille') ?>" method="POST" id="form-search">
            <div class="filter-group">
                <div class="filter-item">
                    <label class="filter-label"><i class="fa fa-calendar"></i> Date début</label>
                    <input type="date" class="modern-input dateDebutVeille" id="dateDebutStat" name="dateDebutVeille" value="<?php echo is_object($dateDebut) ? $dateDebut->format('Y-m-d') : (strtotime($dateDebut) ? date('Y-m-d', strtotime($dateDebut)) : ''); ?>" required>
                </div>
                <div class="filter-item">
                    <label class="filter-label"><i class="fa fa-calendar"></i> Date fin</label>
                    <input type="date" class="modern-input dateFinVeille" id="dateFinStat" name="dateFinVeille" value="<?php echo is_object($dateFin) ? $dateFin->format('Y-m-d') : (strtotime($dateFin) ? date('Y-m-d', strtotime($dateFin)) : ''); ?>" required>
                </div>
                <div class="filter-item" style="flex:0 0 auto;">
                    <button type="submit" class="btn-search">
                        <i class="fa fa-search"></i> Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table des résultats -->
    <div class="modern-table-container">
        <div class="table-header-modern">
            <div class="table-title">
                <i class="fa fa-list"></i> 
                Veilles par famille et agence
                <span id="result-count"></span>
            </div>
            <div class="table-tools">
                <span class="badge" style="background:var(--gray-light); padding:5px 10px;">
                    <i class="fa fa-calendar"></i> Période: <?php echo $dateDebutFormatee; ?> - <?php echo $dateFinFormatee; ?>
                </span>
            </div>
        </div>
        
        <!-- Barre de recherche dans le tableau -->
        <div class="search-table">
            <input type="text" id="table-search" class="search-table-input" placeholder="🔍 Rechercher famille ou agence...">
        </div>
        
        <div class="table-responsive" id="table-container">
            <div id="table-loader" style="display:none; text-align:center; padding:40px;">
                <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--primary);"></i>
                <p style="margin-top:10px;">Chargement...</p>
            </div>
            <table id="dynamic-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>Famille</th>
                        <th>Agence</th>
                        <th>Nombre de veilles</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <!-- Le contenu sera chargé via JavaScript -->
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-ajax" id="pagination-container"></div>
    </div>
</div>

<script>
// ============================================
// DONNÉES ET VARIABLES
// ============================================
let allVeilles = <?php echo json_encode(!empty($veillesFamilles) ? $veillesFamilles : []); ?>;
let currentPage = 1;
let itemsPerPage = 10;
let currentSearch = '';

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============================================
// AFFICHAGE DES DONNÉES
// ============================================
function displayVeilles() {
    let filteredData = [...allVeilles];
    
    if (currentSearch.trim() !== '') {
        const searchTerm = currentSearch.toLowerCase();
        filteredData = filteredData.filter(item => {
            return (item.famille && item.famille.toLowerCase().includes(searchTerm)) ||
                   (item.agence && item.agence.toLowerCase().includes(searchTerm));
        });
    }
    
    const total = filteredData.length;
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const pageVeilles = filteredData.slice(start, end);
    
    $('#result-count').html(` (${total} résultat${total > 1 ? 's' : ''})`);
    
    if (pageVeilles.length === 0) {
        $('#table-body').html(`
            <tr>
                <td colspan="7" class="text-center">
                    <div class="empty-state">
                        <i class="fa fa-bar-chart"></i>
                        <h4>Aucune donnée trouvée</h4>
                        <p>${currentSearch ? 'Aucun résultat pour "' + escapeHtml(currentSearch) + '"' : 'Aucune veille pour cette période'}</p>
                    </div>
                </td>
            </tr>
        `);
        $('#pagination-container').empty();
        return;
    }
    
    let html = '';
    for (let i = 0; i < pageVeilles.length; i++) {
        const v = pageVeilles[i];
        
        // Déterminer la couleur du badge selon le nombre
        let nbre = parseInt(v.NB_veille) || 0;
        let badgeClass = 'nbre-badge';
        let nbreColor = '';
        if (nbre >= 10) nbreColor = 'style="background:#d5f5e3; color:#13863c;"';
        else if (nbre >= 5) nbreColor = 'style="background:#fef5e7; color:#b36b00;"';
        else nbreColor = 'style="background:#fdedec; color:#c0392b;"';
        
        html += `
            <tr>
                <td><strong>${escapeHtml(v.famille || '')}</strong></td>
                <td><span class="badge" style="background:var(--info); color:white;">${escapeHtml(v.agence || '')}</span></td>
                <td><span class="nbre-badge" ${nbreColor}>${nbre}</span></td>
                <td></td><td></td><td></td><td></td>
            </tr>
        `;
    }
    
    $('#table-body').html(html);
    generatePagination(total);
}

function generatePagination(totalItems) {
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    
    if (totalPages <= 1) {
        $('#pagination-container').empty();
        return;
    }
    
    const start = (currentPage - 1) * itemsPerPage + 1;
    const end = Math.min(currentPage * itemsPerPage, totalItems);
    
    let paginationHtml = `
        <div class="pagination-info">
            ${start} - ${end} sur ${totalItems}
        </div>
        <div class="pagination-buttons">
    `;
    
    if (currentPage > 1) {
        paginationHtml += `<button class="pagination-btn" data-page="${currentPage - 1}"><i class="fa fa-chevron-left"></i></button>`;
    } else {
        paginationHtml += `<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-left"></i></button>`;
    }
    
    const maxButtons = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
    let endPage = Math.min(totalPages, startPage + maxButtons - 1);
    
    if (endPage - startPage + 1 < maxButtons) {
        startPage = Math.max(1, endPage - maxButtons + 1);
    }
    
    if (startPage > 1) {
        paginationHtml += `<button class="pagination-btn" data-page="1">1</button>`;
        if (startPage > 2) {
            paginationHtml += `<span class="pagination-btn disabled">...</span>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        if (i === currentPage) {
            paginationHtml += `<button class="pagination-btn active" disabled>${i}</button>`;
        } else {
            paginationHtml += `<button class="pagination-btn" data-page="${i}">${i}</button>`;
        }
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            paginationHtml += `<span class="pagination-btn disabled">...</span>`;
        }
        paginationHtml += `<button class="pagination-btn" data-page="${totalPages}">${totalPages}</button>`;
    }
    
    if (currentPage < totalPages) {
        paginationHtml += `<button class="pagination-btn" data-page="${currentPage + 1}"><i class="fa fa-chevron-right"></i></button>`;
    } else {
        paginationHtml += `<button class="pagination-btn disabled" disabled><i class="fa fa-chevron-right"></i></button>`;
    }
    
    paginationHtml += `</div>`;
    $('#pagination-container').html(paginationHtml);
    
    $('.pagination-btn[data-page]').click(function() {
        const page = parseInt($(this).data('page'));
        if (!isNaN(page) && page !== currentPage) {
            currentPage = page;
            displayVeilles();
            $('html, body').animate({
                scrollTop: $('.modern-table-container').offset().top - 20
            }, 300);
        }
    });
}

// ============================================
// INITIALISATION
// ============================================
$(document).ready(function() {
    console.log('🚀 Page Veilles par famille initialisée');
    displayVeilles();
    
    // Recherche dans le tableau
    $('#table-search').on('keyup', function() {
        currentSearch = $(this).val();
        currentPage = 1;
        displayVeilles();
    });
    
    // Tooltips
    $('[title]').tooltip({placement: 'top', trigger: 'hover'});
});

function naviguerVers(url) {
    if (url && url !== '#') {
        window.location.href = url;
    }
    return false;
}
</script>