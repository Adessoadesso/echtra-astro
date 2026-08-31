<?php

/**
 * @version		1.1.1
 * @package		Joomla
 * @subpackage	OS Services Booking
 * @author		Tuan Pham Ngoc
 * @copyright	Copyright (C) 2022 Ossolution Team
 * @license		GNU/GPL, see LICENSE.php
 */

// no direct access
defined( '_JEXEC' ) or die ;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

class os_prepaid extends OSBPayment 
{
	/**
	 * Constructor functions, init some parameter
	 *
	 * @param object $params
	 */
	/*
	function os_prepaid($params) {
		parent::setName('os_prepaid');
		parent::os_payment();				
		parent::setCreditCard(false);		
    	parent::setCardType(false);
    	parent::setCardCvv(false);
    	parent::setCardHolderName(false);
	}	
	*/
	/**
	 * Process payment 
	 *
	 */
	function processPayment($row, $data) 
	{
		$mainframe	= & Factory::getApplication();
		$input		= $mainframe->input;
		$Itemid		= $input->getInt('Itemid');
        $user		= Factory::getUser();
        $db			= Factory::getDbo();
        $db->setQuery("Select count(id) from #__app_sch_user_balance where user_id = '$user->id'");
        $count		= $db->loadResult();
        if($count > 0)
		{
            $db->setQuery("Select * from #__app_sch_user_balance where user_id = '$user->id'");
            $balance = $db->loadObject();
        }
		if($balance->amount >= $data['amount'])
		{
            // OsAppscheduleDefault::paymentComplete($row->id);
		    $this->onPaymentSuccess($row, $transactionId);
            //update user balance
            $new_balance = $balance->amount - $data['amount'];
            $db->setQuery("Update #__app_sch_user_balance set amount = '$new_balance' where user_id = '$user->id'");
            $db->execute();
            $msg = Text::_('OS_PAYMENT_COMPLETED_YOUR_BALANCE_HAS_BEEN_DEDUCTED');
            $url = Uri::root()."index.php?option=com_osservicesbooking&task=default_paymentreturn&id=$row->id&Itemid=".$Itemid."&msg=".$msg;
		}
		else
		{
            $msg = Text::_('OS_YOU_DONT_HAVE_ENOUGH_FUND_TO_COMPLETE_THE_ORDER');
            $url = Uri::root()."index.php?option=com_osservicesbooking&task=default_paymentreturn&id=$row->id&Itemid=".$Itemid."&msg=".$msg;
		}
		$mainframe->redirect($url);				    
	}
	
	public function supportRefundPayment()
	{
		return true;
	}

	/**
	 * Refund payment
	 *
	 * @param $row
	 *
	 * @return bool
	 * @throws Exception
	 *
	 * @since 1.0
	 */
	public function refund($row)
	{
		$mainframe	= & Factory::getApplication();
		$input		= $mainframe->input;
		$Itemid		= $input->getInt('Itemid');
       
        $db			= Factory::getDbo();
		$db->setQuery("Select * from #__app_sch_orders where id = '$row->id'");
		$order		= $db->loadObject();
		$user_id	= $order->user_id;
		if($user_id > 0)
		{
			$db->setQuery("Select count(id) from #__app_sch_user_balance where user_id = '$user_id'");
			$count		= $db->loadResult();
			if($count > 0)
			{
				$db->setQuery("Select * from #__app_sch_user_balance where user_id = '$user_id'");
				$balance = $db->loadObject();

				$new_balance = $balance->amount + $row->order_upfront;
				$db->setQuery("Update #__app_sch_user_balance set amount = '$new_balance' where user_id = '$user_id'");
				$db->execute();
				return true;
			}
		}
		else
		{
			return false;
		}
	}
}
