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

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Male', 'Female']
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
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },
                    data: [
                        {value: 335, name: 'Male'},
                        {value: 210, name: 'Female'}
                    ]
                }]
            };

	    marital_status_of_head_household_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Never Married', 'Married', 'Widowed', 'Separated', 'Divorced']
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
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },
                    data: [
                        {value: 335, name: 'Never Married'},
                        {value: 510, name: 'Married'},
                        {value: 234, name: 'Widowed'},
                        {value: 135, name: 'Separated'},
                        {value: 248, name: 'Divorced'}
                    ]
                }]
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
                                color: '#42A5F5',
                                label: {
                                    show: true,
                                    position: 'insideTop'
                                }
                            },
                            emphasis: {
                                color: '#42A5F5',
                                label: {
                                    show: true
                                }
                            }
                        },
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150]
                    }
                ]
                
            };

	    social_group_of_head_household_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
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
                    name: 'Social Group',
                    type: 'pie',
                    radius: '70%',
                    center: ['50%', '57.5%'],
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
                        {value: 535, name: 'General'},
                        {value: 410, name: 'SC'},
                        {value: 334, name: 'ST'},
                        {value: 235, name: 'OBC'},
                        {value: 48, name: 'Do not know'}
                    ]
                }]
            };

	    religion_of_head_household_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Hindu', 'Islam', 'Christian', 'Sikh', 'Jain', 'Buddhism', 'Others']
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
                    name: 'Religion',
                    type: 'pie',
                    radius: '60%',
                    center: ['50%', '57.5%'],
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
                        {value: 335, name: 'Hindu'},
                        {value: 510, name: 'Islam'},
                        {value: 234, name: 'Christian'},
                        {value: 135, name: 'Sikh'},
                        {value: 248, name: 'Jain'},
                        {value: 148, name: 'Buddhism'},
                        {value: 28, name: 'Others'},
                    ]
                }]
            };

	    economic_status_of_head_household_options = {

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
                    name: 'Economic Status',
                    type: 'pie',
                    radius: '70%',
                    center: ['50%', '57.5%'],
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
                        {value: 335, name: 'BPL'},
                        {value: 510, name: 'APL'}
                    ]
                }]
            };

	    where_migration_of_head_household_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Within District', 'Outside the district within the state', 'Outside the state']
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
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },
                    data: [
                        {value: 335, name: 'Within District'},
                        {value: 510, name: 'Outside the district within the state'},
                        {value: 310, name: 'Outside the state'},
                    ]
                }]
            };


	    who_migration_of_head_household_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Only Adult Males', 'Only Adult Females', 'Only Adult Male/Female', 'Women and Children', 'Only Children', 'Whole Family']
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
				    formatter: '{b} ' + '\n' + '{c} ({d}%)',
                                },
                                labelLine: {
                                    show: true
                                }
                            }
                        },
                    data: [
                        {value: 335, name: 'Only Adult Males'},
                        {value: 510, name: 'Only Adult Females'},
                        {value: 310, name: 'Only Adult Male/Female'},
                        {value: 310, name: 'Women and Children'},
                        {value: 310, name: 'Only Children'},
                        {value: 310, name: 'Whole Family'},
                    ]
                }]
            };

	    total_family_members_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Male', 'Female']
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
			    {value: 150, name: '3-5 Years'},
                            {value: 250, name: '6-13 Years'},
                            {value: 100, name: '14-17 Years'}
                        ]
                    },

                    // Outer
                    {
                        name: 'Total Members',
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
                            {value: 50, name: 'Male'},
                            {value: 100, name: 'Female'},
                            {value: 180, name: 'Male'},
                            {value: 70, name: 'Female'},
		            {value: 60, name: 'Male'},
                            {value: 40, name: 'Female'},
                        ]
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
