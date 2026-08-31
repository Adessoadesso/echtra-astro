<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

?>
<?php if($show_success == 1): ?>
<div class="booking-complete-container">
	<div class="booking-success-icon">
		<svg width="60" height="60" fill="none"><circle cx="30" cy="30" r="30" fill="#4BB543"/><path d="M18 31l8 8 16-16" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</div>
	<h2><?php echo Text::_('OS_BOOKING_SUCCESSFULLY');?></h2>
	<p class="booking-complete-message">
		<?php echo Text::_('OS_YOUR_APPOINTMENTS_HAVE_BEEN_BOOKED_SUCCESSFULLY'); ?><br>
		<?php if($order->send_email == 1): ?>
			<?php echo Text::_('OS_CONFIRMATION_EMAIL_HAS_BEEN_SENT'); ?> <b><?php echo $order->order_email;?></b>.
		<?php endif;?>
		<?php if($order->order_payment == 'os_offline' && $order->deposit_paid == 0):?>
			<?php echo sprintf(Text::_('OS_OFFLINE_MESSAGE'), "<b>".$payment."</b>"); ?>
		<?php endif;?>
	</p>

	<div class="appointments-container">
	<?php foreach ($grouped as $service): ?>
		<div class="service-group">
			<div class="service-header-order-details">
				<?php if ($service['service_photo']): 
					
					$service_photo = Uri::root() .'images/osservicesbooking/services/'. $service['service_photo'];
				?>
					<img src="<?php echo $service_photo; ?>" alt="" style="height:32px;width:32px;border-radius:6px;margin-right:8px;">
				<?php endif; ?>
				<span><?php echo htmlspecialchars($service['service_name']); ?></span>
				<span class="count"><?php echo count($service['appointments']); ?></span>
			</div>
			<div class="appointment-cards-list">
				<?php foreach ($service['appointments'] as $item): ?>
					<div class="appointment-card">
						<div><strong><?php echo Text::_('OS_EMPLOYEE');?>:</strong> <?php echo htmlspecialchars($item->employee_name); ?></div>
						<?php if($service['vid'] > 0):?>
						<div><strong><?php echo Text::_('OS_VENUE');?>:</strong> <?php echo htmlspecialchars($item->venue_name); ?><?php if ($item->address) echo ', ' . htmlspecialchars($item->address); ?></div>
						<?php endif; ?>
						<div><strong><?php echo Text::_('OS_DATE_TIME');?>:</strong>
							<?php
							date_default_timezone_set($offset);
							$date = date($configClass['date_format'], $item->start_time);
							$start = date($configClass['time_format'], $item->start_time);
							$end = date($configClass['time_format'], $item->end_time);
							echo htmlspecialchars($date . " $start - $end");
							?>
						</div>
						<?php
						if($service['service_time_type'] == 1)
						{
							?>
							<div><strong><?php echo Text::_('OS_SLOTS');?>:</strong> <?php echo (int)$item->nslots; ?></div>
							<?php
						}
						?>
						
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>
	</div>

	<div class="booking-actions">
		<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id=<?php echo $order->id?>&ref=<?php echo md5($order->id);?>&Itemid=<?php echo $itemid;?>" class="btn btn-outline-primary"><?php echo Text::_('OS_VIEW_BOOKING_DETAILS');?></a>
		<a href="<?php echo Uri::root()?>" class="btn btn-primary"><?php echo Text::_('OS_BACK_TO_HOME');?></a>
	</div>
</div>
<?php endif; ?>

<div class="order-details-container">
	<div class="order-header">
		<h2>
			<?php echo Text::_('OS_ORDER');?> #<?php echo $order->id?>
		</h2>
		<span class="order-date"><?php echo Text::_('OS_CREATED_ON'); ?>: <?php echo date($configClass['date_format'], strtotime($order->order_date)); ?></span>
	</div>

	<!-- ADD PAYMENT BUTTON HERE -->
	<?php if($order->order_status == 'P' && $order->order_upfront > 0): ?>
		<div class="payment-action-section" style="background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 8px; text-align: center;">
			<h3 style="color: #28a745; margin-bottom: 15px;"><?php echo Text::_('OS_PAYMENT_REQUIRED'); ?></h3>
			<p style="margin-bottom: 20px; color: #6c757d;">
				<?php echo Text::_('OS_PAYMENT_AMOUNT'); ?>: 
				<strong><?php echo $configClass['currency_symbol'] . " " . number_format($order->order_upfront, 2, '.', ''); ?></strong>
			</p>
			<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=default_payment&order_id=<?php echo $order->id?>&Itemid=<?php echo $itemid;?>" 
			   class="btn btn-success btn-lg" style="padding: 12px 30px; font-size: 18px; font-weight: bold;">
				💳 <?php echo Text::_('OS_PAY_NOW_WITH_PAYPAL'); ?>
			</a>
			<p style="margin-top: 10px; font-size: 14px; color: #6c757d;">
				<?php echo Text::_('OS_SECURE_PAYMENT_VIA_PAYPAL'); ?>
			</p>
		</div>
	<?php endif; ?>

	<div class="<?php echo $mapClass['row-fluid']?> orderdetailsheader <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
		<div class="<?php echo $mapClass['span12']?>">
		<div class="order-section">
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?> headingline">
					<?php echo Text::_('OS_CUSTOMER_DETAILS1');?>
				</div>
			</div>
			<div class="bottomline">
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span6'];?>">
					<?php
					$breakLine = 0;
					?>
					<label>
						<?php echo Text::_('OS_NAME')?>: 
					</label>
					<strong>
						<?php
						if($order->order_salutation != "")
						{
							echo Text::_($order->order_salutation)." ";
						}
						if($order->order_first_name != "")
						{
							echo $order->order_first_name." ";
						}
						echo $order->order_name;
						?>
					</strong>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_EMAIL')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_email;
						?>
					</strong>
				</div>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_PHONE')?>: 
					</label>
					<strong>
						<?php
						if($order->dial_code != "")
						{
							$dial_code = $order->dial_code;
							if($dial_code != "")
							{
								echo "(".$dial_code.") ";
							}
						}
						echo $order->order_phone;
						?>
					</strong>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_COUNTRY')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_country;
						?>
					</strong>
				</div>
			</div>
			<?php
			if($order->order_address != "")
			{
			?>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_ADDRESS')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_address;
						?>
					</strong>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_CITY')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_city;
						?>
					</strong>
				</div>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_STATE')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_state;
						?>
					</strong>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_ZIP')?>: 
					</label>
					<strong>
						<?php
						echo $order->order_zip;
						?>
					</strong>
				</div>
			</div>
			<?php
			}
			?>
		</div>
		<?php
		if($order->order_upfront > 0)
		{
		?>
		<div class="order-section">
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?> headingline">
					<?php echo Text::_('OS_PAYMENT_DETAILS');?>
				</div>
			</div>
			<div class="bottomline">
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span6'];?>">
					<label><?php echo Text::_('OS_DEPOSIT')?>(<?php echo $configClass['currency_format'];?>)</label>
					<strong>
						<?php
						echo OSBHelper::showMoney($order->order_upfront,0);
						if($order->order_upfront < $order->order_final_cost)
						{
							echo " - <a href='".Uri::root()."index.php?option=com_osservicesbooking&task=form_remainpayment&id=".$order->id."&Itemid=".$jinput->getInt('Itemid',0)."' title='".Text::_('OS_MAKE_REMAIN_PAYMENT')."'>".Text::_('OS_MAKE_REMAIN_PAYMENT')."</a>";
						}
						?>
					</strong>
				</div>
				<?php
				if($order->payment_fee > 0)
				{
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label><?php echo Text::_('OS_PAYMENT_FEE')?>(<?php echo $configClass['currency_format'];?>)</label>
						<strong>
							<?php
							echo OSBHelper::showMoney($order->payment_fee,0);
							?>
						</strong>
					</div>
					<?php
				}
				?>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<?php
				if($order->order_upfront > 0)
				{
				?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label><?php echo Text::_('OS_PAYMENT')?></label>
						<strong>
							<?php
							if($order->order_payment != "")
							{
								echo Text::_(os_payments::loadPaymentMethod($order->order_payment)->title);
							}
							else
							{
								echo "N/A";
							}
							?>
						</strong>
					</div>
				<?php
				}
				?>
			</div>
		</div>
		<?php
		}

		if($order->order_notes != "")
		{
		?>
		<div class="order-section">
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?> headingline">
					<?php echo Text::_('OS_CUSTOMER_NOTES');?>
				</div>
			</div>
			<div class="bottomline">
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
				<div class="<?php echo $mapClass['span12'];?>">
					<div class="order-details--notes">
						<?php
						echo $order->order_notes;
						?>
					</div>
				</div>
			</div>
		</div>
		<?php 
		}
		?>
	</div>
		
	<div class="<?php echo $mapClass['row-fluid'];?>">
		<div class="<?php echo $mapClass['span12'];?> headingline">
			<?php echo Text::_('OS_BOOKED_ITEMS');?>
		</div>
		<div class="bottomline">
		</div>
		<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
			<input type="hidden" name="oid" id="oid" value="<?php echo $order->id;?>" />
			<div id="order<?php echo $order->id;?>">
				<?php
				echo $services;
				?>
			</div>
		</div>
	</div>

	<div class="order-actions">
		<?php if (OSBHelper::allowCancelOrder($order->id)) {
			$cancellink = Uri::root() . "index.php?option=com_osservicesbooking&task=default_cancelorder&id=" . $order->id . "&ref=" . md5($order->id)."&Itemid=".$itemid;	
		?>
			<a href="<?php echo $cancellink; ?>" class="btn btn-danger"><?php echo Text::_('OS_CANCEL_BOOKING');?></a>
		<?php
		}
		?>
		<a href="<?php echo Uri::root();?>" class="btn btn-outline-primary"><?php echo Text::_('OS_BACK_TO_HOME');?></a>
	</div>
</div>
