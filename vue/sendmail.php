<?php

// v�rification



$from = "scott.perchappe@stcharles-stecroix.org";
$to = "scott.perchappe@stcharles-stecroix.org";

$headers = "From: " . $from . "\r\n";
$headers .= "Reply-To: ". $from . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
 

  
if ($_REQUEST['source']=="form_contact") {
  
	$subject = "Formulaire - Page contact";
	$mail_contact = $_REQUEST['email'];
	$name = $_REQUEST['nom'];
	$objet = $_REQUEST['objet'];
	$message = $_REQUEST['message'];

	$body = "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'>{$subject}</head><body>";
	$body .= "<br>";
	$body .= "<b>Nom:</b> {$name}<br>";
	$body .= "<b>Email:</b> {$mail_contact}<br>";
	$body .= "<br>";
	$body .= "<b>Objet:</b> {$objet}</br>";
	$body .= "<b>Message:</b> {$message}";
	$body .= "</body></html>";

}	

if ($_REQUEST['source']=="form_don_entreprise") {
  
	
	$subject = "Formulaire - Page don entreprise";	
	$mail_contact = $_REQUEST['email'];
	$name = $_REQUEST['nom'];
	$nom_entreprise = $_REQUEST['nom_entreprise'];
	$SIREN = $_REQUEST['SIREN'];
	$message = $_REQUEST['message'];
	$montant_don = $_REQUEST['montant_don'];
	$flechage_don = $_REQUEST['flechage_don'];
	

	$body = "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'>{$subject}</head><body>";
	
	$body .= "<br>";
	$body .= "<b>Entreprise:</b> {$nom_entreprise}<br>";
	$body .= "<b>Nom:</b> {$name}<br>";
	$body .= "<b>Email:</b> {$mail_contact}<br>";
	$body .= "<b>Montant don:</b> {$montant_don}<br>";
	$body .= "<b>Flechage don:</b> {$flechage_don}<br>";
	$body .= "<br>";
	$body .= "<b>Message:</b> {$message}";
	
	$body .= "</body></html>";

}	

if ($_REQUEST['source']=="form_proposer_projet") {
  
	$subject = "Code de vérification";
	$mail_contact = $to;
	$objet = "Vérification adresse mail";
	$message = $_REQUEST['message'];

	$body = "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'>{$subject}</head><body>";
	$body .= "<br>";
	$body .= "<b>Nom:</b> {$name}<br>";
	$body .= "<b>Email:</b> {$mail_contact}<br>";
	$body .= "<br>";
	$body .= "<b>Objet:</b> {$objet}</br>";
	$body .= "<b>Message:</b> {$message}";
	$body .= "</body></html>";

}	

$send = mail($to, $subject, $body, $headers);



 ?>
