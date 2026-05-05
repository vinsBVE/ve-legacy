<?php

if(isset($_GET['soc'])) {
    
    $idSoc = $_GET['soc'];
    
    if(isset($_GET['front'])) {
        $SITE_NAME="www";
    }
    
    if(isset($_GET['mydel'])) {
        unlink($_GET['mydel']);
        echo("SUPPRESSION DU FICHIER: ".$_GET['mydel']."<br/><br/>");
    } else {
        echo("Pas de delete<br/>");
    }
    
    $base = '/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID;
    

exec("ls ".$base."/logo-b/*".$idSoc."*.*",$tab_out_global);
exec("ls ".$base."/logo-g/*".$idSoc."*.*",$tab_out_global);
exec("ls ".$base."/logo-p/*".$idSoc."*.*",$tab_out_global);
exec("ls ".$base."/logo-pp/*".$idSoc."*.*",$tab_out_global);
exec("ls ".$base."/logo-fo/*".$idSoc."*.*",$tab_out_global);
exec("ls ".$base."/logo-vo/*".$idSoc."*.*",$tab_out_global);


?>

<table cellspacing="1" cellpadding="4" border="1">
<tr><td align="center">fileAtime</td><td align="center">fileCtime</td><td align="center">fileMtime</td><td align="center">FICHIER</td><td>img</td><td>delete</td></tr>
<?php

foreach($tab_out_global as $fich) {
    //$exploFich = explode("/",$fich);
    //echo($exploFich[count($exploFich)-1]."<br/>");
    
    preg_match("/[0-9]+/",$fich,$regs);
    if($regs[0]==$idSoc) {
    
        $tab_expl = explode("/home/dirind/www/$SITE_NAME/",$fich);
    
        echo("<tr>");
        echo("<td>".date("d m Y H:i:s",fileatime($fich))."</td>"); 
        echo("<td>".date("d m Y H:i:s",filectime($fich))."</td>"); 
        echo("<td>".date("d m Y H:i:s",filemtime($fich))."</td>"); 
        echo("<td>".$tab_expl[1]."</td>");
        echo("<td><img src=\"../../".$tab_expl[1]."\" width=\"40\" height=\"30\" /></td>");
        echo('<td> <b><a style="color:#FF0000;" href="?soc='.$idSoc.'&mydel='.rawurlencode($fich).'">X</a></b> </td>');
        echo("</tr>");

    }
    
}
?>
</table>

<a href="?soc=<?php echo($idSoc);?>"><b>ACTUALISER</b></a>

<?php

    
} else {
    echo('Paramétrage absent<br/>');
}

?>
