<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\File;
use Joomla\Filesystem\Folder;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Filesystem\Path;
?>
<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_employeeworks&Itemid='.$jinput->getInt('Itemid'))?>" name="ftForm">
		<div class="osb-header">
			<div class="title">
				<?php echo Text::_('OS_MY_WORKKING_LIST');?>
			</div>
			<div class="buttons">
				<a title="<?php echo Text::_('OS_EXPORT_WORK_TO_CSV')?>" href="#" onClick="javascript:exportCSV();"><?php echo Text::_('OS_EXPORT_WORK_TO_CSV')?></a>
				<?php
				if($configClass['employee_change_availability'] == 1)
				{
					?>
					<a title="<?php echo Text::_('OS_AVAILABILITY_STATUS')?>" href="#" onClick ="javascript:workingavailabilitystatus('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')">
						<?php echo Text::_('OS_AVAILABILITY_STATUS')?>
					</a>
					<?php
				}
				?>
				<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=calendar_employee&Itemid='.$jinput->getInt('Itemid',0));?>"  title="<?php echo Text::_('OS_GO_TO_MY_WORKING_CALENDAR')?>"><?php echo Text::_('OS_MY_WORKING_CALENDAR')?></a>
				<?php
				if($configClass['integrate_gcalendar'] == 1 && $employee->gcalendarid != "")
				{
					?>
					<a title="<?php echo Text::_('OS_MY_GCALENDAR')?>" href="#" onClick="javascript:gcalendar('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')" ><?php echo Text::_('OS_MY_GCALENDAR')?></a>
					<?php
				}
				?>
			</div>
		</div>
		<div class="osb-filters">
			<div class="filter-fields">
				<div class="filter-field">
					<?php echo $lists['filter_service']; ?>
				</div>
				<div class="filter-field">
					<?php echo HTMLHelper::_('calendar',$jinput->get('date1','','string'), 'date1', 'date1', '%Y-%m-%d', array('class'=> $inputMediumClass,  'maxlength'=>'19','placeholder' => Text::_('OS_WORK_FROM'))); ?>
				</div>
				<div class="filter-field">
					<?php echo HTMLHelper::_('calendar',$jinput->get('date2','','string'), 'date2', 'date2', '%Y-%m-%d', array('class'=> $inputMediumClass,  'maxlength'=>'19' ,'placeholder' => Text::_('OS_WORK_TO'))); ?>
				</div>
				<div class="filter-field">
					<button onClick="javascript:submitFilterForm();" title="<?php echo Text::_('OS_FILTER');?>" class="btn btn-primary">
						<?php echo Text::_('OS_FILTER');?>
					</button>
				</div>
			</div>
		</div>
		<table width="100%" class="table table-stripped">
		<?php
		if(count($rows) > 0){
		?>
		<tr>
			<td width="100%" style="padding-top:20px;" colspan="2">
				<table width="100%" id="employewordstable">
					<thead>
						<tr>
							<td width="3%" class="osbtdheader hidden-phone">
								#
							</td>
							<td width="15%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_SERVICE_NAME');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_DATE');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_START');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_END');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_NOTES');?>
							</td>
							<td width="15%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_CUSTOMER');?>
							</td>
							<td width="5%" class="osbtdheader hidden-phone">
							</td>
						</tr>
					</thead>
					<tbody>
						<?php
						for($i=0;$i<count($rows);$i++)
						{
							$row = $rows[$i];

							$link = Uri::root()."index.php?option=com_osservicesbooking&task=default_ordernotes&id=".$row->id."&tmpl=component";
							
							$bgcolor = OSBHelper::generateBackgroundColor($i);
							$config = new JConfig();
							$offset = $config->offset;
							date_default_timezone_set($offset);
							?>
							<tr>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="">
									<?php echo $row->id;?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_SERVICE_NAME');?>">
									<?php echo OSBHelper::getLanguageFieldValue($row,'service_name');?>
									<BR />
									(<?php echo Text::_('OS_ORDER');?> #<?php echo $row->order_id; ?>)
									<?php
									if (Factory::getUser()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
									{
										?>
										<a href="<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=ajax_removeOrderItem&id=<?php echo $row->id;?>&Itemid=<?php echo $jinput->getInt('Itemid', 0);?>" title="<?php echo Text::_('OS_CANCEL_ORDER_ITEM');?>">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
											  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
											</svg>
										</a>
										<?php
									}
									?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_DATE');?>">
									<?php 
										echo OSBHelper::showDate($row->start_time);
										date_default_timezone_set($offset);  
									?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_START');?>">
									<?php echo date($configClass['time_format'],$row->start_time);?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_END');?>">
									<?php echo date($configClass['time_format'],$row->end_time);?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_NOTES');?>">
									<a href="#" class="open-modal-link" data-url="<?php echo $link; ?>" title="<?php echo Text::_('OS_VIEW_CUSTOMER_NOTES');?>">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
										  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
										</svg>
									</a>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_CUSTOMER');?>">
									<?php if($row->order_salutation != "") { echo Text::_($row->order_salutation)." "; } 
									if($row->order_first_name != "") { echo $row->order_first_name." "; }
									echo $row->order_name; 
									if($row->order_phone != ""){
										echo "(".$row->order_phone.")";
									}
									?>
									<BR />
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
									  <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
									</svg>&nbsp;<a href="mailto:<?php echo $row->order_email;?>" target="_blank"><?php echo $row->order_email;?></a>
									<BR />
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
									  <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
									  <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
									</svg>&nbsp;
									<?php echo $row->order_address;
									if($row->order_address != "")
									{
										echo ", ";
									}
									if($row->order_city != "")
									{
										echo $row->order_city;
									}
									if($row->order_state != "")
									{
										echo ", ".$row->order_state;
									}

									if($row->order_notes != "")
									{
										?>
										<BR />
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat-square-text" viewBox="0 0 16 16">
										  <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1h-2.5a2 2 0 0 0-1.6.8L8 14.333 6.1 11.8a2 2 0 0 0-1.6-.8H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2.5a1 1 0 0 1 .8.4l1.9 2.533a1 1 0 0 0 1.6 0l1.9-2.533a1 1 0 0 1 .8-.4H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
										  <path d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6m0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
										</svg>&nbsp; <?php echo $row->order_notes; ?>
										<?php
									}
									?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="">
									<?php
									if($row->user_id > 0 && OSBHelper::checkUserExists($row->user_id))
									{
										$user = Factory::getUser($row->user_id);
										echo $user->name;
									}
									else
									{
										echo Text::_('OS_CUSTOMER_NOT_REGISTERED');
									}
									if($row->user_id > 0 && OSBHelper::checkUserExists($row->user_id))
									{		
									?>
										<a href="#" class="open-modal-link" data-url="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&tmpl=component&nohtml=1&task=default_customerinfo&id=<?php echo $row->user_id; ?>" title="<?php echo Text::_('OS_CUSTOMER_DATA');?>">
											<img src="<?php echo Uri::root(); ?>media/com_osservicesbooking/qrcodes/customer_<?php echo $row->user_id;?>.png" />
										</a>
									<?php
									}	
									?>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
					<tfoot>
						<tr>
							<td width="100%" colspan="6" style="text-align:center;">
								<?php
									echo $pageNav->getListFooter();
								?>
								
							</td>
						</tr>
					</tfoot>
				</table>
			</td>
		</tr>
		<?php
		}else{
		?>
		<tr>
			<td width="100%" align="center" style="padding:20px;" colspan="2">
				<strong><?php echo Text::_('OS_NO_WORK');?></strong>
			</td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php
	if($configClass['footer_content'] != ""){
		?>
		<div class="osbfootercontent">
			<?php echo $configClass['footer_content'];?>
		</div>
		<?php
	}
	?>
	<input type="hidden" name="option" value="com_osservicesbooking"  />
	<input type="hidden" name="task" value="default_employeeworks" />
	<input type="hidden" name="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
</form>

<div id="osbmodal" class="osbmodal hidden">
	<div class="osbmodal-content">
		<span id="closeModalBtn" class="close-btn">&times;</span>
		<div id="osbmodalBody">Loading...</div>
	</div>
</div>
<script src="<?php echo Uri::root()?>media/com_osservicesbooking/assets/js/modal.js"></script>
<script type="text/javascript">
<?php
if($configClass['bootstrap_version'] == 1){
?>
jQuery(".icon-calendar").removeClass("icon-calendar").addClass("fa fa-calendar");
<?php } ?>

function exportCSV()
{
	document.ftForm.task.value = 'default_employeeworksexport';
	document.ftForm.submit();
}
function submitFilterForm()
{
	document.ftForm.task.value = 'default_employeeworks';
	document.ftForm.submit();
}
</script>