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
                echo $this->Html->css(array('Icons/Icomoon/styles.css', 'bootstrap.css', 'core.css', 'components.css', 'colors.css','custom.css','custom_table_list.css','imageviewer.css','jquery.Jcrop.css','custom-new.css', 'tokenize2.css', 'page_layout.css', 'main_dashboard.css'));                
        ?>
        	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
        <?php  
        
        echo $this->Html->script(array('Core/libraries/jquery.min.js'));
        echo $this->Html->script(array('jquery.min.js','table2excelmodified.js'));
        echo $this->Html->script(array('Core/libraries/jquery.min.js'));
		if (isset($this->params['controller']) && $this->params['controller'] == 'reports') { ?>
			<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
			
			<?php 
			echo $this->Html->css(array('dist/daterangepicker.min.css'));
			echo $this->Html->script(array('dist/jquery.daterangepicker.min.js')); 
			
		}
                if ($this->params['controller'] == 'dashboards') {
                    if ($this->params['action'] == 'dashboard' || $this->params['action'] == 'planningDashboard' || $this->params['action'] == 'ooscDashboard' || $this->params['action'] == 'monitoringDashboard' || $this->params['action'] == 'reportedOoscDashboard') {
                        //To include echarts library
                        echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'picker_date.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/pickers/pickadate/picker.time.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.js'));
                    }
                    //added changes to load datepicker js and css in case of villagesDashboard. By Saurav Choudhary on 24-Jan-2022. Task #127325
                    elseif (in_array($this->params['action'], ['surveyProgressDashboard', 'villagesDashboard'])) {
                        echo $this->Html->script(array('moment.min.js'));
                        echo $this->Html->css(array('dist/daterangepicker.min.css'));
                        echo $this->Html->script(array('dist/jquery.daterangepicker.min.js'));
                        echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'picker_date.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/pickers/pickadate/picker.time.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js'), array('block' => 'customBottom'));
                    } else {
                        echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'picker_date.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/pickers/pickadate/picker.time.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js'), array('block' => 'customBottom'));
                    }
                } else {
                    if ($this->params['action'] == 'mainDashboard') {
                        echo $this->Html->script(array('moment.min.js'));
                        echo $this->Html->css(array('dist/daterangepicker.min.css'));
                        echo $this->Html->script(array('dist/jquery.daterangepicker.min.js'));

                        //To include echarts library
                        echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'picker_date.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/pickers/pickadate/picker.time.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'Plugins/visualization/echarts/echarts.min.js', 'page_layout.js'));
                    } else {
                        echo $this->Html->script(array('Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js', 'Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'picker_date.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/pickers/pickadate/picker.time.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js', 'page_layout.js', 'Plugins/pickers/color/spectrum.js', 'Plugins/visualization/echarts/echarts.min.js'), array('block' => 'customBottom'));
                    }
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



				<?php 
				//Condition added to remove sidebar from Main Dashboard - added by Harsh Agarwal on 17-Apr-21
				if ($this->params['action'] != 'mainDashboard' && $this->params['action'] != 'fullPreview') {
					echo $this->element('sidebar'); 
				}
				?>

                <!-- Main content -->
                <div class="content-wrapper">

                    <?php echo $this->element('top'); ?>
                    <?php echo $this->element('export'); ?>
					
                    <!-- Content area -->
                    <div class="content">
                    <div class="loader-overlay"></div>
                    <div class="loader">
                        <img src="<?php echo $this->webroot . 'img/loader.gif'; ?>" title="Loader" alt="Loader" />
                    </div>   
                        <?php echo $this->fetch('content'); ?>
                        <!-- Footer -->
                        <?php
                        /**
                         * BOC
                         * @ticket #119826 Import Master Data
                         * @use_of_code the html code for rendering all the masters import form popup
                         * @author Amit Kumar Maurya
                         */
                        ?>
                        <div class="modal premiumPopUp fade" id="importDistrictPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('District');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the District Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileDistrict" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileDistrict" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextDistrict"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileDistrict" style="display: none;" onchange="showSelectedFileName(this, 'District');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="district">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/district_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importAssemblyPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Assembly');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Assembly Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileAssembly" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileAssembly" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextAssembly"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileAssembly" style="display: none;" onchange="showSelectedFileName(this, 'Assembly');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="assembly">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/assembly_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importCdblockPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Cdblock');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Cdblock Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileCdblock" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileCdblock" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextCdblock"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileCdblock" style="display: none;" onchange="showSelectedFileName(this, 'Cdblock');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="cdblock">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/cdblock_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importBlockPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Block');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Block Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileBlock" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileBlock" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextBlock"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileBlock" style="display: none;" onchange="showSelectedFileName(this, 'Block');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="block">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/block_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importClusterPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Cluster');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Cluster Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileCluster" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileCluster" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextCluster"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileCluster" style="display: none;" onchange="showSelectedFileName(this, 'Cluster');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="cluster">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/cluster_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importPanchayatPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Panchayat');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Panchayat/Municipal Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFilePanchayat" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFilePanchayat" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextPanchayat"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFilePanchayat" style="display: none;" onchange="showSelectedFileName(this, 'Panchayat');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="panchayat">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/panchayat_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importVillagePopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Village');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Village/Ward Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileVillage" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileVillage" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextVillage"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileVillage" style="display: none;" onchange="showSelectedFileName(this, 'Village');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="village">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/village_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importSchoolPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('School');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the School Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileSchool" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileSchool" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextSchool"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileSchool" style="display: none;" onchange="showSelectedFileName(this, 'School');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="school">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/school_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal premiumPopUp fade" id="importHabitationPopup" role="dialog" style="display: none;" aria-modal="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div id="subscription-content" style="display: block;">
                                    <form class="form-group" action="<?php echo Router::url(array('controller' => 'systems', 'action' => 'importMasters'), true) ?>" method="post" enctype="multipart/form-data" onsubmit="return validateImportForm('Habitation');">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Please import the Habitation Data</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <!--<h4>Production version of the EasyODK App is payable</h4>-->
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="importFileHabitation" class="btn btn-info btn-sm" style="width: 100%;background: #004e90;border-color: #004e90;">Select Prepared Sheet</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="importFileHabitation" class="btn btn-light btn-sm" style="width: 100%;adding-left: 0;text-align: left;" id="fileTextHabitation"></label>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" name="importFile" id="importFileHabitation" style="display: none;" onchange="showSelectedFileName(this, 'Habitation');">
                                                    
                                                    <input type="hidden" class="form-control" name="type" value="habitation">
                                                    <div>
                                                        <p class="text-muted">File should be in proper xlsx format with maximum <?php echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE');?> MB in Size. Also, the file should contain maximum of <?php echo Configure::read('MAXIMUM_IMPORT_FILE_ROWS');?> rows.</p>
                                                        <p class="text-light">Download the sample template for your reference <u><b><a href="<?php echo  Configure::read('SITE_URL') . "files/sample_xlsx/habitation_data.xlsx"; ?>" download>here</a></b></u>.</p>
                                                    </div>
                                                </div>
<!--                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                                </div>-->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-success" name="submit" value="Add to Import Job">
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php //EOC ?>
                        <div class="footer text-muted p-10">
                            <div class="row">
                                <div class="col-md-3 development-partner">
                                    Development Partner<br><a href="#"><img src="<?php echo Configure::read('SITE_URL'); ?>/img/unicef_vector_extreme_small_blue.png"></a>
                                </div>
                                <div class="col-md-6 text-center support-email">Support Email: <a href="mailto:jktalaash@gmail.com">jktalaash@gmail.com</a>
                                </div>
                                <div class="col-md-3 powered-by">
                                    Powered By<br><a href="http://velsof.com"><img src="<?php echo Configure::read('SITE_URL'); ?>/img/velocity_extreme_small_blue.png"></a>
                                </div>
                                <!--<div class="clear:both"></div>-->
                            </div>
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
        <script>
            function validateImportForm(type){
                var fileEle = document.getElementById('importFile'+type).files;
                if(fileEle.length < 1){
                    alert("Please select the import file first.");
                    return false;
                }
                var file_type = fileEle[0].type;
                var re = /(\xlsx)$/i;
                if (!re.exec(fileEle[0].name)) {
                    alert("Only XLSX files are supported!");
                    return false;
                } else {
                    // check for file type
    //                alert(files[0].type);
//                    var fileSize = fileEle[0].size;
//                    var fileSizeMB = Math.round((fileSize / 1024) / 1024);
//                    var maximum_file_size = <?php // echo Configure::read('MAXIMUM_IMPORT_FILE_SIZE'); ?>;
//                    if(fileSizeMB > maximum_file_size){ // file should be less than 5 MB
//                        alert('File size cannot be greater than ' + maximum_file_size + ' MB.');
//                        return false;
//                    }
                }
                return true;
            }
            
            function showSelectedFileName(ele, type){
                $("#fileText"+type).html($(ele).val().split('\\').pop());
            }
            
                 	//function to export data through jquery. Author @Pulkit Dhaka on 15-07-2021.
        function exportReport() {
            var table = $("#reportTable");
            $(table).table2excel({
                // exclude CSS class
                exclude: ".noExl",
                name: "report_data",
                filename: "report_data" + $.now(),//do not include extension
                fileext: ".xlsx", // file extension
                preserveColors: true,
                sheetName: "report_data_"
            });
        }
            
        </script>
        
    </body>
     <?php echo $this->fetch('customBottom'); ?>
    <?php echo $this->element('flash'); ?>
</html>
