<?php
/**
 * @version        5.6.0
 * @package        Joomla
 * @subpackage     Joom Donation
 * @author         Tuan Pham Ngoc
 * @copyright      Copyright (C) 2009 - 2025 Ossolution Team
 * @license        GNU/GPL, see LICENSE.php
 */
defined('_JEXEC') or die();
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;


require_once JPATH_ROOT . '/administrator/components/com_osservicesbooking/helpers/helper.php';

class OSBHelperRoute
{

	protected static $config;

	protected static $lookup;

	protected static $events;

	/**
	 *
	 * Function to get View Route
	 *
	 * @param string $view (cart, checkout)
	 *
	 * @return string
	 */
	public static function getViewRoute($view, $itemId)
	{
		//Create the link
		$link = 'index.php?option=com_osservicesbooking&view=' . $view;
		if ($item = self::findView($view, $itemId))
		{
			$link .= '&Itemid=' . $item;
		}

		return $link;
	}

	/**
	 * Find item id variable corresponding to the view
	 *
	 * @param $view
	 *
	 * @return int
	 */
	public static function findView($view, $itemId)
	{
		$needles = array($view => array(0));
		if ($item = self::findItem($needles, $itemId))
		{
			return $item;
		}
		else
		{
			return 0;
		}
	}

	/**
	 *
	 * Function to find Itemid
	 *
	 * @param string $needles
	 *
	 * @return int
	 */
	public static function findItem($needles = [], $itemId = 0)
	{
		
		$app   = Factory::getApplication();
		$menus = $app->getMenu('site');

		$tempArr = [];

		// Prepare the reverse lookup array.
		if (self::$lookup === null)
		{
			self::$lookup = array();
			$component    = ComponentHelper::getComponent('com_osservicesbooking');
			$items        = $menus->getItems('component_id', $component->id);
			foreach ($items as $item)
			{
				if (isset($item->query) && isset($item->query['view']))
				{
					$view = $item->query['view'];
					if (!isset(self::$lookup[$view]))
					{
						self::$lookup[$view] = array();
					}
					
					if (isset($view) && $view == "default")
					{
						self::$lookup[$view][0] = $item->id;
					}
					else
					{
						self::$lookup[$view][0] = $item->id;
					}
					
				}
				$tempArr[] = $item->id;
			}
		}

		if ($needles)
		{
			foreach ($needles as $view => $ids)
			{
				if (isset(self::$lookup[$view]))
				{
					foreach ($ids as $id)
					{
						if (isset(self::$lookup[$view][(int) $id]))
						{
							return self::$lookup[$view][(int) $id];
						}
					}
				}
			}
		}

		if($itemId > 0 && in_array($itemId, $tempArr))
		{

			//Return default item id
			return $itemId;
		}
		else
		{
			return $tempArr[0];
		}
	}
}
