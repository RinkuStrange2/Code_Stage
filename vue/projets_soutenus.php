	
		
		
           
        <!--================Home Banner Area =================-->
        <section class="banner_area">
            <div class="banner_inner d-flex align-items-center">
            	<div class="overlay bg-parallax" data-stellar-ratio="0.9" data-stellar-vertical-offset="0" data-background="" style="background: url(./vue/img/banner/banner_actions.jpg)"></div>
				<div class="container">
					<div class="banner_content text-center">
						<h2>Projets soutenus</h2>
						<!--<p>Nous apportons notre soutien à différents projets.</p>-->
						<!--<a class="main_btn" href="#">Let's Go</a>-->
					</div>
				</div>
            </div>
        </section>
        <!--================End Home Banner Area =================-->
        
        
        
        <!--================Latest Blog Area =================-->
        
		
		<section class="latest_blog_area p_120">
        	<div class="container">
        		<div class="main_title">
        			<h1>La fondation soutient</h1>
        			<p>
					La fondation soutient les projets ci-dessous par un apport financier, un soutien logistique, organisationnel et/ou de communication.
					</p>
				</div>
				<div class="row">
						<div class="col-lg-3">							
							
							
						</div>
						<div class="col-lg-9">
							
							
						</div>
				</div>
        		<div class="row latest_blog_inner">
				
					<div class="col-lg-3">
					
						<!--<div class="col-lg-3 col-md-6" style="padding-bottom: 50px; float:left;">-->
						<!--<div style="padding-bottom: 50px;">-->
							<div class="l_blog_item">
								<h3>Filtres</h3>
								<span id="Compteur_total"></span> projets affichés
								<hr>
								<!--
								<div class="switch-wrap d-flex justify-content-between">
									<p>Afficher les projets passés</p>
									<div class="primary-switch" >
										<input type="checkbox" id="ID_AffichPast">
										<label for="ID_AffichPast"></label>
									</div>
								</div>
								-->
								<!-- 
								<center><a class="genric-btn primary medium" onclick="AfficherTous()">Afficher tous les projets</a></center>
								<hr>
								-->							
								<div class="switch-wrap d-flex justify-content-between">
									<p>Afficher aucun/tous</p>
									<div class="primary-switch" ><input type="checkbox" id="ID_Filtre_MissionAucunTous" checked onchange="AfficherAucunTous()"><label for="ID_Filtre_MissionAucunTous"></label></div>
								</div>
								
								<hr>
								<div class="switch-wrap d-flex justify-content-between">
									<p>Valoriser l'université</p>
									<div class="primary-switch" ><input type="checkbox" id="ID_Filtre_Mission1" checked onchange="Filtrer()"><label for="ID_Filtre_Mission1"></label></div>
								</div>
								<div class="switch-wrap d-flex justify-content-between">
									<p>Faciliter l'accès</p>
									<div class="primary-switch" ><input type="checkbox" id="ID_Filtre_Mission2" checked  onchange="Filtrer()"><label for="ID_Filtre_Mission2"></label></div>
								</div>
								<div class="switch-wrap d-flex justify-content-between">
									<p>Vie des campus</p>
									<div class="primary-switch" ><input type="checkbox" id="ID_Filtre_Mission3" checked  onchange="Filtrer()"><label for="ID_Filtre_Mission3"></label></div>
								</div>
								<div class="switch-wrap d-flex justify-content-between">
									<p>Lien entreprises</p>
									<div class="primary-switch" ><input type="checkbox" id="ID_Filtre_Mission4" checked  onchange="Filtrer()"><label for="ID_Filtre_Mission4" ></label></div>
								</div>
								<br>
								
								<!--<br><button onclick="Filtrer()">Filtrer</button>-->
							<!--</div>-->				
						</div>
						
						<script>
						function Filtrer(){
							var M1 = document.getElementById("ID_Filtre_Mission1").checked;
							var M2 = document.getElementById("ID_Filtre_Mission2").checked;
							var M3 = document.getElementById("ID_Filtre_Mission3").checked;
							var M4 = document.getElementById("ID_Filtre_Mission4").checked;
							CacherTous();
							
							if (M1==true) {AfficherMission(1);};
							if (M2==true) {AfficherMission(2);};
							if (M3==true) {AfficherMission(3);};
							if (M4==true) {AfficherMission(4);};
							
							AfficherCompteur();
							
						}
						
						function AfficherAucunTous(){
							/* */
							if (document.getElementById("ID_Filtre_MissionAucunTous").checked==true) {
								AfficherTous(); 
							}else{
								CacherTous();
								document.getElementById("ID_Filtre_MissionAucunTous").checked=false;
								document.getElementById("ID_Filtre_Mission1").checked=false;
								document.getElementById("ID_Filtre_Mission2").checked=false;
								document.getElementById("ID_Filtre_Mission3").checked=false;
								document.getElementById("ID_Filtre_Mission4").checked=false;
							};
							
						}
											
						function AfficherTous() {	
							var x = document.getElementsByClassName("BlocProjet");    
							for (var i = 0; i < x.length; i++) {    
								x[i].style.display = "inline";    
							};
							
							/* */
							document.getElementById("ID_Filtre_MissionAucunTous").checked=true;
							document.getElementById("ID_Filtre_Mission1").checked=true;
							document.getElementById("ID_Filtre_Mission2").checked=true;
							document.getElementById("ID_Filtre_Mission3").checked=true;
							document.getElementById("ID_Filtre_Mission4").checked=true;
								
							AfficherCompteur();	
												
						}
						
						
						
						function AfficherCompteur() {	
							var x = document.getElementsByClassName("BlocProjet");
							var cpt_total = 0
							for (var i = 0; i < x.length; i++) {    
								if (x[i].style.display == "inline") {cpt_total++; };    
							}	
							/*alert("Compteur: "+cpt_total);*/						
							document.getElementById("Compteur_total").innerHTML=cpt_total;
						}
						
						
						function CacherTous() {	
							var x = document.getElementsByClassName("BlocProjet");    
							for (var i = 0; i < x.length; i++) {    
								x[i].style.display = "none";    
							}
							document.getElementById("ID_Filtre_Mission1").checked=false;
							document.getElementById("ID_Filtre_Mission2").checked=false;
							document.getElementById("ID_Filtre_Mission3").checked=false;
							document.getElementById("ID_Filtre_Mission4").checked=false;	
							AfficherCompteur();  
						}
						
						function AfficherMission(num) {
							var x = document.getElementsByClassName("Mission"+num);    
							for (var i = 0; i < x.length; i++) {    
								x[i].style.display = "inline";    
							} 
							document.getElementById("ID_Filtre_Mission"+num).checked=true;
						}
						
						</script>

						<!-- Pour filtre javascript: Nom de classe à remplir - mettre plusieurs tags si le projet touches plusieurs catégories
							DateAAAAMMJJ à adapter sur la date de démarrage du projet (tag unique)
							Mission1 si Valorisation de l'université, 2 si faciliter l'accès, 3 si Vie Campus, 4 si relation entreprises					
						-->
						
						<!-- Bouton lien 
								<br><a href="#" class="genric-btn primary small circle arrow">En savoir plus<span class="lnr lnr-arrow-right"></span></a>
						-->
						
						
					
					
					<!--
					</div>
					
					<div class="row latest_blog_inner"> -->
					
					
					
					
					
					
					
					</div>
					
					<div class="col-lg-9">
						
						
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-salon-internoise.png" alt="">
								<a class="date">Août | Valoriser</a>
								<a><h4>inter-noise</h4></a>
								<p>53ème édition du Salon International du Son, l'occasion de mettre en lumière les meilleurs expertises sur l'acoustique que porte Le Mans Université. 
								</p>
							</div>
						</div>
						-->
						
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Galas/top.jpg" alt="">
								<a class="date">ENSIM IUT</a>
								<a href="index.php?section=fiche_projet&projet=Galas"><h4>Galas étudiants</h4></a>
								<p>Chaque année, des galas de fin d’année sont organisés par les étudiants pour célébrer la fin de leur parcours et faire perdurer les liens.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/50ans_droit_Laval/top.png" alt="">
								<a class="date">Campus LAVAL</a>
								<a href="index.php?section=fiche_projet&projet=50ans_droit_Laval"><h4>Anniversaire 50 ans Laval</h4></a>
								<p>La faculté de droit au campus de Laval fête ses 50 ans d’enseignement supérieur et organise un événement ouvert à toutes et à tous.
								</p>
							</div>
						</div>					
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Trail_des_boss/top.jpg" alt="">
								<a class="date" >Service des Sports - Suaps</a>
								<a href="index.php?section=fiche_projet&projet=Trail_des_boss"><h4>Trail des boss</h4></a>
								<p>Courses organisées par l’Université à destination des entreprises, familles, sportifs aguerris ou débutants. Plusieurs parcours sont proposés.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/staps_handicap/top.jpg" alt="">
								<a class="date">STAPS-APA  |  Valoriser</a>
								<a href="index.php?section=fiche_projet&projet=staps_handicap"><h4>Journée paralympique</h4></a>
								<p>Plusieurs journées de découverte des activités sportives pour des publics en situation de handicap.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Ingefest/top.jpg" alt="">
								<a class="date">ESGT</a>
								<a href="index.php?section=fiche_projet&projet=Ingefest"><h4>Ingéfest</h4></a>
								<p>IngéFest est le festival de musique organisé par les jeunes ingénieurs du Mans. La première édition de l’événement a eu lieu en 2024.
								</p>
							</div>
						</div>
												
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/PEFF/top.png" alt="">
								<a class="date">Formations</a>
								<a href="index.php?section=fiche_projet&projet=PEFF"><h4>Dispositif PEFF</h4></a>
								<p>Porté par la Fondation Le Mans Université, le PEFF (Programme d’Étude des Filières et des Formations) est un dispositif qui a pour objectif d’analyser l’adéquation entre les formations existantes et les compétences attendues dans un monde du travail en mutation.</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/El_Condor/top.jpg" alt="">
								<a class="date" >Laboratoire LPG</a>
								<a href="index.php?section=fiche_projet&projet=El_Condor"><h4>El Condor</h4></a>
								<p>Expédition scientifique qui vise à explorer les formations géologiques d’une ancienne mine située dans la Cordillère des Andes.
								</p>
							</div>
						</div>
						
						
						<div class="col-lg-3 col-md-6 BlocProjet Mission1" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/VPI/top.png" alt="">
								<a class="date" >Faculté de lettres</a>
								<a href="index.php?section=fiche_projet&projet=VPI"><h4>Patrimoine industriel</h4></a>
								<p>Initié par la Fondation Le Mans Université, le dispositif de Valorisation du Patrimoine Industriel (VPI) consiste à valoriser l’histoire industrielle locale à travers des travaux de recherche menés par des acteurs de l’université.
								</p>
							</div>
						</div>
						
						
						<div class="col-lg-3 col-md-6 BlocProjet Mission2" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Industrielles/top.jpg" alt="">
								<a class="date" >SUIO-IP</a>
								<a href="index.php?section=fiche_projet&projet=Industrielles"><h4>Industri'Elles</h4></a>
								<p>
								Industri’Elles est un événement qui sensibilise les jeunes filles aux métiers de l’industrie et aux formations scientifiques.</p>
							</div>
						</div>
						
						<div class="col-lg-3 col-md-6 BlocProjet Mission2" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Collegiennes_IT/top.jpg" alt="">
								<a class="date">Filière informatique</a>
								<a href="index.php?section=fiche_projet&projet=Collegiennes_IT"><h4>Collégiennes vers l'IT</h4></a>
								<p>
								Événement de sensibilisation d'une semaine destiné à promouvoir les métiers de l’informatique aux collégiennes sarthoises.
								</p>
							</div>
						</div>
												
						<div class="col-lg-3 col-md-6 BlocProjet Mission3" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Pepites/top.jpg" alt="">
								<a class="date">Pépite Pays de la Loire</a>
								<a href="index.php?section=fiche_projet&projet=Pepites"><h4>Entrepreneuriat étudiant</h4></a>
								<p>Pépite est un dispositif régional qui soutient les étudiants dans le développement de projets entrepreneuriaux innovants, en offrant un accompagnement complet.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission3" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Ressourcerie/top.jpg" alt="">

								<a class="date">Collectif Le Grenier Solidaire</a>
								<a href="index.php?section=fiche_projet&projet=Ressourcerie"><h4>Ressourcerie “Le Grenier Solidaire”</h4></a>
								<p>
								La ressourcerie offre des vêtements, des objets, des fournitures et des produits hygiéniques aux étudiants dans le besoin.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission3" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Epicerie_solidaire/top.jpg" alt="">
								<a class="date">Association étudiante</a>
								<a href="index.php?section=fiche_projet&projet=Epicerie_solidaire"><h4>Epicerie solidaire </h4></a>
								<p>
								Une épicerie gérée par des étudiants pour offrir des produits de première nécessité à prix réduit à celles et ceux qui font face à la précarité.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission3" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/Preventeam/top.jpg" alt="">
								<a class="date">Association Preven'Team</a>
								<a href="index.php?section=fiche_projet&projet=Preventeam"><h4>Preven'Team</h4></a>
								<p>Preven’Team est une association qui milite contre les agressions sexuelles, les addictions et la santé mentale des étudiants dans l’enseignement supérieur.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission3" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/ESGT_Topo/top.jpg" alt="">
								<a class="date">Association étudiante</a>
								<a href="index.php?section=fiche_projet&projet=ESGT_Topo"><h4>Topo sans frontières </h4></a>
								<p>Topo Sans Frontières est une association étudiante qui mène des missions topographiques solidaires à l’international pour appuyer des projets d’aménagement dans les pays en développement.</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/ESGT_AVGT/top.jpg" alt="">
								<a class="date">ESGT</a>
								<a href="index.php?section=fiche_projet&projet=ESGT_AVGT"><h4>Association voile AVGT</h4></a>
								<p>Créée en 1998 par des élèves de l’ESGT du Mans, l’ Association de Voile des Géomètres et des Topographes a pour objectif de faire découvrir la voile aux étudiants du campus. Elle participe chaque année à la Course Croisière Edhec.
								</p>
							</div>
						</div>
						
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="./vue/fiches_projets/ESGT_Fresque/top.jpg" alt="">
								<a class="date">ESGT</a>
								<a  href="index.php?section=fiche_projet&projet=ESGT_Fresque"><h4>Fresque artistique</h4></a>
								<p>Pour embellir et moderniser le campus, l’artiste Jordan Harang réalise une fresque sur la façade de l’ESGT Cnam.
								</p>
							</div>
						</div>
						
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-village-de-la-transition-ecologique.png" alt="">
								<a class="date">-  |  Lien entreprise</a>
								<a><h4>IFSI évenement étudiant</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-pret-honneur-pepite-pays-de-la-loire.png" alt="">
								<a class="date">-  |  Lien entreprise</a>
								<a><h4>IFSI actions activité physique adaptée</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-cafe-relation-entreprises.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Centre culturel sur le numérique</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-welcome-club-enteprises-sarthe.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Contrat Post-Doc</h4></a>
								<p>
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Prix Itinérances</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Forum entreprises</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Salon SIA</h4></a>
								<p>
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien entreprise</a>
								<a><h4>Voyage étudiants en Norvège</h4></a>
								<p>La fondation visite le campus de l’Université Arctique, en Norvège. Le campus est réputé pour la qualité de ses programmes internationaux.
								
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien d'entreprise</a>
								<a><h4>Visite campus club d'entreprises</h4></a>
								<p>
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien d'entreprise</a>
								<a><h4>Voyage visite entreprise Master DBF</h4></a>
								<p>Journée de rencontre entre les étudiants en master Finances et des entreprises parisiennes
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="img/projets/fondation-le-mans-universite-francais-langue-pro.png" alt="">
								<a class="date">Février  |  Lien d'entreprise</a>
								<a><h4>Visite d'élus</h4></a>
								<p>
								</p>
							</div>
						</div>
						-->
						<!--
						<div class="col-lg-3 col-md-6 BlocProjet Mission4" style="padding-bottom: 50px; float: left; max-width:33%; height:520px;">
							<div class="l_blog_item">
								<img class="img-fluid" src="fiches_projets/Prix_theses_2025/top.jpg" alt="">
								<a class="date">Pôle doctoral</a>
								<a href="fiche_projet.php?projet=Prix_theses_2025"><h4>Prix Thèses</h4></a>
								<p>Remise des diplômes aux doctorants et prix des meilleures thèses
								</p>
							</div>
						</div>
						-->

					
					
					</div>
					
        		</div>
				
        	</div>
        </section>
		
		
        <!--================End Latest Blog Area =================-->
        
      
        