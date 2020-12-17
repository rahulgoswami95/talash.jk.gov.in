<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
//$cakeDescription = __d('cake_dev', 'CakePHP: the rapid development php framework');
//$cakeVersion = __d('cake_dev', 'CakePHP %s', Configure::version())
?>
<!DOCTYPE html>
<html lang="en" class="fixed">
    <head>
<?php echo $this->Html->charset(); ?>
        <title><?php echo $this->fetch('title'); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
<?php
//echo $this->Html->meta('icon');
echo $this->Html->css(array('Icons/Icomoon/styles.css', 'bootstrap.css', 'core.css', 'components.css', 'Custom/login_custom.css','custom.css'));
echo $this->Html->script(array('Core/libraries/jquery.min.js','Core/libraries/bootstrap.min.js', 'Plugins/notifications/pnotify.min.js', 'jquery.validate.js', 'validation.js'), array('block' => 'customBottom'));
echo $this->fetch('meta');
echo $this->fetch('script');
echo $this->fetch('css');
?>
</head>
    <body class="login-container">
        <!-- Main navbar -->
        <div class="navbar navbar-inverse">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">Out - of School Children - Gujarat</a>
            </div>
        </div>
        <!-- /main navbar -->

        <!-- Page container -->
        <div class="page-container">

            <!-- Page content -->
            <div class="page-content">

                <!-- Main content -->
                <div class="content-wrapper">
                    <!-- Content area -->
                    <div class="content">
                        <?php echo $this->fetch('content'); ?>
                        <!-- Footer -->
                        <div class="footer text-muted text-center">
                            Support Email: <a href="mailto:support@velsof.com">support@velsof.com</a>&nbsp;&nbsp;|&nbsp;&nbsp;Contact No.: 0140-123422
                        </div>  
                        <!-- /footer -->

                    <?php //echo $this->element('sql_dump');  ?>

                    </div>
                    <!-- /content area -->

                </div>
                <!-- /main content -->

            </div>
            <!-- /page content -->

        </div>
        <!-- /page container -->

    </body>
    <?php echo $this->fetch('customBottom'); ?>
    <?php echo $this->element('flash'); ?>
</html>



