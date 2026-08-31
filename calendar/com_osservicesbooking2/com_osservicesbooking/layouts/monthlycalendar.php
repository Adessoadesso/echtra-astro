<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\File;
use Joomla\Filesystem\Folder;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Filesystem\Path;

?>
<div class="<?php echo $mapClass['row-fluid']?>">
	<div class="<?php echo $mapClass['span12']?>">
		<div class="overlay" id="overlay"></div>
		<div class="calendar-popup" id="monthly-calendar-popup">
			<div id="popupHeading"></div>
			<form id="eventForm">
				<input type="hidden" id="selectedDate">
				<input type="text" id="name" placeholder="<?php echo Text::_('OS_NAME');?>" required>
				<input type="email" id="email" placeholder="<?php echo Text::_('OS_EMAIL');?>" required>
				<input type="tel" id="phone" placeholder="<?php echo Text::_('OS_PHONE');?>" required>
				<?php
				echo HTMLHelper::_('select.genericlist',$lists['sidOptions'],'request_sid','class="form-select" ','value','text');
				?>
				<?php
				echo HTMLHelper::_('select.genericlist',$lists['vidOptions'],'request_vid','class="form-select" style="display:none !important;"','value','text');
				?>
				<div class="time-fields">
					<input type="time" id="startTime" required>
					<input type="time" id="endTime" required>
				</div>
				<textarea id="message" placeholder="<?php echo Text::_('OS_NOTES');?>" rows="3"></textarea>
				<div class="button-container">
					<button type="submit"><?php echo Text::_('OS_SEND');?></button>
					<button type="button" id="closePopup"><?php echo Text::_('OS_CLOSE');?></button>
				</div>
			</form>
			<div id="responseMessage"></div>
		</div>

		<?php
		if (is_object($menu))
		{
			$params = $menu->getParams();
			if(isset($params) && $params->get('show_page_heading') == 1)
			{
				if($params->get('page_heading') != "")
				{
					?>
					<div class="osb-header">
						<div class="title">
							<?php echo $params->get('page_heading');?>
						</div>
					</div>
					<?php
				}
			}
		}
		?>
		
		<div id="monthly-calendar">
			<div class="monthly-header">
				<div class="monthly-buttons">
					<button id="prev"><?php echo Text::_('OS_PREVIOUS');?></button>
					<button id="next"><?php echo Text::_('OS_NEXT');?></button>
					<button id="toggleView"></button>
				</div>
				<h2 id="monthYear"></h2>
			</div>
			<div class="form-filter">
				<?php echo $lists['sid'];?>
				<?php echo $lists['emp'];?>
				<button id="submitFilter"><?php echo Text::_('OS_FILTER');?></button>
			</div>
			<div class="monthly-days" id="daysContainer"></div>
		</div>

		<script>
			let sidValue = 0;
			let eidValue = 0;
			const monthYearDisplay = document.getElementById('monthYear');
			const daysContainer = document.getElementById('daysContainer');
			const prevButton = document.getElementById('prev');
			const nextButton = document.getElementById('next');
			const sid = document.getElementById('sid');
			if(sid != null)
			{
				sidValue = sid.value;
			}
			const eid = document.getElementById('eid');
			if(eid != null)
			{
				eidValue = eid.value;
			}
			const submitFilter = document.getElementById('submitFilter');
			const toggleViewButton = document.getElementById('toggleView');
			const popup = document.getElementById('monthly-calendar-popup');
			const overlay = document.getElementById('overlay');
			const eventForm = document.getElementById('eventForm');
			const responseMessage = document.getElementById('responseMessage');
			const closePopup = document.getElementById('closePopup');

			let currentDate = new Date();
			let coredate	= new Date();	
			let isWeekView = false;
			let selectedCategory = '';
			let isLoading = false;
			const joomlaTimezone = "<?php echo Factory::getApplication()->get('offset'); ?>";
			function fetchTasks(date, sidValue, eidValue) {
				return new Promise((resolve) => {
					const timezoneOffset = date.getTimezoneOffset();
					const localDate = new Date(date.getTime() - timezoneOffset * 60 * 1000);
					const formattedDate = localDate.toISOString().split('T')[0];
					console.log(formattedDate);
					const url = `<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=calendar_getdateappointments&tmpl=component&nohtml=1&date=${formattedDate}&sid=${sidValue}&eid=${eidValue}`;
					fetch(url)
						.then(response => response.json())
						.then(data => resolve(data))
						.catch(error => {
							console.error('Error fetching tasks:', error);
							resolve([]);
						});
				});
			}

			function getCurrentFilterValues() {
				const sidElement = document.getElementById('sid');
				const eidElement = document.getElementById('eid');
				
				return {
					sid: sidElement ? sidElement.value : 0,
					eid: eidElement ? eidElement.value : 0
				};
			}

			async function renderCalendar() {
				if (isLoading) return;
				isLoading = true;

				prevButton.disabled = true;
				nextButton.disabled = true;
				toggleViewButton.disabled = true;

				daysContainer.innerHTML = '';
				const month = currentDate.getMonth();
				const year = currentDate.getFullYear();
				monthYearDisplay.innerText = isWeekView ? `<?php echo Text::_('OS_WEEK');?> ${getWeekNumber(currentDate)} (${currentDate.getFullYear()})` : `${month + 1}/${year}`;
				toggleViewButton.innerText = isWeekView ? '<?php echo Text::_("OS_MONTHLY_CALENDAR")?>' : '<?php echo Text::_("OS_WEEKLY_CALENDAR")?>';

				if (isWeekView) {
					await renderWeek();
				} else {
					await renderMonth();
				}

				prevButton.disabled = false;
				nextButton.disabled = false;
				toggleViewButton.disabled = false;

				isLoading = false;
			}

			async function renderMonth() {
				const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1); 
				const lastDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0).getDate();

				// Lấy chỉ số của ngày đầu tiên trong tuần
				const firstDayOfWeek = firstDay.getDay();

				// Thêm các ô trống trước ngày đầu tiên của tháng
				for (let i = 0; i < firstDayOfWeek; i++) {
					daysContainer.innerHTML += '<div class="monthly-day"></div>';
				}

				// Lấy giá trị filter hiện tại
				const filterValues = getCurrentFilterValues();

				// Hiển thị từng ngày trong tháng
				for (let date = 1; date <= lastDate; date++) {
					const dayDiv = document.createElement('div');
					dayDiv.className = 'monthly-day';
					const tasks = await fetchTasks(new Date(currentDate.getFullYear(), currentDate.getMonth(), date), filterValues.sid, filterValues.eid);
					
					dayDiv.innerHTML = `<strong>${date}</strong><br/>`;
					tasks.forEach(task => {
						dayDiv.innerHTML += `
							<div class="task">
								<h3 class="task-title">${task.title}</h3>
								<p class="task-time">${task.time}</p>
								<p class="task-description">${task.description}</p>
							</div>
						`;
					});

					// Thêm dấu + để mở popup
					const addButton = document.createElement('button');
					addButton.className = 'add-event';
					addButton.innerHTML = '+';
					addButton.onclick = () => openPopup(new Date(currentDate.getFullYear(), currentDate.getMonth(), date));
					dayDiv.appendChild(addButton);
					
					daysContainer.appendChild(dayDiv);
				}
			}

			async function renderWeek() {
				const startOfWeek = currentDate.getDate() - currentDate.getDay();
				
				// Lấy giá trị filter hiện tại
				const filterValues = getCurrentFilterValues();
				
				for (let i = 0; i < 7; i++) {
					const date = new Date(currentDate.setDate(startOfWeek + i));
					const dayDiv = document.createElement('div');
					dayDiv.className = 'monthly-day';
					const tasks = await fetchTasks(date, filterValues.sid, filterValues.eid);
					
					const month = date.toLocaleString('<?php echo Factory::getApplication()->getLanguage()->getTag(); ?>', { month: 'long' });
					dayDiv.innerHTML = `<strong>${date.getDate()}/${month}</strong> (${date.toLocaleString('<?php echo Factory::getApplication()->getLanguage()->getTag(); ?>', { weekday: 'long' })})<br/>`;
					tasks.forEach(task => {
						dayDiv.innerHTML += `
							<div class="task">
								<h3 class="task-title">${task.title}</h3>
								<p class="task-time">${task.time}</p>
								<p class="task-description">${task.description}</p>
							</div>
						`;
					});

					// Thêm dấu + để mở popup
					const addButton = document.createElement('button');
					addButton.className = 'add-event';
					addButton.innerHTML = '+';
					addButton.onclick = () => openPopup(date);
					dayDiv.appendChild(addButton);
					
					daysContainer.appendChild(dayDiv);
				}
			}

			function openPopup(date) {
				overlay.style.display = 'block';
				popup.style.display = 'block';
				const timezoneOffset = date.getTimezoneOffset();
				const localDate = new Date(date.getTime() - timezoneOffset * 60 * 1000);
				const formattedDate = localDate.toLocaleDateString('en-US');
				document.getElementById('selectedDate').value = localDate.toISOString().split('T')[0];
				// Reset form fields
				const popupHeading = document.getElementById('popupHeading'); 
				popupHeading.innerText = `<?php echo Text::_('OS_YOU_ARE_SIGNING_UP_FOR_A_SCHEDULE_ON');?> ${formattedDate}. <?php echo Text::_('OS_ENTER_INFORMATION');?>`;
				eventForm.reset();
				responseMessage.innerText = '';
				document.getElementById('startTime').value = '';
				document.getElementById('endTime').value = '';
			}

			closePopup.onclick = () => {
				overlay.style.display = 'none';
				popup.style.display = 'none';
			};

			overlay.onclick = () => {
				overlay.style.display = 'none';
				popup.style.display = 'none';
			};

			eventForm.onsubmit = async (event) => {
				event.preventDefault();
				const formData = {
					name: document.getElementById('name').value,
					email: document.getElementById('email').value,
					phone: document.getElementById('phone').value,
					sid: document.getElementById('request_sid').value,
					vid: document.getElementById('request_vid').value,
					startTime: document.getElementById('startTime').value,
					endTime: document.getElementById('endTime').value,
					message: document.getElementById('message').value,
					date: document.getElementById('selectedDate').value
				};

				const response = await fetch('<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=calendar_sendrequest&tmpl=component&nohtml=1', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json'
					},
					body: JSON.stringify(formData)
				});

				if (response.ok) {
					responseMessage.innerText = '<?php echo Text::_("OS_APPOINTMENT_INFORMATION_HAS_BEEN_SENT");?>';
					eventForm.reset();
				} else {
					responseMessage.innerText = '<?php echo Text::_("OS_AN_ERROR_OCCURRED_WHILE_SENDING_EMAIL")?>';
				}
			};

			function getWeekNumber(date) {
				const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
				const pastDaysOfYear = (date - firstDayOfYear) / 86400000;
				return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
			}

			prevButton.addEventListener('click', async () => {
				if (isWeekView) {
					currentDate.setDate(currentDate.getDate() - 7);
				} else {
					currentDate.setMonth(currentDate.getMonth() - 1);
				}
				await renderCalendar();
			});

			nextButton.addEventListener('click', async () => {
				if (isWeekView) {
					currentDate.setDate(currentDate.getDate() + 7);
				} else {
					currentDate.setMonth(currentDate.getMonth() + 1);
				}
				await renderCalendar();
			});

			toggleViewButton.addEventListener('click', async () => {
				isWeekView = !isWeekView;
				if (isWeekView) {
					const firstDayOfMonth	= new Date(coredate.getFullYear(), coredate.getMonth(), 1);
					const currentDay		= coredate.getDate();
					const dayOfWeek			= coredate.getDay();
					const startOfWeek = currentDay - dayOfWeek;
					currentDate.setDate(startOfWeek);
					currentDate.setMonth(coredate.getMonth());
					currentDate.setYear(coredate.getFullYear());
				}
				await renderCalendar();
			});

			submitFilter.addEventListener('click', async () => {
				// Cập nhật giá trị global để sử dụng trong các function khác
				const filterValues = getCurrentFilterValues();
				sidValue = filterValues.sid;
				eidValue = filterValues.eid;
				
				console.log('Filter values:', { sid: sidValue, eid: eidValue });
				
				// Render lại calendar với giá trị filter mới
				await renderCalendar(); 
			});

			renderCalendar();

			document.getElementById("request_sid").addEventListener("change", function () {
			let sid = this.value;
			let dropdown2 = document.getElementById("request_vid");

			if (sid > 0) {
				fetch("<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=calendar_getvenueservice&tmpl=component&nohtml=1", {
					method: "POST",
					headers: {
						"Content-Type": "application/x-www-form-urlencoded",
					},
					body: "sid=" + sid,
				})
					.then((response) => response.json())
					.then((data) => {
						dropdown2.innerHTML = '<option value="0"><?php echo Text::_("OS_SELECT_VENUE") ?></option>';

						if (data.length > 0) {
							data.forEach((item) => {
								let option = document.createElement("option");
								option.value = item.id;
								option.textContent = item.name;
								dropdown2.appendChild(option);
							});

							dropdown2.style.display = "block"; 
						} else {
							dropdown2.style.display = "none"; 
						}
					})
					.catch((error) => {
						console.error("Error:", error);
						dropdown2.style.display = "none"; 
					});
			} else {
				dropdown2.style.display = "none"; 
			}
		});

		</script>
	</div>
</div>
