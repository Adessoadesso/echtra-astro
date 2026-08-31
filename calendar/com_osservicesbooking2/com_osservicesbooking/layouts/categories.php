<?php

use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;


if(isset($params) && $params->get('show_page_heading') == 1)
{
    if($params->get('page_heading') != "")
    {
        ?>
        <div class="osbpage-header">
            <h1>
                <?php echo $params->get('page_heading');?>
            </h1>
        </div>
        <?php
    }
    else
    {
        ?>
        <div class="osbpage-header">
            <h1>
                <?php echo Text::_('OS_LIST_ALL_CATEGORIES');?>
            </h1>
        </div>
        <?php
    }
}
if($introtext != "")
{
	?>
	<div class="<?php echo $mapClass['row-fluid'];?>" id="categoriesListingintrotext">
		<div class="<?php echo $mapClass['span12'];?>">
			<?php
			echo $introtext;
			?>
		</div>
	</div>
	<?php
}
if(count($categories) > 0)
{
	?>
	<div class="<?php echo $mapClass['row-fluid'];?>" id="categoriesListing">
		<div class="<?php echo $mapClass['span12'];?>">
			<div class="view-toggle">
				<button id="gridViewBtn" class="btn btn-primary">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-grid-3x3-gap-fill" viewBox="0 0 16 16">
					  <path d="M1 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zM1 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zM1 12a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1z"/>
					</svg>
				</button>
				<button id="listViewBtn" class="btn btn-primary">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
					  <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
					</svg>
				</button>
			</div>
			<div id="categories" class="grid-view">
				<?php
			
				foreach ($categories as $category)
				{
					?>
					<div class="service-item">
						<a href="<?php echo $category->link; ?>" title="<?php echo Text::_('OS_CATEGORY_DETAILS');?>">
							<?php
							if($category->category_photo != "")
							{
								?>
								<img src="<?php echo Uri::root()?>images/osservicesbooking/category/<?php echo $category->category_photo?>" alt="<?php echo OSBHelper::getLanguageFieldValue($category,'category_name'); ?>" />
								<?php
							}else{
								?>
								<img src="<?php echo Uri::root()?>components/com_osservicesbooking/asset/images/no_image_available.png" alt="<?php echo OSBHelper::getLanguageFieldValue($category,'category_name'); ?>" />
								<?php
							}
							?>
						</a>
						<div class="service-content">
							<h3>
								<a href="<?php echo $category->link; ?>" title="<?php echo Text::_('OS_CATEGORY_DETAILS');?>">
									<?php
									echo OSBHelper::getLanguageFieldValue($category,'category_name');
									?>
								</a>
							</h3>
						
							
							<?php
							if($category->show_desc == 1)
							{
								?>
								<p>
									<?php HelperOSappscheduleCommon::showDescription(strip_tags(OSBHelper::getLanguageFieldValue($category,'category_description')));?>
								</p>
							<?php
							}
							?>
						</div>
					</div>
					<?php
				}
			?>
			</div>
		</div>
	</div>
<?php
}
else
{
    ?>
    <div class="<?php echo $mapClass['row-fluid'];?>">
        <div class="<?php echo $mapClass['span12'];?>" style="text-align:center;padding:10px;">
            <strong>
                <?php
                echo Text::_('OS_NO_CATEGORIES');
                ?>
            </strong>
        </div>
    </div>
    <?php
}
?>

<script>
// Function to handle window resize and toggle between views
function handleResize() {
    const servicesContainer = document.getElementById('categories');
    const windowWidth = window.innerWidth;

    // Automatically switch to Grid View if the window width is smaller than 768px (mobile)
    if (windowWidth <= 768) {
        if (servicesContainer.classList.contains('list-view')) {
            servicesContainer.classList.remove('list-view');
            servicesContainer.classList.add('grid-view');
        }
    } else {
        // Switch to Grid View if window width is greater than 768px (desktop)
        if (!servicesContainer.classList.contains('grid-view')) {
            servicesContainer.classList.add('grid-view');
            servicesContainer.classList.remove('list-view');
        }
    }
}

// Initial call to set view based on current window size (ensuring Grid View is default)
window.addEventListener('load', function() {
    // Set Grid View as default when the page loads
    const servicesContainer = document.getElementById('categories');
    servicesContainer.classList.add('grid-view');
    servicesContainer.classList.remove('list-view');
});

// Listen for window resize events
window.addEventListener('resize', handleResize);

// Button click event handlers for manually switching views
document.getElementById('gridViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('categories');
    servicesContainer.classList.remove('list-view');
    servicesContainer.classList.add('grid-view');
});

document.getElementById('listViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('categories');
    servicesContainer.classList.remove('grid-view');
    servicesContainer.classList.add('list-view');
});

</script>
