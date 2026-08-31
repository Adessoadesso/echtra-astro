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
use Joomla\CMS\Factory;
?>
<div class="form-container-order-item">
	<h1 class="form-heading"><?php echo Text::_('OS_ORDER_ITEM');?> #<?php echo $row->id; ?></h1>
	<?php

	$booking_time = '<strong>'.date($configClass['time_format'], $row->start_time) .'</strong> '. Text::_('OS_TO').' '.'<strong>'.date($configClass['time_format'], $row->end_time) .'</strong>'. ' '.Text::_('OS_ON').' <strong>' .date($configClass['date_format'], $row->start_time).'</strong>';
	?>
	<p class="form-subline"><?php echo sprintf(Text::_('OS_ORDER_ITEM_SUMMARY'), '<strong>'.$row->service_name.'</strong>',$booking_time)?></p>
	<form action="<?php echo Uri::root(); ?>index.php?option=com_osservicesbookin&tmpl=component" method="POST" id="popupForm">
		<!-- Checkbox Field -->
		<div class="form-group">
			
			<?php
			if($row->checked_in == 0)
			{
			?>
				<label class="checkbox-label">
					<input type="checkbox" id="checkin" name="checked_in" value="1" />
					<span class="checkmark"></span>
					<?php echo Text::_('OS_CHECKIN_ORDER_ITEM');?>
				</label>
			<?php
			}
			else
			{
				?>
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="green" class="bi bi-check-square-fill" viewBox="0 0 16 16">
					<path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
				</svg>
				<?php
				echo Text::_('OS_ORDER_ITEM_ALREADY_CHECKED_IN');
			}
			?>
			
		</div>

		<!-- Textarea Field -->
		<div class="form-group">
			<label for="feedback"><?php echo Text::_('OS_LEAVE_YOUR_NOTES')?></label>
			<textarea id="employee_notes" name="employee_notes" rows="5" placeholder="<?php echo Text::_('OS_LEAVE_YOUR_NOTES_EXPLAIN');?>"><?php echo $row->employee_notes; ?></textarea>
		</div>

		<!-- Submit Button -->
		<div class="form-group">
			<button type="submit" class="submit-btn"><?php echo Text::_('OS_SUBMIT');?></button>
		</div>

		<div id="responseMessage" class="response-message"></div>
		<input type="hidden" name="option" value="com_osservicesbooking" />
		<input type="hidden" name="task" value="default_processordernotes" />
		<input type="hidden" name="id" value="<?php echo $row->id; ?>" />
		<input type="hidden" name="no_html" value="1" />
		<input type="hidden" name="tmpl" value="component" />
	</form>
</div>
