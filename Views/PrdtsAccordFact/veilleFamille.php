<?php
use Core\Model\App;
use Core\Model\Session;
use Core\Database\Concurrent;

$auth = App::getDBAuth();
$session = Session::getInstance();

$user = $_SESSION['user'];

$dateDebut = '';
$dateFin = '';

if(isset($_SESSION['dateDebut']) && isset($_SESSION['dateFin'])){
    $dateDebut = $_SESSION['dateDebut'];
    $dateFin = $_SESSION['dateFin'];
}

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
		//$user = $user1[0];
		//var_dump ($user);
}else{
    App::redirect(App::url('home.index'));
}
// var_dump ($familles);
?>
<center>
    <div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 50px; ">
		<i class="ace-icon fa fa-refresh green"></i>
        Tableau de veilles par famille de produits et agences </br>
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
		
	<div class="row" style="padding-bottom: 10px;">
		<div class="col-sm-3" style="padding-bottom: 10px;">
			<div class="col-md-3">
				<a href="<?= App::url('veille.index') ?>" role="button" class=" green btn btn-primary btn-labeled fa fa-file-archive-o" data-toggle="modal"> Veilles </a>
			</div>
		</div>
		<form action="<?= App::url('veille.VeillesFamille') ?>" method="POST">
			<div >
				<div class="col-md-3">
					<input type="date" class="dateDebutVeille form-control add-tooltip" id="dateDebutStat" value="<?= date('Y-m-d',date_timestamp_get($dateDebut)) ?>" name="dateDebutVeille" style="width: 100%;" required>
				</div>
				<div class="col-md-3">
					<input type="date" class="dateFinVeille form-control add-tooltip" id="dateFinStat" name="dateFinVeille" value="<?= date('Y-m-d',date_timestamp_get($dateFin)) ?>" style="width: 100%;" required>
				</div>
				<div class="col-md-3">
					<!-- <a href="#" role="button" class="searchKPI1 green btn btn-success btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a> --> 
					 <input type="submit" role="button" class="green btn btn-success btn-labeled fa fa-plus" value="Search">
				</div>
			</div>
		</form>
    </div>
				
		

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Tableau de veilles par famille de produits et agences <?= $dateDebut.'-'.$dateFin ?>
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>
								Famille
							</th>
							<th class="center">
								Agences
							</th>
							<th>
								Nbres
							</th>
							<th class="center">

							</th>
							<th class="center">
								
							</th>
							<th class="center">
								
							</th>
							<th class="center">
								
							</th>
						</tr>
					</thead>

					<tbody>
						
						<?php
						
							if (!empty($veillesFamilles)){
								for($i = 0; $i < sizeof($veillesFamilles);$i++){
									
								?>
								<tr>
								<td> <?= $veillesFamilles[$i]['famille'] ?> </td>
								<td> <?= $veillesFamilles[$i]['agence'] ?>  </td>
								<td> <?= $veillesFamilles[$i]['NB_veille']?> </td>
								<td>  </td>
								<td>  </td>
								<td>  </td>
								<td>  </td>
								</tr>
							
							<?php
						
							} }
							?>
					</tbody>
				</table>
			</div>
		</div>
	</div>







