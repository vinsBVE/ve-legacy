<?php
if($val=="LangueNOK" || $val=="LangueOK"){
    $sql="UPDATE PDF SET RecoLgStatut = '".$val."', MAJ = NOW( ) WHERE PDF.ID ='".$IDPdf."'";
    //echo $sql;
    $r = mysql_load_balanced_query($sql);
}
?>
<script language='javascript'>
window.close();
</script>