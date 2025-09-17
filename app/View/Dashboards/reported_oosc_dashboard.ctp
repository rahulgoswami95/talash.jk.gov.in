<!--BOC: filters for the dashboard-->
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
                                        'value' => isset($dashboard_search_details['summary']['district']) ? $dashboard_search_details['summary']['district'] : 0,
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "reportedOoscDashboard")).'\', this.value, \'district\')',
                                    )
                                );
                                ?>
			</div>
			<div class="col-md-4">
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
                                        'label' => false,
                                        'div' => array('class' => 'form-group'),
                                        'value' => isset($dashboard_search_details['summary']['block']) ? $dashboard_search_details['summary']['block'] : 0,
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "reportedOoscDashboard")).'\', this.value, \'block\')',
                                    )
                                );
                                ?>
			</div>
			<div class="col-md-4">
				<?php
                                // Agegroup
                                $agegroup_options = array('0'=>'All Age Groups');
                                if (isset($agegroup_details)) {
                                    foreach ($agegroup_details as $agegroup) {
                                        $agegroup_options[$agegroup] = $agegroup."+";
                                    }
                                }
                                echo $this->Form->input('agegroup', array(
                                        'options' => $agegroup_options,
                                        'class'=>'form-control select',
                                        'id' => 'agegroup',
                                        'label' => false,
                                        'div' => array('class' => 'form-group'),
                                        'value' => isset($dashboard_search_details['summary']['agegroup']) ? $dashboard_search_details['summary']['agegroup'] : 0,
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "reportedOoscDashboard")).'\', this.value, \'agegroup\')',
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
<!--EOC: filters for the dashboard-->
<!--BOC: stats cards for the dashboard-->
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
                    elseif ($result['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 2) {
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
                $total_reported = $total_reported_girls + $total_reported_boys + $total_reported_transgenders;
                $total_pending = $total_pending_boys + $total_pending_girls + $total_pending_transgenders;
                $total_identified = $total_identified_boys + $total_identified_girls + $total_identified_transgenders;
                $total_unidentified = $total_unidentified_boys + $total_unidentified_girls + $total_unidentified_transgenders;
                
?>
<div class="row">
	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-blue-400 has-bg-image">
			<div class="media no-margin">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($total_reported); ?></h3>
					<span class="text-uppercase text-size-mini">Number of Reported OOSC</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-users icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-danger-400 has-bg-image">
			<div class="media no-margin">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($total_pending); ?></h3>
					<span class="text-uppercase text-size-mini">Total Reported OOSC - Pending</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-users icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-success-400 has-bg-image">
			<div class="media no-margin">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($total_identified); ?></h3>
					<span class="text-uppercase text-size-mini">Total Reported OOSC - Identified</span>
				</div>
                                
                                <div class="media-right media-middle">
					<i class="icon-user-check icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>
    
        <div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-warning-400 has-bg-image">
			<div class="media no-margin">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($total_unidentified); ?></h3>
					<span class="text-uppercase text-size-mini">Total Reported OOSC - Unidentified</span>
				</div>
                                
                                <div class="media-right media-middle">
					<i class="icon-user-minus icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>
</div>
<!--EOC: stats cards for the dashboard-->

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Reported OOSC By Gender</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'reported_oosc_by_gender', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="reported_oosc_by_gender"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $reported_oosc_by_gender_last_updated; ?></small></em>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Reported OOSC By Source of Information</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'reported_oosc_by_source_of_information', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="reported_oosc_by_source_of_information"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $reported_oosc_by_source_of_information_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Reported OOSC By Age</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'reported_oosc_by_age', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="reported_oosc_by_age"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $reported_oosc_by_age_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Reporter Type</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'reported_oosc_by_reporter_type', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="reported_oosc_by_reporter_type"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $reported_oosc_by_reporter_type_last_updated; ?></small></em>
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
            var reported_oosc_by_gender = ec.init(document.getElementById('reported_oosc_by_gender'), limitless);
            var reported_oosc_by_source_of_information = ec.init(document.getElementById('reported_oosc_by_source_of_information'), limitless);
            var reported_oosc_by_age = ec.init(document.getElementById('reported_oosc_by_age'), limitless);
            var reported_oosc_by_reporter_type = ec.init(document.getElementById('reported_oosc_by_reporter_type'), limitless);

			reported_oosc_by_gender_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Boys', 'Girls', 'Transgenders']
				},

				// Display toolbox
				toolbox: {
					show: true,
					orient: 'vertical',
					feature: {
						mark: {
							show: true,
							title: {
								mark: 'Markline switch',
								markUndo: 'Undo markline',
								markClear: 'Clear markline'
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
								pie: 'Switch to pies',
								funnel: 'Switch to funnel',
							},
							type: ['pie', 'funnel'],
							option: {
								funnel: {
									x: '25%',
									y: '20%',
									width: '50%',
									height: '70%',
									funnelAlign: 'left',
									max: 1548
								}
							}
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

				// Enable drag recalculate
				calculable: true,

				// Add series
				series: [{
					name: 'Gender',
					type: 'pie',
					radius: '70%',
					center: ['50%', '57.5%'],
					itemStyle: {
						normal: {
							label: {
								position: 'outer',
								formatter: '{b} ' + '\n' + '{c} ' + '\n' + '({d}%)',
							},
							labelLine: {
								show: true
							}
						}
					},
					data: [
						<?php if (isset($reported_oosc_by_gender[1])){ echo "{value: ".$reported_oosc_by_gender[1].", name: 'Boys'},"; } ?>
						<?php if (isset($reported_oosc_by_gender[2])){ echo "{value: ".$reported_oosc_by_gender[2].", name: 'Girls'},"; } ?>
                                                <?php if (isset($reported_oosc_by_gender[3])){ echo "{value: ".$reported_oosc_by_gender[3].", name: 'Transgenders'},"; } ?>
					]
				}]
			};			
			
			reported_oosc_by_source_of_information_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['By Child', 'By Survey']
				},

				// Display toolbox
				toolbox: {
					show: true,
					orient: 'vertical',
					feature: {
						mark: {
							show: true,
							title: {
								mark: 'Markline switch',
								markUndo: 'Undo markline',
								markClear: 'Clear markline'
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
								pie: 'Switch to pies',
								funnel: 'Switch to funnel',
							},
							type: ['pie', 'funnel'],
							option: {
								funnel: {
									x: '25%',
									y: '20%',
									width: '50%',
									height: '70%',
									funnelAlign: 'left',
									max: 1548
								}
							}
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

				// Enable drag recalculate
				calculable: true,

				// Add series
				series: [{
					name: 'Source of Information',
					type: 'pie',
					radius: '70%',
					center: ['50%', '57.5%'],
					itemStyle: {
						normal: {
							label: {
								position: 'outer',
								formatter: '{b} ' + '\n' + '{c} ' + '\n' + '({d}%)',
							},
							labelLine: {
								show: true
							}
						}
					},
					data: [
                                                <?php if (isset($reported_oosc_by_source_of_information[1])){ echo "{value: ".$reported_oosc_by_source_of_information[1].", name: 'By Child'},"; } ?>
                                                <?php if (isset($reported_oosc_by_source_of_information[2])){ echo "{value: ".$reported_oosc_by_source_of_information[2].", name: 'By Survey'},"; } ?>
                                            ]
				}]
			};
                        
			reported_oosc_by_age_options = {

				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 165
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
                    data:['Reported Out-of-School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Age not mentioned', '3 Years Old', '4 Years Old', '5 Years Old', '6 Years Old', '7 Years Old', '8 Years Old', '9 Years Old', '10 Years Old', '11 Years Old', '12 Years Old', '13 Years Old', '14 Years Old', '15 Years Old', '16 Years Old', '17 Years Old']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Reported Out-of-School Children',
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
                            <?php echo (isset($reported_oosc_by_age['']) ? $reported_oosc_by_age[''] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[3]) ? $reported_oosc_by_age[3] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[4]) ? $reported_oosc_by_age[4] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[5]) ? $reported_oosc_by_age[5] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[6]) ? $reported_oosc_by_age[6] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[7]) ? $reported_oosc_by_age[7] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[8]) ? $reported_oosc_by_age[8] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[9]) ? $reported_oosc_by_age[9] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[10]) ? $reported_oosc_by_age[10] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[11]) ? $reported_oosc_by_age[11] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[12]) ? $reported_oosc_by_age[12] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[13]) ? $reported_oosc_by_age[13] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[14]) ? $reported_oosc_by_age[14] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[15]) ? $reported_oosc_by_age[15] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[16]) ? $reported_oosc_by_age[16] : 0) .','; ?>
                            <?php echo (isset($reported_oosc_by_age[17]) ? $reported_oosc_by_age[17] : 0) .','; ?>                            
                        ]
                    }
                ]
                
            };
		
			reported_oosc_by_reporter_type_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Individual', 'Organization']
				},

				// Display toolbox
				toolbox: {
					show: true,
					orient: 'vertical',
					feature: {
						mark: {
							show: true,
							title: {
								mark: 'Markline switch',
								markUndo: 'Undo markline',
								markClear: 'Clear markline'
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
								pie: 'Switch to pies',
								funnel: 'Switch to funnel',
							},
							type: ['pie', 'funnel'],
							option: {
								funnel: {
									x: '25%',
									y: '20%',
									width: '50%',
									height: '70%',
									funnelAlign: 'left',
									max: 1548
								}
							}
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

				// Enable drag recalculate
				calculable: true,

				// Add series
				series: [{
					name: 'Reporter Type',
					type: 'pie',
					radius: '70%',
					center: ['50%', '57.5%'],
					itemStyle: {
						normal: {
							label: {
								position: 'outer',
								formatter: '{b} ' + '\n' + '{c} ' + '\n' + '({d}%)',
							},
							labelLine: {
								show: true
							}
						}
					},
					data: [
                                                <?php if (isset($reported_oosc_by_reporter_type[1])){ echo "{value: ".$reported_oosc_by_reporter_type[1].", name: 'Individual'},"; } ?>
                                                <?php if (isset($reported_oosc_by_reporter_type[2])){ echo "{value: ".$reported_oosc_by_reporter_type[2].", name: 'Organization'},"; } ?>
					]
				}]
			};
			
			
            // Apply options
            // ------------------------------
            reported_oosc_by_gender.setOption(reported_oosc_by_gender_options);
            reported_oosc_by_source_of_information.setOption(reported_oosc_by_source_of_information_options);
            reported_oosc_by_age.setOption(reported_oosc_by_age_options);
            reported_oosc_by_reporter_type.setOption(reported_oosc_by_reporter_type_options);
			
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    reported_oosc_by_gender.resize();
                    reported_oosc_by_source_of_information.resize();
                    reported_oosc_by_age.resize();
                    reported_oosc_by_reporter_type.resize();
                }, 200);
            }
        }
    );
});
</script>