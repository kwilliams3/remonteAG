<?php
/**
 * Dashboard - Accueil
 */

use Core\Model\App;

// Initialisation des variables pour éviter les notices
$dateDebut = '';
$dateFin = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
}
?>

<!-- ===== DASHBOARD MODERNE ===== -->
<div class="mi-dashboard">

    <!-- Header avec filtre dates -->
    <div class="mi-dash-header">
        <div class="mi-dash-header-left">
            <h1 class="mi-dash-title">
                <i class="fa fa-dashboard"></i>
                Tableau de bord
            </h1>
            <p class="mi-dash-subtitle">Vue d'ensemble des activités et incidents</p>
        </div>
        <div class="mi-dash-header-right">
            <form action="<?= App::url('home.accuiel1') ?>" method="POST" class="mi-filter-form">
                <div class="mi-filter-group">
                    <label>Date début</label>
                    <input type="date" class="mi-date-input" value="<?= $dateDebut ?>" name="dateDebutBord">
                </div>
                <div class="mi-filter-group">
                    <label>Date fin</label>
                    <input type="date" class="mi-date-input" value="<?= $dateFin ?>" name="dateFinBord">
                </div>
                <button type="submit" class="mi-btn mi-btn-primary">
                    <i class="fa fa-search"></i> Rechercher
                </button>
                <a href="<?= App::url('home.PrintRapport') ?>" target="_blank" class="mi-btn mi-btn-success">
                    <i class="fa fa-print"></i> Imprimer
                </a>
            </form>
        </div>
    </div>

    <!-- NOUVEAUTÉS - Bannière cliquable -->
    <div class="mi-dash-section">
        <div class="mi-dash-banner" onclick="$('#modal-NouvautesApplication').addClass('mi-show');" style="cursor: pointer;">
            <div class="mi-dash-banner-icon">
                <i class="fa fa-bullhorn"></i>
            </div>
            <div class="mi-dash-banner-content">
                <h3>Nouveautés Application Remontes AG</h3>
                <p>Découvrez les nouveaux onglets et fonctionnalités disponibles • Cliquez pour plus de détails</p>
            </div>
            <div class="mi-dash-banner-arrow">
                <i class="fa fa-arrow-right"></i>
            </div>
        </div>
    </div>

    <!-- ===== RUPTURES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-bolt" style="color: #10b981;"></i>
            Ruptures
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #10b981;">
                <div class="mi-dash-card-icon" style="background: #10b98120; color: #10b981;"><i class="fa fa-bolt"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRuptures) ? $nbresRuptures : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-bolt"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRupturesEnCours) ? $nbresRupturesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-bolt"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRupturesNull) ? $nbresRupturesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-bolt"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRupturesTermine) ? $nbresRupturesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-bolt"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRupturesAnnule) ? $nbresRupturesAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== VEILLE ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-bar-chart" style="color: #ec4899;"></i>
            Veille
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #ec4899;">
                <div class="mi-dash-card-icon" style="background: #ec489920; color: #ec4899;"><i class="fa fa-bar-chart"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresVeille) ? $nbresVeille : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-bar-chart"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresVeilleEnCours) ? $nbresVeilleEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-bar-chart"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresVeilleNull) ? $nbresVeilleNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-bar-chart"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresVeilleTermines) ? $nbresVeilleTermines : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-bar-chart"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresVeilleAnnules) ? $nbresVeilleAnnules : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== ACCORDS FACTURATION ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-check-circle" style="color: #06b6d4;"></i>
            Accords Facturation
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #06b6d4;">
                <div class="mi-dash-card-icon" style="background: #06b6d420; color: #06b6d4;"><i class="fa fa-check-circle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAccords) ? $nbresAccords : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-check-circle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAccordsEnCours) ? $nbresAccordsEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-check-circle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAccordsNull) ? $nbresAccordsNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-check-circle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAccordsTermine) ? $nbresAccordsTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-check-circle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAccordAnnule) ? $nbresAccordAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== AJUSTEMENTS CDE ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-sliders" style="color: #f59e0b;"></i>
            Ajustements Cde
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #f59e0b;">
                <div class="mi-dash-card-icon" style="background: #f59e0b20; color: #f59e0b;"><i class="fa fa-sliders"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAjustCdes) ? $nbresAjustCdes : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-sliders"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAjustCdesEnCours) ? $nbresAjustCdesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-sliders"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAjustCdesNull) ? $nbresAjustCdesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-sliders"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAjustCdesTermine) ? $nbresAjustCdesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-sliders"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAjustCdesAnnule) ? $nbresAjustCdesAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NEW PRODUITS ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-medkit" style="color: #14b8a6;"></i>
            New Produits
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #14b8a6;">
                <div class="mi-dash-card-icon" style="background: #14b8a620; color: #14b8a6;"><i class="fa fa-medkit"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNewPrdts) ? $nbresNewPrdts : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-medkit"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNewPrdtsEnCours) ? $nbresNewPrdtsEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-medkit"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNewPrdtsNull) ? $nbresNewPrdtsNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-medkit"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNewPrdtsTermine) ? $nbresNewPrdtsTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-medkit"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNewPrdtsAnnule) ? $nbresNewPrdtsAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== AUTRES INCIDENTS ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-exclamation-triangle" style="color: #f97316;"></i>
            Autres Incidents
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #f97316;">
                <div class="mi-dash-card-icon" style="background: #f9731620; color: #f97316;"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAutreIncidents) ? $nbresAutreIncidents : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAutreIncidentsEnCours) ? $nbresAutreIncidentsEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAutreIncidentsNull) ? $nbresAutreIncidentsNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAutreIncidentsTermine) ? $nbresAutreIncidentsTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-exclamation-triangle"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresAutreIncidentsAnnule) ? $nbresAutreIncidentsAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== INCIDENTS CARTES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-credit-card" style="color: #8b5cf6;"></i>
            Incidents Cartes
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-credit-card"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentCartes) ? $nbresIncidentCartes : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-credit-card"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentCartesEnCours) ? $nbresIncidentCartesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-credit-card"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentCartesNull) ? $nbresIncidentCartesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-credit-card"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentCartesTermine) ? $nbresIncidentCartesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-credit-card"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentCartesAnnule) ? $nbresIncidentCartesAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== INCIDENTS CONSOMMABLES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-wrench" style="color: #10b981;"></i>
            Incidents Consommables
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #10b981;">
                <div class="mi-dash-card-icon" style="background: #10b98120; color: #10b981;"><i class="fa fa-wrench"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentMoyens) ? $nbresIncidentMoyens : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-wrench"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentMoyensEnCours) ? $nbresIncidentMoyensEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-wrench"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentMoyensNull) ? $nbresIncidentMoyensNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-wrench"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentMoyensTermine) ? $nbresIncidentMoyensTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-wrench"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentMoyensAnnule) ? $nbresIncidentMoyensAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== INCIDENTS LOGISTIQUES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-truck" style="color: #06b6d4;"></i>
            Incidents Logistiques
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #06b6d4;">
                <div class="mi-dash-card-icon" style="background: #06b6d420; color: #06b6d4;"><i class="fa fa-truck"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentLogistiques) ? $nbresIncidentLogistiques : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-truck"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentLogistiquesEnCours) ? $nbresIncidentLogistiquesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-truck"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentLogistiquesNull) ? $nbresIncidentLogistiquesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-truck"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentLogistiquesTermine) ? $nbresIncidentLogistiquesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-truck"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresIncidentLogistiquesAnnule) ? $nbresIncidentLogistiquesAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NON CONFORMITES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-ban" style="color: #ef4444;"></i>
            Non Conformités
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-ban"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNonConformites) ? $nbresNonConformites : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-ban"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNonConformitesEnCours) ? $nbresNonConformitesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-ban"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNonConformitesNull) ? $nbresNonConformitesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-ban"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNonConformitesTermine) ? $nbresNonConformitesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-ban"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresNonConformitesAnnule) ? $nbresNonConformitesAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PRODUITS ROTATION LENTE ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-hourglass-half" style="color: #f59e0b;"></i>
            Produits Rotation Lente
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #f59e0b;">
                <div class="mi-dash-card-icon" style="background: #f59e0b20; color: #f59e0b;"><i class="fa fa-hourglass-half"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPrdtsRotationLentes) ? $nbresPrdtsRotationLentes : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-hourglass-half"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPrdtsRotationLentesEnCours) ? $nbresPrdtsRotationLentesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-hourglass-half"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPrdtsRotationLentesTermine) ? $nbresPrdtsRotationLentesTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FORTS STOCKS ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-database" style="color: #14b8a6;"></i>
            Forts Stocks
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #14b8a6;">
                <div class="mi-dash-card-icon" style="background: #14b8a620; color: #14b8a6;"><i class="fa fa-database"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRotations) ? $nbresRotations : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-database"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRotationsEnCours) ? $nbresRotationsEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-database"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRotationsNull) ? $nbresRotationsNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-database"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRotationsTermine) ? $nbresRotationsTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-database"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresRotationsAnnule) ? $nbresRotationsAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PRODUITS OBSOLETES ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-trash" style="color: #6b7280;"></i>
            Produits Obsolètes
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-trash"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresObseletes) ? $nbresObseletes : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-trash"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresObseletesEnCours) ? $nbresObseletesEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-trash"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresObseletesNull) ? $nbresObseletesNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-trash"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresObseletesTermines) ? $nbresObseletesTermines : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-trash"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresObseletesAnnules) ? $nbresObseletesAnnules : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PROMOTIONS ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-tag" style="color: #f97316;"></i>
            Promotions
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #f97316;">
                <div class="mi-dash-card-icon" style="background: #f9731620; color: #f97316;"><i class="fa fa-tag"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPromo) ? $nbresPromo : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-tag"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPromoEnCours) ? $nbresPromoEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #6b7280;">
                <div class="mi-dash-card-icon" style="background: #6b728020; color: #6b7280;"><i class="fa fa-tag"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPromoNull) ? $nbresPromoNull : 0 ?></div>
                    <div class="mi-dash-card-label">Null</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-tag"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPromoTermine) ? $nbresPromoTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #ef4444;">
                <div class="mi-dash-card-icon" style="background: #ef444420; color: #ef4444;"><i class="fa fa-tag"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresPromoAnnule) ? $nbresPromoAnnule : 0 ?></div>
                    <div class="mi-dash-card-label">Annulés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SUGGESTIONS ===== -->
    <div class="mi-dash-section">
        <div class="mi-dash-section-title">
            <i class="fa fa-lightbulb-o" style="color: #fbbf24;"></i>
            Suggestions
        </div>
        <div class="mi-dash-grid">
            <div class="mi-dash-card" style="border-top-color: #fbbf24;">
                <div class="mi-dash-card-icon" style="background: #fbbf2420; color: #fbbf24;"><i class="fa fa-lightbulb-o"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresSuggestions) ? $nbresSuggestions : 0 ?></div>
                    <div class="mi-dash-card-label">Total</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #3b82f6;">
                <div class="mi-dash-card-icon" style="background: #3b82f620; color: #3b82f6;"><i class="fa fa-lightbulb-o"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresSuggestionsEnCours) ? $nbresSuggestionsEnCours : 0 ?></div>
                    <div class="mi-dash-card-label">En cours</div>
                </div>
            </div>
            <div class="mi-dash-card" style="border-top-color: #8b5cf6;">
                <div class="mi-dash-card-icon" style="background: #8b5cf620; color: #8b5cf6;"><i class="fa fa-lightbulb-o"></i></div>
                <div class="mi-dash-card-content">
                    <div class="mi-dash-card-value"><?= isset($nbresSuggestionsTermine) ? $nbresSuggestionsTermine : 0 ?></div>
                    <div class="mi-dash-card-label">Terminés</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MODAL NOUVEAUTÉS APPLICATION -->
<div id="modal-NouvautesApplication" class="mi-modal" tabindex="-1">
    <div class="mi-modal-content" style="max-width: 900px;">
        <div class="mi-modal-header">
            <h3><i class="fa fa-bullhorn"></i> Nouveautés Application Remontes AG</h3>
            <button class="mi-modal-close" onclick="$('#modal-NouvautesApplication').removeClass('mi-show')">&times;</button>
        </div>
        <div class="mi-modal-body">
            <div class="mi-dash-section" style="margin-top: 0;">
                <div class="mi-dash-section-title" style="border-left-color: #f97316;">
                    <i class="fa fa-table" style="color: #f97316;"></i>
                    Nouveaux onglets disponibles
                </div>
                
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #0f172a, #1e293b); color: white;">
                            <th style="padding: 15px; text-align: left;">Onglet</th>
                            <th style="padding: 15px; text-align: left;">Fonction</th>
                            <th style="padding: 15px; text-align: left;">Intervenants</th>
                            <th style="padding: 15px; text-align: left;">Position</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 15px; font-weight: 600; color: #f97316;"><i class="fa fa-wrench" style="margin-right: 8px;"></i>1. Incidents Consommables</td>
                            <td style="padding: 15px;">Cet onglet a pour objectif d'assurer un meilleur suivi des problèmes liés aux consommables</td>
                            <td style="padding: 15px;"><span style="background: #e8f4fc; color: #3498db; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Agence / Moyens Generaux</span></td>
                            <td style="padding: 15px;"><span style="background: #f0f0f0; color: #2c3e50; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Menu Principal / Incidents Consommables</span></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                            <td style="padding: 15px; font-weight: 600; color: #f97316;"><i class="fa fa-credit-card" style="margin-right: 8px;"></i>2. Incidents Cartes Sorepco</td>
                            <td style="padding: 15px;">Cet onglet a pour objectif d'assurer un meilleur suivi des problèmes liés cartes SOREPCO</td>
                            <td style="padding: 15px;"><span style="background: #e8f4fc; color: #3498db; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Agence / Service Clientelle</span></td>
                            <td style="padding: 15px;"><span style="background: #f0f0f0; color: #2c3e50; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Menu Principal / Incidents Cartes Sorepco</span></td>
                        </tr>
                        <tr>
                            <td style="padding: 15px; font-weight: 600; color: #f97316;"><i class="fa fa-percent" style="margin-right: 8px;"></i>3. Taux de disponibilité des articles</td>
                            <td style="padding: 15px;">Cet onglet a pour objectif de vous donner le taux de disponibilité des articles sur tout le réseau</td>
                            <td style="padding: 15px;"><span style="background: #e8f4fc; color: #3498db; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Tous</span></td>
                            <td style="padding: 15px;"><span style="background: #f0f0f0; color: #2c3e50; padding: 5px 10px; border-radius: 20px; font-size: 12px;">Menu Principal / Etats stats agence / Taux disponibilité Articles</span></td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="margin-top: 20px; background: #f9731610; border-left: 4px solid #f97316; padding: 15px; border-radius: 8px;">
                    <i class="fa fa-info-circle" style="color: #f97316; margin-right: 10px;"></i>
                    <strong style="color: #f97316;">Note importante :</strong> Ces nouveaux onglets sont accessibles à tous les utilisateurs selon leurs droits d'accès.
                </div>
            </div>
        </div>
        <div class="mi-modal-footer">
            <button class="mi-btn mi-btn-secondary" onclick="$('#modal-NouvautesApplication').removeClass('mi-show')">Fermer</button>
        </div>
    </div>
</div>

<!-- MODAL CAMPAGNES -->
<div id="modal-ChargesCampagnes1" class="mi-modal" tabindex="-1">
    <div class="mi-modal-content" style="max-width: 700px;">
        <div class="mi-modal-header">
            <h3><i class="fa fa-shopping-cart"></i> Les campagnes et promotions en cours</h3>
            <button class="mi-modal-close" onclick="$('#modal-ChargesCampagnes1').removeClass('mi-show')">&times;</button>
        </div>
        <div class="mi-modal-body">
            <?php if (!empty($campagnes)): ?>
                <?php for($i = 0; $i < sizeof($campagnes); $i++): ?>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="background: #f97316; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-tag" style="color: white;"></i>
                            </div>
                            <div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 16px;">PROMO N° <?= $campagnes[$i]['idCampagne'] ?></div>
                                <div style="color: #f97316; font-size: 14px;"><?= $campagnes[$i]['principe'] ?></div>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 12px; margin-bottom: 8px; padding-left: 55px;">
                            <div style="font-weight: 600; color: #1e293b;">Date de fin</div>
                            <div style="color: #ef4444; font-weight: 500;"><?= date('d-m-Y', strtotime($campagnes[$i]['dateFin'])) ?></div>
                        </div>
                        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 12px; padding-left: 55px;">
                            <div style="font-weight: 600; color: #1e293b;">Agences concernées</div>
                            <div><?= $campagnes[$i]['agencesConcernes'] ?></div>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <i class="fa fa-shopping-cart" style="font-size: 48px; color: #94a3b8; margin-bottom: 15px;"></i>
                    <h4 style="color: #1e293b; margin-bottom: 10px;">Aucune campagne en cours</h4>
                    <p style="color: #64748b;">Aucune promotion ou campagne n'est active pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="mi-modal-footer">
            <button class="mi-btn mi-btn-secondary" onclick="$('#modal-ChargesCampagnes1').removeClass('mi-show')">Fermer</button>
        </div>
    </div>
</div>

<style>
/* Styles pour le dashboard */
.mi-dashboard {
    padding: 24px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.mi-dash-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 32px;
    padding-bottom: 16px;
    border-bottom: 2px solid #f1f5f9;
}

.mi-dash-header-left {
    flex: 1;
}

.mi-dash-title {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.mi-dash-title i {
    color: #3b82f6;
    font-size: 28px;
}

.mi-dash-subtitle {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.mi-filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-end;
}

.mi-filter-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.mi-filter-group label {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
}

.mi-date-input {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    background: white;
}

.mi-date-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.1);
}

.mi-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    text-decoration: none;
}

.mi-btn-primary {
    background: #3b82f6;
    color: white;
}

.mi-btn-primary:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

.mi-btn-success {
    background: #10b981;
    color: white;
}

.mi-btn-success:hover {
    background: #059669;
    transform: translateY(-1px);
}

.mi-btn-secondary {
    background: white;
    color: #475569;
    border: 1px solid #e2e8f0;
}

.mi-btn-secondary:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

.mi-dash-banner {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.mi-dash-banner:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
}

.mi-dash-banner-icon {
    background: #f97316;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.mi-dash-banner-icon i {
    font-size: 24px;
    color: white;
}

.mi-dash-banner-content {
    flex: 1;
}

.mi-dash-banner-content h3 {
    margin: 0 0 5px 0;
    font-size: 18px;
    font-weight: 600;
}

.mi-dash-banner-content p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.mi-dash-banner-arrow i {
    font-size: 20px;
    opacity: 0.8;
}

.mi-dash-section {
    margin-bottom: 40px;
}

.mi-dash-section-title {
    font-size: 18px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 16px;
    padding-left: 12px;
    border-left: 4px solid #3b82f6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.mi-dash-section-title i {
    font-size: 20px;
}

.mi-dash-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
}

.mi-dash-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.2s ease;
    border-top-width: 4px;
    border-top-style: solid;
}

.mi-dash-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
}

.mi-dash-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.mi-dash-card-content {
    flex: 1;
}

.mi-dash-card-value {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
}

.mi-dash-card-label {
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
}

/* Modals */
.mi-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 100000;
}

.mi-modal.mi-show {
    display: flex;
    animation: mi-fadeIn 0.2s ease;
}

@keyframes mi-fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.mi-modal-content {
    background: white;
    width: 90%;
    max-width: 900px;
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
    overflow: hidden;
}

.mi-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.mi-modal-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
}

.mi-modal-header h3 i {
    color: #f97316;
}

.mi-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #64748b;
    cursor: pointer;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.mi-modal-close:hover {
    background: #f1f5f9;
    color: #ef4444;
}

.mi-modal-body {
    padding: 24px;
    max-height: 70vh;
    overflow-y: auto;
}

.mi-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    background: #f8fafc;
}

/* Responsive */
@media (max-width: 1200px) {
    .mi-dash-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 992px) {
    .mi-dash-grid {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .mi-dash-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .mi-filter-form {
        justify-content: flex-start;
    }
}

@media (max-width: 768px) {
    .mi-dashboard {
        padding: 16px;
    }
    
    .mi-dash-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .mi-dash-card {
        padding: 12px;
    }
    
    .mi-dash-card-icon {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }
    
    .mi-dash-card-value {
        font-size: 20px;
    }
    
    .mi-filter-form {
        flex-wrap: wrap;
    }
    
    .mi-modal-content {
        width: 95%;
        margin: 20px;
    }
}

@media (max-width: 480px) {
    .mi-dash-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script type="text/javascript">
jQuery(function($) {
    // Fermer les modals en cliquant en dehors
    $('.mi-modal').on('click', function(e) {
        if ($(e.target).hasClass('mi-modal')) {
            $(this).removeClass('mi-show');
        }
    });
});
</script>