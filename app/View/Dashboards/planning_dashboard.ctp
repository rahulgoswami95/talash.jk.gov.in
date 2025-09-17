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
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "planningDashboard")).'\', this.value, \'district\')',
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
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "planningDashboard")).'\', this.value, \'block\')',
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
                                        'onchange' => 'apply_oosc_planning_Dashboard_filter(\''.$this->Html->url(array("controller" => "dashboards", "action" => "planningDashboard")).'\', this.value, \'agegroup\')',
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
				<h4 class="panel-title pull left">Distribution of Planned OOSC</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_planned_oosc', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="planned_oosc"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_planned_oosc_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
<!--	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Planned/Unplanned OOSC Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'planned_unplanned_oosc_comparison', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="planning_oosc_comparison"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php //echo $planned_unplanned_oosc_comparison_last_updated; ?></small></em>
			</div>
		</div>
	</div> -->
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Enrolled/Not Enrolled OOSC Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'enrolled_notenrolled_oosc_comparison', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="enrolment_oosc_comparison"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $enrolled_notenrolled_oosc_comparison_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Enrolled OOSC</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_enrolled_oosc', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_enrolment"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_enrolled_oosc_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Enrolled OOSC by Class</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_enrolled_oosc_by_class', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_enrolment_class"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_enrolled_oosc_by_class_last_updated; ?></small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Not Enrolled OOSC by Reasons</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'distribution_of_not_enrolled_oosc_by_reasons', '<?php echo $redirectUrl; ?>', '');"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_reasons"></div>
				</div>
				<em class="text-grey"><small>Last Updated: <?php echo $distribution_of_not_enrolled_oosc_by_reasons_last_updated; ?></small></em>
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
            var planned_oosc = ec.init(document.getElementById('planned_oosc'), limitless);
            //var planning_oosc_comparison = ec.init(document.getElementById('planning_oosc_comparison'), limitless);
            var enrolment_oosc_comparison = ec.init(document.getElementById('enrolment_oosc_comparison'), limitless);
            var oosc_by_enrolment = ec.init(document.getElementById('oosc_by_enrolment'), limitless);
            var oosc_by_enrolment_class = ec.init(document.getElementById('oosc_by_enrolment_class'), limitless);
            var oosc_by_reasons = ec.init(document.getElementById('oosc_by_reasons'), limitless);
			

			planned_oosc_options = {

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
					data: ['Admission in AWCs', 'Admission in \npre-primary school', 'Enrolment in formal \nschool', 'Seasonal / Migratory Hostel', 'KGBV', 'Other residential schools', 'Open Schooling', 'CWSN children enrolled in \nHome based education', 'STP- Residential course', 'Non STP- Residential course', 'Any Techinal Institute / ITI ', 'College for higher education', 'Any other']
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
                            <?php echo (isset($distribution_of_planned_oosc[253]) ? $distribution_of_planned_oosc[253] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[254]) ? $distribution_of_planned_oosc[254] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[255]) ? $distribution_of_planned_oosc[255] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[256]) ? $distribution_of_planned_oosc[256] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[257]) ? $distribution_of_planned_oosc[257] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[258]) ? $distribution_of_planned_oosc[258] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[259]) ? $distribution_of_planned_oosc[259] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[260]) ? $distribution_of_planned_oosc[260] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[261]) ? $distribution_of_planned_oosc[261] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[262]) ? $distribution_of_planned_oosc[262] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[263]) ? $distribution_of_planned_oosc[263] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[264]) ? $distribution_of_planned_oosc[264] : 0) .','; ?>
                            <?php echo (isset($distribution_of_planned_oosc[265]) ? $distribution_of_planned_oosc[265] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			
			/*planning_oosc_comparison_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Planned', 'Unplanned']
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
					name: 'Planned/Unplanned',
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
                                                <?php //if (isset($planned_unplanned_oosc_comparison[1])){ echo "{value: ".$planned_unplanned_oosc_comparison[1].", name: 'Planned'},"; } ?>
                                                <?php //if (isset($planned_unplanned_oosc_comparison[0])){ echo "{value: ".$planned_unplanned_oosc_comparison[0].", name: 'Unplanned'},"; } ?>
					]
				}]
			};*/
			
			enrolment_oosc_comparison_options = {

				// Add tooltip
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} <br/>({d}%)"
				},

				// Add legend
				legend: {
					orient: 'horizontal',
					x: 'left',
					data: ['Enrolled', 'Not Enrolled']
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
					name: 'Enrolled/Not Enrolled',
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
                                                <?php if (isset($enrolled_notenrolled_oosc_comparison[1])){ echo "{value: ".$enrolled_notenrolled_oosc_comparison[1].", name: 'Enrolled'},"; } ?>
                                                <?php if (isset($enrolled_notenrolled_oosc_comparison[0])){ echo "{value: ".$enrolled_notenrolled_oosc_comparison[0].", name: 'Not Enrolled'},"; } ?>
					]
				}]
			};
	    

			oosc_by_enrolment_options = {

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
					data: ['Admission in AWCs', 'Admission in \npre-primary school', 'Enrolment in formal \nschool', 'Seasonal / Migratory Hostel', 'KGBV', 'Other residential schools', 'Open Schooling', 'CWSN children enrolled in \nHome based education', 'STP- Residential course', 'Non STP- Residential course', 'Any Techinal Institute / ITI ', 'College for higher education', 'Any other']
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
                            <?php echo (isset($distribution_of_enrolled_oosc[267]) ? $distribution_of_enrolled_oosc[267] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[268]) ? $distribution_of_enrolled_oosc[268] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[269]) ? $distribution_of_enrolled_oosc[269] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[270]) ? $distribution_of_enrolled_oosc[270] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[271]) ? $distribution_of_enrolled_oosc[271] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[272]) ? $distribution_of_enrolled_oosc[272] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[273]) ? $distribution_of_enrolled_oosc[273] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[274]) ? $distribution_of_enrolled_oosc[274] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[275]) ? $distribution_of_enrolled_oosc[275] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[276]) ? $distribution_of_enrolled_oosc[276] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[277]) ? $distribution_of_enrolled_oosc[277] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[278]) ? $distribution_of_enrolled_oosc[278] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc[279]) ? $distribution_of_enrolled_oosc[279] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			oosc_by_enrolment_class_options = {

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
						rotate: 45
					},
					data: ['Pre-School', 'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 11', 'Class 12']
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
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[282]) ? $distribution_of_enrolled_oosc_by_class[282] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[283]) ? $distribution_of_enrolled_oosc_by_class[283] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[284]) ? $distribution_of_enrolled_oosc_by_class[284] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[285]) ? $distribution_of_enrolled_oosc_by_class[285] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[286]) ? $distribution_of_enrolled_oosc_by_class[286] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[287]) ? $distribution_of_enrolled_oosc_by_class[287] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[288]) ? $distribution_of_enrolled_oosc_by_class[288] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[289]) ? $distribution_of_enrolled_oosc_by_class[289] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[290]) ? $distribution_of_enrolled_oosc_by_class[290] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[291]) ? $distribution_of_enrolled_oosc_by_class[291] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[292]) ? $distribution_of_enrolled_oosc_by_class[292] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[293]) ? $distribution_of_enrolled_oosc_by_class[293] : 0) .','; ?>
                            <?php echo (isset($distribution_of_enrolled_oosc_by_class[339]) ? $distribution_of_enrolled_oosc_by_class[339] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
			
			oosc_by_reasons_options = {

				// Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 115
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
					data: ['Family migrated from \nthe village', 'Family is not interested', 'Available options do not \nsuit to the child', 'Not suitable special \ntraining package', 'Death of the child', 'Error in the survey', 'Any Other']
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
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[294]) ? $distribution_of_not_enrolled_oosc_by_reasons[294] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[295]) ? $distribution_of_not_enrolled_oosc_by_reasons[295] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[296]) ? $distribution_of_not_enrolled_oosc_by_reasons[296] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[297]) ? $distribution_of_not_enrolled_oosc_by_reasons[297] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[298]) ? $distribution_of_not_enrolled_oosc_by_reasons[298] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[299]) ? $distribution_of_not_enrolled_oosc_by_reasons[299] : 0) .','; ?>
                            <?php echo (isset($distribution_of_not_enrolled_oosc_by_reasons[300]) ? $distribution_of_not_enrolled_oosc_by_reasons[300] : 0) .','; ?>
                        ]
                    }
                ]
                
            };
	    
			
            // Apply options
            // ------------------------------
            planned_oosc.setOption(planned_oosc_options);
			//planning_oosc_comparison.setOption(planning_oosc_comparison_options);
			enrolment_oosc_comparison.setOption(enrolment_oosc_comparison_options);
			oosc_by_enrolment.setOption(oosc_by_enrolment_options);
			oosc_by_enrolment_class.setOption(oosc_by_enrolment_class_options);
			oosc_by_reasons.setOption(oosc_by_reasons_options);
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    planned_oosc.resize();
					//planning_oosc_comparison.resize();
					enrolment_oosc_comparison.resize();
					oosc_by_enrolment.resize();
					oosc_by_enrolment_class.resize();
					oosc_by_reasons.resize();
                }, 200);
            }
        }
    );
});
</script>