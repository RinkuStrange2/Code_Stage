let verificationCode = null;
let codeExpiration = null;

const projetData = document.getElementById('projet-data');
const data = {
    anneeUniv: projetData.dataset.anneeUniv,
    dateDebut: projetData.dataset.dateDebut,
    dateFin: projetData.dataset.dateFin,
    leadContact: projetData.dataset.leadContact,
    leadUniv: projetData.dataset.leadUniv,
    perimetre: projetData.dataset.perimetre,
    attenteFondation: projetData.dataset.attenteFondation,
    descriptif: projetData.dataset.descriptif
};
//console.log('Données du projet récupérées :', data);
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("bouton_envoyer").addEventListener("click", function (e) {
        e.preventDefault();

        const email = document.getElementById("mailto").value;

        if (!email) {
            if (document.getElementById('code_verif').readOnly == false) {
                document.getElementById('code_verif').readOnly = true;
            }
            alert("Veuillez entrer un email");
            return;
        }

        verificationCode = Math.floor(Math.random() * 10000)
            .toString()
            .padStart(4, '0');

        codeExpiration = Date.now() + 5 * 60 * 1000;

        document.getElementById('code_verif').readOnly = false;

    });

    document.getElementById("bouton_valider").addEventListener("click", function (e) {
        e.preventDefault();

        const codeSaisi = document.getElementById("code_verif").value;

        if (!codeSaisi) {
            alert("Veuillez entrer un code de vérification");
            return;
        }

        if (!verificationCode) {
            alert("Aucun code généré. Veuillez d'abord générer un code.");
            return;
        }

        if (Date.now() > codeExpiration) {
            alert("Le code a expiré. Veuillez en générer un nouveau.");
            verificationCode = null;
            return;
        }

        if (codeSaisi !== verificationCode) {
            alert("Code incorrect, veuillez réessayer.");
        } else {
            alert("Code correct ! Le formulaire sera soumis.");
            verificationCode = null; 
        }
    });
});
