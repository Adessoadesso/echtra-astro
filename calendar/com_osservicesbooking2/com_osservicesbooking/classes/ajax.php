<?php
/*------------------------------------------------------------------------
# ajax.php - Ossolution Services Booking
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
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Updater\Updater;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;


class OsAppscheduleAjax
{
	/**
	 * Ajax default static function
	 *
	 * @param unknown_type $option
	 * @param unknown_type $task
	 */
	static function display($option,$task)
	{
		global $jinput;
		switch ($task)
		{
			case "ajax_checkcouponcode":
				OsAppscheduleAjax::checkCouponCode();
			break;
			case "ajax_addtocart":
				OsAppscheduleAjax::addToCart($option);
			break;
			case "ajax_reselect":
				OsAppscheduleAjax::reselect($option);
			break;
			case "ajax_showinfor":
				OsAppscheduleAjax::showInforForm($option);
			break;
			case "ajax_captcha":
				OsAppscheduleAjax::captcha($option);
			break;
			case "ajax_confirminfo":
				OsAppscheduleAjax::confirmInforForm($option);
			break;
			case "ajax_loadServices":
				$year 				= $jinput->getInt('year',0);
				$month 				= $jinput->getInt('month',0);
				$day 				= $jinput->getInt('day',0);
				$category_id		= $jinput->getInt('category_id',0);
				$employee_id  		= $jinput->getInt('employee_id',0);
				$vid				= $jinput->getInt('vid',0);
				$eid				= $jinput->getInt('eid',0);
				$sid				= $jinput->getInt('sid',0);
				$count_services		= $jinput->getInt('count_services',0);
				OsAppscheduleAjax::prepareLoadServices($option,$year,$month,$day,$category_id,$employee_id,$vid,$sid,$eid,$count_services);
			break;
			case "ajax_selectEmployee":
				OsAppscheduleAjax::selectEmployee($option);
			break;
			case "ajax_removeItem":
				OsAppscheduleAjax::removeItem($option);
			break;
			case "ajax_removeAllItem":
				OsAppscheduleAjax::removeAllItem($option);
			break;
			case "ajax_updatenslots":
				OsAppscheduleAjax::updatenSlots($option);
			break;
			case "ajax_removetemptimeslot":
				OsAppscheduleAjax::removeTemporarityTimeSlot($option);
			break;
			case "ajax_removerestdayAjax":
				OsAppscheduleAjax::removerestdayAjax();
			break;
			case "ajax_addrestdayAjax":
				OsAppscheduleAjax::addrestdayAjax();
			break;
			case "ajax_removeOrderItem":
				OsAppscheduleAjax::removeOrderItem();
			break;
			case "ajax_removeOrderItemAjax":
				OsAppscheduleAjax::removeOrderItemAjax();
			break;
			case "ajax_removeOrderItemAjaxCalendar":
				OsAppscheduleAjax::removeOrderItemAjaxCalendar();
			break;
			case "ajax_changeTimeSlotDate":
				OsAppscheduleAjax::changeTimeSlotDate();
			break;
            case "ajax_loadCalendatDetails":
                OsAppscheduleAjax::loadCalendatDetails();
            break;
			case "ajax_checkingVersion":
				OsAppscheduleAjax::checkingVersion();
			break;
            case "ajax_changeCheckinOrderItemAjax":
                OsAppscheduleAjax::changeCheckinOrderItem();
            break;
			case "ajax_getprofiledata":
				 OsAppscheduleAjax::getprofiledata();
			break;
			case "ajax_getprofileemployee":
				OsAppscheduleAjax::getprofileemployee();
			break;
			case "ajax_generateSearchmodule":
				OsAppscheduleAjax::generateSearchmodule();
			break;
			case "ajax_showCalendarView":
				global $jinput;
				$id			= $jinput->getInt('id',0);
				$vid		= $jinput->getInt('vid',0);
				$month		= $jinput->getInt('month',date("m",time()));
				$year		= $jinput->getInt('year',date("Y",time()));
				OsAppscheduleAjax::showCalendarView($id, $vid, $month, $year);
				exit();
			break;
			case "ajax_showEmployeeTimeslots":
				$sid		= $jinput->getInt('sid',0);
				$eid		= $jinput->getInt('eid',0);
				$date		= $jinput->getString('date','');
				$vid		= $jinput->getInt('venue_id',0);
				OsAppscheduleAjax::showEmployeeTimeslots($sid,$vid,$eid,$date);
			break;
			case "ajax_retrieveStates":
				OsAppscheduleAjax::retrieveStates();
			break;
			case "ajax_selectcustomfield":
				OsAppscheduleAjax::ajax_selectcustomfield();
			break;
			case "ajax_checkboxcustomfield":
				OsAppscheduleAjax::ajax_checkboxcustomfield();
			break;
			case "ajax_sendTestSMS":
				OsAppscheduleAjax::sendTestSMS();
			break;
			case "ajax_validateusername":
				OsAppscheduleAjax::validateUsername();
			break;
			case "ajax_validateemail":
				OsAppscheduleAjax::validateEmail();
			break;
			case "ajax_findemployees":
				OsAppscheduleAjax::findemployees();
			break;
			case "ajax_findemployeesmultiple":
				OsAppscheduleAjax::findemployeesmultiple();
			break;
		}
	}

	public static function validateUsername()
	{
		global $jinput;
		$db         = Factory::getContainer()->get('db');
		$query      = $db->getQuery(true);
		$username   = $jinput->get('fieldValue', '', 'string');
		$validateId = $jinput->get('fieldId', 'usenname', 'string');
		$query->select('COUNT(*)')
			->from('#__users')
			->where('username="' . $username . '"');
		$db->setQuery($query);
		$total        = $db->loadResult();
		$arrayToJs    = [];
		$arrayToJs[0] = $validateId;
		if ($total)
		{
			$arrayToJs[1] = false;
		}
		else
		{
			$arrayToJs[1] = true;
		}
		echo json_encode($arrayToJs);
		Factory::getApplication()->close();
	}

	/**
	 * Validate email which users entered on order form to make sure it is valid
	 */
	public static function validateEmail()
	{
		global $jinput;
		$db         = Factory::getContainer()->get('db');
		$query      = $db->getQuery(true);
		$email      = $jinput->get('fieldValue', '', 'string');
		$validateId = $jinput->get('fieldId', 'order_email', 'string');
		$query->select('COUNT(*)')
			->from('#__users')
			->where('email="' . $email . '"');
		$db->setQuery($query);
		$total        = $db->loadResult();
		$arrayToJs    = [];
		$arrayToJs[0] = $validateId;
		if (!$total)
		{
			$arrayToJs[1] = true;
		}
		else
		{
			$arrayToJs[1] = false;
		}
		echo json_encode($arrayToJs);
		Factory::getApplication()->close();
	}

	static function ajax_checkboxcustomfield()
	{
		global $mainframe, $jinput;
		$session		= Factory::getApplication()->getSession();
		$unique_cookie  = OSBHelper::getUniqueCookie();
		$db				= Factory::getContainer()->get('db');
		$field_id		= $jinput->getInt('field_id', 0);
		$selected_options = $jinput->get('selected_options', [], 'array');
		$query = $db->getQuery(true)
			->delete($db->quoteName("#__app_sch_temp_fields"))
			->where($db->quoteName("unique_cookie") . " = " . $db->quote($unique_cookie))
			->where($db->quoteName("field_id") . " = " . $db->quote($field_id));

		$db->setQuery($query);
		$db->execute();

		if(count($selected_options) > 0)
		{
			foreach($selected_options as $selected_option)
			{
				$query->clear()
					->insert($db->quoteName("#__app_sch_temp_fields"))
					->columns([$db->quoteName("unique_cookie"), $db->quoteName("field_id"), $db->quoteName("option_id")])
					->values(
						implode(",", [
							$db->quote($unique_cookie),
							$db->quote($field_id),
							$db->quote($selected_option)
						])
					);

				$db->setQuery($query);
				$db->execute();
			}
		}

		echo OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem());
		exit();
	}

	static function ajax_selectcustomfield()
	{
		global $mainframe, $jinput;
		$session		= Factory::getApplication()->getSession();
		$unique_cookie 	= OSBHelper::getUniqueCookie();
		$db				= Factory::getContainer()->get('db');
		$field_id		= $jinput->getInt('field_id', 0);
		$selected_option = $jinput->getInt('selected_option', '');
		$query = $db->getQuery(true)
			->delete($db->quoteName("#__app_sch_temp_fields"))
			->where($db->quoteName("unique_cookie") . " = " . $db->quote($unique_cookie))
			->where($db->quoteName("field_id") . " = " . $db->quote($field_id));

		$db->setQuery($query);
		$db->execute();


		if($selected_option > 0)
		{

			$query->clear()
				->insert($db->quoteName("#__app_sch_temp_fields"))
				->columns([$db->quoteName("unique_cookie"), $db->quoteName("field_id"), $db->quoteName("option_id")])
				->values(
					implode(",", [
						$db->quote($unique_cookie),
						$db->quote($field_id),
						$db->quote($selected_option)
					])
				);

			$db->setQuery($query);
			$db->execute();

		}

		echo OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem());
		exit();
	}

	static function retrieveStates()
	{
		$app = Factory::getApplication();
		$db = Factory::getContainer()->get('db');
		$jinput = $app->input;
		
		global $configClass, $profile;
		
		$country = $jinput->getString('country', '');
		$default_country = $configClass['default_country'];
		$countryId = null;

		// Nếu country không được chọn, lấy default_country_id
		if (empty($country) && !empty($default_country)) {
			$query = $db->getQuery(true)
				->select($db->quoteName('id'))
				->from($db->quoteName('#__app_sch_countries'))
				->where($db->quoteName('country_name') . ' = ' . $db->quote($default_country));
			$db->setQuery($query);
			$countryId = $db->loadResult();
		} elseif (!empty($country)) {
			$query = $db->getQuery(true)
				->select($db->quoteName('id'))
				->from($db->quoteName('#__app_sch_countries'))
				->where($db->quoteName('country_name') . ' = ' . $db->quote($country));
			$db->setQuery($query);
			$countryId = $db->loadResult();
		}


		$query = $db->getQuery(true)
			->select([
				$db->quoteName('state_name') . ' AS value',
				$db->quoteName('state_name') . ' AS text'
			])
			->from($db->quoteName('#__app_sch_states'))
			->where($db->quoteName('published') . ' = 1');

		if (!empty($countryId)) {
			$query->where($db->quoteName('country_id') . ' = ' . (int) $countryId);
		}

		$query->order($db->quoteName('state_name'));

		$db->setQuery($query);
		$states = $db->loadObjectList();

		// Tạo danh sách tùy chọn
		$optionArr = [HTMLHelper::_('select.option', '', Text::_('OS_SELECT_STATE'))];

		if (!empty($states)) {
			$optionArr = array_merge($optionArr, $states);
		} else {
			$optionArr[] = HTMLHelper::_('select.option', 'N/A', Text::_('N/A'));
		}

		echo HTMLHelper::_('select.genericlist', $optionArr, 'order_state', 'class="' . $mapClass['input-large'] . ' form-select"', 'value', 'text', $profile->order_state);
		exit();
	}

	static function showEmployeeTimeslots($sid,$vid,$eid,$date)
	{
		global $mainframe,$mapClass,$configClass;
		$date						= explode("-",$date);
		$date1						= $date[2]."-".$date[1]."-".$date[0];
		$date						= explode("-",$date1);
		$db							= Factory::getContainer()->get('db');
		$query						= $db->getQuery(true);
		$config						= new JConfig();
		$offset						= $config->offset;
		date_default_timezone_set($offset);
		$session					= Factory::getApplication()->getSession();
		$realtime					= HelperOSappscheduleCommon::getRealTime();

		$current_hour				= date("H",$realtime);
		$current_min				= date("i",$realtime);
		$realtime_this_day			= $current_hour*3600 + $current_min*60;
		$remain_time				= 24*3600 - $realtime_this_day;
		if($sid	> 0)
		{
			$query->clear()
				->select('*')
				->from($db->quoteName('#__app_sch_services'))
				->where($db->quoteName('id') . ' = ' . (int) $sid);

			$db->setQuery($query);
			$service = $db->loadObject();
			$service_name = $service->service_name;
		}
		if($eid	> 0)
		{
			$query->clear()
				->select($db->quoteName('employee_name'))
				->from($db->quoteName('#__app_sch_employee'))
				->where($db->quoteName('id') . ' = ' . (int) $eid);

			$db->setQuery($query);
		}
		if($vid > 0)
		{
			$query->clear()
				->select('*')
				->from($db->quoteName('#__app_sch_venues'))
				->where($db->quoteName('id') . ' = ' . (int) $vid);

			$db->setQuery($query);
			$venue = $db->loadObject();
			$disable_booking_before		= $venue->disable_booking_before;
			$number_date_before			= $venue->number_date_before;
			$number_hour_before			= $venue->number_hour_before;
			$disable_date_before		= $venue->disable_date_before;
			if($disable_booking_before == 1)
			{
				$disable_time			= strtotime(date("Y",$realtime)."-".date("m",$realtime)."-".date("d",$realtime)." 23:59:59");
			}
			elseif($disable_booking_before == 2)
			{
				$disable_time			= $realtime + ($number_date_before-1)*24*3600 + $remain_time;
			}
			elseif($disable_booking_before  == 3)
			{
				$disable_time			= strtotime($disable_date_before);
			}
			elseif($disable_booking_before == 4)
			{
				$disable_time			= $realtime + $number_hour_before*3600;
			}
			$disable_booking_after		= $venue->disable_booking_after;
			$number_date_after			= $venue->number_date_after;
			$disable_date_after			= $venue->disable_date_after ;
			if($disable_booking_after == 2)
			{
				$disable_time_after		= $realtime + $number_date_after*24*3600;
			}
			elseif($disable_booking_after  == 3)
			{
				$disable_time_after		= strtotime($disable_date_after);
			}
		}
		else
		{
			$disable_booking_after		= 1;
			$disable_booking_before		= 1;
		}

		$dateformat = $date[2]."-".$date[1]."-".$date[0];
		$query->clear()
			->select('a.*')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON a.order_id = b.id')
			->where($db->quoteName('a.eid') . ' = ' . (int) $eid)
			->where($db->quoteName('a.booking_date') . ' = ' . $db->quote($dateformat))
			->where($db->quoteName('b.order_status') . ' IN ("P", "S")');

		if ($configClass['multiple_work'] == 1) {
			$query->where($db->quoteName('a.sid') . ' = ' . (int) $sid);
		}

		$db->setQuery($query);

		$employees = $db->loadObjectList();
		$tempEmployee = [];
		if(count($employees) > 0)
		{
			for($i=0;$i<count($employees);$i++)
			{
				$employee = $employees[$i];
				$count = count($tempEmployee);
				$tmp							  = new stdClass();					
				$tmp->start_time				  = $employees[$i]->start_time;
				$tmp->end_time					  = $employees[$i]->end_time;
				$tmp->show					      = 1;
				$tempEmployee[$count]			  = $tmp;
			}
		}

		$sid = (int) $sid;
		$eid = (int) $eid;
		$dateformat = $db->quote($dateformat);
		$unique_cookie = $db->quote($session->get('unique_cookie'));

		// Lấy danh sách breaktime tùy chỉnh
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_custom_breaktime'))
			->where($db->quoteName('sid') . ' = ' . $sid)
			->where($db->quoteName('eid') . ' = ' . $eid)
			->where($db->quoteName('bdate') . ' = ' . $dateformat);
		$db->setQuery($query);
		$customs = $db->loadObjectList();

		foreach ($customs as $custom) {
			$tempEmployee[] = (object) [
				'start_time' => strtotime("$dateformat $custom->bstart"),
				'end_time'   => strtotime("$dateformat $custom->bend"),
				'show'       => 0
			];
		}

		// Lấy danh sách dịch vụ không khả dụng
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_service_availability'))
			->where($db->quoteName('sid') . ' = ' . $sid)
			->where($db->quoteName('avail_date') . ' = ' . $dateformat);
		$db->setQuery($query);
		$unavailable_values = $db->loadObjectList();

		foreach ($unavailable_values as $employee) {
			$start_time = ($employee->full_day) ? strtotime("$dateformat 00:00:01") : strtotime("$dateformat $employee->start_time");
			$end_time   = ($employee->full_day) ? strtotime("$dateformat 23:59:59") : strtotime("$dateformat $employee->end_time");

			$tempEmployee[] = (object) [
				'start_time' => $start_time,
				'end_time'   => $end_time,
				'show'       => 0
			];
		}

		// Kiểm tra đơn hàng tạm thời
		$query->clear()
			->select('id')
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('unique_cookie') . ' = ' . $unique_cookie);
		$db->setQuery($query);
		$order_id = $db->loadResult();

		if ($order_id) {
			$query->clear()
				->select('*')
				->from($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
				->where($db->quoteName('sid') . ' = ' . $sid)
				->where($db->quoteName('eid') . ' = ' . $eid)
				->where($db->quoteName('booking_date') . ' = ' . $dateformat);
			$db->setQuery($query);
			$temp_orders = $db->loadObjectList();

			foreach ($temp_orders as $item) {
				$tempEmployee[] = (object) [
					'start_time' => $item->start_time,
					'end_time'   => $item->end_time,
					'show'       => 1
				];
			}
		}

		// Lấy breaktime theo ngày trong tuần
		$breakTime = [];
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee_service_breaktime'))
			->where($db->quoteName('sid') . ' = ' . $sid)
			->where($db->quoteName('eid') . ' = ' . $eid)
			->where($db->quoteName('date_in_week') . ' = ' . date("N", strtotime($dateformat)));
		$db->setQuery($query);
		$breaks = $db->loadObjectList();

		foreach ($breaks as $break) {
			$start_time = strtotime("$dateformat $break->break_from");
			$end_time   = strtotime("$dateformat $break->break_to");

			$tempEmployee[] = (object) [
				'start_time' => $start_time,
				'end_time'   => $end_time,
				'show'       => 0
			];

			$breakTime[] = (object) [
				'start_time' => $start_time,
				'end_time'   => $end_time
			];
		}


		
		$service_length  = $service->service_total;
		$service_total   = $service->service_total;
		$service_total_int = $service_total*60;

		$time = HelperOSappscheduleCalendar::getAvailableTime('com_osservicesbooking',$date);
		$starttimetoday  = strtotime($date[2]."-".$date[1]."-".$date[0]." ".$time->start_time);
		$endtimetoday    = strtotime($date[2]."-".$date[1]."-".$date[0]." ".$time->end_time);
		$cannotbookstart = $endtimetoday - $service_total_int;

		$step_in_minutes = $service->step_in_minutes;
		if($step_in_minutes == 0){
			$amount	 = $configClass['step_format']*60;
		}elseif($step_in_minutes == 1){
			$amount  = $service_total_int;
		}else{
			$amount  = $step_in_minutes*60;
		}

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee'))
			->where($db->quoteName('id') . ' = ' . (int) $eid);

		$db->setQuery($query);
		$employeeDetails = $db->loadObject();

		// Lấy giá phụ thu dịch vụ của nhân viên
		$query->clear()
			->select($db->quoteName('additional_price'))
			->from($db->quoteName('#__app_sch_employee_service'))
			->where([
				$db->quoteName('employee_id') . ' = ' . (int) $eid,
				$db->quoteName('service_id') . ' = ' . (int) $sid
			]);

		$db->setQuery($query);
		$additional_price = $db->loadResult();

		$week_date = date("N", strtotime($dateformat));

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee_extra_cost'))
			->where([
				$db->quoteName('eid') . ' = ' . (int) $eid,
				'(' . $db->quoteName('week_date') . ' = ' . (int) $week_date . ' OR ' . $db->quoteName('week_date') . ' = 0)'
			]);

		$db->setQuery($query);
		$extras = $db->loadObjectList();

		$show_no_timeslot_text = 1;

		?>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<strong>
					<?php 
					echo Text::_('OS_SERVICE');
					echo " ";
					echo $service_name;
					echo " - ";
					echo $employee_name;
					?>
				</strong>
			</div>
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<?php
				if($configClass['booking_theme'] == 0){
				?>
					<div style="max-height:300px;overflow-y:scroll;">
				<?php
				}else{
				?>
					<div>
				<?php
				}
				$db->setQuery("Select * from #__app_sch_services where id = '$sid'");
				$service_details = $db->loadObject();
				if($configClass['booking_more_than_one'] == 0){
					$ableBook = 1;
				}elseif(($configClass['booking_more_than_one'] == 1) && (!OSBHelper::isAreadyBooked($starttimetoday,0))) {
					$ableBook = 1;
				}else {
					$ableBook = 0;
				}
				if($ableBook == 1){
					if($service_details->service_time_type == 0){
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
					<?php
					$j = 0;
					for($inctime = $starttimetoday;$inctime<=$endtimetoday;$inctime = $inctime + $amount){
						$start_booking_time = $inctime;
						$end_booking_time	= $inctime + $service_length*60;
						//Modify on 1st May to add the start time from break time
						foreach ($breakTime as $break){
							if(($inctime >= $break->start_time) && ($inctime <= $break->end_time)){
								$inctime = $break->end_time;
								$start_booking_time = $inctime;
								$end_booking_time	= $inctime + $service_length*60;
							}
						}

						$arr1 = [];
						$arr2 = [];
						$arr3 = [];
						if(count($tempEmployee) > 0){
							foreach ($tempEmployee as $employee) {
								$before_service = $employee->start_time - $service->service_total * 60;
								$after_service  = $employee->end_time + $service->service_total * 60;

								if (
									($employee->start_time < $inctime && $inctime < $employee->end_time && 
									 $inctime + $service->service_total * 60 == $employee->end_time)
								) {
									$arr1[] = $inctime;
									$bgcolor = $configClass['timeslot_background'];
									$nolink = true;
								} elseif (
									($employee->start_time > $inctime && $employee->start_time < $end_booking_time) ||
									($employee->end_time > $inctime && $employee->end_time < $end_booking_time) ||
									($employee->start_time > $inctime && $employee->end_time < $end_booking_time) ||
									($employee->start_time < $inctime && $employee->end_time > $end_booking_time) ||
									($employee->start_time == $inctime || $employee->end_time == $end_booking_time)
								) {
									$arr2[] = $inctime;
									$bgcolor = "gray";
									$nolink = true;
								} else {
									$arr3[] = $inctime;
									$bgcolor = $configClass['timeslot_background'];
									$nolink = false;
								}
							}

						}else{
							$arr3[] = $inctime;
							$bgcolor = $configClass['timeslot_background'];
							$nolink = false;
						}

						//echo $bgcolor;
						$gray =  0;
						if($inctime + $service->service_total*60 > $endtimetoday){
							$bgcolor = "gray";
							$nolink  = true;
							$gray = 1;
						}
						if ($date === [date("d", $realtime), date("m", $realtime), date("Y", $realtime)]) 
						{
							if($inctime <= $realtime){
								$bgcolor = "gray";
								$nolink  = true;
								$gray = 1;
							}
						}

						if($gray == 0){

							if(in_array($inctime,$arr2)){
								$bgcolor = "gray";
								$nolink = true;
							}elseif(in_array($inctime,$arr1)){
								$bgcolor = $configClass['timeslot_background'];
								$nolink = true;
							}else{
								$bgcolor = $configClass['timeslot_background'];
								$nolink = false;
							}
						}elseif($gray == 1){
							$bgcolor = "gray";
							$nolink  = true;
						}

						if($configClass['multiple_work'] == 0){
							if(!OSBHelper::checkMultipleEmployees($sid,$eid,$start_booking_time,$end_booking_time)){
								$bgcolor = "gray";
								$nolink  = true;
							}
							if(!OSBHelper::checkMultipleEmployeesInTempOrderTable($sid,$eid,$start_booking_time,$end_booking_time)){
								$bgcolor = "gray";
								$nolink  = true;
							}
						}

						if($configClass['disable_timeslot'] == 1){
							if(!OSBHelper::checkMultipleServices($sid,$eid,$start_booking_time,$end_booking_time)){
								$bgcolor = "gray";
								$nolink  = true;
							}
							if(!OSBHelper::checkMultipleServicesInTempOrderTable($sid,$eid,$start_booking_time,$end_booking_time)){
								$bgcolor = "gray";
								$nolink  = true;
							}
						}

						if($disable_booking_before >= 1){
							if($inctime < $disable_time){
								$bgcolor = "gray";
								$nolink  = true;
							}
						}
						if($disable_booking_after > 1){
							if($inctime > $disable_time_after){
								$bgcolor = "gray";
								$nolink  = true;
							}
						}

						if ($configClass['booking_theme'] == 0) {
							if((($nolink) && (($configClass['show_occupied'] == 1)) || (!$nolink)) && ($end_booking_time <= $endtimetoday)) {
								$j++;
								$show_no_timeslot_text = 0;
								?>
								<div class="<?php echo $mapClass['span6'];?> timeslots divtimeslots" style="background-color:<?php echo $bgcolor?> !important;">
									<label for="<?php echo $eid?>_<?php echo $inctime?>" class="timeslotlabel">
										<?php
											echo date($configClass['time_format'], $inctime);
										?>
									</label>
								</div>
								<?php
								}
								if($j==2){
									?>
									</div><div class="<?php echo $mapClass['row-fluid'];?>">
									<?php
									$j = 0;
								}
							}else{ //simple layout
								if((($nolink) && (($configClass['show_occupied'] == 1)) || (!$nolink)) && ($end_booking_time <= $endtimetoday)) {
									$j++;
									
									if (!$nolink) {
										$show_no_timeslot_text = 0;
										?>
										<div class="divtimeslots_simple"
											 id="timeslot<?php echo $sid ?>_<?php echo $eid ?>_<?php echo $inctime ?>"
											 style="background-color:<?php echo $bgcolor ?> !important;">
												<?php
												echo date($configClass['time_format'], $inctime);
												?>
										</div>
									<?php
									}
									if($j==2){ $j = 0; }
								}
							}
						}

					if($j == 1){
						?>
						</div>
						<?php
					}
					if($j==0){
						?>
						</div>
						<?php
					}
				}
				else
				{
					$dateformat_int = strtotime($dateformat);
					$date_in_week = date("N",$dateformat_int);
					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_custom_time_slots'))
						->where($db->quoteName('sid') . ' = ' . (int) $sid)
						->where($db->quoteName('id') . ' IN (SELECT ' . $db->quoteName('time_slot_id') . ' 
															 FROM ' . $db->quoteName('#__app_sch_custom_time_slots_relation') . ' 
															 WHERE ' . $db->quoteName('date_in_week') . ' = ' . (int) $date_in_week . ')')
						->order([$db->quoteName('start_hour'), $db->quoteName('start_min')]);

					$db->setQuery($query);
					$rows = $db->loadObjectList();

					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<?php
						$j = 0;
						for($i=0;$i<count($rows);$i++)
						{
							$bgcolor = "";
							$row = $rows[$i];

							$start_hour = $row->start_hour;
							if($start_hour < 10){
								$start_hour = "0".$start_hour;
							}
							$start_min = $row->start_min;
							if($start_min < 10){
								$start_min = "0".$start_min;
							}

							$start_time = $date[2]."-".$date[1]."-".$date[0]." ".$start_hour.":".$start_min.":00";
							//echo $start_time;
							$start_time_int = strtotime($start_time);

							$end_hour = $row->end_hour;
							if($end_hour < 10){
								$end_hour = "0".$end_hour;
							}
							$end_min = $row->end_min;
							if($end_min < 10){
								$end_min = "0".$end_min;
							}

							$end_time = $date[2]."-".$date[1]."-".$date[0]." ".$end_hour.":".$end_min.":00";
							$end_time_int = strtotime($end_time);

							$query->clear()
								->select('SUM(a.nslots) AS nslots')
								->from($db->quoteName('#__app_sch_order_items', 'a'))
								->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
								->where($db->quoteName('b.order_status') . " IN ('P','S')")
								->where($db->quoteName('a.start_time') . ' = ' . (int) $start_time_int)
								->where($db->quoteName('a.end_time') . ' = ' . (int) $end_time_int)
								->where($db->quoteName('a.sid') . ' = ' . (int) $sid)
								->where($db->quoteName('a.eid') . ' = ' . (int) $eid);

							$db->setQuery($query);
							$nslotsbooked = $db->loadObject();
							$count = intval($nslotsbooked->nslots);

							$temp_start_hour = $row->start_hour;
							$temp_start_min  = $row->start_min;
							$temp_end_hour 	 = $row->end_hour;
							$temp_end_min    = $row->end_min;

							$query->clear()
								->select($db->quoteName('nslots'))
								->from($db->quoteName('#__app_sch_custom_time_slots'))
								->where($db->quoteName('sid') . ' = ' . (int) $service->id)
								->where($db->quoteName('start_hour') . ' = ' . (int) $temp_start_hour)
								->where($db->quoteName('start_min') . ' = ' . (int) $temp_start_min)
								->where($db->quoteName('end_hour') . ' = ' . (int) $temp_end_hour)
								->where($db->quoteName('end_min') . ' = ' . (int) $temp_end_min)
								->where($db->quoteName('id') . ' IN (' .
									'SELECT ' . $db->quoteName('time_slot_id') . 
									' FROM ' . $db->quoteName('#__app_sch_custom_time_slots_relation') . 
									' WHERE ' . $db->quoteName('date_in_week') . ' = ' . (int) $date_in_week . ')');

							$db->setQuery($query);

							//echo $db->getQuery();
							$nslots = $db->loadResult();

							//get the number count of the cookie table
							$query->clear()
								->select('SUM(a.nslots) AS bnslots')
								->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
								->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . $db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id'))
								->where($db->quoteName('a.sid') . ' = ' . (int) $sid)
								->where($db->quoteName('a.eid') . ' = ' . (int) $eid)
								->where($db->quoteName('a.start_time') . ' = ' . (int) $start_time_int)
								->where($db->quoteName('a.end_time') . ' = ' . (int) $end_time_int);

							$db->setQuery($query);
							$bslots = $db->loadResult();
							$count_book = $bslots->bnslots;
							$avail = $nslots - $count - $count_book;
							if($avail <= 0)
							{
								$bgcolor = $configClass['timeslot_background'];
								$nolink = true;
							}
							else
							{
								$bgcolor = $configClass['timeslot_background'];
								$nolink = false;
							}

							if ($date === [date("d", $realtime), date("m", $realtime), date("Y", $realtime)]) 
							{

								//today
								if($start_time_int <= $realtime){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}

							if($disable_booking_before > 1){
								if($start_time_int < $disable_time){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}
							if($disable_booking_after > 1){
								if($start_time_int > $disable_time_after){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}

							if($configClass['multiple_work'] == 0){
								if(!OSBHelper::checkMultipleEmployees($sid,$eid,$start_time_int,$end_time_int)){
									$bgcolor = "gray";
									$nolink  = true;
								}
								if(!OSBHelper::checkMultipleEmployeesInTempOrderTable($sid,$eid,$start_time_int,$end_time_int)){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}

							if($configClass['disable_timeslot'] == 0){
								if(!OSBHelper::checkMultipleServices($sid,$eid,$start_time_int,$end_time_int)){
									$bgcolor = "gray";
									$nolink  = true;
								}
								if(!OSBHelper::checkMultipleServicesInTempOrderTable($sid,$eid,$start_time_int,$end_time_int)){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}

							if(count($tempEmployee) > 0)
							{
								foreach ($tempEmployee as $employee) {
									$before_service = $employee->start_time;
									$after_service  = $employee->end_time;
									$overlaps = (
										($employee->start_time < $start_time_int && $end_time_int < $employee->end_time) ||  // TH1
										($employee->start_time > $start_time_int && $employee->start_time < $end_time_int) || // TH2
										($employee->end_time > $start_time_int && $employee->end_time < $end_time_int) || // TH3
										($employee->start_time <= $start_time_int && $employee->end_time >= $end_time_int) // TH4
									);

									if ($overlaps) {
										if ($avail <= 0 || $employee->show == 0) {
											$bgcolor = "gray";
											$nolink = true;
										}
									} elseif ($end_time_int <= $employee->start_time || $bgcolor != "gray") {
										$bgcolor = $configClass['timeslot_background'];
										$nolink = false;
									}
								}
							}
							if($disable_booking_before > 1){
								if($start_time_int < $disable_time){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}
							if($disable_booking_after > 1){
								if($start_time_int > $disable_time_after){
									$bgcolor = "gray";
									$nolink  = true;
								}
							}

							if($avail <= 0){
								$bgcolor = $configClass['timeslot_background'];
								$nolink = true;
							}

							if ($configClass['booking_theme'] == 0) {
								if ((!$nolink) || ($nolink && $configClass['show_occupied'] == 1)) {

									if ($end_time_int <= $endtimetoday && $start_time_int >= $starttimetoday) {
										$j++;
										$show_no_timeslot_text = 0;
										?>
										<div class="<?php echo $mapClass['span6'];?> timeslots divtimeslots"
											 style="background-color:<?php echo $bgcolor?> !important;">
											
											&nbsp;&nbsp;

											<label for="<?php echo $eid?>_<?php echo $start_time_int;?>" class="timeslotlabel">
											<?php
											echo date($configClass['time_format'], strtotime(date("Y-m-d", $start_time_int) . " " . $start_hour . ":" . $start_min . ":00"));
											?>
											&nbsp;-&nbsp;
											<?php
											$end_hour = $row->end_hour;
											if ($end_hour < 10) {
												$end_hour = "0" . $end_hour;
											}
											$end_min = $row->end_min;
											if ($end_min < 10) {
												$end_min = "0" . $end_min;
											}
											echo date($configClass['time_format'], strtotime(date("Y-m-d", $start_time_int) . " " . $end_hour . ":" . $end_min . ":00"));
											?>
											</label>
											&nbsp;-&nbsp;
											<?php
											echo Text::_('OS_AVAIL') . ": ";
											echo $avail;
											?>
										</div>
									<?php
									}
									if ($j == 2) {
										$j = 0;
										?>
										</div><div class="<?php echo $mapClass['row-fluid'];?>">
									<?php
									}
								}
							}
							else
							{
								if((($nolink) && (($configClass['show_occupied'] == 1)) || (!$nolink))){
									if(($end_time_int <= $endtimetoday) && ($start_time_int >= $starttimetoday)){
										$j++;
										
										if(($avail > 0) && (!$nolink)){

										$show_no_timeslot_text = 0;
										?>
											<div class="divtimecustomslots_simple" style="background-color:<?php echo $bgcolor?> !important;" id="ctimeslots<?php echo $sid ?>_e<?php echo $eid ?>_<?php echo $start_time_int?>" >
										<?php
										}else{
										?>
											<div class="divtimecustomslots_simple" style="background-color:red !important;">
										<?php
										}
											$start_hour = $row->start_hour;
											if($start_hour < 10){
												$start_hour = "0".$start_hour;
											}
											$start_min = $row->start_min;
											if($start_min < 10){
												$start_min = "0".$start_min;
											}
											echo date($configClass['time_format'],strtotime(date("Y-m-d",$start_time_int)." ".$start_hour.":".$start_min.":00"));
											?>
											-
											<?php
											$end_hour = $row->end_hour;
											if($end_hour < 10){
												$end_hour = "0".$end_hour;
											}
											$end_min = $row->end_min;
											if($end_min < 10){
												$end_min = "0".$end_min;
											}
											echo date($configClass['time_format'],strtotime(date("Y-m-d",$start_time_int)." ".$end_hour.":".$end_min.":00"));

											echo Text::_('OS_AVAIL').": ";
											echo $avail;
											?>
										</div>
									<?php
									}
								}
							}
						}
						echo "</div>";
					}
				}
				if($show_no_timeslot_text == 1){
					?>
					<div class="no_available_time_slot">
						<?php echo Text::_('OS_NO_AVAILABLE_TIME_SLOTS');?>
					</div>
					<?php 
				}else{
					?>
					<div class="book_employee_link">
						<?php
						if(!OSBHelper::isJoomla4())
						{
						?>
							<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_layout&sid='.$sid.'&employee_id='.$eid.'&date_from='.$dateformat.'&date_to='.$dateformat).'&Itemid='.$mainframe->input->getInt('Itemid');?>" title="<?php echo sprintf(Text::_('OS_CLICK_HERE_TO_BOOK_EMPLOYEE_ON_DATE'),$employee_name,$dateformat);?>"><?php echo sprintf(Text::_('OS_CLICK_HERE_TO_BOOK_EMPLOYEE_ON_DATE'),$employee_name,$dateformat);?></a>
						<?php
						}
						else
						{
							$link = Route::_('index.php?option=com_osservicesbooking&task=default_layout&sid='.$sid.'&employee_id='.$eid.'&date_from='.$dateformat.'&date_to='.$dateformat.'&Itemid='.$mainframe->input->getInt('Itemid'));

						?>
							<a href="javascript:openLink('<?php echo $link;?>');" title="<?php echo sprintf(Text::_('OS_CLICK_HERE_TO_BOOK_EMPLOYEE_ON_DATE'),$employee_name,$dateformat);?>" id="bookingLink"><?php echo sprintf(Text::_('OS_CLICK_HERE_TO_BOOK_EMPLOYEE_ON_DATE'),$employee_name,$dateformat);?></a>
						<?php
						}
						?>
					</div>
					<?php
				}
				?>
				
				<input type="hidden" name="book_<?php echo $sid?>_<?php echo $eid?>" id="book_<?php echo $sid?>_<?php echo $eid?>" value="" />
				<input type="hidden" name="end_book_<?php echo $sid?>_<?php echo $eid?>" id="end_book_<?php echo $sid?>_<?php echo $eid?>" value="" />
				<input type="hidden" name="start_<?php echo $sid?>_<?php echo $eid?>" id="start_<?php echo $sid?>_<?php echo $eid?>" value="" /> 
				<input type="hidden" name="end_<?php echo $sid?>_<?php echo $eid?>" id="end_<?php echo $sid?>_<?php echo $eid?>" value="" />
				</div>
			</div>
		</div>
		<script type="text/javascript">
		function openLink(link)
		{
			//jQuery.colorbox.close();
			window.parent.location.href = link;
			//alert(link);
		}
		</script>
		<?php

	}
	
	/**
	 * Load Services information
	 *
	 * @param unknown_type $option
	 * @param unknown_type $year
	 * @param unknown_type $month
	 * @param unknown_type $day
	 * @param unknown_type $category_id
	 * @param unknown_type $employee_id
	 * @param unknown_type $vid
	 */
	static function prepareLoadServices($option,$year,$month,$day,$category_id,$employee_id,$vid,$sid,$eid,$count_services=0)
	{
		$db = Factory::getContainer()->get('db');
		$conditions = ["published = '1'"];

		if ($category_id > 0) {
			$conditions[] = "category_id = '$category_id'";
		}

		if ($employee_id > 0) {
			$conditions[] = "id IN (SELECT service_id FROM #__app_sch_employee_service WHERE employee_id = '$employee_id')";
		}

		if ($sid > 0 && $count_services == 1) {
			$conditions[] = "id = '$sid'";
		}

		if ($vid > 0) {
			$query = $db->getQuery(true)
				->select($db->quoteName('access'))
				->from($db->quoteName('#__app_sch_venues'))
				->where($db->quoteName('id') . ' = ' . $db->quote($vid));
			
			$db->setQuery($query);
			$venueAccess = $db->loadResult();
			
			$user = Factory::getApplication()->getIdentity();
			$authorisedLevels = $user->getAuthorisedViewLevels();
			if(in_array($venueAccess, $authorisedLevels))
    		{
				$conditions[] = "id IN (SELECT sid FROM #__app_sch_venue_services WHERE vid = '$vid')";
			}
			else
			{
				$conditions[] = " 1 = 0";
			}
		}

		$current_day_int = strtotime(date("Y-m-d", HelperOSappscheduleCommon::getRealTime()));
		$temp_day_int = strtotime("$year-$month-$day");

		if ($temp_day_int >= $current_day_int) {
			$whereClause = implode(" AND ", $conditions);
			$query = "SELECT * FROM #__app_sch_services WHERE $whereClause " . HelperOSappscheduleCommon::returnAccessSql('') . " ORDER BY ordering";
			//echo $query;die();
			$db->setQuery($query);
			$services = $db->loadObjectList();
		} else {
			$services = [];
		}

		OsAppscheduleAjax::loadServices($option,$services,$year,$month,$day,$category_id,$employee_id,$vid,$sid,$eid);

		echo "*4444*";
		echo HelperOSappscheduleCommon::getServicesAndEmployees($services,$year,$month,$day,$category_id,$employee_id,$vid,$sid,$employee_id);
		exit();
	}

	/**
	 * Load Services information
	 *
	 * @param unknown_type $option
	 * @param unknown_type $year
	 * @param unknown_type $month
	 * @param unknown_type $day
	 * @param unknown_type $category_id
	 * @param unknown_type $employee_id
	 * @param unknown_type $vid
	 */
	static function prepareLoadServicesObjects($option, $year, $month, $day, $category_id, $employee_id, $vid, $sid, $eid, $count_services = 0)
	{
		$db = Factory::getContainer()->get('db');
		$conditions = ["published = '1'"];

		if ($category_id > 0) {
			$conditions[] = "category_id = '$category_id'";
		}
		if ($employee_id > 0) {
			$conditions[] = "id IN (SELECT service_id FROM #__app_sch_employee_service WHERE employee_id = '$employee_id')";
		}
		if ($sid > 0 && $count_services == 1) {
			$conditions[] = "id = '$sid'";
		}
		if ($vid > 0) {
			$query = $db->getQuery(true)
				->select($db->quoteName('access'))
				->from($db->quoteName('#__app_sch_venues'))
				->where($db->quoteName('id') . ' = ' . $db->quote($vid));
			
			$db->setQuery($query);
			$venueAccess = $db->loadResult();
			
			$user = Factory::getApplication()->getIdentity();
			$authorisedLevels = $user->getAuthorisedViewLevels();
			if(in_array($venueAccess, $authorisedLevels))
    		{
				$conditions[] = "id IN (SELECT sid FROM #__app_sch_venue_services WHERE vid = '$vid')";
			}
			else
			{
				$conditions[] = " 1 = 0";
			}
		}

		$current_day_int = strtotime(date("Y-m-d", HelperOSappscheduleCommon::getRealTime()));
		$temp_day_int = strtotime("$year-$month-$day");

		if ($temp_day_int < $current_day_int) {
			return []; // Trả về mảng rỗng ngay lập tức nếu ngày nhỏ hơn hiện tại
		}

		$whereClause = implode(" AND ", $conditions);
		$query = "SELECT * FROM #__app_sch_services WHERE $whereClause " . HelperOSappscheduleCommon::returnAccessSql('') . " ORDER BY ordering";

		$db->setQuery($query);
		return $db->loadObjectList();
	}

	
	static function loadServices($option,$services,$year,$month,$day,$category_id,$employee_id,$vid,$sid,$eid)
	{
		$session = Factory::getApplication()->getSession();
		$selected_date = ($year && $month && $day) ? "$year-$month-$day" : "";
		$session->set('selected_date', $selected_date);

		$reason = "";
		$unique_cookie = OSBHelper::getUniqueCookie();
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		HelperOSappscheduleCommon::removeTempSlots();

		// Chuẩn hóa ngày tháng
		$month = str_pad(intval($month), 2, "0", STR_PAD_LEFT);
		$day = str_pad(intval($day), 2, "0", STR_PAD_LEFT);
		$date = "$year-$month-$day";
		$date_int = strtotime($date);
		$date_we = date("N", $date_int);

		// Kiểm tra xem ngày có phải ngày nghỉ không
		$query->clear()
			->select($db->quoteName('is_day_off'))
			->from($db->quoteName('#__app_sch_working_time'))
			->where($db->quoteName('id') . ' = ' . (int) $date_we);

		$db->setQuery($query);
		$is_day_off = (int) $db->loadResult();

		// Kiểm tra lịch làm việc tùy chỉnh
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_working_time_custom'))
			->where($db->quoteName('worktime_date') . ' <= ' . $db->quote($date))
			->where($db->quoteName('worktime_date_to') . ' >= ' . $db->quote($date));

		$db->setQuery($query);
		$customWorkTime = $db->loadObject();

		if ($customWorkTime) {
			$is_day_off = (int) $customWorkTime->is_day_off;
			$reason = $customWorkTime->reason ?? "";
		}

		HTML_OsAppscheduleAjax::loadServicesHTML($option,$services,$year,$month,$day,$is_day_off,$category_id,$employee_id,$vid,$sid,$eid,$reason);
	}
	
	
	static function selectEmployee($option)
	{
		global $mainframe,$mapClass,$jinput;
		$sid = $jinput->getInt('sid',0);
		$year = $jinput->getInt('year');
		$month = $jinput->getInt('month');
		$day = $jinput->getInt('day');
		$date[0] = $day;
		$date[1] = $month;
		$date[2] = $year;
		OsAppscheduleAjax::loadEmployees($option,$sid,$date,0,0,0,0);
		echo  "@@@@";
		$db = Factory::getContainer()->get('db');

		// Lấy thông tin dịch vụ
		$db->setQuery("SELECT * FROM #__app_sch_services WHERE id = '$sid' LIMIT 1");
		$service = $db->loadObject();

		// Chuẩn hóa ngày tháng
		$current_date = sprintf("%04d-%02d-%02d", $year, intval($month), intval($day));

		// Kiểm tra số lượt đặt chỗ trong ngày
		$query = "SELECT COUNT(a.id) 
				  FROM #__app_sch_order_items AS a 
				  INNER JOIN #__app_sch_orders AS b ON b.id = a.order_id 
				  WHERE a.sid = '$sid' 
				  AND b.order_status IN ('P', 'S') 
				  AND a.booking_date = '$current_date'";
		$db->setQuery($query);
		$nbook = $db->loadResult();

		HTML_OsAppscheduleAjax::showServiceDetails($service,$date,$nbook);
	}
	/**
	 * Load the time frame of one employee
	 *
	 * @param int $sid
	 * @param int $eid
	 * @param array $date array(day,month,year)
	 */
	static function loadEmployee($sid,$eid,$date,$vid){
		global $mainframe,$mapClass,$configClass;
		//print_r($date);
		//get start hour and end hour for this employee today
		HTML_OsAppscheduleAjax::loadEmployeeFrame($sid,$eid,$date,$vid);
	}
	
	/**
	 * Enter description here...
	 *
	 * @param unknown_type $option
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 * @param unknown_type $date
	 */
	static function loadEmployees($option,$sid,$employee_id,$date,$vid,$service_id,$eid)
	{
		global $mainframe;

		$employees = HelperOSappscheduleCommon::loadEmployees($date,$sid,$employee_id,$vid);
		HTML_OsAppscheduleAjax::loadEmployeeFrames($option,$employees,$sid,$date,$vid,$service_id,$eid);
	}
	
	/**
	 * Reselect item
	 *
	 * @param unknown_type $option
	 */
	static function reselect($option)
	{
		global $mainframe,$mapClass,$jinput;
		$date 					= OSBHelper::getStringValue('date','');
		$sid					= $jinput->getInt('sid',0);
		$eid					= $jinput->getInt('eid',0);
		$category_id 			= $jinput->getInt('category_id',0);
		$date_from				= $jinput->getInt('date_from','');
		$date_to				= $jinput->getInt('date_to','');
		$vid		 			= $jinput->getInt('vid',0);
		
		if(strpos($date,"-") === false)
		{
			$booking_date		= date("Y-m-d",$date);
		}
		else
		{
			$booking_date		= $date;
		}
		$date					= explode("-",$booking_date);
		echo "1111";
		OsAppscheduleAjax::cart($userdata,$vid, $category_id,$eid,$date_from,$date_to);
		echo "2222";
		OsAppscheduleAjax::loadEmployee($sid,$eid,$date,$vid);
		exit();
	}

	public static function buildItemObj($item, $rdate, $additional_information, $nslots, $sid, $eid, $vid, $order_type ='I', $repeat_type, $repeat_to, $i, $start_booking_time = 0, $end_booking_time = 0)
	{
		if(count($item) > 0)
		{
			$start_booking_time             = $item[0];
			$end_booking_time               = $item[1];
		}

		$stime								= date("H:i:s",$start_booking_time);
		$etime								= date("H:i:s",$end_booking_time);

		$tmp								= new \stdClass();
		
		if($rdate != "")
		{
			$tempsdate						= $rdate." ".$stime;
			$tempedate						= $rdate." ".$etime;
			$tmp->start_time				= strtotime($tempsdate);
			$tmp->end_time					= strtotime($tempedate);
			$tmp->date						= $rdate;
		}
		else
		{
			$tmp->start_time 				= $start_booking_time;
			$tmp->end_time 					= $end_booking_time;
			$tmp->date						= date("Y-m-d", $start_booking_time);
		}
		
		$tmp->additional_information		= $additional_information;
		$tmp->nslots 						= $nslots;
		$tmp->sid							= $sid;
		$tmp->eid							= $eid;
		$tmp->vid							= $vid;
		$tmp->repeat_type					= $repeat_type;
		$tmp->number_recurring				= $repeat_to;
		if($order_type == 'R')
		{
			if($i == 0) //main order item
			{
				$rand						= rand(10000,99999);
				$tmp->rand_value			= $rand;
				$tmp->main_order_item		= 1;
				$tmp->parent_order_item		= 0;
				$tmp->order_type			= 'R';
			}
			else
			{
				$tmp->main_order_item		= 0;
				$tmp->rand_value			= 0;
				$tmp->parent_order_item		= $rand;
				$tmp->order_type			= 'R';

			}
		}
		else
		{
			$tmp->main_order_item			= 1;
			$tmp->rand_value				= 0;	
			$tmp->order_type				= 'I';
			$tmp->parent_order_item			= 0;
			$tmp->repeat_type				= 0;
			$tmp->number_recurring			= 0;
		}

		return $tmp;
	}


	/**
	 * Add to cart
	 *
	 * @param unknown_type $option
	 */
	static function addToCart($option)
	{
		global $configClass,$jinput,$mapClass;
        $user                   = Factory::getApplication()->getIdentity();
        $userdata               = "";
		$realtime 				= HelperOSappscheduleCommon::getRealTime();
		$db						= Factory::getContainer()->get('db');
		$query					= $db->getQuery(true);
		$update_temp_table		= $jinput->getInt('update_temp_table',0);
		if((int) $configClass['checkout_itemid'] > 0)
		{
			$itemid				= $configClass['checkout_itemid'];
		}
		else
		{
			$itemid				= OSBHelperRoute::findItem(null,$jinput->getInt('Itemid'));
		}
		if($configClass['allow_multiple_timeslots'] == 1)
		{
            $select_items       = $jinput->getString('select_items','');
            $select_itemsArr    = explode("|",$select_items);
            if(count($select_itemsArr) > 0)
            {
                $item           = $select_itemsArr[0];
				$booking_date	= $item;
                $item           = explode("-",$item);
                $item           = $item[0];
				$booking_date	= date("Y-m-d",$item);
            }
            else
            {
                $booking_date	= date("Y-m-d",$realtime);
            }
		}
		else
        {
            $start_booking_time = OSBHelper::getStringValue('start_booking_time','');
		    $end_booking_time	= OSBHelper::getStringValue('end_booking_time','');
		    $booking_date		= date("Y-m-d",$start_booking_time);
        }

        if($booking_date == "")
        {
            $booking_date	    = date("Y-m-d",$realtime);
        }
		$sid					= $jinput->getInt('sid',0);
		$eid					= $jinput->getInt('eid',0);
		$vid					= $jinput->getInt('vid',0);
		$category_id			= $jinput->getInt('category_id',0);
		$employee_id			= $jinput->getInt('employee_id',0);
		$date_from				= OSBHelper::getStringValue('date_from','');
		$date_to				= OSBHelper::getStringValue('date_to','');
		$count_services			= $jinput->getInt('count_services',0);

		$date 					= [];
		$date[0]				= date("d",strtotime($booking_date));
		$date[1]				= date("m",strtotime($booking_date));
		$date[2]			 	= date("Y",strtotime($booking_date));
		$unique_cookie 			= OSBHelper::getUniqueCookie();
		//check to see if there is a timeslot added into the cart before
		if($configClass['limit_one_timeslot'] > 0)
		{
			$db->setQuery("Select id from #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
			$temp_order_id		= $db->loadResult();
			if((int)$temp_order_id > 0)
			{
				$db->setQuery("Select count(id) from #__app_sch_temp_order_items where order_id = '$temp_order_id' and main_order_item = '1'");
				$count = $db->loadResult();
				if($count >= $configClass['limit_one_timeslot'])
				{
					if($configClass['using_cart'] == 0 && $configClass['limit_one_timeslot'] == 1) //already add timeslot to cart
					{
						 Factory::getApplication()->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&vid='.$vid.'&category_id='.$category_id.'&employee_id='.$employee_id.'&date_from='.$date_from.'&date_to='.$date_to.'&Itemid='.$itemid));
					}
					else
					{
						echo "1111";
						if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2))
						{
							OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
						}
						echo "@3333";
						echo sprintf(Text::_('OS_YOU_CANNOT_ADD_MORE_TIMESLOT'),$configClass['limit_one_timeslot']) ;
						echo "2222";
						OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
					}
				}
			}
		}
		$repeat					= $jinput->get('repeat','','string');
		$nslots 				= $jinput->getInt('nslots',0);
		$config                 = new JConfig();
		$offset                 = $config->offset;
		date_default_timezone_set($offset);
		$db->setQuery("Select * from #__app_sch_services where id = '$sid'");
		$service                = $db->loadObject();
		if($service->service_time_type == 0)
		{
			$nslots = 1;
		}
		if($update_temp_table == 1)
		{
			$additional_information	= $_GET['additional_information'];
			$extraFields = explode("@",$additional_information);
			$bookingData = [];

			if($configClass['allow_multiple_timeslots'] == 1)
		    {
                if($repeat != "")
                { //prepare data for the repeat booking
                    $repeatArr      = explode("|",$repeat);
                    $repeat_type    = $repeatArr[0];
                    $repeat_to      = $repeatArr[1];
                    $repeatDate     = HelperOSappscheduleCalendar::calculateBookingDate($booking_date,$repeat_to,$repeat_type);
                    if(count($repeatDate) > 0)
                    {
                        
						$rdate                              = $repeatDate[$i];
						for($j=0; $j < count($select_itemsArr); $j++)
						{
							$count                          = count($bookingData);
							$item                           = $select_itemsArr[$j];
			
							for($i=0;$i<count($repeatDate);$i++)
							{
                                $item                           = explode("-",$item);
								$bookingData[$count]			= self::buildItemObj($item, $rdate, $additional_information, $nslots, $sid, $eid, $vid, 'R', $repeat_type, $repeat_to, $i);
                            }
                        }
                    }
                }
                else
                {
                    for($i=0;$i< count($select_itemsArr); $i++)
                    {
                        $item                                   = $select_itemsArr[$i];						
                        $item                                   = explode("-",$item);
						$bookingData[count($bookingData)]		= self::buildItemObj($item, '', $additional_information, $nslots, $sid, $eid, $vid, 'I', 0, 0, 0);
						
                    }

					//print_r($bookingData);die();
                }
            }
            else
            {
                if($repeat != "")
                { //prepare data for the repeat booking
                    $repeatArr      = explode("|",$repeat);
                    $repeat_type    = $repeatArr[0];
                    $repeat_to      = $repeatArr[1];
                    $repeatDate     = HelperOSappscheduleCalendar::calculateBookingDate($booking_date,$repeat_to,$repeat_type);
                    if(count($repeatDate) > 0)
                    {
                        for($i=0;$i<count($repeatDate);$i++)
                        {
                            $rdate                          = $repeatDate[$i];

							$bookingData[$i]				= self::buildItemObj([], $rdate, $additional_information, $nslots, $sid, $eid, $vid, 'R', $repeat_type, $repeat_to, $i, $start_booking_time, $end_booking_time);
                        }
                    }
                }
                else
                {
					$bookingData[0]							= self::buildItemObj([], '', $additional_information, $nslots, $sid, $eid, $vid, 'I', 0, 0, 0, $start_booking_time, $end_booking_time);

					//print_r($bookingData);die();
                }
            }
			
            //print_r($bookingData);
			$canbook = 1;
			//echo $service->service_time_type;die();
			if($service->service_time_type == 1)
			{
				//Booking data array
				for($i=0;$i<count($bookingData);$i++)
				{
					$book = $bookingData[$i];
					
					$book_start_booking_date = $book->start_time;
					$book_end_booking_time   = $book->end_time;
					
					//convert to GMT timezone
					//date_default_timezone_set('UTC');
					//$local_time = date("Y-m-d H:i:s", time());
					
					$temp_start_min 		 = intval(date("i",$book_start_booking_date));
					$temp_start_hour  		 = intval(date("H",$book_start_booking_date));
					$temp_end_min   		 = intval(date("i",$book_end_booking_time));
					$temp_end_hour  		 = intval(date("H",$book_end_booking_time));
					
					$sid					 = $bookingData[$i]->sid;
					$eid 					 = $bookingData[$i]->eid;
					$nslots					 = $bookingData[$i]->nslots;
					$additional_information  = $bookingData[$i]->additional_information;
					$main_order_item		 = (int)$bookingData[$i]->main_order_item;
					$rand_value				 = (int)$bookingData[$i]->rand_value;
					$order_type				 = $bookingData[$i]->order_type;
					$parent_order_item		 = (int)$bookingData[$i]->parent_order_item;
					$repeat_type			 = (int)$bookingData[$i]->repeat_type;
					$number_recurring		 = (int)$bookingData[$i]->number_recurring;
					//insert into temp temp data table
					if($i==0)
					{
						$parent_id = 0;
					}
					else
					{
						$parent_id = 1;
					}

					$query = "INSERT INTO #__app_sch_temp_temp_order_items 
								(parent_id, unique_cookie, sid, eid, start_time, end_time, booking_date, 
								 nslots, params, vid, main_order_item, parent_order_item, 
								 rand_value, order_type, repeat_type, number_recurring) 
							  VALUES 
								('".(int)$parent_id."', 
								 '".$db->escape($unique_cookie)."', 
								 '".(int)$sid."', 
								 '".(int)$eid."', 
								 '".$db->escape($book_start_booking_date)."', 
								 '".$db->escape($book_end_booking_time)."', 
								 '".$db->escape($book->date)."', 
								 '".(int)$nslots."', 
								 '".$db->escape($repeat)."', 
								 '".(int)$vid."', 
								 '".(int)$main_order_item."', 
								 '".(int)$parent_order_item."', 
								 '".$db->escape($rand_value)."', 
								 '".$db->escape($order_type)."', 
								 '".$db->escape($repeat_type)."', 
								 '".(int)$number_recurring."')";

					$db->setQuery($query);
					$db->execute();

					// Lấy ID của dòng vừa insert
					$order_item_id = $db->insertid();

					if(count($extraFields) > 0)
					{
						for($j=0;$j<count($extraFields);$j++)
						{
							$field = $extraFields[$j];
							$field = explode("-",$field);
							$field_id = $field[0];
							if($field_id > 0)
							{
								$field_values = $field[1];
								$field_values  = explode(",",$field_values);
								if(count($field_values) > 0)
								{
									for($l=0;$l<count($field_values);$l++)
									{
										$value = $field_values[$l];
										if((int) $value > 0)
										{
											$query = "INSERT INTO #__app_sch_temp_temp_order_field_options 
														(order_item_id, field_id, option_id) 
													  VALUES 
														('".(int)$order_item_id."', 
														 '".(int)$field_id."', 
														 '".(int)$value."')";

											$db->setQuery($query);
											$db->execute();


											//haven't checked the conflict booked timeslot
											//therefore, check extras and update into #__app_sch_temp_temp_order_items
											//update column end_time
											$db->setQuery("Select field_extras from #__app_sch_field_options where id = '$value'");
											$field_extras = (int) $db->loadResult();
											if($field_extras > 0)
											{
												$field_extras = 60*$field_extras;
												$book_end_booking_time += $field_extras;
												$db->setQuery("Update #__app_sch_temp_temp_order_items set `end_time` = '$book_end_booking_time' where id = '$order_item_id'");
												$db->execute();
											}
										}
									}
								}
							}
						}
					}
				}
				//booking array
				//checking again
				//with each booking date need to check
				//if the custom time slot : check to see if is the any time slots available
				//if the normal time slot : check to see if someone book the slot already
				//check if it is offline date of service
				//check if it is the rest day
				//check if it isn't working day of employee
				$db->setQuery("Select * from #__app_sch_temp_temp_order_items where unique_cookie like '$unique_cookie'");
				$rows = $db->loadObjectList();
				if(count($rows) > 0)
				{
					$errorArr = [];
					for($i=0;$i<count($rows);$i++)
					{
						$row = $rows[$i];
						//check number of slots. 
						$config = new JConfig();
						$offset = $config->offset;
						date_default_timezone_set($offset);
						if(!HelperOSappscheduleCalendar::checkSlots($row))
						{
							$canbook = 0;
							$errorArr[count($errorArr)] = HelperOSappscheduleCalendar::returnSlots($row);
						}
					}
				}
				//can book ?
				if($canbook == 1)
				{
				    // Truy vấn số lượng & danh sách timeslots từ bảng temp_temp_order_items
					$query = "SELECT COUNT(DISTINCT start_time) AS count, 
									 GROUP_CONCAT(DISTINCT start_time ORDER BY start_time ASC) AS timeslots 
							  FROM #__app_sch_temp_temp_order_items 
							  WHERE unique_cookie = '".$db->escape($unique_cookie)."' 
							  AND sid = '".(int)$sid."' 
							  AND booking_date = '".$db->escape($booking_date)."'";
					$db->setQuery($query);
					$result = $db->loadAssoc();
					$tempTimeslots = (int) $result['count'];
					$selectedTimeslots = explode(',', $result['timeslots'] ?? '');

					// Truy vấn số lượng & danh sách timeslots từ bảng temp_order_items
					$query = "SELECT COUNT(DISTINCT a.start_time) AS count, 
									 GROUP_CONCAT(DISTINCT a.start_time ORDER BY a.start_time ASC) AS timeslots 
							  FROM #__app_sch_temp_order_items AS a 
							  INNER JOIN #__app_sch_temp_orders AS b 
							  ON a.order_id = b.id 
							  WHERE b.unique_cookie = '".$db->escape($unique_cookie)."' 
							  AND a.sid = '".(int)$sid."' 
							  AND a.booking_date = '".$db->escape($booking_date)."' 
							  $sqlTimeslot";
					$db->setQuery($query);
					$result = $db->loadAssoc();
					$temp1Timeslots = (int) $result['count'];
					$selectedTimeslots1 = explode(',', $result['timeslots'] ?? '');

					// Truy vấn số lượng timeslots đã đặt nếu user đăng nhập
					$bookedTimeslots = 0;
					if ($user->id > 0) {
						$query = "SELECT COUNT(DISTINCT a.start_time) 
								  FROM #__app_sch_order_items AS a 
								  INNER JOIN #__app_sch_orders AS b 
								  ON a.order_id = b.id 
								  WHERE b.user_id = '".(int)$user->id."' 
								  AND a.sid = '".(int)$sid."' 
								  AND a.booking_date = '".$db->escape($booking_date)."' 
								  $sqlTimeslot $sqlTimeslot1";
						$db->setQuery($query);
						$bookedTimeslots = (int) $db->loadResult();
					}


                    if($tempTimeslots + $temp1Timeslots + $bookedTimeslots > (int) $service->max_timeslots && (int)$service->max_timeslots > 0)
                    {
                          HelperOSappscheduleCommon::removeTempSlots();
						  //OSBHelper::logData(JPATH_ROOT.'/components/com_osservicesbooking/1.txt',[],'1');
                            echo "1111";
                            if($configClass['using_cart'] == 1 || $configClass['using_cart'] == 2)
                            {
                                OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
                            }
                            else
                            {
                                echo "#";
                            }
                            echo "@3333";
                            echo sprintf(Text::_('OS_YOU_CANNOT_ADD_TIMESLOTS_TO_CART'),$service->max_timeslots);
                            echo "2222";
                            OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
                            return false;
                    }

                    //calculate nslots from #__app_sch_temp_temp_order_items
                    $db->setQuery("Select sum(nslots) from #__app_sch_temp_temp_order_items where unique_cookie = '$unique_cookie' and sid = '$sid' ");
                    $nslots = (int)$db->loadResult();
				    $db->setQuery("Select sum(a.nslots) from #__app_sch_temp_order_items as a inner join #__app_sch_temp_orders as b on a.order_id = b.id where b.unique_cookie = '$unique_cookie' and a.sid = '$sid'");
                    $total_nslots = (int)$db->loadResult();
                    if($service->max_seats > 0)
                    {
                        if($total_nslots + $nslots > $service->max_seats)
                        {
							//OSBHelper::logData(JPATH_ROOT.'/components/com_osservicesbooking/1.txt',[],'2');
                            HelperOSappscheduleCommon::removeTempSlots();
                            echo "1111";
                            if($configClass['using_cart'] == 1 || $configClass['using_cart'] == 2)
                            {
                                OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
                            }
                            else
                            {
                                echo "#";
                            }
                            echo "@3333";
                            echo Text::_('OS_YOU_CANNOT_ADD_MORE_TIMESLOTS_TO_CART');
                            echo "2222";
                            OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
                            return false;
                        }
                    }

					$db->setQuery("SELECT COUNT(id) FROM #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
					$count = $db->loadResult();
					if($count == 0)
					{
						//insert into order temp table
						$db->setQuery("INSERT INTO #__app_sch_temp_orders (id, unique_cookie,user_id,created_on) VALUES (NULL,'$unique_cookie','".$user->id."','".time()."')");
						$db->execute();
						$order_id = $db->insertID();
					}
					else
					{
						$db->setQuery("SELECT id FROM #__app_sch_temp_orders WHERE unique_cookie LIKE '$unique_cookie'");
						$order_id = $db->loadResult();
					}
					
					//update employee and time
					for($j=0;$j<count($rows);$j++)
					{
						$extracost = 0;
						$extrafieldcost = 0;
						$row = $rows[$j];
						$start_booking_time = $row->start_time;
						$end_booking_time   = $row->end_time;
						$booking_date		= $row->booking_date;
						$nslots 			= $row->nslots;
						$main_order_item	= $row->main_order_item;
						$parent_order_item  = $row->parent_order_item;
						$rand_value			= $row->rand_value;
						$order_type			= $row->order_type;
						$repeat_type		= $row->repeat_type;
						$number_recurring	= $row->number_recurring;
						$price				= OSBHelper::returnServicePrice($sid, $booking_date)*$nslots;
						$db->setQuery("INSERT INTO #__app_sch_temp_order_items (id,order_id,sid,eid,vid,start_time,end_time,booking_date,nslots,timeslots_cost,params,main_order_item,parent_order_item,rand_value,order_type,repeat_type, number_recurring) VALUES (NULL,'$order_id','$sid','$eid','$vid','$start_booking_time','$end_booking_time','$booking_date','$nslots','$price','$repeat','$main_order_item','$parent_order_item','$rand_value','$order_type','$repeat_type','$number_recurring')");
						$db->execute();
						$order_item_id = $db->insertID();
						//update fields
						if(count($extraFields) > 0)
						{
							for($i=0;$i<count($extraFields);$i++)
							{
								$field = $extraFields[$i];
								$field = explode("-",$field);
								$field_id = $field[0];
								if($field_id > 0)
								{
									$field_values = $field[1];
									$field_values  = explode(",",$field_values);
									if(count($field_values) > 0)
									{
										for($l=0;$l<count($field_values);$l++)
										{
											$value = $field_values[$l];
											if((int) $value > 0)
											{
												$db->setQuery("INSERT INTO #__app_sch_temp_order_field_options (id,order_item_id,field_id,option_id) 	VALUES (NULL,'$order_item_id','$field_id','$value')");
												$db->execute();


												$db->setQuery("Select * from #__app_sch_field_options where id = '$value'");
												$fieldOption = $db->loadObject();
												//if($fieldOption->additional_price > 0){
												if(OSBHelper::getCostBaseSeats($field_id) == 1)
												{
													$extracost += $fieldOption->additional_price;
												}
												else
												{ 
													$extrafieldcost += $fieldOption->additional_price;
												}
												//}

												//haven't checked the conflict booked timeslot
												//therefore, check extras and update into #__app_sch_temp_temp_order_items
												//update column end_time
												$field_extras = $fieldOption->field_extras;
												if($field_extras > 0)
												{
													$field_extras = 60*$field_extras;
													$end_booking_time += $field_extras;
													$db->setQuery("Update #__app_sch_temp_temp_order_items set `end_time` = '$end_booking_time' where id = '$order_item_id'");
													$db->execute();
												}
											}
										}
									}
								}
							}
						}
						//calculate the cost of the item
					
						
						$db->setQuery("Select a.*,b.additional_price from #__app_sch_employee as a inner join #__app_sch_employee_service as b on a.id = b.employee_id where a.id = '$eid' and b.service_id = '$sid'");
						$employee = $db->loadObject();
						$date_in_week		= date("N",$start_booking_time);
						//get extra cost
						$db->setQuery("Select * from #__app_sch_employee_extra_cost where eid = '$eid' and (week_date = '$date_in_week' or week_date = '0')");
						//echo $db->getQuery();
						$extras = $db->loadObjectList();
						if(count($extras) > 0)
						{
							for($j1=0;$j1<count($extras);$j1++)
							{
								$extra = $extras[$j1];
								$stime = $extra->start_time;
								$etime = $extra->end_time;
								$stime = date("Y-m-d",$start_booking_time)." ".$stime.":00";
								$etime = date("Y-m-d",$start_booking_time)." ".$etime.":00";
								$stime = strtotime($stime);
								$etime = strtotime($etime);
								if($start_booking_time >= $stime && $start_booking_time <= $etime)
								{
									$extracost += $extra->extra_cost;
								}
							}
						}
						//incase you already setup to discount by number timeslot added
						$discount_by_timeslot = false;
						if($service->service_time_type == 1 && OSBHelper::havingTimeSlotsDiscount($service->id))
						{
						    //re-calculate total number timeslots
						    $db->setQuery("Select sum(nslots) from #__app_sch_temp_order_items where start_time = '$start_booking_time' and booking_date = '$booking_date' and order_id = '$order_id' and sid = '$sid'");
                            $total_nslots = (int)$db->loadResult();
							//find total timeslots of this service in current oder
                            if(OSBHelper::canAdjustPriceBasedTimeslots($sid, $total_nslots)) //having discount by timeslot yet?
                            {
                                $discount_by_timeslot = true;
                                //update cost of the existing item in this order
                               // $db->setQuery("Select a.* from #__app_sch_temp_order_items as a inner join #__app_sch_temp_orders as b on a.order_id = b.id where b.unique_cookie = '$unique_cookie' and a.sid = '$sid'");
							    $query->clear()
									->select('*')
									->from($db->quoteName('#__app_sch_temp_order_items'))
									->where($db->quoteName('start_time') . ' = ' . $db->quote($start_booking_time))
									->where($db->quoteName('booking_date') . ' = ' . $db->quote($booking_date))
									->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
									->where($db->quoteName('sid') . ' = ' . (int) $sid);

								$db->setQuery($query);
                                $temp_order_items = $db->loadObjectList();
								//print_r($temp_order_items);die();

								
                                foreach($temp_order_items as $temp_order_item)
                                {
                                    $already_discounted = $temp_order_item->already_discounted;
                                    $timeslots_cost     = $temp_order_item->timeslots_cost;
									$baseCost			= OSBHelper::returnServicePrice($sid, $temp_order_item->booking_date);
                                    //if($already_discounted == 0) //have not updated discount cost, avoid repeat update discount
									$number_slots       = $temp_order_item->nslots;
									$cost_per_slot      = $timeslots_cost/$number_slots;
									$cost_per_slot_new  = OSBHelper::discountBySlotsWithoutCheckingNumberSlots($sid, $baseCost, $total_nslots);
									$timeslots_cost_new = $cost_per_slot_new*$number_slots;
									$total_cost         = $timeslots_cost_new + $temp_order_item->other_cost;
									if($total_cost < 0)
									{
										$total_cost		= 0;
									}
									$db->setQuery("Update #__app_sch_temp_order_items set `already_discounted` = '1',`timeslots_cost`= '$timeslots_cost_new',`total_cost` = '$total_cost' where id = '$temp_order_item->id'");
									$db->execute();
                                }
                            }
						}

						
						//come back to current item
                        //$timeslots_cost = OSBHelper::returnServicePrice($service->id,date("Y-m-d",$start_booking_time),$total_nslots,0,$discount_by_timeslot,$start_booking_time)*$nslots;
						$db->setQuery("Select timeslots_cost from #__app_sch_temp_order_items where id = '$order_item_id'");
						$timeslots_cost = $db->loadResult();
						$other_cost	= ($employee->additional_price + $extracost)*$nslots + $extrafieldcost;
						$total_cost = $timeslots_cost + $other_cost;
						if($discount_by_timeslot)
                        {
                            $already_discounted = 1;
                        }
                        else
                        {
                            $already_discounted = 0;
                        }
						if($total_cost < 0)
						{
							$total_cost		= 0;
						}
						$fields = [
							$db->quoteName('already_discounted') . ' = ' . (float) $already_discounted,
							$db->quoteName('other_cost') . ' = ' . (float) $other_cost,
							$db->quoteName('total_cost') . ' = ' . (float) $total_cost
						];

						// Điều kiện WHERE
						$conditions = [
							$db->quoteName('id') . ' = ' . (int) $order_item_id
						];

						// Tạo truy vấn UPDATE
						$query = $db->getQuery(true);
						$query->clear()
							->update($db->quoteName('#__app_sch_temp_order_items'))
							->set($fields)
							->where($conditions);

						$db->setQuery($query);
						$db->execute();
					}
					//empty from temp temp data table
					HelperOSappscheduleCommon::removeTempSlots();
				
					echo "1111";
					if($configClass['using_cart'] == 1 || $configClass['using_cart'] == 2)
					{
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}
					else
					{
						echo Route::_('index.php?option=com_osservicesbooking&task=form_step1&vid='.$vid.'&category_id='.$category_id.'&employee_id='.$employee_id.'&date_from='.$date_from.'&date_to='.$date_to.'&Itemid='.$itemid);
					}
					echo "@3333";
					//echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART');
					self::showInformPopup();
					echo "2222";
					OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
				}
				else
				{
					//cannot book
					echo "1111";
					if($configClass['using_cart'] == 1 || $configClass['using_cart'] == 2)
					{
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}else{
						echo "#";
					}
					echo "@3333";
					echo "2222";
					OSappscheduleInformation::showError($sid,$eid,$errorArr,$vid);
				}
			}
			else
			{ 
				//time slot == 0 [normal]
				$additional_information	= $_GET['additional_information'];
				$extraFields = explode("@",$additional_information);
				$bookingData = [];
				
				if($configClass['allow_multiple_timeslots'] == 1)
				{
					if($repeat != "")
					{ //prepare data for the repeat booking
						$repeatArr = explode("|",$repeat);
						$repeat_type  = $repeatArr[0];
						$repeat_to    = $repeatArr[1];
						$repeatDate   = HelperOSappscheduleCalendar::calculateBookingDate($booking_date,$repeat_to,$repeat_type);
						if(count($repeatDate) > 0)
						{	
							for($j=0; $j< count($select_itemsArr); $j++)
							{
								for($i=0;$i<count($repeatDate);$i++)
								{
									$rdate                          = $repeatDate[$i];

									$count                          = count($bookingData);
									$item                           = $select_itemsArr[$j];
									$item                           = explode("-",$item);

									$bookingData[$count]			= self::buildItemObj($item, $rdate, $additional_information, $nslots, $sid, $eid, $vid, 'R', $repeat_type, $repeat_to, $i);
								}
							}
						}
					}
					else
					{
						for($i=0;$i< count($select_itemsArr); $i++)
						{
							$item                                   = $select_itemsArr[$i];
							$item                                   = explode("-",$item);
							$bookingData[count($bookingData)]					= self::buildItemObj($item, '', $additional_information, $nslots, $sid, $eid, $vid, 'I', 0, 0, 0);
						}
					}
				}
				else
				{
					if($repeat != "")
					{
					    //prepare data for the repeat booking
						$repeatArr      = explode("|",$repeat);
						$repeat_type    = $repeatArr[0];
						$repeat_to      = $repeatArr[1];
						$repeatDate     = HelperOSappscheduleCalendar::calculateBookingDate($booking_date,$repeat_to,$repeat_type);
						if(count($repeatDate) > 0)
						{
							for($i=0;$i<count($repeatDate);$i++)
							{
								$rdate                          = $repeatDate[$i];
								
								$bookingData[count($bookingData)]			= self::buildItemObj([], $rdate, $additional_information, $nslots, $sid, $eid, $vid, 'R', $repeat_type, $repeat_to, $i, $start_booking_time, $end_booking_time);

							}
						}
					}
					else
					{
						$bookingData[0]							= self::buildItemObj([], '', $additional_information, $nslots, $sid, $eid, $vid, 'I', 0, 0 , 0 , $start_booking_time, $end_booking_time);
					}
				}


				$canbook = 1;
				//Booking data array
				for($i=0;$i<count($bookingData);$i++)
				{
					$extracost = 0;
					$book = $bookingData[$i];
				
					$book_start_booking_date = $book->start_time;
					$book_end_booking_time   = $book->end_time;
					$temp_start_min 		 = intval(date("i",$book_start_booking_date));
					$temp_start_hour  		 = intval(date("H",$book_start_booking_date));
					$temp_end_min   		 = intval(date("i",$book_end_booking_time));
					$temp_end_hour  		 = intval(date("H",$book_end_booking_time));
					
					$sid					 = $bookingData[$i]->sid;
					$eid 					 = $bookingData[$i]->eid;
					$nslots					 = 1;
					$main_order_item		 = $bookingData[$i]->main_order_item;
					$additional_information  = $bookingData[$i]->additional_information;
					$parent_order_item		 = $bookingData[$i]->parent_order_item;
					$rand_value				 = $bookingData[$i]->rand_value;
					$order_type				 = $bookingData[$i]->order_type;
					$repeat_type			 = $bookingData[$i]->repeat_type;
					$number_recurring	     = $bookingData[$i]->number_recurring;
					
					//insert into temp temp data table
					if($i==0)
					{
						$parent_id          = 0;
					}else{
						$parent_id          = 1;
					}
					$columns = [
						'parent_id', 'unique_cookie', 'sid', 'eid', 'vid', 
						'start_time', 'end_time', 'booking_date', 'nslots', 
						'params', 'main_order_item', 'parent_order_item', 
						'rand_value', 'order_type', 'repeat_type', 'number_recurring'
					];

					$values = [
						(int) $parent_id, $db->quote($unique_cookie), (int) $sid, (int) $eid, (int) $vid,
						$db->quote($book_start_booking_date), $db->quote($book_end_booking_time), $db->quote($book->date), (int) $nslots,
						$db->quote($repeat), (int) $main_order_item, (int) $parent_order_item,
						$db->quote($rand_value), $db->quote($order_type), $db->quote($repeat_type), (int) $number_recurring
					];

					// Tạo truy vấn INSERT
					$query->clear()
						->insert($db->quoteName('#__app_sch_temp_temp_order_items'))
						->columns($db->quoteName($columns))
						->values(implode(',', $values));

					$db->setQuery($query);
					$db->execute();

					$order_item_id = $db->insertID();
					
					if(count($extraFields) > 0)
					{
						for($j=0;$j<count($extraFields);$j++)
						{
							$field          = $extraFields[$j];
							$field          = explode("-",$field);
							$field_id       = $field[0];
							if($field_id > 0)
							{
								$field_values = $field[1];
								$field_values = explode(",",$field_values);
								if(count($field_values) > 0)
								{
									for($l=0;$l<count($field_values);$l++)
									{
										$value = $field_values[$l];
										if((int) $value > 0)
										{
											$columns = ['order_item_id', 'field_id', 'option_id'];

											$values = [
												(int) $order_item_id,
												(int) $field_id,
												(int) $value
											];

											// Tạo truy vấn INSERT
											$query->clear()
												->insert($db->quoteName('#__app_sch_temp_temp_order_field_options'))
												->columns($db->quoteName($columns))
												->values(implode(',', $values));

											$db->setQuery($query);
											$db->execute();

											//haven't checked the conflict booked timeslot
											//therefore, check extras and update into #__app_sch_temp_temp_order_items
											//update column end_time
											$db->setQuery("Select field_extras from #__app_sch_field_options where id = '$value'");
											$field_extras = (int) $db->loadResult();
											if($field_extras > 0)
											{
												$field_extras = 60*$field_extras;
												$book_end_booking_time += $field_extras;
												$fields = [
													$db->quoteName('end_time') . ' = ' . $db->quote($book_end_booking_time)
												];

												// Điều kiện WHERE
												$conditions = [
													$db->quoteName('id') . ' = ' . (int) $order_item_id
												];

												// Tạo truy vấn UPDATE
												$query->clear()
													->update($db->quoteName('#__app_sch_temp_temp_order_items'))
													->set($fields)
													->where($conditions);

												$db->setQuery($query);
												$db->execute();
											}
										}
									}
								}
							}
						}
					}
					//calculate the cost of the item
				}
				//die();
				//end booking array
				//checking again
				//with each booking date need to check
				//if the custom time slot : check to see if is the any time slots available
				//if the normal time slot : check to see if someone book the slot already
				//check if it is offline date of service
				//check if it is the rest day
				//check if it isn't working day of employee
				
				$db->setQuery("Select * from #__app_sch_temp_temp_order_items where unique_cookie like '$unique_cookie'");
				$rows                       = $db->loadObjectList();
				//print_r($rows);
				//die();
				if(count($rows) > 0){
					$errorArr               = [];
					for($i=0;$i<count($rows);$i++)
					{
						$row                = $rows[$i];
						$config             = new JConfig();
						$offset             = $config->offset;
						date_default_timezone_set($offset);
						//check number of slots. 
						if(!HelperOSappscheduleCalendar::checkSlots($row))
						{
							$canbook        = 0;
							$errorArr[count($errorArr)] = $row;
						}
					}
				}
				//die();
				//can book ?
				if($canbook == 1)
				{
					
					// Lấy số lượng time slots duy nhất
					$query->clear()
						->select('COUNT(DISTINCT start_time)')
						->from($db->quoteName('#__app_sch_temp_temp_order_items'))
						->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie))
						->where($db->quoteName('sid') . ' = ' . (int) $sid)
						->where($db->quoteName('booking_date') . ' = ' . $db->quote($booking_date));

					$db->setQuery($query);
					$tempTimeslots = $db->loadResult();

					// Lấy danh sách start_time duy nhất
					$query->clear()
						->select('DISTINCT ' . $db->quoteName('start_time'))
						->from($db->quoteName('#__app_sch_temp_temp_order_items'))
						->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie))
						->where($db->quoteName('sid') . ' = ' . (int) $sid)
						->where($db->quoteName('eid') . ' = ' . (int) $eid)
						->where($db->quoteName('booking_date') . ' = ' . $db->quote($booking_date));

					$db->setQuery($query);
					$selectedTimeslots = $db->loadColumn();

					// Lấy số lượng time slots đã đặt trong temp_order_items
					$query->clear()
						->select('COUNT(DISTINCT a.start_time)')
						->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
						->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . $db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id'))
						->where($db->quoteName('b.unique_cookie') . ' = ' . $db->quote($unique_cookie))
						->where($db->quoteName('a.sid') . ' = ' . (int) $sid)
						->where($db->quoteName('a.booking_date') . ' = ' . $db->quote($booking_date));

					if (!empty($sqlTimeslot)) {
						$query->where($sqlTimeslot);
					}

					$db->setQuery($query);
					$temp1Timeslots = $db->loadResult();

					// Lấy danh sách start_time đã đặt
					$query->clear()
						->select('DISTINCT a.start_time')
						->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
						->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . $db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id'))
						->where($db->quoteName('b.unique_cookie') . ' = ' . $db->quote($unique_cookie))
						->where($db->quoteName('a.sid') . ' = ' . (int) $sid)
						->where($db->quoteName('a.eid') . ' = ' . (int) $eid)
						->where($db->quoteName('a.booking_date') . ' = ' . $db->quote($booking_date));

					if (!empty($sqlTimeslot)) {
						$query->where($sqlTimeslot);
					}

					$db->setQuery($query);
					$selectedTimeslots1 = $db->loadColumn();

					// Kiểm tra nếu người dùng đã đăng nhập, lấy time slots đã đặt
					if ($user->id > 0) {
						$query->clear()
							->select('COUNT(DISTINCT a.start_time)')
							->from($db->quoteName('#__app_sch_order_items', 'a'))
							->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON ' . $db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id'))
							->where($db->quoteName('b.user_id') . ' = ' . (int) $user->id)
							->where($db->quoteName('a.sid') . ' = ' . (int) $sid)
							->where($db->quoteName('a.booking_date') . ' = ' . $db->quote($booking_date));

						if (!empty($sqlTimeslot)) {
							$query->where($sqlTimeslot);
						}
						if (!empty($sqlTimeslot1)) {
							$query->where($sqlTimeslot1);
						}

						$db->setQuery($query);
						$bookedTimeslots = $db->loadResult();
					}


                    if($tempTimeslots + $temp1Timeslots + $bookedTimeslots > (int)$service->max_timeslots && (int)$service->max_timeslots > 0)
                    {
                            HelperOSappscheduleCommon::removeTempSlots();
                            echo "1111";
                            if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2))
                            {
                                OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
                            }
                            else
                            {
                                echo "#";
                            }
                            echo "@3333";
                            echo sprintf(Text::_('OS_YOU_CANNOT_ADD_TIMESLOTS_TO_CART'),$service->max_timeslots);
                            echo "2222";
                            OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
                            return false;
                    }
					$db->setQuery("SELECT COUNT(id) FROM #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
					$count                  = $db->loadResult();
					if($count == 0)
					{
						//insert into order temp table
						$columns = ['unique_cookie', 'user_id', 'created_on'];

						$values = [
							$db->quote($unique_cookie),
							(int) $user->id,
							time()
						];

						// Tạo truy vấn INSERT
						$query->clear()
							->insert($db->quoteName('#__app_sch_temp_orders'))
							->columns($db->quoteName($columns))
							->values(implode(',', $values));

						$db->setQuery($query);
						$db->execute();
						$order_id           = $db->insertID();
					}else{
						$db->setQuery("SELECT id FROM #__app_sch_temp_orders WHERE unique_cookie LIKE '$unique_cookie'");
						$order_id           = $db->loadResult();
					}
					//echo $order_id;die();
					//print_r($rows);die();
					//update employee and time
					for($j=0;$j<count($rows);$j++)
					{
						$extracost          = 0;
						$extrafieldcost		= 0;
						$row                = $rows[$j];
						$start_booking_time = $row->start_time;
						$end_booking_time   = $row->end_time;
						$booking_date		= $row->booking_date;
						$main_order_item	= $row->main_order_item;
						$parent_order_item  = $row->parent_order_item;
						$rand_value			= $row->rand_value;
						$order_type			= $row->order_type;
						$number_recurring   = $row->number_recurring;
						$repeat_type		= $row->repeat_type;
						$nslots 			= 1;

						// Định nghĩa cột cần insert
						$columns = [
							'order_id', 'sid', 'eid', 'vid', 'start_time', 'end_time', 'booking_date',
							'nslots', 'params', 'main_order_item', 'parent_order_item', 'rand_value',
							'order_type', 'repeat_type', 'number_recurring'
						];

						$values = [
							(int) $order_id,
							(int) $sid,
							(int) $eid,
							(int) $vid,
							$db->quote($start_booking_time),
							$db->quote($end_booking_time),
							$db->quote($booking_date),
							(int) $nslots,
							$db->quote($repeat),
							(int) $main_order_item,
							(int) $parent_order_item,
							$db->quote($rand_value),
							(int) $order_type,
							(int) $repeat_type,
							(int) $number_recurring
						];

						// Tạo truy vấn INSERT
						$query->clear()
							->insert($db->quoteName('#__app_sch_temp_order_items'))
							->columns($db->quoteName($columns))
							->values(implode(',', $values));

						$db->setQuery($query);
						$db->execute();
						$order_item_id = $db->insertID();
						//update fields
						if(count($extraFields) > 0)
						{
							for($i=0;$i<count($extraFields);$i++)
							{
								$field      = $extraFields[$i];
								$field      = explode("-",$field);
								$field_id   = $field[0];
								if($field_id > 0)
								{
									$field_values = $field[1];
									$field_values  = explode(",",$field_values);
									if(count($field_values) > 0)
									{
										for($l=0;$l<count($field_values);$l++)
										{
											$value = $field_values[$l];
											if((int) $value > 0)
											{
												

												// Thêm dữ liệu vào bảng #__app_sch_temp_order_field_options
												$columns = ['order_item_id', 'field_id', 'option_id'];
												$values  = [(int) $order_item_id, (int) $field_id, (int) $value];

												$query->clear()
													->insert($db->quoteName('#__app_sch_temp_order_field_options'))
													->columns($db->quoteName($columns))
													->values(implode(',', $values));

												$db->setQuery($query);
												$db->execute();

												// Lấy dữ liệu từ bảng #__app_sch_field_options
												$query->clear()
													->select('*')
													->from($db->quoteName('#__app_sch_field_options'))
													->where($db->quoteName('id') . ' = ' . (int) $value);

												$db->setQuery($query);
												$fieldOption = $db->loadObject();

												//if($fieldOption->additional_price > 0){
												if(OSBHelper::getCostBaseSeats($field_id) == 1)
												{
													$extracost += $fieldOption->additional_price;
												}
												else
												{
													$extrafieldcost += $fieldOption->additional_price;
												}
												//}
												$field_extras = $fieldOption->field_extras;
												if($field_extras > 0)
												{
													$field_extras = 60*$field_extras;
													$end_booking_time += $field_extras;
													$fields = [
														$db->quoteName('end_time') . ' = ' . $db->quote($end_booking_time)
													];

													$conditions = [
														$db->quoteName('id') . ' = ' . (int) $order_item_id
													];

													// Tạo truy vấn UPDATE
													$query->clear()
														->update($db->quoteName('#__app_sch_temp_temp_order_items'))
														->set($fields)
														->where($conditions);

													$db->setQuery($query);
													$db->execute();
												}
											}
										}
									}
								}
							}
						}
						//calculate the cost of the item


						// Chọn dữ liệu từ bảng #__app_sch_employee và #__app_sch_employee_service
						$query->clear()
							->select([
								'a.*',
								'b.additional_price'
							])
							->from($db->quoteName('#__app_sch_employee', 'a'))
							->innerJoin($db->quoteName('#__app_sch_employee_service', 'b') . ' ON a.id = b.employee_id')
							->where([
								$db->quoteName('a.id') . ' = ' . (int) $eid,
								$db->quoteName('b.service_id') . ' = ' . (int) $sid
							]);

						// Thực hiện truy vấn
						$db->setQuery($query);
						$employee = $db->loadObject();

						$date_in_week		= date("N",$start_booking_time);
						//get extra cost
						
						$query->clear()
							->select('*')
							->from($db->quoteName('#__app_sch_employee_extra_cost'))
							->where([
								$db->quoteName('eid') . ' = ' . (int) $eid,
								'(' . $db->quoteName('week_date') . ' = ' . (int) $date_in_week . ' OR ' . $db->quoteName('week_date') . ' = 0)'
							]);

						// Thực hiện truy vấn
						$db->setQuery($query);
						$extras = $db->loadObjectList();

						if(count($extras) > 0){
							for($j1=0;$j1<count($extras);$j1++)
							{
								$extra = $extras[$j1];
								$stime = $extra->start_time;
								$etime = $extra->end_time;
								$stime = date("Y-m-d",$start_booking_time)." ".$stime.":00";
								$etime = date("Y-m-d",$start_booking_time)." ".$etime.":00";
								$stime = strtotime($stime);
								$etime = strtotime($etime);
								if(($start_booking_time >= $stime) && ($start_booking_time <= $etime))
								{
									$extracost += $extra->extra_cost;
								}
							}
						}
						
						$total = (OSBHelper::returnServicePrice($service->id,date("Y-m-d",$start_booking_time),$nslots, $employee->id, false, $start_booking_time) +  $extracost)*$nslots + $extrafieldcost;

						if($total < 0)
						{
							$total		= 0;
						}
						$db->setQuery("Update #__app_sch_temp_order_items set `total_cost` = '$total' where id = '$order_item_id'");
						$db->execute();
					}
					
					//empty from temp temp data table
					HelperOSappscheduleCommon::removeTempSlots();
					echo "1111";
					
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2))
					{
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}
					else
					{
						echo Route::_('index.php?option=com_osservicesbooking&task=form_step1&vid='.$vid.'&category_id='.$category_id.'&employee_id='.$employee_id.'&date_from='.$date_from.'&date_to='.$date_to.'&Itemid='.$itemid);
					}
					echo "@3333";
					//echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART');
					self::showInformPopup();
					echo "2222";
					//OsAppscheduleAjax::loadEmployee($sid,$eid,$date,$vid);
					OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
				}
				else
				{
				    //cannot book
					echo "1111";
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2))
					{
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}
					else
					{
						echo "#";
					}
					echo "@3333";
					echo "2222";
					OSappscheduleInformation::showError($sid,$eid,$errorArr,$vid);
					
				}
			}
		}
		else
		{
		    //only need to check update_temp_table = 0
		    $canbook = 1;
			if($service->service_time_type == 1)
			{
				//checking again
				$db->setQuery("Select * from #__app_sch_temp_temp_order_items where unique_cookie like '$unique_cookie'");
				$rows = $db->loadObjectList();
				if(count($rows) > 0)
				{
					$errorArr = [];
					for($i=0;$i<count($rows);$i++)
					{
						$row = $rows[$i];
						//check number of slots. 
						if(!HelperOSappscheduleCalendar::checkSlots($row))
						{
							$canbook = 0;
							$errorArr[count($errorArr)] = HelperOSappscheduleCalendar::returnSlots($row);
						}
					}
				}
				//can book ?
				if($canbook == 1)
				{
					$db->setQuery("SELECT COUNT(id) FROM #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
					$count = $db->loadResult();
					if($count == 0)
					{
						//insert into order temp table
						
						$columns = ['unique_cookie', 'user_id', 'created_on'];
						$values = [
							$db->quote($unique_cookie),
							(int) $user->id,
							time()
						];

						// Tạo truy vấn INSERT
						$query->clear()
							->insert($db->quoteName('#__app_sch_temp_orders'))
							->columns($db->quoteName($columns))
							->values(implode(',', $values));

						// Thực hiện truy vấn
						$db->setQuery($query);
						$db->execute();

						// Lấy ID của bản ghi vừa chèn
						$order_id = $db->insertid();

					}
					else
					{
						$query->clear()
							->select($db->quoteName('id'))
							->from($db->quoteName('#__app_sch_temp_orders'))
							->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

						// Thực hiện truy vấn
						$db->setQuery($query);
						$order_id = $db->loadResult();
					}
					
					//update employee and time
					for($j=0;$j<count($rows);$j++)
					{
						$extracost			= 0;
						$extrafieldcost		= 0;
						$row = $rows[$j];
						$start_booking_time = $row->start_time;
						$end_booking_time   = $row->end_time;
						$booking_date		= $row->booking_date;
						$nslots 			= $row->nslots;
						$main_order_item    = $row->main_order_item;
						$parent_order_item  = $row->parent_order_item;
						$rand_value			= $row->rand_value;
						$order_type			= $row->order_type;
						$number_recurring   = $row->number_recurring;
						$repeat_type		= $row->repeat_type;

						$columns = [
							'order_id', 'sid', 'eid', 'vid', 'start_time', 'end_time', 'booking_date', 
							'nslots', 'params', 'main_order_item', 'parent_order_item', 
							'rand_value', 'order_type', 'repeat_type', 'number_recurring'
						];

						$values = [
							(int) $order_id,
							(int) $sid,
							(int) $eid,
							(int) $vid,
							$db->quote($start_booking_time),
							$db->quote($end_booking_time),
							$db->quote($booking_date),
							(int) $nslots,
							$db->quote($repeat),
							(int) $main_order_item,
							(int) $parent_order_item,
							$db->quote($rand_value),
							(int) $order_type,
							(int) $repeat_type,
							(int) $number_recurring
						];

						// Tạo truy vấn INSERT
						$query->clear()
							->insert($db->quoteName('#__app_sch_temp_order_items'))
							->columns($db->quoteName($columns))
							->values(implode(',', $values));

						// Thực hiện truy vấn
						$db->setQuery($query);
						$db->execute();

						// Lấy ID của bản ghi vừa chèn
						$order_item_id = $db->insertid();

						// Truy vấn danh sách extra fields
						$query->clear()
							->select('*')
							->from($db->quoteName('#__app_sch_temp_temp_order_field_options'))
							->where($db->quoteName('order_item_id') . ' = ' . (int) $order_item_id);

						$db->setQuery($query);
						$extraFields = $db->loadObjectList();

						if(count($extraFields) > 0)
						{
							for($i=0;$i<count($extraFields);$i++)
							{
								$field = $extraFields[$i];

								// Dữ liệu cần chèn
								$columns = ['order_item_id', 'field_id', 'option_id'];
								$values = [
									(int) $row->id,
									(int) $field->field_id,
									(int) $field->option_id
								];

								// Tạo truy vấn INSERT
								$query->clear()
									->insert($db->quoteName('#__app_sch_temp_order_field_options'))
									->columns($db->quoteName($columns))
									->values(implode(',', $values));

								// Thực hiện truy vấn
								$db->setQuery($query);
								$db->execute();

								// Truy vấn lấy thông tin của field option
								$query->clear()
									->select('*')
									->from($db->quoteName('#__app_sch_field_options'))
									->where($db->quoteName('id') . ' = ' . (int) $field->option_id);

								$db->setQuery($query);
								$fieldOption = $db->loadObject();


								
								if(OSBHelper::getCostBaseSeats($field->field_id) == 1)
								{
									$extracost += $fieldOption->additional_price;
								}
								else
								{
									$extrafieldcost += $fieldOption->additional_price;
								}
								//}
								$field_extras = (int)$fieldOption->field_extras;
								if($field_extras > 0)
								{
									$field_extras = 60*$field_extras;
									$end_booking_time += $field_extras;
									

									// Dữ liệu cần cập nhật
									$fields = [
										$db->quoteName('end_time') . ' = ' . $db->quote($end_booking_time)
									];

									// Điều kiện WHERE
									$conditions = [
										$db->quoteName('id') . ' = ' . (int) $order_item_id
									];

									// Tạo truy vấn UPDATE
									$query->clear()
										->update($db->quoteName('#__app_sch_temp_temp_order_items'))
										->set($fields)
										->where($conditions);

									// Thực hiện truy vấn
									$db->setQuery($query);
									$db->execute();

								}
							}
						}
					

						// Lấy thông tin nhân viên và giá bổ sung
						$query->clear()
							->select(['a.*', 'b.additional_price'])
							->from($db->quoteName('#__app_sch_employee', 'a'))
							->join('INNER', $db->quoteName('#__app_sch_employee_service', 'b') . ' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.employee_id'))
							->where([
								$db->quoteName('a.id') . ' = ' . (int) $eid,
								$db->quoteName('b.service_id') . ' = ' . (int) $sid
							]);

						$db->setQuery($query);
						$employee = $db->loadObject();

						// Lấy ngày trong tuần từ thời gian đặt chỗ
						$date_in_week = date("N", $start_booking_time);

						// Lấy thông tin chi phí bổ sung
						$query->clear()
							->select('*')
							->from($db->quoteName('#__app_sch_employee_extra_cost'))
							->where($db->quoteName('eid') . ' = ' . (int) $eid)
							->where('(' . $db->quoteName('week_date') . ' = ' . (int) $date_in_week . ' OR ' . $db->quoteName('week_date') . ' = 0)');

						$db->setQuery($query);
						$extras = $db->loadObjectList();

						if(count($extras) > 0)
						{
							for($j=0;$j<count($extras);$j++)
							{
								$extra = $extras[$j];
								$stime = $extra->start_time;
								$etime = $extra->end_time;
								$stime = date("Y-m-d",$start_booking_time)." ".$stime.":00";
								$etime = date("Y-m-d",$start_booking_time)." ".$etime.":00";
								$stime = strtotime($stime);
								$etime = strtotime($etime);
								if(($start_booking_time >= $stime) && ($start_booking_time <= $etime))
								{
									$extracost += $extra->extra_cost;
								}
							}
						}
						$total = (OSBHelper::returnServicePrice($service->id,date("Y-m-d",$start_booking_time), $nslots, $employee->id, false, $start_booking_time) + $extracost)*$nslots + $extrafieldcost;
						if($total < 0)
						{
							$total		= 0;
						}
						$db->setQuery("Update #__app_sch_temp_order_items set `total_cost` = '$total' where id = '$order_item_id'");
						$db->execute();
					}
					//empty from temp temp data table
					HelperOSappscheduleCommon::removeTempSlots();
				
					echo "1111";
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2))
					{
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}else{
						echo Route::_('index.php?option=com_osservicesbooking&task=form_step1&vid='.$vid.'&category_id='.$category_id.'&employee_id='.$employee_id.'&date_from='.$date_from.'&date_to='.$date_to.'&Itemid='.$itemid);
					}
					echo "@3333";
					//echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART');
					self::showInformPopup();
					echo "2222";
					//OsAppscheduleAjax::loadEmployee($sid,$eid,$date,$vid);
					//echo $employee_id;

					OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid);
					
				}
				else
				{//cannot book
					echo "1111";
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2)){
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}else{
						echo "#";
					}
					echo "@3333";
					echo "2222";
					OSappscheduleInformation::showError($sid,$eid,$errorArr,$vid);
					
				}
			}
			else
			{
			    $db->setQuery("Select * from #__app_sch_temp_temp_order_items where unique_cookie like '$unique_cookie'");
				$rows = $db->loadObjectList();
				if(count($rows) > 0)
				{
					$errorArr = [];
					for($i=0;$i<count($rows);$i++)
					{
						$row = $rows[$i];
						//check number of slots. 
						if(!HelperOSappscheduleCalendar::checkSlots($row))
						{
							$canbook = 0;
							$errorArr[count($errorArr)] = $row;
						}
					}
				}
				
				if($canbook == 1)
				{
					

					// Kiểm tra xem đơn hàng tạm đã tồn tại chưa
					$query->clear()
						->select('COUNT(id)')
						->from($db->quoteName('#__app_sch_temp_orders'))
						->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

					$db->setQuery($query);
					$count = (int) $db->loadResult();

					if ($count === 0) {
						// Chèn đơn hàng tạm mới
						$query->clear()
							->insert($db->quoteName('#__app_sch_temp_orders'))
							->columns([$db->quoteName('unique_cookie'), $db->quoteName('created_on')])
							->values($db->quote($unique_cookie) . ', ' . (int) time());

						$db->setQuery($query);
						$db->execute();
						$order_id = $db->insertid();
					} else {
						// Lấy order_id nếu đã tồn tại
						$query->clear()
							->select('id')
							->from($db->quoteName('#__app_sch_temp_orders'))
							->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

						$db->setQuery($query);
						$order_id = $db->loadResult();
					}

					
					//update employee and time
					for($j=0;$j<count($rows);$j++)
					{
						$extracost			= 0;
						$extrafieldcost		= 0;
						$row = $rows[$j];
						$start_booking_time = $row->start_time;
						$end_booking_time   = $row->end_time;
						$booking_date		= $row->booking_date;
						$main_order_item    = $row->main_order_item;
						$parent_order_item  = $row->parent_order_item;
						$rand_value			= $row->rand_value;
						$order_type			= $row->order_type;
						$number_recurring   = $row->number_recurring;
						$repeat_type		= $row->repeat_type;
						$nslots 			= 0;

						// Chèn vào bảng `#__app_sch_temp_order_items`
						$columns = [
							'order_id', 'sid', 'eid', 'vid', 'start_time', 'end_time', 
							'booking_date', 'nslots', 'params', 'main_order_item', 
							'parent_order_item', 'rand_value', 'order_type', 'repeat_type', 
							'number_recurring'
						];

						$values = [
							(int) $order_id, (int) $sid, (int) $eid, (int) $vid, 
							(int) $start_booking_time, (int) $end_booking_time, 
							$db->quote($booking_date), (int) $nslots, $db->quote($repeat), 
							(int) $main_order_item, (int) $parent_order_item, 
							$db->quote($rand_value), (int) $order_type, (int) $repeat_type, 
							(int) $number_recurring
						];

						$query->clear()->insert($db->quoteName('#__app_sch_temp_order_items'))
							->columns($db->quoteName($columns))
							->values(implode(',', $values));

						$db->setQuery($query);
						$db->execute();
						$order_item_id = $db->insertid();

						// Lấy danh sách extra fields
						$query->clear()
							->select('*')
							->from($db->quoteName('#__app_sch_temp_temp_order_field_options'))
							->where($db->quoteName('order_item_id') . ' = ' . (int) $row->id);

						$db->setQuery($query);
						$extraFields = $db->loadObjectList();

						if(count($extraFields) > 0)
						{
							for($i=0;$i<count($extraFields);$i++)
							{
								$field = $extraFields[$i];
								
								$columns = ['order_item_id', 'field_id', 'option_id'];
								$values = [
									(int) $row->id, 
									(int) $field->field_id, 
									(int) $field->option_id
								];

								// Xây dựng truy vấn INSERT
								$query->clear()->insert($db->quoteName('#__app_sch_temp_order_field_options'))
									->columns($db->quoteName($columns))
									->values(implode(',', $values));

								$db->setQuery($query);
								$db->execute();


								$query->clear()
									->select('*')
									->from($db->quoteName('#__app_sch_field_options'))
									->where($db->quoteName('id') . ' = ' . (int) $field->option_id);

								$db->setQuery($query);
								$fieldOption = $db->loadObject();
								//if($fieldOption->additional_price > 0){
								if(OSBHelper::getCostBaseSeats($field->field_id) == 1)
								{
									$extracost += $fieldOption->additional_price;
								}
								else
								{
									$extrafieldcost += $fieldOption->additional_price;
								}
								//}

								$field_extras = (int)$fieldOption->field_extras;
								if($field_extras > 0)
								{
									$field_extras = 60*$field_extras;
									$end_booking_time += $field_extras;
									$db->setQuery("Update #__app_sch_temp_temp_order_items set `end_time` = '$end_booking_time' where id = '$order_item_id'");
									$db->execute();
								}
							}
						}

					

						// Lấy thông tin nhân viên và giá bổ sung
						$query->clear()
							->select('a.*, b.additional_price')
							->from($db->quoteName('#__app_sch_employee', 'a'))
							->join('INNER', $db->quoteName('#__app_sch_employee_service', 'b') . ' ON a.id = b.employee_id')
							->where($db->quoteName('a.id') . ' = ' . (int) $eid)
							->where($db->quoteName('b.service_id') . ' = ' . (int) $sid);

						$db->setQuery($query);
						$employee = $db->loadObject();

						// Lấy chi phí bổ sung của nhân viên
						$date_in_week = date("N", $start_booking_time);

						$query->clear()
							->select('*')
							->from($db->quoteName('#__app_sch_employee_extra_cost'))
							->where($db->quoteName('eid') . ' = ' . (int) $eid)
							->where('(' . $db->quoteName('week_date') . ' = ' . (int) $date_in_week . ' OR ' . $db->quoteName('week_date') . ' = 0)');

						$db->setQuery($query);
						$extras = $db->loadObjectList();

						if(count($extras) > 0)
						{
							for($j=0;$j<count($extras);$j++)
							{
								$extra = $extras[$j];
								$stime = $extra->start_time;
								$etime = $extra->end_time;
								$stime = date("Y-m-d",$start_booking_time)." ".$stime.":00";
								$etime = date("Y-m-d",$start_booking_time)." ".$etime.":00";
								$stime = strtotime($stime);
								$etime = strtotime($etime);
								if($start_booking_time >= $stime && $start_booking_time <= $etime)
								{
									$extracost += $extra->extra_cost;
								}
							}
						}
						$total = (OSBHelper::returnServicePrice($service->id,date("Y-m-d",$start_booking_time), $nslots, $employee->id, false, $start_booking_time) + $extracost)*$nslots + $extrafieldcost;
						if($total < 0)
						{
							$total		= 0;
						}
						

						// Cập nhật total_cost trong bảng #__app_sch_temp_order_items
						$query->clear()
							->update($db->quoteName('#__app_sch_temp_order_items'))
							->set($db->quoteName('total_cost') . ' = ' . $db->quote((float) $total))
							->where($db->quoteName('id') . ' = ' . (int) $order_item_id);

						$db->setQuery($query);
						$db->execute();


					}
					//empty from temp temp data table
					HelperOSappscheduleCommon::removeTempSlots();
				
					echo "1111";
					//echo $configClass['using_cart'];
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2)){
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}else{
						echo Route::_('index.php?option=com_osservicesbooking&task=form_step1&vid='.$vid.'&category_id='.$category_id.'&employee_id='.$employee_id.'&date_from='.$date_from.'&date_to='.$date_to.'&Itemid='.$itemid);
					}
					echo "@3333";
					self::showInformPopup();
					echo "2222";
					//OsAppscheduleAjax::loadEmployee($sid,$eid,$date,$vid);
					OsAppscheduleAjax::prepareLoadServices($option,intval($date[2]),intval($date[1]),intval($date[0]),$category_id,$employee_id,$vid,$sid,$eid,$count_services);
					
				}
				else
				{
					//cannot book
					echo "1111";
					if(($configClass['using_cart'] == 1) || ($configClass['using_cart'] == 2)){
						OsAppscheduleAjax::cart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to);
					}else{
						echo "#";
					}
					echo "@3333";
					echo "2222";
					OSappscheduleInformation::showError($sid,$eid,$errorArr,$vid);
					
				}
			}
		}
		
		exit();
	}
	
	/**
	 * Show Inform Popup
	 *
	 */
	public static function showInformPopup()
	{
		global $configClass, $mapClass, $jinput;
		$itemid = "";
		$itemid = $jinput->getInt('Itemid',0);
		if($itemid == 0 && (int) $configClass['checkout_itemid'] > 0)
		{
			$itemid				= $configClass['checkout_itemid'];
		}
		$itemid				= "&Itemid=".$itemid;
		if($configClass['use_js_popup'] == 0)
		{
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> msgDivInfoBox">
				<div class="<?php echo $mapClass['span12'];?>">
					<?php echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART'); ?>
					<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=form_step1'.$itemid);?>" class="btn <?php echo $configClass['header_style']?>"><?php echo Text::_('OS_CHECKOUT')?></a>
				</div>
			</div>
			<?php
		}
		else
		{
		?>
			<p><?php echo Text::_('OS_ITEM_HAS_BEEN_ADD_TO_CART'); ?></p>
			<BR />
			<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=form_step1'.$itemid);?>" class="btn <?php echo $configClass['header_style']?>"><?php echo Text::_('OS_CHECKOUT')?></a>
	    <?php
		}
	}
	
	static function removeItem($option)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		//$unique_cookie 		= $_COOKIE['unique_cookie'];
        $userdata           = "";
		$unique_cookie		= OSBHelper::getUniqueCookie();
		$sid 				= $jinput->getInt('sid');
		$orgSid				= $sid;
		$start_time			= $jinput->getInt('start_time');
		$end_time			= $jinput->getInt('end_time');
		$eid				= $jinput->getInt('eid');
		$itemid				= $jinput->getInt('itemid',0);
		$category_id		= $jinput->getInt('category_id',0);
		$employee_id		= $jinput->getInt('employee_id',0);
		$vid				= $jinput->getInt('vid',0);
		$date_from		 	= OSBHelper::getStringValue('date_from','');
		$date_to			= OSBHelper::getStringValue('date_to','');
		$count_services     = $jinput->getInt('count_services',0);
		
		$db 				= Factory::getContainer()->get('db');
		$query 				= $db->getQuery(true);
		$db->setQuery("Select id from #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
		$order_id 			= $db->loadResult();

		//get Information of this item
		if($configClass['enable_slots_discount'] == 1)
		{
		    $query->clear()
				->select($db->quoteName(['sid', 'nslots', 'booking_date', 'start_time']))
				->from($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('id') . ' = ' . (int) $itemid);

			$db->setQuery($query);
		    $orderItem      = $db->loadObject();
		    $sid            = $orderItem->sid;
		    $nslots         = $orderItem->nslots;
		    $booking_date   = $orderItem->booking_date;
		    $start_time     = $orderItem->start_time;
		    $query->clear()
				->select($db->quoteName(['service_time_type', 'discount_type']))
				->from($db->quoteName('#__app_sch_services'))
				->where($db->quoteName('id') . ' = ' . (int) $sid);

			$db->setQuery($query);
		    $service        = $db->loadObject();
		    $service_time_type = $service->service_time_type;
			
		    if($service_time_type == 1 && OSBHelper::havingTimeSlotsDiscount($sid))
            {
                $db->setQuery("Select sum(nslots) from #__app_sch_temp_order_items where order_id = '$order_id' and sid = '$sid'");
                $total_nslots = $db->loadResult();
				$remainTimeslots = $total_nslots - $nslots;
                //if(OSBHelper::canAdjustPriceBasedTimeslots($sid, $remainTimeslots))
                //{
                    //re-calculate price without discount
                    

					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_temp_order_items'))
						->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
						->where($db->quoteName('sid') . ' = ' . (int) $sid)
						->where($db->quoteName('id') . ' <> ' . (int) $itemid)
						->where($db->quoteName('booking_date') . ' = ' . $db->quote($booking_date))
						->where($db->quoteName('start_time') . ' = ' . (int) $start_time);

					$db->setQuery($query);
					

                    $rows   = $db->loadObjectList();
                    if(count($rows) > 0)
                    {
                        foreach ($rows as $row)
                        {
                            $baseCost = OSBHelper::returnServicePrice($sid, $booking_date, 1 , $row->eid, false, $start_time);
							$cost_per_slot_new  = OSBHelper::discountBySlotsWithoutCheckingNumberSlots($sid, $baseCost, $remainTimeslots);

							$timeslots_cost = $cost_per_slot_new*$row->nslots;

                            $total_cost     = $timeslots_cost + $row->other_cost;
							if($total_cost < 0)
							{
								$total_cost	= 0;
							}
                            

							// Tạo mảng dữ liệu cần cập nhật
							$fields = [
								$db->quoteName('timeslots_cost') . ' = ' . (float) $timeslots_cost,
								$db->quoteName('total_cost') . ' = ' . (float) $total_cost,
								$db->quoteName('already_discounted') . ' = 0'
							];

							// Xây dựng câu lệnh UPDATE
							$query->clear()
								->update($db->quoteName('#__app_sch_temp_order_items'))
								->set($fields)
								->where($db->quoteName('id') . ' = ' . (int) $row->id);

							$db->setQuery($query);
							$db->execute();

                        }
                    }
                //}
            }
		}
		

		// Xây dựng câu lệnh DELETE
		$query->clear()
			->delete($db->quoteName('#__app_sch_temp_order_items'))
			->where($db->quoteName('id') . ' = ' . (int) $itemid);

		$db->setQuery($query);
		$db->execute();



		$today = date("d-m-Y" ,HelperOSappscheduleCommon::getRealTime());
		$date  = explode("-",$today);
		
		$select_day 		= $jinput->getInt('select_day',intval(date("d",HelperOSappscheduleCommon::getRealTime())));
		$select_month 		= $jinput->getInt('select_month',intval(date("m",HelperOSappscheduleCommon::getRealTime())));
		$select_year 		= $jinput->getInt('select_year',intval(date("Y",HelperOSappscheduleCommon::getRealTime())));
		if(intval($select_day) == 0)
		{
			$select_day = intval(date("d",HelperOSappscheduleCommon::getRealTime()));
		}
		if(intval($select_month) == 0)
		{
			$select_month   = intval(date("m",HelperOSappscheduleCommon::getRealTime()));
		}
		if(intval($select_year) == 0)
		{
			$select_year    = intval(date("Y",HelperOSappscheduleCommon::getRealTime()));
		}
		//$select_date		= strtotime()
		echo "1111";
		OsAppscheduleAjax::cart($userdata,$vid, $category_id,$employee_id,$date_from,$date_to);
		echo "@3333";
		echo "2222";
		//OsAppscheduleAjax::loadEmployee($sid,$eid,$date);
		OsAppscheduleAjax::prepareLoadServices($option,$select_year,$select_month,$select_day,$category_id,$employee_id,$vid,$orgSid,$eid,$count_services);
		exit();
	}

	static function removeAllItem($option)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		//$unique_cookie 		= $_COOKIE['unique_cookie'];
        $userdata           = "";
		$unique_cookie		= OSBHelper::getUniqueCookie();
		$sid 				= $jinput->getInt('sid');
		$start_time			= $jinput->getInt('start_time');
		$end_time			= $jinput->getInt('end_time');
		$eid				= $jinput->getInt('eid');
		$category_id		= $jinput->getInt('category_id',0);
		$employee_id		= $jinput->getInt('employee_id',0);
		$vid				= $jinput->getInt('vid',0);
		$date_from		 	= OSBHelper::getStringValue('date_from','');
		$date_to			= OSBHelper::getStringValue('date_to','');
		$count_services     = $jinput->getInt('count_services',0);
		
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);

		// Lấy ID đơn hàng dựa trên unique_cookie
		$query->clear()
			->select($db->quoteName('id'))
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

		$db->setQuery($query);
		$order_id = $db->loadResult();

		if ($order_id) {
			// Xóa tất cả order items liên quan đến order_id
			$query->clear()
				->delete($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . ' = ' . (int) $order_id);

			$db->setQuery($query);
			$db->execute();
		}

		$today = date("d-m-Y" ,HelperOSappscheduleCommon::getRealTime());
		$date  = explode("-",$today);
		
		$select_day 		= $jinput->getInt('select_day',intval(date("d",HelperOSappscheduleCommon::getRealTime())));
		$select_month 		= $jinput->getInt('select_month',intval(date("m",HelperOSappscheduleCommon::getRealTime())));
		$select_year 		= $jinput->getInt('select_year',intval(date("Y",HelperOSappscheduleCommon::getRealTime())));
		if(intval($select_day) == 0)
		{
			$select_day = intval(date("d",HelperOSappscheduleCommon::getRealTime()));
		}
		if(intval($select_month) == 0)
		{
			$select_month   = intval(date("m",HelperOSappscheduleCommon::getRealTime()));
		}
		if(intval($select_year) == 0)
		{
			$select_year    = intval(date("Y",HelperOSappscheduleCommon::getRealTime()));
		}
		//$select_date		= strtotime()
		echo "1111";
		OsAppscheduleAjax::cart($userdata,$vid, $category_id,$employee_id,$date_from,$date_to);
		echo "@3333";
		echo "2222";
		
		//OsAppscheduleAjax::loadEmployee($sid,$eid,$date);
		OsAppscheduleAjax::prepareLoadServices($option,$select_year,$select_month,$select_day,$category_id,$employee_id,$vid,$sid,$eid,$count_services);
		exit();
	}
	

	static function checkCart($userdata,$vid,$category_id,$employee_id,$date_from,$date_to){
		global $mainframe,$mapClass,$configClass,$lang_suffix,$jinput;
		$db = Factory::getContainer()->get('db');
		$unique_cookie			= OSBHelper::getUniqueCookie();//$_COOKIE['unique_cookie'];
		//echo $unique_cookie;
		$task = $jinput->get('task','','string');
		if (!empty($unique_cookie)) {
			$query = $db->getQuery(true);

			// Kiểm tra xem có đơn hàng nào với unique_cookie không
			$query->clear()
				->select('COUNT(id)')
				->from($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

			$db->setQuery($query);
			$count_order = $db->loadResult();

			if ($count_order > 0) {
				// Lấy order_id dựa trên unique_cookie
				$query->clear()
					->select($db->quoteName('id'))
					->from($db->quoteName('#__app_sch_temp_orders'))
					->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

				$db->setQuery($query);
				$order_id = $db->loadResult();

				if ($order_id) {
					// Lấy danh sách order items dựa trên order_id
					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_temp_order_items'))
						->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
						->order($db->quoteName('booking_date'));

					$db->setQuery($query);
					$rows = $db->loadObjectList();

					if (!empty($rows)) {
						return true;
					}
				}
			}
		}

		return false;
	}
	
	/**
	 * Cart static function
	 *
	 */
	static function cart($userdata = [],$vid = 0,$category_id = 0,$employee_id = 0,$date_from = '',$date_to = '',$showing = 0)
	{
		global $mainframe,$mapClass,$configClass,$lang_suffix,$jinput,$languages;
		$languages  = OSBHelper::getLanguages();
		$db			= Factory::getContainer()->get('db');
		$query 		= $db->getQuery(true);
		$user		= Factory::getApplication()->getIdentity();
		$config		= new JConfig();
		$offset		= $config->offset;
		date_default_timezone_set($offset);
		$unique_cookie			= OSBHelper::getUniqueCookie();
		//echo $unique_cookie;
		$task = OSBHelper::getStringValue('task','');
		$sid		= $jinput->getInt('sid',0);
		$translatable = Multilanguage::isEnabled() && count($languages);
		//echo $task;
        if($unique_cookie != "")
		{
			if($translatable)
			{
				$params = ComponentHelper::getParams('com_languages');
				$defaultLanguage = $params->get('site', 'en-GB');

				$lang = Factory::getApplication()->getLanguage();
				$tag = $lang->getTag();
				if (!$tag) {
					$tag = 'en-GB';
				}
				
				if($tag == $defaultLanguage)
				{
					if((int)$configClass['checkout_itemid'] > 0)
					{
						$itemid = $configClass['checkout_itemid'];
					}
					else
					{
						$itemid = $jinput->getInt('Itemid');
					}
				}
				else
				{
					$prefix_language = substr($tag, 0, 2);
					if((int)$configClass['checkout_itemid_'.$prefix_language] > 0)
					{
						$itemid = $configClass['checkout_itemid_'.$prefix_language];
					}
					else
					{
						$itemid = $jinput->getInt('Itemid');
					}
				}
			}
			else
			{
				if((int)$configClass['checkout_itemid'] > 0)
				{
					$itemid = $configClass['checkout_itemid'];
				}
				else
				{
					$itemid = $jinput->getInt('Itemid');
				}
			}

            $db->setQuery("SELECT count(id) FROM #__app_sch_temp_orders WHERE unique_cookie like '$unique_cookie'");
            $count_order = $db->loadResult();
            if($count_order > 0)
			{
                

				// Lấy order_id từ bảng #__app_sch_temp_orders
				$query->clear()
					->select($db->quoteName('id'))
					->from($db->quoteName('#__app_sch_temp_orders'))
					->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));

				$db->setQuery($query);
				$order_id = $db->loadResult();

				if ($order_id) {
					// Lấy danh sách order items dựa trên order_id
					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_temp_order_items'))
						->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
						->order($db->quoteName('booking_date'));

					$db->setQuery($query);
					$rows = $db->loadObjectList();
				}

                if(count((array)$rows) > 0)
				{
                    $total = 0;
                    ?>
                    <table width="100%" id="osbcarttable">
                        <?php if ($task  != "form_step2" && $showing == 0)
						{
						?>
                        <tr>
                            <th style="text-align:right;" class="removeall">
                                 <?php echo Text::_('OS_REMOVE_ALL');?>
								 <a href="javascript:removeAllItem(<?php echo (int)$sid?>, <?php echo (int)$employee_id; ?>, <?php echo (int)$category_id; ?>, <?php echo (int)$vid; ?>);" title="<?php echo Text::_('OS_REMOVE_ITEM');?>" class="applink">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
									  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
									</svg>
								 </a>
                            </th>
                        </tr>
                        <?php }?>
                    <?php
                    //print_r($userdata);
                    for($i1=0;$i1<count($rows);$i1++)
                    {
                        $row = $rows[$i1];
                        $sid = $row->sid;
                        if($sid > 0){
                            $field_amount = 0;
                            $field_data   = "";
                            $order_item_id		= $row->id;
                            $start_booking_date = $row->start_time;
                            $start_booking_date = $start_booking_date;
                            $end_booking_date   = $row->end_time;
                            $end_booking_date   = $end_booking_date;
                            $eid				= $row->eid;
                            $date_in_week		= date("N",$start_booking_date);
                            $db->setQuery("SELECT field_id FROM #__app_sch_temp_order_field_options WHERE order_item_id = '$order_item_id' GROUP BY field_id");
                            $fields = $db->loadObjectList();
                            //calculate option value and additional price
                            if(count($fields) > 0){
                                //prepare the field array
                                $fieldArr = [];
                                for($i=0;$i<count($fields);$i++)
								{
                                    $field = $fields[$i];
                                    if(!in_array($field->field_id,$fieldArr)){
                                        $fieldArr[count($fieldArr)] = $field->field_id;
                                    }
                                }
                                for($i=0;$i<count($fieldArr);$i++)
								{
                                    $fieldid = $fieldArr[$i];
                                    $db->setQuery("Select id,field_label$lang_suffix as field_label,field_type from #__app_sch_fields where id = '$fieldid'");
                                    $field = $db->loadObject();
                                    $field_type = $field->field_type;
                                    if($field_type == 1)
									{
                                        //get field value
                                        $db->setQuery("SELECT option_id FROM #__app_sch_temp_order_field_options WHERE order_item_id= '$order_item_id' and field_id = '$fieldid'");
                                        $fieldvalue = $db->loadResult();
                                        $db->setQuery("Select * from #__app_sch_field_options where id = '$fieldvalue'");
                                        $fieldOption = $db->loadObject();
                                        //if($fieldOption->additional_price > 0){
                                            $field_amount += $fieldOption->additional_price;
                                        //}

                                        $field_data .= "<strong>$field->field_label:</strong> ".$fieldOption->field_option;
                                        if(($fieldOption->additional_price > 0) || ($fieldOption->additional_price < 0))
										{
                                            $field_data.= " - (".OSBHelper::showMoney($fieldOption->additional_price,0).")";
                                        }
										if($fieldOption->field_extras > 0)
										{
											$field_data .= " - ".$fieldOption->field_extras." ".Text::_('OS_MINS');
										}
                                        $field_data .= "<BR />";
                                    }
									elseif($field_type == 2)
									{
                                        $db->setQuery("SELECT option_id FROM #__app_sch_temp_order_field_options WHERE order_item_id= '$order_item_id' and field_id = '$fieldid'");
                                        $fieldValueArr = $db->loadObjectList();
                                        if(count($fieldValueArr) > 0)
										{
                                            $fieldValue = [];
                                            for($j=0;$j<count($fieldValueArr);$j++)
											{
                                                $fieldValue[$j] = $fieldValueArr[$j]->option_id;
                                            }
                                        }
                                        if(count($fieldValue) > 0)
										{
                                            $field_data .= "<strong>$field->field_label:</strong> ";
                                            for($j=0;$j<count($fieldValue);$j++)
											{
                                                $temp = $fieldValue[$j];
                                                $db->setQuery("Select * from #__app_sch_field_options where id = '$temp'");
                                                $fieldOption = $db->loadObject();
                                                //if($fieldOption->additional_price > 0){
                                                    $field_amount += $fieldOption->additional_price;
                                                //}
                                                $field_data .= OSBHelper::getLanguageFieldValue($fieldOption,'field_option');
                                                if(($fieldOption->additional_price > 0) || ($fieldOption->additional_price < 0))
												{
                                                    $field_data.= " - (".OSBHelper::showMoney($fieldOption->additional_price,0).")";
                                                }
												if($fieldOption->field_extras > 0)
												{
													$field_data .= " - ".$fieldOption->field_extras." ".Text::_('OS_MINS');
												}
                                                $field_data .= ", ";
                                            }
                                            $field_data = substr($field_data,0,strlen($field_data)-1);
                                            $field_data .= "<BR />";
                                        }
                                    }
                                }
                            }

                            $db->setQuery("SELECT * FROM #__app_sch_services WHERE id = '$sid'");
                            $service = $db->loadObject();

                            $db->setQuery("Select a.*,b.additional_price from #__app_sch_employee as a inner join #__app_sch_employee_service as b on a.id = b.employee_id where a.id = '$eid' and b.service_id = '$sid'");
                            $employee = $db->loadObject();

                            //get extra cost
                            $db->setQuery("Select * from #__app_sch_employee_extra_cost where eid = '$eid' and (week_date = '$date_in_week' or week_date = '0')");
                            //echo $db->getQuery();
                            $extras = $db->loadObjectList();
                            $extra_cost = 0;
                            if(count($extras) > 0)
							{
                                for($j=0;$j<count($extras);$j++)
								{
                                    $extra = $extras[$j];
                                    $stime = $extra->start_time;
                                    $etime = $extra->end_time;
                                    $stime = date("Y-m-d",$start_booking_date)." ".$stime.":00";
                                    $etime = date("Y-m-d",$start_booking_date)." ".$etime.":00";
                                    $stime = strtotime($stime);
                                    $etime = strtotime($etime);
                                    if(($start_booking_date >= $stime) && ($start_booking_date < $etime))
									{
                                        $extra_cost += $extra->extra_cost;
                                    }
                                }
                            }
                            //echo $extra_cost;
                            ?>
                            <tr>
                                <td width="100%" class="cartitem" style="">
									<table width="100%">
										<tr>
											<th width="100%" align="left" class="tdcart" colspan="4">
												<strong>
													<?php echo OSBHelper::getLanguageFieldValue($service,'service_name');?>
												</strong>
											</th>
										</tr>
										<tr>
											<td width="25%" align="left" class="tdcart">
												<?php
													
													echo OSBHelper::showDate($start_booking_date);
													date_default_timezone_set($offset);
												?>
											</td>
											<td width="20%" align="left" class="tdcart">
												<?php
													echo date($configClass['time_format'],$start_booking_date);
												?>
											</td>
											<?php
											if($configClass['show_end_time'] == 1)
											{	
											?>
											<td width="20%" align="left" class="tdcart">
												<?php
													echo date($configClass['time_format'],$end_booking_date);
												?>
											</td>
											<?php
											}
											if($configClass['disable_payments'] == 1)
											{
											?>
											<td width="25%" align="left" class="tdcart">
												<?php
													if($row->total_cost < 0)
													{
														$row->total_cost = 0;
													}
													echo OSBHelper::showMoney($row->total_cost,0);
													if($service->service_time_type == 1)
													{
														echo "(".$row->nslots." ".Text::_('OS_NSLOTS').")";
														$nslot = $row->nslots;
													}else{
														$nslot = 1;
													}
													$total += $row->total_cost;
												?>
											</td>
											<?php
											}
											else
											{
											?>
												<td width="25%" align="left" class="tdcart">
													<?php
													if($service->service_time_type == 1)
													{
														echo "(".(int)$row->nslots." ".Text::_('OS_NSLOTS').")";
														$nslot = $row->nslots;
													}
													?>
												</td>
											<?php
											}
											?>
											<?php 
											if ($task  != "form_step2" && $showing == 0)
											{ 
											?>
											<td width="5%" align="center" class="tdcart">
												<a href="javascript:removeItem(<?php echo $order_item_id?>,<?php echo $sid?>,<?php echo $start_booking_date?>,<?php echo $end_booking_date?>,<?php echo $eid?>);" title="<?php echo Text::_('OS_REMOVE_ITEM');?>" class="applink">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
													  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
													</svg>
												</a>
											</td>
											<?php }?>
										</tr>
										<?php
										$user = Factory::getApplication()->getIdentity();
										if($configClass['allow_multiple_timezones'] == 1 && $user->id > 0 && OSBHelper::getConfigTimeZone() != OSBHelper::getUserTimeZone())
										{
											?>
											<tr>
												<td width="25%" align="left" class="tdcart1">
													<?php
													$usertimezone =  OSBHelper::getUserTimeZone();
													$usertimezone = explode("/",$usertimezone);
													echo $usertimezone[0].'/';
													echo "<BR />";
													echo $usertimezone[1];
													?>

												</td>
												<td width="20%" align="left" class="tdcart1" valign="top">
													<?php
														echo date($configClass['time_format'],OSBHelper::convertTimezone($start_booking_date));
													?>
												</td>
												<td width="20%" align="left" class="tdcart1" valign="top">
													<?php
														echo date($configClass['time_format'],OSBHelper::convertTimezone($end_booking_date));
													?>
												</td>
												<?php
												if($configClass['disable_payments'] == 1){
												?>
												<td width="25%" align="left" class="tdcart">

												</td>
												<?php
												}
												?>
												<td width="5%" align="center" style="padding:0px;">
												</td>
											</tr>
											<?php
										}
										?>
									</table>
                                </td>
                            </tr>
                            <tr>
                                <td class="tdcart2">
                                    <div class="cart_extra_info" >
                                    <?php echo Text::_('OS_EMPLOYEE')?>:
                                    <strong>
                                    <?php
                                    echo $employee->employee_name
                                    ?>
                                    </strong>
                                    <br />
                                    <?php
                                    echo $field_data;
                                    ?>
                                    </div>
                                </td>
                            </tr>
						<?php
                        }
                    }
					if($showing == 0)
					{
						if($configClass['disable_payments'] == 1)
						{
						?>
						<tr>
							<td class="tdpaymentsummary">
								<strong><?php echo Text::_('OS_AMOUNT')?> (<?php echo $configClass['currency_format'];?>):</strong>
								 <?php
									if($total < 0)
									{
										$total = 0;
									}
									echo OSBHelper::showMoney($total,0);
								 ?>
							</td>
						</tr>
						<?php
						}
						if($total > 0 && OSBHelper::isAnyAvailableGroupDiscount($total) && $user->id > 0 )
						{
							$discount = OSBHelper::getGroupDiscountAmount();
							$discount_amount = $discount->discount;
							$discount_type = $discount->discount_type;
							if($discount_type == 0)
							{
								$discount_value = $total*$discount_amount/100;
							}
							else
							{
								$discount_value = $discount_amount;
							}
							?>
							<tr>
								<td class="discount_td">
									<strong><?php echo Text::_('OS_DISCOUNT_BY_GROUP')?> (<?php echo $configClass['currency_format'];?>):</strong>
									 <?php
										echo OSBHelper::showMoney($discount_value,0);
									 ?>
								</td>
							</tr>
							<?php
							$total -= $discount_value;
							if($total < 0)
							{
								$total = 0;
							}
						}
						?>
						<?php
						if($configClass['disable_payments'] == 1 && $configClass['show_tax_in_cart'] == 1 && $configClass['enable_tax'] == 1 && $configClass['tax_payment'] > 0){
							$tax_amount = $total*$configClass['tax_payment']/100;
							$total += $tax_amount;
							?>
							<tr>
								<td class="tdpaymentsummary">
									<strong><?php echo Text::_('OS_TAX')?> (<?php echo $configClass['currency_format'];?>):</strong>
									 <?php
										echo OSBHelper::showMoney($tax_amount,0);
									 ?>
								</td>
							</tr>
							<?php
						}
						if($configClass['disable_payments'] == 1){
						?>
						<tr>
							<td class="tdpaymentsummary">
								<strong><?php echo Text::_('OS_GROSS_AMOUNT')?> (<?php echo $configClass['currency_format'];?>):</strong>
								 <?php
									if($total < 0)
									{
										$total = 0;
									}
									echo OSBHelper::showMoney($total,0);
								 ?>
							</td>
						</tr>
						<?php
						}
						?>
						<tr>
							<td align="left" style="padding-top:5px;">
								<?php
								//echo "index.php?option=com_osservicesbooking&task=form_step1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$date_from."&date_to=".$date_to."&Itemid=".$itemid;
								?>
								<a href="<?php echo Route::_("index.php?option=com_osservicesbooking&task=form_step1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$date_from."&date_to=".$date_to."&Itemid=".$itemid);?>" title="<?php echo Text::_('OS_CHECKOUT');?>" class="btn btn-primary" id="cartCheckoutBtn">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart2" viewBox="0 0 16 16">
									  <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l1.25 5h8.22l1.25-5H3.14zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z"/>
									</svg>
									<?php echo Text::_('OS_CHECKOUT');?>
								</a>
							</td>
						</tr>
						<?php
					}	
					?>
                    </table>
                    <?php
                }
				else
				{
                    echo Text::_('OS_YOUR_CART_IS_EMPTY');
                }
            }
			else
			{
                echo Text::_('OS_YOUR_CART_IS_EMPTY');
            }
        }
		else
		{
            echo Text::_('OS_YOUR_CART_IS_EMPTY');
        }
	}
	
	/**
	 * Cart in the top of main page
	 *
	 * @param unknown_type $userdata
	 */
	static function cart1($userdata){
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		//$userdata 			= $_COOKIE['userdata'];
		if(trim($userdata) != ""){
			$userdata			= explode("||",$userdata);
			$total = 0;
			?>
			<table  width="100%">
			<tr>
				<td width="45%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_SERVICE_NAME')?>
				</td>
				<td width="15%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_BOOKING_DATE')?>
				</td>
				<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_START_TIME')?>
				</td>
				<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_END_TIME')?>
				</td>
				<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_PRICE')?>
				</td>
				<td width="10%" align="center" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;font-weight:bold;">
					<?php echo Text::_('OS_REMOVE')?>
				</td>
			</tr>
			<?php
			for($i=0;$i<count($userdata);$i++){
				$data = $userdata[$i];
				$data = explode("|",$data);
				$sid  = $data[0];
				if($sid > 0){
					$start_booking_date = $data[1];
					$end_booking_date   = $data[2];
					$eid				= $data[3];
					$add				= $data[4];
					$week_date			= date("N",$start_booking_date);
					

					// Lấy thông tin dịch vụ
					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_services'))
						->where($db->quoteName('id') . ' = ' . (int) $sid);

					$db->setQuery($query);
					$service = $db->loadObject();

					// Lấy thông tin nhân viên và giá bổ sung
					$query->clear()
						->select('a.*, b.additional_price')
						->from($db->quoteName('#__app_sch_employee', 'a'))
						->join('INNER', $db->quoteName('#__app_sch_employee_service', 'b') . ' ON a.id = b.employee_id')
						->where($db->quoteName('a.id') . ' = ' . (int) $eid)
						->where($db->quoteName('b.service_id') . ' = ' . (int) $sid);

					$db->setQuery($query);
					$employee = $db->loadObject();

					// Lấy danh sách chi phí bổ sung của nhân viên
					$query->clear()
						->select('*')
						->from($db->quoteName('#__app_sch_employee_extra_cost'))
						->where($db->quoteName('eid') . ' = ' . (int) $eid)
						->where('(' . $db->quoteName('week_date') . ' = ' . (int) $week_date . ' OR ' . $db->quoteName('week_date') . ' = 0)');

					$db->setQuery($query);
					$extras = $db->loadObjectList();

					$extra_cost = 0;
					if(count($extras) > 0){
						for($j=0;$j<count($extras);$j++){
							$extra = $extras[$j];
							$stime = $extra->start_time;
							$etime = $extra->end_time;
							$stime = date("Y-m-d",$start_booking_date)." ".$stime.":00";
							$etime = date("Y-m-d",$start_booking_date)." ".$etime.":00";
							$stime = strtotime($stime);
							$etime = strtotime($etime);
							if(($start_booking_date >= $stime) && ($start_booking_date <= $etime)){
								$extra_cost += $extra->extra_cost;
							}
						}
					}
					?>
					<tr>
						<td width="45%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;">
							<strong><?php echo $service->service_name;?></strong>
						</td>
						<td width="15%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;">
							<?php
								echo intval(date("d",$start_booking_date))."/".intval(date("m",$start_booking_date))."/".intval(date("Y",$start_booking_date));
							?>
						</td>
						<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;">
							<?php
								echo date("H:i",$start_booking_date);
							?>
						</td>
						<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;">
							<?php
								echo date("H:i",$end_booking_date);
							?>
						</td>
						<td width="10%" align="left" style="font-size:11px;color:gray;border-bottom:1px dotted #D0C5C5 !important;">
							<?php
								echo OSBHelper::showMoney(OSBHelper::returnServicePrice($service->id,date("Y-m-d",$start_booking_date), 1, $employee->id, false, $start_booking_date) + $extra_cost,0);
								$total += OSBHelper::returnServicePrice($service->id, date("Y-m-d",$start_booking_date), 1, $employee->id, false, $start_booking_date)  + $extra_cost;
							?>
						</td>
						<td width="10%" align="center" style="border-bottom:1px solid #D0C5C5 !important;">
							<a href="javascript:removeItem(<?php echo $sid?>,<?php echo $start_booking_date?>,<?php echo $end_booking_date?>,<?php echo $eid?>);" title="Remove item" class="applink">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
								  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
								</svg>
							</a>
						</td>
					</tr>
					<tr>
						<td colspan="6" style="padding:3px;background-color:#efefef;font-size:11px;">
							<?php echo Text::_('OS_EMPLOYEE')?>:
							<strong>
							<?php
							echo $employee->employee_name
							?>
							</strong>
							<br />
							<?php
							echo $add;
							?>
						</td>
					</tr>
					<?php
				}
			}
			?>
			<tr>
				<td align="right" style="padding-top:5px;font-size:11px;color:gray;" colspan="6">
					<strong><?php echo Text::_('OS_TOTAL')?>:</strong>
					<?php
						echo OSBHelper::showMoney($total,1);
					 ?>
				</td>
			</tr>
			<tr>
			 	<td align="left" style="padding-top:5px;">
					<a href="javascript:showInforForm()">
						<img src="<?php echo Uri::root()?>media/com_osservicesbooking/assets/css/images/continue.png">
					</a>
				</td>
			</tr>
			</table>
			<?php
		}else{
			echo Text::_('OS_YOUR_CART_IS_EMPTY');
		}
	}
	
	/**
	 * Show information form
	 *
	 * @param unknown_type $option
	 */
	static function showInforForm($option){
		global $mainframe,$mapClass,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$countryArr[] = HTMLHelper::_('select.option','','');
		$query = $db->getQuery(true);

		// Lấy danh sách quốc gia
		$query->clear()
			->select($db->quoteName(['country_name'], ['value', 'text']))
			->from($db->quoteName('#__app_sch_countries'))
			->order($db->quoteName('country_name') . ' ASC');

		$db->setQuery($query);
		$countries = $db->loadObjectList();

		$countryArr = array_merge($countryArr, $countries);
		$lists['country'] = HTMLHelper::_('select.genericlist', $countryArr, 'order_country', 'style="width:180px;" class="inputbox"', 'value', 'text');

		// Lấy danh sách trường dữ liệu
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_fields'))
			->where($db->quoteName('field_area') . ' = 1')
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');

		$db->setQuery($query);
		$fields = $db->loadObjectList();

		if($configClass['disable_payments']  == 1){
			$paymentMethod = $jinput->get('payment_method', os_payments::getDefautPaymentMethod(), 'string');
			if (!$paymentMethod)
			    $paymentMethod = os_payments::getDefautPaymentMethod();
			
			###############Payment Methods parameters###############################
		
			//Creditcard payment parameters		
			$x_card_num = $jinput->get('x_card_num', '', 'string');
			$expMonth =  $jinput->get('exp_month', date('m'), 'string') ;
			$expYear = $jinput->get('exp_year', date('Y'), 'string') ;
			$x_card_code = $jinput->get('x_card_code', '', 'string');
			$cardHolderName =$jinput->get('card_holder_name', '', 'string') ;
			$lists['exp_month'] = HTMLHelper::_('select.integerlist', 1, 12, 1, 'exp_month', ' id="exp_month" ', $expMonth, '%02d') ;
			$currentYear = date('Y') ;
			$lists['exp_year'] = HTMLHelper::_('select.integerlist', $currentYear, $currentYear + 10 , 1, 'exp_year', ' id="exp_year" ', $expYear) ;
			$options =  array() ;

			$cardTypes = explode(',', $configClass['enable_cardtypes']);
			if (in_array('Visa', $cardTypes)) {
				$options[] = HTMLHelper::_('select.option', 'Visa', Text::_('OS_VISA_CARD')) ;			
			}
			if (in_array('MasterCard', $cardTypes)) {
				$options[] = HTMLHelper::_('select.option', 'MasterCard', Text::_('OS_MASTER_CARD')) ;
			}
			
			if (in_array('Discover', $cardTypes)) {
				$options[] = HTMLHelper::_('select.option', 'Discover', Text::_('OS_DISCOVER')) ;
			}		
			if (in_array('Amex', $cardTypes)) {
				$options[] = HTMLHelper::_('select.option', 'Amex', Text::_('OS_AMEX')) ;
			}		
			$lists['card_type'] = HTMLHelper::_('select.genericlist', $options, 'card_type', ' class="inputbox" ', 'value', 'text') ;
			//Echeck
					
			$x_bank_aba_code = $jinput->get('x_bank_aba_code', '', 'string') ;
			$x_bank_acct_num = $jinput->get('x_bank_acct_num', '', 'string') ;
			$x_bank_name = $jinput->get('x_bank_name', '', 'string') ;
			$x_bank_acct_name = $jinput->get('x_bank_acct_name', '', 'string') ;
			$options = [];
			$options[] = HTMLHelper::_('select.option', 'CHECKING', Text::_('OS_BANK_TYPE_CHECKING')) ;
			$options[] = HTMLHelper::_('select.option', 'BUSINESSCHECKING', Text::_('OS_BANK_TYPE_BUSINESSCHECKING')) ;
			$options[] = HTMLHelper::_('select.option', 'SAVINGS', Text::_('OS_BANK_TYPE_SAVING')) ;
			$lists['x_bank_acct_type'] = HTMLHelper::_('select.genericlist', $options, 'x_bank_acct_type', ' class="inputbox" ', 'value', 'text', $jinput->get('x_bank_acct_type','','string')) ;
			
			$methods = os_payments::getPaymentMethods(true, false) ;
			
			$lists['x_card_num'] = $x_card_num;
			$lists['x_card_code'] = $x_card_code;
			$lists['cardHolderName'] = $cardHolderName;
			$lists['x_bank_acct_num'] = $x_bank_acct_num;
			$lists['x_bank_acct_name'] = $x_bank_acct_name;
			$lists['methods'] = $methods;
			$lists['idealEnabled'] = 0;
			$lists['paymentMethod'] = $paymentMethod;
		}
		HTML_OsAppscheduleAjax::showInforFormHTML($option,$lists,$fields);
	}
	
	
	/**
	 * Confirm information
	 *
	 * @param unknown_type $option
	 */
	static function confirmInforForm($option)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$userdata = $_COOKIE['userdata'];
		$tax = $configClass['tax_payment'];
		$total = 0;
		$total = OsAppscheduleAjax::getOrderCost($userdata);
		$fieldObj = [];
		$fields = $jinput->get('fields','','string');
		$fieldArr = explode("||",$fields);
		if(count($fieldArr) > 0)
		{
			$field_amount = 0;
			for($i=0;$i<count($fieldArr);$i++)
			{
				$field_data = "";
				$field  = $fieldArr[$i];
				$fArr   = explode("|",$field);
				$fid    = $fArr[0];
				$fvalue = $fArr[1];
				$fvalue = str_replace("(@)","&",$fvalue);
				$db->setQuery("Select * from #__app_sch_fields where id = '$fid'");
				$field 	= $db->loadObject();
				$field_type = $field->field_type;
				if($field_type == 1)
				{
					$db->setQuery("Select * from #__app_sch_field_options where id = '$fvalue'");
					$fieldOption = $db->loadObject();
					//if($fieldOption->additional_price > 0){
						$field_amount += $fieldOption->additional_price;
					//}
					$field_data .= $fieldOption->field_option;
					if($fieldOption->additional_price > 0 || $fieldOption->additional_price < 0)
					{
						$field_data.= " - ".$fieldOption->additional_price." ".$configClass['currency_format'];
					}
				}
				elseif($field_type == 2)
				{
					$fieldValueArr = explode(",",$fvalue);
					if(count($fieldValueArr) > 0)
					{
						for($j=0;$j<count($fieldValueArr);$j++)
						{
							$temp = $fieldValueArr[$j];
							$db->setQuery("Select * from #__app_sch_field_options where id = '$temp'");
							$fieldOption = $db->loadObject();
							//if($fieldOption->additional_price > 0){
								$field_amount += $fieldOption->additional_price;
							//}
							$field_data .= $fieldOption->field_option;
							if($fieldOption->additional_price > 0 || $fieldOption->additional_price < 0)
							{
								$field_data.= " - ".$fieldOption->additional_price." ".$configClass['currency_format'];
							}
							$field_data .= ",";
						}
						$field_data = substr($field_data,0,strlen($field_data)-1);
					}
				}
				
				$count				= count($fieldObj);
				$tmp				= new stdClass();
				$tmp->field			= $field;
				$tmp->fvalue		= $field_data;
				$tmp->fieldoptions	= $fvalue;
				$fieldObj[$count]	= $tmp;
			}
		}
		$total += $field_amount;
		
		if($configClass['disable_payments'] == 1){
			$select_payment 	= $jinput->get('select_payment','','string');
			if($select_payment !=  ""){
				$method = os_payments::getPaymentMethod($select_payment) ;
				$x_card_num			= $jinput->get('x_card_num','','string');
				$x_card_code		= $jinput->get('x_card_code','','string');
				$card_holder_name	= $jinput->get('card_holder_name','','string');
				$exp_year			= $jinput->get('exp_year','','string');
				$exp_month			= $jinput->get('exp_month','','string');
				$card_type			= $jinput->get('card_type','','string');
				$lists['method'] 			= $method;
				$lists['x_card_num'] 		= $x_card_num;
				$lists['x_card_code'] 		= $x_card_code;
				$lists['card_holder_name'] 	= $card_holder_name;
				$lists['exp_year'] 			= $exp_year;
				$lists['exp_month'] 		= $exp_month;
				$lists['card_type'] 		= $card_type;
				$lists['select_payment']	= $select_payment;
			}
		}
		HTML_OsAppscheduleAjax::confirmInforFormHTML($option,$total,$fieldObj,$lists);
	}

	static function isAnyItemsInCart(){
		global $jinput;
		$db = Factory::getContainer()->get('db');
		$rows = [];
		$unique_cookie = OSBHelper::getUniqueCookie();//$_COOKIE['unique_cookie'];
		$db->setQuery("SELECT count(id) FROM #__app_sch_temp_orders WHERE unique_cookie like '$unique_cookie'");
		$count_order = $db->loadResult();
		
		if($count_order == 0){
			$unique_cookie = $jinput->get('unique_cookie','','string');
			$db->setQuery("SELECT count(id) FROM #__app_sch_temp_orders WHERE unique_cookie like '$unique_cookie'");
			$count_order = $db->loadResult();
		}
		
		if($count_order > 0){
			$query = $db->getQuery(true);

			// Lấy ID của đơn hàng tạm theo `unique_cookie`
			$query->clear()
				->select($db->quoteName('id'))
				->from($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));

			$db->setQuery($query);
			$order_id = $db->loadResult();

			// Lấy danh sách các mục trong đơn hàng tạm
			$query->clear()
				->select('*')
				->from($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
				->order($db->quoteName('booking_date') . ' ASC');

			$db->setQuery($query);
			$rows = $db->loadObjectList();

		}
		if(count($rows) > 0){
			return true;
		}else{
			return false;
		}
	}
	
	/**
	 * Get order cost
	 *
	 * @param unknown_type $userdata
	 */
	static function getOrderCost($check_discount = 1)
	{
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$user = Factory::getApplication()->getIdentity();
		$total = 0;
		//$unique_cookie = $_COOKIE['unique_cookie'];
		$unique_cookie = OSBHelper::getUniqueCookie();
		$query = $db->getQuery(true);

		$query->clear()
			->select('COUNT(' . $db->quoteName('id') . ')')
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));

		$db->setQuery($query);
		$count_order = $db->loadResult();

		if($count_order == 0){
			$unique_cookie = $jinput->get('unique_cookie','','string');
			

			// Truy vấn đếm số lượng đơn hàng theo unique_cookie
			$query->clear()
				->select('COUNT(' . $db->quoteName('id') . ')')
				->from($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));

			$db->setQuery($query);
			$count_order = $db->loadResult();

		}
		if($count_order > 0){
			
			

			// Truy vấn lấy order_id theo unique_cookie
			$query->clear()
				->select($db->quoteName('id'))
				->from($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));

			$db->setQuery($query);
			$order_id = $db->loadResult();

			if ($order_id) {
				// Truy vấn lấy danh sách các order items theo order_id
				$query->clear()
					->select('*')
					->from($db->quoteName('#__app_sch_temp_order_items'))
					->where($db->quoteName('order_id') . ' = ' . (int) $order_id)
					->order($db->quoteName('booking_date'));

				$db->setQuery($query);
				$rows = $db->loadObjectList();
			}

			
			for($i1=0;$i1<count($rows);$i1++)
			{
			    $field_amount		= 0;
				$row				= $rows[$i1];
				$order_item_id		= $row->id;
				$sid				= $row->sid;
				$eid				= $row->eid;
				$start_booking_date = $row->start_time;
				$week_date			= date("N",$start_booking_date);
				//get extra cost				
				

				// Truy vấn lấy additional_price từ bảng #__app_sch_employee_service
				$query->clear()
					->select($db->quoteName('additional_price'))
					->from($db->quoteName('#__app_sch_employee_service'))
					->where($db->quoteName('employee_id') . ' = ' . (int) $eid)
					->where($db->quoteName('service_id') . ' = ' . (int) $sid);

				$db->setQuery($query);
				$additional_price = $db->loadResult();

				// Truy vấn lấy service_price và service_time_type từ bảng #__app_sch_services
				$query->clear()
					->select($db->quoteName(['service_price', 'service_time_type']))
					->from($db->quoteName('#__app_sch_services'))
					->where($db->quoteName('id') . ' = ' . (int) $sid);

				$db->setQuery($query);
				$service = $db->loadObject();

				$service_price		= OSBHelper::returnServicePrice($sid,date("Y-m-d",$start_booking_date),$row->nslots, $eid, false, $start_booking_date);
				//$service_price+= $extra_cost;
				$service_time_type	= $service->service_time_type;
				if($service_time_type == 1)
				{
					$service_price	= $service_price*$row->nslots;
				}
				
				//get extra cost
				

				// Truy vấn lấy extra cost từ bảng #__app_sch_employee_extra_cost
				$query->clear()
					->select('*')
					->from($db->quoteName('#__app_sch_employee_extra_cost'))
					->where($db->quoteName('eid') . ' = ' . (int) $eid)
					->where('(' . $db->quoteName('week_date') . ' = ' . (int) $week_date . ' OR ' . $db->quoteName('week_date') . ' = 0)');

				$db->setQuery($query);
				// echo $db->getQuery(); // Debug nếu cần
				$extras = $db->loadObjectList();

				$extra_cost = 0;
				if(count($extras) > 0)
				{
					for($j=0;$j<count($extras);$j++)
					{
						$extra = $extras[$j];
						$stime = $extra->start_time;
						$etime = $extra->end_time;
						$stime = date("Y-m-d",$start_booking_date)." ".$stime.":00";
						$etime = date("Y-m-d",$start_booking_date)." ".$etime.":00";
						$stime = strtotime($stime);
						$etime = strtotime($etime);
						if(($start_booking_date >= $stime) && ($start_booking_date <= $etime)){
							$extra_cost += $extra->extra_cost;
						}
					}
				}
				
				//$add				= $data[4];
				//calculate option value and additional price
				$query->clear()
					->select($db->quoteName('field_id'))
					->from($db->quoteName('#__app_sch_temp_order_field_options'))
					->where($db->quoteName('order_item_id') . ' = ' . (int) $order_item_id)
					->group($db->quoteName('field_id'));

				$db->setQuery($query);
				$fields = $db->loadObjectList();
				//calculate option value and additional price
				if(count($fields) > 0)
				{
					for($k=0;$k<count($fields);$k++)
					{
						$field = $fields[$k];
						$fieldid = $field->field_id;
						$db->setQuery("Select id,field_type from #__app_sch_fields where  id = '$fieldid'");
						$field = $db->loadObject();
						$field_type = $field->field_type;
						if($field_type == 1)
						{
							$query->clear()
								->select($db->quoteName('a.additional_price'))
								->from($db->quoteName('#__app_sch_field_options', 'a'))
								->join('INNER', $db->quoteName('#__app_sch_temp_order_field_options', 'b') . ' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.option_id'))
								->where($db->quoteName('b.field_id') . ' = ' . (int) $fieldid)
								->where($db->quoteName('b.order_item_id') . ' = ' . (int) $order_item_id);

							$db->setQuery($query);
							$additional_price_fields = $db->loadResult();
							
							//if($additional_price_fields > 0){
								$field_amount += $additional_price_fields*$row->nslots;
							//}
						}
						elseif($field_type == 2)
						{
							
							$query->clear()
								  ->select("option_id")
								  ->from("#__app_sch_temp_order_field_options")
								  ->where("order_item_id = " . $db->quote($order_item_id))
								  ->where("field_id = " . $db->quote($fieldid));

							$db->setQuery($query);
							$optionids = $db->loadObjectList();

							if(count($optionids) > 0){
								for($j=0;$j<count($optionids);$j++){
									$temp = $optionids[$j]->option_id;
									$query->clear()
										  ->select("additional_price")
										  ->from("#__app_sch_field_options")
										  ->where("id = " . $db->quote($temp));

									$db->setQuery($query);
									$additional_price_fields = $db->loadResult();
									//if($additional_price_fields > 0){
										$field_amount += $additional_price_fields*$row->nslots;
									//}
								}
							}
						}
					}
				}
				$total += $service_price + $additional_price + $extra_cost +$field_amount;
			}
		}
		if($total > 0 && OSBHelper::isAnyAvailableGroupDiscount($total) && $user->id > 0 && $check_discount)
		{
			$discount = OSBHelper::getGroupDiscountAmount();
			$discount_amount = $discount->discount;
			$discount_type = $discount->discount_type;
			if($discount_type == 0)
			{
				$discount_value = $total*$discount_amount/100;
			}
			else
			{
				$discount_value = $discount_amount;
			}
			$total -= $discount_value;
			if($total < 0)
			{
				$total = 0;
			}
		}
		return $total;
	}

	static function getOrderCostUsingTotalCostInTempOrderItem($check_discount = 1)
	{
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$user = Factory::getApplication()->getIdentity();
		$total = 0;
		//$unique_cookie = $_COOKIE['unique_cookie'];
		$unique_cookie = OSBHelper::getUniqueCookie();
		$db->setQuery("SELECT count(id) FROM `#__app_sch_temp_orders` WHERE unique_cookie like '$unique_cookie'");

		$count_order = $db->loadResult();
		if($count_order == 0){
			$unique_cookie = $jinput->get('unique_cookie','','string');
			$db->setQuery("SELECT count(id) FROM `#__app_sch_temp_orders` WHERE unique_cookie like '$unique_cookie'");
			$count_order = $db->loadResult();
		}
		if($count_order > 0){

			$db->setQuery("SELECT id FROM `#__app_sch_temp_orders` WHERE unique_cookie like '$unique_cookie'");
			$order_id = $db->loadResult();
			$db->setQuery("SELECT * FROM `#__app_sch_temp_order_items` WHERE order_id = '$order_id' order by booking_date");
			$rows = $db->loadObjectList();

			for($i1=0;$i1<count($rows);$i1++)
			{
				$total += $rows[$i1]->total_cost;
			}
		}

		/*
		$db->setQuery("Select sum(b.additional_price) from #__app_sch_temp_fields as a inner join #__app_sch_field_options as b on a.option_id = b.id where a.unique_cookie like '$unique_cookie'");
		$field_cost = (float)$db->loadResult();
		$total += $field_cost;
		*/
		$db->setQuery("Select * from `#__app_sch_temp_fields` where unique_cookie like '$unique_cookie'");
		//echo $db->getQuery();
		$fieldOptions = $db->loadObjectList();
		//print_r($fieldOptions);die();
		if(count($fieldOptions) > 0)
		{
			foreach($fieldOptions as $o)
			{
				$db->setQuery("Select `additional_price` from #__app_sch_field_options where id = '$o->option_id'");
				$additional_price = (float) $db->loadResult();
				$total += $additional_price;
			}
		}
		if($total > 0 && OSBHelper::isAnyAvailableGroupDiscount($total) && $user->id > 0 && $check_discount == 1)
		{
			$discount = OSBHelper::getGroupDiscountAmount();
			$discount_amount = $discount->discount;
			$discount_type = $discount->discount_type;
			if($discount_type == 0)
			{
				$discount_value = $total*$discount_amount/100;
			}
			else
			{
				$discount_value = $discount_amount;
			}
			$total -= $discount_value;
			if($total < 0)
			{
				$total = 0;
			}
		}
		return $total;
	}
	
	/**
	 * Captcha generetor
	 *
	 * @param unknown_type $option
	 */
	static function captcha($option){
		global $mainframe,$mapClass,$jinput;
		while (@ob_end_clean());
		$ResultStr = $jinput->get('resultStr','','string');
		$NewImage =imagecreatefromjpeg(JPATH_ROOT."/media/com_osservicesbooking/assets/css/images/img.jpg");//image create by existing image and as back ground 
		$LineColor = imagecolorallocate($NewImage,233,239,239);//line color 
		$TextColor = imagecolorallocate($NewImage, 255, 255, 255);//text color-white
		imageline($NewImage,1,1,40,40,$LineColor);//create line 1 on image 
		imageline($NewImage,1,100,60,0,$LineColor);//create line 2 on image 
		imagestring($NewImage, 5, 20, 10, $ResultStr, $TextColor);// Draw a random string horizontally 
		header("Content-type: image/jpeg");// out out the image 
		imagejpeg($NewImage);//Output image to browser 
		exit();
	}
	
	static function updatenSlots($option){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		//$unique_cookie = $_COOKIE['unique_cookie'];
		$unique_cookie = OSBHelper::getUniqueCookie();
		$sid = $jinput->getInt('sid',0);
		$eid = $jinput->getInt('eid',0);
		$start_time =$jinput->getInt('start_time',0);
		$end_time = $jinput->getInt('end_time',0);
		$newvalue = $jinput->getInt('newvalue',0);
		$query = $db->getQuery(true);
		$query->clear()
			  ->update($db->quoteName('#__app_sch_temp_temp_order_items'))
			  ->set($db->quoteName('nslots') . ' = ' . $db->quote($newvalue))
			  ->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie))
			  ->where($db->quoteName('sid') . ' = ' . $db->quote($sid))
			  ->where($db->quoteName('eid') . ' = ' . $db->quote($eid))
			  ->where($db->quoteName('start_time') . ' = ' . $db->quote($start_time))
			  ->where($db->quoteName('end_time') . ' = ' . $db->quote($end_time));

		$db->setQuery($query);
		$db->execute();

		exit();
	}
	
	/**
	 * remove time slots from cart
	 *
	 * @param unknown_type $option
	 */
	static function removeTemporarityTimeSlot($option){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$unique_cookie = OSBHelper::getUniqueCookie();
		$id = $jinput->getInt('id',0);
		if($id > 0)
		{
			$query = $db->getQuery(true);

			// Lấy dữ liệu từ bảng
			$query->clear()
				  ->select('*')
				  ->from($db->quoteName('#__app_sch_temp_temp_order_items'))
				  ->where($db->quoteName('id') . ' = ' . $db->quote($id));

			$db->setQuery($query);
			$row = $db->loadObject();

			// Xóa dữ liệu
			$query->clear()
				  ->delete($db->quoteName('#__app_sch_temp_temp_order_items'))
				  ->where($db->quoteName('id') . ' = ' . $db->quote($id));

			$db->setQuery($query);
			$db->execute();

		}
		OsAppscheduleAjax::checkingErrorinCart($row->sid,$row->eid);
		exit();
	}
	
	/**
	 * Check error in adding time slots to cart. 
	 * Call in the show error page and in ajax loading (from error page)
	 *
	 */
	static function checkingErrorinCart($sid,$eid)
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);

		// Lấy thông tin dịch vụ
		$query->clear()
			  ->select('*')
			  ->from($db->quoteName('#__app_sch_services'))
			  ->where($db->quoteName('id') . ' = ' . $db->quote($sid));

		$db->setQuery($query);
		$service = $db->loadObject();
		$service_time_type = $service->service_time_type;

		// Lấy danh sách đơn hàng tạm
		$unique_cookie = OSBHelper::getUniqueCookie();

		$query->clear()
			  ->select('*')
			  ->from($db->quoteName('#__app_sch_temp_temp_order_items'))
			  ->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		if(count($rows) > 0)
		{
			$errorArr = [];
			if($service_time_type == 1)
			{
				for($i=0;$i<count($rows);$i++)
				{
					$row = $rows[$i];
					//check number of slots. 
					if(!HelperOSappscheduleCalendar::checkSlots($row))
					{
						$canbook = 0;
						$errorArr[count($errorArr)] = HelperOSappscheduleCalendar::returnSlots($row);
					}
				}
			}
			else
			{
				for($i=0;$i<count($rows);$i++)
				{
					$row = $rows[$i];
					//check number of slots. 
					if(!HelperOSappscheduleCalendar::checkSlots($row))
					{
						$canbook = 0;
						$errorArr[count($errorArr)] = $row;
					}
				}
			}
		}
		OSappscheduleInformation::showError($sid,$eid,$errorArr);
	}
	
	/**
	 * Remove rest date
	 *
	 */
	static function removerestdayAjax(){
		global $mainframe,$mapClass,$jinput;
		$day = $jinput->get('day','','string');
		$eid = $jinput->getInt('eid',0);
		$db  = Factory::getContainer()->get('db');
		$i   = $jinput->getInt('item',0);
		$query = $db->getQuery(true);

		// Lấy danh sách ngày nghỉ của nhân viên
		$query->clear()
			  ->select('*')
			  ->from($db->quoteName('#__app_sch_employee_rest_days'))
			  ->where($db->quoteName('eid') . ' = ' . $db->quote($eid))
			  ->where($db->quoteName('rest_date') . ' <= ' . $db->quote($day))
			  ->where($db->quoteName('rest_date_to') . ' >= ' . $db->quote($day));

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		// Xóa các ngày nghỉ thỏa điều kiện
		$query->clear()
			  ->delete($db->quoteName('#__app_sch_employee_rest_days'))
			  ->where($db->quoteName('eid') . ' = ' . $db->quote($eid))
			  ->where($db->quoteName('rest_date') . ' <= ' . $db->quote($day))
			  ->where($db->quoteName('rest_date_to') . ' >= ' . $db->quote($day));

		$db->setQuery($query);
		$db->execute();


		if(count($rows) > 0)
		{
			foreach($rows as $row)
			{
				$start_rest		= $row->rest_date;
				$start_restInt	= strtotime($start_rest);
				$end_rest		= $row->rest_date_to;
				$end_restInt	= strtotime($end_rest);
				$dayInt			= strtotime($day);
				$yesterdayInt	= $dayInt - 3600*24;
				$yesterday		= date("Y-m-d", $yesterdayInt);
				$tomorrowInt    = $dayInt + 3600*24;
				$tomorrow		= date("Y-m-d", $tomorrowInt);
				

				// Chèn ngày nghỉ từ $start_rest đến $yesterday nếu điều kiện thỏa mãn
				if ($yesterdayInt >= $start_restInt) {
					$query->clear()
						  ->insert($db->quoteName('#__app_sch_employee_rest_days'))
						  ->columns($db->quoteName(['eid', 'rest_date', 'rest_date_to']))
						  ->values(implode(',', [
							  $db->quote($eid),
							  $db->quote($start_rest),
							  $db->quote($yesterday)
						  ]));

					$db->setQuery($query);
					$db->execute();
				}

				// Chèn ngày nghỉ từ $tomorrow đến $end_rest nếu điều kiện thỏa mãn
				if ($end_restInt >= $start_restInt) {
					$query->clear()
						  ->insert($db->quoteName('#__app_sch_employee_rest_days'))
						  ->columns($db->quoteName(['eid', 'rest_date', 'rest_date_to']))
						  ->values(implode(',', [
							  $db->quote($eid),
							  $db->quote($tomorrow),
							  $db->quote($end_rest)
						  ]));

					$db->setQuery($query);
					$db->execute();
				}

			}
			
		}
		
		OSBHelper::calendarItemAjax($i,$eid,$day);
		exit();
	}
	
	static function addrestdayAjax(){
		global $mainframe,$mapClass,$jinput;
		$db  = Factory::getContainer()->get('db');
		$day = $jinput->get('day','','string');
		$eid = $jinput->getInt('eid',0);
		$i   = $jinput->getInt('item',0);
		$db->setQuery("INSERT INTO #__app_sch_employee_rest_days (id,eid,rest_date,rest_date_to) VALUES  (NULL,'$eid','$day','$day')");
		$db->execute();
		OSBHelper::calendarItemAjax($i,$eid,$day);
		exit();
	}

	/**
	 * Remove order item
	 *
	 */
	static function removeOrderItem()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db			= Factory::getContainer()->get('db');
		$id			= $jinput->getInt('id',0);
		$db->setQuery("Select order_id from #__app_sch_order_items where id = '$id'");
		$order_id   = $db->loadResult();
		self::processRemovingOrderItem($id, $order_id);
		$mainframe->enqueueMessage(Text::_('OS_SERVICE_HAS_BEEN_REMOVED'));
		$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&view=employee&Itemid='.$jinput->getInt('Itemid')));
	}
	
	/**
	 * Remove order item
	 *
	 */
	static function removeOrderItemAjax()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db			= Factory::getContainer()->get('db');
		$order_id	= $jinput->getInt('order_id',0);
		$id			= $jinput->getInt('id',0);
		self::processRemovingOrderItem($id, $order_id);
		OsAppscheduleDefault::getListOrderServices($order_id);
		exit();
	}
	
	static function removeOrderItemAjaxCalendar()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db			= Factory::getContainer()->get('db');
		$i			= $jinput->getInt('i',0);
		$date		= OSBHelper::getStringValue('date','');
		$order_id	= $jinput->getInt('order_id',0);
		$id			= $jinput->getInt('id',0);
		self::processRemovingOrderItem($id, $order_id);
		OSBHelper::calendarCustomerItemAjax($i,$date);
		exit();
	}

	public static function processRemovingOrderItem($id, $orderId)
	{
		global $configClass;
		$user = Factory::getApplication()->getIdentity();

		$db = Factory::getContainer()->get('db');
		if($configClass['waiting_list'] == 1)
		{
			OSBHelper::sendWaitingNotificationItem($id);
		}
		if($configClass['integrate_gcalendar'] == 1)
		{
			OSBHelper::removeOneEventOnGCalendar($id);
		}
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_administrator',$id);
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_employee',$id);
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_customer',$id);

		$db->setQuery("Select user_id from #__app_sch_orders where id = '$orderId'");
		$userId = (int) $db->loadResult();

		if($userId > 0 && $userId == $user->id)
		{

			$db->setQuery("Select eid from #__app_sch_order_items where id = '$id'");
			$eid		= $db->loadResult();
			HelperOSappscheduleCommon::sendEmployeeEmailRemoveOneOrderItem('employee_order_cancelled',$id, $orderId,$eid);
		}

		$query = $db->getQuery(true);

		// Xóa dữ liệu trong bảng #__app_sch_order_field_options
		$query->clear()
			  ->delete($db->quoteName('#__app_sch_order_field_options'))
			  ->where($db->quoteName('order_item_id') . ' = ' . $db->quote($id));

		$db->setQuery($query);
		$db->execute();

		// Xóa dữ liệu trong bảng #__app_sch_order_items
		$query->clear()
			  ->delete($db->quoteName('#__app_sch_order_items'))
			  ->where($db->quoteName('id') . ' = ' . $db->quote($id));

		$db->setQuery($query);
		$db->execute();

	}
	
	/**
	 * Check coupon code
	 *
	 */
	static function checkCouponCode()
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db                 = Factory::getContainer()->get('db');
		$nullDate           = $db->getNullDate();
		//$current_date       = HelperOSappscheduleCommon::getRealTime();
		$current_date       = Factory::getDate()->toSql();
		$coupon_code        = $jinput->get('coupon_code','','string');
		$total				= OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem();
		$query = $db->getQuery(true);

		// Kiểm tra xem mã coupon có hợp lệ không
		$query->clear()
			  ->select('COUNT(a.id)')
			  ->from($db->quoteName('#__app_sch_coupons', 'a'))
			  ->where([
				  'a.published = 1',
				  $db->quoteName('coupon_code') . ' = ' . $db->quote($coupon_code),
				  'discount_by = 0',
				  '(start_time IS NULL OR start_time = ' . $db->quote($nullDate) . ' OR start_time <= ' . $db->quote($current_date) . ')',
				  '(expiry_date IS NULL OR expiry_date = ' . $db->quote($nullDate) . ' OR expiry_date >= ' . $db->quote($current_date) . ')',
				  '(minimum_cost = "0" OR (minimum_cost > 0 AND minimum_cost <= ' . $db->quote($total) . '))',
				  '`access` IN (' . implode(',', Factory::getUser()->getAuthorisedViewLevels()) . ')'
			  ]);
		$db->setQuery($query);
		$isCorrectCoupon = $db->loadResult();

		if ($isCorrectCoupon > 0) {
			// Lấy thông tin coupon
			$query->clear()
				  ->select('a.*')
				  ->from($db->quoteName('#__app_sch_coupons', 'a'))
				  ->where([
					  'a.published = 1',
					  $db->quoteName('coupon_code') . ' = ' . $db->quote($coupon_code),
					  'discount_by = 0',
					  '(start_time IS NULL OR start_time = ' . $db->quote($nullDate) . ' OR start_time <= ' . $db->quote($current_date) . ')',
					  '(expiry_date IS NULL OR expiry_date = ' . $db->quote($nullDate) . ' OR expiry_date >= ' . $db->quote($current_date) . ')',
					  '(minimum_cost = "0" OR (minimum_cost > 0 AND minimum_cost <= ' . $db->quote($total) . '))',
					  '`access` IN (' . implode(',', Factory::getUser()->getAuthorisedViewLevels()) . ')'
				  ]);

			$db->setQuery($query);
			$coupon = $db->loadObject();

			if ($coupon->max_total_use > 0) {
				// Kiểm tra số lần sử dụng coupon
				$query->clear()
					  ->select('COUNT(id)')
					  ->from($db->quoteName('#__app_sch_coupon_used'))
					  ->where($db->quoteName('coupon_id') . ' = ' . $db->quote($coupon->id));

				$db->setQuery($query);
				$nused = $db->loadResult();

				if ($nused >= $coupon->max_total_use) {
					$useCoupon = 9999;
				}
			}

			if ($useCoupon != 9999) {
				// Kiểm tra số lần sử dụng theo user
				$user = Factory::getApplication()->getIdentity();
				$user_id = $user->id;

				if (($user_id > 0) && ($coupon->max_user_use > 0)) {
					$query->clear()
						  ->select('COUNT(id)')
						  ->from($db->quoteName('#__app_sch_coupon_used'))
						  ->where([
							  $db->quoteName('user_id') . ' = ' . $db->quote($user_id),
							  $db->quoteName('coupon_id') . ' = ' . $db->quote($coupon->id)
						  ]);

					$db->setQuery($query);
					$alreadyUsedCoupon = $db->loadResult();

					if ($alreadyUsedCoupon >= $coupon->max_user_use) {
						$useCoupon = 9999;
					} else {
						$useCoupon = $coupon->id;
					}
				} else {
					$useCoupon = $coupon->id;
				}
			}
		} else {
			$useCoupon = 0;
		}

		
		echo "@return@";
		if($useCoupon != 0 && $useCoupon != 9999)
		{
			if($coupon->discount == 100 && $coupon->discount_type == 0)
			{
				echo $useCoupon."XXX1||";
			}
			else
			{
				echo $useCoupon."XXX0||";
			}
			?>
			<span class="couponIsValid">
				<?php echo Text::_('OS_CONGRATULATION');?>, <?php echo Text::_('OS_YOU_GET_THE_DISCOUNT')?> [<?php echo $coupon->coupon_name;?>] <?php echo Text::_('OS_WITH');?> <?php echo $coupon->discount?> 
				<?php 
				if($coupon->discount_type == 0){
					echo " ".Text::_('OS_PERCENT')." (%)";
					echo " ".Text::_('OS_OF_TOTAL_AMOUNT');
				}else{
					echo " ".$configClass['currency_format'];
					echo " ".Text::_('OS_DISCOUNT');
				}
				?>
			</span>
			<?php
		}
		elseif($useCoupon == 9999)
		{
			echo "9999||";
			?>
			<span class="couponIsInvalid">
			<?php
			echo Text::_('OS_YOU_CANNOT_USE_THIS_COUPON_CODE_AGAIN');
			?>
			</span>
			<?php
		}
		else
		{
			echo "0||";
			?>
			<input type="text" class="input-small form-control ismall search-query" value="" size="10" name="coupon_code" id="coupon_code" style="display:inline;max-width:100px;"/>
			<input type="button" class="btn btn-primary" value="<?php echo Text::_('OS_CHECK_COUPON');?>" onclick="javascript:checkCoupon();"/>
			<div class="clearfix"></div>
			<span class="couponIsInvalid">
				<?php
				echo Text::_('OS_COUPON_CODE_IS_NOT_CORRECT');
				?>
			</span>
			<?php
		}
	}
	
	static function changeTimeSlotDate(){
		global $mainframe,$mapClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$tstatus = $jinput->getInt('tstatus',0);
		$date	 = $jinput->getInt('date',0);
		$tid	 = $jinput->getInt('tid',0);
		$sid	 = $jinput->getInt('sid',0);
		if($tstatus == 0){
			$db->setQuery("Delete from #__app_sch_custom_time_slots_relation where time_slot_id = '$tid' and date_in_week = '$date'");
			$db->execute();
			?>
			<a href="javascript:changeTimeSlotDate(1,<?php echo $date?>,<?php echo $sid?>,<?php echo $tid?>,'<?php echo Uri::root();?>');" title="Select this day">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
				  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
				</svg>
			</a>
			<?php 
		}else{
			$db->setQuery("Insert into #__app_sch_custom_time_slots_relation (id,time_slot_id,date_in_week) values (NULL,'$tid','$date')");
			$db->execute();
			?>
			<a href="javascript:changeTimeSlotDate(0,<?php echo $date?>,<?php echo $sid?>,<?php echo $tid?>,'<?php echo Uri::root();?>');" title="Select this day">
				

				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-square-fill" viewBox="0 0 16 16">
				  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
				</svg>
			</a>
			<?php 
		}
		exit();
	}


    static function loadCalendatDetails(){
        global $mainframe,$mapClass,$configClass,$jinput;
        $configClass    = OSBHelper::loadConfig();
        $month          = $jinput->getInt('month',0);
        $year           = $jinput->getInt('year',0);
        $category_id    = $jinput->getInt('category_id',0);
        $vid            = $jinput->getInt('vid',0);
        $sid            = $jinput->getInt('sid',0);
        $employee_id    = $jinput->getInt('employee_id',0);
        $date_from      = OSBHelper::getStringValue('date_from','');
        $date_to        = OSBHelper::getStringValue('date_to','');
        HelperOSappscheduleCalendar::initCalendar($year,$month,$category_id,$employee_id,$vid,$sid,$date_from,$date_to,1,1);
        exit();
    }

	static function checkingVersion(){
		global $mainframe;
		// Get the caching duration.
		$component     = ComponentHelper::getComponent('com_installer');
		$params        = $component->params;
		$cache_timeout = $params->get('cachetimeout', 6, 'int');
		$cache_timeout = 3600 * $cache_timeout;
		// Get the minimum stability.
		$minimum_stability = $params->get('minimum_stability', Updater::STABILITY_STABLE, 'int');
		BaseDatabaseModel::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_installer/models');
		/** @var InstallerModelUpdate $model */
		//$model = JModelLegacy::getInstance('Update', 'InstallerModel');
		if (version_compare(JVERSION, '4.0.0-dev', 'ge'))
		{
			//$model = new \Joomla\Component\Joomlaupdate\Administrator\Model\UpdateModel;
			$model = $mainframe->bootComponent('com_installer')->getMVCFactory()
				->createModel('Update', 'Administrator', ['ignore_request' => true]);
		}
		else
		{
			BaseDatabaseModel::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_installer/models');
			/** @var InstallerModelUpdate $model */
			$model = BaseDatabaseModel::getInstance('Update', 'InstallerModel');
		}
		$model->purge();
		$db    = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$query->select('extension_id')
			->from('#__extensions')
			->where('`type` = "package"')
			->where('`element` = "pkg_osservicesbooking"');
		$db->setQuery($query);
		$eid = (int) $db->loadResult();
		$result['status'] = 0;
		if ($eid)
		{
			$ret = Updater::getInstance()->findUpdates($eid, $cache_timeout, $minimum_stability);
			if ($ret)
			{
				$model->setState('list.start', 0);
				$model->setState('list.limit', 0);
				$model->setState('filter.extension_id', $eid);
				$updates          = $model->getItems();
				$result['status'] = 2;
				if (count($updates))
				{
					?>
					<div class="icon"><a href='http://joomdonation.com/joomla-extensions/joomla-services-appointment-booking.html' target='_blank' title='Update latest OS Services Booking version'>
					<img src="<?php echo Uri::root();?>administrator/components/com_osservicesbooking/asset/images/noupdated.png" />
				
					<?php
					echo '<span style="color:red;">'.Text::sprintf('OS_UPDATE_CHECKING_UPDATE_FOUND', $updates[0]->version).'</span>';
					echo '</a>';
					echo '</div>';

					echo "||";
					echo "<div class='redalert'>".Text::_('OS_PLEASE_UPGRADE_LATEST_VERSION').$updates[0]->version."</div>";
				}
				else
				{
					?>
					<div class="icon"><a href='http://joomdonation.com/joomla-extensions/joomla-services-appointment-booking.html' target='_blank' title='Update latest OS Services Booking version'>
					<img src="<?php echo Uri::root();?>administrator/components/com_osservicesbooking/asset/images/noupdated.png" />
				
					<?php
					echo '<span style="color:red;">'.Text::sprintf('OS_UPDATE_CHECKING_UPDATE_FOUND', null).'</span>';
					echo '</a>';
					echo '</div>';
					echo "||";
				}
			}
			else
			{
				?>
				<div class="icon"><a href='#'>
				<img src="<?php echo Uri::root();?>administrator/components/com_osservicesbooking/asset/images/updated.png" />
				<?php
				echo '<span style="color:green;">'.Text::_('OS_UPDATE_CHECKING_UP_TO_DATE').'</span>';
				echo '</a>';
				echo '</div>';
				echo "||";
			}
		}
		//echo json_encode($result);
		Factory::getApplication()->close();
	}

	/*

	static function checkingVersion(){
		global $mainframe;
		$current_version = JRequest::getVar('current_version','');
		if (static function_exists('curl_init'))
		{
			$url = 'http://joomdonation.com/images/osservicesbooking/version.txt';
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$latestVersion = curl_exec($ch);
			curl_close($ch);
			$latestVersion = trim($latestVersion);
			if ($latestVersion)
			{
				if (version_compare($latestVersion, $current_version, 'gt'))
				{
					?>
					<div class="icon"><a href='http://joomdonation.com/joomla-extensions/joomla-services-appointment-booking.html' target='_blank' title='Update latest OS Services Booking version'>
					<img src="<?php echo JUri::root();?>administrator/components/com_osservicesbooking/asset/images/noupdated.png" />
				
					<?php
					echo '<span style="color:red;">'.Text::sprintf('OS_UPDATE_CHECKING_UPDATE_FOUND', $latestVersion).'</span>';
					echo '</a>';
					echo '</div>';
				}
				else
				{
					?>
					<div class="icon"><a href='#'>
					<img src="<?php echo JUri::root();?>administrator/components/com_osservicesbooking/asset/images/updated.png" />
					<?php
					echo '<span style="color:green;">'.Text::_('OS_UPDATE_CHECKING_UP_TO_DATE').'</span>';
					echo '</a>';
					echo '</div>';
				}
			}
		}
		exit();
	}
	*/

    static function changeCheckinOrderItem(){
		global $jinput;
        $db = Factory::getContainer()->get('db');
        $order_id = $jinput->getInt('order_id',0);
        $id = $jinput->getInt('id',0);
        $db->setQuery("Select checked_in from #__app_sch_order_items where id = '$id' and order_id = '$order_id'");
        $checked_in = $db->loadResult();
        ?>
        <a href="javascript:changeCheckin(''<?php echo $order_id ?>','<?php echo $id ?>','<?php echo Uri::root() ;?>');" title="<?php echo Text::_('OS_CLICK_HERE_TO_CHANGE_CHECK_IN_STATUS'); ?>"/>
        <?php
        if($checked_in == 0){
            $db->setQuery("Update #__app_sch_order_items set checked_in = '1' where id = '$id'");
            $db->execute();
            ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-square-fill" viewBox="0 0 16 16">
				  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
				</svg>
            <?php
        }else{
            $db->setQuery("Update #__app_sch_order_items set checked_in = '0' where id = '$id'");
            $db->execute();
            ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
				  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
				</svg>
            <?php
        }
        ?>
        </a>
        <?php
        exit();
    }

	/**
	 * Get profile data of the subscriber, using for json format
	 *
	 */
	public static function getprofiledata()
	{
		$config			= OSBHelper::loadConfig();
		$input			= Factory::getApplication()->input;
		$userId			= $input->getInt('user_id', 0);
		$orderId		= $input->getInt('order_id',0);
		$data			= [];
		if ($userId > 0 && $orderId == 0)
		{
			$db = Factory::getContainer()->get('db');
			$query = $db->getQuery(true);
			$query->clear();
			$query->select('*')
				->from('#__app_sch_orders')
				->where('user_id="' . $userId .'" order by id desc limit 1');
			$db->setQuery($query);
			$rowProfile = $db->loadObject();
			$data = [];
			if($rowProfile->id > 0)
			{
				$data['order_name']		= $rowProfile->order_name;
				$data['order_email']	= $rowProfile->order_email;
				$data['order_phone']	= $rowProfile->order_phone;
				$data['dial_code']		= $rowProfile->dial_code;
				$data['order_state']	= $rowProfile->order_state;
				$data['order_city']		= $rowProfile->order_city;
				$data['order_zip']		= $rowProfile->order_zip;
				$data['order_address']	= $rowProfile->order_address;
				$data['order_country']	= $rowProfile->order_country;
				$data['order_first_name']	= $rowProfile->order_first_name;
			}
			else
			{
				$user 							= Factory::getUser($userId);
				$nameArr 						= OSBHelper::splitName($user->name);
				$data['order_name']				= $nameArr['last_name'];
				$data['order_first_name']		= $nameArr['first_name'];
				$data['order_email']			= $user->email;
			}
		}
		echo json_encode($data);
		Factory::getApplication()->close();
	}

	static function getprofileemployee(){
		$config			= OSBHelper::loadConfig();
		$input			= Factory::getApplication()->input;
		$userId			= $input->getInt('user_id', 0);
		$eid			= $input->getInt('eid',0);
		$data			= [];
		if ($userId > 0)
		{
			$db = Factory::getContainer()->get('db');
			$query = $db->getQuery(true);
			$query->clear();
			$query->select('*')
				->from('#__app_sch_employee')
				->where('user_id="' . $userId .'" order by id desc limit 1');
			$db->setQuery($query);
			$rowProfile = $db->loadObject();
			$data = [];
			if($rowProfile->id > 0)
			{
				$data['employee_name']	= $rowProfile->employee_name;
				$data['employee_email']	= $rowProfile->employee_email;
			}else{
				$user = Factory::getUser($userId);
				$data['employee_name']		= $user->name;
				$data['employee_email']	    = $user->email;
			}
		}
		echo json_encode($data);
		Factory::getApplication()->close();
	}

	static function generateSearchmodule()
	{
		global $jinput;
		$db				= Factory::getContainer()->get('db');
		$jinput			= Factory::getApplication()->input;
		$user = Factory::getApplication()->getIdentity();
		$authorisedLevels = $user->getAuthorisedViewLevels();
		$category_id	= $jinput->getInt('category_id',0);
		$vid			= $jinput->getInt('vid',0);
		$sid			= $jinput->getInt('sid',0);
		$employee_id	= $jinput->getInt('employee_id',0);
		$show_category  = $jinput->getInt('show_category',0);
		$show_employee  = $jinput->getInt('show_employee',0);
		$show_service   = $jinput->getInt('show_service',0);
		$show_date		= $jinput->getInt('show_date',0);
		$show_venue		= $jinput->getInt('show_venue',0);
		$layout			= $jinput->getInt('layout',0);
		$moduleId		= $jinput->getInt('moduleId', 0);
		$lang_suffix	= $jinput->getString('lang_suffix', '');

		$lists['show_category'] = $show_category;
		$lists['show_employee'] = $show_employee;
		$lists['show_service']	= $show_service;
		$lists['show_date']		= $show_date;
		$lists['show_venue']	= $show_venue;


		$query	= $db->getQuery(true);
		//Services
		$query->select('a.id as value,a.service_name'.$lang_suffix.' as text');
		$query->from($db->quoteName('#__app_sch_services').' AS a');
		$query->where("a.published = '1'");
		if($vid > 0){
			$query1 = $db->getQuery(true)
				->select($db->quoteName('access'))
				->from($db->quoteName('#__app_sch_venues'))
				->where($db->quoteName('id') . ' = ' . $db->quote($vid));
			
			$db->setQuery($query1);
			$venueAccess = $db->loadResult();
		
			if(in_array($venueAccess, $authorisedLevels))
    		{
				$query->where("a.id in (Select sid from #__app_sch_venue_services where vid = '$vid')");
			}
			else
			{
				$query->where("0");
			}
			
		}
		if($category_id > 0){
		    $query->where("a.category_id = '$category_id'");
		}
		$query->order($db->escape('a.ordering'));
		$db->setQuery($query);
		//echo $db->getQuery();
		$services = $db->loadObjectList();
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_SERVICE'));
		$optionArr = array_merge($optionArr,$services);
		$lists['service'] = HTMLHelper::_('select.genericlist',$optionArr,'sid','class="input-large form-control form-select" onChange="javascript:updateSearchForm('.$layout.','.$moduleId.');"','value','text',$sid, 'sid_'.$moduleId);

		//venue
		$query = "Select a.id as value, concat(a.address".$lang_suffix.",',',a.city,',',a.state) as text from #__app_sch_venues as a inner join #__app_sch_venue_services as b on b.vid = a.id where a.published = '1' and a.access in (".implode(",",$authorisedLevels).")";									
		if($sid > 0)
		{
			$query .= " and b.sid = '$sid'";
		}
		$query .= " group by a.id order by a.address";
		$db->setQuery($query);
		//echo $db->getQuery();
		$venues = $db->loadObjectList();
		$optionArr = [];
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_VENUE'));
		$optionArr = array_merge($optionArr,$venues);
		$lists['venue'] = HTMLHelper::_('select.genericlist',$optionArr,'vid','class="input-large form-select" onChange="javascript:updateSearchForm('.$layout.','.$moduleId.');"','value','text',$vid, 'vid_'.$moduleId);

		//employee
		$query = $db->getQuery(true);
		$query->select('id as value, employee_name as text');
		$query->from('#__app_sch_employee');
		$query->where("published = '1'");
		if($category_id > 0){
		    $query->where("id in (Select employee_id from #__app_sch_employee_service where service_id in (Select id from #__app_sch_services where category_id = '$category_id'))");
		}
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
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_EMPLOYEE'));
		$optionArr = array_merge($optionArr,$employees);
		$lists['employee'] = HTMLHelper::_('select.genericlist',$optionArr,'employee_id','class="input-large  form-select" onChange="javascript:updateSearchForm('.$layout.','.$moduleId.');"','value','text',$employee_id, 'employee_id_'.$moduleId);

		//category
		$query = $db->getQuery(true);
		$query->select('id as value, category_name'.$lang_suffix.' as text');
		$query->from('#__app_sch_categories');
		$query->where("published = '1'");
		$query->order('category_name');
		$db->setQuery($query);
		$employees = $db->loadObjectList();
		$optionArr = [];
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_CATEGORY'));
		$optionArr = array_merge($optionArr,$employees);
		$lists['category'] = HTMLHelper::_('select.genericlist',$optionArr,'category_id','class="input-large form-select" onChange="javascript:updateSearchForm('.$layout.','.$moduleId.');"','value','text',$category_id, 'category_id_'.$moduleId);

		if($layout == 0)
		{
			HTML_OsAppscheduleAjax::showOSBSearchModule($lists);
		}
		else
		{
			echo "OSB Search ";
			if($show_venue == 1)
			{
				echo "Venue ".$lists['venue']. " EVe ";
			}
			if($show_service == 1)
			{
				echo "Service ".$lists['service']. " ESe ";
			}
			if($show_category == 1)
			{
				echo "Category ".$lists['category']. " ECa ";
			}
			if($show_employee == 1)
			{
				echo "Employee ".$lists['employee']. " EEm ";
			}
		}
		exit();
	}

	static function showCalendarView($id, $vid, $month, $year)
	{
		global $configClass;
		HTML_OsAppscheduleAjax::showCalendarViewHtml($id, $vid,$month,$year);
	}

	static function calendarViewItem($idnumber,$sid,$vid,$date,$nolink)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$employees = HelperOSappscheduleCommon::loadEmployees(explode("-",$date),$sid,0,0);
		HTML_OsAppscheduleAjax::showCalendarViewItemHtml($idnumber,$sid,$vid,$date,$employees,$nolink);
	}

	static function findemployees()
	{
		global $configClass;
		$db             = Factory::getContainer()->get('db');
		$app            = Factory::getApplication();
		$session        = Factory::getApplication()->getSession();
		$unique_cookie  = OSBHelper::getUniqueCookie();
		$input          = $app->input;
		$start          = $input->getInt('start');
		$end            = $input->getInt('end');
		$sid            = $input->getInt('sid');
		$vid            = $input->getInt('vid');
		$avail          = $input->getInt('avail', 0); // Lấy giá trị avail từ input

		$config         = new JConfig();
		$offset         = $config->offset;
		date_default_timezone_set($offset);

		if ($sid == 0 || $start == 0 || $end == 0) {
			echo json_encode([
				'success' => false,
				'message' => 'Missing required parameters',
				'html' => '<p class="error-message">Invalid request parameters</p>',
				'has_available' => false
			]);
			exit;
		}

		// Lấy service_time_type từ bảng services
		$query = "SELECT service_time_type FROM #__app_sch_services WHERE id = " . (int)$sid;
		$db->setQuery($query);
		$service_time_type = $db->loadResult();

		$date = date('Y-m-d', $start);
		$booking_date = $date;
		$start_time = date('H:i:s', $start);
		$end_time = date('H:i:s', $end);
		$day_of_week = date('N', $start);
		$day_column = '';
		switch ($day_of_week) {
			case 1: $day_column = 'mo'; break;
			case 2: $day_column = 'tu'; break;
			case 3: $day_column = 'we'; break;
			case 4: $day_column = 'th'; break;
			case 5: $day_column = 'fr'; break;
			case 6: $day_column = 'sa'; break;
			case 7: $day_column = 'su'; break;
		}

		$sidSql = ($configClass['multiple_work'] == 1) ? " AND oi.sid = '$sid'" : "";
		$sidSql1 = ($configClass['multiple_work'] == 1) ? " AND toi.sid = '$sid'" : "";

		$vidSql = ($vid > 0) ? " AND es.vid = '$vid'" : "";
		
		// Kiểm tra xem timeslot đã bị đặt chưa (cho disable_timeslot và disable_venuetimeslot)
		$timeslotBooked = false;
		$venueTimeslotBooked = false;
		
		if (isset($configClass['disable_timeslot']) && $configClass['disable_timeslot'] == 1) {
			// Kiểm tra xem timeslot đã bị đặt cho service này chưa
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_order_items AS oi
				INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				WHERE oi.sid = $sid
				AND oi.booking_date = '$date'
				AND o.order_status IN ('P', 'S')
				AND (
					(oi.start_time <= $start AND oi.end_time > $start)
					OR (oi.start_time < $end AND oi.end_time >= $end)
					OR ($start <= oi.start_time AND $end >= oi.end_time)
				)";
			$db->setQuery($query);
			$orderCount = $db->loadResult();
			
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_temp_order_items AS toi
				INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				WHERE toi.sid = $sid
				AND toi.booking_date = '$date'
				AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				AND (
					(toi.start_time <= $start AND toi.end_time > $start)
					OR (toi.start_time < $end AND toi.end_time >= $end)
					OR ($start <= toi.start_time AND $end >= toi.end_time)
				)";
			$db->setQuery($query);
			$tempOrderCount = $db->loadResult();
			
			$timeslotBooked = ($orderCount > 0 || $tempOrderCount > 0);
		}
		
		if (isset($configClass['disable_venuetimeslot']) && $configClass['disable_venuetimeslot'] == 1 && $vid > 0) {
			// Kiểm tra xem timeslot đã bị đặt cho service và venue này chưa
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_order_items AS oi
				INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				WHERE oi.sid = $sid
				AND oi.vid = $vid
				AND oi.booking_date = '$date'
				AND o.order_status IN ('P', 'S')
				AND (
					(oi.start_time <= $start AND oi.end_time > $start)
					OR (oi.start_time < $end AND oi.end_time >= $end)
					OR ($start <= oi.start_time AND $end >= oi.end_time)
				)";
			$db->setQuery($query);
			$orderCount = $db->loadResult();
			
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_temp_order_items AS toi
				INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				WHERE toi.sid = $sid
				AND toi.vid = $vid
				AND toi.booking_date = '$date'
				AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				AND (
					(toi.start_time <= $start AND toi.end_time > $start)
					OR (toi.start_time < $end AND toi.end_time >= $end)
					OR ($start <= toi.start_time AND $end >= toi.end_time)
				)";
			$db->setQuery($query);
			$tempOrderCount = $db->loadResult();
			
			$venueTimeslotBooked = ($orderCount > 0 || $tempOrderCount > 0);
		}
		
		// Nếu timeslot đã bị đặt theo các điều kiện đặc biệt, trả về không có nhân viên available
		if ($timeslotBooked || $venueTimeslotBooked) {
			echo json_encode([
				'success' => true,
				'has_available' => false,
				'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>',
				'date' => $date,
				'reason' => $timeslotBooked ? 'timeslot_booked' : 'venue_timeslot_booked'
			]);
			exit;
		}

		$query = "
				SELECT DISTINCT e.id 
				FROM #__app_sch_employee AS e
				INNER JOIN #__app_sch_employee_service AS es ON e.id = es.employee_id
				WHERE es.service_id = $sid
				  AND e.published = 1
				  AND es.$day_column = 1
				  $vidSql";
				  
		// Nếu service_time_type = 0, loại bỏ nhân viên đã có booking
		if ($service_time_type == 0) {
			$query .= "
				  -- Loại bỏ nhân viên đã có booking trong khoảng thời gian này
				  AND e.id NOT IN (
					  SELECT oi.eid 
					  FROM #__app_sch_order_items AS oi
					  INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
					  WHERE oi.booking_date = '$date'
					  AND o.order_status IN ('P', 'S')
					  AND (
						  (oi.start_time <= $start AND oi.end_time > $start)
						  OR (oi.start_time < $end AND oi.end_time >= $end)
						  OR ($start <= oi.start_time AND $end >= oi.end_time)
					  )
					  $sidSql
					  
				  )
				  
				  -- Thêm kiểm tra bảng temp_order_items
				  AND e.id NOT IN (
					  SELECT toi.eid 
					  FROM #__app_sch_temp_order_items AS toi
					  INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
					  WHERE toi.booking_date = '$date'
					  AND (
						  (toi.start_time <= $start AND toi.end_time > $start)
						  OR (toi.start_time < $end AND toi.end_time >= $end)
						  OR ($start <= toi.start_time AND $end >= toi.end_time)
					  )
					  AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
					  $sidSql1
					 
				  )";
		}
		
		// Các điều kiện chung cho cả hai loại service
		$query .= "
				  -- Loại bỏ nhân viên có break time trong khoảng thời gian này (weekly break time)
				  AND e.id NOT IN (
					  SELECT esb.eid
					  FROM #__app_sch_employee_service_breaktime AS esb
					  WHERE esb.sid = $sid
					  AND esb.date_in_week = $day_of_week
					  AND (
						  (esb.break_from <= '$start_time' AND esb.break_to > '$start_time')
						  OR (esb.break_from < '$end_time' AND esb.break_to >= '$end_time')
						  OR ('$start_time' <= esb.break_from AND '$end_time' >= esb.break_to)
					  )
				  )
				  
				  -- Loại bỏ nhân viên có custom break time trong khoảng thời gian này
				  AND e.id NOT IN (
					  SELECT cb.eid
					  FROM #__app_sch_custom_breaktime AS cb
					  WHERE cb.sid = $sid
					  AND cb.bdate = '$date'
					  AND (
						  (cb.bstart <= '$start_time' AND cb.bend > '$start_time')
						  OR (cb.bstart < '$end_time' AND cb.bend >= '$end_time')
						  OR ('$start_time' <= cb.bstart AND '$end_time' >= cb.bend)
					  )
				  )
				  
				  -- Loại bỏ nhân viên có ngày nghỉ vào ngày này
				  AND e.id NOT IN (
					  SELECT erd.eid
					  FROM #__app_sch_employee_rest_days AS erd
					  WHERE '$date' BETWEEN erd.rest_date AND erd.rest_date_to
				  )
				  
				  -- Loại bỏ nhân viên có busy time trong khoảng thời gian này
				  AND e.id NOT IN (
					  SELECT ebt.eid
					  FROM #__app_sch_employee_busy_time AS ebt
					  WHERE ebt.busy_date = '$date'
					  AND (
						  (ebt.busy_from <= '$start_time' AND ebt.busy_to > '$start_time')
						  OR (ebt.busy_from < '$end_time' AND ebt.busy_to >= '$end_time')
						  OR ('$start_time' <= ebt.busy_from AND '$end_time' >= ebt.busy_to)
					  )
				  )";

		//OSBHelper::logData(JPATH_ROOT .'/components/com_osservicesbooking/log.txt', [], $query);
		$db->setQuery($query);
		$available_employee_ids = $db->loadColumn();

		// Nếu không có nhân viên nào available
		if (empty($available_employee_ids)) {
			echo json_encode([
				'success' => true,
				'has_available' => false,
				'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>',
				'date' => $date
			]);
			exit;
		}

		$min_available_slots = PHP_INT_MAX; // Giá trị lớn nhất để so sánh tìm min
		
		if ($service_time_type == 1) {
			$filtered_employee_ids = [];
			
			foreach ($available_employee_ids as $employee_id) {
				// Đếm số lượng booking đã có trong khoảng thời gian này cho nhân viên
				$query = "
					SELECT sum(oi.nslots) 
					FROM #__app_sch_order_items AS oi
					INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
					WHERE oi.eid = $employee_id 
					AND oi.booking_date = '$date'
					AND o.order_status IN ('P', 'S')
					AND (
						(oi.start_time <= $start AND oi.end_time > $start)
						OR (oi.start_time < $end AND oi.end_time >= $end)
						OR ($start <= oi.start_time AND $end >= oi.end_time)
					)
					$sidSql";
				$db->setQuery($query);
				$booked_count_orders = $db->loadResult();
				
				// Đếm số lượng booking tạm thời trong khoảng thời gian này
				$query = "
					SELECT sum(toi.nslots) 
					FROM #__app_sch_temp_order_items AS toi
					INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
					WHERE toi.eid = $employee_id 
					AND toi.booking_date = '$date'
					AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
					AND (
						(toi.start_time <= $start AND toi.end_time > $start)
						OR (toi.start_time < $end AND toi.end_time >= $end)
						OR ($start <= toi.start_time AND $end >= toi.end_time)
					)
					$sidSql1";
				$db->setQuery($query);
				$booked_count_temp = $db->loadResult();
				
				$total_booked = $booked_count_orders + $booked_count_temp;
				
				// Tính số slot còn trống cho timeslot này
				$available_slots = $avail - $total_booked;
				
				// Nếu còn slot trống, thêm nhân viên vào danh sách lọc
				if ($avail > 0 && $available_slots > 0) {
					$filtered_employee_ids[] = $employee_id;
					
					// Cập nhật min_available_slots
					if ($available_slots < $min_available_slots) {
						$min_available_slots = $available_slots;
					}
				}
			}
			
			// Cập nhật danh sách nhân viên available
			$available_employee_ids = $filtered_employee_ids;
			
			// Kiểm tra lại nếu không còn nhân viên nào sau khi lọc
			if (empty($available_employee_ids)) {
				echo json_encode([
					'success' => true,
					'has_available' => false,
					'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>',
					'min_available_slots' => 0,
					'date' => $date
				]);
				exit;
			}
		} else {
			// Nếu không phải service_time_type = 1, đặt min_available_slots = 1
			$min_available_slots = 1;
		}
		
		// Nếu không tìm thấy giá trị min_available_slots (trường hợp không có nhân viên nào thỏa mãn)
		if ($min_available_slots == PHP_INT_MAX) {
			$min_available_slots = 0;
		}

		// Lấy thông tin chi tiết của các nhân viên available
		$employee_ids_str = implode(',', $available_employee_ids);
		
		$query = "
			SELECT e.id, e.employee_name as name, e.employee_email, ";
			
		if ($service_time_type == 1) {
			// Đối với service_time_type = 1, đếm số booking trong khoảng thời gian cụ thể
			$query .= "
				(SELECT COUNT(*) 
				 FROM #__app_sch_order_items AS oi
				 INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				 WHERE oi.eid = e.id 
				 AND oi.booking_date = '$date'
				 AND o.order_status IN ('P', 'S')
				 AND (
					 (oi.start_time <= $start AND oi.end_time > $start)
					 OR (oi.start_time < $end AND oi.end_time >= $end)
					 OR ($start <= oi.start_time AND $end >= oi.end_time)
				 )
				 $sidSql) +
				(SELECT COUNT(*) 
				 FROM #__app_sch_temp_order_items AS toi
				 INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				 WHERE toi.eid = e.id 
				 AND toi.booking_date = '$date'
				 AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				 AND (
					 (toi.start_time <= $start AND toi.end_time > $start)
					 OR (toi.start_time < $end AND toi.end_time >= $end)
					 OR ($start <= toi.start_time AND $end >= toi.end_time)
				 )
				 $sidSql1) AS booking_count";
		} else {
			// Đối với service_time_type = 0, chỉ đếm tổng số booking trong ngày
			$query .= "
				(SELECT COUNT(*) 
				 FROM #__app_sch_order_items AS oi
				 INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				 WHERE oi.eid = e.id 
				 AND oi.booking_date = '$booking_date'
				 AND o.order_status IN ('P', 'S')) AS booking_count";
		}
		
		$query .= "
			FROM #__app_sch_employee AS e
			WHERE e.id IN ($employee_ids_str)
			ORDER BY booking_count ASC, e.ordering ASC";
		
		$db->setQuery($query);
		$available_employees = $db->loadObjectList();

		$response = [];
		$response['success'] = true;
		$response['has_available'] = count($available_employees) > 0;
		$response['min_available_slots'] = $min_available_slots;

		if (count($available_employees) > 0) {
			$html = '<select name="employee_id" id="employee_id_'.$sid.'" class="form-select">';
			$html .= '<option value="0">'.Text::_("OS_ANY_AVAILABLE_EMPLOYEE").'</option>';
			
			foreach ($available_employees as $employee) {
				$html .= '<option value="' . $employee->id . '">' . htmlspecialchars($employee->name) . '</option>';
			}
			
			$html .= '</select>';
			
			$first_employee_id = $available_employees[0]->id;
			$response['first_employee_id'] = $first_employee_id;
		} else {
			$html = '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>';
		}

		$response['html'] = $html;
		$response['date'] = $date; // Thêm ngày vào response để debug
		echo json_encode($response);
		exit;
	}

	static function findemployeesmultiple()
	{
		global $configClass;
		$db             = Factory::getContainer()->get('db');
		$app            = Factory::getApplication();
		$session        = Factory::getApplication()->getSession();
		$unique_cookie  = OSBHelper::getUniqueCookie();
		$input          = $app->input;
		$sid            = $input->getInt('sid');
		$vid            = $input->getInt('vid', 0); // Lấy venue_id nếu có

		$data = $input->json->getArray();
		$timeslots = isset($data['timeslots']) ? $data['timeslots'] : [];

		$config         = new JConfig();
		$offset         = $config->offset;
		date_default_timezone_set($offset);

		if ($sid <= 0 || empty($timeslots)) {
			echo json_encode([
				'success' => false,
				'message' => 'Missing required parameters',
				'html' => '<p class="error-message">Invalid request parameters</p>',
				'has_available' => false
			]);
			exit;
		}

		$query = "SELECT service_time_type FROM #__app_sch_services WHERE id = " . (int)$sid;
		$db->setQuery($query);
		$service_time_type = $db->loadResult();

		$booking_date = '';
		if (!empty($timeslots)) {
			$first_timeslot = reset($timeslots);
			if (isset($first_timeslot['start']) && (int)$first_timeslot['start'] > 0) {
				$booking_date = date('Y-m-d', (int)$first_timeslot['start']);
			} else {
				$booking_date = date('Y-m-d'); 
			}
		} else {
			$booking_date = date('Y-m-d'); 
		}

		$sidSql = ($configClass['multiple_work'] == 1) ? " AND oi.sid = '$sid'" : "";
		$sidSql1 = ($configClass['multiple_work'] == 1) ? " AND toi.sid = '$sid'" : "";
		$vidSql = ($vid > 0) ? " AND es.vid = '$vid'" : "";
		
		// Kiểm tra disable_timeslot và disable_venuetimeslot
		$is_timeslot_disabled = false;
		$disabled_timeslot_index = -1;
		
		// Kiểm tra từng timeslot xem có bị disabled không
		foreach ($timeslots as $index => $timeslot) {
			$start = isset($timeslot['start']) ? (int)$timeslot['start'] : 0;
			$end = isset($timeslot['end']) ? (int)$timeslot['end'] : 0;
			
			if ($start <= 0 || $end <= 0) {
				continue;
			}
			
			$date = date('Y-m-d', $start);
			
			// Kiểm tra disable_timeslot
			if (isset($configClass['disable_timeslot']) && $configClass['disable_timeslot'] == 1) {
				// Kiểm tra xem timeslot đã bị đặt cho service này chưa
				$query = "
					SELECT COUNT(*) 
					FROM #__app_sch_order_items AS oi
					INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
					WHERE oi.sid = $sid
					AND oi.booking_date = '$date'
					AND o.order_status IN ('P', 'S')
					AND (
						(oi.start_time <= $start AND oi.end_time > $start)
						OR (oi.start_time < $end AND oi.end_time >= $end)
						OR ($start <= oi.start_time AND $end >= oi.end_time)
					)";
				$db->setQuery($query);
				$orderCount = $db->loadResult();
				
				$query = "
					SELECT COUNT(*) 
					FROM #__app_sch_temp_order_items AS toi
					INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
					WHERE toi.sid = $sid
					AND toi.booking_date = '$date'
					AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
					AND (
						(toi.start_time <= $start AND toi.end_time > $start)
						OR (toi.start_time < $end AND toi.end_time >= $end)
						OR ($start <= toi.start_time AND $end >= toi.end_time)
					)";
				$db->setQuery($query);
				$tempOrderCount = $db->loadResult();
				
				if ($orderCount > 0 || $tempOrderCount > 0) {
					$is_timeslot_disabled = true;
					$disabled_timeslot_index = $index;
					break;
				}
			}
			
			// Kiểm tra disable_venuetimeslot
			if (isset($configClass['disable_venuetimeslot']) && $configClass['disable_venuetimeslot'] == 1 && $vid > 0) {
				// Kiểm tra xem timeslot đã bị đặt cho service và venue này chưa
				$query = "
					SELECT COUNT(*) 
					FROM #__app_sch_order_items AS oi
					INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
					WHERE oi.sid = $sid
					AND oi.vid = $vid
					AND oi.booking_date = '$date'
					AND o.order_status IN ('P', 'S')
					AND (
						(oi.start_time <= $start AND oi.end_time > $start)
						OR (oi.start_time < $end AND oi.end_time >= $end)
						OR ($start <= oi.start_time AND $end >= oi.end_time)
					)";
				$db->setQuery($query);
				$orderCount = $db->loadResult();
				
				$query = "
					SELECT COUNT(*) 
					FROM #__app_sch_temp_order_items AS toi
					INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
					WHERE toi.sid = $sid
					AND toi.vid = $vid
					AND toi.booking_date = '$date'
					AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
					AND (
						(toi.start_time <= $start AND toi.end_time > $start)
						OR (toi.start_time < $end AND toi.end_time >= $end)
						OR ($start <= toi.start_time AND $end >= toi.end_time)
					)";
				$db->setQuery($query);
				$tempOrderCount = $db->loadResult();
				
				if ($orderCount > 0 || $tempOrderCount > 0) {
					$is_timeslot_disabled = true;
					$disabled_timeslot_index = $index;
					break;
				}
			}
		}
		
		// Nếu có timeslot bị disabled, trả về không có nhân viên available
		if ($is_timeslot_disabled) {
			echo json_encode([
				'success' => true,
				'has_available' => false,
				'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>',
				'disabled_timeslot_index' => $disabled_timeslot_index,
				'reason' => isset($configClass['disable_venuetimeslot']) && $configClass['disable_venuetimeslot'] == 1 && $vid > 0 ? 
					'venue_timeslot_booked' : 'timeslot_booked'
			]);
			exit;
		}

		// Tạo mảng để lưu các nhân viên available cho mỗi timeslot
		$available_employees_per_timeslot = [];

		// Lấy danh sách nhân viên available cho mỗi timeslot
		foreach ($timeslots as $index => $timeslot) {
			$start = isset($timeslot['start']) ? (int)$timeslot['start'] : 0;
			$end = isset($timeslot['end']) ? (int)$timeslot['end'] : 0;
			
			if ($start <= 0 || $end <= 0) {
				continue;
			}
			
			// Trích xuất ngày từ timestamp start
			$date = date('Y-m-d', $start);
			
			// Chuyển đổi timestamp thành time
			$start_time = date('H:i:s', $start);
			$end_time = date('H:i:s', $end);
			
			// Lấy ngày trong tuần (1 = Monday, 7 = Sunday)
			$day_of_week = date('N', $start);
			
			// Map ngày trong tuần sang cột trong bảng employee_service
			$day_column = '';
			switch ($day_of_week) {
				case 1: $day_column = 'mo'; break;
				case 2: $day_column = 'tu'; break;
				case 3: $day_column = 'we'; break;
				case 4: $day_column = 'th'; break;
				case 5: $day_column = 'fr'; break;
				case 6: $day_column = 'sa'; break;
				case 7: $day_column = 'su'; break;
			}
			
			// Query để lấy danh sách nhân viên available cho timeslot này
			$query = "
					SELECT DISTINCT e.id
					FROM #__app_sch_employee AS e
					INNER JOIN #__app_sch_employee_service AS es ON e.id = es.employee_id
					WHERE es.service_id = $sid
					  AND e.published = 1
					  AND es.$day_column = 1
					  $vidSql";
					  
			// Nếu service_time_type = 0, loại bỏ nhân viên đã có booking
			if ($service_time_type == 0) {
				$query .= "
					  -- Loại bỏ nhân viên đã có booking trong khoảng thời gian này
					  AND e.id NOT IN (
						  SELECT oi.eid 
						  FROM #__app_sch_order_items AS oi
						  INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
						  WHERE oi.booking_date = '$date'
						  AND o.order_status IN ('P', 'S')
						  AND (
							  (oi.start_time <= $start AND oi.end_time > $start)
							  OR (oi.start_time < $end AND oi.end_time >= $end)
							  OR ($start <= oi.start_time AND $end >= oi.end_time)
						  )
						  $sidSql
					  )

					  AND e.id NOT IN (
						  SELECT toi.eid 
						  FROM #__app_sch_temp_order_items AS toi
						  INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
						  WHERE toi.booking_date = '$date'
						  AND (
							  (toi.start_time <= $start AND toi.end_time > $start)
							  OR (toi.start_time < $end AND toi.end_time >= $end)
							  OR ($start <= toi.start_time AND $end >= toi.end_time)
						  )
						  AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
						  $sidSql1
					  )";
			}
			
			// Các điều kiện chung cho cả hai loại service
			$query .= "
					  -- Loại bỏ nhân viên có break time trong khoảng thời gian này (weekly break time)
					  AND e.id NOT IN (
						  SELECT esb.eid
						  FROM #__app_sch_employee_service_breaktime AS esb
						  WHERE esb.sid = $sid
						  AND esb.date_in_week = $day_of_week
						  AND (
							  (esb.break_from <= '$start_time' AND esb.break_to > '$start_time')
							  OR (esb.break_from < '$end_time' AND esb.break_to >= '$end_time')
							  OR ('$start_time' <= esb.break_from AND '$end_time' >= esb.break_to)
						  )
					  )
					  
					  -- Loại bỏ nhân viên có custom break time trong khoảng thời gian này
					  AND e.id NOT IN (
						  SELECT cb.eid
						  FROM #__app_sch_custom_breaktime AS cb
						  WHERE cb.sid = $sid
						  AND cb.bdate = '$date'
						  AND (
							  (cb.bstart <= '$start_time' AND cb.bend > '$start_time')
							  OR (cb.bstart < '$end_time' AND cb.bend >= '$end_time')
							  OR ('$start_time' <= cb.bstart AND '$end_time' >= cb.bend)
						  )
					  )
					  
					  -- Loại bỏ nhân viên có ngày nghỉ vào ngày này
					  AND e.id NOT IN (
						  SELECT erd.eid
						  FROM #__app_sch_employee_rest_days AS erd
						  WHERE '$date' BETWEEN erd.rest_date AND erd.rest_date_to
					  )
					  
					  -- Loại bỏ nhân viên có busy time trong khoảng thời gian này
					  AND e.id NOT IN (
						  SELECT ebt.eid
						  FROM #__app_sch_employee_busy_time AS ebt
						  WHERE ebt.busy_date = '$date'
						  AND (
							  (ebt.busy_from <= '$start_time' AND ebt.busy_to > '$start_time')
							  OR (ebt.busy_from < '$end_time' AND ebt.busy_to >= '$end_time')
							  OR ('$start_time' <= ebt.busy_from AND '$end_time' >= ebt.busy_to)
						  )
					  )";
			
			$db->setQuery($query);
			$employee_ids = $db->loadColumn();     
			
			// Lưu danh sách nhân viên available cho timeslot này
			$available_employees_per_timeslot[$index] = $employee_ids;
		}

		// Tìm giao của tất cả các danh sách nhân viên available
		$available_employee_ids = null;

		foreach ($available_employees_per_timeslot as $employee_ids) {
			if ($available_employee_ids === null) {
				$available_employee_ids = $employee_ids;
			} else {
				$available_employee_ids = array_intersect($available_employee_ids, $employee_ids);
			}
		}

		// Nếu không có nhân viên nào available cho tất cả các timeslots
		if (empty($available_employee_ids)) {
			echo json_encode([
				'success' => true,
				'has_available' => false,
				'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>'
			]);
			exit;
		}

		$min_available_slots = PHP_INT_MAX; // Giá trị lớn nhất để so sánh tìm min
		
		// Xử lý đặc biệt cho service_time_type = 1
		if ($service_time_type == 1) {
			$filtered_employee_ids = [];
			$employee_available_slots = []; // Lưu số slots còn trống cho mỗi nhân viên
			
			foreach ($available_employee_ids as $employee_id) {
				$is_employee_available = true;
				$employee_min_slots = PHP_INT_MAX;
				
				// Kiểm tra từng timeslot
				foreach ($timeslots as $timeslot) {
					$start = isset($timeslot['start']) ? (int)$timeslot['start'] : 0;
					$end = isset($timeslot['end']) ? (int)$timeslot['end'] : 0;
					$avail = isset($timeslot['avail']) ? (int)$timeslot['avail'] : 0;
					
					if ($start <= 0 || $end <= 0 || $avail <= 0) {
						continue;
					}
					
					$date = date('Y-m-d', $start);
					
					// Đếm số lượng booking đã có trong khoảng thời gian này cho nhân viên
					$query = "
						SELECT sum(oi.nslots) 
						FROM #__app_sch_order_items AS oi
						INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
						WHERE oi.eid = $employee_id 
						AND oi.booking_date = '$date'
						AND o.order_status IN ('P', 'S')
						AND (
							(oi.start_time <= $start AND oi.end_time > $start)
							OR (oi.start_time < $end AND oi.end_time >= $end)
							OR ($start <= oi.start_time AND $end >= oi.end_time)
						)
						$sidSql";
					$db->setQuery($query);
					$booked_count_orders = $db->loadResult();
					
					// Đếm số lượng booking tạm thời
					$query = "
						SELECT sum(toi.nslots) 
						FROM #__app_sch_temp_order_items AS toi
						INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
						WHERE toi.eid = $employee_id 
						AND toi.booking_date = '$date'
						AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
						AND (
							(toi.start_time <= $start AND toi.end_time > $start)
							OR (toi.start_time < $end AND toi.end_time >= $end)
							OR ($start <= toi.start_time AND $end >= toi.end_time)
						)
						$sidSql1";
					$db->setQuery($query);
					$booked_count_temp = $db->loadResult();
					
					$total_booked = $booked_count_orders + $booked_count_temp;
					
					// Tính số slot còn trống cho timeslot này
					$available_slots = $avail - $total_booked;
					
					// Nếu không còn slot trống, nhân viên không available
					if ($available_slots <= 0) {
						$is_employee_available = false;
						break;
					}
					
					// Cập nhật số slot tối thiểu cho nhân viên này
					if ($available_slots < $employee_min_slots) {
						$employee_min_slots = $available_slots;
					}
				}
				
				// Nếu nhân viên available cho tất cả các timeslots
				if ($is_employee_available) {
					$filtered_employee_ids[] = $employee_id;
					
					// Lưu số slots còn trống cho nhân viên này
					$employee_available_slots[$employee_id] = $employee_min_slots;
					
					// Cập nhật min_available_slots
					if ($employee_min_slots < $min_available_slots) {
						$min_available_slots = $employee_min_slots;
					}
				}
			}
			
			// Cập nhật danh sách nhân viên available
			$available_employee_ids = $filtered_employee_ids;
			
			// Kiểm tra lại nếu không còn nhân viên nào sau khi lọc
			if (empty($available_employee_ids)) {
				echo json_encode([
					'success' => true,
					'has_available' => false,
					'html' => '<p class="no-available-message">'.Text::_("OS_NO_AVAIL_STAFF").'</p>',
					'min_available_slots' => 0
				]);
				exit;
			}
		} else {
			// Nếu không phải service_time_type = 1, đặt min_available_slots = 1
			$min_available_slots = 1;
		}
		
		// Nếu không tìm thấy giá trị min_available_slots (trường hợp không có nhân viên nào thỏa mãn)
		if ($min_available_slots == PHP_INT_MAX) {
			$min_available_slots = 0;
		}

		// Lấy thông tin chi tiết của các nhân viên available
		$employee_ids_str = implode(',', $available_employee_ids);

		// Truy vấn để lấy thông tin nhân viên và số lượng booking
		$query = "
		SELECT e.id, e.employee_name as name, ";
		
		if ($service_time_type == 1) {
			// Đối với service_time_type = 1, chúng ta cần đếm số lượng booking
			$query .= "
				(SELECT COUNT(*) 
				 FROM #__app_sch_order_items AS oi
				 INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				 WHERE oi.eid = e.id 
				 AND oi.booking_date = '$booking_date'
				 AND oi.sid = $sid
				 AND o.order_status IN ('P', 'S')) +
				(SELECT COUNT(*) 
				 FROM #__app_sch_temp_order_items AS toi
				 INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				 WHERE toi.eid = e.id 
				 AND toi.booking_date = '$booking_date'
				 AND toi.sid = $sid
				 AND (tois.unique_cookie = '$unique_cookie')) AS booking_count";
		} else {
			// Đối với service_time_type = 0, chỉ cần một giá trị giả
			$query .= " 0 AS booking_count";
		}
		
		$query .= "
			FROM #__app_sch_employee AS e
			WHERE e.id IN ($employee_ids_str)
			ORDER BY booking_count ASC, e.ordering ASC";

		$db->setQuery($query);
		$available_employees = $db->loadObjectList();

		// Tạo HTML cho dropdown
		$html = '<select name="employee_id_'.$sid.'" id="employee_id_'.$sid.'" class="form-select">';
		$html .= '<option value="0">'.Text::_("OS_ANY_AVAILABLE_EMPLOYEE").'</option>';

		foreach ($available_employees as $employee) {
			$html .= '<option value="' . $employee->id . '">' . htmlspecialchars($employee->name) . '</option>';
		}

		$html .= '</select>';

		// Lấy employee_id đầu tiên để gán mặc định
		$first_employee_id = $available_employees[0]->id;

		// Chuẩn bị response
		$response = [
			'success' => true,
			'has_available' => true,
			'html' => $html,
			'first_employee_id' => $first_employee_id,
			'min_available_slots' => $min_available_slots
		];

		echo json_encode($response);
		exit;
	}



	public static function sendTestSMS()
	{
		global $mainframe, $configClass;
		$adminPhoneNumber = HelperOSappscheduleCommon::getAdminMobileNumber();
		if($adminPhoneNumber == '')
		{
			echo Text::_('OS_YOU_SHOULD_ENTER_NOTIFICATION_MOBILE_NUMBER_TO_SEND_TEST_SMS');
		}
		else
		{
			$message = "Test SMS from OS Services Booking";
			HelperOSappscheduleCommon::doSendSMS($adminPhoneNumber, $message);
			echo sprintf(Text::_('OS_THE_SMS_HAS_BEEN_SENT_TO'), $adminPhoneNumber);
		}
		exit();
	}

	
}
?>
