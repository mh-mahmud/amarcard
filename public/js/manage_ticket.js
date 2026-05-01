$(document).ready(function(){
	
	load_dept();
	count_tct();
	update_tct();

});

function update_tct(){
	
	$.ajax({
		type:'GET',
		url:'./count_update_tct',
		data:{},
		dataType:'json',
		success:function(data){
			console.log(data);
			$("#update_alert tbody").empty();
			$.each(data['data'],function(index,element){
				//var button = "<a onclick=\"notification_update("+element.tct_id+")\">"+element.ticket_id+"</a>";
				var button = "<a href=\"./update_notification/"+element.tct_id+"\">"+element.ticket_id+"</a>"
				$("#update_alert tbody").append("<tr>"+
					
					"<td>"+button+"</td>"+
					"</tr>");
			});
			
			$.each(data['count_tct'],function(index,element){
				console.log('update'+element.Total);
				$("#update_tct").text(element.Total);
			});
			
		}
	});

}

/*function notification_update(id){
	var tct_id = id;
	
	$.ajax({
		type:'GET',
		url:'./update_notification',
		data:{
			tct_id:tct_id
		},
		dataType:'json',
		success:function(data){
			//console.log(data);

			window.location.href = "./agent-view-ticket/"+id;

		}
	});

}*/

function count_tct(){
	//alert('hello');
	$.ajax({
		type:'GET',
		url:'./count_open_tct',
		data:{},
		dataType:'json',
		success:function(data){
			console.log(data);
			$("#tct_alert tbody").empty();
			$.each(data['data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#tct_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			$.each(data['update_data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#pending_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			$.each(data['solved_data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#solved_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			$.each(data['access_data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#access_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			
			$.each(data['total'],function(index,element){
				console.log(element.Total);
				$("#tct_number").text(element.Total);
			});
			$.each(data['update_total'],function(index,element){
				console.log('update'+element.Total);
				$("#tct_num").text(element.Total);
			});
			$.each(data['mytct'],function(index,element){
				console.log('my_tct '+ element.Total);
				$("#my_tct").text(element.Total);
			});
			$.each(data['solved_total'],function(index,element){
				console.log('solved_total'+element.Total);
				$("#solved_tct").text(element.Total);
			});
			$.each(data['access_total'],function(index,element){
				console.log('access_total '+element.Total);
				$("#access_tct").text(element.Total);
			});

			
		}
	});
}

/*function manage_tct(){
	$.ajax({
		type:'GET',
		url:'./tct_data',
		data:{
		},
		dataType:'json',
		success:function(data){

			console.log(data);

			var check = "<input type=\"checkbox\" name=\"checkAll\" id=\"checkAll\" onclick=\"myFunction()\">";

			$("#papana1 thead").append("<tr><th>check</th><th>TCT No</th><th>TCT No</th><th>Status</th><th>Assign</th><th>TCT Created Time</th><th>Client</th><th></th><th>Branch</th><th>POP</th><th>Device</th><th>PORT</th><th>Priority</th><th>Category</th><th>Sub Category</th><th>Description</th><th>Created by</th><th>Add Clients</th></tr>")

			$.each(data,function(index,element){

				var status = element.ticket_status;
                var time = element.time;
                var background ="";
                var colour = "";

                if ( time<2 && status =='Open' ){
                   background ="";
                   colour = "#000";
                }else if( time >=2 && time <=3  && status =='Open'){
                    background =  "#9e0c9b";
                    colour = "#ffffff";
                }else if( time >3 &&  time <=4  &&  status =='Open'){
                    background = "#f7f211";
                    colour = "#ffffff";
                }else if( time >4  &&  status =='Open'){
                    background = "#f24d4d";
                    colour = "#ffffff";
                }
                var padd = "3px";
				var status = "<span>"+element.ticket_status+"</span>";
				var viewTCT = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>";
				var addClient = "<button  class=\"btn big-icon1\" data-toggle=\"modal\" onclick=\"add_client("+element.id+");\"><span class=\"fa fa-plus-square\"></span></button>";
				var che = "<input type=\"checkbox\" name=\"selector[]\" id=\"ticket_id\" value="+element.id+">";
				$("#papana1 tbody").append("<tr>"+
					"<td>"+'ass'+"</td>"+
					"<td>"+element.tct_no+"</td>"+
					"<td>"+viewTCT+"</td>"+
					"<td>"+status+"</td>"+
					"<td>"+element.assign+"</td>"+
					"<td>"+element.created_at +"</td>"+
					"<td>"+element.client_name +"</td>"+
					"<td>"+element.branch +"</td>"+
					"<td>"+element.pop_name +"</td>"+
					"<td>"+element.device_name +"</td>"+
					"<td>"+element.sw_port +"</td>"+
					"<td>"+element.priority +"</td>"+
					"<td>"+element.category +"</td>"+
					"<td>"+element.sub_category +"</td>"+
					"<td>"+element.description +"</td>"+
					"<td>"+element.created_by +"</td>"+
					"<td>"+addClient+"</td>"+
					
					"</tr>"
					);

			});
			
			$("#papana1").dataTable({
                scrollX:        true,
                scrollCollapse: true,
                paging:         false,

                
                "columnDefs": [
                    { "visible": false, "targets": 1 },
                    { orderable: false, targets: [0] }
                ],
                "order": [[ 1, 'asc' ]],
                "displayLength": 10,
                "drawCallback": function ( settings ) {
                    var api = this.api();
                    var rows = api.rows( {page:'current'} ).nodes();
                    var last=null;
         
                    api.column(1, {page:'current'} ).data().each( function ( group, i ) {
                        if ( last !== group ) {
                            $(rows).eq( i ).before(
                                '<tr class="group"><td colspan="15"><b style=\"color:green\">'+group+'</b></td></tr>'
                            );
         
                            last = group;
                        }
                    } );
                }
            });
			
		}

	});

}*/




function load_dept(){
	$.ajax({
		type:'GET',
		url:'./load_department',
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
		url:'./load_employee',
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
	
	var ticket_id = [];
    $(':checkbox:checked').each(function(i){
      ticket_id[i] = $(this).val();
    });

    console.log("dep_name"+dep_name);
    console.log("member_name"+member_name);

    $("div.modal-data").empty();
    if (dep_name == '' || dep_name == null || member_name == '' || member_name == null) {
        $(".modal-data").append("Please select department and employee");
        $("#view-modal").modal();

    }else{

	    $.ajax({
	    	type:'POST',
	    	url:'./ticket_assign',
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
	            location.reload();

	    	}
	    });
    }
}

function myFunction(){

	$('#papana tbody input[type="checkbox"]').prop('checked', this.checked).click();
	return false;

}

function add_client(id){
	var id = id;
	$("#tctId").val(id);
	$('#addClient').modal('show');
}

function add_client_save(){

	
	var id = $("#tctId").val();
	var client_name = $("#client_name").val();
	var c_district = $("#c_district").val();
	var c_branch = $("#c_branch").val();

	var token = $("#token").val();
	var ticket_for = $("input[type='radio'][name='ticket_for']:checked").val();
    ticket_for = (ticket_for) ? ticket_for : "-1";

	//alert('hello');
	console.log('id = '+id);
	//console.log('C_ID = '+C_ID);

	$.ajax({
		type:'POST',
		url:'./add_client_save',
		data:{
			id:id,
			client_name:client_name,
			c_district:c_district,
			c_branch:c_branch,
			ticket_for:ticket_for,
			_token:token
		},
		dataType:'json',
		success:function(data){
			console.log(data);
            
            $(".modal-data").append(data["status"]);
            $("#view-modal").modal();

            $('#view-modal').on('hidden.bs.modal', function () {

                
                $("#tctId").val('');
                location.reload();

            });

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

function load_district(){

    var client_name = $("#client_name").val();
    //alert(client_name);
    var token = $("#token").val();
    $.ajax({
        _token: token,
        url: './load_client_district',
        method: "POST",
        data: {
            _token: token,
            client_name: client_name
        },
        success: function(data) {
        	console.log(data);
            $("#c_district").empty();
            $("#c_district").append($("<option />").val('').text('--select one--'));
            $("#c_branch").empty();
            $("#c_branch").append($("<option />").val('').text('--select one--'));
            $.each(JSON.parse(data),function(index,element){
                
                $("#c_district").append($("<option />").val(element.district).text(element.district));

            });
            
           
        }
    });
       
}

function load_branch(){
    var client_name = $("#client_name").val();
    var c_district = $("#c_district").val();

    var token = $("#token").val();
    $.ajax({
        _token: token,
        url: './load_client_branch',
        method: "POST",
        data: {
            _token: token,
            client_name: client_name,
            c_district:c_district
        },
        success: function(data) {
            $("#c_branch").empty();
            $("#c_branch").append($("<option />").val('').text('--select one--'));
            $.each(JSON.parse(data),function(index,element){
                
                $("#c_branch").append($("<option />").val(element.branch).text(element.branch));

            });
            
           
        }
    });
       
}
