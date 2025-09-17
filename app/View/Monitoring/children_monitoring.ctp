<?php
    echo $this->element('export');
?>
<form name="OoscChildrenMonitoringFormTempDetail" id="search_children" action="<?php echo $this->Html->url(array('controller' => 'monitoring', 'action' => 'childrenMonitoring')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'childrenMonitoring')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['search_term']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['search_term'] : ''));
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
                echo $this->Form->input('district', array(
                        'options' => $district_options,
                        'class'=>'form-control select',
                        'id' => 'district',
                        'label' => 'District',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['district']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['district'] : 0,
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
                echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class'=>'form-control select',
                        'id' => 'block',
                        'label' => 'Zone',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['block']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['block'] : 0,
                        'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\'), get_panchayats(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayats")).'\', this.value, \'panchayat\',false,false,\'\'), get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\',false,false,\'\')',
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
                echo $this->Form->input('panchayat', array(
                        'options' => $panchayat_options,
                        'class'=>'form-control select',
                        'id' => 'panchayat',
                        'label' => 'Panchayat/Municipal',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['panchayat']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['panchayat'] : 0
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
                echo $this->Form->input('village', array(
                        'options' => $village_options,
                        'class'=>'form-control select',
                        'id' => 'village',
                        'label' => 'Village/Ward',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['village']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['village'] : 0,
                        'onchange' =>'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\')',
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
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['habitation']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['habitation'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Pray Practice
                $pray_options = array('0' => 'All', '2' => 'No', '1' => 'Yes');
                echo $this->Form->input('pray_status', array(
                        'options' => $pray_options,
                        'class'=>'form-control select',
                        'id' => 'pray_status',
                        'label' => 'Pray Practice',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['pray_status']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['pray_status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Play Activity
                $play_options = array('0' => 'All', '2' => 'No', '1' => 'Yes');
                echo $this->Form->input('play_status', array(
                        'options' => $play_options,
                        'class'=>'form-control select',
                        'id' => 'play_status',
                        'label' => 'Play Activity',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['play_status']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['play_status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                //TLM availability
                $tlm_options = array('0' => 'All', '2' => 'No', '1' => 'Yes');
                echo $this->Form->input('tlm_status', array(
                        'options' => $tlm_options,
                        'class'=>'form-control select',
                        'id' => 'tlm_status',
                        'label' => 'TLM availability',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['tlm_status']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['tlm_status'] : 0
                    )
                );
                ?>
            </div>                  
            <!--BOC #115947 neeraj.kumar 19-Feb-2020 , Disability filter added-->
            <div class="col-md-2">
                <?php
                // Disability
                $disability_options = array('0'=>'All','1' => 'Yes','2' => 'No');
                
                echo $this->Form->input('disability_option', array(
                        'options' => $disability_options,
                        'class'=>'form-control select',
                        'id' => 'disability_option',
                        'label' => 'Disability',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['disability_option']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['disability_option'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-4">
                    <label for="date_range">Monitoring Date Range</label>
                    <div class="input-daterange input-group" id="pickDate">
                        <input type="text" class="form-control" id= "pickadate-format-startdate" name="date_rangestart" value="<?php echo isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['datestart']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['datestart']: '' ; ?>"/>
                        <span class="input-group-addon x-primary">to</span>
                        <input type="text" class="form-control" name="date_rangeend" id= "pickadate-format-enddate" value="<?php echo isset($children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['dateend']) ? $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['dateend']: '' ; ?>"/>
                    </div>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'submit','class'=>'btn btn-primary','name' =>"reset",'value' =>'1'));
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
                                <!--<th>Shiksha Sevak / KRP name</th>-->                                
                                <th>Form Id</th>
                                <th>KRP Name</th>
                                <!--BOC neeraj.kumar@velsof.com : 24-Feb-2020 , Added District and block-->
                                <th>District Name</th> 
                                <th>Zone Name</th>                                                              
                                <th>School Name</th>
                                <th>School Udise Code</th>
                                <th>Panchayat/Municipal Name</th>
                                <th>Habitation</th>
                                <th>Coaching Center</th>
                                <th>Monitoring Date</th>
                                <th>Prayer Practice</th>
                                <th>Play Activity</th>
                                <th>TLM Availability</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                
                                <th>Child Name</th> 
                                <!--<th>Social Group</th>--> 
                                <th>Class</th> 
                                <th>Attendance</th> 
                                <th>Language</th> 
                                <th>Math</th> 
                                <!--BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column-->
                                <th>Is Child Disabled?</th>
                                <th>Added On</th>                                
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
                                        <td><?php echo $record_counter; ?></td>
                                        <!-- <td><?php echo $result['OoscUser']['ou_user_first_name']." ".$result['OoscUser']['ou_user_last_name']; ?></td>-->
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_form_id']; ?></td>
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_krp_user_name']; ?></td>
                                        <!--BOC neeraj.kumar@velsof.com : 24-Feb-2020 , Added District and block-->
                                        <td><?php echo isset($result['District']['od_district_name']) ? $result['District']['od_district_name'] : 'NA'; ?></td>
                                        <td><?php echo isset($result['Block']['ob_block_name']) ? $result['Block']['ob_block_name'] : 'NA'; ?></td>
                                        
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_school_name']; ?></td>                                        
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_school_dise_code']; ?></td>                                        
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_panchayat_name']; ?></td>
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_habitation_name']; ?></td>
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_coaching_center']; ?></td>                                        
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_monitoring_date'])); ?></td>                                        
                                        <td><?php echo ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_pray_practice'] == '1') ? 'Yes' : 'No'; ?></td>
                                        <td><?php echo ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_play_activity'] == '1') ? 'Yes' : 'No'; ?></td>
                                        <td><?php echo ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_tlm_availability'] == '1') ? 'Yes' : 'No'; ?></td>                                        
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_latitude']; ?></td>
                                        <td><?php echo $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_longitude']; ?></td>
                                        
                                        <td><?php echo isset($result['SurveyDetail']['ocd_child_name']) && !empty($result['SurveyDetail']['ocd_child_name']) ? $result['SurveyDetail']['ocd_child_name'] : 'NULL'; ?></td>
                                        <!--<td><?php echo isset($result['MonitoringFormData']['ocmd_social_group']) && !empty($result['MonitoringFormData']['ocmd_social_group']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']] : 'NA'; ?></td>-->
                                        <td><?php echo isset($result['MonitoringFormData']['ocmd_class_id']) && !empty($result['MonitoringFormData']['ocmd_class_id']) ? $result['MonitoringFormData']['ocmd_class_id'] : 'NULL'; ?></td>
                                        <td><?php echo isset($result['MonitoringFormData']['ocmd_attendance']) && !empty($result['MonitoringFormData']['ocmd_attendance']) ? $result['MonitoringFormData']['ocmd_attendance'] == '1' ? 'Present': 'Absent' : 'NA'; ?></td>
                                        
										<?php 
										//Changes added by Harsh Agarwal (hagarwal@velsof.com) on 11-Mar-2020 to show "To be examined" for absent child
										if (isset($result['MonitoringFormData']['ocmd_attendance']) && $result['MonitoringFormData']['ocmd_attendance'] != '1') { ?>
											<td>To be examined</td>
											<td>To be examined</td>
										<?php } else { ?>
											<td><?php echo isset($result['MonitoringFormData']['ocmd_language']) && !empty($result['MonitoringFormData']['ocmd_language']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_language']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_language']] : 'NA'; ?></td>
											<td><?php echo isset($result['MonitoringFormData']['ocmd_math']) && !empty($result['MonitoringFormData']['ocmd_math']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_math']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_math']] : 'NA'; ?></td>
										<?php }
										//EOC - 11-Mar-2020
										?>
                                        <!-- BOC #115947 neeraj.kumar@velsof.com :19-Feb-2020 , Is child disabled column added -->
                                        <td><?php echo isset($result['SurveyDetail']['ocd_is_child_disabled']) ? ($result['SurveyDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No' : 'NA'; ?></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_date_added'])); ?></td>                                        
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="29"><?php echo $norecord; ?></td>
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

