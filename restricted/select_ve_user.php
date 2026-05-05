<?php
error_reporting(E_NONE);
/*
 * Created on 7 déc. 07
 *
 * To change the template for this generated file go to
 * Window - Preferences - PHPeclipse - PHP - Code Templates
 */

    $sql = "SELECT
                DISTINCT ID
            FROM
                common.SignatureVE
            WHERE
                ID!='Default' AND isAnActiveUser = 1
            ORDER BY ID";
    $res = mysql_load_balanced_query($sql);
    $select = '<select id="user" name="user" >'."\n";
    $select.= '    <option value="---" style="font-style:italic;" >-- Veuillez selectionner un utilisateur --</option>'."\n";
    $user = (isset($_COOKIE['VE_USER']) ? $_COOKIE['VE_USER'] : false);

    if($res and mysql_num_rows($res)>0){
        while($row = mysql_fetch_assoc($res)){
            $selected = ($row['ID']==$user?'selected="selected"':'');
        	$select.= '                <option value="'.$row['ID'].'" '.$selected.' >'.$row['ID'].'</option>'."\n";
        }
    }
    $select.='            </select>'."\n";

    $params = explode('@@', $url_asked);
    //on decoupe les parametres
    $form_params = array('action'=>array(), 'first'=>'', 'get'=>array(), 'post'=>array(), 'total'=>$url_asked);
    foreach($params as $n=>$param){
        if($n==0){
            $form_params['action']=$param;
        }else{
            if(preg_match("/([123])([^ ]{1,})=(.*)/", $param, $out)){
                switch($out[1]){
                	case '1':
                        $form_params['first']=$out[2].'='.$out[3];
                    break;
                    case '2':
                        $form_params['get'][$out[2]]=$out[3];
                    break;
                    case '3':
                        $form_params['post'][$out[2]]=$out[3];
                    break;
                }
            }
        }
    }

    //on recrée un formulaire

        //target
        $action = "https://".$form_params['action']."?".$form_params['first'];
        foreach($form_params['get'] as $k=>$v){
        	if($k !== 'user')
        		$action.='&'.$k.'='.$v;
        }

        //hiddens
        $hiddens = '';
        foreach($form_params['post'] as $k=>$v){
            if($k!='user')	$hiddens.='<input type="hidden" id="'.$k.'"  name="'.$k.'" value="'.$v.'" />'."\n";
        }

	$old = '';
    if(isset($old_user) && !empty($old_user) && ($old_user != 'undefined')) {
    	$old='<p>L\'utilisateur <strong style="color:blue">'.$old_user.'</strong> est invalide</p>';
    }

    $change = '';
    if(isset($change_user) && !empty($change_user)) {
    	$change='<p>Souhaitez-vous vous relogger en <strong style="color:blue">'.$change_user.'</strong>?<br/>(Actuellement <strong>'.$_COOKIE['VE_USER'].'</strong>)</p>';
    }

?>
<html>
    <head>
        <title>Qui etes vous?</title>
        <style type="text/css">
            body{
            	font-family:Verdana,helvetica,sans-serif;
            }
        </style>
        <script src="/scripts/cookies.fun.js" type="text/javascript"></script>
        <script>
            function selectUser(_user){
                if(_user=='undefined' || _user=='' || _user==undefined){
	                var _select = document.getElementById('user');
    	            var _selectedValue = _select.options[_select.selectedIndex].value;
                }else{
                	var _selectedValue = _user;
                }
                if(_selectedValue!='---'){
                    expires = new Date(<?=date('Y')+1?>,<?=date('m')?>,<?=date('d')?>);
                    SetCookie('VE_USER', _selectedValue, expires, '/', '.<?=make_fin_url($l, $SITE_ID)?>');
					document.forms['redirect'].submit();
                }
            }
        </script>

    </head>
    <body>
        <form id="redirect" action="<?=$action?>" method="post" enctype="text/plain">
            <?=$hiddens?>
        </form>
        <center>
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <h5>
            <?php
            if(!isset($change_user) || empty($change_user)) {
            	echo 'Le paramètre "user" de l\'URL est absent ou incorrect, veuillez vous identifier.
            	Le but est de logger les modifications <strong>INTERNES</strong> sur les fiches sociétés.';
			}
			?>
            </h5>
            <fieldset style="width:400px;">
                <legend align=top>Identification utilisateur</legend>
                <?= $old ?>
                <?= $change ?>

                <br />
                <?php if(!isset($change_user) || empty($change_user)){ ?>
	                <?= $select ?> <input type="button" onclick="selectUser();" value="OK" />
    			<?php }else{ ?>
    				<input type="button" onclick="selectUser('<?=$change_user?>');" value="Oui" />
    				<input type="button" onclick="selectUser('<?=$user?>');" value="Non" />
    			<?php } ?>
                <br />
                <br />
            </fieldset>
        </center>

    </body>
</html>
