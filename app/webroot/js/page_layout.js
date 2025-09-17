/*
 * File - page_layout.js
 * Purpose - This is a JS file which holds JS functions for Page Layout and Components
 * Author - Harsh Agarwal
 * Date - 13-Apr-21
 */
 
 
// Display color formats
$(function() {

	// Color palette
    var demoPalette = [
        ["#000","#444","#666","#999","#ccc","#eee","#f3f3f3","#fff"],
        ["#f00","#f90","#ff0","#0f0","#0ff","#00f","#90f","#f0f"],
        ["#f4cccc","#fce5cd","#fff2cc","#d9ead3","#d0e0e3","#cfe2f3","#d9d2e9","#ead1dc"],
        ["#ea9999","#f9cb9c","#ffe599","#b6d7a8","#a2c4c9","#9fc5e8","#b4a7d6","#d5a6bd"],
        ["#e06666","#f6b26b","#ffd966","#93c47d","#76a5af","#6fa8dc","#8e7cc3","#c27ba0"],
        ["#c00","#e69138","#f1c232","#6aa84f","#45818e","#3d85c6","#674ea7","#a64d79"],
        ["#900","#b45f06","#bf9000","#38761d","#134f5c","#0b5394","#351c75","#741b47"],
        ["#600","#783f04","#7f6000","#274e13","#0c343d","#073763","#20124d","#4c1130"]
    ];
	
	if ($(".colorpicker-flat-input").length > 0) {
		$(".colorpicker-flat-input").spectrum({
			flat: true,
			showPalette: true,
			showPaletteOnly: true,
			togglePaletteOnly: true,
			togglePaletteMoreText: 'More',
			togglePaletteLessText: 'Less',
			palette: demoPalette
		});
	}
	
	if ($(".colorpicker-pattern-input").length > 0) {
		$(".colorpicker-pattern-input").spectrum({
			showInput: true
		});
	}
	
});

//Function to set columns HTML in Dashboard Layout
function set_columns(column, row_id) {
    var html = '';
    if (column != '' && row_id != '') {
        //Get Row ID
        if (row_id == 'default_row') {
            var row_number = $("#default_row_id").val();
        } else {
            var row_number = $("#row_id_"+row_id).val();
        }
        
        //Get dashboard components based on selected user type
        var level = $("#level").val();
        var url = $("#component_url").val();
        if (level != '' && url != '') {
            //Send Ajax Request to get components
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: url,
                data: 'level='+level,
                success: function(data) {
                    //data = $.parseJSON(data);
                    if (data != '') {
                        if (column == '1') {
                            html = '<div class="row" style="height:100%;"><div class="col-md-12" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'1" value="'+row_number+'1" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div></div>';
                        } else if (column == '2') {
                            html = '<div class="row" style="height:100%;"><div class="col-md-6" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'1" value="'+row_number+'1" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-6" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'2" value="'+row_number+'2" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div></div>';
                        } else if (column == '3') {
                            html = '<div class="row" style="height:100%;"><div class="col-md-4" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'1" value="'+row_number+'1" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-4" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'2" value="'+row_number+'2" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-4" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'3" value="'+row_number+'3" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div></div>';
                        } else if (column == '4') {
                            html = '<div class="row" style="height:100%;"><div class="col-md-3" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'1" value="'+row_number+'1" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-3" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'2" value="'+row_number+'2" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-3" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'3" value="'+row_number+'3" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-3" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'4" value="'+row_number+'4" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div></div>';
                        } else if (column == '6') {
                            html = '<div class="row" style="height:100%;"><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'1" value="'+row_number+'1" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'2" value="'+row_number+'2" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'3" value="'+row_number+'3" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'4" value="'+row_number+'4" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'5" value="'+row_number+'5" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div><div class="col-md-2" style="height:100%;"><input type="hidden" id="column_id_'+row_number+'6" value="'+row_number+'6" data-row-id="'+row_number+'" /><div class="panel bt-xs bl-xs" style="height:100%;">'+data+'<div class="panel-body"></div></div></div></div>';
                        }

                        if (html != '') {
                            $("#"+row_id+" .panel-body").html(html);
                        }
                    } else {
                        PNotify.prototype.options.styling = "fontawesome";
                        var stack_bottomright = {"dir1": "up", "dir2": "left", "firstpos1": 65, "firstpos2": 15};
                        new PNotify({
                            title: 'Error',
                            text: 'No dashboard component available.',
                            type: 'error',
                            addclass: 'stack-bottom-right',
                            stack: stack_bottomright
                        });
                    }
                },
                complete: function() {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
            });
        } else {
            PNotify.prototype.options.styling = "fontawesome";
            var stack_bottomright = {"dir1": "up", "dir2": "left", "firstpos1": 65, "firstpos2": 15};
            new PNotify({
                title: 'Error',
                text: 'Please select level first.',
                type: 'error',
                addclass: 'stack-bottom-right',
                stack: stack_bottomright
            });
        }
    }
}

//Function to set custom row HTML in Dashboard Layout
function set_rows(row_id) {
    if (row_id != '') {
        var row_number = jQuery.now();
        var html = '<div class="row" id="'+row_number+'" style="height:100%;"><input type="hidden" id="row_id_'+row_number+'" value="'+row_number+'" /><div class="col-md-12 form-group" style="height:100%;"><div class="panel bl-xs bt-xs" style="height:100%;"><div class="panel-header panel-white bb-none"><h3 class="panel-title"></h3><div class="heading-elements"><ul class="list-inline heading-text"><li><input type="text" class="form-control" placeholder="Height (in px)" id="row_height_'+row_number+'" name="row_height[]" onblur="updateRowHeight('+row_number+', this.value)" /></li><li class="layout-action"><a href="javascript://" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="icon-arrow-down5" aria-hidden="true"></span></a><ul class="dropdown-menu dropdown-menu-right fixed-dropdown"><li style="width: 100%;"><a href="javascript://" onclick="set_columns(\'1\', \''+row_number+'\');"><i class="icon-stack2"></i> 1-Column Layout</a></li><li style="width: 100%;"><a href="javascript://" onclick="set_columns(\'2\', \''+row_number+'\');"><i class="icon-stack2"></i> 2-Column Layout</a></li><li style="width: 100%;"><a href="javascript://" onclick="set_columns(\'3\', \''+row_number+'\');"><i class="icon-stack2"></i> 3-Column Layout</a></li><li style="width: 100%;"><a href="javascript://" onclick="set_columns(\'4\', \''+row_number+'\');"><i class="icon-stack2"></i> 4-Column Layout</a></li><li style="width: 100%;"><a href="javascript://" onclick="set_columns(\'6\', \''+row_number+'\');"><i class="icon-stack2"></i> 6-Column Layout</a></li><li style="width: 100%;"><a href="javascript://" onclick="remove_row(\''+row_number+'\');"><i class="icon-stack2"></i> Remove Layout</a></li></ul></li></ul></div></div><div class="panel-body"></div></div></div></div>';
        if (html != '') {
            $("#"+row_id).append(html);
        }
    }
}

//Function to remove row from Dashboard Layout HTML
function remove_row(row_id) {
    if (row_id != '') {
        $("#"+row_id).remove();
    }
}

//Function to set components into designed columns of Dashboard Layout
function set_components(key, name, element) {
    if (key != '' && name != '') {
        var column_id = $(element).closest('div[class^=col-md-]').find("input[id^=column_id_]").val();
        var row_id = $(element).closest('div[class^=col-md-]').find("input[id^=column_id_]").attr('data-row-id');
        if (row_id != '' && column_id != '') {
            if ($("#component_"+column_id).length > 0) {
                $("#component_"+column_id).val(key);
            } else {
                $("input[id^=column_id_"+column_id+"]").after("<input type='hidden' id='component_"+column_id+"' value='"+key+"' />");
            }
            $("input[id^=column_id_"+column_id+"]").next().next().find(".panel-header").html('<h3 class="panel-title" style="margin-right: 20px !important;">'+name+'</h3><div class="panel-actions">'+$("input[id^=column_id_"+column_id+"]").next().next().find(".panel-header .panel-actions").html()+'</div>');
        }
    }
}

//Function to submit page layout form
function submit_page_layout() {
    var level = $("#level").val();
    var layout_title = $("#layout_name").val();
    var submit_url = $("#submit_url").val();
    
    if ($("#add_new_layout").valid()) {
        if (submit_url != '') {
            if (level != '') {
                if (layout_title != '') {
                    //Prepare list of rows and columns with components selected for dashboard layout
                    var rows = [];
                    var columns = [];
					var rowheight = [];
                    var i = 0;
					var j = 0;
                    //Get Default Row ID
                    var default_row_id = $("#default_row_id").val();
                    if (default_row_id != '' && typeof default_row_id !== "undefined") {
						rowheight[j] = $("#default_row_height").val();
                        //Get All columns fo default row
                        $("input[id^=column_id_"+default_row_id+"]").each(function() {
                            var column_id = $(this).val();
                            rows[i] = default_row_id+'##'+column_id;
                            //Get column component
                            var component_key = $("input[id^=component_"+column_id+"]").val();
                            columns[i] = column_id+'##'+component_key;
                            i++;
                        });
						j++;
                    }
                    
                    //Get Other Rows ID
                    $("input[id^=row_id_]").each(function() {
                        var other_row_id = $(this).val();
                        if (other_row_id != '' && typeof other_row_id !== 'undefined') {
							rowheight[j] = $("#row_height_"+other_row_id).val();
                            $("input[id^=column_id_"+other_row_id+"]").each(function() {
                                var column_id = $(this).val();
                                rows[i] = other_row_id+'##'+column_id;
                                //Get column component
                                var component_key = $("input[id^=component_"+column_id+"]").val();
                                columns[i] = column_id+'##'+component_key;
                                i++;
                            });
							j++;
                        }
                    });
                    
                    //Send Ajax Request
                    $(".loader-overlay").show();
                    $(".loader").show();
                    $.ajax({
                        type: "POST",
                        url: submit_url,
                        data: 'level='+level+'&layout_title='+layout_title+'&rows='+JSON.stringify(rows)+'&columns='+JSON.stringify(columns)+'&rowheight='+JSON.stringify(rowheight),
                        success: function(response) {
                            response = $.parseJSON(response);
                            if (response.redirect != '') {
                                window.location.href = response.redirect;
                            } else {
                                PNotify.prototype.options.styling = "fontawesome";
                                var stack_bottomright = {"dir1": "up", "dir2": "left", "firstpos1": 65, "firstpos2": 15};
                                new PNotify({
                                    title: 'Error',
                                    text: 'No page component available.',
                                    type: 'error',
                                    addclass: 'stack-bottom-right',
                                    stack: stack_bottomright
                                });
                            }
                        },
                        complete: function() {
                            $(".loader-overlay").hide();
                            $(".loader").hide();
                        },
                    });
                } else {
                    PNotify.prototype.options.styling = "fontawesome";
                    var stack_bottomright = {"dir1": "up", "dir2": "left", "firstpos1": 65, "firstpos2": 15};
                    new PNotify({
                        title: 'Error',
                        text: 'Please enter layout title.',
                        type: 'error',
                        addclass: 'stack-bottom-right',
                        stack: stack_bottomright
                    });
                }
            } else {
                PNotify.prototype.options.styling = "fontawesome";
                var stack_bottomright = {"dir1": "up", "dir2": "left", "firstpos1": 65, "firstpos2": 15};
                new PNotify({
                    title: 'Error',
                    text: 'Please select level.',
                    type: 'error',
                    addclass: 'stack-bottom-right',
                    stack: stack_bottomright
                });
            }
        }
    }
}

//Function to set height of row in layout
function updateRowHeight(row, height) {
	if (row == 'default_row_id') {
		//var row_id = $("#"+row).val();
		$("#default_row .col-md-12 .panel .panel-body").height(height);
	} else {
		$("#"+row+" .col-md-12 .panel .panel-body").height(height);
	}
}

//Function to switch component settings option for Stats and Chart component type
function switch_component_options(type) {
	if (type != '') {
		switch(type) {
			case '1': //Chart
				$("#component_group_option").show();
				$("#settings_row").show();
				$("#settings_options").show();
				$("#preview_btn").show();
				$("#stats_option").hide();
				$("#stats_icon").hide();
				$("#stats_color").hide();
				break;
			case '2': //Statistics
				$("#stats_option").show();
				$("#stats_icon").show();
				$("#stats_color").show();
				$("#component_group_option").hide();
				$("#settings_row").hide();
				$("#settings_options").hide();
				$("#preview_btn").hide();
				break;
		}
	}
}

//Function to switch columns settings option for Chart component type
function switch_column_options(type) {
	if (type != '') {
		switch(type) {
			case '1': //Household
				$("#settings_options_xaxis").show();
				$("#settings_options_yaxis").show();
				$("#settings_options_xaxis_children").hide();
				$("#settings_options_yaxis_children").hide();
				break;
			case '2': //Children
				$("#settings_options_xaxis_children").show();
				$("#settings_options_yaxis_children").show();
				$("#settings_options_xaxis").hide();
				$("#settings_options_yaxis").hide();
				break;
		}
	}
}

//Function to show preview of component
function show_component_preview(url, root_url) {
	if (url != '') {
		var type = $("#type").val();
		var group = $("#component_for").val();
		var chart_type = $("#chart_type").val();
		if (group == '1') {
			var xaxis = $("#xaxis_column").val();
			var yaxis = $("#yaxis_column").val();
		} else if (group == '2') {
			var xaxis = $("#xaxis_column_children").val();
			var yaxis = $("#yaxis_column_children").val();
		}
		var operation_type = $("#operation_type").val();
		var color = $(".sp-input").val();
		if (color == undefined) {
			color = $("#component_color").val();
		}
		
		if (chart_type == 'pie') {
			if (group == '1') {
				$("#settings_options_yaxis").hide();
			} else if (group == '2') {
				$("#settings_options_yaxis_children").hide();
			}
		} else {
			if (group == '1') {
				$("#settings_options_yaxis").show();
			} else if (group == '2') {
				$("#settings_options_yaxis_children").show();
			}
		}
		
		//Send Ajax Request
		$(".loader-overlay").show();
		$(".loader").show();
		$.ajax({
			type: "POST",
			url: url,
			data: 'type='+type+'&group='+group+'&chart_type='+chart_type+'&xaxis='+xaxis+'&yaxis='+yaxis+'&operation_type='+operation_type+'&color='+color,
			success: function(response) {
				if (response != 'No Preview') {
					//var response = '<div class="chart-container"><div class="chart has-maximum-width" style="height: 500px;" id="component"></div></div><script type="text/javascript">$(function () { require.config({paths: {echarts: "'+root_url+'js/Plugins/visualization/echarts"}});require(["echarts","echarts/theme/limitless","echarts/chart/bar","echarts/chart/line","echarts/chart/pie","echarts/chart/funnel","echarts/chart/chord"],function (ec, limitless) {var component = ec.init(document.getElementById("component"), limitless);component_options = {'+response+'};component.setOption(component_options);window.onresize = function () {setTimeout(function () {component.resize();}, 200);}});});</script>';
					var response = '<div class="chart-container"><div class="chart has-maximum-width" style="height: 500px;" id="component"></div></div><script type="text/javascript">$(function () { var component = echarts.init(document.getElementById("component"));component_options = {'+response+'};component.setOption(component_options);window.onresize = function () {setTimeout(function () {component.resize();}, 200);}});</script>';
				} else {
					var response = '<div class="no_preview">No Preview</div>'
				}
				
				$("#component_preview").html(response);
				
			},
			complete: function() {
				$(".loader-overlay").hide();
				$(".loader").hide();
			},
		});
	}
}

//Functiont to reset Block dropdown in case of district change
function reset_block_dropdown() {
	$("#block").val(0);
}

//Function to apply filters on Main Dashboard
function apply_page_filter() { 	
	var district = $("#district").val();
	var block = $("#block").val();
	var economic = $("#economic").val();
        var socialgroup = $("#socialgroup").val();
        var religion = $("#religion").val();
        var migration = $("#migration").val();
	var survey_year = $("#survey_year").val();
	var age_group = $("#age_group").val();
        var date_range = $("#date_range").val();
	
	var page_url = $("#page_url").val();
	
	if (page_url != '') {
		window.location.href = page_url + '/district:'+district + '/block:'+block + '/economic:'+economic + '/socialgroup:'+socialgroup + '/religion:'+religion + '/migration:'+migration + '/survey_year:'+survey_year + '/age_group:'+age_group + '/date_range:'+date_range;
	}
	
}
