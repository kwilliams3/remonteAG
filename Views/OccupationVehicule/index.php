<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

// Récupération des paramètres de pagination et recherche
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filtrer les occupations en fonction de la recherche
$filteredOccupations = array();

if (!empty($occupations)) {
    if (!empty($search)) {
        $searchLower = strtolower($search);
        foreach ($occupations as $occ) {
            // Recherche dans tous les champs pertinents
            if (strpos(strtolower($occ['immatriculation']), $searchLower) !== false ||
                strpos(strtolower($occ['nom']), $searchLower) !== false ||
                strpos(strtolower($occ['telephone']), $searchLower) !== false ||
                strpos(strtolower($occ['categorie']), $searchLower) !== false ||
                strpos(strtolower($occ['planDu']), $searchLower) !== false ||
                strpos(strtolower($occ['produit']), $searchLower) !== false ||
                strpos(strtolower($occ['siteChargement']), $searchLower) !== false ||
                strpos(strtolower($occ['agence']), $searchLower) !== false ||
                strpos(strtolower($occ['picking']), $searchLower) !== false) {
                $filteredOccupations[] = $occ;
            }
        }
    } else {
        $filteredOccupations = $occupations;
    }
}

// PAGINATION
$itemsPerPage = 10;
$totalOccupations = count($filteredOccupations);
$totalPages = ceil($totalOccupations / $itemsPerPage);

if ($page < 1) $page = 1;
if ($totalPages > 0 && $page > $totalPages) $page = $totalPages;

$startIndex = ($page - 1) * $itemsPerPage;
$endIndex = min($startIndex + $itemsPerPage, $totalOccupations);
$occupationsPagines = array_slice($filteredOccupations, $startIndex, $itemsPerPage);

// Statistiques pour les badges
$nbEnAttente = 0;
$nbEnCours = 0;
$nbTermine = 0;
$nbAnnule = 0;

if (!empty($occupations)) {
    foreach ($occupations as $occ) {
        switch($occ['statut']) {
            case 'EN ATTENTE': $nbEnAttente++; break;
            case 'EN COURS': $nbEnCours++; break;
            case 'TERMINé': $nbTermine++; break;
            case 'ANNULé': $nbAnnule++; break;
        }
    }
}
?>
<style>
    .badge-statut {
        font-size: 12px;
        padding: 8px 15px;
        border-radius: 4px;
        font-weight: bold;
    }
    .badge-en-attente { background-color: #ffc107; color: #000; }
    .badge-en-cours { background-color: #17a2b8; color: #fff; }
    .badge-termine { background-color: #28a745; color: #fff; }
    .badge-annule { background-color: #dc3545; color: #fff; }
    .table-header {
        background-color: #307ecc;
        color: white;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 4px 4px 0 0;
    }
    .btn-ajout {
        margin-bottom: 20px;
    }
    .action-buttons {
        white-space: nowrap;
        text-align: center;
        min-width: 60px;
    }
    .action-buttons .btn {
        margin: 0 1px;
        padding: 2px 5px;
    }
    .action-buttons .btn i {
        font-size: 12px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .info-table td {
        padding: 10px;
        border: 1px solid #ddd;
    }
    .info-table td:first-child {
        font-weight: bold;
        background-color: #f5f5f5;
        width: 200px;
    }
    .message-confirmation {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        animation: slideIn 0.5s;
    }
    @keyframes slideIn {
        from {
            right: -300px;
            opacity: 0;
        }
        to {
            right: 20px;
            opacity: 1;
        }
    }
    .btn-import {
        margin-right: 10px;
    }
    .error-list {
        max-height: 200px;
        overflow-y: auto;
        font-size: 12px;
    }
    
    /* Styles pour un tableau compact */
    .table-compact {
        font-size: 13px;
    }
    .table-compact th,
    .table-compact td {
        padding: 6px 4px !important;
        vertical-align: middle;
    }
    .table-compact .badge {
        font-size: 11px;
        padding: 3px 6px;
    }
    .table-compact .fa {
        font-size: 12px;
    }
    .col-immat {
        max-width: 90px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-nom {
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-tel {
        max-width: 85px;
        white-space: nowrap;
    }
    .col-cat {
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-plan {
        max-width: 75px;
        white-space: nowrap;
    }
    .col-produit {
        max-width: 90px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-site {
        max-width: 85px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-agence {
        max-width: 80px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-picking {
        max-width: 60px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .col-palettiser {
        width: 40px;
        text-align: center;
    }
    .col-statut {
        width: 70px;
    }
    
    /* Tooltip pour voir le contenu complet au survol */
    [data-tooltip] {
        position: relative;
        cursor: help;
    }
    [data-tooltip]:hover:after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 0;
        background: #333;
        color: white;
        padding: 5px 8px;
        border-radius: 4px;
        font-size: 12px;
        white-space: nowrap;
        z-index: 1000;
        pointer-events: none;
    }
    
    /* Styles pour la barre de recherche */
    .search-container {
        margin-bottom: 20px;
        padding: 8px 10px;
        background-color: #f5f5f5;
        border-radius: 4px;
    }
    .search-form {
        display: flex;
        justify-content: flex-end;
    }
    .search-wrapper {
        display: flex;
        width: 350px;
        border: 1px solid #dce4ec;
        border-radius: 25px;
        overflow: hidden;
        background: #f8f9fa;
    }
    .search-icon {
        background: transparent;
        padding: 8px 0 8px 15px;
    }
    .search-icon i {
        color: #95a5a6;
    }
    .search-input {
        border: none;
        background: transparent;
        box-shadow: none;
        height: 36px;
        flex: 1;
        padding: 6px 12px;
        font-size: 14px;
    }
    .search-input:focus {
        outline: none;
    }
    .search-btn {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        border: none;
        padding: 0 15px;
        cursor: pointer;
    }
    .search-btn:hover {
        opacity: 0.9;
    }
    .search-clear {
        background: #f8d7da;
        color: #721c24;
        padding: 8px 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .search-clear:hover {
        background: #f5c6cb;
    }
    .search-info {
        text-align: right;
        margin-top: 5px;
        font-size: 12px;
        color: #666;
    }
    
    /* Styles pour la pagination */
    .pagination-container {
        margin-top: 20px;
        padding: 10px;
        background-color: #f5f5f5;
        border-radius: 4px;
    }
    .pagination-info {
        padding-top: 8px;
        font-size: 13px;
        color: #666;
    }
    .pagination {
        margin: 0;
        float: right;
    }
    .pagination > li > a {
        color: #307ecc;
        padding: 5px 10px;
        font-size: 13px;
    }
    .pagination > .active > a {
        background-color: #307ecc;
        border-color: #307ecc;
        color: white;
    }
    .pagination > .disabled > a {
        color: #999;
        cursor: not-allowed;
    }
    .no-results {
        text-align: center;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 4px;
        color: #666;
        font-style: italic;
    }
</style>

<!-- Conteneur pour les messages de confirmation -->
<div id="messageContainer"></div>

<center>
    <div class="row alert alert-info" style="width: 95%; margin-top: 15px; padding: 15px;">
        <div class="col-md-3">
            <span class="badge-statut badge-en-attente">EN ATTENTE: <?= $nbEnAttente ?></span>
        </div>
        <div class="col-md-3">
            <span class="badge-statut badge-en-cours">EN COURS: <?= $nbEnCours ?></span>
        </div>
        <div class="col-md-3">
            <span class="badge-statut badge-termine">TERMINÉ: <?= $nbTermine ?></span>
        </div>
        <div class="col-md-3">
            <span class="badge-statut badge-annule">ANNULÉ: <?= $nbAnnule ?></span>
        </div>
    </div>
</center>

<div class="row" style="padding-top: 10px">
    
    <!-- Boutons d'action -->
    <div class="row btn-ajout">
        <div class="col-md-offset-9 col-md-3">
            <button type="button" class="btn btn-success btn-sm btn-import" onclick="$('#modal-ImportOccupation').modal('show');">
                <i class="fa fa-upload"></i> Importer
            </button>
            <button type="button" class="btn btn-primary btn-sm" onclick="$('#modal-AjouterOccupation').modal('show');">
                <i class="fa fa-plus"></i> Nouvelle
            </button>
        </div>
    </div>

    <!-- BARRE DE RECHERCHE -->
    <div class="search-container">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" action="" class="search-form">
                    <input type="hidden" name="p" value="OccupationVehicule.index">
                    <input type="hidden" name="page" value="1">
                    <div class="search-wrapper">
                        <span class="search-icon">
                            <i class="ace-icon fa fa-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="search-input" 
                               placeholder="Rechercher..." 
                               value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="search-btn">
                            <i class="ace-icon fa fa-search"></i>
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="?p=OccupationVehicule.index&page=1" class="search-clear">
                                <i class="ace-icon fa fa-times-circle"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
                <div class="search-info">
                    <span id="resultCount"><?= $totalOccupations ?></span> résultat(s)
                    <?php if (!empty($search)): ?>
                        pour "<strong><?= htmlspecialchars($search) ?></strong>"
                    <?php endif; ?>
                    - Recherche: immatriculation, nom, téléphone, catégorie, produit, agence
                </div>
            </div>
        </div>
    </div>

    <div class="col-xs-12">
        <div class="table-header">
            <i class="fa fa-truck"></i> Liste des occupations de véhicules
            <?php if (!empty($search)): ?>
                <small style="color: #ffd700;"> - Résultats pour "<?= htmlspecialchars($search) ?>"</small>
            <?php endif; ?>
        </div>

        <!-- Tableau compact avec largeurs fixes -->
        <div style="overflow-x: auto;">
            <table id="dynamic-table" class="table table-striped table-bordered table-hover table-compact" style="width: 100%; table-layout: fixed;">
                <thead>
                    <tr>
                        <th style="width: 90px;">Immatriculation</th>
                        <th style="width: 100px;">Nom</th>
                        <th style="width: 85px;">Téléphone</th>
                        <th style="width: 100px;">Catégorie</th>
                        <th style="width: 75px;">Plan du</th>
                        <th style="width: 90px;">Produit</th>
                        <th style="width: 85px;">Site</th>
                        <th style="width: 80px;">Agence</th>
                        <th style="width: 60px;">Picking</th>
                        <th style="width: 40px;">Pal.</th>
                        <th style="width: 70px;">Statut</th>
                        <th style="width: 60px;">Actions</th>
                    </tr>
                </thead>
                
                <tbody id="tableBody">
                    <?php if (!empty($occupationsPagines)): ?>
                        <?php foreach($occupationsPagines as $occ): ?>
                            <?php
                            $palettiserIcon = ($occ['palettiser'] == 1) 
                                ? '<i class="fa fa-check-circle green" title="Palettisé" style="font-size: 12px;"></i>' 
                                : '<i class="fa fa-times-circle red" title="Non palettisé" style="font-size: 12px;"></i>';
                            
                            $badgeStatut = '';
                            switch($occ['statut']) {
                                case 'EN ATTENTE':
                                    $badgeStatut = '<span class="badge badge-warning" style="font-size: 10px; padding: 2px 4px;">ATT.</span>';
                                    break;
                                case 'EN COURS':
                                    $badgeStatut = '<span class="badge badge-info" style="font-size: 10px; padding: 2px 4px;">COURS</span>';
                                    break;
                                case 'TERMINé':
                                    $badgeStatut = '<span class="badge badge-success" style="font-size: 10px; padding: 2px 4px;">TERM.</span>';
                                    break;
                                case 'ANNULé':
                                    $badgeStatut = '<span class="badge badge-danger" style="font-size: 10px; padding: 2px 4px;">ANNU.</span>';
                                    break;
                            }
                            
                            // Abréviation des champs longs
                            $immat = strlen($occ['immatriculation']) > 10 ? substr($occ['immatriculation'], 0, 8) . '...' : $occ['immatriculation'];
                            $nom = strlen($occ['nom']) > 15 ? substr($occ['nom'], 0, 12) . '...' : $occ['nom'];
                            $categorie = strlen($occ['categorie']) > 15 ? substr($occ['categorie'], 0, 12) . '...' : $occ['categorie'];
                            $produit = strlen($occ['produit']) > 12 ? substr($occ['produit'], 0, 10) . '...' : $occ['produit'];
                            $site = strlen($occ['siteChargement']) > 12 ? substr($occ['siteChargement'], 0, 10) . '...' : $occ['siteChargement'];
                            $agence = strlen($occ['agence']) > 12 ? substr($occ['agence'], 0, 10) . '...' : $occ['agence'];
                            $picking = strlen($occ['picking']) > 8 ? substr($occ['picking'], 0, 6) . '...' : $occ['picking'];
                            ?>
                            <tr>
                                <td class="col-immat" data-tooltip="<?= htmlspecialchars($occ['immatriculation']) ?>"><?= htmlspecialchars($immat) ?></td>
                                <td class="col-nom" data-tooltip="<?= htmlspecialchars($occ['nom']) ?>"><?= htmlspecialchars($nom) ?></td>
                                <td class="col-tel"><?= htmlspecialchars($occ['telephone']) ?></td>
                                <td class="col-cat" data-tooltip="<?= htmlspecialchars($occ['categorie']) ?>"><?= htmlspecialchars($categorie) ?></td>
                                <td class="col-plan"><?= $occ['planDu'] ?></td>
                                <td class="col-produit" data-tooltip="<?= htmlspecialchars($occ['produit']) ?>"><?= htmlspecialchars($produit) ?></td>
                                <td class="col-site" data-tooltip="<?= htmlspecialchars($occ['siteChargement']) ?>"><?= htmlspecialchars($site) ?></td>
                                <td class="col-agence" data-tooltip="<?= htmlspecialchars($occ['agence']) ?>"><?= htmlspecialchars($agence) ?></td>
                                <td class="col-picking" data-tooltip="<?= htmlspecialchars($occ['picking']) ?>"><?= htmlspecialchars($picking) ?></td>
                                <td class="col-palettiser"><?= $palettiserIcon ?></td>
                                <td class="col-statut"><?= $badgeStatut ?></td>
                                <td class="action-buttons">
                                    <button class="btn btn-xs btn-info" 
                                            onclick="voirDetail(<?= $occ['id'];?>)"
                                            title="Voir détails">
                                        <i class="fa fa-eye" style="font-size: 11px;"></i>
                                    </button>
                                    
                                    <button class="btn btn-xs btn-warning" 
                                            onclick="modifierOccupation(<?= $occ['id'];?>)"
                                            title="Modifier">
                                        <i class="fa fa-edit" style="font-size: 11px;"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="12" class="text-center">
                                <?php if (!empty($search)): ?>
                                    Aucune occupation trouvée pour "<?= htmlspecialchars($search) ?>"
                                <?php else: ?>
                                    Aucune occupation trouvée
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Message quand aucun résultat -->
        <?php if (empty($occupationsPagines) && !empty($search)): ?>
        <div class="no-results">
            <i class="fa fa-search fa-2x" style="color: #ccc; margin-bottom: 10px;"></i>
            <h5>Aucun résultat trouvé pour "<?= htmlspecialchars($search) ?>"</h5>
            <p><a href="?p=OccupationVehicule.index&page=1">Effacer la recherche</a></p>
        </div>
        <?php endif; ?>
        
        <!-- PAGINATION -->
        <?php if ($totalPages > 1) : ?>
        <div class="pagination-container">
            <div class="row">
                <div class="col-md-6">
                    <div class="pagination-info">
                        Affichage de <?= ($totalOccupations > 0 ? $startIndex + 1 : 0) ?> à <?= $endIndex ?> sur <?= $totalOccupations ?> entrée(s)
                        <?php if (!empty($search)): ?>
                            pour "<strong><?= htmlspecialchars($search) ?></strong>"
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <ul class="pagination">
                        <?php
                        // Construction de l'URL de base pour la pagination
                        $baseUrl = '?p=OccupationVehicule.index&page=';
                        $queryParams = array();
                        if (!empty($search)) {
                            $queryParams[] = 'search=' . urlencode($search);
                        }
                        $queryString = !empty($queryParams) ? '&' . implode('&', $queryParams) : '';
                        
                        // Bouton Précédent
                        if ($page > 1) {
                            echo '<li class="prev"><a href="' . $baseUrl . ($page - 1) . $queryString . '"><i class="fa fa-angle-double-left"></i></a></li>';
                        } else {
                            echo '<li class="prev disabled"><a href="#"><i class="fa fa-angle-double-left"></i></a></li>';
                        }
                        
                        // Calcul des pages à afficher
                        $maxPagesToShow = 5;
                        $startPage = max(1, $page - floor($maxPagesToShow / 2));
                        $endPage = min($totalPages, $startPage + $maxPagesToShow - 1);
                        
                        if ($endPage - $startPage + 1 < $maxPagesToShow) {
                            $startPage = max(1, $endPage - $maxPagesToShow + 1);
                        }
                        
                        // Première page si nécessaire
                        if ($startPage > 1) {
                            echo '<li><a href="' . $baseUrl . '1' . $queryString . '">1</a></li>';
                            if ($startPage > 2) {
                                echo '<li class="disabled"><a href="#">...</a></li>';
                            }
                        }
                        
                        // Pages intermédiaires
                        for ($i = $startPage; $i <= $endPage; $i++) {
                            if ($i == $page) {
                                echo '<li class="active"><a href="#">' . $i . '</a></li>';
                            } else {
                                echo '<li><a href="' . $baseUrl . $i . $queryString . '">' . $i . '</a></li>';
                            }
                        }
                        
                        // Dernière page si nécessaire
                        if ($endPage < $totalPages) {
                            if ($endPage < $totalPages - 1) {
                                echo '<li class="disabled"><a href="#">...</a></li>';
                            }
                            echo '<li><a href="' . $baseUrl . $totalPages . $queryString . '">' . $totalPages . '</a></li>';
                        }
                        
                        // Bouton Suivant
                        if ($page < $totalPages) {
                            echo '<li class="next"><a href="' . $baseUrl . ($page + 1) . $queryString . '"><i class="fa fa-angle-double-right"></i></a></li>';
                        } else {
                            echo '<li class="next disabled"><a href="#"><i class="fa fa-angle-double-right"></i></a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL: Ajouter une occupation - AVEC BOUTON CORRIGÉ -->
<div id="modal-AjouterOccupation" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Nouvelle occupation de véhicule</h4>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.occupationVehicule.addOccupation') ?>" method="POST" id="form-AjouterOccupation">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" id="palettiser" name="palettiser" value="1">
                                    PALETTISER
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>PICKING</label>
                            <input type="text" class="form-control" id="picking" name="picking" placeholder="Entrer le picking">
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-4">
                            <label>IMMATRICULATION <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="immatriculation" name="immatriculation" placeholder="Immatriculation" required>
                        </div>
                        <div class="col-md-4">
                            <label>NOM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom" required>
                        </div>
                        <div class="col-md-4">
                            <label>TELEPHONE <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Téléphone" required>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-4">
                            <label>CATEGORIE <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="categorie" name="categorie" placeholder="Ex: PLATEAUX 30T, CARROSSERIE 27T..." required>
                        </div>
                        <div class="col-md-4">
                            <label>PLAN DU <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="planDu" name="planDu" placeholder="Ex: PLANIFIE 19, 15/03/2024, A VENIR..." required>
                        </div>
                        <div class="col-md-4">
                            <label>PRODUIT <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="produit" name="produit" placeholder="Nom du produit" required>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-6">
                            <label>SITE DE CHARGEMENT</label>
                            <input type="text" class="form-control" id="siteChargement" name="siteChargement" placeholder="Site de chargement">
                        </div>
                        <div class="col-md-6">
                            <label>AGENCE <span class="text-danger">*</span></label>
                            <select class="form-control" id="agence" name="agence" required>
                                <option value="">Choisir...</option>
                                <?php if(!empty($agences)): ?>
                                    <?php foreach($agences as $agence): ?>
                                        <option value="<?= $agence['id'] ?>"><?= $agence['designation'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 20px;">
                        <div class="col-md-offset-9 col-md-3">
                            <!-- BOUTON CORRIGÉ AVEC onclick -->
                            <button type="button" id="btnEnregistrerAjout" class="btn btn-primary btn-block" onclick="enregistrerAjout()">
                                <i class="fa fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                    
                    <div class="clearfix hidden loaderAjout text-center">
                        <h4><i class="fa fa-spinner fa-spin green"></i> Enregistrement en cours...</h4>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Import Excel -->
<div id="modal-ImportOccupation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><i class="fa fa-upload"></i> Importer un fichier Excel</h4>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.occupationVehicule.importOccupation') ?>" method="POST" id="form-ImportOccupation" enctype="multipart/form-data">
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> 
                        Formats supportés: <strong>.xls, .xlsx, .csv</strong><br>
                        Le fichier doit contenir les colonnes: IMMATRICULATION, NOM, CATEGORIE, PLAN DU, PRODUIT, AGENCE DE L
                    </div>
                    
                    <div class="form-group">
                        <label>Fichier Excel <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="fichier_excel" name="fichier_excel" accept=".xls,.xlsx,.csv" required>
                    </div>
                    
                    <div class="row" style="margin-top: 20px;">
                        <div class="col-md-offset-8 col-md-4">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fa fa-upload"></i> Importer
                            </button>
                        </div>
                    </div>
                    
                    <div class="clearfix hidden loaderImport text-center">
                        <h4><i class="fa fa-spinner fa-spin green"></i> Import en cours...</h4>
                    </div>
                    
                    <div class="clearfix hidden resultImport">
                        <hr>
                        <div class="alert" id="importMessage"></div>
                        <div id="importErrors" class="error-list"></div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Détails occupation -->
<div id="modal-DetailsOccupation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><i class="fa fa-info-circle"></i> Détails de l'occupation</h4>
            </div>

            <div class="modal-body">
                <div id="details-content"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Modifier occupation -->
<div id="modal-EditOccupation" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Modifier l'occupation</h4>
            </div>

            <div class="modal-body">
                <div id="edit-content"></div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
// Fonction pour afficher un message de confirmation
function showMessage(message, type) {
    var icon = type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    var bgColor = type == 'success' ? '#5cb85c' : '#d9534f';
    
    var messageHtml = '<div class="alert alert-' + type + ' message-confirmation" style="background-color: ' + bgColor + '; color: white; border: none;">' +
                      '<button type="button" class="close" onclick="$(this).parent().remove()" style="color: white;">&times;</button>' +
                      '<i class="fa ' + icon + '"></i> ' + message +
                      '</div>';
    
    $('#messageContainer').html(messageHtml);
    
    setTimeout(function() {
        $('.message-confirmation').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
}

// Fonction pour enregistrer l'ajout (appelée par le bouton)
function enregistrerAjout() {
    var form = $('#form-AjouterOccupation');
    var url = form.attr('action');
    var formData = form.serialize();
    
    console.log('Enregistrement ajout...');
    
    $('.loaderAjout').removeClass('hidden');
    $('#btnEnregistrerAjout').prop('disabled', true);
    
    $.ajax({
        type: 'POST',
        url: url,
        data: formData,
        dataType: 'json',
        success: function(json) {
            console.log('Réponse:', json);
            $('.loaderAjout').addClass('hidden');
            $('#btnEnregistrerAjout').prop('disabled', false);
            
            if (json.statuts == 0) {
                $('#modal-AjouterOccupation').modal('hide');
                showMessage(json.mes, 'success');
                setTimeout(function() {
                    location.reload();
                }, 1500);
            } else {
                showMessage(json.mes, 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', error);
            console.log('Réponse brute:', xhr.responseText);
            $('.loaderAjout').addClass('hidden');
            $('#btnEnregistrerAjout').prop('disabled', false);
            showMessage('Erreur de communication avec le serveur', 'danger');
        }
    });
}

// Fonction pour voir les détails
function voirDetail(id) {
    $('#details-content').html('<div class="text-center"><h4><i class="fa fa-spinner fa-spin green"></i> Chargement...</h4></div>');
    $('#modal-DetailsOccupation').modal('show');
    
    $.ajax({
        type: 'POST',
        url: '<?= App::url('ajax.occupationVehicule.getDetails') ?>',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if (response.statuts == 0) {
                var data = response.data;
                
                // Construire le tableau de détails
                var table = '<table class="info-table">';
                
                // Définir l'ordre d'affichage des champs
                var fields = [
                    {key: 'immatriculation', label: 'Immatriculation'},
                    {key: 'nom', label: 'Nom'},
                    {key: 'telephone', label: 'Téléphone'},
                    {key: 'categorie', label: 'Catégorie'},
                    {key: 'planDu', label: 'Plan du'},
                    {key: 'produit', label: 'Produit'},
                    {key: 'siteChargement', label: 'Site de chargement'},
                    {key: 'agence', label: 'Agence'},
                    {key: 'picking', label: 'Picking'},
                    {key: 'palettiser', label: 'Palettiser'},
                    {key: 'statut', label: 'Statut'},
                    {key: 'dateCreation', label: 'Date de création'}
                ];
                
                // Parcourir les champs dans l'ordre
                for (var i = 0; i < fields.length; i++) {
                    var field = fields[i];
                    var key = field.key;
                    var label = field.label;
                    var value = data[key];
                    
                    // Formater les valeurs
                    if (key === 'palettiser') {
                        value = (value == 1 || value === true) ? 'Oui' : 'Non';
                    }
                    if (value === null || value === undefined || value === '') {
                        value = '<span class="text-muted">Non renseigné</span>';
                    }
                    
                    table += '<tr><td>' + label + '</td><td>' + value + '</td></tr>';
                }
                
                table += '</table>';
                $('#details-content').html(table);
            } else {
                $('#details-content').html('<div class="alert alert-danger">' + (response.mes || 'Erreur lors du chargement des détails') + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', error);
            $('#details-content').html('<div class="alert alert-danger">Erreur de communication avec le serveur</div>');
        }
    });
}

function modifierOccupation(id) {
    $('#edit-content').html('<div class="text-center"><h4><i class="fa fa-spinner fa-spin green"></i> Chargement...</h4></div>');
    $('#modal-EditOccupation').modal('show');
    
    $.ajax({
        type: 'POST',
        url: '<?= App::url('ajax.occupationVehicule.updateOccupation') ?>',
        data: {id: id},
        dataType: 'json',
        success: function(json) {
            if (json.statuts == 0) {
                $('#edit-content').html(json.content);
                
                // Attacher l'événement de soumission au formulaire chargé
                setTimeout(function() {
                    $('#form-EditOccupation').off('submit').on('submit', function(e) {
                        e.preventDefault();
                        
                        var url = $(this).attr('action');
                        var formData = $(this).serialize();
                        
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: formData,
                            dataType: 'json',
                            success: function(json) {
                                if (json.statuts == 0) {
                                    $('#modal-EditOccupation').modal('hide');
                                    showMessage(json.mes, 'success');
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1500);
                                } else {
                                    showMessage(json.mes, 'danger');
                                }
                            },
                            error: function() {
                                showMessage('Erreur de communication', 'danger');
                            }
                        });
                    });
                }, 100);
            } else {
                $('#edit-content').html('<div class="alert alert-danger">' + json.mes + '</div>');
            }
        },
        error: function() {
            $('#edit-content').html('<div class="alert alert-danger">Erreur de communication</div>');
        }
    });
}

jQuery(function($) {
    // Soumission du formulaire d'import
    $(document).on('submit', '#form-ImportOccupation', function(e) {
        e.preventDefault();
        
        var url = $(this).attr('action');
        var formData = new FormData(this);
        
        $('.loaderImport').removeClass('hidden');
        $('.resultImport').addClass('hidden');
        $('button[type="submit"]').prop('disabled', true);
        
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(json) {
                $('.loaderImport').addClass('hidden');
                $('button[type="submit"]').prop('disabled', false);
                
                var alertClass = json.statuts == 0 ? 'alert-success' : 'alert-danger';
                $('#importMessage').attr('class', 'alert ' + alertClass).html(json.mes);
                
                if (json.errors && json.errors.length > 0) {
                    var errorHtml = '<strong>Erreurs détectées:</strong><ul>';
                    $.each(json.errors, function(i, err) {
                        errorHtml += '<li>' + err + '</li>';
                    });
                    errorHtml += '</ul>';
                    $('#importErrors').html(errorHtml);
                } else {
                    $('#importErrors').empty();
                }
                
                $('.resultImport').removeClass('hidden');
                
                if (json.statuts == 0) {
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            },
            error: function() {
                $('.loaderImport').addClass('hidden');
                $('button[type="submit"]').prop('disabled', false);
                showMessage('Erreur de communication avec le serveur', 'danger');
            }
        });
    });
});
</script>