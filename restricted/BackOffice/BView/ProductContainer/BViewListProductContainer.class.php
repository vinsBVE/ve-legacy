<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewListProductContainer.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer_Group.class.php');
/**
 * Purpose: -To List the BViewUnitProductContainer
 *			-Register HeadGlobalJsVar_pcg_group which is used by the BViewUnitProductContainer to add sortable effect etc
 */
class BViewListProductContainer extends BView
{
    protected $company;
    protected $view;						// Group
    protected $containers;
    protected $displayMode;
    protected $useProductContainerState;	//determine to use state from container or default to thumbnail

    /**
     * Service des périodes.
     *
     * @var PeriodService
     */
    private $_periodService;

    public function __construct($company, $view = FALSE) {
        parent::__construct();
        $this->includeFiles(__FILE__, TRUE, TRUE);
        $this->company = $company;
        $this->view = 'Group';
        $this->containers = $this->company->getGroupList();
        $this->useProductContainerState = TRUE;
        $this->displayMode = 'BViewUnitProductContainer_' . $this->view;
        $this->_periodService = Application::getIocComponent('PeriodService');

        // JS
        $all_group_list = array();
        foreach ($this->containers as $key => $value) {
            $all_group_list += array('pcg_group_' . $key => $key);
        }

		// On récupère la période en mois des nouveaux produits.
        $duration = $this->_periodService->getDurationByType(Application::getContextBean(), PeriodTypeEnum::TYPE_NEW);

        $this->csm->registerHeadVar('defaultParameters.containerType', "'" . $this->view . "'", FALSE);
        $this->csm->registerHeadVar('HeadGlobalJsVar_pcg_group', $all_group_list);
        $this->csm->registerHeadVar('newProductDate', date('Y-m-d', strtotime($duration . 'months ago')));

        if (BackOffice::isAdmin() || BackOffice::isOutSourcer()) {
            $this->csm->registerStartEval('BViewListProductContainer',"
                /**
                 * toggle_all_view
                 * Afficher en mode detail ou miniature toutes les sections produit de la page
                 * mode = active | inactive
                 * page = Group | etc...
                 * display_mode = detail | thumbnail
                 **/
                function toggle_all_view(mode, display_mode) {
                    // Récuperer les éléments à manipuller
                    $('.tabbed_button_' + mode).each(
                        function(){
                            // Récupérer et découper l'id de la section courante
                            id = $(this).attr('id').split('_');
                            el = this;
                            // Vérifier si l'on cherche à basculer en mode miniature
                            if('thumbnail' === display_mode) {
                                // Basculer l'élément sur le bouton mode miniature
                                el = $('#thumb_button_' + id[2]);
                            }
                            // Changer le mode pour l'élément courant
                            toggle_view(el, id[2], currentView, display_mode);
                        }
                    );
                }

                function displayAllInThumbnail(){
                    $('.product_list').each(
                        function(){
                            var temp = $(this).attr('id').split('_');
                            var sub_cat_or_group_id = temp[1];
                            if($('#detail_button_'+sub_cat_or_group_id).is('.tabbed_button_active')){
                                getProductContainer(sub_cat_or_group_id, defaultParameters.containerType, 'thumbnail','numeric', false);
                            }
                            if($(this).find('.toggle_trigger').hasClass('close')){
                                $(this).find('.toggle_trigger').trigger('click');
                            }
                        }
                    );
                }

                function foldAll(){
                    $('.product_list').each(
                        function(){
                            if($(this).find('.toggle_trigger').hasClass('open')){
                                $(this).find('.toggle_trigger').trigger('click');
                            }
                        }
                    );
                }
            ");
        }
    }

    public function getRenderedContent(){
        return $this->getHtmlHeader()
            . $this->getHtmlBody()
            . '<a name="lastProduct"></a>
                <div style="clear:both;"></div>
                <br />';
    }

    public function getHtmlBody(){
        $content = $this->getHtmlContent() . '<div style="clear:both;"></div>';
        return '<div id="list_product_container_all">
                    ' . $content . '
                </div>';
    }

    public function getHtmlContent(){
        $length = count($this->containers);
        $counter = 0;
        $html = '<div id="list_product_container">';
        foreach ($this->containers as $id => $value) {
            $productContainer = new $this->displayMode($value);
            if (1 === $length) {
                $productContainer->firstContainer = TRUE;
                $productContainer->lastContainer = TRUE;
            } else if (0 === $counter) {
                $productContainer->firstContainer = TRUE;
            } else if ($length - 1 === $counter) {
                $productContainer->lastContainer = TRUE;
            }

            $productContainer->setUseProductContainerState($this->useProductContainerState);
            $productContainer->setNeedToCheckDuplicateValue($this->company);
            $html .= $productContainer->getRenderedContent();
            $counter++;
        }

        return $html . '</div>';
    }

    /**
     * flag=true to default view to thumbnail
     * @param $flag
     */
    public function setUseProductContainerState($flag){
        $this->useProductContainerState = $flag;
    }

    public function getHtmlHeader(){
        if( BackOffice::isAdmin() || BackOffice::isOutSourcer() ){ //Afficher tout -> view all products
            return  '
                <div id=""style="padding-bottom: 5px;">
                    <span style="float:left;">
                        <span class="bopl_black titre" style="font-weight:bold;">'.Translate(1987).'</span>
                        <span style="cursor:pointer;" onclick="displayAllInThumbnail()" class="blue">&nbsp;'.Translate(12).'</span>&nbsp;|
                        <span style="cursor:pointer;" onclick="foldAll()" class="blue">'.Translate(2090).'</span>&nbsp;|
                        <span style="cursor:pointer;" onclick="toggle_all_view(\'inactive\', \'detail\')" class="blue">'.Translate(2611).'</span>&nbsp;|
                        <span style="cursor:pointer;" onclick="toggle_all_view(\'active\', \'thumbnail\')" class="blue">'.Translate(2613).'</span>
                    </span>
                    <span style="float:right;">
                        <span id="overall_list_group" class="tabbed_group_active"> ' . Translate(1975) . '</span>
                    </span>
                </div>
            ';
        }
        return '
            <div style="text-align: left;padding-bottom: 5px;">
                <span class="bopl_black titre" style="font-weight:bold;">'.Translate(1987).'</span>
            </div>
        ';
    }
}
?>
