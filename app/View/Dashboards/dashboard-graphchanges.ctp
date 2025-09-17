<div class="row">
    <div class="col-md-12">
        <h2 class="panel-title text-center">Highlights/Summary</h2><br>
        <form name="summary" id="summary" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'dashboard')); ?>" method="post">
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
    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body bg-blue-400 has-bg-image">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin"><?php echo number_format($tola_surveyed); ?></h3>
                    <span class="text-uppercase text-size-mini">Number of Habitations Surveyed</span>
                </div>

                <div class="media-right media-middle">
                    <i class="icon-cube3 icon-3x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3">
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

    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body bg-success-400 has-bg-image">
            <div class="media no-margin">
                <div class="media-left media-middle">
                    <i class="icon-enter6 icon-3x opacity-75"></i>
                </div>

                <div class="media-body text-right">
                    <h3 class="no-margin"><?php echo number_format($bpl_family_surveyed); ?></h3>
                    <span class="text-uppercase text-size-mini">Total Number of BPL Families</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body bg-indigo-400 has-bg-image">
            <div class="media no-margin">
                <div class="media-left media-middle">
                    <i class="icon-enter3 icon-3x opacity-75"></i>
                </div>

                <div class="media-body text-right">
                    <h3 class="no-margin"><?php echo number_format($migrated_family_surveyed); ?></h3>
                    <span class="text-uppercase text-size-mini">Number of Families Migrated</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6" id="total_children_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Total Children (<?php echo Configure::read('SURVEY_YEAR'); ?>)</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_last_updated; ?></small></em>
            </div>
        </div>
    </div> 
    <div class="col-sm-6" id="number_of_oosc_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Number of OOSC (<?php echo Configure::read('SURVEY_YEAR'); ?>)</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="number_of_oosc"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-flat border-top-success">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6" id="number_of_oosc_religion_placeholder">
                        <div class="panel-heading no-padding-left no-padding-top">
                            <h4 class="panel-title pull left">Number of OOSC - By Religion (<?php echo Configure::read('SURVEY_YEAR'); ?>)</h4>
                            <div class="heading-elements">
                                <ul class="icons-list">
                                    <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_religion', '<?php echo $redirectUrl; ?>', '');"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="chart-container">
                            <div class="chart has-fixed-height has-maximum-width" id="number_of_oosc_religion"></div>
                        </div>
                        <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_religion_last_updated; ?></small></em>
                    </div>
                    <div class="col-md-6" id="number_of_oosc_social_group_placeholder">
                        <div class="panel-heading no-padding-left no-padding-top">
                            <h4 class="panel-title pull left">Number of OOSC - By Social Group (<?php echo Configure::read('SURVEY_YEAR'); ?>)</h4>
                            <div class="heading-elements">
                                <ul class="icons-list">
                                    <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_social_group', '<?php echo $redirectUrl; ?>', '');"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="chart-container">
                            <div class="chart has-fixed-height has-maximum-width" id="number_of_oosc_social_group"></div>
                        </div>
                        <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_social_group_last_updated; ?></small></em>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12" id="number_of_oosc_economic_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Number of OOSC - By Economic Status (<?php echo Configure::read('SURVEY_YEAR'); ?>)</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_economic', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="number_of_oosc_economic"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_economic_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12" id="number_of_oosc_education_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Distribution of OOSC (6-13 Years) - By Education Status</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_education', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="distribution_of_oosc_status"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_education_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12" id="number_of_oosc_education1_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Distribution of OOSC (14-18 Years) - By Education Status</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_education', '<?php echo $redirectUrl; ?>', '1');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="distribution_of_oosc_status1"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_education_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12" id="number_of_oosc_reason_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <h4 class="panel-title pull left">Distribution of OOSC - By Reasons</h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'number_of_oosc_reason', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="distribution_of_oosc_reasons"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $number_of_oosc_reason_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
/* ------------------------------------------------------------------------------
 *
 *  Summary Charts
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
            var total_children = ec.init(document.getElementById('total_children'), limitless);
	    var number_of_oosc = ec.init(document.getElementById('number_of_oosc'), limitless);
	    var number_of_oosc_economic = ec.init(document.getElementById('number_of_oosc_economic'), limitless);
	    var number_of_oosc_social_group = ec.init(document.getElementById('number_of_oosc_social_group'), limitless);
	    var number_of_oosc_religion = ec.init(document.getElementById('number_of_oosc_religion'), limitless);
	    var distribution_of_oosc_status = ec.init(document.getElementById('distribution_of_oosc_status'), limitless);
            var distribution_of_oosc_status1 = ec.init(document.getElementById('distribution_of_oosc_status1'), limitless);
	    var distribution_of_oosc_reasons = ec.init(document.getElementById('distribution_of_oosc_reasons'), limitless);

            total_children_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Boys', 'Girls'],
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
                            type: ['pie', 'funnel']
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
                calculable: false,

                // Add series
                series: [

                    // Inner
                    {
                        name: 'Age-Group',
                        type: 'pie',
                        selectedMode: 'single',
                        radius: [0, '40%'],

                        // for funnel
                        x: '15%',
                        y: '7.5%',
                        width: '40%',
                        height: '85%',
                        funnelAlign: 'right',
                        max: 1548,

                        itemStyle: {
                            normal: {
                                label: {
                                    position: 'inner',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: false
                                }
                            },
                            emphasis: {
                                label: {
                                    show: true,
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($total_children['age_group_35'][0]) ? $total_children['age_group_35'][0] : 0; ?>, name: '3-5 Years'},
                            {value: <?php echo isset($total_children['age_group_613'][0]) ? $total_children['age_group_613'][0] : 0; ?>, name: '6-13 Years'},
                            {value: <?php echo isset($total_children['age_group_1418'][0]) ? $total_children['age_group_1418'][0] : 0; ?>, name: '14-18 Years'}
                        ]
                    },

                    // Outer
                    {
                        name: 'Total Children',
                        type: 'pie',
                        radius: ['60%', '85%'],

                        // for funnel
                        x: '55%',
                        y: '7.5%',
                        width: '35%',
                        height: '85%',
                        funnelAlign: 'left',
                        max: 1048,

			itemStyle: {
                            normal: {
                                label: {
                                    position: 'outer',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($total_children['age_group_35'][1]) ? $total_children['age_group_35'][1] : 0; ?>, name: 'Boys'},
                            //{value: <?php echo isset($total_children['age_group_35'][2]) ? $total_children['age_group_35'][2] : 0; ?>, name: 'Girls'},
                            {value: <?php echo isset($total_children['age_group_613'][1]) ? $total_children['age_group_613'][1] : 0; ?>, name: 'Boys'},
                            {value: <?php echo isset($total_children['age_group_613'][2]) ? $total_children['age_group_613'][2] : 0; ?>, name: 'Girls'},
                            {value: <?php echo isset($total_children['age_group_1418'][1]) ? $total_children['age_group_1418'][1] : 0; ?>, name: 'Boys'},
                            {value: <?php echo isset($total_children['age_group_1418'][2]) ? $total_children['age_group_1418'][2] : 0; ?>, name: 'Girls'},
                        ]
                    }
                ]
            };

	    number_of_oosc_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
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
                            type: ['pie', 'funnel']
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
                calculable: false,

                // Add series
                series: [

                    // Inner
                    {
                        name: 'Age-Group',
                        type: 'pie',
                        selectedMode: 'single',
                        radius: [0, '40%'],

                        // for funnel
                        x: '15%',
                        y: '7.5%',
                        width: '40%',
                        height: '85%',
                        funnelAlign: 'right',
                        max: 1548,

                        itemStyle: {
                            normal: {
                                label: {
                                    position: 'inner',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: false
                                }
                            },
                            emphasis: {
                                label: {
                                    show: true,
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($number_of_oosc['age_group_35'][0]) ? $number_of_oosc['age_group_35'][0] : 0; ?>, name: '3-5 Years'},
                            {value: <?php echo isset($number_of_oosc['age_group_613'][0]) ? $number_of_oosc['age_group_613'][0] : 0; ?>, name: '6-13 Years'},
                            {value: <?php echo isset($number_of_oosc['age_group_1418'][0]) ? $number_of_oosc['age_group_1418'][0] : 0; ?>, name: '14-18 Years'}
                        ]
                    },

                    // Outer
                    {
                        name: 'Total Children',
                        type: 'pie',
                        radius: ['60%', '85%'],

                        // for funnel
                        x: '55%',
                        y: '7.5%',
                        width: '35%',
                        height: '85%',
                        funnelAlign: 'left',
                        max: 1048,

			itemStyle: {
                            normal: {
                                label: {
                                    position: 'outer',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($number_of_oosc['age_group_35'][1]) ? $number_of_oosc['age_group_35'][1] : 0; ?>, name: 'Boys'},
                            //{value: <?php echo isset($number_of_oosc['age_group_35'][2]) ? $number_of_oosc['age_group_35'][2] : 0; ?>, name: 'Girls'},
                            {value: <?php echo isset($number_of_oosc['age_group_613'][1]) ? $number_of_oosc['age_group_613'][1] : 0; ?>, name: 'Boys'},
                            {value: <?php echo isset($number_of_oosc['age_group_613'][2]) ? $number_of_oosc['age_group_613'][2] : 0; ?>, name: 'Girls'},
                            {value: <?php echo isset($number_of_oosc['age_group_1418'][1]) ? $number_of_oosc['age_group_1418'][1] : 0; ?>, name: 'Boys'},
                            {value: <?php echo isset($number_of_oosc['age_group_1418'][2]) ? $number_of_oosc['age_group_1418'][2] : 0; ?>, name: 'Girls'},
                        ]
                    }
                ]
            };

	    number_of_oosc_economic_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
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
                            type: ['pie', 'funnel']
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
                calculable: false,

                // Add series
                series: [

                    // Inner
                    {
                        name: 'Age-Group',
                        type: 'pie',
                        selectedMode: 'single',
                        radius: [0, '40%'],

                        // for funnel
                        x: '15%',
                        y: '7.5%',
                        width: '40%',
                        height: '85%',
                        funnelAlign: 'right',
                        max: 1548,

                        itemStyle: {
                            normal: {
                                label: {
                                    position: 'inner',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: false
                                }
                            },
                            emphasis: {
                                label: {
                                    show: true,
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($number_of_oosc_economic['age_group_35'][0]) ? $number_of_oosc_economic['age_group_35'][0] : 0; ?>, name: '3-5 Years'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_613'][0]) ? $number_of_oosc_economic['age_group_613'][0] : 0; ?>, name: '6-13 Years'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_1418'][0]) ? $number_of_oosc_economic['age_group_1418'][0] : 0; ?>, name: '14-18 Years'}
                        ]
                    },

                    // Outer
                    {
                        name: 'Total Children',
                        type: 'pie',
                        radius: ['60%', '85%'],

                        // for funnel
                        x: '55%',
                        y: '7.5%',
                        width: '35%',
                        height: '85%',
                        funnelAlign: 'left',
                        max: 1048,

			itemStyle: {
                            normal: {
                                label: {
                                    position: 'outer',
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },

                        data: [
                            //{value: <?php echo isset($number_of_oosc_economic['age_group_35'][1]) ? $number_of_oosc_economic['age_group_35'][1] : 0; ?>, name: 'BPL'},
                            //{value: <?php echo isset($number_of_oosc_economic['age_group_35'][2]) ? $number_of_oosc_economic['age_group_35'][2] : 0; ?>, name: 'APL'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_613'][1]) ? $number_of_oosc_economic['age_group_613'][1] : 0; ?>, name: 'BPL'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_613'][2]) ? $number_of_oosc_economic['age_group_613'][2] : 0; ?>, name: 'APL'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_1418'][1]) ? $number_of_oosc_economic['age_group_1418'][1] : 0; ?>, name: 'BPL'},
                            {value: <?php echo isset($number_of_oosc_economic['age_group_1418'][2]) ? $number_of_oosc_economic['age_group_1418'][2] : 0; ?>, name: 'APL'},
                        ]
                    }
                ]
            };

	    number_of_oosc_social_group_options = {

                // Setup grid
                grid: {
                    x: 95,
                    x2: 25,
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
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((100 * params[0].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value)).toFixed(2) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((100 * params[1].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value)).toFixed(2) + '%)<br/>'
			+ params[2].seriesName + ': ' + params[2].value + ' (' + ((100 * params[2].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value)).toFixed(2) + '%)<br/>'
                        + params[3].seriesName + ': ' + params[3].value + ' (' + ((100 * params[3].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value)).toFixed(2) + '%)<br/>'
			+ params[4].seriesName + ': ' + params[4].value + ' (' + ((100 * params[4].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value)).toFixed(2) + '%)<br/>'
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
                    data:['General', 'OBC', 'SC', 'ST', 'Do not know']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'value'
                }],

                // Vertical axis
                yAxis: [{
                    type: 'category',
                    data: ['6-13 Yrs (Boys)', '6-13 Yrs (Girls)', '14-17 Yrs (Boys)', '14-17 Yrs (Girls)']
                }],

                // Add series
                series: [
                    {
                        name: 'General',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#8DB5EF',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#8DB5EF',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_social_group['age_group_613'][15][1]) ? $number_of_oosc_social_group['age_group_613'][15][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_613'][15][2]) ? $number_of_oosc_social_group['age_group_613'][15][2] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][15][1]) ? $number_of_oosc_social_group['age_group_1418'][15][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][15][2]) ? $number_of_oosc_social_group['age_group_1418'][15][2] : 0; ?>]
                    },
                    {
                        name: 'OBC',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#6ec572',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#6ec572',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_social_group['age_group_613'][16][1]) ? $number_of_oosc_social_group['age_group_613'][16][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_613'][16][2]) ? $number_of_oosc_social_group['age_group_613'][16][2] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][16][1]) ? $number_of_oosc_social_group['age_group_1418'][16][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][16][2]) ? $number_of_oosc_social_group['age_group_1418'][16][2] : 0; ?>]
                    },
                    {
                        name: 'SC',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#fdca50',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#fdca50',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_social_group['age_group_613'][17][1]) ? $number_of_oosc_social_group['age_group_613'][17][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_613'][17][2]) ? $number_of_oosc_social_group['age_group_613'][17][2] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][17][1]) ? $number_of_oosc_social_group['age_group_1418'][17][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][17][2]) ? $number_of_oosc_social_group['age_group_1418'][17][2] : 0; ?>]
                    },
                    {
                        name: 'ST',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#57D2D3',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#57D2D3',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_social_group['age_group_613'][18][1]) ? $number_of_oosc_social_group['age_group_613'][18][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_613'][18][2]) ? $number_of_oosc_social_group['age_group_613'][18][2] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][18][1]) ? $number_of_oosc_social_group['age_group_1418'][18][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][18][2]) ? $number_of_oosc_social_group['age_group_1418'][18][2] : 0; ?>]
                    },
                    {
                        name: 'Do not know',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#C4B4E4',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#C4B4E4',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_social_group['age_group_613'][19][1]) ? $number_of_oosc_social_group['age_group_613'][19][1] : ''; ?>, <?php echo isset($number_of_oosc_social_group['age_group_613'][19][2]) ? $number_of_oosc_social_group['age_group_613'][19][2] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][19][1]) ? $number_of_oosc_social_group['age_group_1418'][19][1] : 0; ?>, <?php echo isset($number_of_oosc_social_group['age_group_1418'][19][2]) ? $number_of_oosc_social_group['age_group_1418'][19][2] : 0; ?>]
                    }
                ]
            };

	    number_of_oosc_religion_options = {

                // Setup grid
                grid: {
                    x: 95,
                    x2: 25,
                    y: 65,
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
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((100 * params[0].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((100 * params[1].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
			+ params[2].seriesName + ': ' + params[2].value + ' (' + ((100 * params[2].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
			+ params[3].seriesName + ': ' + params[3].value + ' (' + ((100 * params[3].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
                        + params[4].seriesName + ': ' + params[4].value + ' (' + ((100 * params[4].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
                        + params[5].seriesName + ': ' + params[5].value + ' (' + ((100 * params[5].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
			+ params[6].seriesName + ': ' + params[6].value + ' (' + ((100 * params[6].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
			+ params[7].seriesName + ': ' + params[7].value + ' (' + ((100 * params[7].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
                        + params[8].seriesName + ': ' + params[8].value + ' (' + ((100 * params[8].value) / (params[0].value + params[1].value + params[2].value + params[3].value + params[4].value + params[5].value + params[6].value + params[7].value + params[8].value)).toFixed(2) + '%)<br/>'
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
                    data:['Hindu','Islam','Christian', 'Sikh', 'Jain', 'Buddhism', 'Zoroastrianism', 'Others', 'Do not know']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'value',
                }],

                // Vertical axis
                yAxis: [{
                    type: 'category',
                    data: ['6-13 Yrs (Boys)', '6-13 Yrs (Girls)', '14-17 Yrs (Boys)', '14-17 Yrs (Girls)']
                }],

                // Add series
                series: [
                    {
                        name: 'Hindu',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#42A5F5',
                                label: {
                                    show: true,
                                    position: 'insideRight',
                                },
                            },
                            emphasis: {
                                color: '#42A5F5',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][6][1]) ? $number_of_oosc_religion['age_group_613'][6][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][6][2]) ? $number_of_oosc_religion['age_group_613'][6][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][6][1]) ? $number_of_oosc_religion['age_group_1418'][6][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][6][2]) ? $number_of_oosc_religion['age_group_1418'][6][2] : 0; ?>]
                    },
                    {
                        name: 'Islam',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#F7573E',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#F7573E',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][7][1]) ? $number_of_oosc_religion['age_group_613'][7][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][7][2]) ? $number_of_oosc_religion['age_group_613'][7][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][7][1]) ? $number_of_oosc_religion['age_group_1418'][7][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][7][2]) ? $number_of_oosc_religion['age_group_1418'][7][2] : 0; ?>]
                    },
                    {
                        name: 'Christian',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#66bb6a',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#66bb6a',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][8][1]) ? $number_of_oosc_religion['age_group_613'][8][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][8][2]) ? $number_of_oosc_religion['age_group_613'][8][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][8][1]) ? $number_of_oosc_religion['age_group_1418'][8][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][8][2]) ? $number_of_oosc_religion['age_group_1418'][8][2] : 0; ?>]
                    },
		    {
                        name: 'Sikh',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#ef5350',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#ef5350',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][9][1]) ? $number_of_oosc_religion['age_group_613'][9][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][9][2]) ? $number_of_oosc_religion['age_group_613'][9][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][9][1]) ? $number_of_oosc_religion['age_group_1418'][9][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][9][2]) ? $number_of_oosc_religion['age_group_1418'][9][2] : 0; ?>]
                    },
                    {
                        name: 'Jain',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#C4B4E4',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#C4B4E4',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][10][1]) ? $number_of_oosc_religion['age_group_613'][10][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][10][2]) ? $number_of_oosc_religion['age_group_613'][10][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][10][1]) ? $number_of_oosc_religion['age_group_1418'][10][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][10][2]) ? $number_of_oosc_religion['age_group_1418'][10][2] : 0; ?>]
                    },
                    {
                        name: 'Buddhism',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#57D2D3',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#57D2D3',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][11][1]) ? $number_of_oosc_religion['age_group_613'][11][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][11][2]) ? $number_of_oosc_religion['age_group_613'][11][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][11][1]) ? $number_of_oosc_religion['age_group_1418'][11][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][11][2]) ? $number_of_oosc_religion['age_group_1418'][11][2] : 0; ?>]
                    },
                    {
                        name: 'Zoroastrianism',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#FFC799',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#FFC799',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][12][1]) ? $number_of_oosc_religion['age_group_613'][12][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][12][2]) ? $number_of_oosc_religion['age_group_613'][12][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][12][1]) ? $number_of_oosc_religion['age_group_1418'][12][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][12][2]) ? $number_of_oosc_religion['age_group_1418'][12][2] : 0; ?>]
                    },
                    {
                        name: 'Others',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#EAD83D',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#EAD83D',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][13][1]) ? $number_of_oosc_religion['age_group_613'][13][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][13][2]) ? $number_of_oosc_religion['age_group_613'][13][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][13][1]) ? $number_of_oosc_religion['age_group_1418'][13][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][13][2]) ? $number_of_oosc_religion['age_group_1418'][13][2] : 0; ?>]
                    },
                    {
                        name: 'Do not know',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#97B552',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#97B552',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_religion['age_group_613'][14][1]) ? $number_of_oosc_religion['age_group_613'][14][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_613'][14][2]) ? $number_of_oosc_religion['age_group_613'][14][2] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][14][1]) ? $number_of_oosc_religion['age_group_1418'][14][1] : 0; ?>, <?php echo isset($number_of_oosc_religion['age_group_1418'][14][2]) ? $number_of_oosc_religion['age_group_1418'][14][2] : 0; ?>]
                    }
                ]
            };

	    distribution_of_oosc_status_options = {
                
                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c}%"
                },

                // Display toolbox
                toolbox: {
                    show: true,
                    orient: 'horizontal',
                    y: 0,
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
                                pie: {
                                    radius: '75%',
                                    center: ['70%', '55%']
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

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['1-Currently Enrolled in AWC', '2-Currently Enrolled in pre-primary class in formal school', '3-Currently Enrolled in school and attending', '4-Currently Enrolled in school but not attending in last 30 days', '5-Dropped out of school during last academic school year or before', '6-Never enrolled']
                },

                // Enable drag recalculate
                calculable: true,

                // Add series
                series: [
                    {
                        name: 'Distribution of OOSC (6-13 Years) - By Education Status',
                        type: 'funnel',
                        funnelAlign: 'right',
                        x: '45%',
                        x2: '20%',
                        y: '10.5%',
                        sort: 'ascending',
                        height: '80%',
                        itemStyle: {
                            normal: {
                                label: {
                                    position: 'right'
                                }
                            }
                        },
                        data: [
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][45][0]) ? $number_of_oosc_education['age_group_35'][45][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_35'][45][1]) ? $number_of_oosc_education['age_group_35'][45][1] : ''; ?>'},
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][46][0]) ? $number_of_oosc_education['age_group_35'][46][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_35'][46][1]) ? $number_of_oosc_education['age_group_35'][46][1] : ''; ?>'},
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][47][0]) ? $number_of_oosc_education['age_group_35'][47][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_35'][47][1]) ? $number_of_oosc_education['age_group_35'][47][1] : ''; ?>'},
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][48][0]) ? $number_of_oosc_education['age_group_35'][48][0] : 0; ?>, name: '4-Currently Enrolled in school but not attending in last 30 days'},
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][49][0]) ? $number_of_oosc_education['age_group_35'][49][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_35'][49][1]) ? $number_of_oosc_education['age_group_35'][49][1] : ''; ?>'},
                            //{value: <?php echo isset($number_of_oosc_education['age_group_35'][50][0]) ? $number_of_oosc_education['age_group_35'][50][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_35'][50][1]) ? $number_of_oosc_education['age_group_35'][50][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][45][0]) ? $number_of_oosc_education['age_group_613'][45][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_613'][45][1]) ? $number_of_oosc_education['age_group_613'][45][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][46][0]) ? $number_of_oosc_education['age_group_613'][46][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_613'][46][1]) ? $number_of_oosc_education['age_group_613'][46][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][47][0]) ? $number_of_oosc_education['age_group_613'][47][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_613'][47][1]) ? $number_of_oosc_education['age_group_613'][47][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][48][0]) ? $number_of_oosc_education['age_group_613'][48][0] : 0; ?>, name: '4-Currently Enrolled in school but not attending in last 30 days'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][49][0]) ? $number_of_oosc_education['age_group_613'][49][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_613'][49][1]) ? $number_of_oosc_education['age_group_613'][49][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_613'][50][0]) ? $number_of_oosc_education['age_group_613'][50][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_613'][50][1]) ? $number_of_oosc_education['age_group_613'][50][1] : ''; ?>'}
                        ]
                    }
                ]
            };
            
            distribution_of_oosc_status1_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c}%"
                },

                // Display toolbox
                toolbox: {
                    show: true,
                    orient: 'horizontal',
                    y: 0,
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
                                pie: {
                                    radius: '75%',
                                    center: ['70%', '55%']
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

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['1-Currently Enrolled in AWC', '2-Currently Enrolled in pre-primary class in formal school', '3-Currently Enrolled in school and attending', '4-Currently Enrolled in school but not attending in last 30 days', '5-Dropped out of school during last academic school year or before', '6-Never enrolled']
                },

                // Enable drag recalculate
                calculable: true,

                // Add series
                series: [
                    {
                        name: 'Distribution of OOSC (6-13 Years) - By Education Status',
                        type: 'funnel',
                        funnelAlign: 'right',
                        x: '45%',
                        x2: '20%',
                        y: '10.5%',
                        sort: 'ascending',
                        height: '80%',
                        itemStyle: {
                            normal: {
                                label: {
                                    position: 'right'
                                }
                            }
                        },
                        data: [
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][45][0]) ? $number_of_oosc_education['age_group_1418'][45][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_1418'][45][1]) ? $number_of_oosc_education['age_group_1418'][45][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][46][0]) ? $number_of_oosc_education['age_group_1418'][46][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_1418'][46][1]) ? $number_of_oosc_education['age_group_1418'][46][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][47][0]) ? $number_of_oosc_education['age_group_1418'][47][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_1418'][47][1]) ? $number_of_oosc_education['age_group_1418'][47][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][48][0]) ? $number_of_oosc_education['age_group_1418'][48][0] : 0; ?>, name: '4-Currently Enrolled in school but not attending in last 30 days'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][49][0]) ? $number_of_oosc_education['age_group_1418'][49][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_1418'][49][1]) ? $number_of_oosc_education['age_group_1418'][49][1] : ''; ?>'},
                            {value: <?php echo isset($number_of_oosc_education['age_group_1418'][50][0]) ? $number_of_oosc_education['age_group_1418'][50][0] : 0; ?>, name: '<?php echo isset($number_of_oosc_education['age_group_1418'][50][1]) ? $number_of_oosc_education['age_group_1418'][50][1] : ''; ?>'},
                        ]
                    }
                ]
            };

	    distribution_of_oosc_reasons_options = {

                // Setup grid
                grid: {
                    x: 95,
                    x2: 25,
                    y: 35,
                    y2: 185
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
                    data:['6-13 Years','14-17 Years']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
		    type: 'category',
		    axisLabel: {
			rotate: 25
		    },
                    data: ['Engaged in household chores', 'Engaged in taking care of siblings', 'Engaged in agriculture related family work to support family', 'Engaged in non-agriculture related family work to support family', 'Engaged in paid agricultural labour work to support family', 'Engaged in paid brick clin /Mining work to support family', 'Engaged in paid work in shop/hotel to support family', 'Engaged in paid manufacturing related work (Factory) to support family', 'Engaged in others paid  work not specify above', 'Caring for ill family member; death of a parent/family member']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: '6-13 Years',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#42A5F5',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#42A5F5',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_reason['age_group_613'][58][0]) ? $number_of_oosc_reason['age_group_613'][58][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][59][0]) ? $number_of_oosc_reason['age_group_613'][59][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][60][0]) ? $number_of_oosc_reason['age_group_613'][60][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][61][0]) ? $number_of_oosc_reason['age_group_613'][61][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][62][0]) ? $number_of_oosc_reason['age_group_613'][62][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][63][0]) ? $number_of_oosc_reason['age_group_613'][63][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][64][0]) ? $number_of_oosc_reason['age_group_613'][64][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][65][0]) ? $number_of_oosc_reason['age_group_613'][65][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][66][0]) ? $number_of_oosc_reason['age_group_613'][66][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_613'][67][0]) ? $number_of_oosc_reason['age_group_613'][67][0] : 0; ?>]
                    },
                    {
                        name: '14-17 Years',
                        type: 'bar',
                        stack: 'Total',
                        itemStyle: {
                            normal: {
                                color: '#ef5350',
                                label: {
                                    show: true,
                                    position: 'insideRight'
                                }
                            },
                            emphasis: {
                                color: '#ef5350',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[<?php echo isset($number_of_oosc_reason['age_group_1418'][58][0]) ? $number_of_oosc_reason['age_group_1418'][58][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][59][0]) ? $number_of_oosc_reason['age_group_1418'][59][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][60][0]) ? $number_of_oosc_reason['age_group_1418'][60][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][61][0]) ? $number_of_oosc_reason['age_group_1418'][61][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][62][0]) ? $number_of_oosc_reason['age_group_1418'][62][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][63][0]) ? $number_of_oosc_reason['age_group_1418'][63][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][64][0]) ? $number_of_oosc_reason['age_group_1418'][64][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][65][0]) ? $number_of_oosc_reason['age_group_1418'][65][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][66][0]) ? $number_of_oosc_reason['age_group_1418'][66][0] : 0; ?>, <?php echo isset($number_of_oosc_reason['age_group_1418'][67][0]) ? $number_of_oosc_reason['age_group_1418'][67][0] : 0; ?>]
                    }
                ]
            };

            // Apply options
            // ------------------------------
            total_children.setOption(total_children_options);
	    number_of_oosc.setOption(number_of_oosc_options);
	    number_of_oosc_economic.setOption(number_of_oosc_economic_options);
            number_of_oosc_social_group.setOption(number_of_oosc_social_group_options);
	    number_of_oosc_religion.setOption(number_of_oosc_religion_options);
	    distribution_of_oosc_status.setOption(distribution_of_oosc_status_options);
	    distribution_of_oosc_status1.setOption(distribution_of_oosc_status1_options);
	    distribution_of_oosc_reasons.setOption(distribution_of_oosc_reasons_options);
	                
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    total_children.resize();
                    number_of_oosc.resize();
		    number_of_oosc_economic.resize();
                    number_of_oosc_social_group.resize();
                    number_of_oosc_religion.resize();
		    distribution_of_oosc_status.resize();
		    distribution_of_oosc_status1.resize();
		    distribution_of_oosc_reasons.resize();
                }, 200);
            }
        }
    );
});

</script>