<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPageTxt.class.php');

class PageOtherRobots extends AbstractPageTxt{

	protected $debut_url;
	protected $debut_url_prod;
	protected $siteId;

	public function init(){
		$this->debut_url = Application::getUrlBeginning();
		$this->debut_url_prod = Application::getValidUrlBeginning();
		$this->siteId = Application::getSiteId();
	}

	/**
	 * @return string
	 */
	protected function _getTxtBody(){
		$txt = '';
		//on a comme debut d'url : www, pdf,news ... une url de prod, on a le vrai robots.txt
		//Ajout de l'interdiction de crawle pour les extensions de fichiers '.PDF'
		//Modification sur la regle Disallow PDF à faire pour diminuer le crawl sur DI.COM
		if(in_array($this->debut_url,$this->debut_url_prod)){
		    $txt.= "User-agent: Ocelli\n";
		    $txt.= "Disallow: / \n"; // interdire le crawl par le robot Ocelli (globalspec). Ticket 1615
		    $txt.= "\n\n";

		    //interdire le crawl par le robot psbot et TurnitinBot . sharepoint : ID=14
		    $txt.= "User-agent: psbot \n";
		    $txt.= "Disallow: / \n";
		    $txt.= "\n\n";
		    $txt.= "User-agent: TurnitinBot \n";
		    $txt.= "Disallow: / \n";


		    $txt.= "\n\n";
		    $txt.= "User-agent: * \n";
		    // Interdiction de Crawle des images_*
		    $txt.= "Disallow: /images_".$this->siteId."/2ai/ \n";
		    // Interdiction de Crawle de la zone restricted
		    $txt.= "Disallow: /restricted/ \n";
		    $txt.= "Disallow: /r/ \n";
		    // Interdiction de Crawle pour les zone scripts, stats et test
		    $txt.= "Disallow: /scripts/ \n";
		    $txt.= "Disallow: /stats/ \n";
		    $txt.= "Disallow: /test/ \n";
			// Interdiction de crawler les /tab/
		    $txt.= "Disallow: /tab/ \n";
            $txt.= "Disallow: /pdf/tab/ \n";
            $txt.= "Disallow: /press/tab/ \n";

		    // Interdiction de Crawle des cache_*
		    $txt.= "Disallow: /cache_".$this->siteId."/ \n";
		    $txt.= "Disallow: /pdf/*/Show/ \n";
		    $txt.= "Disallow: /pdf/incat/ \n";
		    $txt.= "Disallow: /pdf/incatsoc/ \n";
		    $txt.= "Disallow: /notified- \n";
		    $txt.= "Disallow: /*favicon.ico \n";
		    $txt.= "Disallow: /*.pdf$ \n";

            if($this->siteId !== 'ae') {
                // On désactive le crawl des pages /pdf-en/, sauf sur AE.
                $txt.= "Disallow: /pdf-en/ \n";
            }
		    // disallow crawl on all ajax call
		    $txt.= "Disallow: /ajax/ \n";
		    $txt.= "Disallow: /*/ajax/ \n"; // Ajax pour langues étendues.
		    $txt.= "Disallow: /static/ressources/ \n";
            $txt.= "Disallow: /*.json$ \n";
            $txt.= "Disallow: /request*$ \n";
            $txt.= "Disallow: /images/*$ \n";
            $txt.= "Disallow: /localization/country/list.html$ \n";

            // On n'indexe pas les url pocédants dans paramètres GET (ex: http://www.archiexpo.fr/fabricant-architecture-design/chaise-design-2745.html?isNew=1).
            $txt.= "Disallow: /*?*\n";

            // On n'indexe pas les pages myspace.
            $txt.= "Disallow: /myspace/ \n";
		}
		elseif ($this->debut_url == 'img' || $this->debut_url == 'src.img') {
		    // Pour le domaine img, en première approche, on coupe tout
		    // pour tout le monde et on autorise seulement google sur
		    // quelques répertoires avec l'option non standard Allow:
		    // Note OCL 19.12.2007: on doit voir avec aposition comment modifier
		    // cette statégie à la rentrée.
		    $txt.= "User-agent: *\n";
		    $txt.= "Disallow: /\n\n";
		    $txt.= "User-agent: Googlebot\n";
			// Interdiction de Crawler des images_* dans 2ai
		    $txt.= "Disallow: /images_".$this->siteId."/2ai/ \n";
		    $txt.= "Allow: /images_".$this->siteId."/\n";
		    $txt.= "Allow: /video_".$this->siteId."/\n";
		    $txt.= "Allow: /pdf/repository_".$this->siteId."/\n\n";
		    $txt.= "User-agent: Googlebot-Image\n";
			// Interdiction de Crawler des images_* dans 2ai
		    $txt.= "Disallow: /images_".$this->siteId."/2ai/ \n";
		    $txt.= "Allow: /images_".$this->siteId."/\n";
		    $txt.= "Allow: /video_".$this->siteId."/\n";
		    $txt.= "Allow: /pdf/repository_".$this->siteId."/\n";
		}
		else{//on est pas dans une url de prod : deve, delphine, di6, ne13, ae25 : on ne laisse rien passer par le robot
		    $txt.= "User-agent: * \n";
		    $txt.= "Disallow: / \n";
		}

                $txt.= "User-agent: AdsBot-Google\n";
                $txt.= "Allow: /*?w=1";

        return $txt;
	}

}
