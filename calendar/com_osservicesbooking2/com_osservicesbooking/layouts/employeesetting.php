<?php
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
?>
<div class="<?php echo $mapClass['row-fluid'];?>" id="employeeSettingDiv">
	<div class="<?php echo $mapClass['span12'];?>">
		<div class="<?php echo $mapClass['row-fluid'];?>" >
			<div class="<?php echo $mapClass['span12'];?>">
				<h2>
					<?php
					echo Text::_('OS_EMPLOYEE_AVAILABILITY');
					?>
				</h2>
			</div>
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>" style="text-align:right;">
				<a href="javascript:submitEmployeeAvailForm();" class="btn btn-primary" title="<?php echo Text::_('OS_SAVE');?>"><?php echo Text::_('OS_SAVE');?></a>
			</div>
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<form method="post" name="employeeAvailForm" id="employeeAvailForm" action="<?php echo Uri::root();?>index.php?option=com_osservicesbooking">
					<strong><?php echo Text::_('OS_REST_DAYS'); ?></strong>
					<div class="clearfix"></div>
					<?php echo Text::_('OS_REST_DAYS_EXPLAIN'); ?>
					<div id="rest_div">
						<?php
						if(count($rests) > 0)
						{
							?>
							<table width="100%" style="border:1px solid #CCC !important;">
								<tr>
									<td width="30%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC !important; ">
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
											$timestemp = strtotime($rest->rest_date_to);
											echo " - ";
											echo date("D, jS M Y",  $timestemp)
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
						?>
					</div>
					<BR />
					<strong><?php echo Text::_('OS_ADD_REST_DAY')?></strong>
					<BR />
					<?php
					for($i=1;$i<=5;$i++)
						{
						echo Text::_('OS_DATE');
						echo " #".$i.": ";
						echo Text::_('OS_FROM').": ";
						echo HTMLHelper::_('calendar','', 'date'.$i, 'date'.$i, '%Y-%m-%d', array('class'=> $inputSmallClass .' ishort' , 'size'=>'19',  'maxlength'=>'19')); 
						echo " - ";
						echo Text::_('OS_TO').": ";
						echo HTMLHelper::_('calendar','', 'date_to_'.$i, 'date_to_'.$i, '%Y-%m-%d', array('class'=> $inputSmallClass .' ishort', 'size'=>'19',  'maxlength'=>'19')); 
						echo "<BR />";
					}
					?>
					
					<BR />
					<BR />
					<strong><?php echo Text::_('OS_BUSY_TIME'); ?></strong>
					<div class="clearfix"></div>
					<?php echo Text::_('OS_BUSY_TIME_EXPLAIN'); ?>
					<div id="busy_div">
						<?php
						if(count($busy) > 0){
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
						?>
					</div>
					<BR />
					<strong><?php echo Text::_('OS_ADD_BUSY_TIME')?></strong>
					<BR />
					<?php
					for($i=1;$i<=5;$i++)
					{
						echo Text::_('OS_DATE');
						echo " #".$i.": ";

						echo HTMLHelper::_('calendar','', 'busy_date'.$i, 'busy_date'.$i, '%Y-%m-%d', array('class'=> $inputSmallClass . ' ishort', 'size'=>'19',  'maxlength'=>'19'));
						echo " - ";
						echo Text::_('OS_FROM').": ";
						echo "<input type='text' name='busy_from".$i."' id='busy_from".$i."' placeholder='00:00' class='".$inputSmallClass." ishort'> ";
						echo Text::_('OS_TO').": ";
						echo "<input type='text' name='busy_to".$i."' id='busy_to".$i."' placeholder='00:00' class='".$inputSmallClass."  ishort'>";
						echo "<BR />";
					}
					?>
					<BR />
					<BR />
					<strong>
					<?php
					echo Text::_('OS_ADDITIONAL_PRICE_BY_HOUR');
					?>
					</strong>
					<div class="clearfix"></div>
					<table style="width:90% !important;" class="table table-striped"> 
						<thead>
							<tr>
								<th width="20%">
									<?php echo Text::_('OS_WEEK_DAYS');?>
								</th>
								<th width="20%" align="center">
									<?php
										echo Text::_('OS_WORKTIME_START_TIME');
									?>
								</th>
								<th width="20%" align="center">
									<?php
										echo Text::_('OS_WORKTIME_END_TIME');
									?>
								</th>
								<th width="20%" align="center">
									<?php echo Text::_('OS_ADDITIONAL_PRICE');?>
								</th>
								<th width="20%" align="center">
									<?php echo Text::_('OS_RESET');?>
								</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$i = 0;
							if(count($lists['extra']) > 0){
								$k = 0;
								for($i=0;$i<count($lists['extra']);$i++){
									$rs = $lists['extra'][$i];
									
									?>
									<tr class="row<?php echo $k?>">
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['week_day'],'week_day'.$i,'class="input-medium form-select"','value','text',$rs->week_date);
											?>
										</td>
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['hours'],'start_time'.$i,'class="input-small form-select"','value','text',$rs->start_time);
											?>
										</td>
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['hours'],'end_time'.$i,'class="input-small form-select"','value','text',$rs->end_time);
											?>
										</td>
										<td width="20%" align="center">
											<input type="text" name="extra_cost<?php echo $i?>" id="extra_cost<?php echo $i?>" class="input-mini" size="5" value="<?php echo $rs->extra_cost?>" /> <?php echo $configClass['currency_format'];?>
										</td>
										<td width="20%" align="center">
											<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_RESET')?>" onClick="javascript:resetRow(<?php echo $i?>);" />
										</td>
									</tr>
									<?php
									$k = 1 - $k;
								}
							}
							if($i<10)
							{
								if($i > 0)
								{
									$j = $i + 1;
								}
								else
								{
									$j = 0;
								}
								$k = 0;
								for($i=$j;$i<15;$i++){
									?>
									<tr class="row<?php echo $k?>">
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['week_day'],'week_day'.$i,'class="input-medium  form-select"','value','text','');
											?>
										</td>
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['hours'],'start_time'.$i,'class="input-small  form-select"','value','text');
											?>
										</td>
										<td width="20%" align="center">
											<?php
											echo HTMLHelper::_('select.genericlist',$lists['hours'],'end_time'.$i,'class="input-small  form-select"','value','text');
											?>
										</td>
										<td width="20%" align="center">
											<input type="text" name="extra_cost<?php echo $i?>" id="extra_cost<?php echo $i?>" class="input-mini form-control imini" size="5" /> <?php echo $configClass['currency_format'];?>
										</td>
										<td width="20%" align="center">
											<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_RESET')?>" onClick="javascript:resetRow(<?php echo $i?>);" />
										</td>
									</tr>
									<?php
									$k = 1 - $k;
								}
							}
							?>
						</tbody>
					</table>
					<input type="hidden" name="option" value="com_osservicesbooking" />
					<input type="hidden" name="task" value="default_saveemployeesetting" />
					<input type="hidden" name="eid" id="eid" value="<?php echo $row->id;?>" />
					<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
				</form>
				<BR />
				<BR />
				<strong>
				<?php
				echo Text::_('OS_SETUP_WORKINGTIME_ON_EXISTING_SERVICES');
				?>
				</strong>
				<table class="table table-striped" style="width:90% !important;">
					<thead>
						
						<th width="15%">
							<?php echo Text::_('OS_SERVICE');?>
						</th>
						<th width="15%">
							<?php echo Text::_('OS_VENUE');?>
						</th>
						<th width="20%">
							<?php echo Text::_('OS_WORKING_DATE');?>
						</th>
						<th width="20%">
							<?php echo Text::_('OS_BREAK_TIME');?>
						</th>
						<th width="15%" style="text-align:center;">
							<?php echo Text::_('OS_SETUP');?>
						</th>
					</thead>
					<tbody>
						<?php
						$k = 0;
						for($i=0;$i<count($services);$i++)
						{
							$k = 1 - $k;
							$service = $services[$i];
							$db->setQuery("Select count(id) from #__app_sch_employee_service where employee_id = '$row->id' and service_id = '$service->id'");
							$count = $db->loadResult();
							$workingdateArr = [];
							if($count > 0)
							{
								$db->setQuery("Select * from #__app_sch_employee_service where employee_id = '$row->id' and service_id = '$service->id'");
								$relation = $db->loadObject();
								if($relation->vid > 0)
								{
									$db->setQuery("Select address from #__app_sch_venues where id = '$relation->vid'");
									$address = $db->loadResult();
								}
								if($relation->mo == 1){
									$workingdateArr[] = Text::_('OS_MON');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '1'");
									$countMonday = $db->loadResult();
									$breakMonday = [];
									if($countMonday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '1'");
										$mondays = $db->loadObjectList();
										if(count($mondays) > 0){
											for($j=0;$j<count($mondays);$j++){
												$breakMonday[$j] = $mondays[$j]->break_from." - ".$mondays[$j]->break_to;
												//$breakMonday[$j]->break_to   = $mondays[$j]->break_to;
											}
										}
									}
								}
								if($relation->tu == 1){
									$workingdateArr[] = Text::_('OS_TUE');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '2'");
									$countTuesday = $db->loadResult();
									$breakTuesday = [];
									if($countTuesday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '2'");
										$tuesdays = $db->loadObjectList();
										if(count($tuesdays) > 0){
											for($j=0;$j<count($tuesdays);$j++){
												$breakTuesday[$j] = $tuesdays[$j]->break_from." - ".$tuesdays[$j]->break_to;
												//$breakTuesday[$j]->break_to   = $tuesdays[$j]->break_to;
											}
										}
									}
								}
								if($relation->we == 1){
									$workingdateArr[] = Text::_('OS_WED');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '3'");
									$countWednesday = $db->loadResult();
									$breakWednesday = [];
									if($countWednesday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '3'");
										$wednesday = $db->loadObjectList();
										if(count($wednesday) > 0){
											for($j=0;$j<count($wednesday);$j++){
												$breakWednesday[$j] = $wednesday[$j]->break_from." - ".$wednesday[$j]->break_to;
												//$breakWednesday[$j]->break_to   = $wednesday[$j]->break_to;
											}
										}
									}
								}
								if($relation->th == 1){
									$workingdateArr[] = Text::_('OS_THU');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '4'");
									$countThursday = $db->loadResult();
									$breakThursday = [];
									if($countThursday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '4'");
										$thursdays = $db->loadObjectList();
										if(count($thursdays) > 0){
											for($j=0;$j<count($thursdays);$j++){
												$breakThursday[$j] = $thursdays[$j]->break_from." - ".$thursdays[$j]->break_to;
												//$breakThursday[$j]->break_to   = $thursdays[$j]->break_to;
											}
										}
									}
								}
								if($relation->fr == 1){
									$workingdateArr[] = Text::_('OS_FRI');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '5'");
									$countFriday = $db->loadResult();
									$breakFriday = [];
									if($countFriday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '5'");
										$fridays = $db->loadObjectList();
										if(count($fridays) > 0){
											for($j=0;$j<count($fridays);$j++){
												$breakFriday[$j] = $fridays[$j]->break_from." - ".$fridays[$j]->break_to;
												//$breakFriday[$j]->break_to   = $fridays[$j]->break_to;
											}
										}
									}
								}
								if($relation->sa == 1){
									$workingdateArr[] = Text::_('OS_SAT');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '6'");
									$countSatuday = $db->loadResult();
									$breakSatuday = [];
									if($countSatuday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '6'");
										$satudays = $db->loadObjectList();
										if(count($satudays) > 0){
											for($j=0;$j<count($satudays);$j++){
												$breakSatuday[$j] = $satudays[$j]->break_from." - ".$satudays[$j]->break_to;
												//$breakSatuday[$j]->break_to   = $satudays[$j]->break_to;
											}
										}
									}
								}
								if($relation->su == 1){
									$workingdateArr[] = Text::_('OS_SUN');
									$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '7'");
									$countSunday = $db->loadResult();
									$breakSunday = [];
									if($countSunday > 0){
										$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '7'");
										$sundays = $db->loadObjectList();
										if(count($sundays) > 0){
											for($j=0;$j<count($sundays);$j++){
												$breakSunday[$j] = $sundays[$j]->break_from." - ".$sundays[$j]->break_to;
												//$breakSunday[$j]->break_to   = $sundays[$j]->break_to;
											}
										}
									}
								}
							}
							?>
							<tr class="row<?php echo $k?>">
								
								<td>
									<?php echo $service->service_name;?>
								</td>
								<td>
									<?php
									if($count > 0){
										if($relation->vid > 0){
											echo $address;
										}else{
											echo "N/A";
										}
									}else{
										echo "N/A";
									}
									?>
								</td>
								<td>
									<?php
									if($count > 0)
									{
										echo "<span color='green'>".implode(", ",$workingdateArr)."</span>";
									}
									else
									{
										echo "<span color='red'>".Text::_('OS_NO_WORKING_IN_THIS_SERVICE')."</span>";
									}
									?>
								</td>
								<td>
									<?php
									if($count > 0){
										if($countMonday > 0){
											echo Text::_('OS_MON').": ".implode(", ",$breakMonday)."<br />";
										}
										if($countTuesday > 0){
											echo Text::_('OS_TUE').": ".implode(", ",$breakTuesday)."<br />";
										}
										if($countWednesday > 0){
											echo Text::_('OS_WED').": ".implode(", ",$breakWednesday)."<br />";
										}
										if($countThursday > 0){
											echo Text::_('OS_THU').": ".implode(", ",$breakThursday)."<br />";
										}
										if($countFriday > 0){
											echo Text::_('OS_FRI').": ".implode(", ",$breakFriday)."<br />";
										}
										if($countSatuday > 0){
											echo Text::_('OS_SAT').": ".implode(", ",$breakSatuday)."<br />";
										}
										if($countSunday > 0){
											echo Text::_('OS_SUN').": ".implode(", ",$breakSunday)."<br />";
										}
									}
									?>
								</td>
								<td style="text-align:center;">
									<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=default_setupbreaktime&eid=<?php echo $row->id?>&sid=<?php echo $service->id?>&Itemid=<?php echo $jinput->getInt('Itemid',0);?>" title="<?php echo Text::_('OS_CONFIGURE_EMPLOYEE_WITH_THIS_SERVICE');?>">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-date" viewBox="0 0 16 16">
										  <path d="M6.445 11.688V6.354h-.633A12.6 12.6 0 0 0 4.5 7.16v.695c.375-.257.969-.62 1.258-.777h.012v4.61h.675zm1.188-1.305c.047.64.594 1.406 1.703 1.406 1.258 0 2-1.066 2-2.871 0-1.934-.781-2.668-1.953-2.668-.926 0-1.797.672-1.797 1.809 0 1.16.824 1.77 1.676 1.77.746 0 1.23-.376 1.383-.79h.027c-.004 1.316-.461 2.164-1.305 2.164-.664 0-1.008-.45-1.05-.82h-.684zm2.953-2.317c0 .696-.559 1.18-1.184 1.18-.601 0-1.144-.383-1.144-1.2 0-.823.582-1.21 1.168-1.21.633 0 1.16.398 1.16 1.23z"/>
										  <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
										</svg>
									</a>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
function submitEmployeeAvailForm()
{
	document.employeeAvailForm.submit();
}
function removeBreakDate(rid)
{
	removeBreakDateAjaxFrontend(rid,"<?php echo Uri::root()?>");
}
function removeBusyTime(bid)
{
	removeBusyTimeAjaxFrontend(bid,"<?php echo Uri::root()?>");
}
function resetRow(id){
	var start_time   = document.getElementById('start_time' + id);
	start_time.value = "";
	var end_time     = document.getElementById('end_time' + id);
	end_time.value   = "";
	var extra_cost   = document.getElementById('extra_cost' + id);
	extra_cost.value = "";
}
</script>