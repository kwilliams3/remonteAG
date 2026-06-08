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
        La couleur VERTE signale les modification du SCE COMMERCIAL(Chef de ligne)</br>
		<i class="ace-icon fa fa-refresh green"></i>
        La couleur BLEU signale les modification du SCE COMMERCIAL(Superviseur)</br>
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		
		<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('prdtsDiff.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur,ChefLigne';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterPrdtsDiff green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des produits en difficultes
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
							<th>Stock agence</th>
							<th>Observation</th>
							<th>Agence </th>
							<th> Statut </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						
						  
							if (!empty($prdtsDiffs)){
								for($i = 0; $i < sizeof($prdtsDiffs);$i++){
									
									if(!empty($prdtsDiffs[$i]['observation'])){
									?>
										<tr class="success" >
										
									<?php
									
									}elseif(!empty($prdtsDiffs[$i]['observationSup'])){
										
										?>
										
										<tr class="info" >
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($prdtsDiffs[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $prdtsDiffs[$i]['designation'].' ('.$prdtsDiffs[$i]['codeArticle'] .'/'.$prdtsDiffs[$i]['famille'].')' ?>
										</td>
										<td> <?= $prdtsDiffs[$i]['stockAgence'] ?> </td>
										<td> <?= substr($prdtsDiffs[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $prdtsDiffs[$i]['login'] ?> </td>
										<td> <?= $prdtsDiffs[$i]['statut'] ?> </td>
										<td>
											<a class="primary detailsPrdtsDiff" href="#" data-url="<?= App::url('ajax.prdtsDiff.detailPrdtsDiff') ?>"  data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Afficher plus de details sur cette ligne">
												<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											<?php
		
										$privileges = 'Commercial,Administrateur,ChefLigne';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>	
											<a class="green miseJourPrdtsDiff" href="#" data-url="<?= App::url('ajax.prdtsDiff.miseJourPrdtsDiff') ?>" data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
											}
										$privileges = 'Administrateur,Superviseur';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>	
											<a class="green miseJourPrdtsDiffSup" href="#" data-url="<?= App::url('ajax.prdtsDiff.miseJourPrdtsDiffSup') ?>"  data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Apporter des observations sur cette ligne des superviseurs">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											$privileges = 'Administrateur,Agence';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												if(empty($prdtsDiffs[$i]['observation']) && empty($prdtsDiffs[$i]['observationSup'])){
										?>
											<a class="green miseJourPrdtsDiffAgence" href="#" data-url="<?= App::url('ajax.prdtsDiff.miseJourPrdtsDiffAgence') ?>"  data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											}
											$privileges = 'Administrateur,Agence';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											if(empty($prdtsDiffs[$i]['observation']) && empty($prdtsDiffs[$i]['observationSup'])){
										?>
											<a class="red statutAgencePrdtsDiff" href="#"  data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Faire annule cette ligne">
												<i class="ace-icon fa fa-exclamation-triangle bigger-150"></i>
											</a>&nbsp;
											
											<?php
											}
										}
											$privileges = 'Commercial,Administrateur';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												if(strcmp( $prdtsDiffs[$i]['statut'],'En Cours       ') == 0 ||  $prdtsDiffs[$i]['statut'] == NULL){
										?>
											<a class="purple statutPrdtsDiff" href="#" data-url="<?= App::url('ajax.prdtsDiff.statutPrdtsDiff') ?>"  data-agence="<?= $prdtsDiffs[$i]['login'];?>" data-article="<?= $prdtsDiffs[$i]['codeArticle'];?>" data-id="<?= $prdtsDiffs[$i]['idPrdtsDiff'];?>" title="Changer le statut cette ligne">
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
<div id="modal-DetailsPrdtsDiff" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                   <span class="titleModal">  Afficher les details sur l'article en difficulte </span> 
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
<div id="modal-MiseJourPrdtsDiff" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                   <span class="titleModal"> Ajouter des observations </span>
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

<div id="modal-AjouterPrdtsDiff" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un produit en difficulte
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.prdtsDiff.ajouterPrdtsDiff') ?>" id="form-ajouterPrdtsDiff">
					<div class="row">
						<div class="col-sm-12">
						
							<label for="form-field-8">Code Article</label>
							
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<div class="col-sm-12">
										<div class="pos-rel">
											<input class="form-control typeahead scrollable" id="codeArtPrdtsDiff1" name="codeArtPrdtsDiff1" type="text" placeholder="entrez le code l'article" />
										</div>
									</div>
								</span>
							</label>
							
							<label for="form-field-8">Designation Article</label>
							
							<input type="Text" class="form-control" id="designationArtPrdtsDiff1" name="designationArtPrdtsDiff1" placeholder="Entrer la designation de l'article" readonly  />
							
							<label for="form-field-8">Famille</label>
							
							<input type="Text" class="form-control" id="familleArtPrdtsDiff1" name="familleArtPrdtsDiff1" placeholder="Entrer la designation de l'article" readonly  />
							
							<label for="form-field-8">Stock</label>
							
							<input type="Text" class="form-control" id="stockPrdtsDiff1" name="stockPrdtsDiff1" placeholder="Entrer le stock" />			
								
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
<div id="modal-StatutAgencePrdtsDiff" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Annulation du produit en difficulte</span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prdtsDiff.statutPrdtsDiff') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idPrdtsDiff" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule ce produit en difficulte ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnulePrdtsDiff1" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
<div id="modal-StatutPrdtsDiff" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal"> Changer le statut du produit en difficulte <span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prdtsDiff.statutPrdtsDiff') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idPrdtsDiff" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut du produit en difficulte ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursPrdtsDiff" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTerminePrdtsDiff" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnulePrdtsDiff" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationPrdtsDiff" class="modal fade" tabindex="-1">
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
