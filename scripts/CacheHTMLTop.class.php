<?php
/**
 * @theme Classe de génération du cache HTML
 */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/DownCountry.fun.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

class CacheHTML{
	var $URL;			//script permettant de générer la page
	var $Cache_inter;	//fichier contenant le tableau permettant d'indiquer la page qui correspond a la zone
	var $Nom;			//nom des fichiers de cache
	var $Langue;
	var $ID;

	/**
	 * @theme constructeur de la classe
	 *
	 * @return CacheHTML
	 */
	function CacheHTML($url,$fich,$n,$lg,$id){
		$this->URL = $url;
		$this->Nom = $n;
		$this->Langue = $lg;
		$this->ID = $id;
		$this->Cache_inter = $fich.$id.".inc.php";
	}

	function GenereCacheInter($tab_all_zone){
		global $SITE_NAME,$SITE_ID;
		$cache = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/".$this->Cache_inter;
		//on execute le script pour les zones geo les plus utilisées
		$nb = 1;
		foreach ($tab_all_zone as $zone){
			$url = $this->URL."&c=".$zone;
			$nb++;
			$decoupe = preg_split("/\?/",$url);
			$param = $decoupe[1];
			$debutUrl = $decoupe[0];
			$cmd = "curl --data \"".$param."\" -G ".$debutUrl."\n";
			echo $cmd."\n";
			$retour = array();
			PHPExec::run($cmd, $retour); //Execute commands
			$fichier[$zone] = $retour;
		}
		echo "Premiere etape finie \n";
		//on regroupe celles qui sont similaires (pour limiter le nombre de fichiers)
		$nb_zone = count($tab_all_zone);
		for($i=0;$i<$nb_zone-1;$i++){
		    echo "i= ".$i."\n";
			for($j=$i+1;$j<$nb_zone;$j++){
			    echo "j= ".$j."\n";

			    echo "compare: ".$tab_all_zone[$i]." et ".$tab_all_zone[$j]."\n";
			    $common = array_intersect($fichier[$tab_all_zone[$i]],$fichier[$tab_all_zone[$j]]);
				$diff1 = array_diff($fichier[$tab_all_zone[$i]],$common);
				$diff2 = array_diff($fichier[$tab_all_zone[$j]],$common);

				if(count($diff1) < 5 && count($diff2) < 5){ // au moins 3 lignes différentes à cause de la localisation diiférente (le nom du pays)
					$identique[$tab_all_zone[$i]][] = $tab_all_zone[$j];
				}
			}
		}

		var_dump($identique);

		$deja = array();

		if(!empty($identique)){
			foreach ($identique as $zone_dep => $tab_val){
				if(!$deja[$zone_dep]){
					$liste_pareil[] = array_merge(array($zone_dep),$tab_val);
				}
				$deja[$zone_dep] = 1;
				foreach ($tab_val as $zone_pareil){
					$deja[$zone_pareil] = 1;
				}
			}
		}
		foreach ($tab_all_zone as $zone) {
			if(!$deja[$zone]){
				$liste_pareil[] = array($zone);
				$deja[$zone] = 1;
			}
		}

		var_dump($liste_pareil);

		//on supprime les anciens fichiers de cache au cas ou
		$phpExecPath = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/HTML/".$this->Langue."/";
		$phpExecCommand = $phpExecPath.$this->Nom."_*";
		if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidLanguage($this->Langue)){
			PHPExec::run($phpExecCommand);
		}
		else{
			PHPExec::notifyValidationError();
		}

		$fp = fopen($cache,"w");
		fwrite($fp,"<?\n");
		//on stocke les infos dans le fichier de cache intermédiaire
		foreach ($liste_pareil as $key => $liste_despareil){
			$cache_html = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/HTML/".$this->Langue."/".$this->Nom."_".$key.".html";
			$info_cache_pays=implode(",",$liste_despareil);
			if (mb_strpos($info_cache_pays, "\\", 0, PROJECT_CHARSET)===false){
				fwrite($fp,"\$tab_cache_html[\"".$this->Nom."_".$key.".html\"]=\"".$info_cache_pays."\";\n");
			}
			else{
				$txt_mail=$cache."\n";
				$txt_mail.="On essaie d'ecrire : \$tab_cache_html[\"".$this->Nom."_".$key.".html\"]=\"".$info_cache_pays."\";\n";
                $to         = _SUPPORT_ . make_fin_url();
                $subject    = 'probleme de création du cache html';
                $html       = null;
                $text       = $txt_mail;
                $moreheader = 'From: DoCacheHTML@' . make_fin_url();
                $format     = 'TXT';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
			}
			$fp2 = fopen($cache_html,"w+");
			$tab = $fichier[$liste_despareil[0]];
			foreach ($tab as $ligne){
				fwrite($fp2,$ligne."\n");
			}
			fclose($fp2);
		}
		fwrite($fp,"?>\n");
		fclose($fp);
	}
}
?>
