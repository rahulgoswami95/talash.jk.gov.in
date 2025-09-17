<?php
    echo $this->element('export');
?>
<form name="OoscChildrenTempDetail" id="search_children" action="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'childrenList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'children')); ?>" />
<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($children_search_details['OoscChildrenTempDetail']['search_term']) ? $children_search_details['OoscChildrenTempDetail']['search_term'] : ''));
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // District
                $district_options = array('0'=>'All');
                if (isset($district_details)) {
                    foreach ($district_details as $district) {
                        $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                    }
                }
                //District Disable attribute.
                $disable_district_id_array = array();
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Enabling the district except for the admin and state level users.
                    if(in_array($user_type_id, array('3', '4', '5', '6', '7', '8'))) {
                        foreach($district_options as $id => $value) {
                            if($id != $userAreaDetails[0]['OoscUserArea']['oua_district_id']) {
                                $disable_district_id_array[] =  $id;
                            }
                        }
                    }
                }
                
                echo $this->Form->input('district', array(
                        'options' => $district_options,
                        'class'=>'form-control select',
                        'id' => 'district',
                        'disabled' => $disable_district_id_array,
                        'label' => 'District',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['district']) ? $children_search_details['OoscChildrenTempDetail']['district'] : 0,
                        'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Block
                $block_options = array('0'=>'All');
                if (isset($block_details)) {
                    foreach ($block_details as $block) {
                        $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                    }
                }
                //Block Disable attribute for all except the district officer.
                $disable_block_id_array = array();
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Enabling the block except for the admin, state and District level users.
                    if(in_array($user_type_id, array('4', '5', '6', '7', '8'))) {
                        foreach($block_options as $id => $value) {
                            if($id != $userAreaDetails[0]['OoscUserArea']['oua_block_id']) {
                                $disable_block_id_array[] =  $id;
                            }
                        }
                    }
                }
                echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class'=>'form-control select',
                        'id' => 'block',
                        'disabled' => $disable_block_id_array,
                        'label' => 'Zone',
                        'div' => array('class' => 'form-group'),
                        //Made changes to load the clusters values in dropdown, if admin change the block filter. By Akash Roshan On 05-November-2020 PM ID: 119819
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['block']) ? $children_search_details['OoscChildrenTempDetail']['block'] : 0,
                        'onchange' =>'get_clusters_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getClustersByBlockThroughDisecodes")).'\', this.value, \'cluster\', false, true, \'\', 0);
                            get_panchayats_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByBlockThroughDisecodes")).'\', this.value, \'panchayat\', false, true, \'\', 0);
                            get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\', false, true, \'\', 0);
                        ',
                    )
                );
                ?>
            </div>
            <?php //BOC: Made changes to add the cluster and panchayat filter on the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819?>
            <div class="col-md-2">
                <?php
                // Cluster
                $cluster_options = array('0'=>'All');
                if (isset($cluster_details)) {
                    foreach ($cluster_details as $cluster) {
                        $cluster_options[$cluster['OoscCluster']['oc_id']] = $cluster['OoscCluster']['oc_cluster_name'];
                    }
                }
                
                //Cluster Disable attribute for all except the district and block officer.
                $disable_cluster_id_array = array();
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Enabling the cluters except for the admin, state, District and block level users.
                    if(in_array($user_type_id, array('5', '6', '7', '8'))) {
                        foreach($cluster_options as $id => $value) {
                            if($id != $userAreaDetails[0]['OoscUserArea']['oua_cluster_id']) {
                                $disable_cluster_id_array[] =  $id;
                            }
                        }
                    }
                }
                
                echo $this->Form->input('cluster', array(
                        'options' => $cluster_options,
                        'class'=>'form-control select',
                        'id' => 'cluster',
                        'disabled' => $disable_cluster_id_array,
                        'label' => 'Cluster',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['cluster']) ? $children_search_details['OoscChildrenTempDetail']['cluster'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Panchayat
                $panchayat_options = array('0'=>'All');
                if (isset($panchayat_details)) {
                    foreach ($panchayat_details as $panchayat) {
                        $panchayat_options[$panchayat['OoscPanchayat']['op_id']] = $panchayat['OoscPanchayat']['op_panchayat_name'];
                    }
                }
                //Enabling panchayat for all the planner and surveyor.
                $disable_panchayat_id_array = array();
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Disabled all the district except the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        foreach($panchayat_options as $id => $value) {
                            if($id != $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id']) {
                                $disable_panchayat_id_array[] =  $id;
                            }
                        }
                    }
                }
                
                //Passing the mapped villages to the school of the surveyor and planning officer. So that it will fetch only those villages under panchayat.
                $user_mapped_village_string = '';
                if(isset($user_type_id) && in_array($user_type_id, array('7', '8')) && isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                    $user_mapped_village_string = implode(',', $user_mapped_village_array);
                }
                echo $this->Form->input('panchayat', array(
                        'options' => $panchayat_options,
                        'class'=>'form-control select',
                        'id' => 'panchayat',
                        'disabled' => $disable_panchayat_id_array,
                        'label' => 'Panchayat/Municipal',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['panchayat']) ? $children_search_details['OoscChildrenTempDetail']['panchayat'] : 0
                    )
                );
                ?>
            </div>
            <?php //EOC: Made changes to add the cluster and panchayat filter on the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819?>
            <!--BOC neeraj.kumar@velsof.com 18-Dec-2019 added village and tola filter-->            
            <div class="col-md-2">
                <?php
                // Village
                $village_options = array('0'=>'All');
                if (isset($village_details)) {
                    foreach ($village_details as $village) {
                        $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
                    }
                }
                //Village Disable attribute for all except the planning and surveyor user
                $disable_village_id_array = array();
                if (isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Enabling the village except for the admin, state, district, block and monitoring level users.
                    if (in_array($user_type_id, array( '7', '8'))) {
                        foreach ($village_options as $id => $value) {
                            if ($id != $userAreaDetails[0]['OoscUserArea']['oua_village_id']) {
                                $disable_village_id_array[] = $id;
                            }
                        }
                    }
                }
                echo $this->Form->input('village', array(
                        'options' => $village_options,
                        'class'=>'form-control select',
                        'id' => 'village',
                        'disabled' => $disable_village_id_array,
                        'label' => 'Village/Ward',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['village']) ? $children_search_details['OoscChildrenTempDetail']['village'] : 0,
                        'onchange' =>'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,true,\'\')',
                    )
                );
                ?>
            </div>     
            <div class="col-md-2">
                <?php
                // Habitation
                $habitation_options = array('0'=>'All');
                if (isset($habitation_details)) {
                    foreach ($habitation_details as $habitation) {
                        $habitation_options[$habitation['OoscHabitation']['oh_id']] = $habitation['OoscHabitation']['oh_habitation_name'];
                    }
                }
                echo $this->Form->input('habitation', array(
                        'options' => $habitation_options,
                        'class'=>'form-control select',
                        'id' => 'habitation',
                        'label' => 'Habitation',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['habitation']) ? $children_search_details['OoscChildrenTempDetail']['habitation'] : 0
                    )
                );
                ?>
            </div>
            <!--EOC-->
            
            <div class="col-md-2">
                <?php
                // Approval Status
                $approval_status_options = array('0' => 'All', '1' => 'Pending for Approval', '2' => 'Approved', '3' => 'Disapproved');
                echo $this->Form->input('approval_status', array(
                        'options' => $approval_status_options,
                        'class'=>'form-control select',
                        'id' => 'approval_status',
                        'label' => 'Approval Status',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['approval_status']) ? $children_search_details['OoscChildrenTempDetail']['approval_status'] : 0
                    )
                );
                ?>
            </div>
            
            <!--BOC #115947 neeraj.kumar 19-Feb-2020 , Disability filter added-->
            <div class="col-md-2">
                <?php
                // Disability
                $disability_options = array('0'=>'All','2' => 'Yes','1' => 'No');
                
                echo $this->Form->input('disability_option', array(
                        'options' => $disability_options,
                        'class'=>'form-control select',
                        'id' => 'disability_option',
                        'label' => 'Disability',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_search_details['OoscChildrenTempDetail']['disability_option']) ? $children_search_details['OoscChildrenTempDetail']['disability_option'] : 0
                    )
                );
                ?>
            </div>            
            <!--added the survey year filter. By Saurav Choudhary on 21-Jan-2022. Task #127326--> 
            <div class="col-md-2">
                    <?php
                    // Year Filter
                    $year_options = array('0'=>'All');
                    $current_year = date("Y");
                    //added changes to start the survey year dropdown from the least available survey year instead of hardcoded value. By Saurav Choudhary on 21-Jan-2022. Task #127326
                    for ($i = $minimum_survey_year; $i <= $current_year; $i++) {
                            $year_options[$i] = $i;
                    }
                    echo $this->Form->input('survey_year', array(
                                    'options' => $year_options,
                                    'class'=>'form-control select',
                                    'id' => 'survey_year',
                                    'label' => 'Survey Year',
                                    'div' => array('class' => 'form-group'),
                                    'value' => isset($children_search_details['OoscChildrenTempDetail']['survey_year']) ? $children_search_details['OoscChildrenTempDetail']['survey_year'] : 0,
                            )
                    );
                    ?>
        </div>
        </div>
        <div class="row">
            <!--BOC #115947 neeraj.kumar 19-Feb-2020 , Disability filter added-->
            <div class="col-md-4">
                    <label for="date_range">Date Range</label>
                    <div class="input-daterange input-group" id="pickDate">
                        <input type="text" class="form-control" id= "pickadate-format-startdate" name="date_rangestart" value="<?php echo isset($children_search_details['OoscChildrenTempDetail']['datestart']) ? $children_search_details['OoscChildrenTempDetail']['datestart']: '' ; ?>"/>
                        <span class="input-group-addon x-primary">to</span>
                        <input type="text" class="form-control" name="date_rangeend" id= "pickadate-format-enddate" value="<?php echo isset($children_search_details['OoscChildrenTempDetail']['dateend']) ? $children_search_details['OoscChildrenTempDetail']['dateend']: '' ; ?>"/>
                    </div>
            </div>
            <div class="col-md-2 mt-20" style="text-align: center;">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "survey", "action" => "childrenList")).'\')'));
                echo $this->Form->button('Filter', array('type' => 'submit','class'=>'btn btn-success ml-10','name' =>"filter",'value' => '1'));
                ?>
            </div>
        </div>
        <div class="table-responsive">
            <?php echo $this->element('table_list_counter'); ?>
            <div class="wrapper_top">
                <div class="div_top"></div>
            </div>
            <div class="wrapper_bottom">
                <div class="div_bottom">
                    <table id="basic-table" class="table table-striped table-hover" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <!--BOC: Added new column 'Registration ID' to show ID of each entry, so that it can be used in updating the reported oosc details. By Saurav Choudhary on 09-Apr-2021 PM ID : 121681-->
                                <th>Registration ID</th>
                                <!--EOC: Added new column 'Registration ID' to show ID of each entry, so that it can be used in updating the reported oosc details. By Saurav Choudhary on 09-Apr-2021 PM ID : 121681-->
                                <th>Household Code</th>
                                <th>Child S.No.</th>
                                <th>Child Name</th>
                                <th>Father Name</th>
                                <th>Mother Name</th>
                                <th>District Name</th>
                                <th>Zone Name</th>
                                <?php //BOC: Added the Cluster and Panchayat columns in the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819?>
                                <th>Cluster</th>
                                <th>Panchayat/Municipal</th>
                                <?php //EOC: Added the Cluster and Panchayat columns in the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819?>
                                <th>Village/Ward</th>
                                <th>Habitation</th>
                                <th>DOB</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Marital Status</th>
                                <th>Is Child Disabled?</th>
                                <th>Education Status</th>
                                <th>Enrolled/Dropped-Out Class</th>
                                <th>Enrolled Institute</th>
                                <th>Approval Status</th>
                                <th>Surveyor</th>
                                <th>Added On</th>
                                <th class='text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $record_counter = $startRecord - 1;
                            if (isset($results) && count($results) > 0) {
                                foreach ($results as $result) {
                                    $record_counter++;
                                    ?>
                                    <tr>
                                        <?php //BOC: Added validation to show the data if found in the result. Because it was showing "()" on the listing page. By Akash Roshan On 11-November-2020 PM ID: 119819?>
                                        <td><?php echo !empty($record_counter) ? $record_counter : 'NA'; ?></td>
                                        <!--BOC: Added new column 'Registration ID' to show ID of each entry, so that it can be used in updating the reported oosc details. By Saurav Choudhary on 09-Apr-2021 PM ID : 121681-->
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_id']) ? $result['OoscChildrenTempDetail']['ocd_id'] : 'NA'; ?></td>
                                        <!--EOC: Added new column 'Registration ID' to show ID of each entry, so that it can be used in updating the reported oosc details. By Saurav Choudhary on 09-Apr-2021 PM ID : 121681-->
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_household_code']) ? $result['OoscChildrenTempDetail']['ocd_household_code'] : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_sno']) ? $result['OoscChildrenTempDetail']['ocd_sno'] : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_child_name']) ? $result['OoscChildrenTempDetail']['ocd_child_name'] : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_father_name']) ? $result['OoscChildrenTempDetail']['ocd_father_name'] : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_mother_name']) ? $result['OoscChildrenTempDetail']['ocd_mother_name'] : 'NA'; ?></td>
                                        <?php //BOC: Made changes to show the cluster and panchayat name on the children listing page. And also ID of each area hieararchy as we have to show it along with the name like: PALAMU (2002). By Akash Roshan On 05-November-2020 PM ID: 119819 ?>
                                        <td><?php echo !empty($result['od']['od_district_name']) ? $result['od']['od_district_name'] . ' ('.$result['od']['od_id'] . ')' : 'NA'; ?></td>
                                        <td><?php echo !empty($result['ob']['ob_block_name']) ? $result['ob']['ob_block_name'] . ' ('.$result['ob']['ob_id'] . ')' : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] . ' ('.$result['OoscCluster']['oc_id'] . ')' : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] . ' ('.$result['OoscPanchayat']['op_id'] . ')' : 'NA'; ?></td>
                                        <td><?php echo !empty($result['Village']['ov_village_name']) ? $result['Village']['ov_village_name'] . ' ('.$result['Village']['ov_id'] . ')' : 'NA'; ?></td>
                                        <td><?php echo !empty($result['Habitation']['oh_habitation_name']) ? $result['Habitation']['oh_habitation_name'] . ' ('.$result['Habitation']['oh_id'] . ')' : 'NA'; ?></td>
                                        <?php //EOC: Made changes to show the cluster and panchayat name on the children listing page. And also ID of each area hieararchy as we have to show it along with the name like: PALAMU (2002). By Akash Roshan On 05-November-2020 PM ID: 119819 ?>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscChildrenTempDetail']['ocd_dob'])); ?></td>
                                        <td><?php echo !empty($result['OoscChildrenTempDetail']['ocd_age']) ? $result['OoscChildrenTempDetail']['ocd_age'] . ' Years' : 'NA'; ?></td>
                                        <td><?php echo (($result['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : (($result['OoscChildrenTempDetail']['ocd_gender'] == '2') ? 'Female' : 'Transgender')); ?></td>
                                        <td><?php echo !empty($dropdownContentList[$result['OoscChildrenTempDetail']['ocd_marital_status']]) ? $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_marital_status']] : 'NA'; ?></td>
                                        <td><?php echo ($result['OoscChildrenTempDetail']['ocd_is_child_disabled'] == '2') ? 'Yes' : 'No'; ?></td>
                                        <td><?php echo !empty($dropdownContentList[$result['OoscChildrenTempDetail']['ocd_education_status']]) ? $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_education_status']] : 'NA'; ?></td>
                                        
                                        <td><?php
                                            //Made changes to first check and show the enrolled class.
                                            if(!empty($result['OoscChildrenTempDetail']['ocd_enrolled_class']) && $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_class']] != 'NA') {
                                                echo $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_class']];
                                            }
                                            //To check and show the dropout class.
                                            else if(!empty($result['OoscChildrenTempDetail']['ocd_dropout_class']) && $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_dropout_class']] != 'NA') {
                                                echo $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_dropout_class']];
                                            }
                                            //If both not found the showing NA.
                                            else {
                                                echo 'NA';
                                            }
                                            ?></td>
                                        <?php //BOC: Made changes to show the "Enrolled Institute" as Yes/No depenind on it's value. By Akash Roshan On 05-November-2020 PM ID: 119819?>
                                        <td><?php echo ($result['OoscChildrenTempDetail']['ocd_enrolled_institute'] == '2') ? 'Yes' : 'No'; ?></td>
                                        <!--Approval Status Column added by Akash on 28-Nov-2020-->
                                        <td><?php echo ($result['OoscHouseholdTempDetails']['ohd_approval_status'] == '1') ? 'Pending for Approval' : (($result['OoscHouseholdTempDetails']['ohd_approval_status'] == '2') ? 'Approved' : 'Disapproved'); ?></td>
                                        <!--<td><?php //echo !empty($result['OoscHouseholdTempDetails']['ohd_surveyor_name']) ? $result['OoscHouseholdTempDetails']['ohd_surveyor_name'] : 'NA'; ?></td>-->
                                        <?php //EOC: Made changes to show the "Enrolled Institute" as Yes/No depenind on it's value. By Akash Roshan On 05-November-2020 PM ID: 119819?>
                                        <td><?php 
                                            //BOC: Made changes to show the surveryor details if found otherwise showing NA. By Akash Roshan On 11-November-2020 PM ID: 119819
                                            if( (!empty($result['ou']['ou_user_first_name']) || !empty($result['ou']['ou_user_first_name']) ) && !empty($result['ou']['ou_user_name'])) {
                                                echo $result['ou']['ou_user_first_name'] . ' ' . $result['ou']['ou_user_last_name'] . ' (' . $result['ou']['ou_user_name'] . ')';
                                            } else {
                                                echo 'NA';
                                            }
                                            //EOC: Made changes to show the surveryor details if found otherwise showing NA. By Akash Roshan On 11-November-2020 PM ID: 119819
                                            ?></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscChildrenTempDetail']['ocd_date_added'])); ?></td>
                                        <?php //EOC: Added validation to show the data if found in the result. Because it was showing "()" on the listing page. By Akash Roshan On 11-November-2020 PM ID: 119819?>
                                        <td class="text-center">
                                            <ul class="icons-list">
                                                <?php 
                                                    if(count($results)<3){
                                                    ?>
                                                     <li class="dropdown dropup">
                                                    <?php    
                                                    }else{
                                                        if(count($results) - $record_counter < 3){ ?>
                                                        <li class="dropdown dropup">
                                                        <?php } else { ?>
                                                        <li class="dropdown">    
                                                    <?php } }?>
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                                        <i class="icon-menu9"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-right">
                                                        <?php //Made changes to directly open the edit children page. By Akash Roshan On 06-November-2020 PM ID: 119819?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addChildrenInformation', 'edit', $result['OoscChildrenTempDetail']['ocd_household_id'])); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                                        <?php 
                                                        if(isset($result['OoscHouseholdTempDetails']['ohd_approval_status']) && $result['OoscHouseholdTempDetails']['ohd_approval_status'] == '2' && !in_array($result['OoscChildrenTempDetail']['ocd_education_status'], array(346, 347, 348))) {
                                                            //BOC: Made changes to show the "Add Planning" button only if enrollment is not done. By Akash Roshan On 20-November-2020 PM ID: 119821
                                                            //if($result['OoscChildrenTempDetail']['ocd_enrolment_status'] != '1') {
                                                            ?>
                                                                <!--<li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addPlanningInformation', $result['OoscChildrenTempDetail']['ocd_id'])); ?>"><i class="icon-pencil"></i> Add Planning</a></li>-->
                                                            <?php
                                                            //}
                                                            //EOC: Made changes to show the "Add Planning" button only if enrollment is not done. By Akash Roshan On 20-November-2020 PM ID: 119821
                                                            //BOC: Made changes to show the "Enroll Child" button only if monitoring is not done. By Akash Roshan On 20-November-2020 PM ID: 119821
                                                            if($result['OoscChildrenTempDetail']['ocd_planning_status'] == 1 && (empty($result['OoscChildrenTempDetail']['ocd_monitoring_user_id']) || $result['OoscChildrenTempDetail']['ocd_monitoring_user_id'] == 0)) {
                                                            ?>
                                                                <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addEnrolmentInformation', $result['OoscChildrenTempDetail']['ocd_id'])); ?>"><i class="icon-pencil"></i> Enroll Child</a></li>
                                                            <?php
                                                            }
                                                            //EOC: Made changes to show the "Enroll Child" button only if monitoring is not done. By Akash Roshan On 20-November-2020 PM ID: 119821
                                                            //BOC: Made changes to show the monitoring button for each child based on the value selected in enrollment and untill mainstreaming not done.
                                                            if($result['OoscChildrenTempDetail']['ocd_enrolment_status'] == 1 && !empty($result['OoscChildrenTempDetail']['ocd_where_enrol']) && $result['OoscChildrenTempDetail']['ocd_mainstream_status'] != '1') {
                                                                /*
                                                                    Normal Monitoring 
                                                                    Home Based CWSN Monitoring.
                                                                    Special training Center Monitoring.
                                                                 */
                                                                //Showing "Normal Monitoring" button except the 274, 275, 276, 281, 370 value of enrolled while enrollment.
                                                                if(!in_array($result['OoscChildrenTempDetail']['ocd_where_enrol'], array(274, 275, 276, 281, 370))) {
                                                                ?>
                                                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addMonitoringInformation', $result['OoscChildrenTempDetail']['ocd_id'])); ?>"><i class="icon-pencil"></i> Normal Monitoring</a></li>
                                                                <?php
                                                                }
                                                                //Showing "Home Based CWSN Monitoring" button if while enrollment "CWSN Children enrolled in Home based education" is selected.
                                                                if($result['OoscChildrenTempDetail']['ocd_where_enrol'] == 274) {
                                                                ?>
                                                                    <!--only home based CWSN-->
                                                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addMonitoringInformation', $result['OoscChildrenTempDetail']['ocd_id'], 'HomeBased')); ?>"><i class="icon-pencil"></i> Home Based Children Monitoring</a></li>
                                                                <?php
                                                                }
                                                            }
                                                            //Showing mainstreaming button if once monitoring has done.
                                                            if(!empty($result['OoscChildrenTempDetail']['ocd_monitoring_user_id']) && $result['OoscChildrenTempDetail']['ocd_monitoring_user_id'] > 0) {
                                                            ?>
                                                                <!--FinalMainstreamInformation-->
                                                                <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addFinalMainstreamInformation', $result['OoscChildrenTempDetail']['ocd_id'])); ?>"><i class="icon-pencil"></i> Final Mainstreaming</a></li>
                                                            <?php
                                                            }
                                                        }
                                                        ?>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </td> 
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="22"><?php echo $norecord; ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php echo $this->element('table_paginator'); ?>
    </div>
</div>
</form>

