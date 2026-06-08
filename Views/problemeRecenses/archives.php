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
						<a href="<?= App::url('AutresIncidents.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterAutres green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des autres incidents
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
							<th>Services</th>
							<th>Observation</th>
							<th>Agence </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
					
						  
							if (!empty($AutresIncidentsArchives)){
								for($i = 0; $i < sizeof($AutresIncidentsArchives);$i++){
									if(!empty($AutresIncidentsArchives[$i]['observationPlus'])){
									?>
										<tr class="success" >
										
									<?php
									
									}elseif(!empty($AutresIncidentsArchives[$i]['observationSup'])){
										
										?>
										
										<tr class="info" >
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($AutresIncidentsArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $AutresIncidentsArchives[$i]['probleme'] ?>
										</td>
										<td> <?= $AutresIncidentsArchives[$i]['actions'] ?>  </td>
										<td> <?= $AutresIncidentsArchives[$i]['service'] ?> </td>
										<td> <?= substr($AutresIncidentsArchives[$i]['observationPlus'], 0, 40) ?> ...   </td>
										<td> <?= $AutresIncidentsArchives[$i]['login'] ?> </td>

										<td>
											<a class="primary detailsAutresIncident" href="#" data-url="<?= App::url('ajax.autresIncidents.detailAutresIncident') ?>" data-id="<?= $AutresIncidentsArchives[$i]['idAutreIncident'];?>" title="Afficher plus de details sur cette ligne">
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

	<div id="modal-DetailsAutresIncident" class="modal fade" tabindex="-1">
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
<div id="modal-MiseJourAutresIncident" class="modal fade" tabindex="-1">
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

<div id="modal-AjouterAutres" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter Autre Incident
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.autresIncidents.ajouterAutres') ?>" id="form-ajouterAutres">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Probleme</label>

							<textarea class="form-control" id="pbAutreInc1" name="pbAutreInc1"  placeholder="Description du probleme"></textarea>
							
							<label for="form-field-8">Actions</label>

							<textarea class="form-control" id="actionAutreInc1" name="actionsAutreInc1"  placeholder="Description de l'action"></textarea>
							
							<label for="form-field-8">Service</label>
							
							<select type="text" class="form-control" id="serviceAutreInc1" name="serviceAutreInc1">
									<option selected="selected" value="">Choisir le service</option>
									<option value=" MOYENS GENERAUX"> MOYENS GENERAUX</option>
									<option value=" REX"> REX</option>
									<option value=" SCE INFO"> SCE INFO</option>
									<option value=" SCE ACHAT"> SCE ACHAT</option>
									<option value=" SCE CCIAL ET MKT"> SCE CCIAL ET MKT</option>
									<option value=" SCE CONTROLE DE GESTION"> SCE CONTROLE DE GESTION</option>
									<option value=" SCE CONTROLE ET AUDIT"> SCE CONTROLE ET AUDIT </option>
									<option value=" SCE GESTION STOCK"> SCE GESTION STOCK </option>
									<option value=" SCE JURIDIQUE"> SCE JURIDIQUE </option>
									<option value=" SCE LOGISTIQUE"> SCE LOGISTIQUE </option>
									<option value=" SCE RH"> SCE RH </option>
									<option value=" SCE TECHNIQUE"> SCE TECHNIQUE </option>
								</select>
							
							<label for="form-field-8">Num DS</label>
							
							<input type="Text" class="form-control" id="numDSAutreInc1" name="numDSAutreInc1" placeholder="Entrer le numero de la DS" />
							
							<label for="form-field-8">Delai</label>
							
							<input type="date" class="form-control" id="delaiAutreInc1" name="delaiAutreInc1" placeholder="Entrer le delai" />
							
							<label for="form-field-8">Observation</label>

							<textarea class="form-control" id="observationAutreInc1" name="observationAutreInc1"  placeholder="Description"></textarea>
						</div>
					</div>
					
					<div class="connectRegister row mar-top" style=" margin-top: 20px ">
						<div class="col-md-4">

						</div>
						<div class="col-md-4">

						</div>
						<div class="col-md-4 right" >
							<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
						</div>
					</div>
					
					<div class="hidden loaderRegister">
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
<div id="modalStatutAutresInc" class="modal fade" tabindex="-1">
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
                <form action="<?= App::url('ajax.autresIncidents.statutAutresIncident') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idAutreIncident" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de l'incident ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursAutres" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineAutres" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleAutres" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationAutres" class="modal fade" tabindex="-1">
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

            <div class="modal-body" id="contentVal">
                
				
				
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