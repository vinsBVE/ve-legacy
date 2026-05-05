/**
 * Test and open link in another window
 * @param id
 */
function test_link(id){
	var url = $('#'+id).val();
	if( url.indexOf("http://") == -1 ){
		url = "http://" + url;
	}
	window.open(url, "Test_link_web", "").focus();
}

