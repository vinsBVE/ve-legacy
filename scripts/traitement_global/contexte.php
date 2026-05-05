<?php

if(Application::doProcess()){

	//On récupere les parametres contenus dans l'url
	$tab_param = Application::getCurrentUrlTool()->getArgs();
	if($tab_param){
		foreach ($tab_param as $nom_var => $val_var){
			$$nom_var = $val_var;
			Application::getNoteDebug()->Comment(" Args : ".$nom_var." = ".$val_var." ");
		}
    }
	
	//Gestion du contexte de la page
	$info_contexte = Application::getCurrentUrlTool()->getContext();
	Application::getNoteDebug()->Comment(" PréContexte = ".$info_contexte." ");
    if($info_contexte){
        $cmd = "\$Contexte = ".$info_contexte.";  ";
		@eval($cmd);
		Application::getNoteDebug()->Comment(" Contexte = ".$Contexte." ");
	}
	
	//Gestion des evals comp
    $tab_aevaluer = Application::getCurrentUrlTool()->getEvalComp();
    if($tab_aevaluer){
        foreach ($tab_aevaluer as $n => $cmd){
            @eval($cmd);
			Application::getNoteDebug()->Comment(" EvalComp : ".$n." : ".$cmd." ");
		}
	}
}

?>
