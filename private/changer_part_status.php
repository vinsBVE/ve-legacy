<?php

if(
	Application::isSetRequestParameter('todo')
	&& Application::getRequestParameterValue('todo') == 'validate_onoff_priority'
	&& Application::isSetRequestParameter('onoff')
	&& Application::isSetRequestParameter('priorite')
){
	$offline = array();
	$online = array();
	$onoff_init = Application::getRequestParameterValue('onoff_init');
	while (list($refpart,$old_status) = each($onoff_init) ){
		if($old_status != $onoff[$refpart]) {
			if($onoff[$refpart] == 0){
				$offline[] = $refpart;
			}
			if($onoff[$refpart] == -1){
				$online[] = $refpart;
			}
		}
	}

	die("<script language='javascript'>window.close();</script>");
}

?>