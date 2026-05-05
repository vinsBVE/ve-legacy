<?php

/**
 * Created on : March 22, 2010
 * ~ BW ~
 */
require_once Application::getPathBeginning() . '/scripts/View/ViewList/AbstractViewList.class.php';
require_once Application::getPathBeginning() . '/scripts/See.inc.php';
require_once Application::getPathBeginning() . '/private/RegisterLogoStats.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';

class ViewListRequestRecap extends AbstractViewList {

    /**
     * Site ID
     * @var string
     */
    protected $_siteId;

    /**
     * Site Label
     * @var string
     */
    protected $_siteLabel;

    /**
     * Data needed to build this interface
     * @var array
     */
    protected $_data;

    /**
     *
     * @var int
     */
    protected $_totalPage;
    protected $_cpt = 0;
    protected $_start;
    protected $_end;

    public function __construct($language, $data) {
        $this->_language = $language;
        $this->_siteId = Application::getSiteId();
        $this->_siteLabel = Application::getSiteLabel();
        $this->_data = $data;
    }

    protected function getElementData() {
        if (!empty($this->_data['IDV'])) {
            require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListRequestRecap.class.php');
            $elementListRequestRecap = new ElementListRequestRecap($this->_language, $this->_data['IDV'], $this->_data['orderBy'], $this->_data['order']);

            $this->elementData = $elementListRequestRecap->getDataList();
            $this->_data['totalRequest'] = $elementListRequestRecap->getTotalRequest();

            $this->_totalPage = ceil($this->_data['totalRequest'] / $this->_data['byPage']);

            $this->_start = ( ($this->_data['page'] - 1) * $this->_data['byPage'] ) + 1;
            $this->_end = $this->_start + $this->_data['byPage'] - 1;
        }
    }

    protected function initHtmlContent() {

        $html = $this->_getInterfaceHeaderHtml();

        if ($this->_data['aff'] == 'demander_coord') {

            $bypass_idv = '';
            if (isset($this->_data['bypass_idv'])) {
                $bypass_idv = $this->_data['bypass_idv'];
            }

            $firstname = '';
            if (isset($this->_data['Prenom'])) {
                $firstname = $this->_data['Prenom'];
            }

            $name = '';
            if (isset($this->_data['Nom'])) {
                $name = $this->_data['Nom'];
            }

            $email = '';
            if (isset($this->_data['Email'])) {
                $email = $this->_data['Email'];
            }

            $html .= '
		<div class="find-idv">
			<form name="find_idv_form" method="post" action="' . $_SERVER["PHP_SELF"] . '">
				<p class="instruction">
					<font>' . Translate(434, $this->_language) . '</font>
				</p>
				<input type="hidden" name="todo" value="" />
				<input type="hidden" name="bypass_idv" value="' . $bypass_idv . '" />
				<table cellspacing="1" cellpadding="5">
					<tr>
						<td class="field-title">
							<font>
								<i><b>' . Translate(110, $this->_language) . '</b></i>
							</font>
						</td>
						<td class="field-content">
							<input type="text" name="firstname" size="26" value="' . $firstname . '" />
						</td>
					</tr>
                    <tr>
						<td class="field-title">
							<font>
								<i><b>' . Translate(385, $this->_language) . '</b></i>
							</font>
						</td>
						<td class="field-content">
							<input type="text" name="name" size="26" value="' . $name . '" />
						</td>
					</tr>
					<tr>
						<td class="field-title">
							<font>
								<i><b>' . Translate(118, $this->_language) . '</b></i>
							</font>
						</td>
						<td class="field-content">
							<input type="text" name="email" size="26" value="' . $email . '" />
						</td>
					</tr>
				</table>
				<p class="align-center">
					<input type="button" name="btnOk" value="   OK   " />
				</p>
			</form>
		</div>';
        } else {
            $html .= '
		' . $this->_getProfileTableHtml() . '
		<div class="info-request">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td>
						<font>
							' . str_replace(array('%%total%%'), array('<b>' . $this->_data['totalRequest'] . '</b>'), Translate(555, $this->_language)) . '
						</font>
					</td>
				</tr>
			</table>
		</div>
		' . $this->_getRequestTableHeaderHtml() .
                    $this->_getRequestTableContentHtml() .
                    $this->_getRequestTableFooterHtml() .
                    '
		<div class="paging">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td></td>';

            if ($this->_data['page'] > 1) {
                $html .= '
					<td valign="middle">
						<a href="javascript:go_to_page(' . ($this->_data['page'] - 1) . ')">
							<img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/fd-p.gif" border="0" />
						</a>
					</td>';
            }

            if ($this->_totalPage > 1) {
                $html .= '
					<td>
						<font>
							&nbsp;&nbsp;';
                for ($i = 1; $i <= $this->_totalPage; $i++) {
                    if ($i > 1) {
                        $html .= '-';
                    }
                    $class = "page";
                    if ($i == $this->_data['page']) {
                        $class = 'current';
                        $html .= '
								<big>
									<b>';
                    }
                    $html .= '
								<a href="javascript:go_to_page(' . $i . ')" class="' . $class . '">' . $i . '</a>';
                    if ($i == $this->_data['page']) {
                        $html .= '
									</b>
								</big>';
                    }
                }
                $html .= '&nbsp;&nbsp;
						</font>
					</td>';
            }

            if ($this->_data['page'] < $this->_totalPage) {
                $html .= '
					<td valign="middle">
						<a href="javascript:go_to_page(' . ($this->_data['page'] + 1) . ')">
							<img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/fd-s.gif" border="0" />
						</a>
					</td>';
            }

            $html .= '
				</tr>
			</table>
		</div>
		<div class="info-request">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td>
						<font>
							' . Translate(562, $this->_language) . '
						</font>
					</td>
				</tr>
			</table>
		</div>';
        }

        $html .= '
		<div class="copyright">
			' . Translate(376, $this->_language) . '
		</div>';

        return $html;
    }

    protected function includeCSS() {
        parent::includeCSS();
        $this->registerCssFile('/scripts/View/ViewList/ViewListRequestRecap.tpl.css');
    }

    protected function includeJS() {
        parent::includeJS();
        $this->registerStartEval('HeadGlobalJsVar_DefaultTextError', 'HeadGlobalJsVar_DefaultTextError="' . Translate(2421) . '"');
        $this->registerScriptJquery();
        $this->registerScriptFile('/scripts/View/ViewList/ViewListRequestRecap.js');
        $this->registerScriptFile('/scripts/win_utils.js');
    }

    protected function _getInterfaceHeaderHtml() {
        return '
		<div class="recap-header">
			<table border="0" cellspacing="0" cellpadding="15">
				<tr>
					<td class="logo-language">
						<table cellspacing="0" cellpadding="0">
							<tr>
								<td>
									<a href="/" target="_blank">
										<img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/logo.gif" border="0" alt="' . $this->_siteLabel . '" />
									</a>
								</td>
							</tr>
							<tr>
								<td class="language-selection">
									' . SeeThisIn($this->_language, "", "", "../scripts/requests_recap") . '
								</td>
							</tr>
						</table>
					</td>
					<td class="title">
						<font>' . Translate(377, $this->_language) . '</font>
						<br /><br />&nbsp;
					</td>
				</tr>
			</table>
		</div>
		<div class="message">
			<p class="align-center">
				' . $this->_data['message'] . '
			</p>
		</div>';
    }

    protected function _getProfileTableHtml() {
        $html = '
		<div class="info">
			<p class="align-center">
				<font>' . Translate(553, $this->_language) . '</font>
			</p>
			<table cellspacing="1" cellpadding="5" class="profile">';

        if ($this->_data['Societe']) {
            $html .= $this->_getPartProfileLineHtml(111, $this->_data['Societe']);
        }

        $info = $this->_data['MrMme'] . '&nbsp;' . $this->_data['Prenom'] . '&nbsp;' . $this->_data['Nom'];
        $html .= $this->_getPartProfileLineHtml(5, $info);

        $info = '
							' . $this->_data['adresse1'] . '
							<br />
							' . ( $this->_data['adresse2'] ? $this->_data['adresse2'] : '') . '
							' . ( $this->_data['adresse3'] . '<br />' ? $this->_data['adresse3'] : '') . '
							' . $this->_data['CP'] . '&nbsp;' . $this->_data['Ville'] . '
							<br />
							<i>(' . $this->_data['Pays'] . ')</i>';
        $html .= $this->_getPartProfileLineHtml(298, $info)
                . $this->_getPartProfileLineHtml(160, $this->_data['Telephone']);


        $html .= $this->_getPartProfileLineHtml(118, $this->_data['Email']);

        if (FALSE === empty($this->_data['Effectif'])) {
            $html .= $this->_getPartProfileLineHtml(300, $this->_data['Effectif']);
        }

        if (FALSE === empty($this->_data['Service'])) {
            $html .= $this->_getPartProfileLineHtml(119, $this->_data['Service']);
        }

        if (FALSE === empty($this->_data['fonction'])) {
            $html .= $this->_getPartProfileLineHtml(120, $this->_data['fonction']);
        }

        if (FALSE === empty($this->_data['secteur'])) {
            $html .= $this->_getPartProfileLineHtml(301, $this->_data['secteur']);
        }

        $html .= '
			</table>

		</div>';
        return $html;
    }

    protected function _getPartProfileLineHtml($idDico, $info) {
        return '
				<tr>
					<td class="part-title">
						<font>
							<i>' . Translate($idDico, $this->_language) . '</i>
						</font>
					</td>
					<td class="part-detail">
						<font>
							' . $info . '
						</font>
					</td>
				</tr>';
    }

    protected function _getRequestTableHeaderHtml()
    {
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        $html = '
		<div class="request-list">
			<input type="hidden" name="currLang" value="' . $this->_language . '" />
		    <input type="hidden" name="currSite" value="' . $this->_siteId . '" />
			<form name="form_recap_request" action="" method="post">
				<input type="hidden" name="orderby" value="' . $this->_data['orderBy'] . '" />
				<input type="hidden" name="order" value="' . $this->_data['order'] . '" />
				<input type="hidden" name="c" value="' . $this->_data['c'] . '" />
				<input type="hidden" name="l" value="' . $this->_data['l'] . '" />
				<input type="hidden" name="todo" value="" />
				<input type="hidden" name="demid" value="" />
				<input type="hidden" name="page" value="' . $this->_data['page'] . '" />
				<input type="hidden" name="IDV" value="' . idv_encode($this->_data['IDV']) . '" />

				<table cellspacing="1" cellpadding="4">
					<tr class="table-header">
						<td>
                                                    <font>';
        if ($this->_data['orderBy'] == 'companyName') {
            $html .= '
                                                        <img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/' . $this->_data['order'] . '_order-o.gif" alt="" border="0" />&nbsp;';
        }
        $html .= '
                                                        <a href="javascript:orderby(\'companyName\')">' . Translate(111, $this->_language) . '</a>
                                                    </font>
						</td>
						<td>
                                                    <font>';
        if ($this->_data['orderBy'] == 'requestDate') {
            $html .= '
							<img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/' . $this->_data['order'] . '_order-o.gif" alt="" border="0" />&nbsp;';
        }
        $html .= '
							<a href="javascript:orderby(\'requestDate\')">' . Translate(8, $this->_language) . '</a>
                                                    </font>
						</td>
						<td>
							<font>
								<u>' . str_replace('date', '<br />date', Translate(1196, $this->_language)) . '</u>
							</font>
						</td>
						<td>
							<font>
                                                            ' . $textCleaningHelper->ucFirst(Translate(367, $this->_language)) . '*
							</font>
						</td>
						<td>
							<font>' . Translate(560, $this->_language) . '</font>
						</td>
						<td>
							<font>Voir la demande à traduire</font>
						</td>
					</tr>';

        return $html;
    }

    protected function _getRequestTableContentHtml() {

        $htmlContent = '';
        $registerLogoStats = new RegisterLogoStats();

        foreach ($this->elementData as $request) {
            $this->_cpt++;

            if ($this->_cpt < $this->_start || $this->_cpt > $this->_end) {
                continue;
            }

            $htmlContent .= '
                            <tr class="table-content">
                                <td class="bordered">
                                    <font>
                                        <a href="javascript:openCompanyDetail(\'' . $request->get('companyId') . '\')">
                                            <img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/logo-pp/L' . $request->get('companyId') . '.gif" alt="' . str_replace('"', '\"', $request->get('companyName')) . '" border="0" />
                                        </a>
                                    </font>
                                </td>
                                <td class="bordered">
                                    <font>
                                        ' . $request->get('requestDate') . '
                                    </font>
                                </td>
                                <td class="bordered">
                                    <font>
                                        ' . $request->get('lastSendedRequestDate') . '
                                    </font>
                                </td>
                                <td class="bordered request">
                                    <font>
                                        ' . $request->get('requestTypeLabel');

            $elementLabel = $request->get('elementLabel');
            if (FALSE === empty($elementLabel) && FALSE === $request->containsKey('IS_REDIRECT')) {
                $htmlContent .= '<br />' . $elementLabel;
            } else if (TRUE === $request->containsKey('IS_REDIRECT')) {
                $htmlContent .= '<br />' . $request->get('IS_REDIRECT');
            }

            $htmlContent .= '
                                    </font>
                                </td>
                                <td>
                                    <font>';

            $daysOfLastSended = 0;
            if (NULL !== $request->get('lastSendedRequestDate')) {
               $now = new DateTime();
               $lastSendedRequestDate = new DateTime($request->get('lastSendedRequestDate'));
               $dateDiff = $lastSendedRequestDate->diff($now);
               $daysOfLastSended = $dateDiff->days;
            }

            if ('SENDED' == $request->get('status') && $daysOfLastSended >=10 ) {
                $htmlContent .= '
    	 				<a id="send_back_' . $request->get('tokenId') . '" href="javascript:sendBack_request(\'' . $request->get('tokenId') . '\')">
                                            <img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/resend.gif" alt="" border="0"/>
		    	 		</a>
                                ';
            }

            // Construction de l'URL pour le changement d'application.
            $urlParameters = '?requestId=' . $request->get('id');

            $urlParameters .= '&companyId=' . $request->get('companyId');

            $urlParameters .= '&lang=' . strtolower(Application::getLanguage());

            $url = 'https://' . make_url_site('En', 'secure') . '/request-backoffice/views/request-detail.xhtml' . $urlParameters;

            $htmlContent .= '
                                    </font>
                                </td>
                                <td class="bordered">
                                    <font>
    	 				<<a href="' . $url . '">>
                                            <img src="https://' . make_url_site($this->_language, "IMG") . '/images_' . $this->_siteId . '/2ai/loupe.gif" alt="" border="0"/>
		    	 		</a>
                                    </font>
                                </td>
                             </tr>
                            ';

            $registerLogoStats->incrementLogoCount($request->get('companyId'));
        }



        if (0 == $this->_data['totalRequest']) {
            $htmlContent .= '
                            <tr style="height: 30px;">
                                <td bgcolor="#F2F3F7" width="100%" colspan="6" align="center">
                                    <font style="color: #000000;" face="Arial,helvetica,sans-serif" size="2" style="color: #000000;">
                                        ' . Translate(463, $this->_language) . '
                                    </font>
			 	</td>
                            </tr>
                            ';
        }

        return $htmlContent;
    }

    protected function _getRequestTableFooterHtml() {
        return '
				</table>
			</form>
		</div>';
    }

}

?>
