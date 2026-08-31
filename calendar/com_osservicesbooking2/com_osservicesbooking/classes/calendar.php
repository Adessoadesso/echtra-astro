<?php

/*------------------------------------------------------------------------
# calendar.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Table\Table;
use Joomla\Filesystem\Path;

class OsAppscheduleCalendar
{
	/**
	 * Osproperty default
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task)
	{
		global $mainframe;
		$document = Factory::getApplication()->getDocument();
		switch ($task)
		{
			case "calendar_employee":
				OsAppscheduleCalendar::employee($option);
			break;
			case "calendar_customer":
				OsAppscheduleCalendar::customer($option);
			break;
			case "calendar_dateinfo":
				OsAppscheduleCalendar::dateinfo($option);
			break;
			case "calendar_gcalendar":
				OsAppscheduleCalendar::gCalendar($option);
			break;
			case "calendar_availability":
				OsAppscheduleCalendar::availability($option);
			break;
            case "calendar_addcustombreaktime":
                OsAppscheduleCalendar::addcustombreaktime();
            break;
            case "calendar_removecustombreaktime":
                OsAppscheduleCalendar::removecustombreaktime();
            break;
			case "calendar_monthly":
				OsAppscheduleCalendar::monthlyCalendar();
			break;
			case "calendar_getdateappointments":
				OsAppscheduleCalendar::getdateappointments();
			break;
			case "calendar_getvenueservice":
				OsAppscheduleCalendar::getvenueservice();
			break;
			case "calendar_sendrequest":
				OsAppscheduleCalendar::sendrequest();
			break;
		}
	}

	static function monthlyCalendar()
	{
		global $mainframe,$configClass,$jinput,$mapClass;
		$config			= new JConfig();
		$offset			= $config->offset;
		date_default_timezone_set($offset);

		$sid			= $jinput->getInt('sid', 0);
		$eid			= $jinput->getInt('eid', 0);

		$user			= Factory::getApplication()->getIdentity();
		$db				= Factory::getContainer()->get('db');
		$document		= Factory::getApplication()->getDocument();
		$document->setTitle(Text::_('OS_CALENDAR'));

		$query			= $db->getQuery(true);
		$query->select('a.id as value,a.service_name as text');
		$query->from($db->quoteName('#__app_sch_services').' AS a');
		$query->where("a.published = '1' ".HelperOSappscheduleCommon::returnAccessSql('a'));
		$query->order($db->escape('a.service_name'));
		$db->setQuery($query);
		
		$optionArr		= [];
		$optionArr[]	= HTMLHelper::_('select.option', 0, Text::_('OS_SELECT_SERVICE') );
		$services		= $db->loadObjectList();
		$optionArr		= array_merge($optionArr, $services);
		$lists['sidOptions'] = $optionArr;
		$lists['sid']	= HTMLHelper::_('select.genericlist',$optionArr,'sid','class="input-large ilarge form-select" style="width:200px;" ','value','text',$sid);

		$query->clear();
		$query->select('id as value, employee_name as text');
		$query->from('#__app_sch_employee');
		$query->where("published = '1' ".HelperOSappscheduleCommon::returnAccessSql(''));
		if($sid > 0)
		{
			$query->where("id in (Select employee_id from #__app_sch_employee_service where service_id = '$sid')");
		}
		$query->order('employee_name');
		$db->setQuery($query);
		$optionArr		= [];
		$optionArr[]	= HTMLHelper::_('select.option', 0, Text::_('OS_SELECT_EMPLOYEE') );
		$employees		= $db->loadObjectList();
		$optionArr		= array_merge($optionArr, $employees);	
		$lists['eidOptions'] = $optionArr;
		$lists['emp'] = HTMLHelper::_('select.genericlist',$optionArr,'eid','class="input-large ilarge form-select" style="width:200px;"  ','value','text',$eid);


		$query->clear();
		$query->select("id as value, concat(venue_name,' - ',address) as text");
		$query->from('#__app_sch_venues');
		$query->where("published = '1'");
		$query->order('venue_name');
		$db->setQuery($query);
		$optionArr		= [];
		$optionArr[]	= HTMLHelper::_('select.option', 0, Text::_('OS_SELECT_VENUE') );
		$employees		= $db->loadObjectList();
		$optionArr		= array_merge($optionArr, $employees);	
		$lists['vidOptions'] = $optionArr;

		$employee = new OsAppTableEmployee($db); 
		$employee->load((int)$eid);

		$menu	= $mainframe->getMenu('site')->getActive();

		if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/monthlycalendar.php')))
		{
			$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
		}
		else
		{
			$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
		}
		$tpl->set('employee',$employee);
		$tpl->set('lists',$lists);
		$tpl->set('sid',$sid);
		$tpl->set('eid',$eid);
		$tpl->set('menu',$menu);
		$tpl->set('mapClass',$mapClass);
		$tpl->set('configClass',$configClass);
		$body = $tpl->fetch("monthlycalendar.php");
		echo $body;
	}

	static function getdateappointments()
	{
		global $mainframe,$configClass,$jinput;
		$config		= new JConfig();
		$show_form	= false;
		$user		= Factory::getApplication()->getIdentity();
		
		if ($user->authorise('osservicesbooking.orders', 'com_osservicesbooking')) {
			$show_form = true; 
		} elseif ($user->id > 0 && OSBHelper::isEmployee()) {
			$show_form = true; 
		} elseif ($mainframe->isClient('administrator')) {
			$show_form = true; 
		}
		
		$day		= $jinput->getString('date','');
		$filterSid	= $jinput->getInt('sid',0);
		$filterEid	= $jinput->getInt('eid',0);
		$db			= Factory::getContainer()->get('db');
		$query		= $db->getQuery(true);
		
		$query->clear()->select('a.*,c.service_name,b.order_status, b.order_salutation, b.order_first_name, b.order_name, b.order_email, b.order_phone, d.employee_name')
			->from('#__app_sch_order_items AS a')	
			->innerJoin('#__app_sch_orders AS b ON b.id = a.order_id')
			->innerJoin('#__app_sch_services AS c ON c.id = a.sid')
			->innerJoin('#__app_sch_employee AS d ON d.id = a.eid')
			->where("(b.order_status = 'P' or b.order_status = 'S' or b.order_status = 'A' or b.order_status = 'C')")
			->where('a.booking_date = '.$db->quote($day))
			->order('a.start_time');
			
		if($filterSid > 0) {
			$query->where('a.sid = '.$filterSid);
		}
		if($filterEid > 0) {
			$query->where('a.eid = '.$filterEid);
		}

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		$response = []; 
		
		if(count($rows) > 0) {	
			foreach($rows as $row) {
				$config = new JConfig();
				$offset = $config->offset;
				date_default_timezone_set($offset);
				
				$title = $row->service_name;
				$time = date($configClass['time_format'],$row->start_time)." - ".date($configClass['time_format'],$row->end_time);
				$description = Text::_('OS_EMPLOYEE').": ".$row->employee_name;
				
				if($show_form) {
					$description .= "<BR />".Text::_('OS_CUSTOMER').": ";
					if($row->order_salutation != "") {
						$description .= Text::_($row->order_salutation);
					}
					if($row->order_first_name != "") {
						$description .= " ".$row->order_first_name;
					}
					if($row->order_name != "") {
						$description .= " ".$row->order_name;
					}
					$description .= "<BR />".Text::_('OS_EMAIL').": ";
					if($row->order_email != "") {
						$description .= "<a href='mailto:".$row->order_email."'>".$row->order_email."</a>";
					}
					if($row->order_phone != "") {
						$description .= "<BR />".Text::_('OS_PHONE').": ";
						$description .= $row->order_phone;
					}
				}
				
				$task = [
					'title' => $title,
					'time' => $time,
					'description' => $description
				];
				
				$response[] = $task;
			}
		}

		echo json_encode($response);
		exit;
	}


	static function getvenueservice()
	{
		global $mainframe,$configClass,$jinput;
		$sid	= $jinput->getInt('sid', 0);
		$db		= Factory::getContainer()->get('db');
		$options = [
			1 => [],
			2 => []
		];
		if($sid > 0)
		{
			$query = $db->getQuery(true)
				->select("a.id AS value, CONCAT(COALESCE(a.venue_name), ' - ', COALESCE(a.address)) AS text")
				->from($db->quoteName('#__app_sch_venues', 'a'))
				->join('INNER', $db->quoteName('#__app_sch_venue_services', 'b') . ' ON a.id = b.vid')
				->where($db->quoteName('b.sid') . ' = ' . $db->quote($sid))
				->order($db->quoteName('a.venue_name'));
			$db->setQuery($query);
			//echo $query->__toString();die();
			$venues = $db->loadObjectList();

			
			foreach($venues as $venue)
			{
				$options[$sid][] = [
					"id" => $venue->value,
					"name" => $venue->text
				];
			}
		}
		echo json_encode($options[$sid] ?? []);
		exit();
	}

	static function sendrequest()
	{
		$jinput			= Factory::getApplication()->input;
		$db				= Factory::getContainer()->get('db');
		$query			= $db->getQuery(true);
		$configClass	= OSBHelper::loadConfig();

		$data = json_decode(file_get_contents('php://input'), true);

		if (isset($data['name'], $data['email'], $data['phone'], $data['request_sid'], $data['startTime'], $data['endTime'], $data['message'], $data['date'])) 
		{
			if((int) $data['request_sid'] > 0)
			{
				$query->select('service_name')->from('#__app_sch_services')->where('id = '.$db->quote((int) $data['request_sid']));
				$db->setQuery($query);
				$service_name = $db->loadResult();
			}
			$order_email = $configClass['value_string_email_address'];
			//$recipient = 'admin@example.com';
			$subject = Text::_('OS_REQUEST_APPOINTMENT_FROM_CUSTOMER');
			$body = "
				<h2>".Text::_('OS_BOOKING_INFORMATION')."</h2>
				<p><strong>".Text::_('OS_NAME').":</strong> {$data['name']}</p>
				<p><strong>".Text::_('OS_EMAIL').":</strong> {$data['email']}</p>
				<p><strong>".Text::_('OS_PHONE').":</strong> {$data['phone']}</p>
				<p><strong>".Text::_('OS_SERVICE').":</strong> ".$service_name."</p>";

			if((int) $data['request_vid'] > 0)
			{
				$query->clear()->select('CONCAT(COALESCE(a.venue_name), ' - ', COALESCE(a.address)) as venue')->from('#__app_sch_venues')->where('id = '.$db->quote((int) $data['request_vid']));
				$db->setQuery($query);
				$venue = $db->loadResult();
				$body .= "<p><strong>".Text::_('OS_VENUE').":</strong> ".$venue."</p>";
			}

			$body .= "
				<p><strong>".Text::_('OS_DATE').":</strong> {$data['date']}</p>
				<p><strong>".Text::_('OS_START_TIME').":</strong> {$data['startTime']}</p>
				<p><strong>".Text::_('OS_END_TIME').":</strong> {$data['endTime']}</p>
				<p><strong>".Text::_('OS_NOTES').":</strong> {$data['message']}</p>
			";

			// Sử dụng Joomla để gửi email
			$mail = Factory::getMailer();
			$config = Factory::getApplication()->getConfig();
			$mail->setSender([$config->get('mailfrom'), $config->get('fromname')]);
			$mail->addRecipient($recipient);
			$mail->setSubject($subject);
			$mail->setBody($body);
			$mail->isHTML(true);

			$send = $mail->Send();
			if ($send !== true) {
				echo json_encode(['status' => 'error', 'message' => Text::_('OS_AN_ERROR_OCCURRED_WHILE_SENDING_EMAIL')]);
			} else {
				echo json_encode(['status' => 'success', 'message' => Text::_('OS_EMAIL_SENT_SUCCESSFULLY')]);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => Text::_('OS_INCOMPLETE_DATA')]);
		}
	}

	static function addcustombreaktime(){
        global $jinput;
        $db				= Factory::getContainer()->get('db');
        $eid			= $jinput->getInt('eid',0);
        $sid			= $jinput->getInt('sid',0);
        $bdate			= $jinput->get('bdate','','string');
        $bstart			= $jinput->get('bstart','','string');
        $bend			= $jinput->get('bend','','string');
		$employee_area	= $jinput->getInt('employee_area',0);
        $db->setQuery("Insert into #__app_sch_custom_breaktime (id,eid,sid,bdate,bstart,bend) values (NULL,'$eid','$sid','$bdate','$bstart','$bend')");
        $db->execute();

        self::getCustomBreakTime($eid, $sid, $employee_area);
        exit();
    }

    static function removecustombreaktime()
	{
        global $jinput;
        $db = Factory::getContainer()->get('db');
        $eid = $jinput->getInt('eid',0);
        $sid = $jinput->getInt('sid',0);
        $id = $jinput->getInt('id',0);
		$employee_area	= $jinput->getInt('employee_area',0);
        $db->setQuery("Delete from #__app_sch_custom_breaktime where id = '$id'");
        $db->execute();

        self::getCustomBreakTime($eid,$sid , $employee_area);
        exit();
    }
	
	static function customer($option)
	{
		global $mainframe,$configClass;
		$user = Factory::getApplication()->getIdentity();
		$db   = Factory::getContainer()->get('db');
		if(intval($user->id) == 0)
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		HTML_OsAppscheduleCalendar::customerCalendar();
	}
	
	/**
	 * Working calendar of Employee
	 *
	 * @param unknown_type $option
	 */
	static function employee($option)
	{
		global $mainframe,$configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$user = Factory::getApplication()->getIdentity();
		$db   = Factory::getContainer()->get('db');
		if(intval($user->id) == 0)
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$db->setQuery("SELECT COUNT(id) FROM #__app_sch_employee WHERE user_id = '$user->id' AND published = '1'");
		$count  = $db->loadResult();
		if($count == 0)
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		else
		{
			$db->setQuery("SELECT id FROM #__app_sch_employee WHERE user_id = '$user->id' AND published = '1'");
			$eid = $db->loadResult();
		}
		$employee = new stdClass();
		$employee = new OsAppTableEmployee($db); 
		if($eid > 0)
		{
			$employee->load((int)$eid);
			HTML_OsAppscheduleCalendar::employeeCalendar($employee);
		}
	}
	
	
	static function dateinfo($option){
		global $mainframe,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true); // Khởi tạo đối tượng query
		$day = $jinput->get('date','','string');
		$user = Factory::getApplication()->getIdentity();
		$db->setQuery("Select id from #__app_sch_employee where user_id = '$user->id'");
		$eid = $db->loadResult();
		if($eid > 0){
			
			$query->clear(); // Xóa bất kỳ truy vấn cũ nào

			// Chọn các trường cần lấy
			$query->select([
				'a.*',
				'c.service_name',
				'b.order_first_name',
				'b.order_name'
			])
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON ' . $db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id'))
			->innerJoin($db->quoteName('#__app_sch_services', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.sid'))
			->where([
				$db->quoteName('a.eid') . ' = ' . (int) $eid,
				$db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ')',
				$db->quoteName('a.booking_date') . ' = ' . $db->quote($day)
			]);

			$db->setQuery($query);
			$rows = $db->loadObjectList();

			HTML_OsAppscheduleCalendar::workinglistinOneDay($day,$rows);
		}
		exit();
	}
	
	/**
	 * Google Calendar
	 *
	 * @param unknown_type $option
	 */
	static function gCalendar($option){
		global $mainframe,$configClass;
		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$eid = HelperOSappscheduleCommon::getEmployeeId();
		$db  = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_employee where id = '$eid'");
		$employee = $db->loadObject();
		$config = new JConfig();
		$offset = $config->offset;
		if($employee->gcalendarid != ""){
		?>
		<table width="100%">
			<tr>
				<td width="50%" align="left">
					<div style="font-size:15px;font-weight:600;">
						<?php echo Text::_('OS_MY_GCALENDAR');?>
					</div>
				</td>
				<td	width="50%" style="text-align:right;">
					<input type="button" class="btn btn-warning" value="<?php echo Text::_('OS_BACK')?>" title="<?php echo Text::_('OS_GO_BACK')?>" onclick="javascript:history.go(-1);"/>
				</td>
			</tr>
			<tr>
				<td width="100%" colspan="2">
					<iframe src="https://www.google.com/calendar/embed?src=<?php echo $employee->gcalendarid?>&ctz=<?php echo $offset;?>" style="border: 0" width="<?php echo $configClass['gcalendar_width']?>" height="<?php echo $configClass['gcalendar_height']?>" frameborder="0" scrolling="no"></iframe>
				</td>
			</tr>
		</table>
		<?php
		}
	}
	
	static function availability($option)
	{
		global $mainframe,$configClass,$mapClass;
		if(!HelperOSappscheduleCommon::checkEmployee())
		{
			$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$mainframe->redirect(Uri::root()."index.php");
		}
		$eid = HelperOSappscheduleCommon::getEmployeeId();
		$db  = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_employee where id = '$eid'");
		$employee = $db->loadObject();

		HTML_OsAppscheduleCalendar::availabilityCalendar($employee);
		
	}

	static function getCustomBreakTime($eid, $sid = 0, $employee_area = 0)
	{
	    global $mapClass;
	    $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true); // Khởi tạo query object
		$query->clear(); // Xóa bất kỳ truy vấn cũ nào

		// Chọn dữ liệu cần thiết
		$query->select([
			'a.*',
			'b.service_name'
		])
		->from($db->quoteName('#__app_sch_custom_breaktime', 'a'))
		->innerJoin($db->quoteName('#__app_sch_services', 'b') . ' ON ' . $db->quoteName('a.sid') . ' = ' . $db->quoteName('b.id'))
		->where($db->quoteName('a.eid') . ' = ' . (int) $eid) 
		->order([
			$db->quoteName('a.bdate'),
			$db->quoteName('a.bstart'),
			$db->quoteName('a.bend')
		]);

		$db->setQuery($query);
		$customs = $db->loadObjectList();


        //get list service of current employee
		if($sid == 0)
		{
			$query->clear(); // Xóa truy vấn cũ

			// Chọn dữ liệu cần thiết
			$query->select([
				$db->quoteName('a.id') . ' AS value',
				$db->quoteName('a.service_name') . ' AS text'
			])
			->from($db->quoteName('#__app_sch_services', 'a'))
			->innerJoin($db->quoteName('#__app_sch_employee_service', 'b') . 
				' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.service_id'))
			->where($db->quoteName('b.employee_id') . ' = ' . (int) $eid); 

			$db->setQuery($query);
			$services = $db->loadObjectList();

			$optionArr = [];
			$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_SERVICE'));
			$optionArr = array_merge($optionArr,$services);
			$lists['services'] = HTMLHelper::_('select.genericlist',$optionArr,'sid','class="'.$mapClass['input-medium'].'"','value','text');
		}
		$lists['employee_area'] = $employee_area;
        HTML_OsAppscheduleCalendar::customBreaktime($customs,$lists);
    }


    /**
     * Generate hours
     *
     */
    static function generateHoursIncludeSecond(){
        $start = 0;
        $end = 23;
        $returnArr = [];
		$tmp	   = new \stdClass();
        $tmp->value = "";
        $tmp->text = "";
		$returnArr[0] = $tmp;
        for($i=$start;$i<=$end;$i++){
            for($j=0;$j<60;$j++){
                if($i<10){
                    $time = "0".$i;
                }else{
                    $time = $i;
                }
                $time .= ":";
                if($j<10){
                    $time .= "0".$j;
                }else{
                    $time .= $j;
                }
                $j += 14;

                $count = count($returnArr);
				$tmp	   = new \stdClass();
				$tmp->value = $time.":00";
				$tmp->text = $time.":00";
				$returnArr[$count] = $tmp;
            }
        }
        return $returnArr;
    }
}
?>
