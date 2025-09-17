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
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "ooscDashboard")).'\', this.value, \'district\')',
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
                                        'value' => isset($dashboard_search_details['summary']['block']) ? $dashboard_search_details['summary']['block'] : 0,
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "ooscDashboard")).'\', this.value, \'block\')',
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
                                        $agegroup_options[$agegroup] = $agegroup;
                                    }
                                }
                                echo $this->Form->input('agegroup', array(
                                        'options' => $agegroup_options,
                                        'class'=>'form-control select',
                                        'id' => 'agegroup',
                                        'label' => false,
                                        'div' => array('class' => 'form-group'),
                                        'value' => isset($dashboard_search_details['summary']['agegroup']) ? $dashboard_search_details['summary']['agegroup'] : 0,
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "ooscDashboard")).'\', this.value, \'agegroup\')',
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
	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-blue-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($all_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Number of Total Children Surveyed</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-users icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>
    
        <div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-danger-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($oosc_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Number of OOSC Surveyed</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-user-check icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-success-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($never_enrolled_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Total OOSC - Never Enrolled</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-user-minus icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-indigo-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($dropped_out_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Total OOSC - Dropout</span>
				</div>
                                
                                <div class="media-right media-middle">
					<i class="icon-exit3 icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Gender</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_gender', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_gender"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_gender_last_updated; ?></small></em>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Marital Status</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_marital_status', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_marital_status"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_marital_status_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Social Group</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_social_group', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_social_group"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_social_group_last_updated; ?></small></em>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Disability</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_disability', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_disability"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_disability_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Disability Type</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_disability_type', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="oosc_by_disability_type"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_disability_type_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Religion</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_religion', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="oosc_by_religion"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_religion_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Education Status</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_education_status', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_educational_status"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_education_status_last_updated; ?></small></em>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By COVID-19</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_covid19', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_covid"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_covid19_last_updated; ?></small></em>
			</div>
		</div>
	</div>	
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">OOSC By Reasons</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'oosc_by_reasons', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="oosc_by_reasons"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $oosc_by_reasons_last_updated; ?></small></em>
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
            var oosc_by_gender = ec.init(document.getElementById('oosc_by_gender'), limitless);
			var oosc_by_marital_status = ec.init(document.getElementById('oosc_by_marital_status'), limitless);
			var oosc_by_social_group = ec.init(document.getElementById('oosc_by_social_group'), limitless);
			var oosc_by_disability = ec.init(document.getElementById('oosc_by_disability'), limitless);
			var oosc_by_disability_type = ec.init(document.getElementById('oosc_by_disability_type'), limitless);
			var oosc_by_religion = ec.init(document.getElementById('oosc_by_religion'), limitless);
			var oosc_by_educational_status = ec.init(document.getElementById('oosc_by_educational_status'), limitless);
			var oosc_by_covid = ec.init(document.getElementById('oosc_by_covid'), limitless);
			var oosc_by_reasons = ec.init(document.getElementById('oosc_by_reasons'), limitless);
			

			oosc_by_gender_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Boys', 'Girls']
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
						<?php if (isset($oosc_by_gender[1])){ echo "{value: ".$oosc_by_gender[1].", name: 'Boys'},"; } ?>
						<?php if (isset($oosc_by_gender[2])){ echo "{value: ".$oosc_by_gender[2].", name: 'Girls'},"; } ?>
					]
				}]
			};
			
			oosc_by_social_group_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['General', 'SC', 'ST', 'OBC', 'Do not know']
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
					name: 'Social Groups',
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
						<?php if (isset($oosc_by_social_group[15])){ echo "{value: ".$oosc_by_social_group[15].", name: 'General'},"; } ?>
                                                <?php if (isset($oosc_by_social_group[16])){ echo "{value: ".$oosc_by_social_group[16].", name: 'SC'},"; } ?>
                                                <?php if (isset($oosc_by_social_group[17])){ echo "{value: ".$oosc_by_social_group[17].", name: 'ST'},"; } ?>
                                                <?php if (isset($oosc_by_social_group[18])){ echo "{value: ".$oosc_by_social_group[18].", name: 'OBC'},"; } ?>
                                                <?php if (isset($oosc_by_social_group[19])){ echo "{value: ".$oosc_by_social_group[19].", name: 'Do not know'}"; } ?>
					]
				}]
			};
			
			oosc_by_disability_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Yes', 'No']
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
					name: 'Disability',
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
                                                <?php if (isset($oosc_by_disability[2])){ echo "{value: ".$oosc_by_disability[2].", name: 'Yes'},"; } ?>
                                                <?php if (isset($oosc_by_disability[1])){ echo "{value: ".$oosc_by_disability[1].", name: 'No'},"; } ?>
					]
				}]
			};
			
			oosc_by_disability_type_options = {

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
                    data:['Out-of-School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Blindness', 'Low Vision', 'Hearing impairment', 'Speech and Language \nImpairment', 'Locomotor Disability', 'Mental Illness', 'Specific Learning Disability', 'Cerabral Palsy', 'Autism Spectrum Disorder', 'Multiple Disability including \nDeaf-blindness', 'Leprosy Cured Students', 'Dwarfism', 'Intellectual Disability', 'Muscular Dystrophy', 'Chronic Neurological Condition', 'Multiple Sclerosis', 'Thalassemia', 'Hemophilia', 'Sickle Cell Disease', 'Acid Attack Victim', 'Parkinsons Disease']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out-of-School Children',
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
                            <?php echo (isset($oosc_by_disability_type[205]) ? $oosc_by_disability_type[205] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[206]) ? $oosc_by_disability_type[206] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[207]) ? $oosc_by_disability_type[207] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[208]) ? $oosc_by_disability_type[208] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[209]) ? $oosc_by_disability_type[209] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[210]) ? $oosc_by_disability_type[210] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[211]) ? $oosc_by_disability_type[211] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[212]) ? $oosc_by_disability_type[212] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[213]) ? $oosc_by_disability_type[213] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[214]) ? $oosc_by_disability_type[214] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[215]) ? $oosc_by_disability_type[215] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[216]) ? $oosc_by_disability_type[216] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[217]) ? $oosc_by_disability_type[217] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[218]) ? $oosc_by_disability_type[218] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[219]) ? $oosc_by_disability_type[219] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[220]) ? $oosc_by_disability_type[220] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[221]) ? $oosc_by_disability_type[221] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[222]) ? $oosc_by_disability_type[222] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[223]) ? $oosc_by_disability_type[223] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[224]) ? $oosc_by_disability_type[224] : 0) .','; ?>
                            <?php echo (isset($oosc_by_disability_type[225]) ? $oosc_by_disability_type[225] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			oosc_by_religion_options = {

				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 65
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
                    data:['Out-of-School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 15
					},
					data: ['Hindu', 'Islam', 'Christian', 'Sikh', 'Jain', 'Buddhism', 'Zoroastrianism', 'Other', 'Do not know']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out-of-School Children',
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
                            <?php echo (isset($oosc_by_religion[6]) ? $oosc_by_religion[6] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[7]) ? $oosc_by_religion[7] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[8]) ? $oosc_by_religion[8] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[9]) ? $oosc_by_religion[9] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[10]) ? $oosc_by_religion[10] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[11]) ? $oosc_by_religion[11] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[12]) ? $oosc_by_religion[12] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[13]) ? $oosc_by_religion[13] : 0) .','; ?>
                            <?php echo (isset($oosc_by_religion[14]) ? $oosc_by_religion[14] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			oosc_by_marital_status_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Never Married', 'Currently Married', 'Widowed', 'Separated', 'Divorced']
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
					name: 'Marital Status',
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
                                                <?php if (isset($oosc_by_marital_status[36])){ echo "{value: ".$oosc_by_marital_status[36].", name: 'Never Married'},"; } ?>
                                                <?php if (isset($oosc_by_marital_status[37])){ echo "{value: ".$oosc_by_marital_status[37].", name: 'Currently Married'},"; } ?>
                                                <?php if (isset($oosc_by_marital_status[38])){ echo "{value: ".$oosc_by_marital_status[38].", name: 'Widowed'},"; } ?>
                                                <?php if (isset($oosc_by_marital_status[39])){ echo "{value: ".$oosc_by_marital_status[39].", name: 'Separated'},"; } ?>
                                                <?php if (isset($oosc_by_marital_status[40])){ echo "{value: ".$oosc_by_marital_status[40].", name: 'Divorced'}"; } ?>
					]
				}]
			};
			
			oosc_by_educational_status_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Never Enrolled', 'Dropout']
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
					name: 'Educational Status',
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
                                                <?php if (isset($oosc_by_education_status['ne'])){ echo "{value: ".$oosc_by_education_status['ne'].", name: 'Never Enrolled'},"; } ?>
                                                <?php if (isset($oosc_by_education_status['do'])){ echo "{value: ".$oosc_by_education_status['do'].", name: 'Dropout'},"; } ?>
					]
				}]
			};
			
			oosc_by_covid_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Yes', 'No']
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
					name: 'Covid Status',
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
                                                <?php if (isset($oosc_by_covid19[2])){ echo "{value: ".$oosc_by_covid19[2].", name: 'Yes'},"; } ?>
                                                <?php if (isset($oosc_by_covid19[1])){ echo "{value: ".$oosc_by_covid19[1].", name: 'No'},"; } ?>
					]
				}]
			};
			
			oosc_by_reasons_options = {
				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 200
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
                    data:['Out-of-School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: [
                                                <?php  if(isset($oosc_by_reasons_name) && !empty($oosc_by_reasons_name)){ foreach($oosc_by_reasons_name as $res_name){ echo "'". $res_name."',"; }  } ?>
                                            
//                                                'Engaged in household chores',
//                                                'Engaged in taking care of siblings',
//                                                'Engaged in agriculture related family work to support family',
//                                                'Engaged in non-agriculture related family work to support family',
//                                                'Engaged in paid agricultural labour work to support family',
//                                                'Engaged in paid brick klin /Mining work to support family',
//                                                'Engaged in paid work in shop/hotel to support family',
//                                                'Engaged in paid manufacturing related work (Factory) to support family',
//                                                'Engaged in others paid work not specify above',
//                                                'Caring for ill family member; death of a parent/family member',
//                                                'Illness/Health related problems/Malnutrition',
//                                                'Disability and barriers to learning',
//                                                'Early marriage/Marriage',
//                                                'Child is too young for school',
//                                                'Language Issues in understanding class lecture',
//                                                'Distance to and from school',
//                                                'Corporal punishment, bullying, violence/abuse in school',
//                                                'Discrimination in school',
//                                                'Teaching in school is not relevant for work/life',
//                                                'Poor quality teaching/education/teacher absenteeism',
//                                                'Learning difficulties of child/poor results in school',
//                                                'No female teachers in school',
//                                                'Non availability of toilet and other facilities in the school',
//                                                'School inaccessible (no ramps, accessible toilets and facilities for CWSN)',
//                                                'Migration of the family due to different reasons',
//                                                'Migration of the family due to covid',
//                                                'Very poor, low socio-economic condition of the family',
//                                                'Cultural norms-family is not interested in the childs education (girls education, caste)',
//                                                'Any other reason not specified',
//                                                'Dropout from school to support family or other reasons due to COVID-19',
//                                                'Working as a maid or a servant in a different place',
//                                                'Staying with relatives or any family in another place'
                                        ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out-of-School Children',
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
                            
                            <?php 
                            $reasons_count_string = '';
                            if(isset($oosc_by_reasons) && !empty($oosc_by_reasons)){ foreach($oosc_by_reasons as $resson){ $reasons_count_string = $reasons_count_string.$resson.','; } } 
                            echo trim($reasons_count_string, ',');
                            ?>
                            
                            /*//<?php //echo (isset($oosc_by_reasons[58]) ? $oosc_by_reasons[58] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[59]) ? $oosc_by_reasons[59] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[60]) ? $oosc_by_reasons[60] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[61]) ? $oosc_by_reasons[61] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[62]) ? $oosc_by_reasons[62] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[63]) ? $oosc_by_reasons[63] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[64]) ? $oosc_by_reasons[64] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[65]) ? $oosc_by_reasons[65] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[66]) ? $oosc_by_reasons[66] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[67]) ? $oosc_by_reasons[67] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[68]) ? $oosc_by_reasons[68] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[69]) ? $oosc_by_reasons[69] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[70]) ? $oosc_by_reasons[70] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[71]) ? $oosc_by_reasons[71] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[72]) ? $oosc_by_reasons[72] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[73]) ? $oosc_by_reasons[73] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[74]) ? $oosc_by_reasons[74] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[75]) ? $oosc_by_reasons[75] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[76]) ? $oosc_by_reasons[76] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[77]) ? $oosc_by_reasons[77] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[78]) ? $oosc_by_reasons[78] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[79]) ? $oosc_by_reasons[79] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[80]) ? $oosc_by_reasons[80] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[81]) ? $oosc_by_reasons[81] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[82]) ? $oosc_by_reasons[82] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[83]) ? $oosc_by_reasons[83] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[84]) ? $oosc_by_reasons[84] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[85]) ? $oosc_by_reasons[85] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[185]) ? $oosc_by_reasons[185] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[331]) ? $oosc_by_reasons[331] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[332]) ? $oosc_by_reasons[332] : 0) .','; ?>
                            //<?php //echo (isset($oosc_by_reasons[333]) ? $oosc_by_reasons[333] : 0); ?>*/
                        ]
                    }
                ]
                
            };
			
			
            // Apply options
            // ------------------------------
            oosc_by_gender.setOption(oosc_by_gender_options);
			oosc_by_marital_status.setOption(oosc_by_marital_status_options);
			oosc_by_social_group.setOption(oosc_by_social_group_options);
			oosc_by_disability.setOption(oosc_by_disability_options);
			oosc_by_disability_type.setOption(oosc_by_disability_type_options);
			oosc_by_religion.setOption(oosc_by_religion_options);
			oosc_by_educational_status.setOption(oosc_by_educational_status_options);
			oosc_by_covid.setOption(oosc_by_covid_options);
			oosc_by_reasons.setOption(oosc_by_reasons_options);
			
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    oosc_by_gender.resize();
					oosc_by_marital_status.resize();
					oosc_by_social_group.resize();
					oosc_by_disability.resize();
					oosc_by_disability_type.resize();
					oosc_by_religion.resize();
					oosc_by_educational_status.resize();
					oosc_by_covid.resize();
					oosc_by_reasons.resize();
                }, 200);
            }
        }
    );
});
</script>
