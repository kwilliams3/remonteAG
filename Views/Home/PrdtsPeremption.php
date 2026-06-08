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
        LISTE DE TOUS LES ARTICLES AVEC DATE DE PEREMPTION
    </div>
</center>
</br>

<div class="row" style="padding-top: 10px">

        <!-- div.dataTables_borderWrap -->
	
	<!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				 Liste des articles avec date de peremption
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap  [ITMREF_0]
										  ,[DESIGNATION]
										  ,[FAMILLE]
										  ,[LOT_0]
										  ,[STOCK a date]
										  ,[Date_peremption]  -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Code X3</th>
							<th> Designation </th>
							<th> Famille </th>
							<th> Lot </th>
							<th> QTE_STOCK </th>
							<th> Date de peremption </th>
							<th> Champ 1 </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($peremptions)){
								for($i = 0; $i < sizeof($peremptions);$i++){
									?>
									<tr>
									
										<td> <?= $peremptions[$i]['ITMREF_0'] ?> </td>
										<td class="center">
											<?= $peremptions[$i]['DESIGNATION'] ?>
										</td>
										<td> <?= $peremptions[$i]['FAMILLE'] ?> </td>
										<td> <?= $peremptions[$i]['LOT_0'] ?>  </td>
										<td> <?= $peremptions[$i]['STOCK a date'] ?> </td>
										<td> <?= date('d-m-Y',date_timestamp_get($peremptions[$i]['Date_peremption'])) ?>  </td>
										<td> </td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>	
	</div>	




