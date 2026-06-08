<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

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
		<i class="ace-icon fa fa-refresh green"></i>
        La couleur ROUGE signale les modification du SCE ACHAT</br>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		
			<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('veille90.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterVeille90 green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des veille 90 Jours
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Designation
							</th>
							<th>Concurrent</th>
							<th>Observation</th>
							<th>Statut</th>
							<th>Agence </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
							if (!empty($veilles)){
								for($i = 0; $i < sizeof($veilles);$i++){
									
									$concurrent = array();
									
									if($veilles[$i]['Concurrent'] != NULL){
										$stmtConcurrent = Concurrent::searchById($veilles[$i]['Concurrent']);
										while ($result2= sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
											$concurrent = array(
												"id" => $result2['idConcurrent'],
												"designation" => $result2['designation'],
											);
										}
									}
									
									if(!empty($veilles[$i]['observation'])){
									?>
										<tr class="danger" >
										
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($veilles[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $veilles[$i]['designation'].' ('.$veilles[$i]['codeArticle'].'/'.$veilles[$i]['famille'].')' ?>
										</td>
										<td> <?= ($veilles[$i]['nomConcurrent'] == NULL ) ? $concurrent['designation'].' ('.$veilles[$i]['prixConcurrent'].')':$veilles[$i]['nomConcurrent'].' ('.$veilles[$i]['prixConcurrent'].')'  ?> </td>
										<td> <?= substr($veilles[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $veilles[$i]['statut'] ?>  </td>
										<td> <?= $veilles[$i]['login'] ?> </td>

										<td>
											<a class="primary detailsVeille90" href="#" data-url="<?= App::url('ajax.veille90.detailVeille') ?>" data-id="<?= $veilles[$i]['idVeille90'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											<?php
											
									$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($veilles[$i]['observation'])){
										?>
											<a class="green miseJourVeilleAgence90" href="#" data-url="<?= App::url('ajax.veille90.miseJourVeilleAgence') ?>" data-id="<?= $veilles[$i]['idVeille90'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											}
										$privileges = 'Commercial,Administrateur,Achat';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>
											<a class="green miseJourVeille90" href="#" data-url="<?= App::url('ajax.veille90.miseJourVeille') ?>" data-id="<?= $veilles[$i]['idVeille90'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
										}
										$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($veilles[$i]['observation'])){
										?>
											<a class="red statutAgenceVeille90" href="#" data-id="<?= $veilles[$i]['idVeille90'];?>" title="Faire annule cette ligne">
												<i class="ace-icon fa fa-exclamation-triangle bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											}
											$privileges = 'Commercial,Administrateur,Achat';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												if(strcmp($veilles[$i]['statut'],'En Cours       ') == 0 || $veilles[$i]['statut'] == NULL){
										    ?>
											
											<a class="purple statutVeille90" href="#" data-url="<?= App::url('ajax.veille90.statutVeille') ?>" data-id="<?= $veilles[$i]['idVeille90'];?>" title="Changer le statut cette ligne">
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

<div id="modal-DetailsVeille90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details sur la veille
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
<div id="modal-MiseJourVeille90" class="modal fade" tabindex="-1">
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

<div id="modal-AjouterVielle90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un article a mettre en veille
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.veille90.ajouterVeille') ?>" id="form-ajouterVeille90">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
							
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<div class="col-sm-12">
										<div class="pos-rel">
											<input class="form-control typeahead scrollable" id="codeArtVeil90" name="codeArtVeil90" type="text" placeholder="entrez le code l'article" />
										</div>
									</div>
								</span>
							</label>
						</div>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtVeil90" name="designationArtVeil90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtVeil90" name="familleArtVeil90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="CategorieVeil90" name="CategorieVeil90">
									<option selected="selected" value="">Choisir la categorie du client</option>
									<option value=" B2C"> B2C</option>
									<option value=" B2R"> B2R</option>
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prixVeil90" name="prixVeil90" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<select type="text" class="form-control" id="nomConcurrent90" name="nomConcurrent90">
										<option selected="selected" value="">Choisir le concurrent</option>
										<?php
											if (!empty($concurrents)){
												foreach ($concurrents as $concurrent) {
													?>
													<option value="<?= $concurrent['id']; ?>"><?= $concurrent['designation']; ?></option>
												<?php } } else{ ?>
												<option value=" ">La liste est vide ....</option>
											<?php } ?>
								</select>
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrentVeil90" name="prixConCurrentVeil90" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationAg90" name="observationAg90" placeholder="Description"></textarea>
									
								</div>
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


<!-- /.modal suppression du bon de commande-->
<div id="modalStatutVeille90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de la Veille
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.veille.statutVeille') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idVeille90" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la veille ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursVeille90" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineVeille90" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleVeille90" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
<div id="modalStatutAnnuleVeille90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Annulation de la Veille
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.veille.statutVeille') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idVeille90" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule la veille ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleVeille90Ag" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationVeille" class="modal fade" tabindex="-1">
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