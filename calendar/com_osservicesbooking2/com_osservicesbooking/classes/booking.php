<?php

/*------------------------------------------------------------------------
# booking.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author        Ossolution team
# copyright     Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license      http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites      https://www.joomdonation.com
# Technical     Support:  Forum - http://www.joomdonation.com/forum.html
*/
// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\Utilities\ArrayHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Table\Table;
use Joomla\CMS\User\User;
use Joomla\CMS\Component\ComponentHelper;

class OsAppscheduleForm{
	/**
	 * Default static function
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task){
		global $mainframe,$jinput;
		$mainframe = Factory::getApplication();

		OSBHelper::banned();

        $cid       = $jinput->get('cid',array(),'ARRAY');
        $cid       = ArrayHelper::toInteger($cid);
		switch ($task)
        {
			case "form_step1":
				OsAppscheduleForm::checkout();
			break;
			case "form_step2":
 				OsAppscheduleForm::confirm();
			break;
			case "form_register":
				OsAppscheduleForm::registerUser();
			break;
			case "form_remainpayment":
				OsAppscheduleForm::remainpayment();
			break;
		}
	}
	
	/**
	 * Checkout 
	 * Step1 
	 *
	 */
	static function checkout()
	{
		global $mainframe,$configClass,$jinput, $mapClass;
		$db						= Factory::getContainer()->get('db');
		$session                = Factory::getApplication()->getSession();
		$selected_date          = $session->get('selected_date');
		if($selected_date !="")
		{
		    $dateArr            = explode("-",$selected_date);
		    $year               = $dateArr[0];
		    $month              = $dateArr[1];
		    $day                = $dateArr[2];
        }
        $selected_datesArr = [];
        $menu = $mainframe->getMenu('site')->getActive();
        if (is_object($menu))
        {
            $params = $menu->getParams();
            $selected_dates = $params->get('selected_dates','');
            if($selected_dates != "" && $selected_dates != "DD-MM-YYYY")
            {
                $selected_datesArr = explode(",", $selected_dates);
            }
        }
		if(count($selected_datesArr) == 1 && ($selected_datesArr[0] == 'DD-MM-YYYY' || $selected_datesArr[0] == 'YYYY-MM-DD'))
		{
			$selected_datesArr = [];
		}
        $lists['selected_dates'] = $selected_datesArr;
		$employee_id 			= $jinput->getInt('employee_id',0);
		$category_id 			= $jinput->getInt('category_id',0);
		$vid		 			= $jinput->getInt('vid',0);
		$sid					= $jinput->getInt('sid',0);
		if(!OSBHelper::canAccessService($sid))
		{
			$jinput->set('sid',0);
		}

		$date_from				= OSBHelper::getStringValue('date_from','');
		if($date_from != "")
		{
			$current_time = strtotime($date_from);
		}
		else
		{
			$current_time = HelperOSappscheduleCommon::getRealTime();
		}
		$lists['current_time']  = $current_time;
		$date_to				= OSBHelper::getStringValue('date_to','');
		$lists['employee_id'] 	= $employee_id;
		$lists['category'] 		= $category_id;
		$lists['vid'] 			= $vid;
		$lists['date_from'] 	= $date_from;
		$lists['date_to'] 		= $date_to;
		$lists['sid']			= $sid;
		$lists['year']          = $year;
		$lists['month']         = $month;
		$lists['day']           = $day;

		if($category_id > 0)
		{
			$catSql = " and category_id = '$category_id' ";
		}
		else
		{
			$catSql = "";
		}
		
		if($employee_id > 0){
			$employeeSql = " and id in (Select service_id from #__app_sch_employee_service where employee_id = '$employee_id')";
		}else{
			$employeeSql = "";
		}
				
		if($vid > 0)
		{
			//$vidSql = " and id in (Select sid from #__app_sch_venue_services where vid = '$vid')";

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
		
		if($sid > 0)
		{
			$sidSql = " and id = '$sid'";
		}
		else
		{
			$sidSql = "";
		}

		$db->setQuery("Select count(id) from #__app_sch_services where published = '1' $sidSql $catSql $employeeSql $vidSql ".HelperOSappscheduleCommon::returnAccessSql('')." order by ordering");
		$count_services = $db->loadResult();

		$services               = OsAppscheduleAjax::prepareLoadServicesObjects('com_osservicesbooking',$lists['year'],$lists['month'],$lists['day'],$lists['category'],$lists['vid'],$lists['employee_id'],$lists['sid'],$lists['employee_id'], $count_services);

		$lists['services']      = $services;

		if(version_compare(JVERSION, '4.0.0-dev', 'lt'))
		{
			require_once(JPATH_ROOT."/components/com_content/helpers/route.php");
		}

		$document  = Factory::getApplication()->getDocument();
		$document->setTitle($configClass['business_name']." - ".Text::_('OS_CHECKOUT'));
		//$unique_cookie = $_COOKIE['unique_cookie'];
		$unique_cookie = $jinput->get('unique_cookie','','string');
		if($unique_cookie == "")
		{
			$unique_cookie = OSBHelper::getUniqueCookie();
		}
		setcookie('unique_cookie',$unique_cookie,time() + 3600);
		//get information from profile table
		$db					= Factory::getContainer()->get('db');
		$db->setQuery("Delete from #__app_sch_temp_fields where unique_cookie = '$unique_cookie'");
		$db->execute();
		$user				= Factory::getApplication()->getIdentity();
		$userId				= $user->id;
		//get profile
		if($user->id > 0)
		{	
			//check limit booking 
			if((int)$configClass['limit_booking'] > 0)
			{
				$limit_by   = $configClass['limit_by'];
				if(!OSBHelper::checkLimitBooking($user->email, $limit_by, $configClass['limit_booking'], $db))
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
					$session = Factory::getApplication()->getSession();
					$session->set('errorReason', $msg);
					OsAppscheduleDefault::redirecterrorform();
				}
			}
			
			$profile = new stdClass();
			$profile->order_country = "";
			$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');
			if($configClass['field_integration'] == 1 && (int) $userId > 0 && $userProfilePluginEnabled)
			{
				$coreFields = array('address','city','country','zip','phone','state');
				$additionalFields = array('address1', 'address2', 'postal_code', 'region', 'website' ,'dob');
				foreach($coreFields as $cfield)
				{
					$mappingField = $configClass[$cfield.'_mapping'];
					if($mappingField != "")
					{
						if(in_array($mappingField, $coreFields) || in_array($mappingField, $additionalFields))
						{
							$query = $db->getQuery(true);
							$query->select('profile_value')
								->from('#__user_profiles')
								->where('user_id=' . $userId)
								->where('profile_key = "profile.'.$mappingField.'"');
							$db->setQuery($query);
							$profile->{'order_'.$cfield} = json_decode($db->loadResult(), true);
						}
						else
						{
							$db->setQuery("Select a.`value` from #__fields_values as a inner join #__fields as b on a.field_id = b.id where a.item_id = '$userId' and b.name = ".$db->quote($mappingField));
							$profile->{'order_'.$cfield} = $db->loadResult();
						}	
					}
				}
			}
			elseif($configClass['field_integration'] == 2 && (int) $userId > 0)
			{
				$coreFields = array('address','city','country','zip','phone','state');
				foreach($coreFields as $cfield)
				{
					$mappingField = $configClass[$cfield.'_mapping'];
					if($mappingField != "")
					{
						$query = $db->getQuery(true);
						$query->select($mappingField)
							->from('#__jsn_users')
							->where('id=' . $userId);
						$db->setQuery($query);
						$profile->{'order_'.$cfield} = $db->loadResult();
					}
				}
			}
			elseif($configClass['field_integration'] == 0)
			{
				$db->setQuery("Select * from #__app_sch_userprofiles where user_id = '$userId'");
				$profile = $db->loadObject();
			}
			if($profile->order_country == "" && $configClass['default_country']  != "")
			{
				$order_country			= $configClass['default_country'];
			}
			else
			{
				$order_country			= $profile->order_country;
			}
		}

		if($order_country == "")
		{
			$order_country			= $configClass['default_country'];
		}

		if($configClass['value_sch_include_country'] == 2)
		{
			$star = " *";
		}
		else
		{
			$star = "";
		}
		
		$countryArr[] = HTMLHelper::_('select.option','', Text::_('OS_COUNTRY').$star);
		$db->setQuery("Select country_name as value, country_name as text from #__app_sch_countries order by country_name");
		$countries = $db->loadObjectList();
		$countryArr = array_merge($countryArr,$countries);
		$jsAdditionalCode = "";
		$extraSql = "";
		if($configClass['show_state_in'] == 0)
		{
			$jsAdditionalCode = "onChange='updateStateField()'";

			$optionArr = [];
			$default_country = $configClass['default_country'];
			if($default_country != "")
			{
				$db->setQuery("Select id from #__app_sch_countries where country_name like ".$db->quote($default_country));
				$default_country_id = $db->loadResult();
				$extraSql = " and country_id = '$default_country_id'";
			}
			$db->setQuery("Select id as value, state_name as text from #__app_sch_states where published = '1' ".$extraSql ." order by state_name");
			$states = $db->loadObjectList();
			$optionArr[] = HTMLHelper::_('select.option', '0', Text::_('OS_SELECT_STATE'));
			$optionArr = array_merge($optionArr, $states);
			if($configClass['value_sch_include_state'] == 2)
			{
				$requiredCss = "validate[required]";
			}
			else
			{
				$requiredCss = "";
			}
			$lists['states'] = HTMLHelper::_('select.genericlist', $optionArr, 'order_state', 'class="'.$mapClass['input-large']. ' '.$requiredCss.' form-select" ','value','text', $profile->order_state);
		}
		
		if($configClass['value_sch_include_country'] == 2)
		{
			$requiredCss = "validate[required]";
		}
		else
		{
			$requiredCss = "";
		}
		$lists['country'] = HTMLHelper::_('select.genericlist',$countryArr,'order_country','class="'.$mapClass['input-large']. ' '.$requiredCss.' form-select" '.$jsAdditionalCode,'value','text',$order_country);

		$optionArr = [];
		$optionArr[] = HTMLHelper::_('select.option','',Text::_('OS_SALUTATION'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MR',Text::_('OS_MR'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MS',Text::_('OS_MS'));
		$optionArr[] = HTMLHelper::_('select.option','OS_MRS',Text::_('OS_MRS'));
		$lists['salutation'] = HTMLHelper::_('select.genericlist',$optionArr,'order_salutation','class="'.$mapClass['input-large'].' form-select" ','value','text');

        $unique_cookie  = OSBHelper::getUniqueCookie();
        if($unique_cookie != "")
        {
            $db->setQuery("SELECT count(id) FROM #__app_sch_temp_orders WHERE unique_cookie like '$unique_cookie'");
            $count_order = $db->loadResult();
            if ($count_order > 0)
            {
                $db->setQuery("SELECT id FROM #__app_sch_temp_orders WHERE unique_cookie like '$unique_cookie'");
                $order_id = $db->loadResult();
                $db->setQuery("SELECT distinct sid FROM #__app_sch_temp_order_items WHERE order_id = '$order_id'");
                $count_services = $db->loadObjectList();
                if(count($count_services) == 1)
                {
                    $loadPaymentOfService = true;
                    $service = $count_services[0]->sid;
                }
                else
                {
                    $loadPaymentOfService = false;
                    $service = 0;
                }
            }
        }

		$db->setQuery("Select * from #__app_sch_fields where field_area = '1' and published = '1' and show_at_frontend = '1' order by ordering");
		$fields = $db->loadObjectList();
		if($configClass['disable_payments']  == 1)
		{
			$paymentMethod = $jinput->get('payment_method', os_payments::getDefautPaymentMethod($service), 'string');
			if (!$paymentMethod)
			    $paymentMethod = os_payments::getDefautPaymentMethod();
			
			###############Payment Methods parameters###############################
		
			//Creditcard payment parameters		
			$x_card_num         = $jinput->get('x_card_num', '', 'string');
			$expMonth           = $jinput->get('exp_month', date('m'), 'string') ;
			$expYear            = $jinput->get('exp_year', date('Y'), 'string') ;
			$x_card_code        = $jinput->get('x_card_code', '', 'string');
			$cardHolderName     = $jinput->get('card_holder_name', '', 'string') ;
			$lists['exp_month'] = HTMLHelper::_('select.integerlist', 1, 12, 1, 'exp_month', ' id="exp_month" class="input-mini form-select ishort validate[required]"  ', $expMonth, '%02d') ;
			$currentYear = date('Y') ;
			$lists['exp_year'] = HTMLHelper::_('select.integerlist', $currentYear, $currentYear + 10 , 1, 'exp_year', ' id="exp_year" class="input-mini form-select ishort validate[required]" ', $expYear) ;
			$options			=  array() ;
			$options[]			= HTMLHelper::_('select.option', 'Visa', Text::_('OS_VISA_CARD')) ;			
			$options[]			= HTMLHelper::_('select.option', 'MasterCard', Text::_('OS_MASTER_CARD')) ;
			$options[]			= HTMLHelper::_('select.option', 'Discover', Text::_('OS_DISCOVER')) ;
			$options[]			= HTMLHelper::_('select.option', 'Amex', Text::_('OS_AMEX')) ;
					
			$lists['card_type'] = HTMLHelper::_('select.genericlist', $options, 'card_type', ' class="'.$mapClass['input-medium'].' form-select" ', 'value', 'text') ;
			//Echeck
					
			$x_bank_aba_code    = $jinput->get('x_bank_aba_code', '', 'string') ;
			$x_bank_acct_num    = $jinput->get('x_bank_acct_num', '', 'string') ;
			$x_bank_name        = $jinput->get('x_bank_name', '', 'string') ;
			$x_bank_acct_name   = $jinput->get('x_bank_acct_name', '', 'string') ;
			$options = [];
			$options[] = HTMLHelper::_('select.option', 'CHECKING', Text::_('OS_BANK_TYPE_CHECKING')) ;
			$options[] = HTMLHelper::_('select.option', 'BUSINESSCHECKING', Text::_('OS_BANK_TYPE_BUSINESSCHECKING')) ;
			$options[] = HTMLHelper::_('select.option', 'SAVINGS', Text::_('OS_BANK_TYPE_SAVING')) ;
			$lists['x_bank_acct_type'] = HTMLHelper::_('select.genericlist', $options, 'x_bank_acct_type', ' class="inputbox" ', 'value', 'text', $jinput->get('x_bank_acct_type','','string')) ;
			
			$methods = os_payments::getPaymentMethods(true, false, $service) ;

			$lists['x_card_num']        = $x_card_num;
			$lists['x_card_code']       = $x_card_code;
			$lists['cardHolderName']    = $cardHolderName;
			$lists['x_bank_acct_num']   = $x_bank_acct_num;
			$lists['x_bank_acct_name']  = $x_bank_acct_name;
			$lists['methods']           = $methods;
			$lists['idealEnabled']      = 0;

			$lists['paymentMethod']     = $paymentMethod;
		}

		
		
		$dialArr[] 	                    = HTMLHelper::_('select.option','',Text::_('OS_SELECT_DIAL_CODE'));
		$db->setQuery("SELECT id as value, concat(country,'-',dial_code) as text FROM #__app_sch_dialing_codes ORDER BY country" );
		$dial_rows                      = $db->loadObjectList();
		$dialArr	                    = array_merge($dialArr,$dial_rows);
		$lists['dial']                  = HTMLHelper::_('select.genericlist',$dialArr,'dial_code','class="'.$mapClass['input-small'].' form-select" style="width:125px;"','value','text',$configClass['clickatell_defaultdialingcode']);
		$total                          = OsAppscheduleAjax::getOrderCost();
		$lists['total']                 = $total;
		HTML_OsAppscheduleForm::checkoutLayout($lists,$fields,$profile);
	}
	
	/**
	 * Checkout Step2 
	 * Confirmation user information
	 *
	 */
	static function confirm()
    {
		global $mainframe,$configClass,$jinput;
		$session				= Factory::getApplication()->getSession();
		$db						= Factory::getContainer()->get('db');
		$user					= Factory::getApplication()->getIdentity();
		$order_email			= $jinput->getString('order_email','');

		if($user->id > 0 || $order_email != "")
		{	
			if($user->id > 0)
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
						
						$session->set('errorReason', $msg);
						OsAppscheduleDefault::redirecterrorform();
					}
				}
				else
				{
					$unique_cookie = OSBHelper::getUniqueCookie();
					$db->setQuery("Select id from #__app_sch_temp_orders where unique_cookie like '$unique_cookie'");
					$temp_order_id = $db->loadResult();
					if((int)$temp_order_id == 0)
					{
						//return JError::raise(E_WARNING, 404, Text::_('JERROR_ALERTNOAUTHOR'));
						//throw new Exception (Text::_('JERROR_ALERTNOAUTHOR'));

						$session->set('errorReason', Text::_('JERROR_ALERTNOAUTHOR'));
						OsAppscheduleDefault::redirecterrorform();
					}
					$db->setQuery("Select * from #__app_sch_temp_order_items where order_id = '$temp_order_id'");
					$orders = $db->loadObjectList();
					foreach($orders as $order)
					{
						if((int) $configClass['limit_booking'] > 0 && !OSBHelper::checkLimitBookingOrderItems($email, $limit_by, $configClass['limit_booking'], $db, $order, $unique_cookie))
						{
							$config = Factory::getApplication()->getConfig();
							$bdate  = $order->booking_date;
							$tdate	= Factory::getDate($bdate, $config->get('offset'));

							switch ($limit_by)
							{
								case "0":
									$msg = sprintf(Text::_('OS_YOU_CANNOT_BOOK_MORE_THAN_APPOINTMENTS_IN_DAY'), (int) $configClass['limit_booking'], $order->booking_date);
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
									$msg = sprintf(Text::_('OS_YOU_CANNOT_BOOK_MORE_THAN_APPOINTMENTS_IN_WEEK'), (int) $configClass['limit_booking'], Text::_('OS_FROM').': '.$fromDate. ' '.Text::_('OS_TO').': '.$toDate);
								break;
								case "2":
									$tdate->setDate($tdate->year, $tdate->month, 1);
									$month = $tdate->format('M Y');
									$msg = sprintf(Text::_('OS_YOU_CANNOT_BOOK_MORE_THAN_APPOINTMENTS_IN_MONTH'), (int) $configClass['limit_booking'], $month);
								break;
							}
							//throw new Exception($msg, 500);

							$session->set('errorReason', $msg);
							OsAppscheduleDefault::redirecterrorform();
						}
					}
				}
			}
		}
		$employee_id            = $jinput->getInt('employee_id',0);
		$category_id            = $jinput->getInt('category_id',0);
		$vid		            = $jinput->getInt('vid',0);
		$service_id	            = $jinput->getInt('service_id',0);
		$lists['employee_id'] 	= $employee_id;
		$lists['category'] 		= $category_id;
		$lists['vid'] 			= $vid;
		$date_from				= OSBHelper::getStringValue('date_from','');
		$date_to				= OSBHelper::getStringValue('date_to','');
		if($date_from == '0')
		{
		    $date_from = '';
		}
        if($date_to == '0')
        {
            $date_to = '';
        }
		$lists['date_from'] 	= $date_from;
		if($date_from != "")
		{
			$current_time       = strtotime($date_from);
		}
		else
		{
			$current_time       = HelperOSappscheduleCommon::getRealTime();
		}
		$lists['current_time']  = $current_time;
		$lists['date_to'] 		= $date_to;
        $selected_datesArr      = [];
        $menu = $mainframe->getMenu('site')->getActive();
        if (is_object($menu))
        {
            $params = $menu->getParams();
            $selected_dates     = $params->get('selected_dates','');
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
        $passcaptcha            = 0;
        if($user->id > 0 && $configClass['pass_captcha'] == 1)
        {
            $passcaptcha        = 1;
        }
        //only check reCaptcha if recaptcha is enabled and by passcaptcha is no
		if(($configClass['value_sch_include_captcha'] == 3 || $configClass['value_sch_include_captcha'] == 2) && $passcaptcha == 0)
		{
			$captchaPlugin		= Factory::getApplication()->get('captcha');
			$plugin				= PluginHelper::getPlugin('captcha', $captchaPlugin);
			$res				= Captcha::getInstance($captchaPlugin)->checkAnswer($jinput->post->get('recaptcha_response_field', '', 'string'));
			if (!$res)
			{
				$mainframe->enqueueMessage(Text::_('OS_CAPTCHA_IS_INVALID'));
			    $mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&employee_id='.$employee_id.'&vid='.$vid.'&service_id='.$service_id.'&category_id='.$category_id.'&Itemid='.$jinput->getInt('Itemid',0)));
			}
		}
		
		$document  = Factory::getApplication()->getDocument();
		$document->setTitle($configClass['business_name']." - ".Text::_('OS_CONFIRM_INFORMATION'));
		$coupon_id = $jinput->getInt('coupon_id',0);
		$user = Factory::getApplication()->getIdentity();
		if($coupon_id > 0)
		{
			$db->setQuery("Select * from #__app_sch_coupons where id = '$coupon_id'");
			$coupon			= $db->loadObject();
			$max_user_use	= $coupon->max_user_use;
			$max_total_use	= $coupon->max_total_use;
			if($max_total_use > 0)
			{
				$db->setQuery("Select count(id) from #__app_sch_coupon_used where coupon_id = '$coupon_id'");
				$nused = $db->loadResult();
				if($nused >= $max_total_use)
				{
					$coupon_id = 0;
				}
			}
			if(($max_user_use > 0) && ($coupon_id > 0))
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
		$coupon = [];
		if($coupon_id > 0)
		{
			$db->setQuery("Select * from #__app_sch_coupons where id = '$coupon_id'");
			$coupon = $db->loadObject();
		}
		
		$tax = $configClass['tax_payment'];
		$total = OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem(0);
		$fieldObj = [];

		$db->setQuery("Select * from #__app_sch_fields where published = '1' and field_area = '1'");
		$fieldArr = $db->loadObjectList();
		if(count($fieldArr) > 0)
		{
			$field_amount = 0;
			for($i=0;$i<count($fieldArr);$i++)
			{
				$field_data = "";
				$field  = $fieldArr[$i];
				$field_type = $field->field_type;
				switch($field_type)
				{
					case "0":
						$field_data = $jinput->getString('field_'.$field->id);
						$fvalue = $field_data;
					break;
					case "1":
						$field_data = "";
						$fvalue = $jinput->getInt('field_'.$field->id);
						if($fvalue > 0)
						{
							$db->setQuery("Select * from `#__app_sch_field_options` where id = '$fvalue'");
							$fieldOption = $db->loadObject();
							$field_data .= OSBHelper::getLanguageFieldValue($fieldOption,'field_option');
							if(($fieldOption->additional_price > 0) || ($fieldOption->additional_price < 0))
							{
								$field_data.= " - (".OSBHelper::showMoney($fieldOption->additional_price,0).")";
								//$field_amount += $fieldOption->additional_price;
							}
						}
					break;
					case "2":
						$fvalue = $jinput->getString('field_'.$field->id,'');
						//$fieldValueArr = explode(",",$fvalue);
						if($fvalue != "")
						{
							$fvalue = explode(",", $fvalue);
							for($j=0;$j<count($fvalue);$j++)
							{
								$temp = $fvalue[$j];
								$db->setQuery("Select * from `#__app_sch_field_options` where id = '$temp'");
								$fieldOption = $db->loadObject();
								//if($fieldOption->additional_price > 0){
									$field_amount += $fieldOption->additional_price;
								//}
								$field_data .= OSBHelper::getLanguageFieldValue($fieldOption,'field_option');
								if(($fieldOption->additional_price > 0) || ($fieldOption->additional_price < 0))
								{
									$field_data.= " - (".OSBHelper::showMoney($fieldOption->additional_price,0).")";
								}
								$field_data .= ",";
							}
							$field_data = substr($field_data,0,strlen($field_data)-1);
							$fvalue = implode(",", $fvalue);
						}
					break;
					case "3":
						$photo_name                     = "field_".$field->id;
						$fvalue                         = "";
						$field_data                     = "";
						if(is_uploaded_file($_FILES[$photo_name]['tmp_name']))
						{
							if(OSBHelper::checkIsPhotoFileUploaded($photo_name))
							{
								$image_name             = $_FILES[$photo_name]['name'];
								$image_name             = OSBHelper::processImageName(time().$image_name);
								$original_image_link    = JPATH_ROOT."/images/osservicesbooking/fields/".$image_name;
								move_uploaded_file($_FILES[$photo_name]['tmp_name'],$original_image_link);
								$field_data             = "<img src='".Uri::root()."images/osservicesbooking/fields/".$image_name."' width='120'/>";
								$fvalue                 = $image_name;
							}
						}
					break;
					case "4":
						$photo_name                     = "field_".$field->id;
						$fvalue                         = "";
						$field_data                     = "";
						if(is_uploaded_file($_FILES[$photo_name]['tmp_name']))
						{
							if(OSBHelper::checkIsFileUploaded($photo_name))
							{
								$image_name             = $_FILES[$photo_name]['name'];
								$image_name             = OSBHelper::processImageName(time().$image_name);
								$original_image_link    = JPATH_ROOT."/images/osservicesbooking/fields/".$image_name;
								move_uploaded_file($_FILES[$photo_name]['tmp_name'],$original_image_link);
								$field_data             = "<a href='".Uri::root()."images/osservicesbooking/fields/".$image_name."' target='_blank'>".$image_name."</a>";
								$fvalue                 = $image_name;
							}
						}
					break;
				}
				
				$count				   = count($fieldObj);
				$tmp				   = new \stdClass();
				$tmp->field            = $field;
				$tmp->fvalue           = $field_data;
				$tmp->fieldoptions     = $fvalue;
				$fieldObj[$count]	   = $tmp;
			}
		}

		$total += $field_amount;
		if($configClass['disable_payments'] == 1)
		{
			$select_payment 	= OSBHelper::getStringValue('payment_method','');
			if($select_payment !=  "")
			{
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
				$lists['card_holder_name']  = $card_holder_name;
			}
		}
		
		//Saving profile
		$profile = new OsAppTableProfile($db); 
		$user = Factory::getApplication()->getIdentity();
		if($user->id > 0)
		{
			/*
			$db->setQuery("Select count(id) from #__app_sch_userprofiles where user_id = '$user->id'");
			$count = $db->loadResult();
			if($count > 0)
			{
				$db->setQuery("Select id from #__app_sch_userprofiles where user_id = '$user->id'");
				$id = $db->loadResult();
				$profile->id = $id;
			}
			else
			{
				$profile->id = 0;
			}
			$profile->user_id 		= $user->id;
            $profile->order_name 	= $jinput->get('order_name','','string');
            $profile->order_email 	= $jinput->get('order_email','','string');
            $profile->order_phone 	= $jinput->get('order_phone','','string');
            $profile->order_country = $jinput->get('order_country','','string');
            $profile->order_address = $jinput->get('order_address','','string');
            $profile->order_state 	= $jinput->get('order_state','','string');
            $profile->order_city 	= $jinput->get('order_city','','string');
            $profile->order_zip 	= $jinput->get('order_zip','','string');
			$profile->store();
			
			//check and update into User profile table
			
			if($configClass['integrate_user_profile'] == 1)
			{
				$newprofile = new stdClass();
				$profileArr = array('address1','city','country','postal_code','phone');
				$profileArr1 = array('order_address','order_city','order_country','order_zip','order_phone');
				for($i=0;$i<count($profileArr);$i++)
				{
					$userprofile = $profileArr[$i];
					$db->setQuery("Select count(user_id) from #__user_profiles where user_id = '$user->id' and profile_key like 'profile.".$userprofile."'");
					$count = $db->loadResult();
					if($count > 0)
					{
						$db->setQuery("Update #__user_profiles set profile_value = '".$profile->{$profileArr1[$i]}."' where user_id = '$user->id' and profile_key like 'profile.".$userprofile."'");
						$db->execute();
					}
					else
					{
						$db->setQuery("Insert into #__user_profiles (user_id,profile_key,profile_value) values ('$user->id','profile.".$userprofile."','".$profile->{$profileArr1[$i]}."')");
						$db->execute();
					}
				}
			}
			*/
		}

		if($configClass['value_sch_reminder_enable'] == 1 && $configClass['enable_reminder'] == 1)
		{
			$lists['receive_reminder'] = $jinput->getInt('receive_reminder',0);
		}
		HTML_OsAppscheduleForm::confirmInforFormHTML($total,$fieldObj,$lists,$coupon);
	}
	
	/**
	 * Register User
	 *
	 */
	static function registerUser()
	{
		global $mainframe,$configClass,$jinput;
		$session = Factory::getApplication()->getSession();
		if ($configClass['active_privacy'] && $configClass['privacy_policy_article_id'] > 0)
		{
			$session->set('pass_privacy',1);
		}
		$lang = Factory::getApplication()->getLanguage() ;
		$tag = $lang->getTag();
		if (!$tag)
			$tag = 'en-GB' ;
			
		$lang->load('com_users', JPATH_ROOT, $tag);
        $order_name 		= $jinput->get("order_name","","string");
        $order_email 		= $jinput->get("order_email","","string");
        $order_username 	= $jinput->get("username","","string");
        $order_password 	= $jinput->get("password1","","string");
		
		$data['name'] 		= $order_name;
		$data['password'] 	= $order_password;
		$data['email'] 		= $order_email ;
		$data['email1'] 	= $order_email ;
		$data['username']   = $order_username;
		$data['password2']  = $order_password;
		
		$user				= new User  ;
		$params				= ComponentHelper::getParams('com_users');
		$data['groups']		= [];
		$data['groups'][]	= $params->get('new_usertype', 2) ;
		$useractivation		= $params->get('useractivation');
		$sendActivationEmail = $configClass['sendActivationEmail'];

		$data['block']		= 0;
		if (!$user->bind($data)) 
		{
			//JError::raiseError(Text::sprintf('COM_USERS_REGISTRATION_BIND_FAILED', $user->getError()));
			//return false;
			$msg = Text::sprintf('OS_COM_USERS_REGISTRATION_BIND_FAILED', $user->getError());
			$mainframe->enqueueMessage($msg);
			$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&category_id='.$jinput->getInt('category_id',0)."&vid=".$jinput->getInt('vid',0)."&employee_id=".$jinput->getInt('employee_id',0)));
		}
		// Store the data.
		if (!$user->save()) 
		{
			$msg = Text::sprintf('OS_COM_USERS_REGISTRATION_SAVE_FAILED', $user->getError());
			$mainframe->enqueueMessage($msg);
			$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&category_id='.$jinput->getInt('category_id',0)."&vid=".$jinput->getInt('vid',0)."&employee_id=".$jinput->getInt('employee_id',0)));
		}
		//}								
		//process login
		if($configClass['use_ssl'] == 1)
		{
			$returnUrl = Route::_($configClass['root_link'].'index.php?option=com_osservicesbooking&task=form_step1&category_id='.$jinput->getInt('category_id',0).'&employee_id='.$jinput->getInt('employee_id',0).'&vid='.$jinput->getInt('vid',0).'&Itemid='.$jinput->getInt('Itemid'));
		}
		else
		{
			$returnUrl = Route::_(Uri::root().'index.php?option=com_osservicesbooking&task=form_step1&category_id='.$jinput->getInt('category_id',0).'&employee_id='.$jinput->getInt('employee_id',0).'&vid='.$jinput->getInt('vid',0).'&Itemid='.$jinput->getInt('Itemid'));
		}
		
		$options = [];
		$options['remember'] = 1;
		$options['return'] = $returnUrl;

		$credentials = [];
		$credentials['username'] = $order_username;
		$credentials['password'] = $order_password;
		
		//preform the login action
		//$error = $mainframe->login($credentials, $options);
		//end login
		if (true === $mainframe->login($credentials, $options)) {
			// Success
			//$app->setUserState('users.login.form.data', array());
			//$app->redirect(JRoute::_($app->getUserState('users.login.form.return'), false));
			$mainframe->redirect($returnUrl);
		} else {
			// Login failed !
			$data['remember'] = (int) $options['remember'];
			$mainframe->setUserState('users.login.form.data', $data);
			$mainframe->redirect(Route::_('index.php?option=com_users&view=login', false));
		}
	}


	static function remainpayment()
	{
		global $configClass, $jinput, $mainframe;
		$id		= $jinput->getInt('id', 0);
		if(!OSBHelper::allowRemainPayment($id))
		{
			//throw new Exception (Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			$session = Factory::getApplication()->getSession();
			$session->set('errorReason', Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
			OsAppscheduleDefault::redirecterrorform();
		}
		$document = Factory::getApplication()->getDocument();
		$document->setTitle(Text::_('OS_MAKE_REMAIN_PAYMENT'). ' #'.$id);
		$pathway  = $mainframe->getPathway();
		$pathway->addItem(Text::_('OS_MAKE_REMAIN_PAYMENT'). ' #'.$id,Uri::root().'index.php?option=com_osservicesbooking&task=form_remainpayment&id='.$$id.'&Itemid='.$jinput->getInt('Itemid',0));
		$db		  = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_orders where id = '$id'");
		$order  = $db->loadObject();
		$lists['order'] = $order;

		if($order->order_payment == "os_offline")
		{
			$amount = $order->order_final_cost;
		}
		else
		{
			$amount = $order->order_final_cost - $order->order_upfront + $order->payment_fee;
		}
		$lists['amount']	= $amount;
		$paymentMethod		= $jinput->get('payment_method', os_payments::getDefautPaymentMethod($service), 'string');
		if (!$paymentMethod)
			$paymentMethod = os_payments::getDefautPaymentMethod();
		
		###############Payment Methods parameters###############################
	
		//Creditcard payment parameters		
		$x_card_num         = $jinput->get('x_card_num', '', 'string');
		$expMonth           = $jinput->get('exp_month', date('m'), 'string') ;
		$expYear            = $jinput->get('exp_year', date('Y'), 'string') ;
		$x_card_code        = $jinput->get('x_card_code', '', 'string');
		$cardHolderName     = $jinput->get('card_holder_name', '', 'string') ;
		$lists['exp_month'] = HTMLHelper::_('select.integerlist', 1, 12, 1, 'exp_month', ' id="exp_month" class="validate[required] input-mini form-select ishort"  ', $expMonth, '%02d') ;
		$currentYear = date('Y') ;
		$lists['exp_year'] = HTMLHelper::_('select.integerlist', $currentYear, $currentYear + 10 , 1, 'exp_year', ' id="exp_year" class="validate[required] input-mini form-select ishort" ', $expYear) ;
		$options			=  array() ;
		$options[]			= HTMLHelper::_('select.option', 'Visa', Text::_('OS_VISA_CARD')) ;			
		$options[]			= HTMLHelper::_('select.option', 'MasterCard', Text::_('OS_MASTER_CARD')) ;
		$options[]			= HTMLHelper::_('select.option', 'Discover', Text::_('OS_DISCOVER')) ;
		$options[]			= HTMLHelper::_('select.option', 'Amex', Text::_('OS_AMEX')) ;
				
		$lists['card_type'] = HTMLHelper::_('select.genericlist', $options, 'card_type', ' class="'.$mapClass['input-medium'].' form-select" ', 'value', 'text') ;
		//Echeck
				
		$x_bank_aba_code    = $jinput->get('x_bank_aba_code', '', 'string') ;
		$x_bank_acct_num    = $jinput->get('x_bank_acct_num', '', 'string') ;
		$x_bank_name        = $jinput->get('x_bank_name', '', 'string') ;
		$x_bank_acct_name   = $jinput->get('x_bank_acct_name', '', 'string') ;
		$options			= [];
		$options[]			= HTMLHelper::_('select.option', 'CHECKING', Text::_('OS_BANK_TYPE_CHECKING')) ;
		$options[]			= HTMLHelper::_('select.option', 'BUSINESSCHECKING', Text::_('OS_BANK_TYPE_BUSINESSCHECKING')) ;
		$options[]			= HTMLHelper::_('select.option', 'SAVINGS', Text::_('OS_BANK_TYPE_SAVING')) ;
		$lists['x_bank_acct_type'] = HTMLHelper::_('select.genericlist', $options, 'x_bank_acct_type', ' class="inputbox" ', 'value', 'text', $jinput->get('x_bank_acct_type','','string')) ;
		
		$methods = os_payments::getPaymentMethods(true, false, $service) ;

		$lists['x_card_num']        = $x_card_num;
		$lists['x_card_code']       = $x_card_code;
		$lists['cardHolderName']    = $cardHolderName;
		$lists['x_bank_acct_num']   = $x_bank_acct_num;
		$lists['x_bank_acct_name']  = $x_bank_acct_name;
		$lists['methods']           = $methods;
		$lists['idealEnabled']      = 0;

		$lists['paymentMethod']     = $paymentMethod;

		HTML_OsAppscheduleForm::remainPaymentForm($lists);
	}
}
?>
