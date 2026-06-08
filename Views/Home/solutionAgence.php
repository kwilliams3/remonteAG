<?php
/**
 * Created by PhpStorm.
 * User: Administrateur
 * Date: 22/06/2018
 * Time: 13:01
 */

use Core\Model\App;
use Core\Model\Session;

$params = $_GET;
$param = $_GET;

$auth = App::getDBAuth();

$user = array();

$session = Session::getInstance();
if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
    //var_dump($user);

}else{
    App::redirect(App::url('home.index'));
}

?>

<div class="main-content-inner">

	<div class="row">
		<div class="col-xs-12">
			<h3 class="header smaller lighter blue">Gestion des difficultes</h3>

			<div class="clearfix">
				<div class="pull-right tableTools-container"></div>
			</div>
			<div class="table-header">
				ACTIONS A MENER EN CAS DE NON ATTEINTE DE CHIFFRE
			</div>

			<!-- div.table-responsive -->

			<!-- div.dataTables_borderWrap -->
			<div>
				<table  class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th>TYPE DIFFICULTE</th>
							<th>DESCRIPTION</th>
							<th>PILOTE</th>
							<th>SERVICE</th>
							<th>CONTACT</th>
						</tr>
					</thead>

					<tbody>
						
						<tr>
							<td> PRIX </td>
							<td>Tout article ayant un problème de prix / Toujours préciser Le Code du produit, la  FAMILLE ET LA SOUS FAMILLE</td>
							<td>FABIEN TAMTO</td>
							<td>ACHAT</td>
							<td>699589899</td>
						</tr>
						
						<tr>
							<td>ACHALANDAGE</td>
							<td>Présentation des produits sur les présentoires</td>
							<td>PAUL DJEMBISSI</td>
							<td>ACHAT</td>
							<td>691981071</td>
						</tr>
						
						<tr>
							<td>NON CONFORMITE</td>
							<td>Vice fabrication / Toujours préciser la grande FAMILLE ET LA SOUS FAMILLE</td>
							<td>PAUL DJEMBISSI</td>
							<td>ACHAT</td>
							<td>694870398</td>
						</tr>
						<tr>
							<td>CONTRÔLE EXTERNE</td>
							<td>contrôle du MINCOMMERCE</td>
							<td>KEMOE SERGE</td>
							<td>ADJOINT REX</td>
							<td>690803585</td>
						</tr>
						<tr>
							<td>FAIBLESSE STOCK</td>
							<td>Produits en voie de rupture / Toujours préciser la grande FAMILLE ET LA SOUS FAMILLE  et faire appel au CHEF DE LIGNE</td>
							<td>SECRETAIRE CHEFS DE LIGNE</td>
							<td>COMMERCIAL</td>
							<td> </td>
						</tr>
						<tr>
							<td>Difficlutes des travaux en agences</td>
							<td>Besoins consommables bureautique, Travaux agences</td>
							<td>WOUABE JEAN BERTRAND</td>
							<td>REX</td>
							<td>697089106</td>
						</tr>
						<tr>
							<td>LOGISTIQUE</td>
							<td>Approvisionnement, pannes vehicules</td>
							<td>DZUMAFO CONSTANT</td>
							<td>LOGISTIQUE</td>
							<td>691599743</td>
						</tr>
						<tr>
							<td>INFORMATIQUE</td>
							<td>Toutes les Difficultes informatiques</td>
							<td>PATRICK NDEFFO</td>
							<td>INFORMATIQUE</td>
							<td>690039649</td>
						</tr>
						<tr>
							<td>GESTION STOCK</td>
							<td>les commandes et stocks /approvisionnement avec les fournisseurs locaux</td>
							<td>ALAIN SIMO</td>
							<td>GESTION STOCK</td>
							<td>699911199</td>
						</tr>
						<tr>
							<td>DIFFICULTES CLIENTS</td>
							<td>satisfaction client, objections clients, Plaintes Client / Toujours préciser la  FAMILLE  FOCUS DU CLIENT</td>
							<td>SUPERVISEUR/REGIONAL/RC</td>
							<td>COMMERCIAL</td>
							<td> </td>
						</tr>
						<tr>
							<td>RESSOURCES</td>
							<td>besoin en personnel</td>
							<td>FELIX SIGNE</td>
							<td>RH</td>
							<td>699503296</td>
						</tr>

					</tbody>
				</table>
			</div>
		</div>
	</div>
	
	</div>
	
	
</div><!-- /.ace-settings-container -->

