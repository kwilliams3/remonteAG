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
        Charger l'annuaire telephonique SRPC
    </div>
</center>
</br>

    <div class="row" style="padding-bottom: 10px;">
        <div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('annuaire.AnnuaireAgence') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Agence </a>
			</div>
		</div>
		<div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('annuaire.AnnuaireService') ?>" role="button" class=" green btn btn-yellow btn-labeled fa fa-file-archive-o" data-toggle="modal"> Service </a>
			</div>
		</div>
		<div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('annuaire.AnnuaireLD') ?>" role="button" class=" green btn btn-purple btn-labeled fa fa-file-archive-o" data-toggle="modal"> LD </a>
			</div>
		</div>
		<div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('annuaire.AnnuaireMagasin') ?>" role="button" class=" green btn btn-pink btn-labeled fa fa-file-archive-o" data-toggle="modal"> Magasin </a>
			</div>
		</div>
		<div class="col-md-offset-10 col-md-2">
            <a href="#" role="button" class="AddAnnuaire green btn btn-success btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
        </div>
    </div>


    <div class="row" style="padding-top: 10px">
    <div class="col-xs-12">

        <div class="table-header">
            Liste des numeros magasin
        </div>

        <!-- div.table-responsive -->

        <!-- div.dataTables_borderWrap -->
        <div>
            <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                <thead>
                <tr>
					<th> Site </th>
                    <th> Telephone </th>
                    <th> Nom Employe </th>
                    <th> Poste </th>
                    <th> Categorie </th>
                    <th> Type </th>
                    <th> Actions </th>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($annuaires)){
                    for($i = 0; $i < sizeof($annuaires);$i++){
                        ?>
                        <tr>
                            <td class="center">
                               <?= $annuaires[$i]['site'] ?>
                            </td>
							<td> <?= $annuaires[$i]['telephone'] ?></td>
                            <td> <?= $annuaires[$i]['nomChef'] ?> </td>
                            <td> <?= $annuaires[$i]['poste'] ?> </td>
                            <td> <?= $annuaires[$i]['categorie'] ?></td>
                            <td> <?= $annuaires[$i]['matricule'] ?></td>
                            <td> 
							
								<a class="green miseJourAnnuaire" href="#" data-url="<?= App::url('ajax.annuaire.updateAnnuaire') ?>" data-id="<?= $annuaires[$i]['id'];?>" title="Faire les mise a jour sur cette ligne">
									<i class="ace-icon fa fa-file-text bigger-150"></i>
								</a>&nbsp;
										
										
							</td>
                        </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalAddAnnuaire" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Nouveau numero
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.annuaire.addAnnuaire') ?>" method="POST" id="form-AddAnnuaire">
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Nom employe</label>
                            <input type="text" class="form-control add-tooltip" id="nomChef" name="nomChef" data-placeholder="Entrer le nom de l'employe" title="Entrer le nom de l'employe" style="width: 100%;" required>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Telephone</label>
                            <input type="number_format" class="form-control add-tooltip" id="telephone" name="telephone" data-placeholder="Entrer le telephone" title="Entrer le telephone" style="width: 100%;" required>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Matricule</label>
                            <input type="text" class="form-control add-tooltip" id="matricule" name="matricule" data-placeholder="Entrer le matricule" title="Entrer le matricule" style="width: 100%;" required>
                        </div>
                    </div>
					
                    <div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Type</label>
								<select type="text" class="form-control" id="type" name="type" required>
									<option selected="selected" value="">Choisir la type</option>
									<option value="Portable"> Portable </option>
									<option value="Fixe"> Fixe </option>
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Categorie</label>
								
								<select type="text" class="form-control" id="categorie" name="categorie" required>
									<option selected="selected" value="">Choisir le pilote</option>
									<option value="Agence"> Agence </option>
									<option value="Service"> Service </option>
									<option value="LD"> LD </option>
									<option value="Magasin"> Magasin </option>
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Site</label>
								
								<select type="text" class="form-control" id="site" name="site" required>
								
									<?php
										if (!empty($agences)){
											for($i = 0; $i < sizeof($agences);$i++){
											
												?>
												<option value="<?= $agences[$i]['id'] ?>"><?= $agences[$i]['designation'] ?></option>
													
									<?php } } ?>
								
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Poste</label>
                            <input type="text" class="form-control add-tooltip" id="poste" name="poste" data-placeholder="Entrer le poste" title="Entrer le poste" style="width: 100%;" required>
                        </div>
                    </div>
					
                    <div class="row connectAnnuaire">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterAnnuaire">
						<center>
							<h2 class="header smaller lighter grey">
								<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
							</h2>
						</center>
					</div>

                </form>
            </div>
            <div class="modal-footer ">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Close
                </button>
            </div>
        </div>
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<div id="modal-UpdateAnnuaire" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Modifier les informations sur ligne
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerAnnuaire" class="row chargerDetailsAnnuaire" style="display:block;">

                </div>
                <div id="loaderAnnuaire" class="panel loaderDetails mar-no" style="display:none;">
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
