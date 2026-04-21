<?php

/**
 * General Configuration
 *
 * All of your system's general configuration settings go in here.
 * You can see a list of the default settings in craft/app/etc/config/defaults/general.php
 */

 return array(
     '*' => array(
         'omitScriptNameInUrls' => true
     ),

     'radiem.dev' => array(
          'devMode' => true,
          'siteUrl' => array(
                'fr-ca' => 'http://radiem.dev/',
                'en-ca' => 'http://radiem.dev/en/'
            )
     ),

     'radiem.ca' => array(
          'devMode' => false,
          'siteUrl' => array(
                'fr_ca' => 'http://radiem.ca/',
                'en_ca' => 'http://radiem.ca/en/'
            ),
            'isSystemOn' => true
     ),
	'www.radiem.ca' => array(
          'devMode' => false,
          'siteUrl' => array(
                'fr_ca' => 'http://radiem.ca/',
                'en_ca' => 'http://radiem.ca/en/'
            ),
            'isSystemOn' => true
     ),
     'dev.radiem.ca' => array(
          'devMode' => true,
          'siteUrl' => array(
                'fr_ca' => 'http://dev.radiem.ca/',
                'en_ca' => 'http://dev.radiem.ca/en/'
            ),
            'isSystemOn' => false
     )
 );
