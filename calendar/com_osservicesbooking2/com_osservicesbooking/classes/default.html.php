<?php

/*------------------------------------------------------------------------
# default.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;
use Joomla\Filesystem\Path;

class HTML_OsAppscheduleDefault{
	/**
	 * Default layout of OS Services Booking component
	 *
	 * @param unknown_type $option
	 * @param unknown_type $services
	 * @param unknown_type $year
	 * @param unknown_type $month
	 * @param unknown_type $day
	 * @param unknown_type $category
	 * @param unknown_type $employee_id
	 * @param unknown_type $vid
	 */
	static function defaultLayoutHTML($option,$services,$year,$month,$day,$category,$employee_id,$vid,$sid,$date_from,$date_to, $lists)
    {
		global $mainframe,$mapClass,$configClass,$deviceType,$jinput;
		$db = Factory::getContainer()->get('db');
		if($sid == 0 && count((array)$services) == 1)
		{
			$sid = $services[0]->id;
			$jinput->set('sid',$sid);
		}
		if(count($lists['selected_dates']) > 0)
		{
			$selected_dates = $lists['selected_dates'];
			$first_date		= $selected_dates[0];
			$first_date_arr = explode("-", $first_date);
			$year			= $first_date_arr[0];
			$month			= $first_date_arr[1];
			$day			= $first_date_arr[2];
		}
        if(intval($month) < 10)
		{
            $month1 = "0".$month;
        }
		else
		{
            $month1 = $month;
        }
        if(intval($day) < 10)
		{
            $day1 = "0".$day;
        }
		else
		{
            $day1 = $day;
        }
		$methods = os_payments::getPaymentMethods(true, false) ;
		OSBHelper::showProgressBar('',0);
		?>
		<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking');?>" name="appform">
		
		<div id="osbcontainer" class="<?php echo $mapClass['row-fluid'];?> <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<?php
				if($lists['pageHeading'] != "")
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?>">
							<h1 class="component_heading"><?php echo $lists['pageHeading'];?></h1>
						</div>
					</div>
					<?php
				}
				?>
				<?php
				//show Venue information
				$vidService = $vid;
				if($sid > 0 && $vid == 0)
				{
					$db->setQuery("Select vid from #__app_sch_services where id = '$sid'");
					$vidService = $db->loadResult();
				}
				if($vidService > 0 && $configClass['show_venue'] == 1)
				{
					$db = Factory::getContainer()->get('db');
					$db->setQuery("Select * from #__app_sch_venues where id = '$vidService'");
					$venue = $db->loadObject();
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> div_category_details">
							<div class="div_category_name">
								<?php
								echo OSBHelper::getLanguageFieldValue($venue,'venue_name');
								?>
							</div>
							<?php
							if($venue->image != "")
							{
								if(file_exists(JPATH_ROOT.'/images/osservicesbooking/venue/'.$venue->image))
								{
									?>
									<div class="floatleft">
										<img src="<?php echo Uri::root();?>images/osservicesbooking/venue/<?php echo $venue->image; ?>" class="smallimage" /> 
									</div>
									<?php 
								}
							}
							$addressArr = [];
							$addressArr[] = OSBHelper::getLanguageFieldValue($venue,'address');
							if($row->city != ""){
								$addressArr[] = OSBHelper::getLanguageFieldValue($venue,'city');
							}
							if($row->state != ""){
								$addressArr[] = OSBHelper::getLanguageFieldValue($venue,'state');
							}
							if($row->country != ""){
								$addressArr[] = $venue->country;
							}
							echo implode(", ",$addressArr);
							?>
							<?php 
							if($venue->contact_name != "") {
							?>
								<BR />
								<?php echo Text::_('OS_CONTACT_NAME')?>: <?php echo $venue->contact_name;?>
								
								
							<?php } 
							if($venue->contact_email != "") {
							?>
								<BR />
								<?php echo Text::_('OS_CONTACT_EMAIL')?>: <?php echo $venue->contact_email;?>
							<?php }
							if($venue->contact_phone != "") {
							?>
								<BR />
								<?php echo Text::_('OS_CONTACT_PHONE')?>: <?php echo $venue->contact_phone;?>
							<?php } ?>
							<?php
							if($venue->lat_add != "" && $venue->long_add != "")
							{	
							?>
								<div class="clearfix"></div>
								<div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:20px;">
									<div class="<?php echo $mapClass['span12'];?>">
									<?php
									self::showMap($venue);
									?>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
				<?php
				}
				//end showing venue information
				if($category->id > 0 && $category->show_desc == 1)
				{
				?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> div_category_details">
							<div class="div_category_name">
								<?php
								echo OSBHelper::getLanguageFieldValue($category,'category_name');
								?>
							</div>
							<?php
							if($category->category_photo != "")
							{
								if(file_exists(JPATH_ROOT.'/images/osservicesbooking/category/'.$category->category_photo))
								{
									?>
									<div style="float:left;">
										<img src="<?php echo Uri::root();?>images/osservicesbooking/category/<?php echo $category->category_photo; ?>" style="max-width:170px;margin-right:10px;" /> 
									</div>
									<?php 
								}
							}
							$desc = OSBHelper::getLanguageFieldValue($category,'category_description');
							echo HTMLHelper::_('content.prepare', $desc);
							?>
						</div>
					</div>
				<?php
				}
				if(count($services) == 1 && $configClass['show_service_info_box'] == 1)
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> div_service_details">
							<div class="div_service_name">
								<?php
								echo OSBHelper::getLanguageFieldValue($services[0],'service_name');
								?>
							</div>
							
							<?php
							if($services[0]->service_photo != "")
							{
								if(file_exists(JPATH_ROOT.'/images/osservicesbooking/services/'.$services[0]->service_photo))
								{
									?>
									<div style="float:left;">
										<img src="<?php echo Uri::root();?>images/osservicesbooking/services/<?php echo $services[0]->service_photo; ?>" style="max-width:170px;margin-right:10px;" /> 
									</div>
									<?php 
								}
							}
							$desc = OSBHelper::getLanguageFieldValue($services[0],'service_description');
							echo HTMLHelper::_('content.prepare', $desc);
							if($configClass['show_service_info_box'] == 1)
							{
							?>
								<div class="div_service_information_box_phone">
									<?php HelperOSappscheduleCommon::getServiceInformation($services[0],$year,$month1,$day1);?>
								</div>
								<div class="div_service_information_box hidden-phone">
									<?php HelperOSappscheduleCommon::getServiceInformation($services[0],$year,$month1,$day1);?>
								</div>
							<?php } ?>
						</div>
					</div>
					<?php 
				}
				?>
				<div id="msgDiv" style="width:100%;">
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?> noleftrightmargin">
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<?php
							if($configClass['using_cart'] == 1 || !OSBHelper::isTheSameDate($date_from,$date_to) || count($lists['selected_dates']) > 0)
							{
								
								$secondDiv = $mapClass['span8'];
								if($configClass['calendar_position'] == 0)
								{
									?>
									<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft" class="hidden-phone">
										<?php
										if(count($lists['selected_dates']) > 0)
										{
											$selected_dates = $lists['selected_dates'];
											$date_from		= $selected_dates[0];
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
										elseif(!OSBHelper::isTheSameDate($date_from,$date_to))
										{
										?>
											<div class="<?php echo $mapClass['row-fluid'];?>">
												<div class="<?php echo $mapClass['span12'];?>">
													<?php
													HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$category->id,$employee_id,$vid, $sid,$date_from,$date_to);
													?>
													<input type="hidden" name="ossmh" id="ossmh" value="<?php echo $month; ?>" />
													<input type="hidden" name="ossyh" id="ossyh" value="<?php echo $year; ?>" />
												</div>
											</div>
										<?php
										}
										if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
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
											<?php
										}
										elseif($configClass['using_cart'] == 0 && $deviceType != "mobile" && $deviceType != "tablet")
										{
											if(OsAppscheduleAjax::checkCart($userdata,$vid,$category->id,$employee_id,$date_from,$date_to))
											{
												?>
												<div class="clearfix" style="height:10px;"></div>
												<div class="<?php echo $mapClass['row-fluid'];?>">
													<div class="<?php echo $mapClass['span12'];?>">
														<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
															<div class="<?php echo $mapClass['span12'];?>">
																<div class="<?php echo $mapClass['row-fluid'];?>">
																	<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
																		<div style="float:left;padding-top:4px;">
																			<?php echo Text::_('OS_BOOKING_INFO');?>
																		</div>
																	</div>
																</div>
																<div class="<?php echo $mapClass['row-fluid'];?>">
																	<div class="<?php echo $mapClass['span12'];?>">
																		<div id="cartdiv">
																			<?php
																			echo Text::_('OS_YOU_ALREADY_ADDED_TIMESLOT_TO_CART');
																			?>
																			<BR />
																			<a href="<?php echo Route::_("index.php?option=com_osservicesbooking&task=form_step1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$date_from."&date_to=".$date_to);?>" title="<?php echo Text::_('OS_CHECKOUT');?>" class="btn">
																				<i class="icon-checkedout"></i>
																				<?php echo Text::_('OS_CHECKOUT');?>
																			</a>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<?php
											}
										}
										?>
										<div class="clearfix"></div>
									</div>
									<?php
								}
							}
							else
							{
								$secondDiv = $mapClass['span12'];
							}
							?>
							<div class="<?php echo $secondDiv;?>" id="maincontentdiv">
								<?php
								OsAppscheduleAjax::loadServices($option,$services,$year,$month,$day,$category->id,$employee_id,$vid,$sid,$employee_id);
								?>
							</div>
							<?php
							if($configClass['using_cart'] == 1 || !OSBHelper::isTheSameDate($date_from,$date_to) || count($lists['selected_dates']) > 0)
							{
								
								$secondDiv = $mapClass['span8'];
								if($configClass['calendar_position'] == 1)
								{
									?>
									<div class="<?php echo $mapClass['span4'];?>" id="calendardivleft" class="hidden-phone">
										<?php
										if(count($lists['selected_dates']) > 0)
										{
											$selected_dates = $lists['selected_dates'];
											$date_from		= $selected_dates[0];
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
										elseif(!OSBHelper::isTheSameDate($date_from,$date_to))
										{
										?>
											<div class="<?php echo $mapClass['row-fluid'];?>">
												<div class="<?php echo $mapClass['span12'];?>">
													<?php
													HelperOSappscheduleCalendar::initCalendarForSeveralYear(intval(date("Y",HelperOSappscheduleCommon::getRealTime())),$category->id,$employee_id,$vid, $sid,$date_from,$date_to);
													?>
													<input type="hidden" name="ossmh" id="ossmh" value="<?php echo $month; ?>" />
													<input type="hidden" name="ossyh" id="ossyh" value="<?php echo $year; ?>" />
												</div>
											</div>
										<?php
										}
										if($configClass['using_cart'] == 1 && $deviceType != "mobile" && $deviceType != "tablet")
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
											<?php
										}
										elseif($configClass['using_cart'] == 0 && $deviceType != "mobile" && $deviceType != "tablet")
										{
											if(OsAppscheduleAjax::checkCart($userdata,$vid,$category->id,$employee_id,$date_from,$date_to))
											{
												?>
												<div class="clearfix" style="height:10px;"></div>
												<div class="<?php echo $mapClass['row-fluid'];?>">
													<div class="<?php echo $mapClass['span12'];?>">
														<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
															<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
																<div style="float:left;padding-top:4px;">
																	<?php echo Text::_('OS_BOOKING_INFO');?>
																</div>
															</div>
															<table  width="100%">
																<tr>
																	<td width="100%" style="padding:5px;text-align:center;" valign="top">
																		<div id="cartdiv">
																			<?php
																			echo Text::_('OS_YOU_ALREADY_ADDED_TIMESLOT_TO_CART');
																			?>
																			<BR />
																			<a href="<?php echo Route::_("index.php?option=com_osservicesbooking&task=form_step1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$date_from."&date_to=".$date_to);?>" title="<?php echo Text::_('OS_CHECKOUT');?>" class="btn">
																				<i class="icon-checkedout"></i>
																				<?php echo Text::_('OS_CHECKOUT');?>
																			</a>
																		</div>
																	</td>
																</tr>
															</table>
														</div>
													</div>
												</div>
												<?php
											}
										}
										?>
										<div class="clearfix"></div>
									</div>
									<?php
								}
							}	
							?>
						</div>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<?php
			if(($configClass['using_cart'] == 1) && ($deviceType == "mobile" || $deviceType == "tablet"))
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
			<?php 
			}
			elseif(($configClass['using_cart'] == 0) && ($deviceType == "mobile" || $deviceType == "tablet"))
			{
				if(OsAppscheduleAjax::checkCart($userdata,$vid,$category->id,$employee_id,$date_from,$date_to))
				{
					?>
					<div class="clearfix" style="height:10px;"></div>
						<div class="<?php echo $mapClass['row-fluid'];?>">
							<div class="<?php echo $mapClass['span12'];?>">
								<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
									<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
										<a href="<?php echo Route::_("index.php?option=com_osservicesbooking&task=form_step1&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$date_from."&date_to=".$date_to);?>" title="<?php echo Text::_('OS_CHECKOUT');?>" class="btn">
											<i class="icon-checkedout"></i>
											<?php echo Text::_('OS_CHECKOUT');?>
										</a>
									</div>
								</div>
							</div>
						</div>
					<?php
				}
			}

			if($configClass['show_footer'] == 1){
				if($configClass['footer_content'] != ""){
					?>
					<div class="osbfootercontent">
						<?php echo $configClass['footer_content'];?>
					</div>
					<?php
				}
			}

			if($configClass['using_cart'] == 0)
			{
				?>
				<div class="<?php echo $mapClass['row-fluid'];?>" style="display:none;">
					<div class="<?php echo $mapClass['span12'];?>">
						<div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv" id="cartbox">
							<div class="<?php echo $mapClass['span12'];?> <?php echo $configClass['header_style']?>">
								<?php
								if($configClass['disable_payments'] == 1){
								?>
								<div style="float:left;margin-right:5px;">
									<img src="<?php echo Uri::root()?>media/com_osservicesbooking/assets/css/images/arttocart.png">
								</div>
								<div style="float:left;padding-top:4px;">
									<?php echo Text::_('OS_CART')?>
								</div>
								<?php
								}
								else
								{
								?>
								<div style="float:left;padding-top:4px;">
									<?php echo Text::_('OS_BOOKING_INFO');?>
								</div>
								<?php
								}
								?>
							</div>
							<table  width="100%">
								<tr>
									<td width="100%" style="padding:5px;" valign="top">
										<div id="cartdiv">
											<?php
											$userdata = $_COOKIE['userdata'];
											OsAppscheduleAjax::cart($userdata,$vid,$category->id,$employee_id,$date_from,$date_to);
											?>
										</div>
									</td>
								</tr>
							</table>
						</div>
						<div id="servicebox" style="display:none;">
							
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
        <input name="tab_fields" id="tab_fields" value="<?php echo HelperOSappscheduleCommon::getServicesAndEmployees($services,$year,$month,$day,$category->id,$employee_id,$vid,$sid,$employee_id);?>" type="hidden" />
		<input type="hidden" name="option" value="com_osservicesbooking"  />
		<input type="hidden" name="task" value="">
		<input type="hidden" name="month"  id="month" value="<?php echo $month; ?>" />
		<input type="hidden" name="year"  id="year" value="<?php echo $year; ?>" />
		<input type="hidden" name="day"  id="day" value="<?php echo intval(date("d",HelperOSappscheduleCommon::getRealTime()));?>" />
		<input type="hidden" name="select_day" id="select_day" value="<?php echo $day;?>" />
		<input type="hidden" name="select_month" id="select_month" value="<?php echo $month;?>" />
		<input type="hidden" name="select_year" id="select_year" value="<?php echo $year;?>" />
		<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root()?>"  />
		<input type="hidden" name="order_id" id="order_id" value="" />
		<input type="hidden" name="current_date" id="current_date" value=""  />
		<input type="hidden" name="use_captcha" id="use_captcha" value="<?php echo $configClass['value_sch_include_captcha'];?>" />
		<input type="hidden" name="category_id" id="category_id" value="<?php echo intval($category->id);?>" />
		<input type="hidden" name="employee_id" id="employee_id" value="<?php echo intval($employee_id);?>" />
		<input type="hidden" name="vid" id="vid" value="<?php echo intval($vid);?>" />
		<input type="hidden" name="selected_item" id="selected_item" value="" />
        <?php
        if((int) $sid == 0){
            $sid = $services[0]->id;
        }
        ?>
		<input type="hidden" name="sid" id="sid" value="<?php echo $sid;?>" />
		<input type="hidden" name="eid" id="eid" value="" />
		<input type="hidden" name="current_link" id="current_link" value="<?php echo $configClass['current_link']?>" />
		<input type="hidden" name="calendar_normal_style" id="calendar_normal_style" value="<?php echo $configClass['calendar_normal_style'];?>" />
		<input type="hidden" name="calendar_currentdate_style" id="calendar_currentdate_style" value="<?php echo $configClass['calendar_currentdate_style'];?>" />
		<input type="hidden" name="calendar_activate_style" id="calendar_activate_style" value="<?php echo $configClass['calendar_activate_style'];?>" />
		<input type="hidden" name="booked_timeslot_background" id="booked_timeslot_background" value="<?php echo ($configClass['booked_timeslot_background'] != '') ? $configClass['booked_timeslot_background']:'red';?>" />
		<input type="hidden" name="use_js_popup" id="use_js_popup" value="<?php echo $configClass['use_js_popup'];?>" />
		<input type="hidden" name="using_cart" id="using_cart" value="<?php echo $configClass['using_cart'];?>" />
		<input type="hidden" name="date_from" id="date_from" value="<?php echo $date_from?>" />
		
		<input type="hidden" name="date_to" id="date_to" value="<?php echo $date_to?>" />
		<input type="hidden" name="unique_cookie" id="unique_cookie" value="<?php echo OSBHelper::getUniqueCookie();?>" />
        <input type="hidden" name="temp_item" id="temp_item" value="" />
		<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
		<input type="hidden" name="count_services" id="count_services" value="<?php echo count($services);?>" />
		<input type="hidden" name="show_end_time" id="show_end_time" value="<?php echo $configClass['show_end_time'];?>" />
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
		foreach($services as $s){
			$temp[] = $s->id;
		}
		$temp = implode(",",$temp);
		?>
		<input type="hidden" name="services" id="services" value="<?php echo $temp;?>" />
		</form>
		<div  id="divtemp" style="width:1px;height:1px;"></div>
		<script type="text/javascript">
		const maxAvailText = '<?php echo Text::_("OS_MAXIMUM_AVAILABLE")?>';
		<?php
		os_payments::writeJavascriptObjects();
		?>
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
			var repeat_amount   = document.getElementById('repeat_to_' + repeat_name);
			var rtype		  	= "";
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
			if((ramount != "") && (repeat_type != ""))
			{
				repeat_to		= ramount;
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
							alertMessage("<?php echo Text::_('OS_PLEASE_CHANGE_YOUR_NUMBER_SLOTS_TO');?> " + max_seats.value , function() {
							document.getElementById('nslots_' + sid + '_' + eid).focus(); });
							return false;
						}
					}
				}

				if(eid == 0)
				{
					var eid = document.getElementById("eid_" + sid).value;
					var hasEmployee = 0;
				}
				else
				{
					
					var hasEmployee = 1;
				}
				<?php if($configClass['use_js_popup'] == 1)
				{
				?>
					var answer = 0;
					customConfirm("<?php echo Text::_('OS_ARE_YOU_SURE_TO_BOOK')?>").then(function(result) {
						if (result) {
							event.preventDefault();
							answer = 1;

							var end_booking_time = parseInt(bookitem.value) + parseInt(time_length);
							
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
								addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value,hasEmployee);
							<?php
							}
							else
							{
							?>
								addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value,hasEmployee);
							<?php
							}
							?>

							return false;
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
                        addtoCartAjaxMultiple(selectedItem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value, hasEmployee);
                    <?php
                    }
                    else
                    {
                    ?>
					    addtoCartAjax(bookitem.value,end_bookitem,sid,eid,live_site.value,str,repeat,vid,category_id.value,employee_id.value, hasEmployee);
					<?php
					}
					?>
				}
			}
		}

		

		function removeItem(itemid,sid,start_time,end_time,eid)
        {
			<?php if($configClass['use_js_popup'] == 1){?>
			var category_id		= document.getElementById('category_id');
			var employee_id     = document.getElementById('employee_id');
			var vid				= document.getElementById('vid');
			var live_site		= document.getElementById('live_site');
			var count_services  = document.getElementById('count_services');
			customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>"). then(function(result){
				if(result)
				{
					event.preventDefault();
					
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
			<?php if($configClass['use_js_popup'] == 1){?>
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
				customConfirm("<?php  echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_REMOVE_BOOKING')?>").then(function(result) {
						if (result) {
							event.preventDefault();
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
			jQuery("#maincontentdiv").removeClass("<?php echo $mapClass['span6']?>").removeClass("<?php echo $mapClass['span7']?>").addClass("<?php echo $mapClass['span12']?>");
		}else{
			jQuery(".buttonpadding5").removeClass("buttonpadding5").addClass("buttonpadding10");
			if(document.getElementById('calendardivleft') != null){
				var leftwidth = jQuery("#calendardivleft").width();
				if(leftwidth > 250){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span4']?>");
					jQuery("#maincontentdiv").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span8']?>");
				}else if(leftwidth < 210){
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span4']?>").addClass("<?php echo $mapClass['span6']?>");
					jQuery("#maincontentdiv").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span8']?>").addClass("<?php echo $mapClass['span6']?>");
				}else{
					jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span4']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span5']?>");
					jQuery("#maincontentdiv").removeClass("<?php echo $mapClass['span8']?>").removeClass("<?php echo $mapClass['span6']?>").addClass("<?php echo $mapClass['span7']?>");
				}
			}
		}

        function changingEmployee(sid)
		{
            var select_item = jQuery("#employeeslist_" + sid).val();
            var existing_services = jQuery("#employeeslist_ids" + sid).val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0)
			{
                for(i=0;i<existing_services.length;i++)
				{
					jQuery("#pane" + sid + '_' +  existing_services[i]).css('display','none');
                }
            }
			jQuery("#pane" + sid + '_'  +  select_item).css('display','block');
        }

        function changingService()
		{
            var select_item = jQuery("#serviceslist").val();
			jQuery("#sid").val(select_item);
            var existing_services = jQuery("#serviceslist_ids").val();
            existing_services = existing_services.split("|");
            if(existing_services.length > 0)
			{
                for(i=0;i<existing_services.length;i++)
				{
					jQuery("#pane" + existing_services[i]).css('display','none');
                }
            }
            //jQuery("#pane" + select_item).addClass("active");
			jQuery("#pane" + select_item).css('display','block');
        }

		function changingServiceTab(sid){
			jQuery("#sid").val(sid);
        }

		function changingEmployeeTab(eid){
			//jQuery("#employee_id").val(eid);
        }

		jQuery("#closeDialogBtn").click( function(){
			jQuery( "#dialogstr4" ).dialog("close");
		});

		//alert(jQuery("#osbcontainer").width());
		//article only
		flexScreen = jQuery("#osbcontainer").width();
		if(flexScreen < 600){
			jQuery("#calendardivleft").removeClass("<?php echo $mapClass['span6']?>").removeClass("<?php echo $mapClass['span5']?>").removeClass("<?php echo $mapClass['span4']?>").addClass("span12");
			jQuery("#maindivright").removeClass("<?php echo $mapClass['span6']?>").removeClass("<?php echo $mapClass['span7']?>").removeClass("<?php echo $mapClass['span8']?>").addClass("span12");
			jQuery(".timeslots").removeClass("<?php echo $mapClass['span6']?>").addClass("span12");
			jQuery("#maindivright").attr("style","margin-left:0px !important;margin-top:10px !important");
		}

		remembertabs();
		</script>
		<?php
	}

	/**
	 * Show failure Payment
	 *
	 * @param unknown_type $reason
	 */
	static function failureHtml($reason)
	{
		global $mainframe,$mapClass;
        jimport('joomla.filesystem.file');
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/failure.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }else{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('reason',$reason);
        $tpl->set('mapClass',$mapClass);
        $body = $tpl->fetch("failure.php");
        echo $body;
	}

	/**
	 * List all orders history
	 *
	 * @param unknown_type $orders
	 */
	static function listOrdersHistory($rows, $heading, $lists)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$document = Factory::getApplication()->getDocument();
		jimport('joomla.filesystem.file');
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/orderhistory.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }

        $tpl->set('mainframe',$mainframe);
        $tpl->set('rows',$rows);
        $tpl->set('jinput',$jinput);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('configClass',$configClass);
		$tpl->set('heading', $heading);
		$tpl->set('lists', $lists);

        $body = $tpl->fetch("orderhistory.php");
        echo $body;
        ?>
		<script type="text/javascript">
		<?php
		if($configClass['bootstrap_version'] == 1){
		?>
		jQuery(".icon-calendar").removeClass("icon-calendar").addClass("fa fa-calendar");
		<?php } ?>
		</script>
		<?php
	}


    /**
     * This static function is used to show User Balances
     * @param $rows
     */
	static function listUserBalances($rows , $heading)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/listuserbalances.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('rows',$rows);
        $tpl->set('heading',$heading);
        $tpl->set('configClass',$configClass);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
        $body = $tpl->fetch("listuserbalances.php");
        echo $body;
	}

	static function employeesetting($services, $row , $rests, $busy , $lists)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$inputSmallClass	= $mapClass['input-small'];
		if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/employeesetting.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('services',$services);
        $tpl->set('row',$row);
		$tpl->set('rests',$rests);
		$tpl->set('busy',$busy);
		$tpl->set('lists',$lists);
        $tpl->set('inputSmallClass',$inputSmallClass);
		$tpl->set('db',$db);
		$tpl->set('configClass',$configClass);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
        $body = $tpl->fetch("employeesetting.php");
        echo $body;
	}

	static function setupBreakTime($service,$employee,$lists,$customs)
	{
		global $jinput, $mapClass, $mainframe;
		$inputSmallClass	= $mapClass['input-small'];
		if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/setupbreaktime.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('service',$service);
        $tpl->set('employee',$employee);
		$tpl->set('customs',$customs);
		$tpl->set('lists',$lists);
        $tpl->set('inputSmallClass',$inputSmallClass);
		$tpl->set('configClass',$configClass);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
        $body = $tpl->fetch("setupbreaktime.php");
        echo $body;
	}
    /**
     * This static function is used to list employee work
     * @param $employee
     * @param $rows
     */
	static function listEmployeeWorks($employee,$rows,$lists,$pageNav)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$inputMediumClass	= $mapClass['input-medium'];
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);		

		if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/employeeworks.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('configClass',$configClass);
        $tpl->set('params',$params);
        $tpl->set('lists',$lists);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
		$tpl->set('inputMediumClass',$inputMediumClass);
		$tpl->set('rows',$rows);
		$tpl->set('pageNav', $pageNav);
        $body = $tpl->fetch("employeeworks.php");
        echo $body;
	}
	static function showOrderDetailsForm($order,$rows,$checkin)
	{
		global $mainframe,$mapClass,$configClass, $jinput;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);

		$itemid	= OSBHelperRoute::findItem(null,(int)$configClass['checkout_itemid']);	
		$db = Factory::getContainer()->get('db');
		$session = Factory::getApplication()->getSession();
		$show_success = 0; 
		if($session->get('booking_success',0) == 1)
		{
			$show_success = 1;
			$session->set('booking_success',0);
		}
		$query = $db->getQuery(true)
			->select('*')
			->from('#__app_sch_fields')
			->where('field_area = 1')
			->where('published = 1')
			->order('ordering');

		$db->setQuery($query);
		$fields = $db->loadObjectList();

		$query = $db->getQuery(true)
				->select([
					'oi.*',
					's.service_name', 's.service_photo','s.service_time_type',
					'e.employee_name', 'e.employee_photo',
					'v.venue_name', 'v.address'
				])
				->from('#__app_sch_order_items AS oi')
				->leftJoin('#__app_sch_services AS s ON s.id = oi.sid')
				->leftJoin('#__app_sch_employee AS e ON e.id = oi.eid')
				->leftJoin('#__app_sch_venues AS v ON v.id = oi.vid')
				->where('oi.order_id = ' . $db->quote($order->id))
				->order('s.service_name ASC, oi.booking_date ASC, oi.start_time ASC');

		$db->setQuery($query);
		$items = $db->loadObjectList();
		if(count($items) > 0)
		{
			$grouped = [];
			foreach ($items as $item) {
				$sid = $item->sid;
				if (!isset($grouped[$sid])) {
					$grouped[$sid] = [
						'service_name' => $item->service_name,
						'service_photo' => $item->service_photo,
						'appointments' => []
					];
				}
				$grouped[$sid]['appointments'][] = $item;
			}
		}
		$payment = "";
		if($order->order_payment == 'os_offline')
		{
			$query->clear()->select('title')->from('#__app_sch_plugins')->where('name = "'.$order->order_payment.'"');
			$db->setQuery($query);
			$payment = $db->loadResult();
		}

		ob_start();
		OsAppscheduleDefault::getListOrderServices($order->id,$checkin,'','');
		$services = ob_get_contents();
		ob_end_clean();

		if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/orderdetails.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
		$tpl->set('grouped',$grouped);
		$tpl->set('session',$session);
        $tpl->set('mainframe',$mainframe);
        $tpl->set('configClass',$configClass);
        $tpl->set('rows',$rows);
        $tpl->set('checkin',$checkin);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
		$tpl->set('order',$order);
		$tpl->set('fields',$fields);
		$tpl->set('services', $services);
		$tpl->set('itemid', $itemid);
		$tpl->set('payment', $payment);
		$tpl->set('offline', $offset);
		$tpl->set('show_success', $show_success);
        $body = $tpl->fetch("orderdetails.php");
        echo $body;
	}

	/**
	 * List Services / Employees / Start time / End time / extra fields Orders
	 *
	 * @param unknown_type $rows
	 */
	static function listOrderServices($rows,$order,$checkin)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$db = Factory::getContainer()->get('db');
		if(count($rows) > 0)
		{
			if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/serviceslist.php')))
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
			}
			else
			{
				$tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
			}
			$tpl->set('mainframe',$mainframe);
			$tpl->set('configClass',$configClass);
			$tpl->set('rows',$rows);
			$tpl->set('checkin',$checkin);
			$tpl->set('mapClass',$mapClass);
			$tpl->set('jinput',$jinput);
			$tpl->set('order',$order);
			$tpl->set('$offset',$offset);
			$body = $tpl->fetch("serviceslist.php");
			echo $body;
		}
		else
		{
			?>
			<div style="padding:5px;">
				<?php  echo Text::_('OS_NO_ITEM');?>
			</div>
			<?php
		}
	}
	
	/**
	 * Show Google map for the venue
	 *
	 * @param unknown_type $venue
	 */
	public static function showMap($venue){
		global $mainframe,$mapClass,$configClass;
		if($configClass['map_type'] == 0)
		{
		?>
			<script src="<?php echo OSBHelper::returnGoogleMapScript();?>"></script>
			<script>
			  function initialize() {
				var mapOptions = {
				  zoom: 19,
				  center: new google.maps.LatLng(<?php echo $venue->lat_add?>, <?php echo $venue->long_add?>),
				  mapTypeControl: true,
				  mapTypeControlOptions: {
					style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
				  },
				  zoomControl: true,
				  zoomControlOptions: {
					style: google.maps.ZoomControlStyle.SMALL
				  },
				  mapTypeId: google.maps.MapTypeId.SATELLITE
				}
				var map = new google.maps.Map(document.getElementById('map-canvas'),mapOptions);
				
				 marker = new google.maps.Marker({
				  map:map,
				  draggable:false,
				  animation: google.maps.Animation.DROP,
				  position: new google.maps.LatLng(<?php echo $venue->lat_add?>, <?php echo $venue->long_add?>)
				});
			  }
			</script>
			<body onload="initialize()">
				<div id="map-canvas" style="width:100%;height:420px;"></div>
			</body>
			<?php
		}
		else
		{
			HTMLHelper::_('jquery.framework');
			$rootUri = Uri::root(true);
			$document = Factory::getApplication()->getDocument();
			OSBHelper::addScript($rootUri . '/media/com_osservicesbooking/assets/js/leaflet/leaflet.js');
			OSBHelper::addStyleSheet($rootUri . '/media/com_osservicesbooking/assets/js/leaflet/leaflet.css');
			$zoomLevel   = 16;
			$coordinates = $venue->lat_add . ',' . $venue->long_add;
			$onPopup = false;
			?>
			<div id="googlemapdiv" style="height:300px;width:100%; position:relative;"></div>
			<script type="text/javascript">
				jQuery(document).ready(function(){
					var mymap = L.map('googlemapdiv').setView([<?php echo $venue->lat_add; ?>, <?php echo $venue->long_add; ?>], <?php echo $zoomLevel;?>);
					L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
						attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery � <a href="https://www.mapbox.com/">Mapbox</a>',
						maxZoom: 18,
						id: 'mapbox.streets',
						zoom: <?php echo $zoomLevel;?>,
					}).addTo(mymap);

					
					var propertyIcon = L.icon({iconUrl: '<?php echo Uri::root()?>media/com_osservicesbooking/assets/css/images/1.png',
														iconSize:     [33, 44] // size of the icon
					});
					var marker = L.marker([<?php echo $venue->lat_add ?>, <?php echo $venue->long_add;?>],{icon: propertyIcon}, {draggable: false}).addTo(mymap);
					mymap.scrollWheelZoom.disable()
				});
			</script>
			<?php
		}
	}

    /**
     * @param $employees
     * @param $params
     * @param $list_type
     */
	static function listEmployees($employees,$params,$list_type,$introtext){
		global $mainframe,$mapClass,$jinput;
		if(version_compare(JVERSION, '4.0.0-dev', 'lt'))
		{
			HTMLHelper::_('behavior.modal','osmodal');
		}
		else
		{
			OSBHelperJquery::colorbox('osmodal');
		}
		
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/employees.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('employees',$employees);
        $tpl->set('params',$params);
        $tpl->set('list_type',$list_type);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
		$tpl->set('introtext',$introtext);
        $body = $tpl->fetch("employees.php");
        echo $body;
	}

	static function waitingListForm($data)
	{
		global $mainframe,$mapClass,$configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);	
		$user = Factory::getApplication()->getIdentity();

		$db = Factory::getContainer()->get('db');

		$db->setQuery("Select service_name from #__app_sch_services where id = '".$data['sid']."'");
		$service_name = $db->loadResult();
		$date = OSBHelper::showDate($data['start'])." ".Text::_('OS_START').": ".date($configClass['time_format'],$data['start'])." - ".Text::_('OS_END').": ".date($configClass['time_format'],$data['end']);
		
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/waitinlistform.php')))
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
		else
		{
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('data',$data);
        $tpl->set('service_name',$service_name);
        $tpl->set('date',$date);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('jinput',$jinput);
        $body = $tpl->fetch("waitinlistform.php");
        echo $body;
		
	}

	static function waitinglistResult($msg){
		?>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?> osbpage-header">
				<h1>
					<?php echo $msg;?>
				</h1>
			</div>
		</div>
		<?php
	}
}
?>
