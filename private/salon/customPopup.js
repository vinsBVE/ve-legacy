/*Javascript for customised Popup
 * Thanks to Richard help on this
 * */
/*Global Var */
var nn6 = document.getElementById &&! document.all; // to test browser type, true when using fireforx; false when IE
var x;
var y;
var being_dragged = false;//Whether we are in drag condition
var mbox;//object for messagebox
var mtitle;//object div for message title
var msg;//Object dic for messagebox contents
var scn;//object for screening
var con= false;
var element1;
var element2;
var blockId;
var blocks;
var rep = false;

function onConfirm(content, status, ele1, ele2){//Main function to call
if(!rep){
	rep = true;
	if(status=="confirm"){ con= true;}else{con = false;}
	element1 = ele1;
	element2 = ele2;
	blocks = true;
	createMsgBox(content);
	document.body.appendChild(mbox);
	mbox.style.zIndex = '31';
	if(document.documentElement.scrollTop){
		mbox.style.top = (document.documentElement.scrollTop+200)+'px';
	}else{mbox.style.top = (document.body.scrollTop+200)+'px';
	}
	mbox.style.left = (document.body.clientWidth/2)-200+'px';
	blockId = setInterval( "checkdisable()", 1000 );
}
}

function createMsgBox(content){
	
/*******Creating the customise msgbox*****/
	
	mbox = document.createElement("div");
	mbox.id = 'onConfirm';
	mbox.style.width = '360px';
	mbox.style.minHeight = '90px';
	mbox.style.border = '1px solid #000000';
	mbox.style.position = 'absolute';
	mbox.style.margin = '0 auto';
	mbox.style.backgroundColor = '#b5d6f6';
	
	
/*******creating the title div*****/
	
	var imgPath = 'http://www.directindustry.com/images_di/close.png';
	mtitle = document.createElement("div");
	mtitle.id = 'confirmTitle';
	mtitle.style.padding = '0 0 0 5px';
	mtitle.style.textAlign = 'left';
	mtitle.style.height = '16px';
	var m2 = document.createElement('div');
	m2.id = 'm2'
	m2.style.width = '20%';
	if(nn6){
	m2.style.cssFloat = 'left';
	}else{m2.style.styleFloat = 'left';}
	m2.innerHTML = 'Message';
	var img = document.createElement("div");
	img.id = 'imgDiv';
	if(nn6){
		img.style.cssFloat = 'left';
		}else{img.style.styleFloat = 'left';}
	img.style.width = '80%';
	img.style.textAlign = 'right';
	var actImg = document.createElement('img');
	actImg.src = imgPath;
	actImg.onclick = function(){btncancel()};
	actImg.style.height = '18px';
	actImg.style.width = '18px';
	img.appendChild(actImg);
	mtitle.appendChild(m2);
	mtitle.appendChild(img);
	mbox.appendChild(mtitle);
	mtitle.onmousedown = function() { mouse_down();return true; }
	mbox.onmouseup = function() {  mouse_up();return true; }
/*******Creating the message div*****/
	
	msg = document.createElement("div");
	msg.id = 'confirmMessage';
	msg.style.margin = '2px 2px 2px 2px';
	msg.style.border = '1px solid #666362';
	msg.style.backgroundColor = '#FFFFFF';
	msg.style.minHeight = '50px';
	msg.style.minWidth = '320px';
	msg.style.padding = '10px 10px 10px 10px';
	msg.style.textAlign = 'center';
	m = document.createElement("div");
	m.style.minHeight = '50px';
	m.style.minWidth = '320px';
	m.innerHTML = content;
	msg.appendChild(m);
	
/*******Creating the buttons*****/
	
	var button = document.createElement('div');
	button.id = 'confirmButtons';
	button.style.margin = '0 0 0 20px';
	button.innerHTML = '<button onclick="javascript: btnyes();">Yes</button>&nbsp;&nbsp;<button onclick="javascript: btnno();">No</button>';
	if(con==false){
	button.innerHTML+='&nbsp;&nbsp;<button onclick="javascript: btncancel();">Cancel</button>';
	}
	msg.appendChild(button);
	mbox.appendChild(msg);
/********************************/
}

function disableScreen(enable){//Disabling the background straight user click as the ajax takes time to process during this time we don wnt user to click 
	
	if(enable){
		scn = document.createElement('div');
		var opc = (50/100);
		var bdy = document.body;
		scn.id = 'screenblock';
		 if(bdy.scrollWidth || bdy.scrollHeight){
				scn.style.height = bdy.scrollHeight+'px';
				scn.style.width = bdy.scrollWidth+'px';
	    } else if(bdy.offsetWidth) {
	    	scn.style.height = document.body.offsetWidth+'px';
	    	scn.style.width = document.body.offsetHeight+'px';
	    } 
			else {
				scn.style.height ='100%';
				scn.style.width = '100%';
	    }   
		scn.style.top = '1px';
		scn.style.left = '1px';
		scn.style.display = 'block';
		scn.style.overflow = 'hidden';
		scn.style.backgroundColor = '#FFFFFF';
		scn.style.zIndex = '30';
		scn.style.position = 'absolute';
		//scn.innerHTML = 'j';
		document.body.appendChild(scn);
	}else{
		document.body.removeChild(scn);
	}
}

function disableAfter(){// The page will take time to load, disable after will block user after he or she click the ones they want to copy
	var sn = document.createElement('div');
	var opc = (50/100);
	var bdy = document.body;
	sn.id = 'screenblocked';
	 if(bdy.scrollWidth || bdy.scrollHeight){
		 sn.style.height = bdy.scrollHeight+'px';
		 sn.style.width = bdy.scrollWidth+'px';
    } else if(bdy.offsetWidth) {
    	sn.style.height = document.body.offsetWidth+'px';
    	sn.style.width = document.body.offsetHeight+'px';
    } 
		else {
			sn.style.height ='100%';
			sn.style.width = '100%';
    }   
	 sn.style.top = '1px';
	 sn.style.left = '1px';
	 sn.style.display = 'block';
	 sn.style.overflow = 'hidden';
	 sn.style.backgroundColor = '#FFFFFF';
	 sn.style.zIndex = '30';
	 sn.style.position = 'absolute';
	document.body.appendChild(sn);
}
function runDisable(){
	clearInterval(blockId);
}
function checkdisable(){
	if(blocks){
		var bdy = document.body;
		var sc = document.getElementById('screenblock');
		sc.style.height = bdy.scrollHeight+'px';
	}
}

function btncancel(){//Things to do when cancel
	document.body.removeChild(mbox);
	disableScreen(false);
	blocks = false;
	rep = false;
}
function btnyes(){//Things to do when yes is click
	location.href = element1;
	btncancel();
	disableAfter();
}
function btnno(){//Things to do when no is click
	if(con==true){
	 btncancel();
	 }else{
	location.href = element2;
	btncancel();
	disableAfter();
}
}
function mouse_down() {//Handle a mouse down event
	being_dragged = true;
	mtitle.style.cursor = 'pointer';
	if(nn6){
	document.onmousemove = mouser;
	}else{
	document.onmousemove = mouserx;
	}
} 

function mouse_up() {//Handle a mouse up event
	being_dragged = false;
	mtitle.style.cursor = 'auto';
	mbox.style.top = y +'px';
	mbox.style.left = x +'px';
} 
function mouserx(){
	var event = window.event;
		x= event.offsetX;
		y= event.offsetY;
 if(being_dragged == true) { //
  document.getElementById(mbox.id).style.top = y +'px'; //
  document.getElementById(mbox.id).style.left = x +'px'; //
 } //
}
function mouser(event){//Handle on mouse move event
	if(event.offsetX || event.offsetY) {
		x= event.offsetX;
		y= event.offsetY;
		}
		else {
		x= event.pageX;
		y= event.pageY;
		}
 if(being_dragged == true) { //
  document.getElementById(mbox.id).style.top = y +'px'; //
  document.getElementById(mbox.id).style.left = x +'px'; //
 } //
} 
