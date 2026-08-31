<?php
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
?>
<div class="<?php echo $mapClass['row-fluid'];?> waitinglistform">
	<div class="<?php echo $mapClass['span12'];?>">
		<div class="osbpage-header">
			<h1>
				<?php echo Text::_('OS_ADD_ME_IN_WAITING_LIST');?>
			</h1>
		</div>
		<div class="clearfix"></div>
		<div class="img-rounded img-polaroid warning">
			<?php echo sprintf(Text::_('OS_ADD_WAITING_LIST_DESCRIBE'),$service_name, $date);?>
		</div>
		<div class="clearfix" style="height:25px;"></div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<form id="waitingform" method="POST" action="<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=default_doaddtowaitinglist&tmpl=component">
				<div class="control-group">
					<label class="control-label" ><?php echo Text::_('OS_EMAIL')?></label>
					<div class="controls">
						<input type="text" name="email" id="email" value="<?php echo $user->email?>" size="20" class="input-large" placeholder="<?php echo Text::_('OS_EMAIL')?>" />
					</div>
				</div>
				<div class="control-group">
					<input type="button" class="btn btn-inverse" value="<?php echo Text::_('OS_SUBMIT');?>" id="submitwatingform" />
					<input type="reset"  class="btn" value="<?php echo Text::_('OS_RESET');?>" />
				</div>
				<input type="hidden" name="option"	value="com_osservicesbooking" />
				<input type="hidden" name="task"	value="default_doaddtowaitinglist" />
				<input type="hidden" name="sid"		value="<?php echo $data['sid']; ?>" />
				<input type="hidden" name="eid"		value="<?php echo $data['eid']; ?>" />
				<input type="hidden" name="start"	value="<?php echo $data['start']; ?>" />
				<input type="hidden" name="end"		value="<?php echo $data['end']; ?>" />
				<input type="hidden" name="tmpl"	value="component" />
				</form>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
jQuery( document ).ready( function() {
	jQuery( "#submitwatingform" ).click( function() {
		var email = jQuery("#email").val();
		if(email == ""){
			alertMessage("<?php echo Text::_('OS_PLEASE_ENTER_EMAIL_ADDRESS');?>" , function() {
			jQuery( "#email" ).focus(); });
			return false;
		}else{
			jQuery( "#waitingform" ).submit();
		}
	});
});
</script>