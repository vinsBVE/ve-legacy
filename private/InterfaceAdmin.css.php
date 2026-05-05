body,
table,
span,
div {
    margin: 0px;
    padding: 0px;
    font-family: Verdana, Arial, Helvetica, sans-serif;
}

body {
    background-color: <?php echo $SITE_BGCOLOR; ?>;
}

input { 
    font-size: 11px; 
}

select { 
    font-size: 11px; 
}

#title {
    text-align: center;
    padding: 8px;
    background-color: <?php echo $SITE_FGCOLOR; ?>;
    font-weight: bold;
    font-size: 12px;
    color: #E8E8E8;
}

#title a,
#title a:visited {
    font-weight: 100;
    font-size: 12px;
    color: #E8E8E8;
    text-decoration: none;
}

#title a:hover {
    color: <?php echo $SITE_BGCOLOR; ?>;
}

#contenu {}

#contenu caption {
    background-color:<?= $SITE_FGCOLOR; ?>;
    color:#343434;
    font-size:12px;
    letter_spacing:1px;
    font-weight:bold;
}

#contenu th {
    padding: 4px 2px 4px 2px;
    border-top-width: 2px;
    background-color: #DFDFDF;
    border: 1px solid <?php echo $SITE_FGCOLOR; ?>;
    font-size: 12px;
    color: #535353;
    text-transform: capitalize;
}

#contenu td {
    padding: 4px;
    border: 1px solid <?php echo $SITE_FGCOLOR; ?>;
    text-align:center;
    font-size: 11px;
}