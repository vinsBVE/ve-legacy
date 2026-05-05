/**
 * Create a default console object if it's not defined (to avoid error when firebug is disabled)
 */
if(typeof(console) != 'object'){
	console = new Object();
	console.log = function(value){};
	console.warn = function(value){};
	console.info = function(value){};
	console.error = function(value){};
}