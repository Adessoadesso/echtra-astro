<?php
/**
 * @version            2.0
 * @package            Joomla
 * @subpackage         OS Services Booking
 * @author             Dang Thuc Dam
 * @copyright          Copyright (C) 2009 - 2021 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;

class os_ideal extends OSBPaymentOmnipay
{
	protected $omnipayPackage = 'Mollie';

	/**
	 * @var Registry
	 */
	protected $params;

	/**
	 * Constructor
	 *
	 * @param Registry $params
	 * @param array    $config
	 */
	public function __construct($params, $config = array())
	{
		$config['params_map'] = array(
			'apiKey' => 'api_key'
		);

		parent::__construct($params, $config);

		$this->params = $params;
	}

	/**
	 * Check to see whether this payment gateway support recurring payment
	 *
	 */
	public function getEnableRecurring()
	{
		return 0;
	}

	/**
	 * Pass additional gateway data to payment gateway
	 *
	 * @param \Omnipay\Mollie\Message\PurchaseRequest $request
	 * @param JTable                                  $row
	 * @param array                                   $data
	 *
	 * @throws Exception
	 */
	protected function beforeRequestSend($request, $row, $data)
	{
		parent::beforeRequestSend($request, $row, $data);

		$siteUrl = Uri::base();
		$Itemid  = Factory::getApplication()->input->getInt('Itemid', 0);
		$request->setNotifyUrl($siteUrl . 'index.php?option=com_osservicesbooking&task=default_paymentconfirm&payment_method=' . $this->name . '&Itemid=' . $Itemid);
		$request->setReturnUrl($siteUrl . 'index.php?option=com_osservicesbooking&task=default_paymentreturn&id='.$row->id.'&Itemid=' . $Itemid);
	}
}
