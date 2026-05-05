function convert_mft(val_metre){
	
	nb_inches = val_metre * 3281;
	nb_inches = nb_inches / 1000;
	nb_inches = nb_inches * 12;
	nb_inches = Math.round(nb_inches);
	
	inches = nb_inches%12;
	
	
	ft = (nb_inches - inches) / 12;
	val_ft = ft+"' "+inches+"\"";
	
	return val_ft;
}

function convert_ftm(val_ft, val_inc){
	
	if(val_inc == " ")
		val_inc = 0;
	
	val_inc = parseInt(val_inc);
	val_ft = parseInt(val_ft);
	
	nb_inc = parseInt(val_ft * 12) + parseInt(val_inc);
	val_m = (nb_inc * 1000) / (3281 * 12);
	
	val_m = Math.round(val_m*100)/100;
	
	return val_m;
}
