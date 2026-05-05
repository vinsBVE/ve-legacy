<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewDetail/ViewDetailProduct.class.php');


class ViewDetailProductBack extends ViewDetailProduct {

        public $_data;

        public function __construct($id, $language, $datas, $langDem = FALSE)
        {
                parent::__construct($id, $language);

                $this->_data = $datas;
                $this->_langDem = $langDem;
        }

        /**
         * View needs datas and this methos is used to set up data with  Element or
         * AdditionnalData.
         */
        protected function getElementData() {
                parent::getElementData();
                $this->_description = $this->_data;
                //ISSUE #5545 Assign the changed text to preview
                $this->_descriptionJS = $this->_data;
        }

        public function initHtmlContent(){
                $html = parent::initHtmlContent(false);
                return $html;
        }
}
?>