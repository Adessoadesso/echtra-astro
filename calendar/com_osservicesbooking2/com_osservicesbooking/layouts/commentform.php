<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
?>
<form method="POST" action="<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=submitComment&tmpl=component" name="commentForm" id="commentForm">
    <div class="commentformdiv">
        <strong><?php echo sprintf(Text::_('OS_LEAVE_YOUR_COMMENT_HERE'),$service_name);?></strong>

        <div class="control-group">
            <label class="control-label">
                <span class="hasTip" title="<?php echo Text::_('OS_YOUR_NAME');?>">
                    <?php echo Text::_('OS_YOUR_NAME');?>
                </span>
            </label>
            <input type="text" name="name" id="name" value="<?php echo $user->name;?>" placeholder="<?php echo Text::_('OS_YOUR_NAME');?>" />
        </div>

        <div class="control-group">
            <label class="control-label">
                <span class="hasTip" title="<?php echo Text::_('OS_RATING');?>">
                    <?php echo Text::_('OS_RATING');?>
                </span>
            </label>
            <?php
                echo $lists['rating'];
            ?>
        </div>

        <div class="control-group">
            <label class="control-label">
                <span class="hasTip" title="<?php echo Text::_('OS_COMMENT_TITLE');?>">
                    <?php echo Text::_('OS_COMMENT_TITLE');?>
                </span>
            </label>
            <input type="text" name="comment_title" id="comment_title" placeholder="<?php echo Text::_('OS_COMMENT_TITLE');?>" />
        </div>

        <div class="control-group">
            <label class="control-label">
                <span class="hasTip" title="<?php echo Text::_('OS_COMMENT');?>">
                    <?php echo Text::_('OS_COMMENT');?>
                </span>
            </label>
            <textarea name="comment_content" id="comment_content" rows="4" style="resize:vertical;"></textarea>
        </div>

        <div class="form-buttons">
            <input type="button" value="<?php echo Text::_('OS_SUBMIT');?>" class="btn btn-primary" onClick="javascript:submitCommentForm();" />
            <input type="reset" value="<?php echo Text::_('OS_RESET');?>" class="btn btn-warning" />
        </div>

        <input type="hidden" name="option" id="option" value="com_osservicesbooking" />
        <input type="hidden" name="task"   id="task" value="default_submitcomment" />
        <input type="hidden" name="sid"    id="sid" value="<?php echo $sid;?>" />
        <input type="hidden" name="eid"    id="eid" value="<?php echo $eid;?>" />
    </div>
</form>
