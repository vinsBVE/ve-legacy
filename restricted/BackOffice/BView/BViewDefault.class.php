<?php
BackOffice::includeBFile('BView/BView.class.php');
class BViewDefault extends BView{

	protected $frameTitles = array(
		 'error'	=> 2066
		,'warning'	=> 2067
		,'loading'	=> 2068
		,'confirm'	=> 2069
		,'info'		=> 2070
	);

	function __construct(){
		parent::__construct();
		$this->includeFiles(__FILE__,true,true);
	}

	public function renderContent(){
		// text for the frames:
		$this->csm->registerHeadVar('HeadGlobalJsVar_loading',Translate(1218));
		$this->csm->registerHeadVar('HeadGlobalJsVar_onCANCEL',Translate(686));
		$this->csm->registerHeadVar('HeadGlobalJsVar_onOK',Translate(816));
		$this->csm->registerHeadVar('HeadGlobalJsVar_backofficeIcons',$this->backofficeIcons);

        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
		foreach( $this->frameTitles as $name => $dico ){
			$this->frameTitles[$name] = $textCleaningHelper->ucFirst(Translate($dico));
		}
		$this->csm->registerHeadVar('HeadGlobalJsVar_frameTitles',$this->frameTitles);
		$this->csm->registerHeadVar('HeadGlobalJsVar_setDataFAIL','$(\''.$this->renderButton16('error',' ').'\')',false);
		$this->csm->registerHeadVar('HeadGlobalJsVar_setDataWIN','$(\''.$this->renderButton16('ok',' ').'\')',false);
        $this->csm->registerCssFile('/restricted/css/idptext-rewrite.tpl.css');
		if( !BackOffice::isClient() ){ //helpzone ladivhelp
			global $arHelpZoneStyle;
			if(!empty($arHelpZoneStyle)){
				include_once(Application::getPathBeginning().'/restricted/helpZone/helpZoneAffichage.class.php');
				initAide(false);
				$this->csm->registerHeadVar('HeadGlobalJsVar_useNewHelpzone',false);
			}else{
				$this->csm->registerHeadVar('HeadGlobalJsVar_useNewHelpzone',true);
			}
			$this->csm->registerStyle('helpZoneStyle', '#ladivhelp p{margin:0px;padding:0px;}');
            $this->csm->registerScriptFile('/restricted/fckeditor/fckeditor.js');
            $this->csm->registerScriptFile('/restricted/helpZone/helpZone.js');
            $this->csm->registerScriptFile('/lib/jquery/plugins/jquery.helpzone.js');
            $this->csm->registerCssFile('/restricted/helpZone/helpzone.css');
		}
		return '
			<div id="globalFrameTEXT" style="text-align: center;"></div>
			<div id="textFrame" style="display: none;">
				<table style="width: 100%;height: 96px;">
					<tr>
						<td style="vertical-align: middle;">
							'.$this->renderButton32('info',' id="textIcon"').'
						</td>
						<td style="vertical-align: middle;text-align: center;" id="textContent">
							text
						</td>
					</tr>
				</table>
			</div>
		';
	}

	public function getHelpProduct() {
	    return '
	    		<div id="ladivhelp" style="display:none; position: absolute; z-index:1015;"></div>
	    		<div id="globalFrameHTML" style="text-align: center;"></div>
	    	   ';
	}

}
?>
