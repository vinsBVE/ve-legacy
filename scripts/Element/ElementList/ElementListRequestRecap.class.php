<?php

require_once Application::getPathBeginning() . '/scripts/Element/ElementList/AbstractElementList.class.php';
include_once Application::getPathBeginning() . '/scripts/SingularPluralAccess.class.php';

class ElementListRequestRecap extends AbstractElementList {

    /**
     * ID of visitor
     * @var int
     */
    protected $_visitorId;

    /**
     * order by clause
     * @var string
     */
    protected $_orderBy;

    /**
     * orderby behaviour
     * @var string
     */
    protected $_order;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /**
     * Total request
     * @var int
     */
    protected $_totalRequest = 0;

    public function __construct($language, $visitorId, $orderBy, $order) {
        $this->_language = $language;
        $this->_visitorId = $visitorId;
        $this->_orderBy = $orderBy;
        $this->_order = $order;
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        $this->ID = $visitorId;
        parent::__construct();
    }

    public function InitElementFromBDD() {
        $query = '
                          SELECT
                              DISTINCT(r.id),
                              r.tokenId,
                              DATE_FORMAT(r.requestDate,"%Y-%m-%d") AS requestDate,
                              IF(r.lastSendedRequestDate IS NOT NULL, DATE_FORMAT(r.lastSendedRequestDate,"%Y-%m-%d"), NULL) AS lastSendedRequestDate,
                              r.status,
                              r.companyId,
                              s.Nom AS companyName,
                              s.Web AS companyWebsite,
                              vc.elementId,
                              vc.elementTypeId
                          FROM
                              Request r
                          INNER JOIN
                              Societe s on s.ID = r.companyid
                          INNER JOIN
                              RequestAttributes ra ON ra.requestId = r.id
                          INNER JOIN
                              ViewedContent vc ON vc.id = r.viewedContentId
                          WHERE
                              r.status NOT IN ("PENDING")
                              AND r.registeredVisitorId = ' . mysql_real_escape_string($this->_visitorId) . '
                              AND ra.attributeName IN ("DOC", "RATE", "QUOTE")
                          ORDER BY ' . mysql_real_escape_string($this->_orderBy) . ' ' . mysql_real_escape_string($this->_order);

        $result = mysql_load_balanced_query($query);

        if ($result) {
            while ($row = mysql_fetch_assoc($result)) {
                $requestMap = new Map();
                $requestMap->add('id', (integer) $row['id']);
                $requestMap->add('tokenId', $row['tokenId']);
                $requestMap->add('requestDate', $row['requestDate']);
                $requestMap->add('lastSendedRequestDate', $row['lastSendedRequestDate']);
                $requestMap->add('status', $row['status']);
                $requestMap->add('companyId', (integer) $row['companyId']);
                $requestMap->add('companyName', $row['companyName']);
                $requestMap->add('companyWebsite', $row['companyWebsite']);
                $requestMap->add('elementId', (integer) $row['elementId']);
                $requestMap->add('elementTypeId', (integer) $row['elementTypeId']);

                // On récupère les attributs.
                $attributesRequestMap = $this->_getAttributesForRequest((integer) $row['id']);

                // On merge les infos attributs avec les informations de la demande.
                $requestMap->mergeMap($attributesRequestMap);

                // On récupère divers informations : Nom de l'element, Libellé du type de la demande.
                $requestInformationsMap = $this->_getMoreInformationsOfRequest($requestMap);
                $requestMap->mergeMap($requestInformationsMap);

                $this->_dataList[] = $requestMap;
                $this->_totalRequest++;
            }
        }
    }

    /**
     * Retourne les attributs pour une demandes.
     *
     * @param integer $intRequestId L'identifiant de la demande.
     *
     * @return Map La map des attributs pour une demandes.
     */
    private function _getAttributesForRequest($intRequestId) {
        $query = '
                          SELECT
                              ra.attributeName,
                              ra.attributeValue
                          FROM
                              RequestAttributes ra
                          WHERE
                              ra.requestId = ' . $intRequestId;

        $result = mysql_load_balanced_query($query);
        $attributesRequestMap = new Map();

        if (!$result) {
            return $attributesRequestMap;
        }

        while ($row = mysql_fetch_assoc($result)) {
            $attributesRequestMap->add($row["attributeName"], $row["attributeValue"]);
        }

        return $attributesRequestMap;
    }

    /**
     * Retourne un map d'infos de la demande.
     *
     * @param Map $requestDataMap Map d'infos de la demande.
     *
     * @return Map La map d'infos de la demande.
     */
    private function _getMoreInformationsOfRequest($requestDataMap) {
        $requestInformationsMap = new Map();


        if ($requestDataMap->containsKey('CONTACT_US')) {
            $requestInformationsMap->add('requestTypeLabel', Application::getLabelManager()->translate('global_request_typecontactuslabel', $this->_language, Application::getSiteCommonId()));
        } else if ($requestDataMap->containsKey('WHERE_TO_BUY')) {
            $requestInformationsMap->add('requestTypeLabel', Application::getLabelManager()->translate('global_request_typewheretobuylabel', $this->_language, Application::getSiteCommonId()));
        } else if ($requestDataMap->containsKey('WHERE_TO_BUY_CONTACT_DEALER')) {
            $requestInformationsMap->add('requestTypeLabel', Application::getLabelManager()->translate('global_request_typewheretobuycontactdealerlabel', $this->_language, Application::getSiteCommonId()));
        } else if ($requestDataMap->containsKey('CLICKTHROUGH')) {
            $requestInformationsMap->add('requestTypeLabel', Application::getLabelManager()->translate('global_request_typeclickthroughlabel', $this->_language, Application::getSiteCommonId()));
        } else {
            $requestTypeLabel = '';

            if ($requestDataMap->containsKey('DOC')) {
                $requestTypeLabel .= Application::getLabelManager()->translate('global_request_typedoclabel', $this->_language, Application::getSiteCommonId());
            }

            if ($requestDataMap->containsKey('QUOTE')) {
                if (FALSE === empty($requestTypeLabel)) {
                    $requestTypeLabel .= ', ';
                }
                $requestTypeLabel .= Application::getLabelManager()->translate('global_request_typequotelabel', $this->_language, Application::getSiteCommonId());
            }

            if ($requestDataMap->containsKey('RATE')) {
                if (FALSE === empty($requestTypeLabel)) {
                    $requestTypeLabel .= ', ';
                }
                $requestTypeLabel .= Application::getLabelManager()->translate('global_request_typeratelabel', $this->_language, Application::getSiteCommonId());
            }

            $requestInformationsMap->add('requestTypeLabel', Application::getLabelManager()->translate('global_request_requestof', $this->_language, Application::getSiteCommonId()) . ' ' . $requestTypeLabel);
        }

        $elementLabel = '';
        switch ($requestDataMap->get('elementTypeId')) {
            case 5:
                $pdfBean = Application::getElementManagerInstance()->getPdfBeanById(Application::getSiteId(), $requestDataMap->get('elementId'));

                if (NULL != $pdfBean) {
                    $elementLabel = $pdfBean->getTitle();
                }
                break;
            case 4:
                $productElement = new ElementProduct($requestDataMap->get('elementId'), $this->_language);

                if (TRUE === $productElement->isElementExistsInDB()) {
                    $elementLabel = $this->_textCleaningHelper->ucFirst($productElement->getTitleByForm(SingularPluralAccess::getForm('TITLE', Application::getCurrentUrlTool()->getKey())));
                }
                break;
            default: break;
        }

        $requestInformationsMap->add('elementLabel', $elementLabel);


        return $requestInformationsMap;
    }

    public function getTotalRequest() {
        return $this->_totalRequest;
    }

    public function getCachingReturnValue() {
        return '[OK]';
    }

}

?>
