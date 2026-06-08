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
						<a href="<?= App::url('prospectionMeventes.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'ChefLigne,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterProspestionMeventes green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des prospections avec meventes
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
							<th>Stock</th>
							<th>Raison Meventes</th>
							<th>Statut</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($prospectionMeventes)){
								for($i = 0; $i < sizeof($prospectionMeventes);$i++){
									
									?>
									<tr>
									<td> <?= date('d-m-Y',date_timestamp_get($prospectionMeventes[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $prospectionMeventes[$i]['designation'] ?> - <?= $prospectionMeventes[$i]['codeArticle'] ?>
										</td>
										<td> <?= $prospectionMeventes[$i]['famille'] ?> </td>
										<td> <?= $prospectionMeventes[$i]['stock'] ?>  </td>
										<td>  </td>
										<td> <?= $prospectionMeventes[$i]['statut'] ?>  </td>
										

										<td>
											<a class="primary detailsPropositionMeventes" href="#" data-url="<?= App::url('ajax.prospectionMeventes.detailsPropositionMeventes') ?>" data-id="<?= $prospectionMeventes[$i]['idProspectionMeventes'];?>" data-article="<?= $prospectionMeventes[$i]['codeArticle'];?>" data-designation="<?= $prospectionMeventes[$i]['designation'];?>" title="Afficher plus de details sur cette ligne" >
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											
										<?php
										
											$privileges = 'Administrateur,Prospecteur';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												//if(empty($prospectionMeventes[$i]['observation'])){
										?>
											<a class="green miseJourProsMeventes" href="#" data-url="<?= App::url('ajax.prospectionMeventes.miseJourProspectionMeventes') ?>" data-id="<?= $prospectionMeventes[$i]['idProspectionMeventes'];?>" data-article="<?= $prospectionMeventes[$i]['codeArticle'];?>" data-designation="<?= $prospectionMeventes[$i]['designation'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
												//}
											}
											$privileges = 'Administrateur,ChefLigne,Commercial';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											//if(empty($prospectionMeventes[$i]['observation'])){
										?>
											<a class="purple statutProspectionMeventes" href="#" data-url="<?= App::url('ajax.prospectionMeventes.statutProspectionMeventes') ?>" data-id="<?= $prospectionMeventes[$i]['idProspectionMeventes'];?>" data-article="<?= $prospectionMeventes[$i]['codeArticle'];?>" data-designation="<?= $prospectionMeventes[$i]['designation'];?>" title="Changer le statut cette ligne">
												<i class="ace-icon fa fa-exchange-alt bigger-150"></i>
											</a>&nbsp;
											
											<?php
											//}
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
	

<div id="modal-AjouterProspectionMevente" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter les articles 
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.prospectionMeventes.ajouterProspectionMevente') ?>" id="form-ajouterProspectionMevente">
					<div class="row">
						<div class="col-sm-12">
					
							<label for="form-field-8"> fichier Excel </label>
							
							<input type="file" class="form-control" id="fichierExcel" name="fichierExcel" placeholder="Entrer le fichier excel" required />
						</div>
					</div>
					
					<div class="connectRegisterMevente row mar-top" style=" margin-top: 20px ">
						<div class="col-md-4">

						</div>
						<div class="col-md-4">

						</div>
						<div class="col-md-4 right" >
							<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
						</div>
					</div>
					
					<div class="hidden loaderRegisterMevente">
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
<div id="modalStatutProspectionMevente" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal1"> Changer le statut de la proposition </span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prospectionMeventes.statutProspectionMeventes') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idProspectionMeventes" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de proposition ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursMevente" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineMevente" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleMevente" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
<div id="modal-MiseJourProspectionMeventes" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Faire des mises a jour la propection </span>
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


