<div class="row">
<div class="col-md-12 min-height-400">
    <div class="tab-content-bordered content-group">
        <ul class="nav nav-tabs nav-tabs-highlight nav-lg nav-justified">
            <li class="<?php if (isset($tab) && $tab == '1') { echo 'active'; } else if (empty($tab)) { echo 'active'; } ?> text-bold navigation" style="padding: 0;"><a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications")); ?>/tab:1">Important Notifications <span class="badge badge-info"><?php echo $importantNotificationsCount; ?></span></a></li>
            <li class="<?php if (isset($tab) && $tab == '2') { echo 'active'; } ?> text-bold navigation" style="padding: 0;"><a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications")); ?>/tab:2">Other Notifications <span class="badge badge-info"><?php echo $otherNotificationsCount; ?></span></a></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane has-padding <?php if (isset($tab) && $tab == '1') { echo 'active'; } else if (empty($tab)) { echo 'active'; } ?>" id="important_notifications" style="padding: 20px;">
                <div class="panel panel-white">
                    <div class="row">
                        <div class="col-md-12">
                            <?php echo $this->element('table_list_counter'); ?>
                            <div class="pull-right pr-10">
                                <a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications", )); ?>/notify:all"><i class="icon-envelope"></i> Mark All Read</a>
                            </div>
                            <div class="clearfix"></div>
                            <div>
                                <ul class="media-list dropdown-content-body no-padding">
                                    <?php 
                                    if (isset($notificationsList) && count($notificationsList) > 0) {
                                        foreach ($notificationsList as $notification) { 
                                    ?>
                                    <li class="media pt-10 pb-10 pl-15 pr-15 no-margin" id="notification_<?php echo $notification['OoscNotificationAlert']['ona_id']; ?>" <?php if ($notification['OoscNotificationAlert']['ona_status'] != 1) { ?>style="background-color: #f2f2f2; border-bottom: 1px solid #CCC;"<?php } else { ?>style="border-bottom: 1px solid #CCC;"<?php } ?>>
                                        <a href="javascript://" onclick="mark_notification_read('<?php echo $this->Html->Url(array("controller" => "systems", "action" => "updateNotificationStatus", $notification['OoscNotificationAlert']['ona_id'])); ?>', '<?php echo $notification['OoscNotificationAlert']['ona_id']; ?>', '<?php echo $notification['OoscNotificationAlert']['ona_redirect_url']; ?>', '<?php echo $notification['OoscNotificationAlert']['ona_status']; ?>')">
                                            
                                            <div class="media-body">
                                                <div class="media-left pull-left">
                                                    <span class="btn border-primary text-primary btn-flat btn-rounded btn-icon btn-sm"><i class="icon-arrow-right13"></i></span>
                                                </div>
                                                <span class="text-sm"><?php echo $notification['OoscNotificationAlert']['ona_notification_content']; ?></span>
                                                <br>
                                                <span class="subtitle text-muted"><?php echo date("d-M-Y", strtotime($notification['OoscNotificationAlert']['ona_date_added'])); ?></span>
                                            </div>
                                        </a>
                                    </li>
                                    <?php
                                    }
                                    } else {
                                    ?>
                                    <li class="media pt-10 pb-10 pl-15 pr-15 no-margin">
                                        <?php echo $norecord; ?>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php echo $this->element('table_paginator'); ?>
                </div>
            </div>
            <div class="tab-pane has-padding <?php if (isset($tab) && $tab == '2') { echo 'active'; } ?>" id="other_notifications" style="padding: 20px;">
                <div class="panel panel-white">
                    <div class="row">
                        <div class="col-md-12">
                            <?php echo $this->element('table_list_counter'); ?>
                            <div class="pull-right pr-10">
                                <a href="<?php echo $this->Html->Url(array("controller" => "systems", "action" => "notifications", )); ?>/notify:all"><i class="icon-envelope"></i> Mark All Read</a>
                            </div>
                            <div class="clearfix"></div>
                            <div>
                                <ul class="media-list dropdown-content-body no-padding">
                                    <?php 
                                    if (isset($notificationsList) && count($notificationsList) > 0) {
                                        foreach ($notificationsList as $notification) { 
                                    ?>
                                    <li class="media pt-10 pb-10 pl-15 pr-15 no-margin" id="notification_<?php echo $notification['OoscNotificationAlert']['ona_id']; ?>" <?php if ($notification['OoscNotificationAlert']['ona_status'] != 1) { ?>style="background-color: #f2f2f2; border-bottom: 1px solid #CCC;"<?php } else { ?>style="border-bottom: 1px solid #CCC;"<?php } ?>>
                                        <a href="javascript://" onclick="mark_notification_read('<?php echo $this->Html->Url(array("controller" => "systems", "action" => "updateNotificationStatus", $notification['OoscNotificationAlert']['ona_id'])); ?>', '<?php echo $notification['OoscNotificationAlert']['ona_id']; ?>', '<?php echo $notification['OoscNotificationAlert']['ona_redirect_url']; ?>', '<?php echo $notification['OoscNotificationAlert']['ona_status']; ?>')">
                                            <div class="media-body">
                                                <div class="media-left pull-left">
                                                    <span class="btn border-primary text-primary btn-flat btn-rounded btn-icon btn-sm"><i class="icon-arrow-right13"></i></span>
                                                </div>
                                                <span class="text-sm"><?php echo $notification['OoscNotificationAlert']['ona_notification_content']; ?></span>
                                                <br>
                                                <span class="subtitle text-muted"><?php echo date("d-M-Y", strtotime($notification['OoscNotificationAlert']['ona_date_added'])); ?></span>
                                            </div>
                                        </a>
                                    </li>
                                    <?php
                                    }
                                    } else {
                                    ?>
                                    <li class="media pt-10 pb-10 pl-15 pr-15 no-margin">
                                        <?php echo $norecord; ?>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php echo $this->element('table_paginator'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
    
    