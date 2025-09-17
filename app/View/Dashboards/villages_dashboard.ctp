<div class="row">
    <div class="col-md-12">
        <form name="OoscVillage" id="search_village" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'villagesDashboard')); ?>" method="post">
            <div class="alert alert-info fade in" id="excel_export_msg_status">
				<a href="#" class="close" data-dismiss="alert">×</a>
				<span></span>
			</div>
			<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'villagesDashboard')); ?>" />
			<div class="panel panel-flat border-top-success">
                <div class="panel-body">
                    <div class="row mb-10">
                        <div class="col-md-3">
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
									'value' => isset($dashboard_search_details['OoscVillage']['district']) ? $dashboard_search_details['OoscVillage']['district'] : 0,
									'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
								)
							);
							?>
						</div>
						
						<div class="col-md-3">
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
									'value' => isset($dashboard_search_details['OoscVillage']['block']) ? $dashboard_search_details['OoscVillage']['block'] : 0,
									//Made changes to load the clusters values in dropdown, if admin change the block filter. By Akash Roshan On 05-November-2020 PM ID: 119819
									//'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\', false, true, \'\', 0)',
								)
							);
							?>
						</div>
                        <!--added the survey year filter. By Saurav Choudhary on 24-Jan-2022. Task #127325--> 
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
							'class'=>'form-control select',
							'id' => 'survey_year',
							'label' => 'Survey Year',
							'div' => array('class' => 'form-group'),
							'value' => isset($dashboard_search_details['OoscVillage']['survey_year']) ? $dashboard_search_details['OoscVillage']['survey_year'] : 0,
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
							'class'=>'form-control',
							'id' => 'date_range_village_dashboard',
							'label' => 'Date Range',
							'div' => array('class' => 'form-group'),
							'value' => isset($dashboard_search_details['OoscVillage']['date_range']) ? $dashboard_search_details['OoscVillage']['date_range'] : '',
                                                        //'onchange' => 'apply_page_filter()',
                                                        //'onclick' => 'get_date_range()',
						)
					);
					?>
                                </div>
                        <!--//commented the cluster and panchayat filters as no longer in use in villages dashboard. By Saurav Choudhary on 10-Jan-2022. Bug #126853-->
<!--
						<div class="col-md-3">
							<?php
							// Cluster
//							$cluster_options = array('0'=>'All');
//							if (isset($cluster_details) && is_array($cluster_details)) {
//								foreach ($cluster_details as $cluster) {
//									$cluster_options[$cluster['OoscCluster']['oc_id']] = $cluster['OoscCluster']['oc_cluster_name'];
//								}
//							}
							
							//Cluster Disable attribute for all except the district and block officer.
//							$disable_cluster_id_array = array();
//							if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
//								//Enabling the cluters except for the admin, state, District and block level users.
//								if(in_array($user_type_id, array('5', '6', '7', '8'))) {
//									foreach($cluster_options as $id => $value) {
//										if($id != $userAreaDetails[0]['OoscUserArea']['oua_cluster_id']) {
//											$disable_cluster_id_array[] =  $id;
//										}
//									}
//								}
//							}
							
//							echo $this->Form->input('cluster', array(
//									'options' => $cluster_options,
//									'class'=>'form-control select',
//									'id' => 'cluster',
//									'disabled' => $disable_cluster_id_array,
//									'label' => 'Cluster',
//									'div' => array('class' => 'form-group'),
//									'onchange' =>'get_panchayats_by_cluster(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByCluster")).'\', this.value, \'panchayat\', false, false, \'\', 0)',
//									'value' => isset($dashboard_search_details['OoscVillage']) ? $dashboard_search_details['OoscVillage']['cluster'] : 0,
//								)
//							);
							?>
						</div>

						<div class="col-md-3">
							<?php
							// Panchayat
//							$panchayat_options = array('0'=>'All');
//							if (isset($panchayat_details)) {
//								foreach ($panchayat_details as $panchayat) {
//									$panchayat_options[$panchayat['OoscPanchayat']['op_id']] = $panchayat['OoscPanchayat']['op_panchayat_name'];
//								}
//							}
							//Enabling panchayat for all the planner and surveyor.
//							$disable_panchayat_id_array = array();
//							if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
//								//Disabled all the district except the district of surveyor and planning officer.
//								if(in_array($user_type_id, array('7', '8'))) {
//									foreach($panchayat_options as $id => $value) {
//										if($id != $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id']) {
//											$disable_panchayat_id_array[] =  $id;
//										}
//									}
//								}
//							}
							
							//Passing the mapped villages to the school of the surveyor and planning officer. So that it will fetch only those villages under panchayat.
//							$user_mapped_village_string = '';
//							if(isset($user_type_id) && in_array($user_type_id, array('7', '8')) && isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
//								$user_mapped_village_string = implode(',', $user_mapped_village_array);
//							}
//							echo $this->Form->input('panchayat', array(
//									'options' => $panchayat_options,
//									'class'=>'form-control select',
//									'id' => 'panchayat',
//									'disabled' => $disable_panchayat_id_array,
//									'label' => 'Panchayat/Municipal',
//									'div' => array('class' => 'form-group'),
//									'onchange' =>'get_villages_by_panchayat(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByPanchayat", $user_mapped_village_string)).'\', this.value, \'village\', false, false, \'\', 0)',
//									'value' => isset($dashboard_search_details['OoscVillage']['panchayat']) ? $dashboard_search_details['OoscVillage']['panchayat'] : 0
//								)
//							);
							?>
						</div>
						-->
                    </div>
                    <div class="row mt-10 text-center">
                        <div class="col-md-2 col-md-offset-5">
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
								<table class="table datatable-basic table-bordered table-striped table-responsive">
									<thead>
										<tr>
											<th>S.No.</th>
											<th>Village Name</th>
											<!--<th>Habitation (Surveyed)</th>-->
											<!--<th>Habitation (Survey Pending)</th>-->
											<th>OOSC Identified</th>
											<th>OOSC Planned</th>
											<th>OOSC Enrolled</th>
											<th>OOSC Monitored</th>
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
											<td><?php echo !empty($record_counter) ? $record_counter : '0'; ?></td>
											<td><?php echo !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : 'NA'; ?></td>
											<!--<td><?php //echo !empty($result['total_tola_surveyed']) ? $result['total_tola_surveyed'] : '0'; ?></td>-->
											<!--<td><?php //echo !empty($result['total_tola_survey_pending']) ? $result['total_tola_survey_pending'] : '0'; ?></td>-->
											<td><?php echo !empty($result['total_children_identified']) ? $result['total_children_identified'] : '0'; ?></td>
											<td><?php echo !empty($result['total_children_planned']) ? $result['total_children_planned'] : '0'; ?></td>
											<td><?php echo !empty($result['total_children_enrolled']) ? $result['total_children_enrolled'] : '0'; ?></td>
											<td><?php echo !empty($result['total_children_monitored']) ? $result['total_children_monitored'] : '0'; ?></td>
										</tr>
										<?php
											}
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
                    <?php 	echo $this->element('table_paginator'); ?>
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
    }).bind('datepicker-change',function(event,obj){
        //apply_page_filter();
    });
</script>