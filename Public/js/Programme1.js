/**
 * Created by hp on 15/08/2017.
 */

jQuery(function($) {
	
	// POUR LES PROPOSITIONS DES VEILLES
	
	$( ".ajouterProposVeilles" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterProposVeilles').modal();
		});
	
    $( "#form-ajouterProposVeilles" ).on('submit', function(e) {
        e.preventDefault();
		
		var codeArtVeille = $('.codeArtVeille').val();
		var observationVeille = $('#observationVeille').val();
		var actionsProposVeille = $('#actionsProposVeille').val();
		
		var url = $(this).attr('action');
		
            if (url != '' && codeArtVeille != '' &&  actionsProposVeille != ''  &&  observationVeille != '' ) {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeArtVeille='+codeArtVeille+'&observationVeille='+observationVeille+'&actionsProposVeille='+actionsProposVeille,
					datatype: 'json',
					
					beforeSend: function () {
							$('.loaderRegisterProposVeilles').removeClass('hidden');
							$('.connectRegisterProposVeilles').addClass('hidden');
							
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
							$('.connectRegisterProposVeilles').removeClass('hidden');
							$('.loaderRegisterProposVeilles').addClass('hidden');
							
						},
						
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});
			
			}else{
                alert('Veuillez rensiegner tous les champs obligatoires');
            }
        
    });	
	
	// pour les reponses des veilles des agences
	
	$( ".allReponses" ).on('click', function(e) {
			e.preventDefault();
			
			var id = $(this).data('id'),
				url = $(this).data('url');
				
				
				$.ajax({
					type: 'post',
					url: url,
					data: 'id='+id,
					datatype: 'json',
					beforeSend: function () {
						$('#modalReponseVeille').modal();
						document.getElementById("chargerReponseVeille").style.display = "none";
						document.getElementById("loaderReponseVeille").style.display = "block";
					},
					success: function (json) {
						if(json.statuts == 0){
							$('.chargerDetailsReponseVeille').html(json.content);
						}else{
							alertify.notify(json.mes,'error',5);
							$('#modalReponseVeille').hide();
						}
					},
					complete: function () {
						document.getElementById("chargerReponseVeille").style.display = "block";
						document.getElementById("loaderReponseVeille").style.display = "none";
					},
					error: function(jqXHR, textStatus, errorThrown){
						alert('erreur : '+errorThrown);
					}
				});

		});
	
		// pour les campagnes
		
		$( ".ajouterCampagne" ).on('click', function(e) {
			e.preventDefault();

			$('#modal-AjouterCampagne').modal();
		});
		
		$( "#form-ajouterCampagne" ).on('submit', function(e) {
        e.preventDefault();
		
		var codeArtCamp = $('.codeArtCamp').val();
		var categorie = $('#categorie').val();
		var portee = $('#portee').val();
		var typeCam = $('#typeCamp').val();
		var dateDebut = $('#dateDebut').val();
		var dateFin = $('#dateFin').val();
		var principe = $('#principe').val();
		var objectif = $('#objectif').val();
		var butCampagne = $('#butCampagne').val();
		var noteImportance = $('#noteImportance').val();
		var sitesConcernes = $('.sitesConcernes').val();
		var gagetsCamp = $('.gagetsCamp').val();
		var url = $(this).attr('action');
		
            if (url != '' && codeArtCamp != '' &&  categorie != '' && portee != '' && dateDebut != '' && dateFin != '' && principe != '' && objectif != '' 
				&& butCampagne != '' && noteImportance != '' && sitesConcernes != '' && typeCam != '' && gagetsCamp != '') {
				
				$.ajax({
					type: 'post',
					url:  url,
					data: 'codeArtCamp='+codeArtCamp+'&categorie='+categorie+'&portee='+portee+'&dateDebut='+dateDebut+'&dateFin='+dateFin+'&principe='+principe+'&objectif='+objectif+'&butCampagne='+butCampagne+'&noteImportance='+noteImportance+'&typeCam='+typeCam+'&sitesConcernes='+sitesConcernes+'&gagetsCamp='+gagetsCamp,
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
		
		// les commentaires les reponses des agences
		$( ".allReponses" ).on('click', function(e) {
			e.preventDefault();

			var id = $(this).data('id'),
				url = $(this).data('url');
				
			$.ajax({
				type: 'post',
				url: url,
				data: 'id='+id,
				datatype: 'json',
				beforeSend: function () {
					$('#modal-allReponsesCampagne').modal();
					document.getElementById("chargerAllReponse").style.display = "none";
					document.getElementById("loaderAllReponse").style.display = "block";
				},
				success: function (json) {
					if(json.statuts == 0){
						$('.chargerDetails').html(json.content);
					}else{
						alertify.notify(json.mes,'error',5);
						$('#modal-allReponsesCampagne').hide();
					}
				},
				complete: function () {
					document.getElementById("chargerAllReponse").style.display = "block";
					document.getElementById("loaderAllReponse").style.display = "none";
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
		
	
});
