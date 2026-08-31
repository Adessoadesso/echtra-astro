<?php
use Joomla\CMS\Factory;
/**
 * @version        	2.7.2
 * @package        	OS Services Booking
 * @subpackage		Payment Plugins
 * @author  		Dang Thuc Dam
 * @copyright    	Copyright (C) 2012 - 2019 Ossolution Team
 * @license        	GNU/GPL, see LICENSE.php
 */
defined('_JEXEC') or die();

/**
 * Strie payment plugin for OS Services Booking
 * 
 * @author Dang Thuc Dam
 *        
 */
class os_stripe extends OSBPaymentOmnipay
{
	protected $omnipayPackage = 'Stripe';
	
	/**
	 * Constructor
	 *
	 * @param JRegistry $params
	 * @param array     $config
	 */
	public function __construct($params, $config = array('type' => 1))
	{
		$config['params_map'] = array(
			'apiKey' => 'stripe_api_key'
		);

		$document  = Factory::getDocument();
		$publicKey = $params->get('stripe_public_key');

		if ($params->get('use_stripe_card_element', 0))
		{
			$document->addScript('https://js.stripe.com/v3/');
			$document->addScriptDeclaration(
				"   var stripe = Stripe('$publicKey');\n
					var elements = stripe.elements();\n
				"
			);

			$config['type'] = 0;
		}
		else
		{
			$document->addScript('https://js.stripe.com/v2/');
			$document->addScriptDeclaration(
				"   var stripePublicKey = '$publicKey';\n
					Stripe.setPublishableKey('$publicKey');\n
				"
			);
		}

		parent::__construct($params, $config);
	}

	/**
	 * Add stripeToken to request message
	 *
	 * @param \Omnipay\Stripe\Message\AbstractRequest $request
	 * @param EventbookingTableRegistrant             $row
	 * @param array                                   $data
	 */
	protected function beforeRequestSend($request, $row, $data)
	{
		parent::beforeRequestSend($request, $row, $data);

		$request->setToken($data['stripeToken']);

		$metaData['Email']							= $row->order_email;
		$metaData['Source']							= 'OS Services Booking';
		$metaData['Event']							= $data['item_name'].' - '.$row->id;

		$request->setMetadata($metaData);
	}
}
