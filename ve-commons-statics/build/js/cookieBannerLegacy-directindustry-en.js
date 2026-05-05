/*
 * AjaxRequest
 *
 * Description: Permet de créer une requète ajax, wrapper $Ajax JQuery
 * Created on : Fev 14, 2014, 10:15:44 PM
 * Author     : Eric Sanchez
 */

var AjaxRequest = function() {
    var self = this;
    this._defaultOpts = {
        type: 'POST',
        url: '',
        data: '',
        crossDomain: false,
        dataType: 'json',
        contentType: 'application/json',
        async: true
    };

    this._opts = {};
    $.extend(this._opts, this._defaultOpts);

    this._resetOptions = function() {
        this._opts = {};
        $.extend(this._opts, this._defaultOpts);
    };

    this._request = function() {
        if (ve.utils.localize && this._opts.url.startsWith("/")) {
            this._opts.url = ve.utils.localize() + this._opts.url;
        }
        $.ajax(this._opts).then(function() {
            $.extend(this._opts, this._defaultOpts);
        });
    };

    return {
        request: function(options) {
            self._resetOptions();
            $.extend(self._opts, options);
            return self._request();
        },
        post: function(options) {
            self._resetOptions();
            $.extend(self._opts, options);
            self._opts.type = 'POST';
            return self._request();
        },
        get: function(options) {
            self._resetOptions();
            $.extend(self._opts, options);
            self._opts.type = 'GET';
            return self._request();
        }
    };
};

if (typeof module === "object") {
    module.exports = AjaxRequest;
}
/**
 * Widget concernant l'utilisation des cookies (CNIL)
 *
 * Dépendances :
 * VE
 * - cookie.js
 *
 * PLUGINS VE
 * - plugins/AjaxRequest.js
 */
// Important: creation et utilisation du namespace cookieBanner
var cookieBanner = window.cookieBanner || {};

'use strict';

// Création de l'objet de translation
cookieBanner.i18n = {
    cookieBannerSubject: {key: 'fo_global_cookie_bannerSubject', value: ''}
};

cookieBanner.config = {
    urlTranslation: '/ajax/i18n/translate.json',
    cookieName: 'cookieAllowed',
    cookieDefaultValue: '1',
    cookiePathname: '/',
    cookieDomain: 'directindustry.com'
};

cookieBanner.tpl =
    '<div id="cookieFrame" class="cookieFrame">' +
        '<div class="cookieFrameText"></div>' +
        '<div class="cookieFrameClose">' +
            'x' +
       '</div>' +
    '</div>';

var CookieBannerWidget = function(ajaxRequest) {
    if ("undefined" === typeof getCookie && "undefined" === typeof saveCookie) {
        throw new Error("No function defined");
    }

    this.ajaxRequest = ajaxRequest;
    this.termsCookie = getCookie(cookieBanner.config.cookieName);

    this.cookieTimeExpiration = new Date();
    this.cookieTimeExpiration.setTime(this.cookieTimeExpiration.getTime() + (365 * 24 * 3600 * 1000));
};

CookieBannerWidget.prototype.construct = function() {
    var self = this;

    // On teste au chargement de la page
    if ("undefined" === typeof self.termsCookie || self.termsCookie !== cookieBanner.config.cookieDefaultValue) {
        self.ajaxRequest.post({
            url: cookieBanner.config.urlTranslation,
            contentType: "application/x-www-form-urlencoded",
            data: {
                'i18n': JSON.stringify(cookieBanner.i18n)
            },
            success: function(datas) {
                if (200 === datas.responseStatus) {
                    cookieBanner.i18n = datas.content;
                    saveCookie(cookieBanner.config.cookieName,
                               cookieBanner.config.cookieDefaultValue,
                               self.cookieTimeExpiration,
                               cookieBanner.config.cookiePathname,
                               cookieBanner.config.cookieDomain);
                    self.render();
                }
            }
        });
    }
};

CookieBannerWidget.prototype.render = function() {
    var $banner = $(cookieBanner.tpl);

    $(".cookieFrameText", $banner).html(cookieBanner.i18n.cookieBannerSubject.value);
    $banner.appendTo("body");

    $('.cookieFrameClose', $banner).one('click', function(e) {
        e.preventDefault();
        $banner.remove();
    });

};
