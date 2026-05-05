function faux$(id){ 
    var _element = false;
    if(typeof id == 'object'){
        _element = id;
    }else{
        if(document.getElementById) {
            _element = document.getElementById(id);   
        }else {
            if(document.all) {
                _element = document.all[id];
            }else {
                if(document.layers) {
                    _element = document.layers[id];
                }
            }
        }
    }
    return _element;
}
//On redéclare la fonction $
if(((typeof($)).toLowerCase() !='function') && ((typeof($)).toLowerCase() !='object')){
	$=faux$;
}
