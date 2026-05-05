<?php

/*
 * This class is used at the same time as a frontier class and a controler class.
 * A frontier class is the interface between system and user. It handles display and input.
 * A controler class handles the logic of the use case.
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/selectionSite.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/LogActionAnnonceurMetierCollection.class.php");

class statsProduction {


    /*
     * Retourne l'entête du tableau
     */
    public function getHtml_TableHead() {
        $html='
    <tr>
        <td class="tdEntete">
        Mois
        </td>
        <td class="tdEntete">
        Outsourceur
        </td>
        <td class="tdEntete">
        Site
        </td>
        <td class="tdEntete">
        Total
        </td>
        <td class="tdEntete">
        Charge
        </td>
        <td class="tdEntete">
        Créas
        </td>
        <td class="tdEntete">
        MAJ
        </td>
        <td class="tdEntete">
        IDP Liens
        </td>
        <td class="tdEntete">
        IDP Texte
        </td>
        <td class="tdEntete">
        PDF
        </td>
        <td class="tdEntete">
        Vidéos
        </td>
        <td class="tdEntete">
        Gima
        </td>
        <td class="tdEntete">
        Liens<br/>Où Acheter
        </td>
        <td class="tdEntete">
        Liens<br/>Contact Us
        </td>
        <td class="tdEntete">
        URL News
        </td>
        <td class="tdEntete">
        URL Salon
        </td>
        <td class="tdEntete">
        IDP Liens<br/>Impossible
        </td>
        <td class="tdEntete">
        IDP Texte<br/>Impossible
        </td>
        <td class="tdEntete">
        Catalogues<br/>Impossible
        </td>
        <td class="tdEntete">
        Vidéos<br/>Impossible
        </td>
        <td class="tdEntete">
        Gima<br/>Impossible
        </td>
        <td class="tdEntete">
        Où Acheter<br/>Impossible
        </td>
        <td class="tdEntete">
        Contact Us<br/>Impossible
        </td>
        <td class="tdEntete">
        URL News<br/>Impossible
        </td>
        <td class="tdEntete">
        URL Salon<br/>Impossible
        </td>
    </tr>
        ';

        return($html);

    }

    /*
     * This function builds the array containing monthly statistics of outsourcers
     * @param $mois int month and year
     * @param $annee int month and year
     * @param $listeOutsrc array of objects tab of SignatureVE objects
     */

    private function obtainsMonthStatisticsTab($mois,$annee,$listeOutsrc) {
    	global $SITE_ID,$SITE_NAME,$__GLOB__;

    	$tab2Return = array();

    	$listeSites = array("di","ae","ne","me","ag","ar");

        $mem = strtolower($SITE_ID);

    	foreach($listeSites as $site) {
    		//On passe temporairement sur chacun des 3 sites
            selection_site($site, $SITE_NAME);
            $SITE_NAME = $__GLOB__->SITE_NAME();
            $SITE_ID = $__GLOB__->SITE_ID();
            $SITE_LABEL = $__GLOB__->SITE_LABEL();
            Application::getQueryTest()->setTabHosts($site);
            Application::getQueryTest()->setParamConnexion($site,Application::getQueryTest()->pwdBdd);

            foreach($listeOutsrc as $outsrc) {
            	$outsrcId = $outsrc->getID();

            	// ----- CHARGE
            	switch($site) {
            		case "di": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeDI(); break;
                    case "ae": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeAE(); break;
                    case "me": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeME(); break;
                    case "ne": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeNE(); break;
                    case "ag": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeAG(); break;
                    case "ar": $tab2Return[$outsrcId][$site]["charge"] = $outsrc->getChargeAR(); break;
            	}

            	// ----- Créas
            	$tab2Return[$outsrcId][$site]["creas"] = LogActionAnnonceurMetierCollection::howManyCreas($outsrcId,$mois,$annee);

                // ----- MAJ
                $tab2Return[$outsrcId][$site]["MAJ"] = LogActionAnnonceurMetierCollection::howManyMAJ($outsrcId,$mois,$annee);

            	// ----- IDP Liens
            	$tab2Return[$outsrcId][$site]["IDPLiens"] = LogActionAnnonceurMetierCollection::howManyIDPLiens($outsrcId,$mois,$annee);

                // ----- IDP Texte
                $tab2Return[$outsrcId][$site]["IDPTexte"] = LogActionAnnonceurMetierCollection::howManyIDPTexte($outsrcId,$mois,$annee);

                // ----- PDF
                $tab2Return[$outsrcId][$site]["PDF"] = LogActionAnnonceurMetierCollection::howManyPDF($outsrcId,$mois,$annee);

                // ----- Videos
                $tab2Return[$outsrcId][$site]["Videos"] = LogActionAnnonceurMetierCollection::howManyVideos($outsrcId,$mois,$annee);

                // ----- Gima
                $tab2Return[$outsrcId][$site]["GIM"] = LogActionAnnonceurMetierCollection::howManyGIM($outsrcId,$mois,$annee);

                // ----- Liens Où Acheter
                $tab2Return[$outsrcId][$site]["OuAcheter"] = LogActionAnnonceurMetierCollection::howManyOuAcheter($outsrcId,$mois,$annee);

                // ----- Liens Contact Us
                $tab2Return[$outsrcId][$site]["ContactUs"] = LogActionAnnonceurMetierCollection::howManyContactUs($outsrcId,$mois,$annee);

                // ----- URL News
                $tab2Return[$outsrcId][$site]["URLNews"] = LogActionAnnonceurMetierCollection::howManyURLNews($outsrcId,$mois,$annee);
                // ----- URL Salon
                $tab2Return[$outsrcId][$site]["URLSalons"] = LogActionAnnonceurMetierCollection::howManyURLSalons($outsrcId,$mois,$annee);
                // ----- IDP Liens Impossible
                $tab2Return[$outsrcId][$site]["IDPLiensImpossible"] = LogActionAnnonceurMetierCollection::howManyIDPLiensImpossible($outsrcId,$mois,$annee);

                // ----- IDP Texte Impossible
                $tab2Return[$outsrcId][$site]["IDPTexteImpossible"] = LogActionAnnonceurMetierCollection::howManyIDPTexteImpossible($outsrcId,$mois,$annee);

                // ----- Catalogues Impossible
                $tab2Return[$outsrcId][$site]["PDFImpossible"] = LogActionAnnonceurMetierCollection::howManyPDFImpossible($outsrcId,$mois,$annee);

                // ----- Videos Impossible
                $tab2Return[$outsrcId][$site]["VideoImpossible"] = LogActionAnnonceurMetierCollection::howManyVideoImpossible($outsrcId,$mois,$annee);

                // ----- Gima impossible
                $tab2Return[$outsrcId][$site]["GimaImpossible"] = LogActionAnnonceurMetierCollection::howManyGimaImpossible($outsrcId,$mois,$annee);
                // ----- Ou Acheter Impossible
                $tab2Return[$outsrcId][$site]["OuAcheterImpossible"] = LogActionAnnonceurMetierCollection::howManyOuAcheterImpossible($outsrcId,$mois,$annee);

                // ----- Contact Us Impossible
                $tab2Return[$outsrcId][$site]["ContactUsImpossible"] = LogActionAnnonceurMetierCollection::howManyContactUsImpossible($outsrcId,$mois,$annee);

                // ----- URL News impossible
                $tab2Return[$outsrcId][$site]["NewsImpossible"] = LogActionAnnonceurMetierCollection::howManyNewsImpossible($outsrcId,$mois,$annee);
                // ----- URL Salon Impossible
                $tab2Return[$outsrcId][$site]["SalonImpossible"] = LogActionAnnonceurMetierCollection::howManySalonImpossible($outsrcId,$mois,$annee);


                // ----- TOTAL
                $tab2Return[$outsrcId][$site]["TOTAL"] =
                                    $tab2Return[$outsrcId][$site]["creas"] +
                                    $tab2Return[$outsrcId][$site]["MAJ"] +
                                    $tab2Return[$outsrcId][$site]["IDPLiens"] +
                                    $tab2Return[$outsrcId][$site]["IDPTexte"] +
                                    $tab2Return[$outsrcId][$site]["PDF"] +
                                    $tab2Return[$outsrcId][$site]["Videos"] +
                                    $tab2Return[$outsrcId][$site]["GIM"] +
                                    $tab2Return[$outsrcId][$site]["OuAcheter"] +
                                    $tab2Return[$outsrcId][$site]["ContactUs"] +
                                    $tab2Return[$outsrcId][$site]["URLNews"] +
                                    $tab2Return[$outsrcId][$site]["URLSalons"] +
                                    $tab2Return[$outsrcId][$site]["IDPLiensImpossible"] +
                                    $tab2Return[$outsrcId][$site]["IDPTexteImpossible"] +
                                    $tab2Return[$outsrcId][$site]["PDFImpossible"] +
                                    $tab2Return[$outsrcId][$site]["VideoImpossible"] +
                                    $tab2Return[$outsrcId][$site]["GimaImpossible"] +
                                    $tab2Return[$outsrcId][$site]["OuAcheterImpossible"] +
                                    $tab2Return[$outsrcId][$site]["ContactUsImpossible"] +
                                    $tab2Return[$outsrcId][$site]["NewsImpossible"] +
                                    $tab2Return[$outsrcId][$site]["SalonImpossible"] ;

                if ( $tab2Return[$outsrcId][$site]["TOTAL"] == 0 ) {
                	unset($tab2Return[$outsrcId][$site]);
                }
            }
    	}

        //rétablissement du site
        selection_site($mem, $SITE_NAME);
        $SITE_NAME = $__GLOB__->SITE_NAME();
        $SITE_ID = $__GLOB__->SITE_ID();
        $SITE_LABEL = $__GLOB__->SITE_LABEL();
        Application::getQueryTest()->setTabHosts($mem);
        Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);

        //Post traitement sur le tableau: lorsqu'un outsourceur a plus d'une ligne , on rajoute une ligne de totaux
        foreach($listeOutsrc as $outsrc) {
        	$outsrcId = $outsrc->getID();
        	if(count($tab2Return[$outsrcId])>1) {
        		foreach($tab2Return[$outsrcId] as $sitedata) {
        			foreach($sitedata as $key => $val) {
        				if( ! isset( $tab2Return[$outsrcId]["cumul"][$key] ) ) {
        					$tab2Return[$outsrcId]["cumul"][$key] = $val;
        				} else {
        					$tab2Return[$outsrcId]["cumul"][$key] += $val;
        				}
        			}
        		}
        	}
        }



        return($tab2Return);

    }

    /*
     * Returns HTML for displaying the table
     * @param $month \____ month and year of this $tab data
     * @param $year  /
     * @param $tab array the info to display
     * @param $dispOutsrc string the outsourcer to display, if null display all
     * @return string HTML
     */

    private function getHtmlMonthStatisticsTab($month,$year,$tab,$dispOutsrc) {

    	$arrayDesMois = array("rien","Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Décembre");
    	static $trClass = "normalTr1";

    	if($trClass=="normalTr1") {
    		$trClass = "normalTr2";
    	} else {
    		$trClass = "normalTr1";
    	}


    	$html = "";

    	//On calcule le nombre de lignes pour ce tableau
    	$nblignes = 0;
    	foreach($tab as $outsrc => $sitestats) {
    		if(!$dispOutsrc || ($dispOutsrc == $outsrc) ) {
    		    foreach($sitestats as $mysite => $ligne) {
    			     $nblignes++;
    		    }
    		}
    	}

    	$html .= '
    	<tr class="'.$trClass.'">
    	       <td id="td_1" rowspan="'.(($nblignes==0)?"1":$nblignes).'"><b>'.$arrayDesMois[$month].'&nbsp;'.$year.'</b></td>
    	';
    	if($nblignes==0) {
    		$html .= '
                            <td colspan="24"></td>
                        </tr>
    		    		';
    	} else {
	    	$preum=true;
	    	$tabcounter=array();
	        foreach($tab as $outsrc => $sitestats) {
	        	if(!$dispOutsrc || ($dispOutsrc == $outsrc) ) {
	        		$tabcounter[$outsrc]=0;
		            foreach($sitestats as $mysite => $ligne) {
		            	if($preum) {
		            		$preum=false;
		            	} else {
		            		$html.='<tr class="'.$trClass.'">';
		            	}

		            	//Tests pour les styles: border mise en debut et en fin d'une serie de lignes d'un même outsourceur

		            	if($tabcounter[$outsrc]==count($sitestats)-1) {
		            		$tdclass = "totalTd borderbottom";
		            		if($tabcounter[$outsrc]==0) {
		            			$tdclass.=" bordertop";
		            		}
		            	} elseif($tabcounter[$outsrc]==0) {
                            $tdclass = "normTd bordertop";
                        } else {
		            		$tdclass = "normTd";
		            	}

		                $html .= '
		                    <td class="'.$tdclass.'"><span style="color:#000050">'.$outsrc.'</span></td>
		                    <td class="'.$tdclass.'">'.$mysite.'</td>
		                    <td class="'.$tdclass.'">'.$ligne['TOTAL'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['charge'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['creas'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['MAJ'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['IDPLiens'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['IDPTexte'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['PDF'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['Videos'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['GIM'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['OuAcheter'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['ContactUs'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['URLNews'].'</td> './*URL News*/'
		                    <td class="'.$tdclass.'">'.$ligne['URLSalons'].'</td> './*URL Salon*/'
		                    <td class="'.$tdclass.'">'.$ligne['IDPLiensImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['IDPTexteImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['PDFImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['VideoImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['GimaImpossible'].'</td> './*Gima impossible*/'
		                    <td class="'.$tdclass.'">'.$ligne['OuAcheterImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['ContactUsImpossible'].'</td>
		                    <td class="'.$tdclass.'">'.$ligne['NewsImpossible'].'</td> './*URL News impossible*/'
		                    <td class="'.$tdclass.'">'.$ligne['SalonImpossible'].'</td>
		                </tr>
		                    ';
		                $tabcounter[$outsrc]++;
		            }
	        	}
	        }
    	}

        return($html);

    }

    /*
     * Logic of the use case
     * @param $listeOutsrc collection of SignatureVE objects
     * @param $outsrc string ID of the outsourcer to display
     */
    public function displayTable($listeOutsrc, $mySelectMonth, $mySelectYear, $outsrc = null) {
    	global $SITE_NAME,$SITE_ID;
    	$myMois = (int)date("m");
        $myAn = (int)date("Y");

		//Répertoire dans lequel on va stocker les stats consolidées, on le crée s'il n'existe pas
		if(!file_exists("/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/OutsourcersStats")) {
			if(FALSE === mkdir("/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/OutsourcersStats")) {
				echo("ERROR: the consolidated data's directory cannot be created.<br/>");
			}
        }


        do {

			$cacheFileName = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/OutsourcersStats/statsProductivity_".$myAn."_".$myMois.".inc.php";

//			echo('<div style="text-align: left;position: absolute">');
        	if( ! file_exists($cacheFileName)
        		|| (
        			($myMois == (int)date("m") )
        			&& ( $myAn == (int)date("Y") )
        			&& ( (int)date("d") != (int)date("d",filectime($cacheFileName)) )
        			)
        		|| (
        			( ($myMois != (int)date("m") ) || ( $myAn != (int)date("Y") ) )
        			&& ( $myMois == (int)date( "m" , filectime($cacheFileName) ) )
        			&& ( $myAn == (int)date( "Y" , filectime($cacheFileName) ) )
        			)
        		|| isset($_GET["forceGenerationCache"])
        	) {
	        	//Si le fichier de cache n'existe pas
	        	//ou si c'est celui du mois en cours et qu'il ne date pas d'aujourd'hui
	        	//ou si c'est celui d'un autre mois et il a été généré pendant ce même mois, on crée
    	    	$monthStatisticsTab = $this->obtainsMonthStatisticsTab($myMois,$myAn,$listeOutsrc);

        		$dumpToCache = '<?php $mytmp = "'.addslashes(serialize($monthStatisticsTab)).'"; ?>';
        		file_put_contents($cacheFileName,$dumpToCache);
        		//echo("GENERE: ".$cacheFileName);
        	} else {
        		//Sinon, si un fichier de stats consolidées existe on l'inclus et on déserialise son contenu'
	        	include($cacheFileName);
    	    	$monthStatisticsTab = unserialize($mytmp);
        		//echo("RECCUPERE: ".$cacheFileName);

        	}
//        	echo('</div><br/>');

            //On affiche le tableau des statistiques
            echo($this->getHtmlMonthStatisticsTab($myMois,$myAn,$monthStatisticsTab,$outsrc));

            $myMois--; if($myMois==0) { $myMois=12;$myAn--; }

        } while( $myAn >= $mySelectYear+1 || ( $myAn >= $mySelectYear && $myMois >= $mySelectMonth ) );

    }

}

?>
