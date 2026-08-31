<?php
/*------------------------------------------------------------------------
# booking.html.php: Ossolution Services Booking
# ------------------------------------------------------------------------
# author:           Ossolution team
# copyright:        Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license:         https://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites:         https://www.joomdonation.com
# Technical Support https://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Associations;
use Joomla\CMS\Captcha\Captcha;
use Joomla\Registry\Registry;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Filesystem\Path;
use Joomla\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;

class HTML_OsAppscheduleForm
{
	/**
	 * Confirm information form
	 *
	 * @param unknown_type $option
	 * @param unknown_type $total
	 * @param unknown_type $fieldObj
	 * @param unknown_type $lists
	 */
	static function confirmInforFormHTML($total,$fieldObj,$lists,$coupon)
    {
		global $mainframe,$mapClass,$configClass,$deviceType,$jinput;
		//jimport('joomla.html.pane');
		$pane           =& JPane::getInstance('tabs');
		$methods        = os_payments::getPaymentMethods(true, false) ;
		OSBHelper::showProgressBar('form_step2',0);
		?>
		<div id="msgDiv" style="width:100%;">
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?> <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
			<?php 
			$show_calendar = 0;
			if($configClass['show_calendar_box'] == 1)
			{ //show all page
				if(!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to']))
				{
					$show_calendar = 1;
				}
			}

			if($configClass['using_cart'] == 1 || $show_calendar == 1 || count($lists['selected_dates']) > 0)
			{
				$secondDiv = $mapClass['span8'];
				if($configClass['calendar_position'] == 0)
				{
					?>
					<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft">
						<?php
						if(count($lists['selected_dates']) > 0 && $configClass['show_calendar_box'] == 1)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									HelperOSappscheduleCalendar::listDates($lists['selected_dates']);
									?>
								</div>
							</div>
							<?php
						}
						elseif((!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to'])) && ($configClass['show_calendar_box'] == 1))
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?> norightleftmargin">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$lists['category'],$lists['employee_id'],$lists['vid'], $lists['sid'],$lists['date_from'],$lists['date_to']);
								?>
								<input type="hidden" name="ossmh" id="ossmh" value="<?php echo intval(date("m",$lists['current_time']))?>" />
								<input type="hidden" name="ossyh" id="ossyh" value="<?php echo intval(date("Y",$lists['current_time']))?>" />
							</div>
						</div>
						<div class="clearfix" style="height:10px;"></div>
						<?php }
						if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCommon::generateCartLayout($lists['vid'],$lists['category'],$lists['employee_id'],$lists['date_from'],$lists['date_to']);
								?>
								<div id="servicebox" style="display:none;">
									
								</div>
							</div>
						</div>
						<?php } ?>
						<div class="clearfix"></div>
					</div>
				<?php
				}
			}
			else
			{
				$secondDiv = "span12";
			}
			?>
			<div class="<?php echo $secondDiv;?>" id="maindivright">
				<div id="maincontentdiv">
					<?php
					HTML_OsAppscheduleForm::showConfirmFormHTML($total,$fieldObj,$lists,$coupon);
					?>
				</div>
				<div  style="display:none;">
					<?php
					echo HTMLHelper::_('calendar','', 'calendarvl', 'calendarvl', '%Y-%m-%d', array('class'=>'input-small', 'size'=>'19',  'maxlength'=>'19','style'=>'width:80px;'));
					?>
				</div>
			</div>
			<?php
			if($configClass['using_cart'] == 1 || $show_calendar == 1 || count($lists['selected_dates']) > 0)
			{
				$secondDiv = $mapClass['span8'];
				if($configClass['calendar_position'] == 1)
				{
					?>
					<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft">
						<?php
						if(count($lists['selected_dates']) > 0 && $configClass['show_calendar_box'] == 1)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									HelperOSappscheduleCalendar::listDates($lists['selected_dates']);
									?>
								</div>
							</div>
							<?php
						}
						elseif((!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to'])) && ($configClass['show_calendar_box'] == 1))
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?> norightleftmargin">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$lists['category'],$lists['employee_id'],$lists['vid'], $lists['sid'],$lists['date_from'],$lists['date_to']);
								?>
								<input type="hidden" name="ossmh" id="ossmh" value="<?php echo intval(date("m",$lists['current_time']))?>" />
								<input type="hidden" name="ossyh" id="ossyh" value="<?php echo intval(date("Y",$lists['current_time']))?>" />
							</div>
						</div>
						<div class="clearfix" style="height:10px;"></div>
						<?php }
						if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCommon::generateCartLayout($lists['vid'],$lists['category'],$lists['employee_id'],$lists['date_from'],$lists['date_to']);
								?>
								<div id="servicebox" style="display:none;">
									
								</div>
							</div>
						</div>
						<?php } ?>
						<div class="clearfix"></div>
					</div>
				<?php
				}
			}			
			?>
		</div>
		<div class="clearfix"></div>
		<?php
		if($configClass['using_cart'] == 1 && ($deviceType == "mobile" || $deviceType == "tablet"))
		{
		?>
		<div class="clearfix" style="height:10px;"></div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<?php
				HelperOSappscheduleCommon::generateCartLayout($vid,$category->id,$employee_id,$date_from,$date_to);
				?>				
				<div id="servicebox" style="display:none;">
					
				</div>
			</div>
		</div>
		<?php }
		if($configClass['show_footer'] == 1 && $configClass['footer_content'] != "")
		{
			
			?>
			<div class="osbfootercontent">
				<?php echo $configClass['footer_content'];?>
			</div>
			<?php
			
		}
		?>
		<input type="hidden" name="option" value="com_osservicesbooking" /> 
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="month"  id="month" value="<?php echo intval(date("m",$lists['current_time']))?>" />
		<input type="hidden" name="year"  id="year" value="<?php echo date("Y",$lists['current_time'])?>" />
		<input type="hidden" name="day"  id="day" value="<?php echo intval(date("d",$lists['current_time']));?>" />
		<input type="hidden" name="select_day" id="select_day" value="<?php echo $day;?>" />
		<input type="hidden" name="select_month" id="select_month" value="<?php echo $month;?>" />
		<input type="hidden" name="select_year" id="select_year" value="<?php echo $year;?>" />
		<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root()?>"  />
		<input type="hidden" name="order_id" id="order_id" value="" />
		<input type="hidden" name="current_date" id="current_date" value=""  />
		<input type="hidden" name="use_captcha" id="use_captcha" value="<?php echo $configClass['value_sch_include_captcha'];?>" />
		<input type="hidden" name="category_id" id="category_id" value="<?php echo $jinput->getInt('category_id',0)?>" />
		<input type="hidden" name="employee_id" id="employee_id" value="<?php echo $jinput->getInt('employee_id',0)?>" />
		<input type="hidden" name="vid" id="vid" value="<?php echo $jinput->getInt('vid',0)?>" />
		<input type="hidden" name="selected_item" id="selected_item" value="" />
		<input type="hidden" name="sid" id="sid" value="<?php echo $jinput->getInt('sid',0);?>" />
		<input type="hidden" name="eid" id="eid" value="" />
		<input type="hidden" name="coupon_id" id="coupon_id" value="" />
		<input type="hidden" name="current_link" id="current_link" value="<?php echo $configClass['current_link']?>" />
		<input type="hidden" name="calendar_normal_style" id="calendar_normal_style" value="<?php echo $configClass['calendar_normal_style'];?>" />
		<input type="hidden" name="calendar_currentdate_style" id="calendar_currentdate_style" value="<?php echo $configClass['calendar_currentdate_style'];?>" />
		<input type="hidden" name="calendar_activate_style" id="calendar_activate_style" value="<?php echo $configClass['calendar_activate_style'];?>" />
		<input type="hidden" name="booked_timeslot_background" id="booked_timeslot_background" value="<?php echo ($configClass['booked_timeslot_background'] != '') ? $configClass['booked_timeslot_background']:'red';?>" />
		<input type="hidden" name="use_js_popup" id="use_js_popup" value="<?php echo $configClass['use_js_popup'];?>" />
		<input type="hidden" name="using_cart" id="using_cart" value="<?php echo $configClass['using_cart'];?>" />
		<input type="hidden" name="date_from" id="date_from" value="<?php echo $lists['date_from'];?>" />
		<input type="hidden" name="date_to" id="date_to" value="<?php echo $lists['date_to'];?>" />
		<input type="hidden" name="temp_item" id="temp_item" value="" />
		<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
		<input type="hidden" name="count_services" id="count_services" value="" />
		<input type="hidden" name="show_end_time" id="show_end_time" value="<?php echo $configClass['show_end_time'];?>" />
		<input type="hidden" name="services" id="services" value="" />
		<?php
		if(OSBHelper::isJoomla4())
		{
			$j4 = 1;
		}
		else
		{
			$j4 = 0;
		}
		?>
		<input type="hidden" name="j4" id="j4" value="<?php echo $j4;?>" />
		<div  id="divtemp" style="width:1px;height:1px;"></div>
		<script language="javascript">
		<?php
			os_payments::writeJavascriptObjects();
		?>
		function removeItem(itemid,sid,start_time,end_time,eid)
        {
			var answer = 0;
			<?php if($configClass['use_js_popup'] == 1){?>
			customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>").then(function(result){
				if(result)
				{
					event.preventDefault();
					var category_id		= document.getElementById('category_id');
					var employee_id     = document.getElementById('employee_id');
					var vid				= document.getElementById('vid');
					var live_site		= document.getElementById('live_site');
					var count_services  = document.getElementById('count_services');
					removeItemAjax(itemid,live_site.value,sid,start_time,end_time,eid, category_id.value, employee_id.value,vid.value,count_services.value);
				}
			});
			<?php }else{ ?>
			var answer = 1;
			<?php } ?>
			if(answer == 1)
			{
				var category_id		= document.getElementById('category_id');
				var employee_id     = document.getElementById('employee_id');
				var vid				= document.getElementById('vid');
				var live_site		= document.getElementById('live_site');
				var count_services  = document.getElementById('count_services');
				removeItemAjax(itemid,live_site.value,sid,start_time,end_time,eid, category_id.value, employee_id.value,vid.value,count_services.value);
			}
		}
		function removeAllItem(sid, employee_id, category_id, vid)
        {
			var answer = 0;
			<?php if($configClass['use_js_popup'] == 1){?>
			customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>").then(function(result){
				if(result)
				{
					event.preventDefault();
					if(parseInt(category_id) == 0)
					{
						var category_id		= document.getElementById('category_id');
						category_id			= category_id.value;
					}
					if(parseInt(employee_id) == 0)
					{
						var employee_id		= document.getElementById('employee_id');
						employee_id			= employee_id.value;
					}
					if(parseInt(vid) == 0)
					{
						var vid				= document.getElementById('vid');
						vid					= vid.value;
					}

					var live_site		= document.getElementById('live_site');
					var count_services  = document.getElementById('count_services');
					removeAllItemAjax(live_site.value,sid,category_id, employee_id,vid,count_services.value);
				}
			});
			<?php }else{ ?>
			var answer = 1;
			<?php } ?>
			if(answer == 1)
			{
				if(parseInt(category_id) == 0)
				{
					var category_id		= document.getElementById('category_id');
					category_id			= category_id.value;
				}
				if(parseInt(employee_id) == 0)
				{
					var employee_id		= document.getElementById('employee_id');
					employee_id			= employee_id.value;
				}
				if(parseInt(vid) == 0)
				{
					var vid				= document.getElementById('vid');
					vid					= vid.value;
				}

				var live_site		= document.getElementById('live_site');
				var count_services  = document.getElementById('count_services');
				removeAllItemAjax(live_site.value,sid,category_id, employee_id,vid,count_services.value);
			}
		}
		var screenWidth = jQuery(window).width();
		if(screenWidth < 350){
			jQuery(".buttonpadding10").removeClass("buttonpadding10").addClass("buttonpadding5");
		}else{
			jQuery(".buttonpadding5").removeClass("buttonpadding5").addClass("buttonpadding10");
			if(document.getElementById('calendardivleft') != null){
				var leftwidth = jQuery("#calendardivleft").width();
				if(leftwidth > 250){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span4']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span8']?>");
				}else if(leftwidth < 210){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span4']?>").addClass("<?php echo $mapClass['span6']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span8']?>").addClass("<?php echo $mapClass['span6']?>");
				}else{
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span4']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span5']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span8']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span7']?>");
				}
			}
		}

		function changingEmployee(sid){
            var select_item = jQuery("#employeeslist_" + sid).val();
			//jQuery("#employee_id").val(select_item);
            var existing_services = jQuery("#employeeslist_ids" + sid).val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0){
                for(i=0;i<existing_services.length;i++){
                    //jQuery("#pane" + sid + '_' +  existing_services[i]).removeClass("active");
					jQuery("#pane" + sid + '_' +  existing_services[i]).css('display','none');
                }
            }
            //jQuery("#pane" + sid + '_'  +  select_item).addClass("active");
			jQuery("#pane" + sid + '_'  +  select_item).css('display','block');
        }

        function changingService(){
            var select_item = jQuery("#serviceslist").val();
			jQuery("#sid").val(select_item);
            var existing_services = jQuery("#serviceslist_ids").val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0){
                for(i=0;i<existing_services.length;i++){
                    //jQuery("#pane" + existing_services[i]).removeClass("active");
					
					jQuery("#pane" + existing_services[i]).css('display','none');
                }
            }
            //jQuery("#pane" + select_item).addClass("active");
			jQuery("#pane" + select_item).css('display','block');
        }
		</script>
		<?php
	}

	static function showConfirmFormHTML($total,$fieldObj,$lists,$coupon)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$user	= Factory::getApplication()->getIdentity();
		$db		= Factory::getContainer()->get('db');
		$year	= intval(date("Y",HelperOSappscheduleCommon::getRealTime()));
		$month	= intval(date("m",HelperOSappscheduleCommon::getRealTime()));
		$day	= intval(date("d",HelperOSappscheduleCommon::getRealTime()));
		$date_from = $lists['date_from'];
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

		$methods = $lists['methods'];
		?>
		<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv confirmationform">
			<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
				<?php echo Text::_('OS_BOOKING_FORM')?>
			</div>
			<?php
			if($configClass['use_ssl'] == 1)
			{
			?>
				<form method="POST" action="<?php echo $configClass['root_link'].'index.php?option=com_osservicesbooking&task=default_completeorder&Itemid='.$jinput->getInt('Itemid',0);?>" name="appform" id="bookingForm" class="padding10">
			<?php
			}
			else
			{
			?>
				<form method="POST" class="padding10" action="<?php echo Uri::root().'index.php?option=com_osservicesbooking&task=default_completeorder&Itemid='.$jinput->getInt('Itemid',0);?>" name="appform" id="bookingForm">
			<?php
			}
			?>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?> headingline">
						<?php echo Text::_('OS_CUSTOMER_DETAILS');?>
					</div>
				</div>
				<div class="bottomline">
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					<div class="<?php echo $mapClass['span6'];?>">
						<?php
						$breakLine = 0;
						?>
						<label>
							<?php echo Text::_('OS_NAME')?>: 
						</label>
						<strong>
							<?php
							$salutation = $jinput->getString('order_salutation','');
							if($salutation != "")
							{
								echo Text::_($salutation)." ";
							}
							if ($jinput->get('order_first_name','','string') != "")
							{
								echo $jinput->get('order_first_name','','string')." ";
							}
							echo $jinput->get('order_name','','string');
							?>
						</strong>
						<?php
						$breakLine++;		
						?>
					</div>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_EMAIL')?>: 
						</label>
						<strong>
							<?php
							echo $jinput->get('order_email','','string');
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);	
					
					$phone = $jinput->get('order_phone','','string');
					if($configClass['value_sch_include_phone'] && $phone != "")
					{	
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_PHONE')?>: 
							</label>
							<strong>
								<?php
								echo $phone;
								?>
							</strong>
							<?php
									
							?>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);
					}
					$address = $jinput->get('order_address','','string');
					if($configClass['value_sch_include_address'] && $address != "")
					{
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_ADDRESS')?>:
							</label>
							<strong>
								<?php
								echo $address;
								?>
							</strong>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);
					}
					$city = $jinput->get('order_city','','string');
					if($configClass['value_sch_include_city'] && $city != "")
					{
						
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_CITY')?>:
							</label>
							<strong>
								<?php
								echo $city;
								?>
							</strong>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);
					}
					
					if($configClass['show_state_in'] == 0)
					{
						$state = $jinput->getInt('order_state',0);
						if($configClass['value_sch_include_state'] && $state > 0)
						{
							?>
							<div class="<?php echo $mapClass['span6'];?>">
								<label>
									<?php echo Text::_('OS_STATE')?>:
								</label>
								<strong>
									<?php
									echo OSBHelper::getState($state);
									?>
								</strong>
							</div>
							<?php
							$breakLine++;
							OSBHelper::generateBreakDiv($breakLine);
						}
					}
					else
					{
						$state = $jinput->get('order_state','','string');
						if($configClass['value_sch_include_state'] && $state != "")
						{
							?>
							<div class="<?php echo $mapClass['span6'];?>">
								<label>
									<?php echo Text::_('OS_STATE')?>:
								</label>
								<strong>
									<?php
									echo $state;
									?>
								</strong>
							</div>
							<?php
							$breakLine++;
							OSBHelper::generateBreakDiv($breakLine);
						}
					}

					$zip = $jinput->get('order_zip','','string');
					if($configClass['value_sch_include_zip'] && $zip != "")
					{
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_ZIP')?>:
							</label>
							<strong>
								<?php
								echo $zip;
								?>
							</strong>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);
					}
					
					
					$country = $jinput->getString('order_country','');
					if($configClass['value_sch_include_country'] && $country != "")
					{
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_COUNTRY')?>:
							</label>
							<strong>
								<?php
								echo $country;
								?>
							</strong>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);
					}
					?>
				</div>

				<?php				
				if(count($fieldObj) > 0)
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_OTHER_INFORMATION');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
						<?php
						$breakLine = 0;
						for($i=0;$i<count($fieldObj);$i++)
						{
							$f = $fieldObj[$i];
							if($f->fvalue != "")
							{
							?>
								<div class="<?php echo $mapClass['span6'];?>">
									<label>
										<?php echo OSBHelper::getLanguageFieldValue($f->field,'field_label');?>: 
									</label>
									<strong>
										<?php
										echo $f->fvalue;
										?>
									</strong>
								</div>
								<?php
								$breakLine++;
								OSBHelper::generateBreakDiv($breakLine);
							}
						}
					?>
					</div>
					<?php
				}
				
				if($configClass['disable_payments'] == 1)
				{
					$breakLine = 0;
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_BOOKING_INFORMATION');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					<?php
					if($total > 0)
					{
					?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_AMOUNT')?> (<?php echo $configClass['currency_format'];?>):
							</label>
							<strong>
								<?php
									echo OSBHelper::showMoney($total,0);
								 ?>
							</strong>
						</div>
						
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);

						$orderGroupDiscount = OSBHelper::getOrderGroupDiscount(0);
						$total_withgroupdiscount = $total - $orderGroupDiscount;
						$discount_amount = 0;
						if($coupon->id > 0 || $orderGroupDiscount > 0)
						{
						?>
							<div class="<?php echo $mapClass['span6'];?>">
								<label>
									<?php echo Text::_('OS_DISCOUNT')?> (<?php echo $configClass['currency_format'];?>)
								</label>
								<strong>
									<?php
										if($coupon->discount_type == 0)
										{
											$discount_amount = $total_withgroupdiscount*$coupon->discount/100;
										}
										else
										{
											$discount_amount = $coupon->discount;
											if($discount_amount > $total_withgroupdiscount)
											{
												$discount_amount = $total_withgroupdiscount;
											}
										}
										$discount_amount += $orderGroupDiscount;
										echo OSBHelper::showMoney($discount_amount,0);
									 ?>
								</strong>
							</div>
							<?php
							$breakLine++;
							OSBHelper::generateBreakDiv($breakLine);
						}
						$total = $total - $discount_amount;
						$tax = 0;
						if($configClass['enable_tax']==1)
						{
							
						?>
							<div class="<?php echo $mapClass['span6'];?>">
								<label>
									<?php echo Text::_('OS_TAX')?> (<?php echo $configClass['currency_format'];?>)
								</label>
								<strong>
								<?php
								$tax = $total*intval($configClass['tax_payment'])/100;
								?>
								<?php
									echo OSBHelper::showMoney($tax,0);
								?> 
								<span class="tax_explain">(<?php echo $configClass['tax_payment']." %"?> <?php echo Text::_('OS_OF_TOTAL');?>)</span>
								</strong>
							</div>
							
							<?php
							$breakLine++;
							OSBHelper::generateBreakDiv($breakLine);
						}
						$final = $total + $tax;
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label>
								<?php echo Text::_('OS_TOTAL')?> (<?php echo $configClass['currency_format'];?>)
							</label>
							<strong>
							<?php
								echo OSBHelper::showMoney($final,0);
							?>
							</strong>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);		
						?>
						<div class="<?php echo $mapClass['span6'];?>" >
							<label id="deposit_label">
								<?php echo Text::_('OS_DEPOSIT')?> (<?php echo $configClass['currency_format'];?>)
							</label>
							<div id="deposit_value" style="display:inline;">
								<strong>
								<?php
									if($lists['select_payment'] == 'os_offline' || $lists['select_payment'] == 'os_offline')
									{
										$deposit_payment = $final;
									}
									else
									{
										$deposit_payment = OSBHelper::getDepositAmount($final);
									}
									//
									if($lists['select_payment'] == 'os_prepaid' && $user->id > 0 && $deposit_payment > 0)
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
										if($user_balances < $deposit_payment)
										{
											$mainframe->enqueueMessage(Text::_('OS_YOU_DONT_HAVE_ENOUGH_FUND_TO_COMPLETE_THE_ORDER'));
											$mainframe->redirect(Route::_('index.php?option=com_osservicesbooking&task=form_step1&Itemid='.$jinput->getInt('Itemid',0)));
										}
									}

								echo OSBHelper::showMoney($deposit_payment,0);
								?>
								</strong>
							
								<?php
								if($configClass['allow_full_payment'] == 1 && $configClass['deposit_payment'] < 100 && $lists['select_payment'] != "os_offline" && $lists['select_payment'] != "os_offline1")
								{
								 ?>
									<BR />
									&nbsp;&nbsp;&nbsp;
									<a href="javascript:updateDeposit('<?php echo OSBHelper::showMoney($final,1);?>','<?php echo Text::_('OS_PAYAMOUNT');?>')" title="<?php echo Text::_('OS_PAY_FULL_DESC');?>" class="payfull">
										<?php echo Text::_('OS_OR_PAY_FULL')." (".$configClass['currency_format'].") ".OSBHelper::showMoney($final,0);?> 
									</a>
								<?php } ?>
							</div>
						</div>
						<?php
						$breakLine++;
						OSBHelper::generateBreakDiv($breakLine);		
						
						if($lists['select_payment'] != "")
						{
							$payment_fee = OSBHelper::calPaymentFee($lists['select_payment'],$deposit_payment);
							

							if ($payment_fee > 0)
							{
								?>
								<div class="<?php echo $mapClass['span6'];?>">
									<label>
										<?php echo Text::_('OS_PAYMENT_FEE')?>
									</label>
									<strong>
										<?php
										echo OSBHelper::showMoney($payment_fee,1);										
										?>
									</strong>
								</div>
								<?php
							}
						}
					}
					?>
					</div>
					<?php
				}
				if($configClass['value_sch_include_notes'] != 0)
				{
					$note = $jinput->get('notes','','string');
					if($note != "")
					{

						$note = str_replace("(@)","&",$note);
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?> headingline">
								<?php echo Text::_('OS_CUSTOMER_NOTES');?>
							</div>
						</div>
						<div class="bottomline">
						</div>
						<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								echo nl2br($note);
								?>
							</DIV>
						</DIV>
						<?php
					}
				}
				if($configClass['disable_payments'] == 1 && $deposit_payment > 0)
				{
					$method = $lists['method'];
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_SELECT_PAYMENT');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
						<div class="<?php echo $mapClass['span12'];?>">
							<?php 
							$payment_name = $method->getName();
							$payment_name = str_replace("os_","",$payment_name);
							if(file_exists(JPATH_ROOT.'/media/com_osservicesbooking/assets/payments/'.$payment_name.'.png'))
							{
								?>
								<img src="<?php echo Uri::base(true)?>/media/com_osservicesbooking/assets/payments/<?php echo $payment_name?>.png" style="height:30px;" alt="<?php echo Text::_($paymentMethod->title); ?>"/>
								<?php
							}
							else
							{
								echo Text::_($method->title); 
							}
							
							?>

						</div>
					</div>
					<?php
				}
				$method = $lists['method'] ;
				if($lists['select_payment'] != "" && $lists['select_payment'] != 'os_squareup' && $deposit_payment > 0)
				{
					if ($method->getCreditCard()) {
					?>	
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_CUSTOMER_NOTES');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo  Text::_('OS_AUTH_CARD_NUMBER'); ?>:</label>
							<strong>
								<?php
									$len = strlen($lists['x_card_num']) ;
									$remaining =  substr($lists['x_card_num'], $len - 4 , 4) ;
									echo str_pad($remaining, $len, '*', STR_PAD_LEFT) ;
								?>
							</strong>
						</div>
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo  Text::_('OS_AUTH_CARD_NUMBER'); ?>:</label>
							<strong>
								<?php
									$len = strlen($lists['x_card_num']) ;
									$remaining =  substr($lists['x_card_num'], $len - 4 , 4) ;
									echo str_pad($remaining, $len, '*', STR_PAD_LEFT) ;
								?>
							</strong>
						</div>
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo  Text::_('OS_AUTH_CARD_EXPIRY_DATE'); ?>:</label>
							<strong>
								<?php echo $lists['exp_month'] .'/'.$lists['exp_year'] ; ?>
							</strong>
						</div>
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo  Text::_('OS_AUTH_CVV_CODE'); ?>:</label>
							<strong>
								<?php echo $lists['x_card_code'] ; ?>
							</strong>
						</div>
					</div>
					<?php
					if ($method->getCardHolderName()) 
					{				
					?>
						<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
							<div class="<?php echo $mapClass['span6'];?>">
								<label><?php echo  Text::_('OS_CARD_HOLDER_NAME'); ?>:</label>
								<strong>
									<?php echo $lists['card_holder_name'];?>
								</strong>
							</div>
							
						</div>
							
						<?php
						}
					}						
				}
				if($configClass['value_sch_reminder_enable'] == 1 && $configClass['enable_reminder'] == 1)
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_RECEIVE_REMINDER');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
						<div class="<?php echo $mapClass['span12'];?>">
							<?php
							if($lists['receive_reminder'] == 1)
							{
								echo Text::_('JYES');
							}
							else
							{
								echo Text::_('JNO');
							}
							?>	
						</div>
					</div>
					<?php
				}
				if(OsAppscheduleAjax::isAnyItemsInCart())
				{
				?>
				<div class="<?php echo $mapClass['span12'];?>">
					<input type="button" id="confirmSubmit" class="btn btn-success" value="<?php echo Text::_('OS_CONFIRM')?>" />
					<?php
					if($configClass['show_calendar_box'] == 1){
						$back_link = Route::_("index.php?option=com_osservicesbooking&task=default_layout&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$jinput->getInt('date_from','')."&date_to=".$jinput->getInt('date_to',''));
						?>
							<a href="<?php echo $back_link;?>" class="btn btn-warning">
								<?php echo Text::_('OS_CLOSE');?>
							</a>
					<?php } ?>
				</div>
				<?php } ?>
			<!-- hidden tags -->
			<input type="hidden" name="order_salutation" 	id="order_salutation" 	value="<?php echo $jinput->get('order_salutation','','string')?>"   />
			<input type="hidden" name="order_first_name" 			id="order_first_name" 		value="<?php echo $jinput->get('order_first_name','','string')?>"   />
			<input type="hidden" name="order_name" 			id="order_name" 		value="<?php echo $jinput->get('order_name','','string')?>"   />
			<input type="hidden" name="order_email" 		id="order_email" 		value="<?php echo $jinput->get('order_email','','string')?>" />
			<input type="hidden" name="dial_code" 			id="dial_code" 			value="<?php echo $jinput->getInt('dial_code','','0')?>" />
			<input type="hidden" name="order_phone" 		id="order_phone" 		value="<?php echo $jinput->get('order_phone','','string')?>" />
			<input type="hidden" name="order_country" 		id="order_country" 		value="<?php echo $jinput->get('order_country','','string')?>" />
			<input type="hidden" name="order_address" 		id="order_address" 		value="<?php echo $jinput->get('order_address','','string')?>" />
			<input type="hidden" name="order_state" 		id="order_state" 		value="<?php echo $jinput->get('order_state','','string')?>" />
			<input type="hidden" name="order_city" 			id="order_city" 		value="<?php echo $jinput->get('order_city','','string')?>"  />
			<input type="hidden" name="order_zip" 			id="order_zip" 			value="<?php echo $jinput->get('order_zip','','string')?>" />
			<input type="hidden" name="select_payment" 		id="select_payment" 	value="<?php echo $jinput->get('payment_method','','string')?>" />
			<input type="hidden" name="stripeToken" 		id="stripeToken" 		value="<?php echo $jinput->get('stripeToken','','string')?>" />
			<input type="hidden" name="x_card_num" 			id="x_card_num" 		value="<?php echo $lists['x_card_num']?>" />
			<input type="hidden" name="x_card_code" 		id="x_card_code" 		value="<?php echo $lists['x_card_code']?>"  />
			<input type="hidden" name="card_holder_name" 	id="card_holder_name" 	value="<?php echo $lists['card_holder_name']?>" />
			<input type="hidden" name="exp_year" 			id="exp_year" 			value="<?php echo $lists['exp_year']?>" />
			<input type="hidden" name="exp_month" 			id="exp_month" 			value="<?php echo $lists['exp_month']?>" />
			<input type="hidden" name="card_type" 			id="card_type" 			value="<?php echo $lists['card_type']?>" />
			<input type="hidden" name="bank_id" 			id="bank_id" 			value="<?php echo $jinput->get('bank_id');?>" />
			<input type="hidden" name="coupon_id"			id="coupon_id" 			value="<?php echo $coupon->id?>" />
			<input type="hidden" name="unique_cookie"		id="unique_cookie" 		value="<?php echo OSBHelper::getUniqueCookie();?>" />
			<input type="hidden" name="use_js_popup" 		id="use_js_popup" 		value="<?php echo $configClass['use_js_popup'];?>" />
			<input type="hidden" name="using_cart" 			id="using_cart" 		value="<?php echo $configClass['using_cart'];?>" />
			<input type="hidden" name="date_from" 			id="date_from" 			value="<?php echo $date_from?>" />
			<input type="hidden" name="date_to" 			id="date_to" 			value="<?php echo $date_to?>" />
			<input type="hidden" name="receive_reminder" 	id="receive_reminder"	value="<?php echo $lists['receive_reminder'];?>" />
			<input type="hidden" name="temp_item"			id="temp_item" value="" />
			<input type="hidden" name="Itemid" 				id="Itemid" 			value="<?php echo $jinput->getInt('Itemid',0);?>" />
			<input type="hidden" name="nonce" 				id="card-nonce" 	    value="<?php echo $jinput->getString('nonce','');?>" />
			<input type="hidden" name="TransactionToken" 	id="TransactionToken" 	value="<?php echo $jinput->getString('TransactionToken','');?>" />
			<input type="hidden" name="square_card_token" 	id="square_card_token" 	value="<?php echo $jinput->getString('square_card_token','');?>" />
			<input type="hidden" name="square_card_verification_token" 	id="square_card_verification_token" 	value="<?php echo $jinput->getString('square_card_verification_token','');?>" />
			<input type="hidden" name="user_id"				id="user_id"			value="<?php echo $jinput->getInt('user_id', 0); ?>" />
			<div style="display:none;">
				<textarea name="notes" id="notes" cols="40" rows="4" class="inputbox"><?php echo $note?></textarea>
			</div>
			<?php
			if(count($fieldObj) > 0)
			{
				for($i=0;$i<count($fieldObj);$i++)
				{
					$f = $fieldObj[$i];
					?>
					<input type="hidden" name="field_<?php echo $f->field->id?>" id="field_<?php echo $f->field->id?>" value="<?php echo $f->fieldoptions;?>" />
					<?php
				}
			}
			?>
			<input type="hidden" name="option"										value="com_osservicesbooking" />
			<input type="hidden" name="task"										value="default_completeorder" />
			<input type="hidden" name="payfull"				id="payfull"			value="0"/>
			</form>
		</div>
		<script type="text/javascript">
		jQuery(document).ready(function() {
    // Override the default confirmSubmit click handler
    jQuery("#confirmSubmit").off('click').on('click', function() {
        // Disable the button to prevent double submission
        jQuery("#confirmSubmit").attr('disabled', 'disabled');
        jQuery("#confirmSubmit").attr('disabled', true);
        
        // Submit the form normally - this should go to default_completeorder
        document.getElementById("bookingForm").submit();
        
        // Prevent any other redirects
        return false;
    });
    
    // Also prevent any automatic redirects that might be happening
    if (typeof window.history !== 'undefined') {
        // Monitor for any redirect attempts
        var originalPushState = history.pushState;
        var originalReplaceState = history.replaceState;
        
        history.pushState = function() {
            // Only allow redirects to valid URLs
            var newUrl = arguments[2];
            if (newUrl && newUrl.indexOf('/component/osservicesbooking/payment/') !== -1) {
                console.log('Preventing invalid redirect to:', newUrl);
                return;
            }
            return originalPushState.apply(this, arguments);
        };
        
        history.replaceState = function() {
            // Only allow redirects to valid URLs
            var newUrl = arguments[2];
            if (newUrl && newUrl.indexOf('/component/osservicesbooking/payment/') !== -1) {
                console.log('Preventing invalid redirect to:', newUrl);
                return;
            }
            return originalReplaceState.apply(this, arguments);
        };
    }
});
        function addtoCart(sid,eid,time_length)
        {
            var form			= document.appform;
            var category_id		= document.getElementById('category_id');
            var employee_id     = document.getElementById('employee_id');
            <?php
            if($configClass['allow_multiple_timeslots'] == 1)
            {
            ?>
            var selectedItem = new Array();
            jQuery("#multiple_" + sid + "_" + eid + " option:selected").each( function () {
                selectedItem.push(jQuery(this).val());
            });
            <?php
            }
            ?>
            var bookitem		= document.getElementById('book_' + sid +  '_' + eid);
            var end_bookitem 	= document.getElementById('end_book_' + sid +  '_' + eid);
            end_bookitem		= end_bookitem.value;
            var startitem 		= document.getElementById('start_' + sid +  '_' + eid);
            var enditem 		= document.getElementById('end_' + sid +  '_' + eid);
            var summary 		= document.getElementById('summary_' + sid +  '_' + eid);
            var str             = "";
            var selected_item   = document.getElementById('selected_item');
            selected_item.value = 'employee' + sid + '_' + eid;

            var repeat_name     = sid + "_"+ eid;
            var repeat_type		= document.getElementById('repeat_type_' + repeat_name);
            var repeat_type1	= document.getElementById('repeat_type_' + repeat_name + '1');
            var repeat_amount   = document.getElementById('repeat_to_' + repeat_name);
            var rtype		  	= "";
            var rtype1		  	= "";
            var ramount			= "";
            var repeat          = "";
            if(repeat_amount != null)
            {
                ramount = repeat_amount.value;
            }
            if(repeat_type != null)
            {
                rtype = repeat_type.value;
            }
            if(repeat_type1 != null)
            {
                rtype1 = repeat_type1.value;
            }
            if((ramount != "") && (repeat_type != "") && (repeat_type1 != ""))
            {
                repeat_to		= ramount + "|" + rtype1;
                repeat  		= "" + rtype + "|" + repeat_to;
            }

            var vidElement = document.getElementById('vid');
            if(vidElement != null)
            {
                vid = vidElement.value;
            }else{
                vid =  0;
            }

            var hasValue = 0;
            <?php
            if($configClass['allow_multiple_timeslots'] == 1)
            {
            ?>
            if(selectedItem.length == "")
            <?php
                }
                else
                {
                ?>
                if(bookitem.value == "")
                <?php
                    }
                    ?>
                {
                    alertMessage("<?php echo Text::_('OS_PLEASE_SELECT_START_TIME');?>");
                    return false;
                }
                else
                {
                    var field_ids   = document.getElementById('field_ids' + sid);
                    if(field_ids != null)
                    {
                        field_ids = field_ids.value;
                        if (field_ids != "")
                        {
                            var fieldArr = new Array();
                            fieldArr = field_ids.split(",");
                            var temp;
                            var label;
                            if (fieldArr.length > 0)
                            {
                                for (i = 0; i < fieldArr.length; i++)
                                {
                                    temp = fieldArr[i];
                                    var element		= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_selected');
                                    var required	= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_required');
                                    var label		= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_label');
                                    if (element != null) {
                                        if (element.value != "")
                                        {
                                            hasValue = 1;
                                            str += temp + "-" + element.value + "@@";
                                        }
                                        else if(required.value == "1")
                                        {
                                            alertMessage(label.value + "<?php echo Text::_('OS_IS_MANDATORY_FIELD');?>");
                                            return false;
                                        }
                                    }
                                }
                                //summary.innerHTML = str;
                                if (hasValue == 1)
                                {
                                    str = str.substring(0, str.length - 1);
                                }
                            }
                        }
                    }
                    var service_time_type = document.getElementById('service_time_type_' + sid);
                    service_time_type = service_time_type.value;
                    if(service_time_type == "1")
                    {
                        var nslots = document.getElementById('nslots_' + sid + '_' + eid);
                        nslots = nslots.value;
                        if(nslots == "")
                        {
                            alertMessage("<?php echo Text::_('OS_INVALID_NUMBER');?>", function() {
                            document.getElementById('nslots_' + sid + '_' + eid).focus(); });
                            return false;
                        }
                        else if(isNaN (nslots))
                        {
                            alertMessage("<?php echo Text::_('OS_INVALID_NUMBER');?>" , function() {
                            document.getElementById('nslots_' + sid + '_' + eid).focus(); });
                            return false;
                        }
                        nslots = parseInt(nslots);
                        var max_seats = document.getElementById('max_seats_' + sid);
                        max_seats_value = max_seats.value;
                        max_seats_value = parseInt(max_seats_value);
                        if(max_seats_value > 0)
                        {
                            if(nslots > max_seats_value)
                            {
                                alertMessage("<?php echo Text::_('OS_PLEASE_CHANGE_YOUR_NUMBER_SLOTS_TO');?> " + max_seats.value);
                                document.getElementById('nslots_' + sid + '_' + eid).focus();
                                return false;
                            }
                        }
                    }
                    <?php if($configClass['use_js_popup'] == 1){?>
                    customConfirm("<?php echo Text::_('OS_ARE_YOU_SURE_TO_BOOK')?>").then(function(result){
						if(result)
						{
							event.preventDefault();
							var live_site = document.getElementById('live_site');
							var x = document.getElementsByName("addtocartbtn");
							var i;
							//disable all buttons in the form
							for (i = 0; i < x.length; i++) {
								x[i].disabled = true;
							}
							<?php
							if($configClass['allow_multiple_timeslots'] == 1)
							{
							?>
							addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
							<?php
							}
							else
							{
							?>
							addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
							<?php
							}
							?>
						}
					});
                    <?php } else { ?>
                    var answer = 1;
                    <?php } ?>
                    var end_booking_time = parseInt(bookitem.value) + parseInt(time_length);
                    if(answer == 1)
                    {
                        var live_site = document.getElementById('live_site');
                        var x = document.getElementsByName("addtocartbtn");
                        var i;
                        //disable all buttons in the form
                        for (i = 0; i < x.length; i++) {
                            x[i].disabled = true;
                        }
                        <?php
                        if($configClass['allow_multiple_timeslots'] == 1)
                        {
                        ?>
                        addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
                        <?php
                        }
                        else
                        {
                        ?>
                        addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
                        <?php
                        }
                        ?>
                    }
                }
        }
		</script>
		<?php
	}
	/**
	 * Show Checkout form - Step1
	 *
	 * @param unknown_type $option
	 * @param unknown_type $lists
	 * @param unknown_type $fields
	 */
	static function showCheckoutFormHTML($lists,$fields,$profile)
	{
		global $mainframe,$mapClass,$configClass,$deviceType,$jinput;
		$document		= Factory::getApplication()->getDocument();
		OSBHelper::addScript(Uri::root(true).'/media/system/js/fields/passwordview.min.js');
		$passlogin		= $jinput->getInt('passlogin',0);
		$db				= Factory::getContainer()->get('db');
		$session = Factory::getApplication()->getSession();
		OSBHelperJquery::validateForm();
		$date_from		= $lists['date_from'];
		if($date_from != "")
		{
			$date_from_array = explode(" ",$date_from);
			$date_from_int = strtotime($date_from_array[0]);
			if($date_from_int > HelperOSappscheduleCommon::getRealTime()){
				$year = date("Y",$date_from_int);
				$month = intval(date("m",$date_from_int));
				$day = intval(date("d",$date_from_int));
			}
		}
		
		OSBHelperJquery::colorbox('osmodal');
		
		if($configClass['form_style'] == 0)
		{
			$spanClass = 'span6';
		}
		else
		{
			$spanClass = 'span12';
		}
		HTMLHelper::_('behavior.keepalive');
		HTMLHelper::_('behavior.formvalidator');
		$user		= Factory::getApplication()->getIdentity();
		$name		= "";
		$email		= "";
		$show_booking_form = 1;
		if($user->id > 0)
		{
			//$name  = ($profile->order_name != "" ? $profile->order_name : $user->name);
			$email = ($profile->order_email != "" ? $profile->order_email : $user->email);
			$first_name = $profile->order_name;

			if($profile->order_name != "")
			{
				$name = $profile->order_name;
			}

			if($profile->order_name == "" && $first_name == "")
			{
				$nameArr = OSBHelper::splitName($user->name);
				$first_name = $nameArr['first_name'];
				$name	 = $nameArr['last_name'];
			}
		
		}
		else
		{
			//check the option "allow_regitered_only"
			if($configClass['allow_registered_only'] == 1 || $configClass['allow_registered_only'] == 2)
			{
				$show_booking_form = 0;
			}
		}
		$methods = $lists['methods'];
        $stripePaymentMethod = null;
		$hasSquareCard       = false;
		$hasNbg				 = false;
		if(OSBHelper::isJoomla4())
		{
			$extraCss = "joomla4";
		}
		?>
		<?php
		if (version_compare(JVERSION, '4.0.0-dev', 'ge'))
		{	
			HTMLHelper::_('jquery.framework');
		?>
			
			<script type="text/javascript" src="<?php echo Uri::root(true)?>/media/com_osservicesbooking/assets/js/colorbox/jquery.colorbox.min.js"></script>
			<script type="text/javascript" src="<?php echo Uri::root(true)?>/media/com_osservicesbooking/assets/js/colorbox/jquery.colorbox.min.js"></script>
			<link rel="stylesheet" href="<?php echo Uri::root()?>media/com_osservicesbooking/assets/js/colorbox/colorbox.min.css" type="text/css" media="screen" />
			<script type="text/javascript">
			  jQuery(document).ready( function(){
				  jQuery(".osb-modal").colorbox({rel:'colorbox',maxWidth:'95%', maxHeight:'95%'});
			  });
			</script>
		<?php } ?>
		<script type='text/javascript' src="<?php echo Uri::root(true).'/media/com_osservicesbooking/assets/js/imask/imask.min.js';?>"></script>
		<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv authorizeform <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
			<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
				<?php echo Text::_('OS_BOOKING_FORM')?>
			</div>
            <div id="errors">
            </div>
			<?php
			$msg = '';
			if($configClass['disable_payments'] == 1)
			{
				if(OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem()) == 0)
				{
					$msg = Text::_('OS_YOU_DONT_NEED_TO_MAKE_ANY_PAYMENT_TO_COMPLETE_THE_BOOKING');
				}
				else
				{
					if(OSBHelper::isHavingCommercialFields())
					{
						$msg = sprintf(Text::_('OS_YOU_WILL_NEED_TO_PAY_TO_COMPLETE_THE_BOOKING'),OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem()).'++');
					}
					else
					{
						$msg = sprintf(Text::_('OS_YOU_WILL_NEED_TO_PAY_TO_COMPLETE_THE_BOOKING'),OSBHelper::showMoney(OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem()),0));
					}
				}
			}
			if($msg != "" && $configClass['show_total_amount'] == 1)
			{
				?>
				<div class="<?php echo $mapClass['row-fluid'];?> depositwarning">
					<div class="<?php echo $mapClass['span12'];?>" style="padding-top:15px;">
						<?php
						echo $msg;
						?>
					</div>
				</div>
				<?php
			}
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> loginform">
				<div class="<?php echo $mapClass['span12'];?>" style="padding-top:15px;">
					<?php
					if($user->id == 0)
					{ //show login form and registration form
						if(($configClass['allow_registered_only'] == 1) || (($configClass['allow_registered_only'] == 2) && ($passlogin == 0)))
						{
							$actionUrl = Route::_('index.php?option=com_osservicesbooking&Itemid='.$jinput->getInt('Itemid',0));
							$returnUrl = Route::_(Uri::root().'index.php?option=com_osservicesbooking&task=form_step1&category_id='.$jinput->getInt('category_id',0).'&employee_id='.$jinput->getInt('employee_id',0).'&vid='.$jinput->getInt('vid',0).'&sid='.$jinput->getInt('sid',0).'&Itemid='.$jinput->getInt('Itemid')."&date_from=".$lists['date_from']."&date_to=".$lists['date_to']);
							
							if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/login.php')))
							{
								$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
							}
							else
							{
								$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
							}

							
							$tpl->set('configClass',$configClass);
							$tpl->set('returnUrl',$returnUrl);
							$tpl->set('mapClass',$mapClass);
							$tpl->set('jinput',$jinput);
							$tpl->set('db',$db);
							$tpl->set('session',$session);
							$tpl->set('actionUrl',$actionUrl);
							$messages = Factory::getApplication()->getMessageQueue();
							$tpl->set('messages',$messages);
							$body = $tpl->fetch("login.php");
							echo $body;
						}
					}
					if($user->id == 0)
					{
						$params = ComponentHelper::getParams('com_users');
						$minimumLength = $params->get('minimum_length', 4);
						($minimumLength) ? $minSize = ",minSize[$minimumLength]" : $minSize = '';

						if((($configClass['allow_registered_only'] == 1) || ($configClass['allow_registered_only'] == 2 && $passlogin == 0)) && ($configClass['allow_registration'] == 1))
						{
							
							if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/register.php')))
							{
								$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
							}
							else
							{
								$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
							}
							$tpl->set('configClass',$configClass);
							$tpl->set('params',$params);
							$tpl->set('mapClass',$mapClass);
							$tpl->set('jinput',$jinput);
							$tpl->set('actionUrl',$actionUrl);
							$tpl->set('db', $db);
							$body = $tpl->fetch("register.php");
							echo $body;
						}

						//show skip login/ register
						if($configClass['allow_registered_only'] == 2 && $passlogin != 1)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?> boldtext">
									<a href='<?php echo Route::_("index.php?option=com_osservicesbooking&task=form_step1&passlogin=1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$jinput->get('date_from','','string')."&date_to=".$jinput->get('date_to','','string')."&Itemid=".$jinput->getInt('Itemid'));?>'>
										<?php echo Text::_('OS_SKIP_AUTHENTICATION')?>
									</a>
								</div>
							</div>
							<?php
						}
					}
					if($configClass['allow_registered_only']==0 || $user->id > 0 || ($configClass['allow_registered_only'] == 2) && ($passlogin == 1)) {
					
						if($configClass['remove_confirmation_step'] == 1)
						{
							if($configClass['use_ssl'] == 1)
							{
							?>
								<form method="POST" action="<?php echo $configClass['root_link'].'index.php?option=com_osservicesbooking&task=default_completeorder&Itemid='.$jinput->getInt('Itemid',0);?>" name="appform" id="bookingForm" enctype="multipart/form-data" class="padding10 <?php echo $extraCss;?>">
							<?php
							}else{
							?>
								<form method="POST" action="<?php echo Uri::root().'index.php?option=com_osservicesbooking&task=default_completeorder&Itemid='.$jinput->getInt('Itemid',0);?>" name="appform" id="bookingForm" enctype="multipart/form-data" class="padding10 <?php echo $extraCss;?>">
							<?php
							}
						}
						else
						{
							if($configClass['use_ssl'] == 1)
							{
							?>
								<form method="POST" action="<?php echo Route::_($configClass['root_link'].'index.php?option=com_osservicesbooking&task=form_step2&vid='.$jinput->getInt('vid',0).'&sid='.$jinput->getInt('sid',0).'&category_id='.$jinput->getInt('category_id',0).'&employee_id='.$jinput->getInt('employee_id',0).'&date_from='.$jinput->getInt('date_from','').'&date_to='.$jinput->getInt('date_to','').'&Itemid='.$jinput->getInt('Itemid'));?>" name="appform" id="bookingForm" enctype="multipart/form-data" class="padding10 <?php echo $extraCss;?>">
							<?php
							}else{
							?>
								<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=form_step2&vid='.$jinput->getInt('vid',0).'&category_id='.$jinput->getInt('category_id',0).'&sid='.$jinput->getInt('sid',0).'&employee_id='.$jinput->getInt('employee_id',0).'&date_from='.$jinput->getInt('date_from','').'&date_to='.$jinput->getInt('date_to','').'&Itemid='.$jinput->getInt('Itemid'));?>" name="appform" id="bookingForm" enctype="multipart/form-data" class="padding10 <?php echo $extraCss;?>">
							<?php
							}
						}
						?>
						<input type="hidden" name="MAX_FILE_SIZE" value="9000000000" />

						<!-- Booking summary -->
						<?php
						if($configClass['show_booking_summary'] == 1)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_BOOKING_SUMMARY');?>
								</div>
							</div>
							<div class="bottomline">
							</div>
							<div class="<?php echo $mapClass['row-fluid']; ?> bookingsummary">
								<div class="<?php echo $mapClass['span12'];?>">									
									<?php
									OsAppscheduleAjax::cart(array(),0,0,0,'','',1);
									?>
								</div>
							</div>
							<?php
						}
						?>
						<?php
						if($user->id > 0)
						{
							if ((Factory::getApplication()->getIdentity()->authorise('osservicesbooking.orders', 'com_osservicesbooking') && Factory::getApplication()->getIdentity()->authorise('core.manage', 'com_osservicesbooking')) || OSBHelper::isEmployee())
							{
								require_once JPATH_ADMINISTRATOR . '/components/com_osservicesbooking/classes/orders.php';
								?>
								<div class="<?php echo $mapClass['row-fluid'];?>">
									<div class="<?php echo $mapClass['span12'];?> headingline">
										<?php echo Text::_('OS_ADMINISTRATOR_ROLE');?>
									</div>
								</div>
								<div class="bottomline">
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
									<div class="<?php echo $mapClass['span5'];?>">
										<?php echo Text::_('OS_SELECT_USER_FOR_THIS_BOOKING');?>:
									</div>
									<div class="<?php echo $mapClass['span7'];?>">
										<?php 
										echo OSappscheduleOrders::getUserInput($user->id,0);
										?>
									</div>
								</div>
								<?php
							}
						}
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?> headingline">
								<?php echo Text::_('OS_CUSTOMER_DETAILS');?>
							</div>
						</div>
						<div class="bottomline">
						</div>
						<?php
						$breakLine = 0;	
						?>
						<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
							<?php
							if($configClass['using_salutation'] == 1)
							{
								$breakLine++;
								?>
								<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
								<?php
									echo $lists['salutation'];
								?>
								</div>
								<?php
							}
							if($configClass['form_style'] == 1)
							{
								?>
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?>">
								<?php
							}

							if($configClass['show_first_name'] == 1)
							{
								?>

								<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
									<input type="text"  class="<?php echo $mapClass['input-large']; ?>" size="20" name="order_first_name" id="order_first_name" value="<?php echo $first_name;?>" placeholder="<?php echo Text::_('OS_FIRST_NAME');?>"/>
								</div>
								<?php
								if($configClass['form_style'] == 1)
								{
									?>
									</div>
									<div class="<?php echo $mapClass['row-fluid'];?>">
									<?php
								}
								else
								{
									$breakLine++;
									OSBHelper::generateBreakDiv($breakLine);
								}
							}
							?>
							<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
								<input type="text"  class="<?php echo $mapClass['input-large']; ?> validate[required]" size="20" name="order_name" id="order_name" value="<?php echo $name?>" placeholder="<?php echo Text::_('OS_LAST_NAME');?>"/>
							</div>
							<?php
							if($configClass['form_style'] == 1)
							{
								?>
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?>">
								<?php
							}
							else
							{
								$breakLine++;
								OSBHelper::generateBreakDiv($breakLine);
							}
							?>
							<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
								<?php
								if(!isset($configClass['email_required']))
								{
									$configClass['email_required'] = 1;
								}
								if($configClass['email_required'] == 1)
								{
									$emailValidateCssClass = "validate[required,custom[email]]";
								}
								else
								{
									$emailValidateCssClass = "validate[custom[email]]";
								}
								?>
								<input type="text"  class="<?php echo $mapClass['input-large']; ?> <?php echo $emailValidateCssClass; ?>" value="<?php echo $email?>" size="20" name="order_email" id="order_email" placeholder="<?php echo Text::_('OS_EMAIL');?> *"/>
							</div>
							<?php
							if($configClass['form_style'] == 1)
							{
								?>
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?>">
								<?php
							}
							else
							{
								$breakLine++;
								OSBHelper::generateBreakDiv($breakLine);
							}
							
							if($configClass['value_sch_include_phone'])
							{
							?>
								
								<div class="<?php echo $mapClass[$spanClass];?> d-flex <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>" style="white-space: nowrap;">
									<?php
									if($configClass['clickatell_showcodelist'] == 1)
									{
									?>
									<?php echo $lists['dial']?>
									<?php
									}

									if($configClass['value_sch_include_phone'] == 2)
									{
										$requiredCss = "validate[required]";

										$star = " *";
									}
									else
									{
										$requiredCss = "";
										$star = "";
									}	
									?>
									
									<input type="text" placeholder="<?php echo Text::_('OS_PHONE');?><?php echo $star;?>" class="<?php echo ($configClass['form_style'] == 1) ? 'verticalformphone' : 'horizontalformphone';?> <?php echo $mapClass['input-medium']; ?> <?php echo $requiredCss;?>" value="<?php echo $profile->order_phone;?>" size="10" name="order_phone" id="order_phone"/>

									<input type="hidden" value="<?php echo $configClass['value_sch_include_phone'];?>" name="order_phone_required" id="order_phone_required" class="flex-fill ms-2" />
								</div>
							<?php
								if($configClass['form_style'] == 1)
								{
									?>
									</div>
									<div class="<?php echo $mapClass['row-fluid'];?>">
									<?php
								}
								else
								{
									$breakLine++;
									OSBHelper::generateBreakDiv($breakLine);
								}
							}

							//if($breakLine % 2 == 1) { echo "</DIV>"; }
							echo "</DIV>";

							?>
							<?php
							if(OSBHelper::showAddressFields())
							{
							?>
								<div class="<?php echo $mapClass['row-fluid'];?>">
									<div class="<?php echo $mapClass['span12'];?> headingline">
										<?php echo Text::_('OS_CUSTOMER_ADDRESS');?>
									</div>
								</div>
								<div class="bottomline">
								</div>

								<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
								<?php
								$breakLine = 0;
								if($configClass['value_sch_include_address'])
								{
									if($configClass['value_sch_include_address'] == 2)
									{
										$requiredCss = "validate[required]";
										$star = " *";
									}
									else
									{
										$requiredCss = "";
										$star = "";
									}
									?>
									
									<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
										<input type="text"  class="<?php echo $mapClass['input-large']; ?> <?php echo $requiredCss;?>" value="<?php echo $profile->order_address;?>" size="20" name="order_address" id="order_address" placeholder="<?php echo Text::_('OS_ADDRESS');?><?php echo $star;?>"/>
										<input type="hidden" value="<?php echo $configClass['value_sch_include_address'];?>" name="order_address_required" id="order_address_required" />
									</div>
									
									<?php
									$breakLine++;
									if($configClass['form_style'] == 1)
									{
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?>">
										<?php
									}
								}

								if($configClass['value_sch_include_city'])
								{
									if($configClass['value_sch_include_city'] == 2)
									{
										$requiredCss = "validate[required]";
										$star = " *";
									}
									else
									{
										$requiredCss = "";
										$star = "";
									}
									?>
								
									<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
										<input type="text"  class="<?php echo $mapClass['input-large']; ?> <?php echo $requiredCss;?>" value="<?php echo $profile->order_city;?>" size="20" name="order_city" id="order_city" placeholder="<?php echo Text::_('OS_CITY')?><?php echo $star;?>"/>
									</div>
									<?php

									if($configClass['form_style'] == 1)
									{
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?>">
										<?php
									}
									else
									{
										$breakLine++;
										OSBHelper::generateBreakDiv($breakLine);
									}
								}

								if($configClass['value_sch_include_state'])
								{
									if($configClass['value_sch_include_state'] == 2)
									{
										$requiredCss = "validate[required]";
										$star = " *";
									}
									else
									{
										$requiredCss = "";
										$star = "";
									}
									?>
									<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>" id="stateDiv">
										<?php
										if($configClass['show_state_in'] == 1)
										{
										?>
											<input type="text" placeholder="<?php echo Text::_('OS_STATE')?><?php echo $star;?>" class="<?php echo $mapClass['input-large']; ?> <?php echo $requiredCss;?>" value="<?php echo $profile->order_state;?>" size="10" name="order_state" id="order_state" />
										<?php
										}
										else
										{
											echo $lists['states'];
										}
										?>
									</div>
									<?php
									if($configClass['form_style'] == 1)
									{
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?>">
										<?php
									}
									else
									{
										$breakLine++;
										OSBHelper::generateBreakDiv($breakLine);
									}
								}

								if($configClass['value_sch_include_zip'])
								{
									if($configClass['value_sch_include_zip'] == 2)
									{
										$requiredCss = "validate[required]";
										$star = " *";
									}
									else
									{
										$requiredCss = "";
										$star = "";
									}
									?>
									<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
										<input type="text"  class="<?php echo $mapClass['input-large']; ?> <?php echo $requiredCss;?>" value="<?php echo $profile->order_zip;?>" size="10" name="order_zip" id="order_zip" placeholder="<?php echo Text::_('OS_ZIP')?><?php echo $star;?>"/>
									</div>
									<?php
									if($configClass['form_style'] == 1)
									{
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?>">
										<?php
									}
									else
									{
										$breakLine++;
										OSBHelper::generateBreakDiv($breakLine);
									}
								}
								?>
								
								<?php
								if($configClass['value_sch_include_country'])
								{
									?>
									<div class="<?php echo $mapClass[$spanClass];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalformlines' : '';?>">
										<?php echo $lists['country'];?>
									</div>
									<?php
								}
								
								
								
								if($breakLine % 2 == 1) { echo "</DIV>"; }
							}
							
							$fieldArr = [];
							$commercial_ids = [];
							if(count($fields))
							{
								?>
								<div class="<?php echo $mapClass['row-fluid'];?>">
									<div class="<?php echo $mapClass['span12'];?> headingline">
										<?php echo Text::_('OS_OTHER_INFORMATION');?>
									</div>
								</div>
								<div class="bottomline">
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
								<?php
								$breakLine = 0;
								for($i=0;$i<count($fields);$i++)
								{
									$field = $fields[$i];
									$fieldArr[] = $field->id;
									$commercial_ids[] = OSBHelper::checkCommercialOptions($field);
									
									if($field->field_type != 5)
									{
										?>
										<div class="<?php echo $mapClass[$spanClass];?>">
											<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>
											<BR />
											<?php
											OSBHelper::orderField($field,0);
											?>
										</div>
										<?php
									}
									else
									{
										//for showing message
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
											<div class="<?php echo $mapClass['span12'];?> messagefield">
												<?php
												$breakLine = 0;
												OSBHelper::orderField($field,0);
												?>
											</div>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
										<?php
									}
									if($configClass['form_style'] == 1)
									{
										?>
										</div>
										<div class="<?php echo $mapClass['row-fluid'];?>">
										<?php
									}
									else
									{
										$breakLine++;
										OSBHelper::generateBreakDiv($breakLine);
									}
								}
								//if($breakLine % 2 == 1) { echo "</DIV>"; }
								echo "</DIV>";
							}
						?>

						<input type="hidden" name="commercial_ids" id="commercial_ids" value="<?php echo implode(",",$commercial_ids)?>" />
						<?php
						if($configClass['value_sch_include_notes'] != 0)
						{
							if($configClass['value_sch_include_notes'] == 2)
							{
								$requiredCss = "validate[required]";
								$star = " *";
							}
							else
							{
								$requiredCss = "";
								$star = "";
							}
						?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_CUSTOMER_NOTES');?>
								</div>
							</div>
							<div class="bottomline">
							</div>
							<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
								<div class="<?php echo $mapClass['span12'];?>">
									<textarea name="notes" id="notes" cols="40" rows="4" class="inputbox form-control <?php echo $requiredCss;?>" placeholder="<?php echo Text::_('OS_NOTES_PLACEHOLDER');?>" ></textarea>
								</div>
							</div>
						<?php
						}

						$methods = (array) $methods;
						?>
							
						<input type="hidden" name="field_ids" id="field_ids" value="<?php echo implode(",",$fieldArr)?>"  />
						<input type="hidden" name="nmethods" id="nmethods" value="<?php echo count($methods)?>" />
						<?php
						if($configClass['disable_payments'] == 1 && count($methods) > 0 && (OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem()) > 0 || OSBHelper::isHavingCommercialFields()))
						{
							if(OSBHelper::checkCouponAvailable())
							{
								?>
								<div class="<?php echo $mapClass['row-fluid'];?>">
									<div class="<?php echo $mapClass['span12'];?> headingline">
										<?php echo Text::_('OS_COUPON_CODE');?>
									</div>
								</div>
								<div class="bottomline">
								</div>
								<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
									<div class="<?php echo $mapClass['span12'];?>" id="couponcodediv">
										<?php
										echo Text::_('OS_COUPONCODE_NOTIFICATION')
										?>
										</br>
										<input type="text" class="input-small form-control ismall search-query" value="" size="10" name="coupon_code" id="coupon_code" style="display:inline;max-width:100px;"/>
										<input type="button" class="btn btn-primary" value="<?php echo Text::_('OS_CHECK_COUPON');?>" onclick="javascript:checkCoupon();" style="display:inline;"/>
									</div>
								</div>
								<?php
							}
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>" id="paymentmethodheading">
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_PAYMENT_METHODS');?>
								</div>
							</div>
							<div class="bottomline" id="paymentmethodheading1">
							</div>
							<div class="<?php echo $mapClass['row-fluid'];?> linedetails" id="paymentMethodsDiv">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									self::showCreditCardForm($methods, $stripePaymentMethod, $lists);
									?>
								</div>
							</div>
							<?php
						}
						$passcaptcha = 0;
						if($user->id > 0 && $configClass['pass_captcha'] == 1)
						{
							$passcaptcha = 1;
						}
						$selectedCaptcha = Factory::getApplication()->get('captcha');
						
						if(($configClass['value_sch_include_captcha'] == 3 || $configClass['value_sch_include_captcha'] == 2) && $passcaptcha == 0)
						{
							if($selectedCaptcha == "recaptcha_invisible" || $selectedCaptcha == "recaptcha_v3")
							{
								$style = "style='display:none;'";
							}
							else
							{
								$style = "";
							}
						?>
							<div class="<?php echo $mapClass['row-fluid'];?>" <?php echo $style; ?>>
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_HUMAN_VERIFICATION');?>
								</div>
							</div>
							<div class="bottomline">
							</div>
							<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									if($configClass['value_sch_include_captcha'] == 2)
									{
										$captchaPlugin = "jdcaptcha";
									}
									else
									{
										$captchaPlugin = Factory::getApplication()->getParams()->get('captcha', $selectedCaptcha);
									}
									if ($captchaPlugin)
									{
										$showCaptcha = 1;
										echo Captcha::getInstance($captchaPlugin)->display('dynamic_recaptcha_1', 'dynamic_recaptcha_1', 'required');
									}
									else
									{
										Factory::getApplication()->enqueueMessage(Text::_('OS_CAPTCHA_NOT_ACTIVATED_IN_YOUR_SITE'), 'error');
									}
									?>
								</div>
							</div>
						<?php
						}
						elseif($configClass['value_sch_include_captcha'] == 2 && $passcaptcha == 0)
						{
						?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_HUMAN_VERIFICATION');?>
								</div>
							</div>
							<div class="bottomline">
							</div>
							<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									$resultStr = md5(HelperOSappscheduleCommon::getRealTime());// md5 to generate the random string
									$resultStr = substr($resultStr,0,5);//trim 5 digit 
									?>
									<img src="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&no_html=1&task=ajax_captcha&resultStr=<?php echo $resultStr?>" />  
									<input type="text" class="input-small" id="security_code" name="security_code" maxlength="5" style="width: 50px; margin: 0;"/>
									<input type="hidden" name="resultStr" id="resultStr" value="<?php echo $resultStr?>" />
								</div>
							</div>
						<?php
						}
						?>
						<input type="hidden" name="passcaptcha" id="passcaptcha" value="<?php echo $passcaptcha;?>" />
						<?php
						if($configClass['value_sch_reminder_enable'] == 1 && $configClass['enable_reminder'] == 1)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<input type="checkbox" name="receive_reminder" id="receive_reminder" value="1" checked/>
									<label for="receive_reminder" id="receive_reminder_label"><?php echo Text::_( 'OS_RECEIVE_REMINDER') ;?></label>
								</div>
							</div>
							<?php
						}

						
						$pass_privacy = $session->get('pass_privacy',0);
						if($user->id > 0 && $configClass['show_privacy_with_logged_users'] == 0)
						{
							$pass_privacy = 1;
						}
						if ($configClass['active_privacy'] && $pass_privacy == 0)
						{
							if ($configClass['privacy_policy_article_id'] > 0)
							{
								$privacyArticleId = $configClass['privacy_policy_article_id'];

								if (Multilanguage::isEnabled())
								{
									$associations = Associations::getAssociations('com_content', '#__content', 'com_content.item', $privacyArticleId);
									$langCode     = Factory::getApplication()->getLanguage()->getTag();
									if (isset($associations[$langCode]))
									{
										$article = $associations[$langCode];
									}
								}

							
								if (!isset($article))
								{
									$db    = Factory::getContainer()->get('db');
									$query = $db->getQuery(true);
									$query->select('id, catid')
										->from('#__content')
										->where('id = ' . (int) $privacyArticleId);
									$db->setQuery($query);
									$article = $db->loadObject();
								}
							
								$link = RouteHelper::getArticleRoute($article->id, $article->catid);
								$link .=  '&tmpl=component&format=html';
							}
							else
							{
								$link = '';
							}
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?> headingline">
									<?php echo Text::_('OS_PRIVACY_POLICY');?>
								</div>
							</div>
							<div class="bottomline">
							</div>
							<div class="<?php echo $mapClass['row-fluid']; ?> privacyPolicy linedetails">
								<div class="<?php echo $mapClass['span12'];?>">
									<input type="checkbox" name="agree_privacy_policy" id="agree_privacy_policy" value="1" data-errormessage="<?php echo Text::_('OS_AGREE_PRIVACY_POLICY_ERROR');?>" class="validate[required]"/>
									<?php
									if ($link)
									{
										$extra = ' class="osmodal eb-colorbox-privacy-policy" ' ;
										?>
										<a href="<?php echo $link; ?>" <?php echo $extra;?>><?php echo Text::_('OS_PRIVACY_POLICY_DETAILS');?></a>
										<?php
									}
									$agreePrivacyPolicyMessage = Text::_('OS_AGREE_PRIVACY_POLICY_MESSAGE');

									if (strlen($agreePrivacyPolicyMessage))
									{
										?>
										<div class="eb-privacy-policy-message alert alert-info"><?php echo $agreePrivacyPolicyMessage;?></div>
										<?php
									}
									?>
								</div>
							</div>
							<?php
						}

						if($configClass['enable_termandcondition'] == 1 && $configClass['article_id'] > 0)
						{
							
							if (Multilanguage::isEnabled())
							{
								$associations = Associations::getAssociations('com_content', '#__content', 'com_content.item', (int) $configClass['article_id']);
								$langCode     = Factory::getApplication()->getLanguage()->getTag();
								if (isset($associations[$langCode]))
								{
									$article = $associations[$langCode];
								}
							}

							if (!isset($article))
							{
								$db    = Factory::getContainer()->get('db');
								$query = $db->getQuery(true);
								$query->select('id, catid')
									->from('#__content')
									->where('id = ' . (int) $configClass['article_id']);
								$db->setQuery($query);
								$article = $db->loadObject();
							}

							
							$termLink = RouteHelper::getArticleRoute($article->id, $article->catid);
							$termLink .=  '&tmpl=component&format=html';
							//JLoader::register('ContentHelperRoute', JPATH_ROOT . '/components/com_content/helpers/route.php');
							//$termLink = ContentHelperRoute::getArticleRoute($article->id, $article->catid) . '&tmpl=component&format=html';
							//$termLink = Uri::root().'index.php?option=com_content&view=article&id='.$article->id.'&tmpl=component';


							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<input type="checkbox" name="term_and_condition" id="term_and_condition" value="1" style="margin:0px !important;" class="validate[required]" />
									<a href="<?php echo $termLink;?>" class="osmodal term_and_condition" rel="{handler: 'iframe', size: {x: 500, y: 400}}">
										<?php echo Text::_('OS_I_AGREE_WITH_THE_TERM_AND_CONDITION');?>
									</a>
								</div>
							</div>
							<?php
						}	
							
						if(OsAppscheduleAjax::isAnyItemsInCart())
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>" style="text-align:center;">
									<div class="osbspinner" style="display:none;">
									  <div></div>   
									  <div></div>    
									  <div></div>    
									  <div></div>    
									</div>
									<input type="submit" class="btn btn-success" value="<?php echo Text::_('OS_SUBMIT')?>" id="btn-submit" />
									<?php
									if($configClass['show_calendar_box'] == 1){
										$back_link = Route::_("index.php?option=com_osservicesbooking&task=default_layout&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$jinput->getInt('date_from','')."&date_to=".$jinput->getInt('date_to',''));
										?>
											<a href="<?php echo $back_link;?>" class="btn btn-warning">
												<?php echo Text::_('OS_CLOSE');?>
											</a>
									<?php } ?>
								</div>
							</div>
						<?php } ?>
						<input type="hidden" name="fields" id="fields" value="" />
						<input type="hidden" name="option" value="com_osservicesbooking" />
						<?php
						if($configClass['remove_confirmation_step']  == 1)
						{
							$task = "default_completeorder";
						}
						else
						{
							$task = "form_step2";
						}
						?>
						<input type="hidden" name="task" value="<?php echo $task;?>" />
						<input type="hidden" name="category_id" id="category_id" value="<?php echo $jinput->getInt('category_id',0)?>" />
						<input type="hidden" name="employee_id" id="employee_id" value="<?php echo $jinput->getInt('employee_id',0)?>" />
						<input type="hidden" name="vid" id="vid" value="<?php echo $jinput->getInt('vid',0)?>" />
						<input type="hidden" name="enable_termandcondition" id="enable_termandcondition" value="<?php echo $configClass['enable_termandcondition'];?>" />
						<input type="hidden" name="article_id" id="article_id" value="<?php echo (int) $configClass['article_id'];?>" />
						<input type="hidden" name="active_privacy" id="active_privacy" value="<?php echo $configClass['active_privacy'];?>" />
						<input type="hidden" name="coupon_id" id="coupon_id" value=""/>
						<input type="hidden" name="discount_100" id="discount_100" value="0" />
						<input type="hidden" name="final_cost" id="final_cost" value="<?php echo $lists['total'];?>" />
						<input type="hidden" name="unique_cookie" id="unique_cookie" value="<?php echo OSBHelper::getUniqueCookie();?>" />
						<input type="hidden" id="card-nonce" name="nonce" />
						<input type="hidden" id="velocitySessionToken" name="velocitySessionToken" />
						<input type="hidden" id="identitytoken" name="identitytoken" />
						<input type="hidden" id="applicationprofileid" name="applicationprofileid" />
						<input type="hidden" id="merchantprofileid" name="merchantprofileid" />
						<input type="hidden" id="workflowid" name="workflowid" />
						<input type="hidden" name="count_services" id="count_services" value="<?php echo count($lists['services']);?>" />
						<input type="hidden" name="show_end_time" id="show_end_time" value="<?php echo $configClass['show_end_time'];?>" />
						<input type="hidden" id="pass_privacy" name="pass_privacy" value="<?php echo (int) $pass_privacy;?>" />
						<?php
						if(OSBHelper::isJoomla4())
						{
							$j4 = 1;
						}
						else
						{
							$j4 = 0;
						}
						?>
						<input type="hidden" name="j4" id="j4" value="<?php echo $j4;?>" />
						<?php
						$temp = [];
						foreach($lists['services'] as $s){
							$temp[] = $s->id;
						}
						$temp = implode(",",$temp);
						?>
						<input type="hidden" name="services" id="services" value="<?php echo $temp;?>" />
						<input type="hidden" name="gross_amount" id="gross_amount" value="<?php echo OSBHelper::getDepositAmount(OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem()); ?>" />
						<input type="hidden" name="custom_fee_field" id="custom_fee_field" value="0" />
						<input type="hidden" name="currency_code" id="currency_code" value="<?php echo $configClass['currency_format']; ?>" />
					</form>			
					<?php
					}
					?>
				</div>
			</div>
		</div>
		<script type="text/javascript">

        jQuery(document).ready( function(){
			if (Joomla.getOptions('squareAppId')) {
				createSquareCardElement();
			}
            if (typeof stripe !== 'undefined')
            {

                var style = {
					hidePostalCode: true,
                    base: {
                        // Add your base input styles here. For example:
                        fontSize: '16px',
                        color: "#32325d",
                    }
                };
                // Create an instance of the card Element.
                //card = elements.create('card', {hidePostalCode: true, style: style});
				card = elements.create('card', {style: style});
                // Add an instance of the card Element into the `card-element` <div>.
                card.mount('#stripe-card-element');
            }
        });
		var live_site = "<?php echo Uri::root(); ?>";
		function populateUserData()
		{
			var id = jQuery('#user_id_id').val();
			populateUserDataAjax(id,0,live_site);
		}
        function addtoCart(sid,eid,time_length)
        {
            var form			= document.appform;
            var category_id		= document.getElementById('category_id');
            var employee_id     = document.getElementById('employee_id');
            <?php
            if($configClass['allow_multiple_timeslots'] == 1)
            {
            ?>
            var selectedItem = new Array();
            jQuery("#multiple_" + sid + "_" + eid + " option:selected").each( function () {
                selectedItem.push(jQuery(this).val());
            });
            <?php
            }
            ?>
            var bookitem		= document.getElementById('book_' + sid +  '_' + eid);
            var end_bookitem 	= document.getElementById('end_book_' + sid +  '_' + eid);
            end_bookitem		= end_bookitem.value;
            var startitem 		= document.getElementById('start_' + sid +  '_' + eid);
            var enditem 		= document.getElementById('end_' + sid +  '_' + eid);
            var summary 		= document.getElementById('summary_' + sid +  '_' + eid);
            var str             = "";
            var selected_item   = document.getElementById('selected_item');
            selected_item.value = 'employee' + sid + '_' + eid;

            var repeat_name     = sid + "_"+ eid;
            var repeat_type		= document.getElementById('repeat_type_' + repeat_name);
            var repeat_type1	= document.getElementById('repeat_type_' + repeat_name + '1');
            var repeat_amount   = document.getElementById('repeat_to_' + repeat_name);
            var rtype		  	= "";
            var rtype1		  	= "";
            var ramount			= "";
            var repeat          = "";
            if(repeat_amount != null)
            {
                ramount = repeat_amount.value;
            }
            if(repeat_type != null)
            {
                rtype = repeat_type.value;
            }
            if(repeat_type1 != null)
            {
                rtype1 = repeat_type1.value;
            }
            if((ramount != "") && (repeat_type != "") && (repeat_type1 != ""))
            {
                repeat_to		= ramount + "|" + rtype1;
                repeat  		= "" + rtype + "|" + repeat_to;
            }

            var vidElement = document.getElementById('vid');
            if(vidElement != null)
            {
                vid = vidElement.value;
            }else{
                vid =  0;
            }

            var hasValue = 0;
            <?php
            if($configClass['allow_multiple_timeslots'] == 1)
            {
            ?>
            if(selectedItem.length == "")
            <?php
                }
                else
                {
                ?>
                if(bookitem.value == "")
                <?php
                    }
                    ?>
                {
                    alertMessage("<?php echo Text::_('OS_PLEASE_SELECT_START_TIME');?>");
                    return false;
                }
                else
                {
                    var field_ids   = document.getElementById('field_ids' + sid);
                    if(field_ids != null)
                    {
                        field_ids = field_ids.value;
                        if (field_ids != "")
                        {
                            var fieldArr = new Array();
                            fieldArr = field_ids.split(",");
                            var temp;
                            var label;
                            if (fieldArr.length > 0)
                            {
                                for (i = 0; i < fieldArr.length; i++)
                                {
                                    temp = fieldArr[i];
                                    var element		= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_selected');
                                    var required	= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_required');
                                    var label		= document.getElementById('field_' + sid + '_' + eid + '_' + temp + '_label');
                                    if (element != null) {
                                        if (element.value != "")
                                        {
                                            hasValue = 1;
                                            str += temp + "-" + element.value + "@@";
                                        }
                                        else if(required.value == "1")
                                        {
                                            alertMessage(label.value + "<?php echo Text::_('OS_IS_MANDATORY_FIELD');?>");
                                            return false;
                                        }
                                    }
                                }
                                //summary.innerHTML = str;
                                if (hasValue == 1)
                                {
                                    str = str.substring(0, str.length - 1);
                                }
                            }
                        }
                    }
                    var service_time_type = document.getElementById('service_time_type_' + sid);
                    service_time_type = service_time_type.value;
                    if(service_time_type == "1")
                    {
                        var nslots = document.getElementById('nslots_' + sid + '_' + eid);
                        nslots = nslots.value;
                        if(nslots == "")
                        {
                            alertMessage("<?php echo Text::_('OS_INVALID_NUMBER');?>" , function() {
                            document.getElementById('nslots_' + sid + '_' + eid).focus(); })
                            return false;
                        }
                        else if(isNaN (nslots))
                        {
                            alertMessage("<?php echo Text::_('OS_INVALID_NUMBER');?>" , function() {
                            document.getElementById('nslots_' + sid + '_' + eid).focus(); })
                            return false;
                        }
                        nslots = parseInt(nslots);
                        var max_seats = document.getElementById('max_seats_' + sid);
                        max_seats_value = max_seats.value;
                        max_seats_value = parseInt(max_seats_value);
                        if(max_seats_value > 0)
                        {
                            if(nslots > max_seats_value)
                            {
                                alertMessage("<?php echo Text::_('OS_PLEASE_CHANGE_YOUR_NUMBER_SLOTS_TO');?> " + max_seats.value , function() {
                                document.getElementById('nslots_' + sid + '_' + eid).focus(); })
                                return false;
                            }
                        }
                    }
                    <?php if($configClass['use_js_popup'] == 1){?>
                    customConfirm("<?php echo Text::_('OS_ARE_YOU_SURE_TO_BOOK')?>").then(function(result){
						if(result)
						{
							event.preventDefault();
							var live_site = document.getElementById('live_site');
							var x = document.getElementsByName("addtocartbtn");
							var i;
							//disable all buttons in the form
							for (i = 0; i < x.length; i++) {
								x[i].disabled = true;
							}
							<?php
							if($configClass['allow_multiple_timeslots'] == 1)
							{
							?>
							addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
							<?php
							}
							else
							{
							?>
							addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
							<?php
							}
							?>
						}
					});
                    <?php }else{ ?>
                    var answer = 1;
                    <?php } ?>
                    var end_booking_time = parseInt(bookitem.value) + parseInt(time_length);
                    if(answer == 1)
                    {
                        var live_site = document.getElementById('live_site');
                        var x = document.getElementsByName("addtocartbtn");
                        var i;
                        //disable all buttons in the form
                        for (i = 0; i < x.length; i++) {
                            x[i].disabled = true;
                        }
                        <?php
                        if($configClass['allow_multiple_timeslots'] == 1)
                        {
                        ?>
                        addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
                        <?php
                        }
                        else
                        {
                        ?>
                        addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value);
                        <?php
                        }
                        ?>
                    }
                }
        }

		 OSB.jQuery(function($){
			$(document).ready(function(){
				$("#bookingForm").validationEngine('attach', {
					onValidationComplete: function(form, status){
						if (status == true) {
							form.on('submit', function(e) {
								e.preventDefault();
							});

							form.find('#btn-submit').prop('disabled', true);

							$(".osbspinner").show();

							var full_discount	=   $('#discount_100').val;
							if(full_discount == 1)
							{
								return true;
							}

							if($('input:radio[name^=payment_method]').length)
							{
								var paymentMethod = $('input:radio[name^=payment_method]:checked').val();
							}
							else
							{
								var paymentMethod = $('input[name^=payment_method]').val();
							}

							if(paymentMethod == "os_stripe")
							{
								if (typeof stripe !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && jQuery('#stripe-card-form').is(":visible"))
								{
									stripe.createToken(card).then( function(result) {
										if (result.error) {
											alertMessage(result.error.message , function() {
											form.find('#btn-submit').prop('disabled', false); });
										}
										else
										{
											// Send the token to your server.
											stripeTokenHandler(result.token);
											
											return true;
										}
									});

									return false;
								}
								else if (typeof stripePublicKey !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && $('#tr_card_number').is(':visible'))
								{
									Stripe.card.createToken({
										number: jQuery('#x_card_num').val(),
										cvc: jQuery('#x_card_code').val(),
										exp_month: jQuery('#exp_month').val(),
										exp_year: jQuery('#exp_year').val(),
										name: jQuery('#card_holder_name').val()
									}, stripeResponseHandler);
								}
							}
							else if(paymentMethod == "os_squareup")
							{
								sqPaymentForm.requestCardNonce();
							}
							else if (paymentMethod == 'os_squarecard' && jQuery('#square-card-form').is(':visible'))
							{
								squareCardCallBackHandle();

								return false;
							}
							
							
							return true;
						}
						return false;
					}
				})
			})
		});

		JDMaskInputs = function (form) {
			form.querySelectorAll('input[data-input-mask]').forEach(function (input) {
				var mask = input.dataset.inputMask;

				// Assume this is a regular expression
				if (mask.slice(0, 1) === '/' && mask.slice(-1) === '/') {
					mask = mask.slice(1); // Remove first character
					mask = mask.slice(0, -1); // Remove last character
					mask = new RegExp(mask);
				}

				var regExpMask = IMask(
					input,
					{
						mask: mask
					});
			});
		};
		(function (document, $) {
			$(document).ready(function () {
				// This is here for backward compatible purpose 
				if(document.getElementById('bookingForm') !== null)
				{
					JDMaskInputs(document.getElementById('bookingForm'));
				}
			});
		})(document, jQuery);

		function stripeTokenHandler(token) {
			// Insert the token ID into the form so it gets submitted to the server
			var form = document.getElementById('bookingForm');
			var hiddenInput = document.createElement('input');
			hiddenInput.setAttribute('type', 'hidden');
			hiddenInput.setAttribute('name', 'stripeToken');
			hiddenInput.setAttribute('value', token.id);
			form.appendChild(hiddenInput);

			// Submit the form
			form.submit();
		}

		function responseHandler(result) 
		{
			var $form = jQuery('#bookingForm');
			var returnMsg = "";
			if (result['code'] == 0) 
			{
				// Request was successful. Insert hidden field into the form before submitting.
				// Continue to submit the form to the action, where we will read the decode and extract POST data.
				$form.append(jQuery('<input type="hidden" name="TransactionToken" />').val(result.text));
				$form.submit();
			}
			else 
			{
				for (var i in result) 
				{
					returnMsg += result[i];
				}
				alertMessage(returnMsg);
				return false;
			}
		}

		 function stripeResponseHandler(status, response) 
		{
			var $form = jQuery('#bookingForm');
			if (response.error) 
			{
				// Show the errors on the form
				alertMessage(response.error.message);
			} 
			else 
			{
				// token contains id, last4, and card type
				var token = response.id;
				// Insert the token into the form so it gets submitted to the server
				$form.append(jQuery('<input type="hidden" name="stripeToken" />').val(token));
				$form.submit();
			}
		};
		</script>
		<?php
	}

	public static function showCreditCardForm($methods, $stripePaymentMethod, $lists)
	{
		global $mapClass, $jinput;
		$user = Factory::getApplication()->getIdentity();
		if(count($methods) > 1)
		{
			?>
			<div class="switch-payment-gateway">
			<?php
			$method = null ;
			for ($i = 0 , $n = count($methods); $i < $n; $i++)
			{
				$paymentMethod = $methods[$i];
				if ($paymentMethod->getName() == $lists['paymentMethod'])
				{
					$checked = ' checked="checked" ';
					$method = $paymentMethod ;
				}										
				else
				{
					$checked = '';
				}
				if (strpos($paymentMethod->getName(), 'os_stripe') !== false)
				{
					$stripePaymentMethod = $paymentMethod;
				}
				elseif (strpos($paymentMethod->getName(), 'os_squarecard') !== false)
				{
					$hasSquareCard = true;
				}
				elseif (strpos($paymentMethod->getName(), 'os_nbg') !== false)
				{
					$hasNbg = true;
				}
				if (strpos($paymentMethod->getName(), 'os_prepaid') !== false && (int) $user->id == 0)
				{
					$disabled = "disabled";
				}
				else
				{
					$disabled = "";
				}
				?>
				<input onclick="changePaymentMethod();" type="radio" name="payment_method" id="pmt<?php echo $i?>" value="<?php echo $paymentMethod->getName(); ?>" <?php echo $checked; ?> <?php echo $disabled; ?>/>
				
				<label for="pmt<?php echo $i?>" class="payment_plugin_label">
					<?php
					$payment_name = $paymentMethod->getName();
					$payment_name = str_replace("os_","",$payment_name);
					if(file_exists(JPATH_ROOT.'/media/com_osservicesbooking/assets/payments/'.$payment_name.'.png'))
					{
						?>
						<img src="<?php echo Uri::base(true)?>/media/com_osservicesbooking/assets/payments/<?php echo $payment_name?>.png" style="height:30px;" alt="<?php echo Text::_($paymentMethod->title); ?>"/>
						<?php
					}
					else
					{
						echo Text::_($paymentMethod->title); 
					}
					?>
				</label>
			<?php		
			}
			?>
			</div>
			<?php
		} 
		elseif(count($methods) == 1)
		{
			$method = $methods[0] ;
			if (strpos($method->getName(), 'os_stripe') !== false)
			{
				$stripePaymentMethod = $method;
			}
			elseif (strpos($method->getName(), 'os_squarecard') !== false)
			{
				$hasSquareCard = true;
			}
			elseif (strpos($method->getName(), 'os_nbg') !== false)
			{
				$hasNbg = true;
			}
			?>
				<?php //echo Text::_($method->title) ;
				$payment_name = $method->getName();
				$payment_name = str_replace("os_","",$payment_name);
				if(file_exists(JPATH_ROOT.'/media/com_osservicesbooking/assets/payments/'.$payment_name.'.png'))
				{
					?>
					<img src="<?php echo Uri::base(true)?>/media/com_osservicesbooking/assets/payments/<?php echo $payment_name?>.png" style="height:30px;" alt="<?php echo Text::_($method->title); ?>"/>
					<?php
				}
				else
				{
					echo Text::_($method->title); 
				}
				?> 
				<input type="hidden" name="payment_method" value="<?php echo $method->getName(); ?>" /> 
			<?php
		}
		//print_r($methods);die();

		if ($method->getName() == 'os_squareup')
		{
			$style = '';
		}
		else
		{
			$style = 'style = "display:none"';
		}
		?>
			<div class="<?php echo $mapClass['row-fluid'];?> payment_information width100" id="sq_field_zipcode" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label class="boldtext" for="sq_billing_zipcode">
						<?php echo Text::_('OS_SQUAREUP_ZIPCODE'); ?><span class="required">*</span>
					</label>
				</div>
				<div class="<?php echo $mapClass['span8'];?>">
					<div id="field_zip_input">
						<input type="text" id="sq_billing_zipcode" name="sq_billing_zipcode" class="input-large" value="<?php echo $jinput->getString('sq_billing_zipcode'); ?>" />
					</div>
				</div>
			</div>
			<?php
			if ($method->getCreditCard())
			{
				$style = '' ;
			}
			else
			{
				$style = 'style = "display:none"';
			}
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> width100" id="tr_card_number" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label><?php echo  Text::_('OS_AUTH_CARD_NUMBER'); ?><span class="required">*</span></label>
				</div>
				
				<div class="<?php echo $mapClass['span8'];?>">
					<div id="sq-card-number">
						<input type="text" name="x_card_num" id="x_card_num" class="osm_inputbox input-medium form-control ilarge validate[required,creditCard]" value="<?php echo $lists['x_card_num']; ?>" size="20" data-input-mask="0000 0000 0000 0000"/>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="<?php echo $mapClass['row-fluid'];?> width100" id="tr_exp_date" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label>
						<?php echo Text::_('OS_AUTH_CARD_EXPIRY_DATE'); ?><span class="required">*</span>
					</label>
				</div>
				<div class="<?php echo $mapClass['span8'];?>">
					<div id="sq-expiration-date">
						<?php echo $lists['exp_month'] .'  /  '.$lists['exp_year'] ; ?>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="<?php echo $mapClass['row-fluid'];?> width100" id="tr_cvv_code" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label>
						<?php echo Text::_('OS_AUTH_CVV_CODE'); ?><span class="required">*</span>
					</label>
				</div>
				<div class="<?php echo $mapClass['span8'];?>">
					<div id="sq-cvv">
						<input type="text" name="x_card_code" id="x_card_code" class="osm_inputbox input-mini form-control ilarge validate[required,custom[number]]" value="<?php echo $lists['x_card_code']; ?>" size="20" />
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<?php
			if ($method->getCardType())
			{
				$style = '' ;
			}
			else
			{
				$style = ' style = "display:none;" ' ;
			}
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> width100" id="tr_card_type" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label class="boldtext">
						<?php echo Text::_('OS_CARD_TYPE'); ?><span class="required">*</span>
					</label>
				</div>
				<div class="<?php echo $mapClass['span8'];?>">
					<?php echo $lists['card_type'] ; ?>
				</div>
			</div>
			<div class="clearfix"></div>
			<?php
			if ($method->getCardHolderName())
			{
				$style = '' ;
			}
			else
			{
				$style = ' style = "display:none;" ' ;
			}
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> width100" id="tr_card_holder_name" <?php echo $style; ?>>
				<div class="<?php echo $mapClass['span3']?>">
					<label>
						<?php echo Text::_('OS_CARD_HOLDER_NAME'); ?><span class="required">*</span>
					</label>
				</div>
				<div class="<?php echo $mapClass['span8'];?>">
					<input type="text" name="card_holder_name" id="card_holder_name" class="osm_inputbox input-medium form-control ilarge validate[required]"  value="<?php echo $lists['cardHolderName']; ?>" size="40" />
				</div>
			</div>
			<div class="clearfix"></div>

			<?php
			if ($stripePaymentMethod !== null && method_exists($stripePaymentMethod, 'getParams'))
			{
				/* @var os_stripe $stripePaymentMethod */
				$params = $stripePaymentMethod->getParams();
				//$useStripeCardElement = $params->get('use_stripe_card_element', 0);

				//if ($useStripeCardElement)
				//{
					if ($method->getName() === 'os_stripe')
					{
						$style = '';
					}
					else
					{
						$style = ' style = "display:none;" ';
					}
					?>
					<div class="<?php echo $mapClass['row-fluid'];?> payment_information width100" <?php echo $style; ?> id="stripe-card-form">
						<div class="<?php echo $mapClass['span3']?>" for="stripe-card-element">
							<label>
								<?php echo Text::_('OS_CREDIT_OR_DEBIT_CARD'); ?><span class="required">*</span>
							</label>
						</div>
						<div class="<?php echo $mapClass['span8'];?>" id="stripe-card-element">

						</div>
					</div>
					<?php
				//}
			}
			if ($hasSquareCard)
			{
				if (strpos($method->getName(), 'os_squarecard') !== false)
				{
					$style = '';
				}
				else
				{
					$style = ' style = "display:none;" ';
				}
				?>
				<div class="<?php echo $mapClass['row-fluid'];?> payment_information" <?php echo $style; ?> id="square-card-form">
					<div class="<?php echo $mapClass['span3']?>" for="stripe-card-element">
						<?php echo Text::_('OS_CREDIT_OR_DEBIT_CARD'); ?><span class="required">*</span>
					</div>
					<div class="<?php echo $mapClass['span8'];?>" id="square-card-element">

					</div>
				</div>
				<input type="hidden" name="square_card_token" id="square_card_token" value="" />
				<input type="hidden" name="square_card_verification_token" id="square_card_verification_token" value="" />
				<?php
			}
			if ($hasNbg)
			{
				
				?>
				<input type="hidden" name="nbg_card_token" id="nbg_card_token" value="" />
				<?php
			}
			?>
			<div class="clearfix"></div>
			<?php
			if ($method->getName() == 'os_echeck') 
			{
				$style = '';
			} 
			else 
			{
				$style = ' style = "display:none;" ' ;
			}
				?>

			<div class="<?php echo $mapClass['control-group'];?>" id="tr_bank_rounting_number" <?php echo $style; ?>>
				<label class="<?php echo $mapClass['control-label'];?> boldtext"><?php echo Text::_('OS_BANK_ROUTING_NUMBER'); ?><span class="required">*</span>
				</label>
				<div class="<?php echo $mapClass['controls'];?>">
					<input type="text" name="x_bank_aba_code" class="input-large validate[required,custom[number]]" value="<?php echo $jinput->get('x_bank_aba_code', '', 'none'); ?>" size="40"/>
				</div>
			</div>
			<div class="<?php echo $mapClass['control-group'];?>" id="tr_bank_account_number" <?php echo $style; ?>>
				<label class="<?php echo $mapClass['control-label'];?> boldtext"><?php echo Text::_('OS_BANK_ACCOUNT_NUMBER'); ?><span class="required">*</span>
				</label>
				<div class="<?php echo $mapClass['controls'];?>">
					<input type="text" name="x_bank_acct_num" class="input-large validate[required,custom[number]]" value="<?php echo $jinput->get('x_bank_acct_num', '', 'none');; ?>" size="40"/>
				</div>
			</div>
			<div class="<?php echo $mapClass['control-group'];?>" id="tr_bank_account_type" <?php echo $style; ?>>
				<label class="<?php echo $mapClass['control-label'];?> boldtext"><?php echo Text::_('OS_BANK_ACCOUNT_TYPE'); ?><span class="required">*</span></label>
				<div class="<?php echo $mapClass['controls'];?>"><?php echo $lists['x_bank_acct_type']; ?></div>
			</div>
			<div class="<?php echo $mapClass['control-group'];?>" id="tr_bank_name" <?php echo $style; ?>>
				<label class="<?php echo $mapClass['control-label'];?> boldtext">
					<?php echo Text::_('OS_BANK_NAME'); ?><span class="required">*</span>
				</label>
				<div class="<?php echo $mapClass['controls'];?>">
					<input type="text" name="x_bank_name" class="input-large validate[required]" value="<?php echo $jinput->get('x_bank_name', '', 'none'); ?>" size="40"/>
				</div>
			</div>
			<div class="<?php echo $mapClass['control-group'];?>" id="tr_bank_account_holder" <?php echo $style; ?>>
				<label class="<?php echo $mapClass['control-label'];?> boldtext">
					<?php echo Text::_('OS_ACCOUNT_HOLDER_NAME'); ?><span class="required">*</span>
				</label>
				<div class="<?php echo $mapClass['controls'];?>">
					<input type="text" name="x_bank_acct_name" class="input-large validate[required]" value="<?php echo $jinput->get('x_bank_acct_name', '', 'none'); ?>" size="40"/>
				</div>
			</div>
			<div class="clearfix"></div>
		<?php
	}

    /**
     * Checkout layout
     * @param $lists
     * @param $fields
     * @param $profile
     */
	static function checkoutLayout($lists,$fields,$profile)
    {
		global $mainframe,$mapClass,$configClass,$jinput,$deviceType;
		//jimport('joomla.html.pane');
		$pane           =& JPane::getInstance('tabs');
		$methods        = os_payments::getPaymentMethods(true, false) ;
		$passlogin      = $jinput->getInt('passlogin',0);
		OSBHelper::showProgressBar('form_step1',$passlogin);
		$vid			= $lists['vid'];
		$category_id    = $lists['category'];
		$employee_id    = $lists['employee_id'];
		$date_from      = $lists['date_from'];
		$date_to        = $lists['date_to'];
		$sid            = $lists['sid'];
		?>
		<div id="msgDiv" style="width:100%;">
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?> <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
            <?php
            $show_calendar = 0;
            if($configClass['show_calendar_box'] != 2){
                if(!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to'])){
                    $show_calendar = 1;
                }
            }
            if($configClass['using_cart'] == 1 || $show_calendar == 1 || count($lists['selected_dates']) > 0)
            {
				$secondDiv = $mapClass['span8'];
				if($configClass['calendar_position'] == 0)
				{
				?>
					<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft">
						<?php
						if(count($lists['selected_dates']) > 0 && $configClass['show_calendar_box'] != 2)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									HelperOSappscheduleCalendar::listDates($lists['selected_dates']);
									?>
								</div>
							</div>
							<?php
						}
						elseif((!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to'])) && $configClass['show_calendar_box'] != 2)
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$lists['category'],$lists['employee_id'],$lists['vid'], $lists['sid'],$lists['date_from'],$lists['date_to']);
								?>
								<input type="hidden" name="ossmh" id="ossmh" value="<?php echo intval(date("m",$lists['current_time']))?>">
								<input type="hidden" name="ossyh" id="ossyh" value="<?php echo intval(date("Y",$lists['current_time']))?>">
							</div>
						</div>
						<?php }
						if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
						{
						?>
						<div class="clearfix" style="height:10px;"></div>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCommon::generateCartLayout($lists['vid'],$lists['category'],$lists['employee_id'],$lists['date_from'],$lists['date_to']);
								?>
								<div id="servicebox" style="display:none;">

								</div>
							</div>
						</div>
						<?php } ?>
						<div class="clearfix"></div>
					</div>
				<?php
				}					
				?>
            <?php 
			}
			else
			{
                $secondDiv = $mapClass['span12'];
            }
            ?>
            <div class="<?php echo $secondDiv;?>" id="maindivright">
                <div id="maincontentdiv">
					<?php
					HTML_OsAppscheduleForm::showCheckoutFormHTML($lists,$fields,$profile);
					?>
				</div>
				<div  style="display:none;">
					<?php
					echo HTMLHelper::_('calendar','', 'calendarvl', 'calendarvl', '%Y-%m-%d', array('class'=>'input-medium', 'size'=>'19',  'maxlength'=>'19','style'=>'width:80px;'));
					?>
				</div>
            </div>
			<?php
			if($configClass['using_cart'] == 1 || $show_calendar == 1 || count($lists['selected_dates']) > 0)
            {
				$secondDiv = $mapClass['span8'];
				if($configClass['calendar_position'] == 1)
				{
				?>
					<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft">
						<?php
						if(count($lists['selected_dates']) > 0 && $configClass['show_calendar_box'] != 2)
						{
							?>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php
									HelperOSappscheduleCalendar::listDates($lists['selected_dates']);
									?>
								</div>
							</div>
							<?php
						}
						elseif((!OSBHelper::isTheSameDate($lists['date_from'],$lists['date_to'])) && $configClass['show_calendar_box'] != 2)
						{
						?>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$lists['category'],$lists['employee_id'],$lists['vid'], $lists['sid'],$lists['date_from'],$lists['date_to']);
								?>
								<input type="hidden" name="ossmh" id="ossmh" value="<?php echo intval(date("m",$lists['current_time']))?>" />
								<input type="hidden" name="ossyh" id="ossyh" value="<?php echo intval(date("Y",$lists['current_time']))?>" />
							</div>
						</div>
						<?php }
						if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
						{
						?>
						<div class="clearfix" style="height:10px;"></div>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<?php
								HelperOSappscheduleCommon::generateCartLayout($lists['vid'],$lists['category'],$lists['employee_id'],$lists['date_from'],$lists['date_to']);
								?>
								<div id="servicebox" style="display:none;">

								</div>
							</div>
						</div>
						<?php } ?>
						<div class="clearfix"></div>
					</div>
				<?php
				}					
				?>
            <?php 
			}				
			?>
            <div class="clearfix"></div>
            <?php
            if(($configClass['using_cart'] == 1) && (($deviceType == "mobile") || ($deviceType == "tablet")))
            {
			?>
			<div class="clearfix" style="height:10px;"></div>
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?>">
					<?php
					HelperOSappscheduleCommon::generateCartLayout($vid,$category_id,$employee_id,$date_from,$date_to);
					?>
					<div id="servicebox" style="display:none;">
						
					</div>
				</div>
			</div>
			<?php }
				if($configClass['show_footer'] == 1){
					if($configClass['footer_content'] != ""){
						?>
						<div class="osbfootercontent">
							<?php echo $configClass['footer_content'];?>
						</div>
						<?php
					}
				}
				?>
		</div>
		<input type="hidden" name="option" value="com_osservicesbooking" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="month"  id="month" value="<?php echo intval(date("m",$lists['current_time']))?>" />
		<input type="hidden" name="year"  id="year" value="<?php echo date("Y",$lists['current_time'])?>" />
		<input type="hidden" name="day"  id="day" value="<?php echo intval(date("d",$lists['current_time']));?>" />
		<input type="hidden" name="select_day" id="select_day" value="<?php echo $lists['day'];?>" />
		<input type="hidden" name="select_month" id="select_month" value="<?php echo $lists['month'];?>" />
		<input type="hidden" name="select_year" id="select_year" value="<?php echo $lists['year'];?>" />
		<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root()?>"  />
		<input type="hidden" name="order_id" id="order_id" value="" />
		<input type="hidden" name="current_date" id="current_date" value=""  />
		<input type="hidden" name="use_captcha" id="use_captcha" value="<?php echo $configClass['value_sch_include_captcha'];?>" />
		<input type="hidden" name="category_id" id="category_id" value="<?php echo $jinput->getInt('category_id',0)?>" />
		<input type="hidden" name="employee_id" id="employee_id" value="<?php echo $jinput->getInt('employee_id',0)?>" />
		<input type="hidden" name="vid" id="vid" value="<?php echo $jinput->getInt('vid',0)?>" />
		<input type="hidden" name="selected_item" id="selected_item" value="" />
		<input type="hidden" name="sid" id="sid" value="<?php echo $jinput->getInt('sid',0);?>" />
		<input type="hidden" name="eid" id="eid" value="" />
		<input type="hidden" name="current_link" id="current_link" value="<?php echo $configClass['current_link']?>" />
		<input type="hidden" name="calendar_normal_style" id="calendar_normal_style" value="<?php echo $configClass['calendar_normal_style'];?>" />
		<input type="hidden" name="calendar_currentdate_style" id="calendar_currentdate_style" value="<?php echo $configClass['calendar_currentdate_style'];?>" />
		<input type="hidden" name="calendar_activate_style" id="calendar_activate_style" value="<?php echo $configClass['calendar_activate_style'];?>" />
		<input type="hidden" name="booked_timeslot_background" id="booked_timeslot_background" value="<?php echo ($configClass['booked_timeslot_background'] != '') ? $configClass['booked_timeslot_background']:'red';?>" />
		<input type="hidden" name="use_js_popup" id="use_js_popup" value="<?php echo $configClass['use_js_popup'];?>" />
		<input type="hidden" name="using_cart" id="using_cart" value="<?php echo $configClass['using_cart'];?>" />
		<input type="hidden" name="date_from" id="date_from" value="<?php echo $lists['date_from'];?>" />
		<input type="hidden" name="date_to" id="date_to" value="<?php echo $lists['date_to'];?>" />
		<input type="hidden" name="count_services" id="count_services" value="<?php echo count($lists['services']);?>" />
        <input type="hidden" name="temp_item" id="temp_item" value="" />
		<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
		<input type="hidden" name="tab_fields" id="tab_fields" value="<?php echo HelperOSappscheduleCommon::getServicesAndEmployees($lists['services'],$lists['year'],$lists['month'],$lists['day'],$lists['category'],$lists['employee_id'],$lists['vid'],$lists['sid'],$lists['employee_id']);?>" />
		<div  id="divtemp" style="width:1px;height:1px;"></div>
		<script language="javascript">
		<?php
			os_payments::writeJavascriptObjects();
		?>
		function removeItem(itemid,sid,start_time,end_time,eid)
        {
			var answer = 0;
			
			<?php if($configClass['use_js_popup'] == 1){?>
			var category_id		= document.getElementById('category_id');
			var employee_id     = document.getElementById('employee_id');
			var vid				= document.getElementById('vid');
			var live_site		= document.getElementById('live_site');
			var count_services  = document.getElementById('count_services');
			customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>") . then(function(result){
				event.preventDefault();
				
				removeItemAjax(itemid,live_site.value,sid,start_time,end_time,eid, category_id.value, employee_id.value,vid.value,count_services.value);
			});
			<?php }else{ ?>
			var answer = 1;
			<?php } ?>
			if(answer == 1)
			{
				var category_id		= document.getElementById('category_id');
				var employee_id     = document.getElementById('employee_id');
				var vid				= document.getElementById('vid');
				var live_site		= document.getElementById('live_site');
				var count_services  = document.getElementById('count_services');
				removeItemAjax(itemid,live_site.value,sid,start_time,end_time,eid, category_id.value, employee_id.value,vid.value,count_services.value);
			}
		}
		function removeAllItem(sid)
        {
			var answer = 0;
			
			<?php if($configClass['use_js_popup'] == 1){?>
			var category_id		= document.getElementById('category_id');
			var employee_id     = document.getElementById('employee_id');
			var vid				= document.getElementById('vid');
			var live_site		= document.getElementById('live_site');
			var count_services  = document.getElementById('count_services');
			customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>") . then(function(result){
				event.preventDefault();
				removeAllItemAjax(live_site.value,sid,category_id.value, employee_id.value,vid.value,count_services.value);
			});
			<?php }else{ ?>
			var answer = 1;
			<?php } ?>
			if(answer == 1)
			{
				var category_id		= document.getElementById('category_id');
				var employee_id     = document.getElementById('employee_id');
				var vid				= document.getElementById('vid');
				var live_site		= document.getElementById('live_site');
				var count_services  = document.getElementById('count_services');
				removeAllItemAjax(live_site.value,sid,category_id.value, employee_id.value,vid.value,count_services.value);
			}
		}
		
		function checkCoupon()
		{
			var coupon_code = document.getElementById('coupon_code');
			if(coupon_code.value == "")
			{
				alertMessage("<?php echo Text::_('OS_PLEASE_ENTER_COUPON_CODE');?>");
			}
			else
			{
				checkCouponCodeAjax(coupon_code.value,"<?php echo Uri::root();?>");
			}
		}
		
		var screenWidth = jQuery(window).width();
		if(screenWidth < 350)
		{
			jQuery(".buttonpadding10").removeClass("buttonpadding10").addClass("buttonpadding5");
		}
		else
		{
			jQuery(".buttonpadding5").removeClass("buttonpadding5").addClass("buttonpadding10");
			if(document.getElementById('calendardivleft') != null){
				var leftwidth = jQuery("#calendardivleft").width();
				if(leftwidth > 250){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span4']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span8']?>");
				}else if(leftwidth < 210){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span4']?>").addClass("<?php echo $mapClass['span6']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span8']?>").addClass("<?php echo $mapClass['span6']?>");
				}else{
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span4']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span5']?>");
					jQuery("#maindivright").removeClass("<?php echo $mapClass['span8']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span7']?>");
				}
			}
		}
		 function changingEmployee(sid){
            var select_item = jQuery("#employeeslist_" + sid).val();
			//jQuery("#employee_id").val(select_item);
            var existing_services = jQuery("#employeeslist_ids" + sid).val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0){
                for(i=0;i<existing_services.length;i++){
                    //jQuery("#pane" + sid + '_' +  existing_services[i]).removeClass("active");
					jQuery("#pane" + sid + '_' +  existing_services[i]).css('display','none');
                }
            }
            //jQuery("#pane" + sid + '_'  +  select_item).addClass("active");
			jQuery("#pane" + sid + '_'  +  select_item).css('display','block');
        }

         function changingService(){
            var select_item = jQuery("#serviceslist").val();
			jQuery("#sid").val(select_item);
            var existing_services = jQuery("#serviceslist_ids").val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0){
                for(i=0;i<existing_services.length;i++){
                    //jQuery("#pane" + existing_services[i]).removeClass("active");
					
					jQuery("#pane" + existing_services[i]).css('display','none');
                }
            }
            //jQuery("#pane" + select_item).addClass("active");
			jQuery("#pane" + select_item).css('display','block');
        }
		</script>
		<?php
	}


	static function remainPaymentForm($lists)
	{
		global $mainframe,$mapClass,$configClass,$deviceType,$jinput;
		OSBHelperJquery::validateForm();
		$order = $lists['order'];
		if(OSBHelper::isJoomla4())
		{
			$extraCss = "joomla4";
		}
		$methods = $lists['methods'];
        $stripePaymentMethod = null;
		?>
		<script type='text/javascript' src="<?php echo Uri::root(true).'/media/com_osservicesbooking/assets/js/imask/imask.min.js';?>"></script>
		<form method="POST" action="<?php echo Uri::root().'index.php?option=com_osservicesbooking&task=default_completeremainpayment';?>" name="appform" id="bookingForm" enctype="multipart/form-data" class="padding10 <?php echo $extraCss;?>">
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?>">
						<h2 class="orderdetailsheading">
							<?php echo Text::_('OS_MAKE_REMAIN_PAYMENT');?> #<?php echo $order->id?>
						</h2>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span3'];?> boldtext">
						<?php echo Text::_('OS_NAME');?>
					</div>
					<div class="<?php echo $mapClass['span8'];?>">
						<?php
						if($order->order_salutation != "") { echo Text::_($order->order_salutation)." "; }
						if($order->order_first_name != "") { $order->order_first_name." "; }
						echo $order->order_name;
						?>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span3'];?> boldtext">
						<?php echo Text::_('OS_EMAIL');?>
					</div>
					<div class="<?php echo $mapClass['span8'];?>">
						<?php
						echo $order->order_email;
						?>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span3'];?> boldtext">
						<?php echo Text::_('OS_AMOUNT');?>
					</div>
					<div class="<?php echo $mapClass['span8'];?>">
						<?php
						echo OSBHelper::showMoney($lists['amount'], 1);
						?>
					</div>
				</div>
				<input type="hidden" name="nmethods" id="nmethods" value="<?php echo count((array)$methods)?>" />
				<?php
				self::showCreditCardForm($methods, $stripePaymentMethod, $lists);		
				?>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?>">
						<input type="submit" class="btn btn-success" value="<?php echo Text::_('OS_SUBMIT')?>" id="btn-button" />
					</div>
				</div>
			</div>
		</div>
		<input type="hidden" id="card-nonce" name="nonce" />
		<input type="hidden" id="velocitySessionToken" name="velocitySessionToken" />
		<input type="hidden" id="identitytoken" name="identitytoken" />
		<input type="hidden" id="applicationprofileid" name="applicationprofileid" />
		<input type="hidden" id="merchantprofileid" name="merchantprofileid" />
		<input type="hidden" id="workflowid" name="workflowid" />
		<input type="hidden" id="live_site" name="live_site" value="<?php echo Uri::root()?>"  />
		<input type="hidden" id="order_id" name="order_id" value="<?php echo $order->id; ?>" />

		</form>
		<script type="text/javascript">
		<?php
			os_payments::writeJavascriptObjects();
		?>
        jQuery(document).ready( function(){
            if (typeof stripe !== 'undefined')
            {

                var style = {
					hidePostalCode: true,
                    base: {
                        fontSize: '16px',
                        color: "#32325d",
                    }
                };
                // Create an instance of the card Element.
                //card = elements.create('card', {hidePostalCode: true, style: style});
				card = elements.create('card', {style: style});
                // Add an instance of the card Element into the `card-element` <div>.
                card.mount('#stripe-card-element');
            }
        });


		JDMaskInputs = function (form) {
			form.querySelectorAll('input[data-input-mask]').forEach(function (input) {
				var mask = input.dataset.inputMask;

				// Assume this is a regular expression
				if (mask.slice(0, 1) === '/' && mask.slice(-1) === '/') {
					mask = mask.slice(1); // Remove first character
					mask = mask.slice(0, -1); // Remove last character
					mask = new RegExp(mask);
				}

				var regExpMask = IMask(
					input,
					{
						mask: mask
					});
			});
		};
		(function (document, $) {
			$(document).ready(function () {
				// This is here for backward compatible purpose 
				if(document.getElementById('bookingForm') !== null)
				{
					JDMaskInputs(document.getElementById('bookingForm'));
				}
			});
		})(document, jQuery);

		 OSB.jQuery(function($){
			$(document).ready(function(){
				$("#bookingForm").validationEngine('attach', {
					onValidationComplete: function(form, status){
						if (status == true) {
							form.on('submit', function(e) {
								e.preventDefault();
							});

							form.find('#btn-submit').prop('disabled', true);

							if($('input:radio[name^=payment_method]').length)
							{
								var paymentMethod = $('input:radio[name^=payment_method]:checked').val();
							}
							else
							{
								var paymentMethod = $('input[name^=payment_method]').val();
							}

							if(paymentMethod == "os_stripe")
							{
								if (typeof stripe !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && jQuery('#stripe-card-form').is(":visible"))
								{
									stripe.createToken(card).then( function(result) {
										if (result.error) {
											// Inform the customer that there was an error.
											alertMessage(result.error.message);
											form.find('#btn-submit').prop('disabled', false);
										}
										else
										{
											// Send the token to your server.
											stripeTokenHandler(result.token);
											
											return true;
										}
									});

									return false;
								}
								else if (typeof stripePublicKey !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && $('#tr_card_number').is(':visible'))
								{
									Stripe.card.createToken({
										number: jQuery('#x_card_num').val(),
										cvc: jQuery('#x_card_code').val(),
										exp_month: jQuery('#exp_month').val(),
										exp_year: jQuery('#exp_year').val(),
										name: jQuery('#card_holder_name').val()
									}, stripeResponseHandler);
								}
							}
							else if(paymentMethod == "os_squareup")
							{
								sqPaymentForm.requestCardNonce();
							}
							else if (paymentMethod == 'os_squarecard' && jQuery('#square-card-form').is(':visible'))
							{
								squareCardCallBackHandle();

								return false;
							}
							else if(paymentMethod == "os_nbg")
							{
								//SimplifyCommerce.generateToken({
									//key: SimplifyCommerce.publicKey,
									//card: cardData
								//}, simplifyResponseHandler);
							}
							
							
							return true;
						}
						return false;
					}
				})
			})
		});
	
		 function confirmBooking()
		 {
			var form					=   document.appform;
			var live_site 				= 	document.getElementById('live_site');
			
			var methodpass				= 1;
			var paymentMethod 			= "";
			var x_card_num				= "";
			var x_card_code				= "";
			var card_holder_name		= "";
			var exp_month				= "";
			var exp_year				= "";
			var card_type				= "";
			<?php
			if($configClass['disable_payments'] == 1)
			{
				if (count($methods) > 0) 
				{
					if (count($methods) > 1) 
					{
					?>
						var paymentValid = false;
						var nmethods = document.getElementById('nmethods');
						var methodtemp;
						for (var i = 0 ; i < nmethods.value; i++) {
							methodtemp = document.getElementById('pmt' + i);
							if(methodtemp.checked == true){
								paymentValid = true;
								paymentMethod = methodtemp.value;
								break;
							}
						}
						if (!paymentValid) {
							alertMessage("<?php echo Text::_('OS_REQUIRE_PAYMENT_OPTION'); ?>" , function() {
							methodpass = 0; });
						}		
					<?php	
					} else {
					?>
						paymentMethod = "<?php echo $methods[0]->getName(); ?>";
					<?php	
					}				
					?>
					
					method = methods.Find(paymentMethod);	
					if ((method.getCreditCard()) && (paymentMethod != 'os_squareup')) 
					{
						var x_card_nume = document.getElementById('x_card_num');
						if (x_card_nume.value == "") 
						{
							alertMessage("<?php echo  Text::_('OS_ENTER_CARD_NUMBER'); ?>" , function() {
							x_card_nume.focus();
							methodpass	= 0;
							return 0;
							});
						}
						else
						{
							x_card_num	= x_card_nume.value;
						}
						
						var x_card_codee = document.getElementById('x_card_code');
						if (x_card_codee.value == "") 
						{
							alertMessage("<?php echo Text::_('OS_ENTER_CARD_CODE'); ?>" , function() {
							x_card_codee.focus();
							methodpass	= 0;
							return 0;
							});
						}
						else
						{
							x_card_code = x_card_codee.value;
						}
					}
					if (method.getCardHolderName() && (paymentMethod != 'os_squareup')) 
					{
						card_holder_namee = document.getElementById('card_holder_name');
						if (card_holder_namee.value == '') 
						{
							alertMessage("<?php echo Text::_('OS_ENTER_CARD_HOLDER_NAME') ; ?>" , function() {
							card_holder_namee.focus();
							methodpass = 0;
							return 0;
							});
						}
						else
						{
							card_holder_name = card_holder_namee.value;
						}
					}
					if(paymentMethod != 'os_squareup') 
					{
                        var exp_year  = jQuery('#exp_year').val();
                        var exp_month = jQuery('#exp_month').val();
                        var card_type = jQuery('#card_type').val();
                    }
				<?php
				}
			}
			?>


			if(methodpass == 1)
			{
				//check to see if you are using
				if(paymentMethod == "os_stripe")
				{
					if (typeof stripe !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && jQuery('#stripe-card-form').is(":visible"))
					{
						stripe.createToken(card).then( function(result) {
							if (result.error) {
								// Inform the customer that there was an error.
								//var errorElement = document.getElementById('card-errors');
								//errorElement.textContent = result.error.message;
								alertMessage(result.error.message, function() {
								form.find('#btn-submit').prop('disabled', false); });
							}
							else
							{
								// Send the token to your server.
								stripeTokenHandler(result.token);
							}
						});

						return false;
					}
					else if (typeof stripePublicKey !== 'undefined' && paymentMethod.indexOf('os_stripe') == 0 && jQuery('#tr_card_number').is(':visible'))
					{
						Stripe.card.createToken({
							number: jQuery('#x_card_num').val(),
							cvc: jQuery('#x_card_code').val(),
							exp_month: jQuery('#exp_month').val(),
							exp_year: jQuery('#exp_year').val(),
							name: jQuery('#card_holder_name').val()
						}, stripeResponseHandler);
					}
				}
				else if(paymentMethod == "os_squareup")
				{
					sqPaymentForm.requestCardNonce();
				}
				else if (paymentMethod == 'os_squarecard' && jQuery('#square-card-form').is(':visible'))
				{
					squareCardCallBackHandle();

					return false;
				}
				else
				{
					customConfirm('<?php echo Text::_("OS_ARE_YOU_SURE_TO_SUBMIT_THE_CHECKOUT_FORM")?>').then(function(answer){
						if(answer)
						{
							form.submit();
						}
					});
				}
			}
		}

         function stripeTokenHandler(token) {
			// Insert the token ID into the form so it gets submitted to the server
			var form = document.getElementById('bookingForm');
			var hiddenInput = document.createElement('input');
			hiddenInput.setAttribute('type', 'hidden');
			hiddenInput.setAttribute('name', 'stripeToken');
			hiddenInput.setAttribute('value', token.id);
			form.appendChild(hiddenInput);

			// Submit the form
			form.submit();
		}

		 function responseHandler(result) 
		{
			var $form = jQuery('#bookingForm');
			var returnMsg = "";
			if (result['code'] == 0) 
			{
				// Request was successful. Insert hidden field into the form before submitting.
				// Continue to submit the form to the action, where we will read the decode and extract POST data.
				$form.append(jQuery('<input type="hidden" name="TransactionToken" />').val(result.text));
				$form.submit();
			}
			else 
			{
				for (var i in result) 
				{
					returnMsg += result[i];
				}
				alertMessage(returnMsg);
				return false;
			}
		}

		 function stripeResponseHandler(status, response) 
		{
			var $form = jQuery('#bookingForm');
			if (response.error) 
			{
				// Show the errors on the form
				alertMessage(response.error.message);
			} 
			else 
			{
				// token contains id, last4, and card type
				var token = response.id;
				// Insert the token into the form so it gets submitted to the server
				$form.append(jQuery('<input type="hidden" name="stripeToken" />').val(token));
				$form.submit();
			}
		};
		</script>
		<?php
	}
}
?>
