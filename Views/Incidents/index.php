<?php
use Core\Model\App;
use Core\Model\Session;


?>
<div class="center">
	<h2>
		Fiche de collecte d'incident
	</h2>
</div><!-- /.row -->

<div class="row" >
	<div class="row">
		<form action="<?= App::url('ajax.incidents.addIncidents') ?>" method="POST" id="form-AddIncidents">
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Probleme de rupture</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtRup1" name="codeArtRup1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtRup1" name="designationArtRup1" placeholder="Entrer la designation de l'article" />
										
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtRup2" name="codeArtRup2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtRup2" name="designationArtRup2" placeholder="Entrer la designation de l'article" />
										
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtRup3" name="codeArtRup3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtRup3" name="designationArtRup3" placeholder="Entrer la designation de l'article" />
										
									</div>
								</div>
							</div>
							<hr />
							</div>
						</div>
					</div>
				</div>
			
			<div class="col-sm-12 " style="padding-top:20px;"> 
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Difficultes de prospection</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbProspection1" name="pbProspection1"  placeholder="Description du probleme"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionProspection1" name="actionsProspection1"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceProsp1" name="serviceProsp1" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSProsp1" name="numDSProsp1" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiProsp1" name="delaiProsp1" placeholder="Entrer le delai" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbProspection2" name="pbProspection2"  placeholder="Description du probleme"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionProspection2" name="actionsProspection2"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceProsp2" name="serviceProsp2" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSProsp2" name="numDSProsp2" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiProsp2" name="delaiProsp2" placeholder="Entrer le delai" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbProspection3" name="pbProspection3"  placeholder="Description du probleme3"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionProspection3" name="actionsProspection3"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceProsp3" name="serviceProsp3" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSProsp3" name="numDSProsp3" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiProsp3" name="delaiProsp3" placeholder="Entrer le delai" />
									</div>
								</div>
							</div>
								
							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Difficultes de Commercialisation</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtComm1" name="codeArtComm1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtComm1" name="designationArtComm1" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteComm1" name="qtiteComm1" placeholder="Entrer la quantite" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatComm1" name="constatComm1" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationComm1" name="recommendationComm1" placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtComm2" name="codeArtComm2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtComm2" name="designationArtComm2" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteComm2" name="qtiteComm2" placeholder="Entrer la quantite" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatComm2" name="constatComm2" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationComm2" name="recommendationComm2" placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtComm3" name="codeArtComm3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtComm3" name="designationArtComm3" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteComm3" name="qtiteComm3" placeholder="Entrer la quantite" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatComm3" name="constatComm3" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationComm3" name="recommendationComm3" placeholder="Description"></textarea>
									</div>
								</div>
							</div>

							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Promotions/Chantiers</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Rubrique</label>
										
										<input type="Text" class="form-control" id="Rubrique1" name="qtiteRubrique1" placeholder="Entrer la rubrique" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatRubrique1" name="constatRubrique1" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationRubrique1" name="recommendationRubrique1" placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Rubrique</label>
										
										<input type="Text" class="form-control" id="Rubrique2" name="Rubrique2" placeholder="Entrer la rubrique" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatRubrique2" name="constatRubrique2" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationRubrique2" name="recommendationRubrique2" placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Rubrique</label>
										
										<input type="Text" class="form-control" id="Rubrique3" name="Rubrique3" placeholder="Entrer la rubrique" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatRubrique3" name="constatRubrique3" placeholder="Description"></textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationRubrique3" name="recommendationRubrique3" placeholder="Description"></textarea>
									</div>
								</div>
							</div>

							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Tableau de veille</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtVeil1" name="codeArtVeil1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtVeil1" name="designationArtVeil1" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Categorie Client</label>
										
										<select type="text" class="form-control" id="CategorieVeil1" name="CategorieVeil1">
											<option selected="selected" value="">Choisir la categorie du client</option>
											<option value=" B2C"> B2C</option>
											<option value=" B2R"> B2R</option>
										</select>
										
										<label for="form-field-8">Prix SOREPCO</label>
										
										<input type="Text" class="form-control" id="prixVeil1" name="prixVeil1" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 1</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil11" name="prixConCurrentVeil11" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 2</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil21" name="prixConCurrentVeil21" placeholder="Entrer le prix" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtVeil2" name="codeArtVeil2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtVeil2" name="designationArtVeil2" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Categorie Client</label>
										
										<select type="text" class="form-control" id="CategorieVeil2" name="CategorieVeil2">
											<option selected="selected" value="">Choisir la categorie du client</option>
											<option value=" B2C"> B2C</option>
											<option value=" B2R"> B2R</option>
										</select>
										
										<label for="form-field-8">Prix SOREPCO</label>
										
										<input type="Text" class="form-control" id="prixVeil2" name="prixVeil2" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 1</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil12" name="prixConCurrentVeil12" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 2</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil22" name="prixConCurrentVeil22" placeholder="Entrer le prix" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtVeil3" name="codeArtVeil3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtVeil3" name="designationArtVeil3" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Categorie Client</label>
										
										<select type="text" class="form-control" id="CategorieVeil3" name="CategorieVeil3">
											<option selected="selected" value="">Choisir la categorie du client</option>
											<option value=" B2C"> B2C</option>
											<option value=" B2R"> B2R</option>
										</select>
										
										<label for="form-field-8">Prix SOREPCO</label>
										
										<input type="Text" class="form-control" id="prixVeil3" name="prixVeil3" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 1</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil13" name="prixConCurrentVeil13" placeholder="Entrer le prix" />
										
										<label for="form-field-8">Prix Concurrent 2</label>
										
										<input type="Text" class="form-control" id="prixConCurrentVeil23" name="prixConCurrentVeil23" placeholder="Entrer le prix" />
									</div>
								</div>
							</div>

							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Produits en difficultes</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtPrdtsDiff1" name="codeArtPrdtsDiff1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtPrdtsDiff1" name="designationArtPrdtsDiff1" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Stock</label>
										
										<input type="Text" class="form-control" id="stockPrdtsDiff1" name="stockPrdtsDiff1" placeholder="Entrer le stock" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtPrdtsDiff2" name="codeArtPrdtsDiff2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtPrdtsDiff2" name="designationArtPrdtsDiff2" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Stock</label>
										
										<input type="Text" class="form-control" id="stockPrdtsDiff2" name="stockPrdtsDiff2" placeholder="Entrer le stock" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArtPrdtsDiff3" name="codeArtPrdtsDiff3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtPrdtsDiff3" name="designationArtPrdtsDiff3" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Stock</label>
										
										<input type="Text" class="form-control" id="stockPrdtsDiff3" name="stockPrdtsDiff3" placeholder="Entrer le stock" />
									</div>
								</div>
							</div>

							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Retours Fournisseurs</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8"> Famille </label>
										
										<input type="Text" class="form-control" id="familleRetour1" name="familleRetour1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8"> Code Article </label>
										
										<input type="Text" class="form-control" id="codeArtfamilleRetour1" name="codeArtRetour1" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationRetour1" name="designationRetour1" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteRetour1" name="qtiteRetour1" placeholder="Entrer le stock" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8"> Famille </label>
										
										<input type="Text" class="form-control" id="familleRetour2" name="familleRetour2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8"> Code Article </label>
										
										<input type="Text" class="form-control" id="codeArtfamilleRetour2" name="codeArtRetour2" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationRetour2" name="designationRetour2" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteRetour2" name="qtiteRetour2" placeholder="Entrer le stock" />
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8"> Famille </label>
										
										<input type="Text" class="form-control" id="familleRetour3" name="familleRetour3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8"> Code Article </label>
										
										<input type="Text" class="form-control" id="codeArtfamilleRetour3" name="codeArtRetour3" placeholder="Entrer le code de l'article" />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationRetour3" name="designationRetour3" placeholder="Entrer la designation de l'article" />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteRetour3" name="qtiteRetour3" placeholder="Entrer le stock" />
									</div>
								</div>
							</div>

							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="col-sm-12" style="padding-top:20px;">
				<div class="widget-box">
					<div class="widget-header">
						<h4 class="widget-title">Autres Incidents</h4>

						<div class="widget-toolbar">
							
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main">
							<div>
								<div class="row">
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbAutreInc1" name="pbAutreInc1"  placeholder="Description du probleme"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionAutreInc1" name="actionsAutreInc1"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceAutreInc1" name="serviceAutreInc1" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSAutreInc1" name="numDSAutreInc1" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiAutreInc1" name="delaiAutreInc1" placeholder="Entrer le delai" />
										
										<label for="form-field-8">Observation</label>

										<textarea class="form-control" id="observationAutreInc1" name="observationAutreInc1"  placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbAutreInc2" name="pbAutreInc2"  placeholder="Description du probleme"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionAutreInc2" name="actionsAutreInc2"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceAutreInc2" name="serviceAutreInc2" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSAutreInc2" name="numDSAutreInc2" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiAutreInc2" name="delaiAutreInc2" placeholder="Entrer le delai" />
										
										<label for="form-field-8">Observation</label>

										<textarea class="form-control" id="observationAutreInc2" name="observationAutreInc2"  placeholder="Description"></textarea>
									</div>
									
									<div class="col-sm-4">
										<label for="form-field-8">Probleme</label>

										<textarea class="form-control" id="pbAutreInc3" name="pbAutreInc3"  placeholder="Description du probleme"></textarea>
										
										<label for="form-field-8">Actions</label>

										<textarea class="form-control" id="actionAutreInc3" name="actionsAutreInc3"  placeholder="Description de l'action"></textarea>
										
										<label for="form-field-8">Service</label>
										
										<input type="Text" class="form-control" id="serviceAutreInc3" name="serviceAutreInc3" placeholder="Entrer le service" />
										
										<label for="form-field-8">Num DS</label>
										
										<input type="Text" class="form-control" id="numDSAutreInc3" name="numDSAutreInc3" placeholder="Entrer le numero de la DS" />
										
										<label for="form-field-8">Delai</label>
										
										<input type="date" class="form-control" id="delaiAutreInc3" name="delaiAutreInc3" placeholder="Entrer le delai" />
										
										<label for="form-field-8">Observation</label>

										<textarea class="form-control" id="observationAutreInc3" name="observationAutreInc3"  placeholder="Description"></textarea>
									</div>
								</div>
							</div>
							<hr />
						</div>
					</div>
				</div>
			</div><!-- /.span -->
			
			<div class="registerCarte" style="padding-right:50px; padding-top:150px;">
				<button type="submit" class="col-sm-3 pull-right btn btn-sm btn-primary" >
					<i class="ace-icon fa fa-arrow-right icon-on-right"></i>
					Creation
				</button>
			</div>
					
			<div class="hidden loaderRegisterCart">
				<center>
					<h2 class="header smaller lighter grey">
						<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
					</h2>
				</center>
			</div>
		</form>
	</div><!-- /.col -->	
</div><!-- /.col -->





