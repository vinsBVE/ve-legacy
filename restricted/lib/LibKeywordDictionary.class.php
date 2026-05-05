<?php
include_once(Application::getPathBeginning()."/restricted/lib/PHPExec.class.php");

/**
 * providing suggestion based on the search keyword
 */
class LibKeywordDictionary {

	public static function suggest($searchedSentence, $language, &$isSuggestedKeywordRetrieved) {
		$suggestedKeyword = '';

		$pspellFileName = Application::getSiteId().'_dictionnaire_'.ucfirst($language).'.pws';
		$pspellFile = '/home/dirind/tmp_ressources/'.$pspellFileName;
		$originalPspell = '/home/dirind/www/www/private/'.$pspellFileName;
		$pspellCmd = array(
							'rm -f '.$pspellFile,
							'cp -u '.$originalPspell.' '.$pspellFile
		);

		if(file_exists($pspellFile) && file_exists($originalPspell)){
			$comment = date("YmdH", filemtime($pspellFile)).' < '.date("Ymd").'05 && '.filesize($originalPspell).'> 1000 ';
			if((date("YmdH",filemtime($pspellFile)) < date("Ymd").'05') && (filesize($originalPspell) > 1000)){
				Application::getNoteDebug()->Comment("on met à jour le dico car il date d'hier ".$comment);
				foreach($pspellCmd as $cmd) {
					//Save into PHPExec, then run command.  Send mail for errors.
					if(PHPExec::isValidAbsolutePath($originalPspell) && PHPExec::isValidLanguage($language)){
						PHPExec::run($cmd, $out, $int_val);
					}
					else{
						PHPExec::notifyValidationError();
					}
					Application::getNoteDebug()->Comment("cmd = ".$cmd, $out[0]);
				}
			}
			else{
				Application::getNoteDebug()->Comment("le dico est à jour ".$comment);
			}
		}
		else if(file_exists($originalPspell) ) {
			foreach($pspellCmd as $cmd) {
				//Save into PHPExec, then run command.  Send mail for errors.
				if(PHPExec::isValidAbsolutePath($originalPspell) && PHPExec::isValidLanguage($language)){
					PHPExec::run($cmd, $out, $int_val);
				}
				else{
					PHPExec::notifyValidationError();
				}
				Application::getNoteDebug()->Comment("on recup le dico car inexistant : ".$cmd, $out[0]);
			}
		}

		if(file_exists($pspellFile)){
			ob_start();
			error_reporting(E_ALL);
			$language = strtolower($language);
			$pspellLink = pspell_new_personal($pspellFile,$language,"","","",PSPELL_FAST);
			$pspellConfig = pspell_config_create ($language);
			pspell_config_personal ($pspellConfig, $pspellFile);
			$pspellLink = pspell_new_config ($pspellConfig);
			$warning = ob_get_clean();
			error_reporting(0);
			Application::getNoteDebug()->Comment("Initialisation PSPELL avec dico perso ".$pspellFile , !$pspellLink.$warning );
			if($pspellLink) {
				// Suggestion using pspell
				if(!pspell_check($pspellLink, $searchedSentence)){
					$isSuggestedKeywordRetrieved = true;
					$words = explode(" ",$searchedSentence);
					foreach( $words as $index => $word) {
						if (mb_strlen($word, PROJECT_CHARSET) > 2) {
							$suggestions = pspell_suggest($pspellLink, $word);
							if($suggestions){
								$suggest[0][] = $suggestions[0];
							}
						}
						else{
							$suggest[0][] = $word;
						}
					}
					if($suggest){
						for($i=0;$i< count($suggest);$i++) {
							if(join(" ",$suggest[$i]) != $searchedSentence) {
								$suggestedKeyword = join(" ",$suggest[$i]);
							}
						}
					}
				}
			}

			return $suggestedKeyword;
		}
	}


}
?>
