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
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 75px; ">
		<i class="ace-icon fa fa-refresh green"></i>
        La liste des clients prestiges </br>
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('newClient.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur,Commercial';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterCltPrestige green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des Clients Prestiges
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Nom Client
							</th>
							<th> Categorie </th>
							<th>Vendeur</th>
							<th>Agence / User</th>
							<th>Statut</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($CltPrestiges)){
								for($i = 0; $i < sizeof($CltPrestiges);$i++){
									
										?>
										
									<td><?= date('d-m-Y',date_timestamp_get($CltPrestiges[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $CltPrestiges[$i]['nomClient'] ?>
										</td>
										<td> <?= $CltPrestiges[$i]['typeClient'] ?> </td>
										<td> <?= substr($CltPrestiges[$i]['observations'], 0, 35) ?> ... </td>
										<td> <?= $CltPrestiges[$i]['agence'].'/'.$CltPrestiges[$i]['login'] ?>  </td>
										<td> <?= $CltPrestiges[$i]['statut'] ?>  </td>
										

										<td>
										
											<a class="primary detailsCltPrest" href="#" data-url="<?= App::url('ajax.CltPrestige.detailCltPrestige') ?>" data-id="<?= $CltPrestiges[$i]['idCltPrestige'];?>" title="Afficher plus de details sur cette ligne">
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
	
<div id="modal-DetailsCltPrestige" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Afficher les details du client prestige</span>
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerCltPrestige" class="row chargerDetailsPrestige" style="display:block;">

                </div>
                <div id="loaderCltPrestige" class="panel loaderDetailsPrestige mar-no" style="display:none;">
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
<div id="modal-miseJourNewClient" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Ajouter des observations</span>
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

<div id="modal-AjouterCltPrestige" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un client prestige
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.CltPrestige.ajouterCltPrestige') ?>" id="form-ajouterCltPrestige">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Nom Client</label>
							
							<input type="Text" class="form-control" id="nomClientPrestige" name="nomClientPrestige" placeholder="Entrer le nom du Client" />
						</div>
						
						<div class="col-sm-12">
							<label for="form-field-8">Vendeur</label>
							
							<select class="represent form-control add-tooltip" id="vendeurPrestige" name="vendeurPrestige"  style="width: 100%;" required>
								<?php
									if (!empty($representants)){
										for($i = 0; $i < sizeof($representants);$i++){
											?>
											<option value="<?= $representants[$i]['VENDEUR']?>" selected ><?= $representants[$i]['VENDEUR']?></option>
												
								 <?php }} ?>
							</select>
						</div>
						
						<div class="col-sm-12">
							<label for="form-field-8">Type Client</label>
							
							<select type="text" class="form-control" id="typeClient" name="typeClient">
								<option selected="selected" value="">Choisir la categorie du client</option>
								<option value=" B2C"> B2C</option>
								<option value=" B2R"> B2R</option>
								<option value=" B2T"> B2T</option>
								<option value=" B2B"> B2B</option>
							</select>
						</div>
						
						<div class="col-sm-12">
							<label for="form-field-8">Numero Telephone</label>
							<input type="text" class="form-control input-mask-phone" id="telephonePrestige" name="telephonePrestige" placeholder="Telephone" required />
						</div>
						
						<div class="col-sm-12">
							<label for="form-field-8">Valeurs Achats</label>
							<input type="number_format" class="form-control" id="valeurAchats" name="valeurAchats" placeholder="Valeurs Achats" />
						</div>
						
					</div>
					<div class="row">
						
						<label for="form-field-8">Articles Achetes</label>
						
						<div class="col-sm-12">
							<select multiple="" class="chosen-select form-control codeArtCamp" id="form-field-select-4" data-placeholder="Seletion des articles ..." required > 
											
								<?php
									if (!empty($articles)){
										for($i = 0; $i < sizeof($articles);$i++){
										
											?>
											<option value="<?= $articles[$i]['CODE_SAGE'].'_'.$articles[$i]['DESIGNATION']?>"> <?= $articles[$i]['CODE_SAGE'].'('.$articles[$i]['DESIGNATION'].')' ?> </option>
											
									<?php } } ?>
							</select>
						</div>
						
						<div class="col-sm-12">
						
							<label for="form-field-8">Observation</label>
							
							<textarea class="form-control" id="observationClient" name="observationClient" placeholder="Description"></textarea>
							
						</div>
					</div>
					
					<div class="connectRegisterClt row mar-top" style=" margin-top: 20px ">
						<div class="col-md-4">

						</div>
						<div class="col-md-4">

						</div>
						<div class="col-md-4 right" >
							<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
						</div>
					</div>
					
					<div class="hidden loaderRegisterClt">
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
<div id="modalStatutNewClient" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Changer le statut de ce client</span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.newClient.statutNewClient') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idNewClient" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut cette ligne ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursClt" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineClt" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleClt" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
                    <span class="titleModal">Ajouter des observations</span>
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




