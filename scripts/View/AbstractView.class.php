<?php
include_once(Application::getPathBeginning().'/scripts/AbstractClass.class.php');

abstract class AbstractView extends AbstractClass {
	/**
	 * Use cache or not
	 * @var bool
	 */
	protected $enableCache = FALSE;
	/**
	 * Contain the view HTML string
	 * @var string
	 */
	protected $htmlContent = FALSE;
	/**
	 * Cache file extension
	 * @var string
	 */
	protected $_typeFile = '.html';
	/**
	 * @var array
	 */
	protected $registeredJS = array(
		'HeadVar'			   => array(),
		'HeadVarNonEncoded'	   => array(),
		'HeadVarRow'		   => array(),
		'HeadVarRowNonEncoded' => array(),
		'ScriptFiles'		   => array(),
		'StartEvals'		   => array(),
		'EndEvals'			   => array(),
		'HeadEvals'			   => array()
	);
	/**
	 * @var array
	 */
	protected $registeredCSS = array(
		'CssFiles'	=> array(),
		'CssStyles'	=> array()
	);

	public function __construct() {
		//If the view can be cached, we call the parent constructor to do it
		if ($this->enableCache) {
			parent::__construct(get_class($this), $this->ID, $this->_language);
		}
	}

	public function InitElementFromBDD() {
	}

	private function registerJsAndCssClientScripts() {
		$this->includeCSS();
		$this->includeJS();
		$CSM = Application::getPage()->getCSM();
		if (is_array($this->registeredJS['HeadVar']) && count($this->registeredJS['HeadVar'])) {
			foreach ($this->registeredJS['HeadVar'] as $name => $value) {
				$CSM->registerHeadVar($name, $value);
			}
		}
		if (is_array($this->registeredJS['HeadVarNonEncoded']) && count($this->registeredJS['HeadVarNonEncoded'])) {
			foreach ($this->registeredJS['HeadVarNonEncoded'] as $name => $value) {
				$CSM->registerHeadVar($name, $value, FALSE);
			}
		}
		if (is_array($this->registeredJS['HeadVarRow']) && count($this->registeredJS['HeadVarRow'])) {
			foreach ($this->registeredJS['HeadVarRow'] as $name => $row) {
				foreach ($row as $key => $value) {
					$CSM->registerHeadVarRow($name, $key, $value);
				}
			}
		}
		if (is_array($this->registeredJS['HeadVarRowNonEncoded']) && count($this->registeredJS['HeadVarRowNonEncoded'])) {
			foreach ($this->registeredJS['HeadVarRowNonEncoded'] as $name => $row) {
				foreach ($row as $key => $value) {
					$CSM->registerHeadVarRow($name, $key, $value, FALSE);
				}
			}
		}
		if (is_array($this->registeredJS['ScriptFiles']) && count($this->registeredJS['ScriptFiles'])) {
			$CSM->registerScriptFile($this->registeredJS['ScriptFiles']);
		}
		if (is_array($this->registeredJS['HeadEvals']) && count($this->registeredJS['HeadEvals'])) {
			foreach ($this->registeredJS['HeadEvals'] as $key => $scripts) {
				$CSM->registerHeadEval($key, $script);
			}
		}
		if (is_array($this->registeredJS['StartEvals']) && count($this->registeredJS['StartEvals'])) {
			foreach ($this->registeredJS['StartEvals'] as $context => $scripts) {
				foreach ($scripts as $key => $script) {
					$CSM->registerStartEval($key, $script, $context);
				}
			}
		}
		if (is_array($this->registeredJS['EndEvals']) && count($this->registeredJS['EndEvals'])) {
			foreach ($this->registeredJS['EndEvals'] as $context => $scripts) {
				foreach ($scripts as $key => $script) {
					$CSM->registerEndEval($key, $script, $context);
				}
			}
		}
		if (is_array($this->registeredCSS['CssFiles']) && count($this->registeredCSS['CssFiles'])) {
			$CSM->registerCssFile($this->registeredCSS['CssFiles']);
		}
		if (is_array($this->registeredCSS['CssStyles']) && count($this->registeredCSS['CssStyles'])) {
			foreach ($this->registeredCSS['CssStyles'] as $key => $style) {
				$CSM->registerStyle($key, $style);
			}
		}
	}

	/**
	 * Return directly attribute htmlContent if it is initialized or initialize this attribute before return it.
	 * @return string
	 */
	public function getRenderedContent() {
	    if ($this->htmlContent === FALSE) {
			$this->getElementData();
			$this->htmlContent = $this->initHtmlContent();
			if (!empty($this->htmlContent)) {
    			if ('DEV' === Application::getContext() && Application::getDebug()) {
    				$this->htmlContent = '<span class="viewwrapper ' . get_class($this) . '" id="' . get_class($this) . '_' . rand() . '">' . $this->htmlContent . "</span>";
    			}
			}
		}
		$this->registerJsAndCssClientScripts();
		return $this->htmlContent;
	}

	/**
	 * All calls to Client Script Manager to include CSS files necessary to display the view.
	 * When overloading it is necessary to call parent method.
	 */
	protected function includeCSS() {
		$this->registerCssFile('/scripts/View/AbstractView.tpl.css');
	}

	/**
	 * All calls to Client Script Manager  to include Javascript file necessary to display the view.
	 */
	protected function includeJS() {
		return NULL;
	}

	/**
	 * @param string $varName
	 * @param mixed $varValue
	 * @param bool $encode [optional]
	 */
	protected function registerHeadVar($varName, $varValue, $encode = TRUE) {
		if ($encode) {
			$this->registeredJS['HeadVar'][$varName] = $varValue;
		}
		else{
			$this->registeredJS['HeadVarNonEncoded'][$varName] = $varValue;
		}
	}

	/**
	 * @param string $varName
	 * @param string $rowKey
	 * @param mixed $rowValue
	 * @param bool $encode [optional]
	 */
	protected function registerHeadVarRow($varName, $rowKey, $rowValue, $encode = TRUE) {
		if ($encode) {
			$tempHeadVars = $this->registeredJS['HeadVarRow'];
        } else {
    		$tempHeadVars = $this->registeredJS['HeadVarRowNonEncoded'];
    	}
		if (!isset($tempHeadVars[$varName])) {
			$tempHeadVars[$varName] = array();
		}
		$tempHeadVars[$varName][$rowKey] = $rowValue;
		if ($encode) {
			$this->registeredJS['HeadVarRow'] = $tempHeadVars;
        } else {
    		$this->registeredJS['HeadVarRowNonEncoded'] = $tempHeadVars;
    	}
    }

	/**
	 * @param mixed $fileNames
	 */
	protected function registerScriptFile($fileNames) {
		if (!is_array($fileNames)) {
			$fileNames = array($fileNames);
		}
		foreach ($fileNames as $fileName) {
			$this->registeredJS['ScriptFiles'][$fileName]=$fileName;
		}
	}

/**
	 * registerScriptJquery
	 * Definir si la page en cours doit charger JQuery
	 * @param bool $minified Definir la version de JQuery à utiliser (minified (par defaut) ou non)
	 */
	public function registerScriptJquery($minified = TRUE) {
	    Application::getPage()->getCSM()->registerScriptJquery($minified);
	}

	/**
	 * @param string $key
	 * @param string $script
	 */
	protected function registerHeadEval($key, $script) {
		$this->registeredJS['HeadEvals'][$key] = $script;
	}

	/**
	 * @param string $key
	 * @param string $script
	 * @param string $context [optional]
	 */
	protected function registerStartEval($key, $script, $context = 'document') {
		$context = mb_strtolower($context, PROJECT_CHARSET);
		if (!in_array($context, array('document', 'window', 'inline'), TRUE)) {
			$context = 'document';
		}
		$this->registeredJS['StartEvals'][$context][$key]=$script;
	}

	/**
	 * @param string $key
	 * @param string $script
	 * @param string $context [optional]
	 */
	protected function registerEndEval($key, $script, $context = 'document') {
		$context = mb_strtolower($context, PROJECT_CHARSET);
		if (!in_array($context, array('document', 'window', 'inline'), true)) {
			$context = 'document';
		}
		$this->registeredJS['EndEvals'][$context][$key] = $script;
	}

	/**
	 * @param mixed $fileNames
	 */
	protected function registerCssFile($fileNames) {
		if (!is_array($fileNames)) {
			$fileNames = array($fileNames);
		}
		foreach ($fileNames as $fileName) {
			$this->registeredCSS['CssFiles'][$fileName] = $fileName;
		}
	}

	/**
	 * @param string $key
	 * @param string $style
	 */
	protected function registerStyle($key, $style) {
		$this->registeredCSS['CssStyles'][$key] = $style;
	}

	/**
	 * View needs datas and this methos is used to set up data with Element or AdditionnalData
	 */
	abstract protected function getElementData();

	/**
	 * Initialize attribute htmlcontent
	 */
	abstract protected function initHtmlContent();

	/**
	 * Return an unique ID for each visual
	 */
	protected function getUniqueID() {}
}
?>
