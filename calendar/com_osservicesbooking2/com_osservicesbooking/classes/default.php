<?php

/*------------------------------------------------------------------------
# default.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\Registry\Registry;
use Joomla\CMS\Captcha\Captcha;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Path;
use Joomla\CMS\Session\Session;

class OsAppscheduleDefault{
	/**
	 * Osproperty default
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task)
    {
		global $mainframe,$mapClass,$jinput,$configClass;
		$db				= Factory::getContainer()->get('db');
		$config			= new JConfig();
		$offset			= $config->offset;
		date_default_timezone_set($offset);
		//remove the temporarily orders before 1 hour
		$current_time	= time();
		
		if($configClass['temporarily_time'] == '')
		{
			$configClass['temporarily_time'] = 5;
		}
		$last_one_hour	= $current_time - (int)$configClass['temporarily_time']*60;
		//echo $last_one_hour;die();
		$query = $db->getQuery(true);
		$query->clear();

		$query->select($db->quoteName('id'))
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('created_on') . ' < ' . $db->quote($last_one_hour));

		$db->setQuery($query);
		$temp_ids = $db->loadColumn();

		if (!empty($temp_ids)) {
			$temp_ids_str = implode(',', array_map('intval', $temp_ids));

			// Xóa đơn hàng tạm
			$query->clear()
				->delete($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('id') . " IN ($temp_ids_str)");
			$db->setQuery($query);
			$db->execute();

			$query->clear()
				->delete($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . " IN ($temp_ids_str)");
			$db->setQuery($query);
			$db->execute();
		}


		if($configClass['remove_pending_orders'] == 1)
		{
			$orders = [];
			$orders1 = [];
			if((int) $configClass['pending_remove'] > 0)
			{
				
				$last_one_hour	= $current_time - (int)$configClass['pending_remove']*3600;
				$last_one_hour	= date("Y-m-d H:i:s", $last_one_hour);
				$db->setQuery("Select id from #__app_sch_orders where order_date < '$last_one_hour' and (order_status = 'P' or order_status = 'C') and order_payment <> 'os_offline' and order_payment <> 'os_offline1'");

				$orders = $db->loadColumn(0);

			}

			if((int) $configClass['pending_offline_remove'] > 0)
			{
				$last_one_hour	= $current_time - (int)$configClass['pending_offline_remove']*3600;
				$last_one_hour	= date("Y-m-d H:i:s", $last_one_hour);

				$db->setQuery("Select id from #__app_sch_orders where order_date < '$last_one_hour' and (order_status = 'P' or order_status = 'C') and (order_payment = 'os_offline' or order_payment = 'os_offline1')");

				$orders1 = $db->loadColumn(0);
			}

			$orders = array_merge($orders, $orders1);
			if(count($orders))
			{
				$db->setQuery("DELETE FROM #__app_sch_orders WHERE id IN (".implode(",",$orders).")");
				$db->execute();

				foreach($orders as $id)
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
			}
		}
		
		OSBHelper::banned();

		$document = Factory::getApplication()->getDocument();
		$order_id = $jinput->getInt('id',0);
		if($order_id == 0)
		{
			$order_id = $jinput->getInt('order_id',0);
		}
		$date_from = OSBHelper::getStringValue('date_from','');
		$date_to   = OSBHelper::getStringValue('date_to','');
		if($date_from == "0000-00-00 00:00:00" || $date_from  == '1970-01-01"' || $date_from  == '0000-00-00"')
		{
			$jinput->set('date_from','');
		}
		if($date_to == "0000-00-00 00:00:00")
		{
			$jinput->set('date_to','');
		}
		switch ($task)
        {
			default:
				OsAppscheduleDefault::defaultLayout($option);
			break;
			case "default_completeorder":
				OsAppscheduleDefault::completeOrder($option);
			break;
			case "default_payment":
				OsAppscheduleDefault::paymentProcess($option);
			break;
			case "default_completeremainpayment":
				OsAppscheduleDefault::completeremainpayment($option);
			break;
			case "default_paymentconfirm":
			case "defaul_paymentconfirm":
				OsAppscheduleDefault::paymentNotify();
			break;
			case "default_paymentcancel":
				OsAppscheduleDefault::cancelPayment($order_id);
			break;
			case "default_paymentreturn":
				OsAppscheduleDefault::returnPayment($order_id);
			break;
			case "default_paymentfailure":
				OsAppscheduleDefault::paymentFailure($order_id);
			break;
			case "default_cron":
				OsAppscheduleDefault::cron();
			break;
			case "default_cancelorder":
				OsAppscheduleDefault::cancelOrder();
			break;
			case "default_paymentComplete":
				$order_id = $jinput->getInt('order_id',0);
				OsAppscheduleDefault::paymentComplete($order_id);
			break;
			case "default_orderDetails":
				$eid = $jinput->getInt('eid',0);
				OsAppscheduleDefault::orderDetails($order_id,$eid, false);
			break;
			case "default_orderDetailsForm":
				$ref = OSBHelper::getStringValue('ref','');
				$order_id = $jinput->getInt('order_id',0);
				if(md5($order_id) != $ref)
				{
					$session = Factory::getApplication()->getSession();
					$session->set('errorReason', Text::_('JERROR_LAYOUT_REQUESTED_RESOURCE_WAS_NOT_FOUND'));
					OsAppscheduleDefault::redirecterrorform();
				}
				OsAppscheduleDefault::orderDetailsForm($order_id);
			break;
			case "default_employeeworks":
				OsAppscheduleDefault::employeeWorks();
			break;
			case "default_ordernotes":
				OsAppscheduleDefault::ordernotes();
			break;
			case "default_processordernotes":
				OsAppscheduleDefault::processordernotes();
			break;
			case "default_customerinfo":
				OsAppscheduleDefault::customerinfo();
			break;
			case "default_employeesetting":
				OsAppscheduleDefault::employeesetting();
			break;
			case "default_saveemployeesetting":
				OsAppscheduleDefault::saveemployeesetting();
			break;
			case "default_removeRestday":
				OsAppscheduleDefault::removeRestday();
			break;
			case "default_removeBusytime":
				OsAppscheduleDefault::removeBusytime();
			break;
			
			case "default_setupbreaktime":
				OsAppscheduleDefault::setupBreakTime();
			break;
			case "default_savebreaktime":
				OsAppscheduleDefault::saveBreaktime(1);
			break;
			case "default_applybreaktime":
				OsAppscheduleDefault::saveBreaktime(0);
			break;
			case "default_employeeworksexport":
				OsAppscheduleDefault::exportEmployeeWorks();
			break;
			case "default_orderDetails":
				$order_id = $jinput->getInt('order_id',0);
                $eid      = $jinput->getInt('eid',0);
				OsAppscheduleDefault::orderDetails($order_id,$eid, false);
			break;
			case "default_calculateBookingDate":
				HelperOSappscheduleCalendar::calculateBookingDate($from_date,$to_date,$type);
			break;
			case "default_failure":
				OsAppscheduleDefault::failure();
			break;
			case "default_customer":
				OsAppscheduleDefault::orderHistory();
			break;
			case "default_balances":
				OsAppscheduleDefault::customerBalances();
			break;
			case "default_removeorder":
				OsAppscheduleDefault::removeOrder($order_id);
			break;
			case "default_showmap":
				OsAppscheduleDefault::showMap();
			break;
			case "default_writecomment":
				OsAppscheduleDefault::showCommentForm();
			break;
			case "default_submitcomment":
				OsAppscheduleDefault::submitComment();
			break;
			case "default_allemployees":
				OsAppscheduleDefault::listAllEmployees();
			break;
			case "default_acymailing":
				HelperOSappscheduleCommon::updateAcyMailing(69);
			break;
			case "default_addtowaitinglist":
				OsAppscheduleDefault::addtowaitinglist();
			break;
			case "default_doaddtowaitinglist":
				OsAppscheduleDefault::doaddtowaitinglist();
			break;
			case "default_unsubwaitinglist":
				OsAppscheduleDefault::unsubwaitinglist();
			break;
            case "default_checkin":
                OsAppscheduleDefault::checkIn();
            break;
			case "default_changeReminderStatus":
				OsAppscheduleDefault::changeReminderStatus($order_id);
			break;
			case "default_qrscan":
				OsAppscheduleDefault::qrScan();
			break;
			case "default_qrcodecheckin":
				OsAppscheduleDefault::qrcodecheckin();
			break;
			
			case "default_retrieveevents":
				OSBHelper::retrieveevents();
			break;
			case "default_redirecterrorform":
				OsAppscheduleDefault::redirecterrorform();
			break;
			case "default_errorform":
				OsAppscheduleDefault::showingErrorForm();
			break;
			case "default_confirmbooking":
				OsAppscheduleDefault::confirmBooking();
			break;
			case "default_login":
				OsAppscheduleDefault::login();	
			break;
			case "default_updateIndex":
				OsAppscheduleDefault::updateIndex();
			break;
			//test//
			/*
			case "default_testemail":
				OsAppscheduleDefault::testEmail();
			break;
			case "default_testtime":
				OsAppscheduleDefault::testtime();
			break;
			case "default_testrepeat":
				OsAppscheduleDefault::testRepeat();
			break;
			case "default_testdate":
				OsAppscheduleDefault::testDate();
			break;
			case "default_updateGoogleCalendar":
				OsAppscheduleDefault::updateGoogleCalendar($order_id);
			break;
			case "default_testsms":
				OsAppscheduleDefault::testSMS();
			break;
            case "default_sms1":
                OsAppscheduleDefault::testSMS1();
            break;
			case "default_testnormal":
				OsAppscheduleDefault::testnormal();
			break;
			*/
		}
	}

	public static function updateIndex()
	{
		$db = Factory::getContainer()->get('db');
    
		// Tạo các chỉ mục để tối ưu hóa truy vấn
		try {
			// Chỉ mục cho bảng order_items
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_order_items_eid ON #__app_sch_order_items (eid)");
			$db->execute();
			
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_order_items_sid ON #__app_sch_order_items (sid)");
			$db->execute();
			
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_order_items_vid ON #__app_sch_order_items (vid)");
			$db->execute();
			
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_order_items_time ON #__app_sch_order_items (start_time, end_time)");
			$db->execute();
			
			// Chỉ mục cho bảng orders
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_orders_status ON #__app_sch_orders (order_status)");
			$db->execute();
			
			// Chỉ mục cho bảng temp_orders
			$db->setQuery("CREATE INDEX IF NOT EXISTS idx_temp_orders_cookie ON #__app_sch_temp_orders (unique_cookie)");
			$db->execute();
		} catch (Exception $e) {
			// Xử lý ngoại lệ nếu cần
		}
	}

	public static function redirecterrorform()
	{
		global $mainframe, $jinput;
		$mainframe->redirect('index.php?option=com_osservicesbooking&task=default_errorform&Itemid='.$jinput->getInt('Itemid'));
	}

	public static function showingErrorForm()
	{
		$session = Factory::getApplication()->getSession();
		$error_message = $session->get('errorReason');
		?>
		<h2>
			<?php echo Text::_('OS_ERROR_FOUND');?>
		</h2>
		<?php
		echo $error_message;
	}

	public static function confirmBooking()
	{
		global $mainframe, $configClass, $jinput;
		$id = $jinput->getInt('id');
		$order_id = $jinput->getString('order_id');
		$itemId = $jinput->getInt('Itemid');
		$session = Factory::getApplication()->getSession();
		if($id == 0 || $order_id == '')
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}

		if(md5($id) != $order_id)
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}

		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select `order_status` from #__app_sch_orders where id = '$id'");
		$order_status = $db->loadResult();
		if($order_status == "S")
		{
			throw new Exception (Text::_('OS_THIS_BOOKING_HAS_BEEN_CONFIRMED'));
		}
		$db->setQuery("Update #__app_sch_orders set order_status = 'S' where id = '$id'");
		$db->execute();

		HelperOSappscheduleCommon::sendEmail('confirm', $id);
						
		
		HelperOSappscheduleCommon::sendEmail('admin',$id);
		HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$id,0);
		HelperOSappscheduleCommon::sendSMS('admin',$id);
		HelperOSappscheduleCommon::sendSMS('confirm',$id);
		HelperOSappscheduleCommon::sendSMS('confirmtoEmployee',$id);
		// validate input
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		OSBHelper::updateGoogleCalendar($id);
		HelperOSappscheduleCommon::updateAcyMailing($id);

		$session->set('booking_success', 1);
		$mainframe->enqueueMessage(Text::_('OS_YOUR_BOOKING_HAS_JUST_BEEN_CONFIRMED'));

		$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id='.$id.'&ref='.$order_id.'&Itemid='.$itemId));
	}

	public static function testtime()
	{
		$config = Factory::getApplication()->getConfig();
		$date = Factory::getDate('now', $config->get('offset'));
		$date->setDate($date->year - 1, 1, 1);
		$date->setTime(0, 0, 0);
		echo $date->format('c');
	}

	static function qrScan()
	{
		global $mainframe, $configClass, $mapClass;
		$user = Factory::getApplication()->getIdentity();
		if (!$user->authorise('osservicesbooking.checkin_management', 'com_osservicesbooking'))
		{
			if ($user->get('guest'))
			{
				OSBHelper::requestLogin();
			}
			else
			{
				$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'), 'error');
				$mainframe->redirect(Uri::root(), 403);
			}
		}
		HTMLHelper::_('behavior.core');

		$rootUri         = Uri::root(true);
		$interval        = 15;

		//Factory::getApplication()->getDocument();
		OSBHelper::addScript($rootUri . '/media/com_osservicesbooking/assets/js/html5-qrcode/html5-qrcode.min.js');
		OSBHelper::addScript($rootUri . '/media/com_osservicesbooking/assets/js/site-checkin-default.js');
		OSBHelper::addScript($rootUri . '/media/com_osservicesbooking/assets/js/tingle/tingle.min.js');
		OSBHelper::addStyleSheet($rootUri . '/media/com_osservicesbooking/assets/js/tingle/tingle.min.css');
		Factory::getApplication()->getDocument()->addScriptOptions('checkinUrl', $rootUri . '/index.php?option=com_osservicesbooking&task=default_qrcodecheckin&tmpl=component')
			->addScriptOptions('checkInInterval', $interval*1000)
			->addScriptOptions('btn', $mapClass['btn'])
			->addScriptOptions('btnPrimaryClass', $mapClass['btn-primary'])
			->addScriptOptions('textSuccessClass', $mapClass['text-success'])
			->addScriptOptions('textWarningClass', 'text-warning');
		?>
		<div id="eb-checkin-page" class="eb-container">
			<h1 class="component_heading"><?php echo Text::_('OS_CHECKIN_ORDER_ITEM');?></h1>
			<div id="reader"></div>
		</div>
		<?php
	}

	static function qrcodecheckin()
	{
		global $jinput, $configClass, $mainframe;
		$code = $jinput->getString('value');
		$code = explode("_", $code);
		$code = $code[1];
		list($success, $message) = self::processCheckin($code);

		$response = [
			'success' => $success,
			'message' => $message,
		];

		self::sendJsonResponse($response);
		$mainframe->close();
	}

	public static function processCheckin($id)
	{
		global $mainframe, $configClass;
		$success = false;
		$message = '';
		if((int) $id > 0)
		{
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_order_items where id = '$id'");
			$item = $db->loadObject();
			if((int)$item->id == 0)
			{
				$message = Text::_('OS_INVALID_ORDER_ITEM');
			}
			elseif($item->checked_in == 1)
			{
				$message = Text::_('OS_ORDER_ITEM_ALREADY_CHECKED_IN');
			}
			else
			{
				$db->setQuery("Select * from #__app_sch_orders where id = '$item->order_id'");
				$order = $db->loadObject();
				if((int) $order->id == 0)
				{
					$message = Text::_('OS_INVALID_ORDER');
				}
				elseif($order->order_status != "S")
				{
					$message = Text::_('OS_THIS_ORDER_ITEM_CAN_NOT_CHECK_IN');
				}
				else
				{
					$db->setQuery("Update #__app_sch_order_items set checked_in = '1' where id = '$id'");
					$db->execute();
					$message = Text::_('OS_CHECKED_IN_SUCCESSFULLY');
					$success = true;
				}
			}
			$name = "";
			if($item->order_first_name != "")
			{
				$name = $item->order_first_name." ". $item->order_name;
			}
			else
			{
				$name = $item->order_name;
			}
			$replaces = [
				'NAME'			=> $name,
				'ID'			=> $item->id,
			];

			foreach ($replaces as $key => $value)
			{
				$message = str_replace('[' . $key . ']', $value, $message);
			}
		}
		return [$success, $message];
	}

	/**
	 * Send json response
	 *
	 * @param   array  $response
	 */
	public static function sendJsonResponse($response)
	{
		global $mainframe;
		echo json_encode($response);

		$mainframe->close();
	}

	static function changeReminderStatus($order_id)
	{
		global $mainframe, $jinput;
		$db			= Factory::getContainer()->get('db');
		$itemid		= $jinput->getInt('Itemid',0);
		$status		= $jinput->getInt('status',0);
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		$order		= $db->loadObject();
		$user		= Factory::getApplication()->getIdentity();
		if($user->id != $order->user_id)
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}
		$db->setQuery("Update #__app_sch_orders set receive_reminder = '$status' where id = '$order_id'");
		$db->execute();
		if($status == 0)
		{
			$msg = Text::_('OS_YOU_ALREADY_TURN_OF_RECEIVING_REMINDER');
		}
		else
		{
			$msg = Text::_('OS_YOU_ALREADY_TURN_ON_RECEIVING_REMINDER');
		}
		$mainframe->enqueueMessage($msg);
		$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&view=customer&Itemid='.$itemid));
	}

	static function showCommentForm(){
		global $configClass,$jinput;
		$sid = $jinput->getInt('sid',0);
		$eid = $jinput->getInt('eid',0);
		HelperOSappscheduleCommon::reviewForm($sid,$eid);
	}

	static function submitComment(){
		global $configClass,$jinput,$mainframe;
		require_once JPATH_ROOT.'/administrator/components/com_osservicesbooking/tables/review.php';
        $db = Factory::getContainer()->get('db');
		$user = Factory::getApplication()->getIdentity();
		$sid = $jinput->getInt('sid',0);
		$eid = $jinput->getInt('eid',0);
		if(HelperOSappscheduleCommon::canPostReview($sid,$eid)){
			$comment_content = $_POST['comment_content'];
			$row = new OsAppTableReview($db);  
			$row->id = 0;
			$post = $jinput->post->getArray();
			$row->bind($post);
			$row->comment_date = date("Y-m-d",time());
			$row->ip_address = $_SERVER['REMOTE_ADDR'];
			$row->published = 0;
			$row->comment_content = $comment_content;
            $row->user_id = $user->id;
			$row->store();
            //send notification to administrator
            $emailfrom = Factory::getApplication()->get('mailfrom');
            $fromname  = Factory::getApplication()->get('fromname');

            $db->setQuery("Select service_name from #__app_sch_services where id = '$row->sid'");
            $service_name = $db->loadResult();

            $db->setQuery("Select employee_name from #__app_sch_employee where id = '$row->eid'");
            $employee_name = $db->loadResult();

            $db->setQuery("Select * from #__app_sch_emails where email_key like 'new_comment_added'");
            $email = $db->loadObject();
            $subject = $email->email_subject;
            $message = $email->email_content;

            $emailto = $configClass['value_string_email_address'];
            if($emailto == ""){
                $emailto = $email;
            }

            $message = str_replace("{author}",$row->name,$message);
            $message = str_replace("{service}",$service_name,$message);
            $message = str_replace("{employee}",$employee_name,$message);
			$message = str_replace("{username}",$user->username,$message);
            $message = str_replace("{title}",$row->comment_title,$message);
            $message = str_replace("{message}",$row->comment_content,$message);
            $message = str_replace("{created_date}",$row->comment_date,$message);
            $message = str_replace("{rate}",$row->rating,$message);
            $mailer = Factory::getMailer();
			try
			{
				$mailer->sendMail($emailfrom,$fromname,$emailto,$subject,$message,1);
			}
			catch (Exception $e)
			{
				Factory::getApplication()->enqueueMessage($e->getMessage(), 'warning');
			}
            //complete
			$msg = Text::_('OS_YOUR_REVIEW_HAS_BEEN_STORED');
			$mainframe->enqueueMessage($msg,'message');

            ?>
            <script type="text/javascript">
                setTimeout(function () { window.close();}, 5000);
            </script>
            <?php

		}else{
			if(($configClass['active_comment'] == 1) && ($user->id > 0)){
				if(HelperOSappscheduleCommon::alreadyPostComment($sid,$eid)){
					//JError::raiseError( 500 , Text::_('OS_YOU_ALREADY_SUBMITTED_A_COMMENT') );
					throw new Exception (Text::_('OS_YOU_ALREADY_SUBMITTED_A_COMMENT'));
				}else{
					//JError::raiseError( 500, Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA') );
					throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
				}
			}else{
				//JError::raiseError( 500, Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA') );
				throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			}
		}
	}
    /**
	 * Default layout
	 *
	 * @param unknown_type $option
	 */
	static function defaultLayout($option)
	{
		global $mainframe,$mapClass,$configClass,$languages,$jinput;
		$languages = OSBHelper::getLanguages();
		PluginHelper::importPlugin('osservicesbooking');
		$results = [];
		$results = $mainframe->triggerEvent('onBeforeBookingFormGenerator', []);
		if (count($results) && (!in_array(true, $results, true)))
		{
			throw new Exception(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'), 404);
		}

		$db = Factory::getContainer()->get('db');
		$vid = $jinput->getInt('vid',0);
		if($vid == 0 && OSBHelper::applyVenuFeature())
		{
			$vid = OSBHelper::getVenueID();
			$jinput->set('vid', $vid);
		}
		
		$realtime					= HelperOSappscheduleCommon::getRealTime();
		$current_hour				= date("H",$realtime);
		$current_min				= date("i",$realtime);
		$realtime_this_day			= $current_hour*3600 + $current_min*60;
		$remain_time				= 24*3600 - $realtime_this_day;
		//fix in case user click on Back button of browser to go to Booking page
        $using_cart = $configClass['using_cart'];
        if($using_cart == 0)
        {
            if(!OSBHelper::isEmptyCart())
            {
                //$mainframe->redirect(JRoute::_('index.php?option=com_osservicesbooking&task=form_step1'));
                //remove temporarily item and allow customer to make another timeslot
                OSBHelper::emptyCart();
            }
        }
		$category_id = $jinput->getInt('category_id',0);
		if($category_id > 0)
		{
			$catSql = " and category_id = '$category_id' ";
			$db->setQuery("Select * from #__app_sch_categories where id = '$category_id'");
			$category = $db->loadObject();
		}
		else
		{
			$catSql = "";
		}
		
		$employee_id = $jinput->getInt('employee_id',0);
		if($employee_id > 0){
			$employeeSql = " and id in (Select service_id from #__app_sch_employee_service where employee_id = '$employee_id')";
		}else{
			$employeeSql = "";
		}
		
		
		if($vid > 0)
		{
			$query = $db->getQuery(true)
				->select($db->quoteName('access'))
				->from($db->quoteName('#__app_sch_venues'))
				->where($db->quoteName('id') . ' = ' . $db->quote($vid));
			
			$db->setQuery($query);
			$venueAccess = $db->loadResult();
			
			// Lấy user hiện tại
			$user = Factory::getApplication()->getIdentity();
			$authorisedLevels = $user->getAuthorisedViewLevels();	
			if(in_array($venueAccess, $authorisedLevels))
			{
				$vidSql = " AND " . $db->quoteName('id') . " IN (SELECT " . $db->quoteName('sid') . 
						" FROM " . $db->quoteName('#__app_sch_venue_services') . 
						" WHERE " . $db->quoteName('vid') . " = " . $db->quote($vid) . ")";
			}
			else
			{
				$vidSql = " AND 1 = 0"; 
			}
		}
		else
		{
			$vidSql = "";
		}
		
		$sid = $jinput->getInt('sid',0);
		if($sid > 0)
		{
			$sidSql = " and id = '$sid'";
		}
		else
		{
			$sidSql = "";
		}

        $selected_datesArr = [];
        $menu			   = $mainframe->getMenu('site')->getActive();
        if (is_object($menu))
        {
            $params = $menu->getParams();
            $selected_dates = $params->get('selected_dates','');
            if($selected_dates != "")
            {
                $selected_datesArr = explode(",", $selected_dates);
            }
        }

		if(count($selected_datesArr) == 1 && ($selected_datesArr[0] == 'DD-MM-YYYY' || $selected_datesArr[0] == 'YYYY-MM-DD'))
		{
			$selected_datesArr = [];
		}
        $lists['selected_dates'] = $selected_datesArr;


		$document = Factory::getApplication()->getDocument();
		$menus = Factory::getApplication()->getMenu();
        $menu = $menus->getActive();
		if (is_object($menu)) 
		{
			$query = $menu->query;
			if($query['view'] == 'default' || $query['task'] = 'default_layout')
			{
				$params = $menu->getParams();
				if($params->get('page_title') != "")
				{
					$document->setTitle($params->get('page_title'));
				}
				else
				{
					if($configClass['business_name'] != "") $document->setTitle($configClass['business_name']);
				}
				if($params->get('show_page_heading',0) == 1)
				{
					$lists['pageHeading'] = $params->get('page_heading','');
				}
				if($params->get('menu-meta_description','') != "")
				{
					$document->setMetaData( "description", $params->get('menu-meta_description',''));
				}
				else
				{
					if( $configClass['meta_desc'] != "" ) $document->setMetaData( "description", $configClass['meta_desc'] );
				}
				
				if($params->get('menu-meta_keywords','') != "")
				{
					$document->setMetaData( "keywords", $params->get('menu-meta_keywords',''));
				}
				else
				{
					if( $configClass['meta_keyword'] != "" ) $document->setMetaData( "keywords", $configClass['meta_keyword'] );
				}
			}
			else
			{
				if($configClass['business_name'] != "") $document->setTitle($configClass['business_name']);
				if( $configClass['meta_desc'] != "" ) $document->setMetaData( "description", $configClass['meta_desc'] );
				if( $configClass['meta_keyword'] != "" ) $document->setMetaData( "keywords", $configClass['meta_keyword'] );
			}
		}
		
        $orig_metakey = $document->getMetaData('keywords');
        //if( $configClass['meta_keyword'] != "" ) $document->setMetaData( "keywords", $configClass['meta_keyword'] );

        $orig_metadesc = $document->getMetaData('description');
        //if( $configClass['meta_desc'] != "" ) $document->setMetaData( "description", $configClass['meta_desc'] );
		
		$year		= date("Y",HelperOSappscheduleCommon::getRealTime());
		$month		= intval(date("m",HelperOSappscheduleCommon::getRealTime()));
		$day		= intval(date("d",HelperOSappscheduleCommon::getRealTime()));
		
		$date_from  = OSBHelper::getStringValue('date_from','');
		$menus      = Factory::getApplication()->getMenu();
        $menu       = $menus->getActive();
		$request	= $menu->query;
		if($request['date_from'] != "" && $request['date_from'] != "0000-00-00" && $request['date_from'] != "0000-00-00 00:00:00")
		{
			$session = Factory::getApplication()->getSession();
			$session->set('date_from', $request['date_from']);
		}

		$date_to    = OSBHelper::getStringValue('date_to','');
		if($date_from == '0' || $date_from == '0000-00-00 00:00:00' || $date_from == '0000-00-00' || $date_from  == '1970-01-01"')
		{
		    $date_from = '';
        }
        if($date_to == '0' || $date_to == '0000-00-00 00:00:00' || $date_to == '0000-00-00' || $date_from  == '1970-01-01"')
        {
		    $date_to = '';
        }

		if((int) $configClass['max_check_in'] > 0)
		{
			$date_to			= date("Y-m-d",$realtime + $configClass['max_check_in']*24*3600);
			$jinput->set('date_to', $date_to);
		}

		if($date_from != "")
		{
			$date_from_array = explode(" ",$date_from);
			$date_from_int = strtotime($date_from_array[0]);
			if($date_from_int > HelperOSappscheduleCommon::getRealTime())
			{
				$year = date("Y",$date_from_int);
				$month = intval(date("m",$date_from_int));
				$day = intval(date("d",$date_from_int));
			}
		}
		else
		{
		    if($configClass['skip_unavailable_dates'] == 1)
		    {
                $number_days_in_month   = HelperOSappscheduleCalendar::ndaysinmonth($month,$year);
                $today                  = strtotime($year."-".$month."-".$day);

				if((int) $configClass['min_check_in'] > 0)
				{
					$disable_time		= $realtime + ($configClass['min_check_in'] - 1) * 24 * 3600 + $remain_time;
					if($disable_time > $today)
                    {
                        $year			= date("Y", $disable_time);
                        $month			= date("m", $disable_time);
                        $day			= date("d", $disable_time);
                        $today			= $disable_time;
						$vid1			= 0;
						$cdate          = $day;
						
						$date_from		= $year."-".$month."-".$day;
						while (!OSBHelper::isAvailableDate(strtotime($date_from), $category_id, $employee_id, $vid1, $sid) && (int) date("d", strtotime($date_from)) <= $number_days_in_month) {
							$date_from = date("Y-m-d", strtotime($date_from . " +1 day"));
						}

						//echo $date_from;
                    }
					
				}
				elseif($vid > 0)
                {
					$vid1							= $vid;
                    $db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
                    $venue							= $db->loadObject();
                    $disable_booking_before			= $venue->disable_booking_before;
                    $number_date_before				= $venue->number_date_before;
                    $number_hour_before				= $venue->number_hour_before;
                    $disable_date_before			= $venue->disable_date_before;
                    if ($disable_booking_before == 1)
                    {
                        $disable_time = strtotime(date("Y", $realtime) . "-" . date("m", $realtime) . "-" . date("d", $realtime) . " 23:59:59");
                    }
                    elseif ($disable_booking_before == 2)
                    {
                        $disable_time = $realtime + ($number_date_before - 1) * 24 * 3600 + $remain_time;
                    }
                    elseif ($disable_booking_before == 3)
                    {
                        $disable_time = strtotime($disable_date_before);
                    }
                    elseif ($disable_booking_before == 4)
                    {
                        $disable_time = $realtime + $number_hour_before * 3600;
                    }

					$today			  = $year."-".$month."-".$day;

                    if($disable_time > strtotime($today))
                    {
                        $current_year  = date("Y", $disable_time);
                        $current_month = date("m", $disable_time);
                        $current_date  = date("d", $disable_time);
                        $today         = date("Y-m-d", $disable_time);
						$start_point   = $disable_time;
                    }
					else
					{
						$current_year  = date("Y", strtotime($today));
                        $current_month = date("m", strtotime($today));
                        $current_date  = date("d", strtotime($today));
						$start_point   = strtotime($today);
					}
					$cdate             = $day;
					if (!OSBHelper::isAvailableDate(strtotime($today), $category, $employee_id, $vid)) 
					{
						while (++$cdate <= $number_days_in_month) {
							$checked_date = $start_point + $cdate * 24 * 3600;
							if ($date_from = OSBHelper::returnFirstAvailableDate($checked_date, $category, $employee_id, $vid)) {
								break;
							}
						}
					}
					$today			= strtotime($today);
                }

				if($date_from == "")
				{
					$date_from = date("Y-m-d", $today);
				}

                if($date_from != "")
                {
                    $date_from_array = explode(" ",$date_from);
					//print_r($date_from_array);die();
                    $date_from_int = strtotime($date_from_array[0]);
					//echo $date_from_array[0];die();
                    if($date_from_int > HelperOSappscheduleCommon::getRealTime())
                    {
                        $year		= date("Y",$date_from_int);
                        $month		= intval(date("m",$date_from_int));
                        $day		= intval(date("d",$date_from_int));
                    }
                }
            }
        }

		$query = $db->getQuery(true);
		$query->clear();

		$accessSql = HelperOSappscheduleCommon::returnAccessSql('');
		$query->select('*')
			->from($db->quoteName('#__app_sch_services'))
			->where($db->quoteName('published') . ' = 1 '.$accessSql . $sidSql . $catSql . $employeeSql . $vidSql);
	
	
		$query->order($db->quoteName('ordering'));

		$db->setQuery($query);
		$services = $db->loadObjectList();

		
		$translatable = Multilanguage::isEnabled() && count($languages);
		
		if(count($services) > 1)
		{
			$optionArr = [];
			$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_SELECT_SERVICES'));
			foreach ($services as $service)
			{
				if($translatable)
				{
					$optionArr[] = HTMLHelper::_('select.option',$service->id,OSBHelper::getLanguageFieldValue($service,'service_name'));
				}
				else
				{
					$optionArr[] = HTMLHelper::_('select.option',$service->id,$service->service_name);
				}
			}
			$lists['services'] = HTMLHelper::_('select.genericlist',$optionArr,'sid','class="input-large chosen"','value','text',$sid);
		}
		HTML_OsAppscheduleDefault::defaultLayoutHTML($option,$services,$year,$month,$day,$category,$employee_id,$vid,$sid,$date_from,$date_to,$lists);
	}
	
	static function exportEmployeeWorks()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$csv_separator 		= $configClass['csv_separator'];
		$eid				= HelperOSappscheduleCommon::getEmployeeId();
		$db					= Factory::getContainer()->get('db');
		$filter_service = $jinput->getInt('filter_service',0);

		$date1				= OSBHelper::getStringValue('date1','');
		$date2				= OSBHelper::getStringValue('date2','');
		$date				= "";
		if($date1 != "")
		{
			$date .= "  a.booking_date >= '$date1'";
		}
		if($date2 != "")
		{
			$date .= "  a.booking_date <= '$date2'";
		}
		if($filter_service > 0)
		{
			$serviceSql = "  a.sid = '$filter_service'";
		}
		$today = date("Y",HelperOSappscheduleCommon::getRealTime())."-".date("m",HelperOSappscheduleCommon::getRealTime())."-".date("d",HelperOSappscheduleCommon::getRealTime());
		//get the work of this employee
		$query = $db->getQuery(true);
		$query->clear();
		$csv_content = "";
		// Chọn các cột cần thiết
		$query->select([
			'a.*',
			'b.order_salutation',
			'b.order_first_name',
			'b.order_name',
			'b.order_email',
			'b.order_phone',
			'b.order_city',
			'b.order_state',
			'b.order_address',
			'b.order_notes',
			'c.service_name'
		])
		->from($db->quoteName('#__app_sch_order_items', 'a'))
		->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON a.order_id = b.id')
		->join('INNER', $db->quoteName('#__app_sch_services', 'c') . ' ON c.id = a.sid')
		->where($db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ')')
		->where($db->quoteName('a.eid') . ' = ' . $db->quote($eid))
		->where($db->quoteName('a.booking_date') . ' >= ' . $db->quote($today));

		// Thêm điều kiện ngày tháng nếu có
		if (!empty($date)) {
			$query->where($date);
		}

		// Thêm điều kiện dịch vụ nếu có
		if (!empty($serviceSql)) {
			$query->where($serviceSql);
		}

		// Sắp xếp theo thời gian bắt đầu
		$query->order($db->quoteName('a.start_time'));

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		
		$query->clear()->select('*')
			  ->from($db->quoteName('#__app_sch_employee'))
			  ->where($db->quoteName('id') . ' = ' . (int) $eid); // Ép kiểu về int để tránh lỗi SQL Injection

		$db->setQuery($query);
		$employee = $db->loadObject();


		$header = '"ID"'.$csv_separator.'"'.Text::_('OS_SERVICE_NAME').'"'.$csv_separator.'"'.Text::_('OS_DATE').'"'.$csv_separator.'"'.Text::_('OS_START').'"'.$csv_separator.'"'.Text::_('OS_END').'"'.$csv_separator.'"'.Text::_('OS_CUSTOMER').'"'.$csv_separator.'"'.Text::_('OS_EMAIL').'"'.$csv_separator.'"'.Text::_('OS_PHONE').'"'.$csv_separator.'"'.Text::_('OS_ADDRESS').'"'.$csv_separator.'"'.Text::_('OS_NOTES').'"'.$csv_separator.'"'.Text::_('OS_ADDITIONAL_INFORMATION').'"';

		$csv_content .= "\n";
		if(count($rows) > 0)
		{
			foreach($rows as $row)
			{
				$name = "";
				if($row->order_first_name != "")
				{
					$name = $row->order_first_name." ". $row->order_name;
				}
				else
				{
					$name = $row->order_name;
				}
				$csv_content .= $row->order_id.$csv_separator.OSBHelper::getLanguageFieldValue($row,'service_name').$csv_separator.date($configClass['date_format'],$row->start_time).$csv_separator.date($configClass['time_format'],$row->start_time).$csv_separator.date($configClass['time_format'],$row->end_time).$csv_separator.$name.$csv_separator.$row->order_email.$csv_separator.$row->order_phone.$csv_separator.$row->order_address.$csv_separator.'"'.$row->order_notes.'"';

				$item_content = "";
				$query->clear()->select([
						'a.*', 
						'b.service_name', 
						'b.service_time_type', 
						'c.employee_name'
					])
					->from($db->quoteName('#__app_sch_order_items', 'a'))
					->join('INNER', $db->quoteName('#__app_sch_services', 'b') . ' ON ' . $db->quoteName('b.id') . ' = ' . $db->quoteName('a.sid'))
					->join('INNER', $db->quoteName('#__app_sch_employee', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.eid'))
					->where($db->quoteName('a.order_id') . ' = ' . (int) $row->order_id)
					->order($db->quoteName('b.service_name'));

				$db->setQuery($query);
				$items = $db->loadObjectList();

                if(count($items) > 0)
                {
                    for($j=0;$j<count($items);$j++)
                    {
                        $item = $items[$j];
                        $pos  = $j+1;
                        //Additional information
						$query->clear()->select('a.*')
							->from($db->quoteName('#__app_sch_venues', 'a'))
							->join('INNER', $db->quoteName('#__app_sch_employee_service', 'b') . 
								' ON ' . $db->quoteName('b.vid') . ' = ' . $db->quoteName('a.id'))
							->where([
								$db->quoteName('b.employee_id') . ' = ' . (int) $item->eid,
								$db->quoteName('b.service_id') . ' = ' . (int) $item->sid
							]);

						$db->setQuery($query);
						$venue = $db->loadObject();

                        if($venue->address != "")
                        {
                            $item_content .= Text::_('OS_VENUE').": ".$venue->address."|";
                        }
                        if($item->service_time_type == 1)
                        {
                            $item_content .= "| ".Text::_('OS_NUMBER_SLOT').": ".$item->nslots."|";
                        }
                        $query->clear();

						$query->select('*')
							->from($db->quoteName('#__app_sch_fields'))
							->where([
								$db->quoteName('field_area') . ' = 0',  // Ép kiểu số nguyên
								$db->quoteName('published') . ' = 1'
							])
							->order($db->quoteName('ordering'));

						$db->setQuery($query);
						$fields = $db->loadObjectList();
                        if(count($fields) > 0)
                        {
                            for($i1=0;$i1<count($fields);$i1++)
                            {
                                $field = $fields[$i1];
								$query->clear()->select('COUNT(id)')
									->from($db->quoteName('#__app_sch_order_field_options'))
									->where([
										$db->quoteName('order_item_id') . ' = ' . (int) $item->id,
										$db->quoteName('field_id') . ' = ' . (int) $field->id
									]);

								$db->setQuery($query);
								$count = (int) $db->loadResult();

                                if($count > 0)
                                {
                                    if($field->field_type == 1)
                                    {

										// Lấy option_id từ bảng #__app_sch_order_field_options
										$query->clear()
											->select('option_id')
											->from($db->quoteName('#__app_sch_order_field_options'))
											->where([
												$db->quoteName('order_item_id') . ' = ' . (int) $item->id,  // Ép kiểu về số nguyên
												$db->quoteName('field_id') . ' = ' . (int) $field->id  // Ép kiểu về số nguyên
											]);

										$db->setQuery($query);
										$option_id = $db->loadResult();

										// Nếu có option_id, lấy dữ liệu từ bảng #__app_sch_field_options
										if ($option_id) {
											$query->clear()
												->select('*')
												->from($db->quoteName('#__app_sch_field_options'))
												->where($db->quoteName('id') . ' = ' . (int) $option_id);

											$db->setQuery($query);
											$optionvalue = $db->loadObject();
										}

                                        ?>
                                        <?php $item_content .= " ".OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang).": ";?>
                                        <?php
                                        $field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$row->order_lang);
                                        if($optionvalue->additional_price > 0){
                                            $field_data.= " - ".OSBHelper::showMoney($optionvalue->additional_price,0);
                                        }
                                        $item_content .= $field_data ."|";
                                    }
                                    elseif($field->field_type == 2)
                                    {

										// Lấy option_id từ bảng #__app_sch_order_field_options
										$query->clear()
											->select('option_id')
											->from($db->quoteName('#__app_sch_order_field_options'))
											->where([
												$db->quoteName('order_item_id') . ' = ' . (int) $item->id,  // Ép kiểu về số nguyên
												$db->quoteName('field_id') . ' = ' . (int) $field->id  // Ép kiểu về số nguyên
											]);

										$db->setQuery($query);
										$option_ids = $db->loadObjectList();

                                        $fieldArr = [];
                                        //$item_content .= " ".OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang).": ";
                                        for($j1=0;$j1<count($option_ids);$j1++)
                                        {
                                            $oid = $option_ids[$j1];

											$query->clear()
												->select('*')
												->from($db->quoteName('#__app_sch_field_options'))
												->where($db->quoteName('id') . ' = ' . (int) $oid->option_id);  // Ép kiểu về số nguyên

											// Thực thi truy vấn
											$db->setQuery($query);
											$optionvalue = $db->loadObject();

                                            $field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$row->order_lang);
                                            if($optionvalue->additional_price > 0)
                                            {
                                                $field_data.= " - ".OSBHelper::showMoney($optionvalue->additional_price,0);
                                            }
                                            $fieldArr[] = $field_data;
                                        }
                                        ?>
                                        <?php $item_content .= OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang);?>:
                                        <?php
                                        $item_content .= " ".implode(", ",$fieldArr)."|";
                                    }
                                }
                            }
                        }
                        $item_content .= " | ";
                    }
                }

				$field_content = "";
                $query->clear();
				$query->select('*')
					  ->from('#__app_sch_fields')
					  ->where('field_area = 1')
					  ->where('published = 1');

				$db->setQuery($query);
				$fields = $db->loadObjectList();

                //print_r($fields);
				 $field_content_array = [];
                if(count($fields) > 0)
				{
                   
                    for($i2=0;$i2<count($fields);$i2++)
					{
                        $field = $fields[$i2];
                        $field_value = OSBHelper::orderFieldData($field,$row->order_id);
                        if($field_value != "")
						{
                            $field_content_array[] = OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang).": ".$field_value;
                        }
                    }
                }

                $csv_content .= $csv_separator.'"'.$item_content.'. '.implode(" | ",$field_content_array).'"';
				$csv_content .= "\n";			 
			}
		}

		$header = $header.$csv_content;
		//create the csv file
		$filename = "employeework".$eid.".csv";
		$csv_absoluted_link = JPATH_ROOT."/tmp".DS.$filename;
		//create the content of csv
		$csvf = fopen($csv_absoluted_link,'w');
		@fwrite($csvf,$header);
		@fclose($csvf);
		self::downloadfile2($csv_absoluted_link,$filename);
	}

	public static function downloadfile2($file_path,$filename){
    	while (@ob_end_clean());
    	$len = @ filesize($file_path);
		$cont_dis ='attachment';

		// required for IE, otherwise Content-disposition is ignored
		if(ini_get('zlib.output_compression'))  {
			ini_set('zlib.output_compression', 'Off');
		}
	
	    header("Pragma: public");
	    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	    header("Expires: 0");
	
	    header("Content-Transfer-Encoding: binary");
		header('Content-Disposition:' . $cont_dis .';'
			. ' filename="'.$filename.'";'
			. ' size=' . $len .';'
			); //RFC2183
	    header("Content-Length: "  . $len);
	    if( ! ini_get('safe_mode') ) { // set_time_limit doesn't work in safe mode
		    @set_time_limit(0);
	    }
	    self::readfile_chunked($file_path);
		exit();
    }
    
    
    public static function readfile_chunked($filename,$retbytes=true){
		$chunksize = 1*(1024*1024); // how many bytes per chunk
		$buffer = '';
		$cnt =0;
		$handle = fopen($filename, 'rb');
		if ($handle === false) {
   			return false;
		}
		while (!feof($handle)) {
	   		$buffer = fread($handle, $chunksize);
	   		echo $buffer;
			@ob_flush();
			flush();
	   		if ($retbytes) {
	       		$cnt += strlen($buffer);
	   		}
		}
   		$status = fclose($handle);
	    if ($retbytes && $status) {
   			return $cnt; // return num. bytes delivered like readfile() does.
		}
		return $status;
	}

	static function employeesetting()
	{
		global $mainframe,$mapClass,$configClass,$jinput;

		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		if($configClass['employee_change_availability'] == 0)
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$db = Factory::getContainer()->get('db');
		require_once JPATH_ADMINISTRATOR .'/components/com_osservicesbooking/classes/employee.php'; 
		$eid = HelperOSappscheduleCommon::getEmployeeId();
		$row = new OsAppTableEmployee($db); 
		$row->load((int) $eid);
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);

		// Truy vấn dịch vụ
		$query->clear()
			  ->select('*')
			  ->from('#__app_sch_services')
			  ->where('published = 1');
		$db->setQuery($query);
		$services = $db->loadObjectList();

		// Truy vấn ngày nghỉ của nhân viên
		$query->clear()
			  ->select('*')
			  ->from('#__app_sch_employee_rest_days')
			  ->where('eid = ' . (int)$eid); // Cẩn thận với SQL Injection
		$db->setQuery($query);
		$rests = $db->loadObjectList();

		// Truy vấn thời gian bận của nhân viên
		$query->clear()
			  ->select('*')
			  ->from('#__app_sch_employee_busy_time')
			  ->where('eid = ' . (int)$eid); // Cẩn thận với SQL Injection
		$db->setQuery($query);
		$busy = $db->loadObjectList();


		$lists['hours'] = OSappscheduleEmployee::generateHours();

		$optionArr = [];
		$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_ALL_DATES'));
		$optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_MON'));
		$optionArr[] = HTMLHelper::_('select.option','2',Text::_('OS_TUE'));
		$optionArr[] = HTMLHelper::_('select.option','3',Text::_('OS_WED'));
		$optionArr[] = HTMLHelper::_('select.option','4',Text::_('OS_THU'));
		$optionArr[] = HTMLHelper::_('select.option','5',Text::_('OS_FRI'));
		$optionArr[] = HTMLHelper::_('select.option','6',Text::_('OS_SAT'));
		$optionArr[] = HTMLHelper::_('select.option','7',Text::_('OS_SUN'));
		$lists['week_day'] = $optionArr;

		$db->setQuery("Select * from #__app_sch_employee_extra_cost where eid = '$eid'");
		$extra_costs = $db->loadObjectList();
		$lists['extra'] = $extra_costs;
		HTML_OsAppscheduleDefault::employeesetting($services, $row, $rests, $busy, $lists);
	}

	static function saveemployeesetting()
	{
		global $mainframe,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$id	= $jinput->getInt('eid',0);
		// save employee service
		$query = $db->getQuery(true);
		for($i=1;$i<=5;$i++)
		{
			$rest_day = $jinput->get('date'.$i,'','string');
			$rest_day_to = $jinput->get('date_to_'.$i,'','string');
			if($rest_day != "" && $rest_day_to != "")
			{
				$query->clear();

				// Xây dựng câu truy vấn INSERT
				$query->insert('#__app_sch_employee_rest_days')
					  ->columns('eid, rest_date, rest_date_to')
					  ->values((int)$id . ', ' . $db->quote($rest_day) . ', ' . $db->quote($rest_day_to));

				// Thiết lập câu truy vấn và thực thi
				$db->setQuery($query);
				$db->execute();

			}

			$busy_date = $jinput->get('busy_date'.$i,'','string');
			$busy_from = $jinput->get('busy_from'.$i,'','string');
            $busy_to = $jinput->get('busy_to'.$i,'','string');
            if($busy_date != '' && $busy_from != '' && $busy_to != '')
            {
                $query->clear();

				// Xây dựng câu truy vấn INSERT
				$query->insert('#__app_sch_employee_busy_time')
					  ->columns('eid, busy_date, busy_from, busy_to')
					  ->values((int)$id . ', ' . $db->quote($busy_date) . ', ' . $db->quote($busy_from) . ', ' . $db->quote($busy_to));

				// Thiết lập câu truy vấn và thực thi
				$db->setQuery($query);
				$db->execute();


				
            }
		}

		//save the additional cost
		$db->setQuery("Delete from #__app_sch_employee_extra_cost where eid = '$id'");
		$db->execute();
		for($i=0;$i<=15;$i++){
			$start_time = $jinput->get('start_time'.$i,'','string');
			$end_time   = $jinput->get('end_time'.$i,'','string');
			$extra_cost = $jinput->get('extra_cost'.$i,'','string');
			$week_day   = $jinput->get('week_day'.$i,'','string');
			if($start_time != "" && $end_time != "" && $extra_cost != "")
			{
				$query->clear();

				// Xây dựng câu truy vấn INSERT
				$query->insert('#__app_sch_employee_extra_cost')
					  ->columns('eid, start_time, end_time, extra_cost, week_date')
					  ->values((int)$id . ', ' . $db->quote($start_time) . ', ' . $db->quote($end_time) . ', ' . (float)$extra_cost . ', ' . $db->quote($week_day));

				// Thiết lập câu truy vấn và thực thi
				$db->setQuery($query);
				$db->execute();

			}
		}

		$msg = Text::_('OS_EMPLOYEE_AVAILABILITY_INFORMATION_HAVE_BEEN_SAVED');
		$mainframe->enqueueMessage($msg);
		$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&view=employeesetting&Itemid='.$jinput->getInt('Itemid',0)));
	}

	static function removeRestday()
	{
		global $mainframe,$jinput;
		$rid = $jinput->getInt('rid',0);
		$db  = Factory::getContainer()->get('db');

		// Lấy eid từ bảng employee_rest_days
		$query = $db->getQuery(true);
		$query->select('eid')
			  ->from('#__app_sch_employee_rest_days')
			  ->where('id = ' . (int)$rid); // Ép kiểu rid thành số nguyên
		$db->setQuery($query);
		$eid = $db->loadResult();

		// Xóa bản ghi khỏi bảng employee_rest_days
		$query->clear()
			  ->delete('#__app_sch_employee_rest_days')
			  ->where('id = ' . (int)$rid);
		$db->setQuery($query);
		$db->execute();

		// Lấy các bản ghi còn lại từ bảng employee_rest_days theo eid
		$query->clear()
			  ->select('*')
			  ->from('#__app_sch_employee_rest_days')
			  ->where('eid = ' . (int)$eid);
		$db->setQuery($query);
		$rests = $db->loadObjectList();

		if(count($rests) > 0){
			?>
			<table width="100%" style="border:1px solid #CCC !important;">
				<tr>
					<td width="30%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC !important;">
						<?php echo Text::_('OS_DATE')?>
					</td>
					<td width="20%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC !important;">
						<?php echo Text::_('OS_REMOVE')?>
					</td>
				</tr>
				<?php
				for($i=0;$i<count($rests);$i++){
					$rest = $rests[$i];
					?>
					<tr>
						<td width="30%" align="left" style="padding-left:10px;">
							<?php
							$timestemp = strtotime($rest->rest_date);
							echo date("D, jS M Y",  $timestemp);
							?>
						</td>
						<td width="30%" align="center">
							<a href="javascript:removeBreakDate(<?php echo $rest->id?>)" title="<?php echo Text::_('OS_REMOVE_REST_DATE');?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
								  <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z"/>
								</svg>
							</a>
						</td>
					</tr>
					<?php
				}
				?>
			</table>
			<?php
		}
		exit();
	}

	static function removeBusytime()
	{
		global $mainframe,$jinput;
        $rid = $jinput->getInt('rid',0);
        $db  = Factory::getContainer()->get('db');

		// Lấy eid từ bảng employee_busy_time
		$query = $db->getQuery(true);
		$query->select('eid')
			  ->from('#__app_sch_employee_busy_time')
			  ->where('id = ' . (int)$rid); // Ép kiểu rid thành số nguyên
		$db->setQuery($query);
		$eid = $db->loadResult();

		// Xóa bản ghi khỏi bảng employee_busy_time
		$query->clear()
			  ->delete('#__app_sch_employee_busy_time')
			  ->where('id = ' . (int)$rid);
		$db->setQuery($query);
		$db->execute();

		// Lấy các bản ghi còn lại từ bảng employee_busy_time theo eid
		$query->clear()
			  ->select('*')
			  ->from('#__app_sch_employee_busy_time')
			  ->where('eid = ' . (int)$eid); // Ép kiểu eid thành số nguyên
		$db->setQuery($query);
		$busy = $db->loadObjectList();

        if(count($busy) > 0)
		{
            ?>
            <table width="100%" style="border:1px solid #CCC !important;">
                <tr>
                    <td width="30%" style="text-align:center;font-weight:bold;border-bottom:1px solid #CCC !important;">
                        <?php echo Text::_('OS_DATE')?>
                    </td>
                    <td width="20%" style="text-align:center;font-weight:bold;border-bottom:1px solid #CCC !important;">
                        <?php echo Text::_('OS_REMOVE')?>
                    </td>
                </tr>
                <?php
                for($i=0;$i<count($busy);$i++)
                {
                    $b = $busy[$i];
                    ?>
                    <tr>
                        <td width="30%" align="left" style="padding-left:10px;">
                            <?php
                            $timestemp = strtotime($b->busy_date);
                            echo date("D, jS M Y",  $timestemp);
                            echo " - ".Text::_('OS_FROM').": ".$b->busy_from.". ".Text::_('OS_TO').": ".$b->busy_to;
                            ?>
                        </td>
                        <td width="30%" align="center">
                            <a href="javascript:removeBusyTime(<?php echo $b->id?>)" title="<?php echo Text::_('OS_REMOVE_BUSY_DATE');?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
								  <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z"/>
								</svg>
							</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </table>
            <?php
        }
        exit();
	}

	static function setupBreakTime()
	{
		global $mainframe,$jinput;
		require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/helpers/checkboxservice.php';
		require_once JPATH_ADMINISTRATOR.'/components/com_osservicesbooking/classes/employee.php';
		$db					= Factory::getContainer()->get('db');
		$sid				= $jinput->getInt('sid',0);
		$eid				= $jinput->getInt('eid',0);
		$db->setQuery("Select * from #__app_sch_employee where id = '$eid'");
		$employee			= $db->loadObject();
		$db->setQuery("Select * from #__app_sch_services where id = '$sid'");
		$service			= $db->loadObject();
		$lists['services']	= ServiceCheckbox::checkingBreaktime($sid,$eid);
		$db->setQuery("Select * from #__app_sch_custom_breaktime where eid = '$eid' and sid = '$sid' order by bdate,bstart,bend");
		$customs			= $db->loadObjectList();
		$hourArray = OSappscheduleEmployee::generateHoursIncludeSecond();
		$lists['hourArray'] = $hourArray;
		HTML_OsAppscheduleDefault::setupBreakTime($service,$employee,$lists,$customs);
	}

	static function saveBreaktime($save)
	{
		global $mainframe,$jinput;
		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$serviceid = $jinput->getInt('sid',0);
		// save employee service
		$employee_id = $jinput->getInt('eid',0);
		if ($employee_id){
			

			// Xóa bản ghi khỏi bảng employee_service
			$query->delete('#__app_sch_employee_service')
				  ->where('employee_id = ' . (int)$employee_id) // Ép kiểu employee_id thành số nguyên
				  ->where('service_id = ' . (int)$serviceid);  // Ép kiểu service_id thành số nguyên

			$db->setQuery($query);
			$db->execute();

		}
		if ($employee_id)
		{
			$row = new OsAppTableEmpser($db);  
			$row->employee_id = $employee_id;
			$serviceids = $jinput->get('service_id',array(),'array');//JRequest::getVar('service_id',array(),'default','array');
			foreach ($serviceids as $serviceid) 
			{
				$row->id = null;
				$row->service_id = $serviceid;
				$additional_cost = $jinput->get('add_'.$serviceid,0,'string');
				$row->additional_price = (float)$additional_cost;
				$venue = $jinput->getInt('vid_'.$serviceid,0);
				$row->vid = $venue;
				$row->mo = $jinput->getInt('mo_'.$serviceid,0);
				$row->tu = $jinput->getInt('tu_'.$serviceid,0);
				$row->we = $jinput->getInt('we_'.$serviceid,0);
				$row->th = $jinput->getInt('th_'.$serviceid,0);
				$row->fr = $jinput->getInt('fr_'.$serviceid,0);
				$row->sa = $jinput->getInt('sa_'.$serviceid,0);
				$row->su = $jinput->getInt('su_'.$serviceid,0);
				$row->ordering = $row->getNextOrder(" `service_id` = '$serviceid'");
				if(!$row->store())
				{
					throw new Exception($row->getError(), 500);
				}
				$row->reorder(" `service_id` = '$serviceid'");
								
				$query->clear();
				$query->delete('#__app_sch_employee_service_breaktime')
					  ->where('eid = ' . (int)$employee_id) // Ép kiểu employee_id thành số nguyên
					  ->where('sid = ' . (int)$serviceid);  // Ép kiểu serviceid thành số nguyên

				$db->setQuery($query);
				$db->execute();
				for($i=1;$i<=7;$i++)
				{
					for($j=0;$j<4;$j++)
					{
						$startname  = "start_from".$serviceid.$j."_".$i;
						$endname    = "end_to".$serviceid.$j."_".$i;
						$start_from = $jinput->get($startname,'','string');
						$end_to		= $jinput->get($endname,'','string');
						if(($start_from != "") && ($end_to != "")){
							$query->clear()
								->insert($db->quoteName('#__app_sch_employee_service_breaktime'))
								->columns($db->quoteName(['id', 'sid', 'eid', 'date_in_week', 'break_from', 'break_to']))
								->values('NULL' . ',' . 
									$db->quote($serviceid) . ',' . 
									$db->quote($employee_id) . ',' . 
									$db->quote($i) . ',' . 
									$db->quote($start_from) . ',' . 
									$db->quote($end_to)
								);

							$db->setQuery($query);
							$db->execute();
						}
					}
				}
			}
		}
		
		// Xóa các bản ghi hiện tại
		$query->clear()
			->delete($db->quoteName('#__app_sch_employee_extra_cost'))
			->where($db->quoteName('eid') . ' = ' . $db->quote($employee_id));
		$db->setQuery($query);
		$db->execute();

		// Chèn các bản ghi mới
		for ($i = 0; $i < 10; $i++) {
			$start_time = $jinput->get("start_time" . $i, "", "string");
			$end_time = $jinput->get("end_time" . $i, "", "string");
			$extra_cost = $jinput->get("extra_cost" . $i, "", "string");
			
			if (($start_time != "") && ($end_time != "") && ($extra_cost != "")) {
				$query->clear()
					->insert($db->quoteName('#__app_sch_employee_extra_cost'))
					->columns($db->quoteName(['id', 'eid', 'start_time', 'end_time', 'extra_cost']))
					->values('NULL' . ',' . 
						$db->quote($employee_id) . ',' . 
						$db->quote($start_time) . ',' . 
						$db->quote($end_time) . ',' . 
						$db->quote($extra_cost)
					);
				$db->setQuery($query);
				$db->execute();
			}
		}
		
		if($save == 1)
		{
			$mainframe->enqueueMessage(Text::_('OS_WORKING_TIME_HAVE_BEEN_SAVED'));
			$mainframe->redirect("index.php?option=com_osservicesbooking&view=employeesetting&Itemid=".$jinput->getInt('Itemid',0));
		}
		else 
		{
			$mainframe->enqueueMessage(Text::_('OS_WORKING_TIME_HAVE_BEEN_SAVED'));
			$mainframe->redirect("index.php?option=com_osservicesbooking&task=default_setupbreaktime&eid=".$employee_id."&sid=".$serviceid."&Itemid=".$jinput->getInt('Itemid',0));
		}
	}

	/**
	 * Employee works
	 *
	 */
	static function employeeWorks()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}

		$limit		= $jinput->getInt('limit',10);
        $limitstart = $jinput->getInt('limitstart',0);

		$eid = HelperOSappscheduleCommon::getEmployeeId();
		$db = Factory::getContainer()->get('db');

		$filter_service = $jinput->getInt('filter_service',0);
		
		$query = $db->getQuery(true)
			->select([
				$db->quoteName('a.id', 'value'),
				$db->quoteName('a.service_name', 'text')
			])
			->from($db->quoteName('#__app_sch_services', 'a'))
			->innerJoin(
				$db->quoteName('#__app_sch_employee_service', 'b') . ' ON (' . 
				$db->quoteName('a.id') . ' = ' . $db->quoteName('b.service_id') . ' AND ' .
				$db->quoteName('b.employee_id') . ' = ' . $db->quote($eid) . ')'
			)
			->where($db->quoteName('a.published') . ' = ' . $db->quote('1'))
			->order($db->quoteName(['a.service_name', 'a.ordering']));

		$db->setQuery($query);
		$options = $db->loadObjectList();
		array_unshift($options,HTMLHelper::_('select.option',0,Text::_('OS_FILTER_SERVICE')));
		$lists['filter_service']	= HTMLHelper::_('select.genericlist',$options,'filter_service','class="input-medium form-select" onchange="javascript:submitFilterForm();" ','value','text',$filter_service);

		$date1 = OSBHelper::getStringValue('date1','');
		$date2 = OSBHelper::getStringValue('date2','');
		// Xây dựng các điều kiện truy vấn
		$conditions = [];
		$conditions[] = $db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ')';
		$conditions[] = $db->quoteName('a.eid') . ' = ' . $db->quote($eid);

		// Lấy ngày hiện tại
		$today = date("Y-m-d", HelperOSappscheduleCommon::getRealTime());
		if($date1 == "" && $date2 == "")
		{
			$conditions[] = $db->quoteName('a.booking_date') . ' >= ' . $db->quote($today);
		}

		// Thêm điều kiện lọc ngày
		if ($date1 != "") {
			$conditions[] = $db->quoteName('a.booking_date') . ' >= ' . $db->quote($date1);
		}
		if ($date2 != "") {
			$conditions[] = $db->quoteName('a.booking_date') . ' <= ' . $db->quote($date2);
		}

		// Thêm điều kiện lọc dịch vụ
		if ($filter_service > 0) {
			$conditions[] = $db->quoteName('a.sid') . ' = ' . $db->quote($filter_service);
		}

		// Xây dựng truy vấn đếm tổng số bản ghi
		$query->clear()
			->select('COUNT(' . $db->quoteName('a.id') . ')')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin(
				$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . 
				$db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id')
			)
			->innerJoin(
				$db->quoteName('#__app_sch_services', 'c') . ' ON ' . 
				$db->quoteName('c.id') . ' = ' . $db->quoteName('a.sid')
			)
			->where($conditions);

		$db->setQuery($query);
		$total = $db->loadResult();
		$pageNav = new OSBJPagination($total, $limitstart, $limit);

		// Xây dựng truy vấn lấy dữ liệu
		$query->clear()
			->select([
				$db->quoteName('a') . '.*',
				$db->quoteName('a.id', 'order_item_id'),
				$db->quoteName('b.order_first_name'),
				$db->quoteName('b.order_name'),
				$db->quoteName('b.order_email'),
				$db->quoteName('b.order_phone'),
				$db->quoteName('b.order_address'),
				$db->quoteName('b.order_city'),
				$db->quoteName('b.order_state'),
				$db->quoteName('b.order_notes'),
				$db->quoteName('b.order_upfront'),
				$db->quoteName('b.deposit_paid'),
				$db->quoteName('b.order_lang'),
				$db->quoteName('b.user_id'),
				$db->quoteName('c.service_name')
			])
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin(
				$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . 
				$db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id')
			)
			->innerJoin(
				$db->quoteName('#__app_sch_services', 'c') . ' ON ' . 
				$db->quoteName('c.id') . ' = ' . $db->quoteName('a.sid')
			)
			->where($conditions)
			->order($db->quoteName('a.start_time'));

		$db->setQuery($query, $pageNav->limitstart, $pageNav->limit);
		$rows = $db->loadObjectList();

		require_once JPATH_ROOT . '/components/com_osservicesbooking/helpers/phpqrcode/qrlib.php';
		foreach($rows as $row)
		{
			if($row->user_id > 0)
			{
				//generate qr code of customer
				$filename = "customer_".$row->user_id . '.png';
				if (!file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/' . $filename))
				{
					$customerUrl = OSBHelper::getSiteUrl() . 'index.php?option=com_osservicesbooking&task=default_customerinfo&id=' . $row->user_id;
					QRcode::png($customerUrl, JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/' . $filename);
				}
			}
		}

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee'))
			->where($db->quoteName('id') . ' = ' . $db->quote($eid));

		$db->setQuery($query);
		$employee = $db->loadObject();
		HTML_OsAppscheduleDefault::listEmployeeWorks($employee,$rows,$lists,$pageNav);
	}
	

	static function ordernotes()
	{
		global $mainframe, $configClass;
		$id	   = Factory::getApplication()->input->getInt('id');
		$db	   = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		if($id > 0)
		{
			$query = $db->getQuery(true)
				->select('a.*, c.service_name')
				->from('#__app_sch_order_items as a')
				->innerJoin('#__app_sch_orders as b ON a.order_id = b.id')
				->innerJoin('#__app_sch_services as c ON a.sid = c.id')
				->where('a.id = ' . (int) $id);

			$db->setQuery($query);
			$row = $db->loadObject();

			$show_form = false;

			$user = Factory::getApplication()->getIdentity();
			if ($user->authorise('osservicesbooking.orders', 'com_osservicesbooking')) {
				$show_form = true; 
			} elseif ($user->id > 0 && OSBHelper::isEmployee()) {
				$show_form = true; 
			}

			if($show_form)
			{
				
				if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/orderitemnotes.php')))
				{
					$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
				}
				else
				{
					$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
				}
				$tpl->set('row',$row);
				$tpl->set('configClass',$configClass);
				$body = $tpl->fetch("orderitemnotes.php");
				echo $body;
			}
		}
	}

	static function processordernotes()
	{
		$input = Factory::getApplication()->input;
		$id	   = $input->getInt('id');
		$db	   = Factory::getContainer()->get('db');
		
		$employee_notes = $input->getString('employee_notes' , '');
		

		if($id > 0)
		{
			$db->setQuery("SELECT checked_in FROM #__app_sch_order_items WHERE id = " . (int) $id);
			$currentCheckedIn = (int) $db->loadResult();

			$checkedIn = $input->getInt('checked_in', $currentCheckedIn);

			$query = $db->getQuery(true);

			$fields = [
				$db->quoteName('checked_in') . ' = ' . (int) $checkedIn,
				$db->quoteName('employee_notes') . ' = ' . $db->quote($employee_notes)
			];
			$conditions = [
				$db->quoteName('id') . ' = ' . (int) $id
			];

			$query->update($db->quoteName('#__app_sch_order_items'))
				  ->set($fields)
				  ->where($conditions);

			$db->setQuery($query);
			$db->execute();
		}
		
		
		$document = Factory::getApplication()->getDocument();
		$response = [
        'status' => 'success',
        'message' => Text::_('OS_ORDER_DATA_HAVE_BEEN_UPDATED_SUCCESSFULLY'),
		];

		$document->setMimeEncoding('application/json');
		echo json_encode($response);
		exit;
	}

	static function customerinfo()
	{
		global $mainframe, $configClass;
		$id	   = Factory::getApplication()->input->getInt('id');
		$db	   = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		if($id > 0)
		{
			$customer = Factory::getUser($id);

			// Viết truy vấn SQL
			$query = "
				SELECT 
					a.*, 
					c.service_name 
				FROM 
					#__app_sch_order_items AS a
				INNER JOIN 
					#__app_sch_orders AS b 
					ON a.order_id = b.id
				INNER JOIN 
					#__app_sch_services AS c 
					ON a.sid = c.id
				WHERE 
					b.user_id = '$id' 
					AND b.order_status IN ('S', 'A')
				ORDER BY 
					a.start_time DESC
			";

			$db->setQuery($query);

			$rows = $db->loadObjectList();

			$treeData = [];
			foreach ($rows as $appointment) {
				$date = new DateTime($appointment->booking_date);
				$year = $date->format('Y');
				$month = $date->format('F'); // Lấy tên tháng
				$day = $date->format('d');

				$treeData[$year][$month][] = [
					'day' => $day,
					'service_name' => $appointment->service_name,
					'employee_note' => $appointment->employee_notes,
				];
			}


			$totalAppointments = count($rows);
			$years = count(array_keys($treeData));
			$averagePerYear = $totalAppointments / $years;

			$customerAnalysis = OSBHelper::getCustomerAnalysis($averagePerYear);

			$show_form = false;

			$user = Factory::getApplication()->getIdentity();
			if ($user->authorise('osservicesbooking.orders', 'com_osservicesbooking')) {
				$show_form = true; 
			} elseif ($user->id > 0 && OSBHelper::isEmployee()) {
				$show_form = true; 
			}

			if($show_form)
			{
				if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/customerinfo.php')))
				{
					$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
				}
				else
				{
					$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
				}
				$tpl->set('treeData',$treeData);
				$tpl->set('totalAppointments',$totalAppointments);
				$tpl->set('customerAnalysis',$customerAnalysis);
				$tpl->set('user',$customer);
				//$tpl->set('row',$row);
				$tpl->set('configClass',$configClass);
				$body = $tpl->fetch("customerinfo.php");
				echo $body;
			}
		}
	}

	/**
	 * Order form
	 *
	 * @param unknown_type $order_id
	 */
	public static function orderDetailsForm($order_id,$checkin = 0)
	{
		global $mainframe, $configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$db = Factory::getContainer()->get('db');

		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__app_sch_orders'))
			->where($db->quoteName('id') . ' = ' . $db->quote($order_id));

		$db->setQuery($query);
		$order = $db->loadObject();
		$itemId = $mainframe->input->getInt('Itemid');

		if ((int) $order->id == 0) {
			$mainframe->enqueueMessage('Order is not existing');
			$mainframe->redirect(Uri::root());
		}
		if($order->user_id > 0)
		{
			$user = Factory::getApplication()->getIdentity();
			if($user->id == 0 || $user->id != $order->user_id)
			{
				$mainframe->enqueueMessage(Text::_('OS_PLEASE_LOGIN'));
				$return = Route::_('index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id='.$order_id.'&ref='.md5($order_id).'&Itemid='.$itemId);
				$return = base64_encode($return);
				$mainframe->redirect(Route::_('index.php?option=com_users&view=login&return='.$return));
			}
		}
		$document = Factory::getApplication()->getDocument();
		$document->setTitle(Text::_('OS_ORDER')." #".$order->id." - ".Text::_('OS_CREATED_ON').": ".date($configClass['date_format'], strtotime($order->order_date)));
		$query->clear()
			->select([
				$db->quoteName('a') . '.*',
				$db->quoteName('b.id'),
				$db->quoteName('b') . '.*',
				$db->quoteName('c.id'),
				$db->quoteName('c.employee_name')
			])
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin(
				$db->quoteName('#__app_sch_services', 'b') . ' ON ' . 
				$db->quoteName('b.id') . ' = ' . $db->quoteName('a.sid')
			)
			->innerJoin(
				$db->quoteName('#__app_sch_employee', 'c') . ' ON ' . 
				$db->quoteName('c.id') . ' = ' . $db->quoteName('a.eid')
			)
			->where($db->quoteName('a.order_id') . ' = ' . $db->quote($order_id))
			->order($db->quoteName('a.booking_date'));

		$db->setQuery($query);
		$rows = $db->loadObjectList();
		
		HTML_OsAppscheduleDefault::showOrderDetailsForm($order,$rows,$checkin);
	}
	
	/**
	 * Cancel the payment
	 *
	 * @param unknown_type $order_id
	 */
	static function cancelPayment($order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$db->setQuery("UPDATE #__app_sch_orders SET order_status = 'C' WHERE id = '$order_id'");
		$db->execute();
		HelperOSappscheduleCommon::sendCancelledEmail($order_id);
		HelperOSappscheduleCommon::sendSMS('cancel',$order_id);
        HelperOSappscheduleCommon::sendSMS('canceltoEmployee',$order_id);
		HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$order_id,0);
		if($configClass['waiting_list'] == 1){
			OSBHelper::sendWaitingNotification($order_id);
		}
		?>
		<h2>
			<?php echo Text::_('OS_YOUR_BOOKING_REQUEST_HAS_BEEN_CANCELLED');?>
		</h2>
		<?php
	}
	
	/**
	 * Payment failure
	 *
	 * @param unknown_type $order_id
	 */
	static function paymentFailure($order_id)
	{
		global $mainframe, $jinput, $configClass;
		$db = Factory::getContainer()->get('db');
		$remainPayment = $jinput->getInt('remainPayment', 0);
		if($remainPayment == 0)
		{
			$db->setQuery("UPDATE #__app_sch_orders SET order_status = '".$configClass['deposit_payment_failure']."' WHERE id = '$order_id'");
			$db->execute();
			HelperOSappscheduleCommon::sendEmail('payment_failure',$order_id);
		}
		else
		{
			$db->setQuery("UPDATE #__app_sch_orders SET order_status = '".$configClass['remain_payment_failure']."' WHERE id = '$order_id'");
			$db->execute();
			HelperOSappscheduleCommon::sendEmail('payment_failure',$order_id);
		}
		?>
		<h2>
			<?php echo Text::_('OS_YOUR_TRANSACTION_IS_FAILURE');?>
		</h2>
		<?php
		$reason = isset($_SESSION['reason']) ? $_SESSION['reason'] : '';
		if (empty($reason))
		{
			$reason = Factory::getSession()->get('omnipay_payment_error_reason');
		}
		if (!$reason)
		{
			$reason = Factory::getApplication()->input->getString('failReason', '');
		}
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		$row = $db->loadObject();

		$results = [];
        $results = $mainframe->triggerEvent('onAfterOSBPaymentFailure', [$row, $reason]);	
		echo $reason;
	}
	
	/**
	 * Payment return
	 *
	 * @param unknown_type $order_id
	 */
	static function returnPayment($order_id)
	{
		global $mainframe,$configClass,$jinput;
        $msg	= $jinput->get('msg','','string');
		$session = Factory::getApplication()->getSession();
		$session->set('booking_success',1);
		$remainPayment = $jinput->getInt('remainPayment', 0);
		if($remainPayment == 1)
		{
			$msg = Text::_('OS_REMAIN_PAYMENT_HAS_BEEN_MADE_SUCCESSFULLY');
			$mainframe->enqueueMessage($msg);
			$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$jinput->getInt('Itemid')));
		}
		else
		{
			$db		= Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
			$order = $db->loadObject();
			if ($order->order_status != 'S' && $order->order_payment == 'os_ideal')
			{
				// Use online payment method and the payment is not success for some reason, we need to redirec to failure page
				$Itemid     = $jinput->getInt('Itemid', 0);
				$failureUrl = 'index.php?option=com_osservicesbooking&task=default_paymentfailure&id=' . $order_id . '&Itemid=' . $Itemid;
				$mainframe->enqueueMessage(Text::_('OS_SOMETHING_WENT_WRONG_PAYMENT_FAILURE'));
				$mainframe->redirect($failureUrl);
			}
			$mainframe->enqueueMessage($msg);
			$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$jinput->getInt('Itemid')));
		}
	}
	
	/**
	 * Paypal notification
	 *
	 * @param unknown_type $option
	 */
	static function paymentNotify()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$paymentMethod	= OSBHelper::getStringValue('payment_method', '');
		$remainPayment  = $jinput->getInt('remainPayment', 0);
		$method			= os_payments::getPaymentMethod($paymentMethod) ;
		$method->verifyPayment();
	}
	
	/**
	 * Payment complete
	 *
	 * @param unknown_type $orderId
	 */
	static function paymentComplete($orderId)
    {
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$db->setQuery("UPDATE #__app_sch_orders SET order_status = 'S' WHERE id = '$orderId'");
		$db->execute();
		
		$db->setQuery("Select * from #__app_sch_orders where id = '$orderId'");
		$row = $db->loadObject();
		PluginHelper::importPlugin('osservicesbooking');
		//$dispatcher = JDispatcher::getInstance();
		//$dispatcher->trigger('onOrderActive', array($row));
		$results = [];
        $results = $mainframe->triggerEvent('onOrderActive', array($row));	
		//send email to customer to inform the payment is completed
		if($configClass['value_enum_email_payment'] == 2)
		{
			HelperOSappscheduleCommon::sendEmail('payment',$orderId);
			HelperOSappscheduleCommon::sendSMS('payment',$orderId);
            HelperOSappscheduleCommon::sendSMS('paymenttoEmployee',$orderId);
		}
		//send confirm email 
		if($configClass['value_enum_email_confirmation'] == 3)
		{
			if($row->order_email != "")
			{
				HelperOSappscheduleCommon::sendEmail('confirm',$orderId);
			}
			HelperOSappscheduleCommon::sendEmail('admin',$orderId);
			HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$orderId,0);
			HelperOSappscheduleCommon::sendSMS('confirm',$orderId);
			HelperOSappscheduleCommon::sendSMS('admin',$orderId);
			HelperOSappscheduleCommon::updateAcyMailing($orderId);
		}
		
		//update to Google Calendar
		include_once(JPATH_ADMINISTRATOR."/components/com_osservicesbooking/helpers/helper.php");
		// validate input
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		OSBHelper::updateGoogleCalendar($orderId);
	}

	static function remainPaymentComplete($orderId)
    {
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		HelperOSappscheduleCommon::sendEmail('remain_payment_notify_administrator',$orderId);
		HelperOSappscheduleCommon::sendEmail('remain_payment_notify_customer',$orderId);
		
	}

	static function completeremainpayment($option)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$Itemid								= $jinput->getint('Itemid',0);
		$order_id							= $jinput->getInt('order_id',0);
		$db									= Factory::getContainer()->get('db');
		require_once(JPATH_ROOT."/administrator/components/com_osservicesbooking/tables/order.php");
		$order								= new OsAppTableOrder($db);  
		$order->load($order_id);
		$data['payment_method'] 			= $jinput->getString('payment_method','');
		$data['x_card_num'] 				= base64_decode($jinput->get('x_card_num','','string'));
		$data['x_card_code'] 				= $jinput->get('x_card_code','','string');
		$data['card_holder_name'] 			= $jinput->get('card_holder_name','','string');
		$data['exp_year'] 					= (int)$jinput->get('exp_year','','string');
		$data['exp_month'] 					= (int)$jinput->get('exp_month','','string');
		$data['card_type'] 					= $jinput->get('card_type','','string');
		$data['address'] 					= $order->order_address;
		$data['city'] 						= $order->order_city;
		$data['state'] 						= $order->order_state;
		$data['zip'] 						= $order->order_zip;
		$data['phone']						= $order->order_phone;
		$data['stripeToken']				= $jinput->getString('stripeToken','');
		$data['nonce']                      = $jinput->getString('nonce','');
        $data['TransactionToken']           = $jinput->getString('TransactionToken','');
		$data['square_card_token']          = $jinput->get('square_card_token', '', 'string');
		$data['square_card_verification_token'] = $jinput->get('square_card_verification_token', '', 'string');
		$data['isRemain']					= 1;

		$order_name 						= "";
		$first_name							= "";
		if($order->order_salutation != "") { $first_name .=  Text::_($order->order_salutation); }
		
		$first_name		.= $order->order_first_name;
		$last_name		= $order->order_name;
		$order_country						= $order->order_country;
		if($order_country == "")
		{
			$order_country = "US";
		}
		else
		{
			$db->setQuery("Select country_code from #__app_sch_countries where country_name like ".$db->quote($order_country));
			$order_country = $db->loadResult();
		}
		$data['country']					= $order_country;
		$data['first_name'] 				= $first_name;
		$data['last_name'] 					= $last_name;
		$data['email'] 						= $order->order_email;
		if($data['payment_method'] == "os_offline")
		{
			$amount = $order->order_final_cost;
		}
		else
		{
			$amount = $order->order_final_cost - $order->order_upfront + $order->payment_fee;
		}
		$data['amount']						= $amount;
		$order->remain_payment_amount		= $amount;
		$order->store();
		$data['currency']					= $configClass['currency_format'];
		$data['curr']						= $configClass['currency_format'];
		$data['item_name']					= Text::_('OS_REMAINING_PAYMENT');
		
		$order_payment						= $data['payment_method'];
		if($configClass['disable_payments'] == 1)
		{
			if($order_payment == "")
			{
				throw new Exception( Text::_('OS_ERROR_BOOKING_TRY_AGAIN') );
			}
			else
			{
				require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/'.$order_payment.'.php';
				$sql = 'SELECT params FROM #__app_sch_plugins WHERE name="'.$order_payment.'"';
				$db->setQuery($sql) ;
				$plugin = $db->loadObject();
				$params = $plugin->params ;
				$params = new Registry($params) ;
				$paymentClass = new $order_payment($params) ;  
				$paymentClass->processPayment($order, $data);
			}
		}
		
	}
	
	/**
	 * Payment process
	 *
	 * @param unknown_type $option
	 */
	static function paymentProcess($option)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$Itemid = $jinput->getint('Itemid',0);
		$order_id = $jinput->getInt('order_id',0);
		$db = Factory::getContainer()->get('db');
		//$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		//$order = $db->loadObject();
		require_once(JPATH_ROOT."/administrator/components/com_osservicesbooking/tables/order.php");
		$order 								= new OsAppTableOrder($db);
		$order->load($order_id);
		$data['payment_method'] 			= $order->order_payment;
		$data['x_card_num'] 				= base64_decode($order->order_card_number);
		$data['x_card_code'] 				= $order->order_cvv_code;
		$data['card_holder_name'] 			= $order->order_card_holder;
		$data['exp_year'] 					= $order->order_card_expiry_year;
		$data['exp_month'] 					= $order->order_card_expiry_month;
		$data['card_type'] 					= $order->order_card_type;
		$data['address'] 					= $order->order_address;
		$data['city'] 						= $order->order_city;
		$data['state'] 						= $order->order_state;
		$data['zip'] 						= $order->order_zip;
		$data['phone']						= $order->order_phone;
		$data['bank_id']					= $order->bank_id;
		$data['square_card_token']			= $order->bank_id;
		$data['square_card_verification_token'] = $order->square_card_verification_token;
		$data['stripeToken']				= $order->bank_id;
		$data['nonce']                      = $order->bank_id;
        $data['TransactionToken']           = $order->bank_id;
		$first_name 						= $order->order_first_name;
		$last_name 							= $order->order_name;
		$order_country						= $order->order_country;
		if($order_country == "")
		{
			$order_country = "US";
		}
		else
		{
			$db->setQuery("Select country_code from #__app_sch_countries where country_name like ".$db->quote($order_country));
			$order_country = $db->loadResult();
		}
		$data['country']					= $order_country;
		$data['first_name'] 				= $first_name;
		$data['last_name'] 					= $last_name;
		$data['email'] 						= $order->order_email;
		$data['amount']						= $order->order_upfront;
		$data['currency']					= $configClass['currency_format'];
		$data['curr']						= $configClass['currency_format'];
		$data['item_name']					= Text::_('OS_PAYMENT_FOR_SERVICES_BOOKING_REQUEST');
		
		$order_payment = $order->order_payment;
		if($configClass['disable_payments'] == 1)
		{
			if($order_payment == "")
			{
				throw new Exception( Text::_('Oops! There is a problem with the Booking process, please try booking again later!') );
			}
			else
			{
				require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/'.$order_payment.'.php';
				$sql = 'SELECT params FROM #__app_sch_plugins WHERE name="'.$order_payment.'"';
				$db->setQuery($sql) ;
				$plugin = $db->loadObject();
				$params = $plugin->params ;
				$params = new Registry($params) ;
				$paymentClass = new $order_payment($params) ;  
				$paymentClass->processPayment($order, $data);
			}
		}
		else
		{
			$db->setQuery("Update #__app_sch_orders set order_status  = 'P' where id = '$order->id'");
			$db->execute();
			OsAppscheduleDefault::paymentComplete($order->id);
			$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$Itemid));	
		}
	}

	
	/**
	 * Complete Order
	 *
	 * @param unknown_type $option
	 */
	static function completeOrder($option)
	{
		global $mainframe,$mapClass,$configClass,$languages,$jinput;
		$db                     = Factory::getContainer()->get('db');
		$user                   = Factory::getApplication()->getIdentity();
		$session 				= Factory::getApplication()->getSession();
		$userId					= $user->id;
		if($userId > 0)
		{
			if (($user->authorise('osservicesbooking.orders', 'com_osservicesbooking') && $user->authorise('core.manage', 'com_osservicesbooking')) || OSBHelper::isEmployee())
			{
				$userId			= $jinput->getInt('user_id', $userId);
			}
		}

		$order_email			= $jinput->getString('order_email','');
		if($userId > 0 || $order_email != "")
		{	
			if($userId > 0)
			{
				$email = $user->email;
			}
			elseif($order_email != "")
			{
				$email = $order_email;
			}

			//check limit booking
			if((int)$configClass['limit_booking'] > 0)
			{
				$limit_by   = $configClass['limit_by'];
				$limit_type = $configClass['limit_type'];
				if($limit_type == 0)
				{
					if(!OSBHelper::checkLimitBooking($email, $limit_by, $configClass['limit_booking'], $db))
					{
						switch ($limit_by)
						{
							case "0":
								$msg = Text::_('OS_YOU_CANNOT_MAKE_BOOKING_TODAY_ANYMORE');
							break;
							case "1":
								$msg = Text::_('OS_YOU_CANNOT_MAKE_BOOKING_THISWEEK_ANYMORE');
							break;
							case "2":
								$msg = Text::_('OS_YOU_CANNOT_MAKE_BOOKING_THISMONTH_ANYMORE');
							break;
						}
						//throw new Exception($msg, 500);
						
						$session->set('errorReason', $msg);
						self::redirecterrorform();
					}
				}
			}
		}
		$lang                   = Factory::getApplication()->getLanguage();
		$lang                   = $lang->getTag();
		//check Google reCaptcha
        //only check reCaptcha if recaptcha is enabled and by passcaptcha is no
        $employee_id            = $jinput->getInt('employee_id',0);
        $category_id            = $jinput->getInt('category_id',0);
        $vid		            = $jinput->getInt('vid',0);
        $service_id	            = $jinput->getInt('service_id',0);
        $passcaptcha            = 0;
        if($user->id > 0 && $configClass['pass_captcha'] == 1)
		{
            $passcaptcha        = 1;
        }
        if($configClass['value_sch_include_captcha'] == 3 && $passcaptcha == 0 && $configClass['remove_confirmation_step'] == 1)
		{
            $captchaPlugin = Factory::getApplication()->getParams()->get('captcha', Factory::getApplication()->get('captcha'));
            $res           = Captcha::getInstance($captchaPlugin)->checkAnswer($jinput->post->get('recaptcha_response_field', '', 'string'));
            if (!$res)
            {
				$mainframe->enqueueMessage(Text::_('OS_CAPTCHA_IS_INVALID'));
                $mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&employee_id='.$employee_id.'&vid='.$vid.'&service_id='.$service_id.'&category_id='.$category_id.'&Itemid='.$jinput->getInt('Itemid',0)));
            }
        }
		//before create the order, checking in the table order first
		//$unique_cookie = $_COOKIE['unique_cookie'];
		
		$unique_cookie1 = $jinput->get('unique_cookie','','string');
	
		$unique_cookie2 = OSBHelper::getUniqueCookie();
		
		//@setcookie('unique_cookie',$unique_cookie,time()+1000,'/');
		if($unique_cookie1 != "" || $unique_cookie2 != "")
		{
			if($configClass['remove_confirmation_step'] == 1)
			{
				$order_payment		= OSBHelper::getStringValue('payment_method', '');
			}
			else 
			{
				$order_payment		= OSBHelper::getStringValue('select_payment', '');
			}
			$db->setQuery("Select id from `#__app_sch_temp_orders` where `unique_cookie` like '$unique_cookie1' or `unique_cookie` like '$unique_cookie2'");
			$temp_order_id = $db->loadResult();
			if((int)$temp_order_id == 0)
			{
				//return JError::raise(E_WARNING, 404, Text::_('JERROR_ALERTNOAUTHOR'));
				throw new Exception (Text::_('JERROR_ALERTNOAUTHOR'));
			}
			$db->setQuery("Select `unique_cookie` from `#__app_sch_temp_orders` where id = '$temp_order_id'");
			$unique_cookie = $db->loadResult();
			@setcookie('unique_cookie',$unique_cookie,time()+1000,'/');
			
			$db->setQuery("Select * from #__app_sch_temp_order_items where order_id = '$temp_order_id' order by rand_value desc");
			$orders = $db->loadObjectList();
			if(count($orders) == 0)
			{
				throw new Exception (Text::_('JERROR_ALERTNOAUTHOR'));
			}
			else 
			{
				if($userId > 0 || $order_email != "")
				{	
					if($userId > 0)
					{
						$email = $user->email;
					}
					elseif($order_email != "")
					{
						$email = $order_email;
					}

					//check limit booking
					if((int)$configClass['limit_booking'] > 0)
					{
						$limit_by   = $configClass['limit_by'];
						$limit_type = $configClass['limit_type'];

						if($limit_type == 1)
						{
							foreach($orders as $order)
							{
								if(!OSBHelper::checkLimitBookingOrderItems($email, $limit_by, $configClass['limit_booking'], $db, $order, $unique_cookie))
								{
									$config = Factory::getApplication()->getConfig();
									$bdate  = $order->booking_date;
									$tdate	= Factory::getDate($bdate, $config->get('offset'));

									switch ($limit_by)
									{
										case "0":
											$msg = sprintf(Text::_('OS_YOU_CANNOT_MAKE_BOOKING_DATE_ANYMORE'), $order->booking_date);
										break;
										case "1":
											$monday = clone $tdate->modify( 'Monday this week');
											$monday->setTime(0, 0, 0);
											$monday->setTimezone(new DateTimeZone('UCT'));
											$fromDate = $monday->format($configClass['date_format']);
											$sunday   = clone $tdate->modify('Sunday this week');
											$sunday->setTime(23, 59, 59);
											$sunday->setTimezone(new DateTimeZone('UCT'));
											$toDate   = $sunday->format($configClass['date_format']);
											$msg = sprintf(Text::_('OS_YOU_CANNOT_MAKE_BOOKING_WEEK_ANYMORE'), Text::_('OS_FROM').': '.$fromDate. ' '.Text::_('OS_TO').': '.$toDate);
										break;
										case "2":
											//$tdate->setDate($tdate->year, $tdate->month, 1);
											$month = $tdate->format('M Y');
											$msg = sprintf(Text::_('OS_YOU_CANNOT_MAKE_BOOKING_MONTH_ANYMORE'), $month);
										break;
									}
									//throw new Exception($msg, 500);
									//$session = Factory::getApplication()->getSession();
									$session->set('errorReason', $msg);
									self::redirecterrorform();
								}
							}
						}
					}
				}

				if($configClass['using_cart'] == 0)
				{
					$order			= $orders[0];
					$db->setQuery("Select * from #__app_sch_services where id = '$order->sid'");
					$service		= $db->loadObject();
					if($service->service_time_type == 0)
					{
						// Check for TIME OVERLAPS, not just exact matches
						// Two time ranges overlap if: (start1 < end2) AND (end1 > start2)
						$query = $db->getQuery(true)
						->select('COUNT(' . $db->quoteName('a.id') . ')')
						->from($db->quoteName('#__app_sch_order_items', 'a'))
						->innerJoin(
							$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . 
							$db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id')
						)
						->where([
							$db->quoteName('a.sid') . ' = ' . $db->quote($order->sid),
							$db->quoteName('a.eid') . ' = ' . $db->quote($order->eid),
							$db->quoteName('a.booking_date') . ' = ' . $db->quote($order->booking_date),
							$db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ')',
							// Overlap condition: (a.start_time < order->end_time) AND (a.end_time > order->start_time)
							$db->quoteName('a.start_time') . ' < ' . $db->quote($order->end_time),
							$db->quoteName('a.end_time') . ' > ' . $db->quote($order->start_time)
						]);

					$db->setQuery($query);
					$countItems = $db->loadResult();
						if($countItems > 0)
						{
							// Xóa các mục đơn hàng tạm thời
							$query = $db->getQuery(true)
								->delete($db->quoteName('#__app_sch_temp_order_items'))
								->where($db->quoteName('order_id') . ' = ' . $db->quote($temp_order_id));
							$db->setQuery($query);
							$db->execute();

							// Xóa đơn hàng tạm thời
							$query = $db->getQuery(true)
								->delete($db->quoteName('#__app_sch_temp_orders'))
								->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));
							$db->setQuery($query);
							$db->execute();
							//throw new Exception ( Text::_('OS_THE_SELECTED_TIMESLOT_IS_NOT_AVAILABLE_ANYMORE'));
							//$session = Factory::getApplication()->getSession();
							$session->set('errorReason', Text::_('OS_THE_SELECTED_TIMESLOT_IS_NOT_AVAILABLE_ANYMORE'));
							self::redirecterrorform();
						}
					}
					elseif($service->service_time_type == 1) //custom timeslots
					{
						$unique_cookie		= OSBHelper::getUniqueCookie();
						$start_time 		= $order->start_time;
						$end_time   		= $order->end_time;
						$booking_date 		= $order->booking_date;
						$sid				= $order->sid;
						$eid 				= $order->eid;
						$nslots 			= $order->nslots;
						$temp_start_min 	= intval(date("i",$start_time));
						$temp_start_hour  	= intval(date("H",$start_time));
						$temp_end_min   	= intval(date("i",$end_time));
						$temp_end_hour  	= intval(date("H",$end_time));
						
						$date_in_week		= date("N", $start_time);


						// Lấy số lượng slot từ bảng custom_time_slots
						$query = $db->getQuery(true)
							->select($db->quoteName('nslots'))
							->from($db->quoteName('#__app_sch_custom_time_slots'))
							->where([
								$db->quoteName('sid') . ' = ' . $db->quote($sid),
								$db->quoteName('start_hour') . ' = ' . $db->quote($temp_start_hour),
								$db->quoteName('start_min') . ' = ' . $db->quote($temp_start_min),
								$db->quoteName('end_hour') . ' = ' . $db->quote($temp_end_hour),
								$db->quoteName('end_min') . ' = ' . $db->quote($temp_end_min),
								$db->quoteName('id') . ' IN (' .
									$db->getQuery(true)
										->select($db->quoteName('time_slot_id'))
										->from($db->quoteName('#__app_sch_custom_time_slots_relation'))
										->where($db->quoteName('date_in_week') . ' = ' . $db->quote($date_in_week))
										->__toString()
								. ')'
							]);
						$db->setQuery($query);
						$number_slots_in_db = $db->loadResult();

						// Lấy tổng số slot đã đặt từ order_items (checking for OVERLAPS, not exact matches)
						$query->clear()->select('SUM(' . $db->quoteName('a.nslots') . ')')
							->from($db->quoteName('#__app_sch_order_items', 'a'))
							->innerJoin(
								$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . 
								$db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id')
							)
							->where([
								$db->quoteName('a.sid') . ' = ' . $db->quote($sid),
								$db->quoteName('a.eid') . ' = ' . $db->quote($eid),
								// Overlap condition: (a.start_time < end_time) AND (a.end_time > start_time)
								$db->quoteName('a.start_time') . ' < ' . $db->quote($end_time),
								$db->quoteName('a.end_time') . ' > ' . $db->quote($start_time),
								$db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ',' . $db->quote('A') . ')'
							]);
						$db->setQuery($query);
						$remain_slots = $db->loadResult();

						// Lấy tổng số slot trong đơn hàng tạm thời (không phải đơn hàng hiện tại)
						$query->clear()->select('SUM(' . $db->quoteName('a.nslots') . ')')
							->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
							->innerJoin(
								$db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . 
								$db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id')
							)
							->where([
								$db->quoteName('b.unique_cookie') . ' NOT LIKE ' . $db->quote($unique_cookie),
								$db->quoteName('a.sid') . ' = ' . $db->quote($sid),
								$db->quoteName('a.eid') . ' = ' . $db->quote($eid),
								$db->quoteName('a.start_time') . ' = ' . $db->quote($start_time),
								$db->quoteName('a.end_time') . ' = ' . $db->quote($end_time)
							]);
						$db->setQuery($query);
						$count = $db->loadResult();

						// Tính toán số lượng slot còn khả dụng
						$number_slots_available = $number_slots_in_db - (int)$count - (int)$remain_slots;

						// Kiểm tra nếu không đủ slot
						if ($number_slots_available < $nslots) {
							// Xóa mục đơn hàng tạm thời
							$query->clear()->delete($db->quoteName('#__app_sch_temp_order_items'))
								->where($db->quoteName('order_id') . ' = ' . $db->quote($temp_order_id));
							$db->setQuery($query);
							$db->execute();
							
							$query->clear()->delete($db->quoteName('#__app_sch_temp_orders'))
								->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));
							$db->setQuery($query);
							$db->execute();
							
							// Đặt thông báo lỗi và chuyển hướng
							//$session = Factory::getApplication()->getSession();
							$session->set('errorReason', Text::_('OS_THE_SELECTED_TIMESLOT_IS_NOT_AVAILABLE_ANYMORE'));
							self::redirecterrorform();
						}
					}
				}
			}
			//create the order
            //updated
			$order_price = OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem(0);
			//die();
			$db->setQuery("Select id from #__app_sch_fields where published = '1' and field_area = '1' order by ordering");
			$fields = $db->loadObjectList();
			$fields = (array) $fields;
			
			//calculate price based on $order_price;
			$order_price_before_discount = $order_price;
			$groupDiscount = OSBHelper::getOrderGroupDiscount(0);
			$order_price  -= $groupDiscount;

			$coupon_id 							= $jinput->getInt('coupon_id',0);
			if($coupon_id > 0)
			{
				$db->setQuery("Select * from #__app_sch_coupons where id = '$coupon_id'");
				$coupon = $db->loadObject();
				$max_user_use = $coupon->max_user_use;
				$max_total_use = $coupon->max_total_use;
				if($max_total_use > 0)
				{
					$db->setQuery("Select count(id) from #__app_sch_coupon_used where coupon_id = '$coupon_id'");
					$nused = $db->loadResult();
					if($nused >= $max_total_use)
					{
						$coupon_id = 0;
					}
				}
				if($max_user_use > 0 && $coupon_id > 0)
				{
					if($user->id > 0)
					{
						$db->setQuery("Select count(id) from #__app_sch_coupon_used where user_id = '$user->id' and coupon_id = '$coupon_id'");
						$nused = $db->loadResult();
						if($nused >= $max_user_use)
						{
							$coupon_id = 0;
						}
					}
				}
			}
			$discount_amount = 0;
			if($coupon_id > 0)
			{
				$db->setQuery("Select * from #__app_sch_coupons where id = '$coupon_id'");
				$coupon = $db->loadObject();
				if($coupon->discount_type == 0)
				{
					$discount_amount = $order_price*$coupon->discount/100;
				}else{
					$discount_amount = $coupon->discount;
				}
			}
			$order_total_temp					= $order_price - $discount_amount;
			if($order_total_temp <= 0)
			{
				$discount_amount				= $order_price;
				$order_price					= 0;
			}
			else
			{
				$order_price					= $order_total_temp;
			}

			//$user								= JFactory::getApplication()->getIdentity();

			$tax								= round((float)$configClass['tax_payment']*$order_price/100,2);
			$order_total						= $order_price + $tax;

			$payfull							= $jinput->getInt('payfull',0);
			if($payfull == 1)
			{
				$deposit						= $order_total;
			}
			else
			{
				if($order_payment == "os_offline" || $order_payment == "os_offline1")
				{
					$deposit					= $order_total;
				}
				else
				{
					$deposit					= OSBHelper::getDepositAmount($order_total);
				}
			}
			$row 								= new OsAppTableOrder($db);  
			$row->id = 0;
			$row->user_id						= $userId;
			$row->order_salutation 				= $jinput->get('order_salutation','','string');
			$row->order_name 					= $jinput->get('order_name','','string');
			$row->order_first_name 				= $jinput->get('order_first_name','','string');
			$row->order_email 					= $jinput->get('order_email','','string');
			$order_phone						= $jinput->get('order_phone','','string');
			if((substr($order_phone,0,1) == "0") && ($configClass['clickatell_showcodelist'] == 1))
			{
				$order_phone					= trim(substr($order_phone,1));
			}
			$row->order_phone					= $order_phone;
			$row->order_country 				= $jinput->get('order_country','','string');
			if($configClass['show_state_in'] == 0)
			{
				$order_state 					= $jinput->getInt('order_state',0);
				if($order_state > 0)
				{
					$row->order_state 			= OSBHelper::getState($order_state);
				}
				else
				{
					$row->order_state			= "";
				}
			}
			else
			{
				$row->order_state 				= $jinput->get('order_state','','string');
			}
			$row->order_city					= $jinput->get('order_city','','string');
			$row->order_zip 					= $jinput->get('order_zip','','string');
			$row->order_address 				= $jinput->get('order_address','','string');
			$dial_code							= $jinput->getInt('dial_code',$configClass['clickatell_defaultdialingcode']);
			if($dial_code > 0)
			{
				$row->dial_code					= OSBHelper::getDialCode($dial_code);
			}
			else
			{
				$row->dial_code					= '';
			}
			$row->order_total					= $order_price_before_discount;
			$row->order_tax						= $tax;
			$row->order_final_cost				= $order_total;
			$row->receive_reminder				= $jinput->getInt('receive_reminder',0);

			if($configClass['disable_payments'] == 0)
			{
				if($configClass['disable_payment_order_status'] == "S" || $configClass['disable_payment_order_status'] == "P")
				{
					$row->order_status			= $configClass['disable_payment_order_status'];
				}
				else
				{
					$row->order_status			= "P";
				}
			}
			elseif($row->order_final_cost == 0)
			{
				$row->order_status				= 'S';
			}
			else
			{
				$row->order_status				= 'P';
			}
			$row->order_date					= date("Y-m-d H:i:s",HelperOSappscheduleCommon::getRealTime());
			$row->order_lang				 	= $lang;
			$row->order_payment					= $order_payment;

			if($row->order_payment != "")
			{
				$query = $db->getQuery(true);
				$query->select('params')
						->from('#__app_sch_plugins')
						->where('name=' . $db->quote($row->order_payment))
						->where('published = 1');
				$db->setQuery($query);
				$plugin = $db->loadObject();
				if (!$plugin)
				{
					throw new Exception(Text::sprintf('The payemnt method %s is not available', $paymentMethod), 403);
				}

				$params = new Registry($plugin->params);

				$paymentFeeAmount  = (float) $params->get('payment_fee_amount');
				$paymentFeePercent = (float) $params->get('payment_fee_percent');

				if ($paymentFeeAmount > 0 || $paymentFeePercent > 0)
				{
					$payment_plugin_fee		= round($paymentFeeAmount + $deposit * $paymentFeePercent / 100, 2);
					//$payment_plugin_fee		=  round(( $deposit / (1 - $paymentFeePercent/100 )) + ( 1 + ( $paymentFeePercent/100 * $paymentFeePercent/100 ) + $paymentFeePercent/100 ) * $paymentFeeAmount - ( $deposit ), $numberDecimals); 
					$deposit				= round($deposit + $payment_plugin_fee, 2);
					$row->payment_fee		= $payment_plugin_fee;
				}

				if($row->order_payment == 'os_prepaid' && $user->id > 0 && $deposit > 0)
				{
					$user_balances = 0;
					$db->setQuery("Select count(id) from #__app_sch_user_balance where user_id = '$user->id'");
					$count = $db->loadResult();
					if($count > 0)
					{
						$db->setQuery("Select * from #__app_sch_user_balance where user_id = '$user->id'");
						$balance = $db->loadObject();
						$user_balances = $balance->amount;
					}
					if($user_balances < $deposit)
					{
						$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_ENOUGH_FUND_TO_COMPLETE_THE_ORDER'));
						$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&Itemid='.$jinput->getInt('Itemid',0)));
					}
				}
			}
			$row->order_upfront					= $deposit;

			$notes								= $jinput->getString('notes','');
			$row->order_notes					= $notes;
			$row->order_card_number				= base64_encode($jinput->get('x_card_num','','string'));
			$row->order_cvv_code				= $jinput->get('x_card_code','','string');
			$row->order_card_holder				= $jinput->get('card_holder_name','','string');
			$row->order_card_expiry_year		= (int)$jinput->get('exp_year','','string');
			$row->order_card_expiry_month		= (int)$jinput->get('exp_month','','string');
			$row->order_card_type				= $jinput->get('card_type','','string');
			$row->coupon_id						= $coupon_id;
			$row->params						= '';
			$row->order_discount				= $discount_amount + $groupDiscount;
			if($row->order_payment == "os_stripe") 
			{
                $row->bank_id                   = $jinput->get('stripeToken', '', 'string');
            }
			elseif($row->order_payment == "os_squareup")
			{
                $row->bank_id                   = $jinput->get('nonce', '', 'string');
            }
			elseif($row->order_payment == "os_squarecard")
			{
                $row->bank_id                   = $jinput->get('square_card_token', '', 'string');
				$row->square_card_verification_token = $jinput->get('square_card_verification_token', '', 'string');
            }
			elseif($row->order_payment == "os_velocity")
			{
                $row->bank_id                   = $jinput->get('TransactionToken', '', 'string');
			}
			else
			{
				$row->bank_id					= $jinput->get('bank_id','','string');
			}
			$row->payment_fee					= (float) $row->payment_fee;
			
			if(!$row->store())
			{
				throw new Exception ($row->getError());
			}
			$order_id							= $db->insertID();

			//store core fields to profile
			$profile = new OsAppTableProfile($db);  
			if($userId > 0)
			{
				$db->setQuery("Select count(id) from #__app_sch_userprofiles where user_id = '$userId'");
				$count = $db->loadResult();
				if($count > 0)
				{
					$db->setQuery("Select id from #__app_sch_userprofiles where user_id = '$userId'");
					$id = $db->loadResult();
					$profile->id = $id;
				}
				else
				{
					$profile->id = 0;
				}
				$profile->user_id 		= $userId;
				$profile->order_name 	= $jinput->get('order_name','','string');
				$profile->order_first_name 	= $jinput->get('order_first_name','','string');
				$profile->order_email 	= $jinput->get('order_email','','string');
				$profile->order_phone 	= $jinput->get('order_phone','','string');
				$profile->order_country = $jinput->get('order_country','','string');
				$profile->order_address = $jinput->get('order_address','','string');
				$profile->order_state 	= $jinput->get('order_state','','string');
				$profile->order_city 	= $jinput->get('order_city','','string');
				$profile->order_zip 	= $jinput->get('order_zip','','string');
				$profile->store();

				$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');
				if($configClass['field_integration'] == 1 && (int) $userId > 0 && $userProfilePluginEnabled)
				{
					$coreFields = array('address','city','country','zip','phone');
					foreach($coreFields as $cfield)
					{
						$mappingField = $configClass[$cfield.'_mapping'];
						if($mappingField != "")
						{
							OSBHelper::updateUserProfile($userId, $mappingField , $profile->{'order_'.$cfield});
						}
					}
				}
				elseif($configClass['field_integration'] == 2 && (int) $userId > 0)
				{
					$coreFields = array('address','city','country','zip','phone');
					foreach($coreFields as $cfield)
					{
						$mappingField = $configClass[$cfield.'_mapping'];
						if($mappingField != "")
						{
							OSBHelper::updateUserProfile($userId, $mappingField , $profile->{'order_'.$cfield});
						}
					}
				}
			}
			else
			{
				//in case this is non-registered user
				$db->setQuery("Select count(id) from #__app_sch_userprofiles where order_name like ".$db->quote($row->order_name)." and order_email like ".$db->quote($row->order_email));
				$count = $db->loadResult();
				if($count > 0)
				{
					$db->setQuery("Select id from #__app_sch_userprofiles where order_name like ".$db->quote($row->order_name)." and order_email like ".$db->quote($row->order_email));
					$profileId = $db->loadResult();
					$profile->id = $profileId;
				}
				else
				{
					$profile->id = 0;
				}
				$profile->user_id 		= 0;
				$profile->order_name 	= $row->order_name;
				$profile->order_first_name 	= $row->order_first_name;
				$profile->order_email 	= $row->order_email;
				$profile->order_phone 	= $row->order_phone;
				$profile->order_country = $row->order_country;
				$profile->order_address = $row->order_address;
				$profile->order_state 	= $row->order_state;
				$profile->order_city 	= $row->order_city;
				$profile->order_zip 	= $row->order_zip;
				$profile->store();
			}
			//end update user profile

            //add qrcode
            if($configClass['use_qrcode'])
			{
                OSBHelper::generateQrcode($order_id);
            }

			if($row->coupon_id > 0)
			{
				//added into coupon used table
				$db->setQuery("Insert into #__app_sch_coupon_used (id,user_id,coupon_id,order_id) values (NULL,'$user->id','$row->coupon_id','$order_id')");
				$db->execute();
			}
			
			//update order items table
			
			if(count($orders) > 0)
			{
				$parent_order_id = 0;
				for($i=0;$i<count($orders);$i++)
				{
					$orderdata = $orders[$i];


					$parent_order_item = 0;
					$main_order_item   = 1;
					$rand_value		   = 0;

					if($orderdata->order_type == 'R')
					{
						//child order item;
						if($orderdata->rand_value == 0 && $orderdata->parent_order_item > 0 && $orderdata->main_order_item == '0')
						{
							$query = $db->getQuery(true)
								->select($db->quoteName('id'))
								->from($db->quoteName('#__app_sch_order_items'))
								->where([
									$db->quoteName('order_type') . ' = ' . $db->quote('R'),
									$db->quoteName('parent_order_item') . ' = ' . $db->quote('0'),
									$db->quoteName('rand_value') . ' = ' . $db->quote($orderdata->rand_value)
								]);

							$db->setQuery($query);
							$parent_order_item = $db->loadResult();
							$main_order_item   = 0;
						}
				
						//parent order item
						if($orderdata->rand_value >  0 && $orderdata->main_order_item == '1')
						{
							$parent_order_item = 0;
							$rand_value		   = $orderdata->rand_value;
							$main_order_item   = 1;
						}
					}

					$columns = [
						'id', 'order_id', 'sid', 'eid', 'vid', 'start_time', 'end_time', 
						'booking_date', 'nslots', 'total_cost', 'additional_information', 
						'gcalendar_event_id', 'main_order_item', 'parent_order_item', 
						'rand_value', 'order_type', 'repeat_type', 'number_recurring'
					];

					$values = [
						'NULL',
						$db->quote($order_id),
						$db->quote($orderdata->sid),
						$db->quote($orderdata->eid),
						$db->quote($orderdata->vid),
						$db->quote($orderdata->start_time),
						$db->quote($orderdata->end_time),
						$db->quote($orderdata->booking_date),
						$db->quote($orderdata->nslots),
						$db->quote($orderdata->total_cost),
						$db->quote(''),
						$db->quote(''),
						$db->quote($orderdata->main_order_item),
						$db->quote($parent_order_id),
						$db->quote($rand_value),
						$db->quote($orderdata->order_type),
						$db->quote($orderdata->repeat_type),
						$db->quote($orderdata->number_recurring)
					];

					$query = $db->getQuery(true)
						->insert($db->quoteName('#__app_sch_order_items'))
						->columns($db->quoteName($columns))
						->values(implode(',', $values));

					$db->setQuery($query);
					$db->execute();
					$order_item_id = $db->insertID();

					// Lấy thời gian nghỉ từ bảng dịch vụ
					$query->clear()->select($db->quoteName('rest_time'))
						->from($db->quoteName('#__app_sch_services'))
						->where($db->quoteName('id') . ' = ' . $db->quote($orderdata->sid));

					$db->setQuery($query);
					$rest_time = (int) $db->loadResult();

					if($i == 0)
					{
						$parent_order_id = $order_item_id;
					}

					if($rest_time > 0)
					{
						$start_rest_time	= $orderdata->end_time;
						$end_rest_time		= (int) $start_rest_time + $rest_time*60;
						$start_rest			= date("H:i:s", $start_rest_time);
						$end_rest			= date("H:i:s", $end_rest_time);

						$end_rest_time1		= $orderdata->start_time;
						$start_rest_time1	= $end_rest_time1 - $rest_time*60;
						$start_rest1		= date("H:i:s", $start_rest_time1);
						$end_rest1			= date("H:i:s", $end_rest_time);
						
						if($configClass['apply_rest_time'] == 0)
						{
							

							// Xử lý trường hợp nếu ngày kết thúc không bằng ngày đặt hàng
							if (date("Y-m-d", $end_rest_time) != $orderdata->booking_date) {
								// Thêm bản ghi cho ngày bắt đầu nghỉ
								$query = $db->getQuery(true);
								$query->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote('23:59:59') . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();

								// Thêm bản ghi cho ngày kết thúc nghỉ
								$query->clear()
									  ->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote(date("Y-m-d", $end_rest_time)) . ', ' . $db->quote('00:00:01') . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							} else {
								// Thêm bản ghi khi ngày đặt hàng và ngày nghỉ trùng nhau
								$query->clear()
									  ->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							}

							// Tạo khoảng nghỉ cho các đặt hàng trước đó
							if (date("Y-m-d", $start_rest_time1) != $orderdata->booking_date) {
								// Thêm bản ghi cho ngày bắt đầu nghỉ của đặt hàng trước đó
								$query->clear()
									  ->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote(date("Y-m-d", $start_rest_time1)) . ', ' . $db->quote($start_rest1) . ', ' . $db->quote('23:59:59') . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();

								// Thêm bản ghi cho ngày kết thúc nghỉ của đặt hàng trước đó
								$query->clear()
									  ->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote('00:00:01') . ', ' . $db->quote($end_rest1) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							} else {
								// Thêm bản ghi khi ngày nghỉ trùng nhau
								$query->clear()
									  ->insert('#__app_sch_employee_busy_time')
									  ->columns('eid, busy_date, busy_from, busy_to, related_order_item_id')
									  ->values((int)$orderdata->eid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest1) . ', ' . $db->quote($end_rest1) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							}


						}
						else
						{

							// Xử lý trường hợp nếu ngày kết thúc không bằng ngày đặt hàng
							if (date("Y-m-d", $end_rest_time) != $orderdata->booking_date) {
								// Thêm bản ghi cho ngày bắt đầu nghỉ
								$query = $db->getQuery(true);
								$query->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote('23:59:59') . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();

								// Thêm bản ghi cho ngày kết thúc nghỉ
								$query->clear()
									  ->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote(date("Y-m-d", $end_rest_time)) . ', ' . $db->quote('00:00:01') . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							} else {
								// Thêm bản ghi khi ngày đặt hàng và ngày nghỉ trùng nhau
								$query->clear()
									  ->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							}

							// Tạo khoảng nghỉ cho các đặt hàng trước đó
							if (date("Y-m-d", $start_rest_time1) != $orderdata->booking_date) {
								// Thêm bản ghi cho ngày bắt đầu nghỉ của đặt hàng trước đó
								$query->clear()
									  ->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote(date("Y-m-d", $start_rest_time1)) . ', ' . $db->quote($start_rest1) . ', ' . $db->quote('23:59:59') . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();

								// Thêm bản ghi cho ngày kết thúc nghỉ của đặt hàng trước đó
								$query->clear()
									  ->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote('00:00:01') . ', ' . $db->quote($end_rest1) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							} else {
								// Thêm bản ghi khi ngày nghỉ trùng nhau
								$query->clear()
									  ->insert('#__app_sch_service_availability')
									  ->columns('sid, avail_date, start_time, end_time, order_item_id')
									  ->values((int)$orderdata->sid . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest1) . ', ' . $db->quote($end_rest1) . ', ' . (int)$order_item_id);
								$db->setQuery($query);
								$db->execute();
							}



							if($configClass['active_linked_service'] == 1)
							{
								$linkedServices = OSBHelper::getLinkedService($orderdata->sid);
								if(count($linkedServices) > 0)
								{
									$query = $db->getQuery(true);

									foreach ($linkedServices as $item) {
										

										// Kiểm tra nếu ngày kết thúc không bằng ngày đặt hàng
										if (date("Y-m-d", $end_rest_time) != $orderdata->booking_date) {
											$query->clear();
											// Thêm bản ghi cho ngày bắt đầu nghỉ
											$query->insert('#__app_sch_service_availability')
												  ->columns('sid, avail_date, start_time, end_time, order_item_id')
												  ->values((int)$item . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote('23:59:59') . ', ' . (int)$order_item_id);
											$db->setQuery($query);
											$db->execute();

											// Thêm bản ghi cho ngày kết thúc nghỉ
											$query->clear()
												  ->insert('#__app_sch_service_availability')
												  ->columns('sid, avail_date, start_time, end_time, order_item_id')
												  ->values((int)$item . ', ' . $db->quote(date("Y-m-d", $end_rest_time)) . ', ' . $db->quote('00:00:01') . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
											$db->setQuery($query);
											$db->execute();
										} else {
											// Thêm bản ghi khi ngày nghỉ trùng với ngày đặt hàng
											$query->clear()
												  ->insert('#__app_sch_service_availability')
												  ->columns('sid, avail_date, start_time, end_time, order_item_id')
												  ->values((int)$item . ', ' . $db->quote($orderdata->booking_date) . ', ' . $db->quote($start_rest) . ', ' . $db->quote($end_rest) . ', ' . (int)$order_item_id);
											$db->setQuery($query);
											$db->execute();
										}
									}
								}
							}
						}
					}
					
					// Sử dụng Prepared Statements để tránh SQL Injection
					$query = $db->getQuery(true)
						->delete('#__app_sch_temp_order_items')
						->where('id = ' . $db->quote($orderdata->id));
					$db->setQuery($query);
					$db->execute();

					// Lấy dữ liệu options với prepared statement
					$query = $db->getQuery(true)
						->select('*')
						->from('#__app_sch_temp_order_field_options')
						->where('order_item_id = ' . $db->quote($orderdata->id));
					$db->setQuery($query);
					$addArr = $db->loadObjectList();

					$field_amount = 0;
					$field_data = "";

					if (!empty($addArr)) {
						// Chuẩn bị dữ liệu để thêm hàng loạt
						$insertValues = [];
						$deleteIds = [];
						
						foreach ($addArr as $addtemp) {
							// Tạo mảng giá trị để chèn hàng loạt
							$insertValues[] = "(" . $db->quote($order_item_id) . "," . 
											   $db->quote($addtemp->field_id) . "," . 
											   $db->quote($addtemp->option_id) . ")";
							
							// Thu thập ID để xóa hàng loạt
							$deleteIds[] = $db->quote($addtemp->id);
						}
						
						// Thực hiện INSERT hàng loạt nếu có dữ liệu
						if (!empty($insertValues)) {
							$query = "INSERT INTO #__app_sch_order_field_options (order_item_id, field_id, option_id) VALUES " 
								   . implode(',', $insertValues);
							$db->setQuery($query);
							$db->execute();
						}
						
						// Thực hiện DELETE hàng loạt nếu có dữ liệu
						if (!empty($deleteIds)) {
							$query = $db->getQuery(true)
								->delete('#__app_sch_temp_order_field_options')
								->where('id IN (' . implode(',', $deleteIds) . ')');
							$db->setQuery($query);
							$db->execute();
						}
					}
				}
				//break;
			}
			//break;
			//add custom fields into the table order booking
			//$db->setQuery("Select id from #__app_sch_fields where published = '1' and field_area = '1' order by ordering");
			//$fields = $db->loadObjectList();
			if(count($fields)>0)
			{
				for($i=0;$i<count($fields);$i++)
				{
					$fid = $fields[$i]->id;
					$fieldvalue = OSBHelper::getStringValue('field_'.$fid,'');
					$db->setQuery("Select id,field_label,field_type,field_mapping from #__app_sch_fields where  id = '$fid'");
					$field = $db->loadObject();
					$field_type = $field->field_type;
					if($fieldvalue != "")
					{
						if($field_type == 0)
						{
							$db->setQuery("Select count(id) from #__app_sch_field_data where fid = '$fid' and order_id = '$order_id'");
							$count	   = $db->loadResult();
							if((int) $count == 0)
							{
								$fielddata 				= new OsAppTableFieldData($db); 
								$fielddata->id 			= 0;
								$fielddata->order_id 	= $order_id;
								$fielddata->fid			= $fid;
								$fielddata->fvalue 		= $fieldvalue;
								$fielddata->store();

								if(($configClass['field_integration'] == 1 || $configClass['field_integration'] == 2) && $field->field_mapping != "")
								{
									OSBHelper::updateUserProfile($user->id, $field->field_mapping, $fieldvalue);
								}
							}
						}
						elseif($field_type == 1)
						{
							$fielddata 				= new OsAppTableOrderField($db);  
							$fielddata->id 			= 0;
							$fielddata->order_id 	= $order_id;
							$fielddata->field_id	= $fid;
							$fielddata->option_id 	= $fieldvalue;
							$fielddata->store();

							if(($configClass['field_integration'] == 1 || $configClass['field_integration'] == 2) && $field->field_mapping != "")
							{
								OSBHelper::updateUserProfile($user->id, $field->field_mapping, $fieldvalue);
							}
						}
						elseif($field_type == 2)
						{
							$fieldValueArr = explode(",",$fieldvalue);
							if(count($fieldValueArr) > 0)
							{
								for($j=0;$j<count($fieldValueArr);$j++)
								{
									$temp = $fieldValueArr[$j];
									$fielddata 				= new OsAppTableOrderField($db);  
									$fielddata->id = 0;
									$fielddata->order_id 	= $order_id;
									$fielddata->field_id	= $fid;
									$fielddata->option_id 	= $temp;
									$fielddata->store();
								}
							}
						}
						elseif($field_type == 3 || $field_type == 4)
						{
							$fielddata 				= new OsAppTableFieldData($db);  
							$fielddata->id 			= 0;
							$fielddata->order_id 	= $order_id;
							$fielddata->fid			= $fid;
							$fielddata->fvalue 		= $fieldvalue;
							$fielddata->store();
						}
					}

					if($configClass['remove_confirmation_step'] == 1)
					{
						if($field_type == 3)
						{
							$photo_name                     = "field_".$fid;
							$fvalue                         = "";
							$field_data                     = "";
							if(is_uploaded_file($_FILES[$photo_name]['tmp_name'])){
								if(OSBHelper::checkIsPhotoFileUploaded($photo_name)){
									$image_name             = $_FILES[$photo_name]['name'];
									$image_name             = OSBHelper::processImageName($image_name);
									$original_image_link    = JPATH_ROOT."/images/osservicesbooking/fields/".$image_name;
									move_uploaded_file($_FILES[$photo_name]['tmp_name'],$original_image_link);
									$field_data             = "<img src='".Uri::root()."images/osservicesbooking/fields/".$image_name."' width='120'/>";
									$fieldvalue             = $image_name;
								}
							}
						}
						elseif($field_type == 4)
						{
							$photo_name                     = "field_".$fid;
							$fvalue                         = "";
							$field_data                     = "";
							if(is_uploaded_file($_FILES[$photo_name]['tmp_name'])){
								if(OSBHelper::checkIsFileUploaded($photo_name)){
									$image_name             = $_FILES[$photo_name]['name'];
									$image_name             = OSBHelper::processImageName($image_name);
									$original_image_link    = JPATH_ROOT."/images/osservicesbooking/fields/".$image_name;
									move_uploaded_file($_FILES[$photo_name]['tmp_name'],$original_image_link);
									$field_data             = "<a href='".Uri::root()."images/osservicesbooking/fields/".$image_name."' target='_blank'>".$image_name."</a>";
									$fieldvalue             = $image_name;
								}
							}
						}

						$fielddata 				= new OsAppTableFieldData($db);  
						$fielddata->id 			= 0;
						$fielddata->order_id 	= $order_id;
						$fielddata->fid			= $fid;
						$fielddata->fvalue 		= $fieldvalue;
						$fielddata->store();
					}
				}
			}
			//empty the cookie
			//@setcookie('','',HelperOSappscheduleCommon::getRealTime()-3600,'/');
			if(Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_osservicesbooking'))
			{
				$db->setQuery("UPDATE #__app_sch_orders SET order_status = 'S' WHERE id = '$order_id'");
				$db->execute();
				
				PluginHelper::importPlugin('osservicesbooking');

				$results = [];
				$results = $mainframe->triggerEvent('onOrderActive', array($row));	
				if($order_email != "")
				{
					HelperOSappscheduleCommon::sendEmail('confirm',$order_id);
				}
				HelperOSappscheduleCommon::sendEmail('admin',$order_id);
				HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$order_id,0);
				HelperOSappscheduleCommon::sendSMS('confirm',$order_id);
				HelperOSappscheduleCommon::sendSMS('admin',$order_id);
				HelperOSappscheduleCommon::updateAcyMailing($order_id);

				$config = new JConfig();
				$offset = $config->offset;
				date_default_timezone_set($offset);
				OSBHelper::updateGoogleCalendar($order_id);
				
				$session->set('booking_success', 1);
				$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$jinput->getInt('Itemid',0)));
			}
			elseif($configClass['disable_payments'] == 1 && !Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_osservicesbooking'))
			{
				if($configClass['value_enum_email_confirmation'] == 2)
				{
					if($order_email != "")
					{
						HelperOSappscheduleCommon::sendEmail('confirm',$order_id);
					}
					HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$order_id,0);
					HelperOSappscheduleCommon::sendEmail('admin',$order_id);
					HelperOSappscheduleCommon::sendSMS('confirm',$order_id);
					HelperOSappscheduleCommon::sendSMS('admin',$order_id);
                    HelperOSappscheduleCommon::sendSMS('confirmtoEmployee',$order_id);
					HelperOSappscheduleCommon::updateAcyMailing($order_id);
				}
				
				if($row->order_final_cost == 0 || $deposit == 0)
				{
					if($row->order_payment == "os_offline" || $row->order_payment == "os_offline1")
					{
						$mainframe->redirect("index.php?option=com_osservicesbooking&task=default_payment&order_id=".$order_id."&Itemid=".$jinput->getInt('Itemid',0));
					}
					else
					{
						//make the order become completed automatically
						$db->setQuery("UPDATE `#__app_sch_orders` SET order_status = 'S' WHERE id = '$order_id'");
						$db->execute();
						
						PluginHelper::importPlugin('osservicesbooking');

						$results = [];
						$results = $mainframe->triggerEvent('onOrderActive', array($row));	
		
						if($configClass['value_enum_email_confirmation'] == 3)
						{
							if($order_email != "")
							{
								HelperOSappscheduleCommon::sendEmail('confirm',$order_id);
							}
							HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$order_id,0);
							HelperOSappscheduleCommon::sendEmail('admin',$order_id);
							HelperOSappscheduleCommon::sendSMS('confirm',$order_id);
							HelperOSappscheduleCommon::sendSMS('admin',$order_id);
							HelperOSappscheduleCommon::sendSMS('confirmtoEmployee',$order_id);
							HelperOSappscheduleCommon::updateAcyMailing($order_id);
						}

						// validate input
						$config = new JConfig();
						$offset = $config->offset;
						date_default_timezone_set($offset);
						OSBHelper::updateGoogleCalendar($order_id);
						$session->set('booking_success', 1);
						$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$jinput->getInt('Itemid',0)));
					}
				}
				else
				{
					$mainframe->redirect("index.php?option=com_osservicesbooking&task=default_payment&order_id=".$order_id."&Itemid=".$jinput->getInt('Itemid',0));
				}
			}
			else
			{
				if($configClass['disable_payment_order_status'] == "W" && !Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_osservicesbooking'))
				{
					HelperOSappscheduleCommon::sendEmail('confirm_booking_from_customer', $order_id);
				}

				if($configClass['value_enum_email_confirmation'] == 2 && $configClass['disable_payments'] == 0 && $order_email != "") 
				{
					if(!Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_osservicesbooking'))
					{
						if($configClass['disable_payment_order_status'] != "W")
						{
							HelperOSappscheduleCommon::sendEmail('confirm', $order_id);
						}
					}
                }
                if($configClass['disable_payments'] == 0)
				{
					if($configClass['disable_payment_order_status'] != "W")
					{
						PluginHelper::importPlugin('osservicesbooking');

						$results = [];
						$results = $mainframe->triggerEvent('onOrderActive', array($row));	

						HelperOSappscheduleCommon::sendEmail('admin',$order_id);
						HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$order_id,0);
						HelperOSappscheduleCommon::sendSMS('admin',$order_id);
						HelperOSappscheduleCommon::sendSMS('confirm',$order_id);
						HelperOSappscheduleCommon::sendSMS('confirmtoEmployee',$order_id);
						// validate input
						$config = new JConfig();
						$offset = $config->offset;
						date_default_timezone_set($offset);
						OSBHelper::updateGoogleCalendar($order_id);
						HelperOSappscheduleCommon::updateAcyMailing($order_id);
					}
				}
				//$mainframe->redirect($configClass['page_location']);
				$session->set('booking_success', 1);
				$mainframe->redirect(Route::_("index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=".$order_id."&ref=".md5($order_id)."&Itemid=".$jinput->getInt('Itemid',0)));
			}
		}
	}
	
	/**
	 * Process cron task
	 *
	 */
	static function cron(){
		global $mainframe,$mapClass, $configClass;
		// Lấy kết nối cơ sở dữ liệu
		$db = Factory::getContainer()->get('db');

		// Lấy thời gian hiện tại
		$current_time = HelperOSappscheduleCommon::getRealTime();

		// Tính toán thời gian nhắc nhở
		$reminder_hours = $configClass['value_sch_reminder_email_before'];
		$reminder_time = $current_time + ($reminder_hours * 3600);

		// Sử dụng Query Builder thay vì chuỗi SQL trực tiếp
		$query = $db->getQuery(true)
			->select('a.*')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON ' . $db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id'))
			->where([
				$db->quoteName('a.start_time') . ' <= ' . $db->quote($reminder_time),
				$db->quoteName('a.start_time') . ' > ' . $db->quote($current_time),
				$db->quoteName('b.order_status') . ' = ' . $db->quote('S')
			])
			->where($db->quoteName('a.id') . ' NOT IN (SELECT ' . $db->quoteName('order_item_id') . ' FROM ' . $db->quoteName('#__app_sch_cron') . ')');

		// Thực thi truy vấn
		$db->setQuery($query);
		$rows = $db->loadObjectList();
		if(count($rows) > 0){
			for($i=0;$i<count($rows);$i++){
				$row = $rows[$i];
				HelperOSappscheduleCommon::sendEmail('reminder',$row->id);
				HelperOSappscheduleCommon::sendSMS('reminder',$row->order_id);
				//add into the cron table
				$db->setQuery("Insert into #__app_sch_cron (id,order_item_id) values (NULL,'$row->id')");
				$db->execute();
			}
		}
	}
	
	/**
	 * Cancel the order
	 *
	 */
	static function cancelOrder()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db					= Factory::getContainer()->get('db');
		$itemid				= OSBHelperRoute::findItem(null,$jinput->getInt('Itemid'));
		$id					= $jinput->getInt('id',0);
		if($id == 0)
		{
			$id				= $jinput->getInt('order_id',0);
		}
		if((int) $id == 0 )
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}
		$user				= Factory::getApplication()->getIdentity();
		$db->setQuery("Select id,user_id, order_status from #__app_sch_orders where id = '$id'");
		$order				= $db->loadObject();
		if($user->id == 0 && $order->user_id > 0)
		{
			OSBHelper::requestLogin();
		}
		else
		{
			if($order->order_status == "C")
			{
				?>
				<div class="<?php echo $mapClass['row-fluid'];?>" id="ordercancelError">
					<div class="<?php echo $mapClass['span12'];?>">
						<h2>
							<?php echo Text::_('OS_OPPS_ERROR');?>
						</h2>
						<?php echo Text::_('OS_THIS_ORDER_WAS_CANCELLED_BEFORE');?>
					</div>
				</div>
				<?php
			}
			else
			{
				$canCancel = false;
				if($user->id == 0 && $order->user_id == 0)
				{
					$canCancel = true;
				}
				elseif($user->id > 0 && $order->user_id > 0 && $order->user_id == $user->id)
				{
					$canCancel = true;
				}
				elseif(Factory::getApplication()->getIdentity()->authorise('osservicesbooking.orders', 'com_osservicesbooking'))
				{
					$canCancel = true;
				}
				elseif(Factory::getApplication()->getIdentity()->authorise('core.manage', 'com_osservicesbooking'))
				{
					$canCancel = true;
				}

				if($canCancel)
				{
					$retund			= 0;
					$ref			= OSBHelper::getStringValue('ref','');
					$ide			= md5($id);
					$cancel_before	= $configClass['cancel_before'];
					

					// Tạo truy vấn để lấy thời gian bắt đầu sớm nhất
					$query = $db->getQuery(true)
								->select('a.start_time')
								->from('#__app_sch_order_items AS a')
								->innerJoin('#__app_sch_orders AS b ON b.id = a.order_id')
								->where('b.id = ' . (int)$id)
								->order('a.start_time');

					$db->setQuery($query);

					// Lấy kết quả đầu tiên
					$earliest = $db->loadResult();

					
					$current_time	= HelperOSappscheduleCommon::getRealTime();
					if($current_time + $cancel_before*3600 < $earliest && $ide == $ref)
					{	
						$doCancel = $jinput->getInt('doCancel',0);
						if($doCancel == 0)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>" id="ordercancelConfirm">
								<div class="<?php echo $mapClass['span12'];?>" style="text-align:center;">
									<h2>
										<?php echo Text::_('OS_DO_YOU_WANT_TO_CANCEL_THE_ORDER')?> (#<?php echo $id?>)
									</h2>
									<BR />
									<strong>
									<a href="<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=default_cancelorder&id=<?php echo $id; ?>&ref=<?php echo $ref;?>&doCancel=1&Itemid=<?php echo $itemid;?>" title="<?php echo Text::_('OS_I_WANT_TO_CANCEL_THIS_ORDER');?>" style="font-size:18px;"><?php echo Text::_('JYES');?></a>
									&nbsp;&nbsp;|&nbsp;&nbsp;
									<a href="<?php echo Uri::root(); ?>" title="<?php echo Text::_('OS_I_DO_NOT_WANT_TO_CANCEL_THIS_ORDER');?>" style="font-size:18px;"><?php echo Text::_('JNO');?></a>
									</strong>
								</div>
							</div>
							<?php
						}
						else
						{
							//process to refund money back
							$msg = "";
							if($configClass['disable_payments'] == 1)
							{
								$query  = $db->getQuery(true);
								$query->select('*')
									->from('#__app_sch_orders')
									->where('id = ' . $id);
								$db->setQuery($query);
								$row = $db->loadObject();
								if(OSBHelper::canRefundOrder($row))
								{
									$method = os_payments::getPaymentMethod($row->order_payment);

									if($method->refund($row))
									{
										$query = $db->getQuery(true)
												->update('#__app_sch_orders')
												->set('refunded = 1')
												->where('id = ' . $row->id);
										$db->setQuery($query)
												->execute();

										$refund = 1;
									}
								}
							}

							$db->setQuery("UPDATE #__app_sch_orders SET order_status = 'C' WHERE id = '$id'");
							$db->execute();
							
							//send notification email
							HelperOSappscheduleCommon::sendCancelledEmail($id);
							HelperOSappscheduleCommon::sendSMS('cancel',$id);
							HelperOSappscheduleCommon::sendEmail('customer_cancel_order',$id);
							//HelperOSappscheduleCommon::sendEmail('admin_order_cancelled',$id);
							HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$id,$eid);
							if($configClass['integrate_gcalendar'] == 1)
							{
								OSBHelper::removeEventOnGCalendar($id);
							}
							if($configClass['waiting_list'] == 1)
							{
								OSBHelper::sendWaitingNotification($id);
							}
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>" id="ordercancelComplete">
								<div class="<?php echo $mapClass['span12'];?>">
									<h2>
										<?php echo Text::_('OS_ORDER')?> (#<?php echo $id?>) 
										<?php 
										if($refund == 0)
										{
											echo Text::_('OS_HAS_BEEN_CANCELLED');
										}
										else
										{
											echo Text::_('OS_HAS_BEEN_CANCELLED_AND_REFUNDED');
										}
										?>
									</h2>
									<BR />
									<?php 
									self::orderDetailsForm($id);
									?>
								</div>
							</div>
							<?php
						}
					}
					else
					{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>" id="ordercancelFailure">
							<div class="<?php echo $mapClass['span12'];?>">
								<h2>
									<?php echo Text::_('OS_YOU_CANNOT_REQUEST_TO_CANCEL_BOOKING_REQUEST_ANYMORE');?>
								</h2>
							</div>
						</div>
					<?php
					}
				}
				else
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>" id="ordercancelError">
						<div class="<?php echo $mapClass['span12'];?>">
							<h2>
								<?php echo Text::_('OS_OPPS_ERROR');?>
							</h2>
						</div>
					</div>
					<?php
				}
			}
		}
	}
	
	

    public static function checkExtraFields($sid, $eid) {
		// Lấy đối tượng ứng dụng và cơ sở dữ liệu
		$db = Factory::getContainer()->get('db');

		// Tạo truy vấn để kiểm tra số lượng trường extra
		$query = $db->getQuery(true)
					->select('COUNT(id)')
					->from('#__app_sch_fields')
					->where('published = 1')
					->where('field_area = 0')
					->where('field_type IN (1, 2, 5)')
					->where('id IN (SELECT field_id FROM #__app_sch_service_fields WHERE service_id = ' . (int)$sid . ')');

		// Thiết lập truy vấn và thực thi
		$db->setQuery($query);

		// Lấy kết quả
		$count = $db->loadResult();

		// Kiểm tra số lượng trường extra và trả về kết quả
		return $count > 0;
	}

	
	
	/**
	 * Services details
	 *
	 * @param unknown_type $order_id
	 * @param unknown_type $eid
	 */
	static function orderDetails($order_id,$eid, $useLangOrder = true, $isEmail = false, $includeCustomFields = true)
	{
		global $mainframe,$mapClass,$configClass;
		require_once(JPATH_ROOT . '/components/com_osservicesbooking/classes/template.class.php');
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		$order = $db->loadObject();
		$order_lang = $order->order_lang;
		if($useLangOrder && $order_lang != "")
		{
			Factory::getApplication()->getLanguage()->load('com_osservicesbooking', JPATH_ROOT, $order_lang);
		}
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		//check extra fields
		if($includeCustomFields)
		{
			if($isEmail)
			{
				$extraEmailSql = " and show_in_email = '1'";
			}
			$db->setQuery("Select * from #__app_sch_fields where field_area = '1' and published = '1' ".$extraEmailSql." order by ordering");
			$fields = $db->loadObjectList();
			if(count($fields) > 0)
			{
				for($i=0;$i<count($fields);$i++)
				{
					$field = $fields[$i];
					$db->setQuery("Select count(id) from #__app_sch_order_options where order_id = '$order_id' and field_id = '$field->id'");
					$count = $db->loadResult();
					if($field->field_type == 0)
					{
						$db->setQuery("Select fvalue from #__app_sch_field_data where order_id = '$order_id' and fid = '$field->id'");
						$fvalue = $db->loadResult();
						if($fvalue != "")
						{
							echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang);?>:<?php echo $fvalue;?><BR /><?php
						}
					}
					elseif($field->field_type == 3)
					{
						$db->setQuery("Select fvalue from #__app_sch_field_data where order_id = '$order_id' and fid = '$field->id'");
						$fvalue = $db->loadResult();
						if($fvalue != "")
						{
							if(file_exists(JPATH_ROOT.'/images/osservicesbooking/fields/'.$fvalue))
							{
								echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang);?>:
								<img src="<?php echo Uri::root();?>/images/osservicesbooking/fields/<?php echo $fvalue;?>" width="120" />
								<BR /><BR /><?php
							}
						}
					}	
					if($count > 0)
					{
						if($field->field_type == 1)
						{
							$db->setQuery("Select option_id from #__app_sch_order_options where order_id = '$order_id' and field_id = '$field->id'");
							$option_id = $db->loadResult();
							$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
							$optionvalue = $db->loadObject();
							echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang).": ";
							$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order_lang); //$optionvalue->field_option;
							//if($optionvalue->additional_price > 0){
							if(($optionvalue->additional_price > 0) || ($optionvalue->additional_price < 0))
							{
								$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
							}
							echo $field_data;
							?>
							<BR />
							<?php
						}
						elseif($field->field_type == 2)
						{
							$db->setQuery("Select option_id from #__app_sch_order_options where order_id = '$order_id' and field_id = '$field->id'");
							$option_ids = $db->loadObjectList();
							$fieldArr = [];
							for($j=0;$j<count($option_ids);$j++)
							{
								$oid = $option_ids[$j];
								$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
								$optionvalue = $db->loadObject();
								//$field_data = $optionvalue->field_option;
								$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order_lang);
								//if($optionvalue->additional_price > 0){
								if($optionvalue->additional_price > 0 || $optionvalue->additional_price < 0)
								{
									$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
								}
								$fieldArr[] = $field_data;
							}
							echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang);?>:
							<?php
							echo implode(", ",$fieldArr);
							?>
							<BR />
							<?php
						}
					}
				}
			}
		}
		
		$query = $db->getQuery(true)
					->select('a.*, b.id AS bid, b.start_time, b.end_time, b.booking_date, b.additional_information, b.zoom_url, c.id AS eid, c.employee_name, b.nslots')
					->from('#__app_sch_services AS a')
					->innerJoin('#__app_sch_order_items AS b ON b.sid = a.id')
					->innerJoin('#__app_sch_employee AS c ON c.id = b.eid')
					->where('b.order_id = ' . (int)$order_id);

		if ($eid > 0) {
			$query->where('b.eid = ' . (int)$eid);
		}

		$query->order('b.booking_date, b.start_time');

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		if(count($rows) > 0)
		{
			if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/orderitems.php')))
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
			}
			else
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
			}
			$tpl->set('mainframe',$mainframe);
			$tpl->set('rows',$rows);
			$tpl->set('mapClass',$mapClass);
			$tpl->set('configClass',$configClass);
			$tpl->set('db',$db);
			$tpl->set('isEmail',$isEmail);

			$body = $tpl->fetch("orderitems.php");
			echo $body;
			
            if($configClass['use_qrcode'])
			{
                if(!file_exists(JPATH_ROOT.'/media/com_osservicesbooking/qrcodes/'.$order_id.'.png'))
				{
                    OSBHelper::generateQrcode($order_id);
                }
                $imgTag = '<img src="'.Uri::root().'media/com_osservicesbooking/qrcodes/'.$order_id.'.png" border="0" />';
                echo "<BR />";
                echo $imgTag;
            }
		}
	}
	
	/**
	 * Services details
	 *
	 * @param unknown_type $order_id
	 * @param unknown_type $eid
	 */
	public static function orderItemDetails($order_id,$order_item_id, $isEmail = false)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
        $order = $db->loadObject();
		//check extra fields
		$query = $db->getQuery(true)
            ->select('*')
            ->from('#__app_sch_fields')
            ->where('field_area = 1')
            ->where('published = 1');

		// Kiểm tra nếu là email và thêm điều kiện vào truy vấn
		if ($isEmail) {
			$query->where('show_in_email = 1');
		}

		// Thêm sắp xếp theo trường ordering
		$query->order('ordering');

		// Thiết lập và thực thi truy vấn
		$db->setQuery($query);
		$fields = $db->loadObjectList();

		if(count($fields) > 0)
		{
			for($i=0;$i<count($fields);$i++)
			{
				$field = $fields[$i];
				$db->setQuery("Select count(id) from #__app_sch_order_options where order_id = '$order_id' and field_id = '$field->id'");
				$count = $db->loadResult();
				if($count > 0)
				{
					if($field->field_type == 1)
					{
						// Lấy option_id từ bảng #__app_sch_order_options
						$query->clear()
									->select('option_id')
									->from('#__app_sch_order_options')
									->where('order_id = ' . (int)$order_id)
									->where('field_id = ' . (int)$field->id);

						$db->setQuery($query);
						$option_id = $db->loadResult();

						// Lấy thông tin từ bảng #__app_sch_field_options với option_id
						$query->clear()->select('*')
									->from('#__app_sch_field_options')
									->where('id = ' . (int)$option_id);

						$db->setQuery($query);
						$optionvalue = $db->loadObject();

						?>
						<?php echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);//$field->field_label;?>:
						<?php
						$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang); //$optionvalue->field_option;
						if(($optionvalue->additional_price > 0) || ($optionvalue->additional_price < 0)){
							$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
						}
						echo $field_data;
						?>
						<BR />
						<?php
					}
					elseif($field->field_type == 2)
					{
						$query->clear()->select('option_id')
									->from('#__app_sch_order_options')
									->where('order_id = ' . (int)$order_id)
									->where('field_id = ' . (int)$field->id);

						$db->setQuery($query);
						$option_ids = $db->loadObjectList();

						$fieldArr = [];
						for($j=0;$j<count($option_ids);$j++)
						{
							$oid = $option_ids[$j];
							// Sử dụng Query Builder để tạo truy vấn an toàn
							$query->clear()->select('*')
								->from($db->quoteName('#__app_sch_field_options'))
								->where($db->quoteName('id') . ' = ' . $db->quote($oid->option_id));

							$db->setQuery($query);
							$optionvalue = $db->loadObject();
							$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang); //$optionvalue->field_option;
							if(($optionvalue->additional_price > 0) || ($optionvalue->additional_price < 0)){
								$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
							}
							$fieldArr[] = $field_data;
						}
						echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);//$field->field_label;?>:
						<?php
						echo implode(", ",$fieldArr);
						?>
						<BR />
					<?php
					}
				}
			}
		}
		
		$query = $db->getQuery(true)
            ->select('a.*, b.id AS bid, b.start_time, b.end_time, b.booking_date, b.additional_information, b.zoom_url, c.id AS eid, c.employee_name')
            ->from('#__app_sch_services AS a')
            ->innerJoin('#__app_sch_order_items AS b ON b.sid = a.id')
            ->innerJoin('#__app_sch_employee AS c ON c.id = b.eid')
            ->where('b.id = ' . (int)$order_item_id); // Sử dụng ép kiểu (int) để bảo vệ khỏi SQL Injection

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		if(count($rows) > 0 && $rows[0]->start_time != "" && $rows[0]->end_time != "")
		{
			?>
			<table  width="100%">
				<tr>
					<td width="25%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
						<?php echo Text::_('OS_SERVICE_NAME')?>
					</td>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
						<?php echo Text::_('OS_BOOKING_DATE')?>
					</td>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
						<?php echo Text::_('OS_START_TIME')?>
					</td>
					<?php
					if($configClass['show_end_time'] == 1)
					{	
					?>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
						<?php echo Text::_('OS_END_TIME')?>
					</td>
					<?php
						
					}
					?>
					<td width="55%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
						<?php echo Text::_('OS_ADDITIONAL_INFORMATION')?>
					</td>
				</tr>
			<?php
			for($i1=0;$i1<count($rows);$i1++)
			{
				$config = new JConfig();
				$offset = $config->offset;
				date_default_timezone_set($offset);
				$row = $rows[$i1];
				?>
				<tr>
					<td width="25%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;">
						<strong><?php echo $row->service_name;?></strong>
					</td>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;">
						<?php
							//echo intval(date("d",$row->start_time))."/".intval(date("m",$row->start_time))."/".intval(date("Y",$row->start_time));
							//echo date($configClass['date_format'],$row->start_time);
							echo OSBHelper::showDate($row->start_time);
							date_default_timezone_set($offset);
						?>
					</td>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;">
						<?php
							//echo date("H:i",$row->start_time);
							echo date($configClass['time_format'],$row->start_time);
						?>
					</td>
					<?php
					if($configClass['show_end_time'] == 1)
					{	
					?>
					<td width="10%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;">
						<?php
							//echo date("H:i",$row->end_time);
							echo date($configClass['time_format'],$row->end_time);
						?>
					</td>
					<?php } ?>
					<td width="55%" align="left" style="color:gray;border-bottom:1px dotted #D0C5C5 !important;">
						<?php
							echo Text::_('OS_EMPLOYEE').": <strong>".$row->employee_name."</strong>";
						?>
						<BR />
						<?php
							$query->clear()->select('a.*')
										->from('#__app_sch_venues AS a')
										->innerJoin('#__app_sch_employee_service AS b ON b.vid = a.id')
										->where('b.employee_id = ' . (int)$row->eid)
										->where('b.service_id = ' . (int)$row->bid);

							$db->setQuery($query);
							$venue = $db->loadObject();

							if($venue->address != ""){
								echo Text::_('OS_VENUE').": <strong>".$venue->address."</strong>";
								echo "<BR />";
							}
							if($isEmail)
							{
								$extraEmailSql = " show_in_email = '1'";
							}
							// Bắt đầu xây dựng truy vấn
							$query->clear()->select('*')
										->from('#__app_sch_fields')
										->where('field_area = 0')
										->where('published = 1');

							// Kiểm tra nếu có $extraEmailSql và thêm điều kiện vào truy vấn
							if (isset($extraEmailSql)) {
								$query->where($extraEmailSql);
							}

							// Thêm sắp xếp theo trường ordering
							$query->order('ordering');

							// Thiết lập và thực thi truy vấn
							$db->setQuery($query);
							$fields = $db->loadObjectList();

							if(count($fields) > 0)
							{
								for($i=0;$i<count($fields);$i++)
								{
									$field = $fields[$i];
									$db->setQuery("Select count(id) from #__app_sch_order_field_options where order_item_id = '$row->bid' and field_id = '$field->id'");
									$count = $db->loadResult();
									if($count > 0)
									{
										if($field->field_type == 1)
										{
											$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$row->bid' and field_id = '$field->id'");
											$option_id = $db->loadResult();
											$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
											$optionvalue = $db->loadObject();
											echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);//$field->field_label;?>:
											<?php
											$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang);//$optionvalue->field_option;
											if(($optionvalue->additional_price > 0) || ($optionvalue->additional_price < 0)){
												$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
											}
											echo $field_data;
											echo "<BR />";
										}
										elseif($field->field_type == 2)
										{
											$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$row->bid' and field_id = '$field->id'");
											$option_ids = $db->loadObjectList();
											$fieldArr = [];
											for($j=0;$j<count($option_ids);$j++)
											{
												$oid = $option_ids[$j];
												$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
												$optionvalue = $db->loadObject();
												$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang); //$optionvalue->field_option;
												if($optionvalue->additional_price > 0 || $optionvalue->additional_price < 0)
												{
													$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
												}
												$fieldArr[] = $field_data;
											}
											echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);//$field->field_label;?>:
											<?php
											echo implode(", ",$fieldArr);
											echo "<BR />";
										}
									}
								}
							}
						?>
						<BR />
						<?php
						if(OSBHelper::isZoomEnabled() && $row->zoom_url != "")
						{
							echo Text::_('OS_ZOOM_MEETING').": <a href='$row->zoom_url' target='_blank'>".$row->zoom_url."</a>";
						}
						?>
					</td>
				</tr>
				<?php
			}
			?>
			</table>
			<?php	
		}
	}
	
	/**
	 * Show payment failure information
	 *
	 */
	static function failure(){
		global $mainframe,$mapClass,$configClass,$jinput;
		$reason =  isset($_SESSION['reason']) ? $_SESSION['reason'] : '';
		if (!$reason) {
			$reason = $jinput->get('failReason', '','string') ;
		}
		HTML_OsAppscheduleDefault::failureHtml($reason);
	}
	
	
	/**
	 * List all orders history 
	 *
	 */
	static function orderHistory()
	{
		global $mainframe,$mapClass;
		$config			= new JConfig();
		$offset			= $config->offset;
		date_default_timezone_set($offset);
		$user			= Factory::getApplication()->getIdentity();
		$db				= Factory::getContainer()->get('db');
		$document		= Factory::getApplication()->getDocument();
		if(intval($user->id) == 0)
		{
			//$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			//$mainframe->redirect(JUri::root());
			OSBHelper::requestLogin();
		}
		$menus          = Factory::getApplication()->getMenu();
		$menu           = $menus->getActive();
		$params         = new Registry() ;
		$heading		= Text::_('OS_MY_ORDERS');
		if (is_object($menu))
		{
	        $params = $menu->getParams();
            if($params->get('page_title') != "")
            {
                $document->setTitle($params->get('page_title'));
            }
            else
            {
                $document->setTitle(Text::_('OS_MY_ORDERS'));
            }

			$heading = $params->get('page_heading','');
		}
		else
		{
            $document->setTitle(Text::_('OS_MY_ORDERS'));
        }		
		$date1				= OSBHelper::getStringValue('date1','');
		$date2				= OSBHelper::getStringValue('date2','');
		$date				= "";
		if($date1 != "")
		{
			$date .= "  b.booking_date >= '$date1'";
		}
		if($date2 != "")
		{
			$date .= "  b.booking_date <= '$date2'";
		}
		$lists['date1']		= $date1;
		$lists['date2']		= $date2;

		// Sử dụng Query Builder để tạo truy vấn an toàn
		$query = $db->getQuery(true)
			->select('DISTINCT a.*')
			->from($db->quoteName('#__app_sch_orders', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_order_items', 'b') . ' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.order_id'))
			->where($db->quoteName('a.user_id') . ' = ' . $db->quote($user->id))
			->order($db->quoteName('a.order_date') . ' DESC');

		// Thêm điều kiện ngày nếu có
		if (!empty($date)) {
			$query->where($date);
		}
//echo $query->__toString();die();
		// Thực thi truy vấn
		$db->setQuery($query);
		$orders = $db->loadObjectList();

		if(count($orders) > 0)
		{
			$lgs = OSBHelper::getLanguages();
			$translatable = Multilanguage::isEnabled() && count($lgs);
			for($i=0;$i<count($orders);$i++)
			{
				$order = $orders[$i];
				$db->setQuery("Select * from #__app_sch_orders where id = '$order->id'");
				$orderdetails = $db->loadObject();
				$order_lang = $orderdetails->order_lang;
				$suffix = "";
				$default_language = OSBHelper::getDefaultLanguage();
				if($order_lang == "")
				{
					$order_lang = $default_language;
				}
				if($translatable)
                {
					if($order_lang != "*" && $default_language != $order_lang)
					{
						$langugeArr = explode("-",$order_lang);
						$suffix = "_".$langugeArr[0];
					}
				}
				//get services information
				$query->clear()->select('a.id, a.service_name')
							->from('#__app_sch_services AS a')
							->innerJoin('#__app_sch_order_items AS b ON a.id = b.sid')
							->where('b.order_id = ' . (int)$order->id); 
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

				// Bắt đầu xây dựng truy vấn
				$query->clear()->select('COUNT(b.id)')
							->from('#__app_sch_order_items AS b')
							->where('b.order_id = ' . (int)$order->id);  // Bảo vệ chống SQL Injection

				// Nếu có điều kiện $date, thêm vào truy vấn
				if (!empty($date)) {
					$query->where($date);  // Thêm điều kiện ngày vào truy vấn
				}

				// Thiết lập và thực thi truy vấn
				$db->setQuery($query);
				$order->countItems = (int) $db->loadResult();

				$order->service = $service;
				
			}
		}
		HTML_OsAppscheduleDefault::listOrdersHistory($orders, $heading, $lists);
	}

	static function customerBalances(){
		global $mainframe,$mapClass,$configClass;
		$user = Factory::getApplication()->getIdentity();
		$db   = Factory::getContainer()->get('db');
		if(intval($user->id) == 0)
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root());
		}
		$document		= Factory::getApplication()->getDocument();
		$menus          = Factory::getApplication()->getMenu();
		$menu           = $menus->getActive();
		$params         = new Registry() ;
		$heading		= Text::_('OS_MY_BALANCES');
		if (is_object($menu))
		{
	        $params = $menu->getParams();
            if($params->get('page_title') != "")
            {
                $document->setTitle($params->get('page_title'));
            }
            else
            {
                $document->setTitle(Text::_('OS_MY_BALANCES'));
            }

			$heading = $params->get('page_heading','');
		}
		else
		{
            $document->setTitle(Text::_('OS_MY_BALANCES'));
        }
		$query = $db->getQuery(true);
		$query->select('*')->from('#__app_sch_user_balance')->where('user_id = "'.$user->id.'"');
		$db->setQuery($query);
		$rows = $db->loadObjectList();
		HTML_OsAppscheduleDefault::listUserBalances($rows, $heading);
	}
	
	/**
	 * Get List of Order
	 *
	 * @param unknown_type $order_id
	 */
	static function getListOrderServices($order_id, $checkin = 0, $date1 = '', $date2 = '')
	{
		$db = Factory::getContainer()->get('db');
		$date = [];

		// Xây dựng điều kiện ngày
		if ($date1 != "") {
			$date[] = "a.booking_date >= " . $db->quote($date1);
		}
		if ($date2 != "") {
			$date[] = "a.booking_date <= " . $db->quote($date2);
		}

		// Xây dựng truy vấn chính
		$query = $db->getQuery(true)
					->select('a.id as order_item_id, a.*, b.id as sid, b.*, c.id as eid, c.employee_name')
					->from('#__app_sch_order_items AS a')
					->innerJoin('#__app_sch_services AS b ON b.id = a.sid')
					->innerJoin('#__app_sch_employee AS c ON c.id = a.eid')
					->where('a.order_id = ' . (int)$order_id); // Bảo vệ chống SQL Injection

		// Thêm các điều kiện ngày vào truy vấn nếu có
		if (count($date)) {
			$query->where(implode(' AND ', $date));
		}

		// Thiết lập và thực thi truy vấn chính
		$db->setQuery($query);
		$rows = $db->loadObjectList();

		// Nếu có dữ liệu, lấy thông tin về venue
		if (count($rows)) {
			foreach ($rows as $row) {
				$query = $db->getQuery(true)
							->select('a.*')
							->from('#__app_sch_venues AS a')
							->innerJoin('#__app_sch_employee_service AS b ON b.vid = a.id')
							->where('b.employee_id = ' . (int)$row->eid)
							->where('b.service_id = ' . (int)$row->sid);

				$db->setQuery($query);
				$row->venue = $db->loadObject();
			}
		}

		// Lấy thông tin đơn hàng
		$query = $db->getQuery(true)
					->select('*')
					->from('#__app_sch_orders')
					->where('id = ' . (int)$order_id); // Bảo vệ chống SQL Injection

		$db->setQuery($query);
		$order = $db->loadObject();

		// Gọi hàm hiển thị kết quả
		HTML_OsAppscheduleDefault::listOrderServices($rows, $order, $checkin);
	}

	
	/**
	 * Remove Order
	 *
	 * @param unknown_type $order_id
	 */
	static function removeOrder($order_id)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$user = Factory::getApplication()->getIdentity();
		if((int) $order_id == 0 || (int)$user->id == 0 )
		{
			throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
		}
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		$order = $db->loadObject();
		if(!$user->authorise('osservicesbooking.orders', 'com_osservicesbooking'))
		{
			if($order->user_id > 0 && $order->user_id <> $user->id)
			{
				throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			}
			elseif($order->user_id == 0)
			{
				throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			}
		}

		$configClass = OSBHelper::loadConfig();
		
		$db->setQuery("Select * from #__app_sch_order_items where order_id = '$order_id'");
		$items = $db->loadObjectList();
		if(count($items) > 0)
		{
			foreach($items as $item)
			{
				$db->setQuery("DELETE FROM #__app_sch_order_field_options WHERE order_item_id = '$item->id'");
				$db->execute();

				if($configClass['apply_rest_time'] == 0)
				{
					$db->setQuery("Delete from #__app_sch_employee_busy_time where related_order_item_id = '$item->id'");	
				}
				else
				{
					$db->setQuery("DELETE FROM #__app_sch_service_availability WHERE order_item_id = '$item->id'");
				}
				$db->execute();
			}
		}

		//send notification email
		HelperOSappscheduleCommon::sendCancelledEmail($order_id);
		HelperOSappscheduleCommon::sendSMS('cancel',$order_id);
		HelperOSappscheduleCommon::sendEmail('customer_cancel_order',$order_id);
		HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$order_id,$eid);
		if($configClass['integrate_gcalendar'] == 1){
			OSBHelper::removeEventOnGCalendar($order_id);
		}
		if($configClass['waiting_list'] == 1){
			OSBHelper::sendWaitingNotification($order_id);
		}
		$db->setQuery("DELETE FROM #__app_sch_orders WHERE id = '$order_id'");
		$db->execute();
		$db->setQuery("DELETE FROM #__app_sch_order_options WHERE order_id = '$order_id'");
		$db->execute();
		$db->setQuery("DELETE FROM #__app_sch_order_items WHERE order_id = '$order_id'");
		$db->execute();
		
		
		$mainframe->redirect(Uri::root()."index.php?option=com_osservicesbooking&task=default_customer&Itemid=".$jinput->getInt('Itemid'));
	}
	
	/**
	 * Show Google Map
	 *
	 */
	static function showMap(){
		global $mainframe,$mapClass,$configClass,$jinput;
		$vid = $jinput->getInt('vid',0);
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
		$venue = $db->loadObject();
		HTML_OsAppscheduleDefault::showMap($venue);
	}

	
	static function listAllEmployees()
	{
		global $mainframe,$mapClass,$configClass;
		$document			= Factory::getApplication()->getDocument();
		$menu				= Factory::getApplication()->getMenu()->getActive();
		$pagetitle			= "";
		$params				= new Registry() ;
        if (is_object($menu)) 
		{
            $params = $menu->getParams();
            if($params->get('page_title') != "")
			{
                $document->setTitle($params->get('page_title'));
            }
			else
			{
                $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_EMPLOYEES'));
            }
            $list_type		= $params->get('list_type',0);
			$introtext		= $params->get('introtext','');
        }
		else
		{
            $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_EMPLOYEES'));
        }
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_employee where published = '1' ".HelperOSappscheduleCommon::returnAccessSql('')." order by employee_name");
		$employees = $db->loadObjectList();

		if(count($employees))
		{
			foreach($employees as $employee)
			{
				$db->setQuery("Select count(a.id) from #__app_sch_employee_service as a inner join #__app_sch_services as b on a.service_id = b.id where a.employee_id = '$employee->id' and b.published = '1'");
				$count = $db->loadResult();
				if($count == 1)
				{
					$db->setQuery("Select a.vid from #__app_sch_employee_service as a inner join #__app_sch_venues as b on a.vid = b.id where a.employee_id = '$employee->id' and b.published = '1'");
					$vid = $db->loadResult();
					$employee->vid = (int)$vid;
				}
			}
		}

		HTML_OsAppscheduleDefault::listEmployees($employees,$params,$list_type,$introtext);
	}

    /**
     * Check in
     */
    static function checkIn(){
		global $jinput;
        $user = Factory::getApplication()->getIdentity();
        if ($user->authorise('osservicesbooking.checkin_management', 'com_osservicesbooking')) 
		{
            //check in for all item
            $id = $jinput->getInt('id',0);
            OsAppscheduleDefault::orderDetailsForm($id,1);
        }
		else
		{
            //throw new Exception(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$session = Factory::getApplication()->getSession();
			$session->set('errorReason', Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			self::redirecterrorform();
        }
    }

	static function addtowaitinglist(){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$sid = $jinput->getInt('sid',0);
		$eid = $jinput->getInt('eid',0);
		$start = $jinput->getInt('start',0);
		$end   = $jinput->getInt('end',0);
		$data = [];
		$data['sid'] = $sid;
		$data['eid'] = $eid;
		$data['start'] = $start;
		$data['end'] = $end;
		HTML_OsAppscheduleDefault::waitingListForm($data);
	}

	static function doaddtowaitinglist(){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$sid = $jinput->getInt('sid',0);
		$eid = $jinput->getInt('eid',0);
		$start = $jinput->getInt('start',0);
		$end   = $jinput->getInt('end',0);
		$email = OSBHelper::getStringValue('email','');
		$query = $db->getQuery(true);
		$query->select("count(id)")->from("#__app_sch_waiting_list")->where("email = '".$email."' and sid = '".$sid."' and eid = '".$eid."' and start_time = '".$start."' and end_time = '".$end."'");
		$db->setQuery($query);
		$count = $db->loadResult();
		if($count == 0){
			$db->setQuery("Insert into #__app_sch_waiting_list (id,sid,eid,start_time,end_time,email) values (NULL,'$sid','$eid','$start','$end','$email')");
			$db->execute();
			$msg = Text::_('OS_TIME_SLOT_HAS_BEEN_ADDED_TO_WAITING_LIST');
		}else{
			$msg = Text::_('OS_YOU_ALREADY_ADDED_THE_TIMESLOT_INTO_WAITING_LIST');
		}
		HTML_OsAppscheduleDefault::waitinglistResult($msg);
	}

	public static function login()
	{
		$app = Factory::getApplication();
		$input = $app->input;
		$session = Factory::getApplication()->getSession();
		
		// Check for a valid token to prevent CSRF attacks
		if (!Session::checkToken()) {
			$app->enqueueMessage(Text::_('JINVALID_TOKEN'), 'error');
			$app->redirect(Route::_('index.php', false));
			return;
		}
		$credentials = array(
			'username' => $input->get('username', '', 'USERNAME'),
			'password' => $input->get('password', '', 'RAW')
		);

		if (empty($credentials['username']) || empty($credentials['password'])) {
			$app->enqueueMessage(Text::_('JGLOBAL_AUTH_EMPTY_PASS_NOT_ALLOWED'), 'error');
			$app->redirect(Route::_('index.php', false));
			return;
		}

		$return = base64_decode($input->get('return', '', 'BASE64'));
    
		// Perform the login action
		$options = array(
			'remember' => $input->getBool('remember', false)
		);

		$result = $app->login($credentials, $options);

		if ($result === true) {
			// Success - show message and redirect
			$app->enqueueMessage(Text::_('OS_LOGIN_SUCCESS'));
			$session->set('login_success', 1);
		} else {
			// Login failed - show error and redirect back to login form
			$app->enqueueMessage(Text::_('OS_LOGIN_FAILED'), 'error');
			$session->set('login_success', 0);
		}
		if ($return) {
			$app->redirect($return);
		} else {
			$app->redirect(Route::_('index.php', false));
		}
	}

	static function unsubwaitinglist(){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$id = $jinput->getInt('id',0);
		$code = $jinput->get('code','','string');
		if($code != ""){
			if($code == md5($id)){
				$db->setQuery("Delete from #__app_sch_waiting_list where id = '$id'");
				$db->execute();
				$mainframe->enqueueMessage(Text::_('OS_YOUR_WAITING_LIST_REQUEST_HAS_BEEN_REMOVED'));
				$mainframe->redirect(Uri::root());
			}
		}
		$mainframe->redirect(Uri::root());
	}


    //for testing

    static function testSMS(){
		global $mainframe,$mapClass,$configClass;
		if ($configClass['enable_clickatell'] == 1)
		{ //enable Clickatell sms
			if (($configClass['clickatell_username'] != "") && ($configClass['clickatell_password'] != "") && ($configClass['clickatell_api'] != ""))
			{
				$smscontent = "test by dev";
				$sms_phone  = "84976381495";
				if (($smscontent != "") && ($sms_phone != ""))
				{
					$sms_phone = str_replace("-", "", $sms_phone);
					$sms_phone = str_replace("+", "", $sms_phone);
					$sms_phone = str_replace(" ", "", $sms_phone);
					$to = $sms_phone;
					if((int)$configClass['clickatell_register'] == 0)
					{
						$baseurl = "https://api.clickatell.com";
						$url = $baseurl . "/http/sendmsg?api_id=" . $configClass['clickatell_api'] . "&password=" . $configClass['clickatell_password'] . "&user=" . $configClass['clickatell_username'];
						$url .= "&to=" . $to;
						if ($configClass['clickatell_senderid'] != "")
						{
							$sender = "&from=" . $configClass['clickatell_senderid'];
						}
						else
						{
							$sender = "";
						}
						$url .= $sender;
						if ($configClass['clickatell_enable_unicode'] == "0")
						{
							$url .= "&concat=3&text=" . $smscontent;
						}
						else
						{
							$url .= "&unicode=1&concat=3&text=" . HelperOSappscheduleCommon::utf16urlencode($smscontent);
						}
						//do sendmsg call
						$ret = file($url);
						$send = explode(":", $ret[0]);
						if ($send[0] == "ID")
						{
							$returnCode = $send[1];
						}
						else
						{
							$returnCode = $send[1];
						}
					}
					else
					{
						$message				= [];
						
						$message['to']			= $sms_phone;
						
						$return = self::sendClickAtellNewVersion(['to' => [$sms_phone], 'content' => $smscontent]);
						
					}
				}//sms content and sms phone is not empty
			}//config ready end
		}//end ClickAtell
	}

	public static function sendClickAtellNewVersion($message)
	{
		global $configClass;

		$headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: ' . $configClass['clickatell_api']
        ];

		$endpoint = 'https://platform.clickatell.com/messages';

        $curlInfo = curl_version();

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_USERAGENT, 'ClickatellV2/1.0' . ' curl/' . $curlInfo['version'] . ' PHP/' . phpversion());

        // Specify the raw post data
        if ($message) {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
        }

        $result = curl_exec($ch);
		print_r($result);die();
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);


		if (!in_array($httpCode, array(200, 201, 202))) 
		{
            // Decode JSON if possible, if this can't be decoded...something fatal went wrong
            // and we will just return the entire body as an exception.
            if ($error = json_decode($result, true)) {
                $error = $error['error'];
            } else {
                $error = $result;
            }

			return '';
        }
		else
		{
			return json_decode($result, true);
		}
	}
	
}
?>
