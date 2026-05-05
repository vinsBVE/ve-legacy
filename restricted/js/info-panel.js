/************************************************************************************************************
 (C) www.dhtmlgoodies.com, October 2005
 This is a script from www.dhtmlgoodies.com. You will find this and a lot of other scripts at our website.
 Terms of use:
 You are free to use this script as long as the copyright message is kept intact. However, you may not
 redistribute, sell or repost it without our permission.
 Updated:
 February, 22nd 2006 - Instead of skipping onclick events when slide is in progress, start sliding in the other direction if mouse is clicked the second time.
 Thank you!
 www.dhtmlgoodies.com
 Alf Magne Kalleland
 ************************************************************************************************************/
var xpPanel_slideActive = true; // Slide down/up active?
var xpPanel_slideSpeed = 15; // Speed of slide
var dhtmlgoodies_xpPane;
var dhtmlgoodies_paneIndex;
var savedActivePane = false;
var savedActiveSub = false;
var xpPanel_currentDirection = false;
var cookieNames = new Array();
function Get_Cookie(name){
    var start = document.cookie.indexOf(name + "=");
    var len = start + name.length + 1;
    if ((!start) && (name != document.cookie.substring(0, name.length))){
        return null;
	}
    if (start == -1){
        return null;
	}
    var end = document.cookie.indexOf(";", len);
    if (end == -1) {
        end = document.cookie.length;
	}
    return unescape(document.cookie.substring(len, end));
}
function Set_Cookie(name, value, expires, path, domain, secure){
    expires = expires * 60 * 60 * 24 * 1000;
    var today = new Date();
    var expires_date = new Date(today.getTime() + (expires));
    var cookieString = name + "=" + escape(value) +
    ((expires) ? ";expires=" + expires_date.toGMTString() : "") +
    ((path) ? ";path=" + path : "") +
    ((domain) ? ";domain=" + domain : "") +
    ((secure) ? ";secure" : "");
    document.cookie = cookieString;
}
function cancelXpWidgetEvent(){
    return false;
}
function showHidePaneContent(){
    var img = this.getElementsByTagName('IMG')[0];
    var numericId = img.id.replace(/[^0-9]/g, '');
    var obj = document.getElementById('paneContent' + numericId);
    if (img.src.toLowerCase().indexOf('up') >= 0) {
        img.src = img.src.replace('up', 'down');
        if (xpPanel_slideActive) {
            obj.style.display = 'block';
            xpPanel_currentDirection = (xpPanel_slideSpeed * -1);
            slidePane((xpPanel_slideSpeed * -1), obj.id);
        }
        else {
            obj.style.display = 'none';
        }
        if (cookieNames[numericId]) {
            Set_Cookie(cookieNames[numericId], '0', 100000);
        }
    }
    else {
        img.src = img.src.replace('down', 'up');
        if (xpPanel_slideActive) {
            if (document.all) {
                obj.style.display = 'block';
            }
            xpPanel_currentDirection = xpPanel_slideSpeed;
            slidePane(xpPanel_slideSpeed, obj.id);
        }
        else {
            obj.style.display = 'block';
            subDiv = obj.getElementsByTagName('DIV')[0];
            obj.style.height = subDiv.offsetHeight + 'px';
        }
        if (cookieNames[numericId]) {
            Set_Cookie(cookieNames[numericId], '1', 100000);
        }
    }
    return true;
}
function slidePane(slideValue, id){
    if (slideValue != xpPanel_currentDirection) {
        return false;
    }
    var activePane = document.getElementById(id);
    if (activePane == savedActivePane) {
        var subDiv = savedActiveSub;
    }
    else {
        var subDiv = activePane.getElementsByTagName('DIV')[0];
    }
    savedActivePane = activePane;
    savedActiveSub = subDiv;
    var height = activePane.offsetHeight;
    var innerHeight = subDiv.offsetHeight;
    height += slideValue;
    if (height < 0) {
        height = 0;
    }
    if (height > innerHeight) {
        height = innerHeight;
    }
    if (document.all) {
        activePane.style.filter = 'alpha(opacity=' + Math.round((height / subDiv.offsetHeight) * 100) + ')';
    }
    else {
        var opacity = (height / subDiv.offsetHeight);
        if (opacity == 0)
            opacity = 0.01;
        if (opacity == 1)
            opacity = 0.99;
        activePane.style.opacity = opacity;
    }
    if (slideValue < 0) {
        activePane.style.height = height + 'px';
        subDiv.style.top = height - subDiv.offsetHeight + 'px';
        if (height > 0) {
            setTimeout('slidePane(' + slideValue + ',"' + id + '")', 10);
        }
        else {
            if (document.all) {
                activePane.style.display = 'none';
            }
        }
    }
    else {
        subDiv.style.top = height - subDiv.offsetHeight + 'px';
        activePane.style.height = height + 'px';
        if (height < innerHeight) {
            setTimeout('slidePane(' + slideValue + ',"' + id + '")', 10);
        }
    }
}
function mouseoverTopbar(){
    var img = this.getElementsByTagName('IMG')[0];
    var src = img.src;
    img.src = img.src.replace('.gif', '_over.gif');
    var span = this.getElementsByTagName('SPAN')[0];
    span.style.color = '#428EFF';
}
function mouseoutTopbar(){
    var img = this.getElementsByTagName('IMG')[0];
    var src = img.src;
    img.src = img.src.replace('_over.gif', '.gif');
    var span = this.getElementsByTagName('SPAN')[0];
    span.style.color = '';
}
function initDhtmlgoodies_xpPane(panelTitles, panelDisplayed, cookieArray){
    dhtmlgoodies_xpPane = document.getElementById('dhtmlgoodies_xpPane');
    var divs = dhtmlgoodies_xpPane.getElementsByTagName('DIV');
    dhtmlgoodies_paneIndex = 0;
    cookieNames = cookieArray;
    for (var no = 0; no < divs.length; no++) {
        if (divs[no].className == 'dhtmlgoodies_panel') {
            var outerContentDiv = document.createElement('DIV');
            var contentDiv = divs[no].getElementsByTagName('DIV')[0];
            outerContentDiv.appendChild(contentDiv);
            outerContentDiv.id = 'paneContent' + dhtmlgoodies_paneIndex;
            outerContentDiv.className = 'panelContent';
            var topBar = document.createElement('DIV');
            topBar.onselectstart = cancelXpWidgetEvent;
            var span = document.createElement('SPAN');
            span.innerHTML = panelTitles[dhtmlgoodies_paneIndex];
            topBar.appendChild(span);
            topBar.onclick = showHidePaneContent;
            if (document.all)
                topBar.ondblclick = showHidePaneContent;
            topBar.onmouseover = mouseoverTopbar;
            topBar.onmouseout = mouseoutTopbar;
            topBar.style.position = 'relative';
            var img = document.createElement('IMG');
            img.id = 'showHideButton' + dhtmlgoodies_paneIndex;
            img.src = 'http://img.directindustry.com/images_di/2ai/tools/arrow_up.gif';
            topBar.appendChild(img);
            if (cookieArray[dhtmlgoodies_paneIndex]) {
                cookieValue = Get_Cookie(cookieArray[dhtmlgoodies_paneIndex]);
                if (cookieValue) {
                    panelDisplayed[dhtmlgoodies_paneIndex] = cookieValue == 1 ? true : false;
                }
            }
            if (!panelDisplayed[dhtmlgoodies_paneIndex]) {
                outerContentDiv.style.height = '0px';
                contentDiv.style.top = 0 - contentDiv.offsetHeight + 'px';
                if (document.all) {
                    outerContentDiv.style.display = 'none';
                }
                img.src = 'http://img.directindustry.com/images_di/2ai/tools/arrow_down.gif';
            }
            topBar.className = 'topBar';
            divs[no].appendChild(topBar);
            divs[no].appendChild(outerContentDiv);
            dhtmlgoodies_paneIndex++;
        }
    }
}

/**
 * Check if popup is blocked or not.
 *
 * @type type
 */
var popupBlockerChecker = {
    check: function(popup_window){
        var _scope = this;
        if (popup_window) {
            if(/chrome/.test(navigator.userAgent.toLowerCase())){
                setTimeout(function () {
                    _scope._is_popup_blocked(_scope, popup_window);
                 },200);
            } else {
                popup_window.onload = function () {
                    _scope._is_popup_blocked(_scope, popup_window);
                };
            }
        } else {
            _scope._displayError();
        }
    },
    _is_popup_blocked: function(scope, popup_window){
        if ((popup_window.innerHeight > 0)==false){ scope._displayError(); }
    },
    _displayError: function(){
        var parameters = {
            dico: "global_popup_detectPopupBlocker",
            s: this._getUrlParameter('s'),
            w: this._getUrlParameter('w'),
            droit: this._getUrlParameter('droit')
        };

        get('Popup-contentBlockerDetected', parameters, function(request){
            if (jQuery('.popup-alert').length === 0) {
                var html = getResponseHTML(request);
                jQuery('body').append(html);
                jQuery('.popup-alert .BIcon').click(function() {
                   jQuery(this).parent('.popup-alert').remove();
                });
            }
		});
    },
    _getUrlParameter: function getUrlParameter(sParam){
    var sPageURL = decodeURIComponent(window.location.search.substring(1)),
        sURLVariables = sPageURL.split('&'),
        sParameterName;

    for (var i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1];
        }
    }
}
};

/**
 * New definition of window.open to check if a user can open the popup.
 *
 * @type type
 */
var vePopup = {
    open: function(URL,name,specs,replace) {
        var popup = window.open(URL,name,specs,replace);
        popupBlockerChecker.check(popup);
        return popup;
    }
}
