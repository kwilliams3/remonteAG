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
        Charger l'ensemble des clients enregistres dans l'application -->
    </div>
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
						<a href="#" role="button" class="ajouterVeille green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des veille archives 90 Jours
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
						
							if (!empty($veillesArchives)){
								for($i = 0; $i < sizeof($veillesArchives);$i++){
									
									if(!empty($veillesArchives[$i]['observation'])){
									?>
										<tr class="danger" >
										
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($veillesArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $veillesArchives[$i]['designation'].' ('.$veillesArchives[$i]['codeArticle'].'/'.$veillesArchives[$i]['famille'].')' ?>
										</td>
										<td> <?= $veillesArchives[$i]['nomConcurrent'].' ('.$veillesArchives[$i]['prixConcurrent'].')' ?> </td>
										<td> <?= substr($veillesArchives[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $veillesArchives[$i]['statut'] ?>  </td>
										<td> <?= $veillesArchives[$i]['login'] ?> </td>

										<td>
											<a class="primary detailsVeille90" href="#" data-url="<?= App::url('ajax.veille90.detailVeille') ?>" data-id="<?= $veillesArchives[$i]['idVeille90'];?>" title="Afficher plus de details sur cette ligne">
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
<div id="modal-MiseJourVeille" class="modal fade" tabindex="-1">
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

<div id="modal-AjouterVielle" class="modal fade" tabindex="-1">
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
				<form action="<?= App::url('ajax.veille.ajouterVeille') ?>" id="form-ajouterVeille">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
							
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<div class="col-sm-12">
										<div class="pos-rel">
											<input class="form-control typeahead scrollable" id="codeArtVeil1" name="codeArtVeil1" type="text" placeholder="entrez le code l'article" />
										</div>
									</div>
								</span>
							</label>
						</div>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtVeil1" name="designationArtVeil1" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtVeil1" name="familleArtVeil1" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="CategorieVeil1" name="CategorieVeil1">
									<option selected="selected" value="">Choisir la categorie du client</option>
									<option value=" B2C"> B2C</option>
									<option value=" B2R"> B2R</option>
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prixVeil1" name="prixVeil1" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<input type="Text" class="form-control" id="nomConcurrent" name="nomConcurrent1" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrentVeil21" name="prixConCurrentVeil21" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationAg" name="observationAg" placeholder="Description"></textarea>
									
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
<div id="modalStatutVeille" class="modal fade" tabindex="-1">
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
                    <input type="hidden" class="idVeille" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la veille ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursVeille" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineVeille" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleVeille" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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