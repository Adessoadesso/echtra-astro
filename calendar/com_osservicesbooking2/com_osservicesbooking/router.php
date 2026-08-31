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
	// Define tasks that should NOT be processed by custom routing
	private $excludedTasks = array(
		'default_completeorder',
		'default_payment',
		'default_paymentreturn',
		'default_paymentfailure',
		'payment_confirm',
		'payment_cancel',
		'payment_success',
		'payment_failure',
		'ipn',
		'process_payment',
		'ajax_showEmployeeTimeslots',
		'ajax'
	);

	// Define views that should NOT be processed by custom routing
	private $excludedViews = array(
		'cart',
		'checkout',
		'payment',
		'confirmation',
		'thank_you',
		'booking_complete'
	);

	// Define the clean URL patterns for each tour
	private $cleanUrlPatterns = array(
		// Dublin Photo Tour - already working, don't change
		'dublin' => array(
			'category_id' => 1,
			'vid' => 1,
			'employee_id' => 1,
			'sid' => 1
		),
		// Belfast Photo Tour
		'belfast' => array(
			'category_id' => 2,
			'vid' => 8, // belfast-city-8
			'employee_id' => 1,
			'sid' => 3 // belfast-3
		),
		// Causeway Coast Photo Tour
		'causeway' => array(
			'category_id' => 4, // causeway-coast-photo-tour-4
			'vid' => 9, // giants-causeway-giants-causeway-9
			'employee_id' => 1,
			'sid' => 4 // private-photography-workshop-on-the-causeway-coast-antrim-northern-ireland-4
		),
		// Armagh Photo Tour
		'armagh' => array(
			'category_id' => 3, // armagh-photo-tour-3
			'vid' => 7, // armagh-city-7
			'employee_id' => 1,
			'sid' => 5 // private-photo-tour-of-armagh-for-up-to-4-people-5
		),
		// County Down Photo Tour
		'county-down' => array(
			'category_id' => 14, // county-down-photo-tour-14
			'vid' => 5, // county-down-5
			'employee_id' => 1,
			'sid' => 14 // county-down-photo-tour-14
		),
		// Derry City Photo Tour
		'derry' => array(
			'category_id' => 16, // derry-city-16
			'vid' => 6, // derry-city-6
			'employee_id' => 1,
			'sid' => 16 // private-photo-tour-of-derry-city-16
		),
		// Dingle Photo Tour
		'dingle' => array(
			'category_id' => 5, // dingle-photo-tour-5
			'vid' => 2, // dingle-peninsula-2
			'employee_id' => 1,
			'sid' => 2 // dingle-2
		),
		// Kilkenny Photo Tour
		'kilkenny' => array(
			'category_id' => 7, // kilkenny-city-photo-tour-7
			'vid' => 13, // kilkenny-city-the-parade-13
			'employee_id' => 1,
			'sid' => 6 // private-photo-tour-of-kilkenny-city-6
		),
		// Cork Photo Tour
		'cork' => array(
			'category_id' => 8, // cork-city-photo-tour-8
			'vid' => 12, // cork-st-patricks-street-12
			'employee_id' => 1,
			'sid' => 7 // private-photo-tour-of-cork-city-7
		),
		// Galway Connemara Workshop
		'galway-connemara' => array(
			'category_id' => 10, // coastal-photography-workshop-full-day-10
			'vid' => null, // No venue specified
			'employee_id' => 1,
			'sid' => 9 // galway-connemara-coast-9
		),
		// Copper Coast Workshop
		'copper-coast' => array(
			'category_id' => 10, // coastal-photography-workshop-full-day-10
			'vid' => null, // No venue specified
			'employee_id' => 1,
			'sid' => 10 // waterford-copper-coast-coast-10
		),
		// County Mayo
		'county-mayo' => array(
			'category_id' => 9, // county-mayo-photography-workshop-9
			'vid' => 14, // county-mayo-the-quays-14
			'employee_id' => 1,
			'sid' => 8 // photography-workshop-county-mayo-8
		),
		// Residential Galway Workshop
		'residential-galway' => array(
			'category_id' => null, // TBD
			'vid' => null, // TBD
			'employee_id' => 1,
			'sid' => null // TBD
		),
		// Wicklow Photo Tour
		'wicklow' => array(
			'category_id' => 12, // wicklow-photo-tour-12
			'vid' => 10, // wicklow-10
			'employee_id' => 1,
			'sid' => 12 // wicklow-photo-tour-12
		),
		// Online Photography Class
		'online' => array(
			'category_id' => 13, // online-photography-class-13
			'vid' => 15, // online-online-15
			'employee_id' => 1,
			'sid' => 13 // online-private-photography-tutorial-13
		),
		// Waterford Street Photography
		'waterford-street' => array(
			'category_id' => 15, // waterford-city-street-photography-15
			'vid' => 11, // waterford-city-reginalds-tower-11
			'employee_id' => 1,
			'sid' => 15 // private-street-photography-session-waterford-15
		)
	);

	/**
	 * Check if current request should be excluded from custom routing
	 */
	private function shouldExcludeFromCustomRouting($query)
	{
		$task = isset($query['task']) ? $query['task'] : '';
		$view = isset($query['view']) ? $query['view'] : '';
		
		// Exclude if it's a booking system task that should not be processed
		if (!empty($task) && in_array($task, $this->excludedTasks)) {
			return true;
		}
		
		// Exclude if it's a booking system view that should not be processed
		if (!empty($view) && in_array($view, $this->excludedViews)) {
			return true;
		}
		
		// Exclude if URL contains payment-related parameters
		if (isset($query['payment_method']) || 
			isset($query['order_id']) ||
			isset($query['transaction_id'])) {
			return true;
		}
		
		// Exclude AJAX requests
		if (isset($query['format']) && $query['format'] === 'json') {
			return true;
		}
		
		return false;
	}

	public function build(&$query)
	{
		// Check if we should exclude this request from custom routing
		if ($this->shouldExcludeFromCustomRouting($query)) {
			// Let Joomla handle this normally - return minimal segments
			$segments = array();
			
			// Only add essential segments for excluded tasks
			$task = isset($query['task']) ? $query['task'] : '';
			
			switch ($task) {
				case "default_completeorder":
					$segments[] = 'complete-order';
					break;
				case "default_payment":
					$segments[] = 'payment';
					if (isset($query['order_id'])) {
						$segments[] = "order-" . $query['order_id'];
						unset($query['order_id']);
					}
					break;
				case "default_paymentreturn":
					$segments[] = 'payment-success';
					if (isset($query['id'])) {
						$segments[] = $query['id'];
						unset($query['id']);
					}
					break;
				case "default_paymentfailure":
					$segments[] = 'payment-failed';
					if (isset($query['id'])) {
						$segments[] = $query['id'];
						unset($query['id']);
					}
					break;
			}
			
			// Clean up query parameters
			if (isset($query['task'])) unset($query['task']);
			if (isset($query['view'])) unset($query['view']);
			
			return $segments;
		}

		// Continue with normal custom routing for non-excluded requests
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
				// Check if this matches any of our clean URL patterns
				$isCleanUrl = $this->checkCleanUrlPattern($query);
				if ($isCleanUrl)
				{
					// Return empty segments for clean URL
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

	/**
	 * Check if the query matches any of our clean URL patterns
	 */
	private function checkCleanUrlPattern($query)
	{
		foreach ($this->cleanUrlPatterns as $pattern => $params)
		{
			$match = true;
			
			// Check each parameter
			foreach ($params as $param => $expectedValue)
			{
				if ($expectedValue === null)
				{
					// Parameter is optional (like venue for some tours)
					continue;
				}
				
				if (!isset($query[$param]) || $query[$param] != $expectedValue)
				{
					$match = false;
					break;
				}
			}
			
			if ($match)
			{
				return true;
			}
		}
		
		return false;
	}

	/**
	 * Get the pattern name for a given query
	 */
	private function getPatternName($query)
	{
		foreach ($this->cleanUrlPatterns as $pattern => $params)
		{
			$match = true;
			
			foreach ($params as $param => $expectedValue)
			{
				if ($expectedValue === null)
				{
					continue;
				}
				
				if (!isset($query[$param]) || $query[$param] != $expectedValue)
				{
					$match = false;
					break;
				}
			}
			
			if ($match)
			{
				return $pattern;
			}
		}
		
		return null;
	}

	function parse(& $segments)
	{		
		$vars = array();
		
		// Handle clean URLs (empty segments) first
		if (count($segments) == 0)
		{
			$db = Factory::getContainer()->get('db');
			$app = Factory::getApplication();
			$menu = $app->getMenu();
			
			// Get the active menu item to determine the base query
			if ($item = $menu->getActive())
			{
				foreach ($item->query as $key=>$value)
				{
					if ($key != 'option' && $key != 'Itemid')
						$vars[$key] = $value;
				}
			}
			
			// For clean URLs, we need to check if this is a specific booking combination
			$input = $app->input;
			$category_id = $input->getInt('category_id', 0);
			$vid = $input->getInt('vid', 0);
			$employee_id = $input->getInt('employee_id', 0);
			$sid = $input->getInt('sid', 0);
			
			// Check if this matches any of our patterns
			$query = array(
				'category_id' => $category_id,
				'vid' => $vid,
				'employee_id' => $employee_id,
				'sid' => $sid
			);
			
			$patternName = $this->getPatternName($query);
			if ($patternName)
			{
				$pattern = $this->cleanUrlPatterns[$patternName];
				foreach ($pattern as $param => $value)
				{
					if ($value !== null)
					{
						$vars[$param] = $value;
					}
				}
				$vars['view'] = '';
				$vars['task'] = 'default_layout';
			}
			
			return $vars;
		}
		
		// Handle specific excluded task segments
		if (count($segments) > 0) {
			$firstSegment = $segments[0];
			
			// Check for excluded task segments and handle them directly
			switch ($firstSegment) {
				case 'complete-order':
					$vars['task'] = 'default_completeorder';
					$vars['view'] = '';
					return $vars;
					
				case 'payment':
					$vars['task'] = 'default_payment';
					if (isset($segments[1]) && strpos($segments[1], 'order-') === 0) {
						$vars['order_id'] = str_replace('order-', '', $segments[1]);
					}
					$vars['view'] = '';
					return $vars;
					
				case 'payment-success':
					$vars['task'] = 'default_paymentreturn';
					if (isset($segments[1])) {
						$vars['id'] = $segments[1];
					}
					$vars['view'] = '';
					return $vars;
					
				case 'payment-failed':
					$vars['task'] = 'default_paymentfailure';
					if (isset($segments[1])) {
						$vars['id'] = $segments[1];
					}
					$vars['view'] = '';
					return $vars;
			}
		}
		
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