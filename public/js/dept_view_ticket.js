$(document).ready(function(){
	//alert('hello');
	$("#service_type").select2();
	load_ticket();
	load_dept();
    //work_detail();
    //new_fusions();
    $('.ui-autocomplete').css('max-width','25%');
});

function load_ticket(){

	var id = $("#tct_no").val(); 
	//alert(id);
	$.ajax({
		type:'GET',
		url:'../get_edit_ticket',
		data:{
			id:id
		},
		dataType:'json',
		success:function(data){
			console.log(data);
			$.each(data,function(index,element){
				$("#last_id").val(element.customer_id);

                //gis

                $("#latitude").val(element.latitude);
                $("#longitude").val(element.longitude);
                $("#address").val(element.address);
                $("#cable_id").val(element.cable_id);

                var work_details_val = element.work_details;
                $('input:radio[name="work_details"][value="' + work_details_val + '"]').prop('checked', true).click();

                var new_fusion_val = element.new_fusion;
                $('input:radio[name="new_fusion"][value="' + new_fusion_val + '"]').prop('checked', true).click();



                $("#cable_sequence_in").val(element.cable_sequence_in);
                $("#cable_sequence_out").val(element.cable_sequence_out);
                $("#fiber_reading_in").val(element.fiber_reading_in);
                $("#fiber_sequence_in").val(element.fiber_sequence_in);
                $("#fiber_sequence_out").val(element.fiber_sequence_out);
                $("#fiber_reading_out").val(element.fiber_reading_out);
                $("#fiber_sequence_i").val(element.fiber_sequence_i);
                $("#fiber_sequence_o").val(element.fiber_sequence_o);

                //$('input:radio[name='work_details'][value="' + _val + '"]').prop('checked', true).click();
                //$('input:radio[name='new_fusion']:checked").val();
                //$('input:radio[name='e_sequence']:checked").val();
                //$('input:radio[name='fiber_reading']:checked").val();

				var _val = element.mac_found;
				$('input:radio[name="mac_found"][value="' + _val + '"]').prop('checked', true).click();

				var _val1 = element.cp_led_type;
				console.log(_val1);
				document.getElementById('cp_led_type').value=_val1;
				

				var _val2 = element.converter_type;
				$('input:radio[name="converter_type"][value="' + _val2 + '"]').prop('checked', true).click();

				var _val3 = element.cp_type;
				document.getElementById('cp_type').value=_val3;
				

				var _val4 = element.sw_port_connected;
				$('input:radio[name="sw_port_connected"][value="' + _val4 + '"]').prop('checked', true).click();

				var _val5 = element.ticket_for;
				$('input:radio[name="ticket_for"][value="' + _val5 + '"]').prop('checked', true).click();

				var _val9 = element.source;
				document.getElementById('source').value=_val9;

				var _val11 = element.ticket_status;
				document.getElementById('status').value=_val11;

                var trouble_status = element.trouble_status;
                if (trouble_status == 'Yes') {
                    $("#check_status").click();
                    $("#check_status").attr("disabled", true);
                    noStatus();
                };
                var resolution_type = element.resolution_type;
                var resolution_user = element.rt_userid;
                console.log('resolution_type '+resolution_type);
                if (resolution_type) {
                    $("#resolution_t").removeClass('hidden');
                    $("#rt_user").text(resolution_user);
                    $("#resolution_type").text(resolution_type);
                    $("#rt_user_name").val(resolution_user);
                    
                    // $("#resolution_data").empty();
                    // $("#resolution_data").removeClass('hidden');
                    // $("#resolution_data").append("<label class=\"control-label col-md-3\">Resolution Type</label>"
                    //         +"<label class=\"control-label col-md-2\">"+resolution_user+"</label>"
                    //         +"<div class=\"col-md-7\" id=\"suprt\">"
                    //         +"<div style=\"border:1px solid #C2CAD8;margin:2px; width:100%; padding:7px;\">"+ resolution_type +" </div>"
                            
                    //         +"</div>"+"</br>"+"</br>");

                };
                
                var root_cause = element.root_cause;
                var root_user = element.rc_userid;
                console.log('resolution_type '+root_cause);
                if (root_cause) {
                    $("#rt_cause").removeClass('hidden');
                    $("#rc_user").text(root_user);
                    $("#root_cause").text(root_cause);

                    // $("#root_data").empty();
                    // $("#root_data").removeClass('hidden');
                    // $("#root_data").append("<label class=\"control-label col-md-3\">Root Cause</label>"
                    //         +"<label class=\"control-label col-md-2\">"+root_user+"</label>"
                    //         +"<div class=\"col-md-7\" id=\"suprt\">"
                    //         +"<div style=\"border:1px solid #C2CAD8;margin:2px; width:100%; padding:7px;\">"+ root_cause +" </div>"
                            
                    //         +"</div>"+"</br>"+"</br>");

                };
                var file_download = element.attached_url;
                var fd = "<a href=\"../"+file_download+"\" download>Download File</a>";
                if (file_download) {
                    $("#file_download").append(fd);
                };

                var file_resolution_attac = element.rt_attachment;
                var rd = "<a href=\"../"+file_resolution_attac+"\" download>Download File</a>";
                if (file_resolution_attac) {
                    $("#file_resolution_attachment").append(rd);
                };

                var file_root_attac = element.rc_attachment;
                var rcd = "<a href=\"../"+file_root_attac+"\" download>Download File</a>";
                if (file_root_attac) {
                    $("#file_root_attachment").append(rcd);
                };


				var reset = element.reset;
				var reset = reset.split(",");
				console.log(reset);
				$("#reset").find('[value="'+reset.join('"],[value="')+'"]').click();
				
				

				$("#created_date").val(element.created_at);
				
				$("#ticket_description").text(element.description);
				$("#ticket_id").val(element.tct_no);
                $("#ticket_id_read").val(element.tct_no);
                $("#refer_tct").val(element.refer_tct);

				var sarvice_typ = element.service_type;
				var sarvice = sarvice_typ.split(",");
				
				var _val8 = element.power;
				$('input:radio[name="power"][value="' + _val8 + '"]').prop('checked', true).click();



				var category = element.category;
				$("#ticket_category").empty();
				$("#ticket_category").append($("<option />").val(category).text(category));
				//document.getElementById('ticket_category').value=category;
				

				var sub_category = element.sub_category;
				$("#ticket_sub_category").empty();
				$("#ticket_sub_category").append($("<option />").val(sub_category).text(sub_category));
				//document.getElementById('ticket_sub_category').value=sub_category;
				//var direction = element.direction;
				//document.getElementById('ticket_direction').value=direction;
				var priority = element.priority;
				//var priority = "priority 1";
				document.getElementById('ticket_priority').value=priority;

                $("#etr").val(element.etr);
                $("#cp_access_time").val(element.cp_access_time);
                $("#work_str_time").val(element.work_start_time);
                $("#restoration_time").val(element.restoration_time);

                if ( _val11 == "Closed") {

                    $("#status").attr('disabled', true);
                    $("#add_solution").addClass('hidden');
                    $("#save_button").addClass('hidden');
                    $("#assign_button").addClass('hidden');
                    $("#on_off").addClass('hidden');
                    $("#btn_close").empty();
                    $("#btn_close").append("<button type=\"button\" class=\"btn btn-primary\" id=\"updateticket\" onClick=\"reopen_ticket();\" style=\"width: 100%\" >Reopen</button>");
                    $("#resolution_type").attr('readonly',true);
                    $("#root_cause").attr('readonly',true);
                    $("#etr").attr('disabled',true);
                    $("#cp_access_time").attr('disabled',true);
                    $("#work_str_time").attr('disabled',true);
                    $("#restoration_time").attr('disabled',true);
                    $("#ticket_category").attr('disabled',true);
                    $("#ticket_sub_category").attr('disabled',true);
                    $("#source").attr('disabled',true);
                    $("#ticket_priority").attr('disabled',true);
                    $("#refer_tct").attr('readonly',true);


                };
				
				

			});
			
			load_category();
			load_solution();
			    
			

		}
	});
}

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

        	$("#ticket_category").append($("<option />").val('').text('--select one--'));
        	$.each(JSON.parse(data),function(index,element){
        		
        		$("#ticket_category").append($("<option />").val(element.name).text(element.name));

        	});
        	load_sub_cat();
           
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
            $("#ticket_sub_category").append($("<option />").val('').text('--select one--'));
            $.each(JSON.parse(data),function(index,element){
    			$("#ticket_sub_category").append($("<option />").val(element.name).text(element.name));
    		});
        }
    });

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
			//console.log(data);
			$("#device_name").empty();
			$("#device_ip").empty();
			$("#device_port").empty();
			$.each(data,function(index,element){
				
				
				$("#device_name").text(element.NAME);
				$("#device_ip").text(element.ip);
				$("#device_port").text(element.PORT);

				
			});
		}
	});

}

function upload_file(){

	//var file_data = $('#fileName').prop('files')[0]; 
	var property = document.getElementById("fileName").files[0];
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
			
		}
	});
}
function upload_addinfo(){
   //alert('hello');

    //var file_data = $('#fileName').prop('files')[0];
    var solution = $("#solution").val();
    if (solution == '' || solution == undefined) {
        //$("#addinfo_solution").text(This f)
        $("#addinfo_solution").text('');
        var message = "This field is required";
        $("#addinfo_solution").text(message);
        $("#addinfoName").val('');
    }else{
        $("#addinfo_solution").text('');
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

function solution_field(){

	$("#sprt").removeClass('hidden');

}

function show_field(){
    var status = $("#status").val();
    if (status == 'Solved') {

        //$("#soltn").removeClass('hidden');
        $("#rt_cause").removeClass('hidden');
        //$("#resolution_t").removeClass('hidden');
        
        $("#btn_close").empty();
        $("#btn_close").append("<button type=\"button\" class=\"btn btn-primary\" id=\"updateticket\" onClick=\"update_ticket();\" style=\"width: 100%\" >Close</button>");

        

    }else{

        alert('Select TCT status to Solved followed by updating Resolution Type prior Closing');

    	
    }    
}

function load_cat(){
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
        	$("#ticket_sub_category").empty();
        	$("#ticket_category").append($("<option />").val('').text('--select one--'));
        	$("#ticket_sub_category").append($("<option />").val('').text('--select one--'));
        	$.each(JSON.parse(data),function(index,element){
        		
        		$("#ticket_category").append($("<option />").val(element.name).text(element.name));

        	});
        }
    });
       
}

function load_sub_category(){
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
		$("#pwr_r").addClass('hidden');
		$("#rst").removeClass('hidden');
        $("#check_status").val('No');
	}

}

function save_ticket(){
    //var status = $("#status").val();
    //alert(status);
    //return false;
    var addinfo_url = $("#addinfo_url").val();
    console.log(addinfo_url);
    //return false;
    var resolution_url = $("#resolution_url").val();
    var resolution_type = $("#resolution_type").val();
    var resolution_user_name = $("#rt_user_name").val();
    var send_sms = $("#send_sms").val();
    var source = $("#source").val();
    var status = $("#status").val();
    var etr = $("#etr").val();
    var refer_tct = $("#refer_tct").val(); 
    var cp_access_time = $("#cp_access_time").val();
    var work_str_time = $("#work_str_time").val();
    var restoration_time = $("#restoration_time").val();
    //console.log(restoration_time);
    var last_insert_id = $("#last_insert_id").val();
    var sln_attachment = $("#sln_attachment").val();
	var ticket_id = $("#ticket_id").val();
    var solution = $("#solution").val();
    var token = $("#token").val();
    var sw_port_connected = $("input[type='radio'][name='sw_port_connected']:checked").val();
    sw_port_connected = (sw_port_connected) ? sw_port_connected : " ";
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

    reset = (strtext) ? strtext : " ";
    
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
        if ( (restoration_time == undefined || restoration_time == '' || restoration_time == -1 || restoration_time == '0000-00-00 00:00:00') || (resolution_type == undefined || resolution_type== ''
            || resolution_type == -1) ) {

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
                    addinfo_url:addinfo_url,
                    resolution_url:resolution_url,
                    resolution_type:resolution_type,
                    send_sms:send_sms,
                    _token: token,
                    etr:etr,
                    source:source,
                    status:status,
                    refer_tct:refer_tct,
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
                    note_1: note_1
                },
                success: function(data) {
                    console.log(data);
                    console.log('ticket_id'+ data.ticket_id);
                    $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append("TCT Save Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {

                        
                        $("button#create_ticket").prop("disabled", true);

                    });
                    $("#ticket_id").val(data.ticket_id);
                    $("#btn_display").removeClass("hidden");
                    $("#create_display").addClass("hidden");
                    
                    $("#solution").val('');
                    $("#sprt").addClass('hidden');
                    
                    load_solution();
                    btnoff();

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
                addinfo_url:addinfo_url,
                resolution_url:resolution_url,
                resolution_type:resolution_type,
                send_sms:send_sms,
                _token: token,
                etr:etr,
                source:source,
                status:status,
                refer_tct:refer_tct,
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
                note_1: note_1
            },
            success: function(data) {
                console.log(data);
                console.log('ticket_id'+ data.ticket_id);
                $("#last_id").val(data.last_insert_id);

                $(".modal-data").append("TCT Save Successfully");
                $("#view-modal").modal();

                $('#view-modal').on('hidden.bs.modal', function () {

                    
                    $("button#create_ticket").prop("disabled", true);

                });
                $("#ticket_id").val(data.ticket_id);
                $("#btn_display").removeClass("hidden");
                $("#create_display").addClass("hidden");
                
                $("#solution").val('');
                $("#sprt").addClass('hidden');
                
                load_solution();
                btnoff();

            }
        });
    }
	
}

function update_ticket(){

        var root_url = $("#root_url").val();
        

        var resolution_type = $("#resolution_type").val();
    	var send_sms = $("#send_sms").val();
        var source = $("#source").val();
        var status = $("#status").val();
        var root_cause = $("#root_cause").val();
        var etr = $("#etr").val();
        var cp_access_time = $("#cp_access_time").val();
        var last_insert_id = $("#last_insert_id").val();
        var sln_attachment = $("#sln_attachment").val();
        var refer_tct = $("#refer_tct").val(); 
        var ticket_id = $("#ticket_id").val();
        var solution = $("#solution").val();
        var token = $("#token").val();
        var sw_port_connected = $("input[type='radio'][name='sw_port_connected']:checked").val();
        sw_port_connected = (sw_port_connected) ? sw_port_connected : " ";
        var mac_found = $("input[type='radio'][name='mac_found']:checked").val();
        var power = $("input[type='radio'][name='power']:checked").val();
        power = (power) ? power : " ";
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
        converter_type = (converter_type) ? converter_type : "-1";
        var cp_led_type = $("#cp_led_type").val();
        cp_led_type = (cp_led_type) ? cp_led_type : "-1";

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
            $("div.modal-data").empty();
       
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
                    resolution_type:resolution_type,
                    send_sms:send_sms,
                    _token: token,
                    etr:etr,
                    source:source,
                    status:status,
                    refer_tct:refer_tct,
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
                    note_1: note_1
                },
                success: function(data) {
                    console.log(data);
                    console.log('ticket_id'+ data.ticket_id);
                    console.log('role '+ data.role);
                    $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append("TCT closed successfully");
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

    if (dep_name == '' || dep_name == null || member_name == '' || member_name == null) {
        $(".modal-data").append("Please select department and employee");
        $("#view-modal").modal();

    }else{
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

function reopen_ticket(){
    var tct_id = $("#last_insert_id").val();
    $.ajax({
        type:'GET',
        url:'../reopen_ticket/'+tct_id,
        data:{
            tct_id:tct_id
        },
        dataType:'json',
        success:function(data){
            location.reload();
        }

    });
    
}

function auto_grow(element) {
    element.style.height = "5px";
    element.style.height = (element.scrollHeight)+"px";
}

function work_detail(){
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

    new_fusions();


}

function new_fusions(){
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