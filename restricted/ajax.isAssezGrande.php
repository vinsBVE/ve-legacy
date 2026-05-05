<?php
//if image is big enought, the text to change the photo is displayed in blue
//else it is displayed in red
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

$product = new BClassProduct($prod);

if (TRUE === $product->hasCorrectDimension()) {
    print('#0000FF');
} else {
    print('#FF0000');
}

unset($product);
exit;
?>