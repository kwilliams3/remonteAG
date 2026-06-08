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
<center xmlns="http://www.w3.org/1999/html">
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
					<a href="<?= App::url('arrivage.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Retour </a>
				</div>
			</div>
			
		</div>
				
		

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des articles en arrivages archives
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
							<th> Famille </th>
							<th> Qtite </th>
							<th> Date Probable</th>
							<th> Observations </th>
							<th> Action </th>
						</tr>
					</thead>
					
					<tbody>
					
						<?php
						  
							if (!empty($arrivagesArchives)){
								for($i = 0; $i < sizeof($arrivagesArchives);$i++){
								
									?>
									<tr>
									<td> <?= date('d-m-Y',date_timestamp_get($arrivagesArchives[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $arrivagesArchives[$i]['designation']?> 
										</td>
										<td> <?= $arrivagesArchives[$i]['famille'] ?> </td>
										<td> <?= $arrivagesArchives[$i]['qtite'] ?>  </td>
										<td> <?= date('d-m-Y',date_timestamp_get($arrivagesArchives[$i]['dateProbaleArrivee']))?> </td>
										<td> <?= substr($arrivagesArchives[$i]['observationsAchat'], 0, 35) ?> ... </td>
										

										<td>
											<a class="primary detailsArrivage" href="#" data-url="<?= App::url('ajax.arrivage.detailsArrivage') ?>" data-id="<?= $arrivagesArchives[$i]['idArrivage'];?>" title="Afficher plus de details sur cette ligne">
													<i class="ace-icon fa fa-info-circle bigger-150"></i>
												</a>&nbsp;
										</td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	
<div id="modal-DetailsArrivage" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    <span class="titleModal">Afficher les details l'article en arrivage</span>
                </div>
            </div>

            <div class="modal-body">

                <div id="chargerArrivage" class="row chargerDetailsArrivage" style="display:block;">

                </div>
                <div id="loaderArrivage" class="panel loaderDetailsArrivage mar-no" style="display:none;">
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


