<?php
function achanger()
{
    
    global $bdd;
           
    $req = $bdd->prepare("SELECT achanger FROM achanger ;");
	$req->execute();
    $achanger = $req->fetchAll();
        
    return $achanger;

}
?>