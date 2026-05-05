/**
 * @param {Object} options
 */
var initGeoAreaFilter = function(options){

	//ATTRIBUTES
	var filterId 	  = options.filterId;
	var currentValue  = options.currentValue;
	var postFormName  = options.postFormName;
	var attributeName = options.attributeName;
	var defaultActionUrl = options.defaultActionUrl;
	
	//METHODS
	/**
	 * @param int currentValue
	 */
	var setFormValue = function(currentValue){
		var form = $.getForm(postFormName);
		$(form).setInput(attributeName, currentValue);
	};
	
	/**
	 * @param int selectedValue
	 */
	var setSelectedValue = function(selectedValue){
		$('#'+filterId+' .filter-list option[value='+selectedValue+']').attr('selected', 'selected');
	}
	
	var reloadPage = function(){
		//Disable select
		$('#'+filterId+' .filter-list').attr('disabled', 'disabled');
		//Submit
		var form = $.getForm(postFormName);
		$(form).attr('action', defaultActionUrl);
		$(form).submit();
	};
	
	//INITIALISATION
	/**
	 * Select OnChange event
	 */
	$('#'+filterId+' .filter-list').change(function(){
		var currentValue = $(this).val();
		if(currentValue > 0){
			setFormValue(currentValue);
			reloadPage();
		}
	});
	
	if(currentValue !== false && currentValue > 0){
		setFormValue(currentValue);
		setSelectedValue(currentValue);
	}
}