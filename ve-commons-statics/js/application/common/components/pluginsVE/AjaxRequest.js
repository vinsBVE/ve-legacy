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
