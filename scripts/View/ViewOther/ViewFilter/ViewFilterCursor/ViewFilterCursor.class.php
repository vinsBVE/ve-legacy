<?php
require_once(Application::getPathBeginning() . '/scripts/View/ViewOther/ViewFilter/AbstractViewFilter.class.php');

class ViewFilterCursor extends AbstractViewFilter
{

    /**
     * @var float
     */
    protected $_minLimit;

    /**
     * @var float
     */
    protected $_maxLimit;

    /**
     * @var float
     */
    protected $_currentMinValue;

    /**
     * @var float
     */
    protected $_currentMaxValue;

    /**
     * @var string
     */
    protected $_minAttributeName;

    /**
     * @var string
     */
    protected $_maxAttributeName;

    /**
     * @var int
     */
    protected $_stepValue;

    /**
     * @var int
     */

    const SLIDER_STEP_RATIO = 5;

    /**
     * @var string
     */
    protected $_standardUnit = '';

    /**
     * @var string
     */
    protected $_alternativeUnit = '';

    /**
     * @var float
     */
    protected $_conversionRate = false;

    /**
     * @var bool
     */
    protected $_useFilterLength = false;

    /**
     * @var string
     */
    protected $_useFilterPrice;

    /**
     * @var string
     */
    protected $_useFilterYear;

    /**
     * @param string $filterId
     * @param float $minLimit
     * @param float $maxLimit
     * @param float $currentMinValue
     * @param float $currentMaxValue
     * @param string $minAttributeName
     * @param string $maxAttributeName
     * @param string $label
     * @param string $postFormName
     * @param string $defaultActionUrl [optional]
     * @param string $standardUnit [optional]
     * @param string $alternativeUnit [optional]
     * @param float $conversionRate [optional]
     */
    public function __construct($filterId, $minLimit, $maxLimit, $currentMinValue, $currentMaxValue, $minAttributeName, $maxAttributeName, $label, $postFormName, $defaultActionUrl = false, $standardUnit = '', $alternativeUnit = '', $conversionRate = false, $useFilterLength = false, $useFilterPrice = false, $useFilterYear = false)
    {
        $this->_minLimit = $minLimit;
        $this->_maxLimit = $maxLimit;
        if ($currentMinValue !== false) {
            $this->_currentMinValue = $currentMinValue;
        } else {
            $this->_currentMinValue = $this->_minLimit;
        }
        if ($currentMaxValue !== false) {
            $this->_currentMaxValue = $currentMaxValue;
        } else {
            $this->_currentMaxValue = $this->_maxLimit;
        }
        $this->_minAttributeName = $minAttributeName;
        $this->_maxAttributeName = $maxAttributeName;
        $this->_useFilterLength = $useFilterLength;
        if (preg_match('/Length/', $filterId)) {
            $this->_stepValue = 0.1;
        } else {
            $this->_stepValue = 1;
        }
        $this->_standardUnit = $standardUnit;
        $this->_alternativeUnit = $alternativeUnit;
        $this->_conversionRate = $conversionRate;
        $this->_useFilterPrice = $useFilterPrice;
        $this->_useFilterYear = $useFilterYear;
        parent::__construct($filterId, $label, $postFormName, $defaultActionUrl);
    }

    /**
     * @return string
     */
    protected function initHtmlContent()
    {
        $htmlContent = '';
        if ($this->_minLimit < $this->_maxLimit) {
            if ($this->_defaultActionUrl !== false) {
                $defaultActionUrl = $this->_defaultActionUrl;
            } else {
                $defaultActionUrl = 'false';
            }
            if (preg_match('/([A-Z][a-z]+)/', $this->_filterId, $matches)) {
                $typeFilter = 'useFilter' . $matches[1];
                $useFilterAttr = '_' . $typeFilter;
            }
            $script = '
				initSlider({
					sliderId		 : "' . $this->_filterId . 'filter",
					minLimit		 : ' . $this->_minLimit . ',
					maxLimit		 : ' . $this->_maxLimit . ',
					stepValue		 : ' . $this->_stepValue . ',
					currentMinValue  : ' . $this->_currentMinValue . ',
					currentMaxValue  : ' . $this->_currentMaxValue . ',
					postFormName	 : "' . $this->_postFormName . '",
					minAttributeName : "' . $this->_minAttributeName . '",
					maxAttributeName : "' . $this->_maxAttributeName . '",
					' . $typeFilter . '	 : "' . $this->$useFilterAttr . '",
					defaultActionUrl : "' . $defaultActionUrl . '",
					standardUnit	 : "' . $this->_standardUnit . '",
					alternativeUnit  : "' . $this->_alternativeUnit . '",
					conversionRate	 : "' . $this->_conversionRate . '"
				});
			';
            $this->registerEndEval('ads-slider-' . $this->_filterId, $script);
            $formattedMinValue = $this->_currentMinValue;
            $formattedMinValue = number_format($formattedMinValue, 0, '.', ' ');
            $formattedMaxValue = number_format($this->_currentMaxValue, 0, '.',
                                               ' ');
            $htmlContent = '
			<div id="' . $this->_filterId . 'filter" class="slider-wrapper">
				<div class="slider-label">
					' . $this->_label . ' :
					<img src="' . LibUrl::getBaseUrl('img',
                                                                                                                                                                                                   $this->_language) . '/layout/reset.gif" alt="" class="slider-reset" />
				</div>
				<div class="slider-display">
					<div class="slider-min standard-unit-min">' . (preg_match('/Price/',
                                                                                                                                                                                                                                                                                                                                                                                     $this->_filterId) ? $formattedMinValue : $this->_currentMinValue ) . $this->_standardUnit . '</div>
					<div class="slider-max standard-unit-max">' . (preg_match('/Price/',
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        $this->_filterId) ? $formattedMaxValue : $this->_currentMaxValue ) . $this->_standardUnit . '</div>
				</div>

				<div class="slider-bar-wrapper"><div class="slider-bar"></div></div>';
            $foobar = true;
            if ($this->_hasAlternativeUnit()) {
                $alternateMinValue = $this->_convertValue($this->_currentMinValue);
                $alternateMaxValue = $this->_convertValue($this->_currentMaxValue);
                $htmlContent .= '
				<div class="slider-display">
					<div class="slider-min alternative-unit-min">' . (preg_match('/Price/',
                                                                                                                                     $this->_filterId) ? number_format($alternateMinValue,
                                                                                                                                                                       0,
                                                                                                                                                                       '.',
                                                                                                                                                                       ' ') : $alternateMinValue ) . $this->_alternativeUnit . '</div>
					<div class="slider-max alternative-unit-max">' . (preg_match('/Price/',
                                                                                                                                                                                                                                                                                                         $this->_filterId) ? number_format($alternateMaxValue,
                                                                                                                                                                                                                                                                                                                                           0,
                                                                                                                                                                                                                                                                                                                                           '.',
                                                                                                                                                                                                                                                                                                                                           ' ') : $alternateMaxValue ) . $this->_alternativeUnit . '</div>
				</div>';
            }
            $htmlContent .= '
			</div>
			';
        }
        return $htmlContent;
    }

    /**
     * @return bool
     */
    protected function _hasAlternativeUnit()
    {
        return ($this->_conversionRate !== false);
    }

    /**
     * @param float $value
     * @return float
     */
    protected function _convertValue($value)
    {
        if ($this->_hasAlternativeUnit()) {
            $value = $value * $this->_conversionRate;
        }
        return number_format($value, 1, '.', '');
    }

    public function includeJS()
    {
        parent::includeJS();
        $this->registerScriptJquery();
        $this->registerScriptFile('/lib/jquery/ui/ui.core.js');
        $this->registerScriptFile('/lib/jquery/ui/ui.slider.js');
        $this->registerScriptFile('/lib/jquery/plugins/jquery.formManipulator.js');
        $this->registerScriptFile('/scripts/View/ViewOther/ViewFilter/ViewFilterCursor/ViewFilterCursor.js');
        if (preg_match('/([A-Z][a-z]+)/', $this->_filterId, $matches)) {
            if ($this->_minLimit != $this->_currentMinValue || $this->_maxLimit != $this->_currentMaxValue) {
                $this->registerEndEval('show-filter-' . $this->_filterId,
                                       '$("#' . $this->_filterId . 'filter .slider-reset").show();');
            }
        }
    }

    public function includeCSS()
    {
        parent::includeCSS();
        $this->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.core.css');
        $this->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.theme.css');
        $this->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.slider.css');
        $this->registerCssFile('/scripts/View/ViewOther/ViewFilter/ViewFilterCursor/ViewFilterCursor.tpl.css');
    }

    protected function getElementData()
    {

    }

}

?>