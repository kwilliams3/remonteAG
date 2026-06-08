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
						<a href="<?= App::url('solution90Jrs.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Commercial,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="row" style="padding-bottom: 10px;">
					<div class="col-md-offset-10 col-md-3">
						<a href="#" role="button" class="ajouterSolution90 green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des solution 90 Jrs
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Code Article</th>
							<th class="center">
								Designation
							</th>
							<th> Famille </th>
							<th>Solution</th>
							<th> Statut </th>
							<th> </th>
							<th> Actions </th>
						</tr>
					</thead>
					
					<tbody>
					
						<?php
						
							if (!empty($solution90Jrs)){
								for($i = 0; $i < sizeof($solution90Jrs);$i++){
									?>
									<tr>
									<td> <?= $solution90Jrs[$i]['codeArticle'] ?> </td>
										<td class="center">
											<?= $solution90Jrs[$i]['designation'] ?> 
										</td>
										<td> <?= $solution90Jrs[$i]['famille'] ?> </td>
										<td> <?= substr($solution90Jrs[$i]['solution'], 0, 150) ?> ...  </td>
										<td> <?= $solution90Jrs[$i]['statut'];?> </td>
										<td>  </td>
										<td>
										
											<a class="primary detailsSolution90" href="#" data-url="<?= App::url('ajax.Solution90Jrs.detailsSolution90') ?>" data-id="<?= $solution90Jrs[$i]['idSolution90Jrs'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
										
											<a class="green miseJourSolution90" href="#" data-url="<?= App::url('ajax.Solution90Jrs.miseJourSolution90') ?>" data-id="<?= $solution90Jrs[$i]['idSolution90Jrs'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											
											<a class="purple statutSolution90" href="#" data-url="<?= App::url('ajax.solution90.statutSolution90') ?>" data-id="<?= $solution90Jrs[$i]['idSolution90Jrs'];?>" data-statut="<?= $solution90Jrs[$i]['statut'];?>" title="Changer le statut cette ligne">
												<i class="ace-icon fa fa-exchange-alt bigger-150"></i>
											</a>&nbsp;
										
										</td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	
<div id="modal-AjouterSolution90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une solution pour un article de 90 Jours
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.solution90Jrs.ajouter') ?>" id="form-ajouterSolution90">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
							
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<div class="col-sm-12">
										<div class="pos-rel">
											<input class="form-control typeahead scrollable" id="codeArtSolution90" name="codeArtSolution90" type="text" placeholder="entrez le code l'article" />
										</div>
									</div>
								</span>
							</label>
						</div>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtSolution90" name="designationArtSolution90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtSolution90" name="familleArtSolution90" placeholder="Entrer la designation de l'article" readonly />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">ACTION PROPOSEE</label>
									
									<textarea class="form-control" id="solution90" name="solution90" placeholder="Description de la solution"></textarea>
									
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

<div id="modal-DetailsSolution90Jrs" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details solution 90 Jrs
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
<div id="modal-StatutSolution90" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de la solution 90 Jrs
                </div>
            </div>

            <div class="modal-body" id="contentVal90">
                
				
				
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
<div id="modalStatutAnnuleAccord" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Annulation de l'accord
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.relanceClt.statutSuivi') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idAccord" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule de l'accord ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleAccord2" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationSolution" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Faire la validation l'enregistrement
                </div>
            </div>

            <div class="modal-body" id="contentValSave">
                
				
				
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


<div id="modal-DetailsSolution90Jrs" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Mise a jour solution 90 Jrs
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerUpdate" class="row chargerDetailsUpdate" style="display:block;">

                </div>
                <div id="loaderUpdate" class="panel loaderDetails mar-no" style="display:none;">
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



