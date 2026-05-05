/**
 * Init a JQuery slider bar
 * @param {Object} options
 */
var initSlider = function(options){
	
	//ATTRIBUTES
	var sliderId 		 = options.sliderId;
	var minLimit 		 = options.minLimit;
	var maxLimit 		 = options.maxLimit;
	var stepValue 		 = options.stepValue;
	var currentMinValue  = options.currentMinValue;
	var currentMaxValue  = options.currentMaxValue;
	var postFormName	 = options.postFormName;
	var minAttributeName = options.minAttributeName;
	var maxAttributeName = options.maxAttributeName;
	var useFilterLength  = options.useFilterLength;
	var useFilterPrice 	 = options.useFilterPrice;
	var useFilterYear 	 = options.useFilterYear;
	var defaultActionUrl = options.defaultActionUrl;
	var standardUnit 	 = options.standardUnit;
	var alternativeUnit  = options.alternativeUnit;
	var conversionRate 	 = options.conversionRate;
	
	//METHODS
	/**
	 * @param int minValue
	 * @param int maxValue
	 */
	var setSliderValues = function(minValue, maxValue){
		$('#'+sliderId+' .slider-bar').slider('values', [minValue, maxValue]);
	};
	
	/**
	 * @param int minValue
	 * @param int maxValue
	 */
	var setFormValues = function(minValue, maxValue, filterValue){
		var form = $.getForm(postFormName);
		$(form).setInput(minAttributeName, minValue);
		$(form).setInput(maxAttributeName, maxValue);
		var paramName = minAttributeName.substring(0,minAttributeName.indexOf('['));
		var currentFilter = 'useFilter' + sliderId.match(/[A-Z][a-z]+/g);
		paramName = paramName + '[' + currentFilter + ']';
		$(form).setInput(paramName, filterValue);
	};
	
	/**
	 * @param int minValue
	 * @param int maxValue
	 */
	var setLabelsValues = function(minValue, maxValue){
		$('#'+sliderId+' .standard-unit-min').html(formatCurrency(minValue)+standardUnit);
		$('#'+sliderId+' .standard-unit-max').html(formatCurrency(maxValue)+standardUnit);
		$('#'+sliderId+' .alternative-unit-min').html(formatCurrency(convertValue(minValue))+alternativeUnit);
		$('#'+sliderId+' .alternative-unit-max').html(formatCurrency(convertValue(maxValue))+alternativeUnit);
		updateLabelsPositions();
	};
	
	/**
	 * @param mixed value
	 * @return mixed
	 */
	var convertValue = function(value){
		var convertedValue = value * conversionRate;
		return convertedValue.toFixed();
		
	};
	
	var updateLabelsPositions = function(){
		var currentValues = getCurrentCursorsPositions();
		var minCursorPosition = currentValues[0];
		var maxCursorPosition = currentValues[1];
	};
	
	/**
	 * @return array
	 */
	var getCurrentCursorsPositions = function(){
		var handlers = $('#'+sliderId+' .slider-bar .ui-slider-handle');
		var minCursorPosition = $(handlers[0]).position().left;
		var maxCursorPosition = $(handlers[1]).position().left;
		return [minCursorPosition, maxCursorPosition];
	};
	
	var reloadPage = function(){
		//Disable all sliders
		$('.slider-bar').slider('disable');
		//Submit
		var form = $.getForm(postFormName);
		$(form).attr('action', defaultActionUrl);
		$(form).submit();
	};
	
	//currency formatting
	
	var formatCurrency = function (value){
		if(sliderId.search(/Price/i) != -1){
			value = FormatNumberBy3(value,'.',' ');
			console.log(value);
		}
		return value;
		}
		
	function FormatNumberBy3(num, decpoint, sep) {
		  // check for missing parameters and use defaults if so
		  if (arguments.length == 2) {
		    sep = ",";
		  }
		  if (arguments.length == 1) {
		    sep = ",";
		    decpoint = ".";
		  }
		  // need a string for operations
		  num = num.toString();
		  // separate the whole number and the fraction if possible
		  a = num.split(decpoint);
		  x = a[0]; // decimal
		  y = a[1]; // fraction
		  z = "";


		  if (typeof(x) != "undefined") {
		    // reverse the digits. regexp works from left to right.
		    for (i=x.length-1;i>=0;i--)
		      z += x.charAt(i);
		    // add seperators. but undo the trailing one, if there
		    z = z.replace(/(\d{3})/g, "$1" + sep);
		    if (z.slice(-sep.length) == sep)
		      z = z.slice(0, -sep.length);
		    x = "";
		    // reverse again to get back the number
		    for (i=z.length-1;i>=0;i--)
		      x += z.charAt(i);
		    // add the fraction back in, if it was there
		    if (typeof(y) != "undefined" && y.length > 0)
		      x += decpoint + y;
		  }
		  return x;
		}

	
	//INITIALISATION
	/**
	 * Slider bar initialisation
	 */
	
	$('#'+sliderId+' .slider-bar').slider({
		animate : false,
		min : minLimit,
		max : maxLimit,
		orientation : 'horizontal',
		range : true,
		step : stepValue,
		values : [currentMinValue, currentMaxValue],
		slide : function(event, ui){
			var newCurrentMinValue = ui.values[0];
			var newCurrentMaxValue = ui.values[1];
			if((newCurrentMinValue != currentMinValue) || (newCurrentMaxValue != currentMaxValue)){
				setLabelsValues(newCurrentMinValue, newCurrentMaxValue);
			}
		},
		stop : function(event, ui){
			var newCurrentMinValue = ui.values[0];
			var newCurrentMaxValue = ui.values[1];
			setLabelsValues(newCurrentMinValue, newCurrentMaxValue);
			if((newCurrentMinValue != currentMinValue) || (newCurrentMaxValue != currentMaxValue)){
				setFormValues(newCurrentMinValue, newCurrentMaxValue, 1);
				reloadPage();
			}
		}
	});
	
	/**
	 * Reset button event
	 */
	$('#'+sliderId+' .slider-reset').click(function(){
		var newCurrentValues = $('#'+sliderId+' .slider-bar').slider('option', 'values');
		var newCurrentMinValue = newCurrentValues[0];
		var newCurrentMaxValue = newCurrentValues[1];
		if((newCurrentMinValue != minLimit) || (newCurrentMaxValue != maxLimit)){
			setSliderValues(minLimit, maxLimit);
			setLabelsValues(minLimit, maxLimit);
			setFormValues(minLimit, maxLimit, 0);
			reloadPage();
		}
	});
	
	/**
	 * Labels and form initialisation
	 */
	if(minLimit < maxLimit){
		if((currentMinValue > minLimit) || (currentMaxValue < maxLimit)){
			setLabelsValues(currentMinValue, currentMaxValue);
			setFormValues(currentMinValue, currentMaxValue, 1);
		}
	}
	else{
		$('#'+sliderId+' .slider-bar').slider('disable');
	}
	

};