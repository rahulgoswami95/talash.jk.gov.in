<?php
if (isset($this->params['controller']) && isset($this->params['action'])) {
    $current_page = $this->params['action'];
}

$user_pages_array = array('lists', 'addUser', 'userTypeList', 'addUserType', 'editPermissions', 'addUserArea', 'userAreasLists');
$system_pages_array = array('districtList', 'addDistrict', 'blockList', 'addBlock', 'clusterList', 'addCluster', 'panchayatList', 'addPanchayat', 'villageList', 'addVillage', 'habitationList', 'addHabitation', 'diseCodeList', 'addDiseCode', 'languageList', 'addLanguage');
$survey_pages_array = array('addHousehold', 'householdList', 'childrenList', 'importExcel', 'addChildrenInformation', 'dataApproval');
//BOC #115166 neeraj.kumar@veslof.com 30-Sep-2019 Added one menu bar for displaying monitoring
$monitoring_page_array = array('specialTrainingCenterList', 'addSpecialTrainingCenterInformation');//added the action of special monitoring
$show_dashboard_menu = true; //By default it will be true;

$allowed = $this->Session->read('userPermissions');

if (isset($allowed['permission_key'])) {
    //Users Menu Permission check
    if (in_array('set_permission', $allowed['permission_key']) || in_array('list_user_type', $allowed['permission_key']) || in_array('list_user', $allowed['permission_key'])|| in_array('edit_user', $allowed['permission_key'])|| in_array('add_user', $allowed['permission_key'])) {
        $show_users_menu = true;
    }
    //System Menu Permission check
    if (in_array('add_district', $allowed['permission_key']) || in_array('edit_district', $allowed['permission_key']) || in_array('list_district', $allowed['permission_key']) || in_array('add_block', $allowed['permission_key']) || in_array('edit_block', $allowed['permission_key']) || in_array('list_block', $allowed['permission_key']) || in_array('add_cluster', $allowed['permission_key']) || in_array('edit_cluster', $allowed['permission_key']) || in_array('list_cluster', $allowed['permission_key']) || in_array('list_dise_code', $allowed['permission_key'])) {
        $show_system_menu = true;
    }
    //Survey Menu Permission check
    if (in_array('add_household', $allowed['permission_key']) || in_array('edit_household', $allowed['permission_key']) || in_array('list_household', $allowed['permission_key']) || in_array('list_children', $allowed['permission_key']) || in_array('import_excel', $allowed['permission_key']) || in_array('add_children_information', $allowed['permission_key']) || in_array('data_approval', $allowed['permission_key']) || in_array('add_planning_information', $allowed['permission_key']) || in_array('add_enrolment_information', $allowed['permission_key']) || in_array('add_monitoring_information', $allowed['permission_key']) || in_array('add_home_based_monitoring_information', $allowed['permission_key']) || in_array('add_final_mainstreaming_information', $allowed['permission_key']) || in_array('add_special_training_center_information', $allowed['permission_key'])) {
        $show_survey_menu = true;
    }
    //BOC #115166 neeraj.kumar@veslof.com 30-Sep-2019 Added one menu bar for displaying monitoring
    //Monitoring Menu Permission check
    if (in_array('special_training_center_list', $allowed['permission_key']) || in_array('add_special_training_center_information', $allowed['permission_key'])){
        $show_monitoring_menu = true;
    }       
}

?>                     
<!-- Main sidebar -->
<div class="sidebar sidebar-main sidebar-fixed">
    <div class="sidebar-content">
        <!-- User menu -->        
        <div class="sidebar-user">
            <div class="category-content">
                <div class="media">
                    <a href="#" class="media-left">
                        <?php if (!empty($loggedUser['ou_profile_image'])) {
                            $userImage = WWW_ROOT . "files/profile_photo/" . $loggedUser['ou_profile_image'];
                            if (file_exists($userImage)) {
                            ?>
                                <img alt="<?php echo $loggedUser['ou_user_first_name'] . ' ' . $loggedUser['ou_user_last_name']; ?>" src="<?php echo Configure::read('TIMTHUMB_PATH') .'?w=30&h=30&src='. FULL_BASE_URL . Configure::read('ROOT_DIR') . "files/profile_photo/" . $loggedUser['ou_profile_image'] . '?rand=' . rand(); ?>" height="30">
                            <?php
                            }
                        } else {
                            echo $this->Html->image('placeholder.jpg', array('class' => 'img-circle img-sm', 'alt' => ''));
                        }
                        ?>
                    </a>
                    <div class="media-body">
                        <span class="media-heading text-semibold">
                        <?php 
                        if (isset($loggedUser['ou_user_first_name']) && !empty($loggedUser['ou_user_first_name'])) {
                            echo $loggedUser['ou_user_first_name'] . " " . $loggedUser['ou_user_last_name'];
                        } ?> 
                        </span>
                        <div class="text-size-mini text-muted">
                            <?php 
                            if (isset($loggedUser['OoscUserType']['out_user_type'])) {
                                echo $loggedUser['OoscUserType']['out_user_type'];
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main navigation -->
        <div class="sidebar-category sidebar-category-visible">
            <div class="category-content no-padding">
                <ul class="navigation navigation-main navigation-accordion">
                    <!-- Main -->
                    <li class="navigation-header"><span>Menu</span> <i class="icon-menu" title="System Pages"></i></li>
                    <!-- Dashboard -->
                    <?php if (isset($show_dashboard_menu) && $show_dashboard_menu) { ?>
                    <li class="<?php if ($this->params['controller'] == 'dashboards') { echo 'active'; } ?>">
                         <a href="#" class="has-ul"><i class="icon-home4"></i> <span>Dashboard</span></a>
                         <ul>
                            <li class="<?php if ($this->params['controller'] == 'dashboards' && in_array($current_page, array('dashboard'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'dashboard')); ?>">Households</a></li>
                            <li class="<?php if ($this->params['controller'] == 'dashboards' && in_array($current_page, array('ooscDashboard'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'ooscDashboard')); ?>">Out - of School Children</a></li>
							<li class="<?php if ($this->params['controller'] == 'dashboards' && in_array($current_page, array('planningDashboard'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'planningDashboard')); ?>">Planning and Enrolment</a></li>
                            <li class="<?php if ($this->params['controller'] == 'dashboards' && in_array($current_page, array('monitoringDashboard'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'monitoringDashboard')); ?>">Monitoring and Follow Up</a></li>
							<li class="<?php if ($this->params['controller'] == 'dashboards' && in_array($current_page, array('villagesDashboard'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'villagesDashboard')); ?>">Revenue Villages</a></li>
                        </ul>
                    </li>  
                    <?php } ?>
                    
					<!-- Survey -->
                    <?php if (isset($show_survey_menu) && $show_survey_menu) { ?>
                    <li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, $survey_pages_array)) { echo 'active'; } ?>">
                        <a href="#" class="has-ul"><i class="icon-file-spreadsheet"></i> <span>Survey</span></a>
                        <ul>
                            <li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, array('householdList', 'addHousehold', 'dataApproval'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>">Household Information</a></li>
                            <li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, array('childrenList','addChildrenInformation','addPlanningInformation','addEnrolmentInformation','addMonitoringInformation','addFinalMainstreamInformation'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'childrenList')); ?>">Children Information</a></li>
                            <!--<li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, array('importExcel'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'importExcel')); ?>">Upload Data</a></li>-->
                        </ul>
                    </li>  
                    <?php } ?>
		    
                    <!--BOC #115166 neeraj.kumar@veslof.com 30-Sep-2019 Added one menu bar for displaying monitoring-->
                     <!-- Monitoring -->
                    <?php if (isset($show_monitoring_menu) && $show_monitoring_menu) { ?>
                    <li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, $monitoring_page_array)) { echo 'active'; } ?>">
                        <a href="#" class="has-ul"><i class="icon-copy"></i> <span>Special Monitoring</span></a>
                        <ul>
                            <li class="<?php if ($this->params['controller'] == 'survey' && in_array($current_page, array('addSpecialTrainingCenterInformation', 'specialTrainingCenterList'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'specialTrainingCenterList')); ?>">Special Training Center Monitoring</a></li>
                        </ul>
                    </li>  
                    <?php } ?>
                    <!-- EOC #115166-->
					
                    <!-- Users -->
                    <?php if (isset($show_users_menu) && $show_users_menu) { ?>
                    <li class="<?php if ($this->params['controller'] == 'users' && in_array($current_page, $user_pages_array)) { echo 'active'; } ?>">
                        <a href="#" class="has-ul"><i class="icon-people"></i> <span>Users</span></a>
                        <ul>
                            <li class="<?php if ($this->params['controller'] == 'users' && in_array($current_page, array('lists', 'addUser'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'lists')); ?>">Users</a></li>
                            <li class="<?php if ($this->params['controller'] == 'users' && in_array($current_page, array('userTypeList', 'editPermissions'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'userTypeList')); ?>">User Type</a></li>
                            <li class="<?php if ($this->params['controller'] == 'users' && in_array($current_page, array('userAreasLists', 'addUserArea'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'userAreasLists')); ?>">User Areas</a></li>
                        </ul>
                    </li>  
                    <?php } ?>
                    
                    <!-- System-->
					<?php if (isset($show_system_menu) && $show_system_menu) { ?>
                    <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, $system_pages_array)) { echo 'active'; } ?>">
                        <a href="#" class="has-ul"><i class="icon-stack2"></i> <span>System</span></a>
                        <ul>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('districtList', 'addDistrict'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'districtList')); ?>">Districts</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('assemblyList', 'addAssembly'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'assemblyList')); ?>">Assemblies</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('blockList', 'addBlock'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'blockList')); ?>">Blocks</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('clusterList', 'addCluster'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'clusterList')); ?>">Clusters</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('panchayatList', 'addPanchayat'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'panchayatList')); ?>">Panchayats</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('villageList', 'addVillage'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'villageList')); ?>">Villages</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('habitationList', 'addHabitation'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'habitationList')); ?>">Tolas</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('diseCodeList', 'addDiseCode'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'diseCodeList')); ?>">Schools</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('languageList', 'addLanguage'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'languageList')); ?>">Languages</a></li>
                            <li class="<?php if ($this->params['controller'] == 'systems' && in_array($current_page, array('SurveyYear'))) { echo 'active'; } ?>"><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'SurveyYear')); ?>">Survey Year</a></li>
                        </ul>
                    </li>  
					<?php } ?>
                    <!-- /main -->
                </ul>
            </div>
        </div>
        <!-- /main navigation -->
    </div>
</div>

<!-- /main sidebar -->
