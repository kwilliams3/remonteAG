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
						<a href="<?= App::url('commercialisation.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterComm green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des Commercialisation archives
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
							<th>Quantite</th>
							<th>Observation</th>
							<th>Statut</th>
							<th>Agence </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
			
							if (!empty($commercialisationsArchives)){
								for($i = 0; $i < sizeof($commercialisationsArchives);$i++){
									
									if(!empty($commercialisationsArchives[$i]['observation'])){
										?>
											<tr class="success" >
											
										<?php
											
											}else{
										?>
											<tr class=" " >
										
										<?php
											
											}
										?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($commercialisationsArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $commercialisationsArchives[$i]['designationArticle'].'('.$commercialisationsArchives[$i]['codeArticle'].')' ?>
										</td>
										<td> <?= $commercialisationsArchives[$i]['qtite'] ?>  </td>
										<td> <?= substr($commercialisationsArchives[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $commercialisationsArchives[$i]['statut'] ?>  </td>
										<td> <?= $commercialisationsArchives[$i]['login'] ?> </td>
										<td>
											<a class="primary detailsCommercialisation" href="#" data-url="<?= App::url('ajax.commercialisation.detailcommercialisation') ?>" data-id="<?= $commercialisationsArchives[$i]['idCommercialisation'];?>" title="Afficher plus de details sur cette ligne">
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

<div id="modal-DetailsCommercialisation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details sur la Commercialisation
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
<div id="modal-MiseJourCommercialisation" class="modal fade" tabindex="-1">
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

<div id="modal-AjouterComm" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une difficulte de commercialisation
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.commercialisation.ajouterComm') ?>" id="form-ajouterComm">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input class="form-control typeahead scrollable" id="codeArtComm1" name="codeArtComm1" type="text" placeholder="entrez le code l'article" />
											</div>
										</div>
									</span>
								</label>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtComm1" name="designationArtComm1" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtComm1" name="familleArtComm1" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Quantite</label>
								
								<input type="Text" class="form-control" id="qtiteComm1" name="qtiteComm1" placeholder="Entrer la quantite" />
								
								<label for="form-field-8">Constats</label>

								<textarea class="form-control" id="constatComm1" name="constatComm1" placeholder="Description"></textarea>
								
								<label for="form-field-8">Recommendation</label>

								<textarea class="form-control" id="recommendationComm1" name="recommendationComm1" placeholder="Description"></textarea>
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
<div id="modalStatutCommercialisation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de la commercialisation
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.commercialisation.statutCommercialisation') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idCommercialisation" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la commercialisation ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursComm" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineComm" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleComm" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationCommercialisation" class="modal fade" tabindex="-1">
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
