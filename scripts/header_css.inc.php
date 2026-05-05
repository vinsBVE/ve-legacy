<?php
//les includes de scripts css
if(is_array($__GLOB__->tabGlobals["IncCSS"]) && count($__GLOB__->tabGlobals["IncCSS"])>0){
	foreach ($__GLOB__->tabGlobals["IncCSS"] as $key => $val){
		if (mb_strpos($val, "<style", 0, PROJECT_CHARSET) !== false) {
            echo $val;
        } else {
       	   	$__GLOB__->getCSM()->registerCssFile($val);
        }
	}
	if($__PDF__){
		echo $__GLOB__->getCSM()->renderCssFiles();
	}
}