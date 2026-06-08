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
        La couleur VERTE signale les modification du SCE COMMERCIAL</br>
</center>
</br>
</br>

    <div class="row" style="padding-top: 10px">
	
		<div class="row" >
			<div class="col-sm-6" style="padding-bottom: 10px;">
				<div class="col-md-3">
					<a href="<?= App::url('prdts90Jrs.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Retour Prdts 90 jrs </a>
				</div>
			</div>
		</div>
		
        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des Commercialisation 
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
			
							if (!empty($commercialisations)){
								for($i = 0; $i < sizeof($commercialisations);$i++){
									
									if(!empty($commercialisations[$i]['observation'])){
										?>
											<tr class="success" >
											
										<?php
											
											}else{
										?>
											<tr class=" " >
										
										<?php
											
											}
										?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($commercialisations[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $commercialisations[$i]['designationArticle'].'('.$commercialisations[$i]['codeArticle'].')' ?>
										</td>
										<td> <?= $commercialisations[$i]['qtite'] ?>  </td>
										<td> <?= substr($commercialisations[$i]['observation'], 0, 40) ?> ... </td>
										<td> <?= $commercialisations[$i]['statut'] ?>  </td>
										<td> <?= $commercialisations[$i]['login'] ?> </td>
										<td>
											<a class="primary detailsCommercialisation90Jrs" href="#" data-url="<?= App::url('ajax.prdts90Jrs.detailcommercialisation90Jrs') ?>" data-id="<?= $commercialisations[$i]['idCommercialisation90Jrs'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
											
											<?php
		
											$privileges = 'Commercial,Administrateur,ChefLigne,Agence';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												?>	
												<a class="green miseJourCommercialisation90Jrs" href="#" data-url="<?= App::url('ajax.prdts90Jrs.misejourcommercialisation90Jrs') ?>" data-agence="<?= $commercialisations[$i]['login'];?>" data-article="<?= $commercialisations[$i]['codeArticle'];?>" data-id="<?= $commercialisations[$i]['idCommercialisation90Jrs'];?>" title="Apporter des observations sur cette ligne">
													<i class="ace-icon fa fa-file-signature bigger-150"></i>
												</a>&nbsp;
												<?php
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

<div id="modal-DetailsCommercialisation90Jrs" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details sur le pack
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
<div id="modal-MiseJourCommercialisation90Jrs" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                     <span class="titleModal">Ajouter des observations </span>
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
<div id="modalStatutCommercialisation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Changer le statut de la commercialisation</span>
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

<!-- /.modal suppression du bon de commande-->
<div id="modalStatutAgenceCommercialisation" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Annulation de la commercialisation</span>
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.commercialisation.statutCommercialisation') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idCommercialisation" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule cette commercialisation ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleComm1" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
