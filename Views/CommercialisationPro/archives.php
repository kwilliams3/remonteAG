<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

//var_dump ($articles);
$rupturesAnnule = 0;
$rupturesEnCours = 0;
$rupturesTermine = 0;
?>
<center xmlns="http://www.w3.org/1999/html">
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 50px; ">
        <!-- <i class="ace-icon fa fa-refresh green"></i>
        Charger l'ensemble des clients enregistres dans l'application -->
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
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="row" style="padding-bottom: 10px;">
					<div class="col-md-offset-10 col-md-3">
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
				Liste des campagnes archives
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Code Article
							</th>
							<th> principe </th>
							<th>categorie</th>
							<th>Actions</th>
							<th>portee</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
							if (!empty($campagnesArchives)){
								for($i = 0; $i < sizeof($campagnesArchives);$i++){
									
									$codeDetail = explode(',',$campagnesArchives[$i]['code_designation_famille']);
									
									?>
									<tr>
									<td> <?= date('d-m-Y',date_timestamp_get($campagnesArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?php for($y = 0; $y < sizeof($codeDetail);$y++){
												
													$detail = explode('_',$codeDetail[$y]);
												 ?>
												
												<?= $detail[0].' / '.$detail[1] ?></br>
												
											<?php 
												}
											 ?>	 
										</td>
										<td> <?= $campagnesArchives[$i]['principe'] ?> </td>
										<td> <?= $campagnesArchives[$i]['categorie'] ?>  </td>
										<td> <?= substr($campagnesArchives[$i]['but'], 0, 35) ?> ... </td>
										<td> <?= $campagnesArchives[$i]['portee'] ?>  </td>
										<td>
											<a class="primary detailsCampagne" href="#" data-url="<?= App::url('ajax.campagne.detailsCampagne') ?>" data-id="<?= $campagnesArchives[$i]['idCampagne'];?>" title="Afficher plus de details sur cette ligne">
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

<div id="modal-AjouterCampagne" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header no-padding">
					<div class="table-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							<span class="white">&times;</span>
						</button>
						Ajouter une nouvelle campagne
				</div>

				<div class="modal-body">
					<form action="<?= App::url('ajax.campagne.ajouterCampagne') ?>" id="form-ajouterCampagne">
						<div class="row">
							<div class="col-sm-12">
								
								<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input type="Text" class="form-control typeahead scrollable" id="codeArtCamp" name="codeArtCamp" placeholder="Entrer le code de l'article"  />
											</div>
										</div>
									</span>
								</label>
							</div>
						
							<div class="col-sm-12">
								<label for="form-field-8">Designation Article</label>
							
								<input type="Text" class="form-control" id="designationCamp" name="designationCamp" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Categorie</label>
								
								<select type="text" class="form-control" id="categorie" name="categorie">
									<option selected="selected" value="">Choisir la categorie</option>
									<option value=" Categorie 1"> Categorie 1 </option>
								</select>
								
								<label for="form-field-8">Portee</label>
								
								<select type="text" class="form-control" id="portee" name="portee">
									<option selected="selected" value="">Choisir la portee</option>
									<option value=" Visite"> Tout SOREPCO</option>
								</select>
								
								<label for="form-field-8">Date de Debut</label>
								
								<input type="date" class="form-control" id="dateDebut" name="dateDebut" placeholder="Entrer la date de debut"  />
								
								<label for="form-field-8">Date de Fin</label>
								
								<input type="date" class="form-control" id="dateFin" name="dateFin" placeholder="Entrer la date de fin"  />
								
							</div>
							
							<div class="col-sm-12">
							
								<label for="form-field-8">principe</label>
								
								<textarea class="form-control" id="principe" name="principe" placeholder="Description"></textarea>
							
								<label for="form-field-8">Objectif</label>
								
								<input type="Text" class="form-control" id="objectif" name="objectif" placeholder="Entrer l'objectif"  />
								
								<label for="form-field-8">But de la campagne</label>
								
								<textarea class="form-control" id="campagne" name="campagne" placeholder="Description"></textarea>
								
								<label for="form-field-8">Actions</label>
								
								<textarea class="form-control" id="actions" name="actions" placeholder="Description"></textarea>
								
								<label for="form-field-8"> Sites Concernes </label>
								
								<select type="text" class="form-control" id="sitesConcernes" name="sitesConcernes">
									<option selected="selected" value="">Choisir la portee</option>
									<option value=" Littoral"> Littoral </option>
									<option value=" Centre"> Centre </option>
									<option value=" Ouest"> Littoral </option>
									<option value=" Tout SOREPCO"> Tout SOREPCO </option>
									
								</select>
								
								<label for="form-field-8">Observation</label>
								
								<textarea class="form-control" id="observation" name="observation" placeholder="Description"></textarea>
								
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
                    Changer le statut de la campagne
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.relanceClt.statutCampagne') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idCampagne" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la campagne ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursCamp" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">			
                            <button type="button"  id="btnTermineCamp" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleCamp" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<!-- /.modal suppression ce la maintenance -->
<div id="modal-MiseJourRuptureChefLigne" class="modal fade" tabindex="-1">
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
                <form action="<?= App::url('ajax.ruptures.miseJourRuptureChefLigne') ?>" id="form-miseJourRuptureChefLigne">
                    <input type="hidden" class="idRupture" />
				
						<div class="text-capitalize row " >
							<label for="form-field-8">Observation</label>

						    <textarea class="form-control obsRuptureChefLigne" id="obsRuptureChefLigne" name="obsRuptureChefLigne"  placeholder="Description"></textarea>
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




