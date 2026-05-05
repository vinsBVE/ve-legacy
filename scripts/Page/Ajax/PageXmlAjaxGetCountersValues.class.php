<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php');

class PageXmlAjaxGetCountersValues extends AbstractPageXml {
    protected $_language;
    protected $_headerCountItem;
    
    public function init(){
        $this->_language = Application::getRequestParameterValue('_language');
		
        $this->_headerCountItem = new ElementHeaderCountItem($this->_language);
    }
    
    protected function _getDataTagContent() {
		$counters = "<counters>";
        $counters .= "<ProductCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['product'], 0, '', ' ')."</ProductCountAjaxToReplace>";
        $counters .= "<CatalogCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['catalog'], 0, '', ' ')."</CatalogCountAjaxToReplace>";
        $counters .= "<NewsCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['news'], 0, '', ' ')."</NewsCountAjaxToReplace>";
        $counters .= "<ProductVideoCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['productVideo'], 0, '', ' ')."</ProductVideoCountAjaxToReplace>";
        $counters .= "<CompanyCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['company'], 0, '', ' ')."</CompanyCountAjaxToReplace>";
        $counters .= "<AdsCountAjaxToReplace>".number_format($this->_headerCountItem->countItem['ads'], 0, '', ' ')."</AdsCountAjaxToReplace>";
        $counters .= "</counters>";
        return $counters;
	}
}