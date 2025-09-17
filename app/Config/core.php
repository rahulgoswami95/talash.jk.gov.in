<?php
/**
 * This is core configuration file.
 *
 * Use it to configure core behavior of Cake.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Config
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

//setLocale(LC_ALL, 'deu');
//Configure::write('Config.language', 'deu');

/**
 * CakePHP Debug Level:
 *
 * Production Mode:
 * 	0: No error messages, errors, or warnings shown. Flash messages redirect.
 *
 * Development Mode:
 * 	1: Errors and warnings shown, model caches refreshed, flash messages halted.
 * 	2: As in 1, but also with full debug messages and SQL output.
 *
 * In production mode, flash messages redirect after a time interval.
 * In development mode, you need to click the flash message to continue.
 */
	Configure::write('debug', 0);

/**
 * Configure the Error handler used to handle errors for your application. By default
 * ErrorHandler::handleError() is used. It will display errors using Debugger, when debug > 0
 * and log errors with CakeLog when debug = 0.
 *
 * Options:
 *
 * - `handler` - callback - The callback to handle errors. You can set this to any callable type,
 *   including anonymous functions.
 *   Make sure you add App::uses('MyHandler', 'Error'); when using a custom handler class
 * - `level` - integer - The level of errors you are interested in capturing.
 * - `trace` - boolean - Include stack traces for errors in log files.
 *
 * @see ErrorHandler for more information on error handling and configuration.
 */
	Configure::write('Error', array(
		'handler' => 'ErrorHandler::handleError',
		'level' => E_ALL & ~E_DEPRECATED,
		'trace' => true
	));

/**
 * Configure the Exception handler used for uncaught exceptions. By default,
 * ErrorHandler::handleException() is used. It will display a HTML page for the exception, and
 * while debug > 0, framework errors like Missing Controller will be displayed. When debug = 0,
 * framework errors will be coerced into generic HTTP errors.
 *
 * Options:
 *
 * - `handler` - callback - The callback to handle exceptions. You can set this to any callback type,
 *   including anonymous functions.
 *   Make sure you add App::uses('MyHandler', 'Error'); when using a custom handler class
 * - `renderer` - string - The class responsible for rendering uncaught exceptions. If you choose a custom class you
 *   should place the file for that class in app/Lib/Error. This class needs to implement a render method.
 * - `log` - boolean - Should Exceptions be logged?
 * - `extraFatalErrorMemory` - integer - Increases memory limit at shutdown so fatal errors are logged. Specify
 *   amount in megabytes or use 0 to disable (default: 4 MB)
 * - `skipLog` - array - list of exceptions to skip for logging. Exceptions that
 *   extend one of the listed exceptions will also be skipped for logging.
 *   Example: `'skipLog' => array('NotFoundException', 'UnauthorizedException')`
 *
 * @see ErrorHandler for more information on exception handling and configuration.
 */
	Configure::write('Exception', array(
		'handler' => 'ErrorHandler::handleException',
		'renderer' => 'ExceptionRenderer',
		'log' => true
	));

/**
 * Application wide charset encoding
 */
	Configure::write('App.encoding', 'UTF-8');

/**
 * To configure CakePHP *not* to use mod_rewrite and to
 * use CakePHP pretty URLs, remove these .htaccess
 * files:
 *
 * /.htaccess
 * /app/.htaccess
 * /app/webroot/.htaccess
 *
 * And uncomment the App.baseUrl below. But keep in mind
 * that plugin assets such as images, CSS and JavaScript files
 * will not work without URL rewriting!
 * To work around this issue you should either symlink or copy
 * the plugin assets into you app's webroot directory. This is
 * recommended even when you are using mod_rewrite. Handling static
 * assets through the Dispatcher is incredibly inefficient and
 * included primarily as a development convenience - and
 * thus not recommended for production applications.
 */
	//Configure::write('App.baseUrl', env('SCRIPT_NAME'));

/**
 * To configure CakePHP to use a particular domain URL
 * for any URL generation inside the application, set the following
 * configuration variable to the http(s) address to your domain. This
 * will override the automatic detection of full base URL and can be
 * useful when generating links from the CLI (e.g. sending emails)
 */
	//Configure::write('App.fullBaseUrl', 'http://example.com');

/**
 * Web path to the public images directory under webroot.
 * If not set defaults to 'img/'
 */
	//Configure::write('App.imageBaseUrl', 'img/');

/**
 * Web path to the CSS files directory under webroot.
 * If not set defaults to 'css/'
 */
	//Configure::write('App.cssBaseUrl', 'css/');

/**
 * Web path to the js files directory under webroot.
 * If not set defaults to 'js/'
 */
	//Configure::write('App.jsBaseUrl', 'js/');

/**
 * Uncomment the define below to use CakePHP prefix routes.
 *
 * The value of the define determines the names of the routes
 * and their associated controller actions:
 *
 * Set to an array of prefixes you want to use in your application. Use for
 * admin or other prefixed routes.
 *
 * 	Routing.prefixes = array('admin', 'manager');
 *
 * Enables:
 *	`admin_index()` and `/admin/controller/index`
 *	`manager_index()` and `/manager/controller/index`
 */
	//Configure::write('Routing.prefixes', array('admin'));

/**
 * Turn off all caching application-wide.
 */
	//Configure::write('Cache.disable', true);

/**
 * Enable cache checking.
 *
 * If set to true, for view caching you must still use the controller
 * public $cacheAction inside your controllers to define caching settings.
 * You can either set it controller-wide by setting public $cacheAction = true,
 * or in each action using $this->cacheAction = true.
 */
	//Configure::write('Cache.check', true);

/**
 * Enable cache view prefixes.
 *
 * If set it will be prepended to the cache name for view file caching. This is
 * helpful if you deploy the same application via multiple subdomains and languages,
 * for instance. Each version can then have its own view cache namespace.
 * Note: The final cache file name will then be `prefix_cachefilename`.
 */
	//Configure::write('Cache.viewPrefix', 'prefix');

/**
 * Session configuration.
 *
 * Contains an array of settings to use for session configuration. The defaults key is
 * used to define a default preset to use for sessions, any settings declared here will override
 * the settings of the default config.
 *
 * ## Options
 *
 * - `Session.cookie` - The name of the cookie to use. Defaults to 'CAKEPHP'
 * - `Session.timeout` - The number of minutes you want sessions to live for. This timeout is handled by CakePHP
 * - `Session.cookieTimeout` - The number of minutes you want session cookies to live for.
 * - `Session.checkAgent` - Do you want the user agent to be checked when starting sessions? You might want to set the
 *    value to false, when dealing with older versions of IE, Chrome Frame or certain web-browsing devices and AJAX
 * - `Session.defaults` - The default configuration set to use as a basis for your session.
 *    There are four builtins: php, cake, cache, database.
 * - `Session.handler` - Can be used to enable a custom session handler. Expects an array of callables,
 *    that can be used with `session_save_handler`. Using this option will automatically add `session.save_handler`
 *    to the ini array.
 * - `Session.autoRegenerate` - Enabling this setting, turns on automatic renewal of sessions, and
 *    sessionids that change frequently. See CakeSession::$requestCountdown.
 * - `Session.cacheLimiter` - Configure the cache control headers used for the session cookie.
 *   See http://php.net/session_cache_limiter for accepted values.
 * - `Session.ini` - An associative array of additional ini values to set.
 *
 * The built in defaults are:
 *
 * - 'php' - Uses settings defined in your php.ini.
 * - 'cake' - Saves session files in CakePHP's /tmp directory.
 * - 'database' - Uses CakePHP's database sessions.
 * - 'cache' - Use the Cache class to save sessions.
 *
 * To define a custom session handler, save it at /app/Model/Datasource/Session/<name>.php.
 * Make sure the class implements `CakeSessionHandlerInterface` and set Session.handler to <name>
 *
 * To use database sessions, run the app/Config/Schema/sessions.php schema using
 * the cake shell command: cake schema create Sessions
 */
	Configure::write('Session', array(
		'defaults' => 'database',
                'timeout' => '20', //Added to destroy the session in 20 minutes (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
                'autoRegenerate' => true //Added to regenerate the session time of 20 minute if used refreshed page (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
	));

/**
 * A random string used in security hashing methods.
 */
	Configure::write('Security.salt', 'DYhG93b0qyJfIxfs2guVoUubWwvniR2G0FgaC9mi1');

/**
 * A random numeric string (digits only) used to encrypt/decrypt strings.
 */
	Configure::write('Security.cipherSeed', '768593096574535424967496836451');

/**
 * Apply timestamps with the last modified time to static assets (js, css, images).
 * Will append a query string parameter containing the time the file was modified. This is
 * useful for invalidating browser caches.
 *
 * Set to `true` to apply timestamps when debug > 0. Set to 'force' to always enable
 * timestamping regardless of debug value.
 */
	//Configure::write('Asset.timestamp', true);

/**
 * Compress CSS output by removing comments, whitespace, repeating tags, etc.
 * This requires a/var/cache directory to be writable by the web server for caching.
 * and /vendors/csspp/csspp.php
 *
 * To use, prefix the CSS link URL with '/ccss/' instead of '/css/' or use HtmlHelper::css().
 */
	//Configure::write('Asset.filter.css', 'css.php');

/**
 * Plug in your own custom JavaScript compressor by dropping a script in your webroot to handle the
 * output, and setting the config below to the name of the script.
 *
 * To use, prefix your JavaScript link URLs with '/cjs/' instead of '/js/' or use JsHelper::link().
 */
	//Configure::write('Asset.filter.js', 'custom_javascript_output_filter.php');

/**
 * The class name and database used in CakePHP's
 * access control lists.
 */
	Configure::write('Acl.classname', 'DbAcl');
	Configure::write('Acl.database', 'default');

/**
 * Uncomment this line and correct your server timezone to fix
 * any date & time related errors.
 */
	//date_default_timezone_set('UTC');

/**
 * `Config.timezone` is available in which you can set users' timezone string.
 * If a method of CakeTime class is called with $timezone parameter as null and `Config.timezone` is set,
 * then the value of `Config.timezone` will be used. This feature allows you to set users' timezone just
 * once instead of passing it each time in function calls.
 */
	//Configure::write('Config.timezone', 'Europe/Paris');

/**
 * Cache Engine Configuration
 * Default settings provided below
 *
 * File storage engine.
 *
 * 	 Cache::config('default', array(
 *		'engine' => 'File', //[required]
 *		'duration' => 3600, //[optional]
 *		'probability' => 100, //[optional]
 * 		'path' => CACHE, //[optional] use system tmp directory - remember to use absolute path
 * 		'prefix' => 'cake_', //[optional]  prefix every cache file with this string
 * 		'lock' => false, //[optional]  use file locking
 * 		'serialize' => true, //[optional]
 * 		'mask' => 0664, //[optional]
 *	));
 *
 * APC (http://pecl.php.net/package/APC)
 *
 * 	 Cache::config('default', array(
 *		'engine' => 'Apc', //[required]
 *		'duration' => 3600, //[optional]
 *		'probability' => 100, //[optional]
 * 		'prefix' => Inflector::slug(APP_DIR) . '_', //[optional]  prefix every cache file with this string
 *	));
 *
 * Xcache (http://xcache.lighttpd.net/)
 *
 * 	 Cache::config('default', array(
 *		'engine' => 'Xcache', //[required]
 *		'duration' => 3600, //[optional]
 *		'probability' => 100, //[optional]
 *		'prefix' => Inflector::slug(APP_DIR) . '_', //[optional] prefix every cache file with this string
 *		'user' => 'user', //user from xcache.admin.user settings
 *		'password' => 'password', //plaintext password (xcache.admin.pass)
 *	));
 *
 * Memcached (http://www.danga.com/memcached/)
 *
 * Uses the memcached extension. See http://php.net/memcached
 *
 * 	 Cache::config('default', array(
 *		'engine' => 'Memcached', //[required]
 *		'duration' => 3600, //[optional]
 *		'probability' => 100, //[optional]
 * 		'prefix' => Inflector::slug(APP_DIR) . '_', //[optional]  prefix every cache file with this string
 * 		'servers' => array(
 * 			'127.0.0.1:11211' // localhost, default port 11211
 * 		), //[optional]
 * 		'persistent' => 'my_connection', // [optional] The name of the persistent connection.
 * 		'compress' => false, // [optional] compress data in Memcached (slower, but uses less memory)
 *	));
 *
 *  Wincache (http://php.net/wincache)
 *
 * 	 Cache::config('default', array(
 *		'engine' => 'Wincache', //[required]
 *		'duration' => 3600, //[optional]
 *		'probability' => 100, //[optional]
 *		'prefix' => Inflector::slug(APP_DIR) . '_', //[optional]  prefix every cache file with this string
 *	));
 */

/**
 * Configure the cache handlers that CakePHP will use for internal
 * metadata like class maps, and model schema.
 *
 * By default File is used, but for improved performance you should use APC.
 *
 * Note: 'default' and other application caches should be configured in app/Config/bootstrap.php.
 *       Please check the comments in bootstrap.php for more info on the cache engines available
 *       and their settings.
 */
$engine = 'File';

// In development mode, caches should expire quickly.
$duration = '+999 days';
if (Configure::read('debug') > 0) {
	$duration = '+10 seconds';
}

// Prefix each application on the same server with a different string, to avoid Memcache and APC conflicts.
$prefix = 'myapp_';

/**
 * Configure the cache used for general framework caching. Path information,
 * object listings, and translation cache files are stored with this configuration.
 */
Cache::config('_cake_core_', array(
	'engine' => $engine,
	'prefix' => $prefix . 'cake_core_',
	'path' => CACHE . 'persistent' . DS,
	'serialize' => ($engine === 'File'),
	'duration' => $duration
));

/**
 * Configure the cache for model and datasource caches. This cache configuration
 * is used to store schema descriptions, and table listings in connections.
 */
Cache::config('_cake_model_', array(
	'engine' => $engine,
	'prefix' => $prefix . 'cake_model_',
	'path' => CACHE . 'models' . DS,
	'serialize' => ($engine === 'File'),
	'duration' => $duration
));

/**
 * Custom Configuration Values defined by Velocity
 */
//Configure::write('ROOT_DIR', '/');
Configure::write('ROOT_DIR', '/oosc-jammukashmir-demo/');
Configure::write('MOBILE_API_VERSION', '1.0');//Made changes to use only one version. By Akash Roshan On 30-Oct-2020  PM ID:119818
Configure::write('SURVEY_YEAR', '2020');
Configure::write('MONITORING_TIME_FRAME', '2'); //In Months
Configure::write('SURVEY_EDIT_TIME_FRAME', '48'); //In Hours
Configure::write('MONITORING_EDIT_TIME_FRAME', '48'); //In Hours

//Excel Export Limit for Full Export - One time iteration limit
Configure::write('FULL_EXPORT_ITERATION_LIMIT', '1000');
Configure::write('QUICK_EXPORT_ITERATION_LIMIT', '1000');

Configure::write('EXPORT_EXCEL_PATH', WWW_ROOT . 'files/export_excel/');
Configure::write('LOG_FILE_PATH', WWW_ROOT . 'files/api_logs/');
Configure::write('ADMIN_USER_TYPE', '1');

Configure::write('DASHBOARD_FILE_PATH', WWW_ROOT . 'files/dashboards/');

//Configure::write('SITE_URL', 'http://portal.talaashjk.org/');
Configure::write('SITE_URL', 'http://139.59.55.54/oosc-jammukashmir-demo/');
Configure::write("TIMTHUMB_PATH", Configure::read('SITE_URL') . "files/timthumb.php");

Configure::write('APP_SECRET_KEY', 'J3uUOj4ELnJQCJMNyI5/WfrOdDNiW4Y7XsEJRDhJZCo=');
Configure::write('APP_SECRET_KEY_FOR_TOKEN', 'J3uUOj4ELnJQCJMN');
Configure::write('ENCRYPT_DECRYPT_METHOD_FOR_TOKEN', 'AES-128-CBC');

Configure::write('AGE_GROUP', '0-2,3-5,6-13,14-18');
//Configure::write('SITE-URL', 'http://portal.talaashjk.org/');
Configure::write('SITE-URL', 'http://139.59.55.54/oosc-jammukashmir-demo/');

//BOC: Added by Arihant Jain on 16-Feb-2020 to automatically create the SNo for Child on Children info page. This value is start value of this serial number
Configure::write('START_SRNO_OF_CHILD', '101');
//EOC: Added by Arihant Jain on 16-Feb-2020 to automatically create the SNo for Child on Children info page. This value is start value of this serial number

//BOC: Added by Arihant Jain on 22-Feb-2021 to add functionality for create habitation and tag habitation from mobile app on basis of premission
Configure::write('USER_TYPE_HABITATION_CREATE_MOBILEAPP', '7');
Configure::write('USER_TYPE_HABITATION_TAGGED_MOBILEAPP', '7');
//EOC: Added by Arihant Jain on 22-Feb-2021 to add functionality for create habitation and tag habitation from mobile app on basis of premission

//Added by Amit
Configure::write('MAXIMUM_IMPORT_FILE_SIZE', 5);
Configure::write('MAXIMUM_IMPORT_FILE_ROWS', 10000);

//Full Export Type
Configure::write('FULL_EXPORT_TYPE', '1');
//FULL export limit
Configure::write('FULL_EXPORT_ITERATION_LIMIT', '1000');

//BOC: Added by Saurav Choudhary on 29-Apr-2021 to add config values for public interface
Configure::write('RECAPTCHA_SITE_KEY', '6Lc-CsAaAAAAANze2xyH4mxRsPwgmoaDAg8ebQeO');   //google reCaptcha site key. 
Configure::write('RECAPTCHA_SECRET_KEY', '6Lc-CsAaAAAAAOT_SZuPou-Gi6ueozu5l5Jnk9bb');   //google reCaptcha secret key. 

Configure::write('CHILD_STATUS_0', 'Pending');  //child status string for page 'trackChildResponse' for status = 0. 
Configure::write('CHILD_STATUS_1', 'Child is already indentified as Out-of-School');  //child status string for page 'trackChildResponse' for status = 1. 
Configure::write('CHILD_STATUS_2', 'Child found Out-of-School and included in the database');  //child status string for page 'trackChildResponse' for status = 2. 
Configure::write('CHILD_STATUS_3', 'Child is already enrolled in educational instituition');  //child status string for page 'trackChildResponse' for status = 3. 
Configure::write('CHILD_STATUS_4', 'Child could not be traced / Information is not correct');  //child status string for page 'trackChildResponse' for status = 4.

Configure::write('REPORTED_CHILD_PDF_PATH', WWW_ROOT . 'files/public_interface/reported_child_pdf/');    //Path for acknowledgement PDF of the reported child. 
Configure::write('REPORTED_CHILD_EXPORT_PDF_PATH', WWW_ROOT . 'files/public_interface/export_child_pdf/');  //Path for exported PDF of all reported children as per the filters
Configure::write('REPORTED_CHILD_EXPORT_EXCEL_PATH', WWW_ROOT . 'files/public_interface/export_child_excel/');  //Path for exported Excel of all reported children as per the filters
//EOC: Added by Saurav Choudhary on 29-Apr-2021 to add config values for public interface

//Configure values added for Page Layout components - by Harsh Agarwal on 13-Apr-2021
Configure::write('PAGE_COMPONENT_TYPES', array(1 => "Chart", 2 => "Statistics"));
Configure::write('PAGE_COMPONENT_STATS_OPTIONS', array(
	'distribution_of_households_by_gender' => "Distribution of households by gender",
	'distribution_of_households_by_migration_status' => "Distribution of households by migration status",
	'distribution_of_households_by_economic_status' => "Distribution of households by economic status",
	'distribution_of_oosc_by_gender' => "Distribution of OoSC by gender",
	'distribution_of_oosc_normal_disabled' => "Distribution of OoSC - Normal vs Disabled",
	'distribution_of_children_enrolled_not_enrolled' => "Distribution of Children - Enrolled vs Not Enrolled",
));
Configure::write('PAGE_COMPONENT_GROUPS', array(1 => "Household", 2 => "Children"));
Configure::write('PAGE_COMPONENT_CHART_OPTIONS', array('bar' => "Bar", 'column' => "Column", 'line' => "Line", 'pie' => "Pie", 'pictorialBar' => 'Pictorial Bar (Only for Gender Bifurcation)'));
Configure::write('PAGE_COMPONENT_CHART_COLUMNS', array(
	'ohd_social_group' => 'Social Group', 
	'ohd_marital_status' => 'Marital Status', 
	'ohd_household_gender' => 'Gender', 
	'ohd_main_occupation' => 'Main Occupation', 
	'ohd_religion' => 'Religion',
        'ohd_is_in_bpl' => 'Economic Status',
        'ohd_migration_category' => 'Migration Status',
));
Configure::write('PAGE_COMPONENT_CHART_COLUMNS_CHILDREN', array(
	'ocd_disability_type' => 'Disability Type', 
	'ocd_marital_status' => 'Marital Status', 
	'ocd_gender' => 'Gender', 
	'ocd_work_status_last_30_days' => 'Work Status', 
	'ocd_education_status' => 'Educational Status',
        'ocd_enrol_plan' => 'Enroll Planning',
        'ocd_where_enrol' => 'Where Enrolled',
        'ocd_enrolling_class' => 'Enrolled Class',
	'ocd_age' => 'Child Age',
	'ocd_first_reason' => 'Dropout Reason', 
	'ocmd_followup_status1' => 'Follow Up (First)',
	'ocmd_followup_status2' => 'Follow Up (Second)',
	'ocmd_followup_status3' => 'Follow Up (Third)',
	'ocmd_followup_status4' => 'Follow Up (Fourth)',
	'ocmd_learning_progress1' => 'Grade (First Follow up)',
	'ocmd_learning_progress2' => 'Grade (Second Follow up)',
	'ocmd_learning_progress3' => 'Grade (Third Follow up)',
	'ocmd_learning_progress4' => 'Grade (Fourth Follow up)',
));
Configure::write('PAGE_COMPONENT_OPERATION_TYPES', array('count' => 'Count', 'sum' => 'Sum', 'avg' => 'Avg'));
Configure::write('PAGE_COMPONENT_DEFAULT_COLOR', '#004E90');
Configure::write('GENDER_LABEL', array('1' => 'Male', '2' => 'Female', '3' => 'Transgender'));
Configure::write('MIGRATION_LABEL', array('120' => 'Out Migration', '121' => 'In Migration', '122' => 'No Migration'));
Configure::write('DISABILITY_LABEL', array('1' => 'Normal', '2' => 'Disabled'));
Configure::write('ENROLMENT_LABEL', array('1' => 'Enrolled', '2' => 'Not Enrolled'));
Configure::write('ECONOMIC_LABEL', array('2' => 'BPL', '1' => 'APL'));
Configure::write('AGE_GROUP_LABEL', array('0' => '0-2', '1' => '0-2', '2' => '0-2', '3' => '3-5', '4' => '3-5', '5' => '3-5', '6' => '6-13', '7' => '6-13', '8' => '6-13', '9' => '6-13', '10' => '6-13', '11' => '6-13', '12' => '6-13', '13' => '6-13', '14' => '14-18', '15' => '14-18', '16' => '14-18', '17' => '14-18', '18' => '14-18'));
Configure::write('PAGE_COMPONENT_STATS_ICONS', array(
	'gender' => 'Gender Icon', 
	'migration' => 'Migration Icon',
	'economic' => 'Economic Status Icon',
	'barrier' => 'Barrier Icon',
	'survey' => 'Survey Icon'
));
Configure::write('ECONOMIC_FILTER', array('0'=>'All Economic Status', '2' => 'BPL', '1' => 'APL'));
Configure::write('AGE_FILTER', array('0'=>'All Age Groups', '3-5' => '3-5', '6-13' => '6-13', '14-18' => '14-18'));
//BOC: Added by Arihant Jain on 16-August-2021 as Ganesh Sir asked to add the Social Group, Religion and Migration filters
Configure::write('SOCIALGROUP_FILTER', array('0'=>'All Social Groups', '15' => '1-General', '16' => '2-SC', '17' => '3-ST', '18' => '4-OBC', '19' => '5-Do not know', '330' => '6-Other'));
Configure::write('RELIGION_FILTER', array('0'=>'All Religions', '6' => '1-Hindu', '7' => '2-Islam', '8' => '3-Christian', '9' => '4-Sikh', '10' => '5-Jain', '11' => '6-Buddhism', '12' => '7-Zoroastrianism', '13' => '8-Other', '14' => '9-Do not know'));
Configure::write('MIGRATION_FILTER', array('0'=>'All Migrated & Non-Migrated', '120' => 'Out Migration', '121' => 'In Migration', '122' => 'No Migration'));
//EOC: by Arihant Jain on 16-August-2021 as Ganesh Sir asked to add the Social Group, Religion and Migration filters

//added configurable keys to define the id of household dashboard and whether we want to hide age filter on household dashboard or not. By Saurav Choudhary on 19-Jul-2021
Configure::write('HOUSEHOLD_DASHBOARD_ID', 1);
Configure::write('HIDE_AGE_FILTER_ON_HOUSEHOLD_DASHBOARD', 1); //options - 0 and 1

//Initial Survey year for Year dropdown for yearwise changes (PM ID: 123879)
Configure::write('INITIAL_SURVEY_YEAR', '2020');


//Memcached configuration - added by Harsh Agarwal on 09-Sep-2021
Configure::write('MEMCACHED_STATUS', 'ON'); //Possible values - ON/OFF
Configure::write('MEMCACHED_REFRESH_TIME', '21600'); //Refresh Time in seconds 21600 = 6 hours
Configure::write('MEMCACHED_PORT', '11211'); //MemCached Port
