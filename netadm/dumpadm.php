<?php
if(isset($_GET['err'])){
    $err = urldecode($_GET['err']);
    header($err);
}else{
    $headers = getallheaders();

    foreach ($headers as $header => $value) {
        echo "$header: $value <br />\n";
    }
    echo $_SERVER['REMOTE_ADDR'] . '<br />\n';
}