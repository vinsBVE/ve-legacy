/*
    json2.js
    2013-05-26

    Public Domain.

    NO WARRANTY EXPRESSED OR IMPLIED. USE AT YOUR OWN RISK.

    See http://www.JSON.org/js.html


    This code should be minified before deployment.
    See http://javascript.crockford.com/jsmin.html

    USE YOUR OWN COPY. IT IS EXTREMELY UNWISE TO LOAD CODE FROM SERVERS YOU DO
    NOT CONTROL.


    This file creates a global JSON object containing two methods: stringify
    and parse.

        JSON.stringify(value, replacer, space)
            value       any JavaScript value, usually an object or array.

            replacer    an optional parameter that determines how object
                        values are stringified for objects. It can be a
                        function or an array of strings.

            space       an optional parameter that specifies the indentation
                        of nested structures. If it is omitted, the text will
                        be packed without extra whitespace. If it is a number,
                        it will specify the number of spaces to indent at each
                        level. If it is a string (such as '\t' or '&nbsp;'),
                        it contains the characters used to indent at each level.

            This method produces a JSON text from a JavaScript value.

            When an object value is found, if the object contains a toJSON
            method, its toJSON method will be called and the result will be
            stringified. A toJSON method does not serialize: it returns the
            value represented by the name/value pair that should be serialized,
            or undefined if nothing should be serialized. The toJSON method
            will be passed the key associated with the value, and this will be
            bound to the value

            For example, this would serialize Dates as ISO strings.

                Date.prototype.toJSON = function (key) {
                    function f(n) {
                        // Format integers to have at least two digits.
                        return n < 10 ? '0' + n : n;
                    }

                    return this.getUTCFullYear()   + '-' +
                         f(this.getUTCMonth() + 1) + '-' +
                         f(this.getUTCDate())      + 'T' +
                         f(this.getUTCHours())     + ':' +
                         f(this.getUTCMinutes())   + ':' +
                         f(this.getUTCSeconds())   + 'Z';
                };

            You can provide an optional replacer method. It will be passed the
            key and value of each member, with this bound to the containing
            object. The value that is returned from your method will be
            serialized. If your method returns undefined, then the member will
            be excluded from the serialization.

            If the replacer parameter is an array of strings, then it will be
            used to select the members to be serialized. It filters the results
            such that only members with keys listed in the replacer array are
            stringified.

            Values that do not have JSON representations, such as undefined or
            functions, will not be serialized. Such values in objects will be
            dropped; in arrays they will be replaced with null. You can use
            a replacer function to replace those with JSON values.
            JSON.stringify(undefined) returns undefined.

            The optional space parameter produces a stringification of the
            value that is filled with line breaks and indentation to make it
            easier to read.

            If the space parameter is a non-empty string, then that string will
            be used for indentation. If the space parameter is a number, then
            the indentation will be that many spaces.

            Example:

            text = JSON.stringify(['e', {pluribus: 'unum'}]);
            // text is '["e",{"pluribus":"unum"}]'


            text = JSON.stringify(['e', {pluribus: 'unum'}], null, '\t');
            // text is '[\n\t"e",\n\t{\n\t\t"pluribus": "unum"\n\t}\n]'

            text = JSON.stringify([new Date()], function (key, value) {
                return this[key] instanceof Date ?
                    'Date(' + this[key] + ')' : value;
            });
            // text is '["Date(---current time---)"]'


        JSON.parse(text, reviver)
            This method parses a JSON text to produce an object or array.
            It can throw a SyntaxError exception.

            The optional reviver parameter is a function that can filter and
            transform the results. It receives each of the keys and values,
            and its return value is used instead of the original value.
            If it returns what it received, then the structure is not modified.
            If it returns undefined then the member is deleted.

            Example:

            // Parse the text. Values that look like ISO date strings will
            // be converted to Date objects.

            myData = JSON.parse(text, function (key, value) {
                var a;
                if (typeof value === 'string') {
                    a =
/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}(?:\.\d*)?)Z$/.exec(value);
                    if (a) {
                        return new Date(Date.UTC(+a[1], +a[2] - 1, +a[3], +a[4],
                            +a[5], +a[6]));
                    }
                }
                return value;
            });

            myData = JSON.parse('["Date(09/09/2001)"]', function (key, value) {
                var d;
                if (typeof value === 'string' &&
                        value.slice(0, 5) === 'Date(' &&
                        value.slice(-1) === ')') {
                    d = new Date(value.slice(5, -1));
                    if (d) {
                        return d;
                    }
                }
                return value;
            });


    This is a reference implementation. You are free to copy, modify, or
    redistribute.
*/

/*jslint evil: true, regexp: true */

/*members "", "\b", "\t", "\n", "\f", "\r", "\"", JSON, "\\", apply,
    call, charCodeAt, getUTCDate, getUTCFullYear, getUTCHours,
    getUTCMinutes, getUTCMonth, getUTCSeconds, hasOwnProperty, join,
    lastIndex, length, parse, prototype, push, replace, slice, stringify,
    test, toJSON, toString, valueOf
*/


// Create a JSON object only if one does not already exist. We create the
// methods in a closure to avoid creating global variables.

if (typeof JSON !== 'object') {
    JSON = {};
}

(function () {
    'use strict';

    function f(n) {
        // Format integers to have at least two digits.
        return n < 10 ? '0' + n : n;
    }

    if (typeof Date.prototype.toJSON !== 'function') {

        Date.prototype.toJSON = function () {

            return isFinite(this.valueOf())
                ? this.getUTCFullYear()     + '-' +
                    f(this.getUTCMonth() + 1) + '-' +
                    f(this.getUTCDate())      + 'T' +
                    f(this.getUTCHours())     + ':' +
                    f(this.getUTCMinutes())   + ':' +
                    f(this.getUTCSeconds())   + 'Z'
                : null;
        };

        String.prototype.toJSON      =
            Number.prototype.toJSON  =
            Boolean.prototype.toJSON = function () {
                return this.valueOf();
            };
    }

    var cx = /[\u0000\u00ad\u0600-\u0604\u070f\u17b4\u17b5\u200c-\u200f\u2028-\u202f\u2060-\u206f\ufeff\ufff0-\uffff]/g,
        escapable = /[\\\"\x00-\x1f\x7f-\x9f\u00ad\u0600-\u0604\u070f\u17b4\u17b5\u200c-\u200f\u2028-\u202f\u2060-\u206f\ufeff\ufff0-\uffff]/g,
        gap,
        indent,
        meta = {    // table of character substitutions
            '\b': '\\b',
            '\t': '\\t',
            '\n': '\\n',
            '\f': '\\f',
            '\r': '\\r',
            '"' : '\\"',
            '\\': '\\\\'
        },
        rep;


    function quote(string) {

// If the string contains no control characters, no quote characters, and no
// backslash characters, then we can safely slap some quotes around it.
// Otherwise we must also replace the offending characters with safe escape
// sequences.

        escapable.lastIndex = 0;
        return escapable.test(string) ? '"' + string.replace(escapable, function (a) {
            var c = meta[a];
            return typeof c === 'string'
                ? c
                : '\\u' + ('0000' + a.charCodeAt(0).toString(16)).slice(-4);
        }) + '"' : '"' + string + '"';
    }


    function str(key, holder) {

// Produce a string from holder[key].

        var i,          // The loop counter.
            k,          // The member key.
            v,          // The member value.
            length,
            mind = gap,
            partial,
            value = holder[key];

// If the value has a toJSON method, call it to obtain a replacement value.

        if (value && typeof value === 'object' &&
                typeof value.toJSON === 'function') {
            value = value.toJSON(key);
        }

// If we were called with a replacer function, then call the replacer to
// obtain a replacement value.

        if (typeof rep === 'function') {
            value = rep.call(holder, key, value);
        }

// What happens next depends on the value's type.

        switch (typeof value) {
        case 'string':
            return quote(value);

        case 'number':

// JSON numbers must be finite. Encode non-finite numbers as null.

            return isFinite(value) ? String(value) : 'null';

        case 'boolean':
        case 'null':

// If the value is a boolean or null, convert it to a string. Note:
// typeof null does not produce 'null'. The case is included here in
// the remote chance that this gets fixed someday.

            return String(value);

// If the type is 'object', we might be dealing with an object or an array or
// null.

        case 'object':

// Due to a specification blunder in ECMAScript, typeof null is 'object',
// so watch out for that case.

            if (!value) {
                return 'null';
            }

// Make an array to hold the partial results of stringifying this object value.

            gap += indent;
            partial = [];

// Is the value an array?

            if (Object.prototype.toString.apply(value) === '[object Array]') {

// The value is an array. Stringify every element. Use null as a placeholder
// for non-JSON values.

                length = value.length;
                for (i = 0; i < length; i += 1) {
                    partial[i] = str(i, value) || 'null';
                }

// Join all of the elements together, separated with commas, and wrap them in
// brackets.

                v = partial.length === 0
                    ? '[]'
                    : gap
                    ? '[\n' + gap + partial.join(',\n' + gap) + '\n' + mind + ']'
                    : '[' + partial.join(',') + ']';
                gap = mind;
                return v;
            }

// If the replacer is an array, use it to select the members to be stringified.

            if (rep && typeof rep === 'object') {
                length = rep.length;
                for (i = 0; i < length; i += 1) {
                    if (typeof rep[i] === 'string') {
                        k = rep[i];
                        v = str(k, value);
                        if (v) {
                            partial.push(quote(k) + (gap ? ': ' : ':') + v);
                        }
                    }
                }
            } else {

// Otherwise, iterate through all of the keys in the object.

                for (k in value) {
                    if (Object.prototype.hasOwnProperty.call(value, k)) {
                        v = str(k, value);
                        if (v) {
                            partial.push(quote(k) + (gap ? ': ' : ':') + v);
                        }
                    }
                }
            }

// Join all of the member texts together, separated with commas,
// and wrap them in braces.

            v = partial.length === 0
                ? '{}'
                : gap
                ? '{\n' + gap + partial.join(',\n' + gap) + '\n' + mind + '}'
                : '{' + partial.join(',') + '}';
            gap = mind;
            return v;
        }
    }

// If the JSON object does not yet have a stringify method, give it one.

    if (typeof JSON.stringify !== 'function') {
        JSON.stringify = function (value, replacer, space) {

// The stringify method takes a value and an optional replacer, and an optional
// space parameter, and returns a JSON text. The replacer can be a function
// that can replace values, or an array of strings that will select the keys.
// A default replacer method can be provided. Use of the space parameter can
// produce text that is more easily readable.

            var i;
            gap = '';
            indent = '';

// If the space parameter is a number, make an indent string containing that
// many spaces.

            if (typeof space === 'number') {
                for (i = 0; i < space; i += 1) {
                    indent += ' ';
                }

// If the space parameter is a string, it will be used as the indent string.

            } else if (typeof space === 'string') {
                indent = space;
            }

// If there is a replacer, it must be a function or an array.
// Otherwise, throw an error.

            rep = replacer;
            if (replacer && typeof replacer !== 'function' &&
                    (typeof replacer !== 'object' ||
                    typeof replacer.length !== 'number')) {
                throw new Error('JSON.stringify');
            }

// Make a fake root object containing our value under the key of ''.
// Return the result of stringifying the value.

            return str('', {'': value});
        };
    }


// If the JSON object does not yet have a parse method, give it one.

    if (typeof JSON.parse !== 'function') {
        JSON.parse = function (text, reviver) {

// The parse method takes a text and an optional reviver function, and returns
// a JavaScript value if the text is a valid JSON text.

            var j;

            function walk(holder, key) {

// The walk method is used to recursively walk the resulting structure so
// that modifications can be made.

                var k, v, value = holder[key];
                if (value && typeof value === 'object') {
                    for (k in value) {
                        if (Object.prototype.hasOwnProperty.call(value, k)) {
                            v = walk(value, k);
                            if (v !== undefined) {
                                value[k] = v;
                            } else {
                                delete value[k];
                            }
                        }
                    }
                }
                return reviver.call(holder, key, value);
            }


// Parsing happens in four stages. In the first stage, we replace certain
// Unicode characters with escape sequences. JavaScript handles many characters
// incorrectly, either silently deleting them, or treating them as line endings.

            text = String(text);
            cx.lastIndex = 0;
            if (cx.test(text)) {
                text = text.replace(cx, function (a) {
                    return '\\u' +
                        ('0000' + a.charCodeAt(0).toString(16)).slice(-4);
                });
            }

// In the second stage, we run the text against regular expressions that look
// for non-JSON patterns. We are especially concerned with '()' and 'new'
// because they can cause invocation, and '=' because it can cause mutation.
// But just to be safe, we want to reject all unexpected forms.

// We split the second stage into 4 regexp operations in order to work around
// crippling inefficiencies in IE's and Safari's regexp engines. First we
// replace the JSON backslash pairs with '@' (a non-JSON character). Second, we
// replace all simple value tokens with ']' characters. Third, we delete all
// open brackets that follow a colon or comma or that begin the text. Finally,
// we look to see that the remaining characters are only whitespace or ']' or
// ',' or ':' or '{' or '}'. If that is so, then the text is safe for eval.

            if (/^[\],:{}\s]*$/
                    .test(text.replace(/\\(?:["\\\/bfnrt]|u[0-9a-fA-F]{4})/g, '@')
                        .replace(/"[^"\\\n\r]*"|true|false|null|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?/g, ']')
                        .replace(/(?:^|:|,)(?:\s*\[)+/g, ''))) {

// In the third stage we use the eval function to compile the text into a
// JavaScript structure. The '{' operator is subject to a syntactic ambiguity
// in JavaScript: it can begin a block or an object literal. We wrap the text
// in parens to eliminate the ambiguity.

                j = eval('(' + text + ')');

// In the optional fourth stage, we recursively walk the new structure, passing
// each name/value pair to a reviver function for possible transformation.

                return typeof reviver === 'function'
                    ? walk({'': j}, '')
                    : j;
            }

// If the text is not JSON parseable, then a SyntaxError is thrown.

            throw new SyntaxError('JSON.parse');
        };
    }
}());
/**
 * Fonctions de gestion des cookie.
 *
 * Dépendance: - jquery (testé avec la version 1.7)
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Sauvegarde le cookie sur la machine client.
 *
 * @param cookieName    string  Nom du cookie.
 * @param cookieValue   string  Valeur du cookie.
 * @param cookieExpires string  Date d'expiration du cookie.
 * @param cookiePath    string  Chemin du cookie.
 * @param cookieDomain  string  Domaine du cookie.
 * @param cookieSecure  boolean Définit si le cookie n'est accessible qu'au protocole https.
 *
 * @return void
 */
function saveCookie(cookieName, cookieValue, cookieExpires, cookiePath, cookieDomain, cookieSecure)
{
    /**
     * Définition des paramètres optionnels.
     *
     * @var String
     */
    var optionalParameters = '';

    if ('object' === (typeof cookieExpires)) {
        optionalParameters += '; expires=' + cookieExpires.toGMTString();
    }

    if ('string' === (typeof cookiePath)) {
        optionalParameters += '; path=' + cookiePath;
    }

    if ('string' === (typeof cookieDomain)) {
        optionalParameters += '; domain=' + cookieDomain;
    }

    if (true === cookieSecure) {
        optionalParameters += '; secure';
    }

    // On set le cookie.
    document.cookie = cookieName + '=' + escape(cookieValue) + optionalParameters;
}

/**
 * Retourne la valeur d'un cookie.
 *
 * @return string
 */
function getCookie(name)
{
    var strSearchName = name + '=';
    var intSearchNameLength = strSearchName.length;
    var intCookieLength = document.cookie.length;
    var i = 0;

    while (i < intCookieLength) {
        var offset = i + intSearchNameLength;

        if (document.cookie.substring(i, offset) == strSearchName) {
            var strCookieValue = document.cookie.indexOf(';', offset);

            if (strCookieValue == -1) {
                strCookieValue = document.cookie.length;
            }

            return unescape(document.cookie.substring(offset, strCookieValue));
        }

        i = document.cookie.indexOf(' ', i) + 1;

        if (i == 0)
            break;
    }
    return null;
}
/*! qTip2 - Pretty powerful tooltips - v2.0.0 - 2012-11-01
* http://craigsworks.com/projects/qtip2/
* Copyright (c) 2012 Craig Michael Thompson; Licensed MIT, GPL */

/*jslint browser: true, onevar: true, undef: true, nomen: true, bitwise: true, regexp: true, newcap: true, immed: true, strict: true */
/*global window: false, jQuery: false, console: false, define: false */

/* Cache window, document, undefined */
(function( window, document, undefined ) {

// Uses AMD or browser globals to create a jQuery plugin.
(function( factory ) {
	"use strict";
	if(typeof define === 'function' && define.amd) {
		define(['jquery'], factory);
	}
	else if(jQuery && !jQuery.fn.qtip) {
		factory(jQuery);
	}
}
(function($) {
	/* This currently causes issues with Safari 6, so for it's disabled */
	//"use strict"; // (Dis)able ECMAScript "strict" operation for this function. See more: http://ejohn.org/blog/ecmascript-5-strict-mode-json-and-more/

	// Munge the primitives - Paul Irish tip
	var TRUE = true,
		FALSE = false,
		NULL = null,

		// Side names and other stuff
		X = 'x', Y = 'y',
		WIDTH = 'width',
		HEIGHT = 'height',
		TOP = 'top',
		LEFT = 'left',
		BOTTOM = 'bottom',
		RIGHT = 'right',
		CENTER = 'center',
		FLIP = 'flip',
		FLIPINVERT = 'flipinvert',
		SHIFT = 'shift',

		// Shortcut vars
		QTIP, PLUGINS, MOUSE,
		usedIDs = {},
		uitooltip = 'ui-tooltip',
		widget = 'ui-widget',
		disabled = 'ui-state-disabled',
		selector = 'div.qtip.'+uitooltip,
		defaultClass = uitooltip + '-default',
		focusClass = uitooltip + '-focus',
		hoverClass = uitooltip + '-hover',
		replaceSuffix = '_replacedByqTip',
		oldtitle = 'oldtitle',
		trackingBound;

// Option object sanitizer
function sanitizeOptions(opts)
{
	var invalid = function(a) { return a === NULL || 'object' !== typeof a; },
		invalidContent = function(c) { return !$.isFunction(c) && ((!c && !c.attr) || c.length < 1 || ('object' === typeof c && !c.jquery)); };

	if(!opts || 'object' !== typeof opts) { return FALSE; }

	if(invalid(opts.metadata)) {
		opts.metadata = { type: opts.metadata };
	}

	if('content' in opts) {
		if(invalid(opts.content) || opts.content.jquery) {
			opts.content = { text: opts.content };
		}

		if(invalidContent(opts.content.text || FALSE)) {
			opts.content.text = FALSE;
		}

		if('title' in opts.content) {
			if(invalid(opts.content.title)) {
				opts.content.title = { text: opts.content.title };
			}

			if(invalidContent(opts.content.title.text || FALSE)) {
				opts.content.title.text = FALSE;
			}
		}
	}

	if('position' in opts && invalid(opts.position)) {
		opts.position = { my: opts.position, at: opts.position };
	}

	if('show' in opts && invalid(opts.show)) {
		opts.show = opts.show.jquery ? { target: opts.show } : { event: opts.show };
	}

	if('hide' in opts && invalid(opts.hide)) {
		opts.hide = opts.hide.jquery ? { target: opts.hide } : { event: opts.hide };
	}

	if('style' in opts && invalid(opts.style)) {
		opts.style = { classes: opts.style };
	}

	// Sanitize plugin options
	$.each(PLUGINS, function() {
		if(this.sanitize) { this.sanitize(opts); }
	});

	return opts;
}

/*
* Core plugin implementation
*/
function QTip(target, options, id, attr)
{
	// Declare this reference
	var self = this,
		docBody = document.body,
		tooltipID = uitooltip + '-' + id,
		isPositioning = 0,
		isDrawing = 0,
		tooltip = $(),
		namespace = '.qtip-' + id,
		elements, cache;

	// Setup class attributes
	self.id = id;
	self.rendered = FALSE;
	self.destroyed = FALSE;
	self.elements = elements = { target: target };
	self.timers = { img: {} };
	self.options = options;
	self.checks = {};
	self.plugins = {};
	self.cache = cache = {
		event: {},
		target: $(),
		disabled: FALSE,
		attr: attr,
		onTarget: FALSE,
		lastClass: ''
	};

	/*
	* Private core functions
	*/
	function convertNotation(notation)
	{
		var i = 0, obj, option = options,

		// Split notation into array
		levels = notation.split('.');

		// Loop through
		while( option = option[ levels[i++] ] ) {
			if(i < levels.length) { obj = option; }
		}

		return [obj || options, levels.pop()];
	}


	function setWidget()
	{
		var on = options.style.widget;

		tooltip.toggleClass('ui-helper-reset '+widget, on).toggleClass(defaultClass, options.style.def && !on);

		if(elements.content) {
			elements.content.toggleClass(widget+'-content', on);
		}

		if(elements.titlebar) {
			elements.titlebar.toggleClass(widget+'-header', on);
		}
		if(elements.button) {
			elements.button.toggleClass(uitooltip+'-icon', !on);
		}
	}

	function removeTitle(reposition)
	{
		if(elements.title) {
			elements.titlebar.remove();
			elements.titlebar = elements.title = elements.button = NULL;

			// Reposition if enabled
			if(reposition !== FALSE) { self.reposition(); }
		}
	}

	function createButton()
	{
		var button = options.content.title.button,
			isString = typeof button === 'string',
			close = isString ? button : 'Close tooltip';

		if(elements.button) { elements.button.remove(); }

		// Use custom button if one was supplied by user, else use default
		if(button.jquery) {
			elements.button = button;
		}
		else {
			elements.button = $('<a />', {
				'class': 'ui-state-default ui-tooltip-close ' + (options.style.widget ? '' : uitooltip+'-icon'),
				'title': close,
				'aria-label': close
			})
			.prepend(
				$('<span />', {
					'class': 'ui-icon ui-icon-close',
					'html': '&times;'
				})
			);
		}

		// Create button and setup attributes
		elements.button.appendTo(elements.titlebar)
			.attr('role', 'button')
			.click(function(event) {
				if(!tooltip.hasClass(disabled)) { self.hide(event); }
				return FALSE;
			});
	}

	function createTitle()
	{
		var id = tooltipID+'-title';

		// Destroy previous title element, if present
		if(elements.titlebar) { removeTitle(); }

		// Create title bar and title elements
		elements.titlebar = $('<div />', {
			'class': uitooltip + '-titlebar ' + (options.style.widget ? 'ui-widget-header' : '')
		})
		.append(
			elements.title = $('<div />', {
				'id': id,
				'class': uitooltip + '-title',
				'aria-atomic': TRUE
			})
		)
		.insertBefore(elements.content)

		// Button-specific events
		.delegate('.ui-tooltip-close', 'mousedown keydown mouseup keyup mouseout', function(event) {
			$(this).toggleClass('ui-state-active ui-state-focus', event.type.substr(-4) === 'down');
		})
		.delegate('.ui-tooltip-close', 'mouseover mouseout', function(event){
			$(this).toggleClass('ui-state-hover', event.type === 'mouseover');
		});

		// Create button if enabled
		if(options.content.title.button) { createButton(); }
	}

	function updateButton(button)
	{
		var elem = elements.button,
			title = elements.title;

		// Make sure tooltip is rendered and if not, return
		if(!self.rendered) { return FALSE; }

		if(!button) {
			elem.remove();
		}
		else {
			if(!title) {
				createTitle();
			}
			createButton();
		}
	}

	function updateTitle(content, reposition)
	{
		var elem = elements.title;

		// Make sure tooltip is rendered and if not, return
		if(!self.rendered || !content) { return FALSE; }

		// Use function to parse content
		if($.isFunction(content)) {
			content = content.call(target, cache.event, self);
		}

		// Remove title if callback returns false or null/undefined (but not '')
		if(content === FALSE || (!content && content !== '')) { return removeTitle(FALSE); }

		// Append new content if its a DOM array and show it if hidden
		else if(content.jquery && content.length > 0) {
			elem.empty().append(content.css({ display: 'block' }));
		}

		// Content is a regular string, insert the new content
		else { elem.html(content); }

		// Reposition if rnedered
		if(reposition !== FALSE && self.rendered && tooltip[0].offsetWidth > 0) {
			self.reposition(cache.event);
		}
	}

	function updateContent(content, reposition)
	{
		var elem = elements.content;

		// Make sure tooltip is rendered and content is defined. If not return
		if(!self.rendered || !content) { return FALSE; }

		// Use function to parse content
		if($.isFunction(content)) {
			content = content.call(target, cache.event, self) || '';
		}

		// Append new content if its a DOM array and show it if hidden
		if(content.jquery && content.length > 0) {
			elem.empty().append(content.css({ display: 'block' }));
		}

		// Content is a regular string, insert the new content
		else { elem.html(content); }

		// Image detection
		function detectImages(next) {
			var images, srcs = {};

			function imageLoad(image) {
				// Clear src from object and any timers and events associated with the image
				if(image) {
					delete srcs[image.src];
					clearTimeout(self.timers.img[image.src]);
					$(image).unbind(namespace);
				}

				// If queue is empty after image removal, update tooltip and continue the queue
				if($.isEmptyObject(srcs)) {
					if(reposition !== FALSE) {
						self.reposition(cache.event);
					}

					next();
				}
			}

			// Find all content images without dimensions, and if no images were found, continue
			if((images = elem.find('img[src]:not([height]):not([width])')).length === 0) { return imageLoad(); }

			// Apply timer to each image to poll for dimensions
			images.each(function(i, elem) {
				// Skip if the src is already present
				if(srcs[elem.src] !== undefined) { return; }

				// Keep track of how many times we poll for image dimensions.
				// If it doesn't return in a reasonable amount of time, it's better
				// to display the tooltip, rather than hold up the queue.
				var iterations = 0, maxIterations = 3;

				(function timer(){
					// When the dimensions are found, remove the image from the queue
					if(elem.height || elem.width || (iterations > maxIterations)) { return imageLoad(elem); }

					// Increase iterations and restart timer
					iterations += 1;
					self.timers.img[elem.src] = setTimeout(timer, 700);
				}());

				// Also apply regular load/error event handlers
				$(elem).bind('error'+namespace+' load'+namespace, function(){ imageLoad(this); });

				// Store the src and element in our object
				srcs[elem.src] = elem;
			});
		}

		/*
		* If we're still rendering... insert into 'fx' queue our image dimension
		* checker which will halt the showing of the tooltip until image dimensions
		* can be detected properly.
		*/
		if(self.rendered < 0) { tooltip.queue('fx', detectImages); }

		// We're fully rendered, so reset isDrawing flag and proceed without queue delay
		else { isDrawing = 0; detectImages($.noop); }

		return self;
	}

	function assignEvents()
	{
		var posOptions = options.position,
			targets = {
				show: options.show.target,
				hide: options.hide.target,
				viewport: $(posOptions.viewport),
				document: $(document),
				body: $(document.body),
				window: $(window)
			},
			events = {
				show: $.trim('' + options.show.event).split(' '),
				hide: $.trim('' + options.hide.event).split(' ')
			},
			IE6 = $.browser.msie && parseInt($.browser.version, 10) === 6;

		// Define show event method
		function showMethod(event)
		{
			if(tooltip.hasClass(disabled)) { return FALSE; }

			// Clear hide timers
			clearTimeout(self.timers.show);
			clearTimeout(self.timers.hide);

			// Start show timer
			var callback = function(){ self.toggle(TRUE, event); };
			if(options.show.delay > 0) {
				self.timers.show = setTimeout(callback, options.show.delay);
			}
			else{ callback(); }
		}

		// Define hide method
		function hideMethod(event)
		{
			if(tooltip.hasClass(disabled) || isPositioning || isDrawing) { return FALSE; }

			// Check if new target was actually the tooltip element
			var relatedTarget = $(event.relatedTarget || event.target),
				ontoTooltip = relatedTarget.closest(selector)[0] === tooltip[0],
				ontoTarget = relatedTarget[0] === targets.show[0];

			// Clear timers and stop animation queue
			clearTimeout(self.timers.show);
			clearTimeout(self.timers.hide);

			// Prevent hiding if tooltip is fixed and event target is the tooltip. Or if mouse positioning is enabled and cursor momentarily overlaps
			if((posOptions.target === 'mouse' && ontoTooltip) || (options.hide.fixed && ((/mouse(out|leave|move)/).test(event.type) && (ontoTooltip || ontoTarget)))) {
				try { event.preventDefault(); event.stopImmediatePropagation(); } catch(e) {} return;
			}

			// If tooltip has displayed, start hide timer
			if(options.hide.delay > 0) {
				self.timers.hide = setTimeout(function(){ self.hide(event); }, options.hide.delay);
			}
			else{ self.hide(event); }
		}

		// Define inactive method
		function inactiveMethod(event)
		{
			if(tooltip.hasClass(disabled)) { return FALSE; }

			// Clear timer
			clearTimeout(self.timers.inactive);
			self.timers.inactive = setTimeout(function(){ self.hide(event); }, options.hide.inactive);
		}

		function repositionMethod(event) {
			if(self.rendered && tooltip[0].offsetWidth > 0) { self.reposition(event); }
		}

		// On mouseenter/mouseleave...
		tooltip.bind('mouseenter'+namespace+' mouseleave'+namespace, function(event) {
			var state = event.type === 'mouseenter';

			// Focus the tooltip on mouseenter (z-index stacking)
			if(state) { self.focus(event); }

			// Add hover class
			tooltip.toggleClass(hoverClass, state);
		});

		// If using mouseout/mouseleave as a hide event...
		if(/mouse(out|leave)/i.test(options.hide.event)) {
			// Hide tooltips when leaving current window/frame (but not select/option elements)
			if(options.hide.leave === 'window') {
				targets.window.bind('mouseout'+namespace+' blur'+namespace, function(event) {
					if(!/select|option/.test(event.target.nodeName) && !event.relatedTarget) { self.hide(event); }
				});
			}
		}

		// Enable hide.fixed
		if(options.hide.fixed) {
			// Add tooltip as a hide target
			targets.hide = targets.hide.add(tooltip);

			// Clear hide timer on tooltip hover to prevent it from closing
			tooltip.bind('mouseover'+namespace, function() {
				if(!tooltip.hasClass(disabled)) { clearTimeout(self.timers.hide); }
			});
		}

		/*
		* Make sure hoverIntent functions properly by using mouseleave to clear show timer if
		* mouseenter/mouseout is used for show.event, even if it isn't in the users options.
		*/
		else if(/mouse(over|enter)/i.test(options.show.event)) {
			targets.hide.bind('mouseleave'+namespace, function(event) {
				clearTimeout(self.timers.show);
			});
		}

		// Hide tooltip on document mousedown if unfocus events are enabled
		if(('' + options.hide.event).indexOf('unfocus') > -1) {
			posOptions.container.closest('html').bind('mousedown'+namespace+' touchstart'+namespace, function(event) {
				var elem = $(event.target),
					enabled = self.rendered && !tooltip.hasClass(disabled) && tooltip[0].offsetWidth > 0,
					isAncestor = elem.parents(selector).filter(tooltip[0]).length > 0;

				if(elem[0] !== target[0] && elem[0] !== tooltip[0] && !isAncestor &&
					!target.has(elem[0]).length && !elem.attr('disabled')
				) {
					self.hide(event);
				}
			});
		}

		// Check if the tooltip hides when inactive
		if('number' === typeof options.hide.inactive) {
			// Bind inactive method to target as a custom event
			targets.show.bind('qtip-'+id+'-inactive', inactiveMethod);

			// Define events which reset the 'inactive' event handler
			$.each(QTIP.inactiveEvents, function(index, type){
				targets.hide.add(elements.tooltip).bind(type+namespace+'-inactive', inactiveMethod);
			});
		}

		// Apply hide events
		$.each(events.hide, function(index, type) {
			var showIndex = $.inArray(type, events.show),
					targetHide = $(targets.hide);

			// Both events and targets are identical, apply events using a toggle
			if((showIndex > -1 && targetHide.add(targets.show).length === targetHide.length) || type === 'unfocus')
			{
				targets.show.bind(type+namespace, function(event) {
					if(tooltip[0].offsetWidth > 0) { hideMethod(event); }
					else { showMethod(event); }
				});

				// Don't bind the event again
				delete events.show[ showIndex ];
			}

			// Events are not identical, bind normally
			else { targets.hide.bind(type+namespace, hideMethod); }
		});

		// Apply show events
		$.each(events.show, function(index, type) {
			targets.show.bind(type+namespace, showMethod);
		});

		// Check if the tooltip hides when mouse is moved a certain distance
		if('number' === typeof options.hide.distance) {
			// Bind mousemove to target to detect distance difference
			targets.show.add(tooltip).bind('mousemove'+namespace, function(event) {
				var origin = cache.origin || {},
					limit = options.hide.distance,
					abs = Math.abs;

				// Check if the movement has gone beyond the limit, and hide it if so
				if(abs(event.pageX - origin.pageX) >= limit || abs(event.pageY - origin.pageY) >= limit) {
					self.hide(event);
				}
			});
		}

		// Mouse positioning events
		if(posOptions.target === 'mouse') {
			// Cache mousemove coords on show targets
			targets.show.bind('mousemove'+namespace, function(event) {
				MOUSE = { pageX: event.pageX, pageY: event.pageY, type: 'mousemove' };
			});

			// If mouse adjustment is on...
			if(posOptions.adjust.mouse) {
				// Apply a mouseleave event so we don't get problems with overlapping
				if(options.hide.event) {
					// Hide when we leave the tooltip and not onto the show target
					tooltip.bind('mouseleave'+namespace, function(event) {
						if((event.relatedTarget || event.target) !== targets.show[0]) { self.hide(event); }
					});

					// Track if we're on the target or not
					elements.target.bind('mouseenter'+namespace+' mouseleave'+namespace, function(event) {
						cache.onTarget = event.type === 'mouseenter';
					});
				}

				// Update tooltip position on mousemove
				targets.document.bind('mousemove'+namespace, function(event) {
					// Update the tooltip position only if the tooltip is visible and adjustment is enabled
					if(self.rendered && cache.onTarget && !tooltip.hasClass(disabled) && tooltip[0].offsetWidth > 0) {
						self.reposition(event || MOUSE);
					}
				});
			}
		}

		// Adjust positions of the tooltip on window resize if enabled
		if(posOptions.adjust.resize || targets.viewport.length) {
			($.event.special.resize ? targets.viewport : targets.window).bind('resize'+namespace, repositionMethod);
		}

		// Adjust tooltip position on scroll if screen adjustment is enabled
		if(targets.viewport.length || (IE6 && tooltip.css('position') === 'fixed')) {
			targets.viewport.bind('scroll'+namespace, repositionMethod);
		}
	}

	function unassignEvents()
	{
		var targets = [
				options.show.target[0],
				options.hide.target[0],
				self.rendered && elements.tooltip[0],
				options.position.container[0],
				options.position.viewport[0],
				options.position.container.closest('html')[0], // unfocus
				window,
				document
			];

		// Check if tooltip is rendered
		if(self.rendered) {
			$([]).pushStack( $.grep(targets, function(i){ return typeof i === 'object'; }) ).unbind(namespace);
		}

		// Tooltip isn't yet rendered, remove render event
		else { options.show.target.unbind(namespace+'-create'); }
	}

	// Setup builtin .set() option checks
	self.checks.builtin = {
		// Core checks
		'^id$': function(obj, o, v) {
			var id = v === TRUE ? QTIP.nextid : v,
				tooltipID = uitooltip + '-' + id;

			if(id !== FALSE && id.length > 0 && !$('#'+tooltipID).length) {
				tooltip[0].id = tooltipID;
				elements.content[0].id = tooltipID + '-content';
				elements.title[0].id = tooltipID + '-title';
			}
		},

		// Content checks
		'^content.text$': function(obj, o, v){ updateContent(v); },
		'^content.title.text$': function(obj, o, v) {
			// Remove title if content is null
			if(!v) { return removeTitle(); }

			// If title isn't already created, create it now and update
			if(!elements.title && v) { createTitle(); }
			updateTitle(v);
		},
		'^content.title.button$': function(obj, o, v){ updateButton(v); },

		// Position checks
		'^position.(my|at)$': function(obj, o, v){
			// Parse new corner value into Corner objecct
			if('string' === typeof v) {
				obj[o] = new PLUGINS.Corner(v);
			}
		},
		'^position.container$': function(obj, o, v){
			if(self.rendered) { tooltip.appendTo(v); }
		},

		// Show checks
		'^show.ready$': function() {
			if(!self.rendered) { self.render(1); }
			else { self.toggle(TRUE); }
		},

		// Style checks
		'^style.classes$': function(obj, o, v) {
			tooltip.attr('class', uitooltip + ' qtip ' + v);
		},
		'^style.width|height': function(obj, o, v) {
			tooltip.css(o, v);
		},
		'^style.widget|content.title': setWidget,

		// Events check
		'^events.(render|show|move|hide|focus|blur)$': function(obj, o, v) {
			tooltip[($.isFunction(v) ? '' : 'un') + 'bind']('tooltip'+o, v);
		},

		// Properties which require event reassignment
		'^(show|hide|position).(event|target|fixed|inactive|leave|distance|viewport|adjust)': function() {
			var posOptions = options.position;

			// Set tracking flag
			tooltip.attr('tracking', posOptions.target === 'mouse' && posOptions.adjust.mouse);

			// Reassign events
			unassignEvents(); assignEvents();
		}
	};

	$.extend(self, {
		/*
		* Psuedo-private API methods
		*/
		_triggerEvent: function(type, args, event)
		{
			var callback = $.Event('tooltip'+type);
			callback.originalEvent = (event ? $.extend({}, event) : NULL) || cache.event || NULL;
			tooltip.trigger(callback, [self].concat(args || []));

			return !callback.isDefaultPrevented();
		},

		/*
		* Public API methods
		*/
		render: function(show)
		{
			if(self.rendered) { return self; } // If tooltip has already been rendered, exit

			var text = options.content.text,
				title = options.content.title.text,
				posOptions = options.position;

			// Add ARIA attributes to target
			$.attr(target[0], 'aria-describedby', tooltipID);

			// Create tooltip element
			tooltip = elements.tooltip = $('<div/>', {
					'id': tooltipID,
					'class': uitooltip + ' qtip ' + defaultClass + ' ' + options.style.classes + ' '+ uitooltip + '-pos-' + options.position.my.abbrev(),
					'width': options.style.width || '',
					'height': options.style.height || '',
					'tracking': posOptions.target === 'mouse' && posOptions.adjust.mouse,

					/* ARIA specific attributes */
					'role': 'alert',
					'aria-live': 'polite',
					'aria-atomic': FALSE,
					'aria-describedby': tooltipID + '-content',
					'aria-hidden': TRUE
				})
				.toggleClass(disabled, cache.disabled)
				.data('qtip', self)
				.appendTo(options.position.container)
				.append(
					// Create content element
					elements.content = $('<div />', {
						'class': uitooltip + '-content',
						'id': tooltipID + '-content',
						'aria-atomic': TRUE
					})
				);

			// Set rendered flag and prevent redundant reposition calls for now
			self.rendered = -1;
			isPositioning = 1;

			// Create title...
			if(title) {
				createTitle();

				// Update title only if its not a callback (called in toggle if so)
				if(!$.isFunction(title)) { updateTitle(title, FALSE); }
			}

			// Set proper rendered flag and update content if not a callback function (called in toggle)
			if(!$.isFunction(text)) { updateContent(text, FALSE); }
			self.rendered = TRUE;

			// Setup widget classes
			setWidget();

			// Assign passed event callbacks (before plugins!)
			$.each(options.events, function(name, callback) {
				if($.isFunction(callback)) {
					tooltip.bind(name === 'toggle' ? 'tooltipshow tooltiphide' : 'tooltip'+name, callback);
				}
			});

			// Initialize 'render' plugins
			$.each(PLUGINS, function() {
				if(this.initialize === 'render') { this(self); }
			});

			// Assign events
			assignEvents();

			/* Queue this part of the render process in our fx queue so we can
			* load images before the tooltip renders fully.
			*
			* See: updateContent method
			*/
			tooltip.queue('fx', function(next) {
				// tooltiprender event
				self._triggerEvent('render');

				// Reset flags
				isPositioning = 0;

				// Show tooltip if needed
				if(options.show.ready || show) {
					self.toggle(TRUE, cache.event, FALSE);
				}

				next(); // Move on to next method in queue
			});

			return self;
		},

		get: function(notation)
		{
			var result, o;

			switch(notation.toLowerCase())
			{
				case 'dimensions':
					result = {
						height: tooltip.outerHeight(FALSE),
						width: tooltip.outerWidth(FALSE)
					};
				break;

				case 'offset':
					result = PLUGINS.offset(tooltip, options.position.container);
				break;

				default:
					o = convertNotation(notation.toLowerCase());
					result = o[0][ o[1] ];
					result = result.precedance ? result.string() : result;
				break;
			}

			return result;
		},

		set: function(option, value)
		{
			var rmove = /^position\.(my|at|adjust|target|container)|style|content|show\.ready/i,
				rdraw = /^content\.(title|attr)|style/i,
				reposition = FALSE,
				checks = self.checks,
				name;

			function callback(notation, args) {
				var category, rule, match;

				for(category in checks) {
					for(rule in checks[category]) {
						if(match = (new RegExp(rule, 'i')).exec(notation)) {
							args.push(match);
							checks[category][rule].apply(self, args);
						}
					}
				}
			}

			// Convert singular option/value pair into object form
			if('string' === typeof option) {
				name = option; option = {}; option[name] = value;
			}
			else { option = $.extend(TRUE, {}, option); }

			// Set all of the defined options to their new values
			$.each(option, function(notation, value) {
				var obj = convertNotation( notation.toLowerCase() ), previous;

				// Set new obj value
				previous = obj[0][ obj[1] ];
				obj[0][ obj[1] ] = 'object' === typeof value && value.nodeType ? $(value) : value;

				// Set the new params for the callback
				option[notation] = [obj[0], obj[1], value, previous];

				// Also check if we need to reposition
				reposition = rmove.test(notation) || reposition;
			});

			// Re-sanitize options
			sanitizeOptions(options);

			/*
			* Execute any valid callbacks for the set options
			* Also set isPositioning/isDrawing so we don't get loads of redundant repositioning calls.
			*/
			isPositioning = 1; $.each(option, callback); isPositioning = 0;

			// Update position if needed
			if(self.rendered && tooltip[0].offsetWidth > 0 && reposition) {
				self.reposition( options.position.target === 'mouse' ? NULL : cache.event );
			}

			return self;
		},

		toggle: function(state, event)
		{
			// Try to prevent flickering when tooltip overlaps show element
			if(event) {
				if((/over|enter/).test(event.type) && (/out|leave/).test(cache.event.type) &&
					options.show.target.add(event.target).length === options.show.target.length &&
					tooltip.has(event.relatedTarget).length) {
					return self;
				}

				// Cache event
				cache.event = $.extend({}, event);
			}

			// Render the tooltip if showing and it isn't already
			if(!self.rendered) { return state ? self.render(1) : self; }

			var type = state ? 'show' : 'hide',
				opts = options[type],
				otherOpts = options[ !state ? 'show' : 'hide' ],
				posOptions = options.position,
				contentOptions = options.content,
				visible = tooltip[0].offsetWidth > 0,
				animate = state || opts.target.length === 1,
				sameTarget = !event || opts.target.length < 2 || cache.target[0] === event.target,
				showEvent, delay;

			// Detect state if valid one isn't provided
			if((typeof state).search('boolean|number')) { state = !visible; }

			// Return if element is already in correct state
			if(!tooltip.is(':animated') && visible === state && sameTarget) { return self; }

			// tooltipshow/tooltiphide events
			if(!self._triggerEvent(type, [90])) { return self; }

			// Set ARIA hidden status attribute
			$.attr(tooltip[0], 'aria-hidden', !!!state);

			// Execute state specific properties
			if(state) {
				// Store show origin coordinates
				cache.origin = $.extend({}, MOUSE);

				// Focus the tooltip
				self.focus(event);

				// Update tooltip content & title if it's a dynamic function
				if($.isFunction(contentOptions.text)) { updateContent(contentOptions.text, FALSE); }
				if($.isFunction(contentOptions.title.text)) { updateTitle(contentOptions.title.text, FALSE); }

				// Cache mousemove events for positioning purposes (if not already tracking)
				if(!trackingBound && posOptions.target === 'mouse' && posOptions.adjust.mouse) {
					$(document).bind('mousemove.qtip', function(event) {
						MOUSE = { pageX: event.pageX, pageY: event.pageY, type: 'mousemove' };
					});
					trackingBound = TRUE;
				}

				// Update the tooltip position
				self.reposition(event, arguments[2]);

				// Hide other tooltips if tooltip is solo
				if(!!opts.solo) {
					$(selector, opts.solo).not(tooltip).qtip('hide', $.Event('tooltipsolo'));
				}
			}
			else {
				// Clear show timer if we're hiding
				clearTimeout(self.timers.show);

				// Remove cached origin on hide
				delete cache.origin;

				// Remove mouse tracking event if not needed (all tracking qTips are hidden)
				if(trackingBound && !$(selector+'[tracking="true"]:visible', opts.solo).not(tooltip).length) {
					$(document).unbind('mousemove.qtip');
					trackingBound = FALSE;
				}

				// Blur the tooltip
				self.blur(event);
			}

			// Define post-animation, state specific properties
			function after() {
				if(state) {
					// Prevent antialias from disappearing in IE by removing filter
					if($.browser.msie) { tooltip[0].style.removeAttribute('filter'); }

					// Remove overflow setting to prevent tip bugs
					tooltip.css('overflow', '');

					// Autofocus elements if enabled
					if('string' === typeof opts.autofocus) {
						$(opts.autofocus, tooltip).focus();
					}

					// If set, hide tooltip when inactive for delay period
					opts.target.trigger('qtip-'+id+'-inactive');
				}
				else {
					// Reset CSS states
					tooltip.css({
						display: '',
						visibility: '',
						opacity: '',
						left: '',
						top: ''
					});
				}

				// tooltipvisible/tooltiphidden events
				self._triggerEvent(state ? 'visible' : 'hidden');
			}

			// If no effect type is supplied, use a simple toggle
			if(opts.effect === FALSE || animate === FALSE) {
				tooltip[ type ]();
				after.call(tooltip);
			}

			// Use custom function if provided
			else if($.isFunction(opts.effect)) {
				tooltip.stop(1, 1);
				opts.effect.call(tooltip, self);
				tooltip.queue('fx', function(n){ after(); n(); });
			}

			// Use basic fade function by default
			else { tooltip.fadeTo(90, state ? 1 : 0, after); }

			// If inactive hide method is set, active it
			if(state) { opts.target.trigger('qtip-'+id+'-inactive'); }

			return self;
		},

		show: function(event){ return self.toggle(TRUE, event); },

		hide: function(event){ return self.toggle(FALSE, event); },

		focus: function(event)
		{
			if(!self.rendered) { return self; }

			var qtips = $(selector),
				curIndex = parseInt(tooltip[0].style.zIndex, 10),
				newIndex = QTIP.zindex + qtips.length,
				cachedEvent = $.extend({}, event),
				focusedElem;

			// Only update the z-index if it has changed and tooltip is not already focused
			if(!tooltip.hasClass(focusClass))
			{
				// tooltipfocus event
				if(self._triggerEvent('focus', [newIndex], cachedEvent)) {
					// Only update z-index's if they've changed
					if(curIndex !== newIndex) {
						// Reduce our z-index's and keep them properly ordered
						qtips.each(function() {
							if(this.style.zIndex > curIndex) {
								this.style.zIndex = this.style.zIndex - 1;
							}
						});

						// Fire blur event for focused tooltip
						qtips.filter('.' + focusClass).qtip('blur', cachedEvent);
					}

					// Set the new z-index
					tooltip.addClass(focusClass)[0].style.zIndex = newIndex;
				}
			}

			return self;
		},

		blur: function(event) {
			// Set focused status to FALSE
			tooltip.removeClass(focusClass);

			// tooltipblur event
			self._triggerEvent('blur', [tooltip.css('zIndex')], event);

			return self;
		},

		reposition: function(event, effect)
		{
			if(!self.rendered || isPositioning) { return self; }

			// Set positioning flag
			isPositioning = 1;

			var target = options.position.target,
				posOptions = options.position,
				my = posOptions.my,
				at = posOptions.at,
				adjust = posOptions.adjust,
				method = adjust.method.split(' '),
				elemWidth = tooltip.outerWidth(FALSE),
				elemHeight = tooltip.outerHeight(FALSE),
				targetWidth = 0,
				targetHeight = 0,
				fixed = tooltip.css('position') === 'fixed',
				viewport = posOptions.viewport,
				position = { left: 0, top: 0 },
				container = posOptions.container,
				visible = tooltip[0].offsetWidth > 0,
				adjusted, offset, win;

			// Check if absolute position was passed
			if($.isArray(target) && target.length === 2) {
				// Force left top and set position
				at = { x: LEFT, y: TOP };
				position = { left: target[0], top: target[1] };
			}

			// Check if mouse was the target
			else if(target === 'mouse' && ((event && event.pageX) || cache.event.pageX)) {
				// Force left top to allow flipping
				at = { x: LEFT, y: TOP };

				// Use cached event if one isn't available for positioning
				event = MOUSE && MOUSE.pageX && (adjust.mouse || !event || !event.pageX) ? { pageX: MOUSE.pageX, pageY: MOUSE.pageY } :
					(event && (event.type === 'resize' || event.type === 'scroll') ? cache.event :
					event && event.pageX && event.type === 'mousemove' ? event :
					!adjust.mouse && cache.origin && cache.origin.pageX && options.show.distance ? cache.origin :
					event) || event || cache.event || MOUSE || {};

				// Use event coordinates for position
				position = { top: event.pageY, left: event.pageX };
			}

			// Target wasn't mouse or absolute...
			else {
				// Check if event targetting is being used
				if(target === 'event' && event && event.target && event.type !== 'scroll' && event.type !== 'resize') {
					cache.target = $(event.target);
				}
				else if(target !== 'event'){
					cache.target = $(target.jquery ? target : elements.target);
				}
				target = cache.target;

				// Parse the target into a jQuery object and make sure there's an element present
				target = $(target).eq(0);
				if(target.length === 0) { return self; }

				// Check if window or document is the target
				else if(target[0] === document || target[0] === window) {
					targetWidth = PLUGINS.iOS ? window.innerWidth : target.width();
					targetHeight = PLUGINS.iOS ? window.innerHeight : target.height();

					if(target[0] === window) {
						position = {
							top: (viewport || target).scrollTop(),
							left: (viewport || target).scrollLeft()
						};
					}
				}

				// Use Imagemap/SVG plugins if needed
				else if(PLUGINS.imagemap && target.is('area')) {
					adjusted = PLUGINS.imagemap(self, target, at, PLUGINS.viewport ? method : FALSE);
				}
				else if(PLUGINS.svg && typeof target[0].xmlbase === 'string') {
					adjusted = PLUGINS.svg(self, target, at, PLUGINS.viewport ? method : FALSE);
				}

				else {
					targetWidth = target.outerWidth(FALSE);
					targetHeight = target.outerHeight(FALSE);

					position = PLUGINS.offset(target, container);
				}

				// Parse returned plugin values into proper variables
				if(adjusted) {
					targetWidth = adjusted.width;
					targetHeight = adjusted.height;
					offset = adjusted.offset;
					position = adjusted.position;
				}

				// Adjust for position.fixed tooltips (and also iOS scroll bug in v3.2-4.0 & v4.3-4.3.2)
				if((PLUGINS.iOS > 3.1 && PLUGINS.iOS < 4.1) ||
					(PLUGINS.iOS >= 4.3 && PLUGINS.iOS < 4.33) ||
					(!PLUGINS.iOS && fixed)
				){
					win = $(window);
					position.left -= win.scrollLeft();
					position.top -= win.scrollTop();
				}

				// Adjust position relative to target
				position.left += at.x === RIGHT ? targetWidth : at.x === CENTER ? targetWidth / 2 : 0;
				position.top += at.y === BOTTOM ? targetHeight : at.y === CENTER ? targetHeight / 2 : 0;
			}

			// Adjust position relative to tooltip
			position.left += adjust.x + (my.x === RIGHT ? -elemWidth : my.x === CENTER ? -elemWidth / 2 : 0);
			position.top += adjust.y + (my.y === BOTTOM ? -elemHeight : my.y === CENTER ? -elemHeight / 2 : 0);

			// Use viewport adjustment plugin if enabled
			if(PLUGINS.viewport) {
				position.adjusted = PLUGINS.viewport(
					self, position, posOptions, targetWidth, targetHeight, elemWidth, elemHeight
				);

				// Apply offsets supplied by positioning plugin (if used)
				if(offset && position.adjusted.left) { position.left += offset.left; }
				if(offset && position.adjusted.top) {  position.top += offset.top; }
			}

			// Viewport adjustment is disabled, set values to zero
			else { position.adjusted = { left: 0, top: 0 }; }

			// tooltipmove event
			if(!self._triggerEvent('move', [position, viewport.elem || viewport], event)) { return self; }
			delete position.adjusted;

			// If effect is disabled, target it mouse, no animation is defined or positioning gives NaN out, set CSS directly
			if(effect === FALSE || !visible || isNaN(position.left) || isNaN(position.top) || target === 'mouse' || !$.isFunction(posOptions.effect)) {
				tooltip.css(position);
			}

			// Use custom function if provided
			else if($.isFunction(posOptions.effect)) {
				posOptions.effect.call(tooltip, self, $.extend({}, position));
				tooltip.queue(function(next) {
					// Reset attributes to avoid cross-browser rendering bugs
					$(this).css({ opacity: '', height: '' });
					if($.browser.msie) { this.style.removeAttribute('filter'); }

					next();
				});
			}

			// Set positioning flagwtf
			isPositioning = 0;

			return self;
		},

		disable: function(state)
		{
			if('boolean' !== typeof state) {
				state = !(tooltip.hasClass(disabled) || cache.disabled);
			}

			if(self.rendered) {
				tooltip.toggleClass(disabled, state);
				$.attr(tooltip[0], 'aria-disabled', state);
			}
			else {
				cache.disabled = !!state;
			}

			return self;
		},

		enable: function() { return self.disable(FALSE); },

		destroy: function()
		{
			var t = target[0],
				title = $.attr(t, oldtitle),
				elemAPI = target.data('qtip');

			// Set flag the signify destroy is taking place to plugins
			self.destroyed = TRUE;

			// Destroy tooltip and  any associated plugins if rendered
			if(self.rendered) {
				tooltip.stop(1,0).remove();

				$.each(self.plugins, function() {
					if(this.destroy) { this.destroy(); }
				});
			}

			// Clear timers and remove bound events
			clearTimeout(self.timers.show);
			clearTimeout(self.timers.hide);
			unassignEvents();

			// If the API if actually this qTip API...
			if(!elemAPI || self === elemAPI) {
				// Remove api object
				$.removeData(t, 'qtip');

				// Reset old title attribute if removed
				if(options.suppress && title) {
					$.attr(t, 'title', title);
					target.removeAttr(oldtitle);
				}

				// Remove ARIA attributes
				target.removeAttr('aria-describedby');
			}

			// Remove qTip events associated with this API
			target.unbind('.qtip-'+id);

			// Remove ID from sued id object
			delete usedIDs[self.id];

			return target;
		}
	});
}

// Initialization method
function init(id, opts)
{
	var obj, posOptions, attr, config, title,

	// Setup element references
	elem = $(this),
	docBody = $(document.body),

	// Use document body instead of document element if needed
	newTarget = this === document ? docBody : elem,

	// Grab metadata from element if plugin is present
	metadata = (elem.metadata) ? elem.metadata(opts.metadata) : NULL,

	// If metadata type if HTML5, grab 'name' from the object instead, or use the regular data object otherwise
	metadata5 = opts.metadata.type === 'html5' && metadata ? metadata[opts.metadata.name] : NULL,

	// Grab data from metadata.name (or data-qtipopts as fallback) using .data() method,
	html5 = elem.data(opts.metadata.name || 'qtipopts');

	// If we don't get an object returned attempt to parse it manualyl without parseJSON
	try { html5 = typeof html5 === 'string' ? $.parseJSON(html5) : html5; } catch(e) {}

	// Merge in and sanitize metadata
	config = $.extend(TRUE, {}, QTIP.defaults, opts,
		typeof html5 === 'object' ? sanitizeOptions(html5) : NULL,
		sanitizeOptions(metadata5 || metadata));

	// Re-grab our positioning options now we've merged our metadata and set id to passed value
	posOptions = config.position;
	config.id = id;

	// Setup missing content if none is detected
	if('boolean' === typeof config.content.text) {
		attr = elem.attr(config.content.attr);

		// Grab from supplied attribute if available
		if(config.content.attr !== FALSE && attr) { config.content.text = attr; }

		// No valid content was found, abort render
		else { return FALSE; }
	}

	// Setup target options
	if(!posOptions.container.length) { posOptions.container = docBody; }
	if(posOptions.target === FALSE) { posOptions.target = newTarget; }
	if(config.show.target === FALSE) { config.show.target = newTarget; }
	if(config.show.solo === TRUE) { config.show.solo = posOptions.container.closest('body'); }
	if(config.hide.target === FALSE) { config.hide.target = newTarget; }
	if(config.position.viewport === TRUE) { config.position.viewport = posOptions.container; }

	// Ensure we only use a single container
	posOptions.container = posOptions.container.eq(0);

	// Convert position corner values into x and y strings
	posOptions.at = new PLUGINS.Corner(posOptions.at);
	posOptions.my = new PLUGINS.Corner(posOptions.my);

	// Destroy previous tooltip if overwrite is enabled, or skip element if not
	if($.data(this, 'qtip')) {
		if(config.overwrite) {
			elem.qtip('destroy');
		}
		else if(config.overwrite === FALSE) {
			return FALSE;
		}
	}

	// Remove title attribute and store it if present
	if(config.suppress && (title = $.attr(this, 'title'))) {
		// Final attr call fixes event delegatiom and IE default tooltip showing problem
		$(this).removeAttr('title').attr(oldtitle, title).attr('title', '');
	}

	// Initialize the tooltip and add API reference
	obj = new QTip(elem, config, id, !!attr);
	$.data(this, 'qtip', obj);

	// Catch remove/removeqtip events on target element to destroy redundant tooltip
	elem.bind('remove.qtip-'+id+' removeqtip.qtip-'+id, function(){ obj.destroy(); });

	return obj;
}

// jQuery $.fn extension method
QTIP = $.fn.qtip = function(options, notation, newValue)
{
	var command = ('' + options).toLowerCase(), // Parse command
		returned = NULL,
		args = $.makeArray(arguments).slice(1),
		event = args[args.length - 1],
		opts = this[0] ? $.data(this[0], 'qtip') : NULL;

	// Check for API request
	if((!arguments.length && opts) || command === 'api') {
		return opts;
	}

	// Execute API command if present
	else if('string' === typeof options)
	{
		this.each(function()
		{
			var api = $.data(this, 'qtip');
			if(!api) { return TRUE; }

			// Cache the event if possible
			if(event && event.timeStamp) { api.cache.event = event; }

			// Check for specific API commands
			if((command === 'option' || command === 'options') && notation) {
				if($.isPlainObject(notation) || newValue !== undefined) {
					api.set(notation, newValue);
				}
				else {
					returned = api.get(notation);
					return FALSE;
				}
			}

			// Execute API command
			else if(api[command]) {
				api[command].apply(api[command], args);
			}
		});

		return returned !== NULL ? returned : this;
	}

	// No API commands. validate provided options and setup qTips
	else if('object' === typeof options || !arguments.length)
	{
		opts = sanitizeOptions($.extend(TRUE, {}, options));

		// Bind the qTips
		return QTIP.bind.call(this, opts, event);
	}
};

// $.fn.qtip Bind method
QTIP.bind = function(opts, event)
{
	return this.each(function(i) {
		var options, targets, events, namespace, api, id;

		// Find next available ID, or use custom ID if provided
		id = $.isArray(opts.id) ? opts.id[i] : opts.id;
		id = !id || id === FALSE || id.length < 1 || usedIDs[id] ? QTIP.nextid++ : (usedIDs[id] = id);

		// Setup events namespace
		namespace = '.qtip-'+id+'-create';

		// Initialize the qTip and re-grab newly sanitized options
		api = init.call(this, id, opts);
		if(api === FALSE) { return TRUE; }
		options = api.options;

		// Initialize plugins
		$.each(PLUGINS, function() {
			if(this.initialize === 'initialize') { this(api); }
		});

		// Determine hide and show targets
		targets = { show: options.show.target, hide: options.hide.target };
		events = {
			show: $.trim('' + options.show.event).replace(/ /g, namespace+' ') + namespace,
			hide: $.trim('' + options.hide.event).replace(/ /g, namespace+' ') + namespace
		};

		/*
		* Make sure hoverIntent functions properly by using mouseleave as a hide event if
		* mouseenter/mouseout is used for show.event, even if it isn't in the users options.
		*/
		if(/mouse(over|enter)/i.test(events.show) && !/mouse(out|leave)/i.test(events.hide)) {
			events.hide += ' mouseleave' + namespace;
		}

		/*
		* Also make sure initial mouse targetting works correctly by caching mousemove coords
		* on show targets before the tooltip has rendered.
		*
		* Also set onTarget when triggered to keep mouse tracking working
		*/
		targets.show.bind('mousemove'+namespace, function(event) {
			MOUSE = { pageX: event.pageX, pageY: event.pageY, type: 'mousemove' };
			api.cache.onTarget = TRUE;
		});

		// Define hoverIntent function
		function hoverIntent(event) {
			function render() {
				// Cache mouse coords,render and render the tooltip
				api.render(typeof event === 'object' || options.show.ready);

				// Unbind show and hide events
				targets.show.add(targets.hide).unbind(namespace);
			}

			// Only continue if tooltip isn't disabled
			if(api.cache.disabled) { return FALSE; }

			// Cache the event data
			api.cache.event = $.extend({}, event);
			api.cache.target = event ? $(event.target) : [undefined];

			// Start the event sequence
			if(options.show.delay > 0) {
				clearTimeout(api.timers.show);
				api.timers.show = setTimeout(render, options.show.delay);
				if(events.show !== events.hide) {
					targets.hide.bind(events.hide, function() { clearTimeout(api.timers.show); });
				}
			}
			else { render(); }
		}

		// Bind show events to target
		targets.show.bind(events.show, hoverIntent);

		// Prerendering is enabled, create tooltip now
		if(options.show.ready || options.prerender) { hoverIntent(event); }
	});
};

// Setup base plugins
PLUGINS = QTIP.plugins = {
	// Corner object parser
	Corner: function(corner) {
		corner = ('' + corner).replace(/([A-Z])/, ' $1').replace(/middle/gi, CENTER).toLowerCase();
		this.x = (corner.match(/left|right/i) || corner.match(/center/) || ['inherit'])[0].toLowerCase();
		this.y = (corner.match(/top|bottom|center/i) || ['inherit'])[0].toLowerCase();

		var f = corner.charAt(0); this.precedance = (f === 't' || f === 'b' ? Y : X);

		this.string = function() { return this.precedance === Y ? this.y+this.x : this.x+this.y; };
		this.abbrev = function() {
			var x = this.x.substr(0,1), y = this.y.substr(0,1);
			return x === y ? x : this.precedance === Y ? y + x : x + y;
		};

		this.invertx = function(center) { this.x = this.x === LEFT ? RIGHT : this.x === RIGHT ? LEFT : center || this.x; };
		this.inverty = function(center) { this.y = this.y === TOP ? BOTTOM : this.y === BOTTOM ? TOP : center || this.y; };

		this.clone = function() {
			return {
				x: this.x, y: this.y, precedance: this.precedance,
				string: this.string, abbrev: this.abbrev, clone: this.clone,
				invertx: this.invertx, inverty: this.inverty
			};
		};
	},

	// Custom (more correct for qTip!) offset calculator
	offset: function(elem, container) {
		var pos = elem.offset(),
			docBody = elem.closest('body')[0],
			parent = container, scrolled,
			coffset, overflow;

		function scroll(e, i) {
			pos.left += i * e.scrollLeft();
			pos.top += i * e.scrollTop();
		}

		if(parent) {
			// Compensate for non-static containers offset
			do {
				if(parent.css('position') !== 'static') {
					coffset = parent.position();

					// Account for element positioning, borders and margins
					pos.left -= coffset.left + (parseInt(parent.css('borderLeftWidth'), 10) || 0) + (parseInt(parent.css('marginLeft'), 10) || 0);
					pos.top -= coffset.top + (parseInt(parent.css('borderTopWidth'), 10) || 0) + (parseInt(parent.css('marginTop'), 10) || 0);

					// If this is the first parent element with an overflow of "scroll" or "auto", store it
					if(!scrolled && (overflow = parent.css('overflow')) !== 'hidden' && overflow !== 'visible') { scrolled = parent; }
				}
			}
			while((parent = $(parent[0].offsetParent)).length);

			// Compensate for containers scroll if it also has an offsetParent
			if(scrolled && scrolled[0] !== docBody) { scroll( scrolled, 1 ); }
		}

		return pos;
	},

	/*
	* iOS version detection
	*/
	iOS: parseFloat(
		('' + (/CPU.*OS ([0-9_]{1,5})|(CPU like).*AppleWebKit.*Mobile/i.exec(navigator.userAgent) || [0,''])[1])
		.replace('undefined', '3_2').replace('_', '.').replace('_', '')
	) || FALSE,

	/*
	* jQuery-specific $.fn overrides
	*/
	fn: {
		/* Allow other plugins to successfully retrieve the title of an element with a qTip applied */
		attr: function(attr, val) {
			if(this.length) {
				var self = this[0],
					title = 'title',
					api = $.data(self, 'qtip');

				if(attr === title && api && 'object' === typeof api && api.options.suppress) {
					if(arguments.length < 2) {
						return $.attr(self, oldtitle);
					}

					// If qTip is rendered and title was originally used as content, update it
					if(api && api.options.content.attr === title && api.cache.attr) {
						api.set('content.text', val);
					}

					// Use the regular attr method to set, then cache the result
					return this.attr(oldtitle, val);
				}
			}

			return $.fn['attr'+replaceSuffix].apply(this, arguments);
		},

		/* Allow clone to correctly retrieve cached title attributes */
		clone: function(keepData) {
			var titles = $([]), title = 'title',

			// Clone our element using the real clone method
			elems = $.fn['clone'+replaceSuffix].apply(this, arguments);

			// Grab all elements with an oldtitle set, and change it to regular title attribute, if keepData is false
			if(!keepData) {
				elems.filter('['+oldtitle+']').attr('title', function() {
					return $.attr(this, oldtitle);
				})
				.removeAttr(oldtitle);
			}

			return elems;
		}
	}
};

// Apply the fn overrides above
$.each(PLUGINS.fn, function(name, func) {
	if(!func || $.fn[name+replaceSuffix]) { return TRUE; }

	var old = $.fn[name+replaceSuffix] = $.fn[name];
	$.fn[name] = function() {
		return func.apply(this, arguments) || old.apply(this, arguments);
	};
});

/* Fire off 'removeqtip' handler in $.cleanData if jQuery UI not present (it already does similar).
 * This snippet is taken directly from jQuery UI source code found here:
 *     http://code.jquery.com/ui/jquery-ui-git.js
 */
if(!$.ui) {
	$['cleanData'+replaceSuffix] = $.cleanData;
	$.cleanData = function( elems ) {
		for(var i = 0, elem; (elem = elems[i]) !== undefined; i++) {
			try { $( elem ).triggerHandler('removeqtip'); }
			catch( e ) {}
		}
		$['cleanData'+replaceSuffix]( elems );
	};
}

// Set global qTip properties
QTIP.version = '@VERSION';
QTIP.nextid = 0;
QTIP.inactiveEvents = 'click dblclick mousedown mouseup mousemove mouseleave mouseenter'.split(' ');
QTIP.zindex = 15000;

// Define configuration defaults
QTIP.defaults = {
	prerender: FALSE,
	id: FALSE,
	overwrite: TRUE,
	suppress: TRUE,
	content: {
		text: TRUE,
		attr: 'title',
		title: {
			text: FALSE,
			button: FALSE
		}
	},
	position: {
		my: 'top left',
		at: 'bottom right',
		target: FALSE,
		container: FALSE,
		viewport: FALSE,
		adjust: {
			x: 0, y: 0,
			mouse: TRUE,
			resize: TRUE,
			method: 'flip flip'
		},
		effect: function(api, pos, viewport) {
			$(this).animate(pos, {
				duration: 200,
				queue: FALSE
			});
		}
	},
	show: {
		target: FALSE,
		event: 'mouseenter',
		effect: TRUE,
		delay: 90,
		solo: FALSE,
		ready: FALSE,
		autofocus: FALSE
	},
	hide: {
		target: FALSE,
		event: 'mouseleave',
		effect: TRUE,
		delay: 0,
		fixed: FALSE,
		inactive: FALSE,
		leave: 'window',
		distance: FALSE
	},
	style: {
		classes: '',
		widget: FALSE,
		width: FALSE,
		height: FALSE,
		def: TRUE
	},
	events: {
		render: NULL,
		move: NULL,
		show: NULL,
		hide: NULL,
		toggle: NULL,
		visible: NULL,
		hidden: NULL,
		focus: NULL,
		blur: NULL
	}
};


PLUGINS.svg = function(api, svg, corner, adjustMethod)
{
	var doc = $(document),
		elem = svg[0],
		result = {
			width: 0, height: 0,
			position: { top: 1e10, left: 1e10 }
		},
		box, mtx, root, point, tPoint;

	// Ascend the parentNode chain until we find an element with getBBox()
	while(!elem.getBBox) { elem = elem.parentNode; }

	// Check for a valid bounding box method
	if (elem.getBBox && elem.parentNode) {
		box = elem.getBBox();
		mtx = elem.getScreenCTM();
		root = elem.farthestViewportElement || elem;

		// Return if no method is found
		if(!root.createSVGPoint) { return result; }

		// Create our point var
		point = root.createSVGPoint();

		// Adjust top and left
		point.x = box.x;
		point.y = box.y;
		tPoint = point.matrixTransform(mtx);
		result.position.left = tPoint.x;
		result.position.top = tPoint.y;

		// Adjust width and height
		point.x += box.width;
		point.y += box.height;
		tPoint = point.matrixTransform(mtx);
		result.width = tPoint.x - result.position.left;
		result.height = tPoint.y - result.position.top;

		// Adjust by scroll offset
		result.position.left += doc.scrollLeft();
		result.position.top += doc.scrollTop();
	}

	return result;
};


function Ajax(api)
{
	var self = this,
		tooltip = api.elements.tooltip,
		opts = api.options.content.ajax,
		defaults = QTIP.defaults.content.ajax,
		namespace = '.qtip-ajax',
		rscript = /<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi,
		first = TRUE,
		stop = FALSE,
		xhr;

	api.checks.ajax = {
		'^content.ajax': function(obj, name, v) {
			// If content.ajax object was reset, set our local var
			if(name === 'ajax') { opts = v; }

			if(name === 'once') {
				self.init();
			}
			else if(opts && opts.url) {
				self.load();
			}
			else {
				tooltip.unbind(namespace);
			}
		}
	};

	$.extend(self, {
		init: function() {
			// Make sure ajax options are enabled and bind event
			if(opts && opts.url) {
				tooltip.unbind(namespace)[ opts.once ? 'one' : 'bind' ]('tooltipshow'+namespace, self.load);
			}

			return self;
		},

		load: function(event) {
			if(stop) {stop = FALSE; return; }

			var hasSelector = opts.url.lastIndexOf(' '),
				url = opts.url,
				selector,
				hideFirst = !opts.loading && first;

			// If loading option is disabled, prevent the tooltip showing until we've completed the request
			if(hideFirst) { try{ event.preventDefault(); } catch(e) {} }

			// Make sure default event hasn't been prevented
			else if(event && event.isDefaultPrevented()) { return self; }

			// Cancel old request
			if(xhr && xhr.abort) { xhr.abort(); }

			// Check if user delcared a content selector like in .load()
			if(hasSelector > -1) {
				selector = url.substr(hasSelector);
				url = url.substr(0, hasSelector);
			}

			// Define common after callback for both success/error handlers
			function after() {
				var complete;

				// Don't proceed if tooltip is destroyed
				if(api.destroyed) { return; }

				// Set first flag to false
				first = FALSE;

				// Re-display tip if loading and first time, and reset first flag
				if(hideFirst) { stop = TRUE; api.show(event.originalEvent); }

				// Call users complete method if it was defined
				if((complete = defaults.complete || opts.complete) && $.isFunction(complete)) {
					complete.apply(opts.context || api, arguments);
				}
			}

			// Define success handler
			function successHandler(content, status, jqXHR) {
				var success;

				// Don't proceed if tooltip is destroyed
				if(api.destroyed) { return; }

				// If URL contains a selector
				if(selector && 'string' === typeof content) {
					// Create a dummy div to hold the results and grab the selector element
					content = $('<div/>')
						// inject the contents of the document in, removing the scripts
						// to avoid any 'Permission Denied' errors in IE
						.append(content.replace(rscript, ""))

						// Locate the specified elements
						.find(selector);
				}

				// Call the success function if one is defined
				if((success = defaults.success || opts.success) && $.isFunction(success)) {
					success.call(opts.context || api, content, status, jqXHR);
				}

				// Otherwise set the content
				else { api.set('content.text', content); }
			}

			// Error handler
			function errorHandler(xhr, status, error) {
				if(api.destroyed || xhr.status === 0) { return; }
				api.set('content.text', status + ': ' + error);
			}

			// Setup $.ajax option object and process the request
			xhr = $.ajax(
				$.extend({
					error: defaults.error || errorHandler,
					context: api
				},
				opts, { url: url, success: successHandler, complete: after })
			);
		},

		destroy: function() {
			// Cancel ajax request if possible
			if(xhr && xhr.abort) { xhr.abort(); }

			// Set api.destroyed flag
			api.destroyed = TRUE;
		}
	});

	self.init();
}


PLUGINS.ajax = function(api)
{
	var self = api.plugins.ajax;

	return 'object' === typeof self ? self : (api.plugins.ajax = new Ajax(api));
};

PLUGINS.ajax.initialize = 'render';

// Setup plugin sanitization
PLUGINS.ajax.sanitize = function(options)
{
	var content = options.content, opts;
	if(content && 'ajax' in content) {
		opts = content.ajax;
		if(typeof opts !== 'object') { opts = options.content.ajax = { url: opts }; }
		if('boolean' !== typeof opts.once && opts.once) { opts.once = !!opts.once; }
	}
};

// Extend original api defaults
$.extend(TRUE, QTIP.defaults, {
	content: {
		ajax: {
			loading: TRUE,
			once: TRUE
		}
	}
});


// Tip coordinates calculator
function calculateTip(corner, width, height)
{
	var width2 = Math.ceil(width / 2), height2 = Math.ceil(height / 2),

	// Define tip coordinates in terms of height and width values
	tips = {
		bottomright:	[[0,0],				[width,height],		[width,0]],
		bottomleft:		[[0,0],				[width,0],				[0,height]],
		topright:		[[0,height],		[width,0],				[width,height]],
		topleft:			[[0,0],				[0,height],				[width,height]],
		topcenter:		[[0,height],		[width2,0],				[width,height]],
		bottomcenter:	[[0,0],				[width,0],				[width2,height]],
		rightcenter:	[[0,0],				[width,height2],		[0,height]],
		leftcenter:		[[width,0],			[width,height],		[0,height2]]
	};

	// Set common side shapes
	tips.lefttop = tips.bottomright; tips.righttop = tips.bottomleft;
	tips.leftbottom = tips.topright; tips.rightbottom = tips.topleft;

	return tips[ corner.string() ];
}


function Tip(qTip, command)
{
	var self = this,
		opts = qTip.options.style.tip,
		elems = qTip.elements,
		tooltip = elems.tooltip,
		cache = { top: 0, left: 0 },
		size = {
			width: opts.width,
			height: opts.height
		},
		color = { },
		border = opts.border || 0,
		namespace = '.qtip-tip',
		hasCanvas = !!($('<canvas />')[0] || {}).getContext,
		tiphtml;

	self.corner = NULL;
	self.mimic = NULL;
	self.border = border;
	self.offset = opts.offset;
	self.size = size;

	// Add new option checks for the plugin
	qTip.checks.tip = {
		'^position.my|style.tip.(corner|mimic|border)$': function() {
			// Make sure a tip can be drawn
			if(!self.init()) {
				self.destroy();
			}

			// Reposition the tooltip
			qTip.reposition();
		},
		'^style.tip.(height|width)$': function() {
			// Re-set dimensions and redraw the tip
			size = {
				width: opts.width,
				height: opts.height
			};
			self.create();
			self.update();

			// Reposition the tooltip
			qTip.reposition();
		},
		'^content.title.text|style.(classes|widget)$': function() {
			if(elems.tip && elems.tip.length) {
				self.update();
			}
		}
	};

	function whileVisible(callback) {
		var visible = tooltip.is(':visible');
		tooltip.show(); callback(); tooltip.toggle(visible);
	}

	function swapDimensions() {
		size.width = opts.height;
		size.height = opts.width;
	}

	function resetDimensions() {
		size.width = opts.width;
		size.height = opts.height;
	}

	function reposition(event, api, pos, viewport) {
		if(!elems.tip) { return; }

		var newCorner = self.corner.clone(),
			adjust = pos.adjusted,
			method = qTip.options.position.adjust.method.split(' '),
			horizontal = method[0],
			vertical = method[1] || method[0],
			shift = { left: FALSE, top: FALSE, x: 0, y: 0 },
			offset, css = {}, props;

		// If our tip position isn't fixed e.g. doesn't adjust with viewport...
		if(self.corner.fixed !== TRUE) {
			// Horizontal - Shift or flip method
			if(horizontal === SHIFT && newCorner.precedance === X && adjust.left && newCorner.y !== CENTER) {
				newCorner.precedance = newCorner.precedance === X ? Y : X;
			}
			else if(horizontal !== SHIFT && adjust.left){
				newCorner.x = newCorner.x === CENTER ? (adjust.left > 0 ? LEFT : RIGHT) : (newCorner.x === LEFT ? RIGHT : LEFT);
			}

			// Vertical - Shift or flip method
			if(vertical === SHIFT && newCorner.precedance === Y && adjust.top && newCorner.x !== CENTER) {
				newCorner.precedance = newCorner.precedance === Y ? X : Y;
			}
			else if(vertical !== SHIFT && adjust.top) {
				newCorner.y = newCorner.y === CENTER ? (adjust.top > 0 ? TOP : BOTTOM) : (newCorner.y === TOP ? BOTTOM : TOP);
			}

			// Update and redraw the tip if needed (check cached details of last drawn tip)
			if(newCorner.string() !== cache.corner.string() && (cache.top !== adjust.top || cache.left !== adjust.left)) {
				self.update(newCorner, FALSE);
			}
		}

		// Setup tip offset properties
		offset = self.position(newCorner, adjust);
		offset[ newCorner.x ] += parseWidth(newCorner, newCorner.x);
		offset[ newCorner.y ] += parseWidth(newCorner, newCorner.y);

		// Readjust offset object to make it left/top
		if(offset.right !== undefined) { offset.left = -offset.right; }
		if(offset.bottom !== undefined) { offset.top = -offset.bottom; }
		offset.user = Math.max(0, opts.offset);

		// Viewport "shift" specific adjustments
		if(shift.left = (horizontal === SHIFT && !!adjust.left)) {
			if(newCorner.x === CENTER) {
				css['margin-left'] = shift.x = offset['margin-left'] - adjust.left;
			}
			else {
				props = offset.right !== undefined ?
					[ adjust.left, -offset.left ] : [ -adjust.left, offset.left ];

				if( (shift.x = Math.max(props[0], props[1])) > props[0] ) {
					pos.left -= adjust.left;
					shift.left = FALSE;
				}

				css[ offset.right !== undefined ? RIGHT : LEFT ] = shift.x;
			}
		}
		if(shift.top = (vertical === SHIFT && !!adjust.top)) {
			if(newCorner.y === CENTER) {
				css['margin-top'] = shift.y = offset['margin-top'] - adjust.top;
			}
			else {
				props = offset.bottom !== undefined ?
					[ adjust.top, -offset.top ] : [ -adjust.top, offset.top ];

				if( (shift.y = Math.max(props[0], props[1])) > props[0] ) {
					pos.top -= adjust.top;
					shift.top = FALSE;
				}

				css[ offset.bottom !== undefined ? BOTTOM : TOP ] = shift.y;
			}
		}

		/*
		* If the tip is adjusted in both dimensions, or in a
		* direction that would cause it to be anywhere but the
		* outer border, hide it!
		*/
		elems.tip.css(css).toggle(
			!((shift.x && shift.y) || (newCorner.x === CENTER && shift.y) || (newCorner.y === CENTER && shift.x))
		);

		// Adjust position to accomodate tip dimensions
		pos.left -= offset.left.charAt ? offset.user : horizontal !== SHIFT || shift.top || !shift.left && !shift.top ? offset.left : 0;
		pos.top -= offset.top.charAt ? offset.user : vertical !== SHIFT || shift.left || !shift.left && !shift.top ? offset.top : 0;

		// Cache details
		cache.left = adjust.left; cache.top = adjust.top;
		cache.corner = newCorner.clone();
	}

	function parseCorner() {
		var corner = opts.corner,
			posOptions = qTip.options.position,
			at = posOptions.at,
			my = posOptions.my.string ? posOptions.my.string() : posOptions.my;

		// Detect corner and mimic properties
		if(corner === FALSE || (my === FALSE && at === FALSE)) {
			return FALSE;
		}
		else {
			if(corner === TRUE) {
				self.corner = new PLUGINS.Corner(my);
			}
			else if(!corner.string) {
				self.corner = new PLUGINS.Corner(corner);
				self.corner.fixed = TRUE;
			}
		}

		// Cache it
		cache.corner = new PLUGINS.Corner( self.corner.string() );

		return self.corner.string() !== 'centercenter';
	}

	/* border width calculator */
	function parseWidth(corner, side, use) {
		side = !side ? corner[corner.precedance] : side;

		var isTitleTop = elems.titlebar && corner.y === TOP,
			elem = isTitleTop ? elems.titlebar : tooltip,
			borderSide = 'border-' + side + '-width',
			css = function(elem) { return parseInt(elem.css(borderSide), 10); },
			val;

		// Grab the border-width value (make tooltip visible first)
		whileVisible(function() {
			val = (use ? css(use) : (css(elems.content) || css(elem) || css(tooltip))) || 0;
		});
		return val;
	}

	function parseRadius(corner) {
		var isTitleTop = elems.titlebar && corner.y === TOP,
			elem = isTitleTop ? elems.titlebar : elems.content,
			moz = $.browser.mozilla,
			prefix = moz ? '-moz-' : $.browser.webkit ? '-webkit-' : '',
			nonStandard = 'border-radius-' + corner.y + corner.x,
			standard = 'border-' + corner.y + '-' + corner.x + '-radius',
			css = function(c) { return parseInt(elem.css(c), 10) || parseInt(tooltip.css(c), 10); },
			val;

		whileVisible(function() {
			val = css(standard) || css(prefix + standard) || css(prefix + nonStandard) || css(nonStandard) || 0;
		});
		return val;
	}

	function parseColours(actual) {
		var i, fill, border,
			tip = elems.tip.css('cssText', ''),
			corner = actual || self.corner,
			invalid = /rgba?\(0, 0, 0(, 0)?\)|transparent|#123456/i,
			borderSide = 'border-' + corner[ corner.precedance ] + '-color',
			bgColor = 'background-color',
			transparent = 'transparent',
			important = ' !important',

			titlebar = elems.titlebar,
			useTitle = titlebar && (corner.y === TOP || (corner.y === CENTER && tip.position().top + (size.height / 2) + opts.offset < titlebar.outerHeight(TRUE))),
			colorElem = useTitle ? titlebar : elems.content;

		function css(elem, prop, compare) {
			var val = elem.css(prop) || transparent;
			if(compare && val === elem.css(compare)) { return FALSE; }
			else { return invalid.test(val) ? FALSE : val; }
		}

		// Ensure tooltip is visible then...
		whileVisible(function() {
			// Attempt to detect the background colour from various elements, left-to-right precedance
			color.fill = css(tip, bgColor) || css(colorElem, bgColor) || css(elems.content, bgColor) ||
				css(tooltip, bgColor) || tip.css(bgColor);

			// Attempt to detect the correct border side colour from various elements, left-to-right precedance
			color.border = css(tip, borderSide, 'color') || css(colorElem, borderSide, 'color') ||
				css(elems.content, borderSide, 'color') || css(tooltip, borderSide, 'color') || tooltip.css(borderSide);

			// Reset background and border colours
			$('*', tip).add(tip).css('cssText', bgColor+':'+transparent+important+';border:0'+important+';');
		});
	}

	function calculateSize(corner) {
		var y = corner.precedance === Y,
			width = size [ y ? WIDTH : HEIGHT ],
			height = size [ y ? HEIGHT : WIDTH ],
			isCenter = corner.string().indexOf(CENTER) > -1,
			base = width * (isCenter ? 0.5 : 1),
			pow = Math.pow,
			round = Math.round,
			bigHyp, ratio, result,

		smallHyp = Math.sqrt( pow(base, 2) + pow(height, 2) ),

		hyp = [
			(border / base) * smallHyp, (border / height) * smallHyp
		];
		hyp[2] = Math.sqrt( pow(hyp[0], 2) - pow(border, 2) );
		hyp[3] = Math.sqrt( pow(hyp[1], 2) - pow(border, 2) );

		bigHyp = smallHyp + hyp[2] + hyp[3] + (isCenter ? 0 : hyp[0]);
		ratio = bigHyp / smallHyp;

		result = [ round(ratio * height), round(ratio * width) ];
		return { height: result[ y ? 0 : 1 ], width: result[ y ? 1 : 0 ] };
	}

	function createVML(tag, props, style) {
		return '<qvml:'+tag+' xmlns="urn:schemas-microsoft.com:vml" class="qtip-vml" '+(props||'')+
			' style="behavior: url(#default#VML); '+(style||'')+ '" />';
	}

	$.extend(self, {
		init: function()
		{
			var enabled = parseCorner() && (hasCanvas || $.browser.msie);

			// Determine tip corner and type
			if(enabled) {
				// Create a new tip and draw it
				self.create();
				self.update();

				// Bind update events
				tooltip.unbind(namespace).bind('tooltipmove'+namespace, reposition);
			}

			return enabled;
		},

		create: function()
		{
			var width = size.width,
				height = size.height,
				vml;

			// Remove previous tip element if present
			if(elems.tip) { elems.tip.remove(); }

			// Create tip element and prepend to the tooltip
			elems.tip = $('<div />', { 'class': 'ui-tooltip-tip' }).css({ width: width, height: height }).prependTo(tooltip);

			// Create tip drawing element(s)
			if(hasCanvas) {
				// save() as soon as we create the canvas element so FF2 doesn't bork on our first restore()!
				$('<canvas />').appendTo(elems.tip)[0].getContext('2d').save();
			}
			else {
				vml = createVML('shape', 'coordorigin="0,0"', 'position:absolute;');
				elems.tip.html(vml + vml);

				// Prevent mousing down on the tip since it causes problems with .live() handling in IE due to VML
				$('*', elems.tip).bind('click mousedown', function(event) { event.stopPropagation(); });
			}
		},

		update: function(corner, position)
		{
			var tip = elems.tip,
				inner = tip.children(),
				width = size.width,
				height = size.height,
				mimic = opts.mimic,
				round = Math.round,
				precedance, context, coords, translate, newSize;

			// Re-determine tip if not already set
			if(!corner) { corner = cache.corner || self.corner; }

			// Use corner property if we detect an invalid mimic value
			if(mimic === FALSE) { mimic = corner; }

			// Otherwise inherit mimic properties from the corner object as necessary
			else {
				mimic = new PLUGINS.Corner(mimic);
				mimic.precedance = corner.precedance;

				if(mimic.x === 'inherit') { mimic.x = corner.x; }
				else if(mimic.y === 'inherit') { mimic.y = corner.y; }
				else if(mimic.x === mimic.y) {
					mimic[ corner.precedance ] = corner[ corner.precedance ];
				}
			}
			precedance = mimic.precedance;

			// Ensure the tip width.height are relative to the tip position
			if(corner.precedance === X) { swapDimensions(); }
			else { resetDimensions(); }

			// Set the tip dimensions
			elems.tip.css({
				width: (width = size.width),
				height: (height = size.height)
			});

			// Update our colours
			parseColours(corner);

			// Detect border width, taking into account colours
			if(color.border !== 'transparent') {
				// Grab border width
				border = parseWidth(corner, NULL);

				// If border width isn't zero, use border color as fill (1.0 style tips)
				if(opts.border === 0 && border > 0) { color.fill = color.border; }

				// Set border width (use detected border width if opts.border is true)
				self.border = border = opts.border !== TRUE ? opts.border : border;
			}

			// Border colour was invalid, set border to zero
			else { self.border = border = 0; }

			// Calculate coordinates
			coords = calculateTip(mimic, width , height);

			// Determine tip size
			self.size = newSize = calculateSize(corner);
			tip.css(newSize);

			// Calculate tip translation
			if(corner.precedance === Y) {
				translate = [
					round(mimic.x === LEFT ? border : mimic.x === RIGHT ? newSize.width - width - border : (newSize.width - width) / 2),
					round(mimic.y === TOP ? newSize.height - height : 0)
				];
			}
			else {
				translate = [
					round(mimic.x === LEFT ? newSize.width - width : 0),
					round(mimic.y === TOP ? border : mimic.y === BOTTOM ? newSize.height - height - border : (newSize.height - height) / 2)
				];
			}

			// Canvas drawing implementation
			if(hasCanvas) {
				// Set the canvas size using calculated size
				inner.attr(newSize);

				// Grab canvas context and clear/save it
				context = inner[0].getContext('2d');
				context.restore(); context.save();
				context.clearRect(0,0,3000,3000);

				// Set properties
				context.fillStyle = color.fill;
				context.strokeStyle = color.border;
				context.lineWidth = border * 2;
				context.lineJoin = 'miter';
				context.miterLimit = 100;

				// Translate origin
				context.translate(translate[0], translate[1]);

				// Draw the tip
				context.beginPath();
				context.moveTo(coords[0][0], coords[0][1]);
				context.lineTo(coords[1][0], coords[1][1]);
				context.lineTo(coords[2][0], coords[2][1]);
				context.closePath();

				// Apply fill and border
				if(border) {
					// Make sure transparent borders are supported by doing a stroke
					// of the background colour before the stroke colour
					if(tooltip.css('background-clip') === 'border-box') {
						context.strokeStyle = color.fill;
						context.stroke();
					}
					context.strokeStyle = color.border;
					context.stroke();
				}
				context.fill();
			}

			// VML (IE Proprietary implementation)
			else {
				// Setup coordinates string
				coords = 'm' + coords[0][0] + ',' + coords[0][1] + ' l' + coords[1][0] +
					',' + coords[1][1] + ' ' + coords[2][0] + ',' + coords[2][1] + ' xe';

				// Setup VML-specific offset for pixel-perfection
				translate[2] = border && /^(r|b)/i.test(corner.string()) ?
					parseFloat($.browser.version, 10) === 8 ? 2 : 1 : 0;

				// Set initial CSS
				inner.css({
					coordsize: (width+border) + ' ' + (height+border),
					antialias: ''+(mimic.string().indexOf(CENTER) > -1),
					left: translate[0],
					top: translate[1],
					width: width + border,
					height: height + border
				})
				.each(function(i) {
					var $this = $(this);

					// Set shape specific attributes
					$this[ $this.prop ? 'prop' : 'attr' ]({
						coordsize: (width+border) + ' ' + (height+border),
						path: coords,
						fillcolor: color.fill,
						filled: !!i,
						stroked: !i
					})
					.toggle(!!(border || i));

					// Check if border is enabled and add stroke element
					if(!i && $this.html() === '') {
						$this.html(
							createVML('stroke', 'weight="'+(border*2)+'px" color="'+color.border+'" miterlimit="1000" joinstyle="miter"')
						);
					}
				});
			}

			// Position if needed
			if(position !== FALSE) { self.position(corner); }
		},

		// Tip positioning method
		position: function(corner)
		{
			var tip = elems.tip,
				position = {},
				userOffset = Math.max(0, opts.offset),
				precedance, dimensions, corners;

			// Return if tips are disabled or tip is not yet rendered
			if(opts.corner === FALSE || !tip) { return FALSE; }

			// Inherit corner if not provided
			corner = corner || self.corner;
			precedance = corner.precedance;

			// Determine which tip dimension to use for adjustment
			dimensions = calculateSize(corner);

			// Setup corners and offset array
			corners = [ corner.x, corner.y ];
			if(precedance === X) { corners.reverse(); }

			// Calculate tip position
			$.each(corners, function(i, side) {
				var b, bc, br;

				if(side === CENTER) {
					b = precedance === Y ? LEFT : TOP;
					position[ b ] = '50%';
					position['margin-' + b] = -Math.round(dimensions[ precedance === Y ? WIDTH : HEIGHT ] / 2) + userOffset;
				}
				else {
					b = parseWidth(corner, side);
					bc = parseWidth(corner, side, elems.content);
					br = parseRadius(corner);

					position[ side ] = i ? bc : (userOffset + (br > b ? br : -b));
				}
			});

			// Adjust for tip dimensions
			position[ corner[precedance] ] -= dimensions[ precedance === X ? WIDTH : HEIGHT ];

			// Set and return new position
			tip.css({ top: '', bottom: '', left: '', right: '', margin: '' }).css(position);
			return position;
		},

		destroy: function()
		{
			// Remove the tip element
			if(elems.tip) { elems.tip.remove(); }
			elems.tip = false;

			// Unbind events
			tooltip.unbind(namespace);
		}
	});

	self.init();
}

PLUGINS.tip = function(api)
{
	var self = api.plugins.tip;

	return 'object' === typeof self ? self : (api.plugins.tip = new Tip(api));
};

// Initialize tip on render
PLUGINS.tip.initialize = 'render';

// Setup plugin sanitization options
PLUGINS.tip.sanitize = function(options)
{
	var style = options.style, opts;
	if(style && 'tip' in style) {
		opts = options.style.tip;
		if(typeof opts !== 'object'){ options.style.tip = { corner: opts }; }
		if(!(/string|boolean/i).test(typeof opts['corner'])) { opts['corner'] = TRUE; }
		if(typeof opts.width !== 'number'){ delete opts.width; }
		if(typeof opts.height !== 'number'){ delete opts.height; }
		if(typeof opts.border !== 'number' && opts.border !== TRUE){ delete opts.border; }
		if(typeof opts.offset !== 'number'){ delete opts.offset; }
	}
};

// Extend original qTip defaults
$.extend(TRUE, QTIP.defaults, {
	style: {
		tip: {
			corner: TRUE,
			mimic: FALSE,
			width: 6,
			height: 6,
			border: TRUE,
			offset: 0
		}
	}
});


function Modal(api)
{
	var self = this,
		options = api.options.show.modal,
		elems = api.elements,
		tooltip = elems.tooltip,
		overlaySelector = '#qtip-overlay',
		globalNamespace = '.qtipmodal',
		namespace = globalNamespace + api.id,
		attr = 'is-modal-qtip',
		docBody = $(document.body),
		focusableSelector = PLUGINS.modal.focusable.join(','),
		focusableElems = {}, overlay;

	// Setup option set checks
	api.checks.modal = {
		'^show.modal.(on|blur)$': function() {
			// Initialise
			self.init();

			// Show the modal if not visible already and tooltip is visible
			elems.overlay.toggle( tooltip.is(':visible') );
		},
		'^content.text$': function() {
			updateFocusable();
		}
	};

	function updateFocusable() {
		focusableElems = $(focusableSelector, tooltip).not('[disabled]').map(function() {
			return typeof this.focus === 'function' ? this : null;
		});
	}

	function focusInputs(blurElems) {
		// Blurring body element in IE causes window.open windows to unfocus!
		if(focusableElems.length < 1 && blurElems.length) { blurElems.not('body').blur(); }

		// Focus the inputs
		else { focusableElems.first().focus(); }
	}

	function stealFocus(event) {
		var target = $(event.target),
			container = target.closest('.qtip'),
			targetOnTop;

		// Determine if input container target is above this
		targetOnTop = container.length < 1 ? FALSE :
			(parseInt(container[0].style.zIndex, 10) > parseInt(tooltip[0].style.zIndex, 10));

		// If we're showing a modal, but focus has landed on an input below
		// this modal, divert focus to the first visible input in this modal
		// or if we can't find one... the tooltip itself
		if(!targetOnTop && ($(event.target).closest(selector)[0] !== tooltip[0])) {
			focusInputs(target);
		}
	}

	$.extend(self, {
		init: function()
		{
			// If modal is disabled... return
			if(!options.on) { return self; }

			// Create the overlay if needed
			overlay = self.create();

			// Add unique attribute so we can grab modal tooltips easily via a selector
			tooltip.attr(attr, TRUE)

			// Set z-index
			.css('z-index', PLUGINS.modal.zindex + $(selector+'['+attr+']').length)

			// Remove previous bound events in globalNamespace
			.unbind(globalNamespace).unbind(namespace)

			// Apply our show/hide/focus modal events
			.bind('tooltipshow'+globalNamespace+' tooltiphide'+globalNamespace, function(event, api, duration) {
				var oEvent = event.originalEvent;

				// Make sure mouseout doesn't trigger a hide when showing the modal and mousing onto backdrop
				if(event.target === tooltip[0]) {
					if(oEvent && event.type === 'tooltiphide' && /mouse(leave|enter)/.test(oEvent.type) && $(oEvent.relatedTarget).closest(overlay[0]).length) {
						try { event.preventDefault(); } catch(e) {}
					}
					else if(!oEvent || (oEvent && !oEvent.solo)) {
						self[ event.type.replace('tooltip', '') ](event, duration);
					}
				}
			})

			// Adjust modal z-index on tooltip focus
			.bind('tooltipfocus'+globalNamespace, function(event) {
				// If focus was cancelled before it reearch us, don't do anything
				if(event.isDefaultPrevented() || event.target !== tooltip[0]) { return; }

				var qtips = $(selector).filter('['+attr+']'),

				// Keep the modal's lower than other, regular qtips
				newIndex = PLUGINS.modal.zindex + qtips.length,
				curIndex = parseInt(tooltip[0].style.zIndex, 10);

				// Set overlay z-index
				overlay[0].style.zIndex = newIndex - 2;

				// Reduce modal z-index's and keep them properly ordered
				qtips.each(function() {
					if(this.style.zIndex > curIndex) {
						this.style.zIndex -= 1;
					}
				});

				// Fire blur event for focused tooltip
				qtips.end().filter('.' + focusClass).qtip('blur', event.originalEvent);

				// Set the new z-index
				tooltip.addClass(focusClass)[0].style.zIndex = newIndex;

				// Prevent default handling
				try { event.preventDefault(); } catch(e) {}
			})

			// Focus any other visible modals when this one hides
			.bind('tooltiphide'+globalNamespace, function(event) {
				if(event.target === tooltip[0]) {
					$('[' + attr + ']').filter(':visible').not(tooltip).last().qtip('focus', event);
				}
			});

			// Apply keyboard "Escape key" close handler
			if(options.escape) {
				$(document).unbind(namespace).bind('keydown'+namespace, function(event) {
					if(event.keyCode === 27 && tooltip.hasClass(focusClass)) {
						api.hide(event);
					}
				});
			}

			// Apply click handler for blur option
			if(options.blur) {
				elems.overlay.unbind(namespace).bind('click'+namespace, function(event) {
					if(tooltip.hasClass(focusClass)) { api.hide(event); }
				});
			}

			// Update focusable elements
			updateFocusable();

			return self;
		},

		create: function()
		{
			var elem = $(overlaySelector);

			// Return if overlay is already rendered
			if(elem.length) {
				// Modal overlay should always be below all tooltips if possible
				return (elems.overlay = elem.insertAfter( $(selector).last() ));
			}

			// Create document overlay
			overlay = elems.overlay = $('<div />', {
				id: overlaySelector.substr(1),
				html: '<div></div>',
				mousedown: function() { return FALSE; }
			})
			.hide()
			.insertAfter( $(selector).last() );

			// Update position on window resize or scroll
			function resize() {
				overlay.css({
					height: $(window).height(),
					width: $(window).width()
				});
			}
			$(window).unbind(globalNamespace).bind('resize'+globalNamespace, resize);
			resize(); // Fire it initially too

			return overlay;
		},

		toggle: function(event, state, duration)
		{
			// Make sure default event hasn't been prevented
			if(event && event.isDefaultPrevented()) { return self; }

			var effect = options.effect,
				type = state ? 'show': 'hide',
				visible = overlay.is(':visible'),
				modals = $('[' + attr + ']').filter(':visible').not(tooltip),
				zindex;

			// Create our overlay if it isn't present already
			if(!overlay) { overlay = self.create(); }

			// Prevent modal from conflicting with show.solo, and don't hide backdrop is other modals are visible
			if((overlay.is(':animated') && visible === state) || (!state && modals.length)) { return self; }

			// State specific...
			if(state) {
				// Set position
				overlay.css({ left: 0, top: 0 });

				// Toggle backdrop cursor style on show
				overlay.toggleClass('blurs', options.blur);

				// IF the modal can steal the focus
				if(options.stealfocus !== FALSE) {
					// Make sure we can't focus anything outside the tooltip
					docBody.bind('focusin'+namespace, stealFocus);

					// Blur the current item and focus anything in the modal we an
					focusInputs( $('body :focus') );
				}
			}
			else {
				// Undelegate focus handler
				docBody.unbind('focusin'+namespace);
			}

			// Stop all animations
			overlay.stop(TRUE, FALSE);

			// Use custom function if provided
			if($.isFunction(effect)) {
				effect.call(overlay, state);
			}

			// If no effect type is supplied, use a simple toggle
			else if(effect === FALSE) {
				overlay[ type ]();
			}

			// Use basic fade function
			else {
				overlay.fadeTo( parseInt(duration, 10) || 90, state ? 1 : 0, function() {
					if(!state) { $(this).hide(); }
				});
			}

			// Reset position on hide
			if(!state) {
				overlay.queue(function(next) {
					overlay.css({ left: '', top: '' });
					next();
				});
			}

			return self;
		},

		show: function(event, duration) { return self.toggle(event, TRUE, duration); },
		hide: function(event, duration) { return self.toggle(event, FALSE, duration); },

		destroy: function()
		{
			var delBlanket = overlay;

			if(delBlanket) {
				// Check if any other modal tooltips are present
				delBlanket = $('[' + attr + ']').not(tooltip).length < 1;

				// Remove overlay if needed
				if(delBlanket) {
					elems.overlay.remove();
					$(document).unbind(globalNamespace);
				}
				else {
					elems.overlay.unbind(globalNamespace+api.id);
				}

				// Undelegate focus handler
				docBody.undelegate('*', 'focusin'+namespace);
			}

			// Remove bound events
			return tooltip.removeAttr(attr).unbind(globalNamespace);
		}
	});

	self.init();
}

PLUGINS.modal = function(api) {
	var self = api.plugins.modal;

	return 'object' === typeof self ? self : (api.plugins.modal = new Modal(api));
};

// Plugin needs to be initialized on render
PLUGINS.modal.initialize = 'render';

// Setup sanitiztion rules
PLUGINS.modal.sanitize = function(opts) {
	if(opts.show) {
		if(typeof opts.show.modal !== 'object') { opts.show.modal = { on: !!opts.show.modal }; }
		else if(typeof opts.show.modal.on === 'undefined') { opts.show.modal.on = TRUE; }
	}
};

// Base z-index for all modal tooltips (use qTip core z-index as a base)
PLUGINS.modal.zindex = QTIP.zindex - 200;

// Defines the selector used to select all 'focusable' elements within the modal when using the show.modal.stealfocus option.
// Selectors initially taken from http://stackoverflow.com/questions/7668525/is-there-a-jquery-selector-to-get-all-elements-that-can-get-focus
PLUGINS.modal.focusable = ['a[href]', 'area[href]', 'input', 'select', 'textarea', 'button', 'iframe', 'object', 'embed', '[tabindex]', '[contenteditable]'];

// Extend original api defaults
$.extend(TRUE, QTIP.defaults, {
	show: {
		modal: {
			on: FALSE,
			effect: TRUE,
			blur: TRUE,
			stealfocus: TRUE,
			escape: TRUE
		}
	}
});


PLUGINS.viewport = function(api, position, posOptions, targetWidth, targetHeight, elemWidth, elemHeight)
{
	var target = posOptions.target,
		tooltip = api.elements.tooltip,
		my = posOptions.my,
		at = posOptions.at,
		adjust = posOptions.adjust,
		method = adjust.method.split(' '),
		methodX = method[0],
		methodY = method[1] || method[0],
		viewport = posOptions.viewport,
		container = posOptions.container,
		cache = api.cache,
		tip = api.plugins.tip,
		adjusted = { left: 0, top: 0 },
		fixed, newMy, newClass;

	// If viewport is not a jQuery element, or it's the window/document or no adjustment method is used... return
	if(!viewport.jquery || target[0] === window || target[0] === document.body || adjust.method === 'none') {
		return adjusted;
	}

	// Cache our viewport details
	fixed = tooltip.css('position') === 'fixed';
	viewport = {
		elem: viewport,
		height: viewport[ (viewport[0] === window ? 'h' : 'outerH') + 'eight' ](),
		width: viewport[ (viewport[0] === window ? 'w' : 'outerW') + 'idth' ](),
		scrollleft: fixed ? 0 : viewport.scrollLeft(),
		scrolltop: fixed ? 0 : viewport.scrollTop(),
		offset: viewport.offset() || { left: 0, top: 0 }
	};
	container = {
		elem: container,
		scrollLeft: container.scrollLeft(),
		scrollTop: container.scrollTop(),
		offset: container.offset() || { left: 0, top: 0 }
	};

	// Generic calculation method
	function calculate(side, otherSide, type, adjust, side1, side2, lengthName, targetLength, elemLength) {
		var initialPos = position[side1],
			mySide = my[side], atSide = at[side],
			isShift = type === SHIFT,
			viewportScroll = -container.offset[side1] + viewport.offset[side1] + viewport['scroll'+side1],
			myLength = mySide === side1 ? elemLength : mySide === side2 ? -elemLength : -elemLength / 2,
			atLength = atSide === side1 ? targetLength : atSide === side2 ? -targetLength : -targetLength / 2,
			tipLength = tip && tip.size ? tip.size[lengthName] || 0 : 0,
			tipAdjust = tip && tip.corner && tip.corner.precedance === side && !isShift ? tipLength : 0,
			overflow1 = viewportScroll - initialPos + tipAdjust,
			overflow2 = initialPos + elemLength - viewport[lengthName] - viewportScroll + tipAdjust,
			offset = myLength - (my.precedance === side || mySide === my[otherSide] ? atLength : 0) - (atSide === CENTER ? targetLength / 2 : 0);

		// shift
		if(isShift) {
			tipAdjust = tip && tip.corner && tip.corner.precedance === otherSide ? tipLength : 0;
			offset = (mySide === side1 ? 1 : -1) * myLength - tipAdjust;

			// Adjust position but keep it within viewport dimensions
			position[side1] += overflow1 > 0 ? overflow1 : overflow2 > 0 ? -overflow2 : 0;
			position[side1] = Math.max(
				-container.offset[side1] + viewport.offset[side1] + (tipAdjust && tip.corner[side] === CENTER ? tip.offset : 0),
				initialPos - offset,
				Math.min(
					Math.max(-container.offset[side1] + viewport.offset[side1] + viewport[lengthName], initialPos + offset),
					position[side1]
				)
			);
		}

		// flip/flipinvert
		else {
			// Update adjustment amount depending on if using flipinvert or flip
			adjust *= (type === FLIPINVERT ? 2 : 0);

			// Check for overflow on the left/top
			if(overflow1 > 0 && (mySide !== side1 || overflow2 > 0)) {
				position[side1] -= offset + adjust;
				newMy['invert'+side](side1);
			}

			// Check for overflow on the bottom/right
			else if(overflow2 > 0 && (mySide !== side2 || overflow1 > 0)  ) {
				position[side1] -= (mySide === CENTER ? -offset : offset) + adjust;
				newMy['invert'+side](side2);
			}

			// Make sure we haven't made things worse with the adjustment and reset if so
			if(position[side1] < viewportScroll && -position[side1] > overflow2) {
				position[side1] = initialPos; newMy = my.clone();
			}
		}

		return position[side1] - initialPos;
	}

	// Set newMy if using flip or flipinvert methods
	if(methodX !== 'shift' || methodY !== 'shift') { newMy = my.clone(); }

	// Adjust position based onviewport and adjustment options
	adjusted = {
		left: methodX !== 'none' ? calculate( X, Y, methodX, adjust.x, LEFT, RIGHT, WIDTH, targetWidth, elemWidth ) : 0,
		top: methodY !== 'none' ? calculate( Y, X, methodY, adjust.y, TOP, BOTTOM, HEIGHT, targetHeight, elemHeight ) : 0
	};

	// Set tooltip position class if it's changed
	if(newMy && cache.lastClass !== (newClass = uitooltip + '-pos-' + newMy.abbrev())) {
		tooltip.removeClass(api.cache.lastClass).addClass( (api.cache.lastClass = newClass) );
	}

	return adjusted;
};
PLUGINS.imagemap = function(api, area, corner, adjustMethod)
{
	if(!area.jquery) { area = $(area); }

	var cache = (api.cache.areas = {}),
		shape = (area[0].shape || area.attr('shape')).toLowerCase(),
		coordsString = area[0].coords || area.attr('coords'),
		baseCoords = coordsString.split(','),
		coords = [],
		image = $('img[usemap="#'+area.parent('map').attr('name')+'"]'),
		imageOffset = image.offset(),
		result = {
			width: 0, height: 0,
			position: {
				top: 1e10, right: 0,
				bottom: 0, left: 1e10
			}
		},
		i = 0, next = 0, dimensions;

	// POLY area coordinate calculator
	//	Special thanks to Ed Cradock for helping out with this.
	//	Uses a binary search algorithm to find suitable coordinates.
	function polyCoordinates(result, coords, corner)
	{
		var i = 0,
			compareX = 1, compareY = 1,
			realX = 0, realY = 0,
			newWidth = result.width,
			newHeight = result.height;

		// Use a binary search algorithm to locate most suitable coordinate (hopefully)
		while(newWidth > 0 && newHeight > 0 && compareX > 0 && compareY > 0)
		{
			newWidth = Math.floor(newWidth / 2);
			newHeight = Math.floor(newHeight / 2);

			if(corner.x === LEFT){ compareX = newWidth; }
			else if(corner.x === RIGHT){ compareX = result.width - newWidth; }
			else{ compareX += Math.floor(newWidth / 2); }

			if(corner.y === TOP){ compareY = newHeight; }
			else if(corner.y === BOTTOM){ compareY = result.height - newHeight; }
			else{ compareY += Math.floor(newHeight / 2); }

			i = coords.length; while(i--)
			{
				if(coords.length < 2){ break; }

				realX = coords[i][0] - result.position.left;
				realY = coords[i][1] - result.position.top;

				if((corner.x === LEFT && realX >= compareX) ||
				(corner.x === RIGHT && realX <= compareX) ||
				(corner.x === CENTER && (realX < compareX || realX > (result.width - compareX))) ||
				(corner.y === TOP && realY >= compareY) ||
				(corner.y === BOTTOM && realY <= compareY) ||
				(corner.y === CENTER && (realY < compareY || realY > (result.height - compareY)))) {
					coords.splice(i, 1);
				}
			}
		}

		return { left: coords[0][0], top: coords[0][1] };
	}

	// Make sure we account for padding and borders on the image
	imageOffset.left += Math.ceil((image.outerWidth() - image.width()) / 2);
	imageOffset.top += Math.ceil((image.outerHeight() - image.height()) / 2);

	// Parse coordinates into proper array
	if(shape === 'poly') {
		i = baseCoords.length; while(i--)
		{
			next = [ parseInt(baseCoords[--i], 10), parseInt(baseCoords[i+1], 10) ];

			if(next[0] > result.position.right){ result.position.right = next[0]; }
			if(next[0] < result.position.left){ result.position.left = next[0]; }
			if(next[1] > result.position.bottom){ result.position.bottom = next[1]; }
			if(next[1] < result.position.top){ result.position.top = next[1]; }

			coords.push(next);
		}
	}
	else {
		i = -1; while(i++ < baseCoords.length) {
			coords.push( parseInt(baseCoords[i], 10) );
		}
	}

	// Calculate details
	switch(shape)
	{
		case 'rect':
			result = {
				width: Math.abs(coords[2] - coords[0]),
				height: Math.abs(coords[3] - coords[1]),
				position: {
					left: Math.min(coords[0], coords[2]),
					top: Math.min(coords[1], coords[3])
				}
			};
		break;

		case 'circle':
			result = {
				width: coords[2] + 2,
				height: coords[2] + 2,
				position: { left: coords[0], top: coords[1] }
			};
		break;

		case 'poly':
			result.width = Math.abs(result.position.right - result.position.left);
			result.height = Math.abs(result.position.bottom - result.position.top);

			if(corner.abbrev() === 'c') {
				result.position = {
					left: result.position.left + (result.width / 2),
					top: result.position.top + (result.height / 2)
				};
			}
			else {
				// Calculate if we can't find a cached value
				if(!cache[corner+coordsString]) {
					result.position = polyCoordinates(result, coords.slice(), corner);

					// If flip adjustment is enabled, also calculate the closest opposite point
					if(adjustMethod && (adjustMethod[0] === 'flip' || adjustMethod[1] === 'flip')) {
						result.offset = polyCoordinates(result, coords.slice(), {
							x: corner.x === LEFT ? RIGHT : corner.x === RIGHT ? LEFT : CENTER,
							y: corner.y === TOP ? BOTTOM : corner.y === BOTTOM ? TOP : CENTER
						});

						result.offset.left -= result.position.left;
						result.offset.top -= result.position.top;
					}

					// Store the result
					cache[corner+coordsString] = result;
				}

				// Grab the cached result
				result = cache[corner+coordsString];
			}

			result.width = result.height = 0;
		break;
	}

	// Add image position to offset coordinates
	result.position.left += imageOffset.left;
	result.position.top += imageOffset.top;

	return result;
};


/*
 * BGIFrame adaption (http://plugins.jquery.com/project/bgiframe)
 * Special thanks to Brandon Aaron
 */
function IE6(api)
{
	var self = this,
		elems = api.elements,
		options = api.options,
		tooltip = elems.tooltip,
		namespace = '.ie6-' + api.id,
		bgiframe = $('select, object').length < 1,
		isDrawing = 0,
		redrawContainer;

	api.checks.ie6 = {
		'^content|style$': function(obj, o, v){ redraw(); }
	};

	$.extend(self, {
		init: function()
		{
			// Create the BGIFrame element if needed
			if(bgiframe) {
				elems.bgiframe = $('<iframe class="ui-tooltip-bgiframe" frameborder="0" tabindex="-1" src="javascript:\'\';" ' +
					' style="display:block; position:absolute; z-index:-1; filter:alpha(opacity=0); ' +
						'-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";"></iframe>');

				// Append the new element to the tooltip
				elems.bgiframe.appendTo(tooltip);

				// Update BGIFrame on tooltip move
				tooltip.bind('tooltipmove'+namespace, self.adjustBGIFrame);
			}

			// redraw() container for width/height calculations
			redrawContainer = $('<div/>', { id: 'qtip-rcontainer' })
				.appendTo(document.body);

			// Set dimensions
			self.redraw();
		},

		adjustBGIFrame: function()
		{
			var dimensions = api.get('dimensions'), // Determine current tooltip dimensions
				plugin = api.plugins.tip,
				tip = elems.tip,
				tipAdjust, offset;

			// Adjust border offset
			offset = parseInt(tooltip.css('border-left-width'), 10) || 0;
			offset = { left: -offset, top: -offset };

			// Adjust for tips plugin
			if(plugin && tip) {
				tipAdjust = (plugin.corner.precedance === 'x') ? ['width', 'left'] : ['height', 'top'];
				offset[ tipAdjust[1] ] -= tip[ tipAdjust[0] ]();
			}

			// Update bgiframe
			elems.bgiframe.css(offset).css(dimensions);
		},

		// Max/min width simulator function
		redraw: function()
		{
			if(api.rendered < 1 || isDrawing) { return self; }

			var style = options.style,
				container = options.position.container,
				perc, width, max, min;

			// Set drawing flag
			isDrawing = 1;

			// If tooltip has a set height/width, just set it... like a boss!
			if(style.height) { tooltip.css(HEIGHT, style.height); }
			if(style.width) { tooltip.css(WIDTH, style.width); }

			// Simulate max/min width if not set width present...
			else {
				// Reset width and add fluid class
				tooltip.css(WIDTH, '').appendTo(redrawContainer);

				// Grab our tooltip width (add 1 if odd so we don't get wrapping problems.. huzzah!)
				width = tooltip.width();
				if(width % 2 < 1) { width += 1; }

				// Grab our max/min properties
				max = tooltip.css('max-width') || '';
				min = tooltip.css('min-width') || '';

				// Parse into proper pixel values
				perc = (max + min).indexOf('%') > -1 ? container.width() / 100 : 0;
				max = ((max.indexOf('%') > -1 ? perc : 1) * parseInt(max, 10)) || width;
				min = ((min.indexOf('%') > -1 ? perc : 1) * parseInt(min, 10)) || 0;

				// Determine new dimension size based on max/min/current values
				width = max + min ? Math.min(Math.max(width, min), max) : width;

				// Set the newly calculated width and remvoe fluid class
				tooltip.css(WIDTH, Math.round(width)).appendTo(container);
			}

			// Set drawing flag
			isDrawing = 0;

			return self;
		},

		destroy: function()
		{
			// Remove iframe
			if(bgiframe) { elems.bgiframe.remove(); }

			// Remove bound events
			tooltip.unbind(namespace);
		}
	});

	self.init();
}

PLUGINS.ie6 = function(api)
{
	var browser = $.browser,
		self = api.plugins.ie6;

	// Proceed only if the browser is IE6
	if(!(browser.msie && (''+browser.version).charAt(0) === '6')) {
		return FALSE;
	}

	return 'object' === typeof self ? self : (api.plugins.ie6 = new IE6(api));
};

// Plugin needs to be initialized on render
PLUGINS.ie6.initialize = 'render';


}));
}( window, document ));/*! http://mths.be/placeholder v2.0.7 by @mathias */
;(function(window, document, $) {

	var isInputSupported = 'placeholder' in document.createElement('input'),
	    isTextareaSupported = 'placeholder' in document.createElement('textarea'),
	    prototype = $.fn,
	    valHooks = $.valHooks,
	    hooks,
	    placeholder;

	if (isInputSupported && isTextareaSupported) {

		placeholder = prototype.placeholder = function() {
			return this;
		};

		placeholder.input = placeholder.textarea = true;

	} else {

		placeholder = prototype.placeholder = function() {
			var $this = this;
			$this
				.filter((isInputSupported ? 'textarea' : ':input') + '[placeholder]')
				.not('.placeholder')
				.bind({
					'focus.placeholder': clearPlaceholder,
					'blur.placeholder': setPlaceholder
				})
				.data('placeholder-enabled', true)
				.trigger('blur.placeholder');
			return $this;
		};

		placeholder.input = isInputSupported;
		placeholder.textarea = isTextareaSupported;

		hooks = {
			'get': function(element) {
				var $element = $(element);
				return $element.data('placeholder-enabled') && $element.hasClass('placeholder') ? '' : element.value;
			},
			'set': function(element, value) {
				var $element = $(element);
				if (!$element.data('placeholder-enabled')) {
					return element.value = value;
				}
				if (value == '') {
					element.value = value;
					// Issue #56: Setting the placeholder causes problems if the element continues to have focus.
					if (element != document.activeElement) {
						// We can't use `triggerHandler` here because of dummy text/password inputs :(
						setPlaceholder.call(element);
					}
				} else if ($element.hasClass('placeholder')) {
					clearPlaceholder.call(element, true, value) || (element.value = value);
				} else {
					element.value = value;
				}
				// `set` can not return `undefined`; see http://jsapi.info/jquery/1.7.1/val#L2363
				return $element;
			}
		};

		isInputSupported || (valHooks.input = hooks);
		isTextareaSupported || (valHooks.textarea = hooks);

		$(function() {
			// Look for forms
			$(document).delegate('form', 'submit.placeholder', function() {
				// Clear the placeholder values so they don't get submitted
				var $inputs = $('.placeholder', this).each(clearPlaceholder);
				setTimeout(function() {
					$inputs.each(setPlaceholder);
				}, 10);
			});
		});

		// Clear placeholder values upon page reload
		$(window).bind('beforeunload.placeholder', function() {
			$('.placeholder').each(function() {
				this.value = '';
			});
		});

	}

	function args(elem) {
		// Return an object of element attributes
		var newAttrs = {},
		    rinlinejQuery = /^jQuery\d+$/;
		$.each(elem.attributes, function(i, attr) {
			if (attr.specified && !rinlinejQuery.test(attr.name)) {
				newAttrs[attr.name] = attr.value;
			}
		});
		return newAttrs;
	}

	function clearPlaceholder(event, value) {
		var input = this,
		    $input = $(input);
		if (input.value == $input.attr('placeholder') && $input.hasClass('placeholder')) {
			if ($input.data('placeholder-password')) {
				$input = $input.hide().next().show().attr('id', $input.removeAttr('id').data('placeholder-id'));
				// If `clearPlaceholder` was called from `$.valHooks.input.set`
				if (event === true) {
					return $input[0].value = value;
				}
				$input.focus();
			} else {
				input.value = '';
				$input.removeClass('placeholder');
				input == document.activeElement && input.select();
			}
		}
	}

	function setPlaceholder() {
		var $replacement,
		    input = this,
		    $input = $(input),
		    $origInput = $input,
		    id = this.id;
		if (input.value == '') {
			if (input.type == 'password') {
				if (!$input.data('placeholder-textinput')) {
					try {
						$replacement = $input.clone().attr({ 'type': 'text' });
					} catch(e) {
						$replacement = $('<input>').attr($.extend(args(this), { 'type': 'text' }));
					}
					$replacement
						.removeAttr('name')
						.data({
							'placeholder-password': true,
							'placeholder-id': id
						})
						.bind('focus.placeholder', clearPlaceholder);
					$input
						.data({
							'placeholder-textinput': $replacement,
							'placeholder-id': id
						})
						.before($replacement);
				}
				$input = $input.removeAttr('id').hide().prev().attr('id', id).show();
				// Note: `$input[0] != input` now!
			}
			$input.addClass('placeholder');
			$input[0].value = $input.attr('placeholder');
		} else {
			$input.removeClass('placeholder');
		}
	}

}(this, document, jQuery));/**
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
