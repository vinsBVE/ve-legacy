/***************************************/
/* Css pour l'interface de liens cassés*/
/***************************************/
body {
  margin: 0 auto;
  width:100%;
  color:#FFFFFF;
  font-family:verdana;
  font-size:12pt;
  text-align:center;
  background-color: <?php echo $SITE_BGCOLOR ?>;
}

/* Menu du haut pour l'interface IPL */
#topMenu {
  background-color: #EEEEEE;
  color: #000000;
  font-size: 10px;
  width:80%;
  margin-left:10%;
}

h1 {
  background-color: #EEEEEE;
  color: <?php echo $SITE_BGCOLOR; ?>;
  margin: 0;
  width:80%;
  margin-left:10%;
}

h1 span {
  display: block;
  font-size: 14px;
}

h1 span.switch {
  padding: 4px 0;
  font-size: 10px;
}

a {
  color : #0000ff;
  text-decoration: none;
}

a:hover {
  color:<?php echo $SITE_FGCOLOR ?>;
}

.brokenLinksResult {
  font-family: verdana;
  font-size: 10px;
  margin: auto;
  color: black;
  border-collapse: collapse;
  background-color: #EEEEEE;
  text-align: left;
  width:90%;
}

.brokenLinksResult td,
.brokenLinksResult th { 
  border: solid white 1px;
}

.titleRow {
  background-color: <?php echo $SITE_FGCOLOR ?>;
}

th {
  font-weight: bold;
  padding: 5px;
}

input {
  font-family: verdana;
  font-size: 10px;
}

#assoTechSelectForm {
  margin: 10px 0;
}

.globalControl { 
  background-color: #EEEEEE;
}

.globalControl td { 
  padding: 5px;
}

.globalControl .buttonCell { 
  background-color: <?php echo $SITE_FGCOLOR ?>;
}

.errorLink { 
  background-color: #FF0000;
  font-weight: bold;
}

.errorLink a { 
  color: black;
}

.red { 
  color: #FF0000;
}

.bold { 
  font-weight: bold;
}

.bgWhite { 
  background-color: #FFFFFF;
}

a img { 
  border: none;
}

.lotsOfWebError { 
  background-color: #FF7777;
}

.ajaxProgress { 
  width: 100%;
  height: 16px;
}

button { 
  font-size: 10px;
}
.ivpn{
	text-align:center;
}
