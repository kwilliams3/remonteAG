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
        Charger l'ensemble des strategies enregistres dans l'application
    </div>
</center>
</br>

    <div class="row" >
        <div class="col-sm-6" style="padding-bottom: 10px;">
            <div class="col-md-3">
                <a href="<?= App::url('notes.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Notes </a>
            </div>
        </div>
        
    <?php
            
        $privileges = 'Administrateur,Controle Gestion,Controleur2';
        if(in_array($user['privilege'] ,explode(',',$privileges))) {
    ?>
        <div class="row" style="padding-bottom: 10px;">
            <div class="col-md-offset-10 col-md-2">
                <a href="#" role="button" class="addStrategie green btn btn-success btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
            </div>
        </div>
        
    </div>
        
    <?php
        }
        ?>

    <div class="row" style="padding-top: 10px">
    <div class="col-xs-12">

        <div class="table-header">
            Liste des Strategies
        </div>

        <!-- div.table-responsive -->

        <!-- div.dataTables_borderWrap -->
        <div>
            <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                <thead>
                <tr>
                    <th> Date Entree </th>
                    <th> Designation </th>
                    <th> Objectifs </th>
                    <th> But Strategie</th>
                    <th> Plan Budgetaire</th>
                    <th> Description </th>
                    <th>
                        Actions
                    </th>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($strategies)){
                    
                    for($i = 0; $i < sizeof($strategies);$i++){
                        
                        ?>
                        <tr>
                            <td class="center">
                                <?= date('d-m-Y',date_timestamp_get($strategies[$i]['dateEntree'])) ?>
                            </td>
                            <td> <?= $strategies[$i]['designation'] ?> </td>
                            <td> 
                                <?= $strategies[$i]['objectifs'] ?>
                            </td>
                            <td> <?= $strategies[$i]['butViseeStrategie'] ?> </td>
                            <td> <?= $strategies[$i]['planBudgetaire'] ?> </td>
                            <td> <?= substr($strategies[$i]['descriptionStrategie'], 0, 50) ?> ...  </td>
                            <td>
                                <div class="hidden-sm hidden-xs action-buttons">
                                    <a class="primary detailsStrategie" href="#" data-url="<?= App::url('ajax.notes.detailsStrategie') ?>" data-id="<?= $strategies[$i]['id'];?>" title="Afficher plus de details sur cette ligne">
                                        <i class="ace-icon fa fa-info-circle bigger-150"></i>
                                    </a>&nbsp;
                                        
                                    <a class="green actionsStrategie" href="#" data-url="<?= App::url('ajax.notes.actionStrategie') ?>" data-id="<?= $strategies[$i]['id'];?>">
                                        <i class="ace-icon fa fa-file-signature bigger-130"></i>
                                    </a>&nbsp;
                                    
                                    <a class="green modifierStrategie" href="#" data-url="<?= App::url('ajax.notes.updateStrategie') ?>" data-id="<?= $strategies[$i]['id'];?>" title="Modifier les informations sur cette ligne">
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

<div id="modalAddStrategie" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Nouvelle Strategie
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.notes.addStrategie') ?>" method="POST" id="form-addStrategie">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationStrategie form-control add-tooltip" id="designationStrategie" name="designationStrategie" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Objectifs</label>
                            <input type="text" class="designationObjectifs form-control add-tooltip" id="designationObjectifs" name="designationObjectifs" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">But Visee</label>
                            <input type="text" class="designationButVisee form-control add-tooltip" id="designationButVisee" name="designationButVisee" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
                        </div>
                    </div>
                    
                    <div class="text-capitalize row " >
                        <label for="form-field-8">Description de la strategie</label>

                        <textarea class="form-control decriptionStrategie" id="decriptionStrategie" name="decriptionStrategie"  placeholder="Decription Strategie"></textarea>
                    </div>
                    
                    <div class="text-capitalize row " >
                        <label for="form-field-8">Plan Budgetaire</label>

                        <textarea class="form-control planBudgetaire" id="planBudgetaire" name="planBudgetaire"  placeholder="Plan Budgetaire"></textarea>
                    </div>
                    
                    <div class="text-capitalize row " >
                        <label for="form-field-8">Evaluation</label>

                        <textarea class="form-control evaluationStrat" id="evaluationStrat" name="evaluationStrat"  placeholder="Description"></textarea>
                    </div>
                    
                    <div class="text-capitalize row " >
                        <label for="form-field-8">Plan de communication</label>

                        <textarea class="form-control planCommunication" id="planCommunication" name="planCommunication"  placeholder="Description"></textarea>
                    </div>
                    
                    <div class="text-capitalize row " >
                        <label for="form-field-8">Communiquer le plan</label>

                        <textarea class="form-control communiquerPlan" id="communiquerPlan" name="communiquerPlan"  placeholder="communiquer Plan"></textarea>
                    </div>
					
                    <div class="row connectAgStrategie">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterStrategie">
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

<div id="modal-updateStrategie" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Modifier les informations de la strategie
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerAgStrategie" class="row chargerAgStrategie" style="display:block;">

                </div>
                <div id="loaderAgStrategie" class="panel loaderDetailsStrategie mar-no" style="display:none;">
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

<div id="modal-detailsStrategie" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Afficher les details de la strategie </span>
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerStrategie" class="row chargerDtlsStrategie" style="display:block;">

                </div>
                <div id="loaderStrategie" class="panel loaderDtlsStrategie mar-no" style="display:none;">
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

<div id="modalActionsStrategies" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Actions de la strategie
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.notes.addActionsStrategie ') ?>" method="POST" id="form-addActionsStrategie">
                
                    <div class="row">
                        <div class="col-sm-12">
                            <label for="form-field-8">Ajouter les actions</label>
                            
                            <div class="col-md-offset-10 col-sm-3" style="padding-top: 5px;">
                                <a href="#" role="button" class="ajouterActions green" data-toggle="modal"> <i class="ace-icon fa fa-plus-circle green fa-2x"></i> </a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label for="form-field-8">Liste des articles</label>
                            <input type="hidden" class="listeActionsStrategie form-control add-tooltip" id="listeActionsStrategie" name="titre" >
                            <input type="hidden" class="idStrategie form-control add-tooltip" id="idStrategie" >
                            
                        </div>
                    </div>
                    
                    <div class="row">
                    
                        <div class="col-sm-12 widget-container-col" id="widget-container-col-2">
                            <div class="widget-box widget-color-blue" id="widget-box-2">
                                <div class="widget-header">
                                    <h5 class="widget-title bigger lighter">
                                        <i class="ace-icon fa fa-table"></i>
                                        Liste des Actions
                                    </h5>
                                </div>

                                <div class="widget-body">
                                    <div class="widget-main no-padding">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="thin-border-bottom">
                                                <tr>
                                                    <th>Designation </th>
                                                    <th>Pilote</th>
                                                    <th>Delai</th>
                                                    <th>Debut</th>
                                                    <th>Fin</th>
                                                </tr>
                                            </thead>

                                            <tbody id="tabActionsStrategie">
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.span -->
                    </div>
                    
                    <div class="row connectAddAction">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterAddAction">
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

<div id="modalAjoutAction" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class=" modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Nouvelle Strategie
                </div>
            </div>

            <div class="modal-body">
                <form action="<?= App::url('ajax.notes.addStrategie') ?>" method="POST" id="form-addStrategie">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationAction form-control add-tooltip" id="designationAction" name="designationAction" data-placeholder="Entrer la designation de l'action " title="Entrer la designation de l'action" style="width: 100%;" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Pilote</label>
                            <input type="text" class="piloteAction form-control add-tooltip" id="piloteAction" name="piloteAction" data-placeholder="Entrer le pilote" title="Entrer le pilote de l'action" style="width: 100%;" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Delai</label>
                            <input type="text" class="delaiAction form-control add-tooltip" id="delaiAction" name="delaiAction" data-placeholder="Entrer le delai de l'action" title="Entrer le delai de l'action" style="width: 100%;" required>
                        </div>
                    </div>
					
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Date de debut</label>
                            <input type="date" class="dateDebutAction form-control add-tooltip" id="dateDebutAction" name="dateDebutAction" data-placeholder="Entrer la date de debut" title="Entrer la date de debut" style="width: 100%;" required>
                        </div>
                    </div>
					
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Date de Fin</label>
                            <input type="date" class="dateFinAction form-control add-tooltip" id="dateFinAction" name="dateFinAction" data-placeholder="Entrer la date de fin" title="Entrer la date de fin" style="width: 100%;" required>
                        </div>
                    </div>
					
                    <div class="row connectAgStrategie">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary validerAction">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterStrategie">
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



