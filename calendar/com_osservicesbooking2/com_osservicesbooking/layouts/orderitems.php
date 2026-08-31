<?php

/**
 * @package        Joomla
 * @subpackage     OS Services Booking
 * @author         Tuan Pham Ngoc
 * @copyright      Copyright (C) 2012 - 2025 Ossolution Team
 * @license        GNU/GPL, see LICENSE.php
 */

defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
?>
<table  width="100%">
	<tr>
		<?php
		if($configClass['use_qrcode'])
		{
			?>
			<td width="5%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
			</td>
			<?php
		}
		?>
		<td width="25%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
			<?php echo Text::_('OS_SERVICE_NAME')?>
		</td>
		<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
			<?php echo Text::_('OS_BOOKING_DATE')?>
		</td>
		<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
			<?php echo Text::_('OS_START_TIME')?>
		</td>
		<?php
		if($configClass['show_end_time'] == 1)
		{	
		?>
		<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;">
			<?php echo Text::_('OS_END_TIME')?>
		</td>
		<?php } ?>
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
			<?php
			if($configClass['use_qrcode'])
			{
				if(!file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_'.$row->bid.'.png'))
				{
					OSBHelper::generateQrcode($order_id);
				}
				?>
				<td width="5%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;">
					<img src="<?php echo Uri::root();?>media/com_osservicesbooking/qrcodes/item_<?php echo $row->bid?>.png" border="0"/>
				</td>
				<?php
			}
			?>
			<td width="25%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;">
				<strong><?php echo OSBHelper::getLanguageFieldValueOrder($row,'service_name',$order_lang); //$row->service_name;?></strong>
			</td>
			<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;">
				<?php
				echo OSBHelper::showDate($row->start_time);
				date_default_timezone_set($offset);
				?>
			</td>
			<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;">
				<?php
				echo date($configClass['time_format'],$row->start_time);
				?>
			</td>
			<?php
			if($configClass['show_end_time'] == 1)
			{	
			?>
			<td width="10%" align="left" style="border-bottom:1px dotted #D0C5C5 !important;">
				<?php
					echo date($configClass['time_format'],$row->end_time);
				?>
			</td>
			<?php } ?>
		</tr>
		<tr>
			<td align="left" colspan="5" style="border-bottom:1px dotted #D0C5C5 !important;font-weight:600;background-color:#efefef;">
				<strong>
					<?php echo Text::_('OS_ADDITIONAL_INFORMATION')?>: 
				</strong>
				<Br />
				<?php
					if($row->service_time_type == 1)
					{
						echo Text::_('OS_NUMBER_SLOT').": ".$row->nslots."<BR />";
					}
					echo Text::_('OS_EMPLOYEE').": <strong>".$row->employee_name."</strong>";
					$db->setQuery("Select a.* from #__app_sch_venues as a inner join #__app_sch_employee_service as b on b.vid = a.id where b.employee_id = '$row->eid' and b.service_id = '$row->id'");
					$venue = $db->loadObject();
					if(OSBHelper::getLanguageFieldValueOrder($venue,'address',$order_lang) != "")
					{
						echo "<BR />";
						echo Text::_('OS_VENUE').": <strong>".OSBHelper::getLanguageFieldValueOrder($venue,'address',$order_lang)."</strong>";
					}
				?>
				<BR />
				<?php
					//echo $row->additional_information;
					if($isEmail)
					{
						$extraEmailSql = " and show_in_email = '1'";
					}
					$db->setQuery("Select * from #__app_sch_fields where field_area = '0' and published = '1' ".$extraEmailSql." order by ordering");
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
									?>
									<?php echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang); //$field->field_label;?>:
									<?php
									$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order_lang); //$optionvalue->field_option;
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
									for($j=0;$j<count($option_ids);$j++){
										$oid = $option_ids[$j];
										$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
										$optionvalue = $db->loadObject();
										$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order_lang); //$optionvalue->field_option;
										if(($optionvalue->additional_price > 0) || ($optionvalue->additional_price < 0)){
											$field_data.= " - (".OSBHelper::showMoney($optionvalue->additional_price,0).")";
										}
										$fieldArr[] = $field_data;
									}
									echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order_lang); //$field->field_label;?>:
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
