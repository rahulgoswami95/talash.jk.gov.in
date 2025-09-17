<div class="row mb-20">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-4">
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
						'label' => false,
						'div' => array('class' => 'form-group'),
						'value' => isset($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : 0,
						'onchange' => 'apply_dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "monitoringDashboard")).'\', this.value, \'district\')',
					)
				);
				?>
			</div>
			<div class="col-md-4">
				<?php
				// Block
				$block_options = array('0'=>'All Zones');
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
						'label' => false,
						'div' => array('class' => 'form-group'),
						'onchange' => 'apply_dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "monitoringDashboard")).'\', this.value, \'block\')',
					)
				);
				?>
			</div>
			<div class="col-md-4">
				<?php
				// Age Group
				$age_options = array('0'=>'All Age Group');
				if (isset($age_options)) {
					foreach ($age_group_details as $age) {
						$age_options[$age] = $age;
					}
				}
				echo $this->Form->input('age_group', array(
						'options' => $age_options,
						'class'=>'form-control select',
						'id' => 'age_group',
						'label' => false,
						'div' => array('class' => 'form-group'),
						'value' => isset($dashboard_search_details['monitoring']['age_group']) ? $dashboard_search_details['monitoring']['age_group'] : 0,
						'onchange' => 'apply_dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "monitoringDashboard")).'\', this.value, \'age_group\')',
					)
				);
				?>
			</div>
			<!--<div class="col-md-2">
				<button class="btn btn-primary pull-left mr-20">Reset</button>
				<button class="btn btn-success pull-left">Filter</button>
			</div>-->
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Follow Up Status of Enrolled OOSC</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'followup_status_of_enrolled_children', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="follow_up_status"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $followup_status_of_enrolled_children_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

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

    require.config({
        paths: {
            echarts: '../js/Plugins/visualization/echarts'
        }
    });


    // Configuration
    // ------------------------------

    require(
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
        function (ec, limitless) {


            // Initialize charts
            // ------------------------------
            var follow_up_status = ec.init(document.getElementById('follow_up_status'), limitless);
			

			follow_up_status_options = {

				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 145
                },
				
				// Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },

				// Add toolbox
                toolbox: {
                    show: true,
                    orient: 'vertical',
                    x: 'right',
                    y: 'center',
                    itemGap: 15,
                    showTitle: false,
                    feature: {
                        mark: {
                            show: true,
                            title: {
                                mark: 'Markline switch',
                                markUndo: 'Undo markline',
                                markClear: 'Clear markline'
                            }
                        },
                        dataZoom: {
                            show: true,
                            title: {
                                dataZoom: 'Data zoom',
                                dataZoomReset: 'Reset zoom'
                            }
                        },
                        dataView: {
                            show: true,
                            readOnly: false,
                            title: 'View data',
                            lang: ['View chart data', 'Close', 'Update']
                        },
                        magicType: {
                            show: true,
                            title: {
                                line: 'Switch to line chart',
                                bar: 'Switch to bar chart',
                            },
                            type: ['line', 'bar']
                        },
                        restore: {
                            show: true,
                            title: 'Restore'
                        },
                        saveAsImage: {
                            show: true,
                            title: 'Same as image',
                            lang: ['Save']
                        }
                    }
                },

                // Add legend
                legend: {
                    data:['Enrolled OOSC']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Child is enrolled \nin the school', 'Child dropout from \nthe school', 'Child migrated from \nthe village', 'Could not track status \nof the child', 'Child is enrolled in Residentials/\nNon-Residential Center', 'Child is enrolled in \nHome based CWSN']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Enrolled OOSC',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                label: {
                                    show: true,
                                    position: 'insideTop'
                                }
                            },
                            emphasis: {
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[306]) ? $followup_status_of_enrolled_children[306] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[316]) ? $followup_status_of_enrolled_children[316] : 0); ?>),
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[307]) ? $followup_status_of_enrolled_children[307] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[317]) ? $followup_status_of_enrolled_children[317] : 0); ?>),
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[308]) ? $followup_status_of_enrolled_children[308] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[318]) ? $followup_status_of_enrolled_children[318] : 0); ?>),
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[309]) ? $followup_status_of_enrolled_children[309] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[319]) ? $followup_status_of_enrolled_children[319] : 0); ?>),
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[310]) ? $followup_status_of_enrolled_children[310] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[320]) ? $followup_status_of_enrolled_children[320] : 0); ?>),
							parseInt(<?php echo (isset($followup_status_of_enrolled_children[311]) ? $followup_status_of_enrolled_children[311] : 0); ?> + <?php echo (isset($followup_status_of_enrolled_children[321]) ? $followup_status_of_enrolled_children[321] : 0); ?>),
						]
                    }
                ]
                
            };
			
			
            // Apply options
            // ------------------------------
            follow_up_status.setOption(follow_up_status_options);
			
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    follow_up_status.resize();
                }, 200);
            }
        }
    );
});
</script>