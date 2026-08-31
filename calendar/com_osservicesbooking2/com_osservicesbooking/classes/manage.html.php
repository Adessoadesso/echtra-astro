<?php

/*------------------------------------------------------------------------
# manage.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Path;

class HTML_OSappscheduleManage
{
    static function listOrders($rows,$lists,$pageNav)
	{
		global $mainframe,$mapClass,$configClass,$jinput;
        $db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		?>
		<div class="<?php echo $mapClass['row-fluid'];?> manageorders">
			<div class="<?php echo $mapClass['span12'];?>">
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?>">
						<div class="osbpage-header">
							<h1><?php echo Text::_('OS_MANAGE_ORDERS');?></h1>
						</div>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?> pull-right alignright" style="margin-top:15px;">
						<a class="btn btn-success" title="<?php echo Text::_('OS_ADD_ORDER')?>" href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_editorder&Itemid=<?php echo $jinput->getInt('Itemid');?>"/>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
							  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
							  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
							</svg>
							<?php echo Text::_('OS_ADD_ORDER')?>
						</a>
						<a href="javascript:exportSelectedOrders();" class="btn btn-info" title="<?php echo Text::_('OS_EXPORT_SELECTED_ORDERS')?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-arrow-down" viewBox="0 0 16 16">
							  <path d="M8 5a.5.5 0 0 1 .5.5v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 1 1 .708-.708L7.5 9.293V5.5A.5.5 0 0 1 8 5z"/>
							  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
							</svg>
							<?php echo Text::_('OS_EXPORT_SELECTED_ORDERS')?>
						</a>
						
						<a href="javascript:javascript:exportCsv();" class="btn btn-info" title="<?php echo Text::_('OS_EXPORT_CSV')?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-arrow-down" viewBox="0 0 16 16">
							  <path d="M8 5a.5.5 0 0 1 .5.5v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 1 1 .708-.708L7.5 9.293V5.5A.5.5 0 0 1 8 5z"/>
							  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
							</svg>
							<?php echo Text::_('OS_EXPORT_CSV')?>
						</a>
						<?php
						if($configClass['disable_payments'] == 1)
						{
						?>
							<a href="javascript:exportInvoice();" class="btn btn-info" title="<?php echo Text::_('OS_EXPORT_INVOICE')?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-arrow-down" viewBox="0 0 16 16">
								  <path d="M8 5a.5.5 0 0 1 .5.5v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 1 1 .708-.708L7.5 9.293V5.5A.5.5 0 0 1 8 5z"/>
								  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
								</svg>
								<?php echo Text::_('OS_EXPORT_INVOICE')?>
							</a>
						<?php
						}	
						
						?>
						<a href="javascript:removeOrders();" class="btn btn-danger" title="<?php echo Text::_('OS_REMOVE_ORDER')?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
							  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
							  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
							</svg>
							<?php echo Text::_('OS_REMOVE_ORDER')?>
						</a>

						<?php
						if($configClass['disable_payments'] == 1)
						{
						?>
							<a href="javascript:sendPaymentRequest();" class="btn btn-warning" title="<?php echo Text::_('OS_SEND_REQUEST_PAYMENT')?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-coin" viewBox="0 0 16 16">
								  <path d="M5.5 9.511c.076.954.83 1.697 2.182 1.785V12h.6v-.709c1.4-.098 2.218-.846 2.218-1.932 0-.987-.626-1.496-1.745-1.76l-.473-.112V5.57c.6.068.982.396 1.074.85h1.052c-.076-.919-.864-1.638-2.126-1.716V4h-.6v.719c-1.195.117-2.01.836-2.01 1.853 0 .9.606 1.472 1.613 1.707l.397.098v2.034c-.615-.093-1.022-.43-1.114-.9H5.5zm2.177-2.166c-.59-.137-.91-.416-.91-.836 0-.47.345-.822.915-.925v1.76h-.005zm.692 1.193c.717.166 1.048.435 1.048.91 0 .542-.412.914-1.135.982V8.518l.087.02z"/>
								  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
								  <path d="M8 13.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0 .5A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/>
								</svg>
								<?php echo Text::_('OS_SEND_REQUEST_PAYMENT')?>
							</a>
						<?php
						}	
						?>
						
					</div>
				</div>
			</div>
		</div>
		<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&view=manageallorders&Itemid='.$jinput->getInt('Itemid',0));?>" name="adminForm" id="adminForm">
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?> pull-right">
					<strong><?php echo Text::_('OS_FILTER')?>:</strong>
					<div class="clearfix"></div>
					<?php
					$increase = 0;		
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span3'];?>">
							<input type="text" class="input-medium form-control" placeholder="<?php echo Text::_('OS_KEYWORD');?>" name="keyword" id="keyword" value="<?php echo OSBHelper::getStringValue('keyword','');?>" />
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							<?php echo $lists['filter_service']; ?>
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							<?php echo $lists['filter_employee']; ?>
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							<?php echo $lists['filter_status']; ?>
						</div>
					</div>
					<div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
						<div class="<?php echo $mapClass['span3'];?>">
							<?php echo HTMLHelper::_('calendar',$lists['filter_date_from'],'filter_date_from','filter_date_from','%Y-%m-%d',array('placeholder' => Text::_('OS_FROM'),'onchange' => '', 'class' => 'input-small'));?>
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							<?php echo HTMLHelper::_('calendar',$lists['filter_date_to'],'filter_date_to','filter_date_to','%Y-%m-%d',array('placeholder' => Text::_('OS_TO'),'', 'class' => 'input-small'))?>
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							 <?php echo $lists['filter_venue']; ?>
						</div>
						<div class="<?php echo $mapClass['span3'];?>">
							<button class="btn btn-primary hasTooltip" title="" type="button" onClick="javascript:submitFilterForm();" data-original-title="<?php echo Text::_('OS_SEARCH');?>">
								<i class="icon-search"></i> <?php echo Text::_('OS_SEARCH');?>
							</button>

							<button class="btn btn-primary hasTooltip" title="" type="button" onClick="javascript:resetForm();" data-original-title="<?php echo Text::_('OS_RESET');?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
								  <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
								  <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
								</svg>
								<?php echo Text::_('OS_RESET');?>
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?>">
					<?php 
					$optionArr = [];
					$statusArr = [Text::_('OS_PENDING'),Text::_('OS_COMPLETED'),Text::_('OS_CANCELED'),Text::_('OS_ATTENDED'),Text::_('OS_TIMEOUT'),Text::_('OS_DECLINED'),Text::_('OS_REFUNDED')];
					$statusVarriableCode = array('P','S','C','A','T','D','R');
					for($j=0;$j<count($statusArr);$j++){
						$optionArr[] = HTMLHelper::_('select.option',$statusVarriableCode[$j],$statusArr[$j]);				
					}
					if(count($rows) > 0)
					{
					?>
					<table class="adminlist table table-striped" width="100%" id="ordersTable">
						<thead>
							<tr>
								<th width="2%">
									<input type="checkbox" name="checkall-toggle" value="" title="<?php echo Text::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
								</th>
								<th width="3%">
									ID
								</th>
								<th width="15%">
									<?php echo Text::_('OS_CUSTOMER_DETAILS');?>
								</th>
								<th width="45%">
									<?php echo Text::_('OS_DETAILS');?>
								</th>
								<?php
								if($configClass['disable_payments'] == 1)
								{
								?>
									<th width="25%">
										<?php echo Text::_('OS_ORDER_PAYMENT');?>
									</th>
								<?php
								} 
								?>
                                <th width="7%">
                                </th>
							</tr>
						</thead>
						<?php
						if($configClass['disable_payments'] == 1)
						{
							$cols = 6;
						}
						else
						{
							$cols = 5;
						}
						?>
						<tfoot>
							<tr>
								<td width="100%" colspan="<?php echo $cols?>" style="text-align:center;">
									<div class="pagination-container">
										<?php echo $pageNav->getLimitBox(); ?>
										<?php
											echo $pageNav->getListFooter();
										?>
									</div>
								</td>
							</tr>
						</tfoot>
						<tbody>
						<?php
						$k = 0;

						for ($i=0, $n=count($rows); $i < $n; $i++) 
						{
							$row = $rows[$i];
							$checked 	= HTMLHelper::_('grid.id', $i, $row->id);
							$link 		= Route::_( 'index.php?option=com_osservicesbooking&task=default_orderDetailsForm&order_id='. $row->id.'&ref='.md5($row->id) .'&Itemid='.$jinput->getInt('Itemid',0));
							
							$query = "SELECT * 
								FROM #__app_sch_order_items 
								WHERE order_id = " . (int) $row->id . " 
								AND booking_date >= CURDATE() 
								ORDER BY start_time";
							$db->setQuery($query);
							$items = $db->loadObjectList();
							$servicesArr = [];

							$orderItemIds = [];
							for($j=0;$j<count($items);$j++)
							{

								$config = new JConfig();
								$offset = $config->offset;
								date_default_timezone_set($offset);


								$item = $items[$j];
								$orderItemIds[] = $item->id;
								$db->setQuery("Select * from #__app_sch_services where id = '$item->sid'");
								$s = $db->loadObject();
								$service_name = $s->service_name;
								$service_time_type = $s->service_time_type;
								
								$db->setQuery("Select id,employee_name from #__app_sch_employee where id = '$item->eid'");
								$employee_name = $db->loadObject();
								$employee_name = $employee_name->employee_name;
								$temp = $j + 1;

								$temp .= ". ".$service_name." [".OSBHelper::showDate($item->start_time)." ".date($configClass['time_format'],$item->start_time)." - ".OSBHelper::showDate($item->end_time)." ".date($configClass['time_format'],$item->end_time)."] ".Text::_('OS_EMPLOYEE').": ".$employee_name."";

								if($service_time_type == 1){
									$temp .= ". ".Text::_('OS_NUMBER_SLOT').": ".$item->nslots;
								}

								$servicesArr[] = $temp;

							}

							if(count($orderItemIds) > 0)
							{
								$extraSql = " and id not in (".implode(",", $orderItemIds).")";
							}
							else
							{
								$extraSql = "";
							}
							$query = "SELECT * 
									FROM #__app_sch_order_items 
									WHERE order_id = " . (int) $row->id . " ". $extraSql . "
									AND booking_date < CURDATE() 
									ORDER BY start_time";

							$db->setQuery($query);
							$items1 = $db->loadObjectList();
							$servicesArr1 = [];
							for($j=0;$j<count($items1);$j++)
							{
								$config = new JConfig();
								$offset = $config->offset;
								date_default_timezone_set($offset);


								$item = $items1[$j];
								$db->setQuery("Select * from #__app_sch_services where id = '$item->sid'");
								$s = $db->loadObject();
								$service_name = $s->service_name;
								$service_time_type = $s->service_time_type;
								
								$db->setQuery("Select id,employee_name from #__app_sch_employee where id = '$item->eid'");
								$employee_name = $db->loadObject();
								$employee_name = $employee_name->employee_name;
								$temp = $j + 1;

								$temp .= ". ".$service_name." [".OSBHelper::showDate($item->start_time)." ".date($configClass['time_format'],$item->start_time)." - ".OSBHelper::showDate($item->end_time)." ".date($configClass['time_format'],$item->end_time)."] ".Text::_('OS_EMPLOYEE').": ".$employee_name."";

								if($service_time_type == 1){
									$temp .= ". ".Text::_('OS_NUMBER_SLOT').": ".$item->nslots;
								}

								$servicesArr1[] = $temp;
							}

							$service = implode("<BR />",$servicesArr);
							$service1 = implode("<BR />",$servicesArr1);
							?>
							<tr class="<?php echo "row$k"; ?>">
								<td align="center" data-label=""><?php echo $checked; ?></td>
								<td align="left" data-label="ID"><a href="<?php echo $link; ?>"><?php echo str_pad($row->id,6,'000000',0); ?></a></td>
								<td align="left" data-label="<?php echo Text::_('OS_CUSTOMER_DETAILS');?>">
                                    <?php
                                    if($row->user_id > 0)
                                    {
										?>
										<a href="#" class="open-modal-link" data-url="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&tmpl=component&nohtml=1&task=default_customerinfo&id=<?php echo $row->user_id; ?>" title="<?php echo Text::_('OS_CUSTOMER_DATA');?>">
											<img src="<?php echo Uri::root(); ?>media/com_osservicesbooking/qrcodes/customer_<?php echo $row->user_id;?>.png" width="70"/>
										</a>
										<BR />
										<a href="#" class="open-modal-link" data-url="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&tmpl=component&nohtml=1&task=default_customerinfo&id=<?php echo $row->user_id; ?>" title="<?php echo Text::_('OS_CUSTOMER_DATA');?>">
										<?php
                                    }
									else
									{
										?>
										<a href="<?php echo $link; ?>">
										<?php
									}
                                    ?>
                                    
                                        <?php echo Text::_($row->order_salutation); ?><?php echo $row->order_name; ?>
                                    </a>
									<BR />
									<a href="mailto:<?php echo $row->order_email?>" target="_blank"><?php echo $row->order_email?></a>
								</td>
								<td align="left" data-label="<?php echo Text::_('OS_DETAILS');?>" >
									<?php 
									echo "<div style='color:gray;'>".Text::_('OS_CURRENT_STATUS').": <span class='order-status-value'>".OSBHelper::orderStatus(0,$row->order_status)."</span>";

									if (Factory::getUser()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
									{
										?>
										<a href="#" class="open-modal-link" data-url="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&tmpl=component&nohtml=1&task=manage_changeorderstatus&id=<?php echo $row->id; ?>" title="<?php echo Text::_('OS_CHANGE_ORDER_STATUS');?>">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-shuffle" viewBox="0 0 16 16">
											  <path fill-rule="evenodd" d="M0 3.5A.5.5 0 0 1 .5 3H1c2.202 0 3.827 1.24 4.874 2.418.49.552.865 1.102 1.126 1.532.26-.43.636-.98 1.126-1.532C9.173 4.24 10.798 3 13 3v1c-1.798 0-3.173 1.01-4.126 2.082A9.6 9.6 0 0 0 7.556 8a9.6 9.6 0 0 0 1.317 1.918C9.828 10.99 11.204 12 13 12v1c-2.202 0-3.827-1.24-4.874-2.418A10.6 10.6 0 0 1 7 9.05c-.26.43-.636.98-1.126 1.532C4.827 11.76 3.202 13 1 13H.5a.5.5 0 0 1 0-1H1c1.798 0 3.173-1.01 4.126-2.082A9.6 9.6 0 0 0 6.444 8a9.6 9.6 0 0 0-1.317-1.918C4.172 5.01 2.796 4 1 4H.5a.5.5 0 0 1-.5-.5"/>
											  <path d="M13 5.466V1.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384l-2.36 1.966a.25.25 0 0 1-.41-.192m0 9v-3.932a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384l-2.36 1.966a.25.25 0 0 1-.41-.192"/>
											</svg>
										</a>
									<?php
									}		
									?>
									<BR />
									<?php 
									echo Text::_('OS_ORDER_DATE')." <strong>".date($configClass["date_time_format"],strtotime($row->order_date));?></strong></div>
									<BR />
									<div class="order_items"><?php echo $service?></div>

									<div class="passed_order_items"><?php echo $service1?></div>
								</td>
								<?php
								if($configClass['disable_payments'] == 1)
								{
								?>
									<td align="left" data-label="<?php echo Text::_('OS_ORDER_PAYMENT');?>">
										<?php
											echo Text::_('OS_TOTAL').": ".OSBHelper::showMoney($row->order_final_cost,1);
										?>
										<br />
										<?php
											echo Text::_('OS_DISCOUNT').": ".OSBHelper::showMoney($row->order_discount,1);
										?>
										<br />
										<?php
											echo Text::_('OS_DEPOSIT').": ".OSBHelper::showMoney($row->order_upfront,1);
										?>
										<br />
										<?php 
										$order_payment = $row->order_payment;
										if($order_payment != "")
										{
											echo Text::_('OS_PAYMENT')." <strong>".Text::_(os_payments::loadPaymentMethod($order_payment)->title)."</strong>";
										}
									?>
									</td>
									<?php
								}
								?>
								<td class="center" data-label="">
									<a class="edit-order-link" href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_editorder&id=<?php echo $row->id;?>&Itemid=<?php echo $jinput->getInt('Itemid',0); ?>" title="<?php echo Text::_('OS_EDIT_ORDER');?>">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
										  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
										</svg>
									</a>
									<a class="delete-order-link" href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_removeorders&cid[]=<?php echo $row->id;?>&Itemid=<?php echo $jinput->getInt('Itemid',0); ?>" title="<?php echo Text::_('OS_REMOVE_ORDER');?>">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
										  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
										</svg>
									</a>
								</td>
							</tr>
						<?php
							$k = 1 - $k;	
						}
						?>
						</tbody>
					</table>
					<?php 
					}else{
						?>
						<div class="alert alert-no-items"><?php echo Text::_('OS_NO_MATCHING_RESULTS');?></div>
						<?php 
					}?>
					<input type="hidden" name="option" value="com_osservicesbooking" />
					<input type="hidden" name="task" id="task" value="manage_orders" />
					<input type="hidden" name="boxchecked" id="boxchecked" value="0" />
					<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root();?>" />
					<input type="hidden" name="current_order_id" id="current_order_id" value="" />
					<input type="hidden" name="Itemid" value="<?php echo Factory::getApplication()->input->getInt('Itemid',0); ?>" />
					<input type="hidden" name="return" id="return" value="<?php echo OSBHelper::currentUrl();?>" />
				</div>
			</div>
		</form>
		<div id="osbmodal" class="osbmodal hidden">
			<div class="osbmodal-content">
				<span id="closeModalBtn" class="close-btn">&times;</span>
				<div id="osbmodalBody">Loading...</div>
			</div>
		</div>
		<script>
		const live_site = "<?php echo Uri::root();?>";
		</script>
		<script src="<?php echo Uri::root()?>media/com_osservicesbooking/assets/js/modal.js"></script>
        <script type="text/javascript">
			function resetForm()
			{
				const form				= document.getElementById('adminForm');
				const keyword			= document.getElementById('keyword');
				const filter_service	= document.getElementById('filter_service');
				const filter_employee	= document.getElementById('filter_employee');
				const filter_status		= document.getElementById('filter_status');
				const filter_date_from	= document.getElementById('filter_date_from');
				const filter_date_to	= document.getElementById('filter_date_to');
				const filter_venue		= document.getElementById('filter_venue');
				keyword.value					= "";
				filter_service.value			= "";
				filter_employee.value			= "";
				filter_status.value				= "";
				filter_date_from.value			= "";
				filter_date_to.value			= "";
				if(filter_venue != null)
				{
					filter_venue.value				= "";
				}
				form.submit();
			}
            function exportInvoice()
            {
                jQuery("#task").val('manage_exportinvoice');
                document.adminForm.submit();
            }
            function exportSelectedOrders()
            {
				var flag = 0;
				for (var i = 0; i< <?php echo count($rows);?>; i++) 
				{
				  if(document.getElementById("cb" + i).checked)
				  {
						flag ++;
				  }
				}
				if (flag == 0) 
				{
					alert ("<?php echo Text::_('OS_NO_ORDERS_TO_EXPORT');?>");
					return false;
				}
				else
				{
					jQuery("#task").val('manage_exportSelectedOrders');
					document.adminForm.submit();
				}
            }
            function exportCsv()
            {
                jQuery("#task").val('manage_exportCsv');
                document.adminForm.submit();
            }
			function submitFilterForm()
            {
                jQuery("#task").val('manage_orders');
                document.adminForm.submit();
            }
        </script>
		<?php
	}

    /**
     * @param $option
     * @param $row
     * @param $rows
     * @param $pageNav
     * @param $fields
     * @param $lists
     * @throws Exception
     */
    static function orders_detail($option,$row,$rows,$pageNav,$fields,$lists)
	{
        global $mainframe,$configClass,$jinput,$mapClass;
        $config         = new JConfig();
        $offset         = $config->offset;
        date_default_timezone_set($offset);
        $mainframe 	    = Factory::getApplication();
        $jinput->set( 'hidemainmenu', 1 );
        if ($row->id){
            $title      = ' ['.Text::_('OS_EDIT').']';
        }else{
            $title      = ' ['.Text::_('OS_NEW').']';
        }
        $document       = Factory::getApplication()->getDocument();
        $document->setTitle(Text::_('OS_ORDER_DETAIL').$title);
        ?>
        <div class="<?php echo $mapClass['row-fluid'];?>">
            <div class="<?php echo $mapClass['span6'];?>">
                <div class="osbpage-header">
                    <h2><?php echo Text::_('OS_ORDER_DETAIL').$title;?></h2>
                </div>
            </div>
            <div class="<?php echo $mapClass['span6'];?> pull-right alignright" style="margin-top:15px;">
                <input type="button" class="btn btn-warning" value="<?php echo Text::_('OS_SAVE')?>" title="<?php echo Text::_('OS_SAVE')?>" onclick="javascript:saveOrder(1);"/>
                <input type="button" class="btn btn-danger" value="<?php echo Text::_('OS_APPLY')?>" title="<?php echo Text::_('OS_APPLY')?>" onclick="javascript:saveOrder(0);"/>
                <input type="button" class="btn btn-secondary" value="<?php echo Text::_('OS_CANCEL')?>" title="<?php echo Text::_('OS_GO_BACK')?>" onclick="javascript:gotoOrdersList();"/>
            </div>
        </div>
        <?php
        if (version_compare(JVERSION, '3.5', 'ge') && !OSBHelper::isJoomla4())
		{
            ?>
            <script src="<?php echo Uri::root()?>media/jui/js/fielduser.min.js" type="text/javascript"></script>
        <?php 
		} 
		?>
        <form method="POST" action="<?php echo Uri::root(); ?>index.php?option=com_osservicesbooking&task=orders_detail&cid[]=<?php echo $row->id;?>&Itemid=<?php echo $jinput->getInt('Itemid');?>" name="adminForm" id="adminForm" enctype="multipart/form-data">
		<fieldset class="form-horizontal options-form">
			<legend><?php echo Text::_('OS_GENERAL_INFORMATION');?></legend>
				<div class="<?php echo $mapClass['row-fluid'];?>" id="order_general_information">
					<div style="width:100%;padding:20px;" class="<?php echo $mapClass['span12'];?> form-horizontal">
						<fieldset>
							<?php
							if($row->id > 0)
							{
								?>
								<div class="<?php echo $mapClass['control-group'];?>">
									<div class="<?php echo $mapClass['control-label'];?>">
										<label title="<?php echo Text::_( 'OS_ORDER_NUMBER' );?>::<?php echo Text::_('OS_ORDER_NUMBER_DESC'); ?>" class="hasTip" ><?php echo Text::_("OS_ORDER_NUMBER"); ?></label>
									</div>
									<div class="<?php echo $mapClass['controls'];?>">
										<span class="readonly"><?php echo str_pad($row->id,6,'000000',0); ?></span>
									</div>
								</div>
								<?php
							}
							?>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_CUSTOMER') ;?>" class="hasTip"><?php echo Text::_( 'OS_CUSTOMER') ;?> (User ID)</label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<?php
									require_once JPATH_ADMINISTRATOR .'/components/com_osservicesbooking/classes/orders.php';
									echo OSappscheduleOrders::getUserInput($row->user_id,$row->id);
									?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_NAME') ;?>::<?php echo Text::_( 'OS_NAME_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_NAME') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<?php
									echo $lists['salutation'];	
									?>
									<input type="text" class="input-large form-control" value="<?php echo $row->order_name; ?>" name="order_name" id="order_name" style="width:280px"/>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_EMAIL') ;?>::<?php echo Text::_( 'OS_EMAIL_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_EMAIL') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-large form-control" value="<?php echo $row->order_email; ?>" name="order_email" id="order_email" />
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_PHONE') ;?>::<?php echo Text::_( 'OS_PHONE_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_PHONE') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">

									<input type="text" class="input-mini form-control imini" value="<?php echo $row->dial_code; ?>" name="dial_code" id="dial_code"/>
									<input type="text" class="input-small form-control imedium" value="<?php echo $row->order_phone; ?>" name="order_phone" />
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_COUNTRY') ;?>::<?php echo Text::_( 'OS_COUNTRY_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_COUNTRY') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<?php echo $lists['country'];?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_CITY') ;?>::<?php echo Text::_( 'OS_CITY_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_CITY') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-large form-control" value="<?php echo $row->order_city; ?>" name="order_city" />
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_STATE') ;?>::<?php echo Text::_( 'OS_STATE_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_STATE') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-large form-control" value="<?php echo $row->order_state; ?>" name="order_state" />
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_ZIP') ;?>::<?php echo Text::_( 'OS_ZIP_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_ZIP') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-mini form-control" value="<?php echo $row->order_zip; ?>" name="order_zip" />
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_ADDRESS') ;?>::<?php echo Text::_( 'OS_ADDRESS_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_ADDRESS') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-large form-control" value="<?php echo $row->order_address; ?>" name="order_address" />
								</div>
							</div>
							<?php
							$db = Factory::getContainer()->get('db');
							$db->setQuery("Select * from #__app_sch_fields where field_area = '1' and published = '1' and field_type <> 5");
							$fields = $db->loadObjectList();
							if(count($fields) > 0)
							{
								for($i=0;$i<count($fields);$i++)
								{
									$field = $fields[$i];
									?>
									<div class="<?php echo $mapClass['control-group'];?>">
										<div class="<?php echo $mapClass['control-label'];?>">
											<label title="<?php echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang); //$field->field_label ;?>" class="hasTip"><?php echo OSBHelper::getLanguageFieldValueOrder($field,'field_label',$row->order_lang); //$field->field_label;?></label>
										</div>
										<div class="<?php echo $mapClass['controls'];?>">
										<span class="readonly" style="font-weight:normal !important;">
											<?php
											OSBHelper::orderField($field,$row->id);
											?>
										</span>
										</div>
									</div>
								<?php
								}
							}
							?>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_NOTES') ;?>" class="hasTip"><?php echo Text::_( 'OS_NOTES') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<textarea name="notes" class="input-medium form-control"><?php echo $row->order_notes; ?></textarea>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_PAYMENT') ;?>::<?php echo Text::_( 'OS_PAYMENT_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_PAYMENT') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<?php
									$order_payment = $row->order_payment;
									echo $lists['payment'];
									if($row->refunded == 1)
									{
										?>
										<span style="color:red;font-weight: bold;"><?php echo Text::_('OS_REFUNDED');?></span>
										<?php
									}
									?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_TOTAL') ;?>::<?php echo Text::_( 'OS_TOTAL_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_TOTAL') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-small form-control imini" value="<?php echo $row->order_total; ?>" name="order_total" /> <?php echo $configClass['currency_format'];?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_DISCOUNT') ;?>" class="hasTip"><?php echo Text::_( 'OS_DISCOUNT') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-small form-control imini" value="<?php echo $row->order_discount; ?>" name="order_discount" /> <?php echo $configClass['currency_format'];?>
								</div>
							</div>
							<?php
							if($configClass['enable_tax']==1){
								?>
								<div class="<?php echo $mapClass['control-group'];?>">
									<div class="<?php echo $mapClass['control-label'];?>">
										<label title="<?php echo Text::_( 'OS_TAX') ;?>::<?php echo Text::_( 'OS_TAX_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_TAX') ;?></label>
									</div>
									<div class="<?php echo $mapClass['controls'];?>">
										<input type="text" class="input-small form-control imini" value="<?php echo $row->order_tax; ?>" name="order_tax" /> <?php echo $configClass['currency_format'];?>
									</div>
								</div>
							<?php } ?>

							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_GROSS_AMOUNT') ;?>::<?php echo Text::_( 'OS_FINAL_COST_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_GROSS_AMOUNT') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-small form-control imini" value="<?php echo $row->order_final_cost; ?>" name="order_final_cost" /> <?php echo $configClass['currency_format'];?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_UPFRONT') ;?>::<?php echo Text::_( 'OR_UPFRONT_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_UPFRONT') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<input type="text" class="input-small form-control imini" value="<?php echo $row->order_upfront; ?>" name="order_upfront" /> <?php echo $configClass['currency_format'];?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_DATE') ;?>::<?php echo Text::_( 'OS_DATE_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_DATE') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<?php
									echo HTMLHelper::_('calendar',$row->order_date, 'order_date', 'order_date', '%Y-%m-%d', array('class'=>'input-medium form-control datefield', 'size'=>'19',  'maxlength'=>'19'));
									?>
									<?php echo $lists['order_date_hour'] . ' ' . $lists['order_date_minute']; ?>
								</div>
							</div>
							<div class="<?php echo $mapClass['control-group'];?>">
								<div class="<?php echo $mapClass['control-label'];?>">
									<label title="<?php echo Text::_( 'OS_STATUS') ;?>::<?php echo Text::_( 'OS_STATUS_DESC') ;?>" class="hasTip"><?php echo Text::_( 'OS_STATUS') ;?></label>
								</div>
								<div class="<?php echo $mapClass['controls'];?>">
									<span class="readonly"> <?php echo $row->order_status_select_list; ?></span>
								</div>
							</div>
						</fieldset>
					</div>
				</div>
			</fieldset>
			<fieldset class="form-horizontal options-form">
				<legend><?php echo Text::_('OS_SERVICELIST')?></legend>
				<?php

				if($row->id > 0)
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> form-horizontal">
							<div class="navbar">
								<div class="navbar-inner" style="text-align:right;">
									<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_addservice&order_id=<?php echo $row->id?>&Itemid=<?php echo $jinput->getInt('Itemid')?>" style="color:white;font-weight:600;" class="btn btn-info"><?php echo Text::_('OS_ADD_SERVICES');?></a>
								</div>
							</div>
							<table class="table table-striped">
								<thead>
								<tr>
									<th width="20" align="left">
										<?php echo Text::_( '#' ); ?>
									</th>
									<th class="title" width="15%">
										<?php echo Text::_('OS_SERVICES');?>
									</th>
									<th class="title" width="15%">
										<?php echo Text::_('OS_EMPLOYEE');?>
									</th>
									<th width="15%">
										<?php echo Text::_('OS_WORKTIME_START_TIME');?>
									</th>
									<th width="15%">
										<?php echo Text::_('OS_WORKTIME_END_TIME');?>
									</th>
									<th width="15%">
										<?php echo Text::_('OS_DATE');?>
									</th>
									<th width="25%">
										<?php echo Text::_('OS_OTHER_INFORMATION');?>
									</th>
									<th width="5%">
										<?php echo Text::_('OS_CHECKED_IN');?>
									</th>
									<th width="5%">
										<?php echo Text::_('OS_EDIT');?>/<?php echo Text::_('OS_REMOVE');?>
									</th>
								</tr>
								</thead>
								<tfoot>
								<tr>
									<td colspan="9">
										<?php echo $pageNav->getListFooter(); ?>
									</td>
								</tr>
								</tfoot>
								<tbody>
								<?php
								$config = new JConfig();
								$offset = $config->offset;
								date_default_timezone_set($offset);
								$k = 0;
								if( count( $rows ) ) {
									for ($i=0, $n=count( $rows ); $i < $n; $i++)
									{
										$item = &$rows[$i];
										?>
										<tr class="<?php echo "row$k"; ?>">
											<td >
												<?php echo $pageNav->getRowOffset( $i ); ?>
											</td>
											<td style="padding-left:10px;text-align:left;"><?php echo $item->service_name?></td>
											<td style="padding-left:10px;text-align:left;"><?php echo $item->employee_name?></td>
											<td align="center"><?php echo date($configClass['time_format'],$item->start_time); ?></td>
											<td align="center"><?php echo date($configClass['time_format'],$item->end_time); ?></td>
											<td align="center"><?php echo OSBHelper::showDate(strtotime($item->booking_date)) ; ?></td>
											<td align="left">
												<?php
												if($item->service_time_type ==1)
												{
													echo Text::_('OS_NUMBER_SLOT').": ".$item->nslots."<BR />";
												}
												$db->setQuery("Select * from #__app_sch_fields where field_area = '0' and published = '1'");
												$fields = $db->loadObjectList();
												if(count($fields) > 0){
													for($i1=0;$i1<count($fields);$i1++)
													{
														$field = $fields[$i1];
														$db->setQuery("Select count(id) from #__app_sch_order_field_options where order_item_id = '$item->id' and field_id = '$field->id'");
														$count = $db->loadResult();
														if($count > 0)
														{
															if($field->field_type == 1)
															{
																$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$item->id' and field_id = '$field->id'");
																$option_id = $db->loadResult();
																$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
																$optionvalue = $db->loadObject();
																?>
																<?php echo $field->field_label;?>:
																<?php
																$field_data = $optionvalue->field_option;
																if($optionvalue->additional_price > 0){
																	$field_data.= " - ".$optionvalue->additional_price." ".$configClass['currency_format'];
																}
																echo $field_data;
																echo "<BR />";
															}elseif($field->field_type == 2){
																$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$item->id' and field_id = '$field->id'");
																$option_ids = $db->loadObjectList();
																$fieldArr = [];
																for($j=0;$j<count($option_ids);$j++){
																	$oid = $option_ids[$j];
																	$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
																	$optionvalue = $db->loadObject();
																	$field_data = $optionvalue->field_option;
																	if($optionvalue->additional_price > 0){
																		$field_data.= " - ".$optionvalue->additional_price." ".$configClass['currency_format'];
																	}
																	$fieldArr[] = $field_data;
																}
																?>
																<?php echo $field->field_label;?>:
																<?php
																echo implode(", ",$fieldArr);
																echo "<BR />";
															}
														}
													}
												}
												?>
											</td>
											<td width="10%" style="text-align:center;">
												<?php
												if($item->checked_in == 1)
												{
													?>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-square-fill" viewBox="0 0 16 16">
													  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
													</svg>
													<?php
												}else{
													?>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
													  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
													</svg>
													<?php
												}
												?>
											</td>
											<td width="10%" style="text-align:center;">
												<a href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_editorderitem&id=<?php echo $item->id?>&Itemid=<?php echo $jinput->getInt('Itemid',0);?>" title="<?php echo Text::_('OS_EDIT_ORDER_ITEM');?>">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
													  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
													</svg>
												</a>

												<a href="javascript:removeService(<?php echo $item->id?>,<?php echo $row->id?>);" title="<?php echo Text::_('OS_REMOVE_ORDER_ITEM');?>">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
													  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
													</svg>
												</a>
											</td>
										</tr>
									<?php }
								}
								?>
								</tbody>
							</table>
						</div>
					</div>
					<?php
				}
				else
				{
					?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?> form-horizontal">
							<div class="alert alert-block alert-warning">
								<h4><?php echo Text::_('OS_NOTICE')?></h4>
								<?php
								echo Text::_('OS_YOU_CAN_ONLY_ADD_SERVICES_AFTER_SAVING_ORDER_DETAILS');
								?>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</fieldset>
            <input type="hidden" name="option" value="<?php echo $option;?>" />
            <input type="hidden" name="task" id="task" value="orders_detail" />
            <input type="hidden" name="id" id="id" value="<?php echo $row->id?>" />
            <input type="hidden" name="old_status" value="<?php echo $row->order_status;?>" />
			<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid');?>" />
        </form>
        <script type="text/javascript">
            function removeService(id,order_id){
                var answer = confirm("<?php echo Text::_('OS_DO_YOU_WANT_TO_REMOVE_SERVICE')?>");
                if(answer == 1){
                    location.href = "index.php?option=com_osservicesbooking&task=manage_removeservice&Itemid=<?php echo $jinput->getInt('Itemid')?>&id=" + id + "&order_id=" + order_id;
                }
            }

            var live_site = "<?php echo Uri::root(); ?>";
            function saveOrder(save){
                var answer = confirm("<?php echo Text::_('OS_SAVE_ORDER_QUESTION')?>");
                if(answer == 1){
                    if(save == "1") {
                        jQuery('#task').val('manage_saveorder');
                    }else{
                        jQuery('#task').val('manage_applyorder');
                    }
                    document.adminForm.submit();
                }
            }
			var live_site = "<?php echo Uri::root(); ?>";
			function populateUserData(){
				var id = jQuery('#user_id_id').val();
				var orderid = jQuery('#id').val();
				if(orderid == ""){
					orderid = 0;
				}
				populateUserDataAjax(id,orderid,live_site);
			}
            function gotoOrdersList(){
                location.href = "<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=manage_orders&Itemid=<?php echo $jinput->getInt('Itemid');?>";
            }
        </script>
        <?php
    }

    /**
     * Add Order item
     * @param $order_id
     * @param $lists
     * @param $show_date
     * @param $sid
     * @param $vid
     * @param $eid
     * @param $booking_date
     */
    static function addServicesForm($id = 0,$order_id,$lists,$show_date,$sid,$vid,$eid,$booking_date)
	{
        global $mainframe,$configClass,$jinput,$mapClass;
        HTMLHelper::_('behavior.multiselect');
        $document = Factory::getApplication()->getDocument();
        if($id > 0)
        {
            JToolBarHelper::title(Text::_('OS_EDIT_ORDER_ITEM'),'edit');
        }
        else
        {
            JToolBarHelper::title(Text::_('OS_ADD_ORDER_ITEM'),'add');
        }
        ?>
        <div class="<?php echo $mapClass['row-fluid'];?>">
            <div class="<?php echo $mapClass['span6'];?>">
                <div class="osbpage-header">
                    <h1>
                        <?php
                        if($id > 0)
                        {
                            echo Text::_('OS_EDIT_ORDER_ITEM');
                        }
                        else
                        {
                            echo Text::_('OS_ADD_ORDER_ITEM');
                        }
                        ?>
                    </h1>
                </div>
            </div>
            <div class="<?php echo $mapClass['span6'];?> pull-right alignright" style="margin-top:15px;">
                <input type="button" class="btn btn-warning" value="<?php echo Text::_('OS_SAVE')?>" title="<?php echo Text::_('OS_SAVE')?>" onclick="javascript:saveOrderItem();"/>
                <input type="button" class="btn btn-danger" value="<?php echo Text::_('OS_GO_TO_ORDER_DETAILS')?>" title="<?php echo Text::_('OS_ADD_ORDER_ITEM')?>" onclick="javascript:gotoOrderDetails();"/>
				<?php
				if (Factory::getUser()->authorise('osservicesbooking.orders', 'com_osservicesbooking'))
				{
					$link = Uri::root().'index.php?option=com_osservicesbooking&task=manage_editorder&id='.$order_id.'&Itemid='.$jinput->getInt('Itemid',0);
					?>
					<a href="<?php echo $link;?>" class="btn btn-secondary" title="<?php echo Text::_('OS_BACK')?>"><?php echo Text::_('OS_BACK')?></a>
					<?php
				}
				?>
            </div>
        </div>
        <form method="POST" action="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=<?php echo $jinput->getString('task','');?>&id=<?php echo $id; ?>&order_id=<?php echo $order_id;?>&Itemid=<?php echo $jinput->getInt('Itemid');?>" name="adminForm" id="adminForm">
            <div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
                <div class="<?php echo $mapClass['span2'];?> boldtext">
                    <?php echo Text::_('OS_FILTER_EMPLOYEE_FOR_SERVICE');?>
                </div>
                <div class="<?php echo $mapClass['span10'];?>">
                    <?php echo $lists['services'];?>
                </div>
            </div>
            <div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
                <div class="<?php echo $mapClass['span2'];?> boldtext">
                    <?php echo Text::_('OS_SELECT_VENUE');?>
                </div>
                <div class="<?php echo $mapClass['span10'];?>">
                    <?php echo $lists['venues'];?>
                </div>
            </div>
            <div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
                <div class="<?php echo $mapClass['span2'];?> boldtext">
                    <?php echo Text::_('OS_SELECT_EMPLOYEES')?>
                </div>
                <div class="<?php echo $mapClass['span10'];?>">
                    <?php echo $lists['employees'];?>
                </div>
            </div>

            <?php
            if($show_date == 1)
            {
                ?>
                <div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
                    <div class="<?php echo $mapClass['span2'];?> boldtext">
                        <?php echo Text::_('OS_SELECT_BOOKING_DATE')?>
                    </div>
                    <div class="<?php echo $mapClass['span10'];?> joomla4calendar">
                        <?php
                        echo HTMLHelper::_('calendar',$jinput->get('booking_date',$booking_date,'string'), 'booking_date', 'booking_date', '%Y-%m-%d', array('class'=>'input-small', 'size'=>'19',  'maxlength'=>'19','style'=>'width:80px;'));
                        ?>
                    </div>
                </div>
                <div class="<?php echo $mapClass['row-fluid'];?>" style="margin-top:10px;">
                    <div class="<?php echo $mapClass['span12'];?>" style="text-align:center;padding:20px;">
                        <a href="javascript:document.adminForm.submit();" class="btn btn-danger" style="color:white;"><?php echo Text::_('OS_SHOW_TIME_SLOTS');?></a>
                    </div>
                </div>
                <?php
                if($sid > 0 && $eid > 0 && $booking_date != "")
                {
					$currentDate = date("Y-m-d",HelperOSappscheduleCommon::getRealTime());
					$date1		 = strtotime($booking_date);
					$date2	     = strtotime($currentDate);
					if($date1 < $date2)
					{
						?>
                        <div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
                            <div class="<?php echo $mapClass['span12'];?> btn btn-danger boldtext">
                                <?php echo Text::_('OS_YOU_CANNOT_SELECT_PASSED_DATE');?>
                            </div>
                        </div>
                        <?php
					}
                    elseif(OSBHelper::checkAvailableDate($sid,$eid,$booking_date))
                    {
                        ?>
                        <div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
                            <div class="<?php echo $mapClass['span12'];?> btn btn-danger boldtext">
                                <?php echo Text::_('OS_OFF_DATE_PLEASE_SELECT_ANOTHER_DATE');?>
                            </div>
                        </div>
                        <?php
                    }
                    elseif(OSBHelper::isEmployeeAvailableInSpecificDate($sid,$eid,$booking_date))
                    {
                        ?>

                        <div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv" style="margin-left:0px;">
                            <div class="<?php echo $mapClass['span12'];?>">
                                <div class="<?php echo $mapClass['row-fluid'];?>">
                                    <div class="<?php echo $mapClass['span12'];?> btn btn-warning boldtext">
                                        <?php echo Text::_('OS_PLEASE_SELECT_TIME_SLOTS_BELLOW');?>
                                    </div>
                                </div>
                                <div class="<?php echo $mapClass['row-fluid'];?>">
                                    <div class="<?php echo $mapClass['span7'];?>">
                                        <BR />
                                        <?php
                                        OSBHelper::loadTimeSlots($sid,$eid,$booking_date);
                                        ?>
                                    </div>
                                    <div class="<?php echo $mapClass['span5'];?>">
                                        <?php echo OSBHelper::loadExtraFields($sid,$eid, $id);?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    else
                    {
                        ?>
                        <div class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
                            <div class="<?php echo $mapClass['span12'];?> btn btn-danger boldtext">
                                <?php echo Text::_('OS_UNAVAILABLE');?>
                            </div>
                        </div>
                        <?php
                    }
                }
            }
            ?>
            <input type="hidden" name="option" value="com_osservicesbooking" />
            <input type="hidden" name="task" id="task" value="manage_addservice" />
            <input type="hidden" name="order_id" value="<?php echo $order_id?>" />
            <input type="hidden" name="boxchecked" value="0" />
            <input type="hidden" name="nslots" id="nslots" value="" />
            <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
			<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid'); ?>" />
        </form>
        <script type="text/javascript">
            function addBackendBooking(id,start_time,end_time){
                var select = document.getElementById('selected_timeslots');
				jQuery("#selected_timeslots option:selected").removeAttr("selected");
                for ( var i = 0, l = select.options.length, o; i < l; i++ ){
                    o = select.options[i];
                    if ( o.value == start_time + "-" + end_time ){
                        if(o.selected == true){
                            o.selected = false;
                        }else{
                            o.selected = true;
                        }
                    }
                }
            }
            function updateNslots(id){
                var temp = document.getElementById(id);
                if(temp.checked == true){
                    var nslots = document.getElementById('nslots' + id);
                    if(nslots != null){
                        document.getElementById('nslots').value = nslots.value;
                    }
                }
            }
            function saveOrderItem(){
                jQuery("#task").val('manage_saveorderitem');
                document.adminForm.submit();
            }
            function gotoOrderDetails(){
                location.href="<?php echo Uri::root()?>index.php?option=com_osservicesbooking&Itemid=<?php echo $jinput->getInt('Itemid'); ?>&task=manage_editorder&id=<?php echo $order_id?>";
            }
        </script>
        <?php
    }

    public static function showUserInfo($orders,$user, $balance)
    {
        global $mainframe, $jinput, $mapClass, $configClass;
        $document = Factory::getApplication()->getDocument();
		$Itemid = $jinput->getInt('Itemid');
        $document->setTitle(sprintf(Text::_('OS_USER_INFORMATION'), $user->name));
        jimport('joomla.filesystem.file');
        if(is_file(Path::clean(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/orderhistory.php')))
        {
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/templates/'.$mainframe->getTemplate().'/html/com_osservicesbooking/');
        }
        else
        {
            $tpl = new OSappscheduleTemplate(JPATH_ROOT.'/components/com_osservicesbooking/layouts/');
        }
        $tpl->set('mainframe',$mainframe);
        $tpl->set('rows',$orders);
        $tpl->set('jinput',$jinput);
        $tpl->set('mapClass',$mapClass);
        $tpl->set('configClass',$configClass);
        $tpl->set('user', $user);
        $tpl->set('task','manage_userinfo');
		$tpl->set('Itemid', $Itemid);
        $tpl->set('balance', $balance);

        $body = $tpl->fetch("orderhistory.php");
        echo $body;
    }

	static function listUsers($rows, $pageNav, $lists)
	{
		global $jinput;
		if (!OSBHelper::isJoomla4())
		{
			HTMLHelper::_('behavior.tooltip');
		}
		else
		{
			HTMLHelper::_('bootstrap.tooltip', '.hasTooltip', ['placement' => 'left']);
		}

		$field		= 'user_id';
		$function	= 'jSelectUser_'.$field;
		?>
		<form action="" method="post" name="adminForm" id="adminForm">
			<table width="100%">
			<tr>
				<td align="left">
					<div class="filter-search btn-group pull-left">
						<div class="input-group">
							<input type="text" class="input-large form-control" name="filter_search" style="width: 200px !important"  id="filter_search" value="<?php echo $jinput->getString('filter_search',''); ?>" size="40" title="<?php echo Text::_('EDOCMAN_SEARCH_IN_NAME'); ?>" />
							<button type="submit" class="btn btn-primary"><?php echo Text::_('JSEARCH_FILTER_SUBMIT'); ?></button>
							<button class="btn btn-secondary" type="button" onclick="document.id('filter_search').value='';this.form.submit();"><?php echo Text::_('JSEARCH_FILTER_CLEAR'); ?></button>
							<button class="btn btn-secondary" type="button" onclick="if (window.parent) window.parent.<?php echo $function;?>('', '<?php echo Text::_('JLIB_FORM_SELECT_USER') ?>');"><?php echo Text::_('No user')?></button>
						</div>
					</div>
				</td>	
				<td style="float: right;">		
					<label for="filter_group_id">
						<?php echo Text::_('OS_FILTER_USER_GROUP'); ?>
					</label>
					<?php echo OSBHelper::getChoicesJsSelect(HTMLHelper::_('access.usergroup', 'filter_group_id', $lists['filter_group_id'], 'onchange="this.form.submit();"')); ?>
				</td>
			</tr>
			</table>
			<table class="adminlist table" style="width:100%;">
				<thead>
					<tr>
						<th align="left">
							<?php echo Text::_('OS_NAME'); ?>
						</th>
						<th class="nowrap" width="25%" align="left">
							<?php echo Text::_('OS_USERNAME'); ?>
						</th>
						<th class="nowrap" width="25%">
							<?php echo Text::_('User groups'); ?>
						</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<td colspan="3">
							<?php echo $pageNav->getListFooter(); ?>
						</td>
					</tr>
				</tfoot>
				<tbody>
				<?php
					$i = 0;
					if (count($rows))
					{
						foreach ($rows as $item)
						{
						?>
							<tr class="row<?php echo $i % 2; ?>">
								<td>
									<a class="pointer" onclick="if (window.parent) window.parent.<?php echo $function;?>('<?php echo $item->id; ?>', '<?php echo addslashes($item->name); ?>');">
										<?php echo $item->name; ?></a>
								</td>
								<td align="left">
									<?php echo $item->username; ?>
								</td>
								<td align="left">
									<?php echo nl2br($item->group_names); ?>
								</td>
							</tr>
						<?php
							$i++;
						}
					}
				?>
				</tbody>
			</table>
			<input type="hidden" name="task" value="manage_users" />
			<input type="hidden" name="field" value="<?php echo $field; ?>" />
			<input type="hidden" name="boxchecked" value="0" />
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>
		<?php
	}
}
?>
