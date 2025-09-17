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
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php
echo $this->Html->meta('icon');
echo $this->Html->css(array('icostyle.css', 'bootstrap.css', 'core.css', 'components.css', 'colors.css', 'custom.css', 'custom_table_list.css', 'imageviewer.css', 'jquery.Jcrop.css', 'custom-new.css', 'tokenize2.css', 'newStyle.css'));
echo $this->Html->script(array('Core/libraries/jquery.min.js', 'Plugins/pickers/anytime.min.js', 'pages/picker_date.js','Plugins/pickers/pickadate/picker.js', 'Plugins/pickers/pickadate/picker.date.js',  'picker_date.js', 'Plugins/pickers/pickadate/picker.time.js',  'Plugins/Loaders/pace.min.js', 'Core/libraries/bootstrap.min.js', 'Core/libraries/jasny_bootstrap.min.js', 'Plugins/forms/styling/uniform.min.js', 'Plugins/forms/selects/bootstrap_multiselect.js', 'Plugins/Loaders/blockui.min.js', 'pages/mail_list.js', 'pages/mail_list_read.js', 'pages/form_multiselect.js', 'jquery.validate.js', 'validation.js', 'Plugins/notifications/sweet_alert.min.js', 'Plugins/notifications/pnotify.min.js', 'Core/app.js', 'custom.js', 'pages/components_modals.js', 'Plugins/forms/selects/select2.min.js', 'pages/form_select2.js'), array('block' => 'customBottom'));
echo $this->fetch('meta');
echo $this->fetch('script');
echo $this->fetch('customBottom');
echo $this->fetch('css');
?>
</head>
    <body>
        
        <div class="navbar-top">
            <div class="navbar navbar-inverse navbar-fixed-top">
                <div class="col-md-8 col-xs-6">
                    <div class="navbar-header" style="padding:10px;">
                        <?php //echo $this->Html->image('text-logo.png', array('class' => 'img-responsive', 'width' => '100%', 'alt' => 'DAHAR'));?>
                        <h3 style="margin: 0px!important">J&K - TALAASH</h3>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6">
                    <?php echo $this->Html->image('logo_jkstate.png', array('class' => 'img-responsive jkLogo', 'alt' => 'J&K Education Department'));?>
                </div>
                <div class="col-md-2 col-xs-6">
                    <?php echo $this->Html->image('unicef_medium.png', array('class' => 'img-responsive unicefLogo', 'style' => 'padding-top:15px', 'alt' => 'UNICEF'));?>
                </div>
            </div>
        </div>
        
        
        <!-- Page container -->
        <div class="page-container">

            <!-- Page content -->
            <div class="page-content">

                <!-- Main content -->
                <div class="content-wrapper">
                    
                    <?php if($this->request->action == 'reportChild'){ ?>
                        <div class="page-header page-header-default">
                            <div class="page-header-content">
                                <div class="page-title pt-20 pb-20">
                                    <h4>Report Out-of-School Child</h4>
                                </div>
                                <div class="heading-elements">
                                    <div class="heading-btn-group">
                                        <div class="heading-btn-group"></div>
                                        <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'trackChild'));?>" class="btn btn-danger" style="min-width: 200px;max-width: 250px;">
                                            <i class="icon-target2"></i> Track Reported Out-of-School Child
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="breadcrumb-line">
                                <ul class="breadcrumb pt-5 pb-5">
                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'chooseOptions'));?>"><i class="icon-home2 position-left"></i></a></li>
                                    <li class="active"><a href="#">Report Out-of-School Child</a></li></li>            
                                </ul>
                            </div>
                        </div>
                    <?php }elseif($this->request->action == 'trackChild'){ ?>
                    <div class="page-header page-header-default">
                            <div class="page-header-content">
                                <div class="page-title pt-20 pb-20">
                                    <h4>Track Reported Out-of-School Child</h4>
                                </div>
                                <div class="heading-elements">
                                    <div class="heading-btn-group">
                                        <div class="heading-btn-group">
                                        </div>
                                        <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'reportChild'));?>" class="btn btn-primary" style="min-width: 200px;max-width: 250px;">
                                            <i class="icon-clipboard6"></i> Report Out-of-School Child
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="breadcrumb-line">
                                <ul class="breadcrumb pt-5 pb-5">            
                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'chooseOptions'));?>"><i class="icon-home2 position-left"></i></a></li>
                                    <li class="active"><a href="#">Track Reported Out-of-School Child</a></li></li>            
                                </ul>
                            </div>
                        </div>
                    <?php } elseif($this->request->action == 'trackChildResponse') { ?>
                        <div class="page-header page-header-default">
                            <div class="page-header-content">
                                <div class="page-title pt-20 pb-20">
                                    <h4>Tracked Out-of-School Child Report</h4>
                                </div>
                                <div class="heading-elements">
                                    <div class="heading-btn-group">
                                        <div class="heading-btn-group">
                                        </div>
                                        <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'reportChild'));?>" class="btn btn-primary" style="min-width: 200px;max-width: 250px;">
                                            <i class="icon-clipboard6"></i> Report Out-of-School Child
                                        </a>
                                        <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'trackChild'));?>" class="btn btn-danger" style="min-width: 200px;max-width: 250px;">
                                            <i class="icon-target2"></i> Track Reported Out-of-School Child
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="breadcrumb-line">
                                <ul class="breadcrumb pt-5 pb-5">            
                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'chooseOptions'));?>"><i class="icon-home2 position-left"></i></a></li>
                                    <li class="active"><a href="#">Tracked Out-of-School Child Report</a></li></li>            
                                </ul>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- Content area -->
                    <div class="content">
                        <?php echo $this->fetch('content'); ?>
                        <?php if($this->params['controller'] == 'reporter' && $this->params['action'] == 'chooseOptions'){
                            $text_color_class = 'text-white';
                        } else {
                            $text_color_class = '';
                        }
                        ?>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3 text-center support-email-reporter <?php echo $text_color_class;?>">Support Email: <a href="mailto:jktalaash@gmail.com">jktalaash@gmail.com</a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3 pb-10 text-center powered-by-reporter <?php echo $text_color_class;?>">
                                Powered By<br><a href="http://velsof.com"><img src="<?php echo Configure::read('SITE_URL'); ?>/img/velocity_extreme_small_blue.png"></a>
                            </div>
                        </div>
                        <!-- /footer -->
                    </div>
                    
                    
                    <!-- /content area -->

                </div>
                <!-- /main content -->

            </div>
            <!-- /page content -->

        </div>
        <!-- /page container -->

    </body>
    <?php //echo $this->fetch('customBottom'); ?>
    <?php echo $this->element('flash'); ?>
</html>



