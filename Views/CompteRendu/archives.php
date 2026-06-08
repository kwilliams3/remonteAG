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
						<a href="<?= App::url('accord.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="row" style="padding-bottom: 10px;">
					<div class="col-md-offset-10 col-md-3">
						<a href="#" role="button" class="ajouterAccord green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des accords facturation archives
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
							<th> Pilote </th>
							<th>Client</th>
							<th>Prix Gros/ Demi gros</th>
							<th>Observation</th>
							<th> Action </th>
						</tr>
					</thead>
					
					<tbody>
					
						<?php
						  
							if (!empty($accordsArchives)){
								for($i = 0; $i < sizeof($accordsArchives);$i++){
									?>
									<tr>
									<td> <?= date('d-m-Y',date_timestamp_get($accordsArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $accordsArchives[$i]['designation'].'('.$accordsArchives[$i]['codeArticle'] .')'?> 
										</td>
										<td> <?= $accordsArchives[$i]['pilote'] ?> </td>
										<td> <?= $accordsArchives[$i]['client'] ?>  </td>
										<td> <?= $accordsArchives[$i]['prixGrosActuel'] .'/'. $accordsArchives[$i]['prixDemiGrosActuel'] ?> </td>
										<td> <?= substr($accordsArchives[$i]['motivationVendeur'], 0, 35) ?> ...  </td>
										

										<td>
											<a class="primary detailsAccord" href="#" data-url="<?= App::url('ajax.accord.detailsAccord') ?>" data-id="<?= $accordsArchives[$i]['idAccord'];?>" title="Afficher plus de details sur cette ligne">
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
	
<div id="modal-AjouterAccord" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header no-padding">
					<div class="table-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							<span class="white">&times;</span>
						</button>
						Ajouter un nouvel accord facturation
				</div>

				<div class="modal-body">
					<form action="<?= App::url('ajax.accord.ajouterAccord') ?>" id="form-ajouterAccord">
						<div class="row">
							<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input type="Text" class="form-control typeahead4 scrollable" id="codeArtAccord" name="codeArtAccord" placeholder="Entrer le code de l'article"  />
											</div>
										</div>
									</span>
								</label>
							</div>
						
							<div class="col-sm-12">
								<label for="form-field-8">Designation Article</label>
							
								<input type="Text" class="form-control" id="designationAccord" name="designationAccord" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Prix de gros Actuel</label>
							
								<input type="Text" class="form-control" id="prixGrosActuel" name="prixGrosActuel" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Prix de demi Actuel</label>
							
								<input type="Text" class="form-control" id="prixDemiGrosActuel" name="prixDemiGrosActuel" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Pilote</label>
								
								<input type="Text" class="form-control" id="piloteAccord" name="piloteAccord" placeholder="Entrer le nom du pilote"  />
								
								<label for="form-field-8">Client</label>
								
								<input type="Text" class="form-control" id="ClientAccord" name="ClientAccord" placeholder="Entrer le nom du client"  />
								
								<label for="form-field-8"> Prix Souhaite </label>
								
								<input type="Text" class="form-control" id="prixSouhaite" name="prixSouhaite" placeholder="Entrer le prix souhaite par le client"  />
							</div>
							
							<div class="col-sm-12">
								
								<label for="form-field-8">Motivation du vendeur</label>
								
								<textarea class="form-control" id="motivation" name="observation" placeholder="Description"></textarea>
								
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

<div id="modal-DetailsAccord" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details de l'accord facturation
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

<!-- /.modal suppression du bon de commande-->
<div id="modalStatutAccord" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de l'accord facturation
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.accord.statutAccord') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idAccord" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de l'accord facturation ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursAccord" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">			
                            <button type="button"  id="btnTermineAccord" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleAccord" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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


