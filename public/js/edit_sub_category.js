$(document).ready(function(){
	load_category();
});
function load_category(){
	var service = $("#service_type").val();

    var service_name = $("#service_name").val();
    //alert(service_name);
   	var token = $("#token").val();
    //var url = "<?php echo url('service_wise_cat_load_user'); ?>";

    $.ajax({
        _token: token,
        url: '../edit_sub_cat_load',
        method: "POST",
        data: {
            _token: token,
            service_name: service_name
        },
        success: function(data) {

        	$("#category_name").append($("<option />").val('').text('--select one--'));
        	$.each(JSON.parse(data),function(index,element){
        		
        		$("#category_name").append($("<option />").val(element.name).text(element.name));

        	});
        	
           
        }
    });
       
}