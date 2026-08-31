<?php

/**
 * @package            Joomla
 * @subpackage         OS Services Booking
 * @author             Dang Thuc Dam
 * @copyright          Copyright (C) 2012 - 2025 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */


use Joomla\CMS\Factory; 
class OsbHelperBootstrap
{
	/**
	 * Twitter bootstrap version, default 2
	 * @var string
	 */
	protected $bootstrapVersion;

	/**
	 * The class mapping to map between twitter bootstrap 2 and twitter bootstrap 3
	 * @var string
	 */
	protected static $classMaps;

	/**
	 * Constructor, initialize the classmaps array
	 *
	 * @param int $bootstrapVersion
	 */
	public function __construct($bootstrapVersion)
	{
		if (empty($bootstrapVersion))
		{
			$bootstrapVersion = 4;
		}
		if(OSBHelper::isJoomla4() && Factory::getApplication()->isClient('administrator'))
		{
			$bootstrapVersion = 4;
		}
		$this->bootstrapVersion = $bootstrapVersion;
		if ($bootstrapVersion == 4)
        {
            self::$classMaps = array(
                'row-fluid'          => 'row',
				'span1'              => 'col-md-1',
				'span2'              => 'col-md-2',
				'span3'              => 'col-md-3',
				'span4'              => 'col-md-4',
				'span5'              => 'col-md-5',
				'span6'              => 'col-md-6',
				'span7'              => 'col-md-7',
				'span8'              => 'col-md-8',
				'span9'              => 'col-md-9',
				'span10'             => 'col-md-10',
				'span11'             => 'col-md-11',
				'span12'             => 'col-md-12',
                'pull-left'       => 'float-left',
                'pull-right'      => 'float-right',
                'btn'             => 'btn btn-secondary',
                'btn-mini'        => 'btn-xs',
                'btn-small'       => 'btn-sm',
                'btn-large'       => 'btn-lg',
                'btn-inverse'     => 'btn-primary',
                'visible-phone'   => 'd-block d-sm-none',
                'visible-tablet'  => 'visible-sm',
                'visible-desktop' => 'd-block d-md-none',
                'hidden-phone'    => 'd-none d-sm-block',
                'hidden-tablet'   => 'd-sm-none',
                'hidden-desktop'  => 'd-md-none hidden-lg',
                'control-group'   => 'form-group form-row row',
                'input-prepend'   => 'input-group-prepend',
                'input-append'    => 'input-group-append',
                'add-on'          => 'input-group-text',
                'img-polaroid'    => 'img-thumbnail',
                'control-label'   => 'col-md-3 form-control-label',
                'controls'        => 'col-md-9',
                'img-rounded'	  => 'rounded',
                'btn'			  => 'btn btn-light',
                'input-small'     => 'form-control ',
                'input-medium'    => 'form-control ',
                'input-large'     => 'form-control ',
				'input-mini'      => 'form-control ',
				'inputbox'		  => 'form-control',
                'icon-tag'        => 'fa fa-tag',
                'icon-phone'      => 'fa fa-phone',
                'icon-mail'       => 'fa fa-envelope',
            );
        }
		elseif($bootstrapVersion == 5)
		{
			self::$classMaps = array(
				'row-fluid'            => 'uk-container uk-grid',
				'span2'                => 'uk-width-1-6@s',
				'span3'                => 'uk-width-1-4@s',
				'span4'                => 'uk-width-1-3@s',
				'span5'                => 'uk-width-1-2@s',
				'span6'                => 'uk-width-1-2@s',
				'span7'                => 'uk-width-1-2@s',
				'span8'                => 'uk-width-2-3@s',
				'span9'                => 'uk-width-3-4@s',
				'span10'               => 'uk-width-5-6@s',
				'span12'               => 'uk-width-1-1',
				// Form classes
				'form'                 => 'uk-form-stacked',
				'form form-horizontal' => 'uk-form-horizontal',
				'form-horizontal'      => 'uk-form-horizontal',
				'control-group'        => 'control-group uk-clearfix',
				'control-label'        => 'uk-form-label',
				'controls'             => 'uk-form-controls uk-form-controls-text eb-form-control',
				// Button classes
				'btn'                  => 'uk-button uk-button-default',
				'btn-primary'          => 'uk-button-primary',
				'btn-info'             => 'uk-button uk-button-default',
				'btn-success'          => 'uk-button-primary',
				'btn-warning'          => 'uk-button-danger',
				'btn-danger'           => 'uk-button-danger',
				'btn-inverse'          => 'uk-button-secondary',
				'btn-link'             => 'uk-button-link',
				// Image classes
				'thumbnail'            => 'thumbnail',
				'img-polaroid'         => 'img-polaroid',
				'img-rounded'          => 'img-rounded',
				'img-circle'           => 'img-circle',
				'img-responsive'       => 'img-responsive-bs2',
				// Table classes
				'table'                => 'uk-table',
				'table-striped'        => 'uk-table-striped',
				'table-bordered'       => 'uk-table-divider',
				'table-condensed'      => 'uk-table-small',
				'table-hover'          => 'uk-table-hover',
				// Badge classes
				'badge'                => 'uk-badge',
				'badge-success'        => 'uk-label-success',
				'badge-warning'        => 'uk-label-warning',
				'badge-info'           => 'uk-badge',
				'badge-danger'         => 'uk-label-danger',
				// Text classes
				'text-muted'           => 'uk-text-muted',
				'text-warning'         => 'uk-text-warning',
				'text-error'           => 'uk-text-danger',
				'text-info'            => 'uk-text-primary',
				'text-success'         => 'uk-text-success',
				// Text Alignment
				'text-left'            => 'uk-text-left',
				'text-center'          => 'uk-text-center',
				'text-right'           => 'uk-text-right',
				// Form input sizes
				'input-mini'           => 'input-mini',
				'input-small'          => 'input-small',
				'input-medium'         => 'input-medium',
				'input-large'          => 'input-large',
				'input-xlarge'         => 'input-xlarge',
				'input-xxlarge'        => 'input-xxlarge',
				// Button sizes
				'btn-mini'             => 'uk-button-small',
				'btn-small'            => 'uk-button-small',
				'btn-large'            => 'uk-button-large',
				// Responsive utilities
				'visible-phone'        => 'uk-visible@s',
				'visible-tablet'       => 'uk-visible@m',
				'visible-desktop'      => 'uk-visible@l',
				'hidden-phone'         => 'uk-visible@s',
				'hidden-tablet'        => 'uk-visible@m',
				'hidden-desktop'       => 'uk-visible@l',
				// Utility classes
				'pull-left'            => 'uk-float-left',
				'pull-right'           => 'uk-float-right',
				'clearfix'             => 'uk-clearfix',
				'input-prepend'        => 'input-prepend',
				'input-append'         => 'input-append',
				'add-on'               => 'add-on',
				'nav'                  => 'uk-nav',
				'nav-pills'            => 'uk-navbar',
				'nav-stacked'          => 'nav-stacked',
				'nav-tabs'             => 'nav-tabs',
				'eb-one-one'           => 'uk-width-1-1@s',
				'eb-one-half'          => 'uk-width-1-2@s',
				'eb-one-third'         => 'uk-width-1-3@s',
				'eb-two-thirds'        => 'uk-width-2-3@s',
				'eb-one-quarter'       => 'uk-width-1-4@s',
				'eb-two-quarters'      => 'uk-width-1-2@s',
				'eb-three-quarters'    => 'uk-width-3-4@s',
				// Background Color classes
				'bg-primary'           => 'uk-background-primary'
			);
		}
	}

	/**
	 * Get the mapping of a given class
	 *
	 * @param $class The input class
	 *
	 * @return string The mapped class
	 */
	public function getClassMapping($class)
	{
		if (isset(self::$classMaps[$class]))
		{
			return self::$classMaps[$class];
		}

		// Handle icon class
		if (strpos($class, 'icon-') !== false)
		{
			if ($this->bootstrapVersion == 2)
			{
				return $class;
			}
			else
			{
				$icon = substr($class, 5);

				return "glyphicon glyphicon-$icon fa fa-$icon";
			}
		}

		// Not found, this class is for twitter bootstrap 3 only

		if ($this->bootstrapVersion == 3 || $this->bootstrapVersion == 4)
		{
			return $class;
		}
		else
		{
			return;
		}

	}
}
