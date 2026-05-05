<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewList/ViewListCompany/AbstractViewListCompany.class.php');

class ViewListCompanyKwRef extends AbstractViewListCompany{

    public $productList;

    /**
     * Improvment #3137
     * hidden section name tag for SEO
     * @var string
     */
    protected $seoSectionName;

    /**
     * Définit le nb de liens KWRef par colonnes.
     *
     * @var integer
     */
    private $_nbRelatedLinksPerCols;

	public function __construct($companyId, $language, $section = '', $nbRelatedLinksPerCols = 5){
        $this->seoSectionName = $section;
        $this->_nbRelatedLinksPerCols = $nbRelatedLinksPerCols;
        parent::__construct($companyId, $language);
    }

    /**
     * View needs datas and this methos is used to set up data with  Element or
     * AdditionnalData.
     */
	protected function getElementData(){
        $this->elementData = array();

        $iocContainer = IOCManager::getContainerInstance();
        $kwRefService = $iocContainer->getComponent('KwRefService');
        $kwRefSocieteService = $iocContainer->getComponent('KwRefSocieteService');
        $kwRefVariantService = $iocContainer->getComponent('KwRefVariantService');
        $contextBean = Application::getContextBean();

        $strUrlKey = Application::getCurrentUrlTool()->getKey();

        if('standListOtherProduct' === $strUrlKey){
            // On récupère les KWRefs liés à cette société et à ce produit.
            $args = Application::getCurrentUrlTool()->getArgs();
            $elementProduct = Application::createObject('ElementProduct', array($args['IDProduit'], $this->_language));
            $catId = $elementProduct->getCatId();
            if (FALSE === empty($catId)){
                $shortKwrefBeanList = $kwRefService->getShortKwRefBeanListByCompanyAndCategoryId($contextBean, (int)$this->_companyId, $catId);
            } else {
                $shortKwrefBeanList = new TypedArrayList('ShortKwRefBean');
            }
        }else{
            // On récupère les KWRefs liés à cette société.
            $shortKwrefBeanList = $kwRefService->getShortKwRefBeanListByCompany((int)$this->_companyId, $contextBean);
        }

        $shortKwrefBeanListSize = $shortKwrefBeanList->getSize();
        $i = 0;

        // On se limite à 20 KWRefs.
        while (($i < $shortKwrefBeanListSize) && (count($this->elementData) < 20)) {
            $shortKwrefBean = $shortKwrefBeanList->get($i);
            $i ++;

            $strKwRefLabel = $shortKwrefBean->getLabel();
            $strKwRefLabel = trim(str_replace('§', '', $strKwRefLabel));

            $intKwRefId = $shortKwrefBean->getId();

            // Si le libellé du kwref est vide OU qu'il y a moins de 5 produits, on n'ajoute pas ce kwref dans la liste.
            $nbOnlineProductsAssocied = $kwRefService->countOnlineProductAssocied($contextBean, $intKwRefId, $contextBean->getLanguage());
            if (FALSE === ParametersValidator::isNotEmpty($shortKwrefBean->getLabel()) || $nbOnlineProductsAssocied < 5) {
                continue;
            }

            // On vérifie qu'un KWRefSoc n'existe pas pour ce KWRef.
            $kwRefSocBean = $kwRefSocieteService->getKwRefSocieteBeanByKwRefIdAndCompanyId($intKwRefId,
                                                                                           (int)$this->_companyId,
                                                                                           $contextBean);

            $args = array();
            $args['MotCleKWRefID'] = $intKwRefId;
            $label = NULL;
            $url = NULL;
            if (NULL !== $kwRefSocBean) {
                // Un KWRefSoc existe pour ce couple KwRef / Soc, on remplace le lien vers le KwRef.
                $intLabelSocieteRefId = $kwRefSocBean->getLabelSocieteRefId();
                $labelSocieteRefBean = $kwRefSocieteService->findLabelSocieteRefBeanById($intLabelSocieteRefId,
                                                                                        $contextBean->getPrefixDatabase());
                if ('en' !== mb_strtolower($contextBean->getLanguage(), PROJECT_CHARSET)) {
                    // Dans les autres langues que l'anglais, la marque est derrière le KWRef.
                    $kwRefSocLabel = $strKwRefLabel . ' ' . $labelSocieteRefBean->getLabel();
                } else {
                    // En anglais, on place la marque devant le KWRef.
                    $kwRefSocLabel = $labelSocieteRefBean->getLabel() . ' ' . $strKwRefLabel;
                }

                $args['LabelSocieteRefId'] = $intLabelSocieteRefId;
                $args['MotCle'] = traitement_url(traitement_motcle($kwRefSocLabel,
                                                                   $contextBean->getLanguage(),
                                                                   true, true, true,
                                                                   true,
                                                                   array('-', '')));
                $url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwrefsoc', $args);

                $label = $kwRefSocLabel;
            } else {
                $kwRefVariantBean = NULL;

                if('standListOtherProduct' !== $strUrlKey){
                    // On recherche si le KwRef courant possède une variante. La méthode de recherche varie si le KwRef est nul pour le référencement.
                    if (1 === $shortKwrefBean->getSeoLevel()) {
                        $kwRefVariantBean = $kwRefVariantService->getKwRefVariantBeanForExhibitionTabOnStandAndKwRefNull($contextBean->getSiteBean(),
                                                                                                                         $contextBean->getLanguage(),
                                                                                                                         $intKwRefId);
                    } else {
                        $kwRefVariantBean = $kwRefVariantService->getKwRefVariantBeanForExhibitionTabOnStand($contextBean->getSiteBean(),
                                                                                                             $contextBean->getLanguage(),
                                                                                                             $intKwRefId);
                    }
                }

                // Si le KwRef possède une variante, on modifie le label du KwRef pour uriliser le label de la variante.
                if (NULL !== $kwRefVariantBean) {
                    $label = $kwRefVariantBean->getLabel();
                } else {
                    $label = $strKwRefLabel;
                }

                // On ne garde que les KWRefs non nul ou les KwRef nul possédant une variante.
                if (0 === $shortKwrefBean->getSeoLevel() || (1 === $shortKwrefBean->getSeoLevel() && NULL !== $kwRefVariantBean)) {
                    $args['MotCle'] = traitement_url(traitement_motcle($strKwRefLabel,
                                                                       $contextBean->getLanguage(),
                                                                       true,
                                                                       true,
                                                                       true,
                                                                       true,
                                                                       array('-',
                        '')));
                    $url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref',
                                                                        $args);
                }
            }

            if (!empty($label) && !empty($url)) {
                $this->elementData[] = array(
                    'href' => $url,
                    'text' => $label
                );
            }
        }
    }

    /*
     * HTML FUNCTIONS
     */
	public function getBody(){
        $htmlBody = '';

        // Si on a des kwref dans la liste, on construit la vue.
        $nbKwref = count($this->elementData);
        if(is_array($this->elementData) && $nbKwref > 0) {
            $nbCols = ceil($nbKwref / $this->_nbRelatedLinksPerCols);

            // Construction des colonnes.
            $htmlBody .= '<ul id="kwref-related-links">';
            $additionnalCssClass = '';
            for ($col = 0; $col < $nbCols; $col ++) {
                if ($col == ($nbCols - 1)) {
                    $additionnalCssClass = ' last-col';
                }


                $htmlBody .= '<li class="cols' . $additionnalCssClass . '"><ul>';

                // Définition de l'index du tableau de données à parcourir.
                $startIndex = $col * $this->_nbRelatedLinksPerCols;
                $endIndex = $startIndex + $this->_nbRelatedLinksPerCols;

                // Construction de la liste de KWRef.
                for ($index = $startIndex; $index < $endIndex; $index ++) {
                    // Si l'index courant n'existe pas dans le tableau de données, on est en fin de liste.
                    if (FALSE === isset($this->elementData[$index])) {
                        // On sort de la boucle.
                        break;
                    }

                    $htmlBody .= '<li><a href="' . $this->elementData[$index]['href'] . '">' . $this->_textCleaningHelper->ucFirst(trim($this->elementData[$index]['text'])) . '</a></li>';
                }

                $htmlBody .= '</ul></li>';
            }
            $htmlBody .= '</ul>';
        }
        return $htmlBody;
    }

    /**
     * Enregistre les styles de la vue.
     *
     * @return void
     */
    protected function includeCSS() {
        parent::includeCSS();
        $this->registerCssFile('/scripts/View/ViewList/ViewListCompany/ViewListCompanyKwRef.tpl.css');
    }
}
?>
