<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
$login_success = $session->get('login_success', -1); 
if($login_success == 0)
{
	$session->set('login_success', -1);
	$errorMessage = '';

	foreach ($messages as $message) {
		if ($message['type'] == 'error' && 
			($message['message'] == Text::_('OS_LOGIN_FAILED') || 
			$message['message'] == Text::_('JGLOBAL_AUTH_INVALID_PASS') ||
			$message['message'] == Text::_('JGLOBAL_AUTH_EMPTY_PASS_NOT_ALLOWED') ||
			$message['message'] == Text::_('JINVALID_TOKEN'))) {
			$hasLoginError = true;
			$errorMessage = $message['message'];
			break;
		}
	}
}
?>
<form id="osbloginForm" class="form form-horizontal padding10" name="osbloginForm" method="POST" action="<?php echo $actionUrl;?>">
	<?php if ($login_success == 0): ?>
    <div class="osb-alert osb-alert-danger osb-alert-dismissible">
        <button type="button" class="close" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <span class="osb-alert-icon">&#9888;</span> <?php echo $errorMessage; ?>
    </div>
    <?php endif; ?>
	<div class="<?php echo $mapClass['control-group'];?>">
		<strong>
			<?php echo  Text::_('OS_EXISTING_USERS_LOGIN');?>
		</strong>
	</div>
	<div class="<?php echo $mapClass['row-fluid'];?>">
		<div class="<?php echo $mapClass[$spanClass];?>">
			<div class="<?php echo $mapClass['control-group'];?>">
				<label class="<?php echo $mapClass['control-label'];?>" for="username">
					<?php echo Text::_('OS_USERNAME')?>
				</label>
				<div class="<?php echo $mapClass['controls'];?> input-group">
					<input type="text"  class="<?php echo $mapClass['input-medium']; ?> validate[required]" size="20" name="username" id="username" value="" required="required" />
				</div>
			</div>
		</div>
	<?php
	if($configClass['form_style'] == 1)
	{
		?>
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?>">
		<?php
	}
	?>
		<div class="<?php echo $mapClass[$spanClass];?>">
			<label class="<?php echo $mapClass['control-label'];?>">
				<?php echo Text::_('OS_PASSWORD')?>
			</label>
			<div class="<?php echo $mapClass['controls'];?> input-group">
				<input name="password" id="password" type="password" class="<?php echo $mapClass['input-medium']; ?> input-full validate[required]" required="required" autocomplete="current-password" />
				<button type="button" class="btn btn-primary input-password-toggle">
					<span class="icon-eye icon-fw" aria-hidden="true"></span>
					<span class="visually-hidden"><?php echo Text::_('JSHOWPASSWORD'); ?></span>
				</button>
				
			</div>
		</div>
	</div>
	<div class="<?php echo $mapClass['control-group'];?> <?php echo ($configClass['form_style'] == 1) ? 'verticalform' : '';?>">
		<div class="<?php echo $mapClass['span12'];?>">
			<input type="submit" value="<?php echo Text::_('OS_LOGIN')?>" class="btn btn-primary" id="loginBtn" style="width:auto;" />
			<?php
			$back_link = Route::_("index.php?option=com_osservicesbooking&task=default_layout&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$jinput->get('date_from','','string')."&date_to=".$jinput->get('date_to','','string'));
			?>
			<a href="<?php echo $back_link;?>" class="btn btn-secondary" style="width:auto;">
				<?php echo Text::_('OS_CLOSE');?>
			</a>
		</div>
	</div>
<input type="hidden" name="remember" value="0" />
<input type="hidden" name="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
<input type="hidden" name="option" value="com_osservicesbooking" />
<input type="hidden" name="task" value="default_login" />
<input type="hidden" name="return" value="<?php echo base64_encode($returnUrl) ; ?>" />
<?php echo HTMLHelper::_( 'form.token' ); ?>	
</form>
<script type="text/javascript">
OSB.jQuery(function($){
	$(document).ready(function(){
		$("#osbloginForm").validationEngine('attach', {
			onValidationComplete: function(form, status){
				if (status == true) {
					form.on('submit', function(e) {
						e.preventDefault();
					});

					form.find('#loginBtn').prop('disabled', true);
					return true;
				}
				return false;
			}
		})
	})
});

document.addEventListener("DOMContentLoaded", function() {
    var closeButtons = document.querySelectorAll(".osb-alert .close");
    closeButtons.forEach(function(button) {
        button.addEventListener("click", function() {
            var alert = this.parentElement;
            alert.style.display = "none";
        });
    });
});
</script>
