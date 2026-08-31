<?php
/**
 * @package     OS Services Booking
 * @subpackage  com_osservicesbooking
 *
 * @copyright   Copyright (C) 2025 Joom Donation. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

/**
 * OSServices Email Helper Class
 *
 * @since  1.0.0
 */
class OSBHelperEmail
{
    /**
     * Default email templates array
     * @var array
     */
    private static $defaultTemplates = null;

    /**
     * Get default templates data
     *
     * @return array
     */
    private static function getDefaultTemplates()
    {
        if (self::$defaultTemplates === null) {
            // Load from JSON file or define here
            self::$defaultTemplates = require __DIR__ . '/email_templates.php';
        }
        
        return self::$defaultTemplates;
    }

    /**
     * Install default email templates during component installation
     *
     * @return  boolean  True on success, false on failure
     */
    public static function installDefaultTemplates()
	{
		try {
			$db = Factory::getContainer()->get('db');
			$templates = self::getDefaultTemplates();
			
			foreach ($templates as $template) {
				// Check if email_key already exists
				$query = $db->getQuery(true)
					->select('COUNT(*)')
					->from($db->quoteName('#__app_sch_emails'))
					->where($db->quoteName('email_key') . ' = ' . $db->quote($template['email_key']));
				$db->setQuery($query);
				$exists = $db->loadResult();
				
				// Only insert if email_key doesn't exist
				if (!$exists) {
					$columns = array('email_key', 'email_subject', 'email_content', 'published');
					$values = array(
						$db->quote($template['email_key']),
						$db->quote($template['email_subject']),
						$db->quote($template['email_content']),
						1
					);
					
					$query = $db->getQuery(true)
						->insert($db->quoteName('#__app_sch_emails'))
						->columns($db->quoteName($columns))
						->values(implode(',', $values));
					
					$db->setQuery($query);
					$db->execute();
				}
			}
			
			return true;
		} catch (Exception $e) {
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}


    /**
     * Reset single email template to default
     *
     * @param   string  $emailKey  The email key to reset
     * @return  boolean  True on success, false on failure
     */
    public static function resetEmailTemplate($emailKey)
    {
        try {
            $templates = self::getDefaultTemplates();
            
            // Find template with matching key
            $template = null;
            foreach ($templates as $t) {
                if ($t['email_key'] === $emailKey) {
                    $template = $t;
                    break;
                }
            }
            
            if (!$template) {
                throw new Exception(Text::sprintf('COM_OSSERVICESBOOKING_EMAIL_TEMPLATE_NOT_FOUND', $emailKey));
            }
            
            $db = Factory::getContainer()->get('db');
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__app_sch_emails'))
                ->set([
                    $db->quoteName('email_subject') . ' = ' . $db->quote($template['email_subject']),
                    $db->quoteName('email_content') . ' = ' . $db->quote($template['email_content'])
                ])
                ->where($db->quoteName('email_key') . ' = ' . $db->quote($emailKey));
            
            $db->setQuery($query);
            return $db->execute();
            
        } catch (Exception $e) {
            Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
            return false;
        }
    }

    /**
     * Reset all email templates to default
     *
     * @return  boolean  True on success, false on failure
     */
    public static function resetAllEmailTemplates()
    {
        try {
            $db = Factory::getContainer()->get('db');
            
            // First delete all existing templates
            $query = $db->getQuery(true)
                ->delete($db->quoteName('#__app_sch_emails'));
            $db->setQuery($query);
            $db->execute();
            
            // Then install default templates
            return self::installDefaultTemplates();
            
        } catch (Exception $e) {
            Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
            return false;
        }
    }

    /**
     * Get email template from database
     *
     * @param   string  $emailKey  The email key identifier
     * @return  object|false  The email template object or false if not found
     */
    public static function getEmailTemplate($emailKey)
    {
        try {
            $db = Factory::getContainer()->get('db');
            $query = $db->getQuery(true)
                ->select('*')
                ->from($db->quoteName('#__app_sch_emails'))
                ->where($db->quoteName('email_key') . ' = ' . $db->quote($emailKey));
            
            $db->setQuery($query);
            return $db->loadObject();
            
        } catch (Exception $e) {
            Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
            return false;
        }
    }
}
