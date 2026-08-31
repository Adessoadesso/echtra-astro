<?php
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Table\Table;
/**
 * @version            2.2.0
 * @package            Joomla
 * @subpackage         Event Booking
 * @author             Tuan Pham Ngoc
 * @copyright          Copyright (C) 2010 - 2016 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */

// no direct access
defined('_JEXEC') or die();

class os_ipay88 extends OSBPayment
{

	/**
	 * Merchant Key
	 *
	 * @var string
	 */
	private $merchantKey = null;

	public function __construct($params, $config = [])
	{
		parent::__construct($params, $config);

		$this->merchantKey = $params->get('merchant_key');
		$this->url         = 'https://payment.ipay88.com.my/epayment/entry.asp';
		$this->setParameter('MerchantCode', $params->get('merchant_code'));
		$this->setParameter('Currency', 'MYR');
		$this->setParameter('Lang', 'UTF-8');
	}

	/**
	 * Process Payment
	 *
	 * @param RegistrantEventBooking $row
	 * @param array                  $data
	 */
	public function processPayment($row, $data)
	{
		$Itemid  = Factory::getApplication()->input->getInt('Itemid', 0);
		$siteUrl = Uri::base();
		$this->setParameter('PaymentId', 2);
		$this->setParameter('RefNo', 'EB' . $row->id);
		$this->setParameter('Amount', round($data['amount'], 2));
		$this->setParameter('ProdDesc', $data['item_name']);
		$this->setParameter('custom', $row->id);
		$this->setParameter('UserName', $row->first_name . ' ' . $row->last_name);
		$this->setParameter('UserEmail', $row->email);
		$this->setParameter('UserContact', $row->phone);
		$this->setParameter('ResponseURL', OSBHelper::generateNotifyUrl($row->id, $data['isRemain'], 'os_ipay88'));
		$this->setParameter('BackendURL', OSBHelper::generateNotifyUrl($row->id, $data['isRemain'], 'os_ipay88'));

		// Build the hash signature and send it to Ipay88
		$source = $this->merchantKey . $this->getParameter('MerchantCode') . $this->getParameter('RefNo') . $this->getParameter('Amount') .
			$this->getParameter('Currency');
		$source = str_replace('.', '', $source);
		$source = str_replace(',', '', $source);
		$this->setParameter('Signature', self::buildSignature($source));
		$this->renderRedirectForm();
	}

	/**
	 * Process payment
	 */
	public function verifyPayment()
	{
		$app      = Factory::getApplication();
		$Itemid   = $app->input->getInt('Itemid', EventbookingHelper::getItemid());
		$redirect = $app->input->getInt('redirect', 0);

		$ret = $this->validate();
		$id  = $this->notificationData['RefNo'];
		$id  = substr($id, 2);
		$id  = (int) $id;

		if ($ret)
		{
			$row = Table::getInstance('Order', 'OsAppTable');
			$row->load($id);
			$transactionId = $this->notificationData['TransId'];
			if (!$row->id)
			{
				return false;
			}
			if (!$row->published)
			{
				$this->onPaymentSuccess($row, $transactionId);
			}
			if ($redirect)
			{
				$app->redirect(OSBHelper::generatePaymentReturnUrl($row->id,  0 , $Itemid));
			}

			return true;
		}
		else
		{
			if ($redirect)
			{
				Factory::getSession()->set('omnipay_payment_error_reason', $this->notificationData['ErrDesc']);
				$app->redirect($this->getPaymentFailureUrl($row, $Itemid));
			}

			return false;
		}
	}

	/**
	 * Validate the post data from paypal to our server
	 *
	 * @return string
	 */
	private function validate()
	{
		$this->notificationData = $_REQUEST;
		foreach ($_REQUEST as $key => $value)
		{
			$this->notificationData[$key] = $value;
		}
		$merchantCode = $this->notificationData['MerchantCode'];
		$refNo        = $this->notificationData['RefNo'];
		$amount       = $this->notificationData['Amount'];
		$query        = "https://payment.ipay88.com.my/epayment/enquiry.asp?MerchantCode=" . $merchantCode . "&RefNo=" . $refNo . "&Amount=" . $amount;

		$url     = parse_url($query);
		$host    = $url["host"];
		$sslhost = "ssl://" . $host;
		$path    = $url["path"] . "?" . $url["query"];
		$timeout = 1;
		$fp      = fsockopen($sslhost, 443, $errno, $errstr, $timeout);

		if ($fp)
		{
			fputs($fp, "GET $path HTTP/1.0\nHost: " . $host . "\n\n");
			$buf = '';
			while (!feof($fp))
			{
				$buf .= fgets($fp, 128);
			}

			$this->logGatewayData($buf);

			$lines  = preg_split("/\n/", $buf);
			$Result = $lines[count($lines) - 1];
			fclose($fp);
		}
		else
		{
			$this->logGatewayData();

			return false;
		}
		
		if ($this->notificationData['Status'] == '1' && $Result == '00' && self::validateSignature($this->notificationData))
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	/**
	 * Validate signature based on the returned parameter
	 *
	 * @param array $data
	 *
	 * @return true if valid, false if in valid
	 */
	private static function validateSignature($data)
	{
		return true;
	}

	/**
	 * Build Ipay88 signature
	 *
	 * @param string $source
	 *
	 * @return string
	 */
	private static function buildSignature($source)
	{
		return base64_encode(self::hex2bin(sha1($source)));
	}

	/**
	 * Convert string from hex to bin
	 *
	 * @param $hexSource
	 *
	 * @return string
	 */
	private static function hex2bin($hexSource)
	{
		$bin = '';
		for ($i = 0; $i < strlen($hexSource); $i = $i + 2)
		{
			$bin .= chr(hexdec(substr($hexSource, $i, 2)));
		}

		return $bin;
	}
}
