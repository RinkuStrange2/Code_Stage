<head>
	
	
<!-- Google tag (gtag.js) --> <!-- Pour analytics // enlevé du header Site DEV -->
<!--
<script async src="https://www.googletagmanager.com/gtag/js?id=G-CEM0WF50NY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-CEM0WF50NY');
</script>
-->
	
	
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="icon" href="../vue/img/favicon.png" type="image/png">
        <title>Fondation Le Mans Université</title>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="../vue/css/bootstrap.css">
        <link rel="stylesheet" href="../vue/vendors/linericon/style.css">
        <link rel="stylesheet" href="../vue/css/font-awesome.min.css">
        <link rel="stylesheet" href="../vue/vendors/owl-carousel/owl.carousel.min.css">
        <link rel="stylesheet" href="../vue/vendors/lightbox/simpleLightbox.css">
        <link rel="stylesheet" href="../vue/vendors/nice-select/css/nice-select.css">
        <link rel="stylesheet" href="../vue/vendors/animate-css/animate.css">
        <link rel="stylesheet" href="../vue/vendors/popup/magnific-popup.css">
        <!-- main css -->
        <link rel="stylesheet" href="../vue/css/style_V003.css">
		<link rel="stylesheet" href="../vue/css/style.css">
        <link rel="stylesheet" href="../vue/css/responsive.css">
    </head>
    <div id="projet-data" 
        data-annee-univ="<?php echo htmlspecialchars($annee_univ ?? '', ENT_QUOTES); ?>"
        data-date-debut="<?php echo htmlspecialchars($date_debut ?? '', ENT_QUOTES); ?>"
        data-date-fin="<?php echo htmlspecialchars($date_fin ?? '', ENT_QUOTES); ?>"
        data-lead-contact="<?php echo htmlspecialchars($lead_contact ?? '', ENT_QUOTES); ?>"
        data-lead-univ="<?php echo htmlspecialchars($lead_univ ?? '', ENT_QUOTES); ?>"
        data-perimetre="<?php echo htmlspecialchars($perimetre ?? '', ENT_QUOTES); ?>"
        data-attente-fondation="<?php echo htmlspecialchars($attente_fondation ?? '', ENT_QUOTES); ?>"
        data-descriptif="<?php echo htmlspecialchars($descriptif ?? '', ENT_QUOTES); ?>">
    </div>
<script src="../vue/js/recuperer_mail.js"></script>
<?php
$sujet = "Code de vérification";
?>
<section class="proposer_projet_area p_120">
            <div class="container">
                <div class="row">
                    
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <h4>Vérifiez votre adresse mail</h4>
                                    <hr>
                                </div>
                                <form class="row form_proposer_projet" id="form_proposer_projet">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="form-group">
                                                <input type="email" class="form-control" id="mailto" name="mailto" placeholder="Email" pattern="^(?!.*[<>]).*$" required>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group">
                                                <button id="bouton_envoyer" class="btn submit_btn_verif_projet">Recevoir un code</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <form class="row form_proposer_projet" id="form_proposer_projet">
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="form-group">
                                                <input type="number" class="form-control" id="code_verif" name="code_verif" placeholder="Code" readonly>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group">
                                                <button id="bouton_valider" class="btn submit_btn_verif_projet">Valider</button>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </form>
                    </div>
                    <div class="col-lg-3"></div>
                </div>
            </div>
        </section>