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
			var planning_oosc_comparison = ec.init(document.getElementById('planning_oosc_comparison'), limitless);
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
                    data:['Out of School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Enrolment in \nAnganwari/Shishu Sadan', 'Enrolment in Govt./Govt. \nAided School', 'Enrolment in KGBV', 'Enrolment in JBAB', 'Enrolment in Smarth \nResidential School', 'Enrolment in Govt./Govt. Aided \nSchool and covered by Gyansetu', 'Enrolment in any recognised\n/affiliated pvt. schools', 'CWSN children enrolled in \nHome based education', 'Non-Residential Special \nTraining Center', 'Residential Special \nTraining Center', 'Open Schooling', 'Other Institution', 'Enrolment in Govt. aided \nschools in pre-primary schools', 'Enrolment in private schools \nin pre-primary schools']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out of School Children',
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
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150, 320, 302, 130, 240, 120]
                    }
                ]
                
            };
			
			
			planning_oosc_comparison_options = {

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
						{value: 335, name: 'Planned'},
						{value: 210, name: 'Unplanned'}
					]
				}]
			};
			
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
						{value: 235, name: 'Enrolled'},
						{value: 50, name: 'Not Enrolled'}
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
                    data:['Out of School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Enrolment in \nAnganwari/Shishu Sadan', 'Enrolment in Govt./Govt. \nAided School', 'Enrolment in KGBV', 'Enrolment in JBAB', 'Enrolment in Smarth \nResidential School', 'Enrolment in Govt./Govt. Aided \nSchool and covered by Gyansetu', 'Enrolment in any recognised\n/affiliated pvt. schools', 'CWSN children enrolled in \nHome based education', 'Non-Residential Special \nTraining Center', 'Residential Special \nTraining Center', 'Open Schooling', 'Other Institution', 'Enrolment in Govt. aided \nschools in pre-primary schools', 'Enrolment in private schools \nin pre-primary schools', 'Child could not take \nadmission']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out of School Children',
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
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150, 320, 302, 130, 240, 120, 50]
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
                    data:['Out of School Children']
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
					type: 'category',
					axisLabel: {
						rotate: 45
					},
					data: ['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 11', 'Class 12']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Out of School Children',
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
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150, 320, 302, 130]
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
                    data:['Out of School Children']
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
                        name: 'Out of School Children',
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
                        data:[320, 302, 130, 240, 120, 130, 55]
                    }
                ]
                
            };
			
			
            // Apply options
            // ------------------------------
            planned_oosc.setOption(planned_oosc_options);
			planning_oosc_comparison.setOption(planning_oosc_comparison_options);
			enrolment_oosc_comparison.setOption(enrolment_oosc_comparison_options);
			oosc_by_enrolment.setOption(oosc_by_enrolment_options);
			oosc_by_enrolment_class.setOption(oosc_by_enrolment_class_options);
			oosc_by_reasons.setOption(oosc_by_reasons_options);
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
                    planned_oosc.resize();
					planning_oosc_comparison.resize();
					enrolment_oosc_comparison.resize();
					oosc_by_enrolment.resize();
					oosc_by_enrolment_class.resize();
					oosc_by_reasons.resize();
                }, 200);
            }
        }
    );
});
