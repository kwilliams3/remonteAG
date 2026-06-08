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

//var_dump ($articles);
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
						<a href="<?= App::url('bonNonLivre.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Bon Non Livre </a>
					</div>
				</div>
				

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des bon de commandes non livres magasin
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Numero Bon / Date Emission
							</th>
							<th>Magasin</th>
							<th>Agence Destinataire</th>
							<th>Observation</th>
							<th> Statut </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
							if (!empty($BonNonLivresArchives)){
								for($i = 0; $i < sizeof($BonNonLivresArchives);$i++){
									
										?>
										<tr class=" " >
										
										<td> <?= date('d-m-Y',date_timestamp_get($BonNonLivresArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $BonNonLivresArchives[$i]['numeroBon'].' ('.date('d-m-Y',date_timestamp_get($BonNonLivresArchives[$i]['dateEmission'])).')' ?>
										</td>
										<td> <?= $BonNonLivresArchives[$i]['agence'] ?>  </td>
										<td> <?= $BonNonLivresArchives[$i]['agenceDestinatrice'] ?>  </td>
										<td> <?= substr($BonNonLivresArchives[$i]['observation'], 0, 50) ?> ...  </td>
										<td> <?= $BonNonLivresArchives[$i]['statut'] ?>  </td>

										<td>
											<a class="primary detailsBonNonLivre" href="#" data-url="<?= App::url('ajax.bonNonLivre.detailBonNonLivre') ?>" data-id="<?= $BonNonLivresArchives[$i]['idBonNonLivre'];?>" title="Afficher plus de details sur cette ligne">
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
	
<div id="modal-DetailsBonNonLivre" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details du Bon
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerBonLivre" class="row chargerDetailsLivre" style="display:block;">

                </div>
                <div id="loaderBonLivre" class="panel loaderDetailsLivre mar-no" style="display:none;">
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
<div id="modal-addBonNonTraite" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une nouvel information
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.bonNonTraite.addBonNonTraite') ?>" id="form-addBonNonTraite">
                    <input type="hidden" class="idRupture" />
						<div class="row">
							<div class="col-sm-12">
								<label for="form-field-8">Bon de commande</label>
								
								<input type="Text" class="form-control bonCde" id="bonCdeNonTraite1" name="bonCdeNonTraite" placeholder="Entrer le numero bon de commande" />
								
								<label for="form-field-8">Date emission</label>
								
								<input type="date" class="form-control dateProvisoire" id="dateNonTraite1" name="dateNonTraite" placeholder="Entrer la date" />
								
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<label for="form-field-8">Observation</label>

						    <textarea class="form-control obsRupture" id="obsNonTraite1" name="obsNonTraite"  placeholder="Description"></textarea>
						</div>
						
                    <div class="connectRegisterNonTraite row mar-top" style=" margin-top: 20px ">
						<div class="col-md-4">

						</div>
						<div class="col-md-4">

						</div>
						<div class="col-md-4 right" >
							<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
						</div>
					</div>
					
					<div class="hidden loaderRegisterNonTraite">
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

<!-- /.modal suppression ce la maintenance -->
<div id="modal-addObserBonNonTraiteBonNonTraite" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter Une observation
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

<!-- /.modal suppression du bon de commande-->
<div id="modal-StatutBonNonTraite" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut du bon non traite
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.bonNonTraite.statutBonNonTraite') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idBonNonTraite" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut du bon non traite ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursBonNon" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineBonNon" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleBonNon" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationBonNonTraite" class="modal fade" tabindex="-1">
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



