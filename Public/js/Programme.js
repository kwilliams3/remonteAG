/**
 * Created by hp on 15/08/2017.
 */

jQuery(function($) {
	
    $( "#form-AddIncidents" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc rupture
		
        var codeArtRup1 = $('#codeArtRup1').val();
		var designationArtRup1 = $('#designationArtRup1').val();
		// champ 2
		var codeArtRup2 = $('#codeArtRup2').val();
		var designationArtRup2 = $('#designationArtRup2').val();
		// champ 3
		var codeArtRup3 = $('#codeArtRup3').val();
		var designationArtRup3 = $('#designationArtRup3').val();
		
		// les informations pour le bloc prospêction
		// champ 1
		var pbProspection1 = $('#pbProspection1').val();
		var actionProspection1 = $('#actionProspection1').val();
		var serviceProsp1 = $('#serviceProsp1').val();
		var numDSProsp1 = $('#numDSProsp1').val();
		var delaiProsp1 = $('#delaiProsp1').val();
		// champ 2
		var pbProspection2 = $('#pbProspection2').val();
		var actionProspection2 = $('#actionProspection2').val();
		var serviceProsp2 = $('#serviceProsp2').val();
		var numDSProsp2 = $('#numDSProsp2').val();
		var delaiProsp2 = $('#delaiProsp2').val();
		// champ 3
		var pbProspection3 = $('#pbProspection3').val();
		var actionProspection3 = $('#actionProspection3').val();
		var serviceProsp3 = $('#serviceProsp3').val();
		var numDSProsp3 = $('#numDSProsp3').val();
		var delaiProsp3 = $('#delaiProsp3').val();
		
		// les informations pour le bloc Commercialisation
		// champ 1
		var codeArtComm1 = $('#codeArtComm1').val();
		var designationArtComm1 = $('#designationArtComm1').val();
		var qtiteComm1 = $('#qtiteComm1').val();
		var constatComm1 = $('#constatComm1').val();
		var recommendationComm1 = $('#recommendationComm1').val();
		// champ 2
		var codeArtComm2 = $('#codeArtComm2').val();
		var designationArtComm2 = $('#designationArtComm2').val();
		var qtiteComm2 = $('#qtiteComm2').val();
		var constatComm2 = $('#constatComm2').val();
		var recommendationComm2 = $('#recommendationComm2').val();
		// champ 3
		var codeArtComm3 = $('#codeArtComm3').val();
		var designationArtComm3 = $('#designationArtComm3').val();
		var qtiteComm3 = $('#qtiteComm3').val();
		var constatComm3 = $('#constatComm3').val();
		var recommendationComm3 = $('#recommendationComm3').val();
		
		// Les informations pour le bloc des promotion et chantiers
		// champ 1
		var Rubrique1 = $('#Rubrique1').val();
		var constatRubrique1 = $('#constatRubrique1').val();
		var recommendationRubrique1 = $('#recommendationRubrique1').val();
		// champ 2
		var Rubrique2 = $('#Rubrique2').val();
		var constatRubrique2 = $('#constatRubrique2').val();
		var recommendationRubrique2 = $('#recommendationRubrique2').val();
		// champ 3
		var Rubrique3 = $('#Rubrique3').val();
		var constatRubrique3 = $('#constatRubrique3').val();
		var recommendationRubrique3 = $('#recommendationRubrique3').val();
		
		// Les informations pour le bloc du Tableau de veille
		// champ 1
		var codeArtVeil1 = $('#codeArtVeil1').val();
		var designationArtVeil1 = $('#designationArtVeil1').val();
		var prixVeil1 = $('#prixVeil1').val();
		var CategorieVeil1 = $('#CategorieVeil1').val();
		var prixConCurrentVeil11 = $('#prixConCurrentVeil11').val();
		var prixConCurrentVeil21 = $('#prixConCurrentVeil21').val();
		// champ 2
		var codeArtVeil2 = $('#codeArtVeil2').val();
		var designationArtVeil2 = $('#designationArtVeil2').val();
		var CategorieVeil2 = $('#CategorieVeil1').val();
		var prixVeil2 = $('#prixVeil2').val();
		var prixConCurrentVeil12 = $('#prixConCurrentVeil12').val();
		var prixConCurrentVeil22 = $('#prixConCurrentVeil22').val();
		// champ 3
		var codeArtVeil3 = $('#codeArtVeil3').val();
		var designationArtVeil3 = $('#designationArtVeil3').val();
		var prixVeil3 = $('#prixVeil3').val();
		var CategorieVeil3 = $('#CategorieVeil3').val();
		var prixConCurrentVeil13 = $('#prixConCurrentVeil13').val();
		var prixConCurrentVeil23 = $('#prixConCurrentVeil23').val();
		
		// Les informations pour le bloc des prdts en difficultes
		// champ 1
		var codeArtPrdtsDiff1 = $('#codeArtPrdtsDiff1').val();
		var designationArtPrdtsDiff1 = $('#designationArtPrdtsDiff1').val();
		var stockPrdtsDiff1 = $('#stockPrdtsDiff1').val();
		// champ 2
		var codeArtPrdtsDiff2 = $('#codeArtPrdtsDiff2').val();
		var designationArtPrdtsDiff2 = $('#designationArtPrdtsDiff2').val();
		var stockPrdtsDiff2 = $('#stockPrdtsDiff2').val();
		// champ 3
		var codeArtPrdtsDiff3 = $('#codeArtPrdtsDiff3').val();
		var designationArtPrdtsDiff3 = $('#designationArtPrdtsDiff3').val();
		var stockPrdtsDiff3 = $('#stockPrdtsDiff3').val();
		
		// les informations pour le bloc autres incidents
		// champ 1
		var pbAutreInc1 = $('#pbAutreInc1').val();
		var actionAutreInc1 = $('#actionAutreInc1').val();
		var serviceAutreInc1 = $('#serviceAutreInc1').val();
		var numDSAutreInc1 = $('#numDSAutreInc1').val();
		var delaiAutreInc1 = $('#delaiAutreInc1').val();
		var observationAutreInc1 = $('#observationAutreInc1').val();
		// champ 3
		var pbAutreInc2 = $('#pbAutreInc2').val();
		var actionAutreInc2 = $('#actionAutreInc2').val();
		var serviceAutreInc2 = $('#serviceAutreInc2').val();
		var numDSAutreInc2 = $('#numDSAutreInc2').val();
		var delaiAutreInc2 = $('#delaiAutreInc2').val();
		var observationAutreInc2 = $('#observationAutreInc2').val();
		// champ 3
		var pbAutreInc3 = $('#pbAutreInc3').val();
		var actionAutreInc3 = $('#actionAutreInc3').val();
		var serviceAutreInc3 = $('#serviceAutreInc3').val();
		var numDSAutreInc3 = $('#numDSAutreInc3').val();
		var delaiAutreInc3 = $('#delaiAutreInc3').val();
		var observationAutreInc3 = $('#observationAutreInc3').val();
		
		// les informations pour le bloc retours fournisseurs
		// champ 1
		var familleRetour1 = $('#familleRetour1').val();
		var codeArtfamilleRetour1 = $('#codeArtfamilleRetour1').val();
		var designationRetour1 = $('#designationRetour1').val();
		var qtiteRetour1 = $('#qtiteRetour1').val();
		// champ 3
		var familleRetour2 = $('#familleRetour2').val();
		var codeArtfamilleRetour2 = $('#codeArtfamilleRetour2').val();
		var designationRetour2 = $('#designationRetour2').val();
		var qtiteRetour2 = $('#qtiteRetour2').val();
		// champ 3
		var familleRetour3 = $('#familleRetour3').val();
		var codeArtfamilleRetour3 = $('#codeArtfamilleRetour3').val();
		var designationRetour3 = $('#designationRetour3').val();
		var qtiteRetour3 = $('#qtiteRetour3').val();
		
		var url = $(this).attr('action');
			$.ajax({
				type: 'post',
				url:  url,
				data: 'codeArtRup1='+codeArtRup1+'&designationArtRup1='+designationArtRup1+
						'&codeArtRup2='+codeArtRup2+'&designationArtRup2='+designationArtRup2+
						'&codeArtRup3='+codeArtRup3+'&designationArtRup3='+designationArtRup3+
						'&familleRetour1='+familleRetour1+'&codeArtfamilleRetour1='+codeArtfamilleRetour1+'&designationRetour1='+designationRetour1+'&qtiteRetour1='+qtiteRetour1+
						'&familleRetour2='+familleRetour2+'&codeArtfamilleRetour2='+codeArtfamilleRetour2+'&designationRetour2='+designationRetour2+'&qtiteRetour2='+qtiteRetour2+
						'&familleRetour3='+familleRetour3+'&codeArtfamilleRetour3='+codeArtfamilleRetour3+'&designationRetour3='+designationRetour3+'&qtiteRetour3='+qtiteRetour3+
						'&pbProspection1='+pbProspection1+'&actionProspection1='+actionProspection1+'&serviceProsp1='+serviceProsp1+'&numDSProsp1='+numDSProsp1+'&delaiProsp1='+delaiProsp1+
						'&pbProspection2='+pbProspection2+'&actionProspection2='+actionProspection2+'&serviceProsp2='+serviceProsp2+'&numDSProsp2='+numDSProsp2+'&delaiProsp2='+delaiProsp2+
						'&pbProspection3='+pbProspection3+'&actionProspection3='+actionProspection3+'&serviceProsp3='+serviceProsp2+'&numDSProsp3='+numDSProsp3+'&delaiProsp3='+delaiProsp3+
						'&codeArtComm1='+codeArtComm1+'&designationArtComm1='+designationArtComm1+'&qtiteComm1='+qtiteComm1+'&constatComm1='+constatComm1+'&recommendationComm1='+recommendationComm1+
						'&codeArtComm2='+codeArtComm2+'&designationArtComm2='+designationArtComm2+'&qtiteComm2='+qtiteComm2+'&constatComm2='+constatComm2+'&recommendationComm2='+recommendationComm2+
						'&codeArtComm3='+codeArtComm3+'&designationArtComm3='+designationArtComm3+'&qtiteComm3='+qtiteComm3+'&constatComm3='+constatComm3+'&recommendationComm3='+recommendationComm3+
						'&Rubrique1='+Rubrique1+'&constatRubrique1='+constatRubrique1+'&recommendationRubrique1='+recommendationRubrique1+
						'&Rubrique2='+Rubrique2+'&constatRubrique2='+constatRubrique2+'&recommendationRubrique2='+recommendationRubrique2+
						'&Rubrique3='+Rubrique3+'&constatRubrique3='+constatRubrique3+'&recommendationRubrique3='+recommendationRubrique3+
						'&codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&prixConCurrentVeil11='+prixConCurrentVeil11+'&prixConCurrentVeil21='+prixConCurrentVeil21+
						'&codeArtVeil2='+codeArtVeil2+'&designationArtVeil2='+designationArtVeil2+'&CategorieVeil2='+CategorieVeil2+'&prixVeil2='+prixVeil2+'&prixConCurrentVeil12='+prixConCurrentVeil12+'&prixConCurrentVeil22='+prixConCurrentVeil22+
						'&codeArtVeil3='+codeArtVeil3+'&designationArtVeil3='+designationArtVeil3+'&CategorieVeil3='+CategorieVeil3+'&prixVeil3='+prixVeil3+'&prixConCurrentVeil13='+prixConCurrentVeil13+'&prixConCurrentVeil23='+prixConCurrentVeil23+
						'&codeArtPrdtsDiff1='+codeArtPrdtsDiff1+'&designationArtPrdtsDiff1='+designationArtPrdtsDiff1+'&stockPrdtsDiff1='+stockPrdtsDiff1+
						'&codeArtPrdtsDiff2='+codeArtPrdtsDiff2+'&designationArtPrdtsDiff2='+designationArtPrdtsDiff2+'&stockPrdtsDiff2='+stockPrdtsDiff2+
						'&codeArtPrdtsDiff3='+codeArtPrdtsDiff3+'&designationArtPrdtsDiff3='+designationArtPrdtsDiff3+'&stockPrdtsDiff3='+stockPrdtsDiff3+
						'&pbAutreInc1='+pbAutreInc1+'&actionAutreInc1='+actionAutreInc1+'&serviceAutreInc1='+serviceAutreInc1+'&numDSAutreInc1='+numDSAutreInc1+'&delaiAutreInc1='+delaiAutreInc1+'&observationAutreInc1='+observationAutreInc1+
						'&pbAutreInc2='+pbAutreInc2+'&actionAutreInc2='+actionAutreInc2+'&serviceAutreInc2='+serviceAutreInc2+'&numDSAutreInc2='+numDSAutreInc2+'&delaiAutreInc2='+delaiAutreInc2+'&observationAutreInc2='+observationAutreInc2+
						'&pbAutreInc3='+pbAutreInc3+'&actionAutreInc3='+actionAutreInc3+'&serviceAutreInc3='+serviceAutreInc3+'&numDSAutreInc3='+numDSAutreInc3+'&delaiAutreInc3='+delaiAutreInc3+'&observationAutreInc3='+observationAutreInc3,
				datatype: 'json',
				
				beforeSend: function () {
						$('.loaderRegisterAdm').removeClass('hidden');
						$('.connectRegisterAdm').addClass('hidden');
						
						// les informations pour le bloc rupture
						// champ 1
						/* document.getElementById('codeArtRup1').disabled = true;
						document.getElementById('designationArtRup1').disabled = true;
						// champ 2
						document.getElementById('codeArtRup2').disabled = true;
						document.getElementById('designationArtRup2').disabled = true;
						// champ 3
						document.getElementById('codeArtRup3').disabled = true;
						document.getElementById('designationArtRup3').disabled = true;
						
						// les informations pour le bloc prospêction
						// champ 1
						document.getElementById('pbProspection1').disabled = true;
						document.getElementById('actionProspection1').disabled = true;
						document.getElementById('serviceProsp1').disabled = true;
						document.getElementById('numDSProsp1').disabled = true;
						document.getElementById('delaiProsp1').disabled = true;
						// champ 2
						document.getElementById('pbProspection2').disabled = true;
						document.getElementById('actionProspection2').disabled = true;
						document.getElementById('serviceProsp2').disabled = true;
						document.getElementById('numDSProsp2').disabled = true;
						document.getElementById('delaiProsp2').disabled = true;
						// champ 3
						document.getElementById('pbProspection3').disabled = true;
						document.getElementById('actionProspection3').disabled = true;
						document.getElementById('serviceProsp3').disabled = true;
						document.getElementById('numDSProsp3').disabled = true;
						document.getElementById('delaiProsp3').disabled = true;
						
						// les informations pour le bloc Commercialisation
						// champ 1
						document.getElementById('codeArtComm1').disabled = true;
						document.getElementById('designationArtComm1').disabled = true;
						document.getElementById('qtiteComm1').disabled = true;
						document.getElementById('constatComm1').disabled = true;
						document.getElementById('recommendationComm1').disabled = true;
						// champ 2
						document.getElementById('codeArtComm2').disabled = true;
						document.getElementById('designationArtComm2').disabled = true;
						document.getElementById('qtiteComm2').disabled = true;
						document.getElementById('constatComm2').disabled = true;
						document.getElementById('recommendationComm2').disabled = true;
						// champ 3
						document.getElementById('codeArtComm3').disabled = true;
						document.getElementById('designationArtComm3').disabled = true;
						document.getElementById('qtiteComm3').disabled = true;
						document.getElementById('constatComm3').disabled = true;
						document.getElementById('recommendationComm3').disabled = true;
						
						// Les informations pour le bloc des promotion et chantiers
						// champ 1
						document.getElementById('Rubrique1').disabled = true;
						document.getElementById('qtiteRubrique1').disabled = true;
						document.getElementById('constatRubrique1').disabled = true;
						// champ 2
						document.getElementById('Rubrique2').disabled = true;
						document.getElementById('qtiteRubrique2').disabled = true;
						document.getElementById('constatRubrique2').disabled = true;
						// champ 3
						document.getElementById('Rubrique3').disabled = true;
						document.getElementById('qtiteRubrique3').disabled = true;
						document.getElementById('constatRubrique3').disabled = true;
						
						// Les informations pour le bloc du Tableau de veille
						// champ 1
						document.getElementById('codeArtVeil1').disabled = true;
						document.getElementById('designationArtVeil1').disabled = true;
						document.getElementById('prixVeil1').disabled = true;
						document.getElementById('prixConCurrentVeil11').disabled = true;
						document.getElementById('prixConCurrentVeil21').disabled = true;
						// champ 2
						document.getElementById('codeArtVeil2').disabled = true;
						document.getElementById('designationArtVeil2').disabled = true;
						document.getElementById('prixVeil2').disabled = true;
						document.getElementById('prixConCurrentVeil12').disabled = true;
						document.getElementById('prixConCurrentVeil22').disabled = true;
						// champ 3
						document.getElementById('codeArtVeil3').disabled = true;
						document.getElementById('designationArtVeil3').disabled = true;
						document.getElementById('prixVeil3').disabled = true;
						document.getElementById('prixConCurrentVeil13').disabled = true;
						document.getElementById('prixConCurrentVeil23').disabled = true;
						
						// Les informations pour le bloc des prdts en difficultes
						// champ 1
						document.getElementById('codeArtPrdtsDiff1').disabled = true;
						document.getElementById('designationArtPrdtsDiff1').disabled = true;
						document.getElementById('stockPrdtsDiff1').disabled = true;
						// champ 2
						document.getElementById('codeArtPrdtsDiff2').disabled = true;
						document.getElementById('designationArtPrdtsDiff2').disabled = true;
						document.getElementById('stockPrdtsDiff2').disabled = true;
						// champ 3
						document.getElementById('codeArtPrdtsDiff3').disabled = true;
						document.getElementById('designationArtPrdtsDiff3').disabled = true;
						document.getElementById('stockPrdtsDiff3').disabled = true;
						
						// les informations pour le bloc autres incidents
						// champ 3
						document.getElementById('pbAutreInc1').disabled = true;
						document.getElementById('actionAutreInc1').disabled = true;
						document.getElementById('serviceAutreInc1').disabled = true;
						document.getElementById('numDSAutreInc1').disabled = true;
						document.getElementById('delaiAutreInc1').disabled = true;
						document.getElementById('observationAutreInc1').disabled = true;
						// champ 3
						document.getElementById('pbAutreInc2').disabled = true;
						document.getElementById('actionAutreInc2').disabled = true;
						document.getElementById('serviceAutreInc2').disabled = true;
						document.getElementById('numDSAutreInc2').disabled = true;
						document.getElementById('delaiAutreInc2').disabled = true;
						document.getElementById('observationAutreInc2').disabled = true;
						// champ 3
						document.getElementById('pbAutreInc3').disabled = true;
						document.getElementById('actionAutreInc3').disabled = true;
						document.getElementById('serviceAutreInc3').disabled = true;
						document.getElementById('numDSAutreInc3').disabled = true;
						document.getElementById('delaiAutreInc3').disabled = true;
						document.getElementById('observationAutreInc3').disabled = true; */
					},
					
				success: function (json) {
					if (json.statuts == 0){
						alert(json.mes);
						window.location.reload();
					}else{
						alert(json.mes);
					}
				},
				
				complete: function () {
						$('.connectRegisterAdm').removeClass('hidden');
						$('.loaderRegisterAdm').addClass('hidden');
						
						/* les informations pour le bloc rupture
						// champ 1
						document.getElementById('codeArtRup1').value = "";
						document.getElementById('designationArtRup1').value = "";
						// champ 2
						document.getElementById('codeArtRup2').value = "";
						document.getElementById('designationArtRup2').value = "";
						// champ 3
						document.getElementById('codeArtRup3').value = "";
						document.getElementById('designationArtRup3').value = "";
						
						// les informations pour le bloc prospêction
						// champ 1
						document.getElementById('pbProspection1').value = "";
						document.getElementById('actionProspection1').value = "";
						document.getElementById('serviceProsp1').value = "";
						document.getElementById('numDSProsp1').value = "";
						document.getElementById('delaiProsp1').value = "";
						// champ 2
						document.getElementById('pbProspection2').value = "";
						document.getElementById('actionProspection2').value = "";
						document.getElementById('serviceProsp2').value = "";
						document.getElementById('numDSProsp2').value = "";
						document.getElementById('delaiProsp2').value = "";
						// champ 3
						document.getElementById('pbProspection3').value = "";
						document.getElementById('actionProspection3').value = "";
						document.getElementById('serviceProsp3').value = "";
						document.getElementById('numDSProsp3').value = "";
						document.getElementById('delaiProsp3').value = "";
						
						// les informations pour le bloc Commercialisation
						// champ 1
						document.getElementById('codeArtComm1').value = "";
						document.getElementById('designationArtComm1').value = "";
						document.getElementById('qtiteComm1').value = "";
						document.getElementById('constatComm1').value = "";
						document.getElementById('recommendationComm1').value = "";
						// champ 2
						document.getElementById('codeArtComm2').value = "";
						document.getElementById('designationArtComm2').value = "";
						document.getElementById('qtiteComm2').value = "";
						document.getElementById('constatComm2').value = "";
						document.getElementById('recommendationComm2').value = "";
						// champ 3
						document.getElementById('codeArtComm3').value = "";
						document.getElementById('designationArtComm3').value = "";
						document.getElementById('qtiteComm3').value = "";
						document.getElementById('constatComm3').value = "";
						document.getElementById('recommendationComm3').value = "";
						
						// Les informations pour le bloc des promotion et chantiers
						// champ 1
						document.getElementById('Rubrique1').value = "";
						document.getElementById('qtiteRubrique1').value = "";
						document.getElementById('constatRubrique1').value = "";
						// champ 2
						document.getElementById('Rubrique2').value = "";
						document.getElementById('qtiteRubrique2').value = "";
						document.getElementById('constatRubrique2').value = "";
						// champ 3
						document.getElementById('Rubrique3').value = "";
						document.getElementById('qtiteRubrique3').value = "";
						document.getElementById('constatRubrique3').value = "";
						
						// Les informations pour le bloc du Tableau de veille
						// champ 1
						document.getElementById('codeArtVeil1').value = "";
						document.getElementById('designationArtVeil1').value = "";
						document.getElementById('prixVeil1').value = "";
						document.getElementById('prixConCurrentVeil11').value = "";
						document.getElementById('prixConCurrentVeil21').value = "";
						// champ 2
						document.getElementById('codeArtVeil2').value = "";
						document.getElementById('designationArtVeil2').value = "";
						document.getElementById('prixVeil2').value = "";
						document.getElementById('prixConCurrentVeil12').value = "";
						document.getElementById('prixConCurrentVeil22').value = "";
						// champ 3
						document.getElementById('codeArtVeil3').value = "";
						document.getElementById('designationArtVeil3').value = "";
						document.getElementById('prixVeil3').value = "";
						document.getElementById('prixConCurrentVeil13').value = "";
						document.getElementById('prixConCurrentVeil23').value = "";
						
						// Les informations pour le bloc des prdts en difficultes
						// champ 1
						document.getElementById('codeArtPrdtsDiff1').value = "";
						document.getElementById('designationArtPrdtsDiff1').value = "";
						document.getElementById('stockPrdtsDiff1').value = "";
						// champ 2
						document.getElementById('codeArtPrdtsDiff2').value = "";
						document.getElementById('designationArtPrdtsDiff2').value = "";
						document.getElementById('stockPrdtsDiff2').value = "";
						// champ 3
						document.getElementById('codeArtPrdtsDiff3').value = "";
						document.getElementById('designationArtPrdtsDiff3').value = "";
						document.getElementById('stockPrdtsDiff3').value = "";
						
						// les informations pour le bloc autres incidents
						// champ 3
						document.getElementById('pbAutreInc1').value = "";
						document.getElementById('actionAutreInc1').value = "";
						document.getElementById('serviceAutreInc1').value = "";
						document.getElementById('numDSAutreInc1').value = "";
						document.getElementById('delaiAutreInc1').value = "";
						document.getElementById('observationAutreInc1').value = "";
						// champ 3
						document.getElementById('pbAutreInc2').value = "";
						document.getElementById('actionAutreInc2').value = "";
						document.getElementById('serviceAutreInc2').value = "";
						document.getElementById('numDSAutreInc2').value = "";
						document.getElementById('delaiAutreInc2').value = "";
						document.getElementById('observationAutreInc2').value = "";
						// champ 3
						document.getElementById('pbAutreInc3').value = "";
						document.getElementById('actionAutreInc3').value = "";
						document.getElementById('serviceAutreInc3').value = "";
						document.getElementById('numDSAutreInc3').value = "";
						document.getElementById('delaiAutreInc3').value = "";
						document.getElementById('observationAutreInc3').value = ""; */
					},
					
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
        
    });
	
		// pour la rupture
	$( ".detailsRupture" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsRupture').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour la promotion
	$( ".detailsPromo" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPromo').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
		// pour la prospection
	$( ".detailProspection" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsProspection').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourProspectionAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$(".titleModal").text('Faire la mise a jour sur la prospection ');
			
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsProspection').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour la veille
	$( ".detailsVeille" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsVeille').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour la commercialisation
	$( ".detailsCommercialisation" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsCommercialisation').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour la Promotion chantiers
	$( ".detailsPromotionChantier" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPromotionChantier').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour la Autres incidents
	$( ".detailsAutresIncident" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsAutresIncident').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour les retours fournisseurs
	$( ".detailRetourFournisseur" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
				
			$(".titleModal").text('Afficher les details du retour: '+article+' de l\'agence ' +agence);
				
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailRetourFournisseur').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour les retours fournisseurs
	$( ".miseJourRetoursAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire la mise a jour du retour: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailRetourFournisseur').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour les prdts diff
	$( ".detailsPrdtsDiff" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
				
			$(".titleModal").text('Afficher les details du produit en diff: '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPrdtsDiff').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour les ruptures
		$( ".miseJourRupture" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire la mise a jour cote Achat: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourRupture').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourRupture').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		// Pour les ruptures gesnat
		$( ".miseJourRuptureStock" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire la mise a jour cote Gestion Stock: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourRupture').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourRupture').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		// Pour les ruptures ChefLigne
		$( ".miseJourRuptureChefLigne" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire la mise a jour cote chef ligne: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourRupture').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourRupture').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( ".statutRupture" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var agence = $(this).data('agence');
			var	codeArticle = $(this).data('article');
				
			$(".titleModal").text('Changer le statut de la rupture: '+codeArticle+' de l\'agence ' +agence);
			
			$('#modalStatutRupture').modal();

			$('.idRupture').val(id);

		});
		
		$( ".statutAgenceRupture" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var agence = $(this).data('agence');
			var	codeArticle = $(this).data('article');
				
			$(".titleModal").text('Annulation de la rupture: '+codeArticle+' de l\'agence ' +agence);
			
			$('#modalStatutAnnuleRupture').modal();

			$('.idRupture').val(id);

		});
		
		$( "#btnEnCoursRup" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRupture").val();
			var url = "index.php?p=ajax.ruptures.statutRupture";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineRup" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRupture").val();
			var url = "index.php?p=ajax.ruptures.statutRupture";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleRup" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRupture").val();
			var url = "index.php?p=ajax.ruptures.statutRupture";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		/*$( "#form-EditObservation" ).on("submit", function(e) {
			e.preventDefault();

				var id = $("#idRupture").val();
				var url = $(this).attr("action");
				var bonCde = $(".bonCde").val();
				var dateProvisoire = $(".dateProvisoire").val();
				var obsRupture = $(".obsRupture").val();

				if (id != " " && url != " " && obsRupture != " "){

					$.ajax({
						type: "post",
						url: url,
						data: "id="+id+"&bonCde="+bonCde+"&dateProvisoire="+dateProvisoire+"&obsRupture="+obsRupture,
						datatype: "json",
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert("erreur : "+errorThrown);
						}
					});
				}else{
					alert("Veuillez remplir tous les champs");
				}
		 });
		
		$( "#form-miseJourRupture" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idRupture").val();
        var obsRupture = $(".obsRupture").val();
        var bonCde = $(".bonCde").val();
        var dateProvisoire = $(".dateProvisoire").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsRupture="+obsRupture+"&bonCde="+bonCde+"&dateProvisoire="+dateProvisoire,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    });*/
	
	// pour les propection
		$( ".miseJourProspection" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$(".titleModal").text('Faire la mise a jour cote chef ligne/Commercial ');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourProspection').modal();
							document.getElementById("chargerPros").style.display = "none";
							document.getElementById("loaderPros").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsPros').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourProspection').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerPros").style.display = "block";
							document.getElementById("loaderPros").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		// pour les propection pour les chef de lignes et le commercial
		
		$( ".miseJourProspectionSup" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$(".titleModal").text('Faire la mise a jour cote Superviseur ');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourProspection').modal();
							document.getElementById("chargerPros").style.display = "none";
							document.getElementById("loaderPros").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsPros').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourProspection').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerPros").style.display = "block";
							document.getElementById("loaderPros").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
	
	$( ".statutAgenceProsp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutAnnuleProspection').modal();

			$('.idProspection').val(id);

		});
	
	$( ".statutProspection" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutProspection').modal();

			$('.idProspection').val(id);

		});
	
	$( "#btnEnCoursProsp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspection").val();
			var url = "index.php?p=ajax.prospection.statutProspection";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineProsp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspection").val();
			var url = "index.php?p=ajax.prospection.statutProspection";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleProsp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspection").val();
			var url = "index.php?p=ajax.prospection.statutProspection";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	
	// pour les veille
		$( ".miseJourVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourVeilleAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				
				$(".titleModal").text('Faire la mise a jour de la vielle: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( "#form-miseJourVeille" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idVeille").val();
        var obsVeille = $(".obsVeille").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsVeille="+obsVeille,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    });
	
	$( ".statutVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var	article = $(this).data('article');
			var	agence = $(this).data('agence');
				
				
			$(".titleModal").text('Changer le statut de la Veille: '+article+' de l\'agence ' +agence);
			$('#modalStatutVeille').modal();

			$('.idVeille').val(id);

		});
	
	$( ".statutAgenceVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var	article = $(this).data('article');
			var	agence = $(this).data('agence');
				
				
			$(".titleModal").text('Annulation de la Veille: '+article+' de l\'agence ' +agence);
			$('#modalStatutAnnuleVeille').modal();

			$('.idVeille').val(id);

		});
	
	$( "#btnEnCoursVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille").val();
			var url = "index.php?p=ajax.veille.statutVeille";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille").val();
			var url = "index.php?p=ajax.veille.statutVeille";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille").val();
			var url = "index.php?p=ajax.veille.statutVeille";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	
	// pour les Commercialisation
		$( ".miseJourCommercialisation" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				$(".titleModal").text('Faire des observations du cote commercial: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourCommercialisation').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourCommercialisation').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}
			});
			
			$( ".miseJourCommAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				$(".titleModal").text('Faire des modifications cote agence: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourCommercialisation').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourCommercialisation').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}
			});
		
	
	$( ".statutCommercialisation" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Changer le statut de la commercialisation: '+article+' de l\'agence ' +agence);
			$('#modalStatutCommercialisation').modal();

			$('.idCommercialisation').val(id);

		});
	
	$( ".statutAgenceComm" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Annulation de la commercialisation: '+article+' de l\'agence ' +agence);
			$('#modalStatutAgenceCommercialisation').modal();

			$('.idCommercialisation').val(id);

		});
	
	$( "#btnEnCoursComm" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idCommercialisation").val();
			var url = "index.php?p=ajax.commercialisation.statutCommercialisation";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineComm" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idCommercialisation").val();
			var url = "index.php?p=ajax.commercialisation.statutCommercialisation";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleComm" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idCommercialisation").val();
			var url = "index.php?p=ajax.commercialisation.statutCommercialisation";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleComm1" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idCommercialisation").val();
			var url = "index.php?p=ajax.commercialisation.statutCommercialisation";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	// pour les obsPromotionChantier
		$( ".miseJourPromotionChantier" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$(".titleModal").text('Faire observations sur le promotion/chantier cote commercial');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPromotionChantier').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPromotionChantier').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

				});
		
	// pour les obsPromotionChantier
		$( ".miseJourCcialChantier" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$(".titleModal").text('Faire observations sur le promotion/chantier cote commercial');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPromotionChantier').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPromotionChantier').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

				});
		
		$( ".miseJourPromoAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$(".titleModal").text('Faire la mise a jour sur le promotion/chantier');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPromotionChantier').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPromotionChantier').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

				});
		
		/*$( "#form-miseJourPromotionChantier" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idPromotionChantier").val();
        var obsPromotionChantier = $(".obsPromotionChantier").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsPromotionChantier="+obsPromotionChantier,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    });*/
	
	
	// pour les PrdtsDiff
		$( ".miseJourPrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Faire des observations du cote chef ligne: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPrdtsDiff').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPrdtsDiff').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourPrdtsDiffAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Faire des mise a jour du cote a: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPrdtsDiff').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPrdtsDiff').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		// pour les PrdtsDiff pour le superviseur
		$( ".miseJourPrdtsDiffSup" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Faire des observatons sur le prdt en diff cote SUP : '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPrdtsDiff').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPrdtsDiff').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		/*$( "#form-miseJourPrdtsDiff" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idPrdtsDiff").val();
        var obsPrdtsDiff = $(".obsPrdtsDiff").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsPrdtsDiff="+obsPrdtsDiff,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    }); */
	
	// pour les Autres
		$( ".miseJourAutresIncident" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourAutresIncident').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourAutresIncident').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		// pour les Autres des superviseur
		$( ".miseJourAutresIncidentSup" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourAutresIncident').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourAutresIncident').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourIncidentsAgence" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourAutresIncident').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourAutresIncident').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		/*$( "#form-miseJourAutresIncident" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idAutresIncident").val();
        var obsAutresIncident = $(".obsAutresIncident").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsAutresIncident="+obsAutresIncident,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    }); */
	
	// pour les retours
		$( ".miseJourRetourFournisseur" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				$(".titleModal").text('Faire la mise a jour cote Achat: '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourRetourFournisseur').modal();
					document.getElementById("chargerRetour").style.display = "none";
					document.getElementById("loaderRetour").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsRetour').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourRetourFournisseur').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerRetour").style.display = "block";
					document.getElementById("loaderRetour").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( "#form-miseJourRetourFournisseur" ).on("submit", function(e) {
        e.preventDefault();

        var id = $(".idRetourFournisseur").val();
        var obsRetourFournisseur = $(".obsRetourFournisseur").val();
        var url = $(this).attr("action");
		
        if (id !=""){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&obsRetourFournisseur="+obsRetourFournisseur,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }
    });
	
	$( ".statutAgenceRetour" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				$(".titleModal").text('Annulation du retour: '+article+' de l\'agence ' +agence);
				
			$('#modalStatutAnnuleRetours').modal();

			$('.idRetour').val(id);

		});
		
	$( ".statutRetourFournisseur" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Changer le statut du retour: '+article+' de l\'agence ' +agence);
			
			$('#modalStatutRetours').modal();

			$('.idRetour').val(id);

		});
	
	$( "#btnEnCoursRetour" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRetour").val();
			var url = "index.php?p=ajax.RetoursFournisseurs.statutRetour";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineRetour" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRetour").val();
			var url = "index.php?p=ajax.RetoursFournisseurs.statutRetour";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleRetour" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRetour").val();
			var url = "index.php?p=ajax.RetoursFournisseurs.statutRetour";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	// Ajouter les elements
	
	// pour les promotions
	
	    $( ".ajouterPromotion" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchArticlePromo').modal();
		});
		
		$( "#form-searchArticlePromo" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleRup = $('#articleRup').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleRup != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleRup='+articleRup,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterPromotion').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterPromo1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtPromo" name="codeArtPromo" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtPromo" id="familleArtPromo" value="'+article[0]+'" name="familleArtPromo" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtPromo" id="designationArtPromo" value="'+article[1]+'"  name="designationArtPromo" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Prix Actuel</label>'+
							
												'<input type="Text" class="form-control tarifActuel" id="tarifActuel" value="'+article[4]+'"  name="tarifActuel" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Date de debut</label>'+
							
												'<input type="date" class="form-control dateDebutPromo" id="dateDebutPromo"  name="dateDebutPromo" placeholder="Entrer la date de debut" />'+
												
												'<label for="form-field-8">Date de fin</label>'+
							
												'<input type="date" class="form-control dateFinPromo" id="dateFinPromo"  name="dateFinPromo" placeholder="Entrer la date de fin" />'+
												
												'<label for="form-field-8">Prix Promo</label>'+
							
												'<input type="Text" class="form-control tarifPromo" id="tarifPromo"  name="tarifPromo" placeholder="Entrer le prix Promotionnel" />'+
												
												'<label for="form-field-8">Description</label>'+
							
												'<textarea class="form-control" id="observationPromo" name="observationPromo"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPromo').empty();
							  $('#chargerPromo').append(content);
							  
							  $( "#form-ajouterPromo1" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterPromotion').modal('hide');
								
									var codeArtPromo = $('#codeArtPromo').val();
									var designationArtPromo = $('#designationArtPromo').val();
									var familleArtPromo = $('#familleArtPromo').val();
									var tarifActuel = $('#tarifActuel').val();
									var dateDebutPromo = $('#dateDebutPromo').val();
									var dateFinPromo = $('#dateFinPromo').val();
									var tarifPromo = $('#tarifPromo').val();
									var observationPromo = $('#observationPromo').val();
									
									var url = 'index.php?p=ajax.Promotion.ajouterPromo';
									
										if (url != '' && codeArtPromo != '' && designationArtPromo != '' && familleArtPromo != '' && tarifActuel != '' && dateDebutPromo != '' && dateFinPromo != '' && tarifPromo != '' && observationPromo != '') {
											
											$('#validationPromo').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Tarif Actuel </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ tarifActuel +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Date Debut Promo </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ dateDebutPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Date Fin Promo </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ dateFinPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Tarif Promo </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ tarifPromo +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Description </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationPromo +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOuiPromo" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNonPromo" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentValPromo').empty();
											$('#contentValPromo').append(content);
											
											var btnOui = $('#btnOuiPromo').val(); 
											var btnNon = $('#btnNonPromo').val(); 
											
											$( "#btnOuiPromo" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationPromo').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtPromo='+codeArtPromo+'&designationArtPromo='+designationArtPromo+'&familleArtPromo='+familleArtPromo+'&tarifActuel='+tarifActuel+'&dateDebutPromo='+dateDebutPromo+'&dateFinPromo='+dateFinPromo+'&tarifPromo='+tarifPromo+'&observationPromo='+observationPromo,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRupture').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	
	
	
	// Pour le blos des ruptures
	
		$( ".ajouterRupture" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchArticle').modal();
		});
		
		    $( "#form-ajouterRupture" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc rupture
		
        var codeArtRup1 = $('#codeArtRup1').val();
		var designationArtRup1 = $('#designationArtRup1').val();
		var familleArtRup1 = $('#familleArtRup1').val();
		var observationRup = $('#observationRup').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtRup1 != '' && designationArtRup1 != '' && familleArtRup1 != '' && observationRup != '') {
				
				$('#validationRupture').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtRup1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtRup1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtRup1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationRup +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationRupture').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'codeArtRup1='+codeArtRup1+'&designationArtRup1='+designationArtRup1+'&familleArtRup1='+familleArtRup1+'&observationRup='+observationRup,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},					
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationRupture').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des prospections
	
		$( ".ajouterProspection" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterPropection').modal();
		});
		
		    $( "#form-ajouterPropection" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc prospections
		
        var pbProspection1 = $('#pbProspection1').val();
		var actionProspection1 = $('#actionProspection1').val();
		var serviceProsp1 = $('#serviceProsp1').val();
		var numDSProsp1 = $('#numDSProsp1').val();
		var delaiProsp1 = $('#delaiProsp1').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && pbProspection1 != '' && actionProspection1 != '' && serviceProsp1 != '' && numDSProsp1 != '' && delaiProsp1 != '') {
				
				
				$('#validationProspection').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ pbProspection1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Actions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ actionProspection1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Num DS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ numDSProsp1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Delai </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ delaiProsp1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Service </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ serviceProsp1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationProspection').modal('hide');
					
						$.ajax({
							type: 'post',
							url:  url,
							data: 'pbProspection1='+pbProspection1+'&actionProspection1='+actionProspection1+'&serviceProsp1='+serviceProsp1+'&numDSProsp1='+numDSProsp1+'&delaiProsp1='+delaiProsp1,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
									alert(json.mes);
								}
							},
							
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationProspection').modal('hide');
					
				});
				
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des veille
	
		$( ".ajouterVeille" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchVeille').modal();
		});
		
	$( "#form-ajouterVeille" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc veille
		
        var codeArtVeil1 = $('#codeArtVeil1').val();
		var designationArtVeil1 = $('#designationArtVeil1').val();
		var familleArtVeil1 = $('#familleArtVeil1').val();
		var prixVeil1 = $('#prixVeil1').val();
		var CategorieVeil1 = $('#CategorieVeil1').val();
		var nomConcurrent = $('#nomConcurrent').val();
		var prixConCurrentVeil21 = $('#prixConCurrentVeil21').val();
		var observationAg = $('#observationAg').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtVeil1 != '' && designationArtVeil1 != ''  && familleArtVeil1 != '' && prixVeil1 != '' && CategorieVeil1 != '' && nomConcurrent != '' && prixConCurrentVeil21 != '') {
				
				
				$('#validationVeille').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Prix Sorepco </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nom Concurrent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nomConcurrent +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Pric Conccurent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixConCurrentVeil21 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationAg +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationVeille').modal('hide');
						
					$.ajax({
						type: 'post',
						url:  url,
						data: 'codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&familleArtVeil1='+familleArtVeil1+'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&nomConcurrent='+nomConcurrent+'&prixConCurrentVeil21='+prixConCurrentVeil21+'&observationAg='+observationAg,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationVeille').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des retours
	
		$( ".ajouterRetour" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterRetour').modal();
		});
		
		   $( "#form-ajouterRetours" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc retours
		
        var familleRetour1 = $('#familleRetour1').val();
		var codeArtfamilleRetour1 = $('#codeArtfamilleRetour1').val();
		var designationRetour1 = $('#designationRetour1').val();
		var qtiteRetour1 = $('#qtiteRetour1').val();
		var obserRetour1 = $('#obserRetour1').val();
		var url = $(this).attr('action');
		
            if (url != '' && familleRetour1 != '' && codeArtfamilleRetour1 != '' && designationRetour1 != '' && qtiteRetour1 != '' && obserRetour1 != '') {
				
				
				$('#validationRetours').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Stock </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ qtiteRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ obserRetour1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationRetours').modal('hide');
					
					$.ajax({
						type: 'post',
						url:  url,
						data: 'familleRetour1='+familleRetour1+'&codeArtfamilleRetour1='+codeArtfamilleRetour1+'&designationRetour1='+designationRetour1+'&qtiteRetour1='+qtiteRetour1+'&obserRetour1='+obserRetour1,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationRetours').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des Commercialisation
	
		$( ".ajouterComm" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterComm').modal();
		});
		
		   $( "#form-ajouterComm" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc commercialisation
		
        var codeArtComm1 = $('#codeArtComm1').val();
		var designationArtComm1 = $('#designationArtComm1').val();
		var familleArtComm1 = $('#familleArtComm1').val();
		var qtiteComm1 = $('#qtiteComm1').val();
		var constatComm1 = $('#constatComm1').val();
		var recommendationComm1 = $('#recommendationComm1').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtComm1 != '' && designationArtComm1 != '' && familleArtComm1 != '' && qtiteComm1 != '' && constatComm1 != '' && recommendationComm1 != '') {
				
				
				$('#validationCommercialisation').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Quantite </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ qtiteComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ constatComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Recommandations </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ recommendationComm1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationCommercialisation').modal('hide');
					
						
						$.ajax({
							type: 'post',
							url:  url,
							data: 'codeArtComm1='+codeArtComm1+'&designationArtComm1='+designationArtComm1+'&familleArtComm1='+familleArtComm1+'&qtiteComm1='+qtiteComm1+'&constatComm1='+constatComm1+'&recommendationComm1='+recommendationComm1,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
										alert(json.mes);
									}
							},
							
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationCommercialisation').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des promotion et chantiers
	
		$( ".ajouterPromo" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterPromo').modal();
		});
		
		
		  $( "#form-ajouterPromo" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
        var nomClient = $('#nomClient').val();
        var telClient = $('#telClient').val();
		var villeClient = $('#villeClient').val();
		var quatierClient = $('#quatierClient').val();
		var indClient = $('#indClient').val();
		var lonClient = $('#lonClient').val();
		var latClient = $('#latClient').val();
		var nivChantier = $('#nivChantier').val();
		var potentielClient = $('#potentielClient').val();
		var realisationClient = $('#realisationClient').val();
		var repChantier = $('#repChantier').val();
		var telRep = $('#telRep').val();
		var ObsClient = $('#ObsClient').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && nomClient != '' && telClient != '' && villeClient != '' && quatierClient != '' && indClient != '' && lonClient != '' && latClient != '' && nivChantier != '' && potentielClient != '' && realisationClient != '' && repChantier != ''  && telRep != '' && ObsClient != '') {
				
				$('#validationPromoChantier').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nom Client </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nomClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Telephone Client </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ telClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Ville </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ villeClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Quatier </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ quatierClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Indications </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ indClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Longitude GPS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ lonClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Latitude GPS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ latClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Niveau chantier </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nivChantier +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Potentiel </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ potentielClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Realisations </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ realisationClient +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nom Representation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ repChantier +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Telephone Representation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ telRep +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ ObsClient +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationPromoChantier').modal('hide');
					
						$.ajax({
							type: 'post',
							url:  url,
							data: 'nomClient='+nomClient+'&telClient='+telClient+'&villeClient='+villeClient+'&quatierClient='+quatierClient+'&indClient='+indClient+'&lonClient='+lonClient+'&latClient='+latClient+'&nivChantier='+nivChantier+'&potentielClient='+potentielClient+'&realisationClient='+realisationClient+'&repChantier='+repChantier+'&telRep='+telRep+'&ObsClient='+ObsClient,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
									alert(json.mes);
								}
							},
							
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
				
					});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationPromoChantier').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    }); 
	
	// Pour le blocs des promotion et chantiers
	
		$( ".ajouterPrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterPrdtsDiff').modal();
		});
		
		   $( "#form-ajouterPrdtsDiff" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
        var codeArtPrdtsDiff1 = $('#codeArtPrdtsDiff1').val();
        var familleArtPrdtsDiff1 = $('#familleArtPrdtsDiff1').val();
		var designationArtPrdtsDiff1 = $('#designationArtPrdtsDiff1').val();
		var stockPrdtsDiff1 = $('#stockPrdtsDiff1').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtPrdtsDiff1 != '' && designationArtPrdtsDiff1 != '' && stockPrdtsDiff1 != '' && familleArtPrdtsDiff1 != '') {
				
				$('#validationPrdtsDiff').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtPrdtsDiff1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtPrdtsDiff1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtPrdtsDiff1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Stock </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ stockPrdtsDiff1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationPrdtsDiff').modal('hide');
					
						$.ajax({
							type: 'post',
							url:  url,
							data: 'codeArtPrdtsDiff1='+codeArtPrdtsDiff1+'&designationArtPrdtsDiff1='+designationArtPrdtsDiff1+'&stockPrdtsDiff1='+stockPrdtsDiff1+'&familleArtPrdtsDiff1='+familleArtPrdtsDiff1,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
									alert(json.mes);
								}
							},
							
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
				
					});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationPrdtsDiff').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
		
	// Pour le blocs des autres incidents
	
		$( ".ajouterAutres" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterAutres').modal();
		});
		
		   $( "#form-ajouterAutres" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
		var pbAutreInc1 = $('#pbAutreInc1').val();
		var actionAutreInc1 = $('#actionAutreInc1').val();
		var serviceAutreInc1 = $('#serviceAutreInc1').val();
		var numDSAutreInc1 = $('#numDSAutreInc1').val();
		var delaiAutreInc1 = $('#delaiAutreInc1').val();
		var observationAutreInc1 = $('#observationAutreInc1').val();
		var typeIncident = $('#typeIncident').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && pbAutreInc1 != '' && actionAutreInc1 != '' && serviceAutreInc1 != '' && numDSAutreInc1 != '' && delaiAutreInc1 != '' && observationAutreInc1 != '' && typeIncident != '') {
				
				
				$('#validationAutres').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ pbAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Actions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ actionAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Service </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ serviceAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Type incident </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ typeIncident +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Num DS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ numDSAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Delai </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ delaiAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationAutreInc1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationAutres').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'pbAutreInc1='+pbAutreInc1+'&actionAutreInc1='+actionAutreInc1+'&serviceAutreInc1='+serviceAutreInc1+'&numDSAutreInc1='+numDSAutreInc1+'&delaiAutreInc1='+delaiAutreInc1+'&typeIncident='+typeIncident+'&observationAutreInc1='+observationAutreInc1,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	
	$( ".ResetPassUser" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalResetPassUser').modal();
		});
		
		$( "#form-ResetPassUser" ).on('submit', function(e) {
        e.preventDefault();
		
		var newPassword = $('#newPasswordUser').val();
		var confirmPassword = $('#confirmNewPassword').val();
		var oldPassword = $('#oldPasswordUser').val();
		
		var url = $(this).attr('action');
		
            if (newPassword !='' && oldPassword !='' && confirmPassword !='' && url !='' && url =='index.php?p=ajax.home.resetPass') {
				
				if (newPassword == confirmPassword) {
					$.ajax({
						type: 'post',
						url: url,
						data: 'oldPassword='+oldPassword+'&newPassword='+newPassword+'&confirmPassword='+confirmPassword,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderPassReset').removeClass('hidden');
								$('.resetPassUser').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.resetPassUser').removeClass('hidden');
								$('.loaderPassReset').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert('Les mots de passes ne sont pas identiques');
					}

            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		// Pour les modifier CAP
		$( ".modifierCap" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalmodifierCap').modal();
		});
		
		$( "#form-modifierCap" ).on('submit', function(e) {
        e.preventDefault();
		
		var capJour = $('#capJour').val();
		var Realisations90 = $('#Realisations90').val();
		var RealisationsAV = $('#RealisationsAV').val();
		var nbreLiraisons = $('#nbreLiraisons').val();
		
		var url = $(this).attr('action');
		
            if (capJour !='' && Realisations90 !='' && url !='' && RealisationsAV !='' && url =='index.php?p=ajax.home.modifierCap') {
				
					$.ajax({
						type: 'post',
						url: url,
						data: 'capJour='+capJour+'&Realisations90='+Realisations90+'&RealisationsAV='+RealisationsAV+'&nbreLiraisons='+nbreLiraisons,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderPassReset').removeClass('hidden');
								$('.resetPassUser').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.resetPassUser').removeClass('hidden');
								$('.loaderPassReset').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					

            }else{
                alert('Veuillez rensiegner tous les champs obligatoires !!!');
            }
		});
		
		// Pour les modifier visite Clients
		$( ".modifierVisiteClt" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalmodifierVisiteClt').modal();
		});
		
		$( "#form-visiteClt" ).on('submit', function(e) {
        e.preventDefault();
		
		var visiteClt = $('#visiteClt').val();
		
		var url = $(this).attr('action');
		
            if (capJour !='' && url !='' && url =='index.php?p=ajax.home.visiteClt') {
				
					$.ajax({
						type: 'post',
						url: url,
						data: 'visiteClt='+visiteClt,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderPassReset').removeClass('hidden');
								$('.resetPassUser').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.resetPassUser').removeClass('hidden');
								$('.loaderPassReset').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					

            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		// pour les utilisateurs
		$( ".AddUser" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddUser').modal();
		});
		
		$( "#form-AddUser1" ).on('submit', function(e) {
        e.preventDefault();
		
		var login = $('#login1').val();
		var password = $('#password1').val();
		var confirmPassword = $('#confirmPassword1').val();
		var privilege = $('#privilege1').val();
		var agence = $('#agence1').val();
		var famille = $('#familleUser').val();
		var url = $(this).attr('action');
		
		alert (agence);
            if (login !='' && password !='' && confirmPassword !='' && privilege !='' && url !='' && famille !='') {
				if (password == confirmPassword) {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'login='+login+'&password='+password+'&confirmPassword='+confirmPassword+'&privilege='+privilege+'&agence='+agence+'&famille='+famille,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectUser').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectUser').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert('Les mots de passes ne sont pas identiques');
					}

            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		// javasript pour l'ajout de la check list serv
		
			$( ".AddCheckList" ).on('click', function(e) {
				e.preventDefault();

				$('#modalAddCheckList').modal();
			});
			
			$( "#form-AddCheckList" ).on('submit', function(e) {
				e.preventDefault();
				
				var compteur = $('#compteur').val();
				var url = $(this).attr('action');
				var taches = [];
				
				for (var  i = 1; i < compteur; i++) {
					
					 if(document.getElementById('taches'+i).checked == true){
						 
							valeur = $('#valeur'+i).val();
							tache = $('#taches'+i).val();
							
							taches.push(valeur+'_'+tache);
							
						}
					}
				
					if (taches !='' &&  url !='') {
							
							$.ajax({
								type: 'post',
								url: url,
								data: 'taches='+taches,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterCheckList').removeClass('hidden');
										$('.connectCheckList').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectCheckList').removeClass('hidden');
										$('.loaderRegisterCheckList').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
		
		//  javasript pour l'ajout des taches dans la check list
		
		$( ".AddTacheCheckServ" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheCheckServ').modal();
		});
		
		$( "#form-AddTacheCheckServ" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationTache = $('#designationTacheServ').val();
		var heureTache = $('#heureTacheServ').val();
		var periodiciteTache = $('#periodiciteTacheServ').val();
		var url = $(this).attr('action');
		
            if (designationTache !='' &&  heureTache !='' && periodiciteTache !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationTache='+designationTache+'&heureTache='+heureTache+'&periodiciteTache='+periodiciteTache,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterTache').removeClass('hidden');
								$('.connectTache').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectTache').removeClass('hidden');
								$('.loaderRegisterTache').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierTacheCheckServ" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTacheCheckServ').modal();
					document.getElementById("chargerTacheServ").style.display = "none";
					document.getElementById("loaderTacheServ").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsServ').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerTacheServ").style.display = "block";
					document.getElementById("loaderTacheServ").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		//  javasript pour l'ajout des taches dans la check list
		
		$( ".AddTacheCheck" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheCheck').modal();
		});
		
		$( "#form-AddTacheCheck" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationTache = $('#designationTache').val();
		var heureTache = $('#heureTache').val();
		var kpiTache = $('#kpiTache').val();
		var periodiciteTache = $('#periodiciteTache').val();
		var url = $(this).attr('action');
		
            if (designationTache !='' &&  heureTache !='' && kpiTache !=''  && periodiciteTache !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationTache='+designationTache+'&heureTache='+heureTache+'&kpiTache='+kpiTache+'&periodiciteTache='+periodiciteTache,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterTache').removeClass('hidden');
								$('.connectTache').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectTache').removeClass('hidden');
								$('.loaderRegisterTache').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierTacheCheck" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTacheCheck').modal();
					document.getElementById("chargerTache").style.display = "none";
					document.getElementById("loaderTache").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerTache").style.display = "block";
					document.getElementById("loaderTache").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
		//  javasript pour le gestion des agences
		$( ".AddAgence" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddAgence').modal();
		});
		
		$( "#form-AddAgence" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designation1').val();
		var objectif = $('#objectif1').val();
		var site = $('#site1').val();
		var url = $(this).attr('action');
		
            if (designation !='' &&  objectif !='' &&  site !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation+'&objectif='+objectif+'&site='+site,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAg').removeClass('hidden');
								$('.connectAg').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAg').removeClass('hidden');
								$('.loaderRegisterAg').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateAgence').modal();
					document.getElementById("chargerAg").style.display = "none";
					document.getElementById("loaderAg").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAg').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAg").style.display = "block";
					document.getElementById("loaderAg").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".modifierUser" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateUtilisateur').modal();
					document.getElementById("chargerUser").style.display = "none";
					document.getElementById("loaderUser").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsUser').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerUser").style.display = "block";
					document.getElementById("loaderUser").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".ReinitialiserPass" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			$('#modalResetUser').modal();
			
			$('.idUser').val(id);
		});
		
	$( "#form-ResetUser" ).on('submit', function(e) {
        e.preventDefault();
		
		var password = $('#newPassword1').val();
		var confirmPassword = $('#confirm_Password1').val();
		var id = $('.idUser').val();
		var url = $(this).attr('action');
			
            if (id !='' && password !='' && confirmPassword !='' && url !='') {
				if (password == confirmPassword) {
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id+'&password='+password+'&confirmPassword='+confirmPassword,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderReset').removeClass('hidden');
								$('.resetUser').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.resetUser').removeClass('hidden');
								$('.loaderReset').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert('Les mots de passes ne sont pas identiques');
					}

            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".deleteUser" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modal-DeleteUser').modal();

			$('.idUser').val(id);

		});
	
		$( "#form-DeleteUser" ).on("submit", function(e) {
			e.preventDefault();

			var id = $(".idUser").val();
			var url = $(this).attr("action");
			
			if (id !=""){
				$.ajax({
					type: "post",
					url: url,
					data: "id="+id,
					datatype: "json",
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert("erreur : "+errorThrown);
					}
				});
			}else{
				alert("Veuillez remplir tous les champs");
			}
		});
		
		$( "#deconnexion" ).on('click', function(e) {
			e.preventDefault();
			$.ajax({
				type: 'post',
				url: 'index.php?p=ajax.home.logout',
				datatype: 'json',
				success: function (json){
					if (json.statuts == 0){
						alert(json.mes);
						window.location.assign(json.direct);
					}else{
						alert(json.mes);
					}
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		// pour les rupture
		
		 $( "#codeArtRup1" ).on('change', function(e) {
			e.preventDefault();
			
			var codeArticle = $('#codeArtRup1').val();
			
			var codeArticle1 = codeArticle.split('_'); 
			
			document.getElementById("familleArtRup1").value = codeArticle1[2];
			document.getElementById("designationArtRup1").value = codeArticle1[1];
			
		}); 
		
		// pour les veille
		
		 $( "#codeArtVeil1" ).on('change', function(e) {
			e.preventDefault();
			
			var codeArticle = $('#codeArtVeil1').val();
			
			var codeArticle1 = codeArticle.split('_'); 
			
			document.getElementById("familleArtVeil1").value = codeArticle1[2];
			document.getElementById("designationArtVeil1").value = codeArticle1[1];
			
		}); 
		
		// pour les retours
		
		 $( "#codeArtfamilleRetour1" ).on('change', function(e) {
			e.preventDefault();
			
			var codeArticle = $('#codeArtfamilleRetour1').val();
			
			var codeArticle1 = codeArticle.split('_'); 
			
			document.getElementById("familleRetour1").value = codeArticle1[2];
			document.getElementById("designationRetour1").value = codeArticle1[1];
			
		}); 
		
		// pour les commercialisation
		
		 $( "#codeArtComm1" ).on('change', function(e) {
			e.preventDefault();
			
			var codeArticle = $('#codeArtComm1').val();
			
			var codeArticle1 = codeArticle.split('_'); 
			
			document.getElementById("familleArtComm1").value = codeArticle1[2];
			document.getElementById("designationArtComm1").value = codeArticle1[1];
			
		}); 
		
		// pour les prdts diff
		
		 $( "#codeArtPrdtsDiff1" ).on('change', function(e) {
			e.preventDefault();
			
			var codeArticle = $('#codeArtPrdtsDiff1').val();
			
			var codeArticle1 = codeArticle.split('_'); 
			
			document.getElementById("familleArtPrdtsDiff1").value = codeArticle1[2];
			document.getElementById("designationArtPrdtsDiff1").value = codeArticle1[1];
			
		}); 
		
		$( ".ajouterBonNonTraite" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-addBonNonTraite').modal();
		});
		
		$( "#form-addBonNonTraite" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
        var bonCdeNonTraite = $('#bonCdeNonTraite1').val();
		var dateNonTraite = $('#dateNonTraite1').val();
		var dateLivraison = $('#dateLivraison').val();
		var obsNonTraite = $('#obsNonTraite1').val();
		var typeArticleNonTraite = $('#typeArticleNonTraite').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && bonCdeNonTraite != '' && dateLivraison != '' && dateNonTraite != '' && typeArticleNonTraite != '') {
				
				
				$('#validationBonNonTraite').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Numero du Bon </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ bonCdeNonTraite +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Date Emission </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ dateNonTraite +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Date Livraison </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ dateLivraison +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Type d\'articles </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ typeArticleNonTraite +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ obsNonTraite +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationBonNonTraite').modal('hide');
					
						$.ajax({
							type: 'post',
							url:  url,
							data: 'dateNonTraite='+dateNonTraite+'&bonCdeNonTraite='+bonCdeNonTraite+'&dateLivraison='+dateLivraison+'&typeArticleNonTraite='+typeArticleNonTraite+'&obsNonTraite='+obsNonTraite,
							datatype: 'json',
							
							beforeSend: function () {
									$('.connectRegisterNonTraite').removeClass('hidden');
									$('.loaderRegisterNonTraite').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
										alert(json.mes);
									}
							},
							
							complete: function () {
									$('.connectRegisterNonTraite').removeClass('hidden');
									$('.loaderRegisterNonTraite').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationBonNonTraite').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".detailsBonNonTraite" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsBonNonTraite').modal();
					document.getElementById("chargerBon").style.display = "none";
					document.getElementById("loaderBon").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerBon").style.display = "block";
					document.getElementById("loaderBon").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
		$( ".miseJourBonAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-addObserBonNonTraiteBonNonTraite').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-addObserBonNonTraiteBonNonTraite').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}


		});
		
		
		$( ".miseJourBonNonTraite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-addObserBonNonTraiteBonNonTraite').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-addObserBonNonTraiteBonNonTraite').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}


		});
		
		$( ".miseJourBonNonTraiteCon" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-addObserBonNonTraiteControleur').modal();
							document.getElementById("chargerObsBonNonTraiteCon").style.display = "none";
							document.getElementById("loaderObsBonNonTraiteCon").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsBonNonTraiteCon').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-addObserBonNonTraiteControleur').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsBonNonTraiteCon").style.display = "block";
							document.getElementById("loaderObsBonNonTraiteCon").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}


		});
		
		// pour les commentaires des controleurs bon non livrer
		
		$( ".miseJourBonNonLivreCon" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-addObserBonNonLivreCon').modal();
							document.getElementById("chargerObsBonNonLivreCon").style.display = "none";
							document.getElementById("loaderObsBonNonLivreCon").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsBonNonLivreCon').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-addObserBonNonLivreCon').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsBonNonLivreCon").style.display = "block";
							document.getElementById("loaderObsBonNonLivreCon").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}


		});
		
		$( ".statutPromotionChantier" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modalStatutPromo').modal();
			$('.idPromotionChantier').val(id);

		});
				
		$( ".statutAgencePromo" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modalStatutAgencePromo').modal();
			$('.idPromotionChantier').val(id);

		});
		
		$( "#btnEnCoursPromo" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPromotionChantier").val();
			var url = "index.php?p=ajax.promotionChantier.statutPromotionChantier";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTerminePromo" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPromotionChantier").val();
			var url = "index.php?p=ajax.promotionChantier.statutPromotionChantier";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePromo" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPromotionChantier").val();
			var url = "index.php?p=ajax.promotionChantier.statutPromotionChantier";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePromo1" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPromotionChantier").val();
			var url = "index.php?p=ajax.promotionChantier.statutPromotionChantier";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		$( ".statutAgencePrdtsDiff" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Annulation du produit en difficulte: '+article+' de l\'agence ' +agence);
			
			$('#modal-StatutAgencePrdtsDiff').modal();
			
			$('.idPrdtsDiff').val(id);

		});	
		
		$( ".statutPrdtsDiff" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Changer le statut du produit en difficulte: '+article+' de l\'agence ' +agence);
			
			$('#modal-StatutPrdtsDiff').modal();
			
			$('.idPrdtsDiff').val(id);

		});
		
		$( "#btnEnCoursPrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPrdtsDiff").val();
			var url = "index.php?p=ajax.prdtsDiff.statutPrdtsDiff";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTerminePrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPrdtsDiff").val();
			var url = "index.php?p=ajax.prdtsDiff.statutPrdtsDiff";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPrdtsDiff").val();
			var url = "index.php?p=ajax.prdtsDiff.statutPrdtsDiff";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePrdtsDiff1" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPrdtsDiff").val();
			var url = "index.php?p=ajax.prdtsDiff.statutPrdtsDiff";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePrdtsDiff" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPrdtsDiff").val();
			var url = "index.php?p=ajax.prdtsDiff.statutPrdtsDiff";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".statutAgenceBon" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modal-StatutAgenceBonNonTraite').modal();
			
			$('.idBonNonTraite').val(id);

		});
			
		$( ".statutBonNonTraite" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modal-StatutBonNonTraite').modal();
			
			$('.idBonNonTraite').val(id);

		});
		
		$( "#btnEnCoursBonNon" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idBonNonTraite").val();
			var url = "index.php?p=ajax.bonNonTraite.statutBonNonTraite";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineBonNon" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idBonNonTraite").val();
			var url = "index.php?p=ajax.bonNonTraite.statutBonNonTraite";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleBonNon" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idBonNonTraite").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleBonNon1" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idBonNonTraite").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".statutAgenceIncidents" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modalStatutAgenceAutresInc').modal();
			
			$('.idAutreIncident').val(id);

		});
		
		$( ".statutAutresIncident" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modalStatutAutresInc').modal();
			
			$('.idAutreIncident').val(id);

		});
		
		$( "#btnEnCoursAutres" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAutreIncident").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineAutres" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAutreIncident").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleAutres" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAutreIncident").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleAutres1" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAutreIncident").val();
			var url = "index.php?p=ajax.autresIncidents.statutAutresIncident";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		// produits new
		
		$( ".ajouterNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterNewPrdt').modal();
		});
		
		  $( "#form-ajouterNewPrdt" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
		var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
		var url = $(this).attr('action');
		
            if (url != '' && famillePrdt != '' && designationPrdt != '' && emetteurPrdt != '' && motivationPrdt != '' && caracteristiquesPrdt != '' && qtiteCmdPrdt != '' && clientsPrdt != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterPrdt').removeClass('hidden');
							$('.connectRegisterPrdt').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterPrdt').removeClass('hidden');
							$('.loaderRegisterPrdt').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".detailsNewPrdt" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsNewPrdt').modal();
					document.getElementById("chargerPrdt").style.display = "none";
					document.getElementById("loaderPrdt").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerPrdt").style.display = "block";
					document.getElementById("loaderPrdt").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
		// pour la mise a jour des new prdts  cote ccial
		$( ".miseJourNewPrdtAchat" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal1").text('Faire les observations du cote Service achat : '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourNewPrdtAchat').modal();
					document.getElementById("chargerObsAchat").style.display = "none";
					document.getElementById("loaderObsAchat").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObsAchat').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourNewPrdtAchat').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsAchat").style.display = "block";
					document.getElementById("loaderObsAchat").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( ".detailsPhotoNewPrdt" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourNewPrdt').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourNewPrdt').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		
		// new Clients
		
		$( ".ajouterNewClient" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterNewClient').modal();
		});
		
		 $( "#form-ajouterNewClient" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && nomClient != '' && Categorie != '' && motivationClient != '' && pieceIdentite != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterClt').removeClass('hidden');
							$('.connectRegisterClt').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterClt').removeClass('hidden');
							$('.loaderRegisterClt').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".detailsNewClient" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				client = $(this).data('client');
				
			$(".titleModal").text('Afficher les details du nouveau client: '+client+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsNewClient').modal();
					document.getElementById("chargerClt").style.display = "none";
					document.getElementById("loaderClt").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerClt").style.display = "block";
					document.getElementById("loaderClt").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
		$( ".detailsPhoto" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				client = $(this).data('client');
				
			$(".titleModal").text('Afficher la piece jointe correspondante: '+client+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsNewClient').modal();
					document.getElementById("chargerClt").style.display = "none";
					document.getElementById("loaderClt").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerClt").style.display = "block";
					document.getElementById("loaderClt").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// Pour les observations du controle de gestion
		$( ".miseJourNewClient" ).on('click', function(e) {
		e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				client = $(this).data('client');
				
			$(".titleModal").text('Faire des observations du cote commercial: '+client+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-miseJourNewClient').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-miseJourNewClient').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		
		// Pour les observations du commercial
		$( ".miseJourNewCcialClient" ).on('click', function(e) {
		e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				client = $(this).data('client');
				
			$(".titleModal").text('Faire des observations du cote controle de gestion: '+client+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-miseJourNewClient').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-miseJourNewClient').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( ".statutNewClient" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				agence = $(this).data('agence');
				client = $(this).data('client');
				
			$(".titleModal").text('Changer le statut de ce client: '+client+' de l\'agence ' +agence);
			$('#modalStatutNewClient').modal();

			$('.idNewClient').val(id);

		});
		
		$( "#btnEnCoursClt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewClient").val();
			var url = "index.php?p=ajax.newClient.statutNewClient";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineCltt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewClient").val();
			var url = "index.php?p=ajax.newClient.statutNewClient";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleClt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewClient").val();
			var url = "index.php?p=ajax.newClient.statutNewClient";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
	
	// pour la mise a jour des new prdts
		$( ".miseJourNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Faire les observations du cote chef ligne : '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourNewPrdt').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourNewPrdt').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( ".statutNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
			$(".titleModal").text('Changer le statut du nouveau produit : '+article+' de l\'agence ' +agence);
			$('#modalStatutstatutNewPrdt').modal();

			$('.idNewPrdt').val(id);

		});
		
		$( "#btnEnCoursNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewPrdt").val();
			var url = "index.php?p=ajax.newPrdt.statutNewPrdt";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewPrdt").val();
			var url = "index.php?p=ajax.newPrdt.statutNewPrdt";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleNewPrdt" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNewPrdt").val();
			var url = "index.php?p=ajax.newPrdt.statutNewPrdt";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		// pour les accords
		
		$( ".ajouterAccord" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterAccord').modal();
		});
		
	
	$( ".detailsAccord" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
			$(".titleModal").text('Afficher les details de l\'accord facturation: '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsAccord').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsAccord').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
			$(".titleModal").text('Faire de mise jour cote agence: '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsAccord').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsAccord').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourCcial" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
			$(".titleModal").text('Faire de mise jour cote commercial: '+article+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsAccord').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsAccord').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( "#btnEnCoursAccord" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAccord").val();
			var url = "index.php?p=ajax.accord.statutAccord";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineAccord" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAccord").val();
			var url = "index.php?p=ajax.accord.statutAccord";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleAccord" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAccord").val();
			var url = "index.php?p=ajax.accord.statutAccord";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".statutAccord" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			    agence = $(this).data('agence');
				article = $(this).data('article');
				
			$(".titleModal").text('Changer le statut de l\'accord facturation: '+article+' de l\'agence ' +agence);
			$('#modalStatutAccord').modal();

			$('.idAccord').val(id);

		});
		
		// Pour le blocs des veille
	
		$( ".ajouterVeille90" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterVielle90').modal();
		});
		
		    $( "#form-ajouterVeille90" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc veille
		
        var codeArtVeil1 = $('#codeArtVeil90').val();
		var designationArtVeil1 = $('#designationArtVeil90').val();
		var familleArtVeil1 = $('#familleArtVeil90').val();
		var prixVeil1 = $('#prixVeil90').val();
		var CategorieVeil1 = $('#CategorieVeil90').val();
		var nomConcurrent = $('#nomConcurrent90').val();
		var prixConCurrentVeil21 = $('#prixConCurrentVeil90').val();
		var observationAg = $('#observationAg90').val();
		
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtVeil1 != '' && designationArtVeil1 != ''  && familleArtVeil1 != '' && prixVeil1 != '' && CategorieVeil1 != '' && nomConcurrent != '' && prixConCurrentVeil21 != '') {
				
				
				$('#validationVeille').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Prix Sorepco </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nom Concurrent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nomConcurrent +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Pric Conccurent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixConCurrentVeil21 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationAg +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationVeille').modal('hide');
						
					$.ajax({
						type: 'post',
						url:  url,
						data: 'codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&familleArtVeil1='+familleArtVeil1+'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&nomConcurrent='+nomConcurrent+'&prixConCurrentVeil21='+prixConCurrentVeil21+'&observationAg='+observationAg,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationVeille').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires 111');
            }
        
    });
	
	$( ".detailsVeille90" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsVeille90').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsVeille90').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourVeilleAgence90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille90').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille90').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille90').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille90').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".statutVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutVeille90').modal();

			$('.idVeille90').val(id);

		});
	
	$( ".statutAgenceVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutAnnuleVeille90').modal();

			$('.idVeille90').val(id);

		});
	
	$( "#btnEnCoursVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille90").val();
			var url = "index.php?p=ajax.veille90.statutVeille";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille90").val();
			var url = "index.php?p=ajax.veille90.statutVeille";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleVeille90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille90").val();
			var url = "index.php?p=ajax.veille90.statutVeille";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
		$( "#btnAnnuleVeille90Ag" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idVeille90").val();
			var url = "index.php?p=ajax.veille90.statutVeille";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".AddConcurrent" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddConccurrent').modal();
		});
		
		$( "#form-modalAddConccurrent" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designationCon').val();
		var url = $(this).attr('action');
		
            if (designation !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterCon').removeClass('hidden');
								$('.connectCon').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectCon').removeClass('hidden');
								$('.loaderRegisterCon').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierConcurrent" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateConcurrent').modal();
					document.getElementById("chargerCon").style.display = "none";
					document.getElementById("loaderCon").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsCon').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerCon").style.display = "block";
					document.getElementById("loaderCon").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
		// Pour les solutions des 90jours
		
			$( ".ajouterSolution90" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterSolution90').modal();
		});
		
		$( "#form-ajouterSolution90" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc veille
		
        var codeArtSolution90 = $('#codeArtSolution90').val();
		var designationArtSolution90 = $('#designationArtSolution90').val();
		var familleArtSolution90 = $('#familleArtSolution90').val();
		var solution90 = $('#solution90').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtSolution90 != '' && designationArtSolution90 != ''  && familleArtSolution90 != '' && solution90 != '' ) {
				
				
				$('#validationSolution').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtSolution90 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtSolution90 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtSolution90 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Description de la solution  </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ solution90 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValSave').empty();
				$('#contentValSave').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationSolution').modal('hide');
						
					$.ajax({
						type: 'post',
						url:  url,
						data: 'codeArtSolution90='+codeArtSolution90+'&designationArtSolution90='+designationArtSolution90+'&familleArtSolution90='+familleArtSolution90+'&solution90='+solution90,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationVeille').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".statutSolution90" ).on('click', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc veille
		
			var id = $(this).data('id');
			var statut = $(this).data('statut');
			var url = "index.php?p=ajax.solution90Jrs.statutSolution90Jrs";
			
			
            if (id != '' && statut != '') {
				
				var result = statut.localeCompare('Active');
				var result1 = statut.localeCompare('Desactive');
				
			if (result1 == 0){
				
					$('#modal-StatutSolution90').modal('show');
					
					var content =  '<form action="#" id="form-ValidationBonCommande">'+
						'<input type="hidden" class="idSolution90" />'+
						'<div class="text-capitalize row text-center">Voulez vous vraiment active cette solution 90 ?</div>'+
						'<div class="row mar-top">'+
							'<div class="text-center">'+
							   '<button type="button"  id="btnActive" value="Active" class="connectRegister btn btn-primary btn-block btn-labeled fa fa-trash">Active</button>'+
							'</div>'+
						'</div>'+
						'<div class="hidden loaderRegister">'+
						'<center>'+
							'<h2 class="header smaller lighter grey">'+
								'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
							'</h2>'+
						'</center>'+
					'</div>';
					
					$('#contentVal90').empty();
					$('#contentVal90').append(content);
					
					
				$( "#btnActive" ).on('click', function(e) {
					e.preventDefault();
					
					var stat = $('#btnActive').val(); 
						
					$.ajax({
						type: 'post',
						url:  url,
						data: 'id='+id+'&statut='+stat,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
			}else if(result == 0){
				
				$('#modal-StatutSolution90').modal('show');
				
				var content =  '<form action="#" id="form-ValidationBonCommande">'+
                    '<input type="hidden" class="idSolution90" />'+
					'<div class="text-capitalize row text-center">Voulez vous vraiment desactive cette solution 90 ?</div>'+
                    '<div class="row mar-top">'+
						'<div class="text-center">'+
                           '<button type="button"  id="btnDesactive" value="Desactive" class="connectRegister btn btn-danger btn-block btn-labeled fa fa-trash">Desactive</button>'+
                        '</div>'+
                    '</div>'+
					'<div class="hidden loaderRegister">'+
						'<center>'+
							'<h2 class="header smaller lighter grey">'+
								'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
							'</h2>'+
						'</center>'+
					'</div>';
				
				$('#contentVal90').empty();
				$('#contentVal90').append(content);
				
				$( "#btnDesactive" ).on('click', function(e) {
					e.preventDefault();

					var stat = $('#btnDesactive').val(); 
					
					$.ajax({
						type: 'post',
						url:  url,
						data: 'id='+id+'&statut='+stat,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
				
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }	
		});
		
		$( ".detailsSolution90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-DetailsSolution90Jrs').modal();
							document.getElementById("charger").style.display = "none";
							document.getElementById("loader").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetails').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-DetailsSolution90Jrs').hide();
							}
						},
						complete: function () {
							document.getElementById("charger").style.display = "block";
							document.getElementById("loader").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourSolution90" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-UpdateSolution90Jrs').modal();
							document.getElementById("chargerUpdate").style.display = "none";
							document.getElementById("loaderUpdate").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsUpdate').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-UpdateSolution90Jrs').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerUpdate").style.display = "block";
							document.getElementById("loaderUpdate").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		
		// Pour le blocs des prospections meventes
	
		$( ".ajouterProspestionMeventes" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-AjouterProspectionMevente').modal();
		});
		
		$( "#form-ajouterProspectionMevente" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != ' ' && fichierExcel != ' ') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterMevente').removeClass('hidden');
							$('.connectRegisterMevente').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterMevente').removeClass('hidden');
							$('.loaderRegisterMevente').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
		});
		
		$( ".detailsPropositionMeventes" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				designation = $(this).data('designation');
				codeArticle = $(this).data('article');
				
				$(".titleModal").text('Afficher les details de la prospection: '+codeArticle+'(' +designation+')');
			
			if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourProspectionMeventes').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourProspectionMeventes').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}
		});	
	
		$( ".miseJourProsMeventes" ).on('click', function(e) {
			e.preventDefault();
				
				var id = $(this).data('id'),
					url = $(this).data('url');
					designation = $(this).data('designation');
					codeArticle = $(this).data('article');
					
				$(".titleModal").text('Faire la mise a jour de l\'article: '+codeArticle+'(' +designation+')');
					
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourProspectionMeventes').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourProspectionMeventes').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}
				
				
		});
		
		$( ".statutProspectionMeventes" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				designation = $(this).data('designation');
				codeArticle = $(this).data('article');
					
			$(".titleModal1").text('Changer le statut de la proposition: '+codeArticle+'(' +designation+')');
			
			$('#modalStatutProspectionMevente').modal();

			$('.idProspectionMeventes').val(id);

		});
		
		$( "#btnEnCoursMevente" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspectionMeventes").val();
			var url = "index.php?p=ajax.prospectionMeventes.statutProspectionMeventes";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineMevente" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspectionMeventes").val();
			var url = "index.php?p=ajax.prospectionMeventes.statutProspectionMeventes";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleMevente" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProspectionMeventes").val();
			var url = "index.php?p=ajax.prospectionMeventes.statutProspectionMeventes";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".AddPilotes" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddPilotes').modal();
		});
		
		$( "#form-AddPilotes" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designation1').val();
		var url = $(this).attr('action');
		
            if (designation !='' && url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterPilote').removeClass('hidden');
								$('.connectPilote').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectPilote').removeClass('hidden');
								$('.loaderRegisterPilote').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierPilote" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdatePilotes').modal();
					document.getElementById("chargerPilote").style.display = "none";
					document.getElementById("loaderPilote").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsPilote').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerPilote").style.display = "block";
					document.getElementById("loaderPilote").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	// Pour le blos des obseletes
	
		$( ".ajouterObselete" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterObselete').modal();
		});
	
	// pour les prdts obseletes
	$( ".detailsObseletes" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsObseletes').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
		$( ".miseJourObseletes" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire des observcations CCIAL: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourObseletes').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourObseletes').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
			
	// Pour le blocles incidents logistique
	
		$( ".ajouterIncLogist" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterIncidentLogist').modal();
		});
		
		   $( "#form-ajouterIncidentLogist" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour l'incident logistique
		
		var pbLogist = $('#pbLogist').val();
		var actionLogist = $('#actionLogist').val();
		var nbrePanneLogist = $('#nbrePanneLogist').val();
		var serviceLogist = $('#serviceLogist').val();
		var numDSLogist = $('#numDSLogist').val();
		var delaiLogist = $('#delaiLogist').val();
		var observationLogist = $('#observationLogist').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && pbLogist != '' && actionLogist != '' && nbrePanneLogist != '' && serviceLogist != '' && numDSLogist != '' && delaiLogist != '' && observationLogist != '') {
				
				
				$('#validationAutres').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ pbLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Actions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ actionLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nbre de reccurence </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nbrePanneLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Service </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ serviceLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Num DS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ numDSLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Delai </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ delaiLogist +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationLogist +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationAutres').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'pbLogist='+pbLogist+'&nbrePanneLogist='+nbrePanneLogist+'&actionLogist='+actionLogist+'&actionLogist='+actionLogist+'&serviceLogist='+serviceLogist+'&numDSLogist='+numDSLogist+'&delaiLogist='+delaiLogist+'&observationLogist='+observationLogist,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterLogist').removeClass('hidden');
								$('.connectRegisterLogist').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterLogist').removeClass('hidden');
								$('.loaderRegisterLogist').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
		// pour les details de l'incidents logistiques
		$( ".detailsIncidentLogistique" ).on('click', function(e) {
				e.preventDefault();
				var id = $(this).data('id'),
					url = $(this).data('url');
					
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modal-DetailsIncidentLogist').modal();
						document.getElementById("charger").style.display = "none";
						document.getElementById("loader").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetails').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modal-details').hide();
						}
					},
					complete: function () {
						document.getElementById("charger").style.display = "block";
						document.getElementById("loader").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			});
			
			// Mise a jour des incidents logistique
				$( ".miseJourIncidentLogist" ).on('click', function(e) {
				e.preventDefault();

				var id = $(this).data('id'),
					url = $(this).data('url');
					
					if (id !=""){
						$.ajax({
							type: 'post',
							url: url,
							data: 'id='+id,
							datatype: 'json',
							beforeSend: function () {
								$('#modal-MiseJourIncidentLogist').modal();
								document.getElementById("chargerObs").style.display = "none";
								document.getElementById("loaderObs").style.display = "block";
							},
							success: function (json) {
								if(json.statuts == 0){
									$('.chargerDetailsObs').html(json.content);
								}else{
									alertify.notify(json.mes,'error',5);
									$('#modal-MiseJourIncidentLogist').hide();
								}
							},
							complete: function () {
								document.getElementById("chargerObs").style.display = "block";
								document.getElementById("loaderObs").style.display = "none";
							},
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
						
						}else{
							alert("Veuillez remplir tous les champs");
						}

			});
		
		// pour les presentation
		
		$( ".ajouterPresentation" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterPresentation').modal();
		});
		
		
		// pour les details presentation
		$( ".detailsPresentation" ).on('click', function(e) {
				e.preventDefault();
				var id = $(this).data('id'),
					url = $(this).data('url');
					
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modal-DetailsPresentation').modal();
						document.getElementById("charger").style.display = "none";
						document.getElementById("loader").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetails').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modal-details').hide();
						}
					},
					complete: function () {
						document.getElementById("charger").style.display = "block";
						document.getElementById("loader").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			});
			
			// Mise a jour des presentation gesnat
				$( ".miseJourPresentationStock" ).on('click', function(e) {
				e.preventDefault();

				var id = $(this).data('id'),
					url = $(this).data('url');
					
					if (id !=""){
						$.ajax({
							type: 'post',
							url: url,
							data: 'id='+id,
							datatype: 'json',
							beforeSend: function () {
								$('#modal-MiseJourPresentationStock').modal();
								document.getElementById("chargerObs").style.display = "none";
								document.getElementById("loaderObs").style.display = "block";
							},
							success: function (json) {
								if(json.statuts == 0){
									$('.chargerDetailsObs').html(json.content);
								}else{
									alertify.notify(json.mes,'error',5);
									$('#modal-MiseJourPresentationStock').hide();
								}
							},
							complete: function () {
								document.getElementById("chargerObs").style.display = "block";
								document.getElementById("loaderObs").style.display = "none";
							},
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
						
						}else{
							alert("Veuillez remplir tous les champs");
						}

			});
		
		
			// Mise a jour des presentation gesnat
				$( ".miseJourPresentationCcial" ).on('click', function(e) {
				e.preventDefault();

				var id = $(this).data('id'),
					url = $(this).data('url');
					
					if (id !=""){
						$.ajax({
							type: 'post',
							url: url,
							data: 'id='+id,
							datatype: 'json',
							beforeSend: function () {
								$('#modal-MiseJourPresentationCcial').modal();
								document.getElementById("chargerObs").style.display = "none";
								document.getElementById("loaderObs").style.display = "block";
							},
							success: function (json) {
								if(json.statuts == 0){
									$('.chargerDetailsObs').html(json.content);
								}else{
									alertify.notify(json.mes,'error',5);
									$('#modal-MiseJourPresentationCcial').hide();
								}
							},
							complete: function () {
								document.getElementById("chargerObs").style.display = "block";
								document.getElementById("loaderObs").style.display = "none";
							},
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
						
						}else{
							alert("Veuillez remplir tous les champs");
						}

			});
			
			// Mise a jour des presentation Achat
				$( ".miseJourPresentationAchat" ).on('click', function(e) {
				e.preventDefault();

				var id = $(this).data('id'),
					url = $(this).data('url');
					agence = $(this).data('agence');
					article = $(this).data('article');
					
					
				$(".titleModal1").text('Observation cote achat: '+article+' de l\'agence ' +agence);
					
					if (id !=""){
						$.ajax({
							type: 'post',
							url: url,
							data: 'id='+id,
							datatype: 'json',
							beforeSend: function () {
								$('#modal-MiseJourPresentationAchat').modal();
								document.getElementById("chargerObs1").style.display = "none";
								document.getElementById("loaderObs1").style.display = "block";
							},
							success: function (json) {
								if(json.statuts == 0){
									$('.chargerDetailsObs1').html(json.content);
								}else{
									alertify.notify(json.mes,'error',5);
									$('#modal-MiseJourPresentationAchat').hide();
								}
							},
							complete: function () {
								document.getElementById("chargerObs1").style.display = "block";
								document.getElementById("loaderObs1").style.display = "none";
							},
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
						
						}else{
							alert("Veuillez remplir tous les champs");
						}

			});
			
		// les prdts de 90 jours
		
			// pour retours
		
			$( ".addRetours90Jrs" ).on('click', function(e) {
				e.preventDefault();
				
				var codex3 = $(this).data('codex3'),
					designation = $(this).data('designation');
					qtite = $(this).data('qtite');
					famille = $(this).data('famille');
				
				$('#modalAddRetours').modal();
				    document.getElementById("codeArtRetour90J").value = codex3;
					document.getElementById("designationRetour90J").value = designation;
					document.getElementById("qtiteRetour90J").value = qtite;
					document.getElementById("familleRetour90J").value = famille;
			});
			
			$( "#form-addRetours90Jrs" ).on('submit', function(e) {
				e.preventDefault();
				
				// les informations pour le bloc retours
				
				var familleRetour1 = $('#familleRetour90J').val();
				var codeArtfamilleRetour1 = $('#codeArtRetour90J').val();
				var designationRetour1 = $('#designationRetour90J').val();
				var qtiteRetour1 = $('#qtiteRetour90J').val();
				var obserRetour1 = $('#obserRetour90J').val();
				var url = $(this).attr('action');
		
            if (url != '' && familleRetour1 != '' && codeArtfamilleRetour1 != '' && designationRetour1 != '' && qtiteRetour1 != '' && obserRetour1 != '') {
				
				
				$('#validationPrdts90Jrs').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtfamilleRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Stock </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ qtiteRetour1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ obserRetour1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationPrdts90Jrs').modal('hide');
					
					$.ajax({
						type: 'post',
						url:  url,
						data: 'familleRetour1='+familleRetour1+'&codeArtfamilleRetour1='+codeArtfamilleRetour1+'&designationRetour1='+designationRetour1+'&qtiteRetour1='+qtiteRetour1+'&obserRetour1='+obserRetour1,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationPrdts90Jrs').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
			
			// pour les relances clients dans les agences
		
			$( ".addVeille90Jrs" ).on('click', function(e) {
				e.preventDefault();
				
				var codex3 = $(this).data('codex3'),
					designation = $(this).data('designation');
					qtite = $(this).data('qtite');
					famille = $(this).data('famille');

				$('#modalAddVeilles').modal();
					document.getElementById("codeArtVeil90J").value = codex3;
					document.getElementById("designationArtVeil90J").value = designation;
					document.getElementById("qtiteArtVeil90J").value = qtite;
					document.getElementById("familleArtVeil90J").value = famille;
			});
			
			 $( "#form-addVeille90Jrs" ).on('submit', function(e) {
				e.preventDefault();
				
				// les informations pour le bloc veille
				
				var codeArtVeil1 = $('#codeArtVeil90J').val();
				var designationArtVeil1 = $('#designationArtVeil90J').val();
				var familleArtVeil1 = $('#familleArtVeil90J').val();
				var qtiteArtVeil1 = $('#qtiteArtVeil90J').val();
				var prixVeil1 = $('#prixVeil90J').val();
				var CategorieVeil1 = $('#CategorieVeil90J').val();
				var nomConcurrent = $('#nomConcurrent90J').val().split('_');
				var prixConCurrentVeil21 = $('#prixConCurrentVeil90J').val();
				var observationAg = $('#observationAg90J').val();
				
				var url = $(this).attr('action');
				
					if (url != '' && codeArtVeil1 != '' && designationArtVeil1 != ''  && familleArtVeil1 != '' && prixVeil1 != '' && CategorieVeil1 != '' && nomConcurrent != '' && prixConCurrentVeil21 != '' && qtiteArtVeil1 != '') {
						
						
						$('#validationPrdts90Jrs').modal('show');
						
						var content = ' <div class="profile-user-info profile-user-info-striped">'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Code Article </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ codeArtVeil1 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Designation </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ designationArtVeil1 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Famille </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ familleArtVeil1 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Prix Sorepco </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ prixVeil1 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Quantite </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ qtiteArtVeil1 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Nom Concurrent </div>'+

									'<div class="profile-info-value">'+
					'<span class="editable" id="username"> '+ nomConcurrent[1] +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Pric Conccurent </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ prixConCurrentVeil21 +' </span>'+
									'</div>'+
								'</div>'+
								'<div class="profile-info-row">'+
									'<div class="profile-info-name"> Observation </div>'+

									'<div class="profile-info-value">'+
										'<span class="editable" id="username"> '+ observationAg +' </span>'+
									'</div>'+
								'</div>'+
							'</div>'+
							'<div class="row" style="padding-top:25px; padding-left:150px;">'+
								'<div class="col-md-4">'+
									'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
								'</div>'+
								'<div class="col-md-4 text-center">'+
									'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
								'</div>'+
							'</div>';
						
						$('#contentVal').empty();
						$('#contentVal').append(content);
						
						var btnOui = $('#btnOui').val(); 
						var btnNon = $('#btnNon').val(); 
						
						$( "#btnOui" ).on('click', function(e) {
							e.preventDefault();
							
							$('#validationPrdts90Jrs').modal('hide');
								
							$.ajax({
								type: 'post',
								url:  url,
								data: 'codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&familleArtVeil1='+familleArtVeil1+'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&nomConcurrent='+nomConcurrent[0]+'&prixConCurrentVeil21='+prixConCurrentVeil21+'&observationAg='+observationAg+'&qtiteArtVeil1='+qtiteArtVeil1,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegister').removeClass('hidden');
										$('.connectRegister').addClass('hidden');
										
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json.mes);
										window.location.reload();
									}else if(json.statuts == 2){
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectRegister').removeClass('hidden');
										$('.loaderRegister').addClass('hidden');
										
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
						
						});
						
						$( "#btnNon" ).on('click', function(e) {
							
							$('#validationPrdts90Jrs').modal('hide');
							
						});
					
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				
			});
			
			// pour les relances clients dans les agences
			
			$( ".addActionCcial90Jrs" ).on('click', function(e) {
				e.preventDefault();
				
				var codex3 = $(this).data('codex3'),
					designation = $(this).data('designation');
					qtite = $(this).data('qtite');
					famille = $(this).data('famille');
					
				$('#modalAddActionsCcial').modal();
					document.getElementById("codeArtComm90Jrs").value = codex3;
					document.getElementById("designationArtComm90Jrs").value = designation;
					document.getElementById("qtiteComm90Jrs").value = qtite;
					document.getElementById("familleArtComm90Jrs").value = famille;
			});
			
			$( "#form-addActionCcial90Jrs" ).on('submit', function(e) {
				e.preventDefault();
				
				// les informations pour le bloc commercialisation
				
				var codeArtComm1 = $('#codeArtComm90Jrs').val();
				var designationArtComm1 = $('#designationArtComm90Jrs').val();
				var familleArtComm1 = $('#familleArtComm90Jrs').val();
				var qtiteComm1 = $('#qtiteComm90Jrs').val();
				var constatComm1 = $('#constatComm90Jrs').val();
				var recommendationComm1 = $('#recommendationComm90Jrs').val();
				
				var url = $(this).attr('action');
		
            if (url != '' && codeArtComm1 != '' && designationArtComm1 != '' && familleArtComm1 != '' && qtiteComm1 != '' && constatComm1 != '' && recommendationComm1 != '') {
				
				
				$('#validationPrdts90Jrs').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Quantite </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ qtiteComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ constatComm1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Recommandations </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ recommendationComm1 +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationPrdts90Jrs').modal('hide');
					
						
						$.ajax({
							type: 'post',
							url:  url,
							data: 'codeArtComm1='+codeArtComm1+'&designationArtComm1='+designationArtComm1+'&familleArtComm1='+familleArtComm1+'&qtiteComm1='+qtiteComm1+'&constatComm1='+constatComm1+'&recommendationComm1='+recommendationComm1,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
										alert(json.mes);
									}
							},
							
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationCommercialisation').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// pour les retours fournisseurs 90 Jrs
	$( ".detailRetour90Jrs" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				article = $(this).data('article');
				
				
			$(".titleModal").text('Afficher les details du retour: '+article+' de l\'agence ' +agence);
				
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailRetour90Jrs').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour les retours fournisseurs
	$( ".miseJourRetour90JrsStock" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				agence = $(this).data('agence');
				codeArticle = $(this).data('article');
				
			$(".titleModal").text('Faire la mise a jour du retour: '+codeArticle+' de l\'agence ' +agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourRetour90JrsStock').modal();
					document.getElementById("chargerRetour").style.display = "none";
					document.getElementById("loaderRetour").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerRetour").style.display = "block";
					document.getElementById("loaderRetour").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour la commercialisation prdts 90 jrs
	$( ".detailsCommercialisation90Jrs" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsCommercialisation90Jrs').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		$( ".miseJourCommercialisation90Jrs" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				$(".titleModal").text('Faire des observations du cote commercial: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourCommercialisation90Jrs').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourCommercialisation').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}
			});
			
		// pour les veilles 90 jours
		$( ".detailsVeille90Jrs" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsVeille90Jrs').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsVeille90Jrs').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour les veille 90 jours
		$( ".miseJourVeille90Jrs" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille90Jrs').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille90Jrs').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		
		// pour les reponses des campagnes
		
		$( ".obsCampagneAgence" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modal-AjouterObsAgence').modal();

			$('#idCampagne').val(id);
			
		});
		
		$( "#form-obsCampagneAgence" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var problemeRencontrer = $('#problemeRencontrer').val();
		var obsCampAgence = $('#obsCampAgence').val();
		var idCampagne = $('#idCampagne').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && problemeRencontrer != '' && obsCampAgence != '' && idCampagne != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'problemeRencontrer='+problemeRencontrer+'&obsCampAgence='+obsCampAgence+'&idCampagne='+idCampagne,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterCamp').removeClass('hidden');
							$('.connectRegisterCamp').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterCamp').removeClass('hidden');
							$('.loaderRegisterCamp').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires 111');
            }
        
    });
	
	
	
		// pour enregistrer les reponses des OT
		
		$( ".obsOTAgenceTest" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourReponseOT').modal();
							document.getElementById("chargerObsRepOT").style.display = "none";
							document.getElementById("loaderObsRepOT").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsRepOT').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourReponseOT').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsRepOT").style.display = "block";
							document.getElementById("loaderObsRepOT").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".obsOTAgence" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modal-AjouterObsAgenceOT').modal();

			$('#idOT').val(id);
			
		});
		
		$( "#form-obsOTAgence" ).on('submit', function(e) {
        e.preventDefault();
		
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
		var url = $(this).attr('action');
		
            if (url != '' && idOT != '' && qtiteDepart != '' && qtiteArrivee != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterOT').removeClass('hidden');
							$('.connectRegisterOT').addClass('hidden');
						},
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					complete: function () {
							$('.connectRegisterOT').removeClass('hidden');
							$('.loaderRegisterOT').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
		});
		
		// Pour recuperer les reponses des agences
		
		$( ".reponsesOT" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-ReponsesOTCcial').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-ReponsesOTCcial').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		
		/* pour les campagnes
		
		$( ".ajouterCampagne" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterCampagne').modal();
		});
		
		$( "#form-ajouterCampagne" ).on('submit', function(e) {
        e.preventDefault();
		
		var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
		var url = $(this).attr('action');
		
            if (url != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterCamp').removeClass('hidden');
							$('.connectRegisterCamp').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterCamp').removeClass('hidden');
							$('.loaderRegisterCamp').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    }); */
	
	
	$( ".miseJourCampagneCcial" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourCampagne').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourCampagne').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
	
	
	$( ".detailsCampagne" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsCampagne').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsCampagne').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourCampagneChefLigne" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourCampagne').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourCampagne').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		$( ".statutCampagne" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modalStatutCampagne').modal();
						document.getElementById("chargerObsCamp").style.display = "none";
						document.getElementById("loaderObsCamp").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetailsObsCamp').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modalStatutCampagne').hide();
						}
					},
					complete: function () {
						document.getElementById("chargerObsCamp").style.display = "block";
						document.getElementById("loaderObsCamp").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});

		});
		
		$( ".miseJourPV" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modalMiseJourPV').modal();
						document.getElementById("chargerPVCamp").style.display = "none";
						document.getElementById("loaderPVCamp").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetailsPVCamp').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modalMiseJourPV').hide();
						}
					},
					complete: function () {
						document.getElementById("chargerPVCamp").style.display = "block";
						document.getElementById("loaderPVCamp").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});

		});
		
		$( ".obsCampReponse" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modal-detailsCampReponse').modal();
						document.getElementById("chargerObsCampReponse").style.display = "none";
						document.getElementById("loaderObsCampReponse").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetailsObsCamp').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modal-detailsCampReponse').hide();
						}
					},
					complete: function () {
						document.getElementById("chargerObsCampReponse").style.display = "block";
						document.getElementById("loaderObsCampReponse").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});

		});

		
		$( "#statutCampagne" ).on('click', function(e) {
			e.preventDefault();


			var id = $(".idCampagne").val();
			var url = "index.php?p=ajax.campagne.statutCampagne";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		
		// pour l'ajout des suivi OT
		
		$( ".ajouterSuiviOT" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterSuiviOT').modal();
		});
		
		 $( "#form-ajouterSuiviOT" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && dateDebutOT != '' && dateFinOT != '' && numOT != '' && rubriqueOT != '' && piloteOT != '' && numDSOT != '' && superviseurOT != ''  && butOT != ''  && nomSuperviseur != '' && descriptionOT != '' && numeroLot != '' && pieceJointeOT != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterClt').removeClass('hidden');
							$('.connectRegisterOT').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterOT').removeClass('hidden');
							$('.loaderRegisterOT').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires !!!');
            }
        
    });
	
	$( ".detailsSuiviOT" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsSuiviOT').modal();
					document.getElementById("charger").style.display = "none";
					document.getElementById("loader").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsSuiviOT').hide();
					}
				},
				complete: function () {
					document.getElementById("charger").style.display = "block";
					document.getElementById("loader").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	$( ".miseJourOTAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourOT').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourOT').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
	// Mise a jour des informations de L'OT
		$( ".miseJourOtCcial2" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourOT').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourOT').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
	$( ".miseJourOTChefLigne" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourOT').modal();
					document.getElementById("chargerObs").style.display = "none";
					document.getElementById("loaderObs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourOT').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObs").style.display = "block";
					document.getElementById("loaderObs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
			
		$( "#btnEnCoursOT" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idOT").val();
			var url = "index.php?p=ajax.OT.statutOT";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineOT" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idOT").val();
			var url = "index.php?p=ajax.OT.statutOT";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleOT" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idOT").val();
			var url = "index.php?p=ajax.OT.statutOT";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( ".statutOT" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutOT').modal();

			$('.idOT').val(id);

		});
		
		$( ".annulerSuiviClient" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutAnnuleSuiviClient').modal();

			$('.idRelanceClt').val(id);

		});
		
		$( "#btnAnnuleRelAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idRelanceClt").val();
			var url = "index.php?p=ajax.relanceClt.statutRelance";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		$( ".annulerAccord" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			$('#modalStatutAnnuleAccord').modal();

			$('.idAccord').val(id);

		});
		
		$( "#btnAnnuleAccord2" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAccord").val();
			var url = "index.php?p=ajax.accord.statutAccord";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		// pour les solutions agences
		
		$( ".AddSolutionAg" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalAddSolutionAg').modal();
			
		});
		
		$( "#form-AddSolutionAg1" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var typedifficulte = $('#typedifficulte').val();
		var pilote = $('#pilote').val();
		var service = $('#service').val();
		var contact = $('#contact').val();
		var description = $('#description').val();
		
		
		var url = $(this).attr('action');
		
            if (url != '' && typedifficulte != '' && pilote != '' && service != '' && contact != '' && description != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'typedifficulte='+typedifficulte+'&pilote='+pilote+'&service='+service+'&contact='+contact+'&description='+description,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterOT').removeClass('hidden');
							$('.connectRegisterOT').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterOT').removeClass('hidden');
							$('.loaderRegisterOT').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".miseJourSolutionAg" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateSolutionAg').modal();
					document.getElementById("chargerAg").style.display = "none";
					document.getElementById("loaderAg").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAg').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-UpdateSolutionAg').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAg").style.display = "block";
					document.getElementById("loaderAg").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
		
		//  Les informations sur le javascript des clients prestiges
		
		$( ".ajouterCltPrestige" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-AjouterCltPrestige').modal();
			
		});
		
		$( "#form-ajouterCltPrestige" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var nomClientPrestige = $('#nomClientPrestige').val();
		var vendeurPrestige = $('#vendeurPrestige').val();
		var typeClient = $('#typeClient').val();
		var telephonePrestige = $('#telephonePrestige').val();
		var valeurAchats = $('#valeurAchats').val();
		var codeArtCamp = $('.codeArtCamp').val();
		var observationClient = $('#observationClient').val();
		
		
		var url = $(this).attr('action');
		
            if (url != '' && nomClientPrestige != '' && vendeurPrestige != '' && typeClient != '' && telephonePrestige != '' && valeurAchats != '' && codeArtCamp != '' && observationClient != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'nomClientPrestige='+nomClientPrestige+'&vendeurPrestige='+vendeurPrestige+'&typeClient='+typeClient+'&telephonePrestige='+telephonePrestige+'&valeurAchats='+valeurAchats+'&codeArtCamp='+codeArtCamp+'&observationClient='+observationClient,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAnnuaire').removeClass('hidden');
							$('.connectAnnuaire').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							// window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAnnuaire').removeClass('hidden');
							$('.loaderRegisterAnnuaire').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".detailsCltPrest" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsCltPrestige').modal();
					document.getElementById("chargerCltPrestige").style.display = "none";
					document.getElementById("loaderCltPrestige").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsPrestige').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsCltPrestige').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerCltPrestige").style.display = "block";
					document.getElementById("loaderCltPrestige").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour les annuaires
		
		$( ".AddAnnuaire" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalAddAnnuaire').modal();
			
		});
		
		$( "#form-AddAnnuaire" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var nomChef = $('#nomChef').val();
		var telephone = $('#telephone').val();
		var matricule = $('#matricule').val();
		var type = $('#type').val();
		var site = $('#site').val();
		var poste = $('#poste').val();
		var categorie = $('#categorie').val();
		
		
		var url = $(this).attr('action');
		
            if (url != '' && nomChef != '' && telephone != '' && matricule != '' && type != '' && site != '' && poste != '' && categorie != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'nomChef='+nomChef+'&telephone='+telephone+'&matricule='+matricule+'&type='+type+'&site='+site+'&poste='+poste+'&categorie='+categorie,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAnnuaire').removeClass('hidden');
							$('.connectAnnuaire').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAnnuaire').removeClass('hidden');
							$('.loaderRegisterAnnuaire').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".miseJourAnnuaire" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateAnnuaire').modal();
					document.getElementById("chargerAnnuaire").style.display = "none";
					document.getElementById("loaderAnnuaire").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAnnuaire').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-UpdateAnnuaire').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAnnuaire").style.display = "block";
					document.getElementById("loaderAnnuaire").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});

		});
	
		// pour les relances clients dans les agences
		
		$( ".ajouterRelance" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterNewClient').modal();
		});
		
		
		// pour les archives de plaques
		
		$( "#form-searchAgenceArchives" ).on('submit', function(e) {
				e.preventDefault();
				
					var selectAg = $('.selectAg').val();
					
					var url = 'index.php?p=ajax.home.searchAgenceArchives';
					
						if (url != '' && selectAg != '') {
							
							$.ajax({
								type: 'post',
								url:  url,
								data: 'selectAg='+selectAg,
								datatype: 'json',
								
								beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
								success: function (json) {
									if (json.statuts == 0){
										window.location.href ="index.php?p=home.plaquesAgencesArchives&agence="+json.mes;
									}else{
										alert(json.mes);
									}
								},
									
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							});
							
						}else{
							
							alert('Veuillez choisir une agence');
						}
								
				});
		
		
		// la mise jour des plaques par agences
		
			$( "#form-searchAgence" ).on('submit', function(e) {
				e.preventDefault();
				
					var selectAg = $('.selectAg').val();
					
					var url = 'index.php?p=ajax.home.searchAgence';
					
						if (url != '' && selectAg != '') {
							
							$.ajax({
								type: 'post',
								url:  url,
								data: 'selectAg='+selectAg,
								datatype: 'json',
								
								beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
								success: function (json) {
									if (json.statuts == 0){
										window.location.href ="index.php?p=home.plaquesAgences&agence="+json.mes;
									}else{
										alert(json.mes);
									}
								},
									
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							});
							
						}else{
							
							alert('Veuillez choisir une agence');
						}
								
				});
				
			$( ".miseJourPlaques" ).on('click', function(e) {
			e.preventDefault();

			var url = $(this).data('url'),
				article = $(this).data('article');
				designation = $(this).data('designation');
				famille = $(this).data('famille');
				agence = $(this).data('agence');
				
				if (url != '' && article != '' && designation != '' && famille != '' && agence != '') {
											
					$('#validationPlaques').modal('show');
					
					var content = ' <div class="profile-user-info profile-user-info-striped">'+
							'<div class="profile-info-row">'+
								'<div class="profile-info-name"> Code Article </div>'+

								'<div class="profile-info-value">'+
									'<span class="editable" id="username"> '+ article +' </span>'+
								'</div>'+
							'</div>'+
							'<div class="profile-info-row">'+
								'<div class="profile-info-name"> Designation </div>'+

								'<div class="profile-info-value">'+
									'<span class="editable" id="username"> '+ designation +' </span>'+
								'</div>'+
							'</div>'+
							'<div class="profile-info-row">'+
								'<div class="profile-info-name"> Famille </div>'+

								'<div class="profile-info-value">'+
									'<span class="editable" id="username"> '+ famille +' </span>'+
								'</div>'+
							'</div>'+
						'</div>'+
						'<div class="row" style="padding-top:25px; padding-left:150px;">'+
							'<div class="col-md-4">'+
								'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
							'</div>'+
							'<div class="col-md-4 text-center">'+
								'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
							'</div>'+
						'</div>';
					
					$('#contentPlaques').empty();
					$('#contentPlaques').append(content);
					
					var btnOui = $('#btnOui').val(); 
					var btnNon = $('#btnNon').val(); 
					
					$( "#btnOui" ).on('click', function(e) {
						e.preventDefault();
						
						$('#validationPlaques').modal('hide');
						
							$.ajax({
							type: 'post',
							url:  url,
							data: 'article='+article+'&designation='+designation+'&famille='+famille+'&agence='+agence,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegister').removeClass('hidden');
									$('.connectRegister').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.href ="index.php?p=home.plaquesAgences&agence="+json.agence;
								}else{
									alert(json.mes);
								}
							},					
							complete: function () {
									$('.connectRegister').removeClass('hidden');
									$('.loaderRegister').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
					
					});
					
					$( "#btnNon" ).on('click', function(e) {
						
						$('#validationRupture').modal('hide');
						
					});
				}else{
					alert('Veuillez rensiegner tous les champs obligatoires');
				}

		   });
		// pour les articles en fort rotation
		
		$( ".ajouterRotation" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-SearchArticleRotation').modal();
		});
		
		
		$( "#form-SearchArticleRotation" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleRotation = $('#articleRotation').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleRotation != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleRotation='+articleRotation,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							var agences = json.agences.split(',');
							var ligne = '';
							
							 for(var i = 0; i < agences.length-1; i++){
								
								var detailAgence = agences[i].split('_');
								
							    ligne  +=  '<option value="'+detailAgence[0]+'_'+detailAgence[1]+'"> '+detailAgence[1]+'</option>';
								
							}
							
							//alert(article);
							
							$('#modal-AjouterRotation').modal('show');
							
							var content = '<form action="#" id="form-ajouterRotation1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtRup1" name="codeArtRup1" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtRup1" id="familleArtRup1" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtRup1" id="designationArtRup1" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Site</label>'+
												'<select type="text" class="form-control" id="idAgence" name="idAgence">'+
													'<option selected="selected" value="">Choisir le site</option>'+
													ligne+
													
												'</select>'+
												
												'<label for="form-field-8">Stock</label>'+
							
												'<input class="form-control" id="stockRotation" name="stockRotation"  placeholder="Stock" required />'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerRotation').empty();
							  $('#chargerRotation').append(content);
							  
							  $( "#form-ajouterRotation1" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterRotation').modal('hide');
								
									var codeArtRup1 = $('#codeArtRup1').val();
									var designationArtRup1 = $('#designationArtRup1').val();
									var familleArtRup1 = $('#familleArtRup1').val();
									var stockRotation = $('#stockRotation').val();
									var idAgence = $('#idAgence').val();
									
									
									
									var url = 'index.php?p=ajax.rotation.ajouterRotation';
									
										if (url != '' && codeArtRup1 != '' && designationArtRup1 != '' && familleArtRup1 != '' && stockRotation != ''&& idAgence != '') {
											
											$('#validationRotation').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Stock </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ stockRotation +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Agence </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ idAgence +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentVal').empty();
											$('#contentVal').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationRotation').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtRup1='+codeArtRup1+'&designationArtRup1='+designationArtRup1+'&familleArtRup1='+familleArtRup1+'&stockRotation='+stockRotation+'&idAgence='+idAgence,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRotation').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
		
				
		// pour les articles les ruptures
		
		$( "#form-searchArticle" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleRup = $('#articleRup').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleRup != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleRup='+articleRup,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterRupture').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterRupture1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtRup1" name="codeArtRup1" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtRup1" id="familleArtRup1" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtRup1" id="designationArtRup1" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Observation</label>'+
							
												'<textarea class="form-control" id="observationRup" name="observationRup"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerRupture').empty();
							  $('#chargerRupture').append(content);
							  
							  $( "#form-ajouterRupture1" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterRupture').modal('hide');
								
									var codeArtRup1 = $('#codeArtRup1').val();
									var designationArtRup1 = $('#designationArtRup1').val();
									var familleArtRup1 = $('#familleArtRup1').val();
									var observationRup = $('#observationRup').val();
									
									var url = 'index.php?p=ajax.ruptures.ajouterRupture';
									
										if (url != '' && codeArtRup1 != '' && designationArtRup1 != '' && familleArtRup1 != '' && observationRup != '') {
											
											$('#validationRupture').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtRup1 +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Observation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationRup +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentVal').empty();
											$('#contentVal').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationRupture').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtRup1='+codeArtRup1+'&designationArtRup1='+designationArtRup1+'&familleArtRup1='+familleArtRup1+'&observationRup='+observationRup,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRupture').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	
	
	$( "#form-searchArticleVeille" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleVeille = $('#articleVeille').val();
		//alert(articleVeille);
		var url = $(this).attr('action');
		
            if (url != '' && articleVeille != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleVeille='+articleVeille,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						//alert(json);
					success: function (json) {
						//alert('Test de fonctionnement');
						if (json.statuts == 0){
						//	alert(json.lotArts);
							var article = json.article.split("_");
							// alert(article);
							var concurrents = json.concurrents.split(',');
							
							// liste des concurrents avec famille
							var concurrentsFamille = json.concurrentsFamille.split('!');
							
							
							var lotsArts = json.lotArts.split(',');
						//	alert('Test de fonctionnements');
							
							var ligne = '';
							var ligne2 = '';
							var ligne3 = '';
							
							$('#modal-AjouterVeille').modal('show');
							
							// pour les concurrents 
							
							 for(var i = 0; i < concurrents.length-1; i++){
								
								var detailConcurrent = concurrents[i].split('_');
								
							    ligne  +=  '<option value="'+detailConcurrent[0]+'"> '+detailConcurrent[1]+'</option>';
								
								} 
								
							// Pour les concurrents avec famille	
								for(var i = 0; i < concurrentsFamille.length-1; i++){
								
									var detailConcurrentsFamille = concurrentsFamille[i].split('_');
									
										var familleDetail = detailConcurrentsFamille[2].split(',');
										
										 if(familleDetail.includes(article[0]) === true){
											
											ligne3  +=  '<option value="'+detailConcurrentsFamille[0]+'"> '+detailConcurrentsFamille[1]+'</option>';
										} 
								
								} 
								
								// alert(ligne3);
								
								for(var i = 0; i < lotsArts.length-1; i++){
								
							    ligne2  +=  '<option value="'+lotsArts[i]+'"> '+lotsArts[i]+'</option>';
								
								}
							
							var content = '<form action="#" id="form-ajouterVeille1">'+
										'<div class="row">'+
											'<center>'+
												'<div class="row alert alert-block alert-info" style="width: 90%; margin-top: 15px; height: 110px; ">'+
													'<i class="ace-icon fa fa-refresh green"></i>'+
													'<span> Suite a une demande de la direction nous avons ajouter un champ pour les concurrents preferenciels (Les concurrents qui passent en priorite selon la famille d\'article) , donc le principe est de remplir soit le concurrent simple soit le Concurrent preferentiel mais pas les 2 a la fois </span> </br>'+
											'</center>'+
										'</div>'+
										
										'<div class="row">'+
											
											'<label for="form-field-8">Code Article</label>'+
						
											'<input type="Text" class="form-control" id="codeArtVeil1" name="codeArtVeil1" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
											
											'<label for="form-field-8">Famille</label>'+
						
											'<input type="Text" class="form-control familleArtVeil1" id="familleArtVeil1" value="'+article[0]+'" name="familleArtVeil1" placeholder="Entrer la famille de l\'article" readonly />'+
											
											'<label for="form-field-8">Designation</label>'+
						
											'<input type="Text" class="form-control designationArtVeil1" id="designationArtVeil1" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />'+
								
											'<label for="form-field-8">Categorie Client</label>'+
											
											'<select type="text" class="form-control" id="CategorieVeil1" name="CategorieVeil1">'+
												'<option selected="selected" value="">Choisir la categorie du client</option>'+
												'<option value=" B2C"> B2C</option>'+
												'<option value=" B2R"> B2R</option>'+
											'</select>'+
											
											'<label for="form-field-8">Prix SOREPCO</label>'+
											
											'<input type="Text" class="form-control" id="prixVeil1" name="prixVeil1" placeholder="Entrer le prix" />'+
											
											'<label for="form-field-8">Nom Concurrent</label>'+
											
											'<select type="text" class="form-control" id="nomConcurrent" name="nomConcurrent1">'+
													'<option selected="selected" value="">Choisir le concurrent</option>'+
													ligne+
													
											'</select>'+
											
											'<label for="form-field-8">Nom Concurrent preferenciel </label>'+
											
											'<select type="text" class="form-control" id="nomConcurrentFamille" name="nomConcurrent1Famille">'+
													'<option selected="selected" value="">Choisir le concurrent</option>'+
													ligne3+
													
											'</select>'+
											
											'<label for="form-field-8">Prix Concurrent </label>'+
											
											'<input type="Text" class="form-control" id="prixConCurrentVeil21" name="prixConCurrentVeil21" placeholder="Entrer le prix" />'+
											
											'<div class="col-sm-12">'+
									
												'<label for="form-field-8">Observation</label>'+
												
												'<textarea class="form-control" id="observationAg" name="observationAg" placeholder="Description"></textarea>'+
												
											'</div>'+
										
										'</div>'+
										
										'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
											'<div class="col-md-4">'+

											'</div>'+
											'<div class="col-md-4">'+

											'</div>'+
											'<div class="col-md-4 right" >'+
												'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
											'</div>'+
										'</div>'+
										'<div class="hidden loaderRegister">'+
											'<center>'+
												'<h2 class="header smaller lighter grey">'+
													'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
												'</h2>'+
											'</center>'+
										'</div>'+
											
									  '</form>';
										  
							  $('#chargerVeille').empty();
							  $('#chargerVeille').append(content);
							  
							  
							  $( "#form-ajouterVeille1" ).on('submit', function(e) {
								e.preventDefault();
								
								$('#modal-AjouterVeille').modal('hide');
								// les informations pour le bloc veille
								
								var codeArtVeil1 = $('#codeArtVeil1').val();
								var designationArtVeil1 = $('#designationArtVeil1').val();
								var familleArtVeil1 = $('#familleArtVeil1').val();
								var prixVeil1 = $('#prixVeil1').val();
								var CategorieVeil1 = $('#CategorieVeil1').val();
								var nomConcurrent = $('#nomConcurrent').val().split('_');
								var nomConcurrentFamille = $('#nomConcurrentFamille').val().split('_');
								var prixConCurrentVeil21 = $('#prixConCurrentVeil21').val();
								var observationAg = $('#observationAg').val();
								
								var url = 'index.php?p=ajax.veille.ajouterVeille';
								
									if (url != '' && codeArtVeil1 != '' && designationArtVeil1 != ''  && familleArtVeil1 != '' && prixVeil1 != '' && CategorieVeil1 != '' && (nomConcurrent != '' || nomConcurrentFamille != '')  && prixConCurrentVeil21 != '') {
										
										
										$('#validationVeille').modal('show');
										
										var content = ' <div class="profile-user-info profile-user-info-striped">'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Code Article </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ codeArtVeil1 +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Designation </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ designationArtVeil1 +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Famille </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ familleArtVeil1 +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Prix Sorepco </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ prixVeil1 +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Nom Concurrent </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ nomConcurrent[0] +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Nom Concurrent preferenciel </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ nomConcurrentFamille[0] +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Pric Conccurent </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ prixConCurrentVeil21 +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Observation </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ observationAg +' </span>'+
													'</div>'+
												'</div>'+
											'</div>'+
											'<div class="row" style="padding-top:25px; padding-left:150px;">'+
												'<div class="col-md-4">'+
													'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
												'</div>'+
												'<div class="col-md-4 text-center">'+
													'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
												'</div>'+
											'</div>';
										
										$('#contentVal').empty();
										$('#contentVal').append(content);
										
										var btnOui = $('#btnOui').val(); 
										var btnNon = $('#btnNon').val(); 
										
										$( "#btnOui" ).on('click', function(e) {
											e.preventDefault();
											
											$('#validationVeille').modal('hide');
												
											$.ajax({
												type: 'post',
												url:  url,
												data: 'codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&familleArtVeil1='+familleArtVeil1+
												'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&nomConcurrent='+nomConcurrent+'&nomConcurrentFamille='+nomConcurrentFamille+
												'&prixConCurrentVeil21='+prixConCurrentVeil21+'&observationAg='+observationAg,
												datatype: 'json',
												
												beforeSend: function () {
														$('.loaderRegister').removeClass('hidden');
														$('.connectRegister').addClass('hidden');
														
													},
													
												success: function (json) {
													if (json.statuts == 0){
														alert(json.mes);
														window.location.reload();
													}else if(json.statuts == 2){
														alert(json.mes);
														window.location.reload();
													}else{
														alert(json.mes);
													}
												},
												
												complete: function () {
														$('.connectRegister').removeClass('hidden');
														$('.loaderRegister').addClass('hidden');
														
													},
													
												error: function(jqXHR, textStatus, errorThrown){
													alert('erreur : '+errorThrown);
												}
											});
										
										});
										
										$( "#btnNon" ).on('click', function(e) {
											
											$('#validationVeille').modal('hide');
											
										});
									
									}else{
										alert('Veuillez rensiegner tous les champs obligatoires');
									}
								
							});
							  
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   
	   // pour les articles les ruptures
		
		$( "#form-searchArticleAccord" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var codeArtAccord = $('#codeArtAccord').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtAccord != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeArtAccord='+codeArtAccord,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					 success: function (json) {
						if (json.statuts == 0){
							
							// alert('Test de foncteionnement');
							
							var article = json.article.split('_');
							
							$('#modal-AjouterAccordFact').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterAccord1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtAccord" name="codeArtAccord" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtRup1" id="familleArtRup1" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationAccord" id="designationAccord" value="'+article[1]+'"  name="designationAccord" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Prix de gros Actuel</label>'+
							
												'<input type="Text" class="form-control" id="prixGrosActuel" name="prixGrosActuel" value="'+article[4]+'" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Prix de demi Actuel</label>'+
											
												'<input type="Text" class="form-control" id="prixDemiGrosActuel" name="prixDemiGrosActuel" value="'+article[5]+'" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Pilote</label>'+
												
												'<input type="Text" class="form-control" id="piloteAccord" name="piloteAccord" placeholder="Entrer le nom du pilote"  />'+
												
												'<label for="form-field-8">Client</label>'+
												
												'<input type="Text" class="form-control" id="ClientAccord" name="ClientAccord" placeholder="Entrer le nom du client"  />'+
												
												'<label for="form-field-8"> Prix Souhaite </label>'+
												
												'<input type="Text" class="form-control" id="prixSouhaite" name="prixSouhaite" placeholder="Entrer le prix souhaite par le client"  />'+
											'</div>'+
											
											'<div class="col-sm-12">'+
												
												'<label for="form-field-8">Motivation du vendeur</label>'+
												
												'<textarea class="form-control" id="motivation" name="observation" placeholder="Description"></textarea>'+
												
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerAccord').empty();
							  $('#chargerAccord').append(content);
							  
							  $( "#form-ajouterAccord1" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour les accords facturations	
								
								var codeArtAccord = $('#codeArtAccord').val();
								var designationAccord = $('#designationAccord').val();
								var prixGrosActuel = $('#prixGrosActuel').val();
								var prixDemiGrosActuel = $('#prixDemiGrosActuel').val();
								var piloteAccord = $('#piloteAccord').val();
								var ClientAccord = $('#ClientAccord').val();
								var prixSouhaite = $('#prixSouhaite').val();
								var motivation = $('#motivation').val();
								
								var url = 'index.php?p=ajax.accord.ajouterAccord';
								
									if (url != '' && codeArtAccord != '' && designationAccord != '' && prixGrosActuel != '' && prixDemiGrosActuel != '' && piloteAccord != '' && ClientAccord != '' && prixSouhaite != '' && motivation != '') {
										
										$.ajax({
											type: 'post',
											url:  url,
											data: 'codeArtAccord='+codeArtAccord+'&designationAccord='+designationAccord+'&prixGrosActuel='+prixGrosActuel+'&prixDemiGrosActuel='+prixDemiGrosActuel+'&piloteAccord='+piloteAccord+'&ClientAccord='+ClientAccord+'&prixSouhaite='+prixSouhaite+'&motivation='+motivation,
											datatype: 'json',
											
											beforeSend: function () {
													$('.loaderRegisterCamp').removeClass('hidden');
													$('.connectRegisterCamp').addClass('hidden');
													
												},
												
											success: function (json) {
												if (json.statuts == 0){
													alert(json.mes);
													window.location.reload();
												}else if(json.statuts == 2){
													alert(json.mes);
													window.location.reload();
												}else{
													alert(json.mes);
												}
											},
											
											complete: function () {
													$('.connectRegisterCamp').removeClass('hidden');
													$('.loaderRegisterCamp').addClass('hidden');
													
												},
												
											error: function(jqXHR, textStatus, errorThrown){
												alert('erreur : '+errorThrown);
											}
										});
									
									}else{
										alert('Veuillez rensiegner tous les champs obligatoires !!!');
									}
								
							});
							  
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   
	   // pour les articles les ruptures
		
		$( "#form-searchArticlePresentation" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var codeArtPres = $('#codeArtPres').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtPres != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeArtPres='+codeArtPres,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterPresentation1').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterPresentation1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtPres" name="codeArtPres" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtPres" id="familleArtPres" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtPres" id="designationArtPres" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Observation</label>'+
							
												'<textarea class="form-control" id="observationPres" name="observationPres"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPresentation').empty();
							  $('#chargerPresentation').append(content);
							  
							  $( "#form-ajouterPresentation1" ).on('submit', function(e) {
									e.preventDefault();
									
									// les informations pour le bloc rupture
									$('#modal-AjouterPresentation1').modal('hide');
									
									var codeArtPres = $('#codeArtPres').val();
									var designationArtPres = $('#designationArtPres').val();
									var familleArtPres = $('#familleArtPres').val();
									var observationPres = $('#observationPres').val();
									
									var url = 'index.php?p=ajax.presentation.ajouterPresentation';
									
										if (url != '' && codeArtPres != '' && designationArtPres != '' && familleArtPres != '' && observationPres != '') {
											
											$('#validationRupture').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtPres +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtPres +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtPres +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Observation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationPres +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentVal').empty();
											$('#contentVal').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationRupture').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtPres='+codeArtPres+'&designationArtPres='+designationArtPres+'&familleArtPres='+familleArtPres+'&observationPres='+observationPres,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRupture').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								});
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   // pour les articles les ruptures
		
		$( "#form-searchArticleObselete" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var codeObselete = $('#codeObselete').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeObselete != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeObselete='+codeObselete,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterObselete1').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterObselete1">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeObselete" name="codeObselete" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleObselete" id="familleObselete" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationObselete" id="designationObselete" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Quantite</label>'+
							
												'<input type="number" class="form-control" id="qtiteObselete" name="qtiteObselete" placeholder="Entrer la quantite des articles" min="0" required />'+
												
												'<label for="form-field-8">Observation</label>'+
							
												'<textarea class="form-control" id="observationObselete" name="observationObselete"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerObselete').empty();
							  $('#chargerObselete').append(content);
							  
							   $( "#form-ajouterObselete1" ).on('submit', function(e) {
									e.preventDefault();
									
									// les informations pour le bloc rupture
									
									var codeObselete = $('#codeObselete').val();
									var familleObselete = $('#familleObselete').val();
									var designationObselete = $('#designationObselete').val();
									var qtiteObselete = $('#qtiteObselete').val();
									var observationObselete = $('#observationObselete').val();
									
									var url = 'index.php?p=ajax.obseletes.ajouterObseletes';;
									
										if (url != '' && codeObselete != '' && familleObselete != '' && designationObselete != '' && qtiteObselete != '' && observationObselete != '') {
												
												$.ajax({
													type: 'post',
													url:  url,
													data: 'codeObselete='+codeObselete+'&designationObselete='+designationObselete+'&familleObselete='+familleObselete+'&qtiteObselete='+qtiteObselete+'&observationObselete='+observationObselete,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegisterObs').removeClass('hidden');
															$('.connectRegisterObs').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegisterObs').removeClass('hidden');
															$('.loaderRegisterObs').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	 
     //Pour les article non presesnts en ag presents en magasins
	 
	   $( "#form-searchArt" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var Sites = $('#Sites').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && Sites != '') {
				
				alert('foncteionnement test 1');
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'Sites='+Sites,
					datatype: 'json',

					//alert('foncteionnement test 2');
					
					beforeSend: function () {
							$('.loaderSearch').removeClass('hidden');
							$('.validation').addClass('hidden');
							
						},
						//alert('foncteionnement test 3');
						
					success: function (json) {
						alert(json);
						if (json.statuts == 0){
							alert('foncteionnement test 4');
							document.getElementById("resultTab1").innerHTML = "";
							$('#resultTab1').html(json.content);
						}else{
							alert('foncteionnement test 5');
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.validation').removeClass('hidden');
							$('.loaderSearch').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des reajustement de commande
	
		$( ".ajouterAjustCde" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchAjustCde').modal();
		});
		
	$( "#form-searchArticleAjustCde" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleAjustCde = $('#articleAjustCde').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleAjustCde != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleAjustCde='+articleAjustCde,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArtDispo = json.QteArtDispo.split('_');
							var QteArt = json.QteArt;
							
							var qtiteProd = parseInt(QteArtDispo[1]);
							
							// alert(QteArtDispo[1]);
							// alert(QteArtDispo[1].localeCompare('.0000000000000'));
							
							if(QteArtDispo[1] == .0000000000000){
								
								qtiteProd = 1
							}
							
							// alert(QteArtDispo);
							// alert(parseInt(qtiteProd));
							
							$('#modal-AjouterAjustCde').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterAjustCde">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtAjust" name="codeArtRup1" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtAjust" id="familleArtAjust" value="'+article[0]+'" name="familleArtAjust" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtAjust" id="designationArtAjust" value="'+article[1]+'"  name="designationArtAjust" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Ventes sur 3 mois</label>'+
							
												'<input type="Text" class="form-control ventes3Mois" id="ventes3Mois" value="'+QteArt+'"  name="ventes3Mois" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Stock a date tout reseau</label>'+
							
												'<input type="Text" class="form-control stockToutReseau" id="stockToutReseau" value="'+parseInt(QteArtDispo[2])+'"  name="stockToutReseau" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Pilote</label>'+
							
												'<input type="Text" class="form-control piloteArtAjust" id="piloteArtAjust" name="piloteArtAjust" placeholder="Entrer le pilote" />'+
												
												'<label for="form-field-8">Quantite déjà commander </label>'+
							
												'<input type="Text" class="form-control qtiteProdArtAjust" id="qtiteProdArtAjust" value="'+parseInt(qtiteProd)+'" name="qtiteProdArtAjust" placeholder="Entrer la quantite en production" readonly />'+
												
												'<label for="form-field-8"> Quantité a réajuster </label>'+
							
												'<input type="Text" class="form-control qtiteArtReajuster" id="qtiteArtReajuster"  name="qtiteArtReajuster" placeholder="Entrer la quantite à réajuster" />'+
												
												'<label for="form-field-8"> Estimation de ventes sur 4 mois </label>'+
							
												'<input type="Text" class="form-control qtiteArtAjust" id="qtiteArtAjust"  name="qtiteArtAjust" placeholder="Entrer la quantite proposer" />'+
												
												'<label for="form-field-8">Justificatif</label>'+
							
												'<textarea class="form-control" id="justificatifAjust" name="justificatifAjust"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerAjust').empty();
							  $('#chargerAjust').append(content);
							  
							  $( "#form-ajouterAjustCde" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterAjustCde').modal('hide');
								
									var codeArtAjust = $('#codeArtAjust').val();
									var designationArtAjust = $('#designationArtAjust').val();
									var familleArtAjust = $('#familleArtAjust').val();
									var piloteArtAjust = $('#piloteArtAjust').val();
									var qtiteProdArtAjust = $('#qtiteProdArtAjust').val();
									var ventes3Mois = $('#ventes3Mois').val();
									var qtiteArtAjust = $('#qtiteArtAjust').val();
									var qtiteArtReajuster = $('#qtiteArtReajuster').val();
									var justificatifAjust = $('#justificatifAjust').val();
								//	alert(ventes3Mois);
									var url = 'index.php?p=ajax.ajustCde.ajouterajustCde';
									
										if (url != '' && codeArtAjust != '' && designationArtAjust != '' && familleArtAjust != '' && piloteArtAjust != '' && qtiteProdArtAjust != '' && qtiteArtAjust != '' && justificatifAjust != '' && ventes3Mois != '' && qtiteArtReajuster != '') {
											
											$('#validationAjust').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Ventes 3 Mois </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ ventes3Mois +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Pilote </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ piloteArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Quantite Production </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ qtiteProdArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Estimation de ventes sur 4 mois </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ qtiteArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Quantite a reajuster </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ qtiteArtReajuster +' </span>'+
														'</div>'+
													'</div>'+
												'	<div class="profile-info-row">'+
														'<div class="profile-info-name"> Justificatif </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ justificatifAjust +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentValAjust').empty();
											$('#contentValAjust').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationAjust').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtAjust='+codeArtAjust+'&designationArtAjust='+designationArtAjust+'&familleArtAjust='+familleArtAjust+'&piloteArtAjust='+piloteArtAjust+'&qtiteProdArtAjust='+qtiteProdArtAjust+'&qtiteArtAjust='+qtiteArtAjust+'&justificatifAjust='+justificatifAjust+'&ventes3Mois='+ventes3Mois+'&qtiteArtReajuster='+qtiteArtReajuster,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRupture').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   // les details du reajustements
	$( ".detailsAjustCde" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsAjustCde').modal();
					document.getElementById("chargerAjustCde").style.display = "none";
					document.getElementById("loaderAjustCde").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAjustCde').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAjustCde").style.display = "block";
					document.getElementById("loaderAjustCde").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// les mise a jour du reajustements
	$( ".modifierAjustCde" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				article = $(this).data('article');
				agence = $(this).data('agence');
				
				
				$(".titleModal").text('Faire la mise a jour de la vielle: '+article+' de l\'agence ' +agence);
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-UpdateAjustCde').modal();
							document.getElementById("chargerUpdateAjustCde1").style.display = "none";
							document.getElementById("loaderUpdateAjustCde").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsAjustCde1').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-UpdateAjustCde').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerUpdateAjustCde1").style.display = "block";
							document.getElementById("loaderUpdateAjustCde").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourAJustAchat" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourAjustAchat').modal();
							document.getElementById("chargerObsAjust").style.display = "none";
							document.getElementById("loaderObsAjust").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsAjust').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourAjustAchat').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsAjust").style.display = "block";
							document.getElementById("loaderObsAjust").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

			});
			
			
		$( ".statutAjustCde" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			
			$('#modalStatutAjustCde').modal();

			$('.idAjustCde').val(id);

		});
	
	$( ".statutAjustCdeAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
				
			$(".titleModal").text('Annulation');
			$('#modalStatutAnnuleAjustCde').modal();

			$('.idAjustCde').val(id);

		});
	
	$( "#btnEnCoursAjustCde" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAjustCde").val();
			var url = "index.php?p=ajax.ajustCde.statutAjustCde";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineAjustCde" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAjustCde").val();
			var url = "index.php?p=ajax.ajustCde.statutAjustCde";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleAjustCde" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idAjustCde").val();
			var url = "index.php?p=ajax.ajustCde.statutAjustCde";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});	
		
	// Pour le blocs des non conformaite
	
		$( ".ajouterNonConformite" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchNonConformite').modal();
		});
	
	$( "#form-searchNonConformite" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleNonConformite = $('#articleNonConformite').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleNonConformite != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleNonConformite='+articleNonConformite,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterNonConformite').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterNonConf">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtAjust" name="codeArtRup1" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtAjust" id="familleArtAjust" value="'+article[0]+'" name="familleArtAjust" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtAjust" id="designationArtAjust" value="'+article[1]+'"  name="designationArtAjust" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Declarant</label>'+
							
												'<input type="Text" class="form-control declarantNonConf" id="declarantNonConf" name="declarantNonConf" placeholder="Entrer le pilote" />'+
												
												'<label for="form-field-8">Origine </label>'+
												
												'<select type="text" class="form-control" id="origineNonConf" name="origineNonConf">'+
													'<option selected="selected" value="">Choisir l\'origine</option>'+
													'<option value="Achat import"> Achat import</option>'+
													'<option value="Achat local"> Achat local</option>'+
												'</select>'+
												
												'<label for="form-field-8">Constateur </label>'+
							
												'<input type="Text" class="form-control constateurNonConf" id="constateurNonConf"  name="constateurNonConf" placeholder="Entrer la quantite proposer" />'+
												
												'<label for="form-field-8">Description</label>'+
							
												'<textarea class="form-control" id="descriptionNonConf" name="descriptionNonConf"  placeholder="Faire des observations" required ></textarea>'+
												
												'<label for="form-field-8">actionMener</label>'+
							
												'<textarea class="form-control" id="actionMenerNonConf" name="actionMenerNonConf"  placeholder="Faire des observations" required ></textarea>'+
												
												'<label for="form-field-8">suggestion</label>'+
							
												'<textarea class="form-control" id="suggestionNonConf" name="suggestionNonConf"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerNonConf').empty();
							  $('#chargerNonConf').append(content);
							  
							  $( "#form-ajouterNonConf" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterNonConformite').modal('hide');
								
									var codeArtAjust = $('#codeArtAjust').val();
									var designationArtAjust = $('#designationArtAjust').val();
									var familleArtAjust = $('#familleArtAjust').val();
									var declarantNonConf = $('#declarantNonConf').val();
									var origineNonConf = $('#origineNonConf').val();
									var constateurNonConf = $('#constateurNonConf').val();
									var descriptionNonConf = $('#descriptionNonConf').val();
									var actionMenerNonConf = $('#actionMenerNonConf').val();
									var suggestionNonConf = $('#suggestionNonConf').val();
									
									var url = 'index.php?p=ajax.NonConformite.AjouterNonConformite';
									
										if (url != '' && codeArtAjust != '' && designationArtAjust != '' && familleArtAjust != '' && declarantNonConf != '' && origineNonConf != '' && constateurNonConf != '' && descriptionNonConf != '' && actionMenerNonConf != '' && suggestionNonConf != '') {
											
											$('#validationNonConf').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtAjust +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Declarant </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ declarantNonConf +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Origine </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ origineNonConf +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Constatateur </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ constateurNonConf +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Description </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ descriptionNonConf +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Actions menes </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ actionMenerNonConf +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Suggestion </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ suggestionNonConf +' </span>'+
															'</div>'+
														'</div>'+
													'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentNonConf').empty();
											$('#contentNonConf').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationNonConf').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtAjust='+codeArtAjust+'&designationArtAjust='+designationArtAjust+'&familleArtAjust='+familleArtAjust+'&declarantNonConf='+declarantNonConf+'&origineNonConf='+origineNonConf+'&constateurNonConf='+constateurNonConf+'&descriptionNonConf='+descriptionNonConf+'&actionMenerNonConf='+actionMenerNonConf+'&suggestionNonConf='+suggestionNonConf,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationNonConf').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   $( ".detailsNonConformite" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsNonConformite').modal();
					document.getElementById("chargerNonConformite").style.display = "none";
					document.getElementById("loaderNonConformite").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsNonConformite').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerNonConformite").style.display = "block";
					document.getElementById("loaderNonConformite").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
			// les mise a jour du reajustements
	$( ".modifierNonConformite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-UpdateNonConf').modal();
							document.getElementById("chargerUpdateNonConf1").style.display = "none";
							document.getElementById("loaderUpdateNonConf").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsNonConf1').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-UpdateNonConf').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerUpdateNonConf1").style.display = "block";
							document.getElementById("loaderUpdateNonConf").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourNonConformiteAchat" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourNonConfAchat').modal();
							document.getElementById("chargerObsNonConf").style.display = "none";
							document.getElementById("loaderObsNonConf").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsNonConf').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourNonConfAchat').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsNonConf").style.display = "block";
							document.getElementById("loaderObsNonConf").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

			});
			
			$( ".statutNonConformite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			
			$('#modalStatutNonConformite').modal();

			$('.idNonConformite').val(id);

		});
	
	$( ".statutNonConformiteAgence" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
				
			$(".titleModal").text('Annulation');
			$('#modalStatutAnnuleNonConformite').modal();

			$('.idNonConformite').val(id);

		});
	
	$( "#btnEnCoursNonConformite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNonConformite").val();
			var url = "index.php?p=ajax.NonConformite.statutNonConformite";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineNonConformite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNonConformite").val();
			var url = "index.php?p=ajax.NonConformite.statutNonConformite";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleNonConformite" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idNonConformite").val();
			var url = "index.php?p=ajax.NonConformite.statutNonConformite";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});	
		
		//  javasript pour l'ajout des KPI
		
		$( ".AddKpi" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddKpi').modal();
		});
		
		$( "#form-AddKpi" ).on('submit', function(e) {
			e.preventDefault();
			
			// les informations pour le bloc rupture
			
			var Designation = $('#Designation').val();
			var processus = $('#processus').val();
			var unite = $('#unite').val();
			var seuil = $('#seuil').val();
			var url = $(this).attr('action');
			
				if (url != '' && Designation != '' && processus != '' && unite != '' && seuil != '') {
						
						$.ajax({
							type: 'post',
							url:  url,
							data: 'Designation='+Designation+'&processus='+processus+'&unite='+unite+'&seuil='+seuil,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegisterKpi').removeClass('hidden');
									$('.connectKpi').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
									alert(json.mes);
								}
							},					
							complete: function () {
									$('.loaderRegisterKpi').removeClass('hidden');
									$('.connectKpi').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
					
					
				
				}else{
					alert('Veuillez rensiegner tous les champs obligatoires');
				}
			
		});
		
		$( ".updateKpi" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateKpi').modal();
					document.getElementById("chargerKpi").style.display = "none";
					document.getElementById("loaderKpi").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsKpi').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerKpi").style.display = "block";
					document.getElementById("loaderKpi").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".AddKpiAgence" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddKpiAgence').modal();
		});
		
		$( "#form-AddKpiAgence" ).on('submit', function(e) {
			e.preventDefault();
			
			// les informations pour le bloc rupture
			
			var kpiAgence = $('#kpiAgence').val();
			var valeur = $('#valeur').val();
			var url = $(this).attr('action');
			
				if (url != '' && kpiAgence != '' && valeur != '') {
						
						$.ajax({
							type: 'post',
							url:  url,
							data: 'kpiAgence='+kpiAgence+'&valeur='+valeur,
							datatype: 'json',
							
							beforeSend: function () {
									$('.loaderRegisterKpi').removeClass('hidden');
									$('.connectKpiAgence').addClass('hidden');
									
								},
								
							success: function (json) {
								if (json.statuts == 0){
									alert(json.mes);
									window.location.reload();
								}else if(json.statuts == 2){
									alert(json.mes);
									window.location.reload();
								}else{
									alert(json.mes);
								}
							},					
							complete: function () {
									$('.loaderRegisterKpi').removeClass('hidden');
									$('.connectKpiAgence').addClass('hidden');
									
								},
								
							error: function(jqXHR, textStatus, errorThrown){
								alert('erreur : '+errorThrown);
							}
						});
					
					
				
				}else{
					alert('Veuillez rensiegner tous les champs obligatoires');
				}
			
		});
		
		$( ".searchKPI" ).on('click', function(e) {
				e.preventDefault();
				
				var dateDebut = $('#dateDebut').val();
				var dateFin = $('#dateFin').val();
				
					if (dateDebut !='' && dateFin !='') {
						
							$.ajax({
								type: 'post',
								url: 'index.php?p=ajax.kpiAgence.etats',
								data: 'dateDebut='+dateDebut+'&dateFin='+dateFin,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderPassReset').removeClass('hidden');
										$('.resetPassUser').addClass('hidden');
									},
									
								success: function (json) {
									alert(json.mes);
									alert(json.resultEtats);
								},
								
								complete: function () {
										$('.resetPassUser').removeClass('hidden');
										$('.loaderPassReset').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							

					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
				
				
		$( ".detailsKpiAgence" ).on('click', function(e) {
			e.preventDefault();
			var idKpi = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'idKpi='+idKpi,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsKpiAgence').modal();
					document.getElementById("chargerKpiAgence").style.display = "none";
					document.getElementById("loaderKpiAgence").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsKpiAgence').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerKpiAgence").style.display = "block";
					document.getElementById("loaderKpiAgence").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
		$( ".detailsStats" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				agence = $(this).data('agence');
				dateDebutStat = $('#dateDebutStat').val();
				dateFinStat = $('#dateFinStat').val();
				url = $(this).data('url');
				
				$(".titleModalDetails").text('Statistiques de l\'agence: '+agence);
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id+'&dateFinStat='+dateFinStat+'&dateDebutStat='+dateDebutStat,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailStatsAgence').modal();
					document.getElementById("chargerObsAgence").style.display = "none";
					document.getElementById("loaderObsAgence").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgence').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-detailStatsAgence').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsAgence").style.display = "block";
					document.getElementById("loaderObsAgence").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
				// pour les prdts rares dans les agences
		
		$( ".ajouterRarePrdt" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchArticleRare').modal();
		});
		
		
		$( "#form-searchArticleRare" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleRare = $('#articleRare').val();
		//alert(articleVeille);
		var url = $(this).attr('action');
		
            if (url != '' && articleRare != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleRare='+articleRare,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						//alert(json);
					success: function (json) {
						//alert('Test de fonctionnement');
						if (json.statuts == 0){
							//alert(json.article);
							var article = json.article.split("_");
							//alert(article);
							
							$('#modal-AjouterRarePrdt').modal('show');
							
							
							var content = '<form action="#" id="form-AjouterRarePrdt">'+
							
										'<div class="row">'+
											
											'<label for="form-field-8">Code Article 11</label>'+
						
											'<input type="Text" class="form-control" id="codeArtRare" name="codeArtRare" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
											
											'<label for="form-field-8">Famille</label>'+
						
											'<input type="Text" class="form-control familleArtRare" id="familleArtRare" value="'+article[0]+'" name="familleArtRare" placeholder="Entrer la famille de l\'article" readonly />'+
											
											'<label for="form-field-8">Designation</label>'+
						
											'<input type="Text" class="form-control designationArtRare" id="designationArtRare" value="'+article[1]+'"  name="designationArtRare" placeholder="Entrer la designation de l\'article" readonly />'+
											
											'<label for="form-field-8">Nom Emetteur </label>'+
											
											'<input type="Text" class="form-control" id="nomEmetteurRare" name="nomEmetteurRare" placeholder="Entrer le nom de l\'emeteur " /> '+
											
											'<label for="form-field-8">Date Fin conditionnement</label>'+
											
											'<input type="date" class="form-control" id="dateFinCondtion" name="dateFinCondtion" placeholder="Entrer date de fin de conditionnement " /> '+
											
											'<div class="col-sm-12">'+
									
												'<label for="form-field-8">Observation</label>'+
												
												'<textarea class="form-control" id="observationRare" name="observationRare" placeholder="Description"></textarea>'+
												
											'</div>'+
										
										'</div>'+
										
										'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
											'<div class="col-md-4">'+

											'</div>'+
											'<div class="col-md-4">'+

											'</div>'+
											'<div class="col-md-4 right" >'+
												'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
											'</div>'+
										'</div>'+
										'<div class="hidden loaderRegister">'+
											'<center>'+
												'<h2 class="header smaller lighter grey">'+
													'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
												'</h2>'+
											'</center>'+
										'</div>'+
											
									  '</form>';
										  
							  $('#chargerRare').empty();
							  $('#chargerRare').append(content);
							  
							  
							  $( "#form-AjouterRarePrdt" ).on('submit', function(e) {
								e.preventDefault();
								
								$('#modal-AjouterRarePrdt').modal('hide');
								// les informations pour le bloc veille
								
								var codeArtRare = $('#codeArtRare').val();
								var familleArtRare = $('#familleArtRare').val();
								var dateFinCondtion = $('#dateFinCondtion').val();
								var designationArtRare = $('#designationArtRare').val();
								var nomEmetteurRare = $('#nomEmetteurRare').val();
								var observationRare = $('#observationRare').val();
								
								var url = 'index.php?p=ajax.rarePrdt.ajouterRarePrdt';
								
									if (url != '' && codeArtRare != '' && dateFinCondtion != '' && designationArtRare != ''  && familleArtRare != '' && nomEmetteurRare != '' && observationRare != '') {
										
										
										$('#validationRarePrdt').modal('show');
										
										var content = ' <div class="profile-user-info profile-user-info-striped">'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Code Article </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ codeArtRare +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Designation </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ designationArtRare +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Famille </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ familleArtRare +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Emetteur </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ nomEmetteurRare +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Date de fin conditionnement </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ dateFinCondtion +' </span>'+
													'</div>'+
												'</div>'+
												'<div class="profile-info-row">'+
													'<div class="profile-info-name"> Observation </div>'+

													'<div class="profile-info-value">'+
														'<span class="editable" id="username"> '+ observationRare +' </span>'+
													'</div>'+
												'</div>'+
											'</div>'+
											'<div class="row" style="padding-top:25px; padding-left:150px;">'+
												'<div class="col-md-4">'+
													'<button type="button"  id="btnOuiRare" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
												'</div>'+
												'<div class="col-md-4 text-center">'+
													'<button type="button"  id="btnNonRare" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
												'</div>'+
											'</div>';
										
										$('#contentValRare').empty();
										$('#contentValRare').append(content);
										
										var btnOui = $('#btnOuiRare').val(); 
										var btnNon = $('#btnNonRare').val(); 
										
										$( "#btnOuiRare" ).on('click', function(e) {
											e.preventDefault();
											
											$('#validationRarePrdt').modal('hide');
												
											$.ajax({
												type: 'post',
												url:  url,
												data: 'codeArtRare='+codeArtRare+'&designationArtRare='+designationArtRare+'&familleArtRare='+familleArtRare+'&nomEmetteurRare='+nomEmetteurRare+'&dateFinCondtion='+dateFinCondtion+'&observationRare='+observationRare,
												datatype: 'json',
												
												beforeSend: function () {
														$('.loaderRegister').removeClass('hidden');
														$('.connectRegister').addClass('hidden');
														
													},
													
												success: function (json) {
													if (json.statuts == 0){
														alert(json.mes);
														window.location.reload();
													}else if(json.statuts == 2){
														alert(json.mes);
														window.location.reload();
													}else{
														alert(json.mes);
													}
												},
												
												complete: function () {
														$('.connectRegister').removeClass('hidden');
														$('.loaderRegister').addClass('hidden');
														
													},
													
												error: function(jqXHR, textStatus, errorThrown){
													alert('erreur : '+errorThrown);
												}
											});
										
										});
										
										$( "#btnNonRare" ).on('click', function(e) {
											
											$('#validationRarePrdt').modal('hide');
											
										});
									
									}else{
										alert('Veuillez rensiegner tous les champs obligatoires');
									}
								
							});
							  
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   $( ".detailsRarePrdt" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsRarePrdt').modal();
					document.getElementById("chargerRarePrdt").style.display = "none";
					document.getElementById("loaderRarePrdt").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerRarePrdt").style.display = "block";
					document.getElementById("loaderRarePrdt").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	$( ".ajouterBonNonLivre" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-addBonNonLivre').modal();
		});
		
		$( "#form-addBonNonLivre" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
        var bonCdeNonLivre = $('#bonCdeNonLivre').val();
		var dateEmission = $('#dateEmission').val();
		var agenceDes = $('#agenceDes').val();
		var obsNonLivre = $('#obsNonLivre').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && bonCdeNonLivre != '' && dateEmission != '' && agenceDes != '' && obsNonLivre != '') {
				
					$.ajax({
						type: 'post',
						url:  url,
						data: 'dateEmission='+dateEmission+'&bonCdeNonLivre='+bonCdeNonLivre+'&agenceDes='+agenceDes+'&obsNonLivre='+obsNonLivre,
						datatype: 'json',
						
						beforeSend: function () {
								$('.connectRegisterNonLivre').removeClass('hidden');
								$('.loaderRegisterNonLivre').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
									alert(json.mes);
								}
						},
						
						complete: function () {
								$('.connectRegisterNonLivre').removeClass('hidden');
								$('.loaderRegisterNonLivre').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
			
			}else{
				
                alert('Veuillez rensiegner tous les champs obligatoires');
				
            }
        
    });
	
	$( ".detailsBonNonLivre" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsBonNonLivre').modal();
					document.getElementById("chargerBonLivre").style.display = "none";
					document.getElementById("loaderBonLivre").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsLivre').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerBonLivre").style.display = "block";
					document.getElementById("loaderBonLivre").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});

	$( ".miseJourBonNonLivre" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-miseJourBonNonLivre').modal();
							document.getElementById("chargerObsLivre").style.display = "none";
							document.getElementById("loaderObsLivre").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsLivre').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-miseJourBonNonLivre').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsLivre").style.display = "block";
							document.getElementById("loaderObsLivre").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}


		});
		
	
	$( ".ajouterDenonciations" ).on('click', function(e) {
		e.preventDefault();

		$('#modal-addDenonciation').modal();
	});
		
	$( "#form-addDenonciation" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
        var dateArrivee = $('#dateArrivee').val();
		var nomConstatateur = $('#nomConstatateur').val();
		var agenceConserne = $('#agenceConserne').val();
		var chauffeur = $('#chauffeur').val();
		var obsDenonciation = $('#obsDenonciation').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && dateArrivee != '' && nomConstatateur != '' && agenceConserne != '' && chauffeur != '' && obsDenonciation != '') {
				
					$.ajax({
						type: 'post',
						url:  url,
						data: 'dateArrivee='+dateArrivee+'&nomConstatateur='+nomConstatateur+'&agenceConserne='+agenceConserne+'&chauffeur='+chauffeur+'&obsDenonciation='+obsDenonciation,
						datatype: 'json',
						
						beforeSend: function () {
								$('.connectRegisterDenonciation').removeClass('hidden');
								$('.loaderRegisterDenonciation').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
									alert(json.mes);
								}
						},
						
						complete: function () {
								$('.connectRegisterDenonciation').removeClass('hidden');
								$('.loaderRegisterDenonciation').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
			
			}else{
				
                alert('Veuillez rensiegner tous les champs obligatoires');
				
            }
        
    });
	
	$( ".detailsDenonciations" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsDenonciations').modal();
					document.getElementById("chargerDenonciations").style.display = "none";
					document.getElementById("loaderDenonciations").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsDenonciations').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerDenonciations").style.display = "block";
					document.getElementById("loaderDenonciations").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	$( ".miseJourDenonciations" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				// alert('Test de fonction');
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
				//	alert('Test de fonction 1');
					$('#modal-DetailsDenonciationsJustifs').modal();
					document.getElementById("chargerDenonciationsJustifs").style.display = "none";
					document.getElementById("loaderDenonciationsJustifs").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsDenonciationsJustifs').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerDenonciationsJustifs").style.display = "block";
					document.getElementById("loaderDenonciationsJustifs").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	//  javasript pour le gestion des agences
		$( ".AddChauffeur" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddChauffeurs').modal();
		});
		
		$( "#form-AddChauffeur" ).on('submit', function(e) {
        e.preventDefault();
		
		var nomChauffeurs = $('#nomChauffeurs').val();
		var regionChauf = $('#regionChauf').val();
		var url = $(this).attr('action');
		
            if (nomChauffeurs !='' &&  regionChauf !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'nomChauffeurs='+nomChauffeurs+'&regionChauf='+regionChauf,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAg').removeClass('hidden');
								$('.connectAg').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAg').removeClass('hidden');
								$('.loaderRegisterAg').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
	$( ".modifierChauffeur" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-updateChauffeurs').modal();
					document.getElementById("chargerChauffeur").style.display = "none";
					document.getElementById("loaderChauffeur").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsChauffeur').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerChauffeur").style.display = "block";
					document.getElementById("loaderChauffeur").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
	$( ".ajouterProspectionRep" ).on('click', function(e) {
		e.preventDefault();

		$('#modal-addProspectionRep').modal();
	});
	
	$( "#form-addProspectionRep" ).on('submit', function(e) {
        e.preventDefault();
		
		var dateEntree = $('#dateEntree').val();
		var nbreProspectionV = $('#nbreProspectionV').val();
		var nbreProspectionT = $('#nbreProspectionT').val();
		var nbreB2C = $('#nbreB2C').val();
		var nbreB2R = $('#nbreB2R').val();
		var nbreB2T = $('#nbreB2T').val();
		var nbreB2B = $('#nbreB2B').val();
		var nbreCmd = $('#nbreCmd').val();
		var represent = $('#represent').val();
		var nbreProsp =  parseInt($('#nbreProspectionV').val()) + parseInt($('#nbreProspectionT').val());
		var nbreStatsB =  parseInt($('#nbreB2C').val()) + parseInt($('#nbreB2R').val()) + parseInt($('#nbreB2T').val()) + parseInt($('#nbreB2B').val());
		var url = $(this).attr('action');
		
            if(nbreProspectionV !='' &&  nbreProspectionT !='' &&  nbreB2C !='' &&  nbreB2R !='' &&  nbreB2T !='' &&  nbreB2B !=''
					&&  nbreCmd !='' &&  represent !='' &&  url !='') {
					
					if(nbreProsp === nbreStatsB){
						
						$.ajax({
						type: 'post',
						url: url,
						data: 'nbreProspectionV='+nbreProspectionV+'&nbreProspectionT='+nbreProspectionT+'&nbreB2C='+nbreB2C+'&nbreB2R='+nbreB2R+
							  '&nbreB2T='+nbreB2T+'&nbreB2B='+nbreB2B+'&nbreCmd='+nbreCmd+'&represent='+represent,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterPros').removeClass('hidden');
								$('.connectRegisterPros').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterPros').removeClass('hidden');
								$('.loaderRegisterPros').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
						
					}else{ 
					
						alert('Test Veuillez remplir les champs correctement (La somme des prospections doit etre egale a la somme des relances des types de clients');
					
					}
					
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		
		// pour la ProspectionRep
	$( ".detailsProspectionRep" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsProspectionRep').modal();
					document.getElementById("chargerProspectionRep").style.display = "none";
					document.getElementById("loaderProspectionRep").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsProspectionRep').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerProspectionRep").style.display = "block";
					document.getElementById("loaderProspectionRep").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".statutProposVeilles" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			
			$('#modalStatutProposVeille').modal();

			$('.idProposVeilles').val(id);

		});
		
		$( "#btnEnCoursProp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProposVeilles").val();
			var url = "index.php?p=ajax.proposVeilles.statutProps";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineProp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProposVeilles").val();
			var url = "index.php?p=ajax.proposVeilles.statutProps";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleProp" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idProposVeilles").val();
			var url = "index.php?p=ajax.proposVeilles.statutProps";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
	$( ".MiseJourArticles" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-MiseJourArticles').modal();
		});
		
		 $( "#form-MiseJourArticles" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && fichierArt != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterM').removeClass('hidden');
							$('.connectRegisterM').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterM').removeClass('hidden');
							$('.loaderRegisterM').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	$( ".reponsesVeille2080" ).on('click', function(e) {
			e.preventDefault();
			
			var code = $(this).data('code'),
				famille = $(this).data('famille');
				designation = $(this).data('designation');
				
				$('.codeArtVeil2080').val(code);
				$('.familleArtVeil2080').val(famille);
				$('.designationArtVeil2080').val(designation);

			$('#modal-addReponsesVeilles2080').modal();
		});
	
	$( "#form-ajouterVeille2080" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc veille
		
        var codeArtVeil1 = $('#codeArtVeil2080').val();
		var designationArtVeil1 = $('#designationArtVeil2080').val();
		var familleArtVeil1 = $('#familleArtVeil2080').val();
		var prixVeil1 = $('#prixVeil2080').val();
		var CategorieVeil1 = $('#CategorieVeil2080').val();
		var nomConcurrent = $('#nomConcurrent2080').val();
		var prixConCurrentVeil21 = $('#prixConCurrentVeil2080').val();
		var observationAg = $('#observationAg2080').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtVeil1 != '' && designationArtVeil1 != ''  && familleArtVeil1 != '' && prixVeil1 != '' && CategorieVeil1 != '' && nomConcurrent != '' && prixConCurrentVeil21 != '') {
				
				
				$('#validationVeille2080').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Code Article </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ codeArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Designation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ designationArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ familleArtVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Prix Sorepco </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixVeil1 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Nom Concurrent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ nomConcurrent +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Pric Conccurent </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ prixConCurrentVeil21 +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observation </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationAg +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui2080" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon2080" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentVal').empty();
				$('#contentVal').append(content);
				
				var btnOui = $('#btnOui2080').val(); 
				var btnNon = $('#btnNon2080').val(); 
				
				$( "#btnOui2080" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationVeille2080').modal('hide');
						
					$.ajax({
						type: 'post',
						url:  url,
						data: 'codeArtVeil1='+codeArtVeil1+'&designationArtVeil1='+designationArtVeil1+'&familleArtVeil1='+familleArtVeil1+'&CategorieVeil1='+CategorieVeil1+'&prixVeil1='+prixVeil1+'&nomConcurrent='+nomConcurrent+'&prixConCurrentVeil21='+prixConCurrentVeil21+'&observationAg='+observationAg,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegister').removeClass('hidden');
								$('.connectRegister').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegister').removeClass('hidden');
								$('.loaderRegister').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon2080" ).on('click', function(e) {
					
					$('#validationVeille').modal('hide');
					
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// pour la veille 20/80
	$( ".detailsVeille2080" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsVeille2080').modal();
					document.getElementById("charger2080").style.display = "none";
					document.getElementById("loader2080").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails2080').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsVeille2080').hide();
					}
				},
				complete: function () {
					document.getElementById("charger2080").style.display = "block";
					document.getElementById("loader2080").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
// enregistrer les demandes de presentoires
	
		$( ".AddDemandePresent" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modalAddDemandePresentoire').modal();

		});
		
		$( "#form-AddDemandeMerchandising" ).on('submit', function(e) {
        e.preventDefault();
		
		var agenceMerchandising = $('#agenceMerchandising').val();
		var designationPresentoire = $('#designationPresentoire').val();
		var familleArt = $('#familleArt').val();
		var motifDemande = $('#motifDemande').val();
		var observationsAgMer = $('#observationsAgMer').val();
		var url = $(this).attr('action');
		
            if (agenceMerchandising !='' && designationPresentoire !='' && familleArt !='' &&  motifDemande !='' &&  observationsAgMer !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'familleArt='+familleArt+'&motifDemande='+motifDemande+'&observationsAgMer='+observationsAgMer+
							  '&agenceMerchandising='+agenceMerchandising+'&designationPresentoire='+designationPresentoire,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgMer').removeClass('hidden');
								$('.connectAgMer').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgMer').removeClass('hidden');
								$('.loaderRegisterAgMer').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierDemandeMerchan" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateDemandePresentoire').modal();
					document.getElementById("chargerAgMerchan").style.display = "none";
					document.getElementById("loaderAgMerchan").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgMerchan').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgMerchan").style.display = "block";
					document.getElementById("loaderAgMerchan").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// enregistrer le statut de la demande de presentoire 
		
		$( ".statutMerchandising" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
			$('#modalStatutMerchandising').modal();

			$('.idMerchandising').val(id);

		});
		
		$( "#btnEnCoursMerchandising" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idMerchandising").val();
			var url = "index.php?p=ajax.merchandising.statutMerchandising";
			var statut = 'En cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineMerchandising" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idMerchandising").val();
			var url = "index.php?p=ajax.ruptures.statutMerchandising";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleMerchandising" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idMerchandising").val();
			var url = "index.php?p=ajax.ruptures.statutMerchandising";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		// enrgistrer les obseervations cote commercial
		
		$( ".miseJourMerchandising" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateCommentaireCcial').modal();
					document.getElementById("chargerAgCommentCcial").style.display = "none";
					document.getElementById("loaderAgCommentCcial").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgCommentCcial').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgCommentCcial").style.display = "block";
					document.getElementById("loaderAgCommentCcial").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// Afficher les details de la demande de presentoire
		
		$( ".detailsMerchandising" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsDemandePresentoire').modal();
					document.getElementById("chargerAgDetailsMerchan").style.display = "none";
					document.getElementById("loaderAgDetailsMerchan").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgDetailsMerchan').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgDetailsMerchan").style.display = "block";
					document.getElementById("loaderAgDetailsMerchan").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
	// enregistrer les nouveaux clients 20/80
	
		$( ".ajouterClientsNew2080" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-AjouterCltNew2080').modal();

		});
		
	$( "#form-ajouterCltNew2080" ).on('submit', function(e) {
        e.preventDefault();
		
		var nomClientCltNew2080 = $('#nomClientCltNew2080').val();
		var vendeurCltNew2080 = $('#vendeurCltNew2080').val();
		var typeCltNew2080 = $('#typeCltNew2080').val();
		var telephoneCltNew2080 = $('#telephoneCltNew2080').val();
		var potentielMensuelCltNew2080 = $('#potentielMensuelCltNew2080').val();
		var localisationCltNew2080 = $('#localisationCltNew2080').val();
		var familleArtCltsNew2080 = $('.familleArtCltsNew2080').val();
		var observationCltNew2080 = $('#observationCltNew2080').val();
		var codeX3CltNew2080 = $('#codeX3CltNew2080').val();
		var ristourneCltNew2080 = $('#ristourneCltNew2080').val();
		var contratCltNew2080 = $('#contratCltNew2080').val();
		var agenceCltNew2080 = $('#agenceCltNew2080').val();
		
		var url = $(this).attr('action');
		
            if (agenceCltNew2080 !='' && nomClientCltNew2080 !='' &&  vendeurCltNew2080 !='' &&  typeCltNew2080 !='' &&  telephoneCltNew2080 !='' &&  ristourneCltNew2080 !='' 
				&&  potentielMensuelCltNew2080 !='' &&  localisationCltNew2080 !='' &&  familleArtCltsNew2080 !='' &&  contratCltNew2080 !='' &&  observationCltNew2080 !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'nomClientCltNew2080='+nomClientCltNew2080+'&vendeurCltNew2080='+vendeurCltNew2080+'&typeCltNew2080='+typeCltNew2080+
						      '&telephoneCltNew2080='+telephoneCltNew2080+'&potentielMensuelCltNew2080='+potentielMensuelCltNew2080+'&localisationCltNew2080='+localisationCltNew2080+
							  '&familleArtCltsNew2080='+familleArtCltsNew2080+'&agenceCltNew2080='+agenceCltNew2080+'&codeX3CltNew2080='+codeX3CltNew2080+
							  '&ristourneCltNew2080='+ristourneCltNew2080+'&contratCltNew2080='+contratCltNew2080+'&observationCltNew2080='+observationCltNew2080,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterCltNew2080').removeClass('hidden');
								$('.connectRegisterCltNew2080').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterCltNew2080').removeClass('hidden');
								$('.loaderRegisterCltNew2080').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});	
		
		$( ".modifierCltNew2080" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-updateCltNew2080').modal();
					document.getElementById("chargerUpdateCltNew2080").style.display = "none";
					document.getElementById("loaderUpdateCltNew2080").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsUpdateCltNew2080').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-updateCltNew2080').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerUpdateCltNew2080").style.display = "block";
					document.getElementById("loaderUpdateCltNew2080").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour les details du nouveau client 2080
		$( ".detailsCltNew2080" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsCltNew2080').modal();
					document.getElementById("chargerCltNew2080").style.display = "none";
					document.getElementById("loaderCltNew2080").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDtlsCltNew2080').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-detailsCltNew2080').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerCltNew2080").style.display = "block";
					document.getElementById("loaderCltNew2080").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		 
		// pour les commentaires cote CCIAL
		$( ".miseJourNewCcialClient2080" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourCltsNew2080Ccial').modal();
					document.getElementById("chargerCltNew2080Ccial").style.display = "none";
					document.getElementById("loaderCltNew2080Ccial").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsCltNew2080Ccial').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourCltsNew2080Ccial').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerCltNew2080Ccial").style.display = "block";
					document.getElementById("loaderCltNew2080Ccial").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	// enregistrer le statut du client new 2080
	
		$( ".statutNewClient2080" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
			$('#modalStatutClientNew2080').modal();

			$('.idClientNew2080').val(id);

		});
		
		$( "#btnEnCoursCltNew2080" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idClientNew2080").val();
			var url = "index.php?p=ajax.ClientsNew2080.statutCltNew2080";
			var statut = 'En cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineCltNew2080" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idClientNew2080").val();
			var url = "index.php?p=ajax.ClientsNew2080.statutCltNew2080";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleCltNew2080" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idClientNew2080").val();
			var url = "index.php?p=ajax.ClientsNew2080.statutCltNew2080";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		// enregistrer la famille d'article
	
		$( ".modifierFamilleCltNew2080" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var famille = $(this).data('famille');
			 
			const contentDiv = document.getElementById("familleArticleClts");
			contentDiv.innerHTML += "<p>"+famille+"</p>";
			
			$('#modal-MiseJourArticlesClients').modal();

			$('.id_ClientNew2080').val(id);

		});
		
		// pour enregistrer les familles d'articles
		$( "#form-updateFamilleCltNew2080" ).on('submit', function(e) {
        e.preventDefault();
		
		var id = $('.id_ClientNew2080').val();
		var famille = $('.familleArtCltsNew2080Edit').val();
		var url = $(this).attr('action');
		
            if (famille !='' && id !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id+'&famille='+famille,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterFamilleCltNew2080').removeClass('hidden');
								$('.connectRegisterFamilleCltNew2080').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterFamilleCltNew2080').removeClass('hidden');
								$('.loaderRegisterFamilleCltNew2080').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		 $( ".btnCharte" ).on('click', function(e) {
			e.preventDefault();
			
			// $('#modal-CheminCharteAchanladage').modal(); \\192.168.0.199\ag-data\NOTE-AG\10-Charte d'achalandage merchandising\00-RESSOURCES
			
			window.open("file:///192.168.0.199/ag-data/NOTE-AG", '_blank');

		});  
		
		/*$( ".btnCharte" ).on('click', function(e) {
			e.preventDefault();
			
			var url = "index.php?p=ajax.merchandising.charteMerchandising";
			var statut = "En cours"
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.open(json.fichier);
						/* window.open("' . $urlFile . '", "_blank"); */
                   /* }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});*/
		
		
		// pour la mise a jour des articles prodts a rotation lente
		
		$( ".MajPrdtsLentes" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchPrdtLente').modal();
		});
		
	$( "#form-searchArticlePrdtLente" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articlePrdtLente = $('#articlePrdtLente').val();
        var typeEnquete = $('#typeEnquete').val();
		
		var detailTypeEnquete = typeEnquete.split('_');
		var ligne = '';
		
		for(var i = 0; i < detailTypeEnquete.length-1; i++){
								
			var detailType = detailTypeEnquete[i].split(',');
			
			ligne  +=  '<option value="'+detailType[0]+'_'+detailType[1]+'"> '+detailType[1]+'</option>';
			
		}
		
		var url = $(this).attr('action');
		
            if (url != '' && articlePrdtLente != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articlePrdtLente='+articlePrdtLente,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArt = json.QteArt;
							
							$('#modal-AjouterPrdtLente').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterPrdtLente">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codePrdtLente" name="codePrdtLente" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control famillePrdtLente" id="famillePrdtLente" value="'+article[0]+'" name="famillePrdtLente" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationPrdtLente" id="designationPrdtLente" value="'+article[1]+'"  name="designationPrdtLente" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label class="hidden" for="form-field-8">Prix Gros</label>'+
							
												'<input type="Text" class="form-control prixGrosPrdtLente hidden" id="prixGrosPrdtLente" value="'+article[4]+'"  name="prixGrosPrdtLente" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Quantité Stock</label>'+
							
												'<input type="Text" class="form-control qtitePrdtLente" id="qtitePrdtLente" name="qtitePrdtLente" placeholder="Entrer la Quantite en stock" />'+
												
												'<label class="hidden" for="form-field-8"> Montant Total </label>'+
							
												'<input type="Text" class="form-control mntTotalPrdtLente hidden" id="mntTotalPrdtLente"  name="mntTotalPrdtLente" placeholder="Montant Total en stock" readonly/>'+
												
												'<label for="form-field-8">Observations sur l\'article</label>'+
							
												'<textarea class="form-control" id="observationPrdtLent" name="observationPrdtLent"  placeholder="Faire des observations par rapport a ce produit" required ></textarea>'+
												
												'<label for="form-field-8">Type de motif</label>'+
												
												'<select type="text" class="form-control" id="typeEnqueteRot" name="typeEnqueteRot">'+
												
													'<option selected="selected" value="">Choisir le type</option>'+
													ligne+
													
												'</select>'+
												
												'<label for="form-field-8">Observation sur le motif</label>'+
												
												'<textarea class="form-control" id="observationType" name="observationType"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPrdtLente').empty();
							  $('#chargerPrdtLente').append(content);
							  
							  $( ".qtitePrdtLente" ).on('change', function(e) {
								e.preventDefault();
								
									var qtiteStock = $('.qtitePrdtLente').val();
									var prixGros = $('.prixGrosPrdtLente').val();
									var montantTotal = prixGros*qtiteStock;
									
									// Calcul du Montant
									$('.mntTotalPrdtLente').val(montantTotal);
							});
							  
							  $( "#form-ajouterPrdtLente" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterAjustCde').modal('hide');
								
									var codePrdtLente = $('#codePrdtLente').val();
									var famillePrdtLente = $('#famillePrdtLente').val();
									var designationPrdtLente = $('#designationPrdtLente').val();
									var prixGrosPrdtLente = $('#prixGrosPrdtLente').val();
									var qtitePrdtLente = $('#qtitePrdtLente').val();
									var mntTotalPrdtLente = $('#mntTotalPrdtLente').val();
									var observationPrdtLent = $('#observationPrdtLent').val();
									var typeEnqueteRot = $('#typeEnqueteRot').val();
									var observationType = $('#observationType').val();
									  
									var url = 'index.php?p=ajax.prdtsRotationLente.MiseJourArticles';
									
									//   montant du plafond avec 2000000
										if(mntTotalPrdtLente >= 500000){
											
											if (url != '' && codePrdtLente != '' && famillePrdtLente != '' && designationPrdtLente != '' 
											&& prixGrosPrdtLente != '' && qtitePrdtLente != '' && mntTotalPrdtLente != '' && observationPrdtLent != ''
											&& typeEnqueteRot != ''&& observationType != '') {
											
												$('#validationPrdtLente').modal('show');
												
												var content = ' <div class="profile-user-info profile-user-info-striped">'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Code Article </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ codePrdtLente +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Designation </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ designationPrdtLente +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Famille </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ famillePrdtLente +' </span>'+
															'</div>'+
														'</div>'+
														/*'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Prix de Gros </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ prixGrosPrdtLente +' </span>'+
															'</div>'+
														'</div>'+ */
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Qtite Stock </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ qtitePrdtLente +' </span>'+
															'</div>'+
														'</div>'+
													/*	'<div class="profile-info-row">'+
															'<div class="profile-info-name"> montant Total </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ mntTotalPrdtLente +' </span>'+
															'</div>'+
														'</div>'+ */
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Observations</div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ observationPrdtLent +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Type motif</div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ typeEnqueteRot +' </span>'+
															'</div>'+
														'</div>'+'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Observations du motif </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ observationType +' </span>'+
															'</div>'+
														'</div>'+
													'</div>'+
													'<div class="row" style="padding-top:25px; padding-left:150px;">'+
														'<div class="col-md-4">'+
															'<button type="button"  id="btnOuiPrdtLente" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
														'</div>'+
														'<div class="col-md-4 text-center">'+
															'<button type="button"  id="btnNonPrdtLente" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
														'</div>'+
													'</div>';
												
												$('#contentValPrdtLente').empty();
												$('#contentValPrdtLente').append(content);
												
												var btnOui = $('#btnOuiPrdtLente').val(); 
												var btnNon = $('#btnNonPrdtLente').val(); 
												
												$( "#btnOuiPrdtLente" ).on('click', function(e) {
													e.preventDefault();
													
													$('#validationPrdtLente').modal('hide');
													
														$.ajax({
														type: 'post',
														url:  url,
														data: 'codePrdtLente='+codePrdtLente+'&designationPrdtLente='+designationPrdtLente+'&famillePrdtLente='+famillePrdtLente
															   +'&prixGrosPrdtLente='+prixGrosPrdtLente+'&qtitePrdtLente='+qtitePrdtLente+'&mntTotalPrdtLente='+mntTotalPrdtLente
															   +'&observationPrdtLent='+observationPrdtLent+'&observationType='+observationType+'&typeEnqueteRot='+typeEnqueteRot,
														datatype: 'json',
														
														beforeSend: function () {
																$('.loaderRegister').removeClass('hidden');
																$('.connectRegister').addClass('hidden');
																
															},
															
														success: function (json) {
															if (json.statuts == 0){
																alert(json.mes);
																window.location.reload();
															}else if(json.statuts == 2){
																alert(json.mes);
																window.location.reload();
															}else{
																alert(json.mes);
															}
														},					
														complete: function () {
																$('.connectRegister').removeClass('hidden');
																$('.loaderRegister').addClass('hidden');
																
															},
															
														error: function(jqXHR, textStatus, errorThrown){
															alert('erreur : '+errorThrown);
														}
													});
												
												});
												
												$( "#btnNonPrdtLente" ).on('click', function(e) {
													
													$('#validationPrdtLente').modal('hide');
													
												});
											
											}else{
												alert('Veuillez rensiegner tous les champs obligatoires');
											}
												
										}else{
											 alert('Le montant total du produit doit etre superieur ou egale a 2 Million javascript');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   // pour la mise a jour des articles prodts pour accord facturation
		
		$( ".AjoutPrdtsAccord" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchPrdtAccord').modal();
		});
		
	$( "#form-searchArticlePrdtAccord" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articlePrdtAccord = $('#articlePrdtAccord').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articlePrdtAccord != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articlePrdtAccord='+articlePrdtAccord,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArt = json.QteArt;
							
							$('#modal-AjouterPrdtAccord').modal('show');
							
							
							var content = '<form action="#" id="form-AjouterPrdtAccord">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codePrdtAccord" name="codePrdtAccord" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control famillePrdtAccord" id="famillePrdtAccord" value="'+article[0]+'" name="famillePrdtLente" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationPrdtAccord" id="designationPrdtAccord" value="'+article[1]+'"  name="designationPrdtLente" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Date de debut</label>'+
							
												'<input class="form-control dateDebutAccordPrdt" id="dateDebutAccordPrdt" name="dateDebutAccordPrdt" type="date" placeholder="Entrez la date de debut" />'+
												
												'<label  for="form-field-8"> Date de fin </label>'+
							
												'<input class="form-control dateFinAccordPrdt" id="dateFinAccordPrdt" name="dateFinAccordPrdt" type="date" placeholder="Entrez la date de fin" />'+
												
												'<label for="form-field-8">Observations</label>'+
							
												'<textarea class="form-control" id="observationPrdtAccordPrdt" name="observationPrdtAccordPrdt"  placeholder="Faire des observations par rapport a ce produit" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPrdtAccord').empty();
							  $('#chargerPrdtAccord').append(content);
							  
							 
							  $( "#form-AjouterPrdtAccord" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterPrdtAccord').modal('hide');
								
									var codePrdtAccord = $('#codePrdtAccord').val();
									var famillePrdtAccord = $('#famillePrdtAccord').val();
									var designationPrdtAccord = $('#designationPrdtAccord').val();
									var dateDebutAccordPrdt = $('#dateDebutAccordPrdt').val();
									var dateFinAccordPrdt = $('#dateFinAccordPrdt').val();
									var observationPrdtAccordPrdt = $('#observationPrdtAccordPrdt').val();
								
									var url = 'index.php?p=ajax.prdtsAccordFact.AjouterPrdtAccord';
											
											if (url != '' && codePrdtAccord != '' && famillePrdtAccord != '' && designationPrdtAccord != '' 
											&& dateDebutAccordPrdt != '' && dateFinAccordPrdt != '' && observationPrdtAccordPrdt != '') {
											
												$('#validationPrdtAccord').modal('show');
												alert('Test 03');
												var content = ' <div class="profile-user-info profile-user-info-striped">'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Code Article </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ codePrdtAccord +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Designation </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ designationPrdtAccord +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Famille </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ famillePrdtAccord +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Date de debut </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ dateDebutAccordPrdt +' </span>'+
															'</div>'+
														'</div>'+ 
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Date de fin </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ dateFinAccordPrdt +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Observations</div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ observationPrdtAccordPrdt +' </span>'+
															'</div>'+
														'</div>'+
													'</div>'+
													'<div class="row" style="padding-top:25px; padding-left:150px;">'+
														'<div class="col-md-4">'+
															'<button type="button"  id="btnOuiPrdtAccord" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
														'</div>'+
														'<div class="col-md-4 text-center">'+
															'<button type="button"  id="btnNonPrdtAccord" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
														'</div>'+
													'</div>';
												
												$('#contentValPrdtAccord').empty();
												$('#contentValPrdtAccord').append(content);
												
												var btnOui = $('#btnOuiPrdtAccord').val(); 
												var btnNon = $('#btnNonPrdtAccord').val(); 
												
												$( "#btnOuiPrdtAccord" ).on('click', function(e) {
													e.preventDefault();
													
													$('#validationPrdtAccord').modal('hide');
													
														$.ajax({
														type: 'post',
														url:  url,
														data: 'codePrdtAccord='+codePrdtAccord+'&designationPrdtAccord='+designationPrdtAccord+'&famillePrdtAccord='+famillePrdtAccord
															   +'&dateDebutAccordPrdt='+dateDebutAccordPrdt+'&dateFinAccordPrdt='+dateFinAccordPrdt+'&observationPrdtAccordPrdt='+observationPrdtAccordPrdt,
														datatype: 'json',
														
														beforeSend: function () {
																$('.loaderRegister').removeClass('hidden');
																$('.connectRegister').addClass('hidden');
																
															},
															
														success: function (json) {
															if (json.statuts == 0){
																alert(json.mes);
																window.location.reload();
															}else if(json.statuts == 2){
																alert(json.mes);
																window.location.reload();
															}else{
																alert(json.mes);
															}
														},					
														complete: function () {
																$('.connectRegister').removeClass('hidden');
																$('.loaderRegister').addClass('hidden');
																
															},
															
														error: function(jqXHR, textStatus, errorThrown){
															alert('erreur : '+errorThrown);
														}
													});
												
												});
												
												$( "#btnNonPrdtLente" ).on('click', function(e) {
													
													$('#validationPrdtLente').modal('hide');
													
												});
											
											}else{
												alert('Veuillez rensiegner tous les champs obligatoires 00000');
											}
											
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires 04125476456');
            }
        
       });
		
		
		// $( ".MajPrdtsLentes" ).on('click', function(e) {
			// e.preventDefault();

			// $('#modal-MajPrdtsRotationLentes').modal();
		// });
		
		 // $( "#form-MajPrdtsLentes" ).on('submit', function(e) {
        // e.preventDefault();
		
        // var url = $(this).attr('action');
        // var $form = $(this);
        // var formdata = (window.FormData) ? new FormData($form[0]) : null;
        // var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            // if (url != '' && fichierPrdtsRotLente != '') {
				
				// $.ajax({
					// type: 'post',
					// url:  url,
					// data: data,
					// contentType: false,
					// processData: false,
					// datatype: 'json',
					
					// beforeSend: function () {
							// $('.loaderRegisterMajPrdtsLentes').removeClass('hidden');
							// $('.connectRegisterMajPrdtsLentes').addClass('hidden');
							
						// },
						
					// success: function (json) {
						// if (json.statuts == 0){
							// alert(json.mes);
							// window.location.reload();
						// }else if(json.statuts == 2){
							// alert(json.mes);
							// window.location.reload();
						// }else{
							// alert(json.mes);
						// }
					// },
					
					// complete: function () {
							// $('.connectRegisterMajPrdtsLentes').removeClass('hidden');
							// $('.loaderRegisterMajPrdtsLentes').addClass('hidden');
							
						// },
						
					// error: function(jqXHR, textStatus, errorThrown){
						// alert('erreur : '+errorThrown);
					// }
				// });
			
			// }else{
                // alert('Veuillez rensiegner tous les champs obligatoires');
            // }
        
    // });	
	
	// pour l'action a menes 
	
	$( ".actionsMenesPrdts" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('.idPrdtRotationLente').val(id);

			$('#modal-addActionsMenes').modal();
		});
		
	// enregistrer l'action a mener
	$( "#form-actionsMenesPrdts" ).on('submit', function(e) {
        e.preventDefault();
		
		var id = $('#idPrdtRotationLente').val();
		var actionsMenes = $('#actionsMenesPrdtsLente').val();
		var url = $(this).attr('action');
		
            if (actionsMenes !='' && id !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id+'&actionsMenes='+actionsMenes,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderActionsMenes2080').removeClass('hidden');
								$('.connectActionsMenes2080').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectActionsMenes2080').removeClass('hidden');
								$('.loaderActionsMenes2080').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
	
	// pour la mise a jour des articles prodts pour accord facturation
	
	$( ".MajPrdtsAccord" ).on('click', function(e) {
		e.preventDefault();

		$('#modal-MajPrdtsAccord').modal();
	});
	
	
	$( "#form-MajPrdtsAccord" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && dateDebutAccord != '' && dateFinAccord != '' && fichierPrdtsAccord != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterMajPrdtsAccord').removeClass('hidden');
							$('.connectRegisterMajPrdtsAccord').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterMajPrdtsAccord').removeClass('hidden');
							$('.loaderRegisterMajPrdtsAccord').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	// Pour l'enregistrement des rapports AG
		
		$( ".AddRapportAg" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddRapportAg').modal();
		});
		
		$( "#form-AddNewRapportAG" ).on('submit', function(e) {
        e.preventDefault();
		
			var ObjectifsVeillesRap = $('#ObjectifsVeillesRap').val();
			var realisationsVeillesRap = $('#realisationsVeillesRap').val();
			var observationsVeillesRap = $('#observationsVeillesRap').val();
			var proposVeillesRap = $('#proposVeillesRap').val();
			var objectifsNewCltsRap = $('#objectifsNewCltsRap').val();
			var realisationsNewCltsRap = $('#realisationsNewCltsRap').val();
			var observationsNewCltsRap = $('#observationsNewCltsRap').val();
			var propositionsNewCltsRap = $('#propositionsNewCltsRap').val();
			var outilsManquantsRap = $('#outilsManquantsRap').val();
			var tempsLivraisonCltRap = $('#tempsLivraisonCltRap').val();
			var url = $(this).attr('action');
		
            if (ObjectifsVeillesRap !='' && realisationsVeillesRap !='' &&  observationsVeillesRap !='' && proposVeillesRap !='' 
			&&  objectifsNewCltsRap !='' && realisationsNewCltsRap !='' &&  observationsNewCltsRap !='' && propositionsNewCltsRap !='' 
			&&  outilsManquantsRap !='' && tempsLivraisonCltRap !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'ObjectifsVeillesRap='+ObjectifsVeillesRap+'&realisationsVeillesRap='+realisationsVeillesRap+'&observationsVeillesRap='+observationsVeillesRap+
						'&proposVeillesRap='+proposVeillesRap+'&objectifsNewCltsRap='+objectifsNewCltsRap+'&realisationsNewCltsRap='+realisationsNewCltsRap+
						'&observationsNewCltsRap='+observationsNewCltsRap+'&propositionsNewCltsRap='+propositionsNewCltsRap+'&outilsManquantsRap='+outilsManquantsRap+
						'&tempsLivraisonCltRap='+tempsLivraisonCltRap,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgRap').removeClass('hidden');
								$('.connectAgRap').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgRap').removeClass('hidden');
								$('.loaderRegisterAgRap').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		
		// new notes dans le syteme
		
		$( ".addNotes" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddNotes').modal();
		});
		
		 $( "#form-AddNotes" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && designationNotes != '' && notesServicePiece != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAgNoteService').removeClass('hidden');
							$('.connectAgNoteService').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAgNoteService').removeClass('hidden');
							$('.loaderRegisterAgNoteService').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
		
	$( ".modifierNotes" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateNotes').modal();
					document.getElementById("chargerAgNoteService").style.display = "none";
					document.getElementById("loaderAgNoteService").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerAgNoteServices').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgNoteService").style.display = "block";
					document.getElementById("loaderAgNoteService").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// pour enregistrer les strategies
		
		$( ".addStrategie" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddStrategie').modal();
		});
		
		// Ajouter les strategie
		
		$( "#form-addStrategie" ).on('submit', function(e) {
        e.preventDefault();
		
			var designationStrategie = $('#designationStrategie').val();
			var designationObjectifs = $('#designationObjectifs').val();
			var designationButVisee = $('#designationButVisee').val();
			var decriptionStrategie = $('#decriptionStrategie').val();
			var planBudgetaire = $('#planBudgetaire').val();
			var evaluationStrat = $('#evaluationStrat').val();
			var planCommunication = $('#planCommunication').val();
			var communiquerPlan = $('#communiquerPlan').val();
			var url = $(this).attr('action');
		
            if (designationStrategie !='' && designationObjectifs !='' &&  designationButVisee !='' && decriptionStrategie !='' 
			&&  planBudgetaire !='' && evaluationStrat !='' &&  planCommunication !='' && communiquerPlan !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationStrategie='+designationStrategie+'&designationObjectifs='+designationObjectifs+'&designationButVisee='+designationButVisee+
						'&decriptionStrategie='+decriptionStrategie+'&planBudgetaire='+planBudgetaire+'&evaluationStrat='+evaluationStrat+
						'&planCommunication='+planCommunication+'&communiquerPlan='+communiquerPlan,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterStrategie').removeClass('hidden');
								$('.connectAgStrategie').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgStrategie').removeClass('hidden');
								$('.loaderRegisterStrategie').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		
		$( ".modifierStrategie" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-updateStrategie').modal();
					document.getElementById("chargerAgStrategie").style.display = "none";
					document.getElementById("loaderAgStrategie").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerAgStrategie').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgStrategie").style.display = "block";
					document.getElementById("loaderAgStrategie").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".detailsStrategie" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsStrategie').modal();
					document.getElementById("chargerStrategie").style.display = "none";
					document.getElementById("loaderStrategie").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDtlsStrategie').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerStrategie").style.display = "block";
					document.getElementById("loaderStrategie").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		//  javasript pour le gestion des types d'articles
		
		$( ".AddTypeArticle" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTypeArticle').modal();
		});
		
		$( "#form-AddTypeArticle" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designationType').val();
		var url = $(this).attr('action');
		
            if (designation !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgTypeArticle').removeClass('hidden');
								$('.connectAgTypeArticle').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgTypeArticle').removeClass('hidden');
								$('.loaderRegisterAgTypeArticle').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierTypeArticle" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTypeArticle').modal();
					document.getElementById("chargerAgTypeArticle").style.display = "none";
					document.getElementById("loaderAgTypeArticle").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgTypeArticle').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgTypeArticle").style.display = "block";
					document.getElementById("loaderAgTypeArticle").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
	  
	   // pour la mise a jour des articles prdts pour la mise en stock ZERO
		
		$( ".ajouterStockZero" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchArticleStockZero').modal();
		});
		
	$( "#form-searchArticleStockZero" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleStockZero = $('#articleStockZero').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleStockZero != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleStockZero='+articleStockZero,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegisterStockZero').removeClass('hidden');
							$('.loaderRegisterStockZero').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArt = json.QteArt;
							
							$('#modal-AjouterPrdtStockZero').modal('show');
							
							
							var content = '<form action="#" id="form-AjouterPrdtStockZero">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codePrdtStockZero" name="codePrdtStockZero" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control famillePrdtStockZero" id="famillePrdtStockZero" value="'+article[0]+'" name="famillePrdtLente" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationPrdtStockZero" id="designationPrdtStockZero" value="'+article[1]+'"  name="designationPrdtLente" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Observations</label>'+
							
												'<textarea class="form-control" id="observationPrdtStockZero" name="observationPrdtStockZero"  placeholder="Faire des observations par rapport a ce produit" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegisterPrdtStockZero row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegisterPrdtStockZero">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPrdtStockZero').empty();
							  $('#chargerPrdtStockZero').append(content);
							  
							 
							  $( "#form-AjouterPrdtStockZero" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterPrdtStockZero').modal('hide');
								
									var codePrdtStockZero = $('#codePrdtStockZero').val();
									var famillePrdtStockZero = $('#famillePrdtStockZero').val();
									var designationPrdtStockZero = $('#designationPrdtStockZero').val();
									var observationPrdtStockZero = $('#observationPrdtStockZero').val();
								
									var url = 'index.php?p=ajax.stockZero.AjouterPrdtStockZero';
											
											if (url != '' && codePrdtStockZero != '' && famillePrdtStockZero != '' && designationPrdtStockZero != '' 
											&& observationPrdtStockZero != '') {
											
												$('#validationPrdtStockZero').modal('show');
												alert('Test 03');
												var content = ' <div class="profile-user-info profile-user-info-striped">'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Code Article </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ codePrdtStockZero +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Designation </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ designationPrdtStockZero +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Famille </div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ famillePrdtStockZero +' </span>'+
															'</div>'+
														'</div>'+
														'<div class="profile-info-row">'+
															'<div class="profile-info-name"> Observations</div>'+

															'<div class="profile-info-value">'+
																'<span class="editable" id="username"> '+ observationPrdtStockZero +' </span>'+
															'</div>'+
														'</div>'+
													'</div>'+
													'<div class="row" style="padding-top:25px; padding-left:150px;">'+
														'<div class="col-md-4">'+
															'<button type="button"  id="btnOuiPrdtStockZero" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
														'</div>'+
														'<div class="col-md-4 text-center">'+
															'<button type="button"  id="btnNonPrdtStockZero" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
														'</div>'+
													'</div>';
												
												$('#contentValPrdtStockZero').empty();
												$('#contentValPrdtStockZero').append(content);
												
												var btnOui = $('#btnOuiPrdtStockZero').val(); 
												var btnNon = $('#btnNonPrdtStockZero').val(); 
												
												$( "#btnOuiPrdtStockZero" ).on('click', function(e) {
													e.preventDefault();
													
													$('#validationPrdtStockZero').modal('hide');
													/*	(url != '' && codePrdtStockZero != '' && famillePrdtStockZero != '' && designationPrdtStockZero != '' 
											&& observationPrdtStockZero != '')  */
														$.ajax({
														type: 'post',
														url:  url,
														data: 'codePrdtStockZero='+codePrdtStockZero+'&famillePrdtStockZero='+famillePrdtStockZero+'&designationPrdtStockZero='+designationPrdtStockZero
															   +'&observationPrdtStockZero='+observationPrdtStockZero,
														datatype: 'json',
														
														beforeSend: function () {
																$('.loaderRegister').removeClass('hidden');
																$('.connectRegister').addClass('hidden');
																
															},
															
														success: function (json) {
															if (json.statuts == 0){
																alert(json.mes);
																window.location.reload();
															}else if(json.statuts == 2){
																alert(json.mes);
																window.location.reload();
															}else{
																alert(json.mes);
															}
														},					
														complete: function () {
																$('.connectRegister').removeClass('hidden');
																$('.loaderRegister').addClass('hidden');
																
															},
															
														error: function(jqXHR, textStatus, errorThrown){
															alert('erreur : '+errorThrown);
														}
													});
												
												});
												
												$( "#btnNonPrdtStockZero" ).on('click', function(e) {
													
													$('#validationPrdtStockZero').modal('hide');
													
												});
											
											}else{
												alert('Veuillez rensiegner tous les champs obligatoires 00000');
											}
											
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires 04125476456');
            }
        
       });
	   
	   $( ".detailsStockZero" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsStockZero').modal();
					document.getElementById("chargerStockZero").style.display = "none";
					document.getElementById("loaderStockZero").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDtlsStockZero').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerStockZero").style.display = "block";
					document.getElementById("loaderStockZero").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// Le statut pour les produits en stock ZERO
		
		$( ".statutStockZero" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('#modal-StatutStockZero').modal();
			
			$('.idStockZero').val(id);

		});
			
		$( ".validationStockZero" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-validationStockZero').modal();
			
			var id = $(this).data('id');
			$('.idStockZeroVal').val(id);

		});
		
		// pour la validation du produit en mise en stock ZERO
		
		$( "#btnValidationStockZero" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStockZeroVal").val();
			var url = "index.php?p=ajax.stockZero.validationStockZero";
			
				if (id !=" "){
				$.ajax({
					type: "post",
					url: url,
					data: "id="+id,
					datatype: "json",
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert("erreur : "+errorThrown);
					}
				});
				
				}else{
					alert("Veuillez remplir tous les champs");
				}
		
		});
	
	// pour le statut du produit en mise stock
	
	  $( "#btnEnCoursStockZero" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStockZero").val();
			var url = "index.php?p=ajax.stockZero.statutStockZero";
			var statut = 'En Cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineStockZero" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStockZero").val();
			var url = "index.php?p=ajax.stockZero.statutStockZero";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleStockZero" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStockZero").val();
			var url = "index.php?p=ajax.stockZero.statutStockZero";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		//  javasript pour l'ajout des taches dans la check list des Controleurs
		
		$( ".AddTacheCheckControleur" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheCheckControleur').modal();
		});
		
		$( "#form-AddTacheCheckControleur" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationTacheControleur = $('#designationTacheControleur').val();
		var heureTacheControleur = $('#heureTacheControleur').val();
		var typeTacheControleur = $('#typeTacheControleur').val();
		var periodiciteTacheControleur = $('#periodiciteTacheControleur').val();
		var moduleTacheControleur = $('#moduleTacheControleur').val();
		var designationModuleTacheControleur = $('#designationModuleTacheControleur').val();
		var url = $(this).attr('action');
		
            if (designationTacheControleur !='' &&  heureTacheControleur !='' && typeTacheControleur !=''  && periodiciteTacheControleur !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationTacheControleur='+designationTacheControleur+'&heureTacheControleur='+heureTacheControleur+
						'&typeTacheControleur='+typeTacheControleur+'&periodiciteTacheControleur='+periodiciteTacheControleur+
						'&moduleTacheControleur='+moduleTacheControleur+'&designationModuleTacheControleur='+designationModuleTacheControleur,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterTacheControleur').removeClass('hidden');
								$('.connectTacheControleur').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectTacheControleur').removeClass('hidden');
								$('.loaderRegisterTacheControleur').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierTacheCheckControleur" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTacheCheckControleur').modal();
					document.getElementById("chargerTacheControleur").style.display = "none";
					document.getElementById("loaderTacheControleur").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsControleur').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerTacheControleur").style.display = "block";
					document.getElementById("loaderTacheControleur").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		//  javasript pour l'ajout des taches dans la check list gestionnaire
		
		$( ".addTacheCheckGest" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheCheckGest').modal();
		});
		
		$( "#form-AddTacheCheckGest" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationTacheGest = $('#designationTacheGest').val();
		var heureTacheGest = $('#heureTacheGest').val();
		var periodiciteTacheGest = $('#periodiciteTacheGest').val();
		var moduleTacheGest = $('#moduleTacheGest').val();
		var designationModuleTacheGest = $('#designationModuleTacheGest').val();
		var url = $(this).attr('action');
		
            if (designationTacheGest !='' &&  heureTacheGest !='' && moduleTacheGest !='' && designationModuleTacheGest !='' && periodiciteTacheGest !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationTacheGest='+designationTacheGest+'&heureTacheGest='+heureTacheGest+
						 '&periodiciteTacheGest='+periodiciteTacheGest+'&moduleTacheGest='+moduleTacheGest+'&designationModuleTacheGest='+designationModuleTacheGest,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterTacheGest').removeClass('hidden');
								$('.connectTacheGest').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectTacheGest').removeClass('hidden');
								$('.loaderRegisterTacheGest').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierTacheCheckGest" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTacheCheckGest').modal();
					document.getElementById("chargerTacheGest").style.display = "none";
					document.getElementById("loaderTacheGest").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsGest').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerTacheGest").style.display = "block";
					document.getElementById("loaderTacheGest").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		// javasript pour l'ajout de la check list controleur
		
			$( ".AddCheckListControleur" ).on('click', function(e) {
				e.preventDefault();

				$('#modalAddCheckListControleur').modal();
			});
			
			$( "#form-AddCheckListControleur" ).on('submit', function(e) {
				e.preventDefault();
				
				var compteurCon = $('#compteurCon').val();
				var agenceCklCon = $('#agenceCklCon').val();
				var url = $(this).attr('action');
				var taches = [];
				
				for (var  i = 1; i < compteurCon; i++) {
					
					 if(document.getElementById('tachesCon'+i).checked == true){
						 
							valeur = $('#valeurCon'+i).val();
							tache = $('#tachesCon'+i).val();
							
							taches.push(valeur+'_'+tache);
							
						}
					}
				
					if (taches !='' &&  url !='' && agenceCklCon !='') {
						
							$.ajax({
								type: 'post',
								url: url,
								data: 'taches='+taches+'&agenceCklCon='+agenceCklCon,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterTacheCon').removeClass('hidden');
										$('.connectTacheCon').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectTacheCon').removeClass('hidden');
										$('.loaderRegisterTacheCon').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
				
				
	$( ".espaceVideTacheCheckControleur" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var agence = $(this).data('agence');
				
			$('#modalEspaceVideCheckListControleur').modal();

			$('#idCheckList').val(id);
			$('#idCheckListAg').val(agence);

		});		
		
	$( ".SuiviCargaisonTacheCheckGest" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var agence = $(this).data('agence');
				
			$('#modalEspaceVideCheckListControleur').modal();

			$('#idCheckList').val(id);
			$('#idCheckListAg').val(agence);

		});		

		$( "#form-espaceVideCheckListControleur" ).on('submit', function(e) {
				e.preventDefault();
				
				var idCheckList = $('#idCheckList').val();
				var idCheckListAg = $('#idCheckListAg').val();
				var codeArtCampControl = $('.codeArtCampControl').val();
				var numeroBcCheckList = $('#numeroBcCheckList').val();
				var observationsCheckList = $('#observationsCheckList').val();
				var url = $(this).attr('action');
				
					if (idCheckList !='' &&  url !='' && idCheckListAg !='' && codeArtCampControl !='' && numeroBcCheckList !='' && observationsCheckList !='') {
						
							$.ajax({
								type: 'post',
								url: url,
								data: 'idCheckList='+idCheckList+'&idCheckListAg='+idCheckListAg+'&codeArtCampControl='+codeArtCampControl+
								      '&numeroBcCheckList='+numeroBcCheckList+'&observationsCheckList='+observationsCheckList,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterTacheChecklistCon').removeClass('hidden');
										$('.connectTacheChecklistCon').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json);
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectTacheChecklistCon').removeClass('hidden');
										$('.loaderRegisterTacheChecklistCon').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
				
				// javasript pour l'ajout de la check list controleur
		
			$( ".AddCheckListGest" ).on('click', function(e) {
				e.preventDefault();

				$('#modalAddCheckListGest').modal();
			});
			
			$( "#form-AddCheckListGest" ).on('submit', function(e) {
				e.preventDefault();
				
				var compteurGest = $('#compteurGest').val();
				var url = $(this).attr('action');
				var taches = [];
				
				for (var  i = 1; i < compteurGest; i++) {
					
					 if(document.getElementById('tachesGest'+i).checked == true){
						 
							valeur = $('#valeurGest'+i).val();
							tache = $('#tachesGest'+i).val();
							
							taches.push(valeur+'_'+tache);
							
						}
					}
				
					if (taches !='' &&  url !='') {
						
							$.ajax({
								type: 'post',
								url: url,
								data: 'taches='+taches,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterTacheGest').removeClass('hidden');
										$('.connectTacheGest').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectTacheGest').removeClass('hidden');
										$('.loaderRegisterTacheGest').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
			
			// Checklist pour les gestionnaire
			
		$( ".SuiviCargaisonTacheCheckGest" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			var agence = $(this).data('agence');
				
			$('#modalSuiviCargaisonCheckListGest').modal();

			$('#idCheckListGest').val(id);
			$('#idCheckListGestAg').val(agence);

		});	

		$( ".cimentTacheGest" ).on('change', function(e) {
			
			var cimentTacheGest = parseInt($('#cimentTacheGest').val());
			//alert('Test 03');
			var fersTacheGest = parseInt($('#fersTacheGest').val());
			//alert('Test 04');
			var tolesTacheGest = parseInt($('#tolesTacheGest').val());
			//alert('Test 05');
			var AutresTacheGest = parseInt($('#AutresTacheGest').val());
			//alert('Test 06');
			var DiversTacheGest = parseInt($('#DiversTacheGest').val());
			
			$('#TotalTacheGest').val(cimentTacheGest+fersTacheGest+tolesTacheGest+AutresTacheGest+DiversTacheGest);
			
		});
		
		$( ".fersTacheGest" ).on('change', function(e) {
			
			var cimentTacheGest = parseInt($('#cimentTacheGest').val());
			//alert('Test 03');
			var fersTacheGest = parseInt($('#fersTacheGest').val());
			//alert('Test 04');
			var tolesTacheGest = parseInt($('#tolesTacheGest').val());
			//alert('Test 05');
			var AutresTacheGest = parseInt($('#AutresTacheGest').val());
			//alert('Test 06');
			var DiversTacheGest = parseInt($('#DiversTacheGest').val());
			
			$('#TotalTacheGest').val(cimentTacheGest+fersTacheGest+tolesTacheGest+AutresTacheGest+DiversTacheGest);
			
		});
		
		$( ".tolesTacheGest" ).on('change', function(e) {
			
			var cimentTacheGest = parseInt($('#cimentTacheGest').val());
			//alert('Test 03');
			var fersTacheGest = parseInt($('#fersTacheGest').val());
			//alert('Test 04');
			var tolesTacheGest = parseInt($('#tolesTacheGest').val());
			//alert('Test 05');
			var AutresTacheGest = parseInt($('#AutresTacheGest').val());
			//alert('Test 06');
			var DiversTacheGest = parseInt($('#DiversTacheGest').val());
			
			$('#TotalTacheGest').val(cimentTacheGest+fersTacheGest+tolesTacheGest+AutresTacheGest+DiversTacheGest);
			
		});
		
		$( ".AutresTacheGest" ).on('change', function(e) {
			
			var cimentTacheGest = parseInt($('#cimentTacheGest').val());
			//alert('Test 03');
			var fersTacheGest = parseInt($('#fersTacheGest').val());
			//alert('Test 04');
			var tolesTacheGest = parseInt($('#tolesTacheGest').val());
			//alert('Test 05');
			var AutresTacheGest = parseInt($('#AutresTacheGest').val());
			//alert('Test 06');
			var DiversTacheGest = parseInt($('#DiversTacheGest').val());
			
			$('#TotalTacheGest').val(cimentTacheGest+fersTacheGest+tolesTacheGest+AutresTacheGest+DiversTacheGest);
			
		});
		
		$( ".DiversTacheGest" ).on('change', function(e) {
			
			var cimentTacheGest = parseInt($('#cimentTacheGest').val());
			//alert('Test 03');
			var fersTacheGest = parseInt($('#fersTacheGest').val());
			//alert('Test 04');
			var tolesTacheGest = parseInt($('#tolesTacheGest').val());
			//alert('Test 05');
			var AutresTacheGest = parseInt($('#AutresTacheGest').val());
			//alert('Test 06');
			var DiversTacheGest = parseInt($('#DiversTacheGest').val());
			
			$('#TotalTacheGest').val(cimentTacheGest+fersTacheGest+tolesTacheGest+AutresTacheGest+DiversTacheGest);
			
		});
		

		$( "#form-suiviCargaisonCheckListGest" ).on('submit', function(e) {
				e.preventDefault();
				
				var idCheckListGest = $('#idCheckListGest').val();
				//alert('Test 01');
				var idCheckListGestAg = $('#idCheckListGestAg').val();
				//alert('Test 02');
				var cimentTacheGest = $('#cimentTacheGest').val();
				//alert('Test 03');
				var fersTacheGest = $('#fersTacheGest').val();
				//alert('Test 04');
				var tolesTacheGest = $('#tolesTacheGest').val();
				//alert('Test 05');
				var AutresTacheGest = $('#AutresTacheGest').val();
				//alert('Test 06');
				var DiversTacheGest = $('#DiversTacheGest').val();
				//alert('Test 06');
				var TotalTache = $('#TotalTacheGest').val();
				//alert('Test 06');
				var observationsCheckListGest = $('#observationsCheckListGest').val();
				//alert('Test 0');
				var url = $(this).attr('action');
				
					if (idCheckListGest !='' &&  url !='' && idCheckListGestAg !='' && cimentTacheGest !='' && fersTacheGest !='' 
					      && tolesTacheGest !='' && AutresTacheGest !='' && DiversTacheGest !='' && TotalTache !='' && observationsCheckListGest !='') {
						
							$.ajax({
								type: 'post',
								url: url,
								data: 'idCheckListGest='+idCheckListGest+'&idCheckListGestAg='+idCheckListGestAg+'&cimentTacheGest='+cimentTacheGest+
								      '&fersTacheGest='+fersTacheGest+'&tolesTacheGest='+tolesTacheGest+'&AutresTacheGest='+AutresTacheGest+
									  '&DiversTacheGest='+DiversTacheGest+'&TotalTache='+TotalTache+
									  '&observationsCheckListGest='+observationsCheckListGest,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterTacheChecklistGest').removeClass('hidden');
										$('.connectTacheChecklistGest').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectTacheChecklistGest').removeClass('hidden');
										$('.loaderRegisterTacheChecklistGest').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});		
				
				
				// javasript pour la gestion des packs
		
			$( ".AddPacks" ).on('click', function(e) {
				e.preventDefault();

				$('#modalAddPacks').modal();
			});
			
			$( ".ajouterArticle" ).on('click', function(e) {
			e.preventDefault();

				$('#modal-SearchArticlePacks').modal();
			
			});
		
	$( "#form-searchArticlePacks" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articlePacks = $('#articlePacks').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articlePacks != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articlePacks='+articlePacks,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegisterArticlePacks').removeClass('hidden');
							$('.loaderRegisterArticlePacks').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArt = json.QteArt;
							var liste = '';
							
							$('#modal-AjouterPrdtPacks').modal('show');
							
							
							var content = '<form action="#" id="form-AjouterPrdtPacks">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article Sag</label>'+
							
												'<input type="Text" class="form-control" id="codePrdtPacks" name="codePrdtPacks" value="'+article[3]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Code Article X3</label>'+
							
												'<input type="Text" class="form-control" id="codeX3Packs" name="codeX3Packs" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control famillePrdtPacks" id="famillePrdtPacks" value="'+article[0]+'" name="famillePrdtLente" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationPrdtPacks" id="designationPrdtPacks" value="'+article[1]+'"  name="designationPrdtLente" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Qtite</label>'+
							
												'<input type="Text" class="form-control qtitePacks" id="qtitePacks"  name="designationPrdtLente" placeholder="La qtite de l\'article" />'+
												
												'</div>'+
											
											'<div class="connectRegisterPrdtStockZero row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegisterPrdtStockZero">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPrdtPacks').empty();
							  $('#chargerPrdtPacks').append(content);
							  
							  $( "#form-AjouterPrdtPacks" ).on('submit', function(e) {
									e.preventDefault();
									
									  var codePrdtPacks = $('#codePrdtPacks').val();
									  var codeX3Packs = $('#codeX3Packs').val();
									  var famillePrdtPacks = $('#famillePrdtPacks').val();
									  var designationPrdtPacks = $('#designationPrdtPacks').val();
									  var qtitePacks = $('#qtitePacks').val();
									  var liste = $('#listeArticlesPacks').val();
									  var designationPacks = $('#designationPacks').val();
									  
									  $('#listeArticlesPacks').val(liste+','+codePrdtPacks+'_'+codeX3Packs+'_'+famillePrdtPacks+'_'+designationPrdtPacks+'_'+qtitePacks);
									  $('#designationPacks').val(designationPacks+'+'+codePrdtPacks);
									  
									  
									  var contentTab = ' <tr> '+
															'<td> '+codeX3Packs+ '</td>'+

																'<td> '+codePrdtPacks+'</td>'+

																'<td> '+famillePrdtPacks+' </td>'+
																
																'<td> '+designationPrdtPacks+' </td>'+
																
																'<td> '+qtitePacks+' </td>'+
																	
															'</tr>';
															
									$('#tabArticlesPacks').append(contentTab);
									
									$('#modal-SearchArticlePacks').modal('hide');
									
									$('#modal-AjouterPrdtPacks').modal('hide');
							   });
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires 04125476456');
            }
        
       });
	   
	   
	   $( "#form-AddPacks" ).on('submit', function(e) {
				e.preventDefault();
				
				var designationPacks = $('#designationPacks').val();
				var observationsCcial = $('#observationsCcial').val();
				var listeArticlesPacks = $('#listeArticlesPacks').val();
				var url = $(this).attr('action');
				
					if (designationPacks !='' &&  url !='' && observationsCcial !='' && listeArticlesPacks !='' ){
						
							$.ajax({
								type: 'post',
								url: url,
								data: 'designationPacks='+designationPacks+'&observationsCcial='+observationsCcial+'&listeArticlesPacks='+listeArticlesPacks,
								datatype: 'json',
								
								beforeSend: function () {
										$('.loaderRegisterAgPacks').removeClass('hidden');
										$('.connectAgPacks').addClass('hidden');
									},
									
								success: function (json) {
									if (json.statuts == 0){
										alert(json);
										alert(json.mes);
										window.location.reload();
									}else{
										alert(json.mes);
									}
								},
								
								complete: function () {
										$('.connectAgPacks').removeClass('hidden');
										$('.loaderRegisterAgPacks').addClass('hidden');
									},
									
								error: function(jqXHR, textStatus, errorThrown){
									alert('erreur : '+errorThrown);
								}
							});
							
					}else{
						alert('Veuillez rensiegner tous les champs obligatoires');
					}
				});
			
			
		// pour le details des packs
		
	$( ".detailsPacks" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPacks').modal();
					document.getElementById("chargerPacks").style.display = "none";
					document.getElementById("loaderPacks").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsPacks').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-detailsPacks').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerPacks").style.display = "block";
					document.getElementById("loaderPacks").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});	
		
	
	$( ".miseJourValidationAchat" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
			$('#modalValidationPack').modal();

			$('.idPack').val(id);

		});
		
		$( "#btnOuiPacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPack").val();
			var url = "index.php?p=ajax.packs.validationPacks";
			var validation = 'Oui';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&validation="+validation,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnNonPacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idPack").val();
			var url = "index.php?p=ajax.packs.validationPacks";
			var validation = 'Non';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&validation="+validation,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		
		$( ".miseJourPackAchat" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourPackAchat').modal();
							document.getElementById("chargerMiseJourPackAchat").style.display = "none";
							document.getElementById("loaderMiseJourPackAchat").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsMiseJourPackAchat').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourPackAchat').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerMiseJourPackAchat").style.display = "block";
							document.getElementById("loaderMiseJourPackAchat").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		// s
		$( ".statutPacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
			$('#modalStatutPacks').modal();

			$('.idStatutPacks').val(id);

		});
	
	$( "#btnEnCoursPacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStatutPacks").val();
			var url = "index.php?p=ajax.packs.statutPacks";
			var statut = 'En cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTerminePacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStatutPacks").val();
			var url = "index.php?p=ajax.packs.statutPacks";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnulePacks" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idStatutPacks").val();
			var url = "index.php?p=ajax.packs.statutPacks";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	$( ".actionsStrategie" ).on('click', function(e) {
		e.preventDefault();
		
		var id = $(this).data('id');
		
		$('#modalActionsStrategies').modal();
	
		$('.idStrategie').val(id);
		
	});
	
	$( ".ajouterActions" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAjoutAction').modal();

		});
		
	
	$( ".validerAction" ).on('click', function(e) {
			e.preventDefault();

			var designationAction = $('#designationAction').val();
			var piloteAction = $('#piloteAction').val();
			var delaiAction = $('#delaiAction').val();
			var dateDebutAction = $('#dateDebutAction').val();
			var dateFinAction = $('#dateFinAction').val();
			var listeActionsStrategie = $('#listeActionsStrategie').val();
			
					  
			  $('#listeActionsStrategie').val(listeActionsStrategie+','+designationAction+'_'+piloteAction+'_'+delaiAction+'_'+dateDebutAction+'_'+dateFinAction);
			    
					  var contentTab = ' <tr> '+
											'<td> '+designationAction+ '</td>'+

												'<td> '+piloteAction+'</td>'+

												'<td> '+delaiAction+' </td>'+
												
												'<td> '+dateDebutAction+' </td>'+
												
												'<td> '+dateFinAction+' </td>'+
													
											'</tr>';
											
					$('#tabActionsStrategie').append(contentTab);
					
					$('#modalAjoutAction').modal('hide');
			   
		});
	
	$( "#form-addActionsStrategie" ).on('submit', function(e) {
	e.preventDefault();
	
		var listeActionsStrategie = $('#listeActionsStrategie').val();
		var idStrategie = $('#idStrategie').val();
		var url = $(this).attr('action');
		
			if (listeActionsStrategie !='' &&  url !='' && idStrategie !=''){
				
					$.ajax({
						type: 'post',
						url: url,
						data: 'listeActionsStrategie='+listeActionsStrategie+'&idStrategie='+idStrategie,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAddAction').removeClass('hidden');
								$('.connectAddAction').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json);
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAddAction').removeClass('hidden');
								$('.loaderRegisterAddAction').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
			}else{
				alert('Veuillez rensiegner tous les champs obligatoires');
			}
		});
	
	//  javasript pour l'ajout des taches dans la check list chef de ligne
		
		$( ".AddTacheChefLigne" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheChefLigne').modal();
		});
		
		$( "#form-addTacheChefLigne" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationTache = $('#designationTacheLigne').val();
		var heureTache = $('#heureTacheLigne').val();
		var indicateurTache = $('#indicateurTacheLigne').val();
		var actionTacheLigne = $('#actionTacheLigne').val();
		var periodiciteTache = $('#periodiciteTacheLigne').val();
		var url = $(this).attr('action');
		
            if (designationTache !='' &&  heureTache !='' && periodiciteTache !='' && indicateurTache !='' && actionTacheLigne !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designationTache='+designationTache+'&heureTache='+heureTache+
						'&periodiciteTache='+periodiciteTache+'&indicateurTache='+indicateurTache+'&actionTacheLigne='+actionTacheLigne,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterTache').removeClass('hidden');
								$('.connectTache').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectTache').removeClass('hidden');
								$('.loaderRegisterTache').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierTacheChefLigne" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-updateTacheChefLigne').modal();
					document.getElementById("chargerTacheUpChef").style.display = "none";
					document.getElementById("loaderTacheUpChef").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsUpChef').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerTacheUpChef").style.display = "block";
					document.getElementById("loaderTacheUpChef").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
	//  javasript pour l'ajout des indicateurs majeurs
		
		$( ".AddIndicateurs" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddIndicateursMajeurs').modal();
		});
		
		$( "#form-addIndicateurs" ).on('submit', function(e) {
        e.preventDefault();
		
			var designationTache = $('#designationIndicateur').val();
			var url = $(this).attr('action');
		
            if (designationTache !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designationTache,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgIndicateur').removeClass('hidden');
								$('.connectAgIndicateur').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgIndicateur').removeClass('hidden');
								$('.loaderRegisterAgIndicateur').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierIndicateurMajeurs" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateIndicateurMajeurs').modal();
					document.getElementById("chargerAgIndicateurMaj").style.display = "none";
					document.getElementById("loaderAgIndicateurMaj").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgIndicateurMaj').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgIndicateurMaj").style.display = "block";
					document.getElementById("loaderAgIndicateurMaj").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	//  javasript pour l'ajout des actions Checklist
		
		$( ".AddActionsChecklist" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddActionsChecklist').modal();
		});
		
		$( "#form-AddActionsChecklist" ).on('submit', function(e) {
        e.preventDefault();
		
			var designationTache = $('#designationActionsChecklist').val();
			var url = $(this).attr('action');
		
            if (designationTache !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designationTache,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgActionChecklist').removeClass('hidden');
								$('.connectAgActionChecklist').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgActionChecklist').removeClass('hidden');
								$('.loaderRegisterAgActionChecklist').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires1111');
            }
		});
		
		$( ".modifierActionsChecklistChefLigne" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateActionsChecklist').modal();
					document.getElementById("chargerAgActionsChecklist").style.display = "none";
					document.getElementById("loaderAgActionsChecklist").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgActionsChecklist').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgActionsChecklist").style.display = "block";
					document.getElementById("loaderAgActionsChecklist").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	
	// javasript pour l'ajout de la check list chef ligne

$( ".AddCheckListChefLigne" ).on('click', function(e) {
	e.preventDefault();

	$('#modalAddCheckListChefLigne').modal();
});

$( "#form-AddCheckListChefLigne" ).on('submit', function(e) {
	e.preventDefault();
	
	var compteurChef = $('#compteurChef').val();
	var agenceCklChef = $('#agenceCklChef').val();
	var url = $(this).attr('action');
	var taches = [];
	
	for (var  i = 1; i < compteurChef; i++) {
		
		 if(document.getElementById('tachesChef'+i).checked == true){   
			   
				valeur = $('#valeurChef'+i).val();
				tache = $('#tachesChef'+i).val();
				
				taches.push(valeur+'_'+tache);
				
			}
		}
	
		if (taches !='' &&  url !='' && agenceCklChef !='') {
			
				$.ajax({
					type: 'post',
					url: url,
					data: 'taches='+taches+'&agenceCklChef='+agenceCklChef,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterTacheChef').removeClass('hidden');
							$('.connectTacheChef').addClass('hidden');
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectTacheChef').removeClass('hidden');
							$('.loaderRegisterTacheChef').addClass('hidden');
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
				
		}else{
			alert('Veuillez rensiegner tous les champs obligatoires');
		}
	});
	
	
	// presentoires pour le merchandising
		
		$( ".AddPresentoire" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddPresentoire').modal();
		});
		
		 $( "#form-AddPresentoire" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '' && designationPres != '' && imagePres != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAgPres').removeClass('hidden');
							$('.connectAgPres').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAgPres').removeClass('hidden');
							$('.loaderRegisterAgPres').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// pour le module des produits en arrivage
		
	/*	$( ".ajouterArrivage" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterArrivage').modal();
		});    */
		
		$( ".ajouterArrivage" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterArrivageArticle').modal();
		});
		
		// Ajouter les produits en arrivage
		 $( "#form-AjouterArticleArrivage" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
            if (url != '' && fichierArrivage != '' && dateProArrivageArt != '' && CommentaireArrivageArt != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterArrivageArt').removeClass('hidden');
							$('.connectRegisterArrivageArt').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterArrivageArt').removeClass('hidden');
							$('.loaderRegisterArrivageArt').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	// Pour aficher la modal pour la mise a jour des articles en arrivage
	
	$( ".miseJourArrivage" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-MiseJourArrivage').modal();
		});
	
	// Mise a jour les articles en arrivage
	 $( "#form-miseJourArticleArrivage" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
            if (url != '' && fichierMiseJourArrivage != '' && dateEffectiveArrivage != '' && CommentaireMiseJourArrivage != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterMiseJourArrivageArt').removeClass('hidden');
							$('.connectRegisterMiseJourArrivageArt').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterMiseJourArrivageArt').removeClass('hidden');
							$('.loaderRegisterMiseJourArrivageArt').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
		
	$( "#form-searchArticleArrivage" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var codeArtArrivage = $('#codeArtArrivage').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtArrivage != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeArtArrivage='+codeArtArrivage,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegisterArrivage').removeClass('hidden');
							$('.loaderRegisterArrivage').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							var QteArt = json.QteArt;
							
							$('#modal-AjouterArrivageInt').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterArrivage">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArrivage" name="codeArrivage" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArrivage" id="familleArrivage" value="'+article[0]+'" name="familleArrivage" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArrivage" id="designationArrivage" value="'+article[1]+'"  name="designationArrivage" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Quantité en arrivage</label>'+
							
												'<input type="Text" class="form-control qtiteArrivage" id="qtiteArrivage" name="qtiteArrivage" placeholder="Entrer la Quantite en stock" />'+
												
												'<label for="form-field-8">Date probable Arrivage </label>'+
							
												'<input type="date" class="form-control DateProbableArr" id="DateProbableArr" name="DateProbableArr" placeholder="Entrer la date probable d\'arrivage " />'+
												
												'<label for="form-field-8">Observations</label>'+
							
												'<textarea class="form-control" id="observationArrivage" name="observationArrivage"  placeholder="Faire des observations par rapport a ce produit en arrivage" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerArrInt').empty();
							  $('#chargerArrInt').append(content);
							 
							  
							  $( "#form-ajouterArrivage" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterAjustCde').modal('hide');
								
									var codeArrivage = $('#codeArrivage').val();
									var familleArrivage = $('#familleArrivage').val();
									var designationArrivage = $('#designationArrivage').val();
									var qtiteArrivage = $('#qtiteArrivage').val();
									var DateProbableArr = $('#DateProbableArr').val();
									var observationArrivage = $('#observationArrivage').val();
									  
									var url = 'index.php?p=ajax.arrivage.AjouterArrivage';
									
										if (url != '' && codeArrivage != '' && familleArrivage != '' && designationArrivage != '' 
										&& qtiteArrivage != '' && DateProbableArr != '' && observationArrivage != '') {
										
											$('#validationPrdtArrivage').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArrivage +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArrivage +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArrivage +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Qtite Arrivage </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ qtiteArrivage +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Date probable Arrivage </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ DateProbableArr +' </span>'+
														'</div>'+
													'</div>'+ 
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Observations</div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationArrivage +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOuiPrdtArrivage" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNonPrdtArrivage" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentValPrdtArrivage').empty();
											$('#contentValPrdtArrivage').append(content);
											
											var btnOui = $('#btnOuiPrdtArrivage').val(); 
											var btnNon = $('#btnNonPrdtArrivage').val(); 
											
											$( "#btnOuiPrdtArrivage" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationPrdtArrivage').modal('hide');
												/*  var codeArrivage = $('#codeArrivage').val();
													var familleArrivage = $('#familleArrivage').val();
													var designationArrivage = $('#designationArrivage').val();
													var qtiteArrivage = $('#qtiteArrivage').val();
													var DateProbableArr = $('#DateProbableArr').val();
													var observationArrivage = $('#observationArrivage').val();  */
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArrivage='+codeArrivage+'&designationArrivage='+designationArrivage+'&familleArrivage='+familleArrivage
														   +'&qtiteArrivage='+qtiteArrivage+'&DateProbableArr='+DateProbableArr+'&observationArrivage='+observationArrivage,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNonPrdtArrivage" ).on('click', function(e) {
												
												$('#validationPrdtArrivage').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
											
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	   // pour les details de l'arrivage
	$( ".detailsArrivage" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsArrivage').modal();
					document.getElementById("chargerArrivage").style.display = "none";
					document.getElementById("loaderArrivage").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsArrivage').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerArrivage").style.display = "block";
					document.getElementById("loaderArrivage").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	   
	  
	  
		$( ".statutArrivage" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
				
			$('#modalStatutArrivage').modal();

			$('.idArrivage').val(id);

		});
		
		$( "#btnEnCoursArrivage" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idArrivage").val();
			var url = "index.php?p=ajax.arrivage.statutArrivage";
			var statut = 'En cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineArrivage" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idArrivage").val();
			var url = "index.php?p=ajax.arrivage.statutArrivage";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleArrivage" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idArrivage").val();
			var url = "index.php?p=ajax.arrivage.statutArrivage";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
	
	//  javasript pour le gestion des taches des activités
	
		$( ".AddTacheActivite" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTacheActivite').modal();
		});
		
		
		$( "#form-AddTacheActivite" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designationTache').val();
		var standard = $('#standardTache').val();
		var url = $(this).attr('action');
		
            if (designation !='' &&  standard !='' &&  url !='') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation+'&standard='+standard,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAg').removeClass('hidden');
								$('.connectAg').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAg').removeClass('hidden');
								$('.loaderRegisterAg').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierTacheActivité" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTacheActivite').modal();
					document.getElementById("chargerAgTacheActivite").style.display = "none";
					document.getElementById("loaderAgTacheActivite").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgTacheActivite').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgTacheActivite").style.display = "block";
					document.getElementById("loaderAgTacheActivite").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	//  javasript pour le gestion des rapport des activités
	
		$( ".AddRapportActivite" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddRapportActivite').modal();
		});
		
		// enrgistrer les activites journaliers des ag
		
		$( "#form-AddActiviteAg" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAgActiviteAg').removeClass('hidden');
							$('.connectAgActiviteAg').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAgActiviteAg').removeClass('hidden');
							$('.loaderRegisterAgActiviteAg').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
		});
		
		
		// Mise a jour des incidents logistique
		$( ".miseJourIncControleur" ).on('click', function(e) {
		e.preventDefault();

		var id = $(this).data('id'),
			url = $(this).data('url');
			
			if (id !=""){
				$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourIncidentControleur').modal();
					document.getElementById("chargerObsIncCont").style.display = "none";
					document.getElementById("loaderObsIncCont").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObsIncCont').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourIncidentControleur').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsIncCont").style.display = "block";
					document.getElementById("loaderObsIncCont").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
			
			}else{
				alert("Veuillez remplir tous les champs");
			}

	});
	
	 $( ".btnFAQ" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-proceduresVentesFAQ').modal(); 
			
	 });
	 
	 $( ".btnCharteResp" ).on('click', function(e) {
			e.preventDefault();
			
			$('#modal-charteResponsabilite').modal(); 
			
	 });
	 
	 

	// Pour la gestion du calendriers
	
		$( ".AddCalendrier" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AddCalendrier').modal();
		});
		
		$( "#form-AddCalendrier" ).on('submit', function(e) {
        e.preventDefault();
		
			/* var $form = $(this);
			var formdata = (window.FormData) ? new FormData($form[0]) : null;
			var data = (formdata !== null) ? formdata : $form.serialize();  */ 
			
			var tachesStrat = $('#tachesStrat').val();
			var recurrence = $('#recurrence').val();
			var periodicite = $('.periodicite').val();
			var outils = $('#outils').val();
			var pilotes = $('#pilotes').val();
		
			var url = $(this).attr('action');
		
            if (url != '') {
				
					$.ajax({
						type: 'post',
						url: url,
						data: 'tachesStrat='+tachesStrat+'&recurrence='+recurrence+'&periodicite='+periodicite+'&outils='+outils+'&pilotes='+pilotes,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgCalendrier').removeClass('hidden');
								$('.connectAgCalendrier').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgCalendrier').removeClass('hidden');
								$('.loaderRegisterAgCalendrier').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".modifierCalendrier" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-updateCalendrier').modal();
					document.getElementById("chargerEvenement").style.display = "none";
					document.getElementById("loaderEvenement").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsEvenement').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerEvenement").style.display = "block";
					document.getElementById("loaderEvenement").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	
	// Pour la gestion des produits focus
	
	    $( ".ajouterPrdtsFocus" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-SearchArticlePrdtsFocus').modal();
		});
		
		$( "#form-searchArticlePrdtsFocus" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articlePrdtsFocus = $('#articlePrdtsFocus').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articlePrdtsFocus != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articlePrdtsFocus='+articlePrdtsFocus,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegisterPrdtsFocus').removeClass('hidden');
							$('.loaderRegisterPrdtsFocus').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterPrdtsFocus').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterPrdtsFocus">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtPrdtsFocus" name="codeArtPrdtsFocus" value="'+article[2]+'" placeholder="Entrer le code de l\'article" readonly />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtPrdtsFocus" id="familleArtPrdtsFocus" value="'+article[0]+'" name="familleArtPrdtsFocus" placeholder="Entrer la famille de l\'article" readonly />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtPrdtsFocus" id="designationArtPrdtsFocus" value="'+article[1]+'"  name="designationArtPrdtsFocus" placeholder="Entrer la designation de l\'article" readonly />'+
												
												'<label for="form-field-8">Description</label>'+
							
												'<textarea class="form-control" id="observationPrdtsFocus" name="observationPrdtsFocus"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegisterPrdtsFocus row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegisterPrdtsFocus">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerPrdtsFocus').empty();
							  $('#chargerPrdtsFocus').append(content);
							  
							  $( "#form-ajouterPrdtsFocus" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-ajouterPrdtsFocus').modal('hide');
								
									var codeArtPrdtsFocus = $('#codeArtPrdtsFocus').val();
									var familleArtPrdtsFocus = $('#familleArtPrdtsFocus').val();
									var designationArtPrdtsFocus = $('#designationArtPrdtsFocus').val();
									var observationPrdtsFocus = $('#observationPrdtsFocus').val();
									
									var url = 'index.php?p=ajax.PrdtsFocus.ajouterPrdtsFocus';
									
										if (url != '' && codeArtPrdtsFocus != '' && familleArtPrdtsFocus != '' && designationArtPrdtsFocus != '' && observationPrdtsFocus != '') {
											
											$('#validationPrdtsFocus').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtPrdtsFocus +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtPrdtsFocus +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtPrdtsFocus +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Observations </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationPrdtsFocus +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOuiPrdtsFocus" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNonPrdtsFocus" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentValPrdtsFocus').empty();
											$('#contentValPrdtsFocus').append(content);
											
											var btnOui = $('#btnOuiPrdtsFocus').val(); 
											var btnNon = $('#btnNonPrdtsFocus').val(); 
											
											$( "#btnOuiPrdtsFocus" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationPrdtsFocus').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtPrdtsFocus='+codeArtPrdtsFocus+'&designationArtPrdtsFocus='+designationArtPrdtsFocus+'&familleArtPrdtsFocus='+familleArtPrdtsFocus+'&observationPrdtsFocus='+observationPrdtsFocus,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegisterPrdtsFocus').removeClass('hidden');
															$('.connectRegisterPrdtsFocus').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegisterPrdtsFocus').removeClass('hidden');
															$('.loaderRegisterPrdtsFocus').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationRupture').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterPrdtsFocus').removeClass('hidden');
							$('.loaderRegisterPrdtsFocus').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	   
	// Details sur prdtsFocus   
	   $( ".detailsPrdtsFocus" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPrdtsFocus').modal();
					document.getElementById("chargerPrdtsFocus").style.display = "none";
					document.getElementById("loaderPrdtsFocus").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsPrdtsFocus').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsPrdtsFocus').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerPrdtsFocus").style.display = "block";
					document.getElementById("loaderPrdtsFocus").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	$( ".MiseJourPrdtsFocus" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
			
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourPrdtsFocus').modal();
					document.getElementById("chargerObsPrdtFocus").style.display = "none";
					document.getElementById("loaderObsPrdtFocus").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObsPrdtFocus').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsPrdtFocus").style.display = "block";
					document.getElementById("loaderObsPrdtFocus").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	// Pour la gestion des types rotation
	
	    $( ".AddTypeRotation" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddTypeRotation').modal();
		});
		
		$( "#form-AddTypeRotation" ).on('submit', function(e) {
        e.preventDefault();
		
		var designation = $('#designationType').val();
		var url = $(this).attr('action');
		
            if (designation !=' ') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'designation='+designation,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterAgTypeRotation').removeClass('hidden');
								$('.connectAgTypeRotation').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectAgTypeRotation').removeClass('hidden');
								$('.loaderRegisterAgTypeRotation').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
	
	$( ".modifierTypeRotation" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
			
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateTypeRotation').modal();
					document.getElementById("chargerAgTypeRotation").style.display = "none";
					document.getElementById("loaderAgTypeRotation").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsAgTypeRotation').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAgTypeRotation").style.display = "block";
					document.getElementById("loaderAgTypeRotation").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
		// pour la satisfaction d'enquete
	
	$( ".enqueteSatifaction" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id');
			
			$('.idPrdtRotationLente').val(id);

			$('#modal-AddSatisfactionRotation').modal();
		});
		
	// enregistrer l'enquete
	$( "#form-AddSatisfactionRotation" ).on('submit', function(e) {
        e.preventDefault();
		
		var id = $('#idPrdtRotationLente').val();
		var typeEnquete = $('#typeEnquete').val();
		var observationEnquete = $('#observationEnquete').val();
		var url = $(this).attr('action');
		
            if (typeEnquete !=' ' && observationEnquete !=' ' && id !=' ' &&  url !=' ') {
					
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id+'&typeEnquete='+typeEnquete+'&observationEnquete='+observationEnquete,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderEnqueteSatisfaction').removeClass('hidden');
								$('.connectEnqueteSatisfaction').addClass('hidden');
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectEnqueteSatisfaction').removeClass('hidden');
								$('.loaderEnqueteSatisfaction').addClass('hidden');
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
	// les details pour les articles en demande accord facturation 

	$( ".detailsDemandeAcc" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsPrdtsAccordFact').modal();
					document.getElementById("chargerPrdtsAccordFact").style.display = "none";
					document.getElementById("loaderPrdtsAccordFact").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsPrdtsAccordFact').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerPrdtsAccordFact").style.display = "block";
					document.getElementById("loaderPrdtsAccordFact").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	// Reponse aux demandes d'accord facturation
	
	$( ".reponseDemandeAcc" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-ReponsePrdtsAccordFact').modal();
					document.getElementById("chargerReponsePrdtsAccordFact").style.display = "none";
					document.getElementById("loaderReponsePrdtsAccordFact").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerReponseDetailsPrdtsAccordFact').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerReponsePrdtsAccordFact").style.display = "block";
					document.getElementById("loaderReponsePrdtsAccordFact").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
	// Pour le blocs des autres incidents
	
		$( ".ajouterIncidentMoyens" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-ajouterIncidentMoyens').modal();
		});
		
		   $( "#form-ajouterIncidentMoyens" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
		var pbIncMoyens = $('#pbIncMoyens').val();
		var actionIncMoyens = $('#actionIncMoyens').val();
		var delaiIncMoyens = $('#delaiIncMoyens').val();
		var observationIncMoyens = $('#observationIncMoyens').val();
		var typeIncMoyens = $('#typeIncMoyens').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && pbIncMoyens != '' && actionIncMoyens != '' && delaiIncMoyens != '' && observationIncMoyens != '' && typeIncMoyens != '') {
				
				
				$('#validationIncidentMoyens').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ pbIncMoyens +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Actions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ actionIncMoyens +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Service </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationIncMoyens +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Type incident </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ delaiIncMoyens +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Num DS </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ typeIncMoyens +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValIncidentMoyens').empty();
				$('#contentValIncidentMoyens').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationIncidentMoyens').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'pbIncMoyens='+pbIncMoyens+'&actionIncMoyens='+actionIncMoyens+'&observationIncMoyens='+observationIncMoyens+'&delaiIncMoyens='+delaiIncMoyens+'&typeIncMoyens='+typeIncMoyens,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterIncidentMoyens').removeClass('hidden');
								$('.connectRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterIncidentMoyens').removeClass('hidden');
								$('.loaderRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
		// pour les details de la ligne pour les incidents de consommables
		
	$( ".detailsIncidentMoyens" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsIncidentMoyens').modal();
					document.getElementById("chargerIncMoyens").style.display = "none";
					document.getElementById("loaderIncMoyens").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsIncMoyens').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerIncMoyens").style.display = "block";
					document.getElementById("loaderIncMoyens").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
// Pour les mise a jour cote moyens generaux
	
	$( ".miseJourIncidentMoyen" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourIncidentMoyen').modal();
							document.getElementById("chargerObsIncMoyens").style.display = "none";
							document.getElementById("loaderObsIncMoyens").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObsIncMoyens').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourProspection').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObsIncMoyens").style.display = "block";
							document.getElementById("loaderObsIncMoyens").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		
		$( ".statutIncidentMoyens" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id');
			
			$('#modalStatutIncidentMoyens').modal();

			$('.idIncidentMoyens').val(id);

		});
		
		$( "#btnEnCoursIncMoyens" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idIncidentMoyens").val();
			var url = "index.php?p=ajax.IncidentMoyens.statutIncidentMoyens";
			var statut = 'En cours';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnTermineIncMoyens" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idIncidentMoyens").val();
			var url = "index.php?p=ajax.IncidentMoyens.statutIncidentMoyens";
			var statut = 'Termine';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
		$( "#btnAnnuleIncMoyens" ).on('click', function(e) {
			e.preventDefault();

			var id = $(".idIncidentMoyens").val();
			var url = "index.php?p=ajax.IncidentMoyens.statutIncidentMoyens";
			var statut = 'Annule';
			
			if (id !=" "){
            $.ajax({
                type: "post",
                url: url,
                data: "id="+id+"&statut="+statut,
                datatype: "json",
                success: function (json) {
                    if (json.statuts == 0){
                        alert(json.mes);
                        window.location.reload();
                    }else{
                        alert(json.mes);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown){
                    alert("erreur : "+errorThrown);
                }
            });
        }else{
            alert("Veuillez remplir tous les champs");
        }

		});
		
	// pour les enquetes clients
	
	$( ".ajouterEnqueteClient" ).on('click', function(e) {
			e.preventDefault();

		$('#modal-addEnquetesClients').modal();
	});
	
	$( "#form-addEnquetesClients" ).on('submit', function(e) {
        e.preventDefault();
		
		var designationEnquete = $('#designationEnquete').val();
		var dateDebutEnquete = $('#dateDebutEnquete').val();
		var dateFinEnquete = $('#dateFinEnquete').val();
		var obsEnqueteClient = $('#obsEnqueteClient').val();
		
		var url = $(this).attr('action');
		
            if(designationEnquete !='' &&  dateDebutEnquete !='' &&  dateFinEnquete !='' &&  obsEnqueteClient !='' &&  url !='') {
				
					$.ajax({
					type: 'post',
					url: url,
					data: 'designationEnquete='+designationEnquete+'&dateDebutEnquete='+dateDebutEnquete+'&dateFinEnquete='+dateFinEnquete+'&obsEnqueteClient='+obsEnqueteClient,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterPros').removeClass('hidden');
							$('.connectRegisterPros').addClass('hidden');
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterPros').removeClass('hidden');
							$('.loaderRegisterPros').addClass('hidden');
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});		
					
            }else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
		});
		
		$( ".detailsEnqueteClient" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailEnqueteClient').modal();
					document.getElementById("chargerEnqueteClient").style.display = "none";
					document.getElementById("loaderEnqueteClient").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsEnqueteClient').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerEnqueteClient").style.display = "block";
					document.getElementById("loaderEnqueteClient").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	// resultat enquete
	
	$( ".addResultatEnquete" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				resultat = $(this).data('resultat');
				
			$("#idEnqClt").val(id);
			
			if(resultat !=''){
				
				var result = resultat.split('_');	
				
				$("#idResultatEnq").val(result[0]);
				$("#nbreClientInterroge").val(result[2]);
				$("#nbreClientSatisfait").val(result[3]);
				$("#descriptionResultatEnq").val(result[1]);
			
			}else{
				
				$("#nbreClientInterroge").val('');
				$("#nbreClientSatisfait").val('');
				$("#descriptionResultatEnq").val('');
				
			}

		$('#modal-addResultatEnquete').modal();
	});	
	
	  $( "#form-addResultatEnquete" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
		var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
		var url = $(this).attr('action');
		
            if (url != '' && idEnqClt != '' && nbreClientInterroge != '' && nbreClientSatisfait != '' && pieceJointe != '' && descriptionResultatEnq != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterResultatEnq').removeClass('hidden');
							$('.connectRegisterResultatEnq').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterResultatEnq').removeClass('hidden');
							$('.loaderRegisterResultatEnq').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	// Pour le blocs des incidents de la carte
	
		$( ".ajouterIncidentCarte" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterIncidentCarte').modal();
		});
		
		   $( "#form-ajouterIncidentCarte" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
		// alert('Test de fonction');
		
		var pbIncidentCarte = $('#pbIncidentCarte').val();
		var actionIncidentsCarte = $('#actionIncidentsCarte').val();
		var typePbIncidentCarte = $('#typePbIncidentCarte').val();
		var delaiIncidentCarte = $('#delaiIncidentCarte').val();
		var observationIncidentCarte = $('#observationIncidentCarte').val();
		
		// alert('Test fonction 01');
		var url = $(this).attr('action');
		
            if (url != '' && observationIncidentCarte != '' && delaiIncidentCarte != '' && typePbIncidentCarte != '' && actionIncidentsCarte != '' && pbIncidentCarte != '') {
				
				
				$('#validationIncidentCarte').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ pbIncidentCarte +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Actions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ actionIncidentsCarte +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Type Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ typePbIncidentCarte +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Delai </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ delaiIncidentCarte +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observations </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationIncidentCarte +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValIncCarte').empty();
				$('#contentValIncCarte').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationIncidentCarte').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'pbIncidentCarte='+pbIncidentCarte+'&actionIncidentsCarte='+actionIncidentsCarte+'&delaiIncidentCarte='+delaiIncidentCarte+'&observationIncidentCarte='+observationIncidentCarte+'&typePbIncidentCarte='+typePbIncidentCarte,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterIncidentMoyens').removeClass('hidden');
								$('.connectRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterIncidentMoyens').removeClass('hidden');
								$('.loaderRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
	$( ".detailsIncidentCarte" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsIncidentCarte').modal();
					document.getElementById("chargerIncidentCarte").style.display = "none";
					document.getElementById("loaderIncidentCarte").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsIncidentCarte').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerIncidentCarte").style.display = "block";
					document.getElementById("loaderIncidentCarte").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourIncidentCarte" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-miseJourIncidentCarte').modal();
					document.getElementById("chargerObsIncCarte").style.display = "none";
					document.getElementById("loaderObsIncCarte").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObsIncCarte').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsIncCarte").style.display = "block";
					document.getElementById("loaderObsIncCarte").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	// Pour les problemes sur les cartes sorepco repertorie
	
		$( ".ajouterProblemeRecense" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterProblemeRecense').modal();
		});
		
		   $( "#form-ajouterProblemeRecense" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
		// alert('Test de fonction');
		
		var problemeRepertorie = $('#problemeRepertorie').val();
		var solutionPb = $('#solutionPb').val();
		var typePbRepertorie = $('#typePbRepertorie').val();
		
		// alert('Test fonction 01');
		
		var url = $(this).attr('action');
		
            if (url != '' && problemeRepertorie != '' && solutionPb != '' && typePbRepertorie != '') {
				
				
				$('#validationProblemeRepertorie').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Probleme Repertorié </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ problemeRepertorie +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Solution Adapte </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ solutionPb +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Type Probleme </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ typePbRepertorie +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValProbleme').empty();
				$('#contentValProbleme').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationProblemeRepertorie').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'problemeRepertorie='+problemeRepertorie+'&solutionPb='+solutionPb+'&typePbRepertorie='+typePbRepertorie,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterIncidentMoyens').removeClass('hidden');
								$('.connectRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterIncidentMoyens').removeClass('hidden');
								$('.loaderRegisterIncidentMoyens').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	$( ".miseJourProblemeRecense" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-miseJourProblemeRecense').modal();
					document.getElementById("chargerObsProblemeRecense").style.display = "none";
					document.getElementById("loaderObsProblemeRecense").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsObsProblemeRecense').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerObsProblemeRecense").style.display = "block";
					document.getElementById("loaderObsProblemeRecense").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	$( ".detailsProblemeRecense" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-detailsProblemeRepertorie').modal();
					document.getElementById("chargerProblemeRepertorie").style.display = "none";
					document.getElementById("loaderProblemeRepertorie").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsProblemeRepertorie').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerProblemeRepertorie").style.display = "block";
					document.getElementById("loaderProblemeRepertorie").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		
		// Pour aficher la modal pour la mise a jour des articles en arrivage
	
	$( ".ajouterSecuriteConso" ).on('click', function(e) {
		// alert('Test');
			e.preventDefault();

			$('#modal-AjouterSecuriteConso').modal();
		});
	
	// Mise a jour les articles en arrivage
	 $( "#form-miseJourSecuriteConso" ).on('submit', function(e) {
        e.preventDefault();
		
		//  alert('Test 01');
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
		
		// alert('Test 02');
		
            if (url != '' && fichierSecurite != '') {
				
				// alert('Test 03');
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterMiseJourSecuriteConso').removeClass('hidden');
							$('.connectRegisterMiseJourSecuriteConso').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegisterMiseJourSecuriteConso').removeClass('hidden');
							$('.loaderRegisterMiseJourSecuriteConso').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	// Pour le blocs des suggestions
	
		$( ".ajouterSuggestions" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-ajouterSuggestions').modal();
		});
		
		   $( "#form-ajouterSuggestion" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		alert('Test plus 01');
		var descriptionSug = $('#descriptionSug').val();
		var JustificatifSug = $('#JustificatifSug').val();
		// var typeSuggestion = $('#typeSuggestion').val();
		var propositionSug = $('#propositionSug').val();
		
		alert('Test plus 02');
		
		var url = $(this).attr('action');
		
            if (url != '' && descriptionSug != '' && JustificatifSug != '' && propositionSug != '') {
				
				alert('Test plus 03');
				
				$('#validationSuggestions').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Description de la suggestions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ descriptionSug +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Justificatifs </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ JustificatifSug +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Propositions </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ propositionSug +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValSuggestions').empty();
				$('#contentValSuggestions').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationSuggestions').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'descriptionSug='+descriptionSug+'&JustificatifSug='+JustificatifSug+'&propositionSug='+propositionSug,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterSuggestion').removeClass('hidden');
								$('.connectRegisterSuggestion').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterSuggestion').removeClass('hidden');
								$('.loaderRegisterSuggestion').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationSuggestions').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });
	
		// pour les details de la ligne pour les incidents de consommables
		
	$( ".DetailsSuggestions" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsSuggestions').modal();
					document.getElementById("chargerSuggestions").style.display = "none";
					document.getElementById("loaderSuggestions").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsSuggestions').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerSuggestions").style.display = "block";
					document.getElementById("loaderSuggestions").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourVeille" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
				if (id !=""){
					$.ajax({
						type: 'post',
						url: url,
						data: 'id='+id,
						datatype: 'json',
						beforeSend: function () {
							$('#modal-MiseJourVeille').modal();
							document.getElementById("chargerObs").style.display = "none";
							document.getElementById("loaderObs").style.display = "block";
						},
						success: function (json) {
							if(json.statuts == 0){
								$('.chargerDetailsObs').html(json.content);
							}else{
								alertify.notify(json.mes,'error',5);
								$('#modal-MiseJourVeille').hide();
							}
						},
						complete: function () {
							document.getElementById("chargerObs").style.display = "block";
							document.getElementById("loaderObs").style.display = "none";
						},
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
					
					}else{
						alert("Veuillez remplir tous les champs");
					}

		});
		
		$( ".miseJourSuggestion" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateSuggestion').modal();
					document.getElementById("chargerSuggest").style.display = "none";
					document.getElementById("loaderSuggest").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsSuggest').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerSuggest").style.display = "block";
					document.getElementById("loaderSuggest").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	// pour les compte rendu

	$( ".ajouterCompteRendu" ).on('click', function(e) {
		e.preventDefault();

		$('#modal-SearchArticleCompte').modal();
	});
	
		$( "#form-searchArticleCompte" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour le bloc new produit
		
        var articleCptRendu = $('#articleCptRendu').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && articleCptRendu != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'articleCptRendu='+articleCptRendu,
					datatype: 'json',
					
					beforeSend: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					success: function (json) {
						
						if (json.statuts == 0){
							
							var article = json.article.split('_');
							
							$('#modal-AjouterCompteRendu').modal('show');
							
							
							var content = '<form action="#" id="form-ajouterCompteRendu">'+
							
											'<div class="row">'+
												
												'<label for="form-field-8">Code Article</label>'+
							
												'<input type="Text" class="form-control" id="codeArtCompteRendu" name="codeArtCompteRendu" value="'+article[2]+'" placeholder="Entrer le code de l\'article" disabled />'+
												
												'<label for="form-field-8">Famille</label>'+
							
												'<input type="Text" class="form-control familleArtCompteRendu" id="familleArtCompteRendu" value="'+article[0]+'" name="familleArtRup1" placeholder="Entrer la famille de l\'article" disabled />'+
												
												'<label for="form-field-8">Designation</label>'+
							
												'<input type="Text" class="form-control designationArtCompteRendu" id="designationArtCompteRendu" value="'+article[1]+'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" disabled />'+
												
												'<label for="form-field-8">Bon de commande </label>'+
							
												'<input type="Text" class="form-control BonCdeCptRendu" id="BonCdeCptRendu" value=""  name="BonCdeCptRendu" placeholder="Entrer le bon de commande" />'+
												
												'<label for="form-field-8">Observations</label>'+
							
												'<textarea class="form-control" id="observationCptRendu" name="observationCptRendu"  placeholder="Faire des observations" required ></textarea>'+
											
											'</div>'+
											
											'<div class="connectRegister row mar-top" style=" padding-top: 10px ">'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4">'+

												'</div>'+
												'<div class="col-md-4 right" >'+
													'<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>'+
												'</div>'+
											'</div>'+
											'<div class="hidden loaderRegister">'+
												'<center>'+
													'<h2 class="header smaller lighter grey">'+
														'<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>'+
													'</h2>'+
												'</center>'+
											'</div>'+
												
										  '</form>';
										  
							  $('#chargerCompteRendu').empty();
							  $('#chargerCompteRendu').append(content);
							  
							  $( "#form-ajouterCompteRendu" ).on('submit', function(e) {
								e.preventDefault();
								
								// les informations pour le bloc rupture
								
								    $('#modal-AjouterCompteRendu').modal('hide');
								
									var codeArtCompteRendu = $('#codeArtCompteRendu').val();
									var designationArtCompteRendu = $('#designationArtCompteRendu').val();
									var familleArtCompteRendu = $('#familleArtCompteRendu').val();
									var BonCdeCptRendu = $('#BonCdeCptRendu').val();
									var observationCptRendu = $('#observationCptRendu').val();
									
									var url = 'index.php?p=ajax.compteRendu.ajouterCompteRendu';
									
										if (url != '' && codeArtCompteRendu != '' && designationArtCompteRendu != '' && familleArtCompteRendu != '' 
										&& BonCdeCptRendu != '' && observationCptRendu != '') {
											
											$('#validationCompteRendu').modal('show');
											
											var content = ' <div class="profile-user-info profile-user-info-striped">'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Code Article </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ codeArtCompteRendu +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Designation </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ designationArtCompteRendu +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Famille </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ familleArtCompteRendu +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Bon de commande </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ BonCdeCptRendu +' </span>'+
														'</div>'+
													'</div>'+
													'<div class="profile-info-row">'+
														'<div class="profile-info-name"> Observations </div>'+

														'<div class="profile-info-value">'+
															'<span class="editable" id="username"> '+ observationCptRendu +' </span>'+
														'</div>'+
													'</div>'+
												'</div>'+
												'<div class="row" style="padding-top:25px; padding-left:150px;">'+
													'<div class="col-md-4">'+
														'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
													'</div>'+
													'<div class="col-md-4 text-center">'+
														'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
													'</div>'+
												'</div>';
											
											$('#contentValCptRendu').empty();
											$('#contentValCptRendu').append(content);
											
											var btnOui = $('#btnOui').val(); 
											var btnNon = $('#btnNon').val(); 
											
											$( "#btnOui" ).on('click', function(e) {
												e.preventDefault();
												
												$('#validationCompteRendu').modal('hide');
												
													$.ajax({
													type: 'post',
													url:  url,
													data: 'codeArtCptRendu='+codeArtCompteRendu+'&designationCptRendu='+designationArtCompteRendu
													+'&familleCptRendu='+familleArtCompteRendu+'&bonCdeCptRendu='+BonCdeCptRendu
													+'&observationsCptRendu='+observationCptRendu,
													datatype: 'json',
													
													beforeSend: function () {
															$('.loaderRegister').removeClass('hidden');
															$('.connectRegister').addClass('hidden');
															
														},
														
													success: function (json) {
														if (json.statuts == 0){
															alert(json.mes);
															window.location.reload();
														}else if(json.statuts == 2){
															alert(json.mes);
															window.location.reload();
														}else{
															alert(json.mes);
														}
													},					
													complete: function () {
															$('.connectRegister').removeClass('hidden');
															$('.loaderRegister').addClass('hidden');
															
														},
														
													error: function(jqXHR, textStatus, errorThrown){
														alert('erreur : '+errorThrown);
													}
												});
											
											});
											
											$( "#btnNon" ).on('click', function(e) {
												
												$('#validationCompteRendu').modal('hide');
												
											});
										
										}else{
											alert('Veuillez rensiegner tous les champs obligatoires');
										}
									
								
								});
		
							
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectRegister').removeClass('hidden');
							$('.loaderRegister').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
       });
	
		// pour la rupture
	$( ".detailsCompteRendu" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsCompteRendu').modal();
					document.getElementById("chargerCompteRendu").style.display = "none";
					document.getElementById("loaderCompteRendu").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsCompteRendu').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsCompteRendu').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerCompteRendu").style.display = "block";
					document.getElementById("loaderCompteRendu").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
	$( ".miseJourCompteRenduAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateCompteRendu').modal();
					document.getElementById("chargerModifCptRendu").style.display = "none";
					document.getElementById("loaderModifCptRendu").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsModifCptRendu').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-UpdateCompteRendu').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerModifCptRendu").style.display = "block";
					document.getElementById("loaderModifCptRendu").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	// produits new
		
		$( ".ajouterVeilleFamille" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterVeilleFamille').modal();
		});
		
		 $( "#form-ajouterVeilleFamille" ).on('submit', function(e) {
        e.preventDefault();
		
		// les informations pour des promotion et chantiers
		
		// alert('Test de fonction');
		
		var viellefamillePrdt = $('#viellefamillePrdt').val();
		var observationsVeilleFamille = $('#observationsVeilleFamille').val();
		
		// alert('Test fonction 01');
		
		var url = $(this).attr('action');
		
            if (url != '' && viellefamillePrdt != '' && observationsVeilleFamille != '') {
				
				
				$('#validationVeilleFamille').modal('show');
				
				var content = ' <div class="profile-user-info profile-user-info-striped">'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Famille </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ viellefamillePrdt +' </span>'+
							'</div>'+
						'</div>'+
						'<div class="profile-info-row">'+
							'<div class="profile-info-name"> Observations </div>'+

							'<div class="profile-info-value">'+
								'<span class="editable" id="username"> '+ observationsVeilleFamille +' </span>'+
							'</div>'+
						'</div>'+
					'</div>'+
					'<div class="row" style="padding-top:25px; padding-left:150px;">'+
						'<div class="col-md-4">'+
							'<button type="button"  id="btnOui" value="OUI" class="btn btn-primary btn-block btn-labeled fa fa-trash">OUI</button>'+
						'</div>'+
						'<div class="col-md-4 text-center">'+
							'<button type="button"  id="btnNon" value="NON" class="btn btn-danger btn-block btn-labeled fa fa-trash">NON</button>'+
						'</div>'+
					'</div>';
				
				$('#contentValVeilleFamille').empty();
				$('#contentValVeilleFamille').append(content);
				
				var btnOui = $('#btnOui').val(); 
				var btnNon = $('#btnNon').val(); 
				
				$( "#btnOui" ).on('click', function(e) {
					e.preventDefault();
					
					$('#validationVeilleFamille').modal('hide');
					
						$.ajax({
						type: 'post',
						url:  url,
						data: 'viellefamillePrdt='+viellefamillePrdt+'&observationsVeilleFamille='+observationsVeilleFamille,
						datatype: 'json',
						
						beforeSend: function () {
								$('.loaderRegisterVeilleFamille').removeClass('hidden');
								$('.connectRegisterVeilleFamille').addClass('hidden');
								
							},
							
						success: function (json) {
							if (json.statuts == 0){
								alert(json.mes);
								window.location.reload();
							}else if(json.statuts == 2){
								alert(json.mes);
								window.location.reload();
							}else{
								alert(json.mes);
							}
						},
						
						complete: function () {
								$('.connectRegisterVeilleFamille').removeClass('hidden');
								$('.loaderRegisterVeilleFamille').addClass('hidden');
								
							},
							
						error: function(jqXHR, textStatus, errorThrown){
							alert('erreur : '+errorThrown);
						}
					});
				
				});
				
				$( "#btnNon" ).on('click', function(e) {
					
					$('#validationAutres').modal('hide');
					
				});
				
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	$( ".detailsVeilleFamille" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-DetailsVeilleFamille').modal();
					document.getElementById("chargerVeilleFamille").style.display = "none";
					document.getElementById("loaderVeilleFamille").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsVeilleFamille').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-DetailsVeilleFamille').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerVeilleFamille").style.display = "block";
					document.getElementById("loaderVeilleFamille").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
		$( ".miseJourVeilleFamilleAgence" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-MiseJourVeilleFamilleAG').modal();
					document.getElementById("chargerModifVeilleFamille").style.display = "none";
					document.getElementById("loaderModifVeilleFamille").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsModifVeilleFamille').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-MiseJourVeilleFamilleAG').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerModifVeilleFamille").style.display = "block";
					document.getElementById("loaderModifVeilleFamille").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
		
	//  javasript pour le gestion des rapport des activités (Nouveau)
	
		$( ".AddRapportActiviteNvo" ).on('click', function(e) {
			e.preventDefault();

			$('#modalAddRapportActiviteNvo').modal();
		});
		
		// enrgistrer les activites journaliers des ag
		
		$( "#form-AddActiviteAgNvo" ).on('submit', function(e) {
        e.preventDefault();
		
        var url = $(this).attr('action');
        var $form = $(this);
        var formdata = (window.FormData) ? new FormData($form[0]) : null;
        var data = (formdata !== null) ? formdata : $form.serialize();
	
		
            if (url != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: data,
					contentType: false,
					processData: false,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterAgActiviteAgNvo').removeClass('hidden');
							$('.connectAgActiviteAgNvo').addClass('hidden');
							
						},
						
					success: function (json) {
						if (json.statuts == 0){
							alert(json.mes);
							window.location.reload();
						}else if(json.statuts == 2){
							alert(json.mes);
							window.location.reload();
						}else{
							alert(json.mes);
						}
					},
					
					complete: function () {
							$('.connectAgActiviteAgNvo').removeClass('hidden');
							$('.loaderRegisterAgActiviteAgNvo').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
		});
	
	// Modification du rapport
	
	$( ".updateRapportFamille" ).on('click', function(e) {
			e.preventDefault();
			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-UpdateRapportFamille').modal();
					document.getElementById("chargerRapportAg").style.display = "none";
					document.getElementById("loaderRapportAg").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetailsRapportAg').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-details').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerRapportAg").style.display = "block";
					document.getElementById("loaderRapportAg").style.display = "none";
				},
				error: function(jqXHR, textStatus, errorThrown){
					alert('erreur : '+errorThrown);
				}
			});
		});
	
});
