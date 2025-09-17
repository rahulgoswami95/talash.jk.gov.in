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
								formatter: '{b} ' + '\n' + '{c} ' + '\n' + '({d}%)',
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
						{value: 135, name: 'General'},
						{value: 110, name: 'SC'},
						{value: 50, name: 'ST'},
						{value: 90, name: 'OBC'},
						{value: 10, name: 'Do not know'}
					]
				}]
			};
			
			households_by_religion_options = {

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
					data: ['Hindu', 'Islam', 'Christain', 'Jain', 'Sikh', 'Buddhism', 'Zoroastrianism', 'Others', 'Do not know']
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
                        data:[320, 302, 50, 80, 100, 20, 10, 12, 22]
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
								formatter: '{b} ' + '\n' + '{c} ' + '\n' + '({d}%)',
							},
							labelLine: {
								show: true
							}
						}
					},
					data: [
						{value: 35, name: 'Never Married'},
						{value: 150, name: 'Married'},
						{value: 30, name: 'Widowed'},
						{value: 20, name: 'Separated'},
						{value: 10, name: 'Divorced'}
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
						{value: 435, name: 'BPL'},
						{value: 110, name: 'APL'}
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
					data: ['Migrated', 'Non-Migrated']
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
						{value: 135, name: 'Migrated'},
						{value: 410, name: 'Non-Migrated'}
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
                        data:[320, 302, 130, 240, 120, 130, 190, 200, 150]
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
