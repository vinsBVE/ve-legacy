<?php
/**
 * @author MA
 * @version 1.0
 * @created 04-mars-2008 11:03:41
 *
 * Script appelé en ajax pour la gestion (enregistrement et modification) des réponses aux demandes
 *
 */

    require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/SaisieReponseDemande.class.php');
    require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/SocieteRestricted.class.php');
    header( 'content-type: text/html; charset=' . PROJECT_CHARSET );
    $saisieReponseDemande = new SaisieReponseDemande();

    switch ($action){
        //Retourne la SaisieReponseDemande
        case 'get' :    //On initialise la demande à partir de la base de données
                        if($saisieReponseDemande->initFromBD($format,$langue,$type,$idsoc)){
                            echo $saisieReponseDemande->getContenu();
                        }
                		else{
                		    $societe = new SocieteRestricted();
                		    $societe->initFromBD($idsoc);
                		    global $NOM_SOCIETE,$IMAGE_SOCIETE;
                	        $IMAGE_SOCIETE = $societe->getUrlLogo();
                		    $NOM_SOCIETE = $societe->getNom();
                		    echo $saisieReponseDemande->getDefaultReponse();
                		}
                        break;
        //Enregistre la SaisieReponseDemande
        case 'set' :    //On initialise la demande
						$saisieReponseDemande->initFullParam($format,$langue,$type,$idsoc,$contenu);
                        //si la demande existe dans la base de données
						if($saisieReponseDemande->exists()){
                            //alors elle est mise à jour
						    $set = $saisieReponseDemande->update();
                            $type_action = 'update';
                        }
                        else{
                            //sinon elle est créée
                            $set = $saisieReponseDemande->save();
                            $type_action = 'insert';
                        }
                        if($set){
                            echo $type_action;
                        }
                        else{
                            echo 1;
                        }
        				break;
        //Retourne la SaisieReponseDemande par défaut
        case 'getDefault' :
                        //On initialise la demande
						$saisieReponseDemande->initFullParam($format,$langue,$type,$idsoc,"");
                        $societe = new SocieteRestricted();
                		$societe->initFromBD($idsoc);
                		global $NOM_SOCIETE,$IMAGE_SOCIETE;
                	    $IMAGE_SOCIETE = $societe->getUrlLogo();
                		$NOM_SOCIETE = $societe->getNom();
						echo $saisieReponseDemande->getDefaultReponse();
                        break;
        default :       echo false;
                        break;

    }

?>
