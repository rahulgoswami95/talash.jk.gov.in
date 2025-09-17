<!-- Main navbar -->
<div class="navbar-top">
    <div class="navbar navbar-inverse navbar-fixed-top">
        <div class="col-md-4">
            <div class="navbar-header">
                <a class="navbar-brand" href="<?php echo $this->Html->url("/"); ?>">J&K - TALAASH</a>
                <ul class="nav navbar-nav visible-xs-block">
                    <li><a data-toggle="collapse" data-target="#navbar-mobile"><i class="icon-tree5"></i></a></li>
                    <li><a class="sidebar-mobile-main-toggle"><i class="icon-paragraph-justify3"></i></a></li>
                </ul>
            </div>
        </div>
        
        <!--<div class="col-md-2" style="padding-top:20px;">
            <div class="navbar-nav navbar-left">
                <?php //echo $this->Html->image('ministry_of_education_white_1.png', array('class' => 'img-responsive', 'alt' => 'Shiksha Ka Adhikaar'));?>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="navbar-nav navbar-left">
                <?php //echo $this->Html->image('siksha.png', array('class' => 'img-responsive', 'width' => '50%', 'alt' => 'Samagra Shiksha'));?>
            </div>
        </div>-->
        
        <div class="col-md-8">
            <div class="navbar-collapse collapse" id="navbar-mobile"> 
            <ul class="nav navbar-nav navbar-right">
                <?php
                if(isset($recentNotifications) && !empty($recentNotifications)) {
                ?>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="icon-bubbles4"></i>
                        <span class="visible-xs-inline-block position-right">Notifications</span>
                        <span class="badge bg-warning-400"><?php echo $notificationCount; ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-content">
                        <div class="dropdown-content-heading">
                            Notifications
                        </div>
                        <ul class="media-list dropdown-content-body width-350 no-padding">
                             <?php 
                                    $counter = 0;
                                    foreach($recentNotifications as $recentNotification) {
                                    ?>  
                            <li class="media p-10 no-margin" id="header_notification_<?php echo $recentNotification['OoscNotificationAlert']['ona_id']; ?>" <?php if ($recentNotification['OoscNotificationAlert']['ona_status'] != 1) { ?>style="background-color: #f2f2f2; border-bottom: 1px solid #CCC;" <?php } ?>>
                                <a class="" href="javascript://" onclick="mark_notification_read('<?php echo $this->Html->Url(array("controller" => "systems", "action" => "updateNotificationStatus", $recentNotification['OoscNotificationAlert']['ona_id'])); ?>', '<?php echo $recentNotification['OoscNotificationAlert']['ona_id']; ?>', '<?php echo $recentNotification['OoscNotificationAlert']['ona_redirect_url']; ?>', '<?php echo $recentNotification['OoscNotificationAlert']['ona_status']; ?>')">
                                    <div class="media-body">
                                        <div class="media-left pull-left">
                                            <span class="btn border-primary text-primary btn-flat btn-rounded btn-icon btn-sm"><i class="icon-arrow-right13"></i></span>
                                        </div>
                                        <?php echo $recentNotification['OoscNotificationAlert']['ona_notification_content'];  ?> 
                                    </div>  
                                </a>
                            </li>
                                    <?php } ?>
                        </ul>
                        <div class="dropdown-content-footer">
                            <a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications")); ?>" data-popup="tooltip" title="" data-original-title="All Notifications"><i class="icon-menu display-block"></i></a>
                        </div>
                    </div>
                </li>
                <?php 
                } else {
                    ?>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="icon-bubbles4"></i>
                        <span class="visible-xs-inline-block position-right">Notifications</span>
                        <span class="badge bg-warning-400">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-content">
                        <div class="dropdown-content-heading">
                            Notifications
                        </div>
                        <ul class="media-list dropdown-content-body width-350">
                            <li class="media">
                                <div class="media-body">
                                    No notification found.
                                </div>
                            </li>
                        </ul>
                        <div class="dropdown-content-footer">
                            <a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications")); ?>" data-popup="tooltip" title="" data-original-title="All Notifications"><i class="icon-menu display-block"></i></a>
                        </div>
                    </div>
                </li>
                    <?php
                }
                ?>
                <li class="dropdown dropdown-user">
                    <a class="dropdown-toggle" data-toggle="dropdown">
                        <?php if (!empty($loggedUser['ou_profile_image'])) {
                            $userImage = WWW_ROOT . "files/profile_photo/" . $loggedUser['ou_profile_image'];
                            if (file_exists($userImage)) {
                            ?>
                                <img alt="<?php echo $loggedUser['ou_user_first_name'] . ' ' . $loggedUser['ou_user_last_name']; ?>" src="<?php echo Configure::read('TIMTHUMB_PATH') .'?w=30&h=30&src='. FULL_BASE_URL . Configure::read('ROOT_DIR') . "files/profile_photo/" . $loggedUser['ou_profile_image'] . '?rand=' . rand(); ?>" height="30">
                            <?php
                            }
                        } else {
                            echo $this->Html->image('placeholder.jpg',array('alt'=>''));
                        }
                        ?>
                        <span><?php if($this->Session->read('user_first_name')!=null){ echo $this->Session->read('user_first_name'); } ?></span>
                        <i class="caret"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <!--<li><a href="<?php echo $this->Html->Url(array("controller" => "users", "action" => "uploadProfilePhoto")); ?>"><i class="icon-user"></i> Upload Profile Photo</a></li>-->
                        <li><a href="<?php echo $this->Html->Url(array("controller" => "users", "action" => "changePassword")); ?>"><i class="icon-lock2"></i> Change Password</a></li>
                        <li><a href="<?php echo $this->Html->url(array('controller'=>'users','action'=>'logout')); ?>"><i class="icon-switch2"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>    
        </div>
        </div>

    </div>
</div>

<!-- /main navbar -->
