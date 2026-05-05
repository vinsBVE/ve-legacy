var msgalert = {};
msgalert.less = true;
msgalert.greater = true;

var timeout = null;

function checkDPI(input) {
	var value = input.value;
	if (msgalert.less && (value < 90)) {
		msgalert.less = confirm("Le PDF risque d'\u00EAtre de mauvaise qualit\u00E9.\n\nConserver cet avertissement ?");
	}
	else if (value > 300) {
		input.value = 300;
		alert("DPI max autoris\u00E9 300");
	}
	else if (msgalert.greater && (value > 200)) {
		msgalert.greater = confirm("Attention \u00E0 la taille finale du PDF !\n\nConserver cet avertissement ?");
	}
}

$(document).ready(function() {
	$('iframe').height($(window).height() - $('iframe').offset().top - 10);
	$('form').attr('target', 'IFrame');
	$(window).resize(function() { $('iframe').height($(window).height() - $('iframe').offset().top - 10); });
});

self.opener = self;
window.onbeforeunload = function (e) {
	var e = e || window.event;
	var str = "Penser \u00E0 attendre la fin du processus ou \u00E0 le stopper avant de fermer la fen\u00EAtre";
	if (e) {
		e.returnValue = str;
	}
	return str;
}