<?php
BackOffice::includeBFile('BView/BView.class.php');
include_once(Application::getPathBeginning().'/private/statutcom.func.php');
/**
 * Generates the Menu for Technical user
 *
 */
class BViewUnitBackOfficeDroitOnMenu extends BView {
	protected $company;

	public function __construct($company, array $additionnalData = array()) {
		parent::__construct();
		$this->ID = get_class($this);
		$this->company = $company;
		$this->csm->registerStartEval('BViewUnitBackOfficeDroitOnMenu.testclick','
			function testClic(){
				alert("Il existe des modifications coté client.\nVous pouvez les valider (ou non) dans l\'interface suivante");
				document.location = "FicheSocieteComparaison/index.php?s="+defaultParameters.s+"&w="+defaultParameters.w+"&droit=on";
			}
		');
		$this->csm->registerScriptFile('/restricted/BackOffice/BView/Company/BViewUnitBackOfficeMenu.js');
		$this->csm->registerStyle('BViewUnitBackOfficeDroitOnMenuCSS','
			#tb_info_com {
				border-left: 1px solid #FFFFFF;
				border-bottom: 1px solid #FFFFFF;
				text-align:center;
				color:#FFFFFF;
			}

			#tb_info_com td{
				border-right: 1px solid #FFFFFF;
				border-top: 1px solid #FFFFFF;
			}
		');
		$this->csm->registerHeadVar('HeadGlobalJsVar_maxProductUpdateText',Translate(2159));
	}

	/**
	 * Main method
	 */
	public function getRenderedContent() {
		return '
			<div id="bomenu" style="text-align:center;">
				<table>
					<tr>
                		<td>'.$this->getHtmlMainTable().'</td>
                		<td style="padding-left: 8px;">'.$this->getHtmlModificationStatus().$this->getHtml_Manufacturer().'</td>
					</tr>
                </table>
			</div>
		';
	}

	/**
	 * Generates the right portion of the menu[Company modification status]
	 */
	public function getHtmlModificationStatus(){
		return '
		<div '.BView::getHelpZoneBalise('droiton', 'infostatutficheonline').'>
		<table id="etat_fiche_technique" style="border:1px dotted black;height:250px;width: 300px;">
                	<tr><td>&nbsp;</td></tr>
				</table>
				</div>';
	}

	/**
	 * Generates the request table, company info status
	 */
	public function getHtmlMainTable(){
		return
            $this->getHtml_InfosFicheDi()
           . $this->getHtml_InfosCommerciales()
		;
	}

	/**
	 * Returns the html code info: status - Commercial Attaché - max number of products - nbPdf - nbPress
	 * @return unknown_type
	 */
	public function getHtml_InfosFicheDi(){
		global $s, $droit, $w, $user;
		$l = Application::getLanguage();
		$coulStat = Permissions::getColorArray();
		$coulStat = $coulStat[$this->company->getStatus()];
		$ipvnStatus = $this->company->getIVPNStatus();
		$nbMax = $this->company->getMaxProductCustomer();
		$comm = $this->company->getCommercialName();
		$tech = $this->company->getTechnicalName();
		$assocCat = $this->company->getAssoCat();
		include(Application::getPathBeginning().'/private/statutcom.inc.php'); //TODO import <.<
		return '
        <!-- getHtml_InfosFicheDi() -->
        <div '.BView::getHelpZoneBalise('droiton', 'infostatutfiche').'>
        <table cellpadding="3" style="border: 1px solid #C0C0C0; margin: 0px; width: 600px; border-collapse:collapse;background-color:'.$coulStat.';" cellspacing="0">
			<tr>
				<td style="text-align:center;color:#FFFFFF;">'.$ipvnStatus.'</td>
				<td style="text-align:center;color:#FFFFFF;">'.$StatutCom2Txt[abs($this->company->getStatus())].'</td>
				<td style="text-align:center;color:#FFFFFF;width:200px;">'.$tech.'&nbsp;/&nbsp;'.$comm.'</td>
				<td style="text-align:center;width:180px;color:#FFFFFF;">
					MAX Prod Client : <input type="text" size="3" id="MaxProductCustomer" name="MaxProductCustomer" value="'.$nbMax.'" onchange="modif_Max_Product(this);"/>
				</td>
				<td style="text-align:center;color:#FFFFFF;">'.$assocCat.'</td>
			</tr>
		</table>
		</div>
        <!-- /getHtml_InfosFicheDi() -->';
	}

	/**
	*  Shows the geographic area with poster presentation
	*/
	protected function get_geographic_area($zone_geo,$l){
		include_once(Application::getPathBeginning().'/scripts/Country.fun.php');

		if(!$l)
			$l = "Fr";

		foreach($zone_geo['IN'] as $id=>$name){
			$lazone_geo .= "+ ".getCountryName($id,$l)."<br />";
		}

		foreach($zone_geo['OUT'] as $id=>$name){
			$lazone_geo .= "- ".getCountryName($id,$l)."<br />";
		}

		return $lazone_geo;
	}

	/**
	 * Return string A table (id = tb_info_com), containing information on commercial society: Nb prod Abo end date, status and geographical area
	 */
	public function getHtml_InfosCommerciales(){
		$l= Application::getLanguage();
		$etat= ($this->company->getStatus()>0) ? "ONLINE" : "OFFLINE";
		$couleur_etat= ($this->company->getStatus()>0) ? "#00cc66" : "#FF0000";

		$html = '';

		$phrase_statut= $this->phrase_statut();
		$html.='
		<!-- getHtml_InfosCommerciales() -->
		<div '.BView::getHelpZoneBalise('droiton', 'infofichecommerciale').'>
			<table cellspacing="0" cellpadding="7" style="margin: 0px; width: 600px; margin-top: 5px;" id="tb_info_com">
				<col width="410" />
				<col width="190" />
				<tr style="height:54px;background-color:'.Application::getSiteBgColor().';">
					<td>'.$phrase_statut.'</td>
					<td style="font-weight:bold;background-color:'.$couleur_etat.';">'.$etat.'</td>
				</tr>
				<tr style="background-color:'.Application::getSiteBgColor().';">
					<td style="height: 16px;"><a style="color: #FFFFFF;" href="#" onclick="DIHelp(353);return false;">'.Translate(971).'</a></td>
					<td style="height: 16px;">'.$this->get_geographic_area($this->company->getGeographicalZones(),$l).'</td>
				</tr>
				<tr style="background-color:'.Application::getSiteBgColor().';">
					<td style="height: 19px;"><a style="color: #FFFFFF;" href="#" onclick="DIHelp(352);return false;">'.Translate(281).'</a></td>
					<td style="height: 19px;">'.$this->getDescriptionNbProd().'</td>
				</tr>
			</table>
			</div>
		<!-- /getHtml_InfosCommerciales() -->';

		return $html;
	}

	/**Additional functions needed for constructing this view**/

    /**
    * Creates the sentence status of the customer
    * @ Param $ data = tab_data test version
    * @ Return string $ sentence = sentence display status
    */
    function phrase_statut($tab_data=array()){
		global $s;
       $statut = $this->company->getStatus();
       include_once(Application::getPathBeginning().'/restricted/FicheSociete_Utils.func.php');
       include(Application::getPathBeginning().'/private/statutcom.inc.php'); //TODO import <.<
        // quand j'ai rien, je vais mettre un truc par defaut ?
        $nb_prod_abo["NbdeProdAbo"]=0;
        $date_fin_abo="0000-00-00";

        $phrase = Translate(694);
        if( ($statusText = $tab_translate_statut[$statut]) > 0 ){
	        $trad_2 = "<br /><b>".Translate($statusText)."</b>";
	        if(preg_match("/§NbProd§/",$trad_2)) $date = $date_fin_abo;
	        else $date = "";
	        if(!($date_fin_abo == "0000-00-00" && $nb_prod_abo == 0 && abs($statut) == 3)){
	            $phrase .= str_replace("§NbProd§",$nb_prod_abo,$trad_2);
	            $phrase .= " ".$date;
	        }
        }
        return $phrase;
    }

	/**Returns the number of online real product of a society formatted xhtml,
     * Is the number of products displayed on the stand of the customer, so when Social degraded
     * Is not necessarily shows the number of products online, it must be less than the maximum allowed.
     * @ Return string xhtml form the number of prod
     */
    function getDescriptionNbProd(){
    	$total_products = $this->company->getProductsCount(true);
    	$online_products = sizeof($this->company->getOnlineProductsID());
    	$offline_products = $total_products-$online_products;
    	$result="";
        $result.='<span style="color:#77FF6F;">'.$online_products.' on </span>';
        if($offline_products > 0){
            $result.='<span style="color:#FF0000;">&nbsp;&nbsp;&nbsp;'.$offline_products.' off</span>';
        }
        return $result;
    }

	public function getHtml_Manufacturer(){
		$html = '';
		if (0 <> $this->company->getExclusMAJAutomatique() ){
			$html =  '
				<br />
        		<table style="width:300px;background-color:#E20001">
					<tr>
						<td style="padding:7px 5px">
							<p style="color:#FFFFFF;">'.Translate(2559,$this->l).'</p>
						</td>
					</tr>
				</table>';
		}
		if($this->company->getJobType()=="Fabricant/Revendeur") {
			$html .=  '
				<br />
        		<table style="width:300px;background-color:#E20001">
					<tr>
						<td style="padding:7px 5px">
							<p style="color:#FFFFFF;">'.Translate(1756,$this->l).'</p>
						</td>
					</tr>
				</table>';
		}
		return $html;
	}


}
?>
