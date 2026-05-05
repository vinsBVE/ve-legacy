<?php
BackOffice::includeBFile('BView/BView.class.php');
/**Purpose: To create the View for KWRefManagement
 */

class BViewUnitKWRefManagement extends BView {
	protected $company;
	public $title;

	/**
	 * set flag for display
	 */
	public $display_getHtml_googleButton;

    /**
     * Nombre de Kwref situé dans le top 9 Google.
     *
     * @var integer $nbKwrefInTop9
     */
    private $_isKwrefInTop9 = FALSE;

	/**
	 *
	 * @param $company         - Class BClassCompany
	 */
	public function __construct($company) {
		$this->ID = get_class($this);
		parent::__construct();
		$this->includeFiles(__FILE__, FALSE, TRUE);
		$this->company = $company;
		$this->title = Translate(2004);
		$this->display_getHtml_googleButton = FALSE;
		$this->csm->registerStyle('BViewUnitKWRefManagement.kwRef','
			#KWRefArray, #KWRefArray table {
				border-spacing: 0px;
				border-collapse: collapse;
				background-color: #FFFFFF;
				border: #C0C0C0 1px solid;
			}
			#KWRefArray th {
				font-size: 8pt;
				text-align: center;
				background-color: #F3F3F3;
				border: #C0C0C0 1px solid;
			}
			#KWRefArray td {
				vertical-align: middle;
				line-height: 150%;
			}
			#KWRefArray .kwrPos {
				width: 50px;
				text-align: center;
				background-color: #F3F3F3;
				border-left: #C0C0C0 1px solid;
				border-right: #C0C0C0 1px solid;
			}
			#KWRefArray .kwrPos a {
				text-decoration: none;
			}
			#KWRefArray .kwrWord {
				width: 180px;
				border-right: #C0C0C0 1px solid;
			}
			#KWRefArray td.kwrWord {
				text-align: left;
			}
			#KWRefArray .excelent, #KWRefArray .excelent a {
				color: #FF0000;
				font-weight: bold;
			}
			#KWRefArray .good, #KWRefArray .good a {
				color: #000000;
				font-weight: bold;
			}
			#KWRefArray .bad, #KWRefArray .bad a {
				color: #000000;
				font-weight: normal;
			}
			#KWRefArray .veryBad, #KWRefArray .veryBad a {
				color: #000000;
				font-weight: normal;
			}
			#KWRefArray .none .kwrPos, #KWRefArray .none .kwrWord {
				color: #000000;
				font-weight: normal;
				font-weight: normal;
				border: #C0C0C0 1px solid;
				line-height: 100%;
			}
			#KWRefArray .none .kwrWord {
				background-color: #FF9D9A;
			}');
	}

	public function getRenderedContent() {
		return '<div id="kwRef_unit_main" style="padding-bottom:8px;padding-top:8px;">'
			.$this->getHtml_googleButton()
			.$this->getHtml_title()
			.$this->getHtml_TestCompanyName()
			.$this->getHtml_RecapKwRef()
			.'
			<br />
			</div>';
	}

	/**
	 * Returns html code to do some research on the name of the company on overture and google
	 */
	public function getHtml_TestCompanyName(){
		if(!$this->display_getHtml_googleButton)
        return '
        <!-- getHtml_TestCompanyName() -->
		<br/><br/>
		<div '.BView::getHelpZoneBalise('droiton', 'infosboutonouvgg').'>
			<a href="http://www.google.fr/search?hl=fr&q=%22'.urlencode($this->company->getName()).'%22&meta=" target="_blank">'.$this->company->getName().' '.Translate(1168).' Google</a>
		</div>
		<br />
        <!-- getHtml_TestCompanyName() -->';
	}

	public function getHtml_title(){
		return '<div class="titre">'.$this->title.'</div>';
	}

	public function getHtml_googleButton()
    {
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

		if ($this->display_getHtml_googleButton && TRUE === $this->_isKwrefInTop9)
			return '<div style="position: relative; float: right; margin-right: 30px; z-index: 9999"><button onclick="popupGoogleRank(defaultParameters.s,defaultParameters.w); return false;">'.Translate(2005).'</button></div>';
	}
   /**
     * Returns the html code displaying kwref associated with the plug kw
     * Redefined (empty) by Guest
     * Redefined  by Droit DI
     */
    function getHtml_RecapKwRef()
    {
        $KWRefList = $this->company->getKWRefListWithGoogleRank();
        $maxWordsCount = 0;
        $arrKwrefPosition = array();

        foreach ($KWRefList as $KWRef) {
            foreach ($KWRef as $keyKwref => $kwref) {
                $siteBean = WebContextManagerImpl::getSiteBean();
                $kwrefPositionBeanList = Application::getKwrefPositionManagerInstance()->getListKwrefPositionBean($siteBean, $keyKwref);

                $arrkwrefPositionBean = $kwrefPositionBeanList->toArray();

                if (5 > sizeof($arrkwrefPositionBean)) {
                    foreach (Application::getAllLanguage() as $language) {
                        if (TRUE === empty($arrkwrefPositionBean[$language])) {
                            $kwrefPositionBean = new KwrefPositionBean();
                            $kwrefPositionBean->setKwref($kwref[$language]);
                            $kwrefPositionBean->setKwrefId($keyKwref);
                            $kwrefPositionBean->setKwrefPositionOnGoogle(0);
                            $kwrefPositionBeanList->add($language, $kwrefPositionBean);
                        }
                    }
                }

                foreach ($kwrefPositionBeanList as $keyPosition => $kwrefPositionBean) {
                    $arrKwrefPosition[$kwrefPositionBean->getKwrefId()][$keyPosition]['variant'] = $kwrefPositionBean->getKwref();
                    $arrKwrefPosition[$kwrefPositionBean->getKwrefId()][$keyPosition]['pos'] = $kwrefPositionBean->getKwrefPositionOnGoogle();
                }
            }
        }

        $this->langToDom = Application::getDomainByLanguage();

        foreach (Application::getAllLanguage() as $lang) {
            $KWRefList[$lang] = $KWRefList['Null'];

            if (FALSE === is_array($KWRefList[$lang])) {
                // Permet d'éviter les warning PHP levés lorsque $KWRefList[$lang] n'est pas un tableau.
                continue;
            }

            foreach ($KWRefList[$lang] as $KWRef) {

                $KWRefList[$lang][$KWRef['ID']]['variant'] = $arrKwrefPosition[$KWRef['ID']][$lang]['variant'];

                if (0 == $arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos']) {
                    $KWRefList[$lang][$KWRef['ID']]['pos'] = '200';
                    $KWRefList[$lang][$KWRef['ID']]['cssClass'] = 'bad';
                } else if ($arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos'] <= 5) {
                    $KWRefList[$lang][$KWRef['ID']]['pos'] = $arrKwrefPosition[$KWRef['ID']][$lang]['pos'];
                    $KWRefList[$lang][$KWRef['ID']]['cssClass'] = 'excelent';
                } else if ($arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos'] > 5 && $arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos'] < 10) {
                    $KWRefList[$lang][$KWRef['ID']]['pos'] = $arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos'];
                    $KWRefList[$lang][$KWRef['ID']]['cssClass'] = 'good';
                } else {
                    $KWRefList[$lang][$KWRef['ID']]['pos'] = $arrKwrefPosition[$KWRef['ID']][strtolower($lang)]['pos'];
                    $KWRefList[$lang][$KWRef['ID']]['cssClass'] = 'bad';
                }
            }

            if (count($KWRefList[$lang]) > $maxWordsCount) {
                $maxWordsCount = count($KWRefList[$lang]);
            }
        }


        unset($KWRefList['Null']);

        $out = '
        <!-- getHtml_RecapKwRef() abs-->
        <br />
        <div id="gestion_kws" style="visibility:visible">
        <div style="position:relative;">
        <div ' . BView::getHelpZoneBalise('droiton', 'infostabresultgg') . '>
			<table id="KWRefArray" style="' . ((!BackOffice::isAdmin()) ? 'width:97%;' : '') . '">
				<tr>';
        foreach (Application::getAllLanguage() as $language) {
            $out.='
				<th class="kwrPos">GG</th>
				<th class="kwrWord">' . $this->renderFlag($language, '', true) . '</th>
                                <th class="kwrPos">Status</th>
			';
        }
        $out.='
				</tr>';
        $tabResult = array();
        for ($i = 0; $i < $maxWordsCount; $i++) {
            $out.='
				<tr>';

            foreach (Application::getAllLanguage() as $lang) {
                foreach ($KWRefList[$lang] as $KWRef) {
                    if ($KWRef[$lang] == '') {
                        unset($KWRefList[$lang][$KWRef['ID']]);
                    }
                }

                Application::getKwrefPositionManagerInstance()->arrSortByPos($KWRefList[$lang], 'pos');
                $kwref = array_shift($KWRefList[$lang]);

                if (1 == $kwref["NivRef" . $lang]) {
                    $NivRefColor = 'style="background-color: #FF9D9A;"';
                } else {
                    $NivRefColor = '';
                }

                $out.='
			         <td class="kwrPos ' . $kwref['cssClass'] . '">';

                if (100 == $kwref['pos']) {
                    $kwref['pos'] = '100+';
                } else if (200 == $kwref['pos']) {
                    $kwref['pos'] = 'nc';
                }

                $arrLocalisation = ApplicationConst::$localisationByExtension;

                if('nc' != $kwref['pos']){
				    $out.='<a href="http://www.google.'.$this->langToDom[$lang].'/search?q=' . mb_strtolower(str_replace(' ', '+', $kwref['variant']), PROJECT_CHARSET) . '&hl='.$this->langToDom[$lang].'&gl='.$arrLocalisation[$this->langToDom[$lang]].'&sa=N&pws=0&nfpr=1 " onclick="window.open(this.href); return false;">'. $kwref['pos'] .'</a>';
				}
				else {
                    $out.='<a href="http://www.google.'.$this->langToDom[$lang].'/search?q=' . mb_strtolower(str_replace(' ', '+', $kwref[$lang]), PROJECT_CHARSET) . '&hl='.$this->langToDom[$lang].'&gl='.$arrLocalisation[$this->langToDom[$lang]].'&sa=N&pws=0&nfpr=1 " onclick="window.open(this.href); return false;">'. $kwref['pos'] .'</a>';
				}

                // droit = Commercial ajout des checkbox
                if (($kwref['pos'] > 0) && ($kwref['pos'] < 9) && $this->display_getHtml_googleButton) {
                    $out.= '<input type="checkbox" name="IDForGoogleRank[' . $lang . '_' . $kwref['ID'] . ']" checked="checked"/>';
                }

				// Remplacer le '§' par '' pour la langue allemande
	            if(FALSE !== mb_strpos($kwref[$lang], '§', 0, PROJECT_CHARSET) && 'De' == $lang) {
			        $kwref[$lang] = str_replace('§', '', $kwref[$lang]);

                }

                $out.='
				</td>
				<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord '.$kwref['cssClass'].(mb_strlen($kwref['cssClass'], PROJECT_CHARSET) ? ' clickNcopy' : '' ).'"  '. $NivRefColor.'>'.$kwref[$lang].'</td>';

                if ($kwref['status'] === 'WIP') {
                    $out .= '<td> Non traité </td>';
                } else {
                    $out .= '<td> Finalisé </td>';
                }
            }

            $out.='
				</tr>';
        }


        $out.='
			</table>
			</div>';

        $out.='
			</div>
        </div>
        <!-- getHtml_RecapKwRef() -->';
        return $out;
    }

}
?>
