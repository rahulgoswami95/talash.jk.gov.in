/* ------------------------------------------------------------------------------
*
*  # Modal dialogs and extensions
*
*  Specific JS code additions for components_modals.html page
*
*  Version: 1.1
*  Latest update: Jul 5, 2016
*
* ---------------------------------------------------------------------------- */

$(function() {
    // Prompt
    $('a[id^=close_bill_]').on('click', function() {
        var url = $(this).attr("data-url");
        swal({
            title: "Bill Close!",
            text: "Bill Amount and Receipts Amount are not equal. Do you want to close bill manually? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Close Bill!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;

            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
     // Prompt
    $('a[id^=close_receipt_]').on('click', function() {
        var url = $(this).attr("data-url");
        swal({
            title: "Close Receipt!",
            text: "Do you want to close receipt? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Close Receipt!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;

            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
    // Prompt for Cancel Bill
    $('a[id^=cancel_bill_]').on('click', function() {
        var url = $(this).attr("data-url");
        swal({
            title: "Cancel Bill",
            text: "Are you sure ? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Cancel Bill!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;
            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
    // Prompt for Cancel Case
    $('a[id^=cancel_case_]').on('click', function() {
        var url = $(this).attr("data-url");
        var case_ref_no = $(this).attr("data-case");
        swal({
            title: "Cancel Case - "+case_ref_no,
            text: "Are you sure ? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Cancel Case!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;
            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
    
    // Prompt for Un-Cancel Case
    $('a[id^=uncancel_case_]').on('click', function() {
        var url = $(this).attr("data-url");
        var case_ref_no = $(this).attr("data-case");
        swal({
            title: "Un-Cancel Case - "+case_ref_no,
            text: "Are you sure ? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Un-Cancel Case!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;
            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
    
    // Prompt for Unclose/Unlock Case
    $('a[id=unclose_case]').on('click', function() {
        var url = $(this).attr("data-url");
        var case_ref_no = $(this).attr("data-case");
        swal({
            title: "Unlock Case - "+case_ref_no,
            text: "Are you sure ? If so, please input remarks below.",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, Unlock Case!",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;
            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });    
    
    // Prompt
    $('a[id^=tat_missed_remarks_]').on('click', function() {
        var url = $(this).attr("data-url");
        var n = url.lastIndexOf('/');
	var result = url.substring(n + 1);
	var prefix = '';
	if (result == 'ila') {
	    prefix = 'ISR ';
	} else if (result == 'lor') {
	    prefix = 'LoR ';
	} else if (result == 'fsr') {
	    prefix = 'FSR ';
	} else if (result == 'survey') {
	    prefix = 'Survey ';
	} else if (result == 'allocation') {
	    prefix = 'Allocation ';
	}
        swal({
            title: prefix + "TAT Missed Remarks",
            text: "Enter Reason for TAT Missed",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Submit",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;

            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
    
    // Prompt for capturing remarks of Admin
    $('a[id^=admin_remarks]').on('click', function() {
        var url = $(this).attr("data-url");
        var case_ref_no = $(this).attr("data-case");
        var type = $(this).attr("data-type");
        
	var prefix = '';
	if (type == 'ila') {
	    prefix = 'ISR Generation';
	} else if (type == 'lor') {
	    prefix = 'LoR Generation';
	} else if (type == 'fsr') {
	    prefix = 'FSR Generation';
	} else if (type == 'doc') {
	    prefix = 'Document Tracker';
	} else if (type == 'sr') {
	    prefix = 'Status Report Generation';
	} else if (type == 'edit_case') {
	    prefix = 'Edit Case';
	} else if (type == 'go_back') {
	    prefix = 'Going Back to Previous Stage';
	}
        swal({
            title: case_ref_no + " - Admin Remark for " + prefix,
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Submit",
            animation: "slide-from-top",
        },
        function(inputValue){
            if (inputValue === false)
                return false;

            if (inputValue === "") {
                swal.showInputError("Please input remarks!");
                return false;
            } else {
                if (url != '') {
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: 'remark='+inputValue,
                        success: function(data) {
                            if (data != '') {
                                data = $.parseJSON(data);
                                if (data.redirect != '') {
                                    window.location.href = data.redirect;
                                }
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError){
                            //do nothing
                        }
                    });
                }
            }
        });
    });
});
