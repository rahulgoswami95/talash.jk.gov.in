

//Select All
function selectAll() {
    if ($("#selectall").is(":checked")) {
        $("input[type=checkbox]").prop('checked', true);
    } else {
        $("input[type=checkbox]").removeAttr('checked');
    }
}

//Select All Associated
function selectAllAssociated() {
    if ($("#selectallassociated").is(":checked")) {
        $("input[type=checkbox]").prop('checked', true);
    } else {
        $("input[type=checkbox]").removeAttr('checked');
    }
}
$(document).ready(function () {
    $("input[name*=permission]").click(function () {
        selectAllCheck("input[id^=permission_]");
    });

    $("input[name^=ticket_select]").click(function () {
        selectAllCheck("input[name^=ticket_select]");
    });

    $("input[name^=associated_ticket_select]").click(function () {
        selectAllAssociatedCheck("input[name^=associated_ticket_select]");
    });
});

//Function to select all checkboxes
function selectAllCheck(selector) {
    var total_checkboxes = $(selector).length;
    var counter = 0;
    $(selector).each(function () {
        if (!$(this).is(":checked")) {
            $("#selectall").removeAttr('checked');
        } else {
            counter = counter + 1;
        }
    });
    if (total_checkboxes == counter) {
        $("#selectall").prop('checked', true);
    }
}

//Function to select all associated checkboxes
function selectAllAssociatedCheck(selector) {
    var total_checkboxes = $(selector).length;
    var counter = 0;
    $(selector).each(function () {
        if (!$(this).is(":checked")) {
            $("#selectallassociated").removeAttr('checked');
        } else {
            counter = counter + 1;
        }
    });
    if (total_checkboxes == counter) {
        $("#selectallassociated").prop('checked', true);
    }
}

//Function to export data into Excel
var ResInterval = '';
function scheduleExport(url, ajax) {
    if (url != '') {
        if (ajax) {
            $("#excel_export_msg_status span").html('Records are being exported into Excel file...');
            $("#excel_export_msg_status").show();

            $.ajax({
                type: "POST",
                url: url,
                data: '',
                success: function (data) {
                    if (data != '') {
                        ResInterval = window.setInterval('ajaxResponseCall()', 10000); // 1 seconds
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    //do nothing
                }
            });
        } else {
            window.location.href = url + '/1';
        }
    } else {
        alert("Some error occurred. Try again.");
    }
}


function ajaxResponseCall() {
    var url = $("#excel_export_status_url").val();
    if (url != '') {
        $.ajax({
            type: "GET",
            url: url,
            async: true,
            success: function (data, status, xhr) {
                if ($.trim(data) != '' && $.trim(data) != 'running' && $.trim(data) != 'pending' && $.trim(data) != 'done') {
                    $("#excel_export_msg_status span").html(data + " Records have been exported into excel sheet.");
                    $("#excel_export_msg_status").show();
                } else if ($.trim(data) != 'done') {
                    $("#excel_export_msg_status span").html('Records are being exported into Excel file...');
                    $("#excel_export_msg_status").show();
                } else if ($.trim(data) == 'done') {
                    $("#excel_export_msg_status span").html('Records have been exported into excel sheet. Please refresh the page and find the link in notification section to download file.');
                    $("#excel_export_msg_status").show();
                    //clearInterval(ResInterval);
                } else {
                    $("#excel_export_msg_status span").html('');
                    $("#excel_export_msg_status").hide();
                }
            }
        });
    }
}

$(document).ready(function () {
    //$("#scheduleExport").hide();
    $("#pdfExport").hide();
});
//Function to switch Export Modal Class
function switch_export_modal_class(id) {
    if (id == 'quickExportBtn') {
        $("#quickExportBtn").removeClass('bg-scale-1');
        $("#quickExportBtn").addClass('bg-primary');
        $("#scheduleExportBtn").removeClass('bg-primary');
        $("#scheduleExportBtn").addClass('bg-scale-1');
        $("#scheduleExport").hide();
        $("#quickExport").show();
    } else if (id == 'scheduleExportBtn') {
        $("#scheduleExportBtn").addClass('bg-primary');
        $("#scheduleExportBtn").removeClass('bg-scale-1');
        $("#quickExportBtn").addClass('bg-scale-1');
        $("#quickExportBtn").removeClass('bg-primary');
        $("#scheduleExport").show();
        $("#quickExport").hide();
    }
}

//function to switch export modal class b/w export to excel and export to pdf on reported child listing page
function reported_child_switch_export_modal_class(id){
    if (id == 'excelExportBtn') {
        $("#excelExportBtn").removeClass('bg-scale-1');
        $("#excelExportBtn").addClass('bg-primary');
        $("#pdfExportBtn").removeClass('bg-primary');
        $("#pdfExportBtn").addClass('bg-scale-1');
        $("#pdfExport").hide();
        $("#excelExport").show();
    } else if (id == 'pdfExportBtn') {
        $("#pdfExportBtn").addClass('bg-primary');
        $("#pdfExportBtn").removeClass('bg-scale-1');
        $("#excelExportBtn").addClass('bg-scale-1');
        $("#excelExportBtn").removeClass('bg-primary');
        $("#pdfExport").show();
        $("#excelExport").hide();
    }
}

//Function to get blocks
function get_blocks(url, district, block_id, selectall, alloption, cluster_id, check_status) {
    if (url != '' && district != '' && block_id != '') {
        if (cluster_id != '') {
            if (selectall) {
                $("#" + cluster_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + cluster_id).html('<option value="0" selected>Select Cluster</option>');
            }
        }
        $("#" + block_id).select({
            placeholder: "Zones are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.block != '') {
                        if (alloption) {
                            data.block = '<option value="0" selected>All</option>' + data.block;
                        } else {
                            data.block = '<option value="" selected>Select Zone</option>' + data.block;
                        }
                        $("#" + block_id).html(data.block);
                        $("#" + block_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + block_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + block_id).html('<option value="" selected>Select Zone</option>');
                            $("#" + block_id + "-error").html('No Zone available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + block_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + block_id).html('<option value="" selected>Select Zone</option>');
                        $("#" + block_id + "-error").html('No Zone available for selected District.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + block_id).select({
                    placeholder: "Select Zone"
                });
                $("#" + block_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + block_id).html('<option value="" selected>Select Zone</option>');
    }
}

///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_assembly
 * PURPOSE: Function to get panchayats by Cluster. It will help to populate the dropdown value of panchayat on changing the cluster by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the panachayat
 *  2. district - id of the select district
 *  3. assembly_id - html element id of assembly
 *  4. selectall - To show the default value in the village dropdown.
 *  5. alloption - To show "All" or "Select Panchayat" in the dropdown.
 *  6. block_id - html element id of zone
 *  7. check_status - 0/1 (To fetch the panchayat which are active)
 * RETURN VALUES:
 *   N/A
 * CALLED FROM:
 *   1. \app\View\Systems\dise_code_list.ctp
  ////////////////////////CHANGE LOG/////////////////////////////////////////
 * -------------------------------------------------------------------------
 * By: Akash Roshan
 * Date: 19-Nov-2020
 * PM ID: 119823
 * CHANGES: FIRST WRITE-UP
 * -------------------------------------------------------------------------
  ///////////////////////////////////////////////////////////////////////////
 */
function get_assembly(url, district, assembly_id, selectall, alloption, block_id, check_status) {
    if (url != '' && district != '' && assembly_id != '') {
        if (block_id != '') {
            if (selectall) {
                $("#" + block_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + block_id).html('<option value="0" selected>Select Zone</option>');
            }
        }
        $("#" + assembly_id).select({
            placeholder: "Assemblies are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.assembly != '') {
                        if (alloption) {
                            data.assembly = '<option value="0" selected>All</option>' + data.assembly;
                        } else {
                            data.assembly = '<option value="" selected>Select Assembly</option>' + data.assembly;
                        }
                        $("#" + assembly_id).html(data.assembly);
                        $("#" + assembly_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + assembly_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
                            $("#" + assembly_id + "-error").html('No Assembly available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + assembly_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
                        $("#" + assembly_id + "-error").html('No Assembly available for selected District.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + assembly_id).select({
                    placeholder: "Select Assembly"
                });
                $("#" + assembly_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
    }
}
/* End:
 * Function Name: get_assembly
 * PM ID: 119823
 */

function get_cdblock(url, district, cdblock_id, selectall, alloption, block_id, check_status) {
    if (url != '' && district != '' && cdblock_id != '') {
        if (block_id != '') {
            if (selectall) {
                $("#" + block_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + block_id).html('<option value="0" selected>Select Zone</option>');
            }
        }
        $("#" + cdblock_id).select({
            placeholder: "CDBlocks are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.cdblock != '') {
                        if (alloption) {
                            data.cdblock = '<option value="0" selected>All</option>' + data.cdblock;
                        } else {
                            data.cdblock = '<option value="" selected>Select CDBlock</option>' + data.cdblock;
                        }
                        $("#" + cdblock_id).html(data.cdblock);
                        $("#" + cdblock_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + cdblock_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + cdblock_id).html('<option value="" selected>Select CDBlock</option>');
                            $("#" + cdblock_id + "-error").html('No CDBlock available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + cdblock_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + cdblock_id).html('<option value="" selected>Select CDBlock</option>');
                        $("#" + cdblock_id + "-error").html('No CDBlock available for selected District.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + cdblock_id).select({
                    placeholder: "Select CDBlock"
                });
                $("#" + cdblock_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + cdblock_id).html('<option value="" selected>Select CDBlock</option>');
    }
}


///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_blocks_by_assembly
 * PURPOSE: Function to get zones by Assembly. It will help to populate the dropdown value of zone on changing the assembly by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the panachayat
 *  2. assembly - id of the select assembly
 *  3. block_id - html element id of zone
 *  4. selectall - To show the default value in the cluster dropdown.
 *  5. alloption - To show "All" or "Select Zone" in the dropdown.
 *  6. cluster_id - html element id of zone
 *  7. check_status - 0/1 (To fetch the zone which are active)
 * RETURN VALUES:
 *   N/A
 * CALLED FROM:
 *   1. \View\Survey\children_list.ctp
  ////////////////////////CHANGE LOG/////////////////////////////////////////
 * -------------------------------------------------------------------------
 * By: Akash Roshan
 * Date: 19-Nov-2020
 * PM ID: 119823
 * CHANGES: FIRST WRITE-UP
 * -------------------------------------------------------------------------
  ///////////////////////////////////////////////////////////////////////////
 */
function get_blocks_by_assembly(url, assembly, block_id, selectall, alloption, cluster_id, check_status) {
    if (url != '' && assembly != '' && block_id != '') {
        if (cluster_id != '') {
            if (selectall) {
                $("#" + cluster_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + cluster_id).html('<option value="0" selected>Select Cluster</option>');
            }
        }
        $("#" + block_id).select({
            placeholder: "Zones are loading..."
        });
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'assembly=' + assembly + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.block != '') {
                        if (alloption) {
                            data.block = '<option value="0" selected>All</option>' + data.block;
                        } else {
                            data.block = '<option value="" selected>Select Zone</option>' + data.block;
                        }
                        $("#" + block_id).html(data.block);
                        $("#" + block_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + block_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + block_id).html('<option value="" selected>Select Zone</option>');
                            $("#" + block_id + "-error").html('No Zone available for selected Assembly.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + block_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + block_id).html('<option value="" selected>Select Zone</option>');
                        $("#" + block_id + "-error").html('No Zone available for selected Assembly.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + block_id).select({
                    placeholder: "Select Zone"
                });
                $("#" + block_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + block_id).html('<option value="" selected>Select Zone</option>');
    }
}
/* End:
 * Function Name: get_blocks_by_assembly
 * PM ID: 119823
 */

//Function to get clusters
function get_clusters(url, block, cluster_id, selectall, alloption, village_id, check_status) {
    if (url != '' && block != '' && cluster_id != '') {
        if (village_id != '') {
            if (selectall) {
                $("#" + village_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + village_id).html('<option value="0" selected>Select Village/Ward</option>');
            }
        }
        $("#" + cluster_id).select({
            placeholder: "Clusters are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'block=' + block + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.cluster != '') {
                        if (alloption) {
                            data.cluster = '<option value="0" selected>All</option>' + data.cluster;
                        } else {
                            data.cluster = '<option value="" selected>Select Cluster</option>' + data.cluster;
                        }
                        $("#" + cluster_id).html(data.cluster);
                        $("#" + cluster_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + cluster_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
                            $("#" + cluster_id + "-error").html('No Cluster available for selected Zone.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + cluster_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
                        $("#" + cluster_id + "-error").html('No Cluster available for selected Zone.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + cluster_id).select({
                    placeholder: "Select Cluster"
                });
                $("#" + cluster_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
    }
}

//Function to get panchayats
function get_panchayats(url, block, panchayat_id, selectall, alloption, village_id, check_status) {
    if (url != '' && block != '' && panchayat_id != '') {
        if (village_id != '') {
            if (selectall) {
                $("#" + village_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + village_id).html('<option value="0" selected>Select Village/Ward</option>');
            }
        }
        $("#" + panchayat_id).select({
            placeholder: "Panchayats/Municipals are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'block=' + block + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.panchayat != '') {
                        if (alloption) {
                            data.panchayat = '<option value="0" selected>All</option>' + data.panchayat;
                        } else {
                            data.panchayat = '<option value="" selected>Select Panchayat/Municipal</option>' + data.panchayat;
                        }
                        $("#" + panchayat_id).html(data.panchayat);
                        $("#" + panchayat_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                            $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Zone.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                        $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Zone.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + panchayat_id).select({
                    placeholder: "Select Panchayat/Municipal"
                });
                $("#" + panchayat_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
    }
}

///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_panchayats_by_cluster
 * PURPOSE: Function to get panchayats by Cluster. It will help to populate the dropdown value of panchayat on changing the cluster by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the panachayat
 *  2. cluster - id of the select cluster
 *  3. panchayat_id - html element id of panchayat
 *  4. selectall - To show the default value in the village dropdown.
 *  5. alloption - To show "All" or "Select Panchayat" in the dropdown.
 *  6. village_id - html element id of panchayat
 *  7. check_status - 0/1 (To fetch the panchayat which are active)
 * RETURN VALUES:
 *   N/A
 * CALLED FROM:
 *   1. \View\Survey\children_list.ctp
  ////////////////////////CHANGE LOG/////////////////////////////////////////
 * -------------------------------------------------------------------------
 * By: Akash Roshan
 * Date: 05-November-2020
 * PM ID: 119819
 * CHANGES: FIRST WRITE-UP
 * -------------------------------------------------------------------------
  ///////////////////////////////////////////////////////////////////////////
 */
function get_panchayats_by_cluster(url, cluster, panchayat_id, selectall, alloption, village_id, check_status) {
    if (url != '' && cluster != '' && panchayat_id != '') {
        if (village_id != '') {
            if (selectall) {
                $("#" + village_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + village_id).html('<option value="0" selected>Select Village/Ward</option>');
            }
        }
        $("#" + panchayat_id).select({
            placeholder: "Panchayats/Municipals are loading..."
        });
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'cluster=' + cluster + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.panchayat != '') {
                        if (alloption) {
                            data.panchayat = '<option value="0" selected>All</option>' + data.panchayat;
                        } else {
                            data.panchayat = '<option value="" selected>Select Panchayat/Municipal</option>' + data.panchayat;
                        }
                        $("#" + panchayat_id).html(data.panchayat);
                        $("#" + panchayat_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                            $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                        $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Cluster.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + panchayat_id).select({
                    placeholder: "Select Panchayat/Municipal"
                });
                $("#" + panchayat_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
    }
}
/* End:
 * Function Name: get_panchayats_by_cluster
 * PM ID: 119819
 */
//Function to get Villages
function get_villages(url, cluster, village_id, selectall, alloption, habitation_id, check_status) {
    if (url != '' && cluster != '' && village_id != '') {
        if (habitation_id != '') {
            if (selectall) {
                $("#" + habitation_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + habitation_id).html('<option value="0" selected>Select Habitation</option>');
            }
        }
        $("#" + village_id).select({
            placeholder: "Villages/Wards are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'cluster=' + cluster + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.village != '') {
                        if (alloption) {
                            data.village = '<option value="0" selected>All</option>' + data.village;
                        } else {
                            data.village = '<option value="" selected>Select Village/Ward</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                            $("#" + village_id + "-error").html('No Village/Ward available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                        $("#" + village_id + "-error").html('No Village/Ward available for selected Cluster.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village/Ward"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
    }
}

//Function to get Villages by Block
function get_villages_by_block(url, block, village_id, selectall, alloption, habitation_id, check_status) {
    if (url != '' && block != '' && village_id != '') {
        if (habitation_id != '') {
            if (selectall) {
                $("#" + habitation_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + habitation_id).html('<option value="0" selected>Select Habitation</option>');
            }
        }
        $("#" + village_id).select({
            placeholder: "Villages/Wards are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'block=' + block + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.village != '') {
                        if (alloption == 'no_default') {
                                //Skipping to add default option in the multi select village because in the select2 it is added as option.
                        }else if (alloption) {
                            data.village = '<option value="0" selected>All</option>' + data.village;
                        } else {
                            data.village = '<option value="" selected>Select Village/Ward</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                            $("#" + village_id + "-error").html('No Village/Ward available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                        $("#" + village_id + "-error").html('No Village/Ward available for selected Cluster.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village/Ward"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
    }
}

///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_villages_by_panchayat
 * PURPOSE: Function to get Villages by Panchayat. It will help to populate the dropdown value of Villages on changing the Panchayat by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the Villages
 *  2. panchayat - id of the select panchayat
 *  3. village_id - html element id of village
 *  4. selectall - To show the default value in the habitation dropdown.
 *  5. alloption - To show "All" or "Select Village" in the dropdown.
 *  6. habitation_id - html element id of panchayat
 *  7. check_status - 0/1 (To fetch the panchayat which are active)
 * RETURN VALUES:
 *   N/A
 * CALLED FROM:
 *   1. \View\Survey\children_list.ctp
  ////////////////////////CHANGE LOG/////////////////////////////////////////
 * -------------------------------------------------------------------------
 * By: Akash Roshan
 * Date: 05-November-2020
 * PM ID: 119819
 * CHANGES: FIRST WRITE-UP
 * -------------------------------------------------------------------------
  ///////////////////////////////////////////////////////////////////////////
 */
function get_villages_by_panchayat(url, panchayat, village_id, selectall, alloption, habitation_id, check_status) {
    if (url != '' && panchayat != '' && village_id != '') {
        if (habitation_id != '') {
            if (selectall) {
                $("#" + habitation_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + habitation_id).html('<option value="0" selected>Select Habitation</option>');
            }
        }
        $("#" + village_id).select({
            placeholder: "Villages/Wards are loading..."
        });
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'panchayat=' + panchayat + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.village != '') {
                        if (alloption == 'no_default') {
                            //Skipping to add default option in the multi select village because in the select2 it is added as option.
                        } else if (alloption) {
                            data.village = '<option value="0" selected>All</option>' + data.village;
                        } else {
                            data.village = '<option value="" selected>Select Village/Ward</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                            $("#" + village_id + "-error").html('No Village/Ward available for selected Panchayat/Municipal.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
                        $("#" + village_id + "-error").html('No Village/Ward available for selected Panchayat/Municipal.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village/Ward"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village/Ward</option>');
    }
}
/* End:
 * Function Name: get_villages_by_panchayat
 * PM ID: 119819
 */
///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_schools_by_village
 * PURPOSE: Function to get Villages by Panchayat. It will help to populate the dropdown value of Villages on changing the Panchayat by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the Villages
 *  2. panchayat - id of the select panchayat
 *  3. village_id - html element id of village
 *  4. selectall - To show the default value in the habitation dropdown.
 *  5. alloption - To show "All" or "Select Village" in the dropdown.
 *  6. habitation_id - html element id of panchayat
 *  7. check_status - 0/1 (To fetch the panchayat which are active)
 * RETURN VALUES:
 *   N/A
 * CALLED FROM:
 *   1. \View\Survey\children_list.ctp
  ////////////////////////CHANGE LOG/////////////////////////////////////////
 * -------------------------------------------------------------------------
 * By: Akash Roshan
 * Date: 05-November-2020
 * PM ID: 119820
 * CHANGES: FIRST WRITE-UP
 * -------------------------------------------------------------------------
  ///////////////////////////////////////////////////////////////////////////
 */
function get_schools_by_village(url, village, school_id, selectall, alloption, check_status) {
    if (url != '' && village != '' && school_id != '') {
        
        $("#" + school_id).select({
            placeholder: "Schools are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'village=' + village + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.school != '') {
                        if (alloption) {
                            data.school = '<option value="0" selected>All</option>' + data.school;
                        } else {
                            data.school = '<option value="" selected>Select School</option>' + data.school;
                        }
                        $("#" + school_id).html(data.school);
                        $("#" + school_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + school_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + school_id).html('<option value="" selected>Select School</option>');
                            $("#" + school_id + "-error").html('No School available for selected Village/Ward.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + school_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + school_id).html('<option value="" selected>Select School</option>');
                        $("#" + school_id + "-error").html('No School available for selected Village/Ward.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + school_id).select({
                    placeholder: "Select School"
                });
                $("#" + school_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + school_id).html('<option value="" selected>Select School</option>');
    }
}
/* End:
 * Function Name: get_habitations
 * PM ID: 119820
 */

//Function to get Habitations
function get_habitations(url, village, habitation_id, selectall, alloption, check_status) {
    if (url != '' && village != '' && habitation_id != '') {
        
        $("#" + habitation_id).select({
            placeholder: "Habitations are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'village=' + village + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.habitation != '') {
                        if (alloption) {
                            data.habitation = '<option value="0" selected>All</option>' + data.habitation;
                        } else {
                            data.habitation = '<option value="" selected>Select Habitation</option>' + data.habitation;
                        }
                        $("#" + habitation_id).html(data.habitation);
                        $("#" + habitation_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + habitation_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
                            $("#" + habitation_id + "-error").html('No Habitation available for selected Village/Ward.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + habitation_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
                        $("#" + habitation_id + "-error").html('No Habitation available for selected Village/Ward.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + habitation_id).select({
                    placeholder: "Select Habitation"
                });
                $("#" + habitation_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
    }
}

//Function to get_habitations_on_basis_of_user. This function is ti get all habitation which are tagged with the selected village for the logged in user.
//This is only for Surveyor and Planning officer user and this function is used to get the habitations on change of village on capture household detail page.
function get_habitations_on_basis_of_user(url, village, habitation_id, selectall, alloption, check_status, user_id, user_type_id) {
    if (url != '' && village != '' && habitation_id != '' && user_id != '' && user_type_id != '') {
        
        $("#" + habitation_id).select({
            placeholder: "Habitations are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'village=' + village + '&check_status=' + check_status + '&user_id=' + user_id + '&user_type_id=' + user_type_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    if($.trim(data) != 'no habitation tagged failure'){
                        data = $.parseJSON(data);
                        if (data.habitation != '') {
                            if (alloption) {
                                data.habitation = '<option value="0" selected>All</option>' + data.habitation;
                            } else {
                                data.habitation = '<option value="" selected>Select Habitation</option>' + data.habitation;
                            }
                            $("#" + habitation_id).html(data.habitation);
                            $("#" + habitation_id + "-error").html('').hide();
                        } else {
                            if (selectall) {
                                $("#" + habitation_id).html('<option value="0" selected>All</option>');
                            } else {
                                $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
                                $("#" + habitation_id + "-error").html('No Habitation available for selected Village/Ward.').show();
                            }
                        }
                    }else{
                        if (selectall) {
                            $("#" + habitation_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
                            $("#" + habitation_id + "-error").html('No Habitation tagged to selected Village/Ward for you.').show();
                            alert('No Habitation tagged to selected Village/Ward for you.');  //Need to check and change why "#" + habitation_id + "-error" does npot exist in html.
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + habitation_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
                        $("#" + habitation_id + "-error").html('No Habitation available for selected Village/Ward.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + habitation_id).select({
                    placeholder: "Select Habitation"
                });
                $("#" + habitation_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + habitation_id).html('<option value="" selected>Select Habitation</option>');
    }
}

//Function to show fields for User Areas
function set_user_area_fields(user) {
    //BOC: Made changes to enable/disable the area according to the hierarchy on Add/Edit User Area module. By Akash Roshan On 18-November-2020 PM ID: 119820
    if (user != '') {
        var selected_user = $('#user').select2('data')[0].name;//Fetching label of the select value.
        if (selected_user.toLowerCase().indexOf('- district level') != -1){
            //District Officer
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', true);
            $("#village").attr('disabled', true);
            $("#school").attr('disabled', true);
        } else if (selected_user.toLowerCase().indexOf('- zone level') != -1 || selected_user.toLowerCase().indexOf('- monitoring officer') != -1) {
            //Block Officer and Monitoring officer
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#village").attr('disabled', true);
            $("#school").attr('disabled', true);
        } else if (selected_user.toLowerCase().indexOf('- surveyor') != -1 || selected_user.toLowerCase().indexOf('- planning officer') != -1) {
            //Planning Officer and Surveyor
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#village").attr('disabled', false);
            $("#school").attr('disabled', false);
        } else {
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#village").attr('disabled', false);
            $("#school").attr('disabled', false);
        }
    }
    //EOC: Made changes to enable/disable the area according to the hierarchy on Add/Edit User Area module. By Akash Roshan On 18-November-2020 PM ID: 119820
}

//Function to make email and contact mandatory for state, district and zone level (Added by Arihant Jain on 19-Oct-2021 PM ID: 125348)
function set_email_contact_validation(user_type_id) {
    if (user_type_id != '') {
        //for state, district and block level user
        if (user_type_id == '2' || user_type_id == '3' || user_type_id == '4'){
            $("#email").removeAttr('data-rule-notrequiredemail');
            $("#contact_no").removeAttr('data-rule-notrequiredmobile');
            $("#email").attr('data-rule-email', 'true');
            $("#contact_no").attr('data-rule-mobile', 'true');
        } else {
            $("#email").removeAttr('data-rule-email');
            $("#contact_no").removeAttr('data-rule-mobile');
            $("#email").attr('data-rule-notrequiredemail', 'true');
            $("#contact_no").attr('data-rule-notrequiredmobile', 'true');
        }
    }
}

//Functiont o mark notification status as read
function mark_notification_read(url, id, redirectURL, status) {
    if (url != '' && id != '' && status != '1') {
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: '',
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if (data) {
                    data = $.parseJSON(data);
                    if (!data.error) {
                        $("#header_notification_" + id).css("background-color", "#f7f7f7");
                        $("#notification_" + id).css("background-color", "#f7f7f7");

                        if ($.isNumeric(data.unread) != '') {
                            $("#notice-count").html(data.unread);
                            $("#inner-notice-count").html(data.unread);
                        }
                    }
                    if (redirectURL != '') {
                        window.location.href = redirectURL;
                    }
                }
            }
        });
    } else if (redirectURL != '') {
        window.location.href = redirectURL;
    }
}

//Function to generate Panchayat ID
function generate_panchayat_id(url, district, block) {
    if (url != '' && district != '' && block != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#"+district).val();
        var block_id = $("#"+block).val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.id != '') {
                        $("#panchayat_number").val(data.id);
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

//Function to generate Village ID
function generate_village_id(url, district, block) {
    if (url != '' && district != '' && block != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#"+district).val();
        var block_id = $("#"+block).val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.id != '') {
                        $("#village_number").val(data.id);
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

//Function to generate Habitation/Tola ID
function generate_habitation_id(url, district, block) {
    if (url != '' && district != '' && block != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#"+district).val();
        var block_id = $("#"+block).val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.id != '') {
                        $("#habitation_number").val(data.id);
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

//Function to generate Child Center ID
function generate_child_center_id(url, district, block, panchayat, village, habitation) {
    if (url != '' && district != '' && block != '' && panchayat != '' && village != '' && habitation != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#"+district).val();
        var block_id = $("#"+block).val();
        var panchayat_id = $("#"+panchayat).val();
        var village_id = $("#"+village).val();
        var habitation_id = $("#"+habitation).val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id + '&panchayat=' + panchayat_id + '&village=' + village_id + '&habitation=' + habitation_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.id != '') {
                        $("#center_number").val(data.id);
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

//Function to generate Women Center ID
function generate_women_center_id(url, district, block, panchayat, village, habitation) {
    if (url != '' && district != '' && block != '' && panchayat != '' && village != '' && habitation != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#"+district).val();
        var block_id = $("#"+block).val();
        var panchayat_id = $("#"+panchayat).val();
        var village_id = $("#"+village).val();
        var habitation_id = $("#"+habitation).val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id + '&panchayat=' + panchayat_id + '&village=' + village_id + '&habitation=' + habitation_id,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.id != '') {
                        $("#center_number").val(data.id);
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

//Function to update Summary Dashboard Data
function update_dashboard_data(url, type, redirectUrl, tab) {
    if (url != '' && type != '' && redirectUrl != '') {
        
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        
        var district_id = $("#district").val();
        var block_id = $("#block").val();
        var age_group = $("#agegroup").val();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id + '&agegroup=' + age_group + '&type=' + type,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) == 'success') {
                    location.reload();
                    window.location.href = redirectUrl + '#' + type + tab +'_placeholder';
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    }
}

function apply_dashboard_filter(url, selection_id, type) {
    
    var district_value = 0;
    var block_value = 0;
    var age_group_value = '';
    
    if (type == 'district'){
        district_value = selection_id;
        if ($("#age_group").length > 0) {
                age_group_value = $("#age_group").val();;
        }
    } else if (type == 'block'){
        district_value = $("#district").val();;
        block_value = selection_id;
        if ($("#age_group").length > 0) {
                age_group_value = $("#age_group").val();;
        }
    } else if(type == 'age_group'){
        age_group_value = selection_id;
        district_value = $("#district").val();;
        block_value = $("#block").val();;
    }
    
    var form_start = '<form action="' + url + '" method="post">';
    var form_end = '</form>';

    var hidden_field = '';
    hidden_field += '<input type="text" name="district" value="' + district_value + '" />'
    hidden_field += '<input type="text" name="block" value="' + block_value + '" />'
        
    if (age_group_value != '') {
        hidden_field += '<input type="text" name="age_group" value="' + age_group_value + '" />'
    }

    if (hidden_field != '') {
            hidden_field += '<input type="text" name="filter" value="1" />';
    }

    var form = $(form_start + hidden_field + form_end);
	
	/*var form = $('<form action="' + url + '" method="post"></form>');
    if(district_value == 0){
        var form = $('<form action="' + url + '" method="post"></form>');
    }else{
        var form = $('<form action="' + url + '" method="post">' +
      '<input type="text" name="filter" value="1" />' +
      '<input type="text" name="district" value="' + district_value + '" />' +
      '<input type="text" name="block" value="' + block_value + '" />' +
      '</form>');
    }*/
    
    $('body').append(form);
    form.submit();
}

function apply_oosc_planning_Dashboard_filter(url, selection_id, type) {
    
    var district_value = 0;
    var block_value = 0;
    var agegroup_value = 0;
    
    if(type == 'district'){
        district_value = selection_id;
        agegroup_value = $("#agegroup").val();
    }else if(type == 'block'){
        district_value = $("#district").val();
        block_value = selection_id;
        agegroup_value = $("#agegroup").val();
    }else if(type == 'agegroup'){
        district_value = $("#district").val();
        block_value = $("#block").val();
        agegroup_value = selection_id;
    }
    
    var form = $('<form action="' + url + '" method="post">' +
      '<input type="text" name="filter" value="1" />' +
      '<input type="text" name="district" value="' + district_value + '" />' +
      '<input type="text" name="block" value="' + block_value + '" />' +
      '<input type="text" name="agegroup" value="' + agegroup_value + '" />' +
      '</form>');
    
    $('body').append(form);
    form.submit();
    
}

//function added to enable drill-down listing on survey progress dashboard
function apply_survey_progress_dashboard_filter(url, selection_id, type) {
    var district_value = 0;
    var block_value = 0;
    var village_value = 0;
    var survey_year = 0;
    var date_range = 0;
    
    if(type == 'district'){
        district_value = selection_id;
        survey_year = $("#survey_year").val();
        date_range = $("#date_range_village_dashboard").val();
    }else if(type == 'block'){
        district_value = $("#district").val();
        block_value = selection_id;
        survey_year = $("#survey_year").val();
        date_range = $("#date_range_village_dashboard").val();
    }else if(type == 'village'){
        district_value = $("#district").val();
        block_value = $("#block").val();
        village_value = selection_id;
        survey_year = $("#survey_year").val();
        date_range = $("#date_range_village_dashboard").val();
    }
    
    var form = $('<form action="' + url + '" method="post">' +
      '<input type="text" name="filter" value="1" />' +
      '<input type="text" name="district" value="' + district_value + '" />' +
      '<input type="text" name="block" value="' + block_value + '" />' +
      '<input type="text" name="village" value="' + village_value + '" />' +
      '<input type="text" name="survey_year" value="' + survey_year + '" />' +
      '<input type="text" name="date_range" value="' + date_range + '" />' +
      '</form>');
    
    $('body').append(form);
    form.submit();
    
}

function reset_filter(url) {
    var form = $('<form action="' + url + '" method="post">' +
      '<input type="text" name="reset" value="1" />' +
      '</form>');
    $('body').append(form);
    form.submit();
}

//Function to get Assemblies by District through disecodes mapping (Arihant Jain on 09-March-2021)
function get_assemblies_by_district_through_disecodes(url, district, assembly_id, selectall, alloption, block_id, check_status) {
    if (url != '' && district != '' && assembly_id != '') {
        if (block_id != '') {
            if (selectall) {
                $("#" + block_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + block_id).html('<option value="0" selected>Select Block</option>');
            }
        }
        $("#" + assembly_id).select({
            placeholder: "Assemblies are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.assembly != '') {
                        if (alloption) {
                            data.assembly = '<option value="0" selected>All</option>' + data.assembly;
                        } else {
                            data.assembly = '<option value="" selected>Select Assembly</option>' + data.assembly;
                        }
                        $("#" + assembly_id).html(data.assembly);
                        $("#" + assembly_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + assembly_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
                            $("#" + assembly_id + "-error").html('No Assembly available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + assembly_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
                        $("#" + assembly_id + "-error").html('No Assembly available for selected District.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + assembly_id).select({
                    placeholder: "Select Assembly"
                });
                $("#" + assembly_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + assembly_id).html('<option value="" selected>Select Assembly</option>');
    }
}

//Function to get Assemblies by District through disecodes mapping (Saurav Choudhary on 16-March-2021)
function get_cdblocks_by_district_through_disecodes(url, district, cdblock_id, selectall, alloption, block_id, check_status) {
    if (url != '' && district != '' && cdblock_id != '') {
        if (block_id != '') {
            if (selectall) {
                $("#" + block_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + block_id).html('<option value="0" selected>Select Block</option>');
            }
        }
        $("#" + cdblock_id).select({
            placeholder: "CD Blocks are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.cdblock != '') {
                        if (alloption) {
                            data.cdblock = '<option value="0" selected>All</option>' + data.cdblock;
                        } else {
                            data.cdblock = '<option value="" selected>Select CD Block</option>' + data.cdblock;
                        }
                        $("#" + cdblock_id).html(data.cdblock);
                        $("#" + cdblock_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + cdblock_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + cdblock_id).html('<option value="" selected>Select CD Block</option>');
                            $("#" + cdblock_id + "-error").html('No CD Blocks available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + cdblock_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + cdblock_id).html('<option value="" selected>Select CD Block</option>');
                        $("#" + cdblock_id + "-error").html('No CD Blocks available for selected District.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + cdblock_id).select({
                    placeholder: "Select Assembly"
                });
                $("#" + cdblock_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + cdblock_id).html('<option value="" selected>Select CD Block</option>');
    }
}


//Function to get Clusters by Block through disecodes mapping (Arihant Jain on 09-March-2021)
function get_clusters_by_block_through_disecodes(url, block, cluster_id, selectall, alloption, panchayat_id, check_status) {
    if (url != '' && block != '' && cluster_id != '') {
        if (panchayat_id != '') {
            if (selectall) {
                $("#" + panchayat_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + panchayat_id).html('<option value="0" selected>Select Panchayat/Municipal</option>');
            }
        }
        $("#" + cluster_id).select({
            placeholder: "Clusters are loading..."
        });
        
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'block=' + block + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.cluster != '') {
                        if (alloption) {
                            data.cluster = '<option value="0" selected>All</option>' + data.cluster;
                        } else {
                            data.cluster = '<option value="" selected>Select Cluster</option>' + data.cluster;
                        }
                        $("#" + cluster_id).html(data.cluster);
                        $("#" + cluster_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + cluster_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
                            $("#" + cluster_id + "-error").html('No Cluster available for selected Block.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + cluster_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
                        $("#" + cluster_id + "-error").html('No Cluster available for selected Block.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + cluster_id).select({
                    placeholder: "Select Cluster"
                });
                $("#" + cluster_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + cluster_id).html('<option value="" selected>Select Cluster</option>');
    }
}

//Function to get panchayats by block through disecodes mapping (Arihant Jain on 09-March-2021)
function get_panchayats_by_block_through_disecodes(url, block, panchayat_id, selectall, alloption, village_id, check_status) {
    if (url != '' && block != '' && panchayat_id != '') {
        if (village_id != '') {
            if (selectall) {
                $("#" + village_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + village_id).html('<option value="0" selected>Select Village/Ward</option>');
            }
        }
        $("#" + panchayat_id).select({
            placeholder: "Panchayats/Municipals are loading..."
        });
        if (check_status != '0') {
            check_status = 1;
        }
        //Show loader and its overlay
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: url,
            data: 'block=' + block + '&check_status=' + check_status,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if ($.trim(data) != 'failure') {
                    data = $.parseJSON(data);
                    if (data.panchayat != '') {
                        if (alloption) {
                            data.panchayat = '<option value="0" selected>All</option>' + data.panchayat;
                        } else {
                            data.panchayat = '<option value="" selected>Select Panchayat/Municipal</option>' + data.panchayat;
                        }
                        $("#" + panchayat_id).html(data.panchayat);
                        $("#" + panchayat_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                            $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Block.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
                        $("#" + panchayat_id + "-error").html('No Panchayat/Municipal available for selected Block.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + panchayat_id).select({
                    placeholder: "Select Panchayat/Municipal"
                });
                $("#" + panchayat_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat/Municipal</option>');
    }
}

