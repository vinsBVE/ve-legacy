<?php
/**
 * Header Tag.
 */

$tabHeader = $objUrl->getHeaders();
if ($tabHeader) {
    foreach ($tabHeader as $h => $val) {
        if ($val) {
            eval('$headerTags[$h] = ' . $val . ';');
            $NoteDebug->Comment('  $headerTags[' . $h . ']<br>' . $val . '<br>' . $headerTags[$h] . '<br>');
        }
    }
}

if (!$headerTags['Title']) {
    $headerTags['Title'] = Translate(146);
} else {
    $headerTags['Title'] = LibString::removeHTML(html_entity_decode($headerTags['Title'], ENT_COMPAT, PROJECT_CHARSET));
}

if (!isset($headerTags['Description'])) {
    $headerTags['Description'] = $SITE_LABEL . ' . ' . $tabCorresLgDomaine[$l] . ' - ' .Translate(544);
} else {
    $headerTags['Description'] = $headerTags['Description'] . ' - ' . $SITE_LABEL . ' . ' . $tabCorresLgDomaine[$l];
}

if (!isset($headerTags['Abstract'])) {
    $headerTags['Abstract'] = Translate(544);
}

if (!isset($headerTags['Keywords'])) {
    $headerTags['Keywords'] = Translate(543);
}

/*
 * VLR 21/08/2008
 *
 * on ne met pas de valeur par default, mais si on a quelque chose comme noindex
 * ou nofollow, là on écrit la <meta>
 *
 * ex: la page liens utiles
 *
 * if(!$headerTags['Robots']) $headerTags['Robots'] = 'index,follow';
*/

$avant = strtotime(date('Y-m-d H:i:s', mktime(0, 0, 0, date('m'), date('d') - 2, date('Y'))));
if (!$headerTags['Last-Modified']) {
    // RFC 822 formatted date.
    $headerTags['Last-Modified'] = date('r', $avant);
}

if (!$headerTags['Date-Revision-yyyymmdd']) {
    $headerTags['Date-Revision-yyyymmdd'] = date('Ymd', $avant);
}

// Les Metas Tags de validation google.
$googleValidationMetaTags = array(
    'di' => array(
        'En' => 'BasKh_kNpj_QKHlG0XODdRlJZkH_mBnMZtB8U5Fwjdw',
        'De' => 'IvF5I6BXpmq6iiJQKjmxmCp-gmbNEKIjJLXHMooeBVM',
        'Fr' => '--7hf3t-Cv1jqpxzbSt0lLfiAi7KxrquE-DklCoNfCY',
        'It' => '0E67mC8fSEUBQmtFJADsP5Iy1cYh-rFLM0ggE8cwfUk',
        'Es' => '7iX7x0EoHKDg0EJ_BmD2M7EogtvHRXKAVuBIwDNcV9U'
    ),
    'ne' => array(
        'En' => 'ZB3YZP5b_mcAKqgKet_wIiz_xOWeTK72yvGP57Dy2nE',
        'De' => 'rgeexcskx-eGulEDSz8TSlvI2TrU9DeG6fPeMq8PgcA',
        'Fr' => '3ZgBYHpCqJ7GO_lWA2_a-lGxcF2JXq9zxYzC3x6arNs',
        'It' => 'iKM0-HRj-hoPWHfSHQ1Yx-vARuSV5kCbewud4kXs6Y8',
        'Es' => 'XCD1xSwKpRJYAIt82p0TqwDdefrRMd8cXebxo6KEL4U'
    ),
    'me' => array(
        'En' => 'z7UiFf3cG9iAAm1-AkXCIIG7VwKf7KFqAUJ3AF5jTfM',
        'De' => 'YkBodfD6_g2zNVNFqj387Ud0cYn5GNVaJcczuzVkt9Q',
        'Fr' => 'W2sFFMT66Tu2NYWn1uBFWoian0S96JbEzRBA3c5AZhc',
        'It' => 'CqWr1KAYizFT5_6e3lcBxTEG2bMeW7swF4S7YrdfGuo',
        'Es' => 'NumFZSOvn1_tjJaTmlbqOry29IxrrjWsUJ83zCSdWwI'
    ),
    'ae' => array(
        'En' => 'Ea1Zl9LLWK5AaOo1V5hQqEGfxPr69130E37hmlKG3Aw',
        'De' => 'Ct18EzYMDD6WqhZCDT332SE0W6EGssRqA0DoUVXNZZg',
        'Fr' => 'OOlcYOOCK2FIzpVKAOXLzDXQFroPyiQWyrHcnYEYvO4',
        'It' => 'inHnbp1HswkArAeZjs3UbLHrG--SLtCXboX2OaZDsMM',
        'Es' => 'y4VErh7TbwcBp6Fu66G9FZKNt4IRp7n3pbzkmPIX1l0'
    )
);

if (ucfirst(strtolower($l))) {
    $tmpLg = $l;
} else {
    $tmpLg = 'En';
}

$headerTags['google-site-verification'] = $googleValidationMetaTags[strtolower($SITE_ID)][$tmpLg];

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
        <title><?=$headerTags['Title']?></title>
        <meta http-equiv="Content-Language" content="<?=$tmpLg?>">
        <meta name="google-site-verification" content="<?=$headerTags['google-site-verification']?>">
        <meta name="Description" content="<?=$headerTags['Description']?>">
<?php
if (($headerTags['URLImage']) && ($headerTags['URLThumb']) && ($headerTags['URLVideo'])) {
?>
        <link rel="image_src" type="image/jpeg" href="<?=$headerTags['URLImage']?>">
        <link rel="thumbnail" type="image/jpeg" href="<?=$headerTags['URLThumb']?>">
        <link rel="video_src" href="<?=$headerTags['URLVideo']?>">
<?php
}

/*
 * Si UrlTgXXX->getHeaderHtml() nous indique de ne pas referencer, archiver,
 * suivre les liens de la page, on affiche la balise meta qui va bien, si c'est gere par robots.txt
*/

if (preg_match('/no(index|archive|follow)/', $headerTags['Robots'])) {
    echo '<meta name="Robots" content="' . $headerTags['Robots'] . '">';
}

$__GLOB__->getCSM()->registerCssFile("/scripts/css/header_tags.tpl.css");
?>
<link rel="shortcut icon" type="image/x-icon" href="/favicon.ico" />
