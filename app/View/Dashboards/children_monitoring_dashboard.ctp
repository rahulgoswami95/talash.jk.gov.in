<div class="row">
    <div class="col-md-12">        
        <form name="summary" id="summary" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'childrenMonitoringDashboard')); ?>" method="post">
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
                        'value' => isset($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : 0,
                        'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
                    )
                );
                ?>
            </div>
            <div class="col-md-5">
                <?php
                // Block
                $block_options = array('0'=>'All Blocks');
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
                        'value' => isset($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : 0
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
        </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-sm-6" id="children_social_group_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                    $total_monitored_social_group = 0;
                     if(isset($monitored_children_social_group) && !empty($monitored_children_social_group)){
                        foreach($monitored_children_social_group as $social_group_key => $social_group_array){                            
                           foreach($social_group_array as $social_key => $social_group_value){
                               $total_monitored_social_group += $social_group_value;
                           }
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Total Children Monitored By Social Group &rAarr; <?php echo $total_monitored_social_group; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_social_group', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_social_group"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_social_group_last_updated; ?></small></em>
            </div>
        </div>
    </div>
	
	<div class="col-sm-6" id="children_language_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_language_group = 0;
                if(isset($monitored_children_language) && !empty($monitored_children_language)){
                        foreach($monitored_children_language as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_language_group += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Total Children Monitored By Language &rAarr; <?php echo $total_monitored_language_group; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_language', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_language"></div>
                </div>                
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_language_last_updated; ?></small></em>
            </div>
        </div>
    </div>
	
	<div class="col-sm-6" id="children_math_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_maths_group = 0;
                if(isset($monitored_children_maths) && !empty($monitored_children_maths)){
                        foreach($monitored_children_maths as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_maths_group += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Total Children Monitored By Math &rAarr; <?php echo $total_monitored_maths_group; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_math', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_math"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_math_last_updated; ?></small></em>
            </div>
        </div>
    </div>
	
	<div class="col-sm-6" id="children_attendance_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_attendence_group = 0;
                if(isset($monitored_children_attendence) && !empty($monitored_children_attendence)){
                        foreach($monitored_children_attendence as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_attendence_group += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Total Children Monitored By Attendance &rAarr; <?php echo $total_monitored_attendence_group; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_attendance', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_attendance"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_attendance_last_updated; ?></small></em>
            </div>
        </div>
    </div>
	
</div>

<div class="row">
    <div class="col-sm-12" id="children_social_group_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                    $total_monitored_by_centers = 0;                    
                     if(isset($monitored_children_by_centers) && !empty($monitored_children_by_centers)){
                        foreach($monitored_children_by_centers as $by_centers_key => $by_centers_array){                            
                           if(isset($by_centers_array['total_centers']) && !empty($by_centers_array['total_centers'])){
                               $total_monitored_by_centers = $by_centers_array['total_centers'];
                               break;
                           }
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Total Number of School By Activity &rAarr; <?php echo $total_monitored_by_centers; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_by_centers', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_by_centers"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_monitored_children_by_centers_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
	<div class="col-sm-12" id="children_social_group_trend_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_social_group_trends = 0;
                //Calculated Total Count of children by social group
                if(isset($monitored_children_social_group_trends) && !empty($monitored_children_social_group_trends)){
                    foreach($monitored_children_social_group_trends as $category_id => $category_array){
                        foreach ($category_array as $gender_key => $gender_value){                                
                            $total_monitored_social_group_trends += $gender_value;
                        }                            
                    }
                }                    
                ?>
                <h4 class="panel-title pull left">Trends Of Children Monitored By Social Group &rAarr; <?php echo $total_monitored_social_group_trends; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_social_group_trend', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_social_group_trend"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_social_group_trends_last_updated; ?></small></em>
            </div>
        </div>
    </div>
	
</div>

<div class="row">
	
	<div class="col-sm-12" id="children_language_trend_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_language_trends = 0;
                if(isset($monitored_children_language_trends) && !empty($monitored_children_language_trends)){
                        foreach($monitored_children_language_trends as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_language_trends += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Trends Of Children Monitored By Language &rAarr; <?php echo $total_monitored_language_trends; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_language_trend', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_language_trend"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_language_last_updated; ?></small></em>
                </div>
            </div>
        </div>
    </div>

<div class="row">
    
	<div class="col-sm-12" id="children_math_trend_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_maths_trends = 0;
                if(isset($monitored_children_maths_trends) && !empty($monitored_children_maths_trends)){
                        foreach($monitored_children_maths_trends as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_maths_trends += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Trends Of Children Monitored By Math &rAarr; <?php echo $total_monitored_maths_trends; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_math_trend', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_math_trend"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_math_trends_last_updated; ?></small></em>
            </div>
        </div>
    </div>
</div>

<div class="row">    
	
	<div class="col-sm-12" id="children_attendance_trend_placeholder">
        <div class="panel panel-flat border-top-success">
            <div class="panel-heading pl-10 pr-10">
                <?php
                $total_monitored_attendence_trends = 0;
                if(isset($monitored_children_attendence_trends) && !empty($monitored_children_attendence_trends)){
                        foreach($monitored_children_attendence_trends as $category_id => $category_array){
                            foreach ($category_array as $gender_key => $gender_value){                                
                                $total_monitored_attendence_trends += $gender_value;
                            }                            
                        }
                    }
                ?>
                <h4 class="panel-title pull left">Trends Of Children Monitored By Attendance &rAarr; <?php echo $total_monitored_attendence_trends; ?></h4>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="reload" onclick="update_dashboard_data('<?php echo $url; ?>', 'total_children_monitored_attendance_trend', '<?php echo $redirectUrl; ?>', '');"></a></li>
                    </ul>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-container">
                    <div class="chart has-fixed-height has-maximum-width" id="total_children_monitored_attendance_trend"></div>
                </div>
                <em class="text-grey"><small>Last Updated: <?php echo $total_children_monitored_attendance_last_updated; ?></small></em>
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
            var total_children_monitored_social_group = ec.init(document.getElementById('total_children_monitored_social_group'), limitless);
	    

            total_children_monitored_social_group_options = {
                // Setup grid
                grid: {
                    x: 40,
                    x2: 40,
                    y: 35,
                    y2: 50
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['Male', 'Female']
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
                    axisLabel: {
                            rotate: 25
                        },
                    data: [
                        'General',
                        'SC',
                        'ST',
                        'OBC',
                        'Do not know',
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Male',
                        type: 'bar',
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group[15]['male']) && !empty($monitored_children_social_group[15]['male']) ? $monitored_children_social_group[15]['male']: 0; ?>, 
                            <?php echo isset($monitored_children_social_group[16]['male']) && !empty($monitored_children_social_group[16]['male']) ? $monitored_children_social_group[16]['male']: 0; ?>, 
                            <?php echo isset($monitored_children_social_group[17]['male']) && !empty($monitored_children_social_group[17]['male']) ? $monitored_children_social_group[17]['male']: 0; ?>,
                            <?php echo isset($monitored_children_social_group[18]['male']) && !empty($monitored_children_social_group[18]['male']) ? $monitored_children_social_group[18]['male']: 0; ?>,
                            <?php echo isset($monitored_children_social_group[19]['male']) && !empty($monitored_children_social_group[19]['male']) ? $monitored_children_social_group[19]['male']: 0; ?>,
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
                        name: 'Female',
                        type: 'bar',
                        data: [
                           <?php echo isset($monitored_children_social_group[15]['female']) && !empty($monitored_children_social_group[15]['female']) ? $monitored_children_social_group[15]['female']: 0; ?>, 
                            <?php echo isset($monitored_children_social_group[16]['female']) && !empty($monitored_children_social_group[16]['female']) ? $monitored_children_social_group[16]['female']: 0; ?>, 
                            <?php echo isset($monitored_children_social_group[17]['female']) && !empty($monitored_children_social_group[17]['female']) ? $monitored_children_social_group[17]['female']: 0; ?>,
                            <?php echo isset($monitored_children_social_group[18]['female']) && !empty($monitored_children_social_group[18]['female']) ? $monitored_children_social_group[18]['female']: 0; ?>,
                            <?php echo isset($monitored_children_social_group[19]['female']) && !empty($monitored_children_social_group[19]['female']) ? $monitored_children_social_group[19]['female']: 0; ?>,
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
			
			// ------------------------------
            var total_children_monitored_social_group_trend = ec.init(document.getElementById('total_children_monitored_social_group_trend'), limitless);

            total_children_monitored_social_group_trend_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 20,
                    y: 35,
                    y2: 25
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis'
                },

                // Add legend
                legend: {
                    data: ['General', 'SC', 'ST','OBC','Do Not Know']
                },


                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    boundaryGap: false,
                    data: [
                        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'General',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group_trends[15][0]) && !empty($monitored_children_social_group_trends[15][0]) ? $monitored_children_social_group_trends[15][0] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][1]) && !empty($monitored_children_social_group_trends[15][1]) ? $monitored_children_social_group_trends[15][1] : 0; ?>,
                            <?php echo isset($monitored_children_social_group_trends[15][2]) && !empty($monitored_children_social_group_trends[15][2]) ? $monitored_children_social_group_trends[15][2] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][3]) && !empty($monitored_children_social_group_trends[15][3]) ? $monitored_children_social_group_trends[15][3] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][4]) && !empty($monitored_children_social_group_trends[15][4]) ? $monitored_children_social_group_trends[15][4] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][5]) && !empty($monitored_children_social_group_trends[15][5]) ? $monitored_children_social_group_trends[15][5] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][6]) && !empty($monitored_children_social_group_trends[15][6]) ? $monitored_children_social_group_trends[15][6] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][7]) && !empty($monitored_children_social_group_trends[15][7]) ? $monitored_children_social_group_trends[15][7] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][8]) && !empty($monitored_children_social_group_trends[15][8]) ? $monitored_children_social_group_trends[15][8] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][9]) && !empty($monitored_children_social_group_trends[15][9]) ? $monitored_children_social_group_trends[15][9] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][10]) && !empty($monitored_children_social_group_trends[15][10]) ? $monitored_children_social_group_trends[15][10] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[15][11]) && !empty($monitored_children_social_group_trends[15][11]) ? $monitored_children_social_group_trends[15][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'SC',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group_trends[16][0]) && !empty($monitored_children_social_group_trends[16][0]) ? $monitored_children_social_group_trends[16][0] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][1]) && !empty($monitored_children_social_group_trends[16][1]) ? $monitored_children_social_group_trends[16][1] : 0; ?>,
                            <?php echo isset($monitored_children_social_group_trends[16][2]) && !empty($monitored_children_social_group_trends[16][2]) ? $monitored_children_social_group_trends[16][2] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][3]) && !empty($monitored_children_social_group_trends[16][3]) ? $monitored_children_social_group_trends[16][3] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][4]) && !empty($monitored_children_social_group_trends[16][4]) ? $monitored_children_social_group_trends[16][4] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][5]) && !empty($monitored_children_social_group_trends[16][5]) ? $monitored_children_social_group_trends[16][5] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][6]) && !empty($monitored_children_social_group_trends[16][6]) ? $monitored_children_social_group_trends[16][6] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][7]) && !empty($monitored_children_social_group_trends[16][7]) ? $monitored_children_social_group_trends[16][7] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][8]) && !empty($monitored_children_social_group_trends[16][8]) ? $monitored_children_social_group_trends[16][8] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][9]) && !empty($monitored_children_social_group_trends[16][9]) ? $monitored_children_social_group_trends[16][9] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][10]) && !empty($monitored_children_social_group_trends[16][10]) ? $monitored_children_social_group_trends[16][10] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[16][11]) && !empty($monitored_children_social_group_trends[16][11]) ? $monitored_children_social_group_trends[16][11] : 0; ?>
                            ]
                    },
                    {
                        name: 'ST',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group_trends[17][0]) && !empty($monitored_children_social_group_trends[17][0]) ? $monitored_children_social_group_trends[17][0] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][1]) && !empty($monitored_children_social_group_trends[17][1]) ? $monitored_children_social_group_trends[17][1] : 0; ?>,
                            <?php echo isset($monitored_children_social_group_trends[17][2]) && !empty($monitored_children_social_group_trends[17][2]) ? $monitored_children_social_group_trends[17][2] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][3]) && !empty($monitored_children_social_group_trends[17][3]) ? $monitored_children_social_group_trends[17][3] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][4]) && !empty($monitored_children_social_group_trends[17][4]) ? $monitored_children_social_group_trends[17][4] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][5]) && !empty($monitored_children_social_group_trends[17][5]) ? $monitored_children_social_group_trends[17][5] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][6]) && !empty($monitored_children_social_group_trends[17][6]) ? $monitored_children_social_group_trends[17][6] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][7]) && !empty($monitored_children_social_group_trends[17][7]) ? $monitored_children_social_group_trends[17][7] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][8]) && !empty($monitored_children_social_group_trends[17][8]) ? $monitored_children_social_group_trends[17][8] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][9]) && !empty($monitored_children_social_group_trends[17][9]) ? $monitored_children_social_group_trends[17][9] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][10]) && !empty($monitored_children_social_group_trends[17][10]) ? $monitored_children_social_group_trends[17][10] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[17][11]) && !empty($monitored_children_social_group_trends[17][11]) ? $monitored_children_social_group_trends[17][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'OBC',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group_trends[18][0]) && !empty($monitored_children_social_group_trends[18][0]) ? $monitored_children_social_group_trends[18][0] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][1]) && !empty($monitored_children_social_group_trends[18][1]) ? $monitored_children_social_group_trends[18][1] : 0; ?>,
                            <?php echo isset($monitored_children_social_group_trends[18][2]) && !empty($monitored_children_social_group_trends[18][2]) ? $monitored_children_social_group_trends[18][2] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][3]) && !empty($monitored_children_social_group_trends[18][3]) ? $monitored_children_social_group_trends[18][3] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][4]) && !empty($monitored_children_social_group_trends[18][4]) ? $monitored_children_social_group_trends[18][4] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][5]) && !empty($monitored_children_social_group_trends[18][5]) ? $monitored_children_social_group_trends[18][5] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][6]) && !empty($monitored_children_social_group_trends[18][6]) ? $monitored_children_social_group_trends[18][6] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][7]) && !empty($monitored_children_social_group_trends[18][7]) ? $monitored_children_social_group_trends[18][7] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][8]) && !empty($monitored_children_social_group_trends[18][8]) ? $monitored_children_social_group_trends[18][8] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][9]) && !empty($monitored_children_social_group_trends[18][9]) ? $monitored_children_social_group_trends[18][9] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][10]) && !empty($monitored_children_social_group_trends[18][10]) ? $monitored_children_social_group_trends[18][10] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[18][11]) && !empty($monitored_children_social_group_trends[18][11]) ? $monitored_children_social_group_trends[18][11] : 0; ?>
                        ]
                    }
                    ,
                    {
                        name: 'Do Not Know',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //15 : General , 16 : SC , 17 : ST , 18 : OBC , 19 : Do Not Know
                            <?php echo isset($monitored_children_social_group_trends[19][0]) && !empty($monitored_children_social_group_trends[19][0]) ? $monitored_children_social_group_trends[19][0] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][1]) && !empty($monitored_children_social_group_trends[19][1]) ? $monitored_children_social_group_trends[19][1] : 0; ?>,
                            <?php echo isset($monitored_children_social_group_trends[19][2]) && !empty($monitored_children_social_group_trends[19][2]) ? $monitored_children_social_group_trends[19][2] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][3]) && !empty($monitored_children_social_group_trends[19][3]) ? $monitored_children_social_group_trends[19][3] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][4]) && !empty($monitored_children_social_group_trends[19][4]) ? $monitored_children_social_group_trends[19][4] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][5]) && !empty($monitored_children_social_group_trends[19][5]) ? $monitored_children_social_group_trends[19][5] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][6]) && !empty($monitored_children_social_group_trends[19][6]) ? $monitored_children_social_group_trends[19][6] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][7]) && !empty($monitored_children_social_group_trends[19][7]) ? $monitored_children_social_group_trends[19][7] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][8]) && !empty($monitored_children_social_group_trends[19][8]) ? $monitored_children_social_group_trends[19][8] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][9]) && !empty($monitored_children_social_group_trends[19][9]) ? $monitored_children_social_group_trends[19][9] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][10]) && !empty($monitored_children_social_group_trends[19][10]) ? $monitored_children_social_group_trends[19][10] : 0; ?>, 
                            <?php echo isset($monitored_children_social_group_trends[19][11]) && !empty($monitored_children_social_group_trends[19][11]) ? $monitored_children_social_group_trends[19][11] : 0; ?>
                        ]
                    }                    
                ]
            };
			
			
			// ------------------------------
            var total_children_monitored_language = ec.init(document.getElementById('total_children_monitored_language'), limitless);
	    

            total_children_monitored_language_options = {
                // Setup grid
                grid: {
                    x: 40,
                    x2: 40,
                    y: 35,
                    y2: 55
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['Male', 'Female']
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
                            axisLabel: {
                                    rotate: 25
                            },
                    data: [
                        'Initial Level',
                        'Letter Level',
                        'Word Level',
                        'Sentence Level',
                        'Story Level'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Male',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_language[95]['male']) && !empty($monitored_children_language[95]['male']) ? $monitored_children_language[95]['male']: 0; ?>, //Initial Level
                            <?php echo isset($monitored_children_language[96]['male']) && !empty($monitored_children_language[96]['male']) ? $monitored_children_language[96]['male']: 0; ?>, //Letter Level
                            <?php echo isset($monitored_children_language[97]['male']) && !empty($monitored_children_language[97]['male']) ? $monitored_children_language[97]['male']: 0; ?>, //Word Level
                            <?php echo isset($monitored_children_language[98]['male']) && !empty($monitored_children_language[98]['male']) ? $monitored_children_language[98]['male']: 0; ?>, //Sentence Level
                            <?php echo isset($monitored_children_language[99]['male']) && !empty($monitored_children_language[99]['male']) ? $monitored_children_language[99]['male']: 0; ?>, //Story Level                            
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
                        name: 'Female',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_language[95]['female']) && !empty($monitored_children_language[95]['female']) ? $monitored_children_language[95]['female']: 0; ?>, //Initial Level
                            <?php echo isset($monitored_children_language[96]['female']) && !empty($monitored_children_language[96]['female']) ? $monitored_children_language[96]['female']: 0; ?>, //Letter Level
                            <?php echo isset($monitored_children_language[97]['female']) && !empty($monitored_children_language[97]['female']) ? $monitored_children_language[97]['female']: 0; ?>, //Word Level
                            <?php echo isset($monitored_children_language[98]['female']) && !empty($monitored_children_language[98]['female']) ? $monitored_children_language[98]['female']: 0; ?>, //Sentence Level
                            <?php echo isset($monitored_children_language[99]['female']) && !empty($monitored_children_language[99]['female']) ? $monitored_children_language[99]['female']: 0; ?>, //Story Level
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
			
			
			// ------------------------------
            var total_children_monitored_language_trend = ec.init(document.getElementById('total_children_monitored_language_trend'), limitless);

            total_children_monitored_language_trend_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 20,
                    y: 35,
                    y2: 25
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis'
                },

                // Add legend
                legend: {
                    data: ['Initial Level', 'Letter Level', 'Word Level', 'Sentence Level', 'Story Level']
                },


                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    boundaryGap: false,
                    data: [
                        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Initial Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Id 95 : Intial Level
                            <?php echo isset($monitored_children_language_trends[95][0]) && !empty($monitored_children_language_trends[95][0]) ? $monitored_children_language_trends[95][0] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][1]) && !empty($monitored_children_language_trends[95][1]) ? $monitored_children_language_trends[95][1] : 0; ?>,
                            <?php echo isset($monitored_children_language_trends[95][2]) && !empty($monitored_children_language_trends[95][2]) ? $monitored_children_language_trends[95][2] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][3]) && !empty($monitored_children_language_trends[95][3]) ? $monitored_children_language_trends[95][3] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][4]) && !empty($monitored_children_language_trends[95][4]) ? $monitored_children_language_trends[95][4] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][5]) && !empty($monitored_children_language_trends[95][5]) ? $monitored_children_language_trends[95][5] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][6]) && !empty($monitored_children_language_trends[95][6]) ? $monitored_children_language_trends[95][6] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][7]) && !empty($monitored_children_language_trends[95][7]) ? $monitored_children_language_trends[95][7] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][8]) && !empty($monitored_children_language_trends[95][8]) ? $monitored_children_language_trends[95][8] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][9]) && !empty($monitored_children_language_trends[95][9]) ? $monitored_children_language_trends[95][9] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][10]) && !empty($monitored_children_language_trends[95][10]) ? $monitored_children_language_trends[95][10] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[95][11]) && !empty($monitored_children_language_trends[95][11]) ? $monitored_children_language_trends[95][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Letter Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            <?php echo isset($monitored_children_language_trends[96][0]) && !empty($monitored_children_language_trends[96][0]) ? $monitored_children_language_trends[96][0] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][1]) && !empty($monitored_children_language_trends[96][1]) ? $monitored_children_language_trends[96][1] : 0; ?>,
                            <?php echo isset($monitored_children_language_trends[96][2]) && !empty($monitored_children_language_trends[96][2]) ? $monitored_children_language_trends[96][2] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][3]) && !empty($monitored_children_language_trends[96][3]) ? $monitored_children_language_trends[96][3] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][4]) && !empty($monitored_children_language_trends[96][4]) ? $monitored_children_language_trends[96][4] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][5]) && !empty($monitored_children_language_trends[96][5]) ? $monitored_children_language_trends[96][5] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][6]) && !empty($monitored_children_language_trends[96][6]) ? $monitored_children_language_trends[96][6] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][7]) && !empty($monitored_children_language_trends[96][7]) ? $monitored_children_language_trends[96][7] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][8]) && !empty($monitored_children_language_trends[96][8]) ? $monitored_children_language_trends[96][8] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][9]) && !empty($monitored_children_language_trends[96][9]) ? $monitored_children_language_trends[96][9] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][10]) && !empty($monitored_children_language_trends[96][10]) ? $monitored_children_language_trends[96][10] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[96][11]) && !empty($monitored_children_language_trends[96][11]) ? $monitored_children_language_trends[96][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Word Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Id : 97 Word Level
                            <?php echo isset($monitored_children_language_trends[97][0]) && !empty($monitored_children_language_trends[97][0]) ? $monitored_children_language_trends[97][0] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][1]) && !empty($monitored_children_language_trends[97][1]) ? $monitored_children_language_trends[97][1] : 0; ?>,
                            <?php echo isset($monitored_children_language_trends[97][2]) && !empty($monitored_children_language_trends[97][2]) ? $monitored_children_language_trends[97][2] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][3]) && !empty($monitored_children_language_trends[97][3]) ? $monitored_children_language_trends[97][3] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][4]) && !empty($monitored_children_language_trends[97][4]) ? $monitored_children_language_trends[97][4] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][5]) && !empty($monitored_children_language_trends[97][5]) ? $monitored_children_language_trends[97][5] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][6]) && !empty($monitored_children_language_trends[97][6]) ? $monitored_children_language_trends[97][6] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][7]) && !empty($monitored_children_language_trends[97][7]) ? $monitored_children_language_trends[97][7] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][8]) && !empty($monitored_children_language_trends[97][8]) ? $monitored_children_language_trends[97][8] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][9]) && !empty($monitored_children_language_trends[97][9]) ? $monitored_children_language_trends[97][9] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][10]) && !empty($monitored_children_language_trends[97][10]) ? $monitored_children_language_trends[97][10] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[97][11]) && !empty($monitored_children_language_trends[97][11]) ? $monitored_children_language_trends[97][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Sentence Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            <?php echo isset($monitored_children_language_trends[98][0]) && !empty($monitored_children_language_trends[98][0]) ? $monitored_children_language_trends[98][0] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][1]) && !empty($monitored_children_language_trends[98][1]) ? $monitored_children_language_trends[98][1] : 0; ?>,
                            <?php echo isset($monitored_children_language_trends[98][2]) && !empty($monitored_children_language_trends[98][2]) ? $monitored_children_language_trends[98][2] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][3]) && !empty($monitored_children_language_trends[98][3]) ? $monitored_children_language_trends[98][3] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][4]) && !empty($monitored_children_language_trends[98][4]) ? $monitored_children_language_trends[98][4] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][5]) && !empty($monitored_children_language_trends[98][5]) ? $monitored_children_language_trends[98][5] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][6]) && !empty($monitored_children_language_trends[98][6]) ? $monitored_children_language_trends[98][6] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][7]) && !empty($monitored_children_language_trends[98][7]) ? $monitored_children_language_trends[98][7] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][8]) && !empty($monitored_children_language_trends[98][8]) ? $monitored_children_language_trends[98][8] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][9]) && !empty($monitored_children_language_trends[98][9]) ? $monitored_children_language_trends[98][9] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][10]) && !empty($monitored_children_language_trends[98][10]) ? $monitored_children_language_trends[98][10] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[98][11]) && !empty($monitored_children_language_trends[98][11]) ? $monitored_children_language_trends[98][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Story Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Id 99 Story Level
                            <?php echo isset($monitored_children_language_trends[99][0]) && !empty($monitored_children_language_trends[99][0]) ? $monitored_children_language_trends[99][0] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][1]) && !empty($monitored_children_language_trends[99][1]) ? $monitored_children_language_trends[99][1] : 0; ?>,
                            <?php echo isset($monitored_children_language_trends[99][2]) && !empty($monitored_children_language_trends[99][2]) ? $monitored_children_language_trends[99][2] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][3]) && !empty($monitored_children_language_trends[99][3]) ? $monitored_children_language_trends[99][3] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][4]) && !empty($monitored_children_language_trends[99][4]) ? $monitored_children_language_trends[99][4] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][5]) && !empty($monitored_children_language_trends[99][5]) ? $monitored_children_language_trends[99][5] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][6]) && !empty($monitored_children_language_trends[99][6]) ? $monitored_children_language_trends[99][6] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][7]) && !empty($monitored_children_language_trends[99][7]) ? $monitored_children_language_trends[99][7] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][8]) && !empty($monitored_children_language_trends[99][8]) ? $monitored_children_language_trends[99][8] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][9]) && !empty($monitored_children_language_trends[99][9]) ? $monitored_children_language_trends[99][9] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][10]) && !empty($monitored_children_language_trends[99][10]) ? $monitored_children_language_trends[99][10] : 0; ?>, 
                            <?php echo isset($monitored_children_language_trends[99][11]) && !empty($monitored_children_language_trends[99][11]) ? $monitored_children_language_trends[99][11] : 0; ?>
                        ]
                    },
                ]
            };
			
			// ------------------------------
            var total_children_monitored_math = ec.init(document.getElementById('total_children_monitored_math'), limitless);
	    

            total_children_monitored_math_options = {
                // Setup grid
                grid: {
                    x: 40,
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
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['Male', 'Female']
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
                        axisLabel: {
                                rotate: 25
                        },
                    data: [
                        'Initial Level', //Initial Level - Id : 100
                        'Digit (0-9) Level', //Id : 101
                        'Number (10-99) Level',//Id : 102
                        'Addition Level',//Id : 103
                        'Subtraction Level', //Id : 104
                        'Multiplication Level', //Id : 105
                        'Division Level' //Id : 106
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Male',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_maths[100]['male']) && !empty($monitored_children_maths[100]['male']) ? $monitored_children_maths[100]['male']: 0; ?>, //Initial Level
                            <?php echo isset($monitored_children_maths[101]['male']) && !empty($monitored_children_maths[101]['male']) ? $monitored_children_maths[101]['male']: 0; ?>, //Digit (0-9) Level
                            <?php echo isset($monitored_children_maths[102]['male']) && !empty($monitored_children_maths[102]['male']) ? $monitored_children_maths[102]['male']: 0; ?>, //Number (10-99) Level
                            <?php echo isset($monitored_children_maths[103]['male']) && !empty($monitored_children_maths[103]['male']) ? $monitored_children_maths[103]['male']: 0; ?>, //Addition Level
                            <?php echo isset($monitored_children_maths[104]['male']) && !empty($monitored_children_maths[104]['male']) ? $monitored_children_maths[104]['male']: 0; ?>, //Subtraction Level
                            <?php echo isset($monitored_children_maths[105]['male']) && !empty($monitored_children_maths[105]['male']) ? $monitored_children_maths[105]['male']: 0; ?>, //Multiplication Level
                            <?php echo isset($monitored_children_maths[106]['male']) && !empty($monitored_children_maths[106]['male']) ? $monitored_children_maths[106]['male']: 0; ?>   //Division Level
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
                        name: 'Female',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_maths[100]['female']) && !empty($monitored_children_maths[100]['female']) ? $monitored_children_maths[100]['female']: 0; ?>, //Initial Level
                            <?php echo isset($monitored_children_maths[101]['female']) && !empty($monitored_children_maths[101]['female']) ? $monitored_children_maths[101]['female']: 0; ?>, //Digit (0-9) Level
                            <?php echo isset($monitored_children_maths[102]['female']) && !empty($monitored_children_maths[102]['female']) ? $monitored_children_maths[102]['female']: 0; ?>, //Number (10-99) Level
                            <?php echo isset($monitored_children_maths[103]['female']) && !empty($monitored_children_maths[103]['female']) ? $monitored_children_maths[103]['female']: 0; ?>, //Addition Level
                            <?php echo isset($monitored_children_maths[104]['female']) && !empty($monitored_children_maths[104]['female']) ? $monitored_children_maths[104]['female']: 0; ?>, //Subtraction Level
                            <?php echo isset($monitored_children_maths[105]['female']) && !empty($monitored_children_maths[105]['female']) ? $monitored_children_maths[105]['female']: 0; ?>, //Multiplication Level
                            <?php echo isset($monitored_children_maths[106]['female']) && !empty($monitored_children_maths[106]['female']) ? $monitored_children_maths[106]['female']: 0; ?>   //Division Level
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
			
			
			// ------------------------------
            var total_children_monitored_math_trend = ec.init(document.getElementById('total_children_monitored_math_trend'), limitless);

            total_children_monitored_math_trend_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 20,
                    y: 35,
                    y2: 25
                            },
                
                // Add tooltip
                tooltip: {
                    trigger: 'axis'
                },

                // Add legend
                legend: {
                    data: ['Initial Level', 'Digit (0-9) Level', 'Number (10-99) Level', 'Addition Level', 'Subtraction Level', 'Multiplication Level', 'Division Level']
                },


                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    boundaryGap: false,
                    data: [
                        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Initial Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Intitial -> 100 , 
                            <?php echo isset($monitored_children_maths_trends[100][0]) && !empty($monitored_children_maths_trends[100][0]) ? $monitored_children_maths_trends[100][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][1]) && !empty($monitored_children_maths_trends[100][1]) ? $monitored_children_maths_trends[100][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[100][2]) && !empty($monitored_children_maths_trends[100][2]) ? $monitored_children_maths_trends[100][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][3]) && !empty($monitored_children_maths_trends[100][3]) ? $monitored_children_maths_trends[100][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][4]) && !empty($monitored_children_maths_trends[100][4]) ? $monitored_children_maths_trends[100][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][5]) && !empty($monitored_children_maths_trends[100][5]) ? $monitored_children_maths_trends[100][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][6]) && !empty($monitored_children_maths_trends[100][6]) ? $monitored_children_maths_trends[100][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][7]) && !empty($monitored_children_maths_trends[100][7]) ? $monitored_children_maths_trends[100][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][8]) && !empty($monitored_children_maths_trends[100][8]) ? $monitored_children_maths_trends[100][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][9]) && !empty($monitored_children_maths_trends[100][9]) ? $monitored_children_maths_trends[100][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][10]) && !empty($monitored_children_maths_trends[100][10]) ? $monitored_children_maths_trends[100][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[100][11]) && !empty($monitored_children_maths_trends[100][11]) ? $monitored_children_maths_trends[100][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Digit (0-9) Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Digit -> 102 , 
                            <?php echo isset($monitored_children_maths_trends[102][0]) && !empty($monitored_children_maths_trends[102][0]) ? $monitored_children_maths_trends[102][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][1]) && !empty($monitored_children_maths_trends[102][1]) ? $monitored_children_maths_trends[102][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[102][2]) && !empty($monitored_children_maths_trends[102][2]) ? $monitored_children_maths_trends[102][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][3]) && !empty($monitored_children_maths_trends[102][3]) ? $monitored_children_maths_trends[102][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][4]) && !empty($monitored_children_maths_trends[102][4]) ? $monitored_children_maths_trends[102][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][5]) && !empty($monitored_children_maths_trends[102][5]) ? $monitored_children_maths_trends[102][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][6]) && !empty($monitored_children_maths_trends[102][6]) ? $monitored_children_maths_trends[102][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][7]) && !empty($monitored_children_maths_trends[102][7]) ? $monitored_children_maths_trends[102][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][8]) && !empty($monitored_children_maths_trends[102][8]) ? $monitored_children_maths_trends[102][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][9]) && !empty($monitored_children_maths_trends[102][9]) ? $monitored_children_maths_trends[102][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][10]) && !empty($monitored_children_maths_trends[102][10]) ? $monitored_children_maths_trends[102][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[102][11]) && !empty($monitored_children_maths_trends[102][11]) ? $monitored_children_maths_trends[102][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Number (10-99) Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Number/Points -> 101
                            <?php echo isset($monitored_children_maths_trends[101][0]) && !empty($monitored_children_maths_trends[101][0]) ? $monitored_children_maths_trends[101][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][1]) && !empty($monitored_children_maths_trends[101][1]) ? $monitored_children_maths_trends[101][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[101][2]) && !empty($monitored_children_maths_trends[101][2]) ? $monitored_children_maths_trends[101][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][3]) && !empty($monitored_children_maths_trends[101][3]) ? $monitored_children_maths_trends[101][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][4]) && !empty($monitored_children_maths_trends[101][4]) ? $monitored_children_maths_trends[101][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][5]) && !empty($monitored_children_maths_trends[101][5]) ? $monitored_children_maths_trends[101][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][6]) && !empty($monitored_children_maths_trends[101][6]) ? $monitored_children_maths_trends[101][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][7]) && !empty($monitored_children_maths_trends[101][7]) ? $monitored_children_maths_trends[101][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][8]) && !empty($monitored_children_maths_trends[101][8]) ? $monitored_children_maths_trends[101][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][9]) && !empty($monitored_children_maths_trends[101][9]) ? $monitored_children_maths_trends[101][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][10]) && !empty($monitored_children_maths_trends[101][10]) ? $monitored_children_maths_trends[101][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[101][11]) && !empty($monitored_children_maths_trends[101][11]) ? $monitored_children_maths_trends[101][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Addition Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Addition -> 103
                            <?php echo isset($monitored_children_maths_trends[103][0]) && !empty($monitored_children_maths_trends[103][0]) ? $monitored_children_maths_trends[103][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][1]) && !empty($monitored_children_maths_trends[103][1]) ? $monitored_children_maths_trends[103][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[103][2]) && !empty($monitored_children_maths_trends[103][2]) ? $monitored_children_maths_trends[103][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][3]) && !empty($monitored_children_maths_trends[103][3]) ? $monitored_children_maths_trends[103][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][4]) && !empty($monitored_children_maths_trends[103][4]) ? $monitored_children_maths_trends[103][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][5]) && !empty($monitored_children_maths_trends[103][5]) ? $monitored_children_maths_trends[103][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][6]) && !empty($monitored_children_maths_trends[103][6]) ? $monitored_children_maths_trends[103][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][7]) && !empty($monitored_children_maths_trends[103][7]) ? $monitored_children_maths_trends[103][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][8]) && !empty($monitored_children_maths_trends[103][8]) ? $monitored_children_maths_trends[103][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][9]) && !empty($monitored_children_maths_trends[103][9]) ? $monitored_children_maths_trends[103][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][10]) && !empty($monitored_children_maths_trends[103][10]) ? $monitored_children_maths_trends[103][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[103][11]) && !empty($monitored_children_maths_trends[103][11]) ? $monitored_children_maths_trends[103][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Subtraction Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Subtraction -> 104
                            <?php echo isset($monitored_children_maths_trends[104][0]) && !empty($monitored_children_maths_trends[104][0]) ? $monitored_children_maths_trends[104][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][1]) && !empty($monitored_children_maths_trends[104][1]) ? $monitored_children_maths_trends[104][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[104][2]) && !empty($monitored_children_maths_trends[104][2]) ? $monitored_children_maths_trends[104][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][3]) && !empty($monitored_children_maths_trends[104][3]) ? $monitored_children_maths_trends[104][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][4]) && !empty($monitored_children_maths_trends[104][4]) ? $monitored_children_maths_trends[104][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][5]) && !empty($monitored_children_maths_trends[104][5]) ? $monitored_children_maths_trends[104][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][6]) && !empty($monitored_children_maths_trends[104][6]) ? $monitored_children_maths_trends[104][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][7]) && !empty($monitored_children_maths_trends[104][7]) ? $monitored_children_maths_trends[104][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][8]) && !empty($monitored_children_maths_trends[104][8]) ? $monitored_children_maths_trends[104][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][9]) && !empty($monitored_children_maths_trends[104][9]) ? $monitored_children_maths_trends[104][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][10]) && !empty($monitored_children_maths_trends[104][10]) ? $monitored_children_maths_trends[104][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[104][11]) && !empty($monitored_children_maths_trends[104][11]) ? $monitored_children_maths_trends[104][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Multiplication Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Multiplication -> 105
                            <?php echo isset($monitored_children_maths_trends[105][0]) && !empty($monitored_children_maths_trends[105][0]) ? $monitored_children_maths_trends[105][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][1]) && !empty($monitored_children_maths_trends[105][1]) ? $monitored_children_maths_trends[105][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[105][2]) && !empty($monitored_children_maths_trends[105][2]) ? $monitored_children_maths_trends[105][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][3]) && !empty($monitored_children_maths_trends[105][3]) ? $monitored_children_maths_trends[105][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][4]) && !empty($monitored_children_maths_trends[105][4]) ? $monitored_children_maths_trends[105][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][5]) && !empty($monitored_children_maths_trends[105][5]) ? $monitored_children_maths_trends[105][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][6]) && !empty($monitored_children_maths_trends[105][6]) ? $monitored_children_maths_trends[105][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][7]) && !empty($monitored_children_maths_trends[105][7]) ? $monitored_children_maths_trends[105][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][8]) && !empty($monitored_children_maths_trends[105][8]) ? $monitored_children_maths_trends[105][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][9]) && !empty($monitored_children_maths_trends[105][9]) ? $monitored_children_maths_trends[105][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][10]) && !empty($monitored_children_maths_trends[105][10]) ? $monitored_children_maths_trends[105][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[105][11]) && !empty($monitored_children_maths_trends[105][11]) ? $monitored_children_maths_trends[105][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Division Level',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            //Ids Division -> 106
                            <?php echo isset($monitored_children_maths_trends[106][0]) && !empty($monitored_children_maths_trends[106][0]) ? $monitored_children_maths_trends[106][0] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][1]) && !empty($monitored_children_maths_trends[106][1]) ? $monitored_children_maths_trends[106][1] : 0; ?>,
                            <?php echo isset($monitored_children_maths_trends[106][2]) && !empty($monitored_children_maths_trends[106][2]) ? $monitored_children_maths_trends[106][2] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][3]) && !empty($monitored_children_maths_trends[106][3]) ? $monitored_children_maths_trends[106][3] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][4]) && !empty($monitored_children_maths_trends[106][4]) ? $monitored_children_maths_trends[106][4] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][5]) && !empty($monitored_children_maths_trends[106][5]) ? $monitored_children_maths_trends[106][5] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][6]) && !empty($monitored_children_maths_trends[106][6]) ? $monitored_children_maths_trends[106][6] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][7]) && !empty($monitored_children_maths_trends[106][7]) ? $monitored_children_maths_trends[106][7] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][8]) && !empty($monitored_children_maths_trends[106][8]) ? $monitored_children_maths_trends[106][8] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][9]) && !empty($monitored_children_maths_trends[106][9]) ? $monitored_children_maths_trends[106][9] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][10]) && !empty($monitored_children_maths_trends[106][10]) ? $monitored_children_maths_trends[106][10] : 0; ?>, 
                            <?php echo isset($monitored_children_maths_trends[106][11]) && !empty($monitored_children_maths_trends[106][11]) ? $monitored_children_maths_trends[106][11] : 0; ?>
                        ]
                                }
                        ]
            };

			// ------------------------------
            var total_children_monitored_attendance = ec.init(document.getElementById('total_children_monitored_attendance'), limitless);
	    

            total_children_monitored_attendance_options = {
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
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['Male', 'Female']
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
                        'Present',
                        'Absent'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Male',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_attendence['present']['male']) && !empty($monitored_children_attendence['present']['male']) ? $monitored_children_attendence['present']['male'] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence['absent']['male']) && !empty($monitored_children_attendence['absent']['male']) ? $monitored_children_attendence['absent']['male'] : 0; ?>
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
                        name: 'Female',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_attendence['present']['female']) && !empty($monitored_children_attendence['present']['female']) ? $monitored_children_attendence['present']['female'] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence['absent']['female']) && !empty($monitored_children_attendence['absent']['female']) ? $monitored_children_attendence['absent']['female'] : 0; ?>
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
			
			// ------------------------------
            var total_children_monitored_attendance_trend = ec.init(document.getElementById('total_children_monitored_attendance_trend'), limitless);

            total_children_monitored_attendance_trend_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 20,
                    y: 35,
                    y2: 25
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis'
                    },

                // Add legend
                legend: {
                    data: ['Present', 'Absent']
                },

                
                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    boundaryGap: false,
                    data: [
                        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Present',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            <?php echo isset($monitored_children_attendence_trends['present'][0]) && !empty($monitored_children_attendence_trends['present'][0]) ? $monitored_children_attendence_trends['present'][0] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][1]) && !empty($monitored_children_attendence_trends['present'][1]) ? $monitored_children_attendence_trends['present'][1] : 0; ?>,
                            <?php echo isset($monitored_children_attendence_trends['present'][2]) && !empty($monitored_children_attendence_trends['present'][2]) ? $monitored_children_attendence_trends['present'][2] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][3]) && !empty($monitored_children_attendence_trends['present'][3]) ? $monitored_children_attendence_trends['present'][3] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][4]) && !empty($monitored_children_attendence_trends['present'][4]) ? $monitored_children_attendence_trends['present'][4] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][5]) && !empty($monitored_children_attendence_trends['present'][5]) ? $monitored_children_attendence_trends['present'][5] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][6]) && !empty($monitored_children_attendence_trends['present'][6]) ? $monitored_children_attendence_trends['present'][6] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][7]) && !empty($monitored_children_attendence_trends['present'][7]) ? $monitored_children_attendence_trends['present'][7] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][8]) && !empty($monitored_children_attendence_trends['present'][8]) ? $monitored_children_attendence_trends['present'][8] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][9]) && !empty($monitored_children_attendence_trends['present'][9]) ? $monitored_children_attendence_trends['present'][9] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][10]) && !empty($monitored_children_attendence_trends['present'][10]) ? $monitored_children_attendence_trends['present'][10] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['present'][11]) && !empty($monitored_children_attendence_trends['present'][11]) ? $monitored_children_attendence_trends['present'][11] : 0; ?>
                        ]
                    },
                    {
                        name: 'Absent',
                        type: 'line',
                        smooth: true,
                        itemStyle: {normal: {areaStyle: {type: 'default'}}},
                        data: [
                            <?php echo isset($monitored_children_attendence_trends['absent'][0]) && !empty($monitored_children_attendence_trends['absent'][0]) ? $monitored_children_attendence_trends['absent'][0] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][1]) && !empty($monitored_children_attendence_trends['absent'][1]) ? $monitored_children_attendence_trends['absent'][1] : 0; ?>,
                            <?php echo isset($monitored_children_attendence_trends['absent'][2]) && !empty($monitored_children_attendence_trends['absent'][2]) ? $monitored_children_attendence_trends['absent'][2] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][3]) && !empty($monitored_children_attendence_trends['absent'][3]) ? $monitored_children_attendence_trends['absent'][3] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][4]) && !empty($monitored_children_attendence_trends['absent'][4]) ? $monitored_children_attendence_trends['absent'][4] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][5]) && !empty($monitored_children_attendence_trends['absent'][5]) ? $monitored_children_attendence_trends['absent'][5] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][6]) && !empty($monitored_children_attendence_trends['absent'][6]) ? $monitored_children_attendence_trends['absent'][6] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][7]) && !empty($monitored_children_attendence_trends['absent'][7]) ? $monitored_children_attendence_trends['absent'][7] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][8]) && !empty($monitored_children_attendence_trends['absent'][8]) ? $monitored_children_attendence_trends['absent'][8] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][9]) && !empty($monitored_children_attendence_trends['absent'][9]) ? $monitored_children_attendence_trends['absent'][9] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][10]) && !empty($monitored_children_attendence_trends['absent'][10]) ? $monitored_children_attendence_trends['absent'][10] : 0; ?>, 
                            <?php echo isset($monitored_children_attendence_trends['absent'][11]) && !empty($monitored_children_attendence_trends['absent'][11]) ? $monitored_children_attendence_trends['absent'][11] : 0; ?>
                        ]
                    }
                ]
            };
            
            
            var total_children_monitored_by_centered = ec.init(document.getElementById('total_children_monitored_by_centers'), limitless);
	    

            total_children_monitored_by_centered_options = {
                // Setup grid
                grid: {
                    x: 40,
                    x2: 40,
                    y: 35,
                    y2: 50
                },

                // Add tooltip
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        var total_param = 'Total: ' + parseInt(params[0].value + params[1].value) + '<br/>';
                        return params[0].name + '<br/>' + total_param
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((params[0].value === 0) ? '0.00' : ((100 * params[0].value) / (params[0].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((params[1].value === 0) ? '0.00' : ((100 * params[1].value) / (params[1].series.data.reduce(function(a, b) { return a + b; }, 0))).toFixed(2)) + '%)<br/>'
                    }
                },

                // Add legend
                legend: {
                    data: ['Yes', 'No']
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
                    
                    data: [
                        'Play',
                        'Prayer',
                        'TLM',                        
                    ]
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Yes',
                        type: 'bar',
                        data: [                            
                            <?php echo isset($monitored_children_by_centers['play_activity']['yes']) && !empty($monitored_children_by_centers['play_activity']['yes']) ? $monitored_children_by_centers['play_activity']['yes']: 0; ?>, 
                            <?php echo isset($monitored_children_by_centers['pray_activity']['yes']) && !empty($monitored_children_by_centers['pray_activity']['yes']) ? $monitored_children_by_centers['pray_activity']['yes']: 0; ?>, 
                            <?php echo isset($monitored_children_by_centers['tlm_activity']['yes']) && !empty($monitored_children_by_centers['tlm_activity']['yes']) ? $monitored_children_by_centers['tlm_activity']['yes']: 0; ?>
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
                        name: 'No',
                        type: 'bar',
                        data: [
                            <?php echo isset($monitored_children_by_centers['play_activity']['no']) && !empty($monitored_children_by_centers['play_activity']['no']) ? $monitored_children_by_centers['play_activity']['no']: 0; ?>, 
                            <?php echo isset($monitored_children_by_centers['pray_activity']['no']) && !empty($monitored_children_by_centers['pray_activity']['no']) ? $monitored_children_by_centers['pray_activity']['no']: 0; ?>, 
                            <?php echo isset($monitored_children_by_centers['tlm_activity']['no']) && !empty($monitored_children_by_centers['tlm_activity']['no']) ? $monitored_children_by_centers['tlm_activity']['no']: 0; ?>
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
            total_children_monitored_social_group.setOption(total_children_monitored_social_group_options);
            total_children_monitored_social_group_trend.setOption(total_children_monitored_social_group_trend_options);
            total_children_monitored_language.setOption(total_children_monitored_language_options);
            total_children_monitored_language_trend.setOption(total_children_monitored_language_trend_options);
            total_children_monitored_math.setOption(total_children_monitored_math_options);
            total_children_monitored_math_trend.setOption(total_children_monitored_math_trend_options);
            total_children_monitored_attendance.setOption(total_children_monitored_attendance_options);
            total_children_monitored_attendance_trend.setOption(total_children_monitored_attendance_trend_options);
	    total_children_monitored_by_centered.setOption(total_children_monitored_by_centered_options);      
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    total_children_monitored_social_group.resize();
                    total_children_monitored_social_group_trend.resize();
                    total_children_monitored_language.resize();
                    total_children_monitored_language_trend.resize();
                    total_children_monitored_math.resize();
                    total_children_monitored_math_trend.resize();
                    total_children_monitored_attendance.resize();
                    total_children_monitored_attendance_trend.resize();
                    total_children_monitored_by_centered.resize();
                }, 200);
            }
        }
    );
});

</script>