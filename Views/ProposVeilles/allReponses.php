<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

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
   
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des veille (Proposition)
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
						
							if (!empty($veilles)){
								for($i = 0; $i < sizeof($veilles);$i++){
									
									$concurrent = array();
									
									if($veilles[$i]['Concurrent'] != NULL){
										$stmtConcurrent = Concurrent::searchById($veilles[$i]['Concurrent']);
										while ($result2= sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
											$concurrent = array(
												"id" => $result2['idConcurrent'],
												"designation" => $result2['designation'],
											);
										}
									}
									
									if(!empty($veilles[$i]['observation'])){
									?>
										<tr class="danger" >
										
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($veilles[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $veilles[$i]['designation'].' ('.$veilles[$i]['codeArticle'].'/'.$veilles[$i]['famille'].')' ?>
										</td>
										<td> <?= ($veilles[$i]['nomConcurrent'] == NULL ) ? $concurrent['designation'].' ('.$veilles[$i]['prixConcurrent'].')':$veilles[$i]['nomConcurrent'].' ('.$veilles[$i]['prixConcurrent'].')'  ?> </td>
										<td> <?= substr($veilles[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $veilles[$i]['statut'] ?>  </td>
										<td> <?= $veilles[$i]['login'] ?> </td>

										<td>
											<a class="primary detailsVeille" href="#" data-url="<?= App::url('ajax.veille.detailVeille') ?>" data-id="<?= $veilles[$i]['idVeille'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											<?php
											
									$privileges = 'Administrateur,Agence,Ld Alimentaire,Commercial';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($ruptures[$i]['observation'])){
										?>
											<a class="green miseJourVeilleAgence" href="#" data-url="<?= App::url('ajax.veille.miseJourVeilleAgence') ?>" data-agence="<?= $veilles[$i]['login'];?>" data-article="<?= $veilles[$i]['codeArticle'];?>"   data-id="<?= $veilles[$i]['idVeille'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											}
										$privileges = 'Commercial,Administrateur,Achat';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>
											<a class="green miseJourVeille" href="#" data-url="<?= App::url('ajax.veille.miseJourVeille') ?>" data-id="<?= $veilles[$i]['idVeille'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
										}
										$privileges = 'Administrateur,Agence,Ld Alimentaire';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($ruptures[$i]['observation'])){
										?>
											<a class="red statutAgenceVeille" href="#" data-id="<?= $veilles[$i]['idVeille'];?>" data-agence="<?= $veilles[$i]['login'];?>" data-article="<?= $veilles[$i]['codeArticle'];?>" title="Faire annule cette ligne">
												<i class="ace-icon fa fa-exclamation-triangle bigger-150"></i>
											</a>&nbsp;
											
											<?php
												}
											}
											$privileges = 'Commercial,Administrateur,Achat';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												
												if(strcmp($veilles[$i]['statut'],'En Cours       ') == 0 || $veilles[$i]['statut'] == NULL){
										    ?>
											
											<a class="purple statutVeille" href="#" data-url="<?= App::url('ajax.veille.statutVeille') ?>" data-agence="<?= $veilles[$i]['login'];?>" data-article="<?= $veilles[$i]['codeArticle'];?>" data-id="<?= $veilles[$i]['idVeille'];?>" title="Changer le statut cette ligne">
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

<div id="modal-DetailsVeille" class="modal fade" tabindex="-1">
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

<div id="modal-SearchVeille" class="modal fade" tabindex="-1">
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
					<form action="<?= App::url('ajax.veille.searchArticle') ?>" id="form-searchArticleVeille">
						<div class="row">
							<label for="form-field-8">Code Article</label>
							
							<input class="form-control" id="articleVeille" name="articleVeille" type="text" placeholder="entrez le code l'article" />
														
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
                    <span class="titleModal">Changer le statut de la Veille</span>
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

<!-- /.modal suppression du bon de commande-->
<div id="modalStatutAnnuleVeille" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Annulation de la Veille</span >
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.veille.statutVeille') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idVeille" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule la veille ?</div>
                    <div class="row mar-top">
						<div class="text-center">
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

<!-- /.modal suppression ce la maintenance -->
<div id="modal-AjouterVeille" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                   <span class="titleModal"> Ajouter un article dans la veille </span>
                </div>
            </div>

            <div class="modal-body">
                
				<div id="chargerVeille" class="col-md-12 chargerDetailsVeille" style="display:block;">

                </div>
				
            </div>

            <div class="modal-footer no-margin-top"  style=" padding-top: 10px ">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Close
                </button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>