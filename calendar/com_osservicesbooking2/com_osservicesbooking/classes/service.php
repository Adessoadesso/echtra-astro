<?php

/*------------------------------------------------------------------------
# service.php - Ossolution Services Booking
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

class OSappscheduleService{
	/**
	 * Osproperty default
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task)
	{
		switch ($task)
		{
			case "service_listing":
                OSappscheduleService::servicesListing($option);
			break;
            case "service_listallitems":
                OSappscheduleService::itemsListing($option);
            break;
            case "service_calendarview":
                OSappscheduleService::calendarView();
                break;
		}
	}

    /**
     * This static function is used to show Calendar
     */
	static function calendarView()
	{
        global $mainframe,$configClass,$jinput;
        $document = Factory::getApplication()->getDocument();
        $id = $jinput->getInt('id',0);
		$vid = $jinput->getInt('vid',0);
        if($id > 0)
		{
            $menus = Factory::getApplication()->getMenu();
            $menu = $menus->getActive();
            $year = $jinput->getInt('year',date("Y",time()));
            $month =  intval($jinput->getInt('month',date("m",time())));
            $params = new Registry() ;
            if (is_object($menu)) 
			{
                $params = $menu->getParams();
				if($params->get('show_page_heading') == 1)
				{
					if($params->get('page_title') != "")
					{
						$document->setTitle($params->get('page_title'));
					}
					else
					{
						$document->setTitle(Text::_('OS_CALENDAR_VIEW'));
					}
				}
            }
			else
			{
                $document->setTitle(Text::_('OS_CALENDAR_VIEW'));
            }
            HTML_OsAppscheduleService::showCalendarView($id,$vid,$year,$month,$params);
        }
        //else do nothing
    }

    /**
     * List Services
     *
     */
    static function servicesListing()
	{
        global $mainframe,$configClass, $jinput;
        $document		= Factory::getApplication()->getDocument();
        $menus			= Factory::getApplication()->getMenu();
        $menu			= $menus->getActive();
        $list_type		= 0;
		$category_id	= $jinput->getInt('category_id',0);
		$catSql			= "";
		if($category_id > 0)
		{
			$catSql		= " category_id = '$category_id'";
		}
		$params			= new Registry() ;
        if (is_object($menu)) 
		{
            $params = $menu->getParams();
            if($params->get('page_title') != "")
			{
                $document->setTitle($params->get('page_title'));
            }
			else
			{
                $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_SERVICES'));
            }
            $list_type = $params->get('list_type',0);
			$introtext = $params->get('introtext','');
        }
		else
		{
            $document->setTitle($configClass['business_name'].' | '.Text::_('OS_LIST_ALL_SERVICES'));
        }
        $db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__app_sch_services'))
			->where($db->quoteName('published') . ' = ' . $db->quote('1') . HelperOSappscheduleCommon::returnAccessSql(''))
			->order($db->quoteName('ordering'));

		if (!empty($catSql)) {
			$query->where($catSql);
		}

		$db->setQuery($query);
        $services = $db->loadObjectList();
        HTML_OsAppscheduleService::listServices($services,$params,$list_type,$category_id,$introtext);
    }

    static function itemsListing($option)
	{
        global $mainframe,$configClass;
        $document			= Factory::getApplication()->getDocument();
        $menus				= Factory::getApplication()->getMenu();
        $menu				= $menus->getActive();
        $show_category		= 0;
        $show_service		= 0;
        $show_employee		= 0;
        if (is_object($menu)) 
		{
            $params = $menu->getParams();
            if($params->get('page_title') != "")
			{
                $document->setTitle($params->get('page_title'));
            }
            $show_category	= $params->get('show_category',0);
            $show_service	= $params->get('show_service',0);
            $show_employee	= $params->get('show_employee',0);
            $max_category	= $params->get('max_category',0);
            $max_service	= $params->get('max_service',0);
            $max_employee	= $params->get('max_employee',0);
			$introtext		= $params->get('introtext','');

        }
        $db = Factory::getContainer()->get('db');
        $services = array();
        $employees = array();
        $categories = array();
        if ($show_service == 1) {
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__app_sch_services'))
				->where($db->quoteName('published') . ' = ' . $db->quote('1') .HelperOSappscheduleCommon::returnAccessSql(''))
				->order($db->quoteName('ordering'))
				->setLimit((int)$max_service);
			
			$db->setQuery($query);
			$services = $db->loadObjectList();
		}

		if ($show_category == 1) {
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__app_sch_categories'))
				->where($db->quoteName('published') . ' = ' . $db->quote('1'))
				->order($db->quoteName('ordering'))
				->setLimit((int)$max_category);
			
			$db->setQuery($query);
			$categories = $db->loadObjectList();
		}

		if ($show_employee == 1) {
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__app_sch_employee'))
				->where($db->quoteName('published') . ' = ' . $db->quote('1'))
				->order($db->quoteName('employee_name'))
				->setLimit((int)$max_employee);
			
			$db->setQuery($query);
			$employees = $db->loadObjectList();
		}

        HTML_OsAppscheduleService::listItems($services,$categories,$employees,$show_category,$show_service,$show_employee,$params,$introtext);
    }
}
?>
