<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
?>
<div class="form-order-status-container">
	<h1><?php echo Text::_('OS_CHANGE_ORDER_STATUS');?> #<?php echo $id;?></h1>
	<div id="responseMessage">
		<?php
		echo Text::_('OS_CHANGE_STATUS_EXPLAIN');
		?>
	</div>
	<form id="changeOrderStatus" action="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&nohtml=1&tmpl=component">
		<?php echo $lists['order_status']; ?>
		<button type="submit" class="btn btn-primary" id="submitButton"><?php echo Text::_('OS_SUBMIT');?></button>
		<input type="hidden" name="id" value="<?php echo $id?>" />
		<input type="hidden" name="option" value="com_osservicesbooking" />
		<input type="hidden" name="task" value="manage_dochangeorderstatus" />
		<input type="hidden" name="tmpl" value="component" />
		<input type="hidden" name="nohtml" value="1" />
	</form>
	<!-- Message Box -->
	
</div>
