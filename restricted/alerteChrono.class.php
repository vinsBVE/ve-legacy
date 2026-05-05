<?php
/**
* mini classe pour chronometrer et envoyer les resultats par mails

1-Inclure ce fichier dans votre script et instancier la classe
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/alerteChrono.class.php");
	$chronoFS = new alerteChrono('chrono FicheSociete');
2-Poser les chronos dans le code:
	$chronoFS->marque('FIN DE FicheSociete.php');
3-Poser en guise de dernier chrono l'alerte mail (exemple sur 4,5 secondes maxi sur une fiche societe)
	$chronoFS->alerteSiSuperieurA('4.5', 'la fiche de la societe '.$s.' est trop longue a se charger');
  ET/OU
  Utiliser les traces dans le code avec la fonction toString()

*/

class alerteChrono{

	var $origine;
	var $intitule;
	var $timeLogs = array(); /*	timeLogs de la forme:
							 	array(	array("0.13846500 1205825163" => "premier marquage"),
							 			array("0.13846500 1205825164" => "deuxieme...*/


	function alerteChrono($intitule){
		$this->origine = microtime();
		$this->intitule = $intitule;
	}


	function marque($intitule){
		$marque = array(microtime()=>$intitule);
		$this->timeLogs[] = $marque;
	}

	function alerteSiSuperieurA($secMax, $messageAlerte){
		global $SITE_ID;
		$chronoGlob = self::difference($this->origine, microtime());
		$delai = $chronoGlob['s']+$chronoGlob['ms'];
		if ($delai>(float)$secMax){
			//echo "ALERTE DECLANCHEE : Temps superieur a $secMax!!! ".$messageAlerte;
			//on loggue a l'aide de LogManager
			$msg = "
				<b>ALERTE FICHE SOCIETE TROP LONGUES A CHARGER</b><br><br>
				".$messageAlerte."<br><hr><br>
				".$this->toString()."<br><hr><br>
				GET: <pre>".var_export($_GET,true)."</pre><br><hr><br>
				POST: <pre>".var_export($_POST,true)."</pre><br><hr><br>
				SERVER: <pre>".var_export($_SERVER,true)."</pre><br><hr><br>
				REQUEST_URI <pre>".$_SERVER["REQUEST_URI"]."</pre>";
			$monLogger = new LogManager();
			$monLogger->setLogMsgBrut(true);
			$monLogger->log($msg , "ERROR", "/home/dirind/www/logs/".$SITE_ID."/ficheSociete.txt");
		}
	}

	function toString(){

		$ret = '<table cellspacing="0"><col width="50px"><col width="600px"><col width="400px">';
		$precedent = $this->origine;
		$pairPasPair = 1;
		//PAS BIEN: PRESQUE MAL !!!
		//attention portion (les deux foreach imbriques) pas optimisee du tout: todo: profiter du premier tour de boucle
		//pour memoriser les intervales au fur et a mesure qu'ils sont calcules (c'est bete de re-parcourir et re-calculer)
		//mais bon pour l'instant ca va depanner
		$maximum = 0;
		foreach($this->timeLogs as $tl){
			foreach($tl as $mt=>$label){ //la ya qu'un tour de boucle, c'est juste pour avoir la clef
				//difference depuis origine (chronoGlob) puis depuis le precedent (chronoIP)
				$timeLog = self::microTimeToArray($mt);
				$chronoGlob = self::difference($this->origine, $timeLog['microTime']);
				$chronoIP = self::difference($precedent, $timeLog['microTime']); //chronoIP: chronoIntervalPrecedent

				//petite preparations pour la sortie
				$msGlob = mb_substr($chronoGlob['ms'], 1, NULL, PROJECT_CHARSET);
				if (mb_strpos($msGlob, 'E', 0, PROJECT_CHARSET)!==false) $msGlob = ".000";
				$msIP = mb_substr($chronoIP['ms'], 1, NULL, PROJECT_CHARSET);
				if (mb_strpos($msIP, 'E', 0, PROJECT_CHARSET)!==false) $msIP = ".000";

				$msTotalIP = 0 + ($chronoIP['s'].$msIP);
				if($msTotalIP>$maximum) $maximum = $msTotalIP;
			}
		}
		//parcour pour afficher
		foreach($this->timeLogs as $tl){
			foreach($tl as $mt=>$label){ //la ya qu'un tour de boucle, c'est juste pour avoir la clef

				//difference depuis origine (chronoGlob) puis depuis le precedent (chronoIP)
				$timeLog = self::microTimeToArray($mt);
				$chronoGlob = self::difference($this->origine, $timeLog['microTime']);
				$chronoIP = self::difference($precedent, $timeLog['microTime']); //chronoIP: chronoIntervalPrecedent

				//petite preparations pour la sortie
				$msGlob = mb_substr($chronoGlob['ms'], 1, NULL, PROJECT_CHARSET);
				if (mb_strpos($msGlob, 'E', 0, PROJECT_CHARSET)!==false) $msGlob = ".000";
				$msIP = mb_substr($chronoIP['ms'], 1, NULL, PROJECT_CHARSET);
				if (mb_strpos($msIP, 'E', 0, PROJECT_CHARSET)!==false) $msIP = ".000";

				$msTotalIP = 0 + ($chronoIP['s'].$msIP);

				//maximum=>100px, courant=>courant*100/maximum
				$longueurDiv = floor(($msTotalIP*100)/$maximum);

				//
				//sortie
				$ret .= '
					<tr '.($pairPasPair%2==1 ? 'style="background-color:DADADA;"' : '').'>
						<td style="font-size:10px;">
							<b>'.$chronoGlob['s'] . mb_substr($msGlob, 0, 4, PROJECT_CHARSET) . '</b>sec.
						</td>
						<td style="font-size:10px;">
							'.$label.'
						</td>
						<td>
							<div style="float:left;height:10px; width:'.$longueurDiv.'px; border:1px solid #AAAAFA; background-color:blue; "></div>
							' . $chronoIP['s'] . mb_substr($msIP, 0, 4, PROJECT_CHARSET) . 'sec
						</td>
					</tr>';
				//pour le prochain tour
				$precedent = $timeLog['microTime'];
				$pairPasPair++;

			}
		}
		$ret .= '</table>';

		$ret = '<b>'.$this->intitule.' '.$chronoGlob['s'] . mb_substr($msGlob, 0, 4, PROJECT_CHARSET).'sec.</b><br>'.$ret;
		return $ret;
	}

	function getSpentTime(){
		$tl = end($this->timeLogs);
		foreach($tl as $mt=>$label){ //la ya qu'un tour de boucle, c'est juste pour avoir la clef
			//difference depuis origine (chronoGlob) puis depuis le precedent (chronoIP)
			$timeLog = self::microTimeToArray($mt);
			$chronoGlob = self::difference($this->origine, $timeLog['microTime']);

			//petite preparations pour la sortie
			$msGlob = mb_substr($chronoGlob['ms'], 1, NULL, PROJECT_CHARSET);
			if (mb_strpos($msGlob, 'E', 0, PROJECT_CHARSET)!==false) $msGlob = ".000";
		}
		$h = floor($chronoGlob['s']/3600);
		$m = floor(($chronoGlob['s']-3600*$h)/60);
		$s = $chronoGlob['s']-((3600*$h)+(60*$m));
		return ($h>0 ? "$h Heure " : '').($m>0 ? "$m Minute " : '').$s . mb_substr($msGlob, 0, 4, PROJECT_CHARSET);
	}


	public static function difference($mtA, $mtB){
		$microTimeA = self::microTimeToArray($mtA);
		$microTimeB = self::microTimeToArray($mtB);
		if ((float)$microTimeB['ms']>(float)$microTimeA['ms']){
			$msDiff = (float)$microTimeB['ms']-(float)$microTimeA['ms'];
			$ret = 0;
		}
		else{
			$msDiff = 1+(float)$microTimeB['ms']-(float)$microTimeA['ms'];
			$ret = 1;
		}
		$sDiff = $microTimeB['s'] - ($microTimeA['s'] + $ret);
		return array(	"s"=>(int)$sDiff,
						"ms"=>(float)$msDiff);
	}


	public static function microTimeToArray($mt) {
		$microTime = explode(" ",$mt);
		$s = $microTime[1];
		$ms = $microTime[0];
		return 	array(	'microTime'=> $mt,	's'=>(int)$s, 'ms'=>(float)$ms);
	}

}




?>