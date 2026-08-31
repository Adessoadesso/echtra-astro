<?php
/**
 * @version		1.0.0
 * @package		Joomla
 * @subpackage	OS Services Booking
 * @author  	Dang Thuc Dam
 * @copyright	Copyright (C) 2023 Ossolution Team
 * @license		GNU/GPL, see LICENSE.php
 */
// no direct access
defined( '_JEXEC' ) or die();

use Joomla\CMS\Component\Router\RouterBase;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class OsservicesBookingRouter extends RouterBase
{
	public function build(&$query)
	{
		$db = Factory::getContainer()->get('db');
		$segments = array();
		require_once JPATH_ROOT . '/administrator/components/com_osservicesbooking/helpers/helper.php';
		
		$queryArr = $query;
		if (isset($queryArr['option']))
			unset($queryArr['option']);
		if (isset($queryArr['Itemid']))
			unset($queryArr['Itemid']);
		
		$queryString = http_build_query($queryArr);
		
		$app = Factory::getApplication();
		$menu = $app->getMenu('site');
		
		if (empty($query['Itemid']))
			$menuItem = $menu->getActive();
		else
			$menuItem = $menu->getItem($query['Itemid']);
		
		if (empty($menuItem->query['view']))
		{
			$menuItem = new StdClass;
			$menuItem->query['view'] = '';
		}
			
		$view = isset($query['view']) ? $query['view'] : '';
		$id = isset($query['id']) ? (int) $query['id'] : 0;
		$task = isset($query['task']) ? $query['task'] : '';
		
		if($task == "")
		{
			switch ($view)
			{
				case "category":
					$task = "category_listing";
					break;
				case "employee":
					$task = "default_employeeworks";
					break;
				case "customer":
					$task = "default_customer";
					break;
				case "employeesetting":
					$task = "default_employeesetting";
					break;
				default:
					$task = "default_layout";
					break;
			}
		}
		
		switch ($task)
		{
			case "default_layout":
				// Check for specific booking combinations and return NO segments for clean URLs
				if(isset($query['category_id']) && ($query['category_id'] == 1) &&
				   isset($query['vid']) && ($query['vid'] == 1) &&
				   isset($query['employee_id']) && ($query['employee_id'] == 1) &&
				   isset($query['sid']) && ($query['sid'] == 1))
				{
					// Dublin Photo Tour - return empty segments for clean URL
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 2) &&
						isset($query['vid']) && ($query['vid'] == 2) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 2))
				{
					// Belfast Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 3) &&
						isset($query['vid']) && ($query['vid'] == 3) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 3))
				{
					// Causeway Coast Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 4) &&
						isset($query['vid']) && ($query['vid'] == 4) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 4))
				{
					// Armagh Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 5) &&
						isset($query['vid']) && ($query['vid'] == 5) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 5))
				{
					// County Down Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 6) &&
						isset($query['vid']) && ($query['vid'] == 6) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 6))
				{
					// Derry City Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 7) &&
						isset($query['vid']) && ($query['vid'] == 7) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 7))
				{
					// Dingle Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 8) &&
						isset($query['vid']) && ($query['vid'] == 8) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 8))
				{
					// Kilkenny Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 9) &&
						isset($query['vid']) && ($query['vid'] == 9) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 9))
				{
					// Cork Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 10) &&
						isset($query['vid']) && ($query['vid'] == 10) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 10))
				{
					// Galway Connemara Workshop
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 11) &&
						isset($query['vid']) && ($query['vid'] == 11) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 11))
				{
					// Copper Coast Workshop
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 12) &&
						isset($query['vid']) && ($query['vid'] == 12) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 12))
				{
					// County Mayo
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 13) &&
						isset($query['vid']) && ($query['vid'] == 13) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 13))
				{
					// Residential Galway Workshop
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 14) &&
						isset($query['vid']) && ($query['vid'] == 14) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 14))
				{
					// Wicklow Photo Tour
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 15) &&
						isset($query['vid']) && ($query['vid'] == 15) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 15))
				{
					// Online Photography Class
					$segments = array();
				}
				elseif(isset($query['category_id']) && ($query['category_id'] == 16) &&
						isset($query['vid']) && ($query['vid'] == 16) &&
						isset($query['employee_id']) && ($query['employee_id'] == 1) &&
						isset($query['sid']) && ($query['sid'] == 16))
				{
					// Waterford Street Photography
					$segments = array();
				}
				else
				{
					// Use original URL generation for other combinations
					if(isset($query['category_id']) && ($query['category_id'] > 0))
					{
						$category_id = (int)$query['category_id'];
						$db->setQuery("Select * from #__app_sch_categories where id = '".$category_id."'");
						$category = $db->loadObject();
						$segments[] = OSBHelper::getLanguageFieldValue($category,'category_name'). " ".$category_id;
					}
					if(isset($query['vid']) && ($query['vid'] > 0))
					{
						$vid = (int)$query['vid'];
						$db->setQuery("Select * from #__app_sch_venues where id = '".$vid."'");
						$venue = $db->loadObject();
						$segments[] = OSBHelper::getLanguageFieldValue($venue,'venue_name')." -".OSBHelper::getLanguageFieldValue($venue,'address'). " ".$vid;
					}
					if(isset($query['employee_id']) && ($query['employee_id'] > 0))
					{
						$employee_id = (int)$query['employee_id'];
						$db->setQuery("Select id, employee_name from #__app_sch_employee where id = '".$employee_id."'");
						$employee = $db->loadObject();
						$segments[] = $employee->employee_name. " ".$employee_id;
					}
					if(isset($query['sid']) && ($query['sid'] > 0))
					{
						$sid = (int)$query['sid'];
						$db->setQuery("Select id, service_name from #__app_sch_services where id = '".$sid."'");
						$service = $db->loadObject();
						$segments[] = $service->service_name. " ".$sid;
					}
				}
				break;
			case "category_listing":
				if(isset($query['id']) and ($query['id'] > 0))
				{
					$category_id    = (int)$query['id'];
					$db->setQuery("Select * from #__app_sch_categories where id = '".$category_id."'");
					$category       = $db->loadObject();
					$segments[]     = OSBHelper::getLanguageFieldValue($category,'category_name');
				}
				break;
			case "default_payment":
				$segments[] = Text::_('Processing payment');
				$segments[] = "Order ".$query['order_id'];
				unset($query['order_id']);
				break;
			case "default_paymentreturn":
				$segments[] = Text::_('OS_PAYMENT_COMPLETED');
				$segments[] = $query['id'];
				break;
			case "default_paymentfailure":
				$segments[] = Text::_('OS_FAILURE_PAYMENT');
				$segments[] = $query['id'];
				break;
			case "default_orderDetailsForm":
				$segments[] = Text::_('OS_ORDER_DETAILS');
				if(isset($query['id']))
				{
					$segments[] = $query['id'];
					unset($query['id']);
				}
				elseif(isset($query['order_id']))
				{
					$segments[] = $query['order_id'];
					unset($query['order_id']);
				}
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999))
				{
					unset($query['Itemid']);
				}
				break;
			case "default_errorform":
				$segments[] = Text::_('OS_ERROR');
				break;
			case "default_employeesetting":
				$segments[] = 'Employee-setting';
				break;
			case "form_step1":
				$segments[] = 'Checkout';
				if(isset($query['category_id']) && ($query['category_id'] > 0)){
					$category_id = (int)$query['category_id'];
					$db->setQuery("Select * from #__app_sch_categories where id = '".$category_id."'");
					$category = $db->loadObject();
					$segments[] = Text::_('OS_CATEGORY').": ".OSBHelper::getLanguageFieldValue($category,'category_name');
					unset($query['category_id']);
				}
				if(isset($query['vid']) && ($query['vid'] > 0)){
					$vid = (int)$query['vid'];
					$db->setQuery("Select * from #__app_sch_venues where id = '".$vid."'");
					$venue = $db->loadObject();
					$segments[] = Text::_('OS_VENUE').": ".OSBHelper::getLanguageFieldValue($venue,'venue');
					unset($query['vid']);
				}
				if(isset($query['sid']) && ($query['sid'] > 0)){
					$sid = (int)$query['sid'];
					$db->setQuery("Select * from #__app_sch_services where id = '".$sid."'");
					$service = $db->loadObject();
					$segments[] = Text::_('OS_SERVICE').": ".OSBHelper::getLanguageFieldValue($service,'service_name');
					unset($query['sid']);
				}
				if(isset($query['employee_id']) && ($query['employee_id'] > 0)){
					$employee_id = (int)$query['employee_id'];
					$db->setQuery("Select id, employee_name from #__app_sch_employee where id = '".$employee_id."'");
					$employee = $db->loadObject();
					$segments[] = Text::_('OS_EMPLOYEE').": ".$employee->employee_name;
					unset($query['employee_id']);
				}
				if(isset($query['date_from']) && $query['date_from'] != "" && $query['date_from'] != "0000-00-00 00:00:00"){
					$segments[] = $query['date_from'];
					unset($query['date_from']);
				}
				if(isset($query['date_to']) && $query['date_to'] != "" && $query['date_to'] != "0000-00-00 00:00:00"){
					$segments[] = $query['date_to'];
					unset($query['date_to']);
				}
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999)){
					unset($query['Itemid']);
				}
				unset($query['date_from']);
				unset($query['date_to']);
				break;
			case "form_step2":
				$segments[] = 'Confirmation';
				if(isset($query['category_id']) && ($query['category_id'] > 0)){
					$category_id = (int)$query['category_id'];
					$db->setQuery("Select * from #__app_sch_categories where id = '".$category_id."'");
					$category = $db->loadObject();
					$segments[] = Text::_('OS_CATEGORY').": ".OSBHelper::getLanguageFieldValue($category,'category_name');
					unset($query['category_id']);
				}
				if(isset($query['vid']) && ($query['vid'] > 0)){
					$vid = (int)$query['vid'];
					$db->setQuery("Select * from #__app_sch_venues where id = '".$vid."'");
					$venue = $db->loadObject();
					$segments[] = Text::_('OS_VENUE').": ".OSBHelper::getLanguageFieldValue($venue,'venue');
					unset($query['vid']);
				}
				if(isset($query['sid']) && ($query['sid'] > 0)){
					$sid = (int)$query['sid'];
					$db->setQuery("Select * from #__app_sch_services where id = '".$sid."'");
					$service = $db->loadObject();
					$segments[] = Text::_('OS_SERVICE').": ".OSBHelper::getLanguageFieldValue($service,'service_name');
					unset($query['sid']);
				}
				if(isset($query['employee_id']) && ($query['employee_id'] > 0)){
					$employee_id = (int)$query['employee_id'];
					$db->setQuery("Select id, employee_name from #__app_sch_employee where id = '".$employee_id."'");
					$employee = $db->loadObject();
					$segments[] = Text::_('OS_EMPLOYEE').": ".$employee->employee_name;
					unset($query['employee_id']);
				}
				if(isset($query['date_from']) && ($query['date_from'] > 0)){
					$segments[] = $query['date_from'];
					unset($query['date_from']);
				}
				if(isset($query['date_to']) && ($query['date_to'] > 0)){
					$segments[] = $query['date_to'];
					unset($query['date_to']);
				}
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999)){
					unset($query['Itemid']);
				}
				break;
			case "manage_orders":
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999)){
					$segments[] = Text::_('OS_MANAGE_ORDERS');
					unset($query['Itemid']);
				}
				break;
			case "default_customer":
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999)){
					$segments[] = Text::_('OS_MY_ORDERS_HISTORY');
					unset($query['Itemid']);
				}
				break;
			case "default_employeeworks":
				if (!isset($query['Itemid']) || ($query['Itemid'] == 0) || ($query['Itemid'] == 99999) || ($query['Itemid'] == 9999)){
					$segments[] = Text::_('OS_MY_WORKKING_LIST');
					unset($query['Itemid']);
				}
				break;
			case "calendar_employee":
				$segments[] = Text::_('OS_MY_WORKING_CALENDAR');
				unset($query['Itemid']);
				break;
			case "ajax_showEmployeeTimeslots":
					$segments[] = Text::_('OS_SHOW_EMPLOYEE_TIMESLOTS');
				break;
            case "manage_userinfo":
                $segments[] = Text::_('OS_CUSTOMER_INFORMATION');
                if(isset($query['userId']))
                {
                    $user = Factory::getUser($query['userId']);
                    $segments[] = $user->id." ". $user->name;
                    unset($query['userId']);
                }
                break;
		}
		
		if (isset($query['start']) || isset($query['limitstart']))
		{
			$limit = $app->getUserState('limit');
			if((int) $limit == 0)
			{
				$limit = 20;
			}
			$limitStart = isset($query['limitstart']) ? (int)$query['limitstart'] : (int)$query['start'];
			$page = ceil(($limitStart + 1) / $limit);
			$segments[] = Text::_('OS_PAGE').'-'.$page;
		}

		if (isset($query['task']))
			unset($query['task']);
		
		if (isset($query['view']))
			unset($query['view']);
		
		if (isset($query['id']))
			unset($query['id']);
		
		if (isset($query['category_id']))
			unset($query['category_id']);
			
		if (isset($query['employee_id']))
			unset($query['employee_id']);
			
		if (isset($query['sid']))
			unset($query['sid']);
			
		if (isset($query['vid']))
			unset($query['vid']);
		
		if (isset($query['layout']))
			unset($query['layout']);
		
		// Store URL data in database (this is crucial!)
		if (count($segments))
		{
			$segments = array_map('Joomla\CMS\Application\ApplicationHelper::stringURLSafe', $segments);
			$key = md5(implode('/', $segments));
			$q = $db->getQuery(true);
			$q->select('COUNT(*)')
				->from('#__app_sch_urls')
				->where('md5_key="'.$key.'"');
			$db->setQuery($q);
			$total = $db->loadResult();
			if (!$total)
			{
				$q->clear();
				$q->insert('#__app_sch_urls')
					->columns('md5_key, `query`')
					->values("'$key', '$queryString'");
				$db->setQuery($q);
				$db->execute();
			}
		}
		else
		{
			// For clean URLs (empty segments), store the query data too
			if ($queryString)
			{
				$key = md5('clean-url-' . $queryString);
				$q = $db->getQuery(true);
				$q->select('COUNT(*)')
					->from('#__app_sch_urls')
					->where('md5_key="'.$key.'"');
				$db->setQuery($q);
				$total = $db->loadResult();
				if (!$total)
				{
					$q->clear();
					$q->insert('#__app_sch_urls')
						->columns('md5_key, `query`')
						->values("'$key', '$queryString'");
					$db->setQuery($q);
					$db->execute();
				}
			}
		}
			
		return $segments;
	}

	function parse(& $segments)
	{		
		$vars = array();
		if (count($segments))
		{
			// Handle normal segments with database lookup
			$db = Factory::getContainer()->get('db');
			$key = md5(str_replace(':', '-', implode('/', $segments)));
			$query = $db->getQuery(true);
			$query->select('`query`')
				->from('#__app_sch_urls')
				->where('md5_key="'.$key.'"');
			$db->setQuery($query);
			$queryString = $db->loadResult();
			if ($queryString)
			{
				parse_str($queryString, $vars);
			}
			else
			{
				$method = strtoupper(Factory::getApplication()->input->getMethod());
				if ($method == 'GET')
				{
					throw new Exception('Page not found', 404);
				}
			}

            if (version_compare(JVERSION, '4.0.0-dev', 'ge')) {
                $segments = [];
            }
		}
		
		// Handle menu item parameters
		$app = Factory::getApplication();
		$menu = $app->getMenu();
		if ($item = $menu->getActive())
		{
			foreach ($item->query as $key=>$value)
			{
				if ($key != 'option' && $key != 'Itemid' && !isset($vars[$key]))
					$vars[$key] = $value;
			}
		}
		
		return $vars;
	}
}

function OsservicesbookingBuildRoute(&$query)
{
    $router = new OsservicesbookingRouter();
    return $router->build($query);
}

function OsservicesbookingParseRoute($segments)
{
    $router = new OsservicesbookingRouter();
    return $router->parse($segments);
}