/* ------------------------------------------------------------------------------
*
*  # Select2 selects
*
*  Specific JS code additions for form_select2.html page
*
*  Version: 1.1
*  Latest update: Nov 20, 2015
*
* ---------------------------------------------------------------------------- */

$(function() {
    //Generate Select2 dropdown
		
    if ($('.select').length > 0) {
        $('.select').select2(); 
    }
	
	if ($('.select_tabular').length > 0) {
        $('.select_tabular').select2({width: '200px'}); 
    }
	
	if ($('.user_select').length > 0) {
		$(".user_select").select2({
			ajax: {
				url: $("#user_select_url").val(),
				dataType: 'json',
				delay: 250,
				data: function (params) {
					return {
					  search: params.term,
					};
				},
				processResults: function (data, params) {                  
					return {
						results: data.items,
					};
				},
				cache: true
			},
			escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: 1,
            templateResult: formatRepo, // omitted for brevity, see the source of this page
            templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
		});
	}
    
    // Format displayed data
    function formatRepo (repo) {
        if (repo.loading) return repo.name;

        var markup = "<div class='select2-result-repository__title'>" + repo.name + "</div>";

        return markup;
    }

    // Format selection
    function formatRepoSelection (repo) {
        return repo.name;
    }
});
