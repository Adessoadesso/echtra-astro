<?php

/*------------------------------------------------------------------------
# manage.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;

use Joomla\Utilities\ArrayHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Uri\Uri;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Path;
use Joomla\CMS\Plugin\PluginHelper;

class OSappscheduleManage{
	/**
	 * Osproperty default
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task)
    {
		switch ($task)
        {
			case "manage_orders":
                OSappscheduleManage::manageAllOrders();
			break;
            case "manage_editorder":
                OSappscheduleManage::editorder();
            break;
            case "manage_saveorder":
                OSappscheduleManage::saveOrder(1);
            break;
            case "manage_applyorder":
                OSappscheduleManage::saveOrder(0);
            break;
            case "manage_addservice":
                OSappscheduleManage::addOrderItems(0);
            break;
            case "manage_editorderitem":
                OSappscheduleManage::addOrderItems(1);
            break;
            case "manage_saveorderitem":
                OSappscheduleManage::saveOrderItem();
            break;
			case "manage_removeorders":
				OSappscheduleManage::removeOrders();
			break;
			case "manage_sendpaymentrequest":
				OSappscheduleManage::sendpaymentrequest();
			break;
            case "manage_removeservice":
                OSappscheduleManage::removeService();
            break;
            case "manage_exportinvoice":
                OSappscheduleManage::exportInvoice();
            break;
            case "manage_exportSelectedOrders":
                OSappscheduleManage::manage_exportSelectedOrders();
            break;
            case "manage_exportCsv":
                OSappscheduleManage::manage_exportCsv();
            break;
			case "manage_userinfo":
				OSappscheduleManage::userInfo();
			break;
			case "manage_users":
				OSappscheduleManage::manageUsers();
			break;
			case "manage_changeorderstatus":
				OSappscheduleManage::changeorderstatus();
			break;
			case "manage_dochangeorderstatus":
				OSappscheduleManage::dochangeorderstatus();
			break;
		}
	}

	static function sendpaymentrequest()
	{
		global $mainframe, $jinput;
		$cid		= $jinput->post->get('cid', [], 'array');
		ArrayHelper::toInteger($cid,array(0));
		$db 		= Factory::getContainer()->get('db');
		foreach ($cid as $id)
		{
			$row	= new OsAppTableOrder($db); 
			$row->load((int)$id);
			if($row->order_upfront > 0 && $row->order_status == 'P' && $row->refunded == 0)
			{
				HelperOSappscheduleCommon::sendPaymentRequestEmails($row);
			}
		}

		$msg		= Text::_('OS_REQUEST_PAYMENT_EMAIL_SENT_SUCCESSFULLY');
		$return		= $jinput->getString('return', '');
		if($return == "")
		{
			$return	= Route::_('index.php?option=com_osservicesbooking&task=manage_orders&Itemid='.$jinput->getInt('Itemid'));
		}
		else
		{
			$return = base64_decode($return);
		}
		$mainframe->enqueueMessage($msg);
		$mainframe->redirect($return);
	}

	static function userInfo()
	{
		global $mainframe, $configClass, $jinput;
        $userId         = $jinput->getInt('userId',0);
        if($userId > 0)
        {
            $user       = Factory::getUser($userId);
            $db         = Factory::getContainer()->get('db');
            $query = $db->getQuery(true);

			$query->clear()
				  ->select('*')
				  ->from($db->quoteName('#__app_sch_orders'))
				  ->where($db->quoteName('user_id') . ' = ' . $db->quote($userId))
				  ->order($db->quoteName('order_date') . ' DESC');

			$db->setQuery($query);
			$orders = $db->loadObjectList();


            if(count($orders) > 0)
            {
                for($i=0;$i<count($orders);$i++)
                {
                    $order = $orders[$i];
                    $db->setQuery("Select * from #__app_sch_orders where id = '$order->id'");
                    $orderdetails = $db->loadObject();
                    $order_lang = $orderdetails->order_lang;
                    $suffix = "";
                    $lgs = OSBHelper::getLanguages();
                    $translatable = Multilanguage::isEnabled() && count($lgs);
                    $default_language = OSBHelper::getDefaultLanguage();
                    if($order_lang == "")
                    {
                        $order_lang = $default_language;
                    }
                    if($translatable)
                    {
                        if($default_language != $order_lang)
                        {
                            $langugeArr = explode("-",$order_lang);
                            $suffix = "_".$langugeArr[0];
                        }
                    }
                    //get services information

					$query->clear()
						  ->select($db->quoteName(['a.id', "a.service_name$suffix"], ['id', 'service_name']))
						  ->from($db->quoteName('#__app_sch_services', 'a'))
						  ->innerJoin($db->quoteName('#__app_sch_order_items', 'b') . ' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.sid'))
						  ->where($db->quoteName('b.order_id') . ' = ' . $db->quote($order->id));

					$db->setQuery($query);
					$rows = $db->loadObjectList();

                    $service = "";
                    if(count($rows) > 0)
                    {
                        for($j=0;$j<count($rows);$j++)
                        {
                            $row = $rows[$j];
                            $service .= $row->service_name.", ";
                        }
                        $service = substr($service,0,strlen($service)-2);
                    }

                    $db->setQuery("Select count(id) from #__app_sch_order_items where order_id = '$order->id'");
                    $order->countItems = (int) $db->loadResult();
                    $order->service = $service;
                }
            }

            $balance = 0;
			$query->clear()
				  ->select($db->quoteName('amount'))
				  ->from($db->quoteName('#__app_sch_user_balance'))
				  ->where($db->quoteName('user_id') . ' = ' . $db->quote($user->id));

			$db->setQuery($query);
			$balance = $db->loadResult();

			if ($balance === null) {
				$balance = 0; 
			}

            HTML_OSappscheduleManage::showUserInfo($orders, $user, $balance);
        }
	}

    /**
     * List All orders
     *
     */
    static function manageAllOrders()
	{
		global $mainframe, $configClass, $jinput;
		$document = Factory::getApplication()->getDocument();
		$menu = Factory::getApplication()->getMenu()->getActive();
		$list_type = 0;
		
		// Lấy thông tin user hiện tại
		$user = Factory::getApplication()->getIdentity();
		$userAccessLevels = $user->getAuthorisedViewLevels();
		$accessLevelsList = implode(',', $userAccessLevels);
		$userId = $user->id;
		$userGroups = $user->getAuthorisedGroups();
		
		if (is_object($menu)) {
			$params = $menu->getParams();
			if ($params->get('page_title') != "") {
				$document->setTitle($params->get('page_title'));
			} else {
				$document->setTitle($configClass['business_name'] . ' | ' . Text::_('OS_LIST_ALL_ORDERS'));
			}
			$list_type = $params->get('list_type', 0);
		} else {
			$document->setTitle($configClass['business_name'] . ' | ' . Text::_('OS_LIST_ALL_ORDERS'));
		}
		
		$db = Factory::getContainer()->get('db');

		$limit = $jinput->getInt('limit', 10);
		$limitstart = $jinput->getInt('limitstart', 0);

		// filter state
		$condition = "";
		$add_query = "";
		
		$filter_status = OSBHelper::getStringValue('filter_status', '');
		$condition .= ($filter_status != '') ? " AND a.order_status = '$filter_status'" : "";
		
		$keyword = OSBHelper::getStringValue('keyword', '');
		$lists['filter_status'] = OSBHelper::buildOrderStaticDropdownList($filter_status, "onChange='javascript:submitFilterForm();'", Text::_('OS_SELECT_ORDER_STATUS'), 'filter_status');
		$lists['order_status'] = array(
			'P' => '<span style="color:orange;">' . Text::_('OS_PENDING') . '</span>',
			'S' => '<span style="color:green;">' . Text::_('OS_COMPLETE') . '</span>',
			'C' => '<span style="color:red;">' . Text::_('OS_CANCEL') . '</span>'
		);

		$filter_date_from = $jinput->getString('filter_date_from', '');
		$lists['filter_date_from'] = $filter_date_from;
		if ($filter_date_from != '') {
			$filter_date_from .= " 00:00:00";
			$condition .= " AND b.booking_date >= " . $db->quote($filter_date_from);
		}
		
		$filter_date_to = $jinput->getString('filter_date_to', '');
		$lists['filter_date_to'] = $filter_date_to;
		if ($filter_date_to != '') {
			$filter_date_to .= " 00:00:00";
			$condition .= " AND b.booking_date <= " . $db->quote($filter_date_to);
		}

		if ($keyword != "") {
			$condition .= " AND (a.order_name LIKE " . $db->quote('%' . $db->escape($keyword, true) . '%', false) . 
						" OR a.order_phone LIKE " . $db->quote('%' . $db->escape($keyword, true) . '%', false) . 
						" OR a.order_email LIKE " . $db->quote('%' . $db->escape($keyword, true) . '%', false) . ")";
		}

		$filter_venue = $jinput->getInt('filter_venue', 0);
		$filter_service = $jinput->getInt('filter_service', 0);
		$filter_employee = $jinput->getInt('filter_employee', 0);

		if ($filter_service > 0 || $filter_employee > 0 || $filter_date_from != '' || $filter_date_to != '' || $filter_venue > 0) {
			$add_query = " INNER JOIN #__app_sch_order_items AS b ON a.id = b.order_id ";
			$condition .= $filter_service ? " AND b.sid = '$filter_service' " : '';
			$condition .= $filter_employee ? " AND b.eid = '$filter_employee' " : '';
			$condition .= $filter_venue ? " AND b.sid IN (SELECT sid FROM `#__app_sch_venue_services` WHERE vid = '$filter_venue')" : '';
		}

		// Xây dựng điều kiện kiểm tra quyền truy cập
		$accessCondition = "";
		$serviceAccessCondition = "";
		$employeeAccessCondition = "";	
		$venueAccessCondition = "";
		
		// Nếu không phải là Super Admin
		if (!in_array(8, $userGroups)) {

			// Điều kiện kiểm tra quyền truy cập cho services
			$serviceAccessCondition = " AND s.access IN (" . implode(',', $userAccessLevels) . ")";

			// Điều kiện kiểm tra quyền truy cập cho employees
			$employeeAccessCondition = " AND e.access IN (" . implode(',', $userAccessLevels) . ")";

			// Điều kiện kiểm tra quyền truy cập cho venues
			$venueAccessCondition = " AND v.access IN (" . implode(',', $userAccessLevels) . ")";
			
		}

		// filter service
		$options = [];
		$extraVenueSql = "";
		$extraVenueSql1 = "";
		
		if ($filter_venue) {
			$extraVenueSql = " AND a.id IN (SELECT sid FROM #__app_sch_venue_services WHERE vid = '$filter_venue')";
			$extraVenueSql1 = " AND id IN (SELECT sid FROM #__app_sch_venue_services WHERE vid = '$filter_venue')";
		}
		
		if ($filter_employee) {
			$query = " SELECT a.id AS value, a.service_name AS text"
				. " FROM #__app_sch_services AS a"
				. " INNER JOIN #__app_sch_employee_service AS b ON (a.id = b.service_id AND b.employee_id = '$filter_employee')"
				. " WHERE a.published = '1' "
				. $extraVenueSql;
			
			// Thêm điều kiện kiểm tra quyền truy cập
			if (!in_array(8, $userGroups)) {
				$query .= " AND (a.access = 0";
				foreach ($userGroups as $groupId) {
					$query .= " OR a.access = " . $db->quote($groupId);
				}
				$query .= ")";
			}
			
			$query .= " ORDER BY a.service_name, a.ordering";
		} else {
			$query = " SELECT `id` AS value, `service_name` AS text"
				. " FROM #__app_sch_services"
				. " WHERE `published` = '1' "
				. $extraVenueSql1;
			
			// Thêm điều kiện kiểm tra quyền truy cập
			if (!in_array(8, $userGroups)) {
				$query .= " AND (access = 0";
				foreach ($userGroups as $groupId) {
					$query .= " OR access = " . $db->quote($groupId);
				}
				$query .= ")";
			}
			
			$query .= " ORDER BY service_name, ordering";
		}
		
		$db->setQuery($query);
		//echo $db->getQuery();
		$options = $db->loadObjectList();
		array_unshift($options, HTMLHelper::_('select.option', 0, Text::_('OS_FILTER_SERVICE')));
		$lists['filter_service'] = HTMLHelper::_('select.genericlist', $options, 'filter_service', 'class="input-medium form-select" onchange="javascript:submitFilterForm();" ', 'value', 'text', $filter_service);
		
		// filter employee
		$options = [];
			
		if ($filter_service) {
			$query = " SELECT a.id AS value, a.employee_name AS text"
				. " FROM #__app_sch_employee AS a"
				. " INNER JOIN #__app_sch_employee_service AS b ON (a.id = b.employee_id AND b.service_id = '$filter_service')"
				. " WHERE 1=1";
			
			// Thêm điều kiện kiểm tra quyền truy cập
			if (!in_array(8, $userGroups)) {
				$query .= " AND a.access in (" . $accessLevelsList . ")";
			}
			
			$query .= " ORDER BY a.employee_name, b.ordering";
		} else {
			$query = " SELECT `id` AS value, `employee_name` AS text"
				. " FROM #__app_sch_employee"
				. " WHERE 1=1";
			
			// Thêm điều kiện kiểm tra quyền truy cập
			if (!in_array(8, $userGroups)) {
				$query .= " AND `access` in (" . $accessLevelsList . ")";
			}
			
			$query .= " ORDER BY employee_name";
		}
		
		$db->setQuery($query);
		$options = $db->loadObjectList();
		array_unshift($options, HTMLHelper::_('select.option', 0, Text::_('OS_SELECT_EMPLOYEE')));
		$lists['filter_employee'] = HTMLHelper::_('select.genericlist', $options, 'filter_employee', 'class="input-medium form-select" onchange="javascript:submitFilterForm();" ', 'value', 'text', $filter_employee);

		$extraServiceSql = "";
		if ($filter_service) {
			$extraServiceSql = " AND id IN (SELECT vid FROM #__app_sch_venue_services WHERE sid = '$filter_service')";
		}

		$venueQuery = "SELECT id as value, CONCAT(address,' ',city,' ',state) as text 
					FROM `#__app_sch_venues` 
					WHERE published = '1' $extraServiceSql";
		
		// Thêm điều kiện kiểm tra quyền truy cập cho venues
		if (!in_array(8, $userGroups)) {
			$venueQuery .= " AND `access` in (" . $accessLevelsList . ")";
		}
		
		$venueQuery .= " ORDER BY address";
		
		$db->setQuery($venueQuery);
		$venues = $db->loadObjectList();
		
		if (count($venues) > 0) {
			$options = [];
			$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_SELECT_VENUE'));
			$options = array_merge($options, $venues);
			$lists['filter_venue'] = HTMLHelper::_('select.genericlist', $options, 'filter_venue', 'class="input-medium form-select" onchange="javascript:submitFilterForm();" ', 'value', 'text', $filter_venue);
		}

		// Xây dựng truy vấn chính với điều kiện kiểm tra quyền truy cập
		$baseQuery = "FROM #__app_sch_orders AS a";
		
		if (empty($add_query) && ($filter_service > 0 || $filter_employee > 0 || $filter_date_from != '' || $filter_date_to != '' || $filter_venue > 0)) {
			$add_query = " INNER JOIN #__app_sch_order_items AS b ON a.id = b.order_id ";
		}
		
		// Thêm joins để kiểm tra quyền truy cập
		if (!in_array(8, $userGroups)) {
			if (strpos($add_query, "INNER JOIN #__app_sch_order_items AS b") === false) {
				$add_query .= " INNER JOIN #__app_sch_order_items AS b ON a.id = b.order_id ";
			}
			
			$add_query .= " LEFT JOIN #__app_sch_services AS s ON b.sid = s.id ";
			$add_query .= " LEFT JOIN #__app_sch_employee AS e ON b.eid = e.id ";
			$add_query .= " LEFT JOIN #__app_sch_venue_services AS vs ON b.sid = vs.sid ";
			$add_query .= " LEFT JOIN #__app_sch_venues AS v ON vs.vid = v.id ";
			
			// Thêm điều kiện kiểm tra quyền truy cập
			$condition .= " AND s.access IN ($accessLevelsList)";
			$condition .= " AND e.access IN ($accessLevelsList)";
			$condition .= " AND (v.access IS NULL OR v.access IN ($accessLevelsList))";
		}
		
		// Đếm tổng số bản ghi
		$count = "SELECT COUNT(DISTINCT a.id) " . $baseQuery . $add_query . " WHERE 1=1" . $condition;
		//echo $count;die();
		$db->setQuery($count);
		$total = $db->loadResult();
		
		$pageNav = new Pagination($total, $limitstart, $limit);
		
		if ($filter_date_from != '') {
			$pageNav->setAdditionalUrlParam('filter_date_from', $filter_date_from);
		}
		if ($filter_date_to != '') {
			$pageNav->setAdditionalUrlParam('filter_date_to', $filter_date_to);
		}
		if ($keyword != '') {
			$pageNav->setAdditionalUrlParam('keyword', $keyword);
		}
		if ($filter_status != '') {
			$pageNav->setAdditionalUrlParam('filter_status', $filter_status);
		}
		if ($filter_venue > 0) {
			$pageNav->setAdditionalUrlParam('filter_venue', $filter_venue);
		}
		if ($filter_service > 0) {
			$pageNav->setAdditionalUrlParam('filter_service', $filter_service);
		}
		if ($filter_employee > 0) {
			$pageNav->setAdditionalUrlParam('filter_employee', $filter_employee);
		}
		
		// Lấy danh sách đơn hàng
		$list = "SELECT DISTINCT(a.id), a.* " . $baseQuery . $add_query . " WHERE 1=1 " . $condition . " GROUP BY a.id ORDER BY a.id DESC";
		$db->setQuery($list, $pageNav->limitstart, $pageNav->limit);
		$rows = $db->loadObjectList();

		HTML_OSappscheduleManage::listOrders($rows, $lists, $pageNav);
	}


	static function changeorderstatus()
	{
		global $configClass;
		$mainframe		= Factory::getApplication();
		$db				= Factory::getContainer()->get('db');
		$jinput			= $mainframe->input;
		
		if ((int)Factory::getUser()->id == 0 || !Factory::getUser()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
		{
			?>
			<div class="alert-box" id="alertBox">
				<p><?php echo Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'); ?></p>
			</div>
			<?php
		}
		else
		{
			$id			= $jinput->getInt('id');
			$query		= $db->getQuery(true)->select('order_status')->from('#__app_sch_orders')->where('id='.$id);
			$db->setQuery($query);
			$order_status = $db->loadResult();
			$optionArr = [];
			$statusArr = [Text::_('OS_PENDING'),Text::_('OS_COMPLETED'),Text::_('OS_CANCELED'),Text::_('OS_ATTENDED'),Text::_('OS_TIMEOUT'),Text::_('OS_DECLINED'),Text::_('OS_REFUNDED')];
			$statusVarriableCode = ['P','S','C','A','T','D','R'];
			for($j=0;$j<count($statusArr);$j++)
			{
				$optionArr[] = HTMLHelper::_('select.option',$statusVarriableCode[$j],$statusArr[$j]);				
			}
			$lists['order_status'] = HTMLHelper::_('select.genericlist',$optionArr,'orderstatus','class="form-select"','value','text',$order_status);

			if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/changeorderstatus.php')))
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
			}
			else
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
			}
			$tpl->set('lists',$lists);
			$tpl->set('id',$id);
			$tpl->set('configClass',$configClass);
			$body = $tpl->fetch("changeorderstatus.php");
			echo $body;
		}
	}


	static function dochangeorderstatus()
	{
		$configClass	= OSBHelper::loadConfig();
		$mainframe		= Factory::getApplication();

		if ((int)Factory::getApplication()->getIdentity()->id == 0 || !Factory::getApplication()->getIdentity()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
		{
			$response = [
			'status' => 'error',
			'message' => Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'),
			];
		}
		else
		{
			$jinput			= $mainframe->input;
			$db				= Factory::getContainer()->get('db');
			$order_id		= $jinput->getInt('id');

			$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
			$row			= $db->loadObject();
			$old_status		= $row->order_status;
			$new_status     = $jinput->get('orderstatus','P','string');

			if($new_status != $old_status)
			{
				$db->setQuery("Update #__app_sch_orders set order_status = ".$db->quote($new_status)." where id = '$order_id'");
				$db->execute();

				if($new_status == "S" && $old_status != "S")
				{
					if($row->send_email == 0)
					{
						HelperOSappscheduleCommon::sendEmail("confirm",$order_id);
						HelperOSappscheduleCommon::sendSMS('confirm',$order_id);
					}
					HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$order_id,0);				
					HelperOSappscheduleCommon::sendSMS('confirmtoEmployee',$order_id);
					PluginHelper::importPlugin('osservicesbooking');
					$results=[];
					$results = $mainframe->triggerEvent('onOrderActive', array($row));
					OSBHelper::updateGoogleCalendar($order_id);
				}
				
				if($new_status == "C" && $old_status != "C")
				{
					HelperOSappscheduleCommon::sendCancelledEmail($order_id);
					HelperOSappscheduleCommon::sendSMS('cancel',$order_id);
					HelperOSappscheduleCommon::sendEmail('customer_cancel_order',$order_id);
					HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$order_id,0);
					if($configClass['integrate_gcalendar'] == 1)
					{
						OSBHelper::removeEventOnGCalendar($order_id);
					}
					if($configClass['waiting_list'] == 1)
					{
						OSBHelper::sendWaitingNotification($order_id);
					}

					$db->setQuery("Select * from #__app_sch_order_items where order_id = '$order_id'");
					$items = $db->loadObjectList();
					if(count($items) > 0)
					{
						foreach($items as $item)
						{
							if($configClass['apply_rest_time'] == 0)
							{
								$db->setQuery("DELETE FROM #__app_sch_employee_busy_time WHERE related_order_item_id = '$item->id'");
							}
							else
							{
								$db->setQuery("DELETE FROM #__app_sch_service_availability WHERE order_item_id = '$item->id'");
							}
							$db->execute();
						}
					}
					
				}
				
				//Send alert email
				if($old_status != $new_status && $new_status != "C")
				{
					HelperOSappscheduleCommon::sendEmail("order_status_changed_to_customer",$order_id);
					HelperOSappscheduleCommon::sendSMS('order_status_changed_to_customer',$order_id);
				}
				
				if($new_status == "A" && $old_status != "A")
				{
					HelperOSappscheduleCommon::sendEmail('attended_thankyou_email',$order_id);
				}
			}
			$response = [
			'status' => 'success',
			'message' => Text::_('OS_ORDER_DATA_HAVE_BEEN_UPDATED_SUCCESSFULLY'),
			];
		}
		Factory::getDocument()->setMimeEncoding('application/json');
		echo json_encode($response);
		exit;
	}


    /**
     * Remove orders
     * @throws Exception
     */
	static function removeOrders()
	{
		global $mainframe,$configClass,$jinput;
		$mainframe = Factory::getApplication();
		$db = Factory::getContainer()->get('db');
		$cid = $jinput->get('cid',[],'array');
		$cid = ArrayHelper::toInteger($cid);
		if(count($cid)>0)	
		{
			foreach ($cid as $id)
			{
				HelperOSappscheduleCommon::sendCancelledEmail($id);
				HelperOSappscheduleCommon::sendSMS('cancel',$id);
				HelperOSappscheduleCommon::sendEmail('customer_cancel_order',$id);
				HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$id,0);
			}
			
			$cids = implode(",",$cid);
			$db->setQuery("DELETE FROM #__app_sch_orders WHERE id IN ($cids)");
			$db->execute();
			
			foreach($cid as $id)
			{
				$db->setQuery("Select id from #__app_sch_order_items where order_id = '$id'");
				$items = $db->loadColumn();
				if(count($items))
				{
					foreach($items as $item)
					{
						OSBHelper::removeOrderItem($item, $id);
					}
				}
			}

			$msg = count($cid) . " " .Text::_("OS_ITEMS_HAS_BEEN_DELETED");
		}
		else
		{
            $msg = Text::_("OS_SELECT_ORDER_ITEMS_YOU_WANT_TO_REMOVE");
        }
		$mainframe->enqueueMessage($msg);
		$return		= $jinput->getString('return', '');
		if($return == "")
		{
			$return	= Route::_('index.php?option=com_osservicesbooking&task=manage_orders&Itemid='.$jinput->getInt('Itemid'));
		}
		else
		{
			$return = base64_decode($return);
		}
		$mainframe->enqueueMessage($msg);
		$mainframe->redirect($return);
	}

	static function editorder()
	{
        global $mainframe,$jinput;
        $option             = $jinput->getString('option','');
        $id                 = $jinput->getInt('id',0);
        $db                 = Factory::getContainer()->get('db');
        $config             = new JConfig();
        $offset             = $config->offset;
        date_default_timezone_set($offset);
		$document			= Factory::getApplication()->getDocument();
		OSBHelper::addScript(Uri::root(true)."/media/com_osservicesbooking/assets/js/jquery-ui.min.js");
		//$document->addStyleSheet('//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.min.css');
		HTMLHelper::_('jquery.framework');

        require_once JPATH_ROOT.'/administrator/components/com_osservicesbooking/tables/order.php';
        $row 		        = new OsAppTableOrder($db); 

        $row->load((int)$id);

        $options = [];
        $options[]			= HTMLHelper::_('select.option','P',Text::_('OS_PENDING'));
        $options[]			= HTMLHelper::_('select.option','S',Text::_('OS_COMPLETE'));
        $options[]			= HTMLHelper::_('select.option','C',Text::_('OS_CANCEL'));
        $row->order_status_select_list = OSBHelper::buildOrderStaticDropdownList($row->order_status,'','','order_status');
        // list detail
        // limit page
        $limit					= $mainframe->getUserStateFromRequest( 'order.global.list.limit', 'limit', $mainframe->getCfg('list_limit'), 'int' );
        $limitstart				= $mainframe->getUserStateFromRequest( $option.'.order.limitstart', 'limitstart', 0, 'int' );
        // get database
        $count = " SELECT count(a.id) FROM #__app_sch_order_items AS a "
            ."\n INNER JOIN #__app_sch_employee AS b ON a.eid = b.id"
            ."\n INNER JOIN #__app_sch_services AS c ON a.sid = c.id"
            ."\n WHERE a.order_id = '$row->id'";
        $db->setQuery($count);
        $total = $db->loadResult();
        jimport('joomla.html.pagination');
        $pageNav = new Pagination($total,$limitstart,$limit);

        $list = " SELECT a.*, c.service_name, c.service_time_type, b.employee_name FROM #__app_sch_order_items AS a "
            ."\n INNER JOIN #__app_sch_employee AS b ON a.eid = b.id"
            ."\n INNER JOIN #__app_sch_services AS c ON a.sid = c.id"
            ."\n WHERE a.order_id = '$row->id' order by a.booking_date"
        ;

        $db->setQuery($list,$pageNav->limitstart,$pageNav->limit);
        $rows = $db->loadObjectList();
        $db->setQuery("Select a.*,b.fvalue from #__app_sch_fields as a inner join #__app_sch_field_data as b on b.fid = a.id  where b.order_id = '$id'");
        $fields = $db->loadObjectList();

        $countryArr[] = HTMLHelper::_('select.option','','');
        $db->setQuery("Select country_name as value, country_name as text from #__app_sch_countries order by country_name");
        $countries = $db->loadObjectList();
        $countryArr = array_merge($countryArr,$countries);
        $lists['country'] = HTMLHelper::_('select.genericlist',$countryArr,'order_country','class="input-medium form-select"','value','text',$row->order_country);

        $db->setQuery("Select name as value, title as text from #__app_sch_plugins where published = '1'");
        $paymentplugins = $db->loadObjectList();
        $optionArr = [];
        $optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_PAYMENT_METHOD'));
        $optionArr = array_merge($optionArr,$paymentplugins);
        $lists['payment'] = HTMLHelper::_('select.genericlist',$optionArr,'order_payment','class="input-medium form-select"','value','text',$row->order_payment);

        if ($row->order_date != $db->getNullDate()){
            $selectedHour   = date('G', strtotime($row->order_date));
            $selectedMinute = date('i', strtotime($row->order_date));
        }else{
            $selectedHour   = date('G');
            $selectedMinute = date('i');
            $row->order_date= date("Y-m-d",time());
        }
        if((int) $id == 0){
            $config = new JConfig();
            $offset = $config->offset;
            date_default_timezone_set($offset);
            $selectedHour   = date('G');
            $selectedMinute = date('i');
            $row->order_date= date("Y-m-d",time());
        }
        $lists['order_date_hour']   = HTMLHelper::_('select.integerlist', 0, 23, 1, 'order_date_hour', ' class="imini inputbox input-small form-select" ', $selectedHour);
        $lists['order_date_minute'] = HTMLHelper::_('select.integerlist', 0, 55, 5, 'order_date_minute', ' class="imini inputbox input-small form-select" ', $selectedMinute, '%02d');

		$optionArr = [];
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SALUTATION'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MR',Text::_('OS_MR'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MS',Text::_('OS_MS'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MRS',Text::_('OS_MRS'));
		$lists['salutation'] = HTMLHelper::_('select.genericlist',$optionArr,'order_salutation','class="'.$mapClass['input-large'].' form-select ishort" ','value','text',$row->order_salutation);

        HTML_OSappscheduleManage::orders_detail($option,$row,$rows,$pageNav,$fields,$lists);
    }

    /**
     * Save order details
     * @param $save
     * @throws Exception
     */
    static function saveOrder($save)
	{
        global $mainframe,$jinput,$configClass;
        $db                 = Factory::getContainer()->get('db');
		$query				= $db->getQuery(true);
        $mainframe 			= Factory::getApplication();
		$Itemid				= $jinput->getInt('Itemid');
        $id 				= $jinput->getInt('id',0);
        $old_status         = $jinput->get('old_status','P','string');
        $order_status       = $jinput->get('order_status','P','string');
        $row				= new OsAppTableOrder($db); 
        $row->load((int) $id);
        $post				= $jinput->post->getArray();
        $row->bind($post);
        $row->order_notes	= $_POST['notes'];
        $row->order_status	= $jinput->get('order_status','P','string');
        $row->order_date	= $jinput->get('order_date','0000-00-00','string');
		$row->order_date	= str_replace(" 00:00:00", "", $row->order_date);
		$row->order_date	.= " ".$jinput->getInt('order_date_hour',0).":".$jinput->getInt('order_date_minute',0).":00";

		$row->order_total	= $jinput->getFloat('order_total',0);
		$row->order_tax		= $jinput->getFloat('order_tax',0);
		$row->order_final_cost = $jinput->getFloat('order_final_cost',0);
		$row->order_upfront = $jinput->getFloat('order_upfront',0);
		$row->payment_fee	= $jinput->getFloat('payment_fee',0);
		$row->order_discount	= $jinput->getFloat('order_discount',0);
		$row->order_lang	= (string) $row->order_lang;
		$row->order_card_number = (string) $row->order_card_number;
		$row->order_card_type = (string) $row->order_card_type;
		$row->bank_id = (string) $row->bank_id;
		$row->params = (string) $row->params;
		$row->order_card_expiry_month = (int) $row->order_card_expiry_month;
		$row->order_card_expiry_year = (int) $row->order_card_expiry_year;
		$row->order_card_holder = (string) $row->order_card_holder;
		$row->order_cvv_code = (string) $row->order_cvv_code;
        if(!$row->store())
		{
			throw new Exception ($row->getError());
		}

        if($id == 0)
		{
            $newOrder = true;
            $id = $db->insertID();
        }
		else
		{
            $newOrder = false;
        }
        //save extra fields
        

		// Xóa dữ liệu trong bảng #__app_sch_order_options
		$query->clear()
			  ->delete($db->quoteName('#__app_sch_order_options'))
			  ->where($db->quoteName('order_id') . ' = ' . $db->quote($id));
		$db->setQuery($query);
		$db->execute();

		// Xóa dữ liệu trong bảng #__app_sch_field_data
		$query->clear()
			  ->delete($db->quoteName('#__app_sch_field_data'))
			  ->where($db->quoteName('order_id') . ' = ' . $db->quote($id));
		$db->setQuery($query);
		$db->execute();

		// Lấy danh sách các trường đã xuất bản
		$query->clear()
			  ->select('*')
			  ->from($db->quoteName('#__app_sch_fields'))
			  ->where($db->quoteName('published') . ' = 1')
			  ->where($db->quoteName('field_area') . ' = 1');
		$db->setQuery($query);
		$fields = $db->loadObjectList();

        if(count($fields) > 0)
		{
            for($i=0;$i<count($fields);$i++)
			{
                $field = $fields[$i];
                $field_id = $field->id;
                $field_type = $field->field_type;
                $field_name = "field_".$field_id;
                if($field_type == 0)
				{
                    $field_value = $jinput->get($field_name,'','string');
                    if($field_value != ""){
                        $query->clear();

						// Chuẩn bị dữ liệu cần chèn vào
						$columns = ['order_id', 'fid', 'fvalue'];
						$values  = [
							$db->quote($id),
							$db->quote($field_id),
							$db->quote($field_value)
						];

						// Tạo câu lệnh INSERT
						$query->insert($db->quoteName('#__app_sch_field_data'))
							  ->columns($db->quoteName($columns))
							  ->values(implode(',', $values));

						$db->setQuery($query);
						$db->execute();

                    }
                }
				elseif($field_type == 3)
				{
                    $photo_name = "field_".$field_id;
                    $old_photo_name = "old_field_".$field_id;
                    $old_photo_name = $jinput->get($old_photo_name,'','string');
                    $fvalue = "";
                    $field_data = "";
                    if(is_uploaded_file($_FILES[$photo_name]['tmp_name'])){
                        if(OSBHelper::checkIsPhotoFileUploaded($photo_name)){
                            $image_name = $_FILES[$photo_name]['name'];
                            $image_name = OSBHelper::processImageName($id.time().$image_name);
                            $original_image_link = JPATH_ROOT."/images/osservicesbooking/fields/".$image_name;
                            move_uploaded_file($_FILES[$photo_name]['tmp_name'],$original_image_link);
                            $fvalue = $image_name;
                        }
                    }
                    $remove_picture = "remove_picture_".$field_id;
                    $remove_picture = $jinput->getInt($remove_picture,0);
                    $query->clear();

					// Xác định giá trị cần chèn
					$insertValue = "";

					if (($remove_picture == 1) && ($fvalue != "")) {
						$insertValue = $fvalue;
					} elseif ($fvalue != "") {
						$insertValue = $fvalue;
					} elseif (($remove_picture == 0) && ($old_photo_name != "")) {
						$insertValue = $old_photo_name;
					}

					// Nếu có giá trị để chèn thì thực hiện INSERT
					if ($insertValue != "") {
						$columns = ['order_id', 'fid', 'fvalue'];
						$values  = [
							$db->quote($id),
							$db->quote($field_id),
							$db->quote($insertValue)
						];

						$query->insert($db->quoteName('#__app_sch_field_data'))
							  ->columns($db->quoteName($columns))
							  ->values(implode(',', $values));

						$db->setQuery($query);
						$db->execute();
					}

                }
				else
				{
                    $field_value = $jinput->get($field_name,'','string');
                    if($field_value != ""){
                        $field_value_array = explode(",",$field_value);
                        //print_r($field_value_array);
                        if(count($field_value_array) > 0){
                            for($j=0;$j<count($field_value_array);$j++){
                                $value = $field_value_array[$j];
                                $query->clear();

								// Xác định cột và giá trị
								$columns = ['order_id', 'field_id', 'option_id'];
								$values  = [
									$db->quote($id),
									$db->quote($field_id),
									$db->quote($value)
								];

								// Tạo câu lệnh INSERT an toàn
								$query->insert($db->quoteName('#__app_sch_order_options'))
									  ->columns($db->quoteName($columns))
									  ->values(implode(',', $values));

								$db->setQuery($query);
								$db->execute();

                            }
                        }
                    }
                }
            }
        }
        //send email to notify customers and employees
		if(!$newOrder)
		{
			OSBHelper::sendEmailAfterSavingOrder($id,$order_status,$old_status);
			HelperOSappscheduleCommon::sendEmail('order_updated_notification',$id);
		}
        if($newOrder)
		{
            $msg = Text::_("OS_PLEASE_ADD_ORDER_ITEMS");
			$mainframe->enqueueMessage($msg);
            $mainframe->redirect(Uri::root()."index.php?option=com_osservicesbooking&task=manage_addservice&order_id=".$id."&Itemid=".$Itemid);
        }
        if ($save || !$id){
            $msg = Text::_("OS_ORDER_HAS_BEEN_CHANGED");
			$mainframe->enqueueMessage($msg);
            $mainframe->redirect(Uri::root()."index.php?option=com_osservicesbooking&task=manage_orders&Itemid=".$Itemid);
        }else{
            $msg = Text::_("OS_ORDER_HAS_BEEN_CHANGED");
			$mainframe->enqueueMessage($msg);
            $mainframe->redirect(Uri::root()."index.php?option=com_osservicesbooking&task=manage_editorder&id=".$id."&Itemid=".$Itemid);
        }
    }


    /**
     * Add order items
     */
    static function addOrderItems($edit)
    {
        global $mainframe,$configClass,$jinput;
        $db 		    = Factory::getContainer()->get('db');
        $id				= $jinput->getInt('id',0);
        $query	        = $db->getQuery(true);
        if($edit == 1)
        {
            $query->select('*')->from('#__app_sch_order_items')->where('id = '.$id);
            $db->setQuery($query);
            $item	= $db->loadObject();
            $query->clear();
            $order_id	= $item->order_id;
            $sid		= $item->sid;
            $vid		= $item->vid;
            $eid		= $item->eid;
            $booking_date = $item->booking_date;
        }
        else
        {
            $order_id = $jinput->getInt('order_id', 0);
            $sid = $jinput->getInt('sid', 0);
            $vid = $jinput->getInt('vid', 0);
            $eid = $jinput->getInt('eid', 0);
            $booking_date = $jinput->get('booking_date', '', 'string');
        }
        $query	        = $db->getQuery(true);
        $query->select('a.id as value,a.service_name as text');
        $query->from($db->quoteName('#__app_sch_services').' AS a');
        $query->where("a.published = '1'");
        if($vid > 0){
            $query->where("a.id in (Select sid from #__app_sch_venue_services where vid = '$vid')");
        }
        $query->order($db->escape('a.service_name'));
        $db->setQuery($query);
        //echo $db->getQuery();
        $services = $db->loadObjectList();
        $optionArr[] = HTMLHelper::_('select.option','','');
        $optionArr = array_merge($optionArr,$services);
        $lists['services'] = HTMLHelper::_('select.genericlist',$optionArr,'sid','class="input-large form-select" onChange="javascript:document.adminForm.submit();"','value','text',$sid);

        $query->clear()
			->select([
				'a.id AS value',
				"CONCAT(a.address, ',', a.city, ',', a.state) AS text"
			])
			->from($db->quoteName('#__app_sch_venues', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_venue_services', 'b') . ' ON b.vid = a.id')
			->where($db->quoteName('a.published') . ' = 1');

		// Thêm điều kiện nếu $sid > 0
		if ($sid > 0) {
			$query->where($db->quoteName('b.sid') . ' = ' . (int)$sid);
		}

		// Thêm group by và order by
		$query->group($db->quoteName('a.id'))
			  ->order($db->quoteName('a.address'));

		$db->setQuery($query);

        //echo $db->getQuery();
        $venues = $db->loadObjectList();
        $optionArr = [];
        $optionArr[] = HTMLHelper::_('select.option','','');
        $optionArr = array_merge($optionArr,$venues);
        $lists['venues'] = HTMLHelper::_('select.genericlist',$optionArr,'vid','class="input-large form-select" onChange="javascript:document.adminForm.submit();"','value','text',$vid);

        $query->clear();
        $query->select('id as value, employee_name as text');
        $query->from('#__app_sch_employee');
        $query->where("published = '1'");
        if($sid > 0){
            $query->where("id in (Select employee_id from #__app_sch_employee_service where service_id = '$sid')");
        }
        if($vid > 0){
            $query->where("id in (Select employee_id from #__app_sch_employee_service where vid = '$vid')");
        }
        $query->order('employee_name');
        $db->setQuery($query);
        $employees = $db->loadObjectList();
        $optionArr = [];
        $optionArr[] = HTMLHelper::_('select.option','','');
        $optionArr = array_merge($optionArr,$employees);
        $lists['employees'] = HTMLHelper::_('select.genericlist',$optionArr,'eid','class="input-large form-select" onChange="javascript:document.adminForm.submit();"','value','text',$eid);

        if($sid > 0 && $eid > 0)
		{
            //show date
            $show_date = 1;
        }
		else
		{
            $show_date = 0;
        }

        if($sid > 0 && $eid > 0 && $booking_date != "")
		{
            if(OSBHelper::checkAvailableDate($sid,$eid,$booking_date))
			{

            }
        }
        HTML_OSappscheduleManage::addServicesForm($id, $order_id,$lists,$show_date,$sid,$vid,$eid,$booking_date);
    }

    /**
     * Save order item
     */
    static function saveOrderItem()
    {
        global $mainframe,$configClass,$jinput;
        jimport('joomla.filesystem.file');
        require_once JPATH_ROOT.'/administrator/components/com_osservicesbooking/tables/orderitem.php';
        $db 		= Factory::getContainer()->get('db');
		$query		= $db->getQuery(true); 
        $id			= $jinput->getInt('id',0);
        $order_id 	= $jinput->getInt('order_id',0);
        $sid 		= $jinput->getInt('sid',0);
        $eid		= $jinput->getInt('eid',0);
        $vid		= $jinput->getInt('vid',0);
        $start_time = $jinput->getInt('start_time',0);
        $end_time	= $jinput->getInt('end_time',0);
        $nslots 	= $jinput->getInt('nslots',0);
        $field_ids  = $jinput->get('field_ids'.$sid,'','string');
        $booking_date = $jinput->getString('booking_date','');


        //OSB 2.3.3. add
        $db->setQuery("Select * from #__app_sch_employee where id = '$eid'");
        $employee               = $db->loadObject();
        $client_id              = $employee->client_id;
        $app_name               = $employee->app_name;
        $app_email_address      = $employee->app_email_address;
        $p12_key_filename       = $employee->p12_key_filename;
        $gcalendarid            = $employee->gcalendarid;

        //we should remove all events on Google Calendar first
        if($id > 0)
        {
            OSBHelper::removeOneEventOnGCalendar($id);
        }

        $db->setQuery("Select * from #__app_sch_services where id = '$sid'");
        $service				= $db->loadObject();
		$service_name			= $service->service_name;
        $selected_timeslots     = $jinput->get('selected_timeslots',[],'array');
        if(count($selected_timeslots) > 0)
        {
            for($t = 0;$t<count($selected_timeslots);$t++)
            {
                $timeslot       = $selected_timeslots[$t];
                $timeslotArr    = explode("-",$timeslot);
                $nslots         = $jinput->getInt("nslots".$timeslot,1);
                $start_time     = $timeslotArr[0];
                $end_time       = $timeslotArr[1];
                $row            = new OsAppTableOrderItem($db); 
				$post			= $jinput->post->getArray();
                $row->bind($post);
                $row->id        = (int) $id;
                $row->start_time = $start_time;
                $row->end_time  = $end_time;
				$row->booking_date = date("Y-m-d", $start_time);
                $row->nslots    = $nslots;
				$row->additional_information = '';
				$row->gcalendar_event_id = '';

				$row->total_cost = 0;
				$row->vid		= (int) $row->vid;
                if(!$row->store())
				{
					throw new Exception($row->getError(), 500);
				}
                if($id > 0)
                {
                    $order_item_id = $id;
                }
                else
                {
                    $order_item_id = $db->insertid();
                }

                if($configClass['integrate_gcalendar'] == 1 && $client_id != "" && $app_name != "" && $app_email_address != "" && $gcalendarid != "" && $p12_key_filename != "" && File::exists(JPATH_COMPONENT_SITE."/".$p12_key_filename) )
				{
                    OSBHelper::addEventonGCalendar(trim($client_id),trim($app_name),trim($app_email_address),trim($p12_key_filename),trim($gcalendarid),$service_name,$start_time,$end_time,$booking_date,$order_item_id,$order_id);
                }

                if($id > 0)
                {
                    $db->setQuery("Delete from #__app_sch_order_field_options where order_item_id = '$id'");
                    $db->execute();
                }
                if($field_ids != "")
                {
                    $fieldArr = explode(",",$field_ids);
                    if(count($fieldArr) > 0)
                    {
                        for($i=0;$i<count($fieldArr);$i++)
                        {
                            $field = trim($fieldArr[$i]);
                            $field_name = "field_".$sid."_".$eid."_".$field."_selected";
                            $field_value = $jinput->get($field_name,'','string');
                            if($field_value != "")
                            {
                                $field_value_array = explode(",",$field_value);
                                if(count($field_value_array) > 0)
                                {
                                    for($j=0;$j<count($field_value_array);$j++)
                                    {
                                        $db->setQuery("INSERT INTO #__app_sch_order_field_options (id, order_item_id,field_id, option_id) VALUES (NULL,'$order_item_id','$field','".$field_value_array[$j]."')");
                                        $db->execute();
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

		if($service->service_time_type == 1 && OSBHelper::havingTimeSlotsDiscount($sid))
		{
			
			$query->clear(); // Reset truy vấn trước khi sử dụng

			$query->select('SUM(nslots)')
				  ->from($db->quoteName('#__app_sch_order_items'))
				  ->where([
					  $db->quoteName('start_time') . ' = ' . $db->quote($start_time),
					  $db->quoteName('booking_date') . ' = ' . $db->quote($booking_date),
					  $db->quoteName('order_id') . ' = ' . (int) $order_id,
					  $db->quoteName('sid') . ' = ' . (int) $sid
				  ]);

			$db->setQuery($query);
			$total_nslots = (int) $db->loadResult();

			//find total timeslots of this service in current oder
			if(OSBHelper::canAdjustPriceBasedTimeslots($sid, $total_nslots)) //having discount by timeslot yet?
			{
				$discount_by_timeslot = true;
				//update cost of the existing item in this order

				$query->clear(); // Reset truy vấn trước khi sử dụng

				$query->select('*')
					  ->from($db->quoteName('#__app_sch_order_items'))
					  ->where([
						  $db->quoteName('start_time') . ' = ' . $db->quote($start_time),
						  $db->quoteName('booking_date') . ' = ' . $db->quote($booking_date),
						  $db->quoteName('order_id') . ' = ' . (int) $order_id,
						  $db->quoteName('sid') . ' = ' . (int) $sid
					  ]);

				$db->setQuery($query);
				$temp_order_items = $db->loadObjectList();


				
				foreach($temp_order_items as $temp_order_item)
				{
					$already_discounted = $temp_order_item->already_discounted;
					$timeslots_cost     = $temp_order_item->timeslots_cost;
					$baseCost			= OSBHelper::returnServicePrice($sid, $temp_order_item->booking_date);

					$number_slots       = $temp_order_item->nslots;
					$cost_per_slot      = $timeslots_cost/$number_slots;
					$cost_per_slot_new  = OSBHelper::discountBySlotsWithoutCheckingNumberSlots($sid, $baseCost, $total_nslots);
					$timeslots_cost_new = $cost_per_slot_new*$number_slots;
					$total_cost         = $timeslots_cost_new + $temp_order_item->other_cost;
					if($total_cost < 0)
					{
						$total_cost		= 0;
					}
					$query->clear(); // Reset truy vấn trước khi sử dụng

					$fields = [
						$db->quoteName('already_discounted') . ' = 1',
						$db->quoteName('timeslots_cost') . ' = ' . $db->quote($timeslots_cost_new),
						$db->quoteName('total_cost') . ' = ' . $db->quote($total_cost)
					];

					$conditions = [
						$db->quoteName('id') . ' = ' . (int) $temp_order_item->id
					];

					$query->update($db->quoteName('#__app_sch_temp_order_items'))
						  ->set($fields)
						  ->where($conditions);

					$db->setQuery($query);
					$db->execute();

				}
			}

			$other_cost	= ($employee->additional_price + $extracost)*$nslots;
			$total_cost = $timeslots_cost_new + $other_cost;
			$db->setQuery(
				$query->clear()
					->update($db->quoteName('#__app_sch_order_items'))
					->set($db->quoteName('total_cost') . ' = ' . $db->quote($total_cost))
					->where($db->quoteName('id') . ' = ' . $db->quote($order_item_id))
			);
			$db->execute();
		}
		else
		{
			$timeslots_cost = OSBHelper::returnServicePrice($sid,$booking_date,$nslots,$eid,false)*$nslots;
			$other_cost	= ($employee->additional_price + $extracost)*$nslots;
			$total_cost = $timeslots_cost + $other_cost;
			$db->setQuery(
				$query->clear()
					->update($db->quoteName('#__app_sch_order_items'))
					->set($db->quoteName('total_cost') . ' = ' . $db->quote($total_cost))
					->where($db->quoteName('id') . ' = ' . $db->quote($order_item_id))
			);
			$db->execute();
		}
		
		require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/classes/orders.php';
		OSappscheduleOrders::updateOrderCost($order_id);

        //save complete
        $msg = Text::_('OS_NEW_SERVICE_HAS_BEEN_ADDED_TO_ORDER');
        $mainframe->enqueueMessage($msg);
        $mainframe->redirect(Uri::root()."index.php?option=com_osservicesbooking&task=manage_editorder&id=".$order_id."&Itemid=".$jinput->getInt('Itemid'));
    }

    /**
     * This static function is used to remove order item
     */
    static function removeService()
	{
        global $mainframe,$configClass,$jinput;
        $db             = Factory::getContainer()->get('db');
        $order_id       = $jinput->getInt('order_id',0);
        $id             = $jinput->getInt('id',0);
        OSBHelper::removeOrderItem($id, $order_id);

		require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/classes/orders.php';
		OSappscheduleOrders::updateOrderCost($order_id);
        //remove complete
        $msg = Text::_('OS_SERVICE_HAS_BEEN_REMOVED');
		$mainframe->enqueueMessage($msg);
        $mainframe->redirect("index.php?option=com_osservicesbooking&task=manage_editorder&id=".$order_id."&Itemid=".$jinput->getInt('Itemid'));
    }

    /**
     * Export invoice
     */
    static function exportInvoice(){
        global $configClass,$jinput;
        $cid = $jinput->get('cid',array(),'array');
        $cid = ArrayHelper::toInteger($cid);
		if(count($cid) == 0)
		{
			$itemid = Factory::getApplication()->input->getInt('Itemid',0);
			Factory::getApplication()->enqueueMessage(Text::_('OS_PLEASE_SELECT_ORDER_TO_EXPORT_THE_INVOICE'));
			Factory::getApplication()->redirect(Route::_('index.php?option=com_osservicesbooking&task=manageAllOrders&Itemid='.$itemid));
		}
        $id = $cid[0];
        require_once JPATH_ROOT . "/components/com_osservicesbooking/tcpdf/tcpdf.php";
        //require_once JPATH_ROOT . "/components/com_osservicesbooking/tcpdf/config/lang/eng.php";
        $return = OSBHelper::generateOrderPdf($id);
        while ( @ob_end_clean () );
        OsbInvoice::processDownload ( $return[0],$return[1]);
    }

    static function manage_exportSelectedOrders()
    {
        global $configClass,$jinput;
        $cid = $jinput->get('cid',array(),'array');
        $cid = ArrayHelper::toInteger($cid);
        require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/classes/orders.php';
        OSappscheduleOrders::exportCsv('com_osservicesbooking',$cid);
    }

    static function manage_exportCsv()
    {
        require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/classes/orders.php';
        OSappscheduleOrders::exportOrders();
    }

	static function manageUsers()
	{
		global $jinput;
		$db					= Factory::getContainer()->get('db');
		$filter_group_id	= $jinput->getInt('filter_group_id',0);
		$limitstart			= $jinput->getInt('limitstart',0);
		$limit				= $jinput->getInt('limit',20);
		$filter_search		= $jinput->getString('filter_search','');
		$query				= "Select count(tbl.id) from #__users as tbl where tbl.block = 0";
		if($filter_group_id > 0)
		{
			$lists['filter_group_id'] = $filter_group_id;
			$query			.= " and tbl.id IN (SELECT user_id FROM #__user_usergroup_map WHERE group_id=" . (int) $filter_group_id . ")";
		}
		if($filter_search != "")
		{
			$query			.= " and (tbl.name like '%".$filter_search."%' or tbl.username like '%".$filter_search."%' or tbl.email like '%".$filter_search."%')";
		}
		$db->setQuery($query);
		$total				= $db->loadResult();
		jimport('joomla.html.pagination');
		$pageNav 					= new Pagination($total,$limitstart,$limit);

		$query				= "Select tbl.* from #__users as tbl where tbl.block = 0";
		if($filter_group_id > 0)
		{
			$query			.= " and tbl.id IN (SELECT user_id FROM #__user_usergroup_map WHERE group_id=" . (int) $filter_group_id . ")";
		}
		if($filter_search != "")
		{
			$query			.= " and (tbl.name like '%".$filter_search."%' or tbl.username like '%".$filter_search."%' or tbl.email like '%".$filter_search."%')";
		}
		$db->setQuery($query,$pageNav->limitstart,$pageNav->limit);
		$rows				= $db->loadObjectList();
		if (count($rows))
		{
			foreach ($rows as $row)
			{
				$row->group_names = self::_getUserDisplayedGroups($row->id);
			}
		}
		HTML_OSappscheduleManage::listUsers($rows, $pageNav, $lists);
	}

	public static function _getUserDisplayedGroups($userId)
	{
		$db    = Factory::getContainer()->get('db');
		$query = "SELECT title FROM " . $db->quoteName('#__usergroups') . " ug left join " .
			$db->quoteName('#__user_usergroup_map') . " map on (ug.id = map.group_id)" .
			" WHERE map.user_id=" . $userId;

		$db->setQuery($query);
		$result = $db->loadColumn();

		return implode("\n", $result);
	}
}
?>
