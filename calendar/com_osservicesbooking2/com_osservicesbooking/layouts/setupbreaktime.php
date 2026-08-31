<?php
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
?>
<form method="POST" action="<?php echo Uri::root()?>index.php?option=com_osservicesbooking" id="breaktimeForm">
	<div class="<?php echo $mapClass['row-fluid'];?>">
		<div class="<?php echo $mapClass['span12'];?>">
			<h2>
				<?php
				echo Text::_('OS_SETUP_BREAKTIME_OF_EMPLOYEE')." [".$employee->employee_name."] ".Text::_('OS_OF')." ".Text::_('OS_SERVICE')." [".$service->service_name."]";
				?>
			</h2>
		</div>
	</div>
	<div class="<?php echo $mapClass['row-fluid'];?>">
		<div class="<?php echo $mapClass['span12'];?>" style="text-align:right;">
			<a href="javascript:applyBreakTimeForm();" class="btn btn-primary"><?php echo Text::_('OS_APPLY');?></a>
			<a href="javascript:saveBreakTimeForm();" class="btn btn-success"><?php echo Text::_('OS_SAVE');?></a>
			<a href="javascript:cancelBreakTimeForm();" class="btn btn-secondary"><?php echo Text::_('OS_CANCEL');?></a>
		</div>
	</div>
	<div class="<?php echo $mapClass['row-fluid'];?>">
		<div class="<?php echo $mapClass['span12'];?>">
			<table class="admintable" width="100%">
				<tr>
					<td>
						<?php
						echo $lists['services'];
						?>
					</td>
				</tr>
			</table>
			<bR />
			<h3><?php echo Text::_('OS_CUSTOM_BREAK_TIME');?></h3>
			<div id="rest_div">
				<?php
				if(count($customs) > 0){
					?>
					<table width="100%" id="employewordstable">
						<tr>
							<td width="30%" class="osbtdheader">
								<?php echo Text::_('OS_SERVICE')?>
							</td>
							<td width="30%" class="osbtdheader">
								<?php echo Text::_('OS_DATE')?>
							</td>
							<td width="20%" class="osbtdheader">
								<?php echo Text::_('OS_REMOVE')?>
							</td>
						</tr>
						<?php
						for($i=0;$i<count($customs);$i++){
							$rest = $customs[$i];
							?>
							<tr>
								<td width="30%" align="left" class="td_data">
									<?php
									echo $service->service_name;
									?>
								</td>
								<td width="30%" align="left" class="td_data">
									<?php
									$timestemp = strtotime($rest->bdate);
									echo date("D, jS M Y",  $timestemp);
									echo "&nbsp;&nbsp;";
									echo $rest->bstart." - ".$rest->bend;
									?>
								</td>
								<td width="30%" align="center" class="td_data">
									<a href="javascript:removeCustomBreakDateFrontend(<?php echo $rest->id?>,'<?php echo Uri::root();?>')">
										<img src="<?php echo Uri::root(true)?>/administrator/templates/hathor/images/menu/icon-16-delete.png">
									</a>
								</td>
							</tr>
							<?php
						}
						?>
					</table>
					<?php
					echo "<BR /><BR />";
				}
				?>
			</div>
			<?php
			echo "<strong>".Text::_('OS_ADD_BREAKTIME').'</strong>:&nbsp;';
			?>
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span3']?>">
					<?php
					echo HTMLHelper::_('calendar','', 'bdate', 'bdate', '%Y-%m-%d', array('class'=> $inputSmallClass . ' ishort', 'size'=>'19',  'maxlength'=>'19'));
					?>
				</div>
				<?php
				$hourArray = $lists['hourArray'];
				?>
				<div class="<?php echo $mapClass['span3']?>">
					<?php
					echo Text::_('OS_FROM').':&nbsp;';
					echo HTMLHelper::_('select.genericlist',$hourArray,'bstart','class="'.$inputSmallClass.' ishort form-select"','value','text');
					?>
				</div>
				<div class="<?php echo $mapClass['span3']?>">
					<?php
					echo Text::_('OS_TO').':&nbsp;';
					echo HTMLHelper::_('select.genericlist',$hourArray,'bend','class="'.$inputSmallClass.' ishort form-select"','value','text');
					?>
				</div>
				<div class="<?php echo $mapClass['span3']?>">
					<input type="button" value="<?php echo Text::_('OS_SAVE_CUSTOM_BREAKTIME');?>" class="btn btn-warning" onClick="javascript:saveCustomBreakTimeFrontend('<?php echo Uri::root();?>');" />
				</div>
			</div>
		</div>
	</div>
	<input type="hidden" name="option" value="com_osservicesbooking" />
	<input type="hidden" name="task" id="task" value="" />
	<input type="hidden" name="eid" id="eid" value="<?php echo $employee->id; ?>" />
	<input type="hidden" name="sid" id="sid" value="<?php echo $service->id; ?>" />
	<input type="hidden" name="employee_area" id="employee_area" value="1" />
	<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid',0); ?>" />
</form>
<script type="text/javascript">
function applyBreakTimeForm()
{
	jQuery("#task").val('default_applybreaktime');
	var form = document.getElementById('breaktimeForm');
	form.submit();
}
function saveBreakTimeForm()
{
	jQuery("#task").val('default_savebreaktime');
	var form = document.getElementById('breaktimeForm');
	form.submit();
}
function cancelBreakTimeForm()
{
	location.href="<?php echo Route::_('index.php?option=com_osservicesbooking&view=employeesetting&Itemid='.$jinput->getInt('Itemid',0));?>";
}
</script>