/*
 * manages process of user authentication : verify user and redirect to interface
 * process will be started after user click on "enter" key
 */
function userAuthentication(event){
	if(event.keyCode == "13"){
		displayPleaseWaitMessage();
		userVerification();
	}
}
function userAuthenticationWithoutEnter(){
	displayPleaseWaitMessage();
	userVerification();
}

/*
 * manages displaying message to inform user that authentication process is running
 */
function displayPleaseWaitMessage(){
	document.getElementById("message").innerHTML = "<font style=\"color: #FF0000;\">Please wait... Processing login request...<\/font>";
}

/*
 * manages user verification, if login is success --> redirect user to requested interface
 */
function userVerification(){
	var userName = document.getElementById("userName").value;
	var password = document.getElementById("password").value;
	var rpt = Math.floor(Math.random()*11);
	var data = "action=verify&LDAPUser="+userName+"&LDAPPassword="+password+"&rpt="+rpt;
	$.ajax({
		type : "POST",
		url : "/restricted/LDAPAuthentication.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText){
				document.getElementById("message").innerHTML = request.responseText;
				if(request.getResponseHeader("loginOK")){
					automaticRedirection();
				}
				else{
					document.getElementById("password").value = "";
				}
			}
		}
	});
}

/*
 * manages redirecting user to requested interface
 * if user is authorized, will be automatically redirected
 * otherwise, ajax call will return message to inform that user is not authorized
 *            and drop down list for "interface" will be filled directly
 */
function automaticRedirection(){
	var rpt = Math.floor(Math.random()*11);
	var data = "action=redirect&rpt="+rpt;
	$.ajax({
		type : "POST",
		url : "/restricted/LDAPAuthentication.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText){
				if(request.getResponseHeader("redirectOK")){
					document.location.href = request.responseText;
				}
				else{
					document.getElementById("message").innerHTML = request.responseText;
					getInterfaceList();
				}
			}
		}
	});
}

/*
 * manages retrieving list of interfaces based on which group the user is classified
 */
function getInterfaceList(){
	var rpt = Math.floor(Math.random()*11);
	var data = "action=list&rpt="+rpt;
	$.ajax({
		type : "POST",
		url : "/restricted/LDAPAuthentication.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText){
				document.getElementById("interfaceList").innerHTML = request.responseText;
			}
		}
	});
}

/*
 * manages redirecting user to interface selected from drop down list "interface"
 */
function redirectToInterface(){
	var interfaceURL = document.getElementById("interface").value;
	var data="action=setAccess&interface="+interfaceURL;
	$.ajax({
		type : "POST",
		url : "/restricted/LDAPAuthentication.ajax.php",
		data : data,
		complete : function(request){
			document.location.href = interfaceURL;
		}
	});
	
}
