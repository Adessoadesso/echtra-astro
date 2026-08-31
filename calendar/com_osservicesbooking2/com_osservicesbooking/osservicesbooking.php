<?php

/*------------------------------------------------------------------------
# osappschedule.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
// no direct access
defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\CMS\Factory;
use Joomla\Filesystem\Folder;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Text;

error_reporting(E_ERROR | E_PARSE | E_COMPILE_ERROR);

define('DS',DIRECTORY_SEPARATOR);
//Table::addIncludePath(JPATH_ROOT.'/administrator/components/com_osservicesbooking/tables');
$document = Factory::getApplication()->getDocument();
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/payment/omnipay.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/payment/payment.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/os_payment.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/os_payments.php';
require_once JPATH_ROOT."/components/com_osservicesbooking/helpers/pane.php";
require_once JPATH_ROOT."/administrator/components/com_osservicesbooking/helpers/helper.php";
OSBHelper::loadMedia();
//Include files from classes folder
$dir = Folder::files(JPATH_ROOT."/components/com_osservicesbooking/classes");
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		require_once(JPATH_ROOT."/components/com_osservicesbooking/classes/".$dir[$i]);
	}
}

$dir = Folder::files(JPATH_ROOT."/administrator/components/com_osservicesbooking/tables",'.php');
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		require_once(JPATH_ROOT."/administrator/components/com_osservicesbooking/tables/".$dir[$i]);
	}
}

$dir = Folder::files(JPATH_ROOT."/components/com_osservicesbooking/helpers");
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		if($dir[$i]!= "ipn_log.txt")
		{
			require_once(JPATH_ROOT."/components/com_osservicesbooking/helpers/".$dir[$i]);
		}
	}
}

global $_jversion,$configs,$configClass,$symbol,$mainframe,$lang_suffix,$languages,$jinput;
$languages = OSBHelper::getLanguages();
$mainframe = Factory::getApplication();
$jinput = $mainframe->input;
$db = Factory::getContainer()->get('db');
$configClass = OSBHelper::loadConfig();
$configClass['root_link'] = Uri::root();
$user = Factory::getApplication()->getIdentity();

if($user->id > 0 && $configClass['pass_captcha'] == 1)
{
	$configClass['value_sch_include_captcha'] = 1;
}

$translatable = Multilanguage::isEnabled() && count((array)$languages);
if($translatable){
	//generate the suffix
	$lang_suffix = OSBHelper::getFieldSuffix();
}

//setup cookie
$session = Factory::getApplication()->getSession();
$unique_cookie = OSBHelper::getUniqueCookie();

$date_from = $jinput->get('date_from','','string');
$date_to = $jinput->get('date_to','','string');
if($date_from != "")
{
	$date_from = explode(" ",$date_from);
	$jinput->set('date_from',$date_from[0]);
}
if($date_to != "")
{
	$date_to = explode(" ",$date_to);
	$jinput->set('date_to',$date_to[0]);
}

$select_date = $jinput->get('selected_date', '', 'string');
// Partner handoffs often use ?date=YYYY-MM-DD (e.g. Echtra). Native OSB param is selected_date.
if ($select_date === '' || $select_date === null) {
	$dateParam = $jinput->get('date', '', 'string');
	if ($dateParam !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam)) {
		$select_date = $dateParam;
	}
}

if($select_date != ""){
	$date_from = $select_date;
	$date_to   = $select_date;
	$jinput->set('date_from',$select_date);
	$jinput->set('date_to',$select_date);
}


if (!defined('CURL_SSLVERSION_TLSv1_2'))
{
	define('CURL_SSLVERSION_TLSv1_2', 6);
}


//@setcookie('unique_cookie',$unique_cookie,time()+3600);
$config = new JConfig();
$offset = $config->offset;
date_default_timezone_set($offset);
$task = $jinput->get('task','','string');
if($task == "")
{
	$view = $jinput->get('view','','string');
	switch ($view)
	{
		case "checkin":
			$task = "default_qrscan";
		break;
		case "listemployee":
			$task = "default_allemployees";
		break;
		case "venue":
			$task = "venue_listing";
		break;
		case "category":
			$task = "category_listing";
		break;
		case "employee":
			$task = "default_employeeworks";
		break;
		case "customer":
			$task = "default_customer";
		break;
        case "services":
            $task = "service_listing";
        break;
        case "allitems":
            $task = "service_listallitems";
        break;
		case "manageallorders":
			$task = "manage_orders";
		break;
		case "calendarview":
			$task = "service_calendarview";
		break;
		case "customerbalances":
			$task = "default_balances";
		break;
		case "employeesetting":
			$task = "default_employeesetting";
		break;
		case "monthlycalendar":
			$task = "calendar_monthly";
		break;
		case "mybookingcalendar":
			$task = "calendar_customer";
		break;
		default:
			$task = "default_layout";
		break;
	}
}

OSBHelper::loadTooltip();
if (version_compare(JVERSION, '3.0', 'le')){
	OSBHelper::loadBootstrap();
}else{
	if($configClass['load_bootstrap'] == 1){
		OSBHelper::loadBootstrap();
	}
}
global $mapClass;
OSBHelper::generateBoostrapVariables();
OSBHelper::generateMapClassNames();
//2.3.6
OSBHelper::addStyleSheet(Uri::root(true)."media/com_osservicesbooking/assets/css/jquery-ui.min.css");
// If no data found from session, using mobile detect class to detect the device type
global $deviceType;
$mobileDetect = new OSB_Mobile_Detect();
$deviceType   = 'desktop';
if ($mobileDetect->isMobile()){
	$deviceType = 'mobile';
}
if ($mobileDetect->isTablet()){
	$deviceType = 'tablet';
}

$header_style = $configClass['header_style'];
$header_style = trim(str_replace("btn","",$header_style));
if(trim($header_style) != ""){
	$header_style = str_replace("btn","",$header_style);
	$header_style = str_replace("-","",$header_style);
	if(trim($header_style) != ""){
		OSBHelper::addStyleSheet(Uri::root()."media/com_osservicesbooking/assets/css/tabstyle/".$header_style.".css");
	}
}

$exceptTask = ['default_orderDetailsForm','default_layout','default_completeorder','form_step1','form_step2'];
if($user->id > 0 && $configClass['group_payment'] > 0 &&  in_array($task,$exceptTask))
{
	$db->setQuery("Select count(user_id) from #__user_usergroup_map where user_id = '$user->id' and group_id = '".$configClass['group_payment']."'");
	$count = $db->loadResult();
	if($count > 0)
	{
		$configClass['disable_payments'] = 0;
	}
}


$blacklisttasks = array('ajax_validateusername','ajax_validateemail','ajax_getprofiledata','ajax_getprofileemployee','default_paymentconfirm','default_qrcodecheckin','ajax_selectcustomfield','ajax_checkboxcustomfield','default_processordernotes','calendar_getdateappointments','calendar_getvenueservice','manage_dochangeorderstatus','manage_changeorderstatus','ajax_findemployees','ajax_findemployeesmultiple');
if(!in_array($task,$blacklisttasks))
{
	?>
	<script type="text/javascript" src="<?php echo Uri::root(true)?>media/com_osservicesbooking/assets/js/jquery-ui.min.js"></script>
	<div id="dialogstr4" title="<?php echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART_TITLE');?>">
	</div>
	<?php
}
if($task != "")
{
	$taskArr = explode("_",$task);
	$maintask = $taskArr[0];
}
else
{
	//cpanel
	$maintask = "";
}
switch ($maintask)
{
	case "venue":
		OSappscheduleVenueFnt::display($option,$task);
	break;
	case "calendar":
		OsAppscheduleCalendar::display($option,$task);
	break;
	case "ajax":
		OsAppscheduleAjax::display($option,$task);
	break;
	case "form":
		OsAppscheduleForm::display($option,$task);
		HelperOSappscheduleCommon::generateModalPop();
	break;
	case "category":
		OSappscheduleCategory::display($option,$task);
	break;
    case "service":
        OSappscheduleService::display($option,$task);
    break;
	case "manage":
		if (!Factory::getApplication()->getIdentity()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}
		else
		{
			OSappscheduleManage::display($option,$task);
		}
	break;
	case "default":
	default:
		OsAppscheduleDefault::display($option,$task);
		HelperOSappscheduleCommon::generateModalPop();
	break;
}
?>
