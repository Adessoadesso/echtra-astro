<?php
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;


if(isset($params) && $params->get('show_page_heading') == 1)
{
    if($params->get('page_heading') != ""){
        ?>
        <div class="osbpage-header">
            <h1>
                <?php echo $params->get('page_heading');?>
            </h1>
        </div>
        <?php
    }else{
        ?>
        <div class="osbpage-header">
            <h1>
                <?php echo Text::_('OS_LIST_ALL_EMPLOYEES');?>
            </h1>
        </div>
        <?php
    }
}
if($introtext != "")
{
	?>
	<div class="<?php echo $mapClass['row-fluid'];?>" id="employeesListingintrotext">
		<div class="<?php echo $mapClass['span12'];?>">
			<?php
			echo $introtext;
			?>
		</div>
	</div>
	<?php
}
if(count($employees) > 0)
{
	?>
	<div class="<?php echo $mapClass['row-fluid'];?>" id="employeesListing">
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

			<div id="employees" class="grid-view">
				<?php
				
				foreach ($employees as $employee) 
				{
					if($employee->vid > 0)
					{
						$vid = "&vid=".$employee->vid;
					}
					else
					{
						$vid = "";
					}
					?>
					<div class="service-item">
						<a href="<?php echo Text::_('index.php?option=com_osservicesbooking&task=default_layout&employee_id=' . $employee->id.$vid.'&Itemid='.$jinput->getInt('Itemid'))?>" title="<?php echo Text::_('OS_DETAILS');?>">
							<?php
							if ($employee->employee_photo != "") 
							{
								?>
								<img  src="<?php echo Uri::root()?>images/osservicesbooking/employee/<?php echo $employee->employee_photo?>" alt="<?php echo $employee->employee_name; ?>"/>
								<?php
							} 
							else 
							{
								?>
								<img src="<?php echo Uri::root()?>components/com_osservicesbooking/asset/images/no_image_available.png" alt="<?php echo $employee->employee_name; ?>" />
								<?php
							}
							?>
						</a>
						<div class="service-content">
							<h3>
								<a href="<?php echo Text::_('index.php?option=com_osservicesbooking&task=default_layout&employee_id=' . $employee->id.$vid.'&Itemid='.$jinput->getInt('Itemid'))?>"
								   title="<?php echo Text::_('OS_DETAILS');?>">
									<?php
									echo $employee->employee_name;
									?>
								</a>
							</h3>
							<p>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-tag-fill" viewBox="0 0 16 16">
	<path d="M2 1a1 1 0 0 0-1 1v4.586a1 1 0 0 0 .293.707l7 7a1 1 0 0 0 1.414 0l4.586-4.586a1 1 0 0 0 0-1.414l-7-7A1 1 0 0 0 6.586 1H2zm4 3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
	</svg> <?php echo HelperOSappscheduleCommon::getServiceNames($employee->id); ?>
								<?php
								echo '<div class="clearfix"></div>';
								if($configClass['employee_phone_email'])
								{
									if ($employee->employee_phone != "") 
									{
										?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
				  <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
				</svg>
										<?php
										echo "&nbsp;".$employee->employee_phone;
										echo '<div class="clearfix"></div>';
									}
									if ($employee->employee_email != "") {
										?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
				  <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"/>
				</svg>
										<?php
										echo "&nbsp;<a href='mailto:" . $employee->employee_email . "'>" . $employee->employee_email . "</a>";
										echo '<div class="clearfix"></div>';
									}
								}
								if ($employee->employee_notes != "") 
								{
									echo nl2br($employee->employee_notes);
								}
								?>
							</p>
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
                echo Text::_('OS_NO_EMPLOYEES');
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
    const servicesContainer = document.getElementById('employees');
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
    const servicesContainer = document.getElementById('employees');
    servicesContainer.classList.add('grid-view');
    servicesContainer.classList.remove('list-view');
});

// Listen for window resize events
window.addEventListener('resize', handleResize);

// Button click event handlers for manually switching views
document.getElementById('gridViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('employees');
    servicesContainer.classList.remove('list-view');
    servicesContainer.classList.add('grid-view');
});

document.getElementById('listViewBtn').addEventListener('click', function() {
    const servicesContainer = document.getElementById('employees');
    servicesContainer.classList.remove('grid-view');
    servicesContainer.classList.add('list-view');
});

</script>
