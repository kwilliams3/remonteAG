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
				
			<?php
					
				$privileges = 'Administrateur,Commercial';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterCommercialisation green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des commercialisations
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap save($dateEntree,$codeArticles,$clients2080,$prospects,$circuitCom,$zoneCommercialisation,$idUser,$statut,$id = null)   -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Codes des articles
							</th>
							<th> Clients 20/80 </th>
							<th> Prospects </th>
							<th> Circuit de commercialisation </th>
							<th> Zone de commercialisation </th>
							<th> Actions </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
							if (!empty($commmercialisations)){
								for($i = 0; $i < sizeof($commmercialisations);$i++){
								
										?>
										
									<td> <?= date('d-m-Y',date_timestamp_get($commmercialisations[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $commmercialisations[$i]['codeArticles'] ?>
										</td>
										<td> <?= $commmercialisations[$i]['clients2080'] ?> </td>
										<td> <?= $commmercialisations[$i]['prospects'] ?> </td>
										<td> <?= $commmercialisations[$i]['circuitCom'] ?> </td>
										<td> <?= $commmercialisations[$i]['zoneCommercialisation'] ?> </td>
										
										<td>
											<a class="primary detailsCampagne" href="#" data-url="<?= App::url('ajax.campagne.detailsCampagne') ?>" data-id="<?= $campagnes[$i]['idCampagne'];?>" title="Afficher plus de details sur cette ligne">
												<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;	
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

<div id="modal-AjouterCommercialisation" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header no-padding">
					<div class="table-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true" >
							<span class="white">&times;</span>
						</button>
						Ajouter une nouvelle commercialisation
					</div>

					<div class="modal-body">
						
						<form action="<?= App::url('ajax.commercialisationPro.ajouterCommercialisationPro') ?>" id="form-ajouterCommercialisationPro" >
							
							<div class="row">
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Articles</label>
									
									<select multiple="" class="chosen-select form-control codeArtCamp" id="form-field-select-4" data-placeholder="Seletion des articles ..." required > 
									
										<?php
											if (!empty($articles1)){
												for($i = 0; $i < sizeof($articles1);$i++){
												
													?>
													<option value="<?= $articles1[$i]['CODE_SAGE'].'_'.$articles1[$i]['DESIGNATION']?>"> <?= $articles1[$i]['CODE_SAGE'].'('.$articles1[$i]['DESIGNATION'].')' ?> </option>
													
											<?php } } ?>
									</select>
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Clients 20/80</label>
									
									<select multiple="" class="chosen-select form-control codeArtCamp" id="form-field-select-4" data-placeholder="Seletion des articles ..." required > 
									
										<?php
											if (!empty($articles1)){
												for($i = 0; $i < sizeof($articles1);$i++){
												
													?>
													<option value="<?= $articles1[$i]['CODE_SAGE'].'_'.$articles1[$i]['DESIGNATION']?>"> <?= $articles1[$i]['CODE_SAGE'].'('.$articles1[$i]['DESIGNATION'].')' ?> </option>
													
											<?php } } ?>
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8"> Prospects </label>
									
									<textarea class="form-control" id="prospects" name="prospects" placeholder="Entrer les Prospects pontiels"></textarea>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">  Circuit Commercialisation  </label>
									
									<select type="text" class="form-control" id="circuitCom" name="circuitCom">
										<option selected="selected" value="">Choisir le circuit</option>
										<option value="Circuit Court"> Circuit court </option>
										<option value="Circuit Long"> Circuit Long </option>
									</select>
									
									<label for="form-field-8">Date de Debut</label>
									
									<input type="date" class="form-control" id="dateDebut" name="dateDebut" placeholder="Entrer la date de debut"  />
									
									<label for="form-field-8">Date de Fin</label>
									
									<input type="date" class="form-control" id="dateFin" name="dateFin" placeholder="Entrer la date de fin"  />
									
									<label for="form-field-8">Zone de commercialisation</label>
									
									<input type="date" class="form-control" id="zoneComm" name="zoneComm" placeholder="Entrer la date de fin"  />
									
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




