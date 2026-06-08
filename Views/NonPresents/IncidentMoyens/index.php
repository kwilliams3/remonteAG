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
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 70px; ">
         <i class="ace-icon fa fa-refresh green"></i>
        La couleur VERTE signale les observations des moyens generaux</br>
		
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
			<div class="row" >
				<div class="col-sm-3" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('IncidentMoyens.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				<div class="col-sm-3" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('securiteConso.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Consommables Standard </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterIncidentMoyens green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des incidents Consommables
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Probleme
							</th>
							<th>Actions</th>
							<th>Delai</th>
							<th>Observation</th>
							<th>Agence / User </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
					
						  
							if (!empty($incidentsMoyens)){
								for($i = 0; $i < sizeof($incidentsMoyens);$i++){
										
									?>
									<tr>
									<td> <?= date('d-m-Y',date_timestamp_get($incidentsMoyens[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= substr($incidentsMoyens[$i]['probleme'], 0, 80) ?> ...
										</td>
										<td> <?= substr($incidentsMoyens[$i]['actions'], 0, 80) ?> ... </td>
										<td> <?= date('d-m-Y',date_timestamp_get($incidentsMoyens[$i]['delai'])) ?>  </td>
										<td> <?= substr($incidentsMoyens[$i]['observation'], 0, 80) ?> ...   </td>
										<td> <?= $incidentsMoyens[$i]['agence'].'/'.$incidentsMoyens[$i]['login'] ?> </td>

										<td>
											<a class="primary detailsIncidentMoyens" href="#" data-url="<?= App::url('ajax.IncidentMoyens.detailIncidentMoyens') ?>" data-id="<?= $incidentsMoyens[$i]['idIncidentMoyens'];?>" title="Afficher plus de details sur cette ligne">
												<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											
											<?php
												$privileges = 'Administrateur,Exploitation,AutresSce';
												if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>
											<a class="green miseJourIncidentMoyen" href="#" data-url="<?= App::url('ajax.IncidentMoyens.miseJourIncidentMoyen') ?>" data-id="<?= $incidentsMoyens[$i]['idIncidentMoyens'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-text bigger-150"></i>
											</a>&nbsp;
											
											
											<?php
												}
											$privileges = 'Administrateur,Commercial';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
										if(strcmp($incidentsMoyens[$i]['statut'],'En cours       ') == 0 || $incidentsMoyens[$i]['statut'] == NULL){
										?>
											<a class="purple statutIncidentMoyens" href="#" data-id="<?= $incidentsMoyens[$i]['idIncidentMoyens'];?>" title="Changer le statut cette ligne">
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

	<div id="modal-DetailsIncidentMoyens" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details sur l'incident
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerIncMoyens" class="row chargerDetailsIncMoyens" style="display:block;">

                </div>
                <div id="loaderIncMoyens" class="panel loaderDetailsIncMoyens mar-no" style="display:none;">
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
<div id="modal-MiseJourIncidentMoyen" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter des observations (Moyens generaux)
                </div>
            </div>

            <div class="modal-body">
                
				<div id="chargerObsIncMoyens" class="row chargerDetailsObsIncMoyens" style="display:block;">

                </div>
                <div id="loaderObsIncMoyens" class="panel loaderDetailsObsIncMoyens mar-no" style="display:none;">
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

<div id="modal-ajouterIncidentMoyens" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un Incident 
            </div>
			
            <div class="modal-body">
				<form action="<?= App::url('ajax.IncidentMoyens.ajouterIncidentMoyens') ?>" id="form-ajouterIncidentMoyens">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Probleme</label>

							<textarea class="form-control" id="pbIncMoyens" name="pbIncMoyens"  placeholder="Description du probleme"></textarea>
							
							<label for="form-field-8">Actions</label>

							<textarea class="form-control" id="actionIncMoyens" name="actionIncMoyens"  placeholder="Description de l'action"></textarea>
							
							<label for="form-field-8">Type Incident</label>
							
							<select type="text" class="form-control" id="typeIncMoyens" name="typeIncMoyens">
									<option selected="selected" value="">Choisir le type d'incident</option>
									<option value="Deratisation">Deratisation</option>
									<option value="Consommables">Consommables</option>
								</select>
							
							<label for="form-field-8">Delai</label>
							
							<input type="date" class="form-control" id="delaiIncMoyens" name="delaiIncMoyens" placeholder="Entrer le delai" />
							
							<label for="form-field-8">Observation</label>

							<textarea class="form-control" id="observationIncMoyens" name="observationIncMoyens"  placeholder="Description"></textarea>
						</div>
					</div>
					
					<div class="connectRegisterIncidentMoyens row mar-top" style=" margin-top: 20px ">
						<div class="col-md-4">

						</div>
						<div class="col-md-4">

						</div>
						<div class="col-md-4 right" >
							<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
						</div>
					</div>
					
					<div class="hidden loaderRegisterIncidentMoyens">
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
<div id="modalStatutIncidentMoyens" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de l'incident 
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.IncidentMoyens.statutIncidentMoyens') ?>" id="form-statutIncidentMoyens">
                    <input type="hidden" class="idIncidentMoyens" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de l'incident ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursIncMoyens" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineIncMoyens" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleIncMoyens" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<!-- /.modal suppression du bon de commande-->
<div id="modalStatutAgenceAutresInc" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Annulation de l'incident 
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idAutreIncident" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule cette l'incident ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleAutres1" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationIncidentMoyens" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Faire la validation
                </div>
            </div>

            <div class="modal-body" id="contentValIncidentMoyens">
                
				
				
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