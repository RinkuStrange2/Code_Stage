<?php
include('./vue/header.php');

if (!isset($_GET['section']) OR $_GET['section'] == 'index')
{
    include_once('./controleur/ctrl_accueil.php');
}
else
{
    if ($_GET['section'] == 'fondation')
	{  
		include_once('controleur/ctrl_fondation.php');
	}
    elseif ($_GET['section'] == 'projets_soutenus')
	{  
		include_once('controleur/ctrl_projets_soutenus.php');
	}
    elseif ($_GET['section'] == 'soutiens')
	{  
		include_once('controleur/ctrl_soutiens.php');
	}
    elseif ($_GET['section'] == 'dons_particulier')
	{  
		include_once('controleur/ctrl_dons_particulier.php');
	}
    elseif ($_GET['section'] == 'dons_entreprise')
	{  
		include_once('controleur/ctrl_dons_entreprise.php');
	}
    elseif ($_GET['section'] == 'contact')
	{  
		include_once('controleur/ctrl_contact.php');
	}
    elseif ($_GET['section'] == 'mentionlegales')
	{  
		include_once('controleur/ctrl_mentionlegales.php');
	}
    elseif ($_GET['section'] == 'plan_du_site')
	{  
		include_once('controleur/ctrl_plan_du_site.php');
	}
    elseif ($_GET['section'] == 'ressources')
	{  
		include_once('controleur/ctrl_ressources.php');
	}
    elseif ($_GET['section'] == 'fiche_projet')
	{  
		include_once('controleur/ctrl_fiche_projet.php');
	}
	elseif ($_GET['section'] == 'proposer')
	{  
		include_once('controleur/ctrl_proposer_projet.php');
	}
	elseif ($_GET['section'] == 'verif_projet')
	{
		include_once('controleur/ctrl_verif_form_projet.php');
	}
}

include('./vue/footer.php');
?>