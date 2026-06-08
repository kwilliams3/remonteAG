<?php
/**
 * Created by PhpStorm.
 * User: Administrateur
 * Date: 22/06/2018
 * Time: 13:01
 */

use Core\Model\App;

// var_dump ($campagnes);
?>

<div class="page-header">
	<h1>
		Dashboard
	</h1>
</div><!-- /.page-header -->

<div class="row">
	<div class="col-xs-12">

		<div class="row">
		
			<div class="col-sm-6" style="padding-bottom: 10px;">
				<div class="col-md-3">
					<a href="<?= App::url('home.PrintRapport') ?>" target="_blank" role="button" class=" green btn btn-success btn-labeled fa fa-file-print" data-toggle="modal"> Imprimer </a>
				</div>
			</div>
			
			<div class="space-6"></div>

			<div class="col-sm-12 infobox-container">
				<div class="infobox infobox-green">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-bolt  fa-1x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"> <?= $nbresRuptures ?> </span>
						<div class="infobox-content">Ruptures Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-green">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-bolt  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"> <?= $nbresRupturesEnCours ?> </span>
						<div class="infobox-content">Ruptures En cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-green">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-bolt  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"> <?= $nbresRupturesNull ?> </span>
						<div class="infobox-content">Ruptures Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-green">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-bolt  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"> <?= $nbresRupturesTermine ?> </span>
						<div class="infobox-content">Ruptures Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-green">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-bolt  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"> <?= $nbresRupturesAnnule ?> </span>
						<div class="infobox-content">Ruptures Annules</div>
					</div>
				</div>

				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
		<!-- <div class="col-sm-12 infobox-container">
				<div class="infobox infobox-blue">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shoe-prints  fa-2x"></i>
					</div>
					
					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresProspections ?></span>
						<div class="infobox-content">Prospections Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-blue">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shoe-prints  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresProspectionsEnCours ?></span>
						<div class="infobox-content">Prospections En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-blue">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shoe-prints  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresProspectionsNull ?></span>
						<div class="infobox-content">Prospections Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-blue">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shoe-prints  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresProspectionsTermines ?></span>
						<div class="infobox-content">Prospections Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-blue">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shoe-prints  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresProspectionsAnnules ?></span>
						<div class="infobox-content">Prospections Annules</div>
					</div>
				</div> 

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>  -->
			
			<div class="col-sm-12 infobox-container">
				<div class="infobox infobox-pink">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-chart-bar fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresVeille ?></span>
						<div class="infobox-content">Veille Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-pink">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-chart-bar fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresVeilleEnCours ?></span>
						<div class="infobox-content">Veille En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-pink">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-chart-bar fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresVeilleNull ?></span>
						<div class="infobox-content">Veille Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-pink">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-chart-bar fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresVeilleTermines ?></span>
						<div class="infobox-content">Veille Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-pink">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-chart-bar fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresVeilleAnnules ?></span>
						<div class="infobox-content">Veille Annules</div>
					</div>
				</div>
				
				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			
			<!-- <div class="col-sm-12 infobox-container">

				<div class="infobox infobox-purple">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-hand-point-left fa-2x"></i>
					</div>
					
					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresRetours ?></span>
						<div class="infobox-content">Retours Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-purple">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-hand-point-left fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresRetoursEnCours ?></span>
						<div class="infobox-content">Retours En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-purple">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-hand-point-left fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresRetoursNull ?></span>
						<div class="infobox-content">Retours Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-purple">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-hand-point-left fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresRetoursTermines ?></span>
						<div class="infobox-content">Retours Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-purple">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-hand-point-left fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresRetoursAnnules ?></span>
						<div class="infobox-content">Retours Annules</div>
					</div>
				</div>
				
				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>  -->
			
			<!--   <div class="col-sm-12 infobox-container">
				<div class="infobox infobox-orange">
					<div class="infobox-icon">
						<i class="ace-icon fas fa-dolly fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresCommercialisations ?></span>
						<div class="infobox-content"> Commercialisation Total </div>
					</div>
				</div>
				
				<div class="infobox infobox-orange">
					<div class="infobox-icon">
						<i class="ace-icon fas fa-dolly fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresCommercialisationsEnCours ?></span>
						<div class="infobox-content"> Commercialisation En Cours </div>
					</div>
				</div>
				
				<div class="infobox infobox-orange">
					<div class="infobox-icon">
						<i class="ace-icon fas fa-dolly fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresCommercialisationsNull ?></span>
						<div class="infobox-content"> Commercialisation Null </div>
					</div>
				</div>
				
				<div class="infobox infobox-orange">
					<div class="infobox-icon">
						<i class="ace-icon fas fa-dolly fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresCommercialisationsTermine ?></span>
						<div class="infobox-content"> Commercialisation Termines </div>
					</div>
				</div>
				
				<div class="infobox infobox-orange">
					<div class="infobox-icon">
						<i class="ace-icon fas fa-dolly fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresCommercialisationsAnnule ?></span>
						<div class="infobox-content"> Commercialisation Annules </div>
					</div>
				</div>

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div> -->
			
		    <div class="col-sm-12 infobox-container">

				<div class="infobox infobox-brown">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shopping-cart  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPromo ?></span>
						<div class="infobox-content">Promotions Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-brown">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shopping-cart  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPromoEnCours ?></span>
						<div class="infobox-content">Promotions En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-brown">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shopping-cart  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPromoNull ?></span>
						<div class="infobox-content">Promotions Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-brown">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shopping-cart  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPromoTermine ?></span>
						<div class="infobox-content">Promotions Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-brown">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-shopping-cart  fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPromoAnnule ?></span>
						<div class="infobox-content">Promotions Annules</div>
					</div>
				</div>

				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<!-- <div class="col-sm-12 infobox-container">

				<div class="infobox infobox-black">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-luggage-cart fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPrdtsDiff ?></span>
						<div class="infobox-content"> Prdts Diff Total </div>
					</div>
				</div>
				
				<div class="infobox infobox-black">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-luggage-cart fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPrdtsDiffEnCours ?></span>
						<div class="infobox-content"> Prdts Diff En Cours </div>
					</div>
				</div>
				
				<div class="infobox infobox-black">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-luggage-cart fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPrdtsDiffNull ?></span>
						<div class="infobox-content"> Prdts Diff Null </div>
					</div>
				</div>
				
				<div class="infobox infobox-black">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-luggage-cart fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPrdtsDiffTermine ?></span>
						<div class="infobox-content"> Prdts Diff Termines </div>
					</div>
				</div>
				
				<div class="infobox infobox-black">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-luggage-cart fa-2x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresPrdtsDiffAnnule ?></span>
						<div class="infobox-content"> Prdts Diff Annules </div>
					</div>
				</div>

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div> -->
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresBonNon ?></span>
						<div class="infobox-content">Bon Non Traite Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresBonNonEnCours ?></span>
						<div class="infobox-content">Bon Non Traite En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresBonNonNull ?></span>
						<div class="infobox-content">Bon Non Traite Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresBonNonTermine ?></span>
						<div class="infobox-content">Bon Non Traite Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresBonNonAnnule ?></span>
						<div class="infobox-content">Bon Non Traite Annules</div>
					</div>
				</div>
				
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
						
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAjustCde ?></span>
						<div class="infobox-content">Reajustement Cde Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAjustCdeEnCours ?></span>
						<div class="infobox-content">Reajustement Cde En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAjustCdeNull ?></span>
						<div class="infobox-content">Reajustement Cde Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAjustCdeTermines ?></span>
						<div class="infobox-content">Reajustement Cde Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAjustCdeAnnules ?></span>
						<div class="infobox-content">Bon Non Traite Annules</div>
					</div>
				</div>
				
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresObseletes ?></span>
						<div class="infobox-content">Prdts Obseletes Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresObseletesEnCours ?></span>
						<div class="infobox-content">Prdts Obseletes En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresObseletesNull ?></span>
						<div class="infobox-content">Prdts Obseletes Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresObseletesTermines ?></span>
						<div class="infobox-content">Prdts Obseletes Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresObseletesAnnules ?></span>
						<div class="infobox-content">Prdts Obseletes Annules</div>
					</div>
				</div>
				
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresClientChantier ?></span>
						<div class="infobox-content">Clients Chantier Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresClientChantierEnCours ?></span>
						<div class="infobox-content">Clients Chantier En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresClientChantierNull ?></span>
						<div class="infobox-content">Clients Chantier Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresClientChantierTermines ?></span>
						<div class="infobox-content">Clients Chantier Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresClientChantierAnnules ?></span>
						<div class="infobox-content">Clients Chantier Annules</div>
					</div>
				</div>
				
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
						
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewPrdt ?></span>
						<div class="infobox-content">New Prdts Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewPrdtEnCours ?></span>
						<div class="infobox-content">New Prdts En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewPrdtNull ?></span>
						<div class="infobox-content">New Prdts Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewPrdtTermines ?></span>
						<div class="infobox-content">New Prdts Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewPrdtAnnules ?></span>
						<div class="infobox-content">New Prdts Annules</div>
					</div>
				</div>
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewClient ?></span>
						<div class="infobox-content">New Client Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewClientEnCours ?></span>
						<div class="infobox-content">New Client En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewClientNull ?></span>
						<div class="infobox-content">New Client Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewClientTermines ?></span>
						<div class="infobox-content">New Client Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresNewClientAnnules ?></span>
						<div class="infobox-content">New Clients Annules</div>
					</div>
				</div>
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresOT ?></span>
						<div class="infobox-content">Suivi OT Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresOTEnCours ?></span>
						<div class="infobox-content">Suivi OT En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresOTNull ?></span>
						<div class="infobox-content">Suivi OT Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresOTTermines ?></span>
						<div class="infobox-content">Suivi OT Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresOTAnnules ?></span>
						<div class="infobox-content">Suivi OT Annules</div>
					</div>
				</div>
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<div class="col-sm-12 infobox-container">
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAccord ?></span>
						<div class="infobox-content">Accord Facturation Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAccordEnCours ?></span>
						<div class="infobox-content">Accord Facturation En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAccordNull ?></span>
						<div class="infobox-content">Accord Facturation Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAccordTermines ?></span>
						<div class="infobox-content">Accord Facturation Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-grey">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-times-circle fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAccordAnnules ?></span>
						<div class="infobox-content">Accord Facturation Annules</div>
					</div>
				</div>
				

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>
			
			<!-- <div class="col-sm-12 infobox-container">
				<div class="infobox infobox-red">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-grip-horizontal fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAutres ?></span>
						<div class="infobox-content">Autres Total</div>
					</div>
				</div>
				
				<div class="infobox infobox-red">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-grip-horizontal fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAutresEnCours ?></span>
						<div class="infobox-content">Autres En Cours</div>
					</div>
				</div>
				
				<div class="infobox infobox-red">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-grip-horizontal fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAutresNull ?></span>
						<div class="infobox-content">Autres Null</div>
					</div>
				</div>
				
				<div class="infobox infobox-red">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-grip-horizontal fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAutresTermine ?></span>
						<div class="infobox-content">Autres Termines</div>
					</div>
				</div>
				
				<div class="infobox infobox-red">
					<div class="infobox-icon">
						<i class="ace-icon fa fa-grip-horizontal fa-3x"></i>
					</div>

					<div class="infobox-data">
						<span class="infobox-data-number"><?= $nbresAutresAnnule ?></span>
						<div class="infobox-content">Autres Annules</div>
					</div>
				</div>

				<div class="space-12"></div>
				<div class="space-6"></div>
			
			</div>  -->
			

		</div>
	</div>
</div>

<div id="modal-NouvautesApplication" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Nouvautes Application Remontes AG
                </div>
            </div>

            <div class="modal-body">
			
				<div class="row">
					<div class="col-sm-12 widget-container-col" id="widget-container-col-2">
						<div class="widget-box widget-color-blue" id="widget-box-2">
							<div class="widget-header">
								<h5 class="widget-title bigger lighter">
									<i class="ace-icon fa fa-table"></i>
									Nouveaux onglets
								</h5>
							</div>

							<div class="widget-body">
								<div class="widget-main no-padding">
									<table class="table table-striped table-bordered table-hover">
										<thead class="thin-border-bottom">
											<tr>
												<th>
													<i class="ace-icon fa fa-user"></i>
													Onglet
												</th>

												<th>
													Fonction
												</th>
												<th>
													Intervenants
												</th>
												<th>
													Position
												</th>
											</tr>
										</thead>

										<tbody>
											<tr>
												<td style="font-size: 17px; color:primary;" class=""> <strong> 1. Incidents Consommables </strong> </td>

												<td style="font-size: 16px;" >
													 Cet onglet a pour objectif d’assurer un meilleur suivi des problèmes liés aux consommables que vous rencontrez en agence.   
												</td>
												
												<td> Agence / Moyens Generaux </td> 
												
												<td> Menu Principal / Incidents Consommables </td>
											</tr>
											
											<tr>	
												<td style="font-size: 17px; color:primary;" class=""> <strong> 2. Incidents Cartes Sorepco </strong></td>

												<td style="font-size: 16px;">
													Cet onglet a pour objectif d’assurer un meilleur suivi des problèmes liés cartes SOREPCO que vous rencontrez en agence.
												</td>
												
												<td> Agence / Service Clientelle </td>
												
												<td> Menu Principal / Incidents Cartes Sorepco </td>
											</tr>
											
											<tr>	
												<td style="font-size: 17px; color:primary;" class=""> <strong> 2. Taux de disponibite des articles </strong></td>

												<td style="font-size: 16px;">
													Cet onglet a pour objectif de vous donner le taux de disponibilite des articles sur tout le reseau.
												</td>
												
												<td> Tous </td>
												
												<td> Menu Principal / Etats stats agence / Taux disponibilite Articles </td>
												
											</tr>
											
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div><!-- /.span -->
				</div><!-- /.row -->
                
            </div>

            <div class="modal-footer no-margin-top">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Close
                </button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<div id="modal-ChargesCampagnes1" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Les campagnes et promotions en cours 
                </div>
            </div>

            <div class="modal-body">

                <div id="charger" class="row chargerDetails" style="display:block;">
				
					 
							<?php
							if (!empty($campagnes)){
								for($i = 0; $i < sizeof($campagnes);$i++){
									
									
									?>
							<p class="text-center mar-no">		
								<div class="profile-user-info profile-user-info-striped">
									<div class="profile-info-row">
										<div class="profile-info-name"> PROMO N° <?= $campagnes[$i]['idCampagne'] ?> </div>

										<div class="profile-info-value">
											<span class="editable" id="city"> <?= $campagnes[$i]['principe'] ?> </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> DATE DE FIN  </div>

										<div class="profile-info-value">
											<span class="editable" id="username"> <?= date('d-m-Y',date_timestamp_get($campagnes[$i]['dateFin'])) ?> </span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name">AGENCES CONCERNEES </div>

										<div class="profile-info-value">
											<span class="editable" id="username"> <?= $campagnes[$i]['agencesConcernes'] ?> </span>
										</div>
									</div>
								</div>	
							</p>	

							<hr>
							<?php
								}
							}
								?>	

                </div>
                <div id="loader" class="panel loaderDetails mar-no" style="display:none;">
                    <div class="panel-body">
					fdsfdssfd
                       
                    </div>
                </div>
            </div>

            <div class="modal-footer no-margin-top">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Close
                </button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>


<script type="text/javascript">
jQuery(function($) {
	
	alert('Test');
});
</script>