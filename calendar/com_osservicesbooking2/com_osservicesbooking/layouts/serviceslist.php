<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
?>
<div id="listOrderServices">
	<table width="100%" class="table table-bordered orderdetailstable <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>" id="listServicesTable">
		<thead>
			<tr class="success">
				<?php
				if($checkin == 0) 
				{
					if ($configClass['allow_remove_items'] == 1) 
					{ 
					?>
						<td width="5%" align="center">
							<?php echo Text::_('OS_REMOVE') ?>
						</td>
					<?php 
					}
				}
				else
				{
					?>
					<td width="5%" align="center">
						<?php echo Text::_('OS_CHECKIN') ?>
					</td>
					<?php
				}
				?>
				<?php
				if($configClass['use_qrcode'])
				{
					?>
					<td align="center" width="5%">
						<?php echo Text::_('OS_QR_CODE_FOR_CHECKIN'); ?>
					</td>
					<?php
				}
				?>
				<td width="20%" align="left">
					<?php echo Text::_('OS_SERVICE_NAME')?>/<?php echo Text::_('OS_EMPLOYEE')?>
				</td>
				<td width="20%" align="left">
					<?php echo Text::_('OS_BOOKING_DATE')?>
				</td>
				<?php
				if(OSBHelper::showAdditionalPart($order->id))
				{
				?>
					<td width="30%" align="left" class="hidden-phone"> 
						<?php echo Text::_('OS_ADDITIONAL')?>
					</td>
				<?php
				}
				if($configClass['active_comment'] == 1 && in_array($order->order_status, ['S','A']))
				{
					?>
					<td width="12%" align="center" class="hidden-phone">
						<?php echo Text::_('OS_COMMENT')?>
					</td>
					<?php

				}
				?>
			</tr>
		</thead>
		<tbody>
			<?php
			$current_time = HelperOSappscheduleCommon::getRealTime();
			$cancel_before = $configClass['cancel_before'];
			for($i1=0;$i1<count($rows);$i1++)
			{
				$row = $rows[$i1];
				?>
				<tr>
					<?php
					if($checkin == 0) 
					{	
						if ($configClass['allow_remove_items'] == 1)
						{
						?>
							<td class="orderdetailstabletd" width="5%" align="center">
							<?php
							if ($current_time + $cancel_before*3600 < $row->start_time) 
							{ 
							?>
							
								<a href="javascript:removeOrderItem(<?php echo $row->order_id ?>,<?php echo $row->order_item_id ?>,'<?php echo Text::_('OS_DO_YOU_WANT_T0_REMOVE_ORDER_ITEM') ?>','<?php echo Uri::root() ?>','<?php echo $jinput->getInt('Itemid', 0); ?>');"
								   title="<?php echo Text::_('OS_CLICK_HERE_TO_REMOVE_ITEM'); ?>"/>
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
									  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
									</svg>
								</a>
							
							<?php
							}
							else
							{
								echo Text::_('OS_CANCELLATION_PERIOD_EXPIRED');
							}
							?>
							</td>
							<?php
						}
					}
					else
					{
						?>
						<td width="5%" align="center" class="orderdetailstabletd">
							<div id="order<?php echo $row->order_item_id;?>">
								<a href="javascript:changeCheckin(<?php echo $row->order_id ?>,<?php echo $row->order_item_id ?>,'<?php echo Uri::root() ?>');" title="<?php echo Text::_('OS_CLICK_HERE_TO_CHANGE_CHECK_IN_STATUS'); ?>"/>
									<?php
									if($row->checked_in == 1)
									{
									?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-square-fill" viewBox="0 0 16 16">
										  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
										</svg>
									<?php 
									} 
									else
									{
										?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
										  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
										</svg>
										<?php
									}?>
								</a>
							</div>
						</td>
						<?php
					}
					if($configClass['use_qrcode'])
					{
						if(!file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_'.$row->order_item_id.'.png'))
						{
							OSBHelper::generateQrcode($order->id);
						}
						?>
						<td width="10%" align="center" class="orderdetailstabletd">
							<?php
							if(file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_'.$row->order_item_id.'.png'))
							{
							?>
								<img src="<?php echo Uri::root();?>media/com_osservicesbooking/qrcodes/item_<?php echo $row->order_item_id ?>.png" border="0"/>
							<?php
							}
							?>
						</td>
						<?php
					}
					?>
					<td width="15%" align="left" class="orderdetailstabletd">
						<strong><?php echo OSBHelper::getLanguageFieldValueOrder($row,'service_name',$order->order_lang);?></strong>
						/
						<?php
						echo $row->employee_name;
						?>
					</td>
					<td width="10%" align="left" class="orderdetailstabletd">
						<?php
						echo OSBHelper::showDate($row->start_time);
						date_default_timezone_set($offset);
						?>
						<?php
						echo date($configClass['time_format'],$row->start_time);
						if($configClass['show_end_time'] == 1)
						{	
						?>
						-
						<?php
						echo date($configClass['time_format'],$row->end_time);
						}
						?>
					</td>
					<?php
					if(OSBHelper::showAdditionalPart($order->id))
					{
					?>
						<td width="30%" align="left" class="hidden-phone orderdetailstabletd">
							<?php
							$venue = $row->venue;
							if($venue->address != "")
							{
								echo Text::_('OS_VENUE').": <strong>".$venue->address;
							}
							if($venue->city != "")
							{
								echo ", ".$venue->city;
							}
							if($venue->state != "")
							{
								echo ", ".$venue->state;
							}
							if($venue->country != "")
							{
								echo ", ".$venue->country;
							}
							echo "</strong>";
							if($row->service_time_type == 1)
							{
								echo "<BR />".Text::_('OS_NUMBER_SLOT').": ".$row->nslots."<BR />";
							}

							OSBHelper::showOrderItemFields($order, $row);
							?>
						</td>
					<?php
					}
					if($configClass['active_comment'] == 1 && in_array($order->order_status, ['S','A']))
					{
						?>
						<td width="12%" style="text-align:center;" class="hidden-phone orderdetailstabletd">
							<?php
							if(HelperOSappscheduleCommon::canPostReview($row->sid,$row->eid)) 
							{
								?>
								<a href="javascript:void(0);" onclick="javascript:openCommentForm(<?php echo $row->sid;?>,<?php echo $row->eid; ?>);">
									<i class="icon-comment"></i>
								</a>
								<?php
							}
							else
							{
								if(HelperOSappscheduleCommon::alreadyPostComment($row->sid,$row->eid))
								{
									$rating = HelperOSappscheduleCommon::userrating($row->sid,$row->eid);
									if($rating > 0) 
									{
										for($j=1;$j<=$rating;$j++) 
										{
											?>
											<i class="icon-star" style="color:orange;margin:0px; width:10px;"></i>
											<?php
										}
									}
									for($j=$rating + 1;$j<=5;$j++)
									{
										?>
										<i class="icon-star" style="color:gray;margin:0px; width:10px;"></i>
										<?php
									}
								}
								else
								{
									echo Text::_('OS_COMMENT_AND_RATING_UNAVAILABLE');
								}
							}
							?>
						</td>
						<?php
					}
					?>
				</tr>
				<?php
				if(OSBHelper::isZoomEnabled() && $row->zoom_url != "")
				{
					?>
					<tr>
						<td colspan="6">
							<?php
							echo Text::_('OS_ZOOM_MEETING').": <a href='$row->zoom_url' target='_blank'>".$row->zoom_url."</a>";
							?>
						</td>
					</tr>
					<?php
				}
			}
			?>
		</tbody>
		<input type="hidden" name="order_item_id" id="order_item_id" value="" />
	</table>
</div>
<script type="text/javascript">
	function openCommentForm(sid,eid){
		var myWindow = window.open('<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=default_writecomment&sid=' + sid + '&eid=' + eid + '&tmpl=component','commentWindow','width=380,height=450,location=no,menubar=no,status=no,toolbar=no,left=400,top=100');
	}
</script>
