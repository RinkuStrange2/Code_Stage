// JavaScript Document
	
// Var globales  
  
function test_nils () 
{
	call_post("sendmail.php","",document.getElementById('bouton_envoyer'));		
}		
	
function submitform (source) 
{    
	alert("Test 1");
	document.getElementById('form_contact').style.display = "none";
	/*
	if source=="form_contact" {   
		var email = document.getElementById('email').value;
		var objet = document.getElementById('objet').value;
		var nom = document.getElementById('nom').value;
		var message = document.getElementById('message').value;
		//alert("en construction \n"+email+"\n"+objet+"\n"+nom+"\n"+message);  //ok test ok, on r�cup�re bien les donn�es
		//document.getElementById('input_email').value="Demande effectu�e";
				
		//$.post("sendmail.php",{ co: contact, su: sujet, bo: body} ,function(data){alert("envoy�");}); 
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
	}elseif source=="form_don_entreprise" {
		
		alert("test");
		
		var email = document.getElementById('email').value;
		var nom_entreprise = document.getElementById('nom_entreprise').value;
		var nom = document.getElementById('nom').value;
		var message = document.getElementById('message').value;
		var SIREN = document.getElementById('SIRET').value;
		var montant_don = document.getElementById('montant_don').value;
		
		var flechage_don = "";
		if (document.getElementById("primary-checkbox_tous_projets").checked==true) {flechage_don+"/Tous projets";}
		if (document.getElementById("primary-checkbox_recherche").checked==true) {flechage_don+"/Recherche";}
		if (document.getElementById("primary-checkbox_formation").checked==true) {flechage_don+"/Formation";}
		if (document.getElementById("primary-checkbox_campus").checked==true) {flechage_don+"/Campus";}
		if (document.getElementById("primary-checkbox_autre_ciblage").checked==true) {flechage_don+"/Ciblage precis:"+document.getElementById('Autre_ciblage').value;}
		if (document.getElementById("primary-checkbox_fonctionnement").checked==true) {flechage_don+"/Fonctionnement";}
		
		call_post("sendmail.php","source="+source+"nom="+nom+"&nom_entreprise="+nom_entreprise+"&email="+email+"&message="+message+"&SIREN="+SIREN+"&montant_don="+montant_don+"&flechage_don="+flechage_don,document.getElementById('bouton_envoyer'));		
		
		
		
	}
	*/	
}
		

