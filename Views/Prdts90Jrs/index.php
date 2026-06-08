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
        Charger l'ensemble des produits en 90 jours enregistres dans l'application
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">
	
	<div class="row" >
		<div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('prdts90Jrs.commercialisation90Jrs') ?>" role="button" class=" green btn btn-success btn-labeled fas fa-dolly " data-toggle="modal"> Pack </a>
			</div>
		</div>
		
		<div class="col-md-offset-1 col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('prdts90Jrs.Veilles90Jrs') ?>" role="button" class=" green btn btn-grey btn-labeled fa fa-chart-bar " data-toggle="modal"> Baisse Prix </a>
			</div>
		</div>
		
		<div class="col-md-offset-2 col-md-3">
			<div class="col-md-3">
				<a href="<?= App::url('prdts90Jrs.Retours90Jrs') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-hand-point-left" data-toggle="modal"> Retours </a>
			</div>
		</div>
	</div>
	
    <div class="col-xs-12">

        <div class="table-header">
            Liste des produits de 90 Jours
        </div>

        <!-- div.table-responsive -->

        <!-- div.dataTables_borderWrap -->
        <div>
            <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                <thead>
                <tr>
                    <th> Code X3/ Code SAGE100 </th>
                    <th> Designation </th>
                    <th> Famille </th>
                    <th> Qtite</th>
                    <th> Site</th>
                    <th> Prix</th>
                    <th>
                        Actions
                    </th>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($articles)){
                    for($i = 0; $i < sizeof($articles);$i++){
                        ?>
                        <tr>
                            <td class="center">
                                <?= $articles[$i]['CODE_X3'].'/'. $articles[$i]['CODE_SAGE']?>
                            </td>
                            <td> <?= $articles[$i]['DESIGNATION'] ?> </td>
                            <td> <?= $articles[$i]['FAMILLE'] ?> </td>
                            <td> <?= $articles[$i]['QTE_STOCK'] ?> </td>
                            <td> <?= $articles[$i]['SITE'] ?> </td>
                            <td> <?= $articles[$i]['PRIX'] ?> </td>
                            <td>
                                <div class="hidden-sm hidden-xs action-buttons">
                                    <a class="primary addRetours90Jrs" href="#" data-url="<?= App::url('ajax.prdts90Jrs.Actions') ?>" data-codex3="<?= $articles[$i]['CODE_X3'];?>" data-designation="<?= $articles[$i]['DESIGNATION'];?>" data-qtite="<?= $articles[$i]['QTE_STOCK'];?>" data-famille="<?= $articles[$i]['FAMILLE'];?>">
                                        <i class="ace-icon fa fa-hand-point-left bigger-130"></i>&nbsp;<span>Retours</span>
                                    </a>
                                </div>
								
								<div class="hidden-sm hidden-xs action-buttons">
                                    <a class="green addActionCcial90Jrs" href="#" data-url="<?= App::url('ajax.prdts90Jrs.Actions') ?>" data-codex3="<?= $articles[$i]['CODE_X3'];?>" data-designation="<?= $articles[$i]['DESIGNATION'];?>" data-qtite="<?= $articles[$i]['QTE_STOCK'];?>" data-famille="<?= $articles[$i]['FAMILLE'];?>">
                                        <i class="ace-icon fas fa-dolly bigger-130"></i>&nbsp;<span>Pack</span>
                                    </a>
                                </div>
								
								<div class="hidden-sm hidden-xs action-buttons">
                                    <a class="grey addVeille90Jrs" href="#" data-url="<?= App::url('ajax.prdts90Jrs.Actions') ?>" data-codex3="<?= $articles[$i]['CODE_X3'];?>" data-designation="<?= $articles[$i]['DESIGNATION'];?>" data-qtite="<?= $articles[$i]['QTE_STOCK'];?>" data-famille="<?= $articles[$i]['FAMILLE'];?>">
                                        <i class="ace-icon fa fa-chart-bar bigger-130"></i>&nbsp;<span>Baisse Prix</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalAddRetours" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header" class="titleModal">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un retour pour cette l'article
                </div>
            </div>

            <div class="modal-body">
                 <form action="<?= App::url('ajax.prdts90Jrs.addRetours90Jrs') ?>" method="POST" id="form-addRetours90Jrs">
					<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input class="form-control typeahead scrollable" id="codeArtRetour90J" name="codeArtRetour1" type="text" placeholder="entrez le code l'article" readonly />
											</div>
										</div>
									</span>
								</label>
								
								<label for="form-field-8"> Famille </label>
							
								<input type="Text" class="form-control" id="familleRetour90J" name="familleRetour90J" placeholder="Entrer le code de l'article" readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationRetour90J" name="designationRetour90J" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Quantite</label>
								
								<input type="Text" class="form-control" id="qtiteRetour90J" name="qtiteRetour90J" placeholder="Entrer le stock" readonly />
								
								<label for="form-field-8">Observation</label>
								
								<textarea class="form-control" id="obserRetour90J" name="obserRetour90J" placeholder="Description de la solution" required ></textarea>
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

<div id="modalAddVeilles" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une veille pour cette l'article
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prdts90Jrs.addVeille90Jrs') ?>" method="POST" id="form-addVeille90Jrs">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
							
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<div class="col-sm-12">
										<div class="pos-rel">
											<input class="form-control scrollable" id="codeArtVeil90J" name="codeArtVeil90" type="text" placeholder="entrez le code l'article" readonly />
										</div>
									</div>
								</span>
							</label>
						</div>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtVeil90J" name="designationArtVeil90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtVeil90J" name="familleArtVeil90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Qtite</label>
								
								<input type="Text" class="form-control" id="qtiteArtVeil90J" name="familleArtVeil90" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="CategorieVeil90J" name="CategorieVeil90">
									<option selected="selected" value="">Choisir la categorie du client</option>
									<option value=" B2C"> B2C</option>
									<option value=" B2R"> B2R</option>
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prixVeil90J" name="prixVeil90" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<select type="text" class="form-control" id="nomConcurrent90J" name="nomConcurrent90">
										<option selected="selected" value="">Choisir le concurrent</option>
										<?php
											if (!empty($concurrents)){
												foreach ($concurrents as $concurrent) {
													?>
													<option value="<?= $concurrent['id'].'_'.$concurrent['designation']; ?>"><?= $concurrent['designation']; ?></option>
												<?php } } else{ ?>
												<option value=" ">La liste est vide ....</option>
											<?php } ?>
								</select>
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrentVeil90J" name="prixConCurrentVeil90" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationAg90J" name="observationAg90" placeholder="Description"></textarea>
									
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

<div id="modalAddActionsCcial" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter une action commercial pour cette l'article
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.prdts90Jrs.addActionCcial90Jrs') ?>" method="POST" id="form-addActionCcial90Jrs">
					<div class="row">
						<div class="col-sm-12">
							<label for="form-field-8">Code Article</label>
								
								<label class="block clearfix">
									<span class="block input-icon input-icon-right">
										<div class="col-sm-12">
											<div class="pos-rel">
												<input class="form-control typeahead scrollable" id="codeArtComm90Jrs" name="codeArtComm1" type="text" placeholder="entrez le code l'article" readonly />
											</div>
										</div>
									</span>
								</label>
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArtComm90Jrs" name="designationArtComm90Jrs" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArtComm90Jrs" name="familleArtComm90Jrs" placeholder="Entrer la designation de l'article" readonly />
								
								<label for="form-field-8">Quantite</label>
								
								<input type="Text" class="form-control" id="qtiteComm90Jrs" name="qtiteComm90Jrs" placeholder="Entrer la quantite" readonly />
								
								<label for="form-field-8">Constats</label>

								<textarea class="form-control" id="constatComm90Jrs" name="constatComm90Jrs" placeholder="Description"></textarea>
								
								<label for="form-field-8">Recommendation</label>

								<textarea class="form-control" id="recommendationComm90Jrs" name="recommendationComm1" placeholder="Description"></textarea>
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

<div id="validationPrdts90Jrs" class="modal fade" tabindex="-1">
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



