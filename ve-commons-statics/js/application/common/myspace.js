/**
 * Module myspace.
 *
 * Dependances: - jquery (teste avec la version 1.7)
 *              - cookie.js : Librairie pour recuperer et modifier les cookies "visitor" et "ve-token-sso" (RaF: à injecter explicitement).
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

(function(window) {
    /**
     * Objet globale de l'application myspace.
     *
     * @static
     *i
     * @type object
     */
    var MySpace = {};

    /**
     * @namespace Collection des évènements personnalisés.
     */
    MySpace.events = {};
    MySpace.events.authentication = 'authentication';

    /**
     * @namespace Collection de donnees persistentes.
     */
    MySpace.datas = {};

    // Initialisation des donnees persistentes de l'utilisateur.
    MySpace.datas.headerTooltipOpened = false;
    MySpace.datas.eventIsAuthenticatedDone = false;
    MySpace.datas.siteName = "@siteName@";
    MySpace.datas.userInfo = {};
    MySpace.datas.userInfo.firstName = null;
    MySpace.datas.userInfo.email = null;
    MySpace.datas.userInfo.idv = null;
    MySpace.datas.userInfo.isAuthenticated = false;
    MySpace.datas.userInfo.lastName = null;
    MySpace.datas.userInfo.token = null;
    MySpace.datas.currentSigninSignupForm = null;

    /**
     * @namespace timeout Object global de gestion des timeout de l'application.
     */
    MySpace.datas.timeout = {};

    /**
     * @type object Timer de fermeture de la popin d'ajout de bookmark.
     */
    MySpace.datas.timeout.bookmarkPopin = null;

    /**
     * Nombre de millisecondes avant de fermer une popin.
     *
     * @type number
     */
    MySpace.datas.closePopinTimeoutMilliseconds = 3000;

    /**
     * @namespace Collection d'url externes vers myspace et le sso.
     */
    MySpace.datas.uri = {};
    MySpace.datas.uri.myProfileUrl = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/myspace/secure/account";
    MySpace.datas.uri.mySubscriptionsUrl = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/myspace/secure/subscription";
    MySpace.datas.uri.myBookmarksUrl = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/myspace/secure/bookmark";
    MySpace.datas.uri.myRequestsUrl = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/myspace/secure/request";
    MySpace.datas.uri.modifyPasswordUrl = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/myspace/secure/account#password";
    MySpace.datas.uri.ssoWsExternalBaseUrl = "/ve-front-sso/rest/v1.1/external";
    MySpace.datas.uri.mySpaceWsSecureBaseUrl = "/ajax/myspace/ws";
    MySpace.datas.uri.mySpaceWsBaseUrl = "/ajax/myspace";
    MySpace.datas.uri.visitorWsBaseUrl = "/ajax/visitor";

    /**
     * @namespace Collection d'elements jquery.
     */
    MySpace.$elements = {};
    MySpace.$elements.signinSignupForm = null;
    MySpace.$elements.headerTooltip = null;
    MySpace.$elements.headerLinksContainer = null;
    MySpace.$elements.headerLinks = null;
    MySpace.$elements.addBookmarkButton = null;
    MySpace.$elements.addBookmarkPopinContainer = null;
    MySpace.$elements.requestSigninForm = null;
    MySpace.$elements.signinPopinContainer = null;

    /**
     * @namespace Collection des labels i18n de l'application.
     */
    MySpace.i18n = {
        technicalErrorMessage: {key: 'global_error_technical', value: ''}, // Existant en BDD.
        datasBadFormattedMessage: {key: 'global_error_datasBadFormatted', value: ''},
        authenticationExpiredMessage: {key: 'fo_sso_error_authenticationExpired', value: ''},
        authenticationForbiddenMessage: {key: 'fo_sso_error_authenticationForbidden', value: ''},
        authenticatedFailedMessage: {key: 'fo_sso_error_authenticationFailed', value: ''},
        createFolderSuccesMessage: {key: 'fo_myspace_notice_createFolderSuccess', value: ''},
        signupForbidden: {key: 'fo_myspace_error_signupForbidden', value: ''},
        resetPasswordSuccessMessage: {key: 'fo_myspace_notice_resetPasswordSuccess', value: ''},
        accountNotExistsMessage: {key: 'fo_myspace_resetPassword_accountNotExists', value: ''},
        duplicateFolderErrorMessage: {key: 'fo_myspace_error_duplicateFolderError', value: ''},
        duplicateBookmarkErrorMessage: {key: 'fo_myspace_error_duplicateBookmarkError', value: ''},
        bookmarkAdded: {key: 'fo_myspace_notice_bookmarkAdded', value: ''},
        createBookmarkAuthenticatedFailedMessage: {key: 'fo_myspace_error_createBookmarkAuthenticatedFailed', value: ''},
        createBookmarkAuthenticatedSuccessMessage: {key: 'fo_myspace_notice_createBookmarkAuthenticatedSuccess', value: ''},
        createBookmarkAnonymousFailedMessage: {key: 'fo_myspace_error_createBookmarkAnonymousFailed', value: ''},
        createBookmarkAnonymousSuccessMessage: {key: 'fo_myspace_notice_createBookmarkAnonymousSuccess', value: ''},
        noFolderSelectedInfoMessage: {key: 'fo_myspace_info_noFolderSelected', value: ''},
        emailNotEmpty: {key: 'global_error_emailNotEmpty', value: ''},
        passwordNotEmpty: {key: 'global_error_passwordNotEmpty', value: ''},
        emailInvalid: {key: 'fo_global_error_emailInvalid', value: ''},
        emailAlreadyExists: {key: 'fo_global_error_emailAlreadyExists', value: ''},
        emailNotConfirmed: {key: 'fo_global_error_emailNotConfirmed', value: ''},
        headerAnonymousTitle: {key: 'fo_myspace_header_anonymousTitle', value: ''},
        headerAnonymousSubTitle: {key: 'fo_myspace_header_anonymousSubTitle', value: ''},
        emailLabel: {key: 'fo_myspace_form_emailLabel', value: ''},
        emailPlaceholder: {key: 'fo_myspace_form_emailPlaceholder', value: ''},
        confirmEmailLabel: {key: 'fo_myspace_form_confirmEmailLabel', value: ''},
        confirmEmailPlaceholder: {key: 'fo_myspace_form_confirmEmailPlaceholder', value: ''},
        passwordLabel: {key: 'fo_myspace_form_passwordLabel', value: ''},
        signinLabel: {key: 'fo_myspace_form_signinLabel', value: ''},
        forgotPasswordLabel: {key: 'fo_myspace_form_forgotPasswordLabel', value: ''},
        modifyPasswordLabel: {key: 'fo_myspace_form_modifyPasswordLabel', value: ''},
        socialConnectLabel: {key: 'fo_myspace_form_socialConnectLabel', value: ''},
        headerAuthenticatedTitleLabel: {key: 'fo_myspace_header_authenticatedTitle', value: ''},
        myProfileLabel: {key: 'fo_myspace_header_myProfileLabel', value: ''},
        myBookmarksLabel: {key: 'fo_myspace_header_myBookmarksLabel', value: ''},
        myRequestsLabel: {key: 'fo_myspace_header_myRequestsLabel', value: ''},
        mySubscriptionsLabel: {key: 'fo_myspace_header_mySubscriptionsLabel', value: ''},
        logoutLabel: {key: 'fo_myspace_header_logoutLabel', value: ''},
        createBookmarkDefaultFolderAuthenticatedSuccess: {key: 'fo_myspace_notice_createBookmarkDefaultFolderAuthenticatedSuccess', value: ''},
        createBookmarkDefaultFolderAuthenticatedFailed: {key: 'fo_myspace_error_createBookmarkDefaultFolderAuthenticatedFailed', value: ''},
        duplicateBookmarkDefaultFolderAuthenticatedError: {key: 'fo_myspace_error_duplicateBookmarkDefaultFolderAuthenticatedError', value: ''},
        limitBookmarkAnonymous: {key: 'fo_myspace_error_limitBookmarkAnonymous', value: ''},
        classifyBookmarkQuestion: {key: 'fo_myspace_notice_classifyBookmarkQuestion', value: ''},
        classifyBookmarkButton: {key: 'fo_myspace_notice_classifyBookmarkButton', value: ''},
        bookmarkAddNewFolderPlaceholderLabel: {key: 'fo_myspace_bookmark_addNewFolderPlaceholder', value: ''},
        siteLabel: {key: 'global_casedsitelabel', value: ''},
        bookmarkAnonymousTitle: {key: 'fo_myspace_bookmark_anonymousTitle', value: ''},
        bookmarkAnonymousSubTitle: {key: 'fo_myspace_bookmark_anonymousSubTitle', value: ''},
        formAccountChoice: {key: 'fo_myspace_form_accountChoice', value: ''},
        formNoAccountChoice: {key: 'fo_myspace_form_noAccountChoice', value: ''}
    };

    /**
     * @namespace Collection des templates de l'application.
     */
    MySpace.templates = {};

    /**
     * Template commun du formulaire signin/signup.
     *
     * @type string
     */
    MySpace.templates.signinSignupForms = '\n\
        <form class="myspace-form" method="post">\n\
            <div class="user-message"></div>\n\
            <p class="myspace-subtitle small">\n\
                {subTitle}\n\
            </p>\n\
            <p class="account-choice">\n\
                <label for="account">\n\
                    <input class="type-radio-signin" type="radio" name="account" value="1" checked="checked" /> {formAccountChoice}\n\
                </label>\n\
                <label for="account">\n\
                    <input class="type-radio-signin" type="radio" name="account" value="0" /> {formNoAccountChoice}\n\
                </label>\n\
            </p>\n\
            <p class="field-signin">\n\
                <label for="email"><span class="icon mail"></span>{emailLabel}</label>\n\
                <input class="type-text-signin" type="text" placeholder="{emailPlaceholder}" name="email" />\n\
            </p>\n\
            <p class="field-signin hidden confirm-email">\n\
                <label for="email-confirm"><span class="icon mail"></span>{confirmEmailLabel}</label>\n\
                <input class="type-text-signin" type="text" placeholder="{confirmEmailPlaceholder}" name="email-confirm" />\n\
            </p>\n\
            <p class="field-signin">\n\
                <label for="password"><span class="icon password"></span>{passwordLabel}</label>\n\
                <input class="type-text-signin" type="password" name="password" value="" placeholder=""/>\n\
            </p>\n\
            <p class="forgotten-password">\n\
                <a class="link-cursor">{forgotPasswordLabel}</a>\n\
            </p>\n\
            <p class="submit-button">\n\
                <button class="myspace-submit">{signinLabel}</button>\n\
            </p>\n\
        </form>\n\
        <div class="myspace-social">\n\
            <p>{socialConnectLabel}</p>\n\
            <span class="icon facebook"></span>\n\
            <span class="icon google"></span>\n\
        </div>\n\
    ';

    /**
     * Template de la tooltip anonyme du header.
     *
     * @type string
     */
    MySpace.templates.headerTooltipAnonymous = '\
    <div class="myspace-tooltip" id="myspace-header-anonymous-container">\n\
        <div class="icon close-gray"></div>\n\
        <div class="tooltip-arrow"></div>\n\
        <div id="myspace-header-anonymous-content">\n\
            <div class="myspace-logo">\n\
                <span class="icon star-myspace"></span><span class="@siteName@">my</span>{siteLabel}\n\
            </div>\n\
            <p class="myspace-title big">\n\
                {titleLabel}\n\
            </p>\n\
            <div class="myspace-message">\n\
                {siginSignupForm}\n\
            </div>\n\
            <div class="myspace-image">\n\
                <img src="@urlProtocol@@imageSubDomain@.@domainName@.@currentTld@@localeUrl@/media/ps/images/@siteName@/myspace/myspace-preview.jpg" alt="@mySpaceLabel@" />\n\
            </div>\n\
        </div>\n\
        <div class="myspace-tooltip-footer"></div>\n\
    </div>\n\
    ';

    /**
     * Template de la tooltip authentifie du header.
     *
     * @type string
     */
    MySpace.templates.headerTooltipAuthenticatedHtml = '\n\
        <div id="myspace-header-authenticated-container" class="myspace-tooltip access">\n\
            <div class="icon close-gray"></div>\n\
            <div class="myspace-logo">\n\
                <span class="icon star-myspace"></span><span class="@siteName@">my</span>{siteLabel}\n\
            </div>\n\
            <p class="big">\n\
                {titleLabel}\n\
            </p>\n\
            <ul id="myspace-header-authenticated-links" class="myspace-menu">\n\
                <li>\n\
                    <a href="{myProfileUrl}">\n\
                        <span class="icon user"></span>{myProfileLabel}\n\
                    </a>\n\
                </li>\n\
                <li>\n\
                    <span class="icon mail-black"></span>\n\
                    <a href="{mySubscriptionsUrl}">{mySubscriptionsLabel}</a>\n\
                </li>\n\
                <li>\n\
                    <span class="icon favoritesmall"></span>\n\
                    <a href="{myBookmarksUrl}">{myBookmarksLabel}</a>\n\
                </li>\n\
                <li>\n\
                    <span class="icon listsmall"></span>\n\
                    <a href="{myRequestsUrl}">{myRequestsLabel}</a>\n\
                </li>\n\
                <li>\n\
                    <span class="icon password"></span>\n\
                    <a href="{modifyPasswordUrl}">{modifyPasswordLabel}</a>\n\
                </li>\n\
            </ul>\n\
            <p class="myspace-logout">\n\
                <span id="myspace-header-logout">{logoutLabel} <span class="icon small-cross"></span>\n\</span>\n\
            </p>\n\
            <div class="tooltip-arrow"></div>\n\
        </div>';

    /**
     * Template du lien anomyme du header.
     *
     * @type string
     */
    MySpace.templates.headerLinkAnonymous = '<div class="myspace-btn"><span class="icon starsmall-white"></span> <span class="my">@mySpacePrefixLabel@</span>@siteLabel@</div>';

    /**
     * Template du lien authentifie du header
     *
     * @type string
     */
    MySpace.templates.headerLinkAuthenticated = '<div class="myspace-btn"><span class="icon starsmall-white"></span> <span class="my">@mySpacePrefixLabel@</span>@siteLabel@ | {email}{name}</div>';

    /**
     * Template du conteneur de la popin d'ajout d'un bookmark.
     *
     * @type string
     */
    MySpace.templates.addBookmarkPopinContainer = '\n\
        <div id="myspace-popup">\n\
            <div id="myspace-popup-content" class="myspace-content {cssClass}">\n\
                {content}\n\
            </div>\n\
            <div id="myspace-popup-footer"></div>\n\
            <div class="myspace-popup-close icon close-gray"></div>\n\
        </div>';

    /**
     * Template de la popin de la liste des repertoires oe ajouter un favori en authentifie.
     *
     * @type string
     */
    MySpace.templates.accessibleFoldersAuthenticated = '\
            <div class="myspace-logo">\n\
                <span class="icon star-myspace"></span><span class="@siteName@">my</span>{siteLabel}\n\
            </div>\n\
            <p class="myspace-title big first-message">{firstMessage}</p>\n\
            <p class="myspace-subtitle small second-message">{secondMessage}</p>\n\
            <form class="add-bookmark-form" method="post" accept-charset="utf-8">\n\
                <input type="hidden" name="entity-id" value="{entityId}" />\n\
                <input type="hidden" name="entity-type" value="{entityType}" />\n\
                <div id="folders-container">\n\
                    <ul>\n\
                        {folderIdListElements}\n\
                    </ul>\n\
                </div>\n\
                <div id="new-folder">\n\
                    <input class="type-text-menu" name="new-folder-name" type="text" placeholder="{newFolderPlaceholder}" />\n\
                    <div class="user-message"></div>\n\
                </div>\n\
                <p class="submit-folder">\n\
                    <input class="type-submit" name="add-bookmark" type="submit" value="{classifyButton}" />\n\
                </p>\n\
            </form>\n\
            \n\
    ';

    /**
     * Template pour les messages utilisateurs.
     *
     * @type string
     */
    MySpace.templates.userMessageLine = '<div class="{level}">{message}</div>';

    /**
     * Template de construction d'un ligne de repertoires accessibles en authentifie.
     *
     * @type string
     */
    MySpace.templates.accessibleFolderLineAuthenticated = '\
        <li>\n\
            <input class="type-checkbox" name="folder" type="checkbox" value="{folderId}" {checked} {disabled} /> {folderName}\n\
        </li>';

    /**
     * Template de message lors des popin.
     *
     * @type string
     */
    MySpace.templates.popinMessage = '\
            <div class="myspace-logo">\n\
                <span class="icon star-myspace"></span><span class="@siteName@">my</span>{siteLabel}\n\
            </div>\n\
            <p class="myspace-title big">\n\
                {message}\n\
            </p>\n\
    ';

    /**
     * Template de la popin du formulaire de signin/signup (utiliser pour bookmarkPopin, signinPopin...).
     *
     * @type string
     */
    MySpace.templates.signinSignupFormPopin = '\
        <div class="myspace-logo">\n\
            <span class="icon star-myspace"></span><span class="@siteName@">my</span>{siteLabel}\n\
        </div>\n\
        <div class="myspace-title big">{title}</div>\n\
        <div class="myspace-message">\n\
            {siginSignupForm}\n\
        </div>\n\
        <div class="myspace-image">\n\
            <img src="@urlProtocol@@imageSubDomain@.@domainName@.@currentTld@@localeUrl@/media/ps/images/@siteName@/myspace/myspace-preview.jpg" alt="@mySpaceLabel@" />\n\
        </div>\n\
    ';

    /**
     * Template de loader avec overlay (pour empecher les multiples click pendant les requetes POST).
     *
     * @type string
     */
    MySpace.templates.loaderWithOverlay = '\
        <div id="myspace-loader">\n\
            <div class="loader"></div>\n\
        </div>';

    /**
     * @namespace Collection des methodes de recuperation des templates html.
     */
    MySpace.gui = {};

    /**
     * Construit et retourne la vue du formulaire sigin/signup.
     *
     * @param {string} subTitle                Sous-titre du formulaire.
     * @param {string} formAccountChoice       Libelle du bouton radio "account".
     * @param {string} formNoAccountChoice     Libelle du bouton radio "account".
     * @param {string} passwordLabel           Libelle du champ mot de passe.
     * @param {string} emailLabel              Libelle du champ email.
     * @param {string} emailPlaceholder        Libelle du placeholder email.
     * @param {string} confirmEmailLabel       Libelle du champ Confirmer email.
     * @param {string} confirmEmailPlaceholder Libelle du placeholder Confirmer email.
     * @param {string} passwordLabel           Libelle du champ mot de passe.
     * @param {string} forgotPasswordLabel     Libelle du lien d'oubli de mot de passe.
     * @param {string} signinLabel             Libelle du bouton de connection.
     * @param {string} socialConnectLabel      Libelle du bloc de connection via les media sociaux.
     *
     * @return {string}
     */
    MySpace.gui.getSigninSignupForms = function(subTitle, formAccountChoice, formNoAccountChoice, emailLabel, emailPlaceholder, confirmEmailLabel, confirmEmailPlaceholder, passwordLabel, forgotPasswordLabel, signinLabel, socialConnectLabel) {
        var html = MySpace.templates.signinSignupForms;

        html = html.replace('{subTitle}', subTitle);
        html = html.replace('{formAccountChoice}', formAccountChoice);
        html = html.replace('{formNoAccountChoice}', formNoAccountChoice);
        html = html.replace('{emailPlaceholder}', emailPlaceholder);
        html = html.replace('{emailLabel}', emailLabel);
        html = html.replace('{confirmEmailPlaceholder}', confirmEmailPlaceholder);
        html = html.replace('{confirmEmailLabel}', confirmEmailLabel);
        html = html.replace('{passwordLabel}', passwordLabel);
        html = html.replace('{signinLabel}', signinLabel);
        html = html.replace('{forgotPasswordLabel}', forgotPasswordLabel);
        html = html.replace('{socialConnectLabel}', socialConnectLabel);

        return html;
    };

    /**
     * Construit et retourne la vue du header anonyme.
     *
     * @param {string} siteLabel       Libelle du site.
     * @param {string} titleLabel      Titre de la tooltip.
     * @param {string} siginSignupForm Formulaire de signin/signup.
     *
     * @return {object}
     */
    MySpace.gui.getHeaderTooltipAnonymousHtml = function(siteLabel, titleLabel, siginSignupForm) {
        var html = MySpace.templates.headerTooltipAnonymous;

        html = html.replace('{siteLabel}', siteLabel);
        html = html.replace('{titleLabel}', titleLabel);
        html = html.replace('{siginSignupForm}', siginSignupForm);

        return $(html);
    };

    /**
     * Contruit et retourne le template de la vue authentifie.
     *
     * @param {string} siteLabel            Libelle du site.
     * @param {string} titleLabel           Titre de la tooltip.
     * @param {string} myProfileLabel       Titre du lien "mon profil".
     * @param {string} mySubscriptionsLabel Titre du lien "mes abonnements".
     * @param {string} myBookmarksLabel     Titre du lien "mes favoris".
     * @param {string} myRequestsLabel      Titre du lien "mes demandes".
     * @param {string} modifyPasswordLabel  Titre du lien "modifier mon mot de passe".
     * @param {string} logoutLabel          Titre du lien "se deconnecter".
     *
     * @return {object}
     */
    MySpace.gui.getHeaderTooltipAuthenticatedHtml = function(siteLabel, titleLabel, myProfileLabel, mySubscriptionsLabel, myBookmarksLabel, myRequestsLabel, modifyPasswordLabel, logoutLabel) {
        var html = MySpace.templates.headerTooltipAuthenticatedHtml;
        html = html.replace('{siteLabel}', siteLabel);
        html = html.replace('{titleLabel}', titleLabel);
        html = html.replace('{myProfileLabel}', myProfileLabel);
        html = html.replace('{mySubscriptionsLabel}', mySubscriptionsLabel);
        html = html.replace('{myBookmarksLabel}', myBookmarksLabel);
        html = html.replace('{myRequestsLabel}', myRequestsLabel);
        html = html.replace('{modifyPasswordLabel}', modifyPasswordLabel);
        html = html.replace('{logoutLabel}', logoutLabel);

        html = html.replace('{myProfileUrl}', MySpace.datas.uri.myProfileUrl);
        html = html.replace('{mySubscriptionsUrl}', MySpace.datas.uri.mySubscriptionsUrl);
        html = html.replace('{myBookmarksUrl}', MySpace.datas.uri.myBookmarksUrl);
        html = html.replace('{myRequestsUrl}', MySpace.datas.uri.myRequestsUrl);
        html = html.replace('{modifyPasswordUrl}', MySpace.datas.uri.modifyPasswordUrl);

        return $(html);
    };

    /**
     * Construit et retourne le bloc header anonyme.
     *
     * @return {object}
     */
    MySpace.gui.getHeaderLinkAnonymousHtml = function() {
        return $(MySpace.templates.headerLinkAnonymous);
    };

    /**
     * Construit et retourne le bloc authentifie du header.
     *
     * @param {string} firstName Prenom de l'utilisateur.
     * @param {string} lastName  Nom de l'utilisateur.
     * @param {string} email     Email de l'utilisateur.
     *
     * @return {object}
     */
    MySpace.gui.getHeaderLinkAuthenticatedsHtml = function(firstName, lastName, email) {
        var html = MySpace.templates.headerLinkAuthenticated;

        if (null !== firstName && firstName.length > 0 && null !== lastName && lastName.length > 0) {
            html = html.replace('{name}', firstName + ' ' + lastName);
            html = html.replace('{email}', '');
        } else {
            html = html.replace('{name}', '');
            html = html.replace('{email}', email);
        }

        return $(html);
    };

    /**
     * Construit et retourne le template du conteneur de la popin 'ajouter un bookmark'.
     *
     * @param {string} content    Contenu e ajouter.
     * @param {string} cssClass   Classe Css personalisee (bookmark anonyme/authentifie).
     *
     * @returns {object}
     */
    MySpace.gui.getAddBookmarkPopinContainer = function(content, cssClass) {
        var html = MySpace.templates.addBookmarkPopinContainer;
        html = html.replace('{content}', content);
        html = html.replace('{cssClass}', cssClass);
        return $(html);
    };

    /**
     * Construit et retourne le template de la liste des repertoires accessibles.
     *
     * @param {string} siteLabel            Libelle du site courant.
     * @param {string} firstMessage         Message principal.
     * @param {string} secondMessage        Message secondaire.
     * @param {string} classifyButton       Libelle du bouton "classer".
     * @param {number} entityId             Id de l'element e partager.
     * @param {string} entityType           Type de l'element e partager.
     * @param {string} newFolderPlaceholder Placeholder du champ d'ajout de nouveau repertoire.
     * @param {string} folderIdListElements Liste des repertoires construite.
     *
     * @return {string}
     */
    MySpace.gui.getAccessibleFoldersAuthenticatedHtml = function(siteLabel, firstMessage, secondMessage, classifyButton, entityId, entityType, newFolderPlaceholder, folderIdListElements) {
        var html = MySpace.templates.accessibleFoldersAuthenticated;
        html = html.replace('{siteLabel}', siteLabel);
        html = html.replace('{firstMessage}', firstMessage);
        html = html.replace('{secondMessage}', secondMessage);
        html = html.replace('{classifyButton}', classifyButton);
        html = html.replace('{entityId}', entityId);
        html = html.replace('{entityType}', entityType);
        html = html.replace('{newFolderPlaceholder}', newFolderPlaceholder);
        html = html.replace('{folderIdListElements}', folderIdListElements);

        return html;
    };

    /**
     * Contstruit et retourne le template d'une ligne de repertoire oe ajoute un favori.
     *
     * @param {number}  folderId   Identifiant du repertoire.
     * @param {string}  folderName Nom du repertoire.
     * @param {boolean} isChecked  Definit si le repertoire doit etre coche.
     * @param {boolean} isDisabled Definit si le repertoire doit etre desactive (pour eviter les doublons).
     *
     * @return {string}
     */
    MySpace.gui.getAccessibleFolderLineAuthenticatedHtml = function(folderId, folderName, isChecked, isDisabled) {
        var checked = '';
        var disabled = '';

        if (true === isChecked) {
            checked = 'checked';
        }

        if (true === isDisabled) {
            disabled = 'disabled="disabled"';
        }

        var html = MySpace.templates.accessibleFolderLineAuthenticated;
        html = html.replace('{folderId}', folderId);
        html = html.replace('{folderName}', folderName);
        html = html.replace('{checked}', checked);
        html = html.replace('{disabled}', disabled);

        return html;
    };

    /**
     * Construit et recupere le template de message lors du process d'ajout de bookmark.
     *
     * @param {string} siteLabel Nom du site courant.
     * @param {string} message   Message e afficher (succes, echec...).
     *
     * @return {string}
     */
    MySpace.gui.getPopinMessageHtml = function(siteLabel, message) {
        var html = MySpace.templates.popinMessage;
        html = html.replace('{siteLabel}', siteLabel);
        html = html.replace('{message}', message);

        return html;
    };

    /**
     * Contruit et retourne le contenu de la popin d'avertissement des bookmarks anonyme.
     *
     * @param {string} siteLabel       Libelle du site courant.
     * @param {string} title           Titre de la popin.
     * @param {string} siginSignupForm Formulaire Signin/signup.
     *
     * @return {string}
     */
    MySpace.gui.getSigninSignupFormPopinHtml = function(siteLabel, title, siginSignupForm) {
        var html = MySpace.templates.signinSignupFormPopin;
        html = html.replace('{siteLabel}', siteLabel);
        html = html.replace('{title}', title);
        html = html.replace('{siginSignupForm}', siginSignupForm);

        return html;
    };

    /**
     * Construit et retourne le message utlisateur e afficher.
     *
     * @param {string} level   Niveau du message (info, notice, error).
     * @param {string} message Message e afficher.
     *
     * @returns {string}
     */
    MySpace.gui.getUserMessageLineHtml = function(level, message) {
        var html = MySpace.templates.userMessageLine;
        html = html.replace('{level}', level);
        html = html.replace('{message}', message);
        return html;
    };

    /**
     * Construit et retourne le template du loader avec un overlay.
     *
     * @return {object}
     */
    MySpace.gui.getLoaderWithOverlayHtml = function() {
        var html = MySpace.templates.loaderWithOverlay;
        return $(html);
    };

    /**
     * @namespace Collection de fonctions asynchrones necessaires au fonctionnement de l'application.
     */
    MySpace.api = {};

    /**
     * Methode public pour initialiser l'objet i18n.
     *
     * @param {function} callback Fonction callback appelee apres le retour dy WS.
     *
     * @returns {void}
     */
    MySpace.api.initTranslation = function(callback) {
        MySpace.ws.initTranslation(
                function(i18nObject) {
                    MySpace.i18n = i18nObject;

                    callback.apply();
                },
                MySpace.i18n
                );
    };

    /**
     * Methode pour verifier l'authentification e myspace.
     *
     * @param {function} callback Fontion callback appelee apres l'initialisation de l'authentification du client.
     *
     * @return {void}
     */
    MySpace.api.isAuthenticated = function(callback) {
        // Lecture du cookie d'autentification.
        var token = getCookie('ve-token-sso');
        // Si le token d'authentification est present, on verifie la validite du token.
        if ('string' === typeof (token)) {
            var visitorId = getCookie('visitor');
            MySpace.ws.isAuthenticated(
                    callback,
                    token,
                    visitorId,
                    MySpace.datas.siteName
                    );
        } else {
            callback.apply();
        }
    };

    /**
     * Ajoute un ecouteur sur sur les boutons "ajouter aux favoris".
     *
     * @return {void}
     */
    MySpace.api.addBookmarkListener = function() {
        // On pose les ecouteurs sur les boutons 'ajouter aux favoris' des pages stand 'Produit', 'Catalogue', 'News'...
        $(document).one('click', '.add-bookmark-button', MySpace.callback.bookmarkPopin.addBookmarkOnClick);
    };

    /**
     * Ouvre la popin d'ajout de bookmark en fonction du contexte.
     *
     * @param {number} entityId   Id de l'element a partager.
     * @param {string} entityType Type de l'element a partager.
     *
     * @return {void}
     */
    MySpace.api.openAddBookmarkPopin = function(entityId, entityType) {
        if (true === MySpace.datas.userInfo.isAuthenticated) {
            // Appel au webservice de recuperation de la liste des repertoires.
            MySpace.ws.getAccessibleFolders(
                    MySpace.callback.bookmarkPopin.getAccessibleFoldersOnResultWsSucess,
                    MySpace.callback.bookmarkPopin.getAccessibleFoldersOnResultWsError,
                    MySpace.datas.userInfo.idv,
                    entityId,
                    entityType
                    );
        } else {
            if (null === MySpace.datas.userInfo.idv) {
                // On recupere l'id du visiteur dans les cookies.
                MySpace.datas.userInfo.idv = getCookie('visitor');
            }

            // Appel aux webservice d'ajout du bookmark en anonyme.
            MySpace.ws.addBookmarkAnonymous(
                    MySpace.callback.bookmarkPopin.addBookmarkAnonymousOnResultWs,
                    MySpace.datas.userInfo.idv,
                    entityId,
                    entityType,
                    true
                    );
        }
    };

    /**
     * Methode generique pour la gestion des erreurs communes au process d'ajout de favori authentifie.
     *
     * @param {object} datas Retour du WebService.
     *
     * @return {void}
     */
    MySpace.api.manageAddBookmarkAuthenticatedErrors = function(datas) {
        var cssClass = 'bookmark-authenticated';
        if (null === datas || 500 === datas.responseStatus) {
            // On appelle la fonction qui gere l'affichage du contenu.
            MySpace.mediator.bookmarkPopin.changeContent(
                    MySpace.i18n.technicalErrorMessage.value,
                    cssClass,
                    true
                    );
        } else {
            // Autres erreurs non prise en compte.
            MySpace.mediator.bookmarkPopin.changeContent(
                    MySpace.i18n.datasBadFormattedMessage.value,
                    cssClass,
                    true
                    );
        }
    };

    /**
     * Gestion des erreurs fonctionnelles.
     *
     * @param {object} functionalError Erreur fonctionnelle a traiter.
     *
     * @return {void}
     */
    MySpace.api.manageAddBookmarkAuthenticatedFunctionnalError = function(functionalError) {
        var cssClass = 'bookmark-authenticated';

        switch (functionalError) {
            // 4. L'authentification a expire.
            case 4 :
                // On force la deconnexion.
                MySpace.api.logout();

                // On affiche un message d'info.
                MySpace.mediator.bookmarkPopin.changeContent(
                        MySpace.i18n.authenticationExpiredMessage.value,
                        cssClass,
                        true
                        );
                break;

                // 3. Le token et/ou l'idv donne en param est null.
                // 5. Le token n'existe pas sur le serveur (en BDD).
            case 3 :
            case 5 :
                // On force la deconnexion.
                MySpace.api.logout();

                // On affiche un message d'info.
                MySpace.mediator.bookmarkPopin.changeContent(
                        MySpace.i18n.authenticatedFailedMessage.value,
                        cssClass,
                        true
                        );

                break;

                // 6. Le couple idv/token n'est pas coherent (idv du token <> idv donne).
                // 7. Authentification refuse (token forge).
            case 6 :
            case 7 :
                // On force la deconnexion.
                MySpace.api.logout();

                // On affiche un message d'info.
                MySpace.mediator.bookmarkPopin.changeContent(
                        MySpace.i18n.authenticationForbiddenMessage.value,
                        cssClass,
                        true
                        );
                break;

                // Autres erreurs non prises en compte.
            default:
                MySpace.mediator.bookmarkPopin.changeContent(
                        MySpace.i18n.datasBadFormattedMessage.value,
                        cssClass,
                        true
                        );
                break;
        }
    };

    /**
     * Recupere les parametres du formulaire de login:
     *                                                      {
     *                                                        email: "foo@bar.fr",
     *                                                        password: "foo-bar"
     *                                                      }
     *
     * @param {object}  $signinForm Formulaire de connexion.
     * @param {boolean} emailOnly  Vérifie uniquement l'email.
     *
     * @returns {object}
     */
    MySpace.api.manageSigninFormParams = function($signinForm, emailOnly) {
        var formParameters = $signinForm.serializeArray();
        var resultParams = {
            email: null,
            password: null,
            account: true,
            errors: []
        };

        var emailConfirm = null;
        var ckeckEmailConfirm = false;

        $.each(formParameters, function(index, object) {
            if ('email' === object.name) {
                resultParams.email = jQuery.trim(object.value);
                $signinForm.find('input[name="email"]').val(resultParams.email);

                var emailError = MySpace.api.validateEmail(resultParams.email);
                if (null !== emailError) {
                    resultParams.errors.push(emailError);
                } else {
                    if (true !== emailOnly) {
                        ckeckEmailConfirm = true;
                    }
                }
            }

            if (true !== emailOnly && 'password' === object.name) {
                resultParams.password = jQuery.trim(object.value);
                $signinForm.find('input[name="password"]').val(resultParams.password);

                if (0 === resultParams.password.length) {
                    resultParams.errors.push(MySpace.i18n.passwordNotEmpty.value);
                }
            }

            if (true !== emailOnly && 'email-confirm' === object.name) {
                emailConfirm = jQuery.trim(object.value);
                $signinForm.find('input[name="email-confirm"]').val(resultParams.password);
            }

            if ('account' === object.name) {
                if ('0' == object.value) {
                    resultParams.account = false;
                }
            }
        });

        if (true === ckeckEmailConfirm && false === resultParams.account && resultParams.email !== emailConfirm) {
            resultParams.errors.push(MySpace.i18n.emailNotConfirmed.value);
        }

        return resultParams;
    };

    /**
     * Ajoute un ou plusieurs messages d'erreur dans le formulaire de signin/signup.
     *
     * @param {object} $siginFormContainer Formulaire de signin/signup.
     * @param {array}  errors              Messages d'erreur a afficher.
     * @param {string} level               Niveau des messages d'erreur.
     *
     * @return {void}
     */
    MySpace.api.addUserMessagesOnSigninForm = function($siginFormContainer, errors, level) {
        var $errorContainerNode = $siginFormContainer.find('.user-message');

        $.each(errors, function(index, error) {
            var errorMessage = MySpace.gui.getUserMessageLineHtml(level, error);
            $errorContainerNode.append(errorMessage);
        });

        if (errors.length > 0) {
            $errorContainerNode.show();
        }
    };

    /**
     * Gestion des erreurs du WS de reset de MDP.
     *
     * @param {Object} $signinForm Formulaire de signin.
     * @param {Object} datas       Données de retour du WS.
     *
     * @return {void}
     */
    MySpace.api.manageResetPasswordWsResult = function($signinForm, datas) {
        var message = MySpace.i18n.technicalErrorMessage.value;
        var level = 'error';

        if (null !== datas && 200 === datas.responseStatus) {
            message = MySpace.i18n.resetPasswordSuccessMessage.value;
            level = 'notice';
        } else if (null !== datas && (datas.responseStatus >= 400 && datas.responseStatus < 500)) {
            var functionalError = datas.functionalErrors[0];

            if (1 === functionalError) {
                message = MySpace.i18n.accountNotExistsMessage.value;
            }
        }

        MySpace.api.addUserMessagesOnSigninForm($signinForm, [message], level);
    };

    /**
     * Methode pour attacher les evenements au formulaire de "signin" dans la popin des demandes.
     *
     * @param {object} $signinForm Formulaire de signin.
     *
     * @return {void}
     */
    MySpace.api.bindRequestSigninFormEvents = function($signinForm) {
        // On pose les évènements sur les boutons radio.
        MySpace.api.bindAccountChoiceRadioButton($signinForm);

        // On pose l'ecouteur sur la sousmission du formulaire.
        $signinForm.on('submit', MySpace.callback.requestPopin.signinOnSubmit);

        // On pose l'ecouteur sur le clic du lien "mot de passe oublié".
        $signinForm.find('.forgotten-password a').on('click', MySpace.callback.requestPopin.resetPasswordOnClick);

        MySpace.$elements.requestSigninForm = $signinForm;
    };

    /**
     * Methode pour attacher les evenements au bouton de redirection vers la page des demandes.
     *
     * @param {object} $mySpaceRequestButton Bouton vers la page des demandes.
     *
     * @return {void}
     */
    MySpace.api.bindRequestButtonEvents = function($mySpaceRequestButton) {
        $mySpaceRequestButton.bind('click', MySpace.callback.requestPopin.redirectOnClick);
    };

    /**
     * Nettoie les messages d'erreur des formulaire de signin/signup.
     *
     * @param {object} $siginForm Formulaire de signin.
     *
     * @return {void}
     */
    MySpace.api.cleanUserMessageOnSigninForm = function($siginForm) {
        var $errorNode = $siginForm.find('.user-message');
        $errorNode.children().remove();
        $errorNode.hide();
    };

    /**
     * Methode de validation d'un email.
     *
     * @param {string} email Email a valider.
     *
     * @returns {void}
     */
    MySpace.api.validateEmail = function(email) {
        var regUrl = /^.+@.+\..+$/;

        // Champs vide.
        if (0 === email.length) {
            return MySpace.i18n.emailNotEmpty.value;
        } else if (false === regUrl.test(email) || email.indexOf(' ') !== -1) {
            // Champs invalide.
            return MySpace.i18n.emailInvalid.value;
        } else {
            return null;
        }
    };

    /**
     * Ferme la popin automatiquement au bout de XX secondes.
     *
     * @param {boolean} closePopin Definit si la fermeture automatique doit etre creee.
     *
     * @return {void}
     */
    MySpace.api.closeBookmarkPopinAuto = function(closePopin) {
        if (true === closePopin) {
            MySpace.datas.timeout.bookmarkPopin = setInterval(
                    function() {
                        MySpace.mediator.bookmarkPopin.closePopin();
                    },
                    MySpace.datas.closePopinTimeoutMilliseconds
                    );
        }
    };

    /**
     * Nettoie le timeout eventuel de fermeture de la popin.
     *
     * @returns {void}
     */
    MySpace.api.clearBookmarkPopinTimeout = function() {
        // On nettoie les timer de la popin.
        if (null !== MySpace.datas.timeout.bookmarkPopin) {
            clearTimeout(MySpace.datas.timeout.bookmarkPopin);
        }
    };

    /**
     * Methode d'authentification du client.
     *
     * @param {string} redirectionUrl URL de redirection.
     *
     * @return {void}
     */
    MySpace.api.authenticate = function() {
        // Modification du header.
        MySpace.mediator.headerLink.initializeContent();

        if (true === MySpace.datas.userInfo.isAuthenticated) {
            // Setter les cookies "ve-token-sso" et "visitor" ici ?
            var cookiePathname = '/';

            // Le cookie "ve-token-sso" est valide 2 mois.
            var expiresToken = new Date();
            expiresToken.setTime(expiresToken.getTime() + ((24 * 3600 * 1000) * 60));

            // Le cookie "visitor" est valide 1 an.
            var expiresVisitor = new Date();
            expiresVisitor.setTime(expiresVisitor.getTime() + (365 * 24 * 3600 * 1000));

            saveCookie('ve-token-sso', MySpace.datas.userInfo.token, expiresToken, cookiePathname, '@domainName@.@currentTld@');
            saveCookie('visitor', MySpace.datas.userInfo.idv, expiresVisitor, cookiePathname, '@domainName@.@currentTld@');
        }

        return MySpace.datas.userInfo.isAuthenticated;
    };

    /**
     * Methode qui gere la deconnexion du client.
     *
     * @return {boolean}
     */
    MySpace.api.logout = function() {
        // Suppression du cookie d'authentification.
        MySpace.api.deleteAuthenticationCookie();

        // Remise e zero des donnees persistantes.
        MySpace.datas.userInfo.firstName = null;
        MySpace.datas.userInfo.email = null;
        MySpace.datas.userInfo.isAuthenticated = false;
        MySpace.datas.userInfo.lastName = null;
        MySpace.datas.userInfo.token = null;

        // Rafraichissement du header.
        MySpace.mediator.headerLink.initializeContent();

        return true;
    };

    /**
     * Supprime le cookie d'authentification.
     *
     * @returns {void}
     */
    MySpace.api.deleteAuthenticationCookie = function() {
        // Suppression du token afin d'eviter de rappeler ce WS,
        // tant que l'utilisateur ne s'est pas authentifie e nouveau.
        var expiresToken = new Date();
        expiresToken.setTime(expiresToken.getTime() - 1);
        saveCookie('ve-token-sso', '', expiresToken, '/', '@domainName@.@currentTld@');
    };

    /**
     * Methode generique pour recuperer le message d'erreur du formulaire de signin/signup.
     *
     * @param {object} datas Donnees de retour des WS SSO.
     *
     * @return {string} Message d'erreur.
     */
    MySpace.api.getSigninFormErrorMessage = function(datas) {
        var message = null;

        if (null === datas) {
            message = MySpace.i18n.technicalErrorMessage.value;
        } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
            var functionalError = datas.functionalErrors[0];

            switch (functionalError) {
                // Echec de l'authentification.
                case 1:
                case 12:
                case 3:
                    message = MySpace.i18n.authenticatedFailedMessage.value;
                    break;

                    // Authentification impossible (pb de sécurité).
                case 2:
                    message = MySpace.i18n.authenticationForbiddenMessage.value;
                    break;

                    // Inscription impossible (erreur interne).
                case 8:
                case 9:
                case 11:
                    message = MySpace.i18n.signupForbidden.value;
                    break;

                    // Email existant.
                case 13:
                    message = MySpace.i18n.emailAlreadyExists.value;
                    break;

                default:
                    message = MySpace.i18n.datasBadFormattedMessage.value;
                    break;
            }
        } else {
            message = MySpace.i18n.technicalErrorMessage.value;
        }

        return message;
    };

    /**
     * Retourne l'ancre de redirectin si elle est présente NULL sinon.
     *
     * @return {string}
     */
    MySpace.api.getRedirectAnchor = function() {
        var anchor = window.location.hash;
        var matchString = anchor.match(/^#myspace-([a-z]{1,})$/);

        if (null !== matchString) {
            return matchString[1];
        }

        return null;
    };

    /**
     * On récupère l'url de redirection à partir de l'ancre de l'url.
     *
     * @return {string}
     */
    MySpace.api.getRedirectUrlFromAnchor = function() {
        var matchString = MySpace.api.getRedirectAnchor();

        var redirectUri = MySpace.datas.uri.myProfileUrl;
        switch (matchString) {
            case 'bookmark':
                redirectUri = MySpace.datas.uri.myBookmarksUrl;
                break;

            case 'request':
                redirectUri = MySpace.datas.uri.myRequestsUrl;
                break;

            case 'subscription':
                redirectUri = MySpace.datas.uri.mySubscriptionsUrl;
                break;

            default:
                // Par défaut on ne fait rien.
                break;
        }

        return redirectUri;
    };

    /**
     * Pose les évènements sur les boutons radio du choix de compte du formulaire de 'signin/signup'.
     *
     * @param {object} $signinSignupForm Formulaire de 'signin'.
     *
     * @return {void}
     */
    MySpace.api.bindAccountChoiceRadioButton = function($signinSignupForm) {
        var $confirmEmailElement = $signinSignupForm.find('.confirm-email');
        $signinSignupForm.find('.type-radio-signin').on('change', function(e) {
            var $radio = $(e.currentTarget);
            if ('1' == $radio.val()) {
                $confirmEmailElement.hide();
            } else {
                $confirmEmailElement.show();
            }
        });
    };

    /**
     * @namespace Collection des fonctions de mediations de l'application.
     */
    MySpace.mediator = {};

    /**
     * @namespace Collection des fonctions de gestions du lien du header.
     */
    MySpace.mediator.headerLink = {};

    /**
     * Methode de remplacement du lien du header.
     *
     * @return {void}
     */
    MySpace.mediator.headerLink.initializeContent = function() {
        if (null === MySpace.$elements.headerLinksContainer) {
            var $headerLinksContainer = $('#header-links');
            MySpace.$elements.headerLinksContainer = $headerLinksContainer;
        }

        var $link;
        if (true === MySpace.datas.userInfo.isAuthenticated) {
            $link = MySpace.gui.getHeaderLinkAuthenticatedsHtml(MySpace.datas.userInfo.firstName, MySpace.datas.userInfo.lastName, MySpace.datas.userInfo.email);
            $link.bind('click', MySpace.callback.headerLink.openAutenticatedTooltipOnClick);
        } else {
            $link = MySpace.gui.getHeaderLinkAnonymousHtml();
            $link.bind('click', MySpace.callback.headerLink.openAnonymousTooltipOnClick);
        }

        MySpace.$elements.headerLinks = $link;

        MySpace.$elements.headerLinksContainer.html($link);
    };

    /**
     * @namespace Collection des fonctions de la tooltip du header.
     */
    MySpace.mediator.headerTooltip = {};

    /**
     * Methode pour ouvrir la tooltip authentifiee.
     *
     * @return {void}
     */
    MySpace.mediator.headerTooltip.openAuthenticatedTooltip = function() {
        var $contentTooltip = MySpace.gui.getHeaderTooltipAuthenticatedHtml(
                MySpace.i18n.siteLabel.value,
                MySpace.i18n.headerAuthenticatedTitleLabel.value,
                MySpace.i18n.myProfileLabel.value,
                MySpace.i18n.mySubscriptionsLabel.value,
                MySpace.i18n.myBookmarksLabel.value,
                MySpace.i18n.myRequestsLabel.value,
                MySpace.i18n.modifyPasswordLabel.value,
                MySpace.i18n.logoutLabel.value
                );

        $contentTooltip.find('#myspace-header-logout').bind('click', MySpace.callback.headerTooltip.logoutOnClick);

        MySpace.$elements.headerTooltip = $contentTooltip;

        // On prépare un handler pour le clic à coté de la qtip, qu'on pourra facilement
        // unbinder en conservant la référence.
        var outOfQtipClickHandler = {
            click: function(event) {
                if (false === event.isImmediatePropagationStopped()
                        && $(event.target).closest(MySpace.$elements.headerTooltip).length === 0) {
                    // La tooltip n'a pas été trouvée dans les ancêtres de l'élément cliqué.
                    // Ca signifie que qu'on a cliqué en dehors de la tooltip.
                    // On ferme le qtip.
                    MySpace.mediator.headerTooltip.closeTooltip();
                }
            }
        };

        MySpace.$elements.headerLinks.qtip({
            content: $contentTooltip,
            events: {
                show: function(event, api) {
                    MySpace.$elements.headerTooltip.find('.close-gray').bind('click', function(e) {
                        api.hide();
                    });
                    MySpace.datas.headerTooltipOpened = true;

                    // On installe le handler pour le clic à coté du qtip.
                    setTimeout(function() {
                        // Au tick suivant, pour éviter que le handler ne réagisse immédiatement au clic d'ouverture.
                        $('body').on(outOfQtipClickHandler);
                    }, 0);
                },
                hide: function() {
                    MySpace.datas.headerTooltipOpened = false;

                    MySpace.$elements.headerTooltip.find('.close-gray').unbind('click');

                    // On retire le handler pour le clic à coté du qtip.
                    $('body').off(outOfQtipClickHandler);

                    MySpace.$elements.headerTooltip = null;
                }
            },
            show: 'click',
            hide: {
                event: false,
                fixed: true,
                effect: false
            },
            position: {
                my: (isMobileDevice()) ? 'center' : 'top right',
                at: (isMobileDevice()) ? 'center' : 'bottom right',
                target: (isMobileDevice()) ? $(window) : $('#header-content .myspace-btn')
            },
            style: {
                classes: 'myspace-header-tooltip',
                height: "auto",
                width: "auto"
            }
        });

        MySpace.$elements.headerLinks.qtip("show");
    };

    /**
     * Methode d'ouverture de la tooltip du conteneur anonyme.
     *
     * @return {void}
     */
    MySpace.mediator.headerTooltip.openAnonymousTooltip = function() {
        // On definit que le formulaire de login.
        MySpace.datas.currentSigninSignupForm = 'header-tooltip';

        var signinSignupForm = MySpace.gui.getSigninSignupForms(
                MySpace.i18n.headerAnonymousSubTitle.value,
                MySpace.i18n.formAccountChoice.value,
                MySpace.i18n.formNoAccountChoice.value,
                MySpace.i18n.emailLabel.value,
                MySpace.i18n.emailPlaceholder.value,
                MySpace.i18n.confirmEmailLabel.value,
                MySpace.i18n.confirmEmailPlaceholder.value,
                MySpace.i18n.passwordLabel.value,
                MySpace.i18n.forgotPasswordLabel.value,
                MySpace.i18n.signinLabel.value,
                MySpace.i18n.socialConnectLabel.value
                );

        var $contentTooltip = MySpace.gui.getHeaderTooltipAnonymousHtml(
                MySpace.i18n.siteLabel.value,
                MySpace.i18n.headerAnonymousTitle.value,
                signinSignupForm
                );

        var $signinSignupForm = $contentTooltip.find('.myspace-form');

        // Initialisation du plugin "placeholder" pour IE.
        $signinSignupForm.find('.type-text-signin').placeholder();

        // On pose les evenements e la sousmission des 2 formulaires de signin/signup.
        $signinSignupForm.bind('submit', MySpace.callback.headerTooltip.signinOnSubmit);

        // On pose l'ecouteur sur le clic du lien "mot de passe oublié".
        $signinSignupForm.find('.forgotten-password a').bind('click', MySpace.callback.headerTooltip.resetPasswordOnClick);

        // On pose les évènements sur les boutons radio.
        MySpace.api.bindAccountChoiceRadioButton($signinSignupForm);

        MySpace.$elements.headerTooltip = $contentTooltip;

        // On prépare un handler pour le clic à coté de la qtip, qu'on pourra facilement
        // unbinder en conservant la référence.
        var outOfQtipClickHandler = {
            click: function(event) {
                if (false === event.isImmediatePropagationStopped()
                        && $(event.target).closest(MySpace.$elements.headerTooltip).length === 0) {
                    // La tooltip n'a pas été trouvée dans les ancêtres de l'élément cliqué.
                    // Ca signifie que qu'on a cliqué en dehors de la tooltip.
                    // On ferme le qtip.
                    MySpace.mediator.headerTooltip.closeTooltip();
                }
            }
        };

        MySpace.$elements.headerLinks.qtip({
            content: $contentTooltip,
            events: {
                show: function(event, api) {
                    MySpace.$elements.headerTooltip.find('.close-gray').bind('click', function(e) {
                        api.hide();
                    });

                    MySpace.datas.headerTooltipOpened = true;

                    // On installe le handler pour le clic à coté du qtip.
                    setTimeout(function() {
                        // Au tick suivant, pour éviter que le handler ne réagisse immédiatement au clic d'ouverture.
                        $('body').on(outOfQtipClickHandler);
                    }, 0);
                },
                hide: function() {
                    MySpace.datas.headerTooltipOpened = false;

                    MySpace.$elements.headerTooltip.find('.close-gray').unbind('click');

                    // On retire le handler pour le clic à coté du qtip.
                    $('body').off(outOfQtipClickHandler);

                    MySpace.$elements.headerTooltip = null;
                }
            },
            show: 'click',
            hide: {
                event: false,
                fixed: true,
                effect: false
            },
            position: {
                my: (isMobileDevice()) ? 'top center' : 'top right',
                at: (isMobileDevice()) ? 'top center' : 'top right',
                target: (isMobileDevice()) ? $(window) : $('#header-content .myspace-btn')
            },
            style: {
                classes: 'myspace-header-tooltip',
                height: (isMobileDevice()) ? "45%" : "auto",
                width: (isMobileDevice()) ? "90%" : 850
            }
        });

        MySpace.$elements.headerLinks.qtip("show");
    };

    /**
     * Ferme la tooltip du header.
     *
     * @return {void}
     */
    MySpace.mediator.headerTooltip.closeTooltip = function() {
        MySpace.$elements.headerTooltip.find('.close-gray').click();
    };

    /**
     * @namespace Collection des fonctions associes e la popin d'ajout de bookmark.
     */
    MySpace.mediator.bookmarkPopin = {};

    /**
     * Ouvre la popin de l'ajout d'un bookmark.
     *
     * @param {object}   $container   Conteneur de la popin.
     * @param {function} hideCallback Fonction de callback e appeler e la fermeture de la popin si necessaire.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.openPopin = function($container, hideCallback) {
        // On remplace la reference du conteneur de la popin.
        MySpace.$elements.addBookmarkPopinContainer = $container;

        // Ouverture de la tooltip avec le contenu.
        $('#qtip-container').remove();
        MySpace.$elements.addBookmarkButton.prepend('<div id="qtip-container"></div>');
        $('#qtip-container').qtip({
            content: MySpace.$elements.addBookmarkPopinContainer,
            events: {
                show: function(event, api) {
                    MySpace.$elements.addBookmarkPopinContainer.find('.myspace-popup-close').bind('click', function() {
                        api.hide();
                    });

                    $('#qtip-overlay').on('click', function() {
                        api.hide();
                    });
                },
                hide: function() {
                    MySpace.$elements.addBookmarkPopinContainer.find('.myspace-popup-close').unbind('click');
                    MySpace.$elements.addBookmarkPopinContainer = null;

                    $('#qtip-overlay').off('click');

                    if ('function' === typeof (hideCallback)) {
                        hideCallback.apply();
                    }

                    MySpace.api.clearBookmarkPopinTimeout();
                    MySpace.api.addBookmarkListener();
                }
            },
            show: {
                solo: true,
                ready: true,
                when: false,
                modal: {
                    effect: function(state) {
                        $(this).fadeTo(90, state ? 1 : 0, function() {
                            if (!state) {
                                $(this).hide();
                            }
                        });
                    },
                    on: true,
                    blur: false
                }
            },
            hide: {
                // La tooltip se cache si on commence à interagir avec le reste de la page ('unfocus' ci-dessous)
                // et si la souris reste trop longtemps en dehors de la tooltip (voir les fonctions events.visible et events.hide).
                event: false,
                fixed: true,
                effect: false
            },
            position: {
                my: 'center',
                at: 'center',
                target: $(window),
                viewport: false,
                adjust: {
                    x: 0,
                    y: 0,
                    method: 'none'
                }
            },
            style: {
                classes: 'ui-tooltip-light myspace-add-bookmark-popin',
                def: false
            }
        });

        MySpace.$elements.addBookmarkButton.qtip("show");
    };

    /**
     * Fonction qui contruit le formulaire d'ajout des favoris.
     *
     * @param {string} firstMessage  Premier message de la popin.
     * @param {string} secondMessage Second message de la popin.
     * @param {number} entityId      Id de l'element a partager.
     * @param {string} entityType    Type de l'element a partager.
     * @param {object} folderIdList  Liste des repertoires creer par l'utilisateur.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.openAccessibleFoldersAuthenticatedPopin = function(firstMessage, secondMessage, entityId, entityType, folderIdList) {
        // Construction de chaque ligne de repertoire.
        var folderIdListElements = '';
        $.each(folderIdList, function(index, folderDatas) {
            if (false === folderDatas.defaultFolder) {
                folderIdListElements += MySpace.gui.getAccessibleFolderLineAuthenticatedHtml(folderDatas.id, folderDatas.label, folderDatas.active, folderDatas.active);
            }
        });

        // Construction du template de la liste des repertoire.
        var accessibleFoldersAuthenticatedHtml = MySpace.gui.getAccessibleFoldersAuthenticatedHtml(
                MySpace.i18n.siteLabel.value,
                firstMessage,
                secondMessage,
                MySpace.i18n.classifyBookmarkButton.value,
                entityId,
                entityType,
                MySpace.i18n.bookmarkAddNewFolderPlaceholderLabel.value,
                folderIdListElements
                );

        var $addBookmarkPopinContainer = MySpace.gui.getAddBookmarkPopinContainer(
                accessibleFoldersAuthenticatedHtml,
                'bookmark-authenticated'
                );

        // Initialisation du plugin "placeholder" pour IE.
        $addBookmarkPopinContainer.find('.myspace-form .type-text-menu').placeholder();

        // Ajout des evenements e ecouter (ajouter un repertoire, sousmission du formulaire).
        $addBookmarkPopinContainer.find('form').bind('submit', MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnSubmit);

        // Ouverture de la popin.
        MySpace.mediator.bookmarkPopin.openPopin($addBookmarkPopinContainer);
    };

    /**
     * Fonction qui change le contenu de la popin d'ajout de bookmark (authentifie ou anonyme) apres le retour du webservice.
     *
     * @param {string}  message     Message e afficher apres le retour du WS.
     * @param {string}  cssClass    Classe Css personalisee (bookmark anonyme/authentifie).
     * @param {boolean} closePopin  Definit si la popin doit etre fermer au bout de XX secondes.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.changeContent = function(message, cssClass, closePopin) {
        // On recupere le nouveau contenu de la popin.
        var popinMessageHtml = MySpace.gui.getPopinMessageHtml(
                MySpace.i18n.siteLabel.value,
                message
                );

        // Si le conteneur de la popin 'ajouter un favori' n'est encore definit.
        // Il y a eu un probleme lors de premier appel au WS (getAccessibleFolders).
        // On creer alors le conteneur complet.
        if (null === MySpace.$elements.addBookmarkPopinContainer) {
            var $addBookmarkPopinContainer = MySpace.gui.getAddBookmarkPopinContainer(
                    popinMessageHtml,
                    cssClass
                    );

            MySpace.mediator.bookmarkPopin.openPopin($addBookmarkPopinContainer);
        } else {
            // Si la popin a ete deje initialisee.
            // On ne change que le contenu de la qtip.
            var $addBookmarkPopin = MySpace.$elements.addBookmarkPopinContainer.find('#myspace-popup-content');

            // On remplace le contenu de la popin.
            $addBookmarkPopin.html(popinMessageHtml);

            // Repositionnement de la qtip.
            $('#qtip-container').qtip('reposition');
        }

        MySpace.api.closeBookmarkPopinAuto(closePopin);
    };

    /**
     * Ajout un message utilisateur.
     *
     * @param {string} level   Niveau du message (error, info, notice).
     * @param {string} message Message a afficher.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage = function(level, message) {
        var $userMessageContainer = MySpace.$elements.addBookmarkPopinContainer.find('.add-bookmark-form .user-message');
        var userMessageHtml = MySpace.gui.getUserMessageLineHtml(level, message);
        $userMessageContainer.append(userMessageHtml);

        // On supprime le loader d'attente de fin de process.
        MySpace.$elements.addBookmarkPopinContainer.find('#myspace-loader').remove();
    };

    /**
     * Nettoie tous les messages d'erreurs.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.cleanBookmarkFormUserMessage = function() {
        var $userMessageContainer = MySpace.$elements.addBookmarkPopinContainer.find('.add-bookmark-form .user-message');
        $userMessageContainer.children().remove();
    };

    /**
     * Methode appele apres le retour du WS d'ajout d'un bookmark.
     *
     * @param {string}  success          Liste des repertoire ajoutes.
     * @param {string}  functionalErrors Liste des repertoire en erreurs.
     * @param {boolean} closePopin       Force la popin a se fermer au bout de XX secondes.
     * @param {object}  newFolder        Objet JSon du nouveau repertoire ajoute (ex. {id: 45, label: 'Folder 45'}).
     *
     * @returns {void}
     */
    MySpace.mediator.bookmarkPopin.addFolderListAuthenticatedMessage = function(success, functionalErrors, closePopin, newFolder) {
        if (success.length > 0) {
            var successFoldersName = [];
            var successFoldersId = [];

            $.each(success, function(index, successFolder) {
                successFoldersName.push(successFolder.label);
                successFoldersId.push(successFolder.id);
            });

            // On formatte le message de reussite.
            var successMessage = MySpace.i18n.createBookmarkAuthenticatedSuccessMessage.value.replace('@folderList@', successFoldersName.join(', '));

            // On affiche le message.
            MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('notice', successMessage);

            // On desactive les repertoires dans lequels le favori a ete ajoute.
            MySpace.$elements.addBookmarkPopinContainer.find('input[name="folder"]:checked').each(function(index, element) {
                var $currentElement = $(element);
                var folderId = parseInt($currentElement.val());

                if (-1 !== jQuery.inArray(folderId, successFoldersId)) {
                    $currentElement.attr('disabled', true);
                }
            });
        }

        // Si des erreurs sont survenues, on les parse.
        if (functionalErrors.length > 0) {
            // On force.
            closePopin = false;

            var failedFolders = [];
            var duplicateFolders = [];

            $.each(functionalErrors, function(index, functionalErrorsFolder) {
                if (1 === functionalErrorsFolder.code) {
                    duplicateFolders.push(functionalErrorsFolder.label);
                } else {
                    failedFolders.push(functionalErrorsFolder.label);
                }
            });

            // S'il y a des repertoires en erreurs, on affiche le message d'erreur.
            if (failedFolders.length > 0) {
                var failedMessage = MySpace.i18n.createBookmarkAuthenticatedFailedMessage.value.replace('@folderList@', failedFolders.join(', '));
                MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('error', failedMessage);
            }

            // S'il y a des repertoires en doublon, on affiche le message d'erreur.
            if (duplicateFolders.length > 0) {
                var duplicateMessage = MySpace.i18n.duplicateBookmarkErrorMessage.value.replace('@folderList@', duplicateFolders.join(', '));
                MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('error', duplicateMessage);
            }
        }

        // Si un nouveau repertoire a ete cree, on l'insere avec le champ du nouveau repertoire.
        if ('object' === typeof (newFolder)) {
            // On cree la ligne du nouveau repertoire fraichement ajoute.
            var newFolderListeElement = MySpace.gui.getAccessibleFolderLineAuthenticatedHtml(newFolder.id, newFolder.label, true, true);

            // On l'insere en derniere position dans la liste.
            var $folderList = MySpace.$elements.addBookmarkPopinContainer.find('.add-bookmark-form ul');
            $folderList.append(newFolderListeElement);

            // Recuperation de l'element pour ajouter un repertoire.
            var $newFolderElement = MySpace.$elements.addBookmarkPopinContainer.find('#new-folder');

            // On vide le champ du nouveau repertoire.
            $newFolderElement.find('input[type="text"]').val('');
        }

        // On supprime le loader d'attente de fin de process.
        MySpace.$elements.addBookmarkPopinContainer.find('#myspace-loader').remove();

        // On lance la fermeture automatique de la popin si definit.
        MySpace.api.closeBookmarkPopinAuto(closePopin);
    };

    /**
     * Fonction pour afficher la popin de premier avertissement.
     *
     * @param {Number} functionnalError Erreur fonctionnelle.
     *
     * @return {void}
     */
    MySpace.mediator.bookmarkPopin.openAnonymousPopin = function(functionnalError) {
        var signinSignupForm = MySpace.gui.getSigninSignupForms(
                MySpace.i18n.bookmarkAnonymousSubTitle.value,
                MySpace.i18n.formAccountChoice.value,
                MySpace.i18n.formNoAccountChoice.value,
                MySpace.i18n.emailLabel.value,
                MySpace.i18n.emailPlaceholder.value,
                MySpace.i18n.confirmEmailLabel.value,
                MySpace.i18n.confirmEmailPlaceholder.value,
                MySpace.i18n.passwordLabel.value,
                MySpace.i18n.forgotPasswordLabel.value,
                MySpace.i18n.signinLabel.value,
                MySpace.i18n.socialConnectLabel.value
                );

        var content = MySpace.gui.getSigninSignupFormPopinHtml(
                MySpace.i18n.siteLabel.value,
                MySpace.i18n.bookmarkAnonymousTitle.value,
                signinSignupForm
                );

        var $addBookmarkPopinContainer = MySpace.gui.getAddBookmarkPopinContainer(
                content,
                'bookmark-anonymous'
                );

        if (null !== functionnalError) {
            var message = MySpace.i18n.limitBookmarkAnonymous.value;
            MySpace.api.addUserMessagesOnSigninForm($addBookmarkPopinContainer, [message], 'error');
        }

        // Initialisation du plugin "placeholder" pour IE.
        var $signinSignupForm = $addBookmarkPopinContainer.find('.myspace-form');

        $signinSignupForm.find('.type-text-signin').placeholder();

        // On pose les events sur la sousmission des forms.
        $signinSignupForm.bind('submit', MySpace.callback.bookmarkPopin.signinOnSubmit);

        // On pose l'ecouteur sur le clic du lien "mot de passe oublié".
        $signinSignupForm.find('.forgotten-password a').bind('click', MySpace.callback.bookmarkPopin.resetPasswordOnClick);

        // On pose les évènements sur les boutons radio.
        MySpace.api.bindAccountChoiceRadioButton($signinSignupForm);

        // On ouvre la popin.
        MySpace.mediator.bookmarkPopin.openPopin($addBookmarkPopinContainer);
    };

    /**
     * Ferme la popin d'ajout de bookmark.
     *
     * @returns {void}
     */
    MySpace.mediator.bookmarkPopin.closePopin = function() {
        MySpace.$elements.addBookmarkPopinContainer.find('.myspace-popup-close').click();
    };

    /**
     * @namespace Collection des fonctions de la popin "signin/signup".
     */
    MySpace.mediator.signinPopin = {};

    /**
     * Fonction pour afficher la popin de login.
     *
     * @param {boolean} displayError Définit si on affiche une erreur technique ou le formulaire de signin.
     *
     * @returns {void}
     */
    MySpace.mediator.signinPopin.openPopin = function(displayError) {
        var content;

        if (true === displayError) {
            content = MySpace.gui.getPopinMessageHtml(
                    MySpace.i18n.siteLabel.value,
                    MySpace.i18n.technicalErrorMessage.value
                    );
        } else {
            var signinSignupForm = MySpace.gui.getSigninSignupForms(
                    MySpace.i18n.headerAnonymousSubTitle.value,
                    MySpace.i18n.formAccountChoice.value,
                    MySpace.i18n.formNoAccountChoice.value,
                    MySpace.i18n.emailLabel.value,
                    MySpace.i18n.emailPlaceholder.value,
                    MySpace.i18n.confirmEmailLabel.value,
                    MySpace.i18n.confirmEmailPlaceholder.value,
                    MySpace.i18n.passwordLabel.value,
                    MySpace.i18n.forgotPasswordLabel.value,
                    MySpace.i18n.signinLabel.value,
                    MySpace.i18n.socialConnectLabel.value
                    );

            content = MySpace.gui.getSigninSignupFormPopinHtml(
                    MySpace.i18n.siteLabel.value,
                    MySpace.i18n.headerAnonymousTitle.value,
                    signinSignupForm
                    );
        }

        var $signinPopinContainer = MySpace.gui.getAddBookmarkPopinContainer(
                content,
                'signin-popin'
                );

        if (false === displayError) {
            var $signinSignupForm = $signinPopinContainer.find('.myspace-form');

            // Initialisation du plugin "placeholder" pour IE.
            $signinSignupForm.find('.type-text-signin').placeholder();

            // On pose les events sur la sousmission des forms.
            $signinSignupForm.bind('submit', MySpace.callback.signinPopin.signinOnSubmit);

            // On pose l'ecouteur sur le clic du lien "mot de passe oublié".
            $signinSignupForm.find('.forgotten-password a').bind('click', MySpace.callback.signinPopin.resetPasswordOnClick);

            // On pose les évènements sur les boutons radio.
            MySpace.api.bindAccountChoiceRadioButton($signinSignupForm);
        }

        // On remplace la reference du conteneur de la popin.
        MySpace.$elements.signinPopinContainer = $signinPopinContainer;

        // Ouverture de la tooltip avec le contenu.
        $('#qtip-container').remove();
        $("body").prepend('<div id="qtip-container"></div>');
        $('#qtip-container').qtip({
            content: MySpace.$elements.signinPopinContainer,
            events: {
                show: function(event, api) {
                    MySpace.$elements.signinPopinContainer.find('.myspace-popup-close').bind('click', function() {
                        api.hide();
                    });

                    $('#qtip-overlay').on('click', function() {
                        api.hide();
                    });
                },
                hide: function() {
                    MySpace.$elements.signinPopinContainer.find('.myspace-popup-close').unbind('click');
                    MySpace.$elements.signinPopinContainer = null;

                    $('#qtip-overlay').off('click');
                }
            },
            show: {
                solo: true,
                ready: true,
                when: false,
                modal: {
                    effect: function(state) {
                        $(this).fadeTo(90, state ? 1 : 0, function() {
                            if (!state) {
                                $(this).hide();
                            }
                        });
                    },
                    on: true,
                    blur: false
                }
            },
            hide: {
                // La tooltip se cache si on commence e interagir avec le reste de la page ('unfocus' ci-dessous)
                // et si la souris reste trop longtemps en dehors de la tooltip (voir les fonctions events.visible et events.hide).
                event: false,
                fixed: true,
                effect: false
            },
            position: {
                my: (window.screen.width <= 1024) ? 'top center' : 'center',
                at: (window.screen.width <= 1024) ? 'top center' : 'center',
                target: $(window),
                viewport: false,
                adjust: {
                    x: 0,
                    y: 0,
                    method: 'none'
                }
            },
            style: {
                classes: 'ui-tooltip-light myspace-signin-popin',
                def: false
            }
        });

        MySpace.$elements.signinPopinContainer.qtip("show");
    };

    /**
     * Ferme la popin d'ajout de bookmark.
     *
     * @returns {void}
     */
    MySpace.mediator.signinPopin.closePopin = function() {
        MySpace.$elements.signinPopinContainer.find('.myspace-popup-close').click();
    };

    /**
     * Vérifie si l'ancre de redirection est présent dans l'url.
     *
     * @return {void}
     */
    MySpace.mediator.signinPopin.checkRedirectAnchor = function() {
        // Si l'ancre de redirection MySpace est présent dans l'url.
        var redirectAnchor = MySpace.api.getRedirectAnchor();
        if (null !== redirectAnchor) {
            if ('error' === redirectAnchor) {
                MySpace.mediator.signinPopin.openPopin(true);
            } else if (false === MySpace.datas.userInfo.isAuthenticated) {
                MySpace.mediator.signinPopin.openPopin(false);
            } else {
                window.location.href = MySpace.api.getRedirectUrlFromAnchor();
            }
        }
    };

    /**
     * @namespace Collection des callback de l'application.
     */
    MySpace.callback = {};

    /**
     * @namespace Collection de callback associe au lien "MySpace" du header.
     */
    MySpace.callback.headerLink = {};

    /**
     * Callback lance lors du click sur le lien anomyme du header.
     *
     * @param {object} e Evenement courant.
     *
     * @return {void}
     */
    MySpace.callback.headerLink.openAnonymousTooltipOnClick = function(e) {
        if (false === MySpace.datas.headerTooltipOpened) {
            // On ouvre la toolip anonyme.
            MySpace.mediator.headerTooltip.openAnonymousTooltip();
        }
    };

    /**
     * Callback appelee lors du click sur le lien authentifie du header.
     *
     * @param {object} e Evenement courant.
     *
     * @return {void}
     */
    MySpace.callback.headerLink.openAutenticatedTooltipOnClick = function(e) {
        if (false === MySpace.datas.headerTooltipOpened) {
            // Ouverture de la tooltip authentifié.
            MySpace.mediator.headerTooltip.openAuthenticatedTooltip();
        }
    };

    /**
     * @namespace Collection des callbacks associes e la tooltip du header.
     */
    MySpace.callback.headerTooltip = {};

    /**
     * Methode callback appelle apres le click sur le bouton 'Acceder' du formulaire.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.headerTooltip.signinOnSubmit = function(e) {
        e.preventDefault();

        // On recupere le formulaire courant.
        var $signinForm = $(e.currentTarget);

        // On supprime les messages d'erreur.
        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        // On valide les champs du formulaire.
        var formParameters = MySpace.api.manageSigninFormParams($signinForm);

        if (0 === formParameters.errors.length) {
            var successCallback = function() {
                // Authentification du client.
                var isAuthenticated = MySpace.api.authenticate();
                if (true === isAuthenticated) {
                    window.location.href = MySpace.datas.uri.myProfileUrl;
                }
            };

            if (null === MySpace.datas.userInfo.idv) {
                MySpace.datas.userInfo.idv = parseInt(getCookie('visitor'));
            }

            if (false === formParameters.account) {
                MySpace.ws.signin(
                        successCallback,
                        MySpace.callback.headerTooltip.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            } else {
                MySpace.ws.login(
                        successCallback,
                        MySpace.callback.headerTooltip.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            }
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }
    };

    /**
     * Methode callback appelee en cas d'echec lors de l'authentification/inscription.
     *
     * @param {object} datas Donnees de la reponse du WS.
     *
     * @return {void}
     */
    MySpace.callback.headerTooltip.signinOnResulWsError = function(datas) {
        var message = MySpace.api.getSigninFormErrorMessage(datas);

        // On ajoute le message d'erreur en cas d'echec d'authentification.
        MySpace.api.addUserMessagesOnSigninForm(MySpace.$elements.headerTooltip, [message], 'error');
    };

    /**
     * Callback appele lors du clic sur le bouton 'logout'.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.headerTooltip.logoutOnClick = function(e) {
        e.preventDefault();

        // On récupère le token du cookie.
        var veTokenSso = getCookie('ve-token-sso');

        MySpace.ws.logout(
                function() {
                    // On vide les cookies et on met a jour le header.
                    MySpace.api.logout();

                    // Récuparation de l'url courante.
                    var currentLocation = document.location.href;

                    // Si on est sur une page MySpace.
                    if (currentLocation.lastIndexOf("/myspace/secure/") > -1) {
                        // On redirige vers la home.
                        document.location.href = "@urlProtocol@@defaultSubDomain@.@domainName@.@currentTld@@localeUrl@/";
                    } else {
                        // Sinon on rafraichi la page.
                        window.location.reload();
                    }
                }
        );
    };

    /**
     * Callback appeler au clic sur le lien "oubli de mot passe".
     *
     * @param {object} e Evenement courant.
     *
     * @return {Boolean}
     */
    MySpace.callback.headerTooltip.resetPasswordOnClick = function(e) {
        var $signinForm = MySpace.$elements.headerTooltip.find('form');
        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm, true);

        if (0 === formParameters.errors.length) {
            MySpace.ws.resetPassword(
                    MySpace.callback.headerTooltip.resetPasswordOnWs,
                    formParameters.email
                    );
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }

        return false;
    };

    /**
     * Callback appele en retour du WS.
     *
     * @param {object} datas Données de retour du WS.
     *
     * @return {void}
     */
    MySpace.callback.headerTooltip.resetPasswordOnWs = function(datas) {
        MySpace.api.manageResetPasswordWsResult(MySpace.$elements.headerTooltip, datas);
    };

    /**
     * @namespace Collection de callback associes e la popin d'ajout de bookmark.
     */
    MySpace.callback.bookmarkPopin = {};

    /**
     * Fonction callback lancee e chaque clic sur un bouton "ajouter aux favori".
     *
     * @param {object} e Evenement courant.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.addBookmarkOnClick = function(e) {
        var doProcess = function() {
            // On recupere l'element html courant.
            var $currentElement = $(e.currentTarget);

            // Recuperation des donnees de l'element.
            var entityId = parseInt($currentElement.attr('data-entity-id'));
            var entityType = $currentElement.attr('data-entity-type');

            MySpace.$elements.addBookmarkButton = $currentElement;

            // Lancement de l'ajout du bookmark.
            MySpace.api.openAddBookmarkPopin(entityId, entityType);
        };

        if (true === MySpace.datas.eventIsAuthenticatedDone) {
            doProcess();
        } else {
            MySpace.$elements.headerLinks.on(MySpace.events.authentication, doProcess);
        }
    };

    /**
     * Callback en cas de reussite lors de la recuperation des repertoires.
     *
     * @param {number}  entityId   Id du favori.
     * @param {string}  entityType Type de favori.
     * @param {object}  content    Contenu de la réponse.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.getAccessibleFoldersOnResultWsSucess = function(entityId, entityType, content) {
        // Si le favori est déjà ajouté à un répertoire, on ouvre la popin.
        if (true === content.alreadyAdded) {
            MySpace.mediator.bookmarkPopin.openAccessibleFoldersAuthenticatedPopin(
                    MySpace.i18n.bookmarkAdded.value,
                    MySpace.i18n.classifyBookmarkQuestion.value,
                    entityId,
                    entityType,
                    content.folders
                    );
        } else {
            // Sinon on détermine s'il faut ajouter dans un nouveau répertoire par défaut,
            // ou l'ajouter dedans ou ne rien faire.
            var defaultFolder = null;

            $.each(content.folders, function(index, folder) {
                if (true === folder.defaultFolder) {
                    defaultFolder = folder;
                    return false;
                }
            });

            // Si un repertoire par defaut existe et qu'il n'est pas associe e ce favori, on l'ajoute.
            if (null !== defaultFolder && false === defaultFolder.active) {
                MySpace.ws.addBookmarkAuthenticatedInDefaultFolder(
                        MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedInDefaultFolderOnResultWs,
                        MySpace.datas.userInfo.idv,
                        entityId,
                        entityType,
                        content.folders,
                        defaultFolder.id
                        );
            } else if (null !== defaultFolder && true === defaultFolder.active) {
                // Si un repertoire par defaut existe et qu'il est pas associe e ce favori, on ouvre la popin avec un message d'info.
                MySpace.mediator.bookmarkPopin.openAccessibleFoldersAuthenticatedPopin(
                        MySpace.i18n.duplicateBookmarkDefaultFolderAuthenticatedError.value,
                        MySpace.i18n.classifyBookmarkQuestion.value,
                        entityId,
                        entityType,
                        content.folders
                        );
            } else {
                MySpace.ws.addBookmarkAuthenticatedInDefaultFolder(
                        MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedInDefaultFolderOnResultWs,
                        MySpace.datas.userInfo.idv,
                        entityId,
                        entityType,
                        content.folders,
                        null
                        );
            }
        }
    };

    /**
     * Callback de retour du WS de recuperation des repertoires.
     *
     * @param {object} datas Object de reponse.
     *
     * @returns {void}
     */
    MySpace.callback.bookmarkPopin.getAccessibleFoldersOnResultWsError = function(datas) {
        if (null === datas) {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(null);
        } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
            var functionalError = datas.functionalErrors[0];
            MySpace.api.manageAddBookmarkAuthenticatedFunctionnalError(functionalError);
        } else {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
        }
    };

    /**
     * Callback de retour du WS d'ajout du favori dans le repertoire par defaut.
     *
     * @param {object} datas      Donnees de retour du WS.
     * @param {number} entityId   Id de l'element e ajouter aux favoris.
     * @param {number} entityType Type de l'element.
     * @param {Array}  folderList Liste des repertoires de l'utilisateur.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedInDefaultFolderOnResultWs = function(datas, entityId, entityType, folderList) {
        if (null === datas) {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
        } else {
            if (200 === datas.responseStatus) {
                var firstMessage = MySpace.i18n.createBookmarkDefaultFolderAuthenticatedSuccess.value;

                // Si il y a eu des erreurs lors de l'ajout.
                if (datas.content.functionalErrors.length > 0) {
                    var functionalErrors = datas.content.functionalErrors[0];
                    if (1 === functionalErrors.code) {
                        firstMessage = MySpace.i18n.duplicateBookmarkDefaultFolderAuthenticatedError.value;
                    } else {
                        firstMessage = MySpace.i18n.createBookmarkDefaultFolderAuthenticatedFailed.value;
                    }
                }

                // On ouvre la popin.
                MySpace.mediator.bookmarkPopin.openAccessibleFoldersAuthenticatedPopin(
                        firstMessage,
                        MySpace.i18n.classifyBookmarkQuestion.value,
                        entityId,
                        entityType,
                        folderList
                        );
            } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
                var functionalError = datas.functionalErrors[0];
                MySpace.api.manageAddBookmarkAuthenticatedFunctionnalError(functionalError);
            } else {
                MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
            }
        }
    };

    /**
     * Callback appele lors de la sousmission du formulaire d'ajout de favori.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnSubmit = function(e) {
        MySpace.api.clearBookmarkPopinTimeout();

        e.preventDefault();

        // Nettoyage des messages.
        MySpace.mediator.bookmarkPopin.cleanBookmarkFormUserMessage();

        // On recupere le template html du loader.
        var $loader = MySpace.gui.getLoaderWithOverlayHtml();

        // On affiche le loader devant le formulaire.
        var $addBookmarkPopin = MySpace.$elements.addBookmarkPopinContainer.find('#myspace-popup-content');
        $addBookmarkPopin.append($loader);

        // Recuperation des parametres du formulaires.
        var $addBookmarkForm = $(e.currentTarget);
        var formParameters = $addBookmarkForm.serializeArray();

        // Initialisation des variables.
        var entityId = null;
        var entityType = null;
        var folderIdList = [];
        var newFolderName = null;

        $.each(formParameters, function(index, object) {
            if ('entity-id' === object.name) {
                entityId = parseInt(object.value);
            }

            if ('entity-type' === object.name) {
                entityType = object.value;
            }

            if ('folder' === object.name) {
                folderIdList.push(parseInt(object.value));
            }

            if ('new-folder-name' === object.name) {
                newFolderName = jQuery.trim(object.value);
            }
        });

        // Si un nouveau repertoire doit etre ajouter.
        if (newFolderName.length > 0) {
            // On l'ajoute d'abord puis on appele le ws d'ajout des bookmark.
            MySpace.ws.addFolderAuthenticated(
                    MySpace.callback.bookmarkPopin.addFolderAuthenticatedOnResultWs,
                    MySpace.datas.userInfo.idv,
                    entityId,
                    entityType,
                    folderIdList,
                    newFolderName
                    );
        } else {
            // Si aucun nouveau repertoire ne doit etre ajouter en favori.
            // On appelle directement le ws d'ajout.
            MySpace.ws.addBookmarkAuthenticated(
                    MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnResultWs,
                    MySpace.datas.userInfo.idv,
                    entityId,
                    entityType,
                    folderIdList,
                    true
                    );
        }
    };

    /**
     * Callback de retour d'ajout d'un repertoire.
     *
     * @param {object} datas        Object de reponse.
     * @param {number} entityId     Id de l'element a ajouter aux favoris.
     * @param {string} entityType   Type de l'element.
     * @param {Array}  folderIdList Liste des repertoires a ajouter.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.addFolderAuthenticatedOnResultWs = function(datas, entityId, entityType, folderIdList) {
        if (null === datas) {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
        } else if (200 === datas.responseStatus) {
            // Si l''ajout du repertoire a fonctionne.
            // On ajoute le nouveau repertoire a la liste des repertoires a ajouter.
            var newFolder = datas.content;
            folderIdList.push(newFolder.id);

            // On affiche le message de reussite.
            var successMessage = MySpace.i18n.createFolderSuccesMessage.value.replace('@folderName@', newFolder.label);
            MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('notice', successMessage);

            // On appelle le WS d'ajout du bookmark authentifie.
            MySpace.ws.addBookmarkAuthenticated(
                    MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnResultWs,
                    MySpace.datas.userInfo.idv,
                    entityId,
                    entityType,
                    folderIdList,
                    true,
                    newFolder
                    );
        } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
            var functionalError = datas.functionalErrors[0];

            // Si le nouveau repertoire en doublon (Bad Request).
            if (1 === functionalError) {
                // On affiche le message d'erreur.
                MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('error', MySpace.i18n.duplicateFolderErrorMessage.value);

                // Si d'autre repertoire ont ete envoyes, on appele le WS d'ajout de bookmark.
                if (folderIdList.length > 0) {
                    MySpace.ws.addBookmarkAuthenticated(
                            MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnResultWs,
                            MySpace.datas.userInfo.idv,
                            entityId,
                            entityType,
                            folderIdList,
                            false
                            );
                } else {
                    // On supprime le loader d'attente de fin de process.
                    MySpace.$elements.addBookmarkPopinContainer.find('#myspace-loader').remove();
                }
            } else {
                MySpace.api.manageAddBookmarkAuthenticatedFunctionnalError(functionalError);
            }
        } else {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
        }
    };

    /**
     * Callback appele en retour du webservice.
     *
     * @param {object}  datas      Retour du WebService.
     * @param {boolean} closePopin Force la popin e se fermer au bout de XX secondes.
     * @param {Object}  newFolder  Objet JSon du nouveau repertoire ajoute (null si aucun).
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.addBookmarkAuthenticatedOnResultWs = function(datas, closePopin, newFolder) {
        if (null === datas) {
            MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
        } else {
            if (200 === datas.responseStatus) {
                var functionalErrors = datas.content.functionalErrors;
                var success = datas.content.success;
                MySpace.mediator.bookmarkPopin.addFolderListAuthenticatedMessage(success, functionalErrors, closePopin, newFolder);
            } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
                var functionalError = datas.functionalErrors[0];
                MySpace.api.manageAddBookmarkAuthenticatedFunctionnalError(functionalError);
            } else {
                MySpace.api.manageAddBookmarkAuthenticatedErrors(datas);
            }
        }
    };

    /**
     * Callback de traitement de retour du WS de verification de la date de validite des bookmarks anomynes.
     *
     * @param {object}  datas      Status de la reponse du WS.
     * @param {boolean} closePopin Force la popin e se fermer au bout de XX secondes.
     *
     * @returns {void}
     */
    MySpace.callback.bookmarkPopin.addBookmarkAnonymousOnResultWs = function(datas, closePopin) {
        var cssClass = 'bookmark-anonymous';
        if (null === datas) {
            // Erreur technique.
            MySpace.mediator.bookmarkPopin.changeContent(
                    MySpace.i18n.technicalErrorMessage.value,
                    cssClass,
                    true
                    );
        } else {
            if (200 === datas.responseStatus) {
                // Bookmark anomyme ajoute pour la premiere fois.
                MySpace.mediator.bookmarkPopin.openAnonymousPopin(null);
            } else if (datas.responseStatus >= 400 && datas.responseStatus < 500) {
                var functionalError = datas.functionalErrors[0];

                if (1 === functionalError) {
                    // Echec de l'ajout du bookmark anomyme.
                    MySpace.mediator.bookmarkPopin.changeContent(
                            MySpace.i18n.createBookmarkAnonymousFailedMessage.value,
                            cssClass,
                            true
                            );
                } else if (2 === functionalError) {
                    // Limite d'ajout atteinte des bookmark anonyme.
                    MySpace.mediator.bookmarkPopin.openAnonymousPopin(MySpace.i18n.limitBookmarkAnonymous.value);
                } else if (3 === functionalError) {
                    // Doublon.
                    MySpace.mediator.bookmarkPopin.openAnonymousPopin(null);
                } else {
                    // Autres erreurs non prise en compte.
                    MySpace.mediator.bookmarkPopin.changeContent(
                            MySpace.i18n.technicalErrorMessage.value,
                            cssClass,
                            true
                            );
                }
            } else {
                // Erreur technique.
                MySpace.mediator.bookmarkPopin.changeContent(
                        MySpace.i18n.technicalErrorMessage.value,
                        cssClass,
                        true
                        );
            }
        }
    };

    /**
     * Methode callback appelle apres le click sur le bouton 'signIn' du formulaire.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.signinOnSubmit = function(e) {
        e.preventDefault();

        var $signinForm = $(e.currentTarget);

        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm);

        if (0 === formParameters.errors.length) {
            var successCallback = function() {
                // Authentification du client.
                var isAuth = MySpace.api.authenticate();

                if (true === isAuth) {
                    window.location.href = MySpace.datas.uri.myBookmarksUrl;
                } else {
                    // Fermeture de la popin.
                    MySpace.mediator.bookmarkPopin.closePopin();
                }
            };

            if (null === MySpace.datas.userInfo.idv) {
                MySpace.datas.userInfo.idv = parseInt(getCookie('visitor'));
            }

            if (false === formParameters.account) {
                MySpace.ws.signin(
                        successCallback,
                        MySpace.callback.bookmarkPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            } else {
                MySpace.ws.login(
                        successCallback,
                        MySpace.callback.bookmarkPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            }
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }
    };

    /**
     * Methode callback appelee en cas d'echec lors de l'authentification/inscription.
     *
     * @param {object} datas Donnees de la reponse du WS.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.signinOnResulWsError = function(datas) {
        var message = MySpace.api.getSigninFormErrorMessage(datas);

        // On ajoute le message d'erreur en cas d'echec d'authentification.
        MySpace.api.addUserMessagesOnSigninForm(MySpace.$elements.addBookmarkPopinContainer, [message], 'error');
    };

    /**
     * Callback appeler au clic sur le lien "oubli de mot passe".
     *
     * @param {object} e Evenement courant.
     *
     * @return {Boolean}
     */
    MySpace.callback.bookmarkPopin.resetPasswordOnClick = function(e) {
        var $signinForm = MySpace.$elements.addBookmarkPopinContainer.find('form');
        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm, true);

        if (0 === formParameters.errors.length) {
            MySpace.ws.resetPassword(
                    MySpace.callback.bookmarkPopin.resetPasswordOnWs,
                    formParameters.email
                    );
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }

        return false;
    };

    /**
     * Callback appele en retour du WS.
     *
     * @param {object} datas Données de retour du WS.
     *
     * @return {void}
     */
    MySpace.callback.bookmarkPopin.resetPasswordOnWs = function(datas) {
        MySpace.api.manageResetPasswordWsResult(MySpace.$elements.addBookmarkPopinContainer, datas);
    };

    /**
     * @name Collection de callback pour le formulaire de "sigin" dans la popin des demandes.
     */
    MySpace.callback.requestPopin = {};

    /**
     * Methode callback appelle apres le click sur le bouton 'signIn' du formulaire.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.requestPopin.signinOnSubmit = function(e) {
        e.preventDefault();

        var $signinForm = $(e.currentTarget);

        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm);

        if (0 === formParameters.errors.length) {
            var successCallback = function() {
                // Authentification du client.
                var isAuthenticated = MySpace.api.authenticate();
                if (true === isAuthenticated) {
                    window.location.href = MySpace.datas.uri.myRequestsUrl;
                }
            };

            if (null === MySpace.datas.userInfo.idv) {
                MySpace.datas.userInfo.idv = parseInt(getCookie('visitor'));
            }

            if (false === formParameters.account) {
                MySpace.ws.signin(
                        successCallback,
                        MySpace.callback.requestPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            } else {
                MySpace.ws.login(
                        successCallback,
                        MySpace.callback.requestPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            }
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }
    };

    /**
     * Methode callback appelee en cas d'echec lors de l'authentification/inscription.
     *
     * @param {object} datas Donnees de la reponse du WS.
     *
     * @return {void}
     */
    MySpace.callback.requestPopin.signinOnResulWsError = function(datas) {
        var message = MySpace.api.getSigninFormErrorMessage(datas);

        // On ajoute le message d'erreur en cas d'echec d'authentification.
        MySpace.api.addUserMessagesOnSigninForm(MySpace.$elements.requestSigninForm, [message], 'error');
    };

    /**
     * Callback du clic sur le bouton 'accéder' de la popin des demandes.
     *
     * @param {object} e Objet de l'evenement.
     *
     * @return {Boolean}
     */
    MySpace.callback.requestPopin.redirectOnClick = function(e) {
        window.location.href = MySpace.datas.uri.myRequestsUrl;

        return false;
    };

    /**
     * Callback appeler au clic sur le lien "oubli de mot passe".
     *
     * @param {object} e Evenement courant.
     *
     * @return {Boolean}
     */
    MySpace.callback.requestPopin.resetPasswordOnClick = function(e) {
        MySpace.api.cleanUserMessageOnSigninForm(MySpace.$elements.requestSigninForm);

        var formParameters = MySpace.api.manageSigninFormParams(MySpace.$elements.requestSigninForm, true);

        if (0 === formParameters.errors.length) {
            MySpace.ws.resetPassword(
                    MySpace.callback.requestPopin.resetPasswordOnWs,
                    formParameters.email
                    );
        } else {
            MySpace.api.addUserMessagesOnSigninForm(MySpace.$elements.requestSigninForm, formParameters.errors, 'error');
        }

        return false;
    };

    /**
     * Callback appele en retour du WS.
     *
     * @param {object} datas Données de retour du WS.
     *
     * @return {void}
     */
    MySpace.callback.requestPopin.resetPasswordOnWs = function(datas) {
        MySpace.api.manageResetPasswordWsResult(MySpace.$elements.requestSigninForm, datas);
    };

    /**
     * @namespace Collections de callback pour la popin de "signin/signup".
     */
    MySpace.callback.signinPopin = {};

    /**
     * Methode callback appelle apres le click sur le bouton 'signIn' du formulaire.
     *
     * @param {object} e Evenement en cours.
     *
     * @return {void}
     */
    MySpace.callback.signinPopin.signinOnSubmit = function(e) {
        e.preventDefault();

        var $signinForm = $(e.currentTarget);

        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm);

        if (0 === formParameters.errors.length) {
            var successCallback = function() {
                // Authentification du client.
                var isAuth = MySpace.api.authenticate();

                if (true === isAuth) {
                    window.location.href = MySpace.api.getRedirectUrlFromAnchor();
                } else {
                    // Fermeture de la popin.
                    MySpace.mediator.signinPopin.closePopin();
                }
            };

            if (null === MySpace.datas.userInfo.idv) {
                MySpace.datas.userInfo.idv = parseInt(getCookie('visitor'));
            }

            if (false === formParameters.account) {
                MySpace.ws.signin(
                        successCallback,
                        MySpace.callback.signinPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            } else {
                MySpace.ws.login(
                        successCallback,
                        MySpace.callback.signinPopin.signinOnResulWsError,
                        formParameters.email,
                        formParameters.password,
                        MySpace.datas.userInfo.idv
                        );
            }
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }
    };

    /**
     * Methode callback appelee en cas d'echec lors de l'authentification/inscription.
     *
     * @param {object} datas Donnees de la reponse du WS.
     *
     * @return {void}
     */
    MySpace.callback.signinPopin.signinOnResulWsError = function(datas) {
        var message = MySpace.api.getSigninFormErrorMessage(datas);

        // On ajoute le message d'erreur en cas d'echec d'authentification.
        MySpace.api.addUserMessagesOnSigninForm(MySpace.$elements.signinPopinContainer, [message], 'error');
    };

    /**
     * Callback appeler au clic sur le lien "oubli de mot passe".
     *
     * @param {object} e Evenement courant.
     *
     * @return {Boolean}
     */
    MySpace.callback.signinPopin.resetPasswordOnClick = function(e) {
        var $signinForm = MySpace.$elements.signinPopinContainer.find('form');
        MySpace.api.cleanUserMessageOnSigninForm($signinForm);

        var formParameters = MySpace.api.manageSigninFormParams($signinForm, true);

        if (0 === formParameters.errors.length) {
            MySpace.ws.resetPassword(
                    MySpace.callback.signinPopin.resetPasswordOnWs,
                    formParameters.email
                    );
        } else {
            MySpace.api.addUserMessagesOnSigninForm($signinForm, formParameters.errors, 'error');
        }

        return false;
    };

    /**
     * Callback appele en retour du WS.
     *
     * @param {object} datas Données de retour du WS.
     *
     * @return {void}
     */
    MySpace.callback.signinPopin.resetPasswordOnWs = function(datas) {
        MySpace.api.manageResetPasswordWsResult(MySpace.$elements.signinPopinContainer, datas);
    };

    /**
     *  @namespace Collection des WebService appeles par l'application.
     */
    MySpace.ws = {};

    MySpace.ws.initTranslation = function(callback, i18nObject) {
        jQuery.ajax({
            url: '/ajax/i18n/translate.json',
            success: function(datas) {
                if (200 === datas.responseStatus) {
                    callback.call(MySpace, datas.content);
                }
            },
            data: {
                'i18n': JSON.stringify(i18nObject)
            },
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Verification de la validite de l'authentification.
     *
     * @param {function} callback  Fonction callback e executer en cas de succes.
     * @param {string}   token     Token d'authentification.
     * @param {number}   visitorId ID du visiteur courant.
     * @param {string}   siteName  Nom du site courant (di, ne, ae, me).
     *
     * @return {void}
     */
    MySpace.ws.isAuthenticated = function(callback, token, visitorId, siteName) {
        var url = MySpace.datas.uri.ssoWsExternalBaseUrl + '/checkAuth/' + siteName + '/' + visitorId + '/' + token;
        jQuery.ajax({
            url: url,
            success: function(datas) {
                if (200 !== datas.responseStatus) {
                    // Suppression du cookie d'authentification.
                    MySpace.api.deleteAuthenticationCookie();

                    // Remise a zero des donnees persistantes.
                    MySpace.datas.userInfo.isAuthenticated = false;
                    MySpace.datas.userInfo.token = null;
                    MySpace.datas.userInfo.idv = null;
                    MySpace.datas.userInfo.firstName = null;
                    MySpace.datas.userInfo.lastName = null;
                    MySpace.datas.userInfo.email = null;
                } else {
                    MySpace.datas.userInfo.isAuthenticated = true;
                    MySpace.datas.userInfo.token = token;
                    MySpace.datas.userInfo.idv = visitorId;
                    MySpace.datas.userInfo.firstName = datas.content.firstName;
                    MySpace.datas.userInfo.lastName = datas.content.lastName;
                    MySpace.datas.userInfo.email = datas.content.email;
                }

                callback.apply();
            },
            type: 'get',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Webservice de connexion à MySpace.
     *
     * @param {function} callbackSuccess Callback appele en cas d'authentification e MySpace.
     * @param {function} callbackError   Callbacl appele en cas d'echec d'authentication e MySpace.
     * @param {string}   email           Email de l'utilisateur.
     * @param {string}   password        Mot de passe de l'utilisateur.
     * @param {string}   visitorId       Visiteur courant
     *
     * @return {void}
     */
    MySpace.ws.login = function(callbackSuccess, callbackError, email, password, visitorId) {
        var url = MySpace.datas.uri.mySpaceWsBaseUrl + '/login/' + visitorId;
        var params = {
            email: email,
            password: password
        };
        jQuery.ajax({
            url: url,
            error: function(jqxhr, textStatus, errorThrown) {
                callbackError.call(MySpace, null);
            },
            success: function(datas) {
                if (null === datas) {
                    callbackError.call(MySpace, null);
                } else if (200 !== datas.responseStatus) {
                    MySpace.datas.userInfo.isAuthenticated = false;
                    callbackError.call(MySpace, datas);
                } else {
                    MySpace.datas.userInfo.isAuthenticated = true;
                    MySpace.datas.userInfo.token = datas.content.veTokenSso;
                    MySpace.datas.userInfo.idv = datas.content.idv;
                    MySpace.datas.userInfo.firstName = datas.content.firstName;
                    MySpace.datas.userInfo.lastName = datas.content.lastName;
                    MySpace.datas.userInfo.email = datas.content.email;

                    callbackSuccess.call(MySpace);
                }
            },
            contentType: 'application/json',
            type: 'post',
            dataType: 'json',
            data: JSON.stringify(params),
            async: true
        });
    };

    /**
     * Webservice d'inscription à MySpace.
     *
     * @param {function} callbackSuccess Callback appele en cas d'authentification e MySpace.
     * @param {function} callbackError   Callbacl appele en cas d'echec d'authentication e MySpace.
     * @param {string}   email           Email de l'utilisateur.
     * @param {string}   password        Mot de passe de l'utilisateur.
     *
     * @return {void}
     */
    MySpace.ws.signin = function(callbackSuccess, callbackError, email, password, visitorId) {
        var url = MySpace.datas.uri.mySpaceWsBaseUrl + '/signin/' + visitorId;
        var params = {
            email: email,
            password: password
        };

        jQuery.ajax({
            url: url,
            error: function(jqXHR, textStatus, errorThrown) {
                callbackError.call(MySpace, null);
            },
            success: function(datas) {
                if (null === datas) {
                    callbackError.call(MySpace, null);
                } else if (200 !== datas.responseStatus) {
                    MySpace.datas.userInfo.isAuthenticated = false;
                    callbackError.call(MySpace, datas);
                } else {
                    MySpace.datas.userInfo.isAuthenticated = true;
                    MySpace.datas.userInfo.token = datas.content.veTokenSso;
                    MySpace.datas.userInfo.idv = datas.content.idv;
                    MySpace.datas.userInfo.firstName = datas.content.firstName;
                    MySpace.datas.userInfo.lastName = datas.content.lastName;
                    MySpace.datas.userInfo.email = datas.content.email;

                    callbackSuccess.call(MySpace);
                }
            },
            contentType: 'application/json',
            data: JSON.stringify(params),
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Webservice de deconnexion e MySpace.
     *
     * @param {function} callback  Fonction callback e executer en cas de succes.
     * @param {string}   token     Token d'authentification.
     * @param {number}   visitorId ID du visiteur courant.
     * @param {string}   siteName  Nom du site courant (di, ne, ae, me).
     *
     * @return {void}
     */
    MySpace.ws.logout = function(callback) {
        var url = MySpace.datas.uri.mySpaceWsBaseUrl + '/logout';
        jQuery.ajax({
            url: url,
            error: function(jqXHR, textStatus, errorThrown) {
                callback.call(MySpace);
            },
            success: function(datas) {
                // Appel au callback de suppression du cookie "token" et de rafraichissement du header.
                callback.call(MySpace);
            },
            type: 'get',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Recupere la liste des repertoires crees par le visiteur.
     *
     * @param {function} callbackSuccess Fonction callback appelee en cas de succes de la requete ajax.
     * @param {function} callbackError   Fonction callback appelee en cas d'echec.
     * @param {number}   visitorId       Id du visiteur.
     * @param {number}   entityId        Id de l'element e ajouter aux favoris.
     * @param {number}   entityType      Type de l'element.
     *
     * @return {void}
     */
    MySpace.ws.getAccessibleFolders = function(callbackSuccess, callbackError, visitorId, entityId, entityType) {
        var url = MySpace.datas.uri.mySpaceWsSecureBaseUrl + '/folder/' + visitorId + '/' + entityType + '/' + entityId;
        jQuery.ajax({
            url: url,
            error: function(jqXHR, textStatus, errorThrown) {
                callbackError.call(MySpace, null);
            },
            success: function(datas) {
                if (200 === datas.responseStatus) {
                    callbackSuccess.call(MySpace, entityId, entityType, datas.content);
                } else {
                    callbackError.call(MySpace, datas);
                }
            },
            type: 'get',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Webservice pour ajouter un favori au repertoire par defaut.
     *
     * @param {function} callback        Fonction callback appelee apres le retour du WS.
     * @param {number}   visitorId       Id du visiteur.
     * @param {number}   entityId        Id de l'element e ajouter aux favoris.
     * @param {number}   entityType      Type de l'element.
     * @param {Array}    folderList      Liste des repertoires de l'utilisateur.
     * @param {number}   defaultFolderId ID du repertoire par defaut.
     *
     * @return {void}
     */
    MySpace.ws.addBookmarkAuthenticatedInDefaultFolder = function(callback, visitorId, entityId, entityType, folderList, defaultFolderId) {
        var url = MySpace.datas.uri.mySpaceWsSecureBaseUrl + '/bookmark/' + visitorId;
        var folderIds = [];
        if (null !== defaultFolderId) {
            folderIds.push(defaultFolderId);
        }

        var params = {
            "entityId": entityId,
            "entityType": entityType,
            "folderIds": folderIds
        };

        jQuery.ajax({
            url: url,
            error: function(jqXHR, textStatus, errorThrown) {
                callback.call(MySpace, null, entityId, entityType, folderList);
            },
            success: function(datas) {
                callback.call(MySpace, datas, entityId, entityType, folderList);
            },
            contentType: 'application/json',
            data: JSON.stringify(params),
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Ajoute un element en favori en mode authentifie.
     *
     * @param {function} callback     Fonction callback appelee apres le retour du WS.
     * @param {number}   visitorId    Id du visiteur.
     * @param {number}   entityId     Id de l'element e ajouter aux favoris.
     * @param {number}   entityType   Type de l'element.
     * @param {Array}    folderIdList Liste des repertoires e ajouter.
     * @param {boolean}  closePopin   Force la popin e se fermer au bout de XX secondes.
     * @param {Object}   newFolder    Objet JSon du nouveau repertoire ajoute (null si aucun).
     *
     * @return {void}
     */
    MySpace.ws.addBookmarkAuthenticated = function(callback, visitorId, entityId, entityType, folderIdList, closePopin, newFolder) {
        // On lance le WS s'il y a au moins un repertoire coche.
        if (folderIdList.length > 0) {
            var url = MySpace.datas.uri.mySpaceWsSecureBaseUrl + '/bookmark/' + visitorId;
            var params = {
                "entityId": entityId,
                "entityType": entityType,
                "folderIds": folderIdList
            };

            jQuery.ajax({
                url: url,
                error: function(jqXHR, textStatus, errorThrown) {
                    callback.call(MySpace, null, closePopin, newFolder);
                },
                success: function(datas) {
                    callback.call(MySpace, datas, closePopin, newFolder);
                },
                contentType: 'application/json',
                data: JSON.stringify(params),
                type: 'post',
                dataType: 'json',
                async: true
            });
        } else {
            // Si aucun repertoire n'est envoye, on affiche un message d'info.
            MySpace.mediator.bookmarkPopin.addBookmarkFormUserMessage('info', MySpace.i18n.noFolderSelectedInfoMessage.value);
        }
    };

    /**
     * Ajoute un repertoire en mode authentifie.
     *
     * @param {function} callback     Fonction callback appelee apres le retour du WS.
     * @param {number}   visitorId    Id du visiteur.
     * @param {number}   entityId     Id de l'element e ajouter aux favoris.
     * @param {number}   entityType   Type de l'element.
     * @param {Array}    folderIdList Liste des repertoires e ajouter.
     * @param {string}   folderName   Nom du repertoire e ajouter.
     *
     * @return {void}
     */
    MySpace.ws.addFolderAuthenticated = function(callback, visitorId, entityId, entityType, folderIdList, folderName) {
        var url = MySpace.datas.uri.mySpaceWsSecureBaseUrl + '/folder/' + visitorId;
        var params = {
            "label": folderName
        };

        jQuery.ajax({
            url: url,
            error: function(jqXHR, textStatus, errorThrown) {
                callback.call(MySpace, null, entityId, entityType, folderIdList);
            },
            success: function(datas) {
                callback.call(MySpace, datas, entityId, entityType, folderIdList);
            },
            contentType: 'application/json',
            data: JSON.stringify(params),
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Ajoute un favori en mode anonyme.
     *
     * @param {function} callback   Fonction callback appelee apres le retour du WS.
     * @param {number}   visitorId  Id du visiteur.
     * @param {number}   entityId   Id de l'element a ajouter aux favoris.
     * @param {number}   entityType Type de l'element.
     * @param {boolean}  closePopin Force la popin e se fermer au bout de XX secondes.
     *
     * @return {void}
     */
    MySpace.ws.addBookmarkAnonymous = function(callback, visitorId, entityId, entityType, closePopin) {
        var params = {
            "entityId": entityId,
            "entityType": entityType
        };

        jQuery.ajax({
            url: MySpace.datas.uri.mySpaceWsBaseUrl + '/bookmark/' + visitorId,
            error: function(jqXHR, textStatus, errorThrown) {
                callback.call(MySpace, null, closePopin);
            },
            success: function(datas) {
                callback.call(MySpace, datas, closePopin);
            },
            contentType: 'application/json',
            data: JSON.stringify(params),
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Réinitialise le mot de passe d'un utilisateur.
     *
     * @param {function} callback Callback a appeler au retour du WS.
     * @param {string}   email    Email de l'utilisateur.
     *
     * @return {void}
     */
    MySpace.ws.resetPassword = function(callback, email) {
        var params = {email: email};

        jQuery.ajax({
            url: MySpace.datas.uri.mySpaceWsBaseUrl + '/reset',
            error: function(jqXHR, textStatus, errorThrown) {
                callback.call(MySpace, null);
            },
            success: function(datas) {
                callback.call(MySpace, datas);
            },
            contentType: 'application/json',
            data: JSON.stringify(params),
            type: 'post',
            dataType: 'json',
            async: true
        });
    };

    /**
     * Initialisation de l'application MySpace.
     *
     * @return {void}
     */
    MySpace.init = function() {
        // Initialisation des labels i18n.
        MySpace.api.initTranslation(function() {
            // Verification de l'authentification.
            MySpace.api.isAuthenticated(function() {
                // Initialisation du header.
                MySpace.mediator.headerLink.initializeContent();

                // Ouverture de la popup de signin ou redirection vers MySpace
                // si l'ancre est présente dans l'url.
                MySpace.mediator.signinPopin.checkRedirectAnchor();

                MySpace.datas.eventIsAuthenticatedDone = true;
                MySpace.$elements.headerLinks.trigger(MySpace.events.authentication);
            });
        });
    };

    // On lance l'application apres que le dom soit pret.
    $(window.document).ready(MySpace.init);

    window.MySpace = MySpace;
})(window);
