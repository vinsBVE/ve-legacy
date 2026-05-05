<?php
/**
 * @theme : classe TransfoPDF
 * Cet objet auquel on passe un fichier pdf en entrée permet de sortir un ficheir xml comprenannt le texte
 * et la mise en forme extraite du pdf.
 * A aprtir de la on essaie de retranscrire cette mise en forme via des balises prédéfinies
 *
 */

if(!$SITE_ID){
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];

    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}

include_once("/home/dirind/www/".$SITE_NAME."/private/XMLParser.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/string.fun.php");

class TransfoPDF{

    var $fichierPdf;	   //adresse du fichier a traiter
	var $fichierXML;	  //adresse du fichierXML généré
	var $fichierTXT;	  //adresse du fichierXML généré
	var $xmlContent;       //contenu du fichier xml généré
	var $tabInfoText;      //tableau contenant toutes les infos du texte
	var $fontsizes;        // liste des font sizes présentes dans le document (ainsi que leur nombre d'occurrences)
	var $corresFontBalise; //tableau de correspondance entre fontsize et balise

	/**
	 * Constructeur qui remplit les noms des fichiers pdf et xml
	 * @param string $pdf : adresse du fichier pdf à parser
	 *
	 */
    function TransfoPDF($pdf,$page=""){

		global $SITE_NAME,$__GLOB__;

        if($page){
            $suffixe_page = "_".$page;
        }
        else{
            $suffixe_page = "";
        }
        $adresseFichier= preg_split("/\./",$pdf);
        $tabFichier=explode("/",$adresseFichier[0]);
        $nomFichier=array_pop($tabFichier);

        //$this->fichierPdf=$adresseFichier[0].$suffixe_page.".".$adresseFichier[1];
        $this->fichierPdf=$pdf;

		//$this->fichierXML="/home/dirind/www/www/lib/pdf2xml/tmp/".$nomFichier.".xml";
    	//$this->fichierTXT="/home/dirind/www/www/lib/pdf2xml/tmp/".$nomFichier.$suffixe_page.".txt";

        $this->fichierXML="/home/dirind/www/".$__GLOB__->SITE_NAME()."/lib/pdf2xml/tmp/".$nomFichier.".xml";
        $this->fichierTXT="/home/dirind/www/".$__GLOB__->SITE_NAME()."/lib/pdf2xml/tmp/".$nomFichier.$suffixe_page.".txt";
    }

    /**
     * modification de l'atribut fichierTXT
     * @param string la valeur a affecter
     */
    function setFichierTXT($val){
        $this->fichierTXT = $val;
    }

    /**
     * modification de l'atribut fichierTXT
     * @param string la valeur a affecter
     */
    function setFichierXML($val){
        $this->fichierXML = $val;
    }

    /**
     * methode qui lance l'appli pour transformer le pdf en xml
     */
    function lanceTransfo(){

	   global $__GLOB__;

	    $commande="/home/dirind/www/".$__GLOB__->SITE_NAME()."/lib/pdf2xml/linux/pdf2xml -is ".$this->fichierPdf." -d /home/dirind/www/".$__GLOB__->SITE_NAME()."/lib/pdf2xml/tmp";
        if(!file_exists($this->fichierXML)){
            exec($commande,$all);
        }
    }

    /**
     * methode de récupération du fichier xml dans une variable
     */
    function getXml(){
        $handle=fopen($this->fichierXML,"r");
        $contents="";
        if($handle){
            while (!feof($handle)) {
              $contents .= fread($handle, 8192);
            }
            fclose($handle);
        }
        $this->xmlContent=$contents;
    }

    /**
     * methode qui transforme le fichier xml et permet de créer le tableau des textes avec leur mise en forme
     * @param string le numero de la page a extraire
     */
    function xmlToTab($numPage, $utf8_decode = FALSE, $ECHO = FALSE) {
		global $__GLOB__;

		$__GLOB__->NoteDebug->Comment("<b>TransfoPDF::xmlToTab($numPage," . ($utf8_decode ? "TRUE" : "FALSE") . ",".($ECHO?"TRUE":"FALSE").")<br>\n");
		$xmlParser = new XMLParser();

        $rootNode = $xmlParser->parse($this->xmlContent);
        $base=$rootNode["_ELEMENTS"][0]["_ELEMENTS"];
        $pages=array();
        //on cherche le contenu de la page a traiter
        foreach($base as $element){
            if($element["_NAME"]=="page"){
               $pages[]=$element;
            }
        }

        //tableau contenant le resultat du parsing.
        $textes=array();
        //tableau contenant la liste des fontsize ainsi que le nombre de fois ou elles reviennent.
        $fontsizes=array();
        foreach($pages as $page){
            foreach($page["_ELEMENTS"] as $info){
                if($info["_NAME"]=="numero"){
                    if($info["_DATA"] == $numPage){
                        $pageEncours = true;
                    }
                    else{
                        $pageEncours = false;
                    }
                }

                if($info["_NAME"]=="text" && $pageEncours){
                   foreach($info["_ELEMENTS"] as $infoTxt){
                        //on ne garde que 2 informations ! le texte et la taille de police, mais on pourrait en garder plus
                        if($infoTxt["_NAME"]=="fontsize"){
                            $fontsize=$infoTxt["_DATA"];
                        }
                        if($infoTxt["_NAME"]=="chaine"){
							$txt=$infoTxt["_DATA"];
                            //on nettoie le résultat renvoyé en utf8 par le script pdf2XML
							if ($utf8_decode) {
								$txt = good_utf8_decode($txt);
							}
							if($ECHO) echo "\$txt = " . var_export($txt,true) . "\n<br>";
                        }
                   }

				  // $txt = trim($txt);
				  if($ECHO) echo "\$txt = '$txt'<br>";
				   $txt_nettoye = preg_replace("/(\s)\s+/","$1",$txt);
				   if(preg_match("/^\s*$/",$txt_nettoye,$match)){
				   		$txt_nettoye = "";
				   }
				   if($ECHO) echo "\$txt_nettoye = '$txt_nettoye'<br>";
				   if($txt_nettoye!=""){
                   		$fontsizes[$fontsize]++;
                   		$textes[]=array("Fontsize"=>$fontsize,"texte"=>$txt_nettoye);
				   }
				   else{
				   		//if($ECHO) echo "le txt issu de ".$this->fichierXML." est vide\n<br>";
				   }

                }
            }
			if(count($page["_ELEMENTS"])==0){
				//if($ECHO) echo "aucun _ELEMENTS identifié pour la page actuelle dans ".$this->fichierXML."\n<br>";
			}
        }
		if(count($pages)==0){
			//if($ECHO) echo "aucune page identifiée dans ".$this->fichierXML."\n<br>";
		}

		if($ECHO) echo "\$fontsizes = " . var_export($fontsizes,true) . "\n<br>";
		if($ECHO) echo "\$textes = " . var_export($textes,true) . "\n<br>";
        $this->fontsizes=$fontsizes;
        $this->tabInfoText=$textes;
    }

    /**
     * methode qui trie les fontsize en fonction de leur utilisation :
     * la plus utilisée devient la medianne, on trie ensuite les autres de 2 manières :
     * les plus grandes avec des balises h1 à h5
     */
    function getCorresFontsizeBalise($ECHO=FALSE){

		global $__GLOB__;

       //trie en conservant les clés dans l'ordre du plus utilisé au moins utilisé
       arsort($this->fontsizes,SORT_NUMERIC);
       $sizes=array_keys($this->fontsizes);
       $moyenne=$sizes[0];
	   $__GLOB__->NoteDebug->Comment("TransfoPDF::getCorresFontsizeBalise - \$moyenne = $moyenne\n");
       $tabFontsizeBalise[$moyenne]="";
       foreach($this->fontsizes as $size=>$number){
           if($size>$moyenne){
               $GrandeFont[]=$size;
           }
           if($size<$moyenne){
               $PetiteFont[]=$size;
           }
       }

	   $__GLOB__->NoteDebug->Comment("TransfoPDF::getCorresFontsizeBalise - \$GrandeFont = " . var_export($GrandeFont,true) . "\n");
	   $__GLOB__->NoteDebug->Comment("TransfoPDF::getCorresFontsizeBalise - \$PetiteFont = " . var_export($PetiteFont,true) . "\n");

       $listeGrandeBalise=array("h1","h2","h3","h4","h5");
       $listePetiteBalise=array('font size="-1"','font size="-2"','font size="-3"','font size="-4"','font size="-5"');
	   $tabFontsizeBalise=array_merge($tabFontsizeBalise,$this->assocBaliseFont($GrandeFont,$listeGrandeBalise));
	   $tabFontsizeBalise=array_merge($tabFontsizeBalise,$this->assocBaliseFont($PetiteFont,$listePetiteBalise));
	   $this->corresFontBalise=$tabFontsizeBalise;
	   $__GLOB__->NoteDebug->Comment("<b>TransfoPDF::getCorresFontsizeBalise - </b>\$this->corresFontBalise = " . var_export($this->corresFontBalise,true) . "<br>\n");
    }

    /**
     * methode privée (utilisée seulement en interne)
     * qui associe des balises a des font en fonction du nombre de balises et de font
     * @param tab $listeFont : la liste des font a associer a des balises
	 * @param tab $listeBalise : liste des balises disponibles
	 */
    function assocBaliseFont($listeFont,$listeBalise){
		global $__GLOB__;

		$__GLOB__->NoteDebug->Comment("  TransfoPDF::assocBaliseFont(\$listeFont,\$listeBalise)\n");
		$__GLOB__->NoteDebug->Comment("  TransfoPDF::assocBaliseFont - \$listeFont = " . var_export($listeFont,true) . "\n");
		$__GLOB__->NoteDebug->Comment("  TransfoPDF::assocBaliseFont - \$listeBalise = " . var_export($listeBalise,true) . "\n");
        //$listeBaliseFont="";
        $listeBaliseFont = array();
        if(count($listeFont)>0){
            rsort($listeFont,SORT_NUMERIC);

            //etalonner plutot que faire peter
            if(count($listeFont)>count($listeBalise)){
                $rapportBaliseFont=count($listeBalise)/count($listeFont);
                for($i=0;$i<count($listeFont);$i++){
                    $listeBaliseFinale[]=$listeBalise[floor($rapportBaliseFont*$i)];
                }
                $listeBalise=$listeBaliseFinale;
            }

            for($i=0;$i<count($listeFont);$i++){
                $listeBaliseFont[$listeFont[$i]] = $listeBalise[$i];
            }
			$__GLOB__->NoteDebug->Comment("TransfoPDF::assocBaliseFont - \$listeBaliseFont = " . var_export($listeBaliseFont,true) . "\n");
        }
        return $listeBaliseFont;
    }

    /**
     * methode qui renvoie le texte complet analysé et balisé.
     * @return le texte extrait du pdf
     */
    function getTxt(){
        $retour="";
        $precFont="debut";
        foreach($this->tabInfoText as $infoTxt){
            $currentFont=$this->corresFontBalise[$infoTxt["Fontsize"]];
            if($currentFont!=$precFont && $precFont!="debut"){
               $tabPrecFont=explode(" ",$precFont);
               $retour.= "</".$tabPrecFont[0].">";
               if(empty($precFont) && !empty($currentFont)){
                    $retour.= "<br>";
               }

            }

            if(!empty($infoTxt["texte"])){
                $currentFont=$this->corresFontBalise[$infoTxt["Fontsize"]];
                if(!empty($currentFont) && $currentFont!=$precFont){
                    $retour.= "<".$currentFont.">";
                }
                $retour.= $infoTxt["texte"];
                $retour.= " ";
                $precFont=$currentFont;
            }
        }
        $retour.= "</".$currentFont.">";
        return $retour;
    }

    /**
     * methode qui renvoie le texte brut analysé mais sans balise.
     * @return le texte extrait du pdf
     */
    function getTxtBrut(){
        $retour="";
        foreach($this->tabInfoText as $infoTxt){
            if(!empty($infoTxt["texte"])){
                $retour.= $infoTxt["texte"];
                $retour.= " ";
            }
        }
        return $retour;
    }

}//fin de la classe
?>
