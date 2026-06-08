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
        LISTE DE TOUS LES CARREAUX
    </div>
</center>
</br>
        <!-- div.dataTables_borderWrap -->
		
		<div>
			<div class="row">
				<div class="col-sm-6">
					
				</div>
				
				<div class="col-sm-6">
					<label for="form-field-select-1">Selection de l'agence</label>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-3">
					<div class="col-sm-3" style="padding-bottom: 10px;">
						<div class="col-md-3">
							<a href="<?= App::url('home.archivesPlaques') ?>" role="button" class=" green btn btn-danger btn-labeled fa fa-file-archive-o" data-toggle="modal"> Archives </a>
						</div>
					</div>
				</div>
				<div class="col-sm-3">
					
				</div>
				<form action="<?= App::url('ajax.home.searchAgenceArchives') ?>" id="form-searchAgenceArchives">
					<div class="col-sm-3">
							<select class="form-control selectAg" id="form-field-select-1">
							
							<?php
								  
								if (!empty($agences)){
									for($i = 0; $i < sizeof($agences);$i++){
										if($agences[$i]['id'] == $agence['id']){
							?>
								<option value="<?= $agences[$i]['id'] ?>" selected><?= $agences[$i]['designation'] ?></option>
								
							<?php
									}else{
								?>	

									<option value="<?= $agences[$i]['id'] ?>"><?= $agences[$i]['designation'] ?></option>
										
							<?php			
									}		
								}		
							}		
							?>	
							</select>
					</div>
					<div class="col-sm-3">
						<button type="submit" class="btn btn-primary btn-block btn-labeled">Search</button>
					</div>
				</form>
			</div>
		</div>
		
		<div class="col-xs-12">
			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				Liste des carreaux pour l'agence <?= $agence['designation'] ?>
			</div>
		
			<div>
				<table id="dynamic-table" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>Code SAGE X3</th>
							<th class="center">
								Designation
							</th>
							<th> Famille </th>
							<th> Champs 1 </th>
							<th> Champs 2 </th>
							<th> Champs 3 </th>
							<th> Action </th>
						</tr>
					</thead>

					<tbody>
					
						<?php
						  
							if (!empty($plaques)){
								for($i = 0; $i < sizeof($plaques);$i++){
										
									?>
									<td> <?= $plaques[$i]['codeArticle'] ?> </td>
										<td class="center">
											<?= $plaques[$i]['designation'] ?> 
										</td>
										<td> <?= $plaques[$i]['famille'] ?> </td>
										<td>  </td>
										<td>  </td>
										<td>  </td>
										<td> 
											<?php
				
											$privileges = 'Administrateur';
											if(in_array($user['privilege'] ,explode(',',$privileges))) {
												?>
													<a class="green miseJourPlaques" href="#" data-url="<?= App::url('ajax.home.miseJourPlaques') ?>" data-article="<?= $plaques[$i]['CODE_X3'];?>" data-designation="<?= $plaques[$i]['DESIGNATION'];?>" data-famille="<?= $plaques[$i]['FAMILLE'];?>" data-agence="<?= $agence['id'];?>" title="Apporter des observations sur cette ligne " disabled >
														<i class="ace-icon fa fa-file-signature bigger-150"></i>
													</a>&nbsp;
												<?php
												}
												?>
										</td>
									</tr>
								<?php } } ?>
					</tbody>
				</table>
			</div>
		</div>

<div id="validationPlaques" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header no-padding">
                <div class="table-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        <span class="white">&times;</span>
                    </button>
                    Faire la validation de plaques
                </div>
            </div>

            <div class="modal-body" id="contentPlaques">
                
				
				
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