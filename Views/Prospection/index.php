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
						<a href="<?= App::url('prospection.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Agence,Administrateur,ChefLigne';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" class="ajouterProspection green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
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
				Liste des prospections
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date</th>
							<th class="center">
								Probleme
							</th>
							<th>Actions</th>
							<th>Agence </th>
							<th>Observation</th>
							<th>Statut</th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($prospections)){
								for($i = 0; $i < sizeof($prospections);$i++){
									
									if(!empty($prospections[$i]['observation'])){
									?>
										<tr class="success" >
										
									<?php
									
									}elseif(!empty($prospections[$i]['observationSup'])){
										
										?>
										
										<tr class="info" >
										
									<?php
										
										}else{
									?>
										<tr class=" " >
									
									<?php
										
										}
									?>
									
									<td> <?= date('d-m-Y',date_timestamp_get($prospections[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= substr($prospections[$i]['probleme'], 0, 100)  ?> ...
										</td>
										<td> <?= substr($prospections[$i]['actions'], 0, 100) ?> ... </td>
										<td> <?= $prospections[$i]['login'] ?> </td>
										<td> <?= substr($prospections[$i]['observation'], 0, 100) ?> ... </td>
										<td> <?= $prospections[$i]['statut'] ?> </td>
										<td>
											<a class="primary detailProspection" href="#" data-url="<?= App::url('ajax.prospection.detailProspection') ?>" data-id="<?= $prospections[$i]['idProspection'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
											</a>&nbsp;
										<?php
		
									$privileges = 'Commercial,Administrateur,ChefLigne';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>
											<a class="green miseJourProspection" href="#" data-url="<?= App::url('ajax.prospection.miseJourProspection') ?>" data-id="<?= $prospections[$i]['idProspection'];?>" title="Apporter des observations sur cette ligne">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
										}
									$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										?>
											<a class="green miseJourProspectionAgence" href="#" data-url="<?= App::url('ajax.prospection.miseJourProspectionAgence') ?>" data-id="<?= $prospections[$i]['idProspection'];?>" title="Faire la mise de jour des informations de cette ligne">
												<i class="ace-icon fa fa-edit bigger-150"></i>
											</a>&nbsp;
											
											<?php
										 
											}
										
									$privileges = 'Administrateur,Superviseur';
										if(in_array($user['privilege'] ,explode(',',$privileges))) {
											?>
											<a class="green miseJourProspectionSup" href="#" data-url="<?= App::url('ajax.prospection.miseJourProspectionsSup') ?>" data-id="<?= $prospections[$i]['idProspection'];?>" title="Apporter des observations sur cette ligne cote superviseur">
												<i class="ace-icon fa fa-file-signature bigger-150"></i>
											</a>&nbsp;
											
											<?php
										}
										$privileges = 'Administrateur,Agence';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(empty($prospections[$i]['observation'])){
										?>
											<a class="red statutAgenceProsp" href="#"  data-id="<?= $prospections[$i]['idProspection'];?>" title="Faire annule cette ligne">
												<i class="ace-icon fa fa-exclamation-triangle bigger-150"></i>
											</a>&nbsp;
											
											
											<?php
											}
										}
									$privileges = 'Commercial,Administrateur';
									if(in_array($user['privilege'] ,explode(',',$privileges))) {
										
										if(strcmp($prospections[$i]['statut'],'En Cours       ') == 0 || $prospections[$i]['statut'] == NULL){
										?>
											<a class="purple statutProspection" href="#" data-url="<?= App::url('ajax.prospection.statutProspection') ?>" data-id="<?= $prospections[$i]['idProspection'];?>" title="Changer le statut cette ligne">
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
	
<div id="modal-DetailsProspection" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal"> Afficher les details sur la propection </span>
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
<div id="modal-MiseJourProspection" class="modal fade" tabindex="-1">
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
                <div id="chargerPros" class="row chargerDetailsPros" style="display:block;">

                </div>
                <div id="loaderPros" class="panel loaderDetailsPros mar-no" style="display:none;">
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

<div id="modal-AjouterPropection" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une difficulte de prospection
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.prospection.ajouterProspection') ?>" id="form-ajouterPropection">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Probleme</label>

							<textarea class="form-control" id="pbProspection1" name="pbProspection1"  placeholder="Description du probleme"></textarea>
							
							<label for="form-field-8">Actions</label>

							<textarea class="form-control" id="actionProspection1" name="actionsProspection1"  placeholder="Description de l'action"></textarea>
							
							<label for="form-field-8">Service</label>
							
							<select type="text" class="form-control" id="serviceProsp1" name="serviceProsp1">
									<option selected="selected" value="">Choisir le service</option>
									<option value=" AGENCE"> AGENCE </option>
									<option value=" CMIC"> CMIC </option>
									<option value=" SCE ACHAT"> SCE ACHAT </option>
									<option value=" SCE CCIAL ET MKT"> SCE CCIAL ET MKT </option>
									<option value=" SCE CONTRÔLE DE GESTION"> SCE CCIAL ET MKT </option>
									<option value=" SCE LOGISTIQUE"> SCE LOGISTIQUE </option>
								</select>
							
							<label for="form-field-8">Num DS</label>
							
							<input type="Text" class="form-control" id="numDSProsp1" name="numDSProsp1" placeholder="Entrer le numero de la DS" />
							
							<label for="form-field-8">Delai</label>
							
							<input type="date" class="form-control" id="delaiProsp1" name="delaiProsp1" placeholder="Entrer le delai" />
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
<div id="modalStatutProspection" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Changer le statut de la prospection
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prospection.statutProspection') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idProspection" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment changer le statut de la prospection ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">
							<button type="button"  id="btnEnCoursProsp" value="En cours" class="btn btn-primary btn-block btn-labeled fa fa-trash">En cours</button>
                        </div>
						
                        <div class="col-md-4 text-center">
                            <button type="button"  id="btnTermineProsp" value="Termine" class="btn btn-success btn-block btn-labeled fa fa-trash">Termine</button>
                        </div>
						
						<div class="col-md-4 text-center">
                            <button type="button"  id="btnAnnuleProsp" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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
<div id="modalStatutAnnuleProspection" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Annulation de la prospection
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prospection.statutProspection') ?>" id="form-ValidationBonCommande">
                    <input type="hidden" class="idProspection" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment annule cette prospection ?</div>
                    <div class="row mar-top">
						<div class="text-center">
                            <button type="button"  id="btnAnnuleProsp" value="Annule" class="btn btn-danger btn-block btn-labeled fa fa-trash">Annule</button>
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


<div id="validationProspection" class="modal fade" tabindex="-1">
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
