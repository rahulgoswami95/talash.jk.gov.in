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
					data: ['Boy', 'Girl']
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
						{value: 335, name: 'Boy'},
						{value: 210, name: 'Girl'}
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
						{value: 135, name: 'General'},
						{value: 110, name: 'SC'},
						{value: 50, name: 'ST'},
						{value: 90, name: 'OBC'},
						{value: 10, name: 'Do not know'}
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
						{value: 335, name: 'Yes'},
						{value: 210, name: 'No'}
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
                        data:[320, 302, 130, 240, 320, 302, 130, 240, 320, 302, 130, 240, 320, 302, 130, 240, 320, 302, 130, 240, 60]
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
					data: ['Hindu', 'Islam', 'Christain', 'Jain', 'Sikh', 'Buddhism', 'Zoroastrianism', 'Others', 'Do not know']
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
                        data:[320, 302, 50, 80, 100, 20, 10, 12, 22]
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
						{value: 50, name: 'Never Enrolled'},
						{value: 445, name: 'Dropout'}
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
						{value: 335, name: 'Yes'},
						{value: 110, name: 'No'}
					]
				}]
			};
			
			oosc_by_reasons_options = {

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
					data: ['Engaged in household \nchores', 'Engaged in taking care \nof siblings', 'Engaged in agriculture related \nfamily work to support family', 'Engaged in non-agriculture related \nfamily work to support family', 'Engaged in paid agricultural labour \nwork to support family', 'Engaged in paid brick kiln/Mining \nwork or other worksite centers to \nsupport family/herself/himself', 'Engaged in paid work in \nshop/hotel to support family', 'Engaged in paid manufacturing related \nwork (Factory) to support family', 'Engaged in others paid  \nwork not specify above', 'Caring for ill family member; \ndeath of a parent/family member']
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
                        data:[320, 302, 130, 240, 320, 302, 130, 240, 320, 302]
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
