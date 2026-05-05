<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/ViewFilter/AbstractViewFilter.class.php');
/**
 * @created 15-Oct-2009 3:13:51 PM
 */
class ViewFilterByDate extends AbstractViewFilter {
	protected $selectedDate = "";
	protected $listDates = array();
	protected $dates;
	protected $datesDico = array(
		794 => 'january', 795 => 'february', 796 => 'march', 797 => 'april', 798 => 'may', 799 => 'june', 800 => 'july',
		801 => 'august', 802 => 'september', 803 => 'october', 804 => 'november', 805 => 'december', 2025 => 'all'
	);
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		if(empty($this->listDates)) {
			$this->listDates =array(
			"2002,10-11",
			"2002,10-12",
			"2002,10-13",
			"2002,10-14",
			"2002,10-15"
			);
		}
	}
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
	}
	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {

		$html='
		<p class="filter-title">'.Translate(2026).'</p>
		<select name="date" class="filter-list-by date-filter">';
		foreach($this->listDates as $value){


			$_monthEn = mb_substr($value, 0, mb_strpos($value, " ", 0, PROJECT_CHARSET), PROJECT_CHARSET); // stristr with 3rd param true is faster but only supported in 5.3

				if(trim($value) != ''){
				$_monthKey = array_search(mb_strtolower($_monthEn, PROJECT_CHARSET), $this->datesDico);
				$_monthLang =  Translate($_monthKey);
				$valueLang = str_replace($_monthEn,$_monthLang,$value);
				}
				else {
					$valueLang = Translate(2025);
					$value = "";
				}

			$html .='
				<option value="'.$value.'"'.($this->selectedDate==$value?" selected":"").'>'.$valueLang.'</option>
			';
		}
		$html .='
		</select>
		<img src="'.LibUrl::getBaseUrl('img', $this->_language).'/layout/reset.gif" alt="" class="disable-filter-date" />
		';
		return $html;
	}

	public function setDate($date) {
		$this->listDates = $date;
	}

	public function setSelectedDate($date) {
		$this->selectedDate = $date;
	}

    /**
     * Charge les css.
     */
    protected function includeCSS(){
        parent::includeCSS();
        $this->registerCssFile('/scripts/View/ViewOther/ViewFilter/ViewFilterByDate.tpl.css');
    }

}
?>