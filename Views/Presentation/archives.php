<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
		//$user = $user1[0];
		//var_dump ($user);
}else{
    App::redirect(App::url('home.index'));
}

//var_dump ($articles);
$rupturesAnnule = 0;
$rupturesEnCours = 0;
$rupturesTermine = 0;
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
						<a href="<?= App::url('ruptures.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterRupture green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des articles en ruptures archives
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
							<th> Famille </th>
							<th>Agence</th>
							<th>Observation</th>
							<th>Statut</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($rupturesArchives)){
								for($i = 0; $i < sizeof($rupturesArchives);$i++){
									if(!empty($rupturesArchives[$i]['observation'])){
									?>
										<tr class="danger" >
										
									<?php
									
									}elseif(!empty($rupturesArchives[$i]['observationChef'])){
										
										?>
										
										<tr class="success" >
										
									<?php
										
										}elseif(!empty($rupturesArchives[$i]['observationGesnat'])){
									?>	
									
										<tr class="info" >
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									<td> <?= date('d-m-Y',date_timestamp_get($rupturesArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $rupturesArchives[$i]['designation'] ?> - <?= $rupturesArchives[$i]['codeArticle'] ?>
										</td>
										<td> <?= $rupturesArchives[$i]['famille'] ?> </td>
										<td> <?= $rupturesArchives[$i]['statut'] ?>  </td>
										<td> <?= substr($rupturesArchives[$i]['observationChef'], 0, 35) ?> ... </td>
										<td> <?= $rupturesArchives[$i]['statut1'] ?>  </td>
										

										<td>
										
											<a class="primary detailsRupture" href="#" data-url="<?= App::url('ajax.ruptures.detailRupture') ?>" data-id="<?= $rupturesArchives[$i]['idRupture'];?>" title="Afficher plus de details sur cette ligne">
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
	
<div id="modal-DetailsRupture" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details de l'article en rupture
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
<div id="modal-MiseJourRupture" class="modal fade" tabindex="-1">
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

<div id="modal-AjouterRupture" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un article en rupture
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.ruptures.ajouterRupture') ?>" id="form-ajouterRupture">
					<div class="row">
					<label for="form-field-8">Code Article</label>
					<label class="block clearfix">
						<span class="block input-icon input-icon-right">
							<div class="col-sm-12">
								<div class="pos-rel">
									<input class="form-control typeahead scrollable" id="codeArtRup1" type="text" placeholder="entrez le code l'article" />
								</div>
							</div>
						</span>
					</label>
					
						<div class="col-sm-12">
							<!-- /.modal-content <label for="form-field-8">Code Article</label>
							
							<input type="Text" class="form-control" id="codeArtRup1" name="codeArtRup1" placeholder="Entrer le code de l'article" />-->
							
							<label for="form-field-8">Famille</label>
							
							<input type="Text" class="form-control" id="familleArtRup1" name="familleRup1" placeholder="Entrer le code de l'article" readonly />
							
							<label for="form-field-8">Designation Article</label>
							
							<input type="Text" class="form-control" id="designationArtRup1" name="designationArtRup1" placeholder="Entrer la designation de l'article" readonly />
							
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
<div id="modalStatutRupture" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de la rupture
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.ruptures.statutRupture') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idRupture" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la rupture ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursRup" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineRup" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleRup" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationRupture" class="modal fade" tabindex="-1">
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


