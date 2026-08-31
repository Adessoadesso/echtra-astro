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
						$salutation = $order->order_salutation;
						if($salutation != "")
						{
							echo Text::_($salutation)." ";
						}
						if($order->order_first_name != "")
						{
							echo $order->order_first_name." ";
						}
						echo $order->order_name;
						?>
					</strong>
					<?php
					$breakLine++;		
					?>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
					<label>
						<?php echo Text::_('OS_EMAIL')?>: 
					</label>
					<strong>
						<a href="mailto:<?php echo $order->order_email;?>" target="_blank">
							<?php
							echo $order->order_email;
							?>
						</a>
					</strong>
				</div>
				<?php
				$breakLine++;
				OSBHelper::generateBreakDiv($breakLine);	
				
				$phone = $order->order_phone;
				if($configClass['value_sch_include_phone'] && $phone != "")
				{	
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_PHONE')?>: 
						</label>
						<strong>
							<?php
							if($order->dial_code != "")
							{
								echo $order->dial_code."-";
							}
							echo $order->order_phone;
							?>
						</strong>
						<?php
								
						?>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				}
				$address = $order->order_address;
				if($configClass['value_sch_include_address'] && $address != "")
				{
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_ADDRESS')?>:
						</label>
						<strong>
							<?php
							echo $address;
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				}
				$zip = $order->order_zip;
				if($configClass['value_sch_include_zip'] && $zip != "")
				{
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_ZIP')?>:
						</label>
						<strong>
							<?php
							echo $zip;
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				}
				$city = $order->order_city;
				if($configClass['value_sch_include_city'] && $city != "")
				{
					
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_CITY')?>:
						</label>
						<strong>
							<?php
							echo $city;
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				}
				
				$state = $order->order_state;
				if($configClass['value_sch_include_state'] && $state != "")
				{
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_STATE')?>:
						</label>
						<strong>
							<?php
							echo $state;
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				
				}
				$country = $order->order_country;
				if($configClass['value_sch_include_country'] && $country != "")
				{
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label>
							<?php echo Text::_('OS_COUNTRY')?>:
						</label>
						<strong>
							<?php
							echo $country;
							?>
						</strong>
					</div>
					<?php
					$breakLine++;
					OSBHelper::generateBreakDiv($breakLine);
				}
				?>
			</div>
		</div>
		<?php
		$show_other_info = 0;
		if(count($fields) > 0)
		{
			foreach($fields as $field)
			{
				if($field->field_type != 5 && OSBHelper::orderFieldData($field, $order->id) != "")
				{
					$show_other_info = 1;
				}
			}
			if($show_other_info == 1)
			{
			?>
				<div class="order-section">
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> headingline">
							<?php echo Text::_('OS_OTHER_INFORMATION');?>
						</div>
					</div>
					<div class="bottomline">
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					<?php
					$breakLine = 0;
					for($i=0;$i<count($fields);$i++)
					{

						$field = $fields[$i];
						if($field->field_type != 5 && OSBHelper::orderFieldData($field, $order->id) != "")
						{
						?>
							<div class="<?php echo $mapClass['span6'];?>">
								<label><?php echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);?></label>
								<strong>
									<?php
									echo OSBHelper::orderFieldData($field, $order->id);
									?>
								</strong>
							</div>
							<?php
							$breakLine++;
							OSBHelper::generateBreakDiv($breakLine);
						}
					}
				?>
				</div>
				<?php 
			}
		}
		if($configClass['disable_payments'] == 1 && (float) $order->order_total > 0)
		{
			$breakLine = 0;
			?>
			<div class="order-section">
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?> headingline">
						<?php echo Text::_('OS_PAYMENT');?>
					</div>
				</div>
				<div class="bottomline">
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					<div class="<?php echo $mapClass['span6'];?>">
						<label><?php echo Text::_('OS_PRICE')?>(<?php echo $configClass['currency_format'];?>)</label>
						<strong>
							<?php
							echo OSBHelper::showMoney($order->order_total,0);
							?>
						</strong>
					</div>
					<?php
					if($configClass['enable_tax']==1 && $configClass['tax_payment'] > 0)
					{
						?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo Text::_('OS_TAX')?>(<?php echo $configClass['currency_format'];?>)</label>
							<strong>
								<?php
								echo OSBHelper::showMoney($order->order_tax,0);
								?>
							</strong>
							(<?php echo $configClass['tax_payment']?>%)
						</div>
						<?php
					}
					?>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					<?php
					if($order->coupon_id > 0)
					{	
					?>
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo Text::_('OS_PRICE')?>(<?php echo $configClass['currency_format'];?>)</label>
							<strong>
								<?php
								echo OSBHelper::showMoney($order->order_total,0);
								?>
								
							</strong>
						</div>
					<?php
					}
					
					?>
					<div class="<?php echo $mapClass['span6'];?>">
						<label><?php echo Text::_('OS_TOTAL')?>(<?php echo $configClass['currency_format'];?>)</label>
						<strong>
							<?php
							echo OSBHelper::showMoney($order->order_final_cost,0);
							?>
						</strong>
					</div>
					<?php
					?>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
					
						<div class="<?php echo $mapClass['span6'];?>">
							<label><?php echo Text::_('OS_PAID_AMOUNT')?>(<?php echo $configClass['currency_format'];?>)</label>
							<strong>
								<?php
								$paidAmount = 0;
								if($order->order_payment == "os_offline")
								{
									if($order->deposit_paid == 1)
									{
										$paidAmount = (float)$order->order_upfront;
										$paymentFee = (float)$order->payment_fee;
										$paidAmount = $paidAmount - $paymentFee;
									}
								}
								elseif($order->deposit_paid == 1)
								{
									$paidAmount = (float)$order->order_upfront;
									$paymentFee = (float)$order->payment_fee;
									$paidAmount = $paidAmount - $paymentFee;
								}

								if($order->make_remain_payment == 1)
								{
									$paidAmount += $order->remain_payment_amount;
								}
								echo OSBHelper::showMoney($paidAmount,0);
								if(OSBHelper::allowRemainPayment($order->id))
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
