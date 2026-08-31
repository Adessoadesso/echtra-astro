<?php
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;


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
                <?php echo Text::_('OS_LIST_ALL_VENUES');?>
            </h1>
        </div>
        <?php
    }
}
if(count($venues) > 0)
{
	?>
	<div class="<?php echo $mapClass['row-fluid'];?>" id="venuesListing">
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

			<div id="venues" class="grid-view">
			<?php
			foreach ($venues as $venue)
			{
				if($venue->venue_name != "")
				{
					$venue_name = $venue->venue_name;
				}
				else
				{
					$venue_name = OSBHelper::getLanguageFieldValue($venue,'address');
				}
				?>
				<div class="service-item">
					<?php
					if($venue->image != "")
					{
						?>
						<img src="<?php echo Uri::root()?>images/osservicesbooking/venue/<?php echo $venue->image?>" alt="<?php echo $venue_name; ?>" />
						<?php
					}
					else
					{
						?>
						<img src="<?php echo Uri::root()?>components/com_osservicesbooking/asset/images/no_image_available.png" alt="<?php echo $venue_name; ?>"/>
						<?php
					}
					?>
                    <div class="service-content">
						<h3>
							<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_layout&vid='.$venue->id.'&Itemid='.Factory::getApplication()->input->getInt('Itemid'))?>" title="<?php echo Text::_('OS_VENUE_DETAILS');?>">
								<?php
								echo $venue_name;
								?>
							</a>
							<?php
							if(($venue->lat_add != "") && ($venue->long_add != ""))
							{
								?>
								<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=default_showmap&vid=<?php echo $venue->id?>&tmpl=component" class="osmodal" rel="{handler: 'iframe', size: {x: 600, y: 400}}" title="<?php echo Text::_('OS_VENUE_MAP');?>">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
									  <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
									</svg>
								</a>
								<?php
							}
							?>
						</h3>
                                        
                        <p>
							<?php
							if($venue->venue_name != "")
							{
								echo OSBHelper::getLanguageFieldValue($venue,'address').", ";
							}
							?>
							<?php
							if($venue->city != "")
							{
								echo OSBHelper::getLanguageFieldValue($venue,'city').", ";
							}
							if($venue->state != "")
							{
								echo OSBHelper::getLanguageFieldValue($venue,'state').", ";
							}
							if($venue->country != "")
							{
								echo $venue->country;
							}
							?></i>
						</span>
						<div class="clearfix"></div>
						<span>
							<?php
							if($venue->contact_name != "")
							{
								echo Text::_('OS_CONTACT_NAME').": ".$venue->contact_name;
							}
							?>
							<BR />
							<?php
							if($venue->contact_phone != "")
							{
								echo Text::_('OS_CONTACT_PHONE').": ".$venue->contact_phone;
							}
							?>
							<BR />
							<?php
							if($venue->contact_email != "")
							{
								echo Text::_('OS_CONTACT_EMAIL').": <a href='mailto:".$venue->contact_email."'>".$venue->contact_email."</a>";
							}
							?>
								</span>
						<div class="clearfix"></div>
						<span>
							<?php echo Text::_('OS_SERVICES')?>: <?php echo $venue->services; ?>
						</span>
                    </p>
                </div>
			</div>
        <?php
    }
}
else
{
    ?>
    <div class="<?php echo $mapClass['row-fluid'];?>">
        <div class="<?php echo $mapClass['span12'];?>" style="text-align:center;padding:10px;">
            <strong>
                <?php
                echo Text::_('OS_NO_VENUES');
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
    const servicesContainer = document.getElementById('venues');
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
    const servicesContainer = document.getElementById('venues');
    servicesContainer.classList.add('grid-view');
    servicesContainer.classList.remove('list-view');
});

// Listen for window resize events
window.addEventListener('resize', handleResize);

// Button click event handlers for manually switching views
document.getElementById('gridViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('venues');
    servicesContainer.classList.remove('list-view');
    servicesContainer.classList.add('grid-view');
});

document.getElementById('listViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('venues');
    servicesContainer.classList.remove('grid-view');
    servicesContainer.classList.add('list-view');
});

</script>
