<div class="mb-10 topFilters">
	<div class="row">
		<div class="col-md-12">
                    <?php $dashboard_id = $this->params->pass[0]; ?>
			<div class="row">
				<div class="col-md-2">
					
					<!--Hidden field for URL-->
					<input type="hidden" name="page_url" id="page_url" value="<?php echo $this->Html->url(array("controller" => "page", "action" => "mainDashboard", $pageId)); ?>" />
					<?php
					// District
					$district_options = array('0'=>'All Districts');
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
							'value' => isset($filters['district']) ? $filters['district'] : 0,
							'onchange' => 'reset_block_dropdown(); apply_page_filter()',
						)
					);
					?>
				</div>
				<div class="col-md-2">
					<?php
					// Block
					$block_options = array('0'=>'All Blocks');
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
							'label' => 'Block',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['block']) ? $filters['block'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
				<div class="col-md-2">
					<?php
					// Economic Status
					$economic_options = Configure::read('ECONOMIC_FILTER');
					
					echo $this->Form->input('economic', array(
							'options' => $economic_options,
							'class'=>'form-control select',
							'id' => 'economic',
							'label' => 'Economic Status',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['economic']) ? $filters['economic'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
                                
                                <?php //Social Group Filter (Added by Arihant Jain on 16-August-2021) ?>
                                <div class="col-md-2">
					<?php
					// Social Group
					$socialgroup_options = Configure::read('SOCIALGROUP_FILTER');
					
					echo $this->Form->input('socialgroup', array(
							'options' => $socialgroup_options,
							'class'=>'form-control select',
							'id' => 'socialgroup',
							'label' => 'Social Group',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['socialgroup']) ? $filters['socialgroup'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
                                
                                <?php //Religion Filter (Added by Arihant Jain on 16-August-2021) ?>
                                <div class="col-md-2">
					<?php
					// Religion
					$religion_options = Configure::read('RELIGION_FILTER');
					
					echo $this->Form->input('religion', array(
							'options' => $religion_options,
							'class'=>'form-control select',
							'id' => 'religion',
							'label' => 'Religion',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['religion']) ? $filters['religion'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
                                
                                <?php //Migration Filter (Added by Arihant Jain on 16-August-2021) ?>
                                <div class="col-md-2">
					<?php
					// Migration Status
					$migration_options = Configure::read('MIGRATION_FILTER');
					
					echo $this->Form->input('migration', array(
							'options' => $migration_options,
							'class'=>'form-control select',
							'id' => 'migration',
							'label' => 'Migration Status',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['migration']) ? $filters['migration'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
                                
				<div class="col-md-2">
					<?php
					// Year Filter
                                        // removed the 'all years' option from survey year dropdown as not required now. By Saurav Choudhary on 24-Jan-2022. Task #127324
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
							'value' => isset($filters['survey_year']) ? $filters['survey_year'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
                                </div>
                                
                                <!--This is for date range-->
                                <div class="col-md-2">
					<?php
					// Year Filter
					echo $this->Form->input('date_range', array(
							'class'=>'form-control',
							'id' => 'date_range',
							'label' => 'Date Range',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['date_range']) ? $filters['date_range'] : '',
                                                        //'onchange' => 'apply_page_filter()',
                                                        //'onclick' => 'get_date_range()',
						)
					);
					?>
                                </div>
                                
                                <?php if(Configure::read('HOUSEHOLD_DASHBOARD_ID') == $dashboard_id && Configure::read('HIDE_AGE_FILTER_ON_HOUSEHOLD_DASHBOARD')){
                                //setting 0 to input id = age_group so that hiding the filter does not show any error
                                echo "<input type='hidden' name='age_group' id='age_group' value='0'>";
                                } else { ?>
				<div class="col-md-2">
					<?php
					// Age Group Status
					$age_options = Configure::read('AGE_FILTER');
					
					echo $this->Form->input('age_group', array(
							'options' => $age_options,
							'class'=>'form-control select',
							'id' => 'age_group',
							'label' => 'Age Group',
							'div' => array('class' => 'form-group'),
							'value' => isset($filters['age_group']) ? $filters['age_group'] : 0,
							'onchange' => 'apply_page_filter()',
						)
					);
					?>
				</div>
                                <?php } ?>
			</div>
		</div>
	</div>
</div>

<?php
if (isset($rowList) && !empty($rowList)) {
    foreach ($rowList as $key => $rowvalue) {
        if (isset($rowvalue) && !empty($rowvalue)) {
            $columnCount = count($rowvalue);
            //Set column layout type
            switch($columnCount) {
                case 1:
                    $columnLayout = 'col-md-12 form-group';
                    break;
                case 2:
                    $columnLayout = 'col-md-6 form-group';
                    break;
                case 3:
                    $columnLayout = 'col-md-4 form-group';
                    break;
                case 4:
                    $columnLayout = 'col-md-3 form-group';
                    break;
                case 6:
                    $columnLayout = 'col-md-2 form-group';
                    break;
                default:
                    $columnLayout = 'col-md-12 form-group';
            }
        }
?>
<div class="row">
	<?php
	if (isset($rowvalue) && !empty($rowvalue)) {
		//echo '<div class="row"><div class="col-md-12">';
		for ($row = 0; $row < count($rowvalue); $row++) {
			?>
			<div class="<?php echo $columnLayout; ?>" >
				<?php
				for ($col = 0; $col < count($columnList[$rowvalue[$row]]); $col++) {
					if (isset($columnList[$rowvalue[$row]][$col]['key']) && !empty($columnList[$rowvalue[$row]][$col]['key'])) {
						if ($columnList[$rowvalue[$row]][$col]['type'] == '1') { //If component is of CHART type
						?>
						
								<div class="panel panel-flat border-top-success">
									<div class="panel-heading pl-10 pr-10 graphHeader">
										<h4 class="panel-title pull left"><?php echo $columnList[$rowvalue[$row]][$col]['name']; ?></h4>
										<div class="heading-elements panel-nav">
											<ul class="nav nav-tabs">
												<li>
													<a href="<?php echo $this->Html->url(array("controller" => "page", "action" => "fullPreview", $columnList[$rowvalue[$row]][$col]['key'])) . '/' . $pageFilters; ?>" target="_blank" class="no-padding-right pt-5">
														<i class="icon-screen-full" style="font-size: 30px;"></i>
													</a>
												</li>
											</ul>
										</div>
									</div>
									<div class="panel-body">
										<div class="chart-container">
											<div class="chart has-maximum-width" <?php if (!empty($rowHeight[$key])) { ?>style="height:<?php echo $rowHeight[$key].'px'; ?>"<?php } ?> id="<?php echo 'component_'.$columnList[$rowvalue[$row]][$col]['key']; ?>"></div>
										</div>
									</div>
								</div>
							
						<?php
						} else { //if component is of STATS type
						?>
							<div class="ooscStats">
								<div class="panel">
									<div class="panel-body">
                                                                            <div class="col-md-3">	
                                                                            <div class="ooscIcons <?php echo $componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['icon']; ?>"></div>
                                                                            </div>
                                                                            <div class="col-md-7">
										<div class="topbox"></div>
										<h5 style="color: <?php echo $componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['color']; ?>;"><?php echo $columnList[$rowvalue[$row]][$col]['name']; ?></h5>
                                                                            </div>
                                                                            <div class="col-md-2" style="padding-right: 0px; border-left: solid 1px <?php echo $componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['color']; ?>">
                                                                                <?php $stat_total_count = 0;
                                                                                foreach ($componentHTML[$columnList[$rowvalue[$row]][$col]['key']] as $statKey => $statValue) {
                                                                                    $stat_total_count += $statValue;
                                                                                }
                                                                                ?>
                                                                                <h5 style="text-align: center; color: <?php echo $componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['color']; ?>;"><?php echo "Total\n".$stat_total_count; ?></h5>
                                                                            </div>
									</div>

									<div class="panel-footer" style="background-color: <?php echo $componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['color']; ?>; color: #FFFFFF;">
										<div class="distributionContent">
											<?php 
											unset($componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['color']);
											unset($componentHTML[$columnList[$rowvalue[$row]][$col]['key']]['icon']);
											$total_keys = count($componentHTML[$columnList[$rowvalue[$row]][$col]['key']]);
											Switch($total_keys) {
												case 0:
													$class = "col-lg-12";
													break;
												case 1:
													$class = "col-lg-12";
													break;
												case 2:
													$class = "col-lg-6";
													break;
												case 3:
													$class = "col-lg-4";
													break;
												case 4:
													$class = "col-lg-3";
													break;
											}
											foreach ($componentHTML[$columnList[$rowvalue[$row]][$col]['key']] as $statKey => $statValue) {
												?>
											<div class="<?php echo $class; ?>">
												<div class="ooscText"><?php echo $statKey; ?></div>
												<div class="ooscCount"><?php echo $statValue; ?></div>
											</div>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						<?php
						}
					}
				}
				?>				
			</div>
			<?php
		}
		//echo '</div></div>';
	}
	?>
</div>
<?php
	}
}
?>

<script type="text/javascript">
    $('#date_range').dateRangePicker({
        autoClose: true,
        locale: {
          format: 'YYYY-MM-DD'
        }
    }).bind('datepicker-change',function(event,obj){
        apply_page_filter();
    });
</script>

<script type="text/javascript">
/* ------------------------------------------------------------------------------
 *
 *  # Echarts - columns and waterfalls
 *
 *  Columns and waterfalls chart configurations
 *
 *  Version: 1.0
 *  Latest update: August 1, 2015
 *
 * ---------------------------------------------------------------------------- */

$(function () {

    // Set paths
    // ------------------------------

    /*require.config({
        paths: {
            echarts: '<?php echo Configure::read('SITE_URL'); ?>/js/Plugins/visualization/echarts'
        }
    });*/


    // Configuration
    // ------------------------------

    /*require(
        [
            'echarts',
            'echarts/theme/limitless',
            'echarts/chart/bar',
            'echarts/chart/line',
            'echarts/chart/pie',
            'echarts/chart/funnel',
            'echarts/chart/chord'
        ],


        // Charts setup
        function (ec, limitless) {*/

			<?php
			if (!empty($columnList)) {
				foreach ($columnList as $components) {
					foreach ($components as $component) { 
						if ($component['type'] == '1') { //If component is of CHART type
			?>
			
			// Initialize charts
            // ------------------------------
            var component_<?php echo $component['key']; ?> = echarts.init(document.getElementById('component_<?php echo $component['key']; ?>'));
            
			component_<?php echo $component['key']; ?>_options = {
				<?php echo $componentHTML[$component['key']]; ?>
            };
			
            // Apply options
            // ------------------------------
            component_<?php echo $component['key']; ?>.setOption(component_<?php echo $component['key']; ?>_options);
			<?php
						}
					}
				}
			}
			?>
            
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
					<?php
					if (!empty($columnList)) {
						foreach ($columnList as $components) {
							foreach ($components as $component) {
								if ($component['type'] == '1') { //If component is of CHART type
					?>
                    component_<?php echo $component['key']; ?>.resize();
					<?php
								}
							}
						}
					}
					?>
                }, 200);
            }
        /*}
    );*/
});
</script>
