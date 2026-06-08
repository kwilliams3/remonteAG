<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$params = $_GET;
$param = $_GET;

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
		//$user = $user1[0];
		//var_dump ($user);
}else{
    App::redirect(App::url('home.index'));
}

//var_dump ($articles);
$rupturesAnnule = 0;
$rupturesEnCours = 0;
$rupturesTermine = 0;
?>
<center>
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 130px; ">
         
        Taux de disponibilite des articles </br> 
		
    </div>
</center>
</br>

    <div class="row" style="padding-top: 10px">


        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Taux de disponibilite des articles
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>REFERENCE</th>
							<th class="center">
								DESIGNATION / FAMILLE
							</th>
							<th> Objectif_Mensuel </th>
							<th>objectif_stock</th>
							<th> STOCK_date </th>
							<th> Taux disponibilite </th>
							<th> INTITULE </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($tauxDisponibilites)){
								for($i = 0; $i < sizeof($tauxDisponibilites);$i++){
									
								?>		
								<tr>
										
									<td> <?= $tauxDisponibilites[$i]['REFERENCE'] ?> </td>
										<td class="center">
											<?= $tauxDisponibilites[$i]['DESIGNATION'].'/'.$tauxDisponibilites[$i]['Famille_Fiche_PDG'] ?> 
										</td>
										<td> <?= $tauxDisponibilites[$i]['Objectif_Mensuel'] ?> </td>
										<td> <?= $tauxDisponibilites[$i]['objectif_stock'] ?> </td>
										<td> <?= $tauxDisponibilites[$i]['STOCK_date'] ?> </td>
										<td> <?= $tauxDisponibilites[$i]['Taux disponibilite'] ?> </td>
										<td> <?= $tauxDisponibilites[$i]['INTITULE'] ?> </td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	





