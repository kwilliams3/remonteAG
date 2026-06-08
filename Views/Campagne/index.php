<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
		//$user = $user1[0];
		//var_dump ($user);
}else{
    App::redirect(App::url('home.index'));
}

?>
<center>
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 50px; ">
        <!-- <i class="ace-icon fa fa-refresh green"></i>
        Charger l'ensemble des nouveaux produits proposes enregistres dans l'application -->
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('campagne.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Administrateur,Commercial';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterCampagne green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
					</div>
				</div>
				
			</div>
				
			<?php
				}
				?>

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des campagnes
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Code de l'article
							</th>
							<th> principe </th>
							<th>categorie\Portee</th>
							<th>But Promo</th>
							<th>Appreciation</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
							if (!empty($campagnes)){
								for($i = 0; $i < sizeof($campagnes);$i++){
									
										$codeDetail = explode(',',$campagnes[$i]['code_designation_famille']);
										?>
										
									<td> <?= date('d-m-Y',date_timestamp_get($campagnes[$i]['dateEntree']))?> </td>
										<td class="center">
											<?php for($y = 0; $y < sizeof($codeDetail);$y++){
												
													$detail = explode('_',$codeDetail[$y]);
													
												 ?>
												
												<?= $detail[0].' / '.$detail[1] ?></br>
												
											<?php 
												}
											 ?>	 
										</td>
										<td> <?= $campagnes[$i]['principe'] ?> </td>
										<td> <?= $campagnes[$i]['categorie'].' / '.$campagnes[$i]['portee'] ?>  </td>
										<td> <?= substr($campagnes[$i]['but'], 0, 35) ?> ... </td>
										<td> <?= $campagnes[$i]['appreciation'] ?>  </td>
										
										

										<td>
										
											<a class="primary detailsCampagne" href="#" data-url="<?= App::url('ajax.campagne.detailsCampagne') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
												</a>&nbsp;
												
											<?php
											$privileges = 'Administrateur,Commercial';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
											
											?>
												<a class="green miseJourCampagneCcial" href="#" data-url="<?= App::url('ajax.campagne.miseJourCampagneCcial') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Faire la mise de jour des informations de cette ligne">
													<i class="ace-icon fa fa-edit bigger-150"></i>
												</a>&nbsp;
									
										<?php
												}
												$privileges = 'Administrateur,Commercial';
												if(in_array($user['privilege'] ,explode(',',$privileges))) {
												?>
												<a class="green miseJourPV" href="#" data-url="<?= App::url('ajax.campagne.miseJourPV') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Faire la mise de jour des informations de cette ligne">
															<i class="ace-icon fa fa-upload bigger-150"></i>
														</a>&nbsp;
									
										<?php
										}
										$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										?>
											<a class="green obsCampagneAgence" href="#" data-url="<?= App::url('ajax.campagne.obsCampagneAgence') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Apporter des observations sur cette ligne cote Agence">
												<i class="ace-icon fa fa-mail-reply bigger-150"></i>
											</a>&nbsp;
											
											
											<?php
										}
										$privileges = 'Administrateur,Commercial';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										?>
											<a class="green allReponses" href="#" data-url="<?= App::url('ajax.campagne.allReponses') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Apporter des observations sur cette ligne cote Agence">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											
											<?php
										}
									$privileges = 'Commercial,Administrateur,ChefLigne';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(strcmp($campagnes[$i]['statut'],'En cours  ') == 0 || $campagnes[$i]['statut'] == NULL){
										?>
											<a class="purple statutCampagne" href="#" data-id="<?= $campagnes[$i]['idCampagne'];?>" data-url="<?= App::url('ajax.campagne.statutCampagne1') ?>" title="Changer le statut cette ligne">
												<i class="ace-icon fa fa-exchange-alt bigger-150"></i>
											</a>&nbsp;
											
									<?php
											}
										}
										?>
										
										</td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	
	
<div id="modal-DetailsCampagne" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details de la campagne
                </div>
            </div>

            <div class="modal-body">

                <div id="charger" class="row chargerDetails" style="display:block;">

                </div>
                <div id="loader" class="panel loaderDetails mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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

<div id="modal-allReponsesCampagne" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details les reponse des agences
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerAllReponse" class="row chargerDetails" style="display:block;">

                </div>
                <div id="loaderAllReponse" class="panel loaderDetails mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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


<!-- /.modal suppression ce la maintenance -->
<div id="modal-MiseJourCampagne" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter des observations
                </div>
            </div>

            <div class="modal-body">
                
				<div id="chargerObs" class="row chargerDetailsObs" style="display:block;">

                </div>
                <div id="loaderObs" class="panel loaderDetailsObs mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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
	
	<!-- /.modal suppression ce la maintenance -->
<div id="modal-detailsCampReponse" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Details des reponses de la campagne
                </div>
            </div>

            <div class="modal-body">
                
				<div id="chargerObsCampReponse" class="row chargerDetailsObsCampReponse" style="display:block;">

                </div>
                <div id="loaderObsCampReponse" class="panel loaderDetailsObsCampReponse mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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

<div id="modal-AjouterCampagne" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header no-padding">
					<div class="table-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true" >
							<span class="white">&times;</span>
						</button>
						Ajouter une nouvelle campagne
					</div>

					<div class="modal-body">
						
						<form action="<?= App::url('ajax.campagne.ajouterCampagne') ?>" id="form-ajouterCampagne" >
							
							<div class="row">
								
								<div class="col-sm-12">
									<select multiple="" class="chosen-select form-control codeArtCamp" id="form-field-select-4" data-placeholder="Seletion des articles ..." required > 
									
										<?php
											if (!empty($articles1)){
												for($i = 0; $i < sizeof($articles1);$i++){
												
													?>
													<option value="<?= $articles1[$i]['CODE_SAGE'].'_'.$articles1[$i]['DESIGNATION']?>"> <?= $articles1[$i]['CODE_SAGE'].'('.$articles1[$i]['DESIGNATION'].')' ?> </option>
													
											<?php } } ?>
											
											<?php
											if (!empty($familles)){
												for($i = 0; $i < sizeof($familles);$i++){
												
													?>
													<option value="<?= $familles[$i]['FAMILLE'].'_'.$familles[$i]['FAMILLE']?>"> <?= $familles[$i]['FAMILLE'] ?> </option>
													
											<?php } } ?>
									
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Categorie</label>
									
									<select type="text" class="form-control" id="categorie" name="categorie">
										<option selected="selected" value="">Choisir la categorie</option>
										<option value="Prix Barre"> Prix Barre </option>
										<option value="Packs"> Packs </option>
										<option value="Offre Cadeaux"> Offre Cadeaux </option>
									</select>
									
									<label for="form-field-8">Portee</label>
									
									<select type="text" class="form-control" id="portee" name="portee">
										<option selected="selected" value="">Choisir la portee</option>
										<option value="B2R/B2C"> B2R/B2C </option>
										<option value="B2R"> B2R </option>
										<option value="B2C"> B2C </option>
										<option value="Autres"> Autres </option>
									</select>
									
									<label for="form-field-8">Date de Debut</label>
									
									<input type="date" class="form-control" id="dateDebut" name="dateDebut" placeholder="Entrer la date de debut"  />
									
									<label for="form-field-8">Date de Fin</label>
									
									<input type="date" class="form-control" id="dateFin" name="dateFin" placeholder="Entrer la date de fin"  />
									
									<label for="form-field-8">Type</label>
										
									<select type="text" class="form-control" id="typeCamp" name="typeCamp">
										<option selected="selected" value="">Choisir le type</option>
										<option value="PROMOTION"> PROMOTION </option>
										<option value="CAMPAGNE"> CAMPAGNE </option>
									</select>
								</div>
								
								<div class="col-sm-12">
									
									<label for="form-field-8">Actions</label>
									
									<textarea class="form-control" id="principe" name="principe" placeholder="Description"></textarea>
								
									<label for="form-field-8">Objectif</label>
									
									<input type="Text" class="form-control" id="objectif" name="objectif" placeholder="Entrer l'objectif"  />
									
									<label for="form-field-8">But</label>
									
									<textarea class="form-control" id="butCampagne" name="butCampagne" placeholder="Description"></textarea>
									
								</div>
								
								<div class="col-sm-12">
										
									<label for="form-field-8">Sites Concernes</label>
									
								</div>
								<div class="col-md-12">	
									<select multiple="" class="chosen-select form-control sitesConcernes" id="form-field-select-4" name="sitesConcernes">
										<?php
											if (!empty($agences)){
												for($i = 0; $i < sizeof($agences);$i++){
												
													?>
													<option value="<?= $agences[$i]['id']?>"><?= $agences[$i]['designation']?></option>
														
										<?php } } ?>
									</select>
								</div>
								
								<div class="col-sm-12">
									
									<label for="form-field-8">Accessoires</label>
									
								</div>
								
								<div class="col-md-12">	
									<select multiple="" class="chosen-select form-control gagetsCamp" id="form-field-select-4" name="gagetsCamp">
											<option value="Spots">Spots</option>
											<option value="Videos">Videos</option>
											<option value="SMS">SMS</option>
											<option value="Radio">Radio</option>
														
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Note Importante</label>
									
									<textarea class="form-control" id="noteImportance" name="noteImportance" placeholder="Note Importante"></textarea>
								</div>
							</div>
							<div class="connectRegisterCamp row mar-top" style=" margin-top: 20px ">
								<div class="col-md-4">

								</div>
								<div class="col-md-4">

								</div>
								<div class="col-md-4 right" >
									<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
								</div>
							</div>
							
							<div class="hidden loaderRegisterCamp">
								<center>
									<h2 class="header smaller lighter grey">
										<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
									</h2>
								</center>
							</div>
						</form>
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
	</div>

	
<!-- /.modal suppression du bon de commande-->
<div id="modalStatutCampagne" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Conclusion de la campagne
                </div>
            </div>

            <div class="modal-body">
				<div id="chargerObsCamp" class="row chargerDetailsObsCamp" style="display:block;">

                </div>
                <div id="loaderObsCamp" class="panel loaderDetailsObsCamp mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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

	
<!-- /.modal suppression du bon de commande-->
<div id="modalMiseJourPV" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Mise a jour du PV de validation
                </div>
            </div>

            <div class="modal-body">
				<div id="chargerPVCamp" class="row chargerDetailsPVCamp" style="display:block;">

                </div>
                <div id="loaderPVCamp" class="panel loaderDetailsPVCamp mar-no" style="display:none;">
                    <div class="panel-body">
                        <p class="text-center mar-no">Chargement en cours...</p>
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

<!-- /.modal suppression ce la maintenance -->
<div id="modal-MiseJourRuptureStock" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter des observations
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.ruptures.miseJourRuptureStock') ?>" id="form-miseJourRuptureStock">
                    <input type="hidden" class="idRupture" />
				
						<div class="text-capitalize row " >
							<label for="form-field-8">Observation</label>

						    <textarea class="form-control obsRuptureStock" id="obsRuptureStock" name="obsRuptureStock"  placeholder="Description"></textarea>
						</div>
						
                    <div class="row mar-top" style=" margin-top: 20px ">
                        <div class="col-md-4">

                        </div>
						<div class="col-md-4">

                        </div>
                        <div class="col-md-4 right" >
                            <button type="submit" class="btn btn-primary btn-block btn-labeled ">Valider</button>
                        </div>
                    </div>
					
                </form>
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
	
<div id="modal-AjouterObsAgence" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header no-padding">
					<div class="table-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							<span class="white">&times;</span>
						</button>
						Ajouter observation sur la campagne 
					</div>

				<div class="modal-body">
					<form action="<?= App::url('ajax.campagne.obsCampagneAgence') ?>" id="form-obsCampagneAgence">
						<div class="row">
							<input type="hidden" class="idCampagne" id="idCampagne" />
							
							<div class="col-sm-12">
							
								<label for="form-field-8">Problemes Rencontres</label>
								
								<textarea class="form-control" id="problemeRencontrer" name="problemeRencontrer" placeholder="Entrer les problemes Rencontres"></textarea>
								
								<label for="form-field-8">Observation</label>
								
								<textarea class="form-control" id="obsCampAgence" name="obsCampAgence" placeholder="Entrer les observations"></textarea>
							
							</div>
						</div>
						
						<div class="connectRegisterCamp row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
						<div class="hidden loaderRegisterCamp">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					</form>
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
</div>




