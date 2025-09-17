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
            var total_children = ec.init(document.getElementById('total_children'), limitless);
	    var number_of_oosc = ec.init(document.getElementById('number_of_oosc'), limitless);
	    var number_of_oosc_economic = ec.init(document.getElementById('number_of_oosc_economic'), limitless);
	    var number_of_oosc_social_group = ec.init(document.getElementById('number_of_oosc_social_group'), limitless);
	    var number_of_oosc_religion = ec.init(document.getElementById('number_of_oosc_religion'), limitless);
	    var distribution_of_oosc_status = ec.init(document.getElementById('distribution_of_oosc_status'), limitless);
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
                            {value: 150, name: '6-13 Years'},
                            {value: 100, name: '14-17 Years'}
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
                            {value: 50, name: 'Boys'},
                            {value: 100, name: 'Girls'},
                            {value: 40, name: 'Boys'},
                            {value: 60, name: 'Girls'},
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
                            {value: 450, name: '6-13 Years'},
                            {value: 300, name: '14-17 Years'}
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
                            {value: 250, name: 'Boys'},
                            {value: 200, name: 'Girls'},
                            {value: 170, name: 'Boys'},
                            {value: 130, name: 'Girls'},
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
                            {value: 150, name: '6-13 Years'},
                            {value: 100, name: '14-17 Years'}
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
                            {value: 50, name: 'BPL'},
                            {value: 100, name: 'APL'},
                            {value: 40, name: 'BPL'},
                            {value: 60, name: 'APL'},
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
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((100 * params[0].value) / (params[0].value + params[1].value + params[2].value)).toFixed(2) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((100 * params[1].value) / (params[0].value + params[1].value + params[2].value)).toFixed(2) + '%)<br/>'
			+ params[2].seriesName + ': ' + params[2].value + ' (' + ((100 * params[2].value) / (params[0].value + params[1].value + params[2].value)).toFixed(2) + '%)<br/>'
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
                    data:['General','OBC','SC/ST']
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
                        data:[320, 302, 130, 240]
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
                        data:[120, 132, 120, 180]
                    },
                    {
                        name: 'SC/ST',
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
                        data:[220, 182, 120, 145]
                    }
                ]
            };

	    number_of_oosc_religion_options = {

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
                        + params[0].seriesName + ': ' + params[0].value + ' (' + ((100 * params[0].value) / (params[0].value + params[1].value + params[2].value + params[3].value)).toFixed(2) + '%)<br/>'
                        + params[1].seriesName + ': ' + params[1].value + ' (' + ((100 * params[1].value) / (params[0].value + params[1].value + params[2].value + params[3].value)).toFixed(2) + '%)<br/>'
			+ params[2].seriesName + ': ' + params[2].value + ' (' + ((100 * params[2].value) / (params[0].value + params[1].value + params[2].value + params[3].value)).toFixed(2) + '%)<br/>'
			+ params[3].seriesName + ': ' + params[3].value + ' (' + ((100 * params[3].value) / (params[0].value + params[1].value + params[2].value + params[3].value)).toFixed(2) + '%)<br/>'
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
                    data:['Hindu','Islam','Christian', 'Sikh']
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
                        data:[320, 302, 130, 240]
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
                        data:[120, 132, 120, 180]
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
                        data:[220, 182, 120, 145]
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
                        data:[120, 132, 120, 180]
                    },
                ]
            };

	    distribution_of_oosc_status_options = {

                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c} ({d}%)"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Dropout', 'Never Enrolled', 'Enrolled in AWC', 'Enrolled in pre-primary class', 'Enrolled in school and attending']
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
                            {value: 350, name: '6-13 Years'},
                            {value: 300, name: '14-17 Years'}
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
                            {value: 50, name: 'Dropout'},
                            {value: 100, name: 'Never Enrolled'},
                            {value: 70, name: 'Enrolled in AWC'},
                            {value: 30, name: 'Enrolled in pre-primary class'},
                            {value: 100, name: 'Enrolled in school and attending'},
                            {value: 40, name: 'Dropout'},
                            {value: 60, name: 'Never Enrolled'},
			    {value: 70, name: 'Enrolled in AWC'},
                            {value: 30, name: 'Enrolled in pre-primary class'},
                            {value: 100, name: 'Enrolled in school and attending'},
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
                    data: ['Engaged in household chores', 'Engaged in taking care of siblings', 'Early marriage/Marriage', 'Child is too young for school', 'Child is too old for school', 'Distance to and from school', 'Discrimination in school', 'No female teachers in school', 'Migration of the family']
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
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150]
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
                        data:[120, 132, 120, 180, 50, 75, 120, 125, 85]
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
		    distribution_of_oosc_reasons.resize();
                }, 200);
            }
        }
    );
});
