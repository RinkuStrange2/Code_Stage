
        
        <!--================Home Banner Area =================-->
        <section class="banner_area">
            <div class="banner_inner d-flex align-items-center">
            	<div class="overlay bg-parallax" data-stellar-ratio="0.9" data-stellar-vertical-offset="0" data-background="" style="background: url(./vue/img/banner/banner_dons.jpg)"></div>
				<div class="container">
					<div class="banner_content text-center">
						<h2>Je suis une entreprise et je fais un don </h2>
					</div>
				</div>
            </div>
        </section>
        <!--================End Home Banner Area =================-->
        
        
        
        
        
        
        <!--================Contact Area =================-->
        
		
		<section class="contact_area p_120">
            <div class="container">
				<!--
				<h2></h2>
				<div class="main_title">
        			<h1>Vous êtes un professionnel</h1>
        			<p>
					Soutenez la ou les causes de votre choix et faites bougez les choses
					</p>
				</div>
				-->
                <div class="row">
                    <div class="col-lg-8">
                        
								<h3>Votre don peut être fléché.</h3>
								<p>Si vous le souhaitez, vous pouvez décider d’affecter votre don expressément pour un pôle de recherche, une filière de formation ou le projet de votre choix. 
								Flécher votre don vous permet non seulement d’aligner votre soutien financier avec les objectifs stratégiques de votre entreprise, 
								mais également de soutenir des causes que vous défendez sur le plan personnel ou professionnel.
								</p>
						
                    </div>
                    <div class="col-lg-4">
                        <img src="./vue/img/Mecenat.jpg" alt="" class="img-fluid">
						<br><br>
                    </div>
                </div>
				<hr>
				<h3>Formulaire de don<br><br></h3>
				
				<div class="row">
                    <div class="col-lg-4">
						<form class="row contact_form"  id="form_don_entreprise_montant">                        
							
								<div class="col-md-12">
									<h4>1/ Ce que je veux donner</h4>
									<hr>
									<div class="form-group">
										<center>
										<a class="genric-btn primary medium circle arrow" onclick="Saisie_montant(1000)" id="bt_don_1" >1000 €</a>&nbsp 
										<a class="genric-btn primary medium circle arrow" onclick="Saisie_montant(3000)" id="bt_don_2" >3000 €</a>&nbsp 
										<a class="genric-btn primary medium circle arrow" onclick="Saisie_montant(6000)" id="bt_don_3" >6000 €</a>
										</center>
									</div>				
								</div>
								<div class="col-md-12">
									<div class="form-group">
										<input class="form-control" id="montant_don" name="montant_don" rows="1" placeholder="Saisie du montant" oninput="Afficher_calculs();">
									</div>
									<div class="form-group">
										Votre réduction d'impôt sur les société: <span id="reduction_IS">0</span> €
										<!--<input class="form-control" id="reduction_IS" name="reduction_IS" rows="1" placeholder="Reduction IS" >-->
									</div>
									<div class="form-group">
										Coût de votre don après déduction: <span id="cout_don">0</span> €
										<!--<input class="form-control" id="cout_don" name="cout_don" rows="1" placeholder="Cout final" >-->
									</div>
									<div class="form-group">
										<br>NB: Votre justificatif de réduction sera envoyé après arrivée effective des fonds sur le compte de la fondation.
									</div>
								</div>
								
		<script>
		
						
			function Saisie_montant(LeMontant){
					
				document.getElementById("montant_don").value = LeMontant;
				Afficher_calculs();				
				
			}
			
			function Afficher_calculs(){
				
				var LeMontant = document.getElementById("montant_don").value; 
				var LaReduction = LeMontant * 0.6;
				var LeCoutFinal = LeMontant - LaReduction; 
				
				document.getElementById("reduction_IS").innerHTML = LaReduction;
				document.getElementById("cout_don").innerHTML = LeCoutFinal;
				
				
			}
				
			function submitform(source){    
				//alert(source);				
				
				if (source=="form_contact") {   
					
					var email = document.getElementById('email').value;
					var objet = document.getElementById('objet').value;
					var nom = document.getElementById('nom').value;
					var message = document.getElementById('message').value;
					//alert("en construction \n"+email+"\n"+objet+"\n"+nom+"\n"+message);  //ok test ok, on récupère bien les données
					//document.getElementById('input_email').value="Demande effectuée";
							
					//$.post("sendmail.php",{ co: contact, su: sujet, bo: body} ,function(data){alert("envoyé");}); 
					//call_post("sendmail.php","nom="+nom+"&objet="+objet+"&email="+email+"&message="+message,document.getElementById('form_contact'));
					document.getElementById('nom').style.display = "none";
					document.getElementById('objet').style.display = "none";
					document.getElementById('email').style.display = "none";
					document.getElementById('message').style.display = "none";
					document.getElementById('bouton_envoyer').style.display = "none";
					document.getElementById('form_contact').innerHTML = "Votre message a bien &eacute;t&eacute; envoy&eacute; &agrave; contact@fondation-le-mans-universite.<br><br>Nous revenons vers vous tr&egrave;s rapidement.";
					 
					call_post("sendmail.php","source="+source+"nom="+nom+"&objet="+objet+"&email="+email+"&message="+message,document.getElementById('bouton_envoyer'));
					
					//document.getElementById('span_clic'+id).style.display = "none";
					//document.getElementById('span_ok'+id).style.display = "block";
					//alert("fin");  
					
					
				}
				if (source=="form_don_entreprise") {
					
					//alert("test");
					
					var email = document.getElementById('email').value;
					var nom_entreprise = document.getElementById('nom_entreprise').value;
					var nom = document.getElementById('nom').value;
					var message = document.getElementById('message').value;
					var SIREN = document.getElementById('SIREN').value;
					var montant_don = document.getElementById('montant_don').value;
					
					var flechage_don = "";
					
					if (document.getElementById("primary-checkbox_tous_projets").checked==true) {flechage_don+="/Tous projets";}
					if (document.getElementById("primary-checkbox_recherche").checked==true) {flechage_don+="/Recherche";}
					if (document.getElementById("primary-checkbox_formation").checked==true) {flechage_don+="/Formation";}
					if (document.getElementById("primary-checkbox_campus").checked==true) {flechage_don+="/Campus";}
					if (document.getElementById("primary-checkbox_autre_ciblage").checked==true) {flechage_don+="/Ciblage precis:"+document.getElementById('Autre_ciblage').value;}
					if (document.getElementById("primary-checkbox_fonctionnement").checked==true) {flechage_don+="/Fonctionnement";}
					
					alert("source="+source+"&nom="+nom+"&nom_entreprise="+nom_entreprise+"&email="+email+"&message="+message+"&SIREN="+SIREN+"&montant_don="+montant_don+"&flechage_don="+flechage_don);
					
					call_post("sendmail.php","source="+source+"&nom="+nom+"&nom_entreprise="+nom_entreprise+"&email="+email+"&message="+message+"&SIREN="+SIREN+"&montant_don="+montant_don+"&flechage_don="+flechage_don,document.getElementById('bouton_envoyer'));		
					
						
				}
				
				
			}
			
			function Afficher_flechage(nb){
				
				if (nb==1) {
					if (document.getElementById("primary-checkbox_tous_projets").checked==true){
					document.getElementById("primary-checkbox_recherche").checked=false;
					document.getElementById("primary-checkbox_formation").checked=false;
					document.getElementById("primary-checkbox_campus").checked=false;
					document.getElementById("primary-checkbox_autre_ciblage").checked=false;
					document.getElementById("primary-checkbox_fonctionnement").checked=false;
					}
				}
				if (nb==2) {
					if (document.getElementById("primary-checkbox_recherche").checked==true){
					document.getElementById("primary-checkbox_tous_projets").checked=false;
					document.getElementById("primary-checkbox_autre_ciblage").checked=false;
					document.getElementById("primary-checkbox_fonctionnement").checked=false;
					}
				}
				if (nb==3) {
					if (document.getElementById("primary-checkbox_formation").checked==true){
					document.getElementById("primary-checkbox_tous_projets").checked=false;
					document.getElementById("primary-checkbox_autre_ciblage").checked=false;
					document.getElementById("primary-checkbox_fonctionnement").checked=false;
					}
				}
				if (nb==4) {
					if (document.getElementById("primary-checkbox_campus").checked==true){
					document.getElementById("primary-checkbox_tous_projets").checked=false;
					document.getElementById("primary-checkbox_autre_ciblage").checked=false;
					document.getElementById("primary-checkbox_fonctionnement").checked=false;
					}
				}
				if (nb==5) {
					if (document.getElementById("primary-checkbox_autre_ciblage").checked==true){
					document.getElementById("primary-checkbox_tous_projets").checked=false;
					document.getElementById("primary-checkbox_recherche").checked=false;
					document.getElementById("primary-checkbox_formation").checked=false;
					document.getElementById("primary-checkbox_campus").checked=false;
					document.getElementById("primary-checkbox_fonctionnement").checked=false;
					}
				}
				if (nb==6) {
					if (document.getElementById("primary-checkbox_fonctionnement").checked==true){
					document.getElementById("primary-checkbox_tous_projets").checked=false;
					document.getElementById("primary-checkbox_recherche").checked=false;
					document.getElementById("primary-checkbox_formation").checked=false;
					document.getElementById("primary-checkbox_campus").checked=false;
					document.getElementById("primary-checkbox_autre_ciblage").checked=false;
					}
				}
				
				
			}
		
		
		</script>
								
							
						</form>
                    </div>
					<div class="col-lg-4">
						<form class="row contact_form"  id="form_don_entreprise_projet">                        
							
								<div class="col-md-12">
									<h4>2/ Ce que je veux soutenir</h4>
									<hr>
									
									
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Tous les projets soutenus par la fondation</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_tous_projets" onchange="Afficher_flechage(1)" checked>
												<label for="primary-checkbox_tous_projets"></label>
											</div>
										</div>
									</div>
									<hr>									
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Les projets pour la recherche</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_recherche" onchange="Afficher_flechage(2)">
												<label for="primary-checkbox_recherche"></label>
											</div>
										</div>
									</div>		
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Les projets pour la formation</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_formation" onchange="Afficher_flechage(3)">
												<label for="primary-checkbox_formation"></label>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Les projets pour les campus</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_campus" onchange="Afficher_flechage(4)">
												<label for="primary-checkbox_campus"></label>
											</div>
										</div>
									</div>
									<hr>	
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Autre ciblage pour mon don</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_autre_ciblage" onchange="Afficher_flechage(5)">
												<label for="primary-checkbox_autre_ciblage"></label>
											</div>
										</div>
										<input type="text" class="form-control" id="Autre_ciblage" name="Autre_ciblage" placeholder="Nom du sujet soutenu">
									</div>
									<hr>									
									<div class="form-group">
										<div class="switch-wrap d-flex justify-content-between">
											<p>Le fonctionnement de la fondation</p>
											<div class="primary-checkbox">
												<input type="checkbox" id="primary-checkbox_fonctionnement" onchange="Afficher_flechage(6)">
												<label for="primary-checkbox_fonctionnement"></label>
											</div>
										</div>
									</div>									
								</div>
								<div class="col-md-12 text-right">
									<div class="form-group">
										
									</div>
								</div>
							
						</form>
                    </div>
                    <div class="col-lg-4">
                        
						<form class="row contact_form" id="form_don_entreprise_contact">
						
							<div class="col-md-12">
								<div class="form-group">
									<h4>3/ Information de contact</h4>
									<hr>
								</div>
								<div class="form-group">
									<input type="text" class="form-control" id="nom" name="nom" placeholder="Votre nom">
								</div>
								<div class="form-group">
									<input type="email" class="form-control" id="email" name="email" placeholder="Votre Email">
								</div>
								<div class="form-group">
									<input type="text" class="form-control" id="nom_entreprise" name="nom_entreprise" placeholder="Nom d'entreprise">
								</div>
								<div class="form-group">
									<input type="text" class="form-control" id="SIREN" name="SIREN" placeholder="SIREN">
								</div>
								<div class="form-group">
									<textarea class="form-control" id="message" name="message" rows="1" placeholder="Votre message" ></textarea>
								</div>
							</div>
							<div class="col-md-12 text-right">
								Envoyer ces informations pour recevoir les informations pour faire un virement ou envoyer un chèque<br><br>
								<button id="bouton_envoyer" class="btn submit_btn" onclick="submitform('form_don_entreprise')">Envoyer</button>
							</div>
                        
						</form>
                    </div>
                </div>
				<hr>
				<h3>Autres contacts<br><br> </h3>
				<div class="row">
                    <div class="col-lg-6">
                        <div class="contact_info">
							
							<div class="info_item">
								<i class="lnr lnr-envelope"></i>
								<h6><a href="mailto:contact@fondation-le-mans-universite.fr">contact@fondation-le-mans-universite.fr</a></h6>
								<p>Nous sommes à votre écoute pour construire une relation adaptée.
								</p>
							</div>							
							<div class="info_item">
								<i></i>
								<h6>Je veux faire directement un don par CB</h6>
								<p>Vous pouvez faire un paiement CB par notre partenaire Yapla qui gère notre espace de don en <a href="https://fondation-le-mans-universite.s2.yapla.com/fr/campaign-7370/detail/je-soutiens-la-fondation/7370/"  target="_blank">cliquant ici</a>.
								</p>
							</div>
						</div>
                    </div>
                    <div class="col-lg-6">
                        
                    </div>
                </div>
            </div>
        </section>
        <!--================Contact Area =================-->
        
        
        
        