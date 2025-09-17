<?php
echo $this->element('reportedChildExport');
?>
<form name="OoscChildByReporterTempDetails" id="OoscChildByReporterTempDetails" action="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'reportedChildrenList')); ?>" method="post">
    <?php echo $this->MyForm->csrfField();?>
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
                <div class="col-md-4">
                    <?php
                    //Search Term
                    echo $this->Form->input("search_term", array('class' => 'form-control', 'label' => 'Search', 'div' => array('class' => 'form-group'), 'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['search_term']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['search_term'] : ''));
                    ?>
                </div>
                <div class="col-md-2">
                    <?php
                    // District
                    $district_options = array('0' => 'All');
                    if (isset($district_details)) {
                        foreach ($district_details as $district) {
                            $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                        }
                    }
                    //District Disable attribute.
                    $disable_district_id_array = array();
                    if (isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                        //Enabling the district except for the admin and state level users.
                        if (in_array($user_type_id, array('3', '4', '5', '6', '7', '8'))) {
                            foreach ($district_options as $id => $value) {
                                if ($id != $userAreaDetails[0]['OoscUserArea']['oua_district_id']) {
                                    $disable_district_id_array[] = $id;
                                }
                            }
                        }
                    }

                    echo $this->Form->input('district', array(
                        'options' => $district_options,
                        'class' => 'form-control select',
                        'id' => 'district',
                        'disabled' => $disable_district_id_array,
                        'label' => 'District',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['district']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['district'] : 0,
                        'onchange' => 'get_blocks(\'' . $this->Html->url(array("controller" => "systems", "action" => "getBlocks")) . '\', this.value, \'block\', false, true, \'\', 0)',
                            )
                    );
                    ?>
                </div>
                <div class="col-md-2">
                    <?php
                    // Block
                    $block_options = array('0' => 'All');
                    if (isset($block_details)) {
                        foreach ($block_details as $block) {
                            $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                        }
                    }
                    //Block Disable attribute for all except the district officer.
                    $disable_block_id_array = array();
                    if (isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                        //Enabling the block except for the admin, state and District level users.
                        if (in_array($user_type_id, array('4', '5', '6', '7', '8'))) {
                            foreach ($block_options as $id => $value) {
                                if ($id != $userAreaDetails[0]['OoscUserArea']['oua_block_id']) {
                                    $disable_block_id_array[] = $id;
                                }
                            }
                        }
                    }
                    echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class' => 'form-control select',
                        'id' => 'block',
                        'disabled' => $disable_block_id_array,
                        'label' => 'Block',
                        'div' => array('class' => 'form-group'),
                        'onchange' => 'get_clusters_by_block_through_disecodes(\'' . $this->Html->url(array("controller" => "systems", "action" => "getClustersByBlockThroughDisecodes")) . '\', this.value, \'cluster\', false, true, \'\', 0);
                            get_panchayats_by_block_through_disecodes(\'' . $this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByBlockThroughDisecodes")) . '\', this.value, \'panchayat\', false, true, \'\', 0);
                            get_villages_by_block(\'' . $this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")) . '\', this.value, \'village\', false, true, \'\', 0);
                        ',
                        'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['block']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['block'] : 0
                            )
                    );
                    ?>
                </div>
                <!--BOC neeraj.kumar@velsof.com 18-Dec-2019 added village and tola filter-->            
                <div class="col-md-2">
                    <?php
                    // Village
                    $village_options = array('0' => 'All');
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
                        'class' => 'form-control select',
                        'id' => 'village',
                        'disabled' => $disable_village_id_array,
                        'label' => 'Village/Ward',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['village']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['village'] : 0,
                        //'onchange' => 'get_habitations(\'' . $this->Html->url(array("controller" => "systems", "action" => "getHabitations")) . '\', this.value, \'habitation\',false,true,\'\')',
                            )
                    );
                    ?>
                </div>     
                
                <div class="col-md-2">
                    <?php
                    // Status
                    $status_options = array('-1' => 'All');
                    $status_options[0] = Configure::read('CHILD_STATUS_0');
                    $status_options[1] = Configure::read('CHILD_STATUS_1');
                    $status_options[2] = Configure::read('CHILD_STATUS_2');
                    $status_options[3] = Configure::read('CHILD_STATUS_3');
                    $status_options[4] = Configure::read('CHILD_STATUS_4');
                        
                    echo $this->Form->input('status', array(
                        'options' => $status_options,
                        'class' => 'form-control select',
                        'id' => 'status',
                        'label' => 'Status',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['status']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['status'] : -1,
                            )
                    );
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                    // Days Since Added filter
                    $days_since_added_options = array('0' => 'All');
                    $days_since_added_options[1] = 'Before 15 days';
                    $days_since_added_options[2] = 'Within 15 days';
                    
                    echo $this->Form->input('days_since_added', array(
                        'options' => $days_since_added_options,
                        'class' => 'form-control select',
                        'id' => 'days_since_added',
                        'label' => 'Reported before/within 15 Days',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($reported_children_search_details['OoscChildByReporterTempDetails']['days_since_added']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['days_since_added'] : 0,
                            )
                    );
                    ?>
                </div>
                <div class="col-md-4">
                    <label for="date_range">Date Range</label>
                    <div class="input-daterange input-group" id="pickDate">
                        <input type="text" class="form-control" id= "pickadate-format-startdate" name="date_rangestart" value="<?php echo isset($reported_children_search_details['OoscChildByReporterTempDetails']['datestart']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['datestart']: '' ; ?>"/>
                        <span class="input-group-addon x-primary" style="padding: 9px 20px 7px 12px">to</span>
                        <input type="text" class="form-control" name="date_rangeend" id= "pickadate-format-enddate" value="<?php echo isset($reported_children_search_details['OoscChildByReporterTempDetails']['dateend']) ? $reported_children_search_details['OoscChildByReporterTempDetails']['dateend']: '' ; ?>"/>
                    </div>
                </div>
                <div class="col-md-2 mt-20" style="text-align: center;">
                    <?php
                    echo $this->Form->button('Reset', array('type' => 'button', 'class' => 'btn btn-primary', 'name' => "reset", 'value' => '1', 'onclick' => 'reset_filter(\'' . $this->Html->url(array("controller" => "survey", "action" => "reportedChildrenList")) . '\')'));
                    echo $this->Form->button('Filter', array('type' => 'submit', 'class' => 'btn btn-success ml-10', 'name' => "filter", 'value' => '1'));
                    ?>
                </div>
            </div>
            <div class="row mt-20">
                <?php
                
                $total_reported_girls = 0;
                $total_reported_boys = 0;
                $total_reported_transgenders = 0;
                $total_pending_girls = 0;
                $total_pending_boys = 0;
                $total_pending_transgenders = 0;
                $total_identified_girls = 0;
                $total_identified_boys = 0;
                $total_identified_transgenders = 0;
                $total_unidentified_girls = 0;
                $total_unidentified_boys = 0;
                $total_unidentified_transgenders = 0;
                foreach ($stat_results as $result) {
                    //for status pending
                    if ($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 0) {
                        //for girls
                        if ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2) {
                            $total_pending_girls += 1;
                        }
                        //for boys
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1) {
                            $total_pending_boys += 1;
                        }
                        //for transgenders
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 3) {
                            $total_pending_transgenders += 1;
                        }
                    }
                    //for status identified
                    elseif (in_array($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'], [ 1, 2, 3])) {
                        //for girls
                        if ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2) {
                            $total_identified_girls += 1;
                        }
                        //for boys
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1) {
                            $total_identified_boys += 1;
                        }
                        //for transgenders
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 3) {
                            $total_identified_transgenders += 1;
                        }
                    }
                    //for status unidentified
                    else {
                        //for girls
                        if ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2) {
                            $total_unidentified_girls += 1;
                        }
                        //for boys
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1) {
                            $total_unidentified_boys += 1;
                        }
                        //for transgenders
                        elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 3) {
                            $total_unidentified_transgenders += 1;
                        }
                    }
                }
                $total_reported_girls = $total_pending_girls + $total_identified_girls + $total_unidentified_girls;
                $total_reported_boys = $total_pending_boys + $total_identified_boys + $total_unidentified_boys;
                $total_reported_transgenders = $total_pending_transgenders + $total_identified_transgenders + $total_unidentified_transgenders;
                ?>
                
                <!--setting the stats on cards-->
                <div class="col-md-3">
                    <div class="panel panel-body bg-blue-400 has-bg-image" style="padding:10px">
                        <div class="media no-margin ">
                            <div class="media-body">
                                <span class="text-uppercase text-size-base">Total Reported Children: <?php echo $total_reported_girls + $total_reported_boys + $total_reported_transgenders; ?> </span><br>
                                <span class="text-uppercase text-size-mini">Girls: <?php echo $total_reported_girls; ?></span>&ensp; 
                                <span class="text-uppercase text-size-mini">Boys: <?php echo $total_reported_boys; ?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Transgenders: <?php echo $total_reported_transgenders; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="panel panel-body bg-warning-400 has-bg-image" style="padding:10px">
                        <div class="media no-margin ">
                            <div class="media-body">
                                <span class="text-uppercase text-size-base">Total Pending Children: <?php echo $total_pending_girls + $total_pending_boys + $total_pending_transgenders;?> </span><br>
                                <span class="text-uppercase text-size-mini">Girls: <?php echo $total_pending_girls;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Boys: <?php echo $total_pending_boys;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Transgenders: <?php echo $total_pending_transgenders;?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="panel panel-body bg-green-400 has-bg-image" style="padding:10px">
                        <div class="media no-margin ">
                            <div class="media-body">
                                <span class="text-uppercase text-size-base">Total Identified Children: <?php echo $total_identified_girls + $total_identified_boys + $total_identified_transgenders;?> </span><br>
                                <span class="text-uppercase text-size-mini">Girls: <?php echo $total_identified_girls;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Boys: <?php echo $total_identified_boys;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Transgender: <?php echo $total_identified_transgenders;?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="panel panel-body bg-danger-400 has-bg-image" style="padding:10px">
                        <div class="media no-margin ">
                            <div class="media-body">
                                <span class="text-uppercase text-size-base">Total Unidentified Children: <?php echo $total_unidentified_girls + $total_unidentified_boys + $total_unidentified_transgenders;?> </span><br>
                                <span class="text-uppercase text-size-mini">Girls: <?php echo $total_unidentified_girls;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Boys: <?php echo $total_unidentified_boys;?></span>&ensp;
                                <span class="text-uppercase text-size-mini">Transgender: <?php echo $total_unidentified_transgenders;?></span>
                            </div>
                        </div>
                    </div>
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
                                    <th>Child Name</th>
                                    <th>Father Name</th>
                                    <th>Mother Name</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>District</th>
                                    <th>Block</th>
                                    <th>Village</th>
                                    <th>Registration ID</th>
                                    <th>Status</th>
                                    <th>Added On</th>
                                    <th class='text-center'>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $startRecord = 1;
                                $record_counter = $startRecord - 1;
                                if (isset($results) && count($results) > 0) {
                                    foreach ($results as $result) {
                                        $record_counter++;
                                        ?>
                                        <tr>
                                            <td><?php echo!empty($record_counter) ? $record_counter : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_child_name']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_child_name'] : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_father_name']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_father_name'] : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_mother_name']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_mother_name'] : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1 ? 'Male' : ($result['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2 ? 'Female' : 'Transgender') : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_child_age']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_child_age'].' Years' : 'NA'; ?></td>
                                            <td><?php echo !empty($result['od']['od_district_name']) ? $result['od']['od_district_name'] . ' ('.$result['od']['od_id'] . ')' : 'NA'; ?></td>
                                            <td><?php echo !empty($result['ob']['ob_block_name']) ? $result['ob']['ob_block_name'] . ' ('.$result['ob']['ob_id'] . ')' : 'NA'; ?></td>
                                            <td><?php echo !empty($result['Village']['ov_village_name']) ? $result['Village']['ov_village_name'] . ' ('.$result['Village']['ov_id'] . ')' : 'NA'; ?></td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id']) ? $result['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id'] : 'NA'; ?></td>
                                            <td><span class="label <?php if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 0){ echo 'bg-warning';} elseif (in_array($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'], [ 1, 2, 3])){ echo 'bg-success';} else { echo 'bg-danger';}?>">
                                                <?php 
                                                //calculating the number of days since when added the entry
                                                $days_since_added = round((time() - strtotime($result['OoscChildByReporterTempDetails']['ocbrtd_date_added']))/(60 * 60 * 24));
                                                if($days_since_added == 0){
                                                    $days_since_added = ' Today';
                                                } elseif ($days_since_added == 1){
                                                    $days_since_added = $days_since_added.' Day';
                                                } else {
                                                    $days_since_added = $days_since_added.' Days';
                                                }
                                                //if the status is pending, adding number of days pending string to status
                                                if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 0){
                                                    echo Configure::read('CHILD_STATUS_'.$result['OoscChildByReporterTempDetails']['ocbrtd_child_status']).' - Since '.$days_since_added;
                                                } else {
                                                    echo Configure::read('CHILD_STATUS_'.$result['OoscChildByReporterTempDetails']['ocbrtd_child_status']);
                                                }
                                                ?>
                                                </span>
                                            </td>
                                            <td><?php echo !empty($result['OoscChildByReporterTempDetails']['ocbrtd_date_added']) ? date("d-M-Y", strtotime($result['OoscChildByReporterTempDetails']['ocbrtd_date_added'])) : 'NA'; ?></td>
                                            <td class="text-center">
                                                <ul class="icons-list">
                                                    <li class="dropdown dropup">
                                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                                            <i class="icon-menu9"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-right">
                                                            <li><a href="javascript:void(0)" data-target="#reportmodal_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" data-toggle="modal"><i class="icon-pencil"></i> Update Status</a></li>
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
                                        <td colspan="13"><?php echo 'No Records found'; ?></td>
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

<script>
$( document ).ready(function() {
    console.log( "ready!" );
});

function child_registration_id_field(button, entryId){
    var status = $("#child_status_"+entryId).val();
    if(status == '1' || status == '2' || status == '3'){
        $('#child_reg_id_div_'+entryId).show();
    }
    else{
        $('#child_reg_id_div_'+entryId).hide();
    }
}
    
function notification() {
    new PNotify({
        title: 'Success',
        text: 'Status updated successfully.',
        type: 'success',
        addclass: 'stack-bottom-right bg-success'
    });
}

function changeChildstatus(buttonName, entryId) {
    if (buttonName != '') {
        var current_index = 1;
        $(".validation-error-label").remove();
        if ($("#childData_"+entryId).valid()) {
            //a datastring for the whole form fields
            var datastring = $("#childData_"+entryId).serialize();
            var child_status = $("#child_status_"+entryId).val();
            //when status is selected as 'child identified'
            if(child_status == 1 || child_status == 2 || child_status == 3){
                //Show loader and its overlay
                $(".loader-overlay").show();
                $(".loader").show();
               $.ajax({
                    type: "POST",
                    url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'registrationIdExists')); ?>",
                    data: datastring,
                    success: function (response) {
                        if(response == 'exist'){
                            //update the child details
                            $.ajax({
                                type: "POST",
                                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'reportedChildrenList')); ?>",
                                data: datastring,
                                complete: function () {
                                    $(".loader-overlay").hide();
                                    $(".loader").hide();
                                },
                                success: function (data) {
                                    //remove the popup modal
                                    $('#reportmodal_'+entryId).modal('hide');
                                    //show success notification
                                    notification();
                                    //reload the page
                                    location.reload();
                                },
                                error: function (xhr, ajaxOptions, thrownError) {
                                }
                            });
                        }else{
                            //show error message that the entered registration ID does not exists in the system
                            $("#childData_"+entryId).before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>The entered Registration ID does not exist in the system. Please enter correct Registration ID.</div>');
                            setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                    }
                });               
            }
            //when status is selected other than 'child identified' update the details without checking registration ID
            else{
                $.ajax({
                    type: "POST",
                    url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'reportedChildrenList')); ?>",
                    data: datastring,
                    success: function (data) {
                        //remove the popup modal
                        $('#reportmodal_'+entryId).modal('hide');
                        //show success notification
                        notification();
                        //reload the page
                        location.reload();
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                    }
                });
            }
        }
    }
    return false;
}

</script>

<?php
if (isset($results) && count($results) > 0) {
    foreach ($results as $result) {
        ?>
        <div class="modal fade" id="reportmodal_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Please update the status of OOSC child</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="validateJs" id="childData_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" method="POST" action="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'reportedChildrenList')); ?>">
                            <input type="hidden" name="child_id" value="<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>">
                            <div class="form-group">
                                <label for="child_status_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>">Status<span class="text-danger"> *</span></label>
                                <select class="form-control select " id="child_status_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" name="child_status_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" data-rule-mandatory="true" onchange="child_registration_id_field(this, <?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>)">
                                    <option value="">Select Status</option>
                                    <option value="1" <?php if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 1){echo 'selected';}?>>Child is already identified as Out-of-School</option>
                                    <option value="2" <?php if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 2){echo 'selected';}?>>Child found Out-of-School and included in the database</option>
                                    <option value="3" <?php if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 3){echo 'selected';}?>>Child is already enrolled in educational institution</option>
                                    <option value="4" <?php if($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 4){echo 'selected';}?>>Child could not be traced / Information is not correct</option>
                                </select>
                            </div>
                            
                            <div class="form-group" id="child_reg_id_div_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" style="display: <?php if(in_array($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'], [ 1, 2, 3])){ echo 'block'; } else { echo 'none'; }?>">
                                <label for="child_reg_id_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>">Registration Id<span class="text-danger"> * </span><?php if(isset($child_reg_id_tooltip) && !empty($child_reg_id_tooltip)){ echo '<i class="icon-info22 custom-tooltip"><span class="custom-tooltiptext">'.$child_reg_id_tooltip.'</span></i>';}?></label>
                                <input type="number" min="1" class="form-control" name="child_reg_id_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" id="child_reg_id_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" value="<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id']);?>" data-rule-mandatory="true"/>
                            </div>
                            <div class="text-center">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="changeStatus_<?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>" onClick="changeChildstatus(this, <?php print_r($result['OoscChildByReporterTempDetails']['ocbrtd_id']);?>)">Update</button>
                            </div>
                        </form>	  
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
?>
