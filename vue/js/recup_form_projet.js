document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("bouton_envoyer_form_projet").addEventListener("click", function (e) {
        e.preventDefault();
        console.log("Script chargé");

        // Récupération par l'attribut NAME au lieu de ID
        const annee_univ = document.querySelector('[name="annee_univ"]').value;
        const date_debut = document.querySelector('[name="date_debut"]').value;
        const date_fin = document.querySelector('[name="date_fin"]').value;
        const lead_contact = document.querySelector('[name="lead_contact"]').value;
        const lead_univ = document.querySelector('[name="lead_univ"]').value;
        const perimetre = document.querySelector('[name="perimetre"]').value;
        const attente_fondation = document.querySelector('[name="attente_fondation"]').value;
        const descriptif = document.querySelector('[name="descriptif"]').value;

        if (!annee_univ) {
            alert("Veuillez entrer une Année universitaire");
            return;
        }
        else if (!date_debut) {
            alert("Veuillez entrer une date de début");
            return;
        }
        else if (!date_fin) {
            alert("Veuillez entrer une date de fin");
            return;
        }
        else if (date_debut > date_fin) {
            alert("La date de début doit être antérieure à la date de fin");
            return;
        }
        else if (!lead_contact) {
            alert("Veuillez entrer un lead contact");
            return;
        }
        else if (!lead_univ) {
            alert("Veuillez entrer un lead univ");
            return;
        }
        else if (!perimetre) {
            alert("Veuillez entrer un perimetre");
            return;
        }
        else if (!attente_fondation) {
            alert("Veuillez entrer vos attentes envers la fondation");
            return;
        }
        else if (!descriptif) {
            alert("Veuillez entrer un descriptif");
            return;
        }
        else {
            // Modifier le formulaire pour qu'il s'ouvre dans une popup
            const form = document.getElementById("form_proposer_projet");
            form.action = './controleur/ctrl_verif_form_projet.php';
            form.method = 'POST';
            form.target = 'popup';
            
            // Ouvrir la popup
            window.open('', 'popup', 'width=700,height=400,left=200,top=200,scrollbars=1');
            
            // Soumettre le formulaire
            form.submit();
        }
    });
});