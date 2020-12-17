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
                echo $this->Html->css(array('Icons/Icomoon/styles.css', 'bootstrap.css', 'core.css', 'components.css', 'colors.css','custom.css','custom_table_list.css','imageviewer.css','jquery.Jcrop.css','custom-new.css', 'tokenize2.css'));                
        ?>
        	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
        <?php  
        
        echo $this->Html->script(array('Core/libraries/jquery.min.js'));
            
        if ($this->params['controller'] == 'dashboards') {
            if ($this->params['action'] == 'dashboard' || $this->params['action'] == 'childrenMonitoringDashboard' || $this->params['action'] == 'womenMonitoringDashboard') {            
                //To include echarts library
                echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.js', 'charts/custom-household.js'));
            } else if ($this->params['action'] == 'planningDashboard') {
                //To include echarts library
                echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.js', 'charts/custom-planning.js'));
            } else if ($this->params['action'] == 'ooscDashboard') {
                //To include echarts library
                echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.js', 'charts/custom-oosc.js'));
            } else if ($this->params['action'] == 'monitoringDashboard') {
                //To include echarts library
                echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.js', 'charts/custom-monitoring.js'));
            } else {
                echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js'), array('block' => 'customBottom'));
            }
        } else {
            echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js','Plugins/pickers/anytime.min.js','pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js','validation.js','picker_date.js','Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js','pages/components_modals.js','Plugins/pickers/pickadate/picker.time.js','Plugins/forms/selects/select2.min.js', 'pages/form_select2.js'), array('block' => 'customBottom'));
        }
        echo $this->fetch('meta');
        echo $this->fetch('script');
        echo $this->fetch('css');
                
	?>
    </head>
    <body>

             <?php echo $this->element('header'); ?>

        <!-- /main navbar -->


        <!-- Page container -->
        <div class="page-container">

            <!-- Page content -->
            <div class="page-content">



        <?php echo $this->element('sidebar'); ?>

                <!-- Main content -->
                <div class="content-wrapper">

                    <?php echo $this->element('top'); ?>
                    <!-- Content area -->
                    <div class="content">
                    <div class="loader-overlay"></div>
                    <div class="loader">
                        <img src="<?php echo $this->webroot . 'img/loader.gif'; ?>" title="Loader" alt="Loader" />
                    </div>   
                        <?php echo $this->fetch('content'); ?>
                        <!-- Footer -->
                        
                        <div class="footer text-muted text-center">
                            Support Email: <a href="mailto:support@velsof.com">support@velsof.com</a>&nbsp;&nbsp;|&nbsp;&nbsp;Contact No.: 0140-123422
                        </div>  
                        <!-- /footer -->

                        <?php echo $this->element('sql_dump'); ?>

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
