<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

//var_dump ($articles);
?>
<center>
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 50px; ">
         <i class="ace-icon fa fa-refresh green"></i>
        LISTE DE TOUS LES ARTICLES 90 JRS EN AGENCE ET MAGASINS
    </div>
</center>
</br>

<div class="row" style="padding-top: 10px">

	<div class="row" >
		<div class="col-sm-6" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('home.Invendu90JrsMag') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Magasin </a>
			</div>
		</div>

		<div class="col-sm-6" style="padding-bottom: 10px;">
			<div class="col-md-offset-9 col-md-3">
				<a href="<?= App::url('home.Invendu90Jrs') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Agence </a>
			</div>
		</div>
		
	</div>
        <!-- div.dataTables_borderWrap -->
	
	<!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				 Liste des invendus Agence
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Code X3</th>
							<th class="center">
								Code SAGE100
							</th>
							<th> Designation </th>
							<th> Famille </th>
							<th> Site </th>
							<th> QTE_STOCK </th>
							<th> Montant </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($Invendu90Jrs)){
								for($i = 0; $i < sizeof($Invendu90Jrs);$i++){
									?>
									<tr>
									
										<td> <?= $Invendu90Jrs[$i]['CODE_X3'] ?> </td>
										<td class="center">
											<?= $Invendu90Jrs[$i]['CODE_SAGE'] ?>
										</td>
										<td> <?= $Invendu90Jrs[$i]['DESIGNATION'] ?> </td>
										<td> <?= $Invendu90Jrs[$i]['FAMILLE'] ?>  </td>
										<td> <?= $Invendu90Jrs[$i]['SITE'] ?> </td>
										<td> <?= $Invendu90Jrs[$i]['QTE_TT'] ?>  </td>
										<td> <?= $Invendu90Jrs[$i]['MNT'] ?> </td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>	
	</div>	




