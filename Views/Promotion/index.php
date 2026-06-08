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
</center>
</br>

    <div class="row" style="padding-top: 10px">

        <!-- div.table-responsive -->
			<div class="row" >
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-3">
						<a href="<?= App::url('promotion.archives') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
					</div>
				</div>
				
			<?php
					
				$privileges = 'Administrateur';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
			?>
				<div class="col-sm-6" style="padding-bottom: 10px;">
					<div class="col-md-offset-9 col-md-3">
						<a href="#" role="button" id="Test" class="ajouterPromotion green btn btn-primary btn-labeled fa fa-plus" data-toggle="modal"> Ajouter </a>
					</div>
				</div>
				
			</div>
				
			<?php
				}
				?>

        <!-- div.dataTables_borderWrap -->
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des promotions
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Date d'entrée</th>
							<th class="center">
								Code Article/Designation/Famille
							</th>
							<th>Numero Promo</th>
							<th>Description</th>
							<th> Date Debut/ Date Fin </th>
							<th> Tarif Actuel/ Tarif Promo </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
			
							if (!empty($promotions)){
								for($i = 0; $i < sizeof($promotions);$i++){
									
										?>
									<tr class=" " >
										<td> <?= date('d-m-Y',date_timestamp_get($promotions[$i]['dateEntree']))?> </td>
										<td class="center">
											<?= $promotions[$i]['codeArticle'].'/'.$promotions[$i]['designation'].'/'.$promotions[$i]['famille'] ?>
										</td>
										<td> <?= $promotions[$i]['numeroPromo']?>  </td>
										<td> <?= $promotions[$i]['description'] ?> </td>
										<td> <?= date('d-m-Y',date_timestamp_get($promotions[$i]['dateDebut'])).'/'.date('d-m-Y',date_timestamp_get($promotions[$i]['dateFin']))  ?>  </td>
										<td> <?= $promotions[$i]['TarifActuel'].'/'.$promotions[$i]['TarifPromo']  ?> </td>
										<td>
											<a class="primary detailsPromo" href="#" data-url="<?= App::url('ajax.promotion.detailsPromotionChantier') ?>" data-id="<?= $promotions[$i]['idPromotion'];?>" title="Afficher plus de details sur cette ligne">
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
	
	
<div id="modal-SearchArticlePromo" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Ajouter un article en rupture
                </div>
            </div>

            <div class="modal-body">
				<form action="<?= App::url('ajax.promotion.searchArticle') ?>" id="form-searchArticlePromo">
					<div class="row">
					<label for="form-field-8">Code Article</label>
					
						<input type="Text" class="form-control" id="articleRup" name="articleRup" placeholder="Entrer le code de l'article" />
						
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
					
					<div class="hidden loaderRegister">
						<center>
							<h2 class="header smaller lighter grey">
								<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
							</h2>
						</center>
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

<div id="modal-DetailsPromo" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Afficher les details de la promotion
                </div>
            </div>

            <div class="modal-body">

                <div id="charger" class="row chargerDetails" style="display:block;">

                </div>
                <div id="loader" class="panel loaderDetails mar-no" style="display:none;">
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
	
<div id="modal-AjouterPromotion" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                   <span class="titleModal"> Ajouter une promotion </span>
                </div>
            </div>

            <div class="modal-body">
                
				<div id="chargerPromo" class="col-md-12 chargerDetailsPromo" style="display:block;">

                </div>
				
            </div>

            <div class="modal-footer no-margin-top"  style=" padding-top: 10px ">
                <button class="btn btn-sm btn-danger pull-right" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i>
                    Close
                </button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<div id="validationPromo" class="modal fade" tabindex="-1">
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

            <div class="modal-body" id="contentValPromo">
                
				
				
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


