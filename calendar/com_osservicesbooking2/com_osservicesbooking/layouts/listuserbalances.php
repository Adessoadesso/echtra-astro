<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
?>
<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_customer&Itemid='.$jinput->getInt('Itemid'))?>" name="ftForm" id="ftForm">

<div class="<?php echo $mapClass['row-fluid']?>">
	<div class="<?php echo $mapClass['span4']?> osbheading">
		<?php echo $heading;?>
	</div>
	<div class="<?php echo $mapClass['span8']?> alignright">
		<input type="button" class="btn" value="<?php echo Text::_('OS_MY_ORDERS_HISTORY')?>" title="<?php echo Text::_('OS_GO_TO_MY_ORDERS_HISTORY')?>" onclick="javascript:customerorder('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')"/>
		<input type="button" class="btn" value="<?php echo Text::_('OS_MY_BOOKING_CALENDAR')?>" title="<?php echo Text::_('OS_GO_TO_MY_WORKING_CALENDAR')?>" onclick="javascript:customercalendar('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')"/>
		<input type="button" class="btn btn-warning" value="<?php echo Text::_('OS_BACK')?>" title="<?php echo Text::_('OS_GO_BACK')?>" onclick="javascript:history.go(-1);"/>
	</div>
</div>
<div class="<?php echo $mapClass['row-fluid']?>">
	<div class="<?php echo $mapClass['span12']?>">
	<?php
	if(count($rows) > 0)
	{
	?>
		<table  width="100%">
			<tr>
				<td width="3%" class="osbtdheader">
					#
				</td>
				<td width="15%" class="osbtdheader">
					<?php echo Text::_('OS_AMOUNT');?>
				</td>
				<td width="10%" class="osbtdheader hidden-phone">
					<?php echo Text::_('OS_DATE');?>
				</td>
				<td width="3%" class="osbtdheader hidden-phone">
					<?php echo Text::_('OS_NOTES');?>
				</td>
			</tr>
			<?php
			for($i=0;$i<count($rows);$i++){
				$row = $rows[$i];
				if($i % 2 == 0){
					$bgcolor = "#efefef";
				}else{
					$bgcolor = "#fff";
				}
				?>
				<tr>
					<td class="td_data" style="background-color:<?php echo $bgcolor?>;">
						<?php echo $i + 1;?>
					</td>
					<td class="td_data" style="background-color:<?php echo $bgcolor?>;">
						<?php echo OSBHelper::showMoney($row->amount,1);?>
					</td>
					<td class="td_data hidden-phone" style="background-color:<?php echo $bgcolor?>;">
						<?php echo date(str_replace("H:i","",str_replace(", ","",$configClass['date_time_format'])),strtotime($row->created_date));?>
					</td>
					<td class="td_data hidden-phone" style="background-color:<?php echo $bgcolor?>;text-align:center;">
						<?php echo $row->note;?>
					</td>
				</tr>
				<?php
			}
			?>
		</table>
	<?php
	}else{
	?>
		<strong><?php echo Text::_('OS_YOUR_BALANCES_IS_EMPTY');?></strong>
	<?php
	}
	?>
	</div>
</div>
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
<input type="hidden" name="task" value="default_customer" />
<input type="hidden" name="oid" id="oid" value="" />
<input type="hidden" name="Itemid" value="<?php echo $jinput->getInt('Itemid')?>" />
</form>