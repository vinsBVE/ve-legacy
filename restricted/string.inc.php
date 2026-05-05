<?php

function getSpecialCharacters($extra = '')
{
    return '® ™ ø @ # ~ ± µ ó ú í ñ á ' . $extra;
}

function getSpecialCharactersExtended($extra = '')
{
    return '² ³ © • ' . getSpecialCharacters('Ω λ € Α Β Γ Δ Ε Ζ Η Θ Ι Κ Λ Μ Ν Ξ Ο Π Ρ Σ Τ Υ Φ Χ Ψ Ω α β γ δ ε ζ η θ ι κ λ μ ν ξ ο π ρ ς σ τ υ φ χ ψ ω ' . $extra);
}

/**
 * Retourne le code html permettant d'afficher une liste de caractère spéciaux
 * @param $target boolean default true doit on afficher les "modèles de syntax"  pour des liens target blank
 * @return string
 */
function getListeDesCaracSpe($target=true) {
    $labelManager = Application::getLabelManager();
    $ret = '
    <!-- getHtml_CaracteresSpeciaux() -->
        <span style="color:#C0C0CA">
            <i>
           ' . getSpecialCharactersExtended() . '
            <br />';
    if($target)
        $ret .= '<br />
                <span>&lt;a href=http://www.xxxx.com target=_blank&gt;www.xxxx.com&lt;/a&gt;</span>';
    $ret .= '
            </i>
        </span>
    <!-- -->';
    return $ret;
}

/**
 * Remplace le pseudo unicode par leur entités html
 *
 * @desc FIX pour IE et jQuery BUG#2321
 *       called by FicheSociete_ModifIDP.php
 *
 * @param string $value
 * @return string
 */
function replaceUnicodeToHtml($value)
{
    $cleanedValue = preg_replace('/%(u[0-9A-Fa-f]{4})/e',"'&#'.hexdec('$1').';'",$value);
    return $cleanedValue;
}
?>
