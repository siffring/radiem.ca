<?php

/**
 * Database Configuration
 *
 * All of your system's database configuration settings go in here.
 * You can see a list of the default settings in craft/app/etc/config/defaults/db.php
 */


 return array(
     '*' => array(

     ),

     'radiem.dev' => array(
	 	'server' => 'localhost',
	 	'user' => 'radiem',
	 	'password' => '21122112',
	 	'database' => 'radiem',
	 	'tablePrefix' => 'craft'
     ),
	 'radiem.ddev.site' => array(
	 	'server' => 'db',
	 	'user' => 'db',
	 	'password' => 'db',
	 	'database' => 'db',
	 	'tablePrefix' => 'craft'
     ),
     'radiem.ca' => array(
	   'server' => 'localhost',
	   'user' => 'av06035',
	   'password' => '2F4Ve.Gyb6aWx',
	   'database' => 'av06035_radiem',
	   'tablePrefix' => 'craft'
     )
 );
