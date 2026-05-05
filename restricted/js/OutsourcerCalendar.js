_canShowCalendar = false;

function selected(cal, date) {
  cal.sel.value = date;
  uncheckActiveStatus(cal.sel.id);
  if (cal.dateClicked && (cal.sel.id == "sel1" || cal.sel.id == "sel3")){
	  cal.callCloseHandler();
  }
}

function closeHandler(cal) {
	// hide the calendar
	cal.hide();
	_dynarch_popupCalendar = null;
}

function showCalendar(id, format, showsTime, showsOtherMonths) {
	if(_canShowCalendar){
		var el = document.getElementById(id);
		// First, we hide it
		if (_dynarch_popupCalendar != null) {
			_dynarch_popupCalendar.hide();
		}
		else {
			var cal = new Calendar(1, null, selected, closeHandler);
			// uncomment the following line to hide the week numbers
			// cal.weekNumbers = false;
			if (typeof showsTime == "string") {
				cal.showsTime = true;
				cal.time24 = (showsTime == "24");
			}
			if (showsOtherMonths) {
				cal.showsOtherMonths = true;
			}
			// remember it in the global var
			_dynarch_popupCalendar = cal;
			// min/max year allowed.
			var date = new Date;
			cal.setRange(1900,date.getFullYear());
			cal.create();
		}
		// set the specified date format
		_dynarch_popupCalendar.setDateFormat(format);
		// try to parse the text in field
		_dynarch_popupCalendar.parseDate(el.value);
		// inform it what input field we use
		_dynarch_popupCalendar.sel = el;
		/*
		 * the reference element that we pass to showAtElement is the button that triggers the calendar.
		 * In this example we align the calendar bottom-right to the button.
		 */
		// show the calendar
		_dynarch_popupCalendar.showAtElement(el, "Br");
	}
	return false;
}