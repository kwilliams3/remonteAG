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
		<i class="ace-icon fa fa-refresh green"></i>
        La couleur VERTE signale les modification du SCE COMMERCIAL/ SCE GESTION STOCK</br>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		
		<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('retoursFournisseurs.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterRetour green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des retours fournisseurs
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
							<th> Statut </th>
							<th>Agence </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($retoursFours)){
								for($i = 0; $i < sizeof($retoursFours);$i++){
									
									if(!empty($retoursFours[$i]['observation'])){
									?>
										<tr class="success" >
										
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($retoursFours[$i]['dateEntree']))?> </td>
										<td class="center">
										  <?= $retoursFours[$i]['designation'].' ('.$retoursFours[$i]['codeArticle'] .'/'.$retoursFours[$i]['famille'].')' ?>
										</td>
										<td> <?= $retoursFours[$i]['qtite'] ?> </td>
										<td> <?= substr($retoursFours[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $retoursFours[$i]['statut'] ?> </td>
										<td> <?= $retoursFours[$i]['login'] ?> </td>
										
										<td>
											<a class="primary detailRetourFournisseur" href="#" data-url="<?= App::url('ajax.retoursFournisseurs.detailRetourFournisseur') ?>" data-agence="<?= $retoursFours[$i]['login'];?>" data-article="<?= $retoursFours[$i]['codeArticle'];?>"  data-id="<?= $retoursFours[$i]['idRetourFournisseur'];?>" title="Afficher plus de details sur cette ligne">
												<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
										<?php
		
										$privileges = 'Commercial,Administrateur,ChefLigne,GestionStock';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>	
											<a class="green miseJourRetourFournisseur" href="#" data-url="<?= App::url('ajax.retoursFournisseurs.miseJourRetourFournisseur') ?>" data-agence="<?= $retoursFours[$i]['login'];?>" data-article="<?= $retoursFours[$i]['codeArticle'];?>" data-id="<?= $retoursFours[$i]['idRetourFournisseur'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
										
										<?php
										}
									$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										 if(empty($retoursFours[$i]['observation'])){
										?>
											<a class="green miseJourRetoursAgence" href="#" data-url="<?= App::url('ajax.retoursFournisseurs.miseJourRetoursAgence') ?>" data-agence="<?= $retoursFours[$i]['login'];?>" data-article="<?= $retoursFours[$i]['codeArticle'];?>" data-id="<?= $retoursFours[$i]['idRetourFournisseur'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
											}
										}
										$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($retoursFours[$i]['observation'])){
										?>
											<a class="red statutAgenceRetour" href="#"  data-id="<?= $retoursFours[$i]['idRetourFournisseur'];?>" data-agence="<?= $retoursFours[$i]['login'];?>" data-article="<?= $retoursFours[$i]['codeArticle'];?>" title="Faire annule cette ligne">
												<i class="ace-icon fa fa-exclamation-triangle bigger-150"></i>
											</a>&nbsp;
										
											<?php
											}
										}
											$privileges = 'Commercial,Administrateur';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												if(strcmp($retoursFours[$i]['statut'],'En Cours       ') == 0 || $retoursFours[$i]['statut'] == NULL){
										?>
											<a class="purple statutRetourFournisseur" href="#" data-url="<?= App::url('ajax.retoursFournisseurs.statutRetourFournisseur') ?>" data-agence="<?= $retoursFours[$i]['login'];?>" data-article="<?= $retoursFours[$i]['codeArticle'];?>" data-id="<?= $retoursFours[$i]['idRetourFournisseur'];?>" title="Changer le statut cette ligne">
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

	<div id="modal-DetailRetourFournisseur" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Afficher les details sur le retour fournisseur</span>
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
<div id="modal-MiseJourRetourFournisseur" class="modal fade" tabindex="-1">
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
                <div id="chargerRetour" class="row chargerDetailsRetour" style="display:block;">

                </div>
                <div id="loaderRetour" class="panel loaderDetailsRetour mar-no" style="display:none;">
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

<div id="modal-AjouterRetour" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un retour fournisseur
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.RetoursFournisseurs.ajouterRetour') ?>" id="form-ajouterRetours">
					<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input class="form-control typeahead scrollable" id="codeArtfamilleRetour1" name="codeArtRetour1" type="text" placeholder="entrez le code l'article" />
											</div>
										</div>
									</span>
								</label>
								
								<label for="form-field-8"> Famille </label>
							
								<input type="Text" class="form-control" id="familleRetour1" name="familleRetour1" placeholder="Entrer le code de l'article" readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationRetour1" name="designationRetour1" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Quantite</label>
								
								<input type="Text" class="form-control" id="qtiteRetour1" name="qtiteRetour1" placeholder="Entrer le stock" />
								
								<label for="form-field-8">Observation</label>
								
								<textarea class="form-control" id="obserRetour1" name="obserRetour1" placeholder="Description de la solution" required ></textarea>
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
<div id="modalStatutRetours" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Changer le statut du retour</span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.RetoursFournisseurs.statutRetour') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idRetour" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut du retour ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursRetour" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineRetour" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleRetour" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
<div id="modalStatutAnnuleRetours" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Annulation du retour</span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.RetoursFournisseurs.statutRetour') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idRetour" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule ce retour ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleRetour" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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

<div id="validationRetours" class="modal fade" tabindex="-1">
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

