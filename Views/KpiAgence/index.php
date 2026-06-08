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
        Charger l'ensemble des agences enregistres dans l'application
    </div>
</center>
</br>

    <div class="row" style="padding-bottom: 10px;">
        <div class="col-md-offset-10 col-md-2">
            <a href="#" role="button" class="AddKpiAgence green btn btn-success btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
        </div>
    </div>

    <div class="row" style="padding-top: 10px">
    <div class="col-xs-12">

        <div class="table-header">
            Liste des kpi
        </div>

        <!-- div.table-responsive -->

        <!-- div.dataTables_borderWrap -->
        <div>
            <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                <thead>
                <tr>  
					<th> Date entree </th>
                    <th> KPI </th>
                    <th> Valeur </th>
                    <th> User</th>
                    <th> Champs 1</th>
                    <th> Champs 2</th>
                    <th>
                        Actions
                    </th>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($kpiAgences)){
                    for($i = 0; $i < sizeof($kpiAgences);$i++){
                        ?>
                        <tr>
                            <td class="center">
                                <?= date('d-m-Y',date_timestamp_get($kpiAgences[$i]['dateEntree']))?>
                            </td>
                            <td> <?= $kpiAgences[$i]['kpi'] ?> </td>
                            <td> <?= $kpiAgences[$i]['valeur'] ?> </td>
                            <td> <?= $kpiAgences[$i]['agence'] ?> </td>
                            <td>  </td>
                            <td> </td>
                            <td>
                                <div class="hidden-sm hidden-xs action-buttons">
                                    <a class="green" href="#" >
                                        <i class="ace-icon fa fa-pencil bigger-130"></i>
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

<div id="modalAddKpiAgence" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Enregistrer Kpi	
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.kpiAgence.addKpiAgence') ?>" method="POST" id="form-AddKpiAgence">
					
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">KPI</label>
								<select type="text" class="form-control" id="kpiAgence" name="kpiAgence">
									<option selected="selected" value="">Choisir le KPI</option>
									<?php
									if (!empty($kpis)){
										foreach ($kpis as $kpi) {
											?>
											<option value="<?= $kpi['id']; ?>"><?= $kpi['designation']; ?></option>
										<?php } } else{ ?>
										<option value=" ">La liste est vide ....</option>
									<?php } ?>
							</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Valeur</label>
                            <input type="number_format" class="form-control add-tooltip" id="valeur" name="titre" data-placeholder="Entrer la valeur" title="Entrer la valeur" style="width: 100%;" required>
                        </div>
                    </div>
				  
                    <div class="row connectKpiAgence">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterKpi">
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

<div id="modal-UpdateKpi" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Modifier les informations
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerKpi" class="row chargerDetailsKpi" style="display:block;">

                </div>
                <div id="loaderKpi" class="panel loaderDetailsKpi mar-no" style="display:none;">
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
<div id="modal-DeleteAgence" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Suppression de l'agence
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.agence.deleteAgence') ?>" id="form-DeleteAgence">
                    <input type="hidden" class="idAgence" />

                    <div class="text-capitalize row text-center">Voulez vous vraiment supprimer cette Agence ?</div>
                    <div class="row mar-top">
                        <div class="col-md-4">

                        </div>
                        <div class="col-md-4 text-center">
                            <button type="submit"  id="btnDeleteUser" class="btn btn-danger btn-block btn-labeled fa fa-trash">Supprimer</button>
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




