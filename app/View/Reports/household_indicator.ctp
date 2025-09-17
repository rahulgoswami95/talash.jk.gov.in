<?php
echo $this->element('export');
	
?>
<form name="OoscHouseholdTempDetail" id="search_household" action="<?php echo $this->Html->url(array('controller' => 'reports', 'action' => 'householdIndicator'.'/'.$main_indicator.'/'.$householdIndicators)); ?>" method="get">
    <div class="alert alert-success fade in" id="excel_export_msg">
        <a href="#" class="close" data-dismiss="alert">×</a>
        <strong>Success! </strong> <span></span>
    </div>
    <div class="alert alert-info fade in" id="excel_export_msg_status">
        <a href="#" class="close" data-dismiss="alert">×</a>
        <span></span>
    </div>
   
<div class="row">
        <div class="col-sm-12  min-height-400">
    <div class="panel panel-flat">
        <div class="container-fluid mt-20">
            <div class="row">
                
                <div class="col-md-3">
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
                        'value' => isset($indicator_search_details['indicator_search_details']['district']) ? $indicator_search_details['indicator_search_details']['district'] : 0,
                        'onchange' => 'get_blocks(\'' . $this->Html->url(array("controller" => "systems", "action" => "getBlocks")) . '\', this.value, \'block\', false, true, \'\', 0)',
                            )
                    );
                    ?>
                </div>
                <div class="col-md-3">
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
                        'value' => isset($indicator_search_details['indicator_search_details']['block']) ? $indicator_search_details['indicator_search_details']['block'] : 0,
                        'onchange' => '
                            get_villages_by_block(\'' . $this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")) . '\', this.value, \'village\', false, true, \'\', 0);
                        ',
                            )
                    );
                    ?>
                </div>
                
                
                <div class="col-md-3">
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
                        'value' => isset($indicator_search_details['indicator_search_details']['village']) ? $indicator_search_details['indicator_search_details']['village'] : 0,
                        'onchange' => 'get_schools_by_village(\''.$this->Html->url(array("controller" => "systems", "action" => "getSchoolsByVillage")).'\', this.value, \'school\',false,true,\'\')',
                            )
                    );
                    ?>
					</div>
					<!-- U-dise code filters indicators -->
					<div class="col-md-3">
					<?php
                    // School
                    $school_options = array();
                    if (isset($school_details) && !empty($school_details)) {
                        foreach ($school_details as $school_detail) {
                            $school_options[$school_detail['OoscDiseCode']['odc_id']] = $school_detail['OoscDiseCode']['odc_school_name'];
                        }
                    }
                    $disable_school = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4', '5', '6'))) {
                        $disable_school = 'true';
                    }
                    echo $this->Form->input(
                            'school', array(
                                'options' => $school_options, 
                                'id' => 'school', 
                                'class' => 'form-control select', 
                                'label' => 'School<span class="text-danger">', 
                                'div' => array('class' => 'form-group'), 
                                
                                'value' => isset($indicator_search_details['indicator_search_details']['school']) ? $indicator_search_details['indicator_search_details']['school'] : '', 
                                'disabled' => $disable_school,
                                'empty' => 'All',
                                //'onchange' => 'validate_school()',//To remove the validation to assign the multiple surveyor to one school (Arihant Jain - 08-Feb-2020)
                            )
                    );
                    ?>
					<!-- End of U-dise code filter.-->
					</div>
                </div>
				<div class="row">
					<input type ="hidden" name ="data[indicator]" value="<?php if(isset($householdIndicators) && !empty($householdIndicators)){ echo $householdIndicators; }else{ echo 0;} ?>"/>
					<?php if(isset($householdIndicators) && in_array($householdIndicators,[4,5,6,7,8])){ ?>
						<div class="col-md-3">
						<?php
					   //Sub-Indicator
					   echo $this->Form->input(
								'sub_indicator', array(
									'options' => $sub_indicators, 
									'id' => 'sub-indicators', 
									
									'class' => 'form-control select', 
									'label' => 'Indicators<span class="text-danger"> *</span>', 
									'div' => array('class' => 'form-group'), 
									'data-rule-mandatory' => 'true', 
									'value' =>   isset($indicator_search_details['indicator_search_details']['sub_indicator']) ? $indicator_search_details['indicator_search_details']['sub_indicator'] : '', 
									
								)
						);
						?>
                                        <!--added the message of selecting indicator to the associated filter dropdown itself. By Saurav Choudhary on 03-Jan-2022. Bug #126756-->
                                        <label>Please select/change the indicator(s) to generate the Report</label>
						</div>
					<?php }else{ ?>
					<div class="col-md-3">
					<?php
                   //Sub-Indicator
                   echo $this->Form->input(
                            'sub_indicator', array(
                                'options' => $sub_indicators, 
                                'id' => 'sub-indicators', 
                                
                                'class' => 'form-control select', 
                                'label' => 'Indicators<span class="text-danger"> *</span>', 
                                'div' => array('class' => 'form-group'), 
                                'data-rule-mandatory' => 'true', 
                                'value' =>   isset($indicator_search_details['indicator_search_details']['sub_indicator']) ? $indicator_search_details['indicator_search_details']['sub_indicator'] : '', 
								'multiple'=>'multiple',
                            )
                    );
                    ?>
					
                                        <!--added the message of selecting indicator to the associated filter dropdown itself. By Saurav Choudhary on 03-Jan-2022. Bug #126756-->
                                        <label>Please select/change the indicator(s) to generate the Report</label>
                                        </div>
					<?php } ?>
                    <!--added the survey year filter. By Saurav Choudhary on 24-Jan-2022. Task #127324--> 
                    <div class="col-md-2">
                    <?php
                    // Year Filter
                    $year_options = array('0' => 'All');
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
                        'value' => isset($indicator_search_details['indicator_search_details']['survey_year']) ? $indicator_search_details['indicator_search_details']['survey_year'] : 0,
                            )
                    );
                    ?>
                    </div>
					<div class="col-md-3">
					<?php
					// Year Filter
					echo $this->Form->input('date_range', array(
							'class'=>'form-control',
							'id' => 'date_range',
							'label' => 'Date Range',
							'div' => array('class' => 'form-group'),
							'value' => isset($indicator_search_details['indicator_search_details']['date_range']) ? $indicator_search_details['indicator_search_details']['date_range'] : '',
                        )
					);
					?>
					</div>
                <div class="col-md-4 mt-20">
                    <?php
                    echo $this->Form->button('Reset', array('type' => 'button', 'class' => 'btn btn-primary', 'name' => "reset", 'value' => '1', 'onclick' => 'reset_filter(\'' . $this->Html->url(array("controller" => "reports", "action" => "householdIndicator/".$main_indicator.'/'.$householdIndicators)) . '\')'));
                    echo $this->Form->button('Generate Report', array('type' => 'submit', 'class' => 'btn btn-success ml-10', 'name' => "data[filter]", 'value' => '1'));
                    ?>
                </div>
            </div>
            <!--commented the message from the "no filter selected" condition as the same is moved to the associated filter dropdown itself. By Saurav Choudhary on 03-Jan-2022. Bug #126756-->
			<?php if(isset($message) && $message !=''){ ?>
				<!--<label><?php //echo $message; ?></label>-->
			<?php }else{ ?>
			<div class="table-responsive">
                    
						<div class="wrapper_top">
							<div class="div_top"></div>
						</div>
						<div class="wrapper_bottom">
							<div class="div_bottom">
							<?php if(isset($indicator_search_details['indicator_search_details']['indicator']) && in_array($indicator_search_details['indicator_search_details']['indicator'],[4,5,6,7,8])){ ?>
								<table class="table datatable-basic table-bordered table-striped table-responsive" id="reportTable" >
									<thead>
										<tr>
											<th style="text-align:center; background-color:yellow" colspan="<?php echo (($count_for_headerspan-1)*((count($months)*2)+2)+4); ?>"><?php echo $main_indicator; ?></th>
										</tr>
										<tr>
											<th rowspan="3">S.No.</th>
											<?php if(isset($location_type) && $location_type !=''){ ?>
											<th rowspan="3"><?php echo $location_type; ?></th>
											<?php }  ?>
											<?php
											 if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])) { 
											foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value) { ?>
											<th style="text-align:center;" colspan= "<?php echo (count($header_and_subheader['sub_headers'][$value])*((count($months)*2)+2))+2; ?>"><?php  echo $sub_indicators[$value]; ?></th>
											<?php } } ?> 
										</tr>
										<tr>
											<!--th></th>
											<th></th-->
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
												echo '<th colspan= "'. ((count($months)*2)+2) .'">'.$values.'</th>';
											 } echo  '<th rowspan="2" colspan="2">Total</th>'; }  } ?>
											 
										</tr>
										<tr>
											<!--th></th>
											<th></th-->
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
													foreach($months as $month){
														echo '<th colspan ="2">'.$month.'</th>';
												} echo  '<th colspan="2" >Total</th>';  }  } } ?>
										</tr>
										<tr>
											<th></th>
											<th></th>
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
											foreach($months as $month){
												echo '<th>Absolute Number</th>';
												echo '<th>In Percentage</th>';
											} echo '<th>Absolute Number</th>';
											  echo '<th>In Percentage</th>';
												} } echo '<th>Absolute Number</th>';
													echo '<th>In Percentage</th>';
												} ?>
										</tr>
									</thead>
									<tbody>
									<?php if(isset($results) && count($results)>0){ 
									$column_count_array = array();				?>
									<?php $counter=1; 
									foreach($results as $key => $value){ ?>
									
										<?php if($key == 'total'){  ?>
										<tr style="background-color: #ffffff">
											<td></td>
											<td><strong><?php echo isset($value['name'])? $value['name']: ''; 
											?></strong></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){  ?>
											<?php if(strpos($key_indicators,'total')){ ?>
												<td><strong><?php $break_percent_and_number = explode('(',$counts); echo $break_percent_and_number[0]; ?></strong></td> 
												<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
											<?php }else{ ?> 	
												<?php if(in_array($indicator_search_details['indicator_search_details']['indicator'],[4,5])){ ?>
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Jan']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Feb']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Mar']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>  
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Apr']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['May']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Jun']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Jul']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Aug']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Sept']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Oct']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Nov']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>  
														<td><strong><?php $break_percent_and_number = explode('(',$counts['Dec']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
												<?php }elseif($indicator_search_details['indicator_search_details']['indicator'] == 6){ ?>
														<td><strong><?php $break_percent_and_number = explode('(',$counts['1-Within District']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['2-Outside the district within the state']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['3-Outside the state']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><strong><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></strong></td> 
														<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
												<?php }elseif($indicator_search_details['indicator_search_details']['indicator'] == 8){ ?>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['1-Only Adult Males']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['2-Only Adult Females']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['3-Only Adult Male and Female Both']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['4-Children with either parent']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['5-Only Children']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['6-Whole Family']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
                                                                                                        <!--added the missing code for the total column in case of migration report. By Saurav Choudhary on 28-Feb-2022. Bug #127578-->
                                                                                                        <td><strong><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
												<?php }elseif($indicator_search_details['indicator_search_details']['indicator'] == 7){ ?>
													
													<td><strong><?php $break_percent_and_number = explode('(',$counts['1-Andaman & Nicobar']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['2-Andhra Pradesh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['3-Arunachal Pradesh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['4-Assam']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['5-Chandigarh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['6-Chhattisgarh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
													<td><strong><?php $break_percent_and_number = explode('(',$counts['7-Dadra & Nagar Haveli']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['8-Daman & Diu']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['10-Goa']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['11-Gujarat']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['12-Haryana']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['13-Himachal Pradesh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['14-Jammu and Kashmir']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['16-Karnataka']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['17-Kerala']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['18-Ladakh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['19-Lakshadweep']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['20-Madhya Pradesh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['21-Maharashtra']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['22-Manipur']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['23-Meghalaya']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['24-Mizoram']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['25-Nagaland']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['26-Odisha']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['27-Puducherry']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['28-Punjab']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['29-Rajasthan']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['30-Sikkim']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['31-Tamil Nadu']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['32-Telangana']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['33-Tripura']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['34-Uttar Pradesh']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['35-Uttarakhand']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['36-West Bengal']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
													<td><strong><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></strong></td> 
													<td><strong><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
												<?php } } } ?>
										</tr>
										<?php }else{ ?>
										<tr>
											<td><?php echo $counter; ?></td>
											<td><?php echo isset($value['name'])? $value['name']: ''; 
											?></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){  ?>
											<?php if(strpos($key_indicators,'total')){ ?>
													<td><?php $break_percent_and_number = explode('(',$counts); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>
											<?php }else{ ?>
												<?php if(in_array($indicator_search_details['indicator_search_details']['indicator'],[4,5])){ ?>
														<td><?php $break_percent_and_number = explode('(',$counts['Jan']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Feb']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Mar']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>  
														<td><?php $break_percent_and_number = explode('(',$counts['Apr']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['May']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Jun']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Jul']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Aug']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Sept']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Oct']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['Nov']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td>  
														<td><?php $break_percent_and_number = explode('(',$counts['Dec']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></strong></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
												<?php }elseif($indicator_search_details['indicator_search_details']['indicator'] == 6){ ?>
														<td><?php $break_percent_and_number = explode('(',$counts['1-Within District']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['2-Outside the district within the state']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['3-Outside the state']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
														<td><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
											<?php }elseif($indicator_search_details['indicator_search_details']['indicator'] == 8){ ?>
													<td><?php $break_percent_and_number = explode('(',$counts['1-Only Adult Males']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['2-Only Adult Females']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['3-Only Adult Male and Female Both']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['4-Children with either parent']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['5-Only Children']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['6-Whole Family']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></td> 
														<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
											<?php }else{   ?>
														<td><?php $break_percent_and_number = explode('(',$counts['1-Andaman & Nicobar']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['2-Andhra Pradesh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['3-Arunachal Pradesh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['4-Assam']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['5-Chandigarh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['6-Chhattisgarh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td> 
													<td><?php $break_percent_and_number = explode('(',$counts['7-Dadra & Nagar Haveli']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['8-Daman & Diu']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['9-Delhi']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['10-Goa']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['11-Gujarat']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['12-Haryana']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['13-Himachal Pradesh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['14-Jammu and Kashmir']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['16-Karnataka']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['17-Kerala']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['18-Ladakh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['19-Lakshadweep']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['20-Madhya Pradesh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['21-Maharashtra']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['22-Manipur']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['23-Meghalaya']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['24-Mizoram']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['25-Nagaland']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['26-Odisha']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['27-Puducherry']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['28-Punjab']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['29-Rajasthan']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['30-Sikkim']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['31-Tamil Nadu']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['32-Telangana']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['33-Tripura']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['34-Uttar Pradesh']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['35-Uttarakhand']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['36-West Bengal']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
													<td><?php $break_percent_and_number = explode('(',$counts['total']); echo $break_percent_and_number[0]; ?></td> 
													<td><?php  echo trim($break_percent_and_number[1],")"); ?></td>
											<?php }		} } ?>
										</tr>
											<?php } ?>
										
										<?php $counter = $counter+1; } ?>
										<?php }?>
										
									</tbody>
								</table>
								
							<?php }else{ ?>
								<table class="table datatable-basic table-bordered table-striped table-responsive" id="reportTable" >
									<thead>
									<?php if(isset($householdIndicators) && in_array($householdIndicators,[0])){  ?>
										<tr>
											<th style="text-align:center; background-color:yellow" colspan="<?php echo 2+($count_for_headerspan*2); ?>"><?php echo $main_indicator; ?></th>
										</tr>
										<tr>
											<th rowspan="2">S.No.</th>
											<?php if(isset($location_type) && $location_type !=''){ ?>
											<th rowspan="2"><?php echo $location_type; ?></th>
											<?php }  ?>
											<?php
											 if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])) { 
											foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value) { ?>
											<th style="text-align:center;" colspan= "<?php echo (count($header_and_subheader['sub_headers'][$value])*2)+2; ?>"><?php  echo $sub_indicators[$value]; ?></th>
											<?php } } ?> 
										</tr>
										
										<tr>
											<!--th></th>
											<th></th-->
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
												echo '<th colspan= "2" style="text-align:center" >'.$values.'</th>';
											 }  echo '<th colspan = "2" style="text-align:center" >Total</th>';  }  } ?>
											 
										</tr>
										<tr>
											<th></th>
											<th></th>
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
												echo '<th>Absolute Number</th>';
												echo '<th>In Percentage</th>';
											 } echo '<th>Absolute Number</th>';
												echo '<th>In Percentage</th>'; }  } ?>
											 
										</tr>
									</thead>
									<tbody>
									<?php if(isset($results) && count($results)>0){
									$column_count_array = array();				?>
									<?php $counter=1; 
									foreach($results as $key => $value){ ?>
									
										<?php if($key == 'total'){ ?>
										<tr style="background-color: #ffffff">
											<td></td>
											<td><strong><?php echo isset($value['name'])? $value['name']: ''; 
											?></strong></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){ ?>
												<?php $break_percent_and_number = explode('(',$counts); ?>
												<td><strong><?php echo $break_percent_and_number[0]; ?></strong></td> 
												<td><strong><?php echo trim($break_percent_and_number[1],")"); ?></strong></td> 
											<?php } ?>
										</tr>
										<?php }else{ ?>
										<tr>
											<td><?php echo $counter; ?></td>
											<td><?php echo isset($value['name'])? $value['name']: ''; 
											?></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){ ?>
											<?php $break_percent_and_number = explode('(',$counts); ?>
												<td><?php echo $break_percent_and_number[0]; ?></td> 
												<td><?php echo trim($break_percent_and_number[1],")"); ?></td> 
											<?php } ?>
										</tr>
											<?php } ?>
										
										<?php $counter = $counter+1; } ?>
										<?php }?>
										
									</tbody>
								<?php }else{ ?>
										<tr>
											<th style="text-align:center; background-color:yellow" colspan="<?php echo 2+$count_for_headerspan; ?>"><?php echo $main_indicator; ?></th>
										</tr>
										<tr>
											<th rowspan="2">S.No.</th>
											<?php if(isset($location_type) && $location_type !=''){ ?>
											<th rowspan="2"><?php echo $location_type; ?></th>
											<?php }  ?>
											<?php
											 if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])) { 
											foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value) { ?>
											<th style="text-align:center;" colspan= "<?php echo count($header_and_subheader['sub_headers'][$value])+1; ?>"><?php  echo $sub_indicators[$value]; ?></th>
											<?php } } ?> 
										</tr>
										<tr>
											<!--th></th>
											<th></th-->
											<?php if(isset($header_and_subheader) && isset($indicator_search_details['indicator_search_details']['sub_indicator'])){ ?>
											<?php foreach($indicator_search_details['indicator_search_details']['sub_indicator'] as $value){ ?>
											<?php foreach($header_and_subheader['sub_headers'][$value] as $values){ 
												echo '<th>'.$values.'</th>';
											 } echo  '<th>Total</th>'; }  } ?>
											 
										</tr>
									</thead>
									<tbody>
									<?php if(isset($results) && count($results)>0){
									$column_count_array = array();				?>
									<?php $counter=1; 
									foreach($results as $key => $value){ ?>
									
										<?php if($key == 'total'){ ?>
										<tr style="background-color: #ffffff">
											<td></td>
											<td><strong><?php echo isset($value['name'])? $value['name']: ''; 
											?></strong></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){ ?>
												<td><strong><?php echo $counts; 
												
												?></strong></td> 
											<?php } ?>
										</tr>
										<?php }else{ ?>
										<tr>
											<td><?php echo $counter; ?></td>
											<td><?php echo isset($value['name'])? $value['name']: ''; 
											?></td>
											<?php	foreach($value['count'] as $key_indicators => $counts){ ?>
												<td><?php echo $counts; 
												
												?></td> 
											<?php } ?>
										</tr>
											<?php } ?>
										
										<?php $counter = $counter+1; } ?>
										<?php }?>
										
									</tbody>
								<?php } ?>
								</table>
							<?php } ?>
							</div>
						</div>
                    </div>
                    <?php } ?>
                </div>
            </div>
			</div>
            </div>
</form>
<script type="text/javascript">
    $('#date_range').dateRangePicker({
        autoClose: true,
        locale: {
          format: 'YYYY-MM-DD'
        }
    });
</script>