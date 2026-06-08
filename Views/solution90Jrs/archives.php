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
<center>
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
						<a href="<?= App::url('solution90Jrs.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
			</div>
				
			
		

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des solution 90 Jrs archives
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Code Article</th>
							<th class="center">
								Designation
							</th>
							<th> Famille </th>
							<th>Solution</th>
							<th> Statut </th>
							<th> </th>
							<th> Actions </th>
						</tr>
					</thead>
					
					<tbody>
					
						<?php
						
							if (!empty($solution90JrsArchives)){
								for($i = 0; $i < sizeof($solution90JrsArchives);$i++){
									?>
									<tr>
									<td> <?= $solution90JrsArchives[$i]['codeArticle'] ?> </td>
										<td class="center">
											<?= $solution90JrsArchives[$i]['designation'] ?> 
										</td>
										<td> <?= $solution90JrsArchives[$i]['famille'] ?> </td>
										<td> <?= substr($solution90JrsArchives[$i]['solution'], 0, 150) ?> ...  </td>
										<td> <?= $solution90JrsArchives[$i]['statut'];?> </td>
										<td>  </td>
										<td>
										
											<a class="primary detailsSolution90" href="#" data-url="<?= App::url('ajax.Solution90Jrs.detailsSolution90') ?>" data-id="<?= $solution90JrsArchives[$i]['idSolution90Jrs'];?>" title="Afficher plus de details sur cette ligne">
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



