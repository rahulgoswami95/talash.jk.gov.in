<div class="row mb-20">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-6">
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
                                        'onchange' => 'apply_dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "dashboard")).'\', this.value, \'district\')',
                                    )
                                );
                                ?>
			</div>
			<div class="col-md-6">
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
                                        'onchange' => 'apply_dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "dashboard")).'\', this.value, \'block\')',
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
					<h3 class="no-margin"><?php echo number_format($family_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Number of Households Surveyed</span>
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
					<h3 class="no-margin"><?php echo number_format($tola_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Number of Habitations Surveyed</span>
				</div>

				<div class="media-right media-middle">
					<i class="icon-office icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-success-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($bpl_family_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Total Number of BPL Families</span>
				</div>
                            
                                <div class="media-right media-middle">
					<i class="icon-filter3 icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-md-3">
		<div class="panel panel-body bg-indigo-400 has-bg-image">
			<div class="media no-margin fix_height">
				<div class="media-body">
					<h3 class="no-margin"><?php echo number_format($migrated_family_surveyed); ?></h3>
					<span class="text-uppercase text-size-mini">Number of Families Migrated</span>
				</div>
                            
                                <div class="media-right media-middle">
					<i class="icon-arrow-up-right3 icon-3x opacity-75"></i>
				</div>
			</div>
		</div>
	</div>
</div>
								
<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Households by Gender</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_households_by_gender', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_gender"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_households_by_gender_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Households by Social Groups</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_households_by_social_groups', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_social_groups"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_households_by_social_groups_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Households by Religion</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_households_by_religion', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_religion"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_households_by_religion_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Households by Marital Status</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_households_by_marital_status', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_marital_status"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_households_by_marital_status_last_updated; ?></small></em>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">BPL/Non-BPL Families Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'bpl_nonbpl_families_comparison', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_bpl"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $bpl_nonbpl_families_comparison_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Migrated/Non-Migrated Families Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'migrated_nonmigrated_families_comparison', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_migration"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $migrated_nonmigrated_families_comparison_last_updated; ?></small></em>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Households by Main Occupation</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_households_by_main_occupation', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="households_by_main_occupation"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_households_by_main_occupation_last_updated; ?></small></em>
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
            var households_by_gender = ec.init(document.getElementById('households_by_gender'), limitless);
            var households_by_social_groups = ec.init(document.getElementById('households_by_social_groups'), limitless);
            var households_by_religion = ec.init(document.getElementById('households_by_religion'), limitless);
            var households_by_marital_status = ec.init(document.getElementById('households_by_marital_status'), limitless);
            var households_by_bpl = ec.init(document.getElementById('households_by_bpl'), limitless);
            var households_by_migration = ec.init(document.getElementById('households_by_migration'), limitless);
            var households_by_main_occupation = ec.init(document.getElementById('households_by_main_occupation'), limitless);
	    

			households_by_gender_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Male', 'Female', 'Transgender']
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
						<?php if (isset($distribution_of_households_by_gender[1])){ echo "{value: ".$distribution_of_households_by_gender[1].", name: 'Male'},"; } ?>
						<?php if (isset($distribution_of_households_by_gender[2])){ echo "{value: ".$distribution_of_households_by_gender[2].", name: 'Female'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_gender[3])){ echo "{value: ".$distribution_of_households_by_gender[3].", name: 'Transgender'}"; } ?>
					]
				}]
			};
			
			households_by_social_groups_options = {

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
                                                <?php if (isset($distribution_of_households_by_social_groups[15])){ echo "{value: ".$distribution_of_households_by_social_groups[15].", name: 'General'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_social_groups[16])){ echo "{value: ".$distribution_of_households_by_social_groups[16].", name: 'SC'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_social_groups[17])){ echo "{value: ".$distribution_of_households_by_social_groups[17].", name: 'ST'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_social_groups[18])){ echo "{value: ".$distribution_of_households_by_social_groups[18].", name: 'OBC'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_social_groups[19])){ echo "{value: ".$distribution_of_households_by_social_groups[19].", name: 'Do not know'}"; } ?>
					]
				}]
			};
			
			households_by_religion_options = {

				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 100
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
                    data:['No. of Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 60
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
                        name: 'No. of Household',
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
                            <?php echo (isset($distribution_of_households_by_religion[6]) ? $distribution_of_households_by_religion[6] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[7]) ? $distribution_of_households_by_religion[7] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[8]) ? $distribution_of_households_by_religion[8] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[9]) ? $distribution_of_households_by_religion[9] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[10]) ? $distribution_of_households_by_religion[10] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[11]) ? $distribution_of_households_by_religion[11] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[12]) ? $distribution_of_households_by_religion[12] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[13]) ? $distribution_of_households_by_religion[13] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_religion[14]) ? $distribution_of_households_by_religion[14] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			households_by_marital_status_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Married', 'Never Married', 'Widowed', 'Separated', 'Divorced']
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
                                                <?php if (isset($distribution_of_households_by_marital_status[1])){ echo "{value: ".$distribution_of_households_by_marital_status[1].", name: 'Married'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_marital_status[2])){ echo "{value: ".$distribution_of_households_by_marital_status[2].", name: 'Never Married'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_marital_status[3])){ echo "{value: ".$distribution_of_households_by_marital_status[3].", name: 'Widowed'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_marital_status[4])){ echo "{value: ".$distribution_of_households_by_marital_status[4].", name: 'Separated'},"; } ?>
                                                <?php if (isset($distribution_of_households_by_marital_status[5])){ echo "{value: ".$distribution_of_households_by_marital_status[5].", name: 'Divorced'}"; } ?>
					]
				}]
			};
			
			households_by_bpl_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['BPL', 'APL']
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
					name: 'BPL Status',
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
                                                <?php if (isset($bpl_nonbpl_families_comparison[2])){ echo "{value: ".$bpl_nonbpl_families_comparison[2].", name: 'BPL'},"; } ?>
                                                <?php if (isset($bpl_nonbpl_families_comparison[1])){ echo "{value: ".$bpl_nonbpl_families_comparison[1].", name: 'APL'}"; } ?>
					]
				}]
			};
			
			households_by_migration_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Out-Migrated', 'In-Migrated', 'Non-Migrated']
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
					name: 'Migration Status',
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
                                                <?php if (isset($migrated_nonmigrated_families_comparison[120])){ echo "{value: ".$migrated_nonmigrated_families_comparison[120].", name: 'Out-Migrated'},"; } ?>
                                                <?php if (isset($migrated_nonmigrated_families_comparison[121])){ echo "{value: ".$migrated_nonmigrated_families_comparison[121].", name: 'In-Migrated'},"; } ?>
                                                <?php if (isset($migrated_nonmigrated_families_comparison[122])){ echo "{value: ".$migrated_nonmigrated_families_comparison[122].", name: 'Non-Migrated'}"; } ?>
					]
				}]
			};
			
			households_by_main_occupation_options = {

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
                    data:['No. of Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 15
					},
					data: ['Cultivator', 'Animal Husbandry/Fishery', 'Agriculture Wage Labour', 'Non-Agriculture Wage Labour', 'Self-Employed', 'Regular Wage/Salary', 'Others']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'No. of Household',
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
                            <?php echo (isset($distribution_of_households_by_main_occupation[20]) ? $distribution_of_households_by_main_occupation[20] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[21]) ? $distribution_of_households_by_main_occupation[21] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[22]) ? $distribution_of_households_by_main_occupation[22] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[23]) ? $distribution_of_households_by_main_occupation[23] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[24]) ? $distribution_of_households_by_main_occupation[24] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[25]) ? $distribution_of_households_by_main_occupation[25] : 0) .','; ?>
                            <?php echo (isset($distribution_of_households_by_main_occupation[26]) ? $distribution_of_households_by_main_occupation[26] : 0) .','; ?>
                        ]
                    }
                ]
                
            };

	    

            // Apply options
            // ------------------------------
            households_by_gender.setOption(households_by_gender_options);
            households_by_social_groups.setOption(households_by_social_groups_options);
            households_by_religion.setOption(households_by_religion_options);
            households_by_marital_status.setOption(households_by_marital_status_options);
            households_by_bpl.setOption(households_by_bpl_options);
            households_by_migration.setOption(households_by_migration_options);
            households_by_main_occupation.setOption(households_by_main_occupation_options);
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    households_by_gender.resize();
                    households_by_social_groups.resize();
                    households_by_religion.resize();
                    households_by_marital_status.resize();
                    households_by_bpl.resize();
                    households_by_migration.resize();
                    households_by_main_occupation.resize();
                }, 200);
            }
        }
    );
});

</script>
