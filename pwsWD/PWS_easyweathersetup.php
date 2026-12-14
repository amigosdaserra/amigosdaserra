<?php   $scrpt_vrsn_dt  = 'PWS_easyweathersetup.php|01|2021-11-30|';  # metar/aeris + extra selections + checkwx + new URL +  background + eco extra + extra rows + metoffice + snow + check_cron |release 2012_lts
# 
#-----------------------------------------------
# CREDIT - DO NOT REMOVE WITHOUT PERMISSION https://www.checkwxapi.com/
# Author:       : Wim van der Kuil
# Documentation 
#   and support : https://pwsdashboard.com/
#-----------------------------------------------
#  display source of script if requested so
#-----------------------------------------------
if (isset($_REQUEST['print']) && strtolower($_REQUEST['print']) == 'print' ) 
     {  $filenameReal = __FILE__;			
        $download_size = filesize($filenameReal);
        header('Pragma: public');
        header('Cache-Control: private');
        header('Cache-Control: no-cache, must-revalidate');
        header("Content-type: text/plain");
        header("Accept-Ranges: bytes");
        header("Content-Length: $download_size");
        header('Connection: close');
        readfile($filenameReal);
        exit;}
elseif (!isset ($_REQUEST['test'])) 
     {  ini_set('display_errors', 0);   error_reporting(0);}
header('Content-type: text/html; charset=UTF-8');
# ----------------------------- SCRIPT  SETTINGS
$my             =  basename(__FILE__);
$sttngs_fl      = './_my_settings/settings.php';
$stck_lst       = '';
#-----------------------------------------------        
# load current settings file
#-----------------------------------------------
if (is_file($sttngs_fl) )
     {  include $sttngs_fl;
        $sttngs_ldd     = true;}  
else {  $pass = $password = '12345';
        $weather        = array();
        $fill           = array('barometer_units','temp_units','rain_units', 'wind_units'); 
        foreach ($fill as $value) {$weather[$value] = $value;}
        $itsday = $used_lang = $fct_default = $DWL = '';
        $sttngs_ldd     = false;} 
# ----------------------------------------------
# Enclosing html
#
echo '<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8"/>
<title>Easyweather setup</title>
<link rel="stylesheet" type="text/css" href="css/configure_css.css" />
</head>
<body style="margin: 0 auto;">'.PHP_EOL; 
# ----------------------------------------------
if (isset($_POST['submit_pwd']))
     {  if (isset($_POST['passwd']) ) {$pass = $_POST['passwd']; } else {$pass = '';} 
        if ($pass != $password) 
             {  showForm('<b style="color: red;">EASY SETUP needs a valid password</b>');   
                exit;}

        } 
elseif (!isset($_POST['submit']) )
     {  showForm("PWS_Dashboard template setup (2012_lts)"); 
        exit; }
#else { echo '<pre>'.print_r($_REQUEST,true); exit;}
# ----------------------------------------------
# --------  dummy if lang functions did not load
if (!function_exists('lang') ) { function lang ($txt) { return ($txt);}}
#
# allowed default languages
$arr    = file ('_my_settings/languages.txt');  // this site language settings
$langs_select   = '';
$extra          = '';
foreach ($arr as $string) 
     {  if (substr($string,0,1) == '#') {continue;} // skip comments
        list ($lng_key, $lng_flag, $lng_locale, $lng_file, $lng_txt, $country_flag) = explode ('|',$string.'|||||||||');
        if (trim($lng_key) <> '')    {$lng_key    = trim($lng_key);}    else {continue;}
        if (trim($lng_flag) <> '')   {$lng_flag   = trim($lng_flag);}   else {continue;}
        if (trim($lng_locale) <> '') {$lng_locale = trim($lng_locale);} else {continue;}
        if (trim($lng_file) <> '')   {$lng_file   = trim($lng_file);}   else {continue;}
        if (trim($lng_txt) <> '')    {$lng_txt     = trim($lng_txt);}   else {continue;}
        if (trim($country_flag) <> '')    
             {  $country_flag   = trim($country_flag);}
        else {  $country_flag   = $lng_flag;}
        $lngsArr[$lng_key]=array ('flag' => $lng_flag, 'locale' => $lng_locale, 'file' => $lng_file, 'txt' => $lng_txt, 'ctrflg' => $country_flag);
        $langs_select  .= $extra .$lng_key.'#'.$lng_txt;
        $extra  = '!';
        #break;
}    #echo '<pre>'.print_r ($lngsArr, true); exit;
#
# allowed livedataFormats    # !';\n$arr_vals[]      = '
$livedata_select= '';
$extra          = '';
$arr_vals       = array();
$arr_vals[]     = 'ecoLcl#Ecowitt local upload';
$arr_vals[]     = 'AWapi#API - AmbientWeather.net';
$arr_vals[]     = 'WDapi#API - WeatherDisplay';
$arr_vals[]     = 'wf#API - WeatherFlow';
$arr_vals[]     = 'DWL_v2api#API - WeatherLink Cloud API v2';
$arr_vals[]     = 'DWL#API - WeatherLink Cloud';
$arr_vals[]     = 'wu#API - WeatherUnderground ';
$arr_vals[]     = 'wd#Clientraw - WeatherDisplay';
$arr_vals[]     = 'meteohub#Clientraw - Meteohub';
$arr_vals[]     = 'wswin#Clientraw - WSWIN';
$arr_vals[]     = 'cumulus#realtime.txt - Cumulus';
$arr_vals[]     = 'MB_rt#realtime.txt - Meteobridge';
$arr_vals[]     = 'weathercat#realtime.txt - WeatherCat';
$arr_vals[]     = 'weatherlink#realtime.txt - WeatherLink program';
$arr_vals[]     = 'weewx#realtime.txt - Weewx';
$arr_vals[]     = 'wifilogger#realtime.txt - WifiLogger';
foreach ($arr_vals as $str) {$livedata_select.=$extra.$str; $extra = '!';} # echo __LINE__.$livedata_select.$stck_lst.print_r($arr_vals,true).PHP_EOL;
#
# allowed small blocks;
$smll_blck_select       = ''; 
$extra3                 = '';
$lrg_blck_select        = ''; 
$extra6                 = '';
$fct_blck_select        = ''; 
$extraFCT               = '';
$ccn_blck_select        = ''; 
$extraCCN               = '';
include 'PWS_blocks.php'; #echo __LINE__.$stck_lst.$smll_blck_select;
foreach ($blck_type as $key => $type)
     {  if ($type == 's') 
             {  $smll_blck_select       .= $extra3.$key.'#'.$blck_setup[$key];
                $extra3 = '!';
                continue;}
        elseif ($type == 'b')
             {  $lrg_blck_select       .= $extra6.$key.'#'.$blck_setup[$key];
                $extra6 = '!';}
        elseif ($type == 'f')
             {  $fct_blck_select       .= $extraFCT.$key.'#'.$blck_setup[$key];
                $extraFCT = '!';}
        elseif ($type == 'c')
             {  $ccn_blck_select       .= $extraCCN.$key.'#'.$blck_setup[$key];
                $extraCCN = '!';}         
        continue;
 }  // eo every block  #echo __LINE__.$smll_blck_select.$lrg_blck_select;  print_r($ccn_blck_select); exit;
#
configure_now_strings();
#
$arr	        = explode  ("\n", $settings_txt);       #  echo '<pre>'.print_r($arr,true).'</pre>'.PHP_EOL; exit;
$form   = array();
foreach ($arr as $line) 
     {  if (substr($line,0,1)  <> '|') {continue;}
        $items	= explode ('|', $line);	# echo '<pre>';  print_r($items); exit;	
        if (!is_numeric ($items[1]) ) 
             {  echo '<!-- '.$my.' ('.__LINE__.'): settings text line '.$n.' skipped - nr not numeric -->'.PHP_EOL;	
                continue;}
        $nr		= $items[1];
        $text		= trim($items[2]);
        $set_wp		= $text;
        $set_region	= trim($items[3]);
        if (!isset ($items[4]) ) {      # echo $start_echo.'Error in line '.$line.$end_echo; continue;
                echo   '<!-- '.$my.' ('.__LINE__.'): Error in line '.$line.' -->'.PHP_EOL;
        }
        $set_key	= trim($items[4]);
        $set_type	= trim($items[5]);
        $set_old	= trim($items[6]);        
        $set_new        = '';
        if (isset ($$set_key) ) 
             {  $value  = $$set_key;
                if      ($value === true)  { $value = 'true';}
                elseif  ($value === false) { $value = 'false';}
                else                       { $value = $value;}
                $set_new = $set_old = $value;}
        if (!isset ($items[7]) ) 
             {  $set_values 	= ''; }
        else {	$set_values	= trim($items[7]);}
        $form [] = array ('wp' => $set_wp,'region' => $set_region,'setting' => $set_key,'type' => $set_type, 'new' => $set_new,'old' => $set_old ,'values' => $set_values);		
} // eo for each line
#echo '<pre>'.print_r($form,true); exit;
# ----------------------------------------------
# if entry-form was filled in, save all entered values to a file
#
if (isset ($_POST['submit']) )  
    {   $string = '<?php   $scrpt_vrsn_dt  = \'settings.php|01|'.gmdate ('Y-m-d').'|\'; # release 2012_lts'.PHP_EOL;
$stck_lst      .= basename(__FILE__)." (".__LINE__.") version =>".$scrpt_vrsn_dt.PHP_EOL;       // save list of loaded scrips;
# '.PHP_EOL;
        $lookup = array();
        $values = array();
        $sttng_lngth    = 22;
        $spaces = str_repeat(' ',$sttng_lngth);
        foreach ($form as $arr)
            {   if ($arr['type'] <> '#') 
                     {  $key            = $arr['setting'];
                        $lookup[$key]   = $arr['type'];}}
        $arr    = $_POST['settings']; # print_r($arr) ; exit;
        if (    !array_key_exists ('hash',$_POST)
            ||  password_verify($password,$_POST['hash']) == false
            ||  !array_key_exists ('password',$arr ) 
            ||  count($arr)  < 120 )
             {  sleep(4);
                header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not found');
                $output = '<html><head>';
                $output.= '<style type="text/css">body{width: 800px; font-family: Arial,Helvetica,sans-serif,sans;margin:0;}.centerIn{text-align:center;}.head{background:#DCDCDC;padding:12px;}</style>';
                $output.= '</head><body class="centerIn">';
                $output.= '<br /><br /><br /><h1>Error 404 - Not found</h1><p class="head" style="width: 800px;">Sorry, 
The current data could not be processed.
<br />Our systems have logged this problem and support will try to find a solution.
<br />Post your problem at the support forum and mention this error_code '.__LINE__.'-'.count($arr).' 
<br />and the date/time. '.date ('c').'</p>
<p>'.password_verify($password,$_POST['hash']).'</p>';
                $output.= '</body></html>';
	        die($output); }
# die ('all ok'); 
        foreach ($arr as $key => $value)
             {  $name   = $key;
                if     ($value == 'true')  {$value   = 'true';}
                elseif ($value == 'false') {$value   = 'false';}
                else                       {$value   = '"'.$value.'"';}
                $extra  = '';
                $type   = $lookup[$key];
                if ($type ==  'numberDecimal') {$extra = '(float) ';}
                elseif ($type ==  'noDecimal') {$extra = '(int) ';}
                $key = substr($spaces.'$'.$key,-$sttng_lngth);
                $string.= $key.' = '.$extra.$value.';'.PHP_EOL;
                $values[$name]  = $value;
                } // eo foreach

        $metar_popup = $aeris_popup = false;       
        $metarapikey    = str_replace('"','',$values['metarapikey']);  # 2020-04-16
        if ($metarapikey <> 'ADD YOUR API KEY' && trim($metarapikey) <> '')
             {  $metar_popup = true; }
        $aeris_access_id= str_replace('"','',$values['aeris_access_id']);  # 2020-04-16
        if ($aeris_access_id <> 'ADD YOUR API KEY' && trim($aeris_access_id) <> '')
             {  $aeris_popup = true; }

        $sky_selected   = str_replace('"','',$values['sky_default']);    # 2021-08-29 
        if (    $sky_selected <> 'ccn_aeris_block.php' 
             && $metar_popup == true)
             {   $aeris_popup = false;}
        if ( $aeris_popup == true )
             {  $metar_popup = false; 
                $string.= '          $aeris_popup = true;   // used for popup '.$sky_selected.PHP_EOL;}
        else {  $string.= '          $aeris_popup = false;  // used for popup '.$sky_selected.PHP_EOL;}
        if ( $metar_popup == true )        
             {  $string.= '          $metar_popup = true;   // used for popup '.$sky_selected.PHP_EOL;}
        else {  $string.= '          $metar_popup = false;  // used for popup '.$sky_selected.PHP_EOL;}
                    
        $defaultlanguage= str_replace('"','',$values['defaultlanguage']);
        $string        .= '         $country_flag = "'.$lngsArr[$defaultlanguage]["ctrflg"].'";'.PHP_EOL;

        $wu_csv_unit    = str_replace('"','',$values['unit']);
        $string        .= '          $wu_csv_unit = "'.$wu_csv_unit.'";'.PHP_EOL;

        if (array_key_exists('HTTP_REFERER',$_SERVER))
             {  $from   = array ('PWS_easyweathersetup.php', 'easyweathersetup.php');
                $this_server    =  str_replace ($from,'',$_SERVER['HTTP_REFERER']);
                $string.= '          $this_server = "'.$this_server.'";   # used for WU MITM script'.PHP_EOL;}
# save new settings to file
        $fp = fopen($sttngs_fl, "w") or die("Unable to open ./_my_settings/settings.php file check file permissions !");
        fwrite($fp, $string);
        fclose($fp);
        $sttngs_ldd = true;
        showForm("PWS_Dashboard template setup (2012_lts)"); 
        exit();         
        } // eo entry form received
# convert old to new settings release 2012_lts_march
# $extra3used  wide row none
# position1e position2e position3e
if (isset ($extra3used) )
     {  echo '<!-- convert $extra3used '.$extra3used.' -->'.PHP_EOL;
        $cols_extra = $rows_extra = 0;
        if ($extra3used == 'wide') 
             {  $cols_extra = 1;
                $position14     = $position1e;
                $position24     = $position2e;
                $position34     = $position3e;}
        elseif ($extra3used == 'row')
             {  $rows_extra = 1;
                $position41     = $position1e;
                $position42     = $position2e;
                $position43     = $position3e;}
        unset ($extra3used);
        }
echo '<div id="config__manager">
<form action= "PWS_easyweathersetup.php" method="post">
<input type="hidden" name="hash" value="'.password_hash($password, PASSWORD_DEFAULT).'">
<div class="tab" style="">
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Start\')" id="defaultOpen">Start</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Location\')">Location</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Data\')">Data</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Units\')">Units</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Devices\')">Devices</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Tiles\')">Tiles</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'API&amp;Keys\')">Api&amp;Keys</label>
  <label class="tablinks" style="margin-bottom: 0px;" onclick="openTab(event, \'Other\')">Other</label>
  <label style="margin-bottom: 0px; background-color: green; float: right;"><input type="submit" style="width: 200px; text-align: center; border: none;  background-color: green; color: white;" name="submit" class="button"
       value="'.langtransstr('Save your settings').'"></label>
</div>
<table id="Start" class="tabcontent">
<tr ><td colspan="2" style="text-align: center; padding: 4px;"><b>Welcome by EasyweatherSetup</b>
<br />The "settings" to adapt the dashboard to your situation are grouped into 8 pages.  Click on a grey button above to go the another set of questions.
<br />When you are finished, or if want to stop fo a while, save your answers by clicking at the green button at the top right.<br />&nbsp;'.PHP_EOL;
if ($sttngs_ldd) 
     {  echo '<br />If you finished all your settings, you should regularly check for updated scripts <a href="./PWS_updates.php"><b>here</b></a>'.PHP_EOL; }
echo '<br /></td></tr>';
#
#echo '<pre>'.print_r($form,true).'</pre>'.PHP_EOL; exit;

foreach ($form as $key => $arr) # generate the input form
     {  tr_setting($key, $arr);}
echo '</table><br />
</form>
</div><br />
<script>
function openTab(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "table";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>

</body>
</html>';  
return;
# ----------------------------------------------
function langtransstr($string)  # to translate texts
     {  global $LANGLOOKUP;
        if (isset ($LANGLOOKUP[$string]))
             {  return $LANGLOOKUP[$string]; }
        else {  return $string;}} // eof langtransstr
# 
function showForm ($msg="LOGIN")# to display password form
     {  global $password, $sttngs_ldd;
        #if (isset ($_POST)) {echo '<!-- '.print_r($_POST,true) .$password.' -->';}
        echo  '<div style="text-align: center;"><br />'. $msg.'<br /><br />'.PHP_EOL;
if ($sttngs_ldd == true) 
    {  
     echo '<a href="./index.php">Back to the main page</a><br /><br />'.PHP_EOL; 
     }
echo '<div style = " width:600px; margin:0 auto; color:rgba(24, 25, 27, 1.000); border:solid 1px grey; padding:10px; border-radius:4px;" >
<form action = "PWS_easyweathersetup.php" method="post" name="pwd" > 
'.langtransstr('Enter your password for the "Setup Screen" below').'<br /><br />
<center>
    <input name = "passwd" type= "password"  class = "input" />  
    <input type = "submit" name= "submit_pwd" value="Login" class="btn" /> 
</center>         
</form>
<br />
<b>Info:</b> Your current PHP version is  : ' . phpversion(). ' <br>
'.langtransstr('PHP 7+ is advised for this template but it will run also with PHP 5.6.3 or higher').'
</div>
</div>
</body>
</html>';
}

function configure_now_strings() # load forl all settings the description, allowed value a.s.o.
     {  global $settings_txt, $LANGLOOKUP, $LINKLOOKUP,$langs_select ,$livedata_select , 
                $smll_blck_select, $lrg_blck_select, $ccn_blck_select, $fct_blck_select ;
        $settings_txt = "
#---------------------------------------------------------------------------------------|	
#nr|xx	|xxxxx	|key =>  SITE	|type 		|old/default	|values allowed		|
#---------------------------------------------------------------------------------------|
|00|--	|--	|--		|#		|conf-password_hd|                      |
|00|--	|--	|password	|htmltext	| 		|                       |
|00|--	|--	|show_settings	|select	        |true           |true#Yes, we do.!false#All settings are OK, do not show that menu entry|
|00|--	|--	|--		|#		|conf-descriptions_hd|                      |
|00|--	|--	|stationName    |htmltext	|xyz-weatherstation|                    |
|00|--	|--	|stationlocation|htmltext	|A city in Belgium|                       |
|00|--	|--	|--		|#		|conf-contact_hd|                      |
|00|--	|--	|contact_show   |select	        |false          |true#Yes, we do.!false#Do not use this|
|00|--	|--	|email          |htmltext	|someone@dot.com|                       |
|00|--	|--	|twitterUser    |select	        |false          |true#Yes, we do.!false#Do not use this|
|00|--	|--	|twitter        |htmltext	|pwsweather     |       |
|00|--	|--	|facebookuser   |select	        |false          |true#Yes, we do.!false#Do not use this|
|00|--	|--	|facebook       |htmltext	|pwsweather     |       |
|00|--	|--	|--		|#		|conf-language_hd|                      |
|00|--	|--	|defaultlanguage|select	        |en	        |".$langs_select."|
|00|--	|--	|lang_select	|select	        |true	        |true#conf-lang_select_yes!false#Do not allow this|

|00|--	|--	|--		|#		|conf-future_hd|                      |
|00|--	|--	|solve_problem1 |htmltext	|not_used|                       |
|00|--	|--	|solve_problem2 |htmltext	|not_used|                       |

|01|--	|--	|--		|##		|Location|                      |
|01|--	|--	|--		|#		|conf-location_hd|                      |
|01|--	|--	|TZ             |htmltext	|Europe/Brussels|                       |
|01|--	|--	|noDST          |select	        |DST            |noDST#Officially they use Daylight Saving, but we personally do not want that.!DST#I do not need this, use always official time zone standards|
|01|--	|--	|lat            |numberDecimal	|50.8500        |                       |
|01|--	|--	|lon            |numberDecimal	|4.3400         |                       |
|01|--	|--	|icao1          |allcap	        |EBBR           |4                      |
|01|--	|--	|airport1       |htmltext	|AirportName    |                       |
|01|--	|--	|airport1dist   |noDecimal      |14             |                       |
|01|--	|--	|--		|#		|conf-hardware_hd|                      |
|01|--	|--	|hardware	|htmltext	|Davis Vantage Pro|                     |
|01|--	|--	|manufacturer   |select	        |other          |davis#Davis!weatherflow#Weatherflow!fineoffset#FineOffset!other#Other|

|03|--	|--	|--		|##		|Data|                      |
|03|--	|--	|--		|#		|conf-livedata_hd|                      |
|03|--	|--	|livedataFormat |select		|wd             |".$livedata_select."|
|03|--	|--	|livedata	|htmltext	|./demodata/clientraw.txt|                |
|03|--	|--	|liveYMD	|select	        |c b a          |a b c#Year  Month  Day!c b a#Day Month Year!c a b#Month Day Year|
|03|--	|--	|--		|#		|conf-extra_sensors_hd|                      |
|03|--	|--	|have_extra	|select	        |false          |true#Yes, we have extra sensors and upload the data.!false#Do not use this|
|03|--	|--	|extra_data	|htmltext	|use demodata|                |
|03|--	|--	|--		|#		|conf-snow_hd|                      |
|03|--	|--	|snow_show	|select	        |none           |none#We do not measure snow heights.!manual#We use the dashboard script to enter the snow heights!data#We enter and upload the values with our weather-program.|
|03|--	|--	|--		|#		|conf-skydata_hd|                      |
|03|--	|--	|sky_default    |select		|ccn_metar_block.php|".$ccn_blck_select."|
|03|--	|--	|--		|#		|conf-fctdata_hd|                      |
|03|--	|--	|fct_default    |select		|fct_yrno_block.php|".$fct_blck_select."|
|03|--	|--	|--		|#		|conf-weatheralarm_hd|                      |
|03|--	|--	|weatheralarm   |select	        |europe         |none#Do not use this!europe#Europe uses meteoalarm.eu!uk#UK MetOfffice!curly#USA use NWS!canada#Use Environment Canada!au#Use bom.gov.au|
|03|--	|--	|alarm_area     |htmltext	|BE004          |                       |
|03|--	|--	|province       |htmltext	|ON             |    |
|03|--	|--	|--		|#		|conf-history_hd|                      |
|03|--	|--	|charts_from	|select	        |'WU'      	|WU#Use our WeatherUnderground data for charts!DB#Save the daily data for the charts|

|03|--	|--	|--		|#		|conf-cron_hd|                      |

|11|--	|--	|--		|##		|Units|       |
|11|--	|--	|--		|#		|conf-units_used_hd|       |
|11|--	|--	|unit           |select         |metric         |metric#metric: C_km/h_hPa_mm_km!us#imperial: F_mph_inHg_in_mi!uk#uk: C_mph_hPa_mm_mi!scandinavia#nordic: C_m/s_hPa_mm_m/s |
|11|--	|--	|dec_tmp        |select         |1              |0#No decimals for temperature!1#1 decimal for temperature values |
|11|--	|--	|dec_wnd        |select         |1              |0#No decimals for wind values!1#1 decimal for wind values|
|11|--	|--	|dec_rain       |select         |1              |0#No decimal for rain!1#1 decimal for rain in mm, 2 for rain in inches|
|11|--	|--	|dec_baro       |select         |1              |0#No decimal for barometerin hPa, 1 decimal for barometer in  inHg!1#1 decimal for barometer in hPa, 2 for barometer in inHg|
|11|--	|--	|rainrate       |select         |/h             |/h#per hour!/m#per minute |
|11|--	|--	|cloudbase      |select         |metres         |metres#metres!feet#feet  |
|11|--  |--     |aqhi_type      |select         |epa            |epa#EPA (worldwide)!eea#EEA Europe|

|11|--	|--	|--		|#		|conf-date_time_hd|       |
|11|--	|--	|dateFormat     |select         |d-m-Y           |d-m-Y#d-m-Y for DAY MONTH YEAR format (12-03-2017)!"
                                                                ."m-d-Y#m-d-Y for MONTH DAY YEAR format (03-12-2017)!"
                                                                ."Y-m-d#Y-m-d  for YEAR MONTH DAY format (2017-12-03)|
|11|--	|--	|clockformat    |select         |24              |24#24 Main Clock output example 17:32:12!"
                                                                ."12#12 Main Clock output example 5:32:12 pm|
|11|--	|--	|timeFormat     |select         |g:i a           |H:i:s#H:i:s  = 17:34:22 format!"
                                                                ."g:i:s a#g:i:s a = 05:34:22 am format!"
                                                                ."g:i a#g:i a = 05:34 am format!"
                                                                ."g:i:s#g:i:s = 05:34:22 format|
|11|--	|--	|timeFormatShort|select         |H:i             |H:i#H:i = 17:34 format!"
                                                                ."g:i a#g:i a = 5:34pm format|
###
|15|--	|--	|--		|##		|Devices|                      |
|15|--	|--	|--		|#		|conf-purpleair_aq_hd|                      |
|15|--	|--	|purpleairhardware|select       |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|purpleairID    |noDecimal      |00000          |                       |
|15|--	|--	|--		|#		|conf-luftdaten_aq_hd|                      |
|15|--	|--	|luftdatenhardware|select       |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|luftdatenID    |noDecimal      |0000           |                       |
|15|--	|--	|luftdatenSensor|noDecimal      |000000         |                       |
|15|--	|--	|--		|#		|conf-davis_aq_hd|                      |
|15|--	|--	|davis_aq_sensor|select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|dwl_AQ         |noDecimal      |0000           |                       |
|15|--	|--	|--		|#		|conf-official_aq_hd|                      |
|15|--	|--	|gov_aqi        |select         |false          |true#Yes, we want to use that AQI.!false#Do not use this|
|15|--	|--	|waqitoken      |htmltext       |               |                       |
|15|--	|--	|--		|#		|conf-boltek_lightnng_hd|                      |
|15|--	|--	|boltek         |select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|boltekfile     |htmltext       |demodata/NSRealtime.txt|               | # boltekfile = nexstorm
|15|--	|--	|--		|#		|conf-weatherflow_hd|                      |
|15|--	|--	|weatherflowoption|select       |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|weatherflowID  |noDecimal      |00000          |                       |
|15|--	|--	|--		|#		|conf-eco-extra_hd|                      |
|15|--	|--	|ecowittoption  |select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|ecowittfile    |htmltext       |./ecowitt/ecco_lcl.arr|                       |
|15|--	|--	|ecowittAQ       |select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|ecowittlightning|select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|--		|#		|conf-webcam_hd|                      |
|15|--	|--	|mywebcam       |select         |false          |true#Yes, we do.!false#Do not use this|
|15|--	|--	|mywebcamimg    |htmltext       |replace wiht link               |                       |
|15|--	|--	|--		|#		|conf-uv_solar_hd|                      |
|15|--	|--	|uvsolarsensors |select         |false          |false#Do not have these!"
                                                                ."both#Our station has both UV and solar!"
                                                                ."darksky#Our station has solar. Use Darksky UV forcast as the UV sensor!"
                                                                ."wf#We use a weatherflow device for UV and solar|
###
|19|--	|--	|--		|##		|Tiles|                      | 
|19|--	|--	|--		|#		|conf-top_small_hd|                      | 
|19|--	|--	|positionlast	|select 	|advisory_c_small.php  |advisory_c_small.php#Always the advices are displayed here|
|19|--	|--	|position1	|select 	|wind_c_small.php      |".$smll_blck_select."|
|19|--	|--	|position2	|select 	|temp_c_small.php      |".$smll_blck_select."|
|19|--	|--	|position3	|select 	|rain_c_small.php      |".$smll_blck_select."|
|19|--	|--	|position4	|select 	|earthquake_c_small.php|".$smll_blck_select."|

|20|--	|--	|--		|#		|conf-extra3wused_hd|                      |
|20|--	|--	|cols_extra     |select         |none              |0#Do not use this!"
                                                                  ."1#Yes, we need 1 extra block on the right of each row.|
                                                                
|20|--	|--	|--		|#		|conf-top_row_hd|
|20|--	|--	|position11	|select         |temp_c_block.php      |".$lrg_blck_select."| 
|20|--	|--	|position12	|select         |fct_block.php         |".$lrg_blck_select."|
|20|--	|--	|position13     |select         |sky_block.php         |".$lrg_blck_select."|
|20|--	|--	|position14     |select         |dummy                 |dummy#Select later!".$lrg_blck_select."|

|20|--	|--	|--		|#		|conf-middle_row_hd|                      |
|20|--	|--	|position21	|select         |wind_c_block.php      |".$lrg_blck_select."| 
|20|--	|--	|position22	|select         |baro_c_block.php      |".$lrg_blck_select."|
|20|--	|--	|position23     |select         |sun_c_block.php       |".$lrg_blck_select."|
|20|--	|--	|position24     |select         |dummy                 |dummy#Select later!".$lrg_blck_select."|

|20|--	|--	|--		|#		|conf-bottom_row_hd|                      |
|20|--	|--	|position31	|select         |rain_c_block.php      |".$lrg_blck_select."|
|20|--	|--	|position32	|select         |webcam_c_block.php    |".$lrg_blck_select."|
|20|--	|--	|position33 	|select 	|moon_c_block.php      |".$lrg_blck_select."|
|20|--	|--	|position34     |select         |dummy                 |dummy#Select later!".$lrg_blck_select."|

|20|--	|--	|--		|#		|conf-extrarows_hd|                      |
|20|--	|--	|rows_extra     |select         |none              |0#Do not use this!"
                                                                  ."1#Yes, we need a fourth row of blocks.!"
                                                                  ."2#Yes, we need a fourth and fifth row of blocks.|

|20|--	|--	|--		|#		|conf-extra_row1_hd|                      |
|20|--	|--	|position41     |select 	|uvsolarlux_c_block.php|dummy#Select later!".$lrg_blck_select."|
|20|--	|--	|position42     |select         |extra_temp_block.php  |dummy#Select later!".$lrg_blck_select."|
|20|--	|--	|position43     |select         |webcam_c_block.php    |dummy#Select later!none#Do not use this!".$lrg_blck_select."|
|20|--	|--	|position44     |select         |dummy                 |dummy#Select later!none#Do not use this!".$lrg_blck_select."|

|20|--	|--	|--		|#		|conf-extra_row2_hd|                      |
|20|--	|--	|position51     |select 	|uvsolarlux_c_block.php|dummy#Select later!".$lrg_blck_select."|
|20|--	|--	|position52     |select         |extra_temp_block.php  |dummy#Select later!".$lrg_blck_select."|
|20|--	|--	|position53     |select         |webcam_c_block.php    |dummy#Select later!none#Do not use this!".$lrg_blck_select."|
|20|--	|--	|position54     |select         |dummy                 |dummy#Select later!none#Do not use this!".$lrg_blck_select."|


|30|--	|--	|--		|##		|API&amp;Keys |                      |
|30|--	|--	|--		|#		|conf-suppliers_YRNO|                      |
|30|--	|--	|yrno_area 	|htmltext       |CHECK yr.no website|                      |

|30|--	|--	|--		|#		|conf-suppliers_AERIS|                      |
|30|--	|--	|aeris_access_id|htmltext       |ADD YOUR API KEY| |
|30|--	|--	|aeris_secret_key|htmltext      |ADD YOUR API KEY| |

|30|--	|--	|--		|#		|conf-suppliers_WU|                      |
|30|--	|--	|wu_apikey 	|htmltext       |ADD YOUR API KEY| |
|30|--	|--	|wuID 	        |htmltext       |no key| |
|30|--	|--	|wu_start 	|htmltext       |YYYY-MM-DD| |

|30|--	|--	|--		|#		|conf-suppliers_DS|                      |
|30|--	|--	|dark_apikey 	|htmltext       |ADD YOUR API KEY| |
|30|--	|--	|language 	|select	        |en |ar#Arabic!az#Azerbaijani!be#Belarusian!bg#Bulgarian!bs#Bosnian!ca#Catalan!cs#Czech!da#Danish!de#German!el#Greek!"
                                                        ."en#English (which is the default)!es#Spanish!et#Estonian!fi#Finnish!fr#French!he#Hebrew!hr#Croatian!hu#Hungarian!"
                                                        ."id#Indonesian!is#Icelandic!it#Italian!ja#Japanese!ka#Georgian!ko#Korean!kw#Cornish!lv#Latvian!nb#Norwegian Bokmål!"
                                                        ."nl#Dutch!no#Norwegian Bokmål (alias for nb)!pl#Polish!pt#Portuguese!ro#Romanian!ru#Russian!sk#Slovak!sl#Slovenian!sr#Serbian!sv#Swedish!"
                                                        ."tet#Tetum!tr#Turkish!uk#Ukrainian!x-pig-latin#Igpay Atinlay!zh#simplified Chinese!zh-tw#traditional Chinese|
|30|--	|--	|darkskyunit 	|select         |si|si#si:Standard ISO!ca#ca: same as si, windSpeed km/h!uk2#uk: same as si,windSpeed mph!us#us: Imperial units (NON METRIC) |

|30|--	|--	|--		|#		|conf-suppliers_METAR| 
|30|--	|--	|metarapikey    |htmltext       |ADD YOUR API KEY| |

|30|--	|--	|--		|#		|conf-suppliers_AW|                      |
|30|--	|--	|aw_key         |htmltext       |ADD YOUR API KEY| |
|30|--	|--	|aw_did         |htmltext       |your DID| |

|30|--	|--	|--		|#		|conf-suppliers_DWL|                      |
|30|--	|--	|dwl_api        |htmltext       |ADD YOUR API KEY| |
|30|--	|--	|dwl_did        |htmltext       |your DID| |
|30|--	|--	|dwl_pass       |htmltext       |wl.com password| |

|30|--	|--	|--		|#		|conf-suppliers_DWL2|                      |
|30|--	|--	|dwl_api2       |htmltext       |ADD YOUR API KEY| |
|30|--	|--	|dwl_secret     |htmltext       |ADD YOUR API KEY| |
|30|--	|--	|dwl_station    |noDecimal      |000000| |

|40|--	|--	|--		|##		|Other|                          |
|40|--	|--	|--		|#		|conf-menu_hd|                          |
|40|--	|--	|extralinks     |select         |false          |true#Yes, we do.!false#Do not use this|
|40|--	|--	|themes         |select         |true           |true#Allow visitor to switch colour themes.!false#Not allowed|
|40|--	|--	|theme1         |select         |user           |light#light!dark#dark!user#your own color set|

|40|--	|--	|--		|#		|conf-other_hd|                      |
|40|--	|--	|show_indoor    |select         |true          |true#Yes, we do.!false#Do not use this|
|40|--	|--	|body_image     |htmltext       |||

|40|--	|--	|check_cron     |select         |false         |true#Yes, we do.!false#Do not use this|
|40|--	|--	|KISS           |select         |false         |true#Yes, we do.!false#Do not use this|
|40|--	|--	|use_round      |select         |false         |true#Yes make items round.!false#We like the square items|
|40|--	|--	|txt_border     |select         |true          |true#Leave the small borders around text blocks, we like that.!false#We like \"Less is more\", remove those borders|
|40|--	|--	|close_popup    |select         |true          |true#Yes, show the close button/text in every pop-up!false#Do not use this|
|40|--	|--	|personalmessage|htmltext       |Never base important decisions that could result in harm to people or property on this weather information.||
|40|--	|--	|--		|#		|conf-cron_hd|                      |
";
#EOT;
        if (!isset ($LANGLOOKUP['conf-password_hd'])) 
             {  $LANGLOOKUP['conf-password_hd']         = 'Protect  your settings with a password';
                $LANGLOOKUP['conf-password']            = 'Use a string you remember easily, but not to short and not 12345';
                $LANGLOOKUP['conf-show_settings']       = 'Show a menu entry for this setings script?';
                  
                $LANGLOOKUP['conf-language_hd']	        = 'Choose the default language to display and use.';
                $LANGLOOKUP['conf-defaultlanguage']	= 'Template language to be used as default';
                $LANGLOOKUP['conf-lang_select']	        = 'Are visitors allowed to change the template language?';
                $LANGLOOKUP['conf-lang_select_yes']	= 'A visitor may change the language used';
                $LANGLOOKUP['conf-future_hd']	        = 'For futere use when new items are needed';
                $LANGLOOKUP['conf-solve_problem1']	= 'Leave as is';
                $LANGLOOKUP['conf-solve_problem2']	= 'Will be used for "yet unknown problem"  support requests';
                
/*                $LANGLOOKUP['conf-otherlanguage_code']	= 'If you selected "Your_added_language" in the dropdown above and<br />if you created/downloaded another language pack
set the "locale".<br />This code is used only for "locale" time-strings.';
                $LANGLOOKUP['conf-otherlanguage_name']	= 'AND only for "Your_added_language" set the <b>name</b> to be used in the menu.';
*/                

                $LANGLOOKUP['conf-country_flag']	= 'Your country flag';
                $LANGLOOKUP['conf-livedata_hd']	        = 'Weather-program / live data file we will use';
                $LANGLOOKUP['conf-livedataFormat']	= 'How dow we get our live data?';                
                $LANGLOOKUP['conf-livedata']	        = 'Path to your <b>realtime</b> data file. Not used with an API.
<br />Correct path is essential for live realtime data display.
<br />Example "../clientraw.txt" when your file is in the root.';

                $LANGLOOKUP['conf-skydata_hd']	        = 'Sky conditions';
                $LANGLOOKUP['conf-sky_default']	        = 'How dow we get current Sky conditions?';

                $LANGLOOKUP['conf-fctdata_hd']	        = 'Weather forecast';
                $LANGLOOKUP['conf-fct_default']	        = 'Which weather forecast do you want to use?';

                $LANGLOOKUP['conf-extra_sensors_hd']	= 'Separate upload of the extra sensors from your weatherstation';
                $LANGLOOKUP['conf-have_extra']	        = 'When using extra sensors an extra data file can be needed';
                $LANGLOOKUP['conf-extra_data']	        = 'Path and filename of the uploaded file (f.i. demodata/extra_sensors.txt  )';  

                $LANGLOOKUP['conf-snow_hd']	        = 'Measure and or upload of snow-heights';
                $LANGLOOKUP['conf-snow_show']	        = 'If and how do you measure snow fall and height';
              
                $LANGLOOKUP['conf-liveYMD']	        = 'Format of the dates  in the uploaded realtime file';
                $LANGLOOKUP['conf-history_hd']          = 'The data to use for the graphs';
                $LANGLOOKUP['conf-charts_from']         = 'The graph-script should use my WU-station-data to generate the graphs
<br />I do not want to use WU, save my weather-data for a <b>subset</b> of the graphs';            

                $LANGLOOKUP['conf-cron_hd']             = '<br /><i style="color: red">IMPORTANT</i><br /><span style="font-weight: normal;">
<br />The Dashboard needs a lot of data, which is mostly not available from your weather-program.
<br />After you entered and <b>saved</b> all your settings please take ample time to read the 1 page document about "Cron-jobs" at the pwsdashboard.com website.
<br /><br />Using a cron-job will give far better response times, prohibit outdated information and will make sure that missing high-low data is calculated.
<br />The cron will also facilitates optional uploading to other networks and having  more detailed historical data.</span><br /><br />';
                 
                 
                $LANGLOOKUP['conf-hardware_hd']	        = 'Which brand and type of weatherstation do you own?';
                $LANGLOOKUP['conf-hardware']	        = 'Describe your weather-station';
                $LANGLOOKUP['conf-manufacturer']	= 'Which brand';
                $LANGLOOKUP['conf-davis']	        = 'Do you own a Davis weather-station?';          
                $LANGLOOKUP['conf-descriptions_hd']	= 'Station/owner details, keep the descriptions short ';
                $LANGLOOKUP['conf-stationName']	        = 'The name to be used for your station';
                $LANGLOOKUP['conf-stationlocation']	= 'A relative short name for the area/region your weather-station is in.';
 
                $LANGLOOKUP['conf-contact_hd']          = 'The contact pop-up';
                $LANGLOOKUP['conf-contact_show']        = 'Do we want to use it';
                $LANGLOOKUP['conf-email']	        = 'The email address for the contact pop-up';
                $LANGLOOKUP['conf-twitterUser']	        = 'Do you have a twitter account?';
                $LANGLOOKUP['conf-twitter']	        = 'Your @twitter account';

                $LANGLOOKUP['conf-facebookuser']	= 'Do you want to show a link to your facebook account ?';
                $LANGLOOKUP['conf-facebook']	        = 'Your facebook account-name';

                $LANGLOOKUP['conf-location_hd']	        = 'Your station location details';
                $LANGLOOKUP['conf-noDST']               = 'Change only if you really never reset your clocks';               
                $LANGLOOKUP['conf-TZ']	                = 'Set your timezone according to the PHP standards. '
                                                                .'<a target="_blank" href="http://php.net/manual/en/timezones.php">Check here</a>';
                $LANGLOOKUP['conf-lat']	                = 'Latitude (and next field longitude) are also specified in your weather program.'
                                                                .'<br />Example: 50.8500 is for Leuven in Belgium. <a href="https://www.google.com/maps/" target="blank">Check here.</a> '
                                                                .'<br />North of the equator has  no sign.  South of the equator has a - sign.';
                $LANGLOOKUP['conf-lon']	                = 'For longitudes <b>left</b> of Greenwich a <b>-</b> sign is needed.'
                                                                .'<br />This is the <b style="color: red;">opposite</b> as used in WeatherDisplay!'; 
                $LANGLOOKUP['conf-icao1']	        = 'Enter your nearest airport code (XXXX) or find one <a target="_blank" href="https://www.travelmath.com/nearest-airport/">here</a>';
                $LANGLOOKUP['conf-metar']	        = 'Display Nearby Metar pop window';
                $LANGLOOKUP['conf-metar_yes']	        = 'We will use this to for the current conditions display';
                $LANGLOOKUP['conf-airport1']	        = 'Short descriptive name of the airport';
                $LANGLOOKUP['conf-airport1dist']	= 'Distance between your station and airport';
                
                $LANGLOOKUP['conf-weatheralarm_hd']	= 'Which weather-alarm service is available?';
                $LANGLOOKUP['conf-weatheralarm']	= 'Do you want to use a weather alarm service';
                $LANGLOOKUP['conf-alarm_area']	        = '<b>Europe:</b>short code for your area, example BE004 <a href="https://meteoalarm.eu/" target="blank">Find yours here</a>'
                                                         .'<br /><b>UK MetOffice:</b><a href="https://www.metoffice.gov.uk/weather/guides/rss" target="blank">check here</a>, click on region, last 2 letters of URL '
                                                         .'<br /><b>Canada:</b> <a href="http://dd.weather.gc.ca/citypage_weather/docs/site_list_en.csv" target="blank">Download this list.</a> '
                                                         .'Use an editor find your area.<br />Example: s0000047 is the code for Calgary';     
                $LANGLOOKUP['conf-province']	        = 'Canada only: The two letter code for your province';                             
                $LANGLOOKUP['conf-region']	        = 'Region used for unit conversion of WU data';
                $LANGLOOKUP['conf-units_used_hd']	= 'Type of units (example: C or F) to be used';
                $LANGLOOKUP['conf-unit']	        = 'Choose the general units setting';          
                $LANGLOOKUP['conf-dec_tmp']	        = 'Select number of decimals you want to use for these weather-values';
                $LANGLOOKUP['conf-dec_wnd']	        = ' ';
                $LANGLOOKUP['conf-dec_rain']	        = ' ';
                $LANGLOOKUP['conf-dec_baro']	        = ' ';
                $LANGLOOKUP['conf-rainrate']	        = 'Intensity of rain per hour or minute';
                $LANGLOOKUP['conf-pressureunit']	= 'Unit for air pressuere / barometer';
                $LANGLOOKUP['conf-distanceunit']	= 'Distance';
                $LANGLOOKUP['conf-cloudbase']	        = 'Cloudbase height';                       
                $LANGLOOKUP['conf-aqhi_type']	        = 'AQI-standard to use as Airquality Index ';                       

                $LANGLOOKUP['conf-date_time_hd']	= 'Select date and time formats to be used';
                $LANGLOOKUP['conf-dateFormat']	        = 'Date format';
                $LANGLOOKUP['conf-clockformat']	        = 'Use 24 or 12 hour clock';
                $LANGLOOKUP['conf-timeFormat']	        = 'Time format';
                $LANGLOOKUP['conf-timeFormatShort']	= 'Short time format used for Sun- & Moon- rise/set';
                $LANGLOOKUP['conf-menu_hd']	        = 'Menu options';
                $LANGLOOKUP['conf-themes']	        = 'Display theme-selection in Menu ';
                $LANGLOOKUP['conf-extralinks']	        = 'Display Extra links in Menu (default they are not shown)';
                $LANGLOOKUP['conf-theme1']	        = 'Default Theme Colour ';

                $LANGLOOKUP['conf-extra_devices_hd']	= 'We need the information for your optional devices';
                $LANGLOOKUP['conf-purpleair_aq_hd']	= 'Purpleair Air Quality sensor';
                $LANGLOOKUP['conf-purpleairhardware']	= 'Do you own a Purpleair sensor?';
                $LANGLOOKUP['conf-purpleairID']	        = 'If we have one, what is the sensor-ID?';
                $LANGLOOKUP['conf-luftdaten_aq_hd']	= 'Luftdaten Air Quality sensor, can be used in two different ways';
                $LANGLOOKUP['conf-luftdatenhardware']	= 'Do you own a Luftdaten sensor?';
                $LANGLOOKUP['conf-luftdatenID']	        = 'The sensor-ID to get the data from the luftdaten <b>website</b>?';
                $LANGLOOKUP['conf-luftdatenSensor']	= 'The sensor number when your data is <b>uploaded to this website</b>';
                $LANGLOOKUP['conf-davis_aq_hd']	        = 'Davis AQ sensor cloud storage';
                $LANGLOOKUP['conf-davis_aq_sensor']	= 'Do you own a Davis AQ sensor?';
                $LANGLOOKUP['conf-dwl_AQ']	        = 'If we have one, what is the station-ID? <br />You have to set the WeatherLink Cloud version 2 API later on also';
                $LANGLOOKUP['conf-official_aq_hd']	= 'Nearby official AQ station';
                $LANGLOOKUP['conf-gov_aqi']	        = 'Do you want to show an official AQ station nearby?';
                $LANGLOOKUP['conf-waqitoken']	        = 'You need an api token for that, get one at <a href="https://aqicn.org/data-platform/token/#/" target="blank">this site!</a>';
                $LANGLOOKUP['conf-boltek_lightnng_hd']	= 'Lightning data using Nexstorm';
                $LANGLOOKUP['conf-boltek']	        = 'Do you own a Nexstorm device (Astrogenic Systems)';
                $LANGLOOKUP['conf-boltekfile']	        = 'Set the path to your NSRealtime.txt';
                $LANGLOOKUP['conf-weatherflow_hd']	= 'WeatherFlow or Tempest device: general weather-data - lightning - UV-Solar';
                $LANGLOOKUP['conf-weatherflowoption']	= 'Do you own a Weatherflow station (AIR and SKY)';
                $LANGLOOKUP['conf-weatherflowID']	= 'Weather-Flow STATION ID';

                $LANGLOOKUP['conf-eco-extra_hd']	= 'Use Ecowitt extra-sensors with another weather-program';
                $LANGLOOKUP['conf-ecowittoption']	= 'Do you "custom-upload" your Ecowitt sensors';
                $LANGLOOKUP['conf-ecowittfile']	        = 'Location of the uploaded file';
                $LANGLOOKUP['conf-ecowittAQ']	        = 'Do you want to use one or more AQ sensors';
                $LANGLOOKUP['conf-ecowittlightning']	= 'Do you want to use the lightning sensor';
                

                $LANGLOOKUP['conf-webcam_hd']	        = 'Your weather-cams';
                $LANGLOOKUP['conf-mywebcam']	        = 'Do you have webcam you want to show';
                $LANGLOOKUP['conf-mywebcamimg']	        = 'Specify the link to your webcam image';
                $LANGLOOKUP['conf-uv_solar_hd']	        = 'Sources for UV-solar data';
                $LANGLOOKUP['conf-uvsolarsensors']      = 'Is an UV and Solar sensor available?';

                $LANGLOOKUP['conf-blocks_hd']	        = 'Select now all blocks you want to show';                             
                $LANGLOOKUP['conf-top_small_hd']	= 'Up to 5 small blocks for the top row';
                $LANGLOOKUP['conf-position1']	        = 'Position top row - second small block';
                $LANGLOOKUP['conf-position2']	        = 'Position top row - third small block';
                $LANGLOOKUP['conf-position3']	        = 'Position top row - fourth small block';
                $LANGLOOKUP['conf-position4']	        = 'Position top row - last small block, if it fits';
                $LANGLOOKUP['conf-positionlast']	= 'Fixed at top left';

                $LANGLOOKUP['conf-extra3wused_hd']      = 'Normally 3 blocks / row. Do you want to add 1 extra to get 4 blocks at each row ?';
                $LANGLOOKUP['conf-cols_extra']          = 'Select';
                
                $LANGLOOKUP['conf-top_row_hd']          = 'First block row is always present, select 3 or 4 blocks';
                $LANGLOOKUP['conf-position11']	        = 'Default temperature block';
                $LANGLOOKUP['conf-position12']	        = 'Default forecast block';
                $LANGLOOKUP['conf-position13']	        = 'Default "Sky" block with current condions / 1 hour forecast';
                $LANGLOOKUP['conf-position14']	        = 'Choose optional 4-th block or decide later';

                $LANGLOOKUP['conf-middle_row_hd']       = 'Second block row is always present, select 3 or 4 blocks';
                $LANGLOOKUP['conf-position21']	        = 'Default Wind - Gust block';
                $LANGLOOKUP['conf-position22']	        = 'Default Barometer block';
                $LANGLOOKUP['conf-position23']	        = 'Default Sun information block';
                $LANGLOOKUP['conf-position24']	        = 'Choose optional 4-th block or decide later';
 
                $LANGLOOKUP['conf-bottom_row_hd']       = 'Third block row is always present, select 3 or 4 blocks';
                $LANGLOOKUP['conf-position31']	        = 'Default Rain block';
                $LANGLOOKUP['conf-position32']	        = 'Select script to be used (mostly UV)';
                $LANGLOOKUP['conf-position33']	        = 'Select script to be used or none';
                $LANGLOOKUP['conf-position34']	        = 'Choose optional 4-th block or decide later';

                $LANGLOOKUP['conf-extrarows_hd']        = 'Normally 3 rows with blocks. Do you want to add 1 or 2 extra rows??';
                $LANGLOOKUP['conf-rows_extra']          = 'Select';

                $LANGLOOKUP['conf-extra_row1_hd']       = 'Optional fourth row with 3 or 4 blocks';
                $LANGLOOKUP['conf-extra_row2_hd']       = 'Optional fifth row with 3 or 4 blocks';
                $LANGLOOKUP['conf-position41']          = 
                $LANGLOOKUP['conf-position42']	        = 
                $LANGLOOKUP['conf-position43']	        = 'Choose block or decide later';
                $LANGLOOKUP['conf-position44']	        = 'If set to 4 blocks wide, select block or decide later';
                $LANGLOOKUP['conf-position51']          = 
                $LANGLOOKUP['conf-position52']	        = 
                $LANGLOOKUP['conf-position53']	        = 'Choose block or decide later';
                $LANGLOOKUP['conf-position54']	        = 'If set to 4 blocks wide, select block or decide later';


                $LANGLOOKUP['conf-suppliers_hd']	= 'Most data sources need an API or extra informatiom';

                $LANGLOOKUP['conf-suppliers_AERIS']	= 'Aeris Weather: forecast only if you upload to pwsweather.com';
                $LANGLOOKUP['conf-aeris_access_id']	= 'Aeris API Access ID';
                $LANGLOOKUP['conf-aeris_secret_key']	= 'Aeris API Secret Key';

                $LANGLOOKUP['conf-suppliers_WU']	= 'WeatherUnderground: weather-data - forecast - historical data';
                $LANGLOOKUP['conf-wu_apikey']           = 'Your 2019 WU API-key as generated on your WU-dashboard';
                $LANGLOOKUP['conf-wuID']	        = 'WeatherUnderground station ID for historical charts';
                $LANGLOOKUP['conf-wu_start']	        = 'First day of uploading <b> correct </b>data to WU<br />Format is YYYY-MM-DD  example 2018-11-24';

                $LANGLOOKUP['conf-suppliers_DS']	= 'Darksky - no new users accepted by Darksky ';
                $LANGLOOKUP['conf-dark_apikey']	        = 'API Key for forecast and current conditions. <a href="https://darksky.net/dev/register" target="blank">Register here</a>';
                $LANGLOOKUP['conf-language']	        = 'Forecast Language';
                $LANGLOOKUP['conf-darkskyunit']	        = 'API UNITS used';

                $LANGLOOKUP['conf-suppliers_METAR']	= 'METAR-data from your local airport,  used for current sky conditions';                
                $LANGLOOKUP['conf-metarapikey']	        = 'CheckWX Metar API KEY you need to sign up <a href="https://www.checkwxapi.com/" target="blank">here</a>';

                $LANGLOOKUP['conf-suppliers_AW']	= 'AmbientWeather: download your AmbientWeather.net-data';
                $LANGLOOKUP['conf-aw_key']              = 'Ambient-API-key to read your station data ';
                $LANGLOOKUP['conf-aw_did']              = 'Device ID for your specific device on AmbientWeather.net';

                $LANGLOOKUP['conf-suppliers_DWL']	= 'WeatherLink Cloud version 1 API - f.i. IP-logger';
                $LANGLOOKUP['conf-dwl_api']             = 'API Token v1: as generated on your dashboard';
                $LANGLOOKUP['conf-dwl_did']             = 'Device ID as on sticker of IP-logger';
                $LANGLOOKUP['conf-dwl_pass']            = 'Password you use to access weatherlink.com';
                
                $LANGLOOKUP['conf-suppliers_DWL2']	= 'WeatherLink Cloud version 2 API - WLL and Airlink';
                $LANGLOOKUP['conf-dwl_api2']            = 'API Key v2: as generated on your weatherlink.com dashboard';
                $LANGLOOKUP['conf-dwl_secret']          = 'API Secret: as generated on your weatherlink.com dashboard';
                $LANGLOOKUP['conf-dwl_station']         = 'Station ID: You can findt it with this test-program <a href="https://pwsdashboard.com/wll/" target="_blank">here</a>';

                $LANGLOOKUP['conf-suppliers_YRNO']	= 'When using yr.no forecast';
                $LANGLOOKUP['conf-yrno_area']	        = 'Go to yr.no website and search for a city nearby your location.<br />
The browser line will show AFTER <b>https://www.yr.no/place/</b><br />the area description. For my area it is Belgium/Flanders/Leuven/';

                $LANGLOOKUP['conf-other_hd']	        = 'Other settings';
                $LANGLOOKUP['conf-show_indoor']         = 'Show indoor temperatures?';
                $LANGLOOKUP['conf-body_image']          = 'Optional: Image to fill the background behind the dashboard.';
                $LANGLOOKUP['conf-check_cron']          = 'Show warning mark for outdated history a.s.o.';

                $LANGLOOKUP['conf-KISS']                = 'Show minimalistic dials for temp/baro a.s.o.';
                $LANGLOOKUP['conf-personalmessage']     = 'Optional text to be placed in the footer?';
                $LANGLOOKUP['conf-use_round']           = 'Change some items, such as the temperature, from square to round';
                $LANGLOOKUP['conf-txt_border']          = 'Remove the thin or coloured borders around the small text parts';
                $LANGLOOKUP['conf-close_popup']         = 'Default a close button displayed in te top left corner of the pop-ups';
                $LANGLOOKUP['Do not use this']	        = 'Do not use this';
                $LANGLOOKUP['Do not allow this']	= 'Do not allow this';
                $LANGLOOKUP['Yes, we do.']	        = 'Yes, we do.';
        }  // eo language texts

} // eo load texts

function tr_setting($key, $arr) # generate one line
     {  global  $wp, $region; 
	$wp = '--'; $region = '--';
	if ($arr['wp'] 	   <> '--' && $LANGLOOKUP['wp']     <> $wp) 	// skip lines for other weatherprogram	
		{return;} 
	if ($arr['region'] <> '--' && $arr['region'] <> $region)// skip lines for other region	
		{return;}
	if ($arr['type'] == 'none') 				// skip no use lines
		{return;}					
	if ($arr['type'] == '##') {
		echo '</table>
<table class="tabcontent" id="'.$arr['old'].'">
';	
		return;
	}
	if ($arr['type'] == '#') {
		echo '
    <tr class="headerline1"><td class="headerline1" colspan="2" >'.langtransstr($arr['old']).'</td></tr>';	
		return;
	}
	$border         = $error = '';
	$setting	= $arr['setting'];
	$text		= 'conf-'.trim($setting);
	$link		= 'link-'.trim($setting);
	$text_trans     = langtransstr($text);
	if ($text == $text_trans) {$text_trans = 'explain text for '.$setting.' will be added shortly';}

	$field_type	= $field_typeXX	= $arr['type'];
	$value		= $arr['new'];
	$value_old	= $arr['old'];
	$field_type	= str_replace ('region','',$field_typeXX);
	if ($field_type <> $field_typeXX) {
		$field_type	= lcfirst($field_type);
		$arrOld	= explode ('!',$value_old.'!');
		foreach ($arrOld as $keyOld => $val_regOld) {
			list ($value_old, $regionOld) 	= explode ('#',$val_regOld.'#');	
			if (($regionOld == $region) || ($regionOld == '')  || ($regionOld == 'all') || ($regionOld == '--')  ) {break;}
		} // eo foreach 
	} 
	if  	( ($value_old == 'true') && ($value === true) )	{$value = $value_old;} 
	elseif  ( ($value_old == 'false')&& ($value === false)) {$value = $value_old;}
	$class = '';
	if 	($value == '')		{$value	= $value_old; $class = 'default';} 
	$values		= $arr['values'];
	echo '
    <tr class="">
      <td class="label"><span class="outkey">'.$setting.'</span>'.$text_trans.'</td>
      <td class="value" '.$border.'>';
# ----------------------------      
	if ($field_type == 'select') {
		echo '
        <div class="input '.$class.'" ><!-- '.$field_type.' with value = '.$value. ' -->
          <select class="edit  '.$class.'" id="config__'.$key.'" name="settings['.$setting.']">';
		$arr_values 	= explode ('!',$values);
		foreach ($arr_values as $none => $string) {
			list ($short,$long,$optional) = explode ('#',$string.'#');
			$optional	= trim($optional);
			if ($optional <> '') {
				$ok = array($region, 'all', '--');
				if (!in_array ($optional, $ok ) ) {continue;}
			}
			if ($value == $short) {$selected = 'selected="selected"';} else {$selected = '';}
			$long	= langtransstr($long);
			echo '
            <option value="'.$short.'" '.$selected.'>'.$long.'</option>';
		}
            	echo '
          </select>  
        </div>';
	}
# ----------------------------
	elseif (  $field_type  == 'htmltext' || $field_type == 'numberDecimal'  ||
		  $field_type  == 'allcap'  || $field_type == 'noDecimal') {
		echo '
        <div class="input '.$class.'"><!-- '.$field_type.' with value = '.$value. ' -->
          <input id="config__'.$key.'" name="settings['.$setting.']" type="text" class="edit" value="'.$value.'">
        </div>';
        }
# ----------------------------
	else {	echo ' 
 	<div class="input '.$class.'"><!-- '.$field_type.' with value = '.$value. ' -->
          <input id="config__'.$key.'" name="settings['.$setting.']" type="text" class="edit" value="INVALID FIELDTYPE '.$field_type.' - '.$value.'">
        </div>';
        } // eo if list
	if ($error <> '') {echo $error;}    
	echo '
      </td>
    </tr>';
}

