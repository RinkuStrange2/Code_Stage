<script src="./vue/js/recup_form_projet.js"></script>
        <!--================Home Banner Area =================-->
        <section class="banner_area">
            <div class="banner_inner d-flex align-items-center">
            	<div class="overlay bg-parallax" data-stellar-ratio="0.9" data-stellar-vertical-offset="0" data-background="" style="background: url(./vue/img/banner/banner_contact.jpg)"></div>
				<div class="container">
					<div class="banner_content text-center">
						<h2>Contact</h2>
					</div>
				</div>
            </div>
        </section>
        <!--================End Home Banner Area =================-->
        <!--================Contact Area =================-->
        <section class="contact_area p_120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="contact_info">
                            <div class="info_item">
                                <i class="lnr lnr-home"></i>
                                <h6>Fondation Le Mans Université</h6>
                                <p>Campus de l'université du Mans<br>AV OLIVIER MESSIAEN - 72000 Le Mans</p>
                            </div>
                            <div class="info_item">
                                <i class="lnr lnr-envelope"></i>
                                <h6><a href="mailto:contact@fondation-le-mans-universite.fr">contact@fondation-le-mans-universite.fr</a></h6>
                                <p>Nous sommes à votre écoute</p>
                            </div>
                        </div>
                    </div>
                    
					<div class="col-lg-6">
                        <form class="row contact_form" id="form_contact">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="nom" name="nom" placeholder="Votre nom">
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Votre Email">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="objet" name="objet" placeholder="Objet du mail">
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" id="message" name="message" rows="1" placeholder="Votre message" ></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 text-right">
                                <button id="bouton_envoyer" class="btn submit_btn" onclick="test_nils">Envoyer</button>
                                <!-- <button id="bouton_envoyer" class="btn submit_btn" onclick="submitform('test_nils')">Envoyer</button> -->
                            </div>
                        </form>
                    </div>
					
                </div>
            </div>
        </section>
        <!--================Contact Area =================-->
        <hr>
        <section class="proposer_projet_area p_120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                        <form class="row form_proposer_projet" id="form_proposer_projet" method="post">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <h4>Proposer un projet</h4>
                                    <hr>
                                </div>
                                <div class="form-group">
                                    <label for="annee_univ">Année universitaire</label>
                                    <input type="text" class="form-control" id="annee_univ" name="annee_univ" required>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="date_debut">Date de début</label>
                                            <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="date_fin">Date de fin</label>
                                            <input type="date" class="form-control" id="date_fin" name="date_fin" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="lead_contact">Lead contact</label>
                                            <input type="text" class="form-control" id="lead_contact" name="lead_contact" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="lead_univ">Lead université</label>
                                            <input type="text" class="form-control" id="lead_univ" name="lead_univ" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="perimetre">Périmètre (valeur recherche, valorisation ou vie des campus)</label>
                                    <input type="text" class="form-control" id="perimetre" name="perimetre" required>
                                </div>
                                <div class="form-group">
                                    <label for="attente_fondation">Vos attente de la fondation</label>
                                    <input type="text" class="form-control" id="attente_fondation" name="attente_fondation" required>
                                </div>
                                <div class="form-group">
                                    <label for="descriptif">Descriptif du projet</label>
                                    <textarea class="form-control" id="descriptif" name="descriptif" maxlength="250" pattern="^(?!.*[<>]).*$" required></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 text-right">
                                <button id="bouton_envoyer_form_projet" class="btn submit_btn">Envoyer</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-3"></div>
                </div>
            </div>
        </section>
        