<?php
include_once Application::getPathBeginning() . '/restricted/FicheSocieteDroitStag.class.php';
/**
 * Classe FicheSocieteStagiaire
 *
 * classe décrivant la fiche société coté client. \n
 * Notes: <br>
 * 1
 * Toute méthode du type getHtmlXxx() doit être déclarée (à vide ou non) dans la classe mère et rajoutée dans la méthode
 * getHtml() de la classe mère.
 * La méthode getHtml() peut être redéfinie ici si on désire utiliser un ordre d'appel différent que celui défini
 * dans la classe mère
 *
 */
class FicheSocieteCommercial extends FicheSocieteDroitStag {

	public function __construct($s, $w, $accueil=false){
		$this->droit = 'commercial';
		$this->profil = 'COMMERCIAL';
		parent::FicheSocieteDroitStag($s,$w, $accueil);
	}
	/**
	 * Retourne code html affichant les kwref associés aux kw de la fiche
	 * @param [option=null] $helpzone Objet de la classe note.class.php pour l'ajout des zones d'aide
	 * @return string (code html)
	 */
	function getHtml_RecapKwRef($helpzone = NULL)
    {
        $_isKwrefInTop9 = FALSE;
        $KWRefList = $this->company->getKWRefListWithGoogleRank();

		foreach ($KWRefList as $KWRef) {
            foreach ($KWRef as $keyKwref => $kwref) {
				$siteBean = WebContextManagerImpl::getSiteBean();
				$kwrefPositionBeanList = Application::getKwrefPositionManagerInstance()->getListKwrefPositionBean($siteBean, $keyKwref);
				$arrkwrefPositionBean = $kwrefPositionBeanList->toArray();

				foreach ($arrkwrefPositionBean as $kwrefPositionBean) {
                    $pos = (int)$kwrefPositionBean->getKwrefPositionOnGoogle();
                    if (0 < $pos && 9 > $pos) {
                        $this->_isKwrefInTop9 = TRUE;
                        break;
                    }
				}

                if (TRUE === $this->_isKwrefInTop9) {
                    break;
                }
            }

            if (TRUE === $this->_isKwrefInTop9) {
                break;
            }
        }

		$out = '
		<!-- getHtml_RecapKwRef() stag-->
		<div id="gestion_kws">';
        if (TRUE === $_isKwrefInTop9) {
			$out .= '<div style="position: relative; float: right; margin-right: 30px; z-index: 9999">
			  <button onclick="popupGoogleRank(' . $this->societe['ID'] . ', \'' . $this->w . '\'); return false;">Positions Google</button>
			</div>';
        }
		$out .= '<div class="titre">KwRefs Associés à la fiche</div>
			<br/>
			<div ' . ((isset($helpzone)) ? $helpzone->InTheBalise() : '') . ' style="margin-left: 10px; margin-right: 10px; position: relative;">';

		$maxWordsCount = 0;
		foreach (Application::getAllLanguage() as $lang) {
			if (count($KWRefList[$lang]) > $maxWordsCount) {
				$maxWordsCount = count($KWRefList[$lang]);
			}
		}
		$out.='
		<table id="KWRefArray">
			<tr>';
		foreach(Application::getAllLanguage() as $lang) {
			$out.='
				<th class="kwrPos">GG</th>
				<th class="kwrWord"><img src="/images_'.$this->SITE_ID.'/2ai/flag-'.$lang.'.gif" alt="'.$lang.'"/></th>';
		}
		$out.='
			</tr>';
		for($i=0; $i<$maxWordsCount; $i++) {
			$out.='
			<tr>';
			foreach(Application::getAllLanguage() as $lang) {
				$kwref = array_shift($KWRefList[$lang]);
				if(is_null($kwref)){
					$kwref = array('pos' => '', 'Word' => '&nbsp;', 'cssClass' => '');
				}
				$out.='
					<td class="kwrPos '.$kwref['cssClass'].'">';
				if (mb_strlen($kwref['pos'], PROJECT_CHARSET) == 0) {
					$out.='&nbsp;';
				}
				else {
					$out.='<a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref['Word']), PROJECT_CHARSET) . '" onclick="window.open(this.href); return false;">'.$kwref['pos'].'</a>';
					if(($kwref['pos'] > 0) && ($kwref['pos'] < 9)) {
						$out.='<input type="checkbox" name="IDForGoogleRank['.$lang.'_'.$kwref['ID'].']" checked="checked"/>';
					}
				}
				$out.='
				</td>
				<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord '.$kwref['cssClass'].(mb_strlen($kwref['cssClass'], PROJECT_CHARSET) ? ' clickNcopy' : '' ).'">'.$kwref['Word'].'</td>';
			}
			$out.='
			</tr>';
		}
		if (array_key_exists('NC',$KWRefList)) {
			foreach($KWRefList['NC'] as $kwref) {
				$out.='
			<tr>';
				foreach(Application::getAllLanguage() as $lang) {
					if (mb_strpos($kwref[$lang], '§', 0, PROJECT_CHARSET) === false) {
						$out.='
				<td class="kwrPos '.$kwref['cssClass'].'">';
						if(mb_strlen($kwref['pos'], PROJECT_CHARSET) == 0) {
							$out.='&nbsp;';
						}
						else {
							$out.='
						<a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref['Word']), PROJECT_CHARSET) . '" onclick="window.open(this.href);return false;">'.$kwref['pos'].'</a>';
						}
						$out.='
				</td>
				<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord clickNcopy">'.$kwref['Word'].'</td>';
					}
					else {
						$out.='
				<td class="kwrPos">&nbsp;</td>
				<td class="kwrWord" style="background-color: #FFFFFF;">&nbsp;</td>';
					}
				}
				$out.='
			</tr>';
			}
		}
		if (array_key_exists('Null',$KWRefList)) {
			foreach($KWRefList['Null'] as $kwref) {
				$out.='
			<tr class="none">';
				foreach(Application::getAllLanguage() as $lang) {
					if (mb_strpos($kwref[$lang], '§', 0, PROJECT_CHARSET) === false) {
						$out.='
				<td class="kwrPos"><a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref[$lang]), PROJECT_CHARSET) . '" onclick="window.open(this.href); return false;">-</a></td>
				<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord '.$kwref['cssClass'].(mb_strlen($kwref['cssClass'], PROJECT_CHARSET) ? ' clickNcopy' : '' ).'">'.$kwref[$lang].'</td>';
					}
					else {
						$out.='
				<td class="kwrPos">&nbsp;</td>
				<td class="kwrWord" style="background-color: #FFFFFF;">&nbsp;</td>';
					}
				}
				$out.='
			</tr>';
			}
		}
		$out.='
		</table>';
		$obj = array();
		if (isset($this->langToDom) && is_array($this->langToDom)) {
			foreach($this->langToDom as $lg => $dom) {
				$obj[] = $lg.': "'.$dom.'"';
			}
		}
		$obj = '{ '.implode(', ', $obj).' }';
		$out.='
		<script type="text/javascript">
			//<![CDATA[
			var lg2dom = '.$obj.';

			if(window.clipboardData) {
				$(\'.clickNcopy\').css(\'cursor\', \'pointer\').attr(\'title\', \'Click to copy to clipboard with google search link\').click(function(elem) {
					var hl = $(this).attr(\'id\').match(/[a-z]{2}$/i).shift();
					var get = {
						hl: hl,
						q: $(this).text()
					}
					var url = \'http://www.google.\' + lg2dom[get.hl] + \'/search?\' + $.param(get).toLowerCase();
					var copytext = $(this).text() + \' : \' + url;
					window.clipboardData.setData(\'Text\', copytext);
				});
			}
			//]]>
		</script>
		</div>
		</div>
		<!-- getHtml_RecapKwRef() -->';
		return $out;
	}
}
?>
