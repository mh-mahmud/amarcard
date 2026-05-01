$(document).ready(function(){
	$("#service_type").select2();
    $('#toggle-demo').bootstrapToggle('off')
   // $("#root_cause").select2();
   noStatus();
   load_dept();
   load_category();
  
});
function load_category(){
    var service = $("#service_type").val();

    var service_name = $("#service_type").val();
    //alert(service_name);
    var token = $("#token").val();
    //var url = "<?php echo url('service_wise_cat_load_user'); ?>";

    $.ajax({
        _token: token,
        url: '../service_wise_cat_load_user_edit',
        method: "POST",
        data: {
            _token: token,
            service_name: service_name
        },
        success: function(data) {
            $("#ticket_category").empty();
            $("#ticket_category").append($("<option />").val('').text('--select one--'));
            $.each(JSON.parse(data),function(index,element){
                
                $("#ticket_category").append($("<option />").val(element.name).text(element.name));

            });
            
           
        }
    });
       
}

function load_sub_cat(){
    var category_name = $("#ticket_category").val();
    var token = $("#token").val();
    //var url = "<?php echo url('service_wise_subcat_load_user'); ?>";

    $.ajax({
        _token: token,
        url: '../service_wise_subcat_load_user_edit',
        method: "POST",
        data: {
            _token: token,
            category_name: category_name
        },
        success: function(data) {
            $("#ticket_sub_category").empty();
            $("#ticket_sub_category").append($("<option />").val('').text('--select one--'));
            $.each(JSON.parse(data),function(index,element){
                $("#ticket_sub_category").append($("<option />").val(element.name).text(element.name));
            });
        }
    });

}
function load_device(){
	var ticket_for = $("input[type='radio'][name='ticket_for']:checked").val();
	var client_id = $("#last_id").val();
	//alert(ticket_for);
	$.ajax({
		type:'GET',
		url:'../load_device',
		data:{
			ticket_for:ticket_for,
			client_id:client_id
		},
		dataType:'json',
		success:function(data){
			$.each(data,function(index,element){
				
				$("#device_name").empty();
				$("#device_ip").empty();
				$("#device_port").empty();
				$("#device_name").text(element.NAME);
				$("#device_ip").text(element.ip);
				$("#device_port").text(element.PORT);

				
			});
		}
	});

}

function noStatus(){
	//var status = $("#check_status").val();

	//conlose.log(status);
	//alert(no_status);
	if ($('#check_status').is(":checked"))
	{	
		$("#sw_port").addClass('hidden');
		$("#mac_f").addClass('hidden');
		$("#conv_type").addClass('hidden');
		$("#mac_l").addClass('hidden');
		$("#mc_typ").addClass('hidden');
		$("#pwr").addClass('hidden');
		$("#pwr_r").addClass('hidden');
		$("#rst").addClass('hidden');
        $("#check_status").val('Yes');
	  
	}else{

		$("#sw_port").removeClass('hidden');
		$("#mac_f").removeClass('hidden');
		$("#conv_type").removeClass('hidden');
		$("#mac_l").removeClass('hidden');
		$("#mc_typ").removeClass('hidden');
		$("#pwr").removeClass('hidden');
		$("#pwr_r").removeClass('hidden');
		$("#rst").removeClass('hidden');
        $("#check_status").val('No');
	}

}

function upload_file(){


	//var file_data = $('#fileName').prop('files')[0]; 
	var property = document.getElementById("fileName").files[0];
    console.log(property);
	//alert(property);
	var token = $('#token').val();  
    var form_data = new FormData();                  
    form_data.append("file", property);
    form_data.append("_token", token);
    //alert(form_data);  
	$.ajax({
		type:'POST',
		url:'../upload_file',
		data:form_data,
		cache: false,
        contentType: false,
        processData: false,
		
		success: function(data){
			
			//console.log(data.data_view_file);
			$("#file_name").text(data.data_view_file);
			$("#file_url").val(data.data_view_file);
            return false;
			
		}
	});
}
function upload_addinfo(){
   // alert('hello');

    //var file_data = $('#fileName').prop('files')[0]; 
    var solution = $("#solution").val();
    if (solution == '' || solution == undefined) {
        //$("#addinfo_solution").text(This f)
        $("#addinfo_solution").text('');
        var message = "This field is required";
        $("#addinfo_solution").text(message);
        $("#addinfoName").val('');
    }else{
    var property = document.getElementById("addinfoName").files[0];
        //alert(property);
        var token = $('#token').val();  
        var form_data = new FormData();                  
        form_data.append("file", property);
        form_data.append("_token", token);
        //alert(form_data);  
        $.ajax({
            type:'POST',
            url:'../upload_file',
            data:form_data,
            cache: false,
            contentType: false,
            processData: false,
            
            success: function(data){
                
                console.log(data.data_view_file);
                $("#addinfo_name").text(data.data_view_file);
                $("#addinfo_url").val(data.data_view_file);
                
            }
        });
    }
}

function upload_resolution(){
   // alert('hello');

    //var file_data = $('#fileName').prop('files')[0]; 
    var property = document.getElementById("resolutionfiles").files[0];
    //alert(property);
    var token = $('#token').val();  
    var form_data = new FormData();                  
    form_data.append("file", property);
    form_data.append("_token", token);
    //alert(form_data);  
    $.ajax({
        type:'POST',
        url:'../upload_file',
        data:form_data,
        cache: false,
        contentType: false,
        processData: false,
        
        success: function(data){
            
            console.log(data.data_view_file);
            $("#resolution_name").text(data.data_view_file);
            $("#resolution_url").val(data.data_view_file);
            
        }
    });
}
function upload_root(){
   // alert('hello');

    //var file_data = $('#fileName').prop('files')[0]; 
    var property = document.getElementById("rootcfile").files[0];
    //alert(property);
    var token = $('#token').val();  
    var form_data = new FormData();                  
    form_data.append("file", property);
    form_data.append("_token", token);
    //alert(form_data);  
    $.ajax({
        type:'POST',
        url:'../upload_file',
        data:form_data,
        cache: false,
        contentType: false,
        processData: false,
        
        success: function(data){
            
            console.log(data.data_view_file);
            $("#root_name").text(data.data_view_file);
            $("#root_url").val(data.data_view_file);
            
        }
    });
}
function toggleState(item){
   if(item == "ON"){
      	$("#btn").val('OFF');
     	$("#btn").css('background','#000');
     	$("#btn").css('color','#FFF');     
   }if(item == "OFF") {
      	$("#btn").val('ON');
      	$("#btn").css('background','green');
      	$("#btn").css('color','#FFF');
   }
}

function show_field(){
    var status = $("#status").val();
    if (status != "Solved") {
        alert('Select TCT status to Solved followed by updating Resolution Type prior Closing');
    }else{
    
        $("#rt_cause").removeClass('hidden');
        //$("#resolution_t").removeClass('hidden');
        
        $("#btn_close").empty();
        $("#btn_close").append("<button type=\"button\" class=\"btn btn-primary\" id=\"updateticket\" onClick=\"update_ticket();\" style=\"width: 100%\" >Close</button>");
    }
}

function solution_field(){

    /*var newdiv = document.createElement('div');
    newdiv.innerHTML = "<label class=\"control-label col-md-3\">"+'02-10 00:00:00'+"</label>"
                            +"<label class=\"control-label col-md-2\">"+'User'+"</label>"
                            +"<div class=\"col-md-7\" id=\"suprt\">"
                            +"<input class=\"form-control\" type=\"text\" name=\"\" id=\"su\" placeholder=\"Add Information\" value=\"update somthing\">"
                            +"</div>";
    document.getElementById(soltn).appendChild(newdiv);*/

	$("#sprt").removeClass('hidden');
	//$("#sprt2").removeClass('hidden');

}

function save_ticket(){

    var resolution_user_name = $("#rt_user_name").val();
    var addinfo_url = $("#addinfo_url").val();
    console.log(addinfo_url);
    //return false;
    var resolution_url = $("#resolution_url").val();
    var resolution_type = $("#resolution_type").val();
    var send_sms = $("#send_sms").val();
    var refer_tct = $("#refer_tct").val(); 
    var source = $("#source").val();
    var status = $("#status").val();
    var etr = $("#etr").val();
    var cp_access_time = $("#cp_access_time").val();
    var work_str_time = $("#work_str_time").val();
    var restoration_time = $("#restoration_time").val();
    var last_insert_id = $("#last_insert_id").val();
    var sln_attachment = $("#sln_attachment").val();
	var ticket_id = $("#ticket_id").val();
    var solution = $("#solution").val();
    var token = $("#token").val();
    var sw_port_connected = $("input[type='radio'][name='sw_port_connected']:checked").val();
    sw_port_connected = (sw_port_connected) ? sw_port_connected : "-1";
    var mac_found = $("input[type='radio'][name='mac_found']:checked").val();
    var power = $("input[type='radio'][name='power']:checked").val();
    power = (power) ? power : "-1";
    mac_found = (mac_found) ? mac_found : " ";
    var file_url = $("#file_url").val();
    var cp_type = $("#cp_type").val();
    cp_type = (cp_type) ? cp_type : " ";
    var tct_no = $("#tct_no").val();
    var service_type = $("#service_type").val();
    service_type = (service_type) ? service_type : " ";

    var ticket_category = $("#ticket_category").val();
    var ticket_sub_category = $("#ticket_sub_category").val();
    var ticket_priority = $("#ticket_priority").val();
    var ticket_direction = $("#ticket_direction").val();
    var created_date = $("#created_date").val();
    var ticket_description = $("#ticket_description").val();
    var converter_type = $("input[type='radio'][name='converter_type']:checked").val();
    converter_type = (converter_type) ? converter_type : " ";
    var cp_led_type = $("#cp_led_type").val();
    cp_led_type = (cp_led_type) ? cp_led_type : " ";

    var chks = document.getElementsByName('reset[]');
    var checkCount = 0;
    var text = new Array();
    var strtext = "";
     
    for (var i = 0; i < chks.length; i++)
    {
        if (chks[i].checked)
        {
            var arlength = text.length;
            text[arlength] = chks[i].value;
        }
     
    }
    strtext = text.join(",");

    reset = (strtext) ? strtext : "-1";
    
    var ticket_for = $("input[type='radio'][name='ticket_for']:checked").val();
    ticket_for = (ticket_for) ? ticket_for : "-1";
    var client_id = $("#last_id").val();
    var note_1 = $("#note_1").val();
    
    var url = "<?php echo route('create_customer_ticket'); ?>";
    var redirect = "<?php echo url('create-ticket/'.$client_id.''); ?>";

    //gis

    latitude = $("#latitude").val();
    longitude = $("#longitude").val();
    address = $("#address").val();
    cable_id = $("#cable_id").val();
    var work_details = $("input[type='radio'][name='work_details']:checked").val();
    var new_fusion = $("input[type='radio'][name='new_fusion']:checked").val();
    new_fusion = (new_fusion != undefined) ? new_fusion : " ";
    work_details = (work_details != undefined) ? work_details : " ";
    cable_sequence_in = $("#cable_sequence_in").val();
    cable_sequence_out = $("#cable_sequence_out").val();
    fiber_reading_in = $("#fiber_reading_in").val();
    fiber_sequence_in = $("#fiber_sequence_in").val();
    fiber_sequence_out = $("#fiber_sequence_out").val();
    fiber_reading_out = $("#fiber_reading_out").val();
    fiber_sequence_i = $("#fiber_sequence_i").val();
    fiber_sequence_o = $("#fiber_sequence_o").val();

    if (status == 'Solved') {
        if ((restoration_time == undefined || restoration_time == '' || restoration_time == -1 || restoration_time == '0000-00-00 00:00:00') || (resolution_type == undefined || resolution_type== ''
            || resolution_type == -1)) {

            if (restoration_time == undefined || restoration_time == '' || restoration_time == -1 || restoration_time == '0000-00-00 00:00:00') {
                $("#valid_restoration_time").text('');
                var message = "This field is required";
                $("#valid_restoration_time").text(message);

            }else{
                $("#valid_restoration_time").text('');
            }

            if (resolution_type == undefined || resolution_type== '' || resolution_type == -1) {
                $("#valid_resolution_type").text('');
                var message = "This field is required";
                $("#valid_resolution_type").text(message);

            }else{
                $("#valid_resolution_type").text('');
            }

        }else{
            $("#valid_resolution_type").text('');
            $("#valid_restoration_time").text('');

            $("div.modal-data").empty();
            //console.log(url);
            $.ajax({
                type: "POST",
                url: '../save_ticket',
                data: {

                    latitude:latitude,
                    longitude:longitude,
                    address:address,
                    cable_id:cable_id,
                    work_details:work_details,
                    new_fusion:new_fusion,
                    cable_sequence_in:cable_sequence_in,
                    cable_sequence_out:cable_sequence_out,
                    fiber_reading_in:fiber_reading_in,
                    fiber_sequence_in:fiber_sequence_in,
                    fiber_sequence_out:fiber_sequence_out,
                    fiber_reading_out:fiber_reading_out,
                    fiber_sequence_i:fiber_sequence_i,
                    fiber_sequence_o:fiber_sequence_o,

                    resolution_user_name:resolution_user_name,
                    resolution_url:resolution_url,
                    addinfo_url:addinfo_url,
                    send_sms:send_sms,
                    _token: token,
                    etr:etr,
                    source:source,
                    status:status,
                    cp_access_time:cp_access_time,
                    work_str_time:work_str_time,
                    restoration_time:restoration_time,
                    last_insert_id:last_insert_id,
                    solution:solution,
                    ticket_id:ticket_id,
                    sw_port_connected: sw_port_connected,
                    mac_found: mac_found,
                    cp_type: cp_type,
                    tct_no: tct_no,
                    service_type:service_type,
                    ticket_category: ticket_category,
                    ticket_sub_category: ticket_sub_category,
                    ticket_priority: ticket_priority,
                    ticket_direction: ticket_direction,
                    created_date: created_date,
                    ticket_description: ticket_description,
                    converter_type: converter_type,
                    cp_led_type: cp_led_type,
                    reset: reset,
                    ticket_for:ticket_for,
                    client_id: client_id,
                    file_url:file_url,
                    power:power,
                    refer_tct:refer_tct,
                    resolution_type:resolution_type,
                    note_1: note_1
                },
                success: function(data) {
                    console.log(data);
                    console.log('ticket_id'+ data.ticket_id);
                    $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append("Ticket Save Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {

                        
                        $("button#create_ticket").prop("disabled", true);

                    });
                    $("#ticket_id").val(data.ticket_id);
                    $("#btn_display").removeClass("hidden");
                    $("#create_display").addClass("hidden");
                    
                    $("#solution").val('');
                    $("#sln_attachment").val('');
                    $("#sprt").addClass('hidden');
                    
                    load_solution();

                }
            });
        }

    }else{
        $("#valid_resolution_type").text('');
        $("#valid_restoration_time").text('');

        $("div.modal-data").empty();
        //console.log(url);
        $.ajax({
            type: "POST",
            url: '../save_ticket',
            data: {

                latitude:latitude,
                longitude:longitude,
                address:address,
                cable_id:cable_id,
                work_details:work_details,
                new_fusion:new_fusion,
                cable_sequence_in:cable_sequence_in,
                cable_sequence_out:cable_sequence_out,
                fiber_reading_in:fiber_reading_in,
                fiber_sequence_in:fiber_sequence_in,
                fiber_sequence_out:fiber_sequence_out,
                fiber_reading_out:fiber_reading_out,
                fiber_sequence_i:fiber_sequence_i,
                fiber_sequence_o:fiber_sequence_o,

                resolution_user_name:resolution_user_name,
                resolution_url:resolution_url,
                addinfo_url:addinfo_url,
                send_sms:send_sms,
                _token: token,
                etr:etr,
                source:source,
                status:status,
                cp_access_time:cp_access_time,
                work_str_time:work_str_time,
                restoration_time:restoration_time,
                last_insert_id:last_insert_id,
                solution:solution,
                ticket_id:ticket_id,
                sw_port_connected: sw_port_connected,
                mac_found: mac_found,
                cp_type: cp_type,
                tct_no: tct_no,
                service_type:service_type,
                ticket_category: ticket_category,
                ticket_sub_category: ticket_sub_category,
                ticket_priority: ticket_priority,
                ticket_direction: ticket_direction,
                created_date: created_date,
                ticket_description: ticket_description,
                converter_type: converter_type,
                cp_led_type: cp_led_type,
                reset: reset,
                ticket_for:ticket_for,
                client_id: client_id,
                file_url:file_url,
                power:power,
                refer_tct:refer_tct,
                resolution_type:resolution_type,
                note_1: note_1
            },
            success: function(data) {
                console.log(data);
                console.log('ticket_id'+ data.ticket_id);
                $("#last_id").val(data.last_insert_id);

                $(".modal-data").append("Ticket Save Successfully");
                $("#view-modal").modal();

                $('#view-modal').on('hidden.bs.modal', function () {

                    
                    $("button#create_ticket").prop("disabled", true);

                });
                $("#ticket_id").val(data.ticket_id);
                $("#btn_display").removeClass("hidden");
                $("#create_display").addClass("hidden");
                
                $("#solution").val('');
                $("#sln_attachment").val('');
                $("#sprt").addClass('hidden');
                
                load_solution();

            }
        });

    }
    	
}

function load_solution(){
    var ticket_id = $("#ticket_id").val();
    $.ajax({
        type:'GET',
        url:'../load_solution',
        data:{
            ticket_id:ticket_id,
        },
        dataType:'json',
        success:function(data){
            $("#update_info").empty();
            $.each(data,function(index,element){
                var solution = element.solution;
                
                var file_download = element.sln_attachment;
                var solution_d = "<a href=\"../"+file_download+"\" download>Download File</a>";
                if (file_download) {
                    var solution_d = "<a href=\"../"+file_download+"\" download>Download File</a>";
                }else{
                    var solution_d = "";
                };

                if (solution) {

                    $("#update_info").append("<label class=\"control-label col-md-3\">"+element.date+"</label>"
                            +"<label class=\"control-label col-md-2\">"+element.created_by+"</label>"
                            +"<div class=\"col-md-7\" id=\"suprt\">"
                            +"<div style=\"border:1px solid #C2CAD8;margin:2px; width:100%; padding:7px;\">"+ solution +" </div>"
                            +"<div>"+solution_d+"</div>"
                            +"</div>"+"</br>"+"</br>"+"</br>" );
                }else{
                    $("#update_info").append("<label class=\"control-label col-md-3\">"+element.date+"</label>"
                            +"<label class=\"control-label col-md-2\">"+element.created_by+"</label>"
                            +"<div class=\"col-md-7\" id=\"suprt\">"
                            +"<div style=\"padding-top:7px;\">"+solution_d+"</div>"
                            +"</div>"+"</br>"+"</br>"+"</br>" );

                }

            });
        }
    });

}



function update_ticket(){


    var root_url = $("#root_url").val();
    var send_sms = $("#send_sms").val();
	var resolution_type = $("#resolution_type").val();
    var refer_tct = $("#refer_tct").val(); 
    var source = $("#source").val();
    var status = $("#status").val();
    var root_cause = $("#root_cause").val();
    var etr = $("#etr").val();
    var cp_access_time = $("#cp_access_time").val();
    var last_insert_id = $("#last_insert_id").val();
    var sln_attachment = $("#sln_attachment").val();
    var ticket_id = $("#ticket_id").val();
    var solution = $("#solution").val();
    var token = $("#token").val();
    var sw_port_connected = $("input[type='radio'][name='sw_port_connected']:checked").val();
    sw_port_connected = (sw_port_connected) ? sw_port_connected : "-1";
    var mac_found = $("input[type='radio'][name='mac_found']:checked").val();
    var power = $("input[type='radio'][name='power']:checked").val();
    power = (power) ? power : "-1";
    mac_found = (mac_found) ? mac_found : " ";
    var file_url = $("#file_url").val();
    var cp_type = $("#cp_type").val();
    cp_type = (cp_type) ? cp_type : " ";
    var tct_no = $("#tct_no").val();
    var service_type = $("#service_type").val();
    service_type = (service_type) ? service_type : " ";

    var ticket_category = $("#ticket_category").val();
    var ticket_sub_category = $("#ticket_sub_category").val();
    var ticket_priority = $("#ticket_priority").val();
    var ticket_direction = $("#ticket_direction").val();
    var created_date = $("#created_date").val();
    var ticket_description = $("#ticket_description").val();
    var converter_type = $("input[type='radio'][name='converter_type']:checked").val();
    converter_type = (converter_type) ? converter_type : " ";
    var cp_led_type = $("#cp_led_type").val();
    cp_led_type = (cp_led_type) ? cp_led_type : " ";

    var chks = document.getElementsByName('reset[]');
    var checkCount = 0;
    var text = new Array();
    var strtext = "";
     
    for (var i = 0; i < chks.length; i++)
    {
        if (chks[i].checked)
        {
            var arlength = text.length;
            text[arlength] = chks[i].value;
        }
     
    }
    strtext = text.join(",");

    reset = (strtext) ? strtext : "-1";
    
    var ticket_for = $("input[type='radio'][name='ticket_for']:checked").val();
    ticket_for = (ticket_for) ? ticket_for : "-1";
    var client_id = $("#last_id").val();
    var note_1 = $("#note_1").val();
    
    var url = "<?php echo route('create_customer_ticket'); ?>";
    var redirect = "<?php echo url('create-ticket/'.$client_id.''); ?>";

    //gis

    latitude = $("#latitude").val();
    longitude = $("#longitude").val();
    address = $("#address").val();
    cable_id = $("#cable_id").val();
    var work_details = $("input[type='radio'][name='work_details']:checked").val();
    var new_fusion = $("input[type='radio'][name='new_fusion']:checked").val();
    new_fusion = (new_fusion != undefined) ? new_fusion : " ";
    work_details = (work_details != undefined) ? work_details : " ";
    cable_sequence_in = $("#cable_sequence_in").val();
    cable_sequence_out = $("#cable_sequence_out").val();
    fiber_reading_in = $("#fiber_reading_in").val();
    fiber_sequence_in = $("#fiber_sequence_in").val();
    fiber_sequence_out = $("#fiber_sequence_out").val();
    fiber_reading_out = $("#fiber_reading_out").val();
    fiber_sequence_i = $("#fiber_sequence_i").val();
    fiber_sequence_o = $("#fiber_sequence_o").val();

    if (root_cause == undefined || root_cause == '' || root_cause == -1) {
        
        if (root_cause == undefined || root_cause == '' || root_cause == -1) {
            $("#valid_root_cause").text('');
            var message = "This field is required";
            $("#valid_root_cause").text(message);
        }else{
            $("#valid_root_cause").text('');
        }

    }else{
        $("#valid_root_cause").text('');
        $("div.modal-data").empty();
        console.log(url);
        $.ajax({
            type: "POST",
            url: '../update_customer_ticket',
            data: {

                latitude:latitude,
                longitude:longitude,
                address:address,
                cable_id:cable_id,
                work_details:work_details,
                new_fusion:new_fusion,
                cable_sequence_in:cable_sequence_in,
                cable_sequence_out:cable_sequence_out,
                fiber_reading_in:fiber_reading_in,
                fiber_sequence_in:fiber_sequence_in,
                fiber_sequence_out:fiber_sequence_out,
                fiber_reading_out:fiber_reading_out,
                fiber_sequence_i:fiber_sequence_i,
                fiber_sequence_o:fiber_sequence_o,

                root_url:root_url,
                send_sms:send_sms,
                _token: token,
                etr:etr,
                source:source,
                status:status,
                root_cause:root_cause,
                cp_access_time:cp_access_time,
                last_insert_id:last_insert_id,
                solution:solution,
                ticket_id:ticket_id,
                sw_port_connected: sw_port_connected,
                mac_found: mac_found,
                cp_type: cp_type,
                tct_no: tct_no,
                service_type:service_type,
                ticket_category: ticket_category,
                ticket_sub_category: ticket_sub_category,
                ticket_priority: ticket_priority,
                ticket_direction: ticket_direction,
                created_date: created_date,
                ticket_description: ticket_description,
                converter_type: converter_type,
                cp_led_type: cp_led_type,
                reset: reset,
                ticket_for:ticket_for,
                client_id: client_id,
                file_url:file_url,
                power:power,
                note_1: note_1,
                resolution_type:resolution_type,
                refer_tct:refer_tct
            },
            success: function(data) {
                console.log(data);
                console.log('ticket_id'+ data.ticket_id);
                $("#last_id").val(data.last_insert_id);

                $(".modal-data").append("Ticket Save Successfully");
                $("#view-modal").modal();

                $('#view-modal').on('hidden.bs.modal', function () {

                    
                    $("button#create_ticket").prop("disabled", true);

                });
                //$("#ticket_id").val(data.ticket_id);
                $("#btn_display").removeClass("hidden");
                $("#create_display").addClass("hidden");
                $("#ert_i").removeClass("hidden");
                $("#cat_i").removeClass("hidden");
                $("#solution").val('');
                $("#sprt").addClass('hidden');
                
                load_solution();
                var role = data.role;
                //alert(role);
                if (role == 1) {
                    window.location.href = '../manage-ticket';
                }
                if (role == 2) {
                    window.location.href = '../department-home';
                }

            }
        });
    }
}

// assign to dept

function load_dept(){
    $.ajax({
        type:'GET',
        url:'../load_department',
        data:{},
        dataType:'json',
        success:function(data){
            $("#dep_name").empty();
            $('#dep_name').append($("<option />").val('').text('--Select One--'));
            $("#member_name").empty();

            $.each(data, function(index, element) {
                $('#dep_name').append($("<option />").val(element.department).text(element.department));
             
            });
        }

    });
}
function load_employee(dept){
    $.ajax({
        type:'GET',
        url:'../load_employee',
        data:{
            dept:dept
        },
        dataType:'json',
        success:function(data){
            $("#member_name").empty();
            $('#member_name').append($("<option />").val('').text('--Select One--'));
            $.each(data, function(index, element) {
                $('#member_name').append($("<option />").val(element.id).text(element.name));
             
            });
        }

    });
}
function ticket_assign(){

    
    var token = $("#token").val();
    
    var dep_name = $("#dep_name").val();
    var member_name = $("#member_name").val();
    
    var ticket_id = $("#last_insert_id").val();

    console.log(dep_name);
    console.log(member_name);
    console.log(ticket_id);

    $("div.modal-data").empty();

    $.ajax({
        type:'POST',
        url:'../ticket_assign_to',
        data:{
            dep_name:dep_name,
            member_name:member_name,
            ticket_id:ticket_id,
            _token:token

        },
        
        success:function(data){
            $(".modal-data").append("Ticket assigned successfully");
            $("#view-modal").modal();

            $('#view-modal').on('hidden.bs.modal', function () {

                // window.location = redirect;
                $("button#create_ticket").prop("disabled", true);

            });

            load_dept();

        }
    });
}

function btnon(){

    var answer = confirm('Are you sure you want to send sms ?');

    if (answer) {
        $("#switch_on").removeClass('btn btn-default');
        $("#switch_off").removeClass('btn btn-danger');
        $("#send_sms").val('');
        $("#switch_on").addClass('btn btn-success');
        $("#switch_off").addClass('btn btn-default');
        $("#send_sms").val('YES');
    }else{
        $("#send_sms").val('');
        $("#send_sms").val('NO');
        
    }
}

function btnoff(){
    $("#switch_on").removeClass('btn btn-success');
    $("#switch_off").removeClass('btn btn-default');
    $("#send_sms").val('');
    $("#switch_on").addClass('btn btn-default');
    $("#switch_off").addClass('btn btn-danger');
    $("#send_sms").val('NO');
    
}

function show_resolution(){

    var status = $("#status").val();
    
    
    if(status == 'Solved'){
        $("#resolution_t").removeClass('hidden');
    }else{
        $("#resolution_t").removeClass('hidden');
        $("#resolution_t").addClass('hidden');
    }
    
}

function auto_grow(element) {
    element.style.height = "5px";
    element.style.height = (element.scrollHeight)+"px";
}

function work_details(){
    var newfusion = $("input[type='radio'][name='work_details']:checked").val();
    //alert(newfusion);

    if(newfusion == 'New Fusion'){
        $('#n_fusion').removeClass('hidden');
    }
    if(newfusion == 'Refuse'){
        $('#n_fusion').addClass('hidden');
        $('#c_id').addClass('hidden');
        $('#fiber_r').addClass('hidden');
        $('#new_s').addClass('hidden');
        $('#fiber_r').addClass('hidden');
        $('#fiber_sequence').addClass('hidden');
        $('#fiber_o').addClass('hidden');
        $('#fiber_io').addClass('hidden');
        $('#cable_sequence').addClass('hidden');

        $('input:radio[name=new_fusion]').attr('checked',false);
        
        $("#cable_id").val('');
        $('#ex_cable').prop('checked', false);

    }

    new_fusion();


}

function new_fusion(){
    var new_fusion = $("input[type='radio'][name='new_fusion']:checked").val();
    //alert(new_fusion);

    if(new_fusion == 'Existing Cable'){
        $('#fiber_r').addClass('hidden');
        $('#fiber_sequence').addClass('hidden');
        $('#fiber_o').addClass('hidden');
        $('#fiber_io').addClass('hidden');

        

        $('#c_id').removeClass('hidden');
        $('#cable_sequence').removeClass('hidden');
    }

    if(new_fusion == 'New Cable'){
        
        $('#c_id').addClass('hidden');
        $('#cable_sequence').addClass('hidden');

        $('#fiber_r').removeClass('hidden');
        $('#fiber_sequence').removeClass('hidden');
        $('#fiber_o').removeClass('hidden');
        $('#fiber_io').removeClass('hidden');

    }
}


