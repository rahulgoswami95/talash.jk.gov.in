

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
    $("#scheduleExport").hide();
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
            placeholder: "Blocks are loading..."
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
                            data.block = '<option value="" selected>Select Block</option>' + data.block;
                        }
                        $("#" + block_id).html(data.block);
                        $("#" + block_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + block_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + block_id).html('<option value="" selected>Select Block</option>');
                            $("#" + block_id + "-error").html('No Block available for selected District.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + block_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + block_id).html('<option value="" selected>Select Block</option>');
                        $("#" + block_id + "-error").html('No Block available for selected District.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + block_id).select({
                    placeholder: "Select Block"
                });
                $("#" + block_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + block_id).html('<option value="" selected>Select Block</option>');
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
 *  6. block_id - html element id of block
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
/* End:
 * Function Name: get_assembly
 * PM ID: 119823
 */

///////////////////////////////////////////////////////////////////////////
/* Start:
 * Function Name: get_blocks_by_assembly
 * PURPOSE: Function to get blocks by Assembly. It will help to populate the dropdown value of block on changing the assembly by AJAX.
 * PARAMETERS:
 *  1. url - Ajax URL to fetch the panachayat
 *  2. assembly - id of the select assembly
 *  3. block_id - html element id of block
 *  4. selectall - To show the default value in the cluster dropdown.
 *  5. alloption - To show "All" or "Select Block" in the dropdown.
 *  6. cluster_id - html element id of block
 *  7. check_status - 0/1 (To fetch the block which are active)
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
            placeholder: "Blocks are loading..."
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
                            data.block = '<option value="" selected>Select Block</option>' + data.block;
                        }
                        $("#" + block_id).html(data.block);
                        $("#" + block_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + block_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + block_id).html('<option value="" selected>Select Block</option>');
                            $("#" + block_id + "-error").html('No Block available for selected Assembly.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + block_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + block_id).html('<option value="" selected>Select Block</option>');
                        $("#" + block_id + "-error").html('No Block available for selected Assembly.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + block_id).select({
                    placeholder: "Select Block"
                });
                $("#" + block_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + block_id).html('<option value="" selected>Select Block</option>');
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
                $("#" + village_id).html('<option value="0" selected>Select Village</option>');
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

//Function to get panchayats
function get_panchayats(url, block, panchayat_id, selectall, alloption, village_id, check_status) {
    if (url != '' && block != '' && panchayat_id != '') {
        if (village_id != '') {
            if (selectall) {
                $("#" + village_id).html('<option value="0" selected>All</option>');
            } else {
                $("#" + village_id).html('<option value="0" selected>Select Village</option>');
            }
        }
        $("#" + panchayat_id).select({
            placeholder: "Panchayats are loading..."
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
                            data.panchayat = '<option value="" selected>Select Panchayat</option>' + data.panchayat;
                        }
                        $("#" + panchayat_id).html(data.panchayat);
                        $("#" + panchayat_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
                            $("#" + panchayat_id + "-error").html('No Panchayat available for selected Block.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
                        $("#" + panchayat_id + "-error").html('No Panchayat available for selected Block.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + panchayat_id).select({
                    placeholder: "Select Panchayat"
                });
                $("#" + panchayat_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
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
                $("#" + village_id).html('<option value="0" selected>Select Village</option>');
            }
        }
        $("#" + panchayat_id).select({
            placeholder: "Panchayats are loading..."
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
                            data.panchayat = '<option value="" selected>Select Panchayat</option>' + data.panchayat;
                        }
                        $("#" + panchayat_id).html(data.panchayat);
                        $("#" + panchayat_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
                            $("#" + panchayat_id + "-error").html('No Panchayat available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + panchayat_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
                        $("#" + panchayat_id + "-error").html('No Panchayat available for selected Cluster.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + panchayat_id).select({
                    placeholder: "Select Panchayat"
                });
                $("#" + panchayat_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + panchayat_id).html('<option value="" selected>Select Panchayat</option>');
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
            placeholder: "Villages are loading..."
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
                            data.village = '<option value="" selected>Select Village</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village</option>');
                            $("#" + village_id + "-error").html('No Village available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village</option>');
                        $("#" + village_id + "-error").html('No Village available for selected Cluster.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village</option>');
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
            placeholder: "Villages are loading..."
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
                        if (alloption) {
                            data.village = '<option value="0" selected>All</option>' + data.village;
                        } else {
                            data.village = '<option value="" selected>Select Village</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village</option>');
                            $("#" + village_id + "-error").html('No Village available for selected Cluster.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village</option>');
                        $("#" + village_id + "-error").html('No Village available for selected Cluster.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village</option>');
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
            placeholder: "Villages are loading..."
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
                            data.village = '<option value="" selected>Select Village</option>' + data.village;
                        }
                        $("#" + village_id).html(data.village);
                        $("#" + village_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + village_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + village_id).html('<option value="" selected>Select Village</option>');
                            $("#" + village_id + "-error").html('No Village available for selected Panchayat.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + village_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + village_id).html('<option value="" selected>Select Village</option>');
                        $("#" + village_id + "-error").html('No Village available for selected Panchayat.').show();
                    }
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + village_id).select({
                    placeholder: "Select Village"
                });
                $("#" + village_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + village_id).html('<option value="" selected>Select Village</option>');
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
                            $("#" + school_id + "-error").html('No School available for selected Village.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + school_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + school_id).html('<option value="" selected>Select School</option>');
                        $("#" + school_id + "-error").html('No School available for selected Village.').show();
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
 * Function Name: get_schools_by_village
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
                            data.habitation = '<option value="" selected>Select Tola</option>' + data.habitation;
                        }
                        $("#" + habitation_id).html(data.habitation);
                        $("#" + habitation_id + "-error").html('').hide();
                    } else {
                        if (selectall) {
                            $("#" + habitation_id).html('<option value="0" selected>All</option>');
                        } else {
                            $("#" + habitation_id).html('<option value="" selected>Select Tola</option>');
                            $("#" + habitation_id + "-error").html('No Tola available for selected Village.').show();
                        }
                    }
                } else {
                    if (selectall) {
                        $("#" + habitation_id).html('<option value="0" selected>All</option>');
                    } else {
                        $("#" + habitation_id).html('<option value="" selected>Select Tola</option>');
                        $("#" + habitation_id + "-error").html('No Tola available for selected Village.').show();
                    }

                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#" + habitation_id).select({
                    placeholder: "Select Tola"
                });
                $("#" + habitation_id + "-error").html("Some error occurred. Please try after some time.").show();
            }
        });
    } else {
        $("#" + habitation_id).html('<option value="" selected>Select Tola</option>');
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
            $("#cluster").attr('disabled', true);
            $("#panchayat").attr('disabled', true);
            $("#village").attr('disabled', true);
            $("#habitation").attr('disabled', true);
            $("#school").attr('disabled', true);
        } else if (selected_user.toLowerCase().indexOf('- block level') != -1) {
            //Block Officer
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#cluster").attr('disabled', true);
            $("#panchayat").attr('disabled', true);
            $("#village").attr('disabled', true);
            $("#habitation").attr('disabled', true);
            $("#school").attr('disabled', true);
        } else if (selected_user.toLowerCase().indexOf('- cluster level') != -1 || selected_user.toLowerCase().indexOf('- monitoring officer') != -1) {
            //Cluster and Monitoring Officer
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#cluster").attr('disabled', false);
            $("#panchayat").attr('disabled', true);
            $("#village").attr('disabled', true);
            $("#habitation").attr('disabled', true);
            $("#school").attr('disabled', true);
        } else if (selected_user.toLowerCase().indexOf('- surveyor') != -1 || selected_user.toLowerCase().indexOf('- planning officer') != -1) {
            //Planning Officer and Surveyor
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#cluster").attr('disabled', false);
            $("#panchayat").attr('disabled', false);
            $("#village").attr('disabled', false);
            $("#habitation").attr('disabled', false);
            $("#school").attr('disabled', false);
        } else {
            $("#district").attr('disabled', false);
            $("#block").attr('disabled', false);
            $("#cluster").attr('disabled', false);
            $("#panchayat").attr('disabled', false);
            $("#village").attr('disabled', false);
            $("#habitation").attr('disabled', false);
            $("#school").attr('disabled', false);
        }
        
    }
    //EOC: Made changes to enable/disable the area according to the hierarchy on Add/Edit User Area module. By Akash Roshan On 18-November-2020 PM ID: 119820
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
        $.ajax({
            type: "POST",
            url: url,
            data: 'district=' + district_id + '&block=' + block_id + '&type=' + type,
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

function reset_filter(url) {
    var form = $('<form action="' + url + '" method="post">' +
      '<input type="text" name="reset" value="1" />' +
      '</form>');
    $('body').append(form);
    form.submit();
}