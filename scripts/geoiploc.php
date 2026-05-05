<?php


function getCountryFromIP($ip, $type = "code")
{
	global $geoip;
require_once("/home/dirind/www/".Application::getSiteName(). "/data_" . Application::getSiteId() . "/geoiploc.data.php");




 $geoip['geoipcntry'] = array('AD' => 'AND', 'AE' => 'ARE', 'AF' => 'AFG', 'AG' => 'ATG', 'AI' => 'AIA'
  , 'AL' => 'ALB', 'AM' => 'ARM', 'AN' => 'ANT', 'AO' => 'AGO', 'AP' => 'AFR'
  , 'AR' => 'ARG', 'AS' => 'ASM', 'AT' => 'AUT', 'AU' => 'AUS', 'AW' => 'ABW'
  , 'AX' => 'ALA', 'AZ' => 'AZE', 'BA' => 'BIH', 'BB' => 'BRB', 'BD' => 'BGD'
  , 'BE' => 'BEL', 'BF' => 'BFA', 'BG' => 'BGR', 'BH' => 'BHR', 'BI' => 'BDI'
  , 'BJ' => 'BEN', 'BM' => 'BMU', 'BN' => 'BRN', 'BO' => 'BOL', 'BR' => 'BRA'
  , 'BS' => 'BHS', 'BT' => 'BTN', 'BW' => 'BWA', 'BY' => 'BLR', 'BZ' => 'BLZ'
  , 'CA' => 'CAN', 'CD' => 'COD', 'CF' => 'CAF', 'CG' => 'COG', 'CH' => 'CHE'
  , 'CI' => 'CIV', 'CK' => 'COK', 'CL' => 'CHL', 'CM' => 'CMR', 'CN' => 'CHN'
  , 'CO' => 'COL', 'CR' => 'CRI', 'CU' => 'CUB', 'CV' => 'CPV', 'CY' => 'CYP'
  , 'CZ' => 'CZE', 'DE' => 'DEU', 'DJ' => 'DJI', 'DK' => 'DNK', 'DO' => 'DOM'
  , 'DZ' => 'DZA', 'EC' => 'ECU', 'EE' => 'EST', 'EG' => 'EGY', 'ER' => 'ERI'
  , 'ES' => 'ESP', 'ET' => 'ETH', 'EU' => 'EU', 'FI' => 'FIN', 'FJ' => 'FJI'
  , 'FM' => 'FSM', 'FO' => 'FRO', 'FR' => 'FRA', 'GA' => 'GAB', 'GB' => 'GBR'
  , 'GD' => 'GRD', 'GE' => 'GEO', 'GF' => 'GUF', 'GG' => 'GGY', 'GH' => 'GHA'
  , 'GI' => 'GIB', 'GL' => 'GRL', 'GM' => 'GMB', 'GN' => 'GIN', 'GP' => 'GLP'
  , 'GQ' => 'GNQ', 'GR' => 'GRC', 'GT' => 'GTM', 'GU' => 'GUM', 'GW' => 'GNB'
  , 'GY' => 'GUY', 'HK' => 'HKG', 'HN' => 'HND', 'HR' => 'HRV', 'HT' => 'HTI'
  , 'HU' => 'HUN', 'ID' => 'IDN', 'IE' => 'IRL', 'IL' => 'ISR', 'IM' => 'IMN'
  , 'IN' => 'IND', 'IO' => 'IOT', 'IQ' => 'IRQ', 'IR' => 'IRN', 'IS' => 'ISL'
  , 'IT' => 'ITA', 'JE' => 'JEY', 'JM' => 'JAM', 'JO' => 'JOR', 'JP' => 'JPN'
  , 'KE' => 'KEN', 'KG' => 'KGZ', 'KH' => 'KHM', 'KI' => 'KIR', 'KN' => 'KNA'
  , 'KP' => 'PRK', 'KR' => 'KOR', 'KW' => 'KWT', 'KY' => 'CYM', 'KZ' => 'KAZ'
  , 'LA' => 'LAO', 'LB' => 'LBN', 'LC' => 'LCA', 'LI' => 'LIE', 'LK' => 'LKA'
  , 'LR' => 'LBR', 'LS' => 'LSO', 'LT' => 'LTU', 'LU' => 'LUX', 'LV' => 'LVA'
  , 'LY' => 'LBY', 'MA' => 'MAR', 'MC' => 'MCO', 'MD' => 'MDA', 'ME' => 'MNE'
  , 'MF' => 'MAF', 'MG' => 'MDG', 'MH' => 'MHL', 'MK' => 'MKD', 'ML' => 'MLI'
  , 'MM' => 'MMR', 'MN' => 'MNG', 'MO' => 'MAC', 'MP' => 'MNP', 'MR' => 'MRT'
  , 'MS' => 'MSR', 'MT' => 'MLT', 'MU' => 'MUS', 'MV' => 'MDV', 'MW' => 'MWI'
  , 'MX' => 'MEX', 'MY' => 'MYS', 'MZ' => 'MOZ', 'NA' => 'NAM', 'NC' => 'NCL'
  , 'NE' => 'NER', 'NF' => 'NFK', 'NG' => 'NGA', 'NI' => 'NIC', 'NL' => 'NLD'
  , 'NO' => 'NOR', 'NP' => 'NPL', 'NR' => 'NRU', 'NU' => 'NIU', 'NZ' => 'NZL'
  , 'OM' => 'OMN', 'PA' => 'PAN', 'PE' => 'PER', 'PF' => 'PYF', 'PG' => 'PNG'
  , 'PH' => 'PHL', 'PK' => 'PAK', 'PL' => 'POL', 'PM' => 'SPM', 'PR' => 'PRI'
  , 'PS' => 'PSE', 'PT' => 'PRT', 'PW' => 'PLW', 'PY' => 'PRY', 'QA' => 'QAT'
  , 'RE' => 'REU', 'RO' => 'ROM', 'RS' => 'SRB', 'RU' => 'RUS', 'RW' => 'RWA'
  , 'SA' => 'SAU', 'SB' => 'SLB', 'SC' => 'SYC', 'SD' => 'SDN', 'SE' => 'SWE'
  , 'SG' => 'SGP', 'SI' => 'SVN', 'SK' => 'SVK', 'SL' => 'SLE', 'SM' => 'SMR'
  , 'SN' => 'SEN', 'SO' => 'SOM', 'SR' => 'SUR', 'SV' => 'SLV', 'SY' => 'SYR'
  , 'SZ' => 'SWZ', 'TC' => 'TCA', 'TD' => 'TCD', 'TG' => 'TGO', 'TH' => 'THA'
  , 'TJ' => 'TJK', 'TK' => 'TKL', 'TL' => 'TLS', 'TM' => 'TKM', 'TN' => 'TUN'
  , 'TO' => 'TON', 'TR' => 'TUR', 'TT' => 'TTO', 'TV' => 'TUV', 'TW' => 'TWN'
  , 'TZ' => 'TZA', 'UA' => 'UKR', 'UG' => 'UGA', 'US' => 'USA', 'UY' => 'URY'
  , 'UZ' => 'UZB', 'VA' => 'VAT', 'VC' => 'VCT', 'VE' => 'VEN', 'VG' => 'VGB'
  , 'VI' => 'VIR', 'VN' => 'VNM', 'VU' => 'VUT', 'WF' => 'WLF', 'WS' => 'WSM'
  , 'YE' => 'YEM', 'ZA' => 'ZAF', 'ZM' => 'ZMB', 'ZW' => 'ZWE', 'ZZ' => 'ZZZ'
  );

$geoip['geoipcountry'] = array('AD' => 'Andorra', 'AE' => 'United Arab Emirates', 'AF' => 'Afghanistan', 'AG' => 'Antigua and Barbuda', 'AI' => 'Anguilla'
  , 'AL' => 'Albania', 'AM' => 'Armenia', 'AN' => 'Netherlands Antilles', 'AO' => 'Angola', 'AP' => 'Non-spec Asia Pas Location'
  , 'AR' => 'Argentina', 'AS' => 'American Samoa', 'AT' => 'Austria', 'AU' => 'Australia', 'AW' => 'Aruba'
  , 'AX' => 'Åland Islands', 'AZ' => 'Azerbaijan', 'BA' => 'Bosnia and Herzegowina', 'BB' => 'Barbados', 'BD' => 'Bangladesh'
  , 'BE' => 'Belgium', 'BF' => 'Burkina Faso', 'BG' => 'Bulgaria', 'BH' => 'Bahrain', 'BI' => 'Burundi'
  , 'BJ' => 'Benin', 'BM' => 'Bermuda', 'BN' => 'Brunei Darussalam', 'BO' => 'Bolivia', 'BR' => 'Brazil'
  , 'BS' => 'Bahamas', 'BT' => 'Bhutan', 'BW' => 'Botswana', 'BY' => 'Belarus', 'BZ' => 'Belize'
  , 'CA' => 'Canada', 'CD' => 'Congo The Democratic Republic of The', 'CF' => 'Central African Republic', 'CG' => 'Congo', 'CH' => 'Switzerland'
  , 'CI' => 'Cote D\'ivoire', 'CK' => 'Cook Islands', 'CL' => 'Chile', 'CM' => 'Cameroon', 'CN' => 'China'
  , 'CO' => 'Colombia', 'CR' => 'Costa Rica', 'CU' => 'Cuba', 'CV' => 'Cape Verde', 'CY' => 'Cyprus'
  , 'CZ' => 'Czech Republic', 'DE' => 'Germany', 'DJ' => 'Djibouti', 'DK' => 'Denmark', 'DO' => 'Dominican Republic'
  , 'DZ' => 'Algeria', 'EC' => 'Ecuador', 'EE' => 'Estonia', 'EG' => 'Egypt', 'ER' => 'Eritrea'
  , 'ES' => 'Spain', 'ET' => 'Ethiopia', 'EU' => 'European Union', 'FI' => 'Finland', 'FJ' => 'Fiji'
  , 'FM' => 'Micronesia Federated States of', 'FO' => 'Faroe Islands', 'FR' => 'France', 'GA' => 'Gabon', 'GB' => 'United Kingdom'
  , 'GD' => 'Grenada', 'GE' => 'Georgia', 'GF' => 'French Guiana', 'GG' => 'Guernsey', 'GH' => 'Ghana'
  , 'GI' => 'Gibraltar', 'GL' => 'Greenland', 'GM' => 'Gambia', 'GN' => 'Guinea', 'GP' => 'Guadeloupe'
  , 'GQ' => 'Equatorial Guinea', 'GR' => 'Greece', 'GT' => 'Guatemala', 'GU' => 'Guam', 'GW' => 'Guinea-bissau'
  , 'GY' => 'Guyana', 'HK' => 'Hong Kong', 'HN' => 'Honduras', 'HR' => 'Croatia (LOCAL Name: Hrvatska)', 'HT' => 'Haiti'
  , 'HU' => 'Hungary', 'ID' => 'Indonesia', 'IE' => 'Ireland', 'IL' => 'Israel', 'IM' => 'Isle of Man'
  , 'IN' => 'India', 'IO' => 'British Indian Ocean Territory', 'IQ' => 'Iraq', 'IR' => 'Iran', 'IS' => 'Iceland'
  , 'IT' => 'Italy', 'JE' => 'Jersey', 'JM' => 'Jamaica', 'JO' => 'Jordan', 'JP' => 'Japan'
  , 'KE' => 'Kenya', 'KG' => 'Kyrgyzstan', 'KH' => 'Cambodia', 'KI' => 'Kiribati', 'KN' => 'Saint Kitts and Nevis'
  , 'KP' => 'Korea Democratic People\'s Republic of', 'KR' => 'Korea Republic of', 'KW' => 'Kuwait', 'KY' => 'Cayman Islands', 'KZ' => 'Kazakhstan'
  , 'LA' => 'Lao People\'s Democratic Republic', 'LB' => 'Lebanon', 'LC' => 'Saint Lucia', 'LI' => 'Liechtenstein', 'LK' => 'Sri Lanka'
  , 'LR' => 'Liberia', 'LS' => 'Lesotho', 'LT' => 'Lithuania', 'LU' => 'Luxembourg', 'LV' => 'Latvia'
  , 'LY' => 'Libyan Arab Jamahiriya', 'MA' => 'Morocco', 'MC' => 'Monaco', 'MD' => 'Moldova', 'ME' => 'Montenegro'
  , 'MF' => 'Saint Martin', 'MG' => 'Madagascar', 'MH' => 'Marshall Islands', 'MK' => 'Macedonia', 'ML' => 'Mali'
  , 'MM' => 'Myanmar', 'MN' => 'Mongolia', 'MO' => 'Macau', 'MP' => 'Northern Mariana Islands', 'MR' => 'Mauritania'
  , 'MS' => 'Montserrat', 'MT' => 'Malta', 'MU' => 'Mauritius', 'MV' => 'Maldives', 'MW' => 'Malawi'
  , 'MX' => 'Mexico', 'MY' => 'Malaysia', 'MZ' => 'Mozambique', 'NA' => 'Namibia', 'NC' => 'New Caledonia'
  , 'NE' => 'Niger', 'NF' => 'Norfolk Island', 'NG' => 'Nigeria', 'NI' => 'Nicaragua', 'NL' => 'Netherlands'
  , 'NO' => 'Norway', 'NP' => 'Nepal', 'NR' => 'Nauru', 'NU' => 'Niue', 'NZ' => 'New Zealand'
  , 'OM' => 'Oman', 'PA' => 'Panama', 'PE' => 'Peru', 'PF' => 'French Polynesia', 'PG' => 'Papua New Guinea'
  , 'PH' => 'Philippines', 'PK' => 'Pakistan', 'PL' => 'Poland', 'PM' => 'St. Pierre and Miquelon', 'PR' => 'Puerto Rico'
  , 'PS' => 'Palestinian Territory Occupied', 'PT' => 'Portugal', 'PW' => 'Palau', 'PY' => 'Paraguay', 'QA' => 'Qatar'
  , 'RE' => 'Reunion', 'RO' => 'Romania', 'RS' => 'Serbia', 'RU' => 'Russia', 'RW' => 'Rwanda'
  , 'SA' => 'Saudi Arabia', 'SB' => 'Solomon Islands', 'SC' => 'Seychelles', 'SD' => 'Sudan', 'SE' => 'Sweden'
  , 'SG' => 'Singapore', 'SI' => 'Slovenia', 'SK' => 'Slovakia (SLOVAK Republic)', 'SL' => 'Sierra Leone', 'SM' => 'San Marino'
  , 'SN' => 'Senegal', 'SO' => 'Somalia', 'SR' => 'Suriname', 'SV' => 'El Salvador', 'SY' => 'Syrian Arab Republic'
  , 'SZ' => 'Swaziland', 'TC' => 'Turks and Caicos Islands', 'TD' => 'Chad', 'TG' => 'Togo', 'TH' => 'Thailand'
  , 'TJ' => 'Tajikistan', 'TK' => 'Tokelau', 'TL' => 'Timor-leste', 'TM' => 'Turkmenistan', 'TN' => 'Tunisia'
  , 'TO' => 'Tonga', 'TR' => 'Turkey', 'TT' => 'Trinidad and Tobago', 'TV' => 'Tuvalu', 'TW' => 'Taiwan; Republic of China (ROC)'
  , 'TZ' => 'Tanzania United Republic of', 'UA' => 'Ukraine', 'UG' => 'Uganda', 'US' => 'United States', 'UY' => 'Uruguay'
  , 'UZ' => 'Uzbekistan', 'VA' => 'Holy See (VATICAN City State)', 'VC' => 'Saint Vincent and The Grenadines', 'VE' => 'Venezuela', 'VG' => 'Virgin Islands (BRITISH)'
  , 'VI' => 'Virgin Islands (U.S.)', 'VN' => 'Viet Nam', 'VU' => 'Vanuatu', 'WF' => 'Wallis and Futuna Islands', 'WS' => 'Samoa'
  , 'YE' => 'Yemen', 'ZA' => 'South Africa', 'ZM' => 'Zambia', 'ZW' => 'Zimbabwe', 'ZZ' => 'Reserved'
  );

$geoipcount = count($geoip['ipfrom']);
	if (mb_strpos($ip, ".", 0, PROJECT_CHARSET) === false)
    return "";

  $ip = mb_substr("0000000000" . sprintf("%u", ip2long($ip)), -10, NULL, PROJECT_CHARSET);
  $ipn = base64_encode($ip);

  //Disable old Global caching mechanism
  /*if(isset($geoipcache[$ipn])) // search in cache
  {
    $ct = $geoipcache[$ipn];
  }*/
/* else // search in IP Address array
  {*/


    $from = 0;
    $upto = $geoipcount;
    $ct   = "ZZ"; // default: Reserved or Not Found

    // simple binary search within the array for given text-string within IP range
    while($upto > $from)
    {
      $idx = $from + intval(($upto - $from)/2);
      $loip = mb_substr("0000000000" . $geoip['ipfrom'][$idx], -10, NULL, PROJECT_CHARSET);
      $hiip = mb_substr("0000000000" . $geoip['ipto'][$idx], -10, NULL, PROJECT_CHARSET);

      if($loip <= $ip && $hiip >= $ip)
      {
        $ct = $geoip['codepays'][$idx];
        break;
      }
      else if($loip > $ip)
      {
        if($upto == $idx)
          break;
        $upto = $idx;
      }
      else if($hiip < $ip)
      {
        if($from == $idx)
          break;
        $from = $idx;
      }
    }

    // cache the country code
 //   $geoipcache[$ipn] = $ct;

  //} //old caching else block

  $type = trim(mb_strtolower($type, PROJECT_CHARSET));

  if($type == "abbr")
    $ct = $geoip['geoipcntry'][$ct];
  else if($type == "name")
    $ct = $geoip['geoipcountry'][$ct];

  return $ct;

}
?>
