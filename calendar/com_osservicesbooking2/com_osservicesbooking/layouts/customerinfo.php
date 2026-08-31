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
?>
<div class="customer-data-container">
	<h1><?php echo Text::_('OS_BOOKING_HISTORY_OF_CUSTOMER');?> <?php echo $user->name;?></h1>
	<div class="analysis">
		<p><strong><?php echo Text::_('OS_TOTAL_APPOINTMENTS'); ?>:</strong> <?= $totalAppointments ?></p>
		<p><strong><?php echo Text::_('OS_AVERAGE_APPOINTMENTS_PER_YEAR'); ?>:</strong> <?= round($averagePerYear, 2) ?></p>
		<p><strong><?php echo Text::_('OS_CUSTOMER_ANALYSIS'); ?>:</strong> <?= $customerAnalysis ?></p>
	</div>

	<div class="time-tree">
		<?php foreach ($treeData as $year => $months): ?>
			<div class="year">
				<h2><?= $year ?></h2>
				<?php foreach ($months as $month => $days): ?>
					<div class="month">
						<h3><?= $month ?></h3>
						<div class="day-cards">
							<?php foreach ($days as $day): ?>
								<div class="day-card">
									<div class="date-circle">
										<?= htmlspecialchars($day['day']) ?>
									</div>
									<div class="card-details">
										<p><strong><?= htmlspecialchars($day['service_name']) ?></strong></p>
										<p class="note"><?= htmlspecialchars($day['employee_note']) ?></p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
