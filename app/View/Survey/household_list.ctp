<?php
    echo $this->element('export');
?>
<form name="OoscHouseholdTempDetail" id="search_household" action="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'households')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($household_search_details['OoscHouseholdTempDetail']['search_term']) ? $household_search_details['OoscHouseholdTempDetail']['search_term'] : ''));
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['district']) ? $household_search_details['OoscHouseholdTempDetail']['district'] : 0,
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['block']) ? $household_search_details['OoscHouseholdTempDetail']['block'] : 0,
                        //Made changes to load the clusters values in dropdown, if admin change the block filter. By Akash Roshan On 05-November-2020 PM ID: 119819
                        'onchange' =>'get_clusters_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getClustersByBlockThroughDisecodes")).'\', this.value, \'cluster\', false, true, \'\', 0);
                            get_panchayats_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByBlockThroughDisecodes")).'\', this.value, \'panchayat\', false, true, \'\', 0);
                            get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\', false, true, \'\', 0);
                        ',
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Cluster
                $cluster_options = array('0'=>'All');
                if (isset($cluster_details) && is_array($cluster_details)) {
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['cluster']) ? $household_search_details['OoscHouseholdTempDetail']['cluster'] : 0,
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['panchayat']) ? $household_search_details['OoscHouseholdTempDetail']['panchayat'] : 0
                    )
                );
                ?>
            </div>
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['village']) ? $household_search_details['OoscHouseholdTempDetail']['village'] : 0,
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['habitation']) ? $household_search_details['OoscHouseholdTempDetail']['habitation'] : 0
                    )
                );
                ?>
            </div>
            <!--added the survey year filter. By Saurav Choudhary on 24-Jan-2022. Task #127325--> 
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
                                    'value' => isset($household_search_details['OoscHouseholdTempDetail']['survey_year']) ? $household_search_details['OoscHouseholdTempDetail']['survey_year'] : 0,
                            )
                    );
                    ?>
            </div>
            <!--added the date range filter. By Saurav Choudhray on 22-Jan-2022. Task #127326--> 
            <div class="col-md-4">
                    <label for="date_range">Date Range</label>
                    <div class="input-daterange input-group" id="pickDate">
                        <input type="text" class="form-control" id= "pickadate-format-startdate" name="date_rangestart" value="<?php echo isset($household_search_details['OoscHouseholdTempDetail']['datestart']) ? $household_search_details['OoscHouseholdTempDetail']['datestart']: '' ; ?>"/>
                        <span class="input-group-addon x-primary">to</span>
                        <input type="text" class="form-control" name="date_rangeend" id= "pickadate-format-enddate" value="<?php echo isset($household_search_details['OoscHouseholdTempDetail']['dateend']) ? $household_search_details['OoscHouseholdTempDetail']['dateend']: '' ; ?>"/>
                    </div>
            </div>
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
                        'value' => isset($household_search_details['OoscHouseholdTempDetail']['approval_status']) ? $household_search_details['OoscHouseholdTempDetail']['approval_status'] : 0
                    )
                );
                ?>
            </div>
            
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "survey", "action" => "householdList")).'\')'));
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
                                <th>Household Code</th>
                                <th>Household Head</th>
                                <!--columns commented to optimize the household listing page. By Saurav Choudahry on 09-Mar-2022. Task #128889-->
<!--                                <th>District</th>
                                <th>Zone</th>
                                <th>Cluster</th>
                                <?php //BOC: Move the Panchayat just after the Cluster for the correct hierarchy. By Akash Roshan On 04-November-2020 PM ID: 119819?>
                                <th>Panchayat/Municipal</th>
                                <?php //EOC: Move the Panchayat just after the Cluster for the correct hierarchy. By Akash Roshan On 04-November-2020 PM ID: 119819?>
                                <th>Village/Ward</th>
                                <th>Habitation</th>
                                <th>Household Gender</th>
                                <th>Marital Status</th>
                                <th>Religion</th>
                                <th>Social Group</th>
                                <th>Main Occupation</th>
                                <th>Is in BPL?</th>
								Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                                <th>Total Members</th>
                                <th>Male Members</th>
                                <th>Female Members</th>
                                <th>Transgender Members</th>
                                <?php //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805) ?>
                                <th>Age: 3-5+ Members</th>
                                <th>Age: 6-10+ Members</th>
                                <th>Age: 11-13+ Members</th>
                                <th>Age: 14-15+ Members</th>
                                <th>Age: 16-17+ Members</th>
                                <th>Age: 18+ Members</th> -->
                                
                                <th>Surveyor</th>
                                <th>Survey Date</th>
                                <th>Survey Year</th>
                                <th>Approval Status</th>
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
                                        <td><?php echo !empty($result['OoscHouseholdTempDetail']['ohd_household_code']) ? $result['OoscHouseholdTempDetail']['ohd_household_code'] : 'NA'; ?></td>
                                        <td><?php echo !empty($result['OoscHouseholdTempDetail']['ohd_household_head']) ? $result['OoscHouseholdTempDetail']['ohd_household_head'] : 'NA'; ?></td>
                                        <!--columns commented to optimize the household listing page. By Saurav Choudahry on 09-Mar-2022. Task #128889-->
<!--                                        
                                        <td><?php //echo !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] . ' ('.$result['OoscDistrict']['od_id'] . ')' : 'NA'; ?></td>
                                        <td><?php //echo !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] . ' ('.$result['OoscBlock']['ob_id'] . ')' : 'NA'; ?></td>
                                        <td><?php //echo !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] . ' ('.$result['OoscCluster']['oc_id'] . ')' : 'NA'; ?></td>
                                        <td><?php
                                            //BOC: Made changes to list the panchayat of the survey on the household listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
                                            //echo !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] . ' ('.$result['OoscPanchayat']['op_id'] . ')' : 'NA'; 
                                            //EOC: Made changes to list the panchayat of the survey on the household listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
                                            ?></td>
                                        <td><?php //echo !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] . ' ('.$result['OoscVillage']['ov_id'] . ')' : 'NA'; ?></td>
                                        <td><?php //echo !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] . ' ('.$result['OoscHabitation']['oh_id'] . ')' : 'NA'; ?></td>
                                        <td><?php //echo (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '1') ? 'Male' : (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '2') ? 'Female' : 'Transgender')); ?></td>
                                        <td><?php //echo !empty($dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_marital_status']]) ? $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_marital_status']] : 'NA'; ?></td>
                                        <td><?php //echo !empty($dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_religion']]) ? $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_religion']] : 'NA'; ?></td>
                                        <td><?php //echo !empty($dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_social_group']]) ? $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_social_group']] : 'NA'; ?></td>
                                        <td><?php //echo !empty($dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_main_occupation']]) ? $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_main_occupation']] : 'NA'; ?></td>
                                        <td><?php //echo ($result['OoscHouseholdTempDetail']['ohd_is_in_bpl'] == '2') ? 'Yes' : 'No'; ?></td>
										Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_total_members']) ? $result['OoscHouseholdTempDetail']['ohd_total_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_male_members']) ? $result['OoscHouseholdTempDetail']['ohd_male_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_female_members']) ? $result['OoscHouseholdTempDetail']['ohd_female_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_transgender_members']) ? $result['OoscHouseholdTempDetail']['ohd_transgender_members'] : 0; ?></td>
                                        <?php //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805) ?>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] : 0; ?></td>
                                        <td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) ? $result['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] : 0; ?></td>
                                        -->
                                        <td><?php 
                                            //BOC: Made changes to show the surveryor details if found otherwise showing NA. By Akash Roshan On 11-November-2020 PM ID: 119819
                                            if( (!empty($result['OoscUser']['ou_user_first_name']) || !empty($result['OoscUser']['ou_user_first_name']) ) && !empty($result['OoscUser']['ou_user_name'])) {
                                                echo $result['OoscUser']['ou_user_first_name'] . ' ' . $result['OoscUser']['ou_user_last_name'] . ' (' . $result['OoscUser']['ou_user_name'] . ')';
                                            } else {
                                                echo 'NA';
                                            }
                                            //EOC: Made changes to show the surveryor details if found otherwise showing NA. By Akash Roshan On 11-November-2020 PM ID: 119819
                                            ?></td>
                                        <!--<td><?php //echo !empty($result['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $result['OoscHouseholdTempDetail']['ohd_surveyor_name'] : 'NA'; ?></td>-->
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscHouseholdTempDetail']['ohd_survey_date'])); ?></td>
                                        <td><?php echo !empty($result['OoscHouseholdTempDetail']['ohd_survey_year']) ? $result['OoscHouseholdTempDetail']['ohd_survey_year'] : 'NA'; ?></td>
										<!--Approval Status Column added by Harsh Agarwal on 24-Nov-2020-->
										<td><?php echo ($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '1') ? 'Pending for Approval' : (($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') ? 'Approved' : 'Disapproved'); ?></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscHouseholdTempDetail']['ohd_date_added'])); ?></td>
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
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addHousehold', 'edit', $result['OoscHouseholdTempDetail']['ohd_id'])); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                                        <?php 
                                                        //BOC: Made changes to show the dataApproval module button for each householder so that admin can approve and disapprove it. This button will not show to the surveryor type user. By Akash Roshan On 09-November-2020 PM ID: 119819
                                                        if(isset($user_type_id) && $user_type_id != '8' && $result['OoscHouseholdTempDetail']['ohd_approval_status'] == '1') {
                                                        ?>
                                                            <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'dataApproval', $result['OoscHouseholdTempDetail']['ohd_id'])); ?>"><i class="icon-pencil"></i> Approve/Disapprove</a></li>
                                                        <?php
                                                        }
                                                        //EOC: Made changes to show the dataApproval module button for each householder so that admin can approve and disapprove it. This button will not show to the surveryor type user. By Akash Roshan On 09-November-2020 PM ID: 119819
                                                        ?>
                                                        
                                                        <?php
                                                        //BOC: check if disapprove after approved survey permission is granted to this user. Added by Arihant Jain on 30-Sep-2021 (PM ID: 124943)
                                                        if(isset($disapprove_after_approve_daccess_permission) && $disapprove_after_approve_daccess_permission = true && $result['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') {
                                                        ?>
                                                            <li><a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'dataApproval', $result['OoscHouseholdTempDetail']['ohd_id'])); ?>"><i class="icon-pencil"></i> Disapprove</a></li>
                                                        <?php
                                                        }
                                                        //EOC: check if disapprove after approved survey permission is granted to this user. Added by Arihant Jain on 30-Sep-2021 (PM ID: 124943)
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
                                    <td colspan="26"><?php echo $norecord; ?></td>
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

