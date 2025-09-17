<div class="row">
    <div class="col-md-12">
        <h2 class="panel-title text-center">Families</h2><br>
        <form name="summary" id="summary" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'familyDashboard')); ?>" method="post">
        <div class="row">
            <div class="col-md-5">
                <?php
                // District
                $district_options = array('0'=>'All Districts');
                if (isset($district_options)) {
                    foreach ($district_details as $district) {
                        $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                    }
                }
                echo $this->Form->input('district', array(
                        'options' => $district_options,
                        'class'=>'form-control select',
                        'id' => 'district',
                        'label' => false,
                        'div' => array('class' => 'form-group'),
                        'value' => isset($dashboard_search_details['summary']['district']) ? $dashboard_search_details['summary']['district'] : 0,
                        'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
                    )
                );
                ?>
            </div>
            <div class="col-md-5">
                <?php
                // Block
                $block_options = array('0'=>'All Zones');
                if (isset($block_details)) {
                    foreach ($block_details as $block) {
                        $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class'=>'form-control select',
                        'id' => 'block',
                        'label' => false,
                        'div' => array('class' => 'form-group'),
                        'value' => isset($dashboard_search_details['summary']['block']) ? $dashboard_search_details['summary']['block'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'submit','class'=>'btn btn-primary','name' =>"reset",'value' =>'1'));
                echo $this->Form->button('Filter', array('type' => 'submit','class'=>'btn btn-success ml-10','name' =>"filter",'value' => '1'));
                ?>
            </div>
            <!--<div class="col-md-2">
                <button class="btn btn-primary pull-left mr-20">Reset</button>
                <button class="btn btn-success pull-left">Filter</button>
            </div>-->
        </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-sm-6">
        <div class="panel panel-body bg-blue-400 has-bg-image">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin"><?php echo number_format($tola_surveyed) . ' ' . $tola_percentage; ?></h3>
                    <span class="text-uppercase text-size-mini">Number of Habitations Surveyed</span>
                </div>

                <div class="media-right media-middle">
                    <i class="icon-cube3 icon-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 ">
        <div class="panel panel-body bg-danger-400 has-bg-image">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin"><?php echo number_format($family_surveyed); ?></h3>
                    <span class="text-uppercase text-size-mini">Number of Families Surveyed</span>
                </div>

                <div class="media-right media-middle">
                    <i class="icon-users icon-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6" id="gender_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_household_count = 0;
                //Total Household
                if (isset($gender_of_household[0])) {
                    $total_household_count += $gender_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Gender of Head of Household &rAarr; <?php echo $total_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'gender_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="gender_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $gender_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
    <div class="col-md-6" id="social_group_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_social_household_count = 0;
                //Total Household
                if (isset($social_group_of_household[0])) {
                    $total_social_household_count += $social_group_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Social Group of Head of Household &rAarr; <?php echo $total_social_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'social_group_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="social_group_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $social_group_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6" id="marital_status_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_marital_household_count = 0;
                //Total Household
                if (isset($marital_status_of_household[0])) {
                    $total_marital_household_count += $marital_status_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Marital Status of Head of Household &rAarr; <?php echo $total_marital_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'marital_status_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="marital_status_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $marital_status_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
    <div class="col-md-6" id="religion_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_religion_household_count = 0;
                //Total Household
                if (isset($religion_of_household[0])) {
                    $total_religion_household_count += $religion_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Religion of Head of Household &rAarr; <?php echo $total_religion_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'religion_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="religion_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $religion_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12" id="main_occupation_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_main_occupation_household_count = 0;
                //Total Household
                if (isset($main_occupation_of_household[0])) {
                    $total_main_occupation_household_count += $main_occupation_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Main Occupation of Head of Household &rAarr; <?php echo $total_main_occupation_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'main_occupation_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="main_occupation_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $main_occupation_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6" id="economic_status_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_economic_household_count = 0;
                //Total Household
                if (isset($economic_status_of_household[0])) {
                    $total_economic_household_count += $economic_status_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Economic Status of Head of Household &rAarr; <?php echo $total_economic_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'economic_status_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="economic_status_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $economic_status_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
    <div class="col-md-6" id="where_migration_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_migrated_household_count = 0;
                //Total Household
                if (isset($where_migrated_of_household[0])) {
                    $total_migrated_household_count += $where_migrated_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Migration Status of Head of Household &rAarr; <?php echo $total_migrated_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'where_migration_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="where_migration_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $where_migrated_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6" id="who_migration_of_head_household_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_who_migrated_household_count = 0;
                //Total Household
                if (isset($who_migrated_of_household[0])) {
                    $total_who_migrated_household_count += $who_migrated_of_household[0];
                }
                ?>
                <h4 class="panel-title pull left">Migration Status of Head of Household &rAarr; <?php echo $total_who_migrated_household_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'who_migration_of_household', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="who_migration_of_head_household"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $who_migrated_of_household_last_updated; ?></small></em>
            </div>
        </div>
    </div>
    <div class="col-md-6" id="total_family_members_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_children_count = 0;
                //Add 6-13 age group children
                if (isset($total_children['age_group_613'][0])) {
                    $total_children_count += $total_children['age_group_613'][0];
                }
                //Add 14-18 age group children
                if (isset($total_children['age_group_1418'][0])) {
                    $total_children_count += $total_children['age_group_1418'][0];
                }
                ?>
                <h4 class="panel-title pull left">Total Number of Family Members &rAarr; <?php echo $total_children_count; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_family_members', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_family_members"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
/* ------------------------------------------------------------------------------
 *
 *  Families Charts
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
            var gender_of_head_household = ec.init(document.getElementById('gender_of_head_household'), limitless);
 	    var marital_status_of_head_household = ec.init(document.getElementById('marital_status_of_head_household'), limitless);
	    var main_occupation_of_head_household = ec.init(document.getElementById('main_occupation_of_head_household'), limitless);
	    var social_group_of_head_household = ec.init(document.getElementById('social_group_of_head_household'), limitless);
	    var religion_of_head_household = ec.init(document.getElementById('religion_of_head_household'), limitless);
	    var economic_status_of_head_household = ec.init(document.getElementById('economic_status_of_head_household'), limitless);
	    var where_migration_of_head_household = ec.init(document.getElementById('where_migration_of_head_household'), limitless);
	    var who_migration_of_head_household = ec.init(document.getElementById('who_migration_of_head_household'), limitless);
	    var total_family_members = ec.init(document.getElementById('total_family_members'), limitless);
	    

	    gender_of_head_household_options = {

                // Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 25
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
		    data: [
                        <?php if (isset($gender_of_household['1'])) { ?> 'Male', <?php } ?>  
                        <?php if (isset($gender_of_household['2'])) { ?> 'Female', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#2EC7C9',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#2EC7C9',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($gender_of_household['1'])) { echo (isset($gender_of_household[1]) ? $gender_of_household[1] : 0) .','; } ?>
                            <?php if (isset($gender_of_household['2'])) { echo (isset($gender_of_household[2]) ? $gender_of_household[2] : 0) .','; } ?>
                        ]
                    }
                ]
            };

	    marital_status_of_head_household_options = {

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
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
                    axisLabel: {
			rotate: 25
		    },
		    data: [
                        <?php if (isset($marital_status_of_household[1])) { ?> 'Never Married', <?php } ?>  
                        <?php if (isset($marital_status_of_household[2])) { ?> 'Currently Married', <?php } ?>  
                        <?php if (isset($marital_status_of_household[3])) { ?> 'Widowed', <?php } ?>  
                        <?php if (isset($marital_status_of_household[4])) { ?> 'Separated', <?php } ?>  
                        <?php if (isset($marital_status_of_household[5])) { ?> 'Divorced', <?php } ?>  
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#FFB980',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#FFB980',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($marital_status_of_household[1])) { echo (isset($marital_status_of_household[1][0]) ? $marital_status_of_household[1][0] : 0) .','; } ?> 
                            <?php if (isset($marital_status_of_household[2])) { echo (isset($marital_status_of_household[2][0]) ? $marital_status_of_household[2][0] : 0) .','; } ?> 
                            <?php if (isset($marital_status_of_household[3])) { echo (isset($marital_status_of_household[3][0]) ? $marital_status_of_household[3][0] : 0) .','; } ?> 
                            <?php if (isset($marital_status_of_household[4])) { echo (isset($marital_status_of_household[4][0]) ? $marital_status_of_household[4][0] : 0) .','; } ?> 
                            <?php if (isset($marital_status_of_household[5])) { echo (isset($marital_status_of_household[5][0]) ? $marital_status_of_household[5][0] : 0) .','; } ?> 
                        ]
                    }
                ]
            };

	    main_occupation_of_head_household_options = {

		// Setup grid
                grid: {
                    x: 95,
                    x2: 25,
                    y: 35,
                    y2: 95
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
			rotate: 25
		    },
                    data: [
                        <?php if (isset($main_occupation_of_household[20])) { ?> 'Cultivator', <?php } ?>
                        <?php if (isset($main_occupation_of_household[21])) { ?> 'Animal Husbandry/Fishery', <?php } ?>
                        <?php if (isset($main_occupation_of_household[22])) { ?> 'Agriculture Wage Labour', <?php } ?>
                        <?php if (isset($main_occupation_of_household[23])) { ?> 'Non-Agriculture Wage Labour', <?php } ?>
                        <?php if (isset($main_occupation_of_household[24])) { ?> 'Self-Employed', <?php } ?>
                        <?php if (isset($main_occupation_of_household[25])) { ?> 'Regular Wage/Salary', <?php } ?>
                        <?php if (isset($main_occupation_of_household[26])) { ?> 'Others', <?php } ?>
                    ]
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
                                color: '#D87A80',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#D87A80',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($main_occupation_of_household[20])) { echo (isset($main_occupation_of_household[20][0]) ? $main_occupation_of_household[20][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[21])) { echo (isset($main_occupation_of_household[21][0]) ? $main_occupation_of_household[21][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[22])) { echo (isset($main_occupation_of_household[22][0]) ? $main_occupation_of_household[22][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[23])) { echo (isset($main_occupation_of_household[23][0]) ? $main_occupation_of_household[23][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[24])) { echo (isset($main_occupation_of_household[24][0]) ? $main_occupation_of_household[24][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[25])) { echo (isset($main_occupation_of_household[25][0]) ? $main_occupation_of_household[25][0] : 0) .','; } ?> 
                            <?php if (isset($main_occupation_of_household[26])) { echo (isset($main_occupation_of_household[26][0]) ? $main_occupation_of_household[26][0] : 0) .','; } ?> 
                        ]
                    }
                ]
                
            };

	    social_group_of_head_household_options = {

                // Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 45
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
		    data: [
                        <?php if (isset($social_group_of_household[15])) { ?> 'General', <?php } ?>
                        <?php if (isset($social_group_of_household[16])) { ?> 'SC', <?php } ?>
                        <?php if (isset($social_group_of_household[17])) { ?> 'ST', <?php } ?>
                        <?php if (isset($social_group_of_household[18])) { ?> 'OBC', <?php } ?>
                        <?php if (isset($social_group_of_household[19])) { ?> 'Do not know', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#B6A2DE',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#B6A2DE',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($social_group_of_household[15])) { echo (isset($social_group_of_household[15][0]) ? $social_group_of_household[15][0] : 0) .','; } ?> 
                            <?php if (isset($social_group_of_household[16])) { echo (isset($social_group_of_household[16][0]) ? $social_group_of_household[16][0] : 0) .','; } ?> 
                            <?php if (isset($social_group_of_household[17])) { echo (isset($social_group_of_household[17][0]) ? $social_group_of_household[17][0] : 0) .','; } ?> 
                            <?php if (isset($social_group_of_household[18])) { echo (isset($social_group_of_household[18][0]) ? $social_group_of_household[18][0] : 0) .','; } ?> 
                            <?php if (isset($social_group_of_household[19])) { echo (isset($social_group_of_household[19][0]) ? $social_group_of_household[19][0] : 0) .','; } ?> 
                        ]
                    }
                ]
            };

	    religion_of_head_household_options = {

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
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
                    axisLabel: {
			rotate: 25
		    },
		    data: [
                        <?php if (isset($religion_of_household[6])) { ?> 'Hindu', <?php } ?>
                        <?php if (isset($religion_of_household[7])) { ?> 'Islam', <?php } ?>
                        <?php if (isset($religion_of_household[8])) { ?> 'Christian', <?php } ?>
                        <?php if (isset($religion_of_household[9])) { ?> 'Sikh', <?php } ?>
                        <?php if (isset($religion_of_household[10])) { ?> 'Jain', <?php } ?>
                        <?php if (isset($religion_of_household[11])) { ?> 'Buddhism', <?php } ?>
                        <?php if (isset($religion_of_household[12])) { ?> 'Zoroastrianism', <?php } ?>
                        <?php if (isset($religion_of_household[13])) { ?> 'Others', <?php } ?>
                        <?php if (isset($religion_of_household[14])) { ?> 'Unknown', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#42A5F5',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#42A5F5',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($religion_of_household[6])) { echo (isset($religion_of_household[6][0]) ? $religion_of_household[6][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[7])) { echo (isset($religion_of_household[7][0]) ? $religion_of_household[7][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[8])) { echo (isset($religion_of_household[8][0]) ? $religion_of_household[8][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[9])) { echo (isset($religion_of_household[9][0]) ? $religion_of_household[9][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[10])) { echo (isset($religion_of_household[10][0]) ? $religion_of_household[10][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[11])) { echo (isset($religion_of_household[11][0]) ? $religion_of_household[11][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[12])) { echo (isset($religion_of_household[12][0]) ? $religion_of_household[12][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[13])) { echo (isset($religion_of_household[13][0]) ? $religion_of_household[13][0] : 0) .','; } ?> 
                            <?php if (isset($religion_of_household[14])) { echo (isset($religion_of_household[14][0]) ? $religion_of_household[14][0] : 0) .','; } ?> 
                        ]
                    }
                ]
            };

	    economic_status_of_head_household_options = {

                // Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 45
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
		    data: [
                        <?php if (isset($economic_status_of_household[1])) { ?> 'BPL', <?php } ?>
                        <?php if (isset($economic_status_of_household[2])) { ?> 'APL', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#FFB980',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#FFB980',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($economic_status_of_household[1])) { echo (isset($economic_status_of_household[1]) ? $economic_status_of_household[1] : 0) .','; } ?> 
                            <?php if (isset($economic_status_of_household[2])) { echo (isset($economic_status_of_household[2]) ? $economic_status_of_household[2] : 0) .','; } ?> 
                        ]
                    }
                ]
            };

	    where_migration_of_head_household_options = {

                // Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 45
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
		    data: [
                        <?php if (isset($where_migrated_of_household[27])) { ?> 'Within District', <?php } ?>
                        <?php if (isset($where_migrated_of_household[28])) { ?> 'Outside the district\nwithin the state', <?php } ?>
                        <?php if (isset($where_migrated_of_household[29])) { ?> 'Outside the\nstate', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#2EC7C9',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#2EC7C9',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($where_migrated_of_household[27])) { echo (isset($where_migrated_of_household[27][0]) ? $where_migrated_of_household[27][0] : 0) .','; } ?> 
                            <?php if (isset($where_migrated_of_household[28])) { echo (isset($where_migrated_of_household[28][0]) ? $where_migrated_of_household[28][0] : 0) .','; } ?> 
                            <?php if (isset($where_migrated_of_household[29])) { echo (isset($where_migrated_of_household[29][0]) ? $where_migrated_of_household[29][0] : 0) .','; } ?> 
                        ]
                    }
                ]
            };


	    who_migration_of_head_household_options = {

                // Setup grid
                grid: {
                    x: 50,
                    x2: 40,
                    y: 35,
                    y2: 70
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        return params[0].name + '<br/>'
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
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
                    data:['Total Household']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
                    axisLabel: {
			rotate: 25
		    },
		    data: [
                        <?php if (isset($who_migrated_of_household[30])) { ?> 'Only Adult\nMales', <?php } ?>
                        <?php if (isset($who_migrated_of_household[31])) { ?> 'Only Adult\nFemales', <?php } ?>
                        <?php if (isset($who_migrated_of_household[32])) { ?> 'Only Adult Male\nand Female Both', <?php } ?>
                        <?php if (isset($who_migrated_of_household[33])) { ?> 'Women and\nChildren', <?php } ?>
                        <?php if (isset($who_migrated_of_household[34])) { ?> 'Only Children', <?php } ?>
                        <?php if (isset($who_migrated_of_household[35])) { ?> 'Whole Family', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Total Household',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#42A5F5',
                                label: {
                                    show: true,
                                    position: 'top'
                                }
                            },
                            emphasis: {
                                color: '#42A5F5',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[
                            <?php if (isset($who_migrated_of_household[30])) { echo (isset($who_migrated_of_household[30][0]) ? $who_migrated_of_household[30][0] : 0) .','; } ?> 
                            <?php if (isset($who_migrated_of_household[31])) { echo (isset($who_migrated_of_household[31][0]) ? $who_migrated_of_household[31][0] : 0) .','; } ?> 
                            <?php if (isset($who_migrated_of_household[32])) { echo (isset($who_migrated_of_household[32][0]) ? $who_migrated_of_household[32][0] : 0) .','; } ?> 
                            <?php if (isset($who_migrated_of_household[33])) { echo (isset($who_migrated_of_household[33][0]) ? $who_migrated_of_household[33][0] : 0) .','; } ?> 
                            <?php if (isset($who_migrated_of_household[34])) { echo (isset($who_migrated_of_household[34][0]) ? $who_migrated_of_household[34][0] : 0) .','; } ?> 
                            <?php if (isset($who_migrated_of_household[35])) { echo (isset($who_migrated_of_household[35][0]) ? $who_migrated_of_household[35][0] : 0) .','; } ?>
                        ]
                    }
                ]
            };

	    total_family_members_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 40,
                    y: 35,
                    y2: 25
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value + params[2].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[2].seriesName + ': ' + params[2].value + ' (' + ((params[2].value === 0) ? '0.00' : ((100 * params[2].value) / (params[2].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['3-5 Years', '6-13 Years', '14-18 Years']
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

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    data: [
                        <?php if (isset($total_children['age_group_35'][1]) || isset($total_children['age_group_613'][1]) || isset($total_children['age_group_1418'][1])) { ?> 'Boys', <?php } ?> 
                        <?php if (isset($total_children['age_group_35'][2]) || isset($total_children['age_group_613'][2]) || isset($total_children['age_group_1418'][2])) { ?> 'Girls', <?php } ?>
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: '3-5 Years',
                        type: 'bar',
                        data: [
                            <?php if (isset($total_children['age_group_35'][1]) || isset($total_children['age_group_613'][1]) || isset($total_children['age_group_1418'][1])) { echo (isset($total_children['age_group_35'][1]) ? $total_children['age_group_35'][1] : 0) .','; } ?> 
                            <?php if (isset($total_children['age_group_35'][2]) || isset($total_children['age_group_613'][2]) || isset($total_children['age_group_1418'][2])) { echo (isset($total_children['age_group_35'][2]) ? $total_children['age_group_35'][2] : 0) .','; } ?> 
                        ],
                        itemStyle: {
                            normal: {
                                label: {
                                    show: true,
                                    textStyle: {
                                        fontWeight: 500
                                    }
                                }
                            }
                        }
                    },
                    {
                        name: '6-13 Years',
                        type: 'bar',
                        data: [
                            <?php if (isset($total_children['age_group_35'][1]) || isset($total_children['age_group_613'][1]) || isset($total_children['age_group_1418'][1])) { echo (isset($total_children['age_group_613'][1]) ? $total_children['age_group_613'][1] : 0) .','; } ?> 
                            <?php if (isset($total_children['age_group_35'][2]) || isset($total_children['age_group_613'][2]) || isset($total_children['age_group_1418'][2])) { echo (isset($total_children['age_group_613'][2]) ? $total_children['age_group_613'][2] : 0) .','; } ?> 
                        ],
                        itemStyle: {
                            normal: {
                                label: {
                                    show: true,
                                    textStyle: {
                                        fontWeight: 500
                                    }
                                }
                            }
                        }
                    },
                    {
                        name: '14-18 Years',
                        type: 'bar',
                        data: [
                            <?php if (isset($total_children['age_group_35'][1]) || isset($total_children['age_group_613'][1]) || isset($total_children['age_group_1418'][1])) { echo (isset($total_children['age_group_1418'][1]) ? $total_children['age_group_1418'][1] : 0) .','; } ?> 
                            <?php if (isset($total_children['age_group_35'][2]) || isset($total_children['age_group_613'][2]) || isset($total_children['age_group_1418'][2])) { echo (isset($total_children['age_group_1418'][2]) ? $total_children['age_group_1418'][2] : 0) .','; } ?> 
                        ],
                        itemStyle: {
                            normal: {
                                label: {
                                    show: true,
                                    textStyle: {
                                        fontWeight: 500
                                    }
                                }
                            }
                        }
                    }
                ]
            };

            // Apply options
            // ------------------------------
            gender_of_head_household.setOption(gender_of_head_household_options);
	    marital_status_of_head_household.setOption(marital_status_of_head_household_options);
	    main_occupation_of_head_household.setOption(main_occupation_of_head_household_options);
	    social_group_of_head_household.setOption(social_group_of_head_household_options);
	    religion_of_head_household.setOption(religion_of_head_household_options);
	    economic_status_of_head_household.setOption(economic_status_of_head_household_options);
	    where_migration_of_head_household.setOption(where_migration_of_head_household_options);
	    who_migration_of_head_household.setOption(who_migration_of_head_household_options);
	    total_family_members.setOption(total_family_members_options);
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    gender_of_head_household.resize();
		    marital_status_of_head_household.resize();
		    main_occupation_of_head_household.resize();
		    social_group_of_head_household.resize();
		    religion_of_head_household.resize();
		    economic_status_of_head_household.resize();
		    where_migration_of_head_household.resize();
		    who_migration_of_head_household.resize();
		    total_family_members.resize();
                }, 200);
            }
        }
    );
});

</script>