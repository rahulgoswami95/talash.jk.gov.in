<div class="row">
    <div class="col-md-12">
        <form name="OoscSurveyProgress" id="search_survey_progress" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'surveyProgressDashboard')); ?>" method="post">
            <div class="alert alert-info fade in" id="excel_export_msg_status">
                <a href="#" class="close" data-dismiss="alert">×</a>
                <span></span>
            </div>
            <input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'villagesDashboard')); ?>" />
            <div class="panel panel-flat border-top-success">
                <div class="panel-body">
                    <div class="row mb-10">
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
                                'value' => isset($dashboard_search_details['OoscHouseholdTempDetail']['district']) ? $dashboard_search_details['OoscHouseholdTempDetail']['district'] : 0,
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
                                'label' => 'Zone',
                                'div' => array('class' => 'form-group'),
                                'value' => isset($dashboard_search_details['OoscHouseholdTempDetail']['block']) ? $dashboard_search_details['OoscHouseholdTempDetail']['block'] : 0,
                                'onchange' =>'get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\', false, true, \'\', 0)',
                                    )
                            );
                            ?>
                        </div>
                        <!--added the village filter. By Saurav Choudhary on 04-Feb-2022. Task #127610-->
                        <div class="col-md-2">
                            <?php 
                                // Village
                                $village_options = array('0' => 'All');
                                if (isset($village_details) && !empty($village_details)) {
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
                                    'value' => isset($dashboard_search_details['OoscHouseholdTempDetail']['village']) ? $dashboard_search_details['OoscHouseholdTempDetail']['village'] : 0,
                                    //'onchange' => 'get_habitations(\'' . $this->Html->url(array("controller" => "systems", "action" => "getHabitations")) . '\', this.value, \'habitation\',false,true,\'\')',
                                        )
                                );
                                ?>
                        </div>
                        
                        <!--added the survey year filter. By Saurav Choudhary on 21-Jan-2022. Task #127326--> 
                        <div class="col-md-3">
                            <?php
                            // Year Filter
                            // removed the 'all years' option from survey year dropdown as not required now. By Saurav Choudhary on 21-Jan-2022. Task #127326
                            //$year_options = array('0'=>'All Years');
                            $year_options = array();
                            $current_year = date("Y");
                            //added changes to start the survey year dropdown from the least available survey year instead of hardcoded value. By Saurav Choudhary on 21-Jan-2022. Task #127326
                            for ($i = $minimum_survey_year; $i <= $current_year; $i++) {
                                $year_options[$i] = $i;
                            }

                            echo $this->Form->input('survey_year', array(
                                'options' => $year_options,
                                'class' => 'form-control select',
                                'id' => 'survey_year',
                                'label' => 'Survey Year',
                                'div' => array('class' => 'form-group'),
                                'value' => isset($dashboard_search_details['OoscHouseholdTempDetail']['survey_year']) ? $dashboard_search_details['OoscHouseholdTempDetail']['survey_year'] : 0,
                                    //'onchange' => 'apply_page_filter()',
                                    )
                            );
                            ?>
                        </div>
                        <!--added the Date Range filter. By Saurav Choudhary on 21-Jan-2022. Task #127326--> 
                        <div class="col-md-3">
                            <?php
                            // Year Filter
                            echo $this->Form->input('date_range', array(
                                'class' => 'form-control',
                                'id' => 'date_range_village_dashboard',
                                'label' => 'Date Range',
                                'div' => array('class' => 'form-group'),
                                'value' => isset($dashboard_search_details['OoscHouseholdTempDetail']['date_range']) ? $dashboard_search_details['OoscHouseholdTempDetail']['date_range'] : '',
                                    //'onchange' => 'apply_page_filter()',
                                    //'onclick' => 'get_date_range()',
                                    )
                            );
                            ?>
                        </div>

                    </div>
                    <div class="row mt-10 mb-20 text-center">
                        <div class="col-md-2 col-md-offset-5">
                            <?php
                            echo $this->Form->button('Reset', array('type' => 'submit', 'class' => 'btn btn-primary', 'name' => "reset", 'value' => '1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "surveyProgressDashboard")).'\')'));
                            echo $this->Form->button('Filter', array('type' => 'submit', 'class' => 'btn btn-success ml-10', 'name' => "filter", 'value' => '1'));
                            ?>
                        </div>
                    </div>
                    <div class="row mb-10">
                <!--BOC: Added the stat cards on survey progress report. By Saurav Choudhary on 04-Feb-2022-->
                <?php        
                $total_survey_done_counter = 0;
                $total_survey_pending_counter = 0;
                $total_survey_approved_counter = 0;
                $total_survey_disapproved_counter = 0;
                $total_children_surveyed_counter = 0;
                $total_oosc_surveyed_counter = 0;
                if (isset($results) && count($results) > 0) {
                    foreach ($results as $key => $result) {
                         if(!empty($result['total_survey_done'])) { $total_survey_done_counter += $result['total_survey_done']; } 
                        if(!empty($result['total_survey_pending']) ){ $total_survey_pending_counter += $result['total_survey_pending']; }
                        if(!empty($result['total_survey_approved']) ){ $total_survey_approved_counter += $result['total_survey_approved']; }
                        if(!empty($result['total_survey_disapproved']) ){ $total_survey_disapproved_counter += $result['total_survey_disapproved']; }
                        if(!empty($result['total_children_surveyed']) ){ $total_children_surveyed_counter += $result['total_children_surveyed']; }
                        if(!empty($result['total_oosc_surveyed']) ){ $total_oosc_surveyed_counter += $result['total_oosc_surveyed']; }
                    }
                }
                ?>
                <!--setting the stats on cards-->
                
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-blue-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_survey_done_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">Total Survey Done</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-files-empty icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-warning-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_survey_pending_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">Pending for Approval</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-hour-glass icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-success-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_survey_approved_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">Approved Survey</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-checkmark icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-danger-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_survey_disapproved_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">Disapproved Survey</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-cross2 icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-blue-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_children_surveyed_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">Total Children Captured</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-users icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <div class="panel panel-body bg-success-400 has-bg-image survey-progress-stat-card">
                            <div class="media no-margin">
                                <div class="media-body">
                                    <h3 class="no-margin"><?php echo number_format($total_oosc_surveyed_counter); ?></h3>
                                    <span class="text-uppercase text-size-mini">OOSC Captured</span>
                                </div>

<!--                                <div class="media-right-survey-progress media-middle">
                                    <i class="icon-user-check icon-3x opacity-75"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                <!--EOC: Added new stat cards for showing total, pending, approved, disapproved survey : Saurav Choudhary (saurav.chaudhary@velsof.com)-->
            </div>
                    <div class="table-responsive">
                        <div class="wrapper_top">
                            <div class="div_top"></div>
                        </div>
                        <div class="wrapper_bottom">
                            <div class="div_bottom">
                                <table class="table datatable-basic table-bordered table-striped table-responsive" id="reportTable">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th><?php
                                                if (isset($prime_column) && !empty($prime_column)) {
                                                    if($prime_column == "dise_code"){
                                                        echo "School";
                                                    } else {
                                                        echo ucwords($prime_column);
                                                    }
                                                } else {
                                                    echo 'Title';
                                                }
                                                ?></th>
                                            <th>Total Survey Done</th>
                                            <th>Pending for Approval</th>
                                            <th>Approved Survey</th>
                                            <th>Disapproved Survey</th>
                                            <th>Total Children Captured</th>
                                            <th>OOSC Captured</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $record_counter = $startRecord - 1;
                                        if (isset($results) && count($results) > 0) {
                                            foreach ($results as $key => $result) {
                                                $record_counter++;
                                                ?>
                                                <tr>
                                                    <td><?php echo!empty($record_counter) ? $record_counter : '0'; ?></td>
                                                    <td><?php if(!empty($result['name'])){
                                                        //provide the hyperlink only for districts, blocks and villages
                                                        if(isset($prime_column) && in_array($prime_column, ['district', 'block', 'village'])){
                                                            echo "<a onclick=\"apply_survey_progress_dashboard_filter('" . $this->Html->url(array("controller" => "dashboards", "action" => "surveyProgressDashboard")). "', '" . $key . "', '" . $prime_column . "')\">".$result['name']."</a>"; 
                                                        } else {
                                                            if($prime_column == "dise_code"){
                                                                echo $result['name']. " (".$result['dise_code'].")";
                                                            } else {
                                                                echo $result['name']; 
                                                            }
                                                        }
                                                    } else { echo 'NA';} ?></td>
                                                    <td><?php  echo !empty($result['total_survey_done']) ? $result['total_survey_done'] : "0" ;  ?></td>
                                                    <td><?php  echo !empty($result['total_survey_pending']) ? $result['total_survey_pending'] : "0" ;  ?></td>
                                                    <td><?php  echo !empty($result['total_survey_approved']) ? $result['total_survey_approved'] : "0" ; ?></td>
                                                    <td><?php  echo !empty($result['total_survey_disapproved']) ? $result['total_survey_disapproved'] : "0" ;  ?></td>
                                                    <td><?php  echo !empty($result['total_children_surveyed']) ? $result['total_children_surveyed'] : "0" ;  ?></td>
                                                    <td><?php  echo !empty($result['total_oosc_surveyed']) ? $result['total_oosc_surveyed'] : "0" ; ?></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                                <tr style="background-color: #ffffff; font-weight: bold;">
                                                    <td></td>
                                                    <td>Total</td>
                                                    <td><?php echo $total_survey_done_counter; ?></td>
                                                    <td><?php echo $total_survey_pending_counter; ?></td>
                                                    <td><?php echo $total_survey_approved_counter; ?></td>
                                                    <td><?php echo $total_survey_disapproved_counter; ?></td>
                                                    <td><?php echo $total_children_surveyed_counter; ?></td>
                                                    <td><?php echo $total_oosc_surveyed_counter; ?></td>
                                                </tr>
                                                <?php
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="8"><?php echo $norecord; ?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript">
    $('#date_range_village_dashboard').dateRangePicker({
        autoClose: true,
        locale: {
            format: 'YYYY-MM-DD'
        }
    }).bind('datepicker-change', function (event, obj) {
        //apply_page_filter();
    });
</script>