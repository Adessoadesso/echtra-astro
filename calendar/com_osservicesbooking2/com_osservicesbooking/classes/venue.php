<?php

/*------------------------------------------------------------------------
# venue.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;
use Joomla\CMS\Language\Text;

class OSappscheduleVenueFnt{
	/**
	 * Default function
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task){
		global $mainframe;
		$mainframe = Factory::getApplication();
		switch ($task){
			default:
			case "venue_listing":
				OSappscheduleVenueFnt::listVenues();
			break;
		}
	}
	
	/**
	 * List Categories
	 *
	 */
	static function listVenues(){
		global $mainframe,$configClass;
		$document = Factory::getApplication()->getDocument();
		$menus = Factory::getApplication()->getMenu();
		$menu = $menus->getActive();
		$params = new Registry() ;
		if (is_object($menu)) 
		{
	        $params = $menu->getParams();
            if($params->get('page_title') != "")
			{
                $document->setTitle($params->get('page_title'));
            }
			else
			{
                $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_VENUES'));
            }
			$introtext		= $params->get('introtext','');
		}
		else
		{
            $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_VENUES'));
        }
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_venues where published = '1' ". HelperOSappscheduleCommon::returnAccessSql('')." order by address");
		$venues = $db->loadObjectList();
		if(count($venues) > 0)
		{
			foreach ($venues as $venue)
			{
				$db->setQuery("Select a.* from #__app_sch_services as a inner join #__app_sch_venue_services as b on b.sid = a.id where b.vid = '$venue->id'");
				$services = $db->loadObjectList();
				$service_str = "";
				if(count($services) > 0)
				{
					$tempArr = array();
					foreach ($services as $service)
					{
						$tempArr[] = OSBHelper::getLanguageFieldValue($service,'service_name');
					}
					$service_str = implode(", ",$tempArr);
				}
				$venue->services = $service_str;
			}
		}
		HTML_OSappscheduleVenueFnt::listVenues($venues,$params,$introtext);
	}
}
?>
