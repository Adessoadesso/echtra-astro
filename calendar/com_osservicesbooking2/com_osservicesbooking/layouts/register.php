<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Associations;
use Joomla\Component\Content\Site\Helper\RouteHelper;
?>
<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=form_register');?>" name="osregisterForm" id="osregisterForm" class="form form-horizontal padding10">
	<div class="<?php echo $mapClass['control-group'];?>">
		<strong>
			<?php echo  Text::_('OS_NEW_USER_REGISTER');?>
		</strong>
	</div>
	<div class="<?php echo $mapClass['control-group'];?>">
		<label class="<?php echo $mapClass['control-label'];?>">
			<?php echo Text::_('OS_USERNAME')?>
		</label>
		<div class="<?php echo $mapClass['controls'];?> input-group">
			<input type="text"  class="<?php echo $mapClass['input-medium']; ?> validate[required,minSize[2],ajax[ajaxUserCall]]" size="20" name="username" id="username1" value="" />
		</div>
	</div>
	<div class="<?php echo $mapClass['control-group'];?>">
		<label class="<?php echo $mapClass['control-label'];?>">
			<?php echo Text::_('OS_PASSWORD')?>
		</label>
		<div class="<?php echo $mapClass['controls'];?> input-group">
			<input type="password" class="<?php echo $mapClass['input-medium']; ?> validate[required<?php echo $minSize;?>]" size="20" name="password1" id="password1" value="" />
			<button type="button" class="btn btn-primary input-password-toggle">
				<span class="icon-eye icon-fw" aria-hidden="true"></span>
				<span class="visually-hidden"><?php echo Text::_('JSHOWPASSWORD'); ?></span>
			</button>
		</div>
	</div>
	<div class="<?php echo $mapClass['control-group'];?>">
		<label class="<?php echo $mapClass['control-label'];?>">
			<?php echo Text::_('OS_REPASSWORD')?>
		</label>
		<div class="<?php echo $mapClass['controls'];?> input-group">
			<input type="password" class="<?php echo $mapClass['input-medium']; ?> validate[required,equals[password1]]" size="20" name="password2" id="password2" value="" />
			<button type="button" class="btn btn-primary input-password-toggle">
				<span class="icon-eye icon-fw" aria-hidden="true"></span>
				<span class="visually-hidden"><?php echo Text::_('JSHOWPASSWORD'); ?></span>
			</button>
		</div>
	</div>
	<div class="<?php echo $mapClass['control-group'];?>">
		<label class="<?php echo $mapClass['control-label'];?>">
			<?php echo Text::_('OS_NAME')?>
		</label>
		<div class="<?php echo $mapClass['controls'];?> input-group">
			<input type="text"  class="<?php echo $mapClass['input-medium']; ?>" size="20" name="order_name" id="order_name" value="<?php echo $name?>" />
		</div>
	</div>
	<div class="<?php echo $mapClass['control-group'];?>">
		<label class="<?php echo $mapClass['control-label'];?>">
			<?php echo Text::_('OS_EMAIL')?>
		</label>
		<div class="<?php echo $mapClass['controls'];?> input-group">
			<input type="text"  class="<?php echo $mapClass['input-medium']; ?> validate[required,custom[email],ajax[ajaxEmailCall]]" value="<?php echo $email?>" size="20" name="order_email" id="order_email" />
		</div>
	</div>
	<?php
	if ($configClass['active_privacy'] && $configClass['show_privacy_in_registration_form'])
	{
		$activate_privacy = 1;
		if ($configClass['privacy_policy_article_id'] > 0)
		{
			$privacyArticleId = $configClass['privacy_policy_article_id'];

			if (Multilanguage::isEnabled())
			{
				$associations = Associations::getAssociations('com_content', '#__content', 'com_content.item', $privacyArticleId);
				$langCode     = Factory::getApplication()->getLanguage()->getTag();
				if (isset($associations[$langCode]))
				{
					$article = $associations[$langCode];
				}
			}

			if (!isset($article))
			{
				$query = $db->getQuery(true);
				$query->select('id, catid')
					->from('#__content')
					->where('id = ' . (int) $privacyArticleId);
				$db->setQuery($query);
				$article = $db->loadObject();
				$link = RouteHelper::getArticleRoute($article->id, $article->catid).'&tmpl=component&format=html';
			}
		}
		else
		{
			$link = '';
		}
		?>
		<div class="<?php echo $mapClass['row-fluid']; ?> privacyPolicy">
			<div class="<?php echo $mapClass['span3'];?> boldtext">
				<?php
				if ($link)
				{
					$extra = ' class="osmodal" ' ;
					?>
					<a href="<?php echo $link; ?>" <?php echo $extra;?> class="eb-colorbox-privacy-policy"><?php echo Text::_('OS_PRIVACY_POLICY');?></a>
					<?php
				}
				else
				{
					echo Text::_('OS_PRIVACY_POLICY');
				}
				?>
			</div>
			<div class="<?php echo $mapClass['span8'];?>">
				<input type="checkbox" name="agree_privacy_policy" id="agree_privacy_policy" value="1" data-errormessage="<?php echo Text::_('OS_AGREE_PRIVACY_POLICY_ERROR');?>" class="validate[required]" />
				<?php
				$agreePrivacyPolicyMessage = Text::_('OS_AGREE_PRIVACY_POLICY_MESSAGE');

				if (strlen($agreePrivacyPolicyMessage))
				{
					?>
					<div class="eb-privacy-policy-message alert alert-info "><?php echo $agreePrivacyPolicyMessage;?></div>
					<?php
				}
				?>
			</div>
		</div>
		<?php
	}
	else
	{
		$activate_privacy = 0;
	}
	?>
	<div class="<?php echo $mapClass['control-group'];?>">
		<div class="<?php echo $mapClass['span12'];?>">
			<input type="submit" value="<?php echo Text::_('OS_REGISTER')?>" class="btn btn-primary" style="width:auto;" id="btn-register-submit"/>
			<?php
			$back_link = Route::_("index.php?option=com_osservicesbooking&task=default_layout&category_id=".$jinput->getInt('category_id',0)."&employee_id=".$jinput->getInt('employee_id',0)."&vid=".$jinput->getInt('vid',0)."&sid=".$jinput->getInt('sid',0)."&date_from=".$jinput->get('date_from','','string')."&date_to=".$jinput->get('date_to','','string')."&Itemid=".$jinput->getInt('Itemid'));
			?>
			<a href="<?php echo $back_link;?>" class="btn btn-secondary" style="width:auto;"> 
				<?php echo Text::_('OS_CLOSE');?>
			</a>
		</div>
	</div>
	<input type="hidden" name="active_privacy" id="active_privacy" value="<?php echo $activate_privacy;?>" />
	<input type="hidden" name="option" value="com_osservicesbooking" />
	<input type="hidden" name="task" value="form_register" />
	<input type="hidden" name="Itemid" value="<?php echo $jinput->getInt('Itemid',0)?>" />
	<input type="hidden" name="category_id" id="category_id" value="<?php echo $jinput->getInt('category_id',0)?>" />
	<input type="hidden" name="employee_id" id="employee_id" value="<?php echo $jinput->getInt('employee_id',0)?>" />
	<input type="hidden" name="sid" id="sid" value="<?php echo $jinput->getInt('sid',0)?>" />
	<input type="hidden" name="vid" id="vid" value="<?php echo $jinput->getInt('vid',0)?>" />
</form>
<script type="text/javascript">
 OSB.jQuery(function($){
	$(document).ready(function(){
		$("#osregisterForm").validationEngine('attach', {
			onValidationComplete: function(form, status){
				if (status == true) {
					form.on('submit', function(e) {
						e.preventDefault();
					});

					form.find('#btn-register-submit').prop('disabled', true);
					return true;
				}
				return false;
			}
		})
	})
});
</script>
